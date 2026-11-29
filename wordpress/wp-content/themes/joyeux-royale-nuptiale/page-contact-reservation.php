<?php
/**
 * Template Name: Contact & Réservation
 * Page 3 : Présentation de la Maison & Direction, Formulaire Interactif de Rendez-vous / Réservation, Coordonnées & Plan de Localisation.
 */
get_header();

$prefill_service = isset( $_GET['service'] ) ? sanitize_text_field( wp_unslash( $_GET['service'] ) ) : '';
$prefill_client  = isset( $_GET['client'] ) ? sanitize_text_field( wp_unslash( $_GET['client'] ) ) : '';
$prefill_event   = isset( $_GET['evenement'] ) ? sanitize_text_field( wp_unslash( $_GET['evenement'] ) ) : '';
$prefill_objet   = isset( $_GET['objet'] ) ? sanitize_text_field( wp_unslash( $_GET['objet'] ) ) : '';
$post_status     = isset( $_GET['jrn_status'] ) ? sanitize_text_field( wp_unslash( $_GET['jrn_status'] ) ) : '';
$post_ref        = isset( $_GET['jrn_ref'] ) ? sanitize_text_field( wp_unslash( $_GET['jrn_ref'] ) ) : '';
$post_msg        = isset( $_GET['jrn_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['jrn_msg'] ) ) : '';

$wa_num = preg_replace( '/[^0-9]/', '', jrn_info( 'whatsapp_number' ) );
?>

<!-- EN-TÊTE DE PAGE LUMINEUX -->
<section class="jrn-page-hero">
	<div class="jrn-container">
		<nav class="jrn-breadcrumb" aria-label="Fil d'Ariane">
			<a href="<?php echo esc_url( jrn_theme_page_url( 'accueil' ) ); ?>">Accueil</a>
			<span aria-hidden="true">/</span>
			<span>Contact &amp; Réservation</span>
		</nav>
		<div class="jrn-page-hero-content" data-jrn-reveal>
			<span class="jrn-section-kicker">Rendez-vous, Réservation &amp; Maison</span>
			<h1>Prenez Rendez-vous &amp; Réservez Votre Événement Royal</h1>
			<p>
				Discutez directement avec la direction de <strong><?php echo esc_html( jrn_info( 'company_name' ) ); ?></strong>. Remplissez le formulaire ci-dessous pour bloquer une date, solliciter un devis stratégique ou fixer un entretien à <strong><?php echo esc_html( jrn_info( 'address' ) ); ?></strong>.
			</p>
		</div>
	</div>
</section>

<!-- À PROPOS DE LA MAISON & DIRECTION -->
<section class="jrn-section jrn-bg-ivory">
	<div class="jrn-container jrn-about-grid">
		<div class="jrn-about-media" data-jrn-reveal>
			<figure class="jrn-framed-figure">
				<img src="<?php echo esc_url( jrn_asset_image_url( 'royal-wedding-banquet.jpg' ) ); ?>" alt="Direction artistique et excellence événementielle Joyeux Royale Nuptiale" loading="lazy" />
				<figcaption>
					<strong><?php echo esc_html( jrn_info( 'company_name' ) ); ?></strong> — Direction : <?php echo esc_html( jrn_info( 'founder_name' ) ); ?>
				</figcaption>
			</figure>
		</div>

		<div class="jrn-about-content" data-jrn-reveal data-reveal-delay="120">
			<span class="jrn-section-kicker">Notre Identité &amp; Engagement</span>
			<h2>Sous la Direction de <?php echo esc_html( jrn_info( 'founder_name' ) ); ?></h2>
			<p class="jrn-about-lead">
				<strong><?php echo esc_html( jrn_info( 'company_name' ) ); ?></strong> incarne une vision exigeante et lumineuse de l'événementiel de prestige au Cameroun : conjuguer la majesté des grands galas officiels avec la chaleur d'une hospitalité royale.
			</p>
			<p>
				Que nous accompagnions des cérémonies officielles emblématiques de l'envergure d'un <strong>Canal d'Or</strong>, des réceptions d'institutions publiques et privées, ou des mariages princiers, notre signature repose sur quatre piliers : <strong>créativité scénographique</strong>, <strong>ponctualité protocolaire</strong>, <strong>excellence culinaire</strong> et <strong>transparence totale</strong>.
			</p>
			<div class="jrn-values-strip">
				<div class="jrn-value-pill">&#10022; Écoute &amp; Conseil Stratégique</div>
				<div class="jrn-value-pill">&#10022; Équipe Pluridisciplinaire Dédiée</div>
				<div class="jrn-value-pill">&#10022; Discrétion &amp; Protocole VIP</div>
			</div>
		</div>
	</div>
</section>

<!-- FORMULAIRE INTERACTIF + COORDONNÉES & PLAN DE LOCALISATION -->
<section class="jrn-section jrn-bg-white" id="formulaire-reservation">
	<div class="jrn-container jrn-contact-layout">

		<!-- COLONNE GAUCHE : FORMULAIRE DE RÉSERVATION & RENDEZ-VOUS -->
		<div class="jrn-booking-panel" data-jrn-reveal>
			<div class="jrn-panel-header">
				<span class="jrn-section-kicker">Formulaire de Conversion Rapide</span>
				<h2>Prendre Rendez-vous ou Réserver une Date</h2>
				<p>Réponse garantie sous 24h ouvrées. Toutes vos informations restent strictement confidentielles.</p>
			</div>

			<?php if ( 'success' === $post_status ) : ?>
				<div class="jrn-alert jrn-alert-success" role="status">
					<strong>Demande enregistrée avec succès (Réf. <?php echo esc_html( $post_ref ); ?>) !</strong>
					<p>Merci pour votre confiance. L'équipe de <?php echo esc_html( jrn_info( 'founder_name' ) ); ?> vous recontactera très rapidement.</p>
				</div>
			<?php elseif ( 'error' === $post_status || 'nonce_error' === $post_status ) : ?>
				<div class="jrn-alert jrn-alert-error" role="alert">
					<strong>Attention :</strong> <?php echo esc_html( $post_msg ? $post_msg : 'Veuillez vérifier les champs obligatoires et réessayer.' ); ?>
				</div>
			<?php endif; ?>

			<div id="jrn-ajax-feedback" class="jrn-alert" hidden role="status"></div>

			<form id="jrn-booking-form" class="jrn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<?php wp_nonce_field( 'jrn_submit_booking_action', 'jrn_booking_nonce' ); ?>
				<input type="hidden" name="action" value="jrn_submit_booking" />
				<div class="jrn-honeypot" aria-hidden="true">
					<label for="jrn_website_trap">Ne pas remplir</label>
					<input type="text" id="jrn_website_trap" name="jrn_website_trap" tabindex="-1" autocomplete="off" />
				</div>

				<div class="jrn-form-row jrn-form-row-2">
					<div class="jrn-field">
						<label for="jrn_request_type">Objet de votre démarche <span class="jrn-req">*</span></label>
						<select id="jrn_request_type" name="request_type" required>
							<option value="Prendre un rendez-vous (Bureau Bastos / Visio)" <?php selected( $prefill_objet, 'rdv' ); ?>>Prendre un rendez-vous (Bureau Bastos / Visio)</option>
							<option value="Réserver une date d'événement">Réserver une date d'événement</option>
							<option value="Demander un devis sur-mesure">Demander un devis sur-mesure</option>
							<option value="Appel d'offres / Grande structure">Appel d'offres / Grande structure</option>
						</select>
					</div>

					<div class="jrn-field">
						<label for="jrn_client_type">Vous êtes <span class="jrn-req">*</span></label>
						<select id="jrn_client_type" name="client_type" required>
							<option value="Grande Structure / Institution" <?php selected( $prefill_client, 'Grande Structure / Institution' ); ?>>Grande Structure / Institution</option>
							<option value="Entreprise / Société" <?php selected( $prefill_client, 'Entreprise / Société' ); ?>>Entreprise / Société</option>
							<option value="Particulier (Mariage / Privé)" <?php selected( $prefill_client, 'Particulier (Mariage / Privé)' ); ?>>Particulier (Mariage / Privé)</option>
							<option value="Groupe / Association" <?php selected( $prefill_client, 'Groupe / Entreprise' ); ?>>Groupe / Association</option>
						</select>
					</div>
				</div>

				<div class="jrn-form-row jrn-form-row-2">
					<div class="jrn-field">
						<label for="jrn_full_name">Nom &amp; Prénom <span class="jrn-req">*</span></label>
						<input type="text" id="jrn_full_name" name="full_name" placeholder="Ex : Jean-Paul Mbarga" required />
					</div>

					<div class="jrn-field">
						<label for="jrn_organization">Structure / Entreprise / Famille</label>
						<input type="text" id="jrn_organization" name="organization" placeholder="Ex : Direction Générale / Famille..." />
					</div>
				</div>

				<div class="jrn-form-row jrn-form-row-2">
					<div class="jrn-field">
						<label for="jrn_email">Adresse Email <span class="jrn-req">*</span></label>
						<input type="email" id="jrn_email" name="email" placeholder="exemple@domaine.com" required />
					</div>

					<div class="jrn-field">
						<label for="jrn_phone">Téléphone / WhatsApp <span class="jrn-req">*</span></label>
						<input type="tel" id="jrn_phone" name="phone" placeholder="Ex : +237 6XX XX XX XX" required />
					</div>
				</div>

				<div class="jrn-form-row jrn-form-row-2">
					<div class="jrn-field">
						<label for="jrn_event_type">Type d'événement <span class="jrn-req">*</span></label>
						<select id="jrn_event_type" name="event_type" required>
							<option value="Cérémonie Officielle / Gala (type Canal d'Or)">Cérémonie Officielle / Gala (type Canal d'Or)</option>
							<option value="Mariage Royal (Traditionnel / Civil / Dîner)">Mariage Royal (Traditionnel / Civil / Dîner)</option>
							<option value="Soirée de Prestige / Anniversaire">Soirée de Prestige / Anniversaire</option>
							<option value="Conférence / Sommet / Lancement Corporate">Conférence / Sommet / Lancement Corporate</option>
							<option value="Autre événement sur-mesure">Autre événement sur-mesure</option>
						</select>
					</div>

					<div class="jrn-field">
						<label for="jrn_event_date">Date souhaitée (Événement ou RDV)</label>
						<input type="date" id="jrn_event_date" name="event_date" />
					</div>
				</div>

				<div class="jrn-form-row jrn-form-row-3">
					<div class="jrn-field">
						<label for="jrn_event_location">Lieu / Ville souhaité(e)</label>
						<input type="text" id="jrn_event_location" name="event_location" placeholder="Ex : Bastos, Palais des Congrès..." />
					</div>

					<div class="jrn-field">
						<label for="jrn_guest_count">Nombre d'invités estimé</label>
						<input type="text" id="jrn_guest_count" name="guest_count" placeholder="Ex : 250 invités" />
					</div>

					<div class="jrn-field">
						<label for="jrn_budget_range">Budget indicatif</label>
						<select id="jrn_budget_range" name="budget_range">
							<option value="À définir ensemble lors du RDV">À définir lors du RDV</option>
							<option value="Moins de 2 000 000 FCFA">Moins de 2 000 000 FCFA</option>
							<option value="2 000 000 - 5 000 000 FCFA">2 000 000 – 5 000 000 FCFA</option>
							<option value="5 000 000 - 15 000 000 FCFA">5 000 000 – 15 000 000 FCFA</option>
							<option value="Plus de 15 000 000 FCFA (Grand Gala)">+ de 15 000 000 FCFA (Grand Gala)</option>
						</select>
					</div>
				</div>

				<div class="jrn-field">
					<label>Prestations souhaitées (plusieurs choix possibles)</label>
					<div class="jrn-checkbox-grid">
						<?php
						$service_choices = array(
							'Organisation complète d\'événement',
							'Décoration des salles',
							'Restauration & Traiteur',
							'Gestion des invités & Protocole',
							'Planning & Coordination Jour J',
						);
						foreach ( $service_choices as $choice ) :
							$checked = ( $prefill_service && false !== stripos( $choice, $prefill_service ) ) || ( '' === $prefill_service && 'Organisation complète d\'événement' === $choice );
							?>
							<label class="jrn-checkbox-pill">
								<input type="checkbox" name="services_wanted[]" value="<?php echo esc_attr( $choice ); ?>" <?php checked( $checked ); ?> />
								<span><?php echo esc_html( $choice ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="jrn-field">
					<label for="jrn_message">Votre vision, thème ou précisions</label>
					<textarea id="jrn_message" name="message" rows="4" placeholder="Décrivez votre projet, vos attentes particulières, ou les créneaux qui vous conviennent pour un rendez-vous..."><?php echo $prefill_event ? esc_textarea( 'Intéressé(e) par une prestation inspirée de : ' . $prefill_event ) : ''; ?></textarea>
				</div>

				<div class="jrn-form-submit-row">
					<button type="submit" class="jrn-btn jrn-btn-gold jrn-btn-lg" id="jrn-submit-btn">
						<span>Envoyer Ma Demande &amp; Réserver</span>
						<span aria-hidden="true">&rarr;</span>
					</button>
					<span class="jrn-form-security">Enregistrement sécurisé &bull; Réponse sous 24h</span>
				</div>
			</form>
		</div>

		<!-- COLONNE DROITE : COORDONNÉES OFFICIELLES & PLAN DE LOCALISATION -->
		<aside class="jrn-info-sidebar" data-jrn-reveal data-reveal-delay="120">
			<div class="jrn-contact-card">
				<span class="jrn-section-kicker">Coordonnées Officielles</span>
				<h3>Joindre la Direction</h3>

				<div class="jrn-contact-person">
					<div class="jrn-person-avatar" aria-hidden="true">CM</div>
					<div>
						<strong><?php echo esc_html( jrn_info( 'founder_name' ) ); ?></strong>
						<span><?php echo esc_html( jrn_info( 'founder_title' ) ); ?></span>
					</div>
				</div>

				<ul class="jrn-contact-list">
					<li>
						<span class="jrn-cl-label">Entreprise</span>
						<strong><?php echo esc_html( jrn_info( 'company_name' ) ); ?></strong>
					</li>
					<li>
						<span class="jrn-cl-label">Plan de localisation</span>
						<strong><?php echo esc_html( jrn_info( 'address' ) ); ?>, <?php echo esc_html( jrn_info( 'city_country' ) ); ?></strong>
					</li>
					<li>
						<span class="jrn-cl-label">Téléphones directs</span>
						<div class="jrn-phone-links">
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_1_intl' ) ) ); ?>">&#9742; <?php echo esc_html( jrn_info( 'phone_1' ) ); ?> (<?php echo esc_html( jrn_info( 'phone_1_intl' ) ); ?>)</a>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jrn_info( 'phone_2_intl' ) ) ); ?>">&#9742; <?php echo esc_html( jrn_info( 'phone_2' ) ); ?> (<?php echo esc_html( jrn_info( 'phone_2_intl' ) ); ?>)</a>
						</div>
					</li>
					<li>
						<span class="jrn-cl-label">Email professionnel</span>
						<a href="mailto:<?php echo esc_attr( jrn_info( 'email' ) ); ?>" class="jrn-email-link"><?php echo esc_html( jrn_info( 'email' ) ); ?></a>
					</li>
					<li>
						<span class="jrn-cl-label">Horaires de réception</span>
						<span><?php echo esc_html( jrn_info( 'hours' ) ); ?></span>
					</li>
				</ul>

				<div class="jrn-sidebar-actions">
					<a href="https://wa.me/<?php echo esc_attr( $wa_num ); ?>?text=<?php echo rawurlencode( 'Bonjour Madame Cassandra Manga Lelina Tindi, je souhaite prendre rendez-vous avec Joyeux Royale Nuptiale.' ); ?>" target="_blank" rel="noopener noreferrer" class="jrn-btn jrn-btn-royal jrn-btn-full">
						Écrire sur WhatsApp (<?php echo esc_html( jrn_info( 'phone_1' ) ); ?>)
					</a>
					<a href="mailto:<?php echo esc_attr( jrn_info( 'email' ) ); ?>?subject=<?php echo rawurlencode( 'Demande de rendez-vous / devis — Joyeux Royale Nuptiale' ); ?>" class="jrn-btn jrn-btn-outline jrn-btn-full">
						Envoyer un Email Direct
					</a>
				</div>
			</div>

			<!-- PLAN DE LOCALISATION NOUVELLE ROUTE BASTOS -->
			<div class="jrn-map-card">
				<div class="jrn-map-header">
					<span class="jrn-section-kicker">Plan de Localisation</span>
					<h3><?php echo esc_html( jrn_info( 'address' ) ); ?> — Yaoundé</h3>
					<p>Quartier diplomatique &amp; résidentiel de Bastos, facilement accessible pour vos rendez-vous privés et réunions de préparation.</p>
				</div>

				<!-- Plan stylisé interactif + lien Google Maps -->
				<div class="jrn-location-visual" aria-label="Carte schématique de localisation Nouvelle Route Bastos Yaoundé">
					<svg viewBox="0 0 420 240" width="100%" height="220" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Repère Nouvelle Route Bastos, Yaoundé">
						<rect width="420" height="240" rx="14" fill="#FAF6EC"/>
						<path d="M0 165 Q 140 135, 250 115 T 420 70" stroke="#E8DEC6" stroke-width="26" fill="none"/>
						<path d="M0 165 Q 140 135, 250 115 T 420 70" stroke="#FFFFFF" stroke-width="18" fill="none"/>
						<path d="M110 0 L 185 240" stroke="#EFE6D2" stroke-width="14" fill="none"/>
						<path d="M295 0 L 245 240" stroke="#EFE6D2" stroke-width="12" fill="none"/>
						<circle cx="220" cy="118" r="46" fill="#C89D46" fill-opacity="0.14"/>
						<circle cx="220" cy="118" r="26" fill="#C89D46" fill-opacity="0.22"/>
						<path d="M220 76 C204 76 192 88 192 104 C192 125 220 150 220 150 C220 150 248 125 248 104 C248 88 236 76 220 76 Z" fill="#1A2238" stroke="#C89D46" stroke-width="3"/>
						<circle cx="220" cy="103" r="8" fill="#E5C573"/>
						<rect x="112" y="164" width="216" height="44" rx="10" fill="#FFFFFF" stroke="#DFC994" stroke-width="1.5"/>
						<text x="220" y="183" text-anchor="middle" font-family="Georgia, serif" font-size="13" font-weight="700" fill="#1A2238">Joyeux Royale Nuptiale</text>
						<text x="220" y="200" text-anchor="middle" font-family="sans-serif" font-size="10.5" fill="#7D6328">Nouvelle Route Bastos • Yaoundé</text>
						<text x="72" y="138" font-family="sans-serif" font-size="10" fill="#8B7D60" transform="rotate(-13 72 138)">Nouvelle Route Bastos</text>
					</svg>
				</div>

				<div class="jrn-map-footer">
					<a href="https://www.google.com/maps/search/?api=1&query=Nouvelle+Route+Bastos+Yaounde+Cameroun" target="_blank" rel="noopener noreferrer" class="jrn-btn jrn-btn-gold jrn-btn-full">
						Ouvrir l'Itinéraire Google Maps &rarr;
					</a>
				</div>
			</div>
		</aside>
	</div>
</section>

<?php
get_footer();
