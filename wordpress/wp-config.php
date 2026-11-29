<?php
/**
 * Configuration WordPress locale autonome pour Joyeux Royale Nuptiale.
 * Fonctionne immédiatement sans configuration MySQL grâce au moteur SQLite intégré.
 */

define( 'DB_NAME', 'joyeux_royale_db' );
define( 'DB_USER', 'jrn_admin' );
define( 'DB_PASSWORD', 'JRN#Royale2026!Bastos' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'jrn-bastos-yaounde-royal-auth-key-2026-9a8f7d6c5b4a' );
define( 'SECURE_AUTH_KEY',  'jrn-bastos-yaounde-secure-auth-key-2026-1c2d3e4f5a6b' );
define( 'LOGGED_IN_KEY',    'jrn-bastos-yaounde-logged-in-key-2026-7f8e9d0c1b2a' );
define( 'NONCE_KEY',        'jrn-bastos-yaounde-nonce-key-2026-3b4c5d6e7f8a9b0c' );
define( 'AUTH_SALT',        'jrn-bastos-yaounde-auth-salt-2026-5e6f7a8b9c0d1e2f' );
define( 'SECURE_AUTH_SALT', 'jrn-bastos-yaounde-secure-salt-2026-4d5e6f7a8b9c0d1e' );
define( 'LOGGED_IN_SALT',   'jrn-bastos-yaounde-logged-salt-2026-2a3b4c5d6e7f8a9b' );
define( 'NONCE_SALT',       'jrn-bastos-yaounde-nonce-salt-2026-8c9d0e1f2a3b4c5d' );

$table_prefix = 'wp_';

if ( isset( $_SERVER['HTTP_HOST'] ) && ! empty( $_SERVER['HTTP_HOST'] ) ) {
	$jrn_scheme   = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
	$jrn_host     = $_SERVER['HTTP_HOST'];
	$jrn_doc_root = isset( $_SERVER['DOCUMENT_ROOT'] ) ? str_replace( '\\', '/', realpath( $_SERVER['DOCUMENT_ROOT'] ) ) : '';
	$jrn_wp_dir   = str_replace( '\\', '/', realpath( __DIR__ ) );
	$jrn_subpath  = '';
	if ( $jrn_doc_root && $jrn_wp_dir && 0 === stripos( $jrn_wp_dir, $jrn_doc_root ) ) {
		$jrn_subpath = rtrim( substr( $jrn_wp_dir, strlen( $jrn_doc_root ) ), '/' );
	}
	define( 'WP_HOME', $jrn_scheme . '://' . $jrn_host . $jrn_subpath );
	define( 'WP_SITEURL', $jrn_scheme . '://' . $jrn_host . $jrn_subpath );
}

define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
