<?php
/**
 * SEO Meta Tags, Open Graph & Schema.org Structured Data (JSON-LD).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class JRN_SEO {

	public static function init() {
		add_action( 'wp_head', array( __CLASS__, 'output_seo_meta' ), 2 );
		add_action( 'wp_head', array( __CLASS__, 'output_json_ld' ), 3 );
	}

	private static function get_page_seo_data() {
		$company = jrn_get_setting( 'company_name' );
		$city    = jrn_get_setting( 'city_country' );
		$address = jrn_get_setting( 'address' );

		if ( is_front_page() ) {
			return array(
				'title'       => $company . ' — Organisation Événementielle Royale, Galas & Mariages à Yaoundé',
				'description' => 'Joyeux Royale Nuptiale (Nouvelle Route Bastos, Yaoundé) : organisation d\'événements, cérémonies officielles type Canal d\'Or, mariages royaux, décoration des salles, restauration et gestion VIP.',
			);
		}
		if ( is_page( 'services-realisations' ) || is_page_template( 'page-services-realisations.php' ) ) {
			return array(
				'title'       => 'Services & Réalisations — ' . $company,
				'description' => 'Découvrez nos réalisations de cérémonies officielles, galas d\'envergure, mariages royaux, scénographie de salles, traiteur et protocole invités.',
			);
		}
		if ( is_page( 'contact-reservation' ) || is_page_template( 'page-contact-reservation.php' ) ) {
			return array(
				'title'       => 'Contact, Rendez-vous & Réservation — ' . $company,
				'description' => sprintf( 'Prenez rendez-vous avec Cassandra Manga Lelina Tindi (%s, %s, %s). Demandez un devis ou réservez votre date d\'événement.', $company, $address, $city ),
			);
		}

		return array(
			'title'       => wp_get_document_title(),
			'description' => jrn_get_setting( 'hero_subtitle' ),
		);
	}

	public static function output_seo_meta() {
		$seo = self::get_page_seo_data();
		$url = is_front_page() ? home_url( '/' ) : get_permalink();
		if ( ! $url ) {
			$url = home_url( '/' );
		}
		$og_img = '';
		if ( defined( 'JRN_THEME_URI' ) ) {
			$og_img = JRN_THEME_URI . '/assets/images/hero-royal-gala.jpg';
		}
		?>
		<meta name="description" content="<?php echo esc_attr( $seo['description'] ); ?>" />
		<meta name="robots" content="index, follow, max-image-preview:large" />
		<link rel="canonical" href="<?php echo esc_url( $url ); ?>" />
		<meta property="og:locale" content="fr_FR" />
		<meta property="og:type" content="website" />
		<meta property="og:title" content="<?php echo esc_attr( $seo['title'] ); ?>" />
		<meta property="og:description" content="<?php echo esc_attr( $seo['description'] ); ?>" />
		<meta property="og:url" content="<?php echo esc_url( $url ); ?>" />
		<meta property="og:site_name" content="<?php echo esc_attr( jrn_get_setting( 'company_name' ) ); ?>" />
		<?php if ( $og_img ) : ?>
			<meta property="og:image" content="<?php echo esc_url( $og_img ); ?>" />
		<?php endif; ?>
		<meta name="twitter:card" content="summary_large_image" />
		<meta name="twitter:title" content="<?php echo esc_attr( $seo['title'] ); ?>" />
		<meta name="twitter:description" content="<?php echo esc_attr( $seo['description'] ); ?>" />
		<?php
	}

	public static function output_json_ld() {
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'EventPlanner',
			'name'            => jrn_get_setting( 'company_name' ),
			'url'             => home_url( '/' ),
			'email'           => jrn_get_setting( 'email' ),
			'telephone'       => array(
				jrn_get_setting( 'phone_1_intl' ),
				jrn_get_setting( 'phone_2_intl' ),
			),
			'founder'         => array(
				'@type' => 'Person',
				'name'  => jrn_get_setting( 'founder_name' ),
				'jobTitle' => jrn_get_setting( 'founder_title' ),
			),
			'address'         => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => jrn_get_setting( 'address' ),
				'addressLocality' => 'Yaoundé',
				'addressCountry'  => 'CM',
			),
			'areaServed'      => array( 'Yaoundé', 'Douala', 'Cameroun', 'Afrique Centrale' ),
			'openingHours'    => 'Mo-Sa 08:30-19:00',
			'serviceType'     => array(
				'Organisation d\'événements officiels et galas de prestige',
				'Organisation de mariages royaux',
				'Décoration et scénographie des salles',
				'Restauration et traiteur événementiel',
				'Gestion des invités, accueil et protocole VIP',
				'Planification et coordination jour J',
			),
		);

		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
