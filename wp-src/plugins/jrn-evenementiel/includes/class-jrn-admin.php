<?php
/**
 * WordPress Admin Dashboard for Joyeux Royale Nuptiale.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class JRN_Admin {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menus' ) );
		add_action( 'admin_post_jrn_update_booking_status', array( __CLASS__, 'update_booking_status' ) );
		add_action( 'admin_post_jrn_delete_booking', array( __CLASS__, 'delete_booking' ) );
		add_action( 'admin_post_jrn_save_settings', array( __CLASS__, 'save_settings' ) );
		add_action( 'admin_post_jrn_reseed_pages', array( __CLASS__, 'reseed_pages' ) );
	}

	public static function register_menus() {
		add_menu_page(
			'Joyeux Royale Nuptiale',
			'Joyeux Royale',
			'manage_options',
			'jrn-dashboard',
			array( __CLASS__, 'render_dashboard' ),
			'dashicons-star-filled',
			3
		);

		add_submenu_page(
			'jrn-dashboard',
			'Réservations & Rendez-vous',
			'Réservations & RDV',
			'manage_options',
			'jrn-dashboard',
			array( __CLASS__, 'render_dashboard' )
		);

		add_submenu_page(
			'jrn-dashboard',
			'Informations de l\'Entreprise',
			'Infos Entreprise',
			'manage_options',
			'jrn-settings',
			array( __CLASS__, 'render_settings' )
		);

		add_submenu_page(
			'jrn-dashboard',
			'Guide Rapide & Structure',
			'Guide & Aide',
			'manage_options',
			'jrn-guide',
			array( __CLASS__, 'render_guide' )
		);
	}

	public static function render_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		global $wpdb;
		$table    = JRN_Bookings::table_name();
		JRN_Bookings::create_table();
		$bookings = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC LIMIT 100" );

		$total     = count( $bookings );
		$new_count = 0;
		$confirmed = 0;
		foreach ( $bookings as $b ) {
			if ( 'Nouveau' === $b->status ) {
				++$new_count;
			} elseif ( 'Confirmé' === $b->status ) {
				++$confirmed;
			}
		}
		?>
		<div class="wrap">
			<h1>Joyeux Royale Nuptiale — Réservations & Rendez-vous</h1>
			<p>Gérez ici toutes les demandes reçues depuis la page <strong>Contact & Réservation</strong>.</p>

			<?php if ( isset( $_GET['updated'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p>Statut de la demande mis à jour avec succès.</p></div>
			<?php endif; ?>
			<?php if ( isset( $_GET['deleted'] ) ) : ?>
				<div class="notice notice-info is-dismissible"><p>Demande supprimée.</p></div>
			<?php endif; ?>

			<div style="display:flex;gap:16px;margin:20px 0;flex-wrap:wrap;">
				<div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid #c89d46;padding:16px 24px;min-width:180px;">
					<div style="font-size:12px;color:#646970;text-transform:uppercase;">Total Demandes</div>
					<div style="font-size:28px;font-weight:700;color:#1d2327;"><?php echo esc_html( $total ); ?></div>
				</div>
				<div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid #2271b1;padding:16px 24px;min-width:180px;">
					<div style="font-size:12px;color:#646970;text-transform:uppercase;">Nouvelles à traiter</div>
					<div style="font-size:28px;font-weight:700;color:#2271b1;"><?php echo esc_html( $new_count ); ?></div>
				</div>
				<div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid #00a32a;padding:16px 24px;min-width:180px;">
					<div style="font-size:12px;color:#646970;text-transform:uppercase;">Événements Confirmés</div>
					<div style="font-size:28px;font-weight:700;color:#00a32a;"><?php echo esc_html( $confirmed ); ?></div>
				</div>
			</div>

			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th style="width:120px;">Référence</th>
						<th>Client / Structure</th>
						<th>Contact</th>
						<th>Événement & Prestations</th>
						<th style="width:110px;">Date / Invités</th>
						<th style="width:170px;">Statut</th>
						<th style="width:90px;">Action</th>
					</tr>
				</thead>
				<tbody>
				<?php if ( empty( $bookings ) ) : ?>
					<tr><td colspan="7">Aucune demande enregistrée pour le moment. Testez le formulaire sur la page Contact & Réservation !</td></tr>
				<?php else : ?>
					<?php foreach ( $bookings as $row ) : ?>
						<tr>
							<td>
								<strong><?php echo esc_html( $row->reference ); ?></strong><br>
								<small><?php echo esc_html( $row->request_type ); ?></small><br>
								<small style="color:#666;"><?php echo esc_html( $row->created_at ); ?></small>
							</td>
							<td>
								<strong><?php echo esc_html( $row->full_name ); ?></strong><br>
								<?php if ( ! empty( $row->organization ) ) : ?>
									<span><?php echo esc_html( $row->organization ); ?></span><br>
								<?php endif; ?>
								<span class="badge" style="background:#f4efe2;padding:2px 6px;border-radius:3px;font-size:11px;"><?php echo esc_html( $row->client_type ); ?></span>
							</td>
							<td>
								<a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a><br>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $row->phone ) ); ?>"><?php echo esc_html( $row->phone ); ?></a>
							</td>
							<td>
								<strong><?php echo esc_html( $row->event_type ); ?></strong>
								<?php if ( ! empty( $row->services_wanted ) ) : ?>
									<br><small>Services : <?php echo esc_html( $row->services_wanted ); ?></small>
								<?php endif; ?>
								<?php if ( ! empty( $row->budget_range ) ) : ?>
									<br><small>Budget : <?php echo esc_html( $row->budget_range ); ?></small>
								<?php endif; ?>
								<?php if ( ! empty( $row->message ) ) : ?>
									<p style="margin:6px 0 0;font-size:12px;color:#444;"><?php echo esc_html( wp_trim_words( $row->message, 25 ) ); ?></p>
								<?php endif; ?>
							</td>
							<td>
								<?php echo esc_html( $row->event_date ? $row->event_date : 'À définir' ); ?><br>
								<small><?php echo esc_html( $row->guest_count ? $row->guest_count . ' pers.' : '' ); ?></small><br>
								<small><?php echo esc_html( $row->event_location ); ?></small>
							</td>
							<td>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
									<?php wp_nonce_field( 'jrn_update_booking_status', 'jrn_admin_nonce' ); ?>
									<input type="hidden" name="action" value="jrn_update_booking_status" />
									<input type="hidden" name="booking_id" value="<?php echo esc_attr( $row->id ); ?>" />
									<select name="status" style="width:100%;margin-bottom:4px;">
										<?php
										$statuses = array( 'Nouveau', 'RDV Planifié', 'Devis Envoyé', 'Confirmé', 'Archivé' );
										foreach ( $statuses as $st ) :
											?>
											<option value="<?php echo esc_attr( $st ); ?>" <?php selected( $row->status, $st ); ?>><?php echo esc_html( $st ); ?></option>
										<?php endforeach; ?>
									</select>
									<button type="submit" class="button button-small button-primary">Enregistrer</button>
								</form>
							</td>
							<td>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Supprimer cette demande ?');">
									<?php wp_nonce_field( 'jrn_delete_booking', 'jrn_delete_nonce' ); ?>
									<input type="hidden" name="action" value="jrn_delete_booking" />
									<input type="hidden" name="booking_id" value="<?php echo esc_attr( $row->id ); ?>" />
									<button type="submit" class="button button-small button-link-delete">Supprimer</button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	public static function update_booking_status() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Accès refusé.' );
		}
		check_admin_referer( 'jrn_update_booking_status', 'jrn_admin_nonce' );
		global $wpdb;
		$id     = isset( $_POST['booking_id'] ) ? absint( $_POST['booking_id'] ) : 0;
		$status = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : 'Nouveau';
		if ( $id > 0 ) {
			$wpdb->update(
				JRN_Bookings::table_name(),
				array( 'status' => $status ),
				array( 'id' => $id ),
				array( '%s' ),
				array( '%d' )
			);
		}
		wp_safe_redirect( admin_url( 'admin.php?page=jrn-dashboard&updated=1' ) );
		exit;
	}

	public static function delete_booking() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Accès refusé.' );
		}
		check_admin_referer( 'jrn_delete_booking', 'jrn_delete_nonce' );
		global $wpdb;
		$id = isset( $_POST['booking_id'] ) ? absint( $_POST['booking_id'] ) : 0;
		if ( $id > 0 ) {
			$wpdb->delete( JRN_Bookings::table_name(), array( 'id' => $id ), array( '%d' ) );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=jrn-dashboard&deleted=1' ) );
		exit;
	}

	public static function render_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$fields = array(
			'company_name'    => 'Nom de l\'entreprise',
			'founder_name'    => 'Responsable / Fondatrice',
			'founder_title'   => 'Titre / Fonction',
			'email'           => 'Adresse Email officielle',
			'phone_1'         => 'Téléphone Principal (Affichage)',
			'phone_1_intl'    => 'Téléphone Principal (Format international)',
			'phone_2'         => 'Téléphone Secondaire (Affichage)',
			'phone_2_intl'    => 'Téléphone Secondaire (Format international)',
			'whatsapp_number' => 'Numéro WhatsApp (sans + ni espaces, ex: 237671691042)',
			'address'         => 'Localisation / Quartier',
			'city_country'    => 'Ville & Pays',
			'hours'           => 'Horaires d\'accueil',
			'hero_badge'      => 'Badge d\'accueil (Page 1)',
			'hero_title'      => 'Grand Titre H1 (Page 1)',
			'hero_subtitle'   => 'Sous-titre Marketing (Page 1)',
		);
		?>
		<div class="wrap">
			<h1>Informations & Paramètres — Joyeux Royale Nuptiale</h1>
			<?php if ( isset( $_GET['saved'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p>Paramètres enregistrés et appliqués sur l'ensemble du site.</p></div>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'jrn_save_settings_action', 'jrn_settings_nonce' ); ?>
				<input type="hidden" name="action" value="jrn_save_settings" />
				<table class="form-table">
					<?php foreach ( $fields as $key => $label ) : ?>
						<tr>
							<th scope="row"><label for="jrn_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
							<td>
								<?php if ( 'hero_subtitle' === $key ) : ?>
									<textarea id="jrn_<?php echo esc_attr( $key ); ?>" name="settings[<?php echo esc_attr( $key ); ?>]" rows="3" class="large-text"><?php echo esc_textarea( jrn_get_setting( $key ) ); ?></textarea>
								<?php else : ?>
									<input type="text" id="jrn_<?php echo esc_attr( $key ); ?>" name="settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( jrn_get_setting( $key ) ); ?>" class="regular-text" style="width:450px;max-width:100%;" />
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
				<?php submit_button( 'Enregistrer les informations' ); ?>
			</form>
		</div>
		<?php
	}

	public static function save_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Accès refusé.' );
		}
		check_admin_referer( 'jrn_save_settings_action', 'jrn_settings_nonce' );
		$input    = isset( $_POST['settings'] ) && is_array( $_POST['settings'] ) ? $_POST['settings'] : array();
		$defaults = jrn_default_settings();
		$clean    = array();

		foreach ( $defaults as $key => $default_val ) {
			if ( isset( $input[ $key ] ) ) {
				if ( 'email' === $key ) {
					$clean[ $key ] = sanitize_email( wp_unslash( $input[ $key ] ) );
				} elseif ( 'hero_subtitle' === $key ) {
					$clean[ $key ] = sanitize_textarea_field( wp_unslash( $input[ $key ] ) );
				} else {
					$clean[ $key ] = sanitize_text_field( wp_unslash( $input[ $key ] ) );
				}
			} else {
				$clean[ $key ] = $default_val;
			}
		}

		update_option( 'jrn_company_settings', $clean );
		wp_safe_redirect( admin_url( 'admin.php?page=jrn-settings&saved=1' ) );
		exit;
	}

	public static function render_guide() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1>Guide d'Utilisation Rapide — Joyeux Royale Nuptiale</h1>
			<?php if ( isset( $_GET['reseeded'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p>Les 3 pages officielles, le menu de navigation et les réalisations d'exemple ont été vérifiés et restaurés.</p></div>
			<?php endif; ?>
			<div style="background:#fff;padding:24px;border:1px solid #dcdcde;max-width:900px;margin-top:16px;">
				<h2>1. Architecture de vos 3 Pages</h2>
				<ol>
					<li><strong>Accueil</strong> : Vitrine principale, promesse royale, services phares, images avec messages stratégiques, témoignages et appels à l'action.</li>
					<li><strong>Services & Réalisations</strong> : Détail complet de vos 5 pôles d'expertise + Portfolio interactif avec filtres et galerie Lightbox + FAQ.</li>
					<li><strong>Contact & Réservation</strong> : Biographie de <em>Cassandra Manga Lelina Tindi</em>, formulaire de prise de rendez-vous & réservation, coordonnées et plan de localisation <em>Nouvelle Route Bastos</em>.</li>
				</ol>

				<h2>2. Comment remplacer les images d'exemple par vos vraies photos ?</h2>
				<p>Dans le menu WordPress à gauche, cliquez sur <strong>Réalisations &rarr; Toutes les réalisations</strong>, ouvrez une réalisation, modifiez le champ <em>"Message attractif affiché sous l'image"</em> et cliquez sur <strong>"Définir l'image mise en avant"</strong> à droite pour importer votre photo réelle.</p>

				<h2>3. Maintenance & Réinitialisation sécurisée</h2>
				<p>Si vous avez accidentellement supprimé une des 3 pages ou le menu, cliquez ci-dessous pour vérifier et restaurer la structure sans perdre vos réservations :</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'jrn_reseed_action', 'jrn_reseed_nonce' ); ?>
					<input type="hidden" name="action" value="jrn_reseed_pages" />
					<?php submit_button( 'Vérifier / Restaurer les 3 pages & exemples', 'secondary' ); ?>
				</form>
			</div>
		</div>
		<?php
	}

	public static function reseed_pages() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Accès refusé.' );
		}
		check_admin_referer( 'jrn_reseed_action', 'jrn_reseed_nonce' );
		JRN_Seeder::seed_all( true );
		flush_rewrite_rules();
		wp_safe_redirect( admin_url( 'admin.php?page=jrn-guide&reseeded=1' ) );
		exit;
	}
}
