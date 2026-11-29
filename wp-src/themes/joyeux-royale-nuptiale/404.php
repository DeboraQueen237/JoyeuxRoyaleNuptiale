<?php
/**
 * 404 Page — Joyeux Royale Nuptiale.
 */
get_header();
?>
<section class="jrn-page-hero">
	<div class="jrn-container">
		<div class="jrn-page-hero-content" style="text-align:center;margin:0 auto;">
			<span class="jrn-section-kicker">Page Introuvable</span>
			<h1>Cette Page N'Existe Pas Ou a Été Déplacée</h1>
			<p>Retrouvez l'ensemble de nos services, réalisations et notre formulaire de rendez-vous depuis nos 3 pages principales.</p>
			<div class="jrn-page-hero-nav" style="justify-content:center;">
				<a href="<?php echo esc_url( jrn_theme_page_url( 'accueil' ) ); ?>" class="jrn-btn jrn-btn-gold">Retour à l'Accueil</a>
				<a href="<?php echo esc_url( jrn_theme_page_url( 'services-realisations' ) ); ?>" class="jrn-btn jrn-btn-outline">Services &amp; Réalisations</a>
				<a href="<?php echo esc_url( jrn_theme_page_url( 'contact-reservation' ) ); ?>" class="jrn-btn jrn-btn-royal">Contact &amp; Réservation</a>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
