<?php
/**
 * Custom Post Type & Taxonomy for Portfolio Realizations (Réalisations).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class JRN_Post_Types {

	public static function init() {
		self::register();
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post_jrn_portfolio', array( __CLASS__, 'save_meta' ) );
	}

	public static function register() {
		register_taxonomy(
			'jrn_portfolio_cat',
			array( 'jrn_portfolio' ),
			array(
				'labels'            => array(
					'name'          => 'Catégories de Réalisations',
					'singular_name' => 'Catégorie',
					'menu_name'     => 'Catégories',
					'add_new_item'  => 'Ajouter une catégorie',
				),
				'public'            => true,
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'categorie-realisation' ),
			)
		);

		register_post_type(
			'jrn_portfolio',
			array(
				'labels'              => array(
					'name'               => 'Réalisations (Portfolio)',
					'singular_name'      => 'Réalisation',
					'menu_name'          => 'Réalisations',
					'add_new'            => 'Ajouter une réalisation',
					'add_new_item'       => 'Nouvelle réalisation',
					'edit_item'          => 'Modifier la réalisation',
					'view_item'          => 'Voir la réalisation',
					'all_items'          => 'Toutes les réalisations',
					'search_items'       => 'Rechercher une réalisation',
					'not_found'          => 'Aucune réalisation trouvée.',
				),
				'public'              => true,
				'has_archive'         => false,
				'publicly_queryable'  => true,
				'show_in_rest'        => true,
				'menu_icon'           => 'dashicons-awards',
				'menu_position'       => 26,
				'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
				'taxonomies'          => array( 'jrn_portfolio_cat' ),
				'rewrite'             => array( 'slug' => 'realisation' ),
			)
		);
	}

	public static function add_meta_boxes() {
		add_meta_box(
			'jrn_portfolio_details',
			'Détails de la Réalisation & Message sous l\'image',
			array( __CLASS__, 'render_meta_box' ),
			'jrn_portfolio',
			'normal',
			'high'
		);
	}

	public static function render_meta_box( $post ) {
		wp_nonce_field( 'jrn_portfolio_meta_save', 'jrn_portfolio_meta_nonce' );
		$location    = get_post_meta( $post->ID, '_jrn_location', true );
		$guests      = get_post_meta( $post->ID, '_jrn_guests', true );
		$client_type = get_post_meta( $post->ID, '_jrn_client_type', true );
		$services    = get_post_meta( $post->ID, '_jrn_services_included', true );
		$caption_msg = get_post_meta( $post->ID, '_jrn_caption_message', true );
		$image_file  = get_post_meta( $post->ID, '_jrn_fallback_image', true );
		?>
		<table class="form-table">
			<tr>
				<th><label for="jrn_caption_message">Message attractif affiché sous l'image</label></th>
				<td>
					<textarea id="jrn_caption_message" name="jrn_caption_message" rows="3" class="large-text"><?php echo esc_textarea( $caption_msg ); ?></textarea>
					<p class="description">Ce message apparaît directement en bas de la photographie sur le site pour séduire vos visiteurs.</p>
				</td>
			</tr>
			<tr>
				<th><label for="jrn_location">Lieu / Ville</label></th>
				<td><input type="text" id="jrn_location" name="jrn_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text" placeholder="Ex : Palais des Congrès, Yaoundé" /></td>
			</tr>
			<tr>
				<th><label for="jrn_guests">Capacité / Nombre d'invités</label></th>
				<td><input type="text" id="jrn_guests" name="jrn_guests" value="<?php echo esc_attr( $guests ); ?>" class="regular-text" placeholder="Ex : 450 Invités VIP" /></td>
			</tr>
			<tr>
				<th><label for="jrn_client_type">Type de client</label></th>
				<td><input type="text" id="jrn_client_type" name="jrn_client_type" value="<?php echo esc_attr( $client_type ); ?>" class="regular-text" placeholder="Ex : Grande Structure / Cérémonie Officielle" /></td>
			</tr>
			<tr>
				<th><label for="jrn_services_included">Prestations réalisées</label></th>
				<td><input type="text" id="jrn_services_included" name="jrn_services_included" value="<?php echo esc_attr( $services ); ?>" class="large-text" placeholder="Ex : Scénographie, Décoration, Restauration, Protocole VIP" /></td>
			</tr>
			<tr>
				<th><label for="jrn_fallback_image">Image d'exemple (si aucune image mise en avant)</label></th>
				<td><input type="text" id="jrn_fallback_image" name="jrn_fallback_image" value="<?php echo esc_attr( $image_file ); ?>" class="regular-text" /></td>
			</tr>
		</table>
		<?php
	}

	public static function save_meta( $post_id ) {
		if ( ! isset( $_POST['jrn_portfolio_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jrn_portfolio_meta_nonce'] ) ), 'jrn_portfolio_meta_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = array(
			'jrn_caption_message'   => '_jrn_caption_message',
			'jrn_location'          => '_jrn_location',
			'jrn_guests'            => '_jrn_guests',
			'jrn_client_type'       => '_jrn_client_type',
			'jrn_services_included' => '_jrn_services_included',
			'jrn_fallback_image'    => '_jrn_fallback_image',
		);

		foreach ( $fields as $input_key => $meta_key ) {
			if ( isset( $_POST[ $input_key ] ) ) {
				$value = ( 'jrn_caption_message' === $input_key )
					? sanitize_textarea_field( wp_unslash( $_POST[ $input_key ] ) )
					: sanitize_text_field( wp_unslash( $_POST[ $input_key ] ) );
				update_post_meta( $post_id, $meta_key, $value );
			}
		}
	}
}
