<?php
/**
 * Luminous Royal Header — Joyeux Royale Nuptiale.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'jrn-body' ); ?>>
<?php wp_body_open(); ?>

<a class="jrn-skip-link" href="#jrn-main-content">Aller au contenu principal</a>

<!-- Top Prestige Utility Bar -->
<div class="jrn-topbar">
	<div class="jrn-container jrn-topbar-inner">
		<div class="jrn-topbar-left">
			<span class="jrn-topbar-item">
				<span class="jrn-dot"></span>
				<strong><?php echo esc_html( jrn_info( 'address' ) ); ?></strong>, <?php echo esc_html( jrn_info( 'city_country' ) ); ?>
			</span>
			<span class="jrn-topbar-sep" aria-hidden="true">•</span>
			<span class="jrn-topbar-item">Direction : <strong><?php echo esc_html( jrn_info( 'founder_name' ) ); ?></strong></span>
		</div>
		<div class="jrn-topbar-right">
			<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_1_intl' ) ) ); ?>" class="jrn-topbar-link">
				Tél. <?php echo esc_html( jrn_info( 'phone_1' ) ); ?>
			</a>
			<span class="jrn-topbar-sep" aria-hidden="true">/</span>
			<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_2_intl' ) ) ); ?>" class="jrn-topbar-link">
				<?php echo esc_html( jrn_info( 'phone_2' ) ); ?>
			</a>
			<span class="jrn-topbar-sep" aria-hidden="true">•</span>
			<a href="mailto:<?php echo esc_attr( jrn_info( 'email' ) ); ?>" class="jrn-topbar-link">
				<?php echo esc_html( jrn_info( 'email' ) ); ?>
			</a>
		</div>
	</div>
</div>

<!-- Sticky Luminous Royal Header -->
<header class="jrn-header" id="jrn-site-header">
	<div class="jrn-container jrn-header-inner">
		<a href="<?php echo esc_url( jrn_theme_page_url( 'accueil' ) ); ?>" class="jrn-brand" aria-label="<?php echo esc_attr( jrn_info( 'company_name' ) ); ?>">
			<span class="jrn-brand-emblem"><?php echo jrn_crown_svg( 36 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="jrn-brand-text">
				<span class="jrn-brand-name"><?php echo esc_html( jrn_info( 'company_name' ) ); ?></span>
				<span class="jrn-brand-tag">Événementiel Royal &amp; Prestige</span>
			</span>
		</a>

		<nav class="jrn-nav" aria-label="Navigation principale">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'jrn-nav-list',
						'depth'          => 1,
						'fallback_cb'    => 'jrn_fallback_primary_menu',
					)
				);
			} else {
				jrn_fallback_primary_menu();
			}
			?>
		</nav>

		<div class="jrn-header-actions">
			<a href="<?php echo esc_url( add_query_arg( 'objet', 'rdv', jrn_theme_page_url( 'contact-reservation' ) ) ); ?>" class="jrn-btn jrn-btn-gold jrn-btn-sm">
				<span>Prendre Rendez-vous</span>
				<span aria-hidden="true">&rarr;</span>
			</a>
			<button class="jrn-mobile-toggle" id="jrn-mobile-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="jrn-mobile-drawer">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div class="jrn-mobile-drawer" id="jrn-mobile-drawer" hidden>
		<div class="jrn-container jrn-mobile-drawer-inner">
			<?php jrn_fallback_primary_menu(); ?>
			<div class="jrn-mobile-cta">
				<a href="<?php echo esc_url( jrn_theme_page_url( 'contact-reservation' ) ); ?>" class="jrn-btn jrn-btn-gold jrn-btn-full">
					Réserver / Prendre Rendez-vous
				</a>
				<div class="jrn-mobile-contact">
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_1_intl' ) ) ); ?>"><?php echo esc_html( jrn_info( 'phone_1' ) ); ?></a>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_2_intl' ) ) ); ?>"><?php echo esc_html( jrn_info( 'phone_2' ) ); ?></a>
					<a href="mailto:<?php echo esc_attr( jrn_info( 'email' ) ); ?>"><?php echo esc_html( jrn_info( 'email' ) ); ?></a>
				</div>
			</div>
		</div>
	</div>
</header>

<main id="jrn-main-content" class="jrn-main">
