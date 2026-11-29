<?php
/**
 * Automatic Seeder for the 3 Pages, Navigation Menu & 6 Showcase Portfolio Items.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class JRN_Seeder {

	public static function seed_all( $force = false ) {
		if ( get_option( 'jrn_seeded_v1' ) && ! $force ) {
			return;
		}

		// 1. Ensure the exact 3 WordPress Pages exist.
		$page_accueil_id = self::ensure_page(
			'accueil',
			'Accueil',
			'Organisation d\'événements prestigieux, mariages royaux, galas officiels et cérémonies d\'envergure par Joyeux Royale Nuptiale.',
			''
		);

		$page_services_id = self::ensure_page(
			'services-realisations',
			'Services & Réalisations',
			'Découvrez l\'ensemble de nos prestations (organisation, décoration des salles, restauration, gestion des invités, planification) et nos réalisations.',
			'page-services-realisations.php'
		);

		$page_contact_id = self::ensure_page(
			'contact-reservation',
			'Contact & Réservation',
			'Prenez rendez-vous avec Cassandra Manga Lelina Tindi à Nouvelle Route Bastos ou réservez votre événement en ligne.',
			'page-contact-reservation.php'
		);

		// 2. Configure Static Front Page.
		if ( $page_accueil_id ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_accueil_id );
		}

		// Store page IDs for reliable URL lookups.
		update_option(
			'jrn_page_ids',
			array(
				'accueil'  => $page_accueil_id,
				'services' => $page_services_id,
				'contact'  => $page_contact_id,
			)
		);

		// 3. Create Primary Navigation Menu with strictly the 3 pages.
		self::ensure_navigation_menu( $page_accueil_id, $page_services_id, $page_contact_id );

		// 4. Seed Portfolio Categories & 6 Realistic Example Realizations.
		self::seed_portfolio( $force );

		// 5. Pretty Permalinks.
		if ( '' === get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}

		update_option( 'jrn_seeded_v1', '1' );
	}

	private static function ensure_page( $slug, $title, $content, $template = '' ) {
		$existing = get_page_by_path( $slug );
		if ( $existing && 'trash' !== $existing->post_status ) {
			if ( '' !== $template ) {
				update_post_meta( $existing->ID, '_wp_page_template', $template );
			}
			return $existing->ID;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $content,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'menu_order'   => ( 'accueil' === $slug ? 1 : ( 'services-realisations' === $slug ? 2 : 3 ) ),
			)
		);

		if ( ! is_wp_error( $page_id ) && $page_id && '' !== $template ) {
			update_post_meta( $page_id, '_wp_page_template', $template );
		}

		return is_wp_error( $page_id ) ? 0 : $page_id;
	}

	private static function ensure_navigation_menu( $accueil_id, $services_id, $contact_id ) {
		$menu_name = 'Menu Principal Royal';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );

		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			if ( is_wp_error( $menu_id ) ) {
				return;
			}
		} else {
			$menu_id = $menu_obj->term_id;
			$items   = wp_get_nav_menu_items( $menu_id );
			if ( ! empty( $items ) ) {
				foreach ( $items as $item ) {
					wp_delete_post( $item->ID, true );
				}
			}
		}

		$pages = array(
			array( 'id' => $accueil_id, 'title' => 'Accueil', 'order' => 1 ),
			array( 'id' => $services_id, 'title' => 'Services & Réalisations', 'order' => 2 ),
			array( 'id' => $contact_id, 'title' => 'Contact & Réservation', 'order' => 3 ),
		);

		foreach ( $pages as $p ) {
			if ( $p['id'] ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $p['title'],
						'menu-item-object-id' => $p['id'],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $p['order'],
					)
				);
			}
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	private static function seed_portfolio( $force = false ) {
		$existing = get_posts(
			array(
				'post_type'      => 'jrn_portfolio',
				'post_status'    => 'any',
				'posts_per_page' => 1,
			)
		);
		if ( ! empty( $existing ) && ! $force ) {
			return;
		}
		if ( ! empty( $existing ) && $force ) {
			return; // Preserve user-edited realizations on reseed.
		}

		$categories = array(
			'galas-officiels'   => 'Galas & Cérémonies Officielles',
			'mariages-royaux'   => 'Mariages Royaux',
			'decoration-salles' => 'Décoration & Scénographie',
			'restauration-vip'  => 'Restauration & Banquets',
			'corporate-groupes' => 'Corporate & Grands Groupes',
		);

		$term_ids = array();
		foreach ( $categories as $slug => $name ) {
			$term = term_exists( $slug, 'jrn_portfolio_cat' );
			if ( ! $term ) {
				$term = wp_insert_term( $name, 'jrn_portfolio_cat', array( 'slug' => $slug ) );
			}
			if ( ! is_wp_error( $term ) ) {
				$term_ids[ $slug ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
			}
		}

		$items = array(
			array(
				'title'       => 'Gala d\'Excellence & Remise de Distinctions (Format Canal d\'Or)',
				'cat'         => 'galas-officiels',
				'location'    => 'Palais des Congrès, Yaoundé',
				'guests'      => '800 Invités VIP & Médias',
				'client_type' => 'Grande Structure & Comité Officiel',
				'services'    => 'Direction artistique, Tapis rouge, Scénographie dorée, Protocole VIP & Régie',
				'image'       => 'ceremony-canal-dor-gala.jpg',
				'caption'     => 'Mise en scène majestueuse de style Canal d\'Or : tapis rouge protocolaire, scène lumineuse dorée, gestion millimétrée des personnalités et régie sans fausse note.',
			),
			array(
				'title'       => 'Noces Impériales Or & Ivoire',
				'cat'         => 'mariages-royaux',
				'location'    => 'Hôtel Hilton / Quartier Bastos, Yaoundé',
				'guests'      => '420 Convives',
				'client_type' => 'Particuliers — Mariage Prestige',
				'services'    => 'Organisation complète, Décoration florale, Traiteur royal, Coordination Jour J',
				'image'       => 'royal-wedding-banquet.jpg',
				'caption'     => 'Un dîner de mariage royal baigné de lumière : tables nacrées, compositions d\'orchidées blanches, chaises dorées et orchestre accueillis dans une harmonie féerique.',
			),
			array(
				'title'       => 'Scénographie Palace & Architecture Florale Lumineuse',
				'cat'         => 'decoration-salles',
				'location'    => 'Résidence Prestige, Nouvelle Route Bastos',
				'guests'      => '300 Convives',
				'client_type' => 'Cérémonie Privée & Réception de Haut Rang',
				'services'    => 'Drapés de soie, Arches florales sur-mesure, Éclairage architectural chaud',
				'image'       => 'luxury-hall-decoration.jpg',
				'caption'     => 'Métamorphose complète d\'une salle en palais lumineux grâce à nos tentures ivoire, miroirs d\'allée et lustres étincelants pensés pour émerveiller dès l\'entrée.',
			),
			array(
				'title'       => 'Banquet Gastronomique & Service Champagne Royal',
				'cat'         => 'restauration-vip',
				'location'    => 'Salle des Ambassadeurs, Yaoundé',
				'guests'      => '350 Invités',
				'client_type' => 'Institution & Dîner de Gala',
				'services'    => 'Art culinaire franco-camerounais, Service à l\'assiette VIP, Sommellerie & Dressage',
				'image'       => 'royal-gourmet-catering.jpg',
				'caption'     => 'Une gastronomie événementielle d\'exception alliant saveurs raffinées, dressage sur porcelaine dorée et brigade de service formée au protocole des grands dîners.',
			),
			array(
				'title'       => 'Sommet Corporate & Soirée de Prestige Institutionnelle',
				'cat'         => 'corporate-groupes',
				'location'    => 'Centre de Conférences International, Yaoundé',
				'guests'      => '550 Dirigeants & Partenaires',
				'client_type' => 'Grande Entreprise & Groupe International',
				'services'    => 'Gestion des accréditations, Accueil VIP, Placement de table, Dîner de clôture',
				'image'       => 'vip-protocol-corporate.jpg',
				'caption'     => 'Valorisez l\'image de votre institution : accueil personnalisé des dirigeants, signalétique dorée, coordination des prises de parole et réception corporate sans accroc.',
			),
			array(
				'title'       => 'Direction Artistique & Planification Intégrale Sur-Mesure',
				'cat'         => 'galas-officiels',
				'location'    => 'Atelier Joyeux Royale Nuptiale, Bastos',
				'guests'      => 'Sur-Mesure (50 à 1 500+ Invités)',
				'client_type' => 'Entreprises, Groupes & Familles',
				'services'    => 'Rétroplanning complet, Cahier des charges, Coordination prestataires & Suivi budget',
				'image'       => 'atelier-event-planning.jpg',
				'caption'     => 'De la première esquisse à la dernière note de musique : nous orchestrons chaque détail logistique et artistique pour vous offrir une sérénité royale absolue.',
			),
		);

		foreach ( $items as $index => $item ) {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $item['title'],
					'post_content' => $item['caption'],
					'post_excerpt' => $item['caption'],
					'post_status'  => 'publish',
					'post_type'    => 'jrn_portfolio',
					'menu_order'   => $index + 1,
				)
			);

			if ( ! is_wp_error( $post_id ) && $post_id ) {
				if ( isset( $term_ids[ $item['cat'] ] ) ) {
					wp_set_object_terms( $post_id, array( $term_ids[ $item['cat'] ] ), 'jrn_portfolio_cat' );
				}
				update_post_meta( $post_id, '_jrn_caption_message', $item['caption'] );
				update_post_meta( $post_id, '_jrn_location', $item['location'] );
				update_post_meta( $post_id, '_jrn_guests', $item['guests'] );
				update_post_meta( $post_id, '_jrn_client_type', $item['client_type'] );
				update_post_meta( $post_id, '_jrn_services_included', $item['services'] );
				update_post_meta( $post_id, '_jrn_fallback_image', $item['image'] );
			}
		}
	}
}
