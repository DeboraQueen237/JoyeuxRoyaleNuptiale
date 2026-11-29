<?php
/**
 * Theme Functions & Helpers for Joyeux Royale Nuptiale.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JRN_THEME_VERSION', '1.0.0' );
define( 'JRN_THEME_DIR', get_template_directory() );
define( 'JRN_THEME_URI', get_template_directory_uri() );

/**
 * Theme supports and menus.
 */
function jrn_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => 'Menu Principal (3 Pages)',
			'footer'  => 'Menu Pied de Page',
		)
	);
}
add_action( 'after_setup_theme', 'jrn_theme_setup' );

/**
 * Enqueue luminous typography, stylesheets and interactive JS.
 */
function jrn_enqueue_assets() {
	wp_enqueue_style(
		'jrn-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'jrn-main-style',
		JRN_THEME_URI . '/assets/css/main.css',
		array( 'jrn-google-fonts' ),
		JRN_THEME_VERSION
	);

	wp_enqueue_script(
		'jrn-main-script',
		JRN_THEME_URI . '/assets/js/main.js',
		array(),
		JRN_THEME_VERSION,
		true
	);

	wp_localize_script(
		'jrn-main-script',
		'jrnConfig',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'jrn_submit_booking_action' ),
			'contactUrl' => jrn_theme_page_url( 'contact-reservation' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'jrn_enqueue_assets' );

/**
 * Safe wrapper for company info even if companion plugin is momentarily inactive.
 */
function jrn_info( $key ) {
	if ( function_exists( 'jrn_get_setting' ) ) {
		return jrn_get_setting( $key );
	}
	$defaults = array(
		'company_name'    => 'Joyeux Royale Nuptiale',
		'founder_name'    => 'Cassandra Manga Lelina Tindi',
		'founder_title'   => 'Fondatrice & Responsable Événementielle',
		'email'           => 'royalnuptiale237@yahoo.com',
		'phone_1'         => '671 69 10 42',
		'phone_1_intl'    => '+237 671 69 10 42',
		'phone_2'         => '656 45 23 12',
		'phone_2_intl'    => '+237 656 45 23 12',
		'address'         => 'Nouvelle Route Bastos',
		'city_country'    => 'Yaoundé, Cameroun',
		'hours'           => 'Lundi – Samedi : 08h30 – 19h00 (Sur rendez-vous)',
		'hero_badge'      => 'Maison d\'Excellence Événementielle • Nouvelle Route Bastos',
		'hero_title'      => 'L\'Art Royal de Sublimer Vos Cérémonies, Galas & Grands Événements',
		'hero_subtitle'   => 'Organisation intégrale, scénographie lumineuse, restauration gastronomique et protocole VIP pour grandes structures, cérémonies officielles de prestige et mariages d\'exception.',
		'whatsapp_number' => '237671691042',
	);
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Retrieve permalink for one of the 3 strategic pages.
 */
function jrn_theme_page_url( $slug ) {
	if ( 'accueil' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}
	$ids = get_option( 'jrn_page_ids', array() );
	if ( 'services-realisations' === $slug && ! empty( $ids['services'] ) ) {
		return get_permalink( $ids['services'] );
	}
	if ( 'contact-reservation' === $slug && ! empty( $ids['contact'] ) ) {
		return get_permalink( $ids['contact'] );
	}
	return home_url( '/' . trailingslashit( $slug ) );
}

/**
 * Resolve bundled theme image URL safely.
 */
function jrn_asset_image_url( $filename ) {
	$path = JRN_THEME_DIR . '/assets/images/' . $filename;
	if ( file_exists( $path ) ) {
		return JRN_THEME_URI . '/assets/images/' . $filename;
	}
	$alt_jpg = preg_replace( '/\.png$/i', '.jpg', $filename );
	if ( file_exists( JRN_THEME_DIR . '/assets/images/' . $alt_jpg ) ) {
		return JRN_THEME_URI . '/assets/images/' . $alt_jpg;
	}
	return JRN_THEME_URI . '/assets/images/hero-royal-gala.jpg';
}

/**
 * Get portfolio realization image (Featured Image first, then fallback bundled example image).
 */
function jrn_portfolio_image_url( $post_id ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $thumb ) {
			return $thumb;
		}
	}
	$fallback = get_post_meta( $post_id, '_jrn_fallback_image', true );
	if ( $fallback ) {
		return jrn_asset_image_url( $fallback );
	}
	return jrn_asset_image_url( 'ceremony-canal-dor-gala.jpg' );
}

