<?php
/**
 * Routeur PHP local pour assurer les permaliens WordPress (/services-realisations/, /contact-reservation/).
 */
$uri  = urldecode( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
$file = __DIR__ . $uri;

if ( '/' !== $uri && file_exists( $file ) && ! is_dir( $file ) ) {
	return false;
}

if ( is_dir( $file ) && file_exists( rtrim( $file, '/' ) . '/index.php' ) ) {
	require rtrim( $file, '/' ) . '/index.php';
	return true;
}

$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
require __DIR__ . '/index.php';
