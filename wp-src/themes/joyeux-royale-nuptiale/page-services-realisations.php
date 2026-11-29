<?php
/**
 * Template Name: Services & Réalisations
 * Page 2 : Services détaillés, Portfolio interactif filtrable avec messages sous les images, Méthode & FAQ.
 */
get_header();

$contact_url = jrn_theme_page_url( 'contact-reservation' );
$portfolio   = jrn_get_portfolio_items();

$categories = array(
	'all'               => 'Toutes les Réalisations',
	'galas-officiels'   => 'Galas & Cérémonies Officielles',
	'mariages-royaux'   => 'Mariages Royaux',
	'decoration-salles' => 'Décoration & Scénographie',
	'restauration-vip'  => 'Restauration & Banquets',
	'corporate-groupes' => 'Corporate & Grands Groupes',
);
?>

<!-- EN-TÊTE DE PAGE LUMINEUX -->
<section class="jrn-page-hero">
	<div class="jrn-container">
		<nav class="jrn-breadcrumb" aria-label="Fil d'Ariane">
			<a href="<?php echo esc_url( jrn_theme_page_url( 'accueil' ) ); ?>">Accueil</a>
			<span aria-hidden="true">/</span>
			<span>Services &amp; Réalisations</span>
		</nav>
		<div class="jrn-page-hero-content" data-jrn-reveal>
			<span class="jrn-section-kicker">Savoir-Faire &amp; Preuves Visuelles</span>
			<h1>Services d'Excellence &amp; Portfolio de Réalisations</h1>
			<p>
				De l'orchestration complète d'une cérémonie officielle prestigieuse (type <strong>Canal d'Or</strong>) à la décoration féerique d'un mariage royal : découvrez chaque dimension de notre expertise et explorez nos créations.
			</p>
			<div class="jrn-page-hero-nav">
				<a href="#poles-services" class="jrn-btn jrn-btn-outline">Nos 5 Pôles de Prestations</a>
				<a href="#portfolio-royal" class="jrn-btn jrn-btn-gold">Explorer le Portfolio</a>
			</div>
		</div>
	</div>
</section>

<!-- SERVICES DÉTAILLÉS -->
<section class="jrn-section jrn-bg-white" id="poles-services">
	<div class="jrn-container">
		<div class="jrn-section-header" data-jrn-reveal>
			<span class="jrn-section-kicker">Prestations Clé-en-Main</span>
			<h2 class="jrn-section-title">Tout Ce Que Nous Orchestrons Pour Vous</h2>
			<p class="jrn-section-subtitle">
				Chaque prestation peut être réservée à la carte ou intégrée dans un accompagnement global piloté de bout en bout par notre équipe.
			</p>
		</div>

		<div class="jrn-services-detailed-list">
			<!-- Service 1 -->
			<article class="jrn-service-row" id="service-organisation" data-jrn-reveal>
				<div class="jrn-service-row-media">
					<figure class="jrn-framed-figure">
						<img src="<?php echo esc_url( jrn_asset_image_url( 'ceremony-canal-dor-gala.jpg' ) ); ?>" alt="Organisation de cérémonie officielle et soirée de gala prestigieuse" loading="lazy" />
						<figcaption>Cérémonies officielles, galas télévisés, remises de trophées &amp; soirées de prestige.</figcaption>
					</figure>
				</div>
				<div class="jrn-service-row-body">
					<span class="jrn-service-num">01 / Pôle Stratégique</span>
					<h3>Organisation d'Événements, Galas &amp; Cérémonies Officielles</h3>
					<p>Nous concevons et pilotons des événements d'envergure nationale et privée nécessitant une image irréprochable : galas de remise de prix (format Canal d'Or), mariages princiers, cérémonies officielles, anniversaires d'entreprises et dîners diplomatiques.</p>
					<ul class="jrn-check-list">
						<li>Élaboration du concept créatif, du thème et du cahier des charges complet</li>
						<li>Sélection et négociation des lieux de réception prestige à Yaoundé et partout ailleurs</li>
						<li>Coordination de l'ensemble des prestataires techniques, artistiques et logistiques</li>
						<li>Gestion budgétaire rigoureuse et reporting transparent auprès des décideurs</li>
					</ul>
					<a href="<?php echo esc_url( add_query_arg( 'service', 'Organisation complète d\'événement', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold">Réserver l'Organisation Complète &rarr;</a>
				</div>
			</article>

			<!-- Service 2 -->
			<article class="jrn-service-row jrn-service-row-reverse" id="service-decoration" data-jrn-reveal>
				<div class="jrn-service-row-media">
					<figure class="jrn-framed-figure">
						<img src="<?php echo esc_url( jrn_asset_image_url( 'luxury-hall-decoration.jpg' ) ); ?>" alt="Décoration luxueuse de salle avec fleurs blanches et drapés dorés" loading="lazy" />
						<figcaption>Scénographie lumineuse, arches florales et métamorphose complète de vos salles.</figcaption>
					</figure>
				</div>
				<div class="jrn-service-row-body">
					<span class="jrn-service-num">02 / Pôle Esthétique</span>
					<h3>Décoration &amp; Scénographie Royale des Salles</h3>
					<p>La première impression saisit vos invités dès le seuil franchi. Nous transformons tout espace — salle des fêtes, palais des congrès, chapiteau, résidence privée ou hôtel — en un écrin lumineux, royal et harmonieux.</p>
					<ul class="jrn-check-list">
						<li>Design floral luxuriant (centres de table en hauteur, arches, compositions d'honneur)</li>
						<li>Drapés de plafond en soie ivoire, habillage scénique et tapis d'apparat rouge ou miroir</li>
						<li>Arts de la table prestige : nappages raffinés, vaisselle dorée, verrerie cristal et chaises royales</li>
						<li>Mise en lumière architecturale chaleureuse pour sublimer chaque photo et vidéo</li>
					</ul>
					<a href="<?php echo esc_url( add_query_arg( 'service', 'Décoration des salles', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold">Demander un Devis Décoration &rarr;</a>
				</div>
			</article>

			<!-- Service 3 -->
			<article class="jrn-service-row" id="service-restauration" data-jrn-reveal>
				<div class="jrn-service-row-media">
					<figure class="jrn-framed-figure">
						<img src="<?php echo esc_url( jrn_asset_image_url( 'royal-gourmet-catering.jpg' ) ); ?>" alt="Restauration événementielle haut de gamme et service champagne royal" loading="lazy" />
						<figcaption>Art culinaire sur-mesure, buffets d'exception et service VIP en gants blancs.</figcaption>
					</figure>
				</div>
				<div class="jrn-service-row-body">
					<span class="jrn-service-num">03 / Pôle Culinaire</span>
					<h3>Restauration Gastronomique &amp; Service Traiteur</h3>
					<p>Un grand événement se grave aussi dans les mémoires par l'excellence de sa table. Nos brigades culinaires proposent des menus personnalisés alliant haute gastronomie, saveurs authentiques et présentation royale.</p>
					<ul class="jrn-check-list">
						<li>Cocktails de bienvenue, mises en bouche raffinées et pyramides de champagne</li>
						<li>Dîners assis VIP à l'assiette ou grands buffets royaux abondants et esthétiques</li>
						<li>Pièces montées nuptiales, gâteaux d'apparat et bars à douceurs sur-mesure</li>
						<li>Maîtres d'hôtel et serveurs formés au service synchronisé des grands banquets</li>
					</ul>
					<a href="<?php echo esc_url( add_query_arg( 'service', 'Restauration & Traiteur', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold">Réserver le Pôle Restauration &rarr;</a>
				</div>
			</article>

			<!-- Service 4 -->
			<article class="jrn-service-row jrn-service-row-reverse" id="service-invites" data-jrn-reveal>
				<div class="jrn-service-row-media">
					<figure class="jrn-framed-figure">
						<img src="<?php echo esc_url( jrn_asset_image_url( 'vip-protocol-corporate.jpg' ) ); ?>" alt="Accueil VIP, gestion des invités et protocole événementiel" loading="lazy" />
						<figcaption>Accueil protocolaire, placement nominatif et confort irréprochable de chaque convive.</figcaption>
					</figure>
				</div>
				<div class="jrn-service-row-body">
					<span class="jrn-service-num">04 / Pôle Protocole</span>
					<h3>Gestion des Invités, Accueil &amp; Protocole VIP</h3>
					<p>Pour les grandes structures, personnalités officielles et grands mariages, la fluidité de l'accueil et la maîtrise du placement sont déterminantes. Chaque invité se sent attendu, honoré et guidé avec tact.</p>
					<ul class="jrn-check-list">
						<li>Conception des invitations, suivi des confirmations (RSVP) et listes d'accréditation</li>
						<li>Accueil tapis rouge, contrôle d'accès élégant et accompagnement des personnalités (VIP)</li>
						<li>Plans de table stratégiques, chevalets dorés et signalétique directionnelle claire</li>
						<li>Équipe d'hôtesses et agents de protocole bilingues dédiés au bien-être des convives</li>
					</ul>
					<a href="<?php echo esc_url( add_query_arg( 'service', 'Gestion des invités & Protocole', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold">Planifier la Gestion des Invités &rarr;</a>
				</div>
			</article>

			<!-- Service 5 -->
			<article class="jrn-service-row" id="service-planning" data-jrn-reveal>
				<div class="jrn-service-row-media">
					<figure class="jrn-framed-figure">
						<img src="<?php echo esc_url( jrn_asset_image_url( 'atelier-event-planning.jpg' ) ); ?>" alt="Planification événementielle, rétroplanning et coordination jour J" loading="lazy" />
						<figcaption>Rétroplanning millimétré, conduite technique et sérénité totale le Jour J.</figcaption>
					</figure>
				</div>
				<div class="jrn-service-row-body">
					<span class="jrn-service-num">05 / Pôle Pilotage</span>
					<h3>Planification, Planning &amp; Coordination Jour J</h3>
					<p>Profitez pleinement de vos invités et de vos instants d'émotion pendant que nous veillons dans les coulisses sur le minutage exact des discours, entrées, prestations artistiques et temps forts.</p>
					<ul class="jrn-check-list">
						<li>Rétroplanning de préparation semaine par semaine et feuille de route minute par minute</li>
						<li>Visites techniques préalables, coordination sonorisation, écrans LED, photo/vidéo et artistes</li>
						<li>Gestion des imprévus en coulisses avec calme, discrétion et réactivité immédiate</li>
						<li>Supervision complète du montage initial jusqu'au démontage final</li>
					</ul>
					<a href="<?php echo esc_url( add_query_arg( 'service', 'Planning & Coordination Jour J', $contact_url ) ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold">Confier Votre Planning &rarr;</a>
				</div>
			</article>
		</div>
	</div>
</section>

<!-- PORTFOLIO INTERACTIF AVEC MESSAGES SOUS LES IMAGES -->
<section class="jrn-section jrn-bg-ivory" id="portfolio-royal">
	<div class="jrn-container">
		<div class="jrn-section-header" data-jrn-reveal>
			<span class="jrn-section-kicker">Preuve par l'Image &amp; le Résultat</span>
			<h2 class="jrn-section-title">Portfolio de Nos Réalisations &amp; Scénographies</h2>
			<p class="jrn-section-subtitle">
				Filtrez par univers pour explorer nos mises en scène. Cliquez sur une réalisation pour l'agrandir et consulter les prestations mobilisées. <em>(Visuels d'illustration professionnels personnalisables à tout moment avec vos propres photographies depuis WordPress.)</em>
			</p>
		</div>

		<!-- Filtres Interactifs -->
		<div class="jrn-portfolio-filters" role="tablist" aria-label="Filtrer les réalisations" data-jrn-reveal>
			<?php foreach ( $categories as $slug => $label ) : ?>
				<button
					type="button"
					class="jrn-filter-btn<?php echo ( 'all' === $slug ) ? ' is-active' : ''; ?>"
					data-jrn-filter="<?php echo esc_attr( $slug ); ?>"
					role="tab"
					aria-selected="<?php echo ( 'all' === $slug ) ? 'true' : 'false'; ?>">
					<?php echo esc_html( $label ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<!-- Grille Portfolio -->
		<div class="jrn-showcase-grid jrn-portfolio-grid" id="jrn-portfolio-grid">
			<?php foreach ( $portfolio as $item ) : ?>
				<figure class="jrn-visual-card jrn-portfolio-card" data-category="<?php echo esc_attr( $item['cat_slug'] ); ?>" data-jrn-reveal>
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
							data-services="<?php echo esc_attr( $item['services'] ); ?>">
							Voir en Grand
						</button>
					</div>
					<figcaption class="jrn-visual-caption">
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p class="jrn-caption-message"><?php echo esc_html( $item['caption'] ); ?></p>
						<?php if ( ! empty( $item['services'] ) ) : ?>
							<p class="jrn-caption-services"><strong>Prestations :</strong> <?php echo esc_html( $item['services'] ); ?></p>
						<?php endif; ?>
						<div class="jrn-caption-footer">
							<span class="jrn-caption-meta">
								<?php echo esc_html( $item['location'] ); ?>
								<?php if ( ! empty( $item['guests'] ) ) : ?>
									&bull; <?php echo esc_html( $item['guests'] ); ?>
								<?php endif; ?>
							</span>
							<a href="<?php echo esc_url( add_query_arg( 'evenement', rawurlencode( $item['title'] ), $contact_url ) ); ?>#formulaire-reservation" class="jrn-caption-cta">Demander ce format &rarr;</a>
						</div>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- MÉTHODE EN 4 ÉTAPES -->
<section class="jrn-section jrn-bg-white">
	<div class="jrn-container">
		<div class="jrn-section-header" data-jrn-reveal>
			<span class="jrn-section-kicker">Sérénité &amp; Rigueur</span>
			<h2 class="jrn-section-title">Notre Processus d'Accompagnement en 4 Étapes</h2>
		</div>

		<div class="jrn-steps-grid">
			<div class="jrn-step-card" data-jrn-reveal>
				<span class="jrn-step-num">01</span>
				<h3>Rendez-vous &amp; Audit Stratégique</h3>
				<p>Nous écoutons votre vision, vos objectifs d'image, vos contraintes protocolaires, le nombre d'invités et votre budget.</p>
			</div>
			<div class="jrn-step-card" data-jrn-reveal data-reveal-delay="80">
				<span class="jrn-step-num">02</span>
				<h3>Scénographie &amp; Devis Détaillé</h3>
				<p>Vous recevez une proposition artistique claire, des pistes de décoration, des menus et un devis transparent sans frais cachés.</p>
			</div>
			<div class="jrn-step-card" data-jrn-reveal data-reveal-delay="160">
				<span class="jrn-step-num">03</span>
				<h3>Planification &amp; Coordination</h3>
				<p>Validation de la date, visites techniques sur site, gestion des invitations et élaboration du planning minute par minute.</p>
			</div>
			<div class="jrn-step-card" data-jrn-reveal data-reveal-delay="240">
				<span class="jrn-step-num">04</span>
				<h3>Orchestration Royale le Jour J</h3>
				<p>Notre équipe dirige l'installation, l'accueil VIP, le banquet et chaque temps fort pour un événement inoubliable.</p>
			</div>
		</div>
	</div>
</section>

<!-- FAQ STRATÉGIQUE -->
<section class="jrn-section jrn-bg-champagne">
	<div class="jrn-container jrn-faq-container">
		<div class="jrn-section-header" data-jrn-reveal>
			<span class="jrn-section-kicker">Vos Questions Fréquentes</span>
			<h2 class="jrn-section-title">Tout Savoir Avant de Réserver</h2>
		</div>

		<div class="jrn-faq-list" data-jrn-reveal>
			<div class="jrn-faq-item">
				<button type="button" class="jrn-faq-question" aria-expanded="true">
					<span>Organisez-vous à la fois des événements institutionnels de grande taille et des mariages privés ?</span>
					<span class="jrn-faq-icon" aria-hidden="true">+</span>
				</button>
				<div class="jrn-faq-answer">
					<p>Oui. Joyeux Royale Nuptiale dispose d'équipes spécialisées autant pour les grandes cérémonies officielles, remises de trophées (type Canal d'Or), galas d'entreprises et conférences jusqu'à plus de 1 500 personnes que pour les mariages royaux et réceptions familiales sur-mesure.</p>
				</div>
			</div>

			<div class="jrn-faq-item">
				<button type="button" class="jrn-faq-question" aria-expanded="false">
					<span>Peut-on solliciter uniquement la décoration ou la restauration, ou faut-il une formule complète ?</span>
					<span class="jrn-faq-icon" aria-hidden="true">+</span>
				</button>
				<div class="jrn-faq-answer" hidden>
					<p>Les deux formules sont possibles. Vous pouvez opter pour la gestion clé-en-main de A à Z ou réserver un pôle précis : décoration et scénographie des salles, traiteur &amp; restauration, gestion protocolaire des invités, ou coordination du Jour J.</p>
				</div>
			</div>

			<div class="jrn-faq-item">
				<button type="button" class="jrn-faq-question" aria-expanded="false">
					<span>Combien de temps à l'avance faut-il prendre rendez-vous et bloquer une date ?</span>
					<span class="jrn-faq-icon" aria-hidden="true">+</span>
				</button>
				<div class="jrn-faq-answer" hidden>
					<p>Pour les grands galas et mariages, nous recommandons de réserver 2 à 6 mois à l'avance afin de sécuriser les meilleures salles et créneaux. Toutefois, notre cellule réactive sait également déployer des prestations d'excellence sous délais courts après validation lors du premier rendez-vous.</p>
				</div>
			</div>

			<div class="jrn-faq-item">
				<button type="button" class="jrn-faq-question" aria-expanded="false">
					<span>Où êtes-vous situés et dans quelles zones intervenez-vous ?</span>
					<span class="jrn-faq-icon" aria-hidden="true">+</span>
				</button>
				<div class="jrn-faq-answer" hidden>
					<p>Notre bureau de réception se trouve à <strong>Nouvelle Route Bastos (Yaoundé)</strong>. Nous intervenons dans toute la ville de Yaoundé, à Douala et partout au Cameroun ainsi que pour des déplacements internationaux sur demande.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- CTA FINAL -->
<section class="jrn-cta-banner" data-jrn-reveal>
	<div class="jrn-container jrn-cta-banner-inner">
		<div class="jrn-cta-copy">
			<span class="jrn-section-kicker jrn-kicker-light">Passez à l'Action</span>
			<h2>Obtenez Votre Proposition Personnalisée Sous 24h</h2>
			<p>Expliquez-nous votre événement sur la page suivante et fixez votre rendez-vous avec Cassandra Manga Lelina Tindi.</p>
		</div>
		<div class="jrn-cta-buttons">
			<a href="<?php echo esc_url( $contact_url ); ?>#formulaire-reservation" class="jrn-btn jrn-btn-gold jrn-btn-lg">Prendre Rendez-vous / Réserver &rarr;</a>
		</div>
	</div>
</section>

<?php
get_footer();