/**
 * Guaranteed 3-page fallback menu if no custom WP menu is configured.
 */
function jrn_fallback_primary_menu() {
	$current_url = trailingslashit( home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) ) );
	$items       = array(
		array(
			'label'  => 'Accueil',
			'url'    => jrn_theme_page_url( 'accueil' ),
			'active' => is_front_page(),
		),
		array(
			'label'  => 'Services & Réalisations',
			'url'    => jrn_theme_page_url( 'services-realisations' ),
			'active' => is_page( 'services-realisations' ) || is_page_template( 'page-services-realisations.php' ),
		),
		array(
			'label'  => 'Contact & Réservation',
			'url'    => jrn_theme_page_url( 'contact-reservation' ),
			'active' => is_page( 'contact-reservation' ) || is_page_template( 'page-contact-reservation.php' ),
		),
	);

	echo '<ul class="jrn-nav-list">';
	foreach ( $items as $item ) {
		$cls = $item['active'] ? ' class="current-menu-item"' : '';
		printf(
			'<li%s><a href="%s">%s</a></li>',
			$cls,
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Render Royal SVG Crown Emblem.
 */
function jrn_crown_svg( $size = 34 ) {
	return '<svg width="' . intval( $size ) . '" height="' . intval( $size ) . '" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
		<defs>
			<linearGradient id="jrnGoldGrad" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
				<stop offset="0%" stop-color="#E5C573"/>
				<stop offset="50%" stop-color="#C89D46"/>
				<stop offset="100%" stop-color="#9A7222"/>
			</linearGradient>
		</defs>
		<path d="M7 34L4 14L15 22L24 9L33 22L44 14L41 34H7Z" stroke="url(#jrnGoldGrad)" stroke-width="2.4" stroke-linejoin="round" fill="url(#jrnGoldGrad)" fill-opacity="0.14"/>
		<rect x="7" y="37" width="34" height="3.5" rx="1.75" fill="url(#jrnGoldGrad)"/>
		<circle cx="24" cy="7" r="2.5" fill="url(#jrnGoldGrad)"/>
		<circle cx="4" cy="12" r="2" fill="url(#jrnGoldGrad)"/>
		<circle cx="44" cy="12" r="2" fill="url(#jrnGoldGrad)"/>
	</svg>';
}

/**
 * Ensure portfolio CPT query works reliably with fallback data even if seeder hasn't run.
 */
function jrn_get_portfolio_items() {
	$posts = get_posts(
		array(
			'post_type'      => 'jrn_portfolio',
			'post_status'    => 'publish',
			'posts_per_page' => 24,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		)
	);

	$result = array();
	if ( ! empty( $posts ) ) {
		foreach ( $posts as $post ) {
			$terms    = wp_get_post_terms( $post->ID, 'jrn_portfolio_cat' );
			$cat_slug = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->slug : 'galas-officiels';
			$cat_name = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Événement Royal';
			$caption  = get_post_meta( $post->ID, '_jrn_caption_message', true );
			if ( ! $caption ) {
				$caption = $post->post_excerpt ? $post->post_excerpt : wp_strip_all_tags( $post->post_content );
			}
			$result[] = array(
				'id'          => $post->ID,
				'title'       => $post->post_title,
				'cat_slug'    => $cat_slug,
				'cat_name'    => $cat_name,
				'image_url'   => jrn_portfolio_image_url( $post->ID ),
				'caption'     => $caption,
				'location'    => get_post_meta( $post->ID, '_jrn_location', true ),
				'guests'      => get_post_meta( $post->ID, '_jrn_guests', true ),
				'client_type' => get_post_meta( $post->ID, '_jrn_client_type', true ),
				'services'    => get_post_meta( $post->ID, '_jrn_services_included', true ),
			);
		}
		return $result;
	}

	// Hardcoded safety fallback if CPT is empty.
	return array(
		array(
			'id'          => 1,
			'title'       => 'Gala d\'Excellence & Remise de Distinctions (Format Canal d\'Or)',
			'cat_slug'    => 'galas-officiels',
			'cat_name'    => 'Galas & Cérémonies Officielles',
			'image_url'   => jrn_asset_image_url( 'ceremony-canal-dor-gala.jpg' ),
			'caption'     => 'Mise en scène majestueuse de style Canal d\'Or : tapis rouge protocolaire, scène lumineuse dorée, gestion millimétrée des personnalités et régie sans fausse note.',
			'location'    => 'Palais des Congrès, Yaoundé',
			'guests'      => '800 Invités VIP & Médias',
			'client_type' => 'Grande Structure & Comité Officiel',
			'services'    => 'Direction artistique, Tapis rouge, Scénographie dorée, Protocole VIP & Régie',
		),
		array(
			'id'          => 2,
			'title'       => 'Noces Impériales Or & Ivoire',
			'cat_slug'    => 'mariages-royaux',
			'cat_name'    => 'Mariages Royaux',
			'image_url'   => jrn_asset_image_url( 'royal-wedding-banquet.jpg' ),
			'caption'     => 'Un dîner de mariage royal baigné de lumière : tables nacrées, compositions d\'orchidées blanches, chaises dorées et orchestre accueillis dans une harmonie féerique.',
			'location'    => 'Hôtel Hilton / Bastos, Yaoundé',
			'guests'      => '420 Convives',
			'client_type' => 'Particuliers — Mariage Prestige',
			'services'    => 'Organisation complète, Décoration florale, Traiteur royal, Coordination Jour J',
		),
		array(
			'id'          => 3,
			'title'       => 'Scénographie Palace & Architecture Florale Lumineuse',
			'cat_slug'    => 'decoration-salles',
			'cat_name'    => 'Décoration & Scénographie',
			'image_url'   => jrn_asset_image_url( 'luxury-hall-decoration.jpg' ),
			'caption'     => 'Métamorphose complète d\'une salle en palais lumineux grâce à nos tentures ivoire, miroirs d\'allée et lustres étincelants pensés pour émerveiller dès l\'entrée.',
			'location'    => 'Résidence Prestige, Nouvelle Route Bastos',
			'guests'      => '300 Convives',
			'client_type' => 'Cérémonie Privée & Réception de Haut Rang',
			'services'    => 'Drapés de soie, Arches florales sur-mesure, Éclairage architectural chaud',
		),
		array(
			'id'          => 4,
			'title'       => 'Banquet Gastronomique & Service Champagne Royal',
			'cat_slug'    => 'restauration-vip',
			'cat_name'    => 'Restauration & Banquets',
			'image_url'   => jrn_asset_image_url( 'royal-gourmet-catering.jpg' ),
			'caption'     => 'Une gastronomie événementielle d\'exception alliant saveurs raffinées, dressage sur porcelaine dorée et brigade de service formée au protocole des grands dîners.',
			'location'    => 'Salle des Ambassadeurs, Yaoundé',
			'guests'      => '350 Invités',
			'client_type' => 'Institution & Dîner de Gala',
			'services'    => 'Art culinaire franco-camerounais, Service à l\'assiette VIP, Sommellerie & Dressage',
		),
		array(
			'id'          => 5,
			'title'       => 'Sommet Corporate & Soirée de Prestige Institutionnelle',
			'cat_slug'    => 'corporate-groupes',
			'cat_name'    => 'Corporate & Grands Groupes',
			'image_url'   => jrn_asset_image_url( 'vip-protocol-corporate.jpg' ),
			'caption'     => 'Valorisez l\'image de votre institution : accueil personnalisé des dirigeants, signalétique dorée, coordination des prises de parole et réception corporate sans accroc.',
			'location'    => 'Centre de Conférences International, Yaoundé',
			'guests'      => '550 Dirigeants & Partenaires',
			'client_type' => 'Grande Entreprise & Groupe International',
			'services'    => 'Gestion des accréditations, Accueil VIP, Placement de table, Dîner de clôture',
		),
		array(
			'id'          => 6,
			'title'       => 'Direction Artistique & Planification Intégrale Sur-Mesure',
			'cat_slug'    => 'galas-officiels',
			'cat_name'    => 'Galas & Cérémonies Officielles',
			'image_url'   => jrn_asset_image_url( 'atelier-event-planning.jpg' ),
			'caption'     => 'De la première esquisse à la dernière note de musique : nous orchestrons chaque détail logistique et artistique pour vous offrir une sérénité royale absolue.',
			'location'    => 'Atelier Joyeux Royale Nuptiale, Bastos',
			'guests'      => '50 à 1 500+ Invités',
			'client_type' => 'Entreprises, Groupes & Familles',
			'services'    => 'Rétroplanning complet, Cahier des charges, Coordination prestataires & Suivi budget',
		),
	);
}
