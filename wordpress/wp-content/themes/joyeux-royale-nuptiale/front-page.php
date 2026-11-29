<?php
/**
 * Page 1 : Accueil — Joyeux Royale Nuptiale.
 * Vitrine stratégique royale, services phares, représentations visuelles avec messages et conversion.
 */
get_header();

$services_url = jrn_theme_page_url( 'services-realisations' );
$contact_url  = jrn_theme_page_url( 'contact-reservation' );
$portfolio    = array_slice( jrn_get_portfolio_items(), 0, 6 );
?>

<!-- 1. HERO LUMINEUX & ROYAL -->
<section class="jrn-hero">
	<div class="jrn-hero-glow" aria-hidden="true"></div>
	<div class="jrn-container jrn-hero-grid">
		<div class="jrn-hero-content" data-jrn-reveal>
			<div class="jrn-eyebrow-pill">
				<span class="jrn-dot"></span>
				<span><?php echo esc_html( jrn_info( 'hero_badge' ) ); ?></span>
			</div>

			<h1 class="jrn-hero-title">
				<?php echo esc_html( jrn_info( 'hero_title' ) ); ?>
			</h1>

			<p class="jrn-hero-lead">
				<?php echo esc_html( jrn_info( 'hero_subtitle' ) ); ?>
			</p>

			<div class="jrn-hero-pillars">
				<span>&#10022; Cérémonies Officielles &amp; Galas (type Canal d'Or)</span>
				<span>&#10022; Mariages Royaux &amp; Réceptions Privées</span>
				<span>&#10022; Grandes Structures &amp; Groupes</span>
			</div>

			<div class="jrn-hero-actions">
				<a href="<?php echo esc_url( add_query_arg( 'objet', 'rdv', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold jrn-btn-lg">
					<span>Prendre Rendez-vous</span>
					<span aria-hidden="true">&rarr;</span>
				</a>
				<a href="<?php echo esc_url( $services_url ); ?>#portfolio-royal" class="jrn-btn jrn-btn-outline jrn-btn-lg">
					<span>Découvrir Nos Réalisations</span>
				</a>
			</div>

			<div class="jrn-hero-trust">
				<div class="jrn-trust-badge">
					<strong>Direction :</strong> <?php echo esc_html( jrn_info( 'founder_name' ) ); ?>
				</div>
				<div class="jrn-trust-badge">
					<strong>Ligne Directe :</strong>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_1_intl' ) ) ); ?>"><?php echo esc_html( jrn_info( 'phone_1' ) ); ?></a>
					/
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_2_intl' ) ) ); ?>"><?php echo esc_html( jrn_info( 'phone_2' ) ); ?></a>
				</div>
			</div>
		</div>

		<div class="jrn-hero-visual" data-jrn-reveal data-reveal-delay="120">
			<figure class="jrn-hero-frame">
				<div class="jrn-hero-img-wrap">
					<img src="<?php echo esc_url( jrn_asset_image_url( 'hero-royal-gala.jpg' ) ); ?>" alt="Salle de réception royale lumineuse et dorée orchestrée par Joyeux Royale Nuptiale" loading="eager" />
					<div class="jrn-hero-floating-tag">
						<span class="jrn-tag-title">Signature Royale</span>
						<span class="jrn-tag-sub">Clé-en-Main &amp; Prestige</span>
					</div>
				</div>
				<figcaption class="jrn-hero-caption">
					<div class="jrn-caption-accent"></div>
					<div>
						<strong>L'Éclat d'une Scénographie Sur-Mesure</strong>
						<p>Chaque salle est métamorphosée avec noblesse : lustres cristallins, compositions florales royales, accueil protocolaire et harmonie lumineuse pour marquer durablement vos invités.</p>
					</div>
				</figcaption>
			</figure>
		</div>
	</div>
</section>

<!-- 2. CHIFFRES CLÉS DE CRÉDIBILITÉ -->
<section class="jrn-metrics">
	<div class="jrn-container jrn-metrics-grid">
		<div class="jrn-metric-item" data-jrn-reveal>
			<div class="jrn-metric-num" data-jrn-counter="150" data-suffix="+">150+</div>
			<div class="jrn-metric-label">Événements, Galas &amp; Cérémonies Orchestrés</div>
		</div>
		<div class="jrn-metric-item" data-jrn-reveal data-reveal-delay="80">
			<div class="jrn-metric-num" data-jrn-counter="98" data-suffix="%">98%</div>
			<div class="jrn-metric-label">Satisfaction des Grandes Structures &amp; Mariés</div>
		</div>
		<div class="jrn-metric-item" data-jrn-reveal data-reveal-delay="160">
			<div class="jrn-metric-num" data-jrn-counter="1500" data-suffix="+">1 500+</div>
			<div class="jrn-metric-label">Capacité d'Accueil &amp; Gestion VIP Simultanée</div>
		</div>
		<div class="jrn-metric-item" data-jrn-reveal data-reveal-delay="240">
			<div class="jrn-metric-num" data-jrn-counter="24" data-suffix="h">24h</div>
			<div class="jrn-metric-label">Délai de Réponse &amp; Rendez-vous Stratégique</div>
		</div>
	</div>
