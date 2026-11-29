<?php
/**
 * Royal Footer, Lightbox Modal & Quick Action Bar — Joyeux Royale Nuptiale.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$wa_num = preg_replace( '/[^0-9]/', '', jrn_info( 'whatsapp_number' ) );
?>
</main><!-- #jrn-main-content -->

<footer class="jrn-footer">
	<div class="jrn-footer-gold-line"></div>
	<div class="jrn-container jrn-footer-grid">
		<div class="jrn-footer-brand">
			<div class="jrn-brand jrn-brand-footer">
				<span class="jrn-brand-emblem"><?php echo jrn_crown_svg( 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="jrn-brand-text">
					<span class="jrn-brand-name"><?php echo esc_html( jrn_info( 'company_name' ) ); ?></span>
					<span class="jrn-brand-tag">Maison Événementielle de Prestige</span>
				</span>
			</div>
			<p class="jrn-footer-desc">
				Spécialiste de l'organisation, de la scénographie royale, de la restauration gastronomique et du protocole VIP pour cérémonies officielles, galas d'envergure (type Canal d'Or), entreprises et mariages d'exception.
			</p>
			<div class="jrn-footer-founder">
				<strong>Direction :</strong> <?php echo esc_html( jrn_info( 'founder_name' ) ); ?><br>
				<span><?php echo esc_html( jrn_info( 'founder_title' ) ); ?></span>
			</div>
		</div>

		<div class="jrn-footer-col">
			<h3>Navigation</h3>
			<ul class="jrn-footer-links">
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'accueil' ) ); ?>">Accueil — Vitrine Royale</a></li>
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'services-realisations' ) ); ?>">Services &amp; Réalisations</a></li>
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'services-realisations' ) ); ?>#portfolio-royal">Galerie Portfolio</a></li>
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'contact-reservation' ) ); ?>">Contact &amp; Réservation</a></li>
			</ul>
		</div>

		<div class="jrn-footer-col">
			<h3>Nos Pôles d'Excellence</h3>
			<ul class="jrn-footer-links">
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'services-realisations' ) ); ?>#service-organisation">Organisation d'Événements &amp; Galas</a></li>
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'services-realisations' ) ); ?>#service-decoration">Décoration &amp; Scénographie des Salles</a></li>
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'services-realisations' ) ); ?>#service-restauration">Restauration &amp; Traiteur Royal</a></li>
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'services-realisations' ) ); ?>#service-invites">Gestion des Invités &amp; Protocole</a></li>
				<li><a href="<?php echo esc_url( jrn_theme_page_url( 'services-realisations' ) ); ?>#service-planning">Planification &amp; Coordination Jour J</a></li>
			</ul>
		</div>

		<div class="jrn-footer-col">
			<h3>Coordonnées Directes</h3>
			<ul class="jrn-footer-contact">
				<li>
					<span class="jrn-contact-label">Localisation</span>
					<strong><?php echo esc_html( jrn_info( 'address' ) ); ?>, <?php echo esc_html( jrn_info( 'city_country' ) ); ?></strong>
				</li>
				<li>
					<span class="jrn-contact-label">Téléphones &amp; WhatsApp</span>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_1_intl' ) ) ); ?>"><?php echo esc_html( jrn_info( 'phone_1_intl' ) ); ?></a>
					<br>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_2_intl' ) ) ); ?>"><?php echo esc_html( jrn_info( 'phone_2_intl' ) ); ?></a>
				</li>
				<li>
					<span class="jrn-contact-label">Courriel Officiel</span>
					<a href="mailto:<?php echo esc_attr( jrn_info( 'email' ) ); ?>"><?php echo esc_html( jrn_info( 'email' ) ); ?></a>
				</li>
				<li>
					<span class="jrn-contact-label">Horaires</span>
					<span><?php echo esc_html( jrn_info( 'hours' ) ); ?></span>
				</li>
			</ul>
			<div class="jrn-footer-actions">
				<a href="<?php echo esc_url( jrn_theme_page_url( 'contact-reservation' ) ); ?>" class="jrn-btn jrn-btn-gold jrn-btn-sm">Prendre Rendez-vous</a>
				<a href="https://wa.me/<?php echo esc_attr( $wa_num ); ?>" target="_blank" rel="noopener noreferrer" class="jrn-btn jrn-btn-outline-light jrn-btn-sm">WhatsApp Direct</a>
			</div>
		</div>
	</div>

	<div class="jrn-footer-bottom">
		<div class="jrn-container jrn-footer-bottom-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <strong><?php echo esc_html( jrn_info( 'company_name' ) ); ?></strong> — Tous droits réservés. Dirigé par <?php echo esc_html( jrn_info( 'founder_name' ) ); ?>.</p>
			<p class="jrn-footer-note">Nouvelle Route Bastos • Cérémonies Officielles, Galas, Mariages &amp; Événements Corporate</p>
		</div>
	</div>
</footer>

<!-- Floating Quick Conversion Bar -->
<div class="jrn-floating-cta" aria-label="Actions rapides">
	<a href="https://wa.me/<?php echo esc_attr( $wa_num ); ?>?text=<?php echo rawurlencode( 'Bonjour Joyeux Royale Nuptiale, je souhaite organiser un événement / prendre rendez-vous.' ); ?>" target="_blank" rel="noopener noreferrer" class="jrn-fab jrn-fab-whatsapp" title="Discuter sur WhatsApp">
		<span>WhatsApp</span>
	</a>
	<a href="<?php echo esc_url( jrn_theme_page_url( 'contact-reservation' ) ); ?>#formulaire-reservation" class="jrn-fab jrn-fab-book" title="Prendre Rendez-vous">
		<span>Réserver</span>
	</a>
</div>

<!-- Interactive Portfolio Lightbox Modal -->
<div class="jrn-lightbox" id="jrn-lightbox" hidden role="dialog" aria-modal="true" aria-labelledby="jrn-lightbox-title">
	<div class="jrn-lightbox-backdrop" data-jrn-close-lightbox></div>
	<div class="jrn-lightbox-dialog">
		<button type="button" class="jrn-lightbox-close" data-jrn-close-lightbox aria-label="Fermer l'aperçu">&times;</button>
		<div class="jrn-lightbox-media">
			<img src="" alt="" id="jrn-lightbox-img" />
		</div>
		<div class="jrn-lightbox-body">
			<span class="jrn-badge-gold" id="jrn-lightbox-cat"></span>
			<h3 id="jrn-lightbox-title"></h3>
			<p id="jrn-lightbox-caption" class="jrn-lightbox-caption"></p>
			<div class="jrn-lightbox-meta" id="jrn-lightbox-meta"></div>
			<div class="jrn-lightbox-actions">
				<a href="<?php echo esc_url( jrn_theme_page_url( 'contact-reservation' ) ); ?>#formulaire-reservation" id="jrn-lightbox-cta" class="jrn-btn jrn-btn-gold">Organiser un événement similaire &rarr;</a>
			</div>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
