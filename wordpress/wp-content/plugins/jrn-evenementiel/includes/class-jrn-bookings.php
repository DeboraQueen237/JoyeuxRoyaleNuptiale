<?php
/**
 * Bookings, Appointments & Reservations Persistence + AJAX/POST Handlers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class JRN_Bookings {

	public static function init() {
		add_action( 'wp_ajax_jrn_submit_booking', array( __CLASS__, 'handle_ajax_submit' ) );
		add_action( 'wp_ajax_nopriv_jrn_submit_booking', array( __CLASS__, 'handle_ajax_submit' ) );
		add_action( 'admin_post_jrn_submit_booking', array( __CLASS__, 'handle_post_submit' ) );
		add_action( 'admin_post_nopriv_jrn_submit_booking', array( __CLASS__, 'handle_post_submit' ) );
	}

	public static function table_name() {
		global $wpdb;
		return $wpdb->prefix . 'jrn_bookings';
	}

	public static function create_table() {
		global $wpdb;
		$table_name      = self::table_name();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			reference VARCHAR(40) NOT NULL,
			request_type VARCHAR(80) NOT NULL DEFAULT 'Rendez-vous',
			client_type VARCHAR(80) NOT NULL DEFAULT 'Particulier',
			event_type VARCHAR(120) NOT NULL DEFAULT '',
			services_wanted TEXT NULL,
			full_name VARCHAR(160) NOT NULL,
			organization VARCHAR(180) NULL DEFAULT '',
			email VARCHAR(160) NOT NULL,
			phone VARCHAR(60) NOT NULL,
			event_date VARCHAR(40) NULL DEFAULT '',
			event_location VARCHAR(180) NULL DEFAULT '',
			guest_count VARCHAR(60) NULL DEFAULT '',
			budget_range VARCHAR(80) NULL DEFAULT '',
			message LONGTEXT NULL,
			status VARCHAR(40) NOT NULL DEFAULT 'Nouveau',
			admin_notes TEXT NULL,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY created_at (created_at)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Process booking request from POST payload.
	 */
	private static function process_submission( $data ) {
		// Honeypot anti-spam.
		if ( ! empty( $data['jrn_website_trap'] ) ) {
			return new WP_Error( 'spam_detected', 'Requête rejetée.' );
		}

		$full_name = isset( $data['full_name'] ) ? sanitize_text_field( wp_unslash( $data['full_name'] ) ) : '';
		$email     = isset( $data['email'] ) ? sanitize_email( wp_unslash( $data['email'] ) ) : '';
		$phone     = isset( $data['phone'] ) ? sanitize_text_field( wp_unslash( $data['phone'] ) ) : '';

		if ( empty( $full_name ) || mb_strlen( $full_name ) < 2 ) {
			return new WP_Error( 'invalid_name', 'Veuillez renseigner votre nom complet ou celui de votre structure.' );
		}
		if ( empty( $email ) || ! is_email( $email ) ) {
			return new WP_Error( 'invalid_email', 'Veuillez saisir une adresse email valide.' );
		}
		if ( empty( $phone ) || mb_strlen( preg_replace( '/[^0-9+]/', '', $phone ) ) < 8 ) {
			return new WP_Error( 'invalid_phone', 'Veuillez indiquer un numéro de téléphone ou WhatsApp joignable.' );
		}

		$request_type   = isset( $data['request_type'] ) ? sanitize_text_field( wp_unslash( $data['request_type'] ) ) : 'Prendre un rendez-vous';
		$client_type    = isset( $data['client_type'] ) ? sanitize_text_field( wp_unslash( $data['client_type'] ) ) : 'Particulier';
		$event_type     = isset( $data['event_type'] ) ? sanitize_text_field( wp_unslash( $data['event_type'] ) ) : 'Événement sur-mesure';
		$organization   = isset( $data['organization'] ) ? sanitize_text_field( wp_unslash( $data['organization'] ) ) : '';
		$event_date     = isset( $data['event_date'] ) ? sanitize_text_field( wp_unslash( $data['event_date'] ) ) : '';
		$event_location = isset( $data['event_location'] ) ? sanitize_text_field( wp_unslash( $data['event_location'] ) ) : '';
		$guest_count    = isset( $data['guest_count'] ) ? sanitize_text_field( wp_unslash( $data['guest_count'] ) ) : '';
		$budget_range   = isset( $data['budget_range'] ) ? sanitize_text_field( wp_unslash( $data['budget_range'] ) ) : '';
		$message        = isset( $data['message'] ) ? sanitize_textarea_field( wp_unslash( $data['message'] ) ) : '';

		$services_raw = isset( $data['services_wanted'] ) && is_array( $data['services_wanted'] ) ? $data['services_wanted'] : array();
		$services     = array();
		foreach ( $services_raw as $srv ) {
			$clean_srv = sanitize_text_field( wp_unslash( $srv ) );
			if ( '' !== $clean_srv ) {
				$services[] = $clean_srv;
			}
		}
		$services_str = implode( ', ', $services );

		$reference = 'JRN-' . gmdate( 'Y' ) . '-' . wp_rand( 1000, 9999 );

		global $wpdb;
		$table = self::table_name();

		// Ensure table exists before insert.
		self::create_table();

		$inserted = $wpdb->insert(
			$table,
			array(
				'reference'       => $reference,
				'request_type'    => $request_type,
				'client_type'     => $client_type,
				'event_type'      => $event_type,
				'services_wanted' => $services_str,
				'full_name'       => $full_name,
				'organization'    => $organization,
				'email'           => $email,
				'phone'           => $phone,
				'event_date'      => $event_date,
				'event_location'  => $event_location,
				'guest_count'     => $guest_count,
				'budget_range'    => $budget_range,
				'message'         => $message,
				'status'          => 'Nouveau',
				'created_at'      => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		if ( false === $inserted ) {
			return new WP_Error( 'db_error', 'Une erreur technique est survenue lors de l\'enregistrement. Merci de nous contacter au ' . jrn_get_setting( 'phone_1' ) . '.' );
		}

		// Send notification email safely (ignore local mail transport failures).
		$admin_email = jrn_get_setting( 'email', 'royalnuptiale237@yahoo.com' );
		$subject     = sprintf( '[%s] Nouvelle demande (%s) — %s', $reference, $request_type, $full_name );
		$body        = "Nouvelle demande reçue sur le site Joyeux Royale Nuptiale :\n\n"
			. "Référence : {$reference}\n"
			. "Objet : {$request_type}\n"
			. "Profil : {$client_type}\n"
			. "Type d'événement : {$event_type}\n"
			. "Nom : {$full_name}\n"
			. "Structure / Entreprise : {$organization}\n"
			. "Email : {$email}\n"
			. "Téléphone / WhatsApp : {$phone}\n"
			. "Date souhaitée : {$event_date}\n"
			. "Lieu envisagé : {$event_location}\n"
			. "Nombre d'invités : {$guest_count}\n"
			. "Budget indicatif : {$budget_range}\n"
			. "Prestations souhaitées : {$services_str}\n\n"
			. "Message :\n{$message}\n";

		@wp_mail( $admin_email, $subject, $body );

		$wa_number  = preg_replace( '/[^0-9]/', '', jrn_get_setting( 'whatsapp_number', '237671691042' ) );
		$wa_summary = sprintf(
			"Bonjour Joyeux Royale Nuptiale, je viens de soumettre une demande (%s).\nNom: %s\nType: %s\nDate: %s\nInvités: %s\nPrestations: %s",
			$reference,
			$full_name,
			$event_type,
			$event_date ? $event_date : 'À définir',
			$guest_count ? $guest_count : 'À préciser',
			$services_str ? $services_str : 'Organisation complète'
		);

		return array(
			'reference'    => $reference,
			'full_name'    => $full_name,
			'request_type' => $request_type,
			'whatsapp_url' => 'https://wa.me/' . $wa_number . '?text=' . rawurlencode( $wa_summary ),
		);
	}

	public static function handle_ajax_submit() {
		if ( ! isset( $_POST['jrn_booking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jrn_booking_nonce'] ) ), 'jrn_submit_booking_action' ) ) {
			wp_send_json_error( array( 'message' => 'Session expirée. Veuillez recharger la page et réessayer.' ), 403 );
		}

		$result = self::process_submission( $_POST );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 400 );
		}

		wp_send_json_success(
			array(
				'message'      => sprintf(
					'Merci %s ! Votre demande (%s) a bien été enregistrée. L\'équipe de Cassandra Manga Lelina Tindi vous contactera sous 24h ouvrées.',
					esc_html( $result['full_name'] ),
					esc_html( $result['reference'] )
				),
				'reference'    => $result['reference'],
				'whatsapp_url' => $result['whatsapp_url'],
			)
		);
	}

	public static function handle_post_submit() {
		$redirect_url = wp_get_referer() ? wp_get_referer() : home_url( '/contact-reservation/' );

		if ( ! isset( $_POST['jrn_booking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jrn_booking_nonce'] ) ), 'jrn_submit_booking_action' ) ) {
			wp_safe_redirect( add_query_arg( 'jrn_status', 'nonce_error', $redirect_url ) );
			exit;
		}

		$result = self::process_submission( $_POST );
		if ( is_wp_error( $result ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'jrn_status' => 'error',
						'jrn_msg'    => rawurlencode( $result->get_error_message() ),
					),
					$redirect_url
				)
			);
			exit;
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'jrn_status' => 'success',
					'jrn_ref'    => rawurlencode( $result['reference'] ),
				),
				$redirect_url
			)
		);
		exit;
	}
}