</section>

<!-- 3. NOS 5 PÔLES D'EXPERTISE -->
<section class="jrn-section jrn-bg-ivory">
	<div class="jrn-container">
		<div class="jrn-section-header" data-jrn-reveal>
			<span class="jrn-section-kicker">Maîtrise Événementielle à 360°</span>
			<h2 class="jrn-section-title">Une Maison Unique Pour Chaque Dimension de Votre Événement</h2>
			<p class="jrn-section-subtitle">
				Fini le stress des prestataires dispersés. Joyeux Royale Nuptiale centralise la conception, l'élégance visuelle, la gastronomie, le protocole des invités et la planification millimétrée.
			</p>
		</div>

		<div class="jrn-services-overview-grid">
			<article class="jrn-card jrn-service-card" data-jrn-reveal>
				<div class="jrn-card-icon" aria-hidden="true">&#9813;</div>
				<h3>Organisation Globale d'Événements</h3>
				<p>Conception et pilotage intégral de cérémonies officielles (format Canal d'Or), galas d'entreprise, mariages royaux et soirées de prestige.</p>
				<a href="<?php echo esc_url( $services_url ); ?>#service-organisation" class="jrn-link-arrow">Explorer cette expertise &rarr;</a>
			</article>

			<article class="jrn-card jrn-service-card" data-jrn-reveal data-reveal-delay="70">
				<div class="jrn-card-icon" aria-hidden="true">&#10047;</div>
				<h3>Décoration &amp; Scénographie des Salles</h3>
				<p>Transformation lumineuse des espaces : arches florales majestueuses, drapés de soie, arts de la table dorés et éclairage architectural.</p>
				<a href="<?php echo esc_url( $services_url ); ?>#service-decoration" class="jrn-link-arrow">Explorer cette expertise &rarr;</a>
			</article>

			<article class="jrn-card jrn-service-card" data-jrn-reveal data-reveal-delay="140">
				<div class="jrn-card-icon" aria-hidden="true">&#9733;</div>
				<h3>Restauration &amp; Traiteur Royal</h3>
				<p>Banquets raffinés, cocktails dînatoires haut de gamme, mets gastronomiques locaux et internationaux servis avec élégance protocolaire.</p>
				<a href="<?php echo esc_url( $services_url ); ?>#service-restauration" class="jrn-link-arrow">Explorer cette expertise &rarr;</a>
			</article>

			<article class="jrn-card jrn-service-card" data-jrn-reveal data-reveal-delay="210">
				<div class="jrn-card-icon" aria-hidden="true">&#10070;</div>
				<h3>Gestion des Invités &amp; Protocole VIP</h3>
				<p>Invitations, accréditations digitales, accueil tapis rouge, placement stratégique des personnalités, hôtesses et fluidité des flux.</p>
				<a href="<?php echo esc_url( $services_url ); ?>#service-invites" class="jrn-link-arrow">Explorer cette expertise &rarr;</a>
			</article>

			<article class="jrn-card jrn-service-card" data-jrn-reveal data-reveal-delay="280">
				<div class="jrn-card-icon" aria-hidden="true">&#9201;</div>
				<h3>Planning &amp; Coordination Jour J</h3>
				<p>Rétroplanning précis, conduite technique son &amp; lumière, coordination des artistes, sécurité et supervision continue jusqu'au bouquet final.</p>
				<a href="<?php echo esc_url( $services_url ); ?>#service-planning" class="jrn-link-arrow">Explorer cette expertise &rarr;</a>
			</article>

			<article class="jrn-card jrn-service-card jrn-service-card-highlight" data-jrn-reveal data-reveal-delay="350">
				<div class="jrn-card-icon" aria-hidden="true">&#10022;</div>
				<h3>Votre Projet Sur-Mesure</h3>
				<p>Vous représentez une institution, une entreprise, un groupe ou vous préparez votre mariage ? Obtenez une proposition claire sous 24h.</p>
				<a href="<?php echo esc_url( $contact_url ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold jrn-btn-sm">Demander un Devis &rarr;</a>
			</article>
		</div>
	</div>
</section>

<!-- 4. REPRÉSENTATIONS ATTRACTIVES AVEC MESSAGES EN BAS DES IMAGES -->
<section class="jrn-section jrn-bg-white">
	<div class="jrn-container">
		<div class="jrn-section-header" data-jrn-reveal>
			<span class="jrn-section-kicker">Univers Visuels &amp; Réalisations</span>
			<h2 class="jrn-section-title">Des Représentations Qui Parlent d'Elles-Mêmes</h2>
			<p class="jrn-section-subtitle">
				Chaque image illustre notre standard d'exigence : lumière, grandeur, raffinement et promesse d'un souvenir impérissable pour chacun de vos invités.
			</p>
		</div>

		<div class="jrn-showcase-grid">
			<?php foreach ( $portfolio as $idx => $item ) : ?>
				<figure class="jrn-visual-card" data-jrn-reveal data-reveal-delay="<?php echo esc_attr( ( $idx % 3 ) * 90 ); ?>">
					<div class="jrn-visual-media">
						<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" />
						<span class="jrn-visual-badge"><?php echo esc_html( $item['cat_name'] ); ?></span>
						<button
							type="button"
							class="jrn-visual-zoom"
							data-jrn-open-lightbox
							data-img="<?php echo esc_url( $item['image_url'] ); ?>"
							data-title="<?php echo esc_attr( $item['title'] ); ?>"
							data-cat="<?php echo esc_attr( $item['cat_name'] ); ?>"
							data-caption="<?php echo esc_attr( $item['caption'] ); ?>"
							data-location="<?php echo esc_attr( $item['location'] ); ?>"
							data-guests="<?php echo esc_attr( $item['guests'] ); ?>"
							data-services="<?php echo esc_attr( $item['services'] ); ?>"
							aria-label="Agrandir <?php echo esc_attr( $item['title'] ); ?>">
							Aperçu &amp; Détails
						</button>
					</div>
					<figcaption class="jrn-visual-caption">
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p class="jrn-caption-message"><?php echo esc_html( $item['caption'] ); ?></p>
						<div class="jrn-caption-footer">
							<span class="jrn-caption-meta"><?php echo esc_html( $item['location'] ); ?></span>
							<a href="<?php echo esc_url( add_query_arg( 'evenement', rawurlencode( $item['title'] ), $contact_url ) ); ?>#formulaire-reservation" class="jrn-caption-cta">Réserver ce style &rarr;</a>
						</div>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>

		<div class="jrn-center-cta" data-jrn-reveal>
			<a href="<?php echo esc_url( $services_url ); ?>#portfolio-royal" class="jrn-btn jrn-btn-royal jrn-btn-lg">
				Voir Toutes Nos Réalisations &amp; Détails des Services &rarr;
			</a>
		</div>
	</div>
</section>

<!-- 5. SEGMENTATION CLIENTÈLE (GRANDES STRUCTURES, PARTICULIERS, GROUPES) -->
<section class="jrn-section jrn-bg-champagne">
	<div class="jrn-container">
		<div class="jrn-section-header" data-jrn-reveal>
			<span class="jrn-section-kicker">Positionnement Stratégique</span>
			<h2 class="jrn-section-title">À Qui S'Adresse Joyeux Royale Nuptiale ?</h2>
			<p class="jrn-section-subtitle">
				Que vous dirigiez une grande institution ou que vous prépariez le plus beau jour de votre vie, notre niveau de rigueur reste royal.
			</p>
		</div>

		<div class="jrn-audience-grid">
			<article class="jrn-audience-card" data-jrn-reveal>
				<div class="jrn-audience-tag">Institutionnel &amp; Officiers</div>
				<h3>Grandes Structures &amp; Cérémonies Type Canal d'Or</h3>
				<p>Remises de trophées, cérémonies officielles, sommets diplomatiques, galas annuels et lancements de prestige exigeant un protocole irréprochable et une forte portée médiatique.</p>
				<ul class="jrn-check-list">
					<li>Protocole tapis rouge &amp; gestion VIP / Presse</li>
					<li>Scénographie scénique &amp; habillage institutionnel</li>
					<li>Restauration de haut standing &amp; régie minutée</li>
				</ul>
				<a href="<?php echo esc_url( add_query_arg( 'client', 'Grande Structure / Institution', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-outline jrn-btn-full">Planifier un Gala / Cérémonie</a>
			</article>

			<article class="jrn-audience-card jrn-audience-featured" data-jrn-reveal data-reveal-delay="100">
				<div class="jrn-audience-tag">Excellence Privée</div>
				<h3>Particuliers &amp; Mariages Royaux</h3>
				<p>Mariages civils, religieux et traditionnels, réceptions princières, anniversaires marquants et dîners familiaux d'exception où chaque émotion est sublimée sans stress.</p>
				<ul class="jrn-check-list">
					<li>Direction artistique or, ivoire ou sur-mesure</li>
					<li>Traiteur gastronomique &amp; service aux tables</li>
					<li>Accompagnement personnalisé jusqu'à l'aube</li>
				</ul>
				<a href="<?php echo esc_url( add_query_arg( 'client', 'Particulier (Mariage / Privé)', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold jrn-btn-full">Réserver Mon Mariage / Cérémonie</a>
			</article>

			<article class="jrn-audience-card" data-jrn-reveal data-reveal-delay="200">
				<div class="jrn-audience-tag">Collectifs &amp; Corporate</div>
				<h3>Groupes, Entreprises &amp; Associations</h3>
				<p>Soirées de gala corporatives, conventions, dîners de charité, jubilés d'associations et soirées thématiques réunissant collaborateurs, partenaires et invités de marque.</p>
				<ul class="jrn-check-list">
					<li>Gestion des listes d'invités &amp; plans de salle</li>
					<li>Animations musicales, sonorisation &amp; lumière</li>
					<li>Respect strict de l'enveloppe budgétaire</li>
				</ul>
				<a href="<?php echo esc_url( add_query_arg( 'client', 'Groupe / Entreprise', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-outline jrn-btn-full">Demander une Offre Groupe</a>
			</article>
		</div>
	</div>
</section>

<!-- 6. TÉMOIGNAGES & CRÉDIBILITÉ -->
<section class="jrn-section jrn-bg-white">
	<div class="jrn-container">
		<div class="jrn-section-header" data-jrn-reveal>
			<span class="jrn-section-kicker">Paroles de Confiance</span>
			<h2 class="jrn-section-title">Ils Nous Ont Confié Leurs Moments Stratégiques</h2>
		</div>

		<div class="jrn-testimonials-grid">
			<blockquote class="jrn-testimonial-card" data-jrn-reveal>
				<div class="jrn-stars" aria-label="5 étoiles sur 5">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
				<p>« Pour notre grande soirée de remise de distinctions de 600 personnes, l'équipe de Cassandra Manga Lelina Tindi a assuré un accueil protocolaire et une décoration dignes des plus grands galas internationaux. Zéro stress pour notre direction. »</p>
				<footer>
					<strong>Directrice de la Communication</strong>
					<span>Grande Structure Institutionnelle — Yaoundé</span>
				</footer>
			</blockquote>

			<blockquote class="jrn-testimonial-card" data-jrn-reveal data-reveal-delay="100">
				<div class="jrn-stars" aria-label="5 étoiles sur 5">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
				<p>« Nous rêvions d'un mariage royal lumineux et raffiné. De la salle métamorphosée en palais doré au dîner gastronomique salué par tous nos invités, Joyeux Royale Nuptiale a dépassé toutes nos attentes. »</p>
				<footer>
					<strong>Clémence &amp; Stéphane N.</strong>
					<span>Mariage Royal (420 convives) — Bastos</span>
				</footer>
			</blockquote>

			<blockquote class="jrn-testimonial-card" data-jrn-reveal data-reveal-delay="200">
				<div class="jrn-stars" aria-label="5 étoiles sur 5">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
				<p>« Leur sens du planning, la gestion des invités VIP à l'entrée et la coordination millimétrée entre traiteur, sonorisation et animation ont fait de notre soirée de gala un succès retentissant. »</p>
				<footer>
					<strong>Président du Comité d'Organisation</strong>
					<span>Gala Associatif &amp; Corporate — Cameroun</span>
				</footer>
			</blockquote>
		</div>
	</div>
</section>

<!-- 7. BANDEAU DE CONVERSION FINALE -->
<section class="jrn-cta-banner" data-jrn-reveal>
	<div class="jrn-container jrn-cta-banner-inner">
		<div class="jrn-cta-copy">
			<span class="jrn-section-kicker jrn-kicker-light">Votre Date Mérite l'Excellence</span>
			<h2>Prêt(e) à Faire de Votre Prochain Événement une Référence Royale ?</h2>
			<p>Rencontrez <strong><?php echo esc_html( jrn_info( 'founder_name' ) ); ?></strong> à <?php echo esc_html( jrn_info( 'address' ) ); ?> ou réservez votre consultation privée dès aujourd'hui.</p>
		</div>
		<div class="jrn-cta-buttons">
			<a href="<?php echo esc_url( $contact_url ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold jrn-btn-lg">
				Prendre Rendez-vous Maintenant &rarr;
			</a>
			<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_1_intl' ) ) ); ?>" class="jrn-btn jrn-btn-outline-light jrn-btn-lg">
				Appeler le <?php echo esc_html( jrn_info( 'phone_1' ) ); ?>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
