<?php
/**
 * Plugin Name:       Joyeux Royale Nuptiale — Gestion Événementielle
 * Plugin URI:        https://joyeuxroyale.cm
 * Description:       Gestion complète pour Joyeux Royale Nuptiale : Réalisations (Portfolio), Réservations & Rendez-vous, Paramètres de l'entreprise, SEO Schema.org et initialisation automatique des 3 pages stratégiques.
 * Version:           1.0.0
 * Author:            Joyeux Royale Nuptiale (Cassandra Manga Lelina Tindi)
 * Text Domain:       jrn-evenementiel
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JRN_PLUGIN_VERSION', '1.0.0' );
define( 'JRN_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'JRN_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once JRN_PLUGIN_DIR . 'includes/class-jrn-post-types.php';
require_once JRN_PLUGIN_DIR . 'includes/class-jrn-bookings.php';
require_once JRN_PLUGIN_DIR . 'includes/class-jrn-admin.php';
require_once JRN_PLUGIN_DIR . 'includes/class-jrn-seo.php';
require_once JRN_PLUGIN_DIR . 'includes/class-jrn-seeder.php';

/**
 * Default company settings for Joyeux Royale Nuptiale.
 */
function jrn_default_settings() {
	return array(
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
}

/**
 * Retrieve a company setting with clean fallback.
 */
function jrn_get_setting( $key, $default = '' ) {
	$defaults = jrn_default_settings();
	$saved    = get_option( 'jrn_company_settings', array() );
	if ( is_array( $saved ) && isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
		return $saved[ $key ];
	}
	if ( isset( $defaults[ $key ] ) ) {
		return $defaults[ $key ];
	}
	return $default;
}

/**
 * Plugin activation hook: create booking table, default settings, CPT flush, and seed 3 pages + portfolio.
 */
function jrn_plugin_activate() {
	JRN_Bookings::create_table();
	if ( false === get_option( 'jrn_company_settings' ) ) {
		update_option( 'jrn_company_settings', jrn_default_settings() );
	}
	JRN_Post_Types::register();
	JRN_Seeder::seed_all();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'jrn_plugin_activate' );

/**
 * Ensure DB table and initial content exist even when activated programmatically.
 */
function jrn_bootstrap_plugin() {
	JRN_Post_Types::init();
	JRN_Bookings::init();
	JRN_Admin::init();
	JRN_SEO::init();

	if ( ! get_option( 'jrn_db_table_created' ) ) {
		JRN_Bookings::create_table();
		update_option( 'jrn_db_table_created', '1' );
	}
	if ( false === get_option( 'jrn_company_settings' ) ) {
		update_option( 'jrn_company_settings', jrn_default_settings() );
	}
	if ( ! get_option( 'jrn_seeded_v1' ) ) {
		JRN_Seeder::seed_all();
	}
}
add_action( 'init', 'jrn_bootstrap_plugin', 5 );

/**
 * Re-bind navigation menu & flush permalinks if user activates the theme after the plugin.
 */
function jrn_on_switch_theme() {
	if ( class_exists( 'JRN_Seeder' ) ) {
		JRN_Seeder::seed_all( true );
		flush_rewrite_rules();
	}
}
add_action( 'after_switch_theme', 'jrn_on_switch_theme' );
