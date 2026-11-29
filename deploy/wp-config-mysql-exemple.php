<?php
/**
 * Exemple de wp-config.php pour hébergement MySQL (XAMPP MySQL, cPanel, OVH, Hostinger, LWS).
 * Renommez ce fichier en wp-config.php et supprimez wp-content/db.php lors de la migration sur MySQL.
 */

define( 'DB_NAME', 'nom_de_votre_base_mysql' );
define( 'DB_USER', 'utilisateur_mysql' );
define( 'DB_PASSWORD', 'mot_de_passe_mysql' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// Remplacez ces clés via https://api.wordpress.org/secret-key/1.1/salt/ en production
define( 'AUTH_KEY',         'remplacez-par-cle-unique-1' );
define( 'SECURE_AUTH_KEY',  'remplacez-par-cle-unique-2' );
define( 'LOGGED_IN_KEY',    'remplacez-par-cle-unique-3' );
define( 'NONCE_KEY',        'remplacez-par-cle-unique-4' );
define( 'AUTH_SALT',        'remplacez-par-sel-unique-1' );
define( 'SECURE_AUTH_SALT', 'remplacez-par-sel-unique-2' );
define( 'LOGGED_IN_SALT',   'remplacez-par-sel-unique-3' );
define( 'NONCE_SALT',       'remplacez-par-sel-unique-4' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
