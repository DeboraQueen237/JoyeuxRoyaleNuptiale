# Guide Complet : Tests, Intégration et Utilisation — Joyeux Royale Nuptiale

Bienvenue dans le guide officiel de votre site web WordPress **Joyeux Royale Nuptiale**. Ce document a été conçu spécialement pour vous permettre de **visualiser, tester, personnaliser et mettre en ligne** votre site professionnel même si vous n'avez jamais utilisé WordPress auparavant.

---

## 1. Identité & Architecture du Site (3 Pages Stratégiques)

Le site est déjà entièrement installé, configuré en français (`fr_FR`) et optimisé pour le marketing digital et le référencement (SEO + Schema.org `EventPlanner`).

### Informations intégrées :
- **Entreprise :** Joyeux Royale Nuptiale
- **Responsable / Fondatrice :** Cassandra Manga Lelina Tindi
- **Email professionnel :** `royalnuptiale237@yahoo.com`
- **Localisation :** Nouvelle Route Bastos, Yaoundé, Cameroun
- **Téléphones / WhatsApp :** `671 69 10 42` (`+237 671 69 10 42`) et `656 45 23 12` (`+237 656 45 23 12`)

### Vos 3 pages WordPress :
1. **Page 1 — `Accueil` (`/`)**
   - Hero lumineux et royal avec double appel à l'action (*Prendre Rendez-vous* & *Découvrir Nos Réalisations*).
   - Bandeau de crédibilité avec compteurs animés.
   - Aperçu des **5 Pôles de Services** (Organisation, Décoration des salles, Restauration, Gestion des invités & Protocole, Planning & Coordination).
   - **Représentations visuelles avec messages persuasifs en bas de chaque image**.
   - Segmentation claire : *Grandes Structures & Cérémonies Type Canal d'Or*, *Particuliers & Mariages Royaux*, *Groupes & Entreprises*.
   - Témoignages clients + bandeau de conversion final.
2. **Page 2 — `Services & Réalisations` (`/services-realisations/`)**
   - Présentation détaillée de chacun des 5 pôles avec boutons de réservation directe pré-remplis.
   - **Portfolio interactif filtrable par catégorie** (*Galas & Cérémonies Officielles*, *Mariages Royaux*, *Décoration & Scénographie*, *Restauration & Banquets*, *Corporate & Grands Groupes*) avec **messages descriptifs sous chaque image** et **visionneuse Lightbox** au clic.
   - Méthode d'accompagnement en 4 étapes + FAQ interactive (accordéon).
3. **Page 3 — `Contact & Réservation` (`/contact-reservation/`)**
   - Présentation de la maison et de la direction (**Cassandra Manga Lelina Tindi**).
   - **Formulaire interactif de prise de rendez-vous & réservation d'événement** (envoi instantané AJAX + sauvegarde en base de données WordPress + récapitulatif WhatsApp en 1 clic).
   - Coordonnées cliquables (`tel:`, `mailto:`, WhatsApp) et **plan de localisation Nouvelle Route Bastos**.

---

## 2. Comment Visualiser et Tester le Site Immédiatement (En 1 Clic)

Le projet inclut une base de données locale autonome (SQLite) prête à l'emploi. Aucun paramétrage complexe n'est nécessaire pour le lancement :

1. Ouvrez le dossier du projet : `c:\Users\USER\Desktop\joyeux royale nuptiale`
2. Double-cliquez sur le fichier **`LANCER_SITE_LOCAL.bat`**.
3. Une fenêtre noire de serveur local s'ouvre et votre navigateur démarre automatiquement sur :
   - **Site public :** `http://127.0.0.1:8080/`
   - **Espace d'administration WordPress :** `http://127.0.0.1:8080/wp-admin/`

### Identifiants d'administration locaux (à changer avant mise en ligne !) :
- **Identifiant :** `cassandra`
- **Mot de passe :** `RoyaleNuptiale#2026`

> **Important :** Tant que vous naviguez sur le site local, laissez la fenêtre noire ouverte. Pour arrêter le serveur local, fermez simplement cette fenêtre (ou appuyez sur `Ctrl+C`).

---

## 3. Plan de Tests Manuel (Vérification Complète Pas à Pas)

Effectuez ces vérifications après avoir lancé `LANCER_SITE_LOCAL.bat` :

1. **Navigation & Liens (3 Pages) :**
   - Vérifiez que le menu en haut affiche exactement : **Accueil**, **Services & Réalisations**, **Contact & Réservation**, plus le bouton doré **Prendre Rendez-vous**.
   - Naviguez entre les 3 pages et vérifiez que les URLs fonctionnent (`/`, `/services-realisations/`, `/contact-reservation/`).
2. **Design, Animations & Images :**
   - Faites défiler la page d'Accueil : vérifiez l'apparition fluide des sections, l'animation des compteurs (`150+`, `98%`, `1 500+`, `24h`), et la présence d'un **message clair sous chaque image**.
3. **Portfolio Interactif & Lightbox (Page 2) :**
   - Cliquez sur les filtres (*Mariages Royaux*, *Galas & Cérémonies Officielles*, etc.) pour vérifier le filtrage instantané.
   - Cliquez sur le bouton **Voir en Grand** d'une réalisation : vérifiez l'ouverture de la fenêtre d'aperçu avec son message et le bouton *Organiser un événement similaire*.
   - Cliquez sur les questions de la **FAQ** pour vérifier l'ouverture/fermeture des réponses.
4. **Formulaire de Rendez-vous & Réservation (Page 3) :**
   - Remplissez le formulaire (Nom, Email, Téléphone, Type d'événement, Services souhaités) et cliquez sur **Envoyer Ma Demande & Réserver**.
   - Vérifiez le message de confirmation affichant un numéro de référence (`JRN-2026-XXXX`) et le bouton WhatsApp.
   - Connectez-vous ensuite à `http://127.0.0.1:8080/wp-admin/` puis cliquez dans le menu de gauche sur **Joyeux Royale &rarr; Réservations & RDV** : votre demande de test y apparaît immédiatement !
5. **Responsive (Mobile & Tablette) :**
   - Sur Chrome/Edge, appuyez sur `F12`, puis sur l'icône Mobile/Tablette (`Ctrl+Shift+M`) : vérifiez que le menu hamburger fonctionne et qu'aucun texte ne déborde.

---

## 4. Guide d'Utilisation Débutant WordPress (Gérer Votre Site Sans Coder)

Une fois connecté à `http://127.0.0.1:8080/wp-admin/` :

### A. Consulter et gérer les rendez-vous & réservations
1. Dans le menu de gauche, cliquez sur **Joyeux Royale &rarr; Réservations & RDV**.
2. Chaque demande reçue affiche le client, sa structure, ses coordonnées, la date souhaitée et les prestations demandées.
3. Utilisez la liste déroulante **Statut** (*Nouveau*, *RDV Planifié*, *Devis Envoyé*, *Confirmé*, *Archivé*) puis cliquez sur **Enregistrer**.

### B. Remplacer les images d'exemple par vos vraies photos
1. Dans le menu de gauche, cliquez sur **Réalisations &rarr; Toutes les réalisations**.
2. Cliquez sur la réalisation à modifier (ou cliquez sur **Ajouter une réalisation** pour en créer une nouvelle).
3. Saisissez le **Titre**, choisissez la **Catégorie** à droite (ex. *Galas & Cérémonies Officielles*, *Mariages Royaux*), renseignez le bloc **"Détails de la Réalisation & Message sous l'image"** (Lieu, Invités, Prestations, Message attractif affiché sous la photo).
4. En bas à droite, cliquez sur **Définir l'image mise en avant** pour téléverser votre propre photographie réelle, puis cliquez sur **Mettre à jour / Publier**.
5. Votre vraie photo remplacera automatiquement l'image d'exemple sur l'Accueil et sur la page Services & Réalisations !

### C. Modifier vos téléphones, email, adresse ou textes du Hero
1. Dans le menu de gauche, cliquez sur **Joyeux Royale &rarr; Infos Entreprise**.
2. Modifiez n'importe quel champ (téléphones, email, adresse, horaires, grand titre d'accueil) puis cliquez sur **Enregistrer les modifications**.

---

## 5. Guide d'Intégration (XAMPP & Mise en Ligne Réelle)

### Option 1 : Utiliser avec XAMPP (Apache en local)
1. Exécutez `deploy\INSTALLER_DANS_XAMPP.bat` (copie le site dans `C:\xampp\htdocs\joyeux-royale-nuptiale`).
2. Lancez **XAMPP Control Panel** et démarrez **Apache**.
3. Ouvrez `http://localhost/joyeux-royale-nuptiale/`.

### Option 2 : Déployer sur un hébergement web professionnel (OVH, Hostinger, LWS, cPanel...)
Deux méthodes simples s'offrent à vous :

- **Méthode A (Recommandée sur un WordPress vierge chez votre hébergeur) :**
  1. Installez WordPress en 1 clic chez votre hébergeur avec une base de données MySQL.
  2. Dans l'admin WordPress en ligne, allez dans **Apparence &rarr; Thèmes &rarr; Ajouter &rarr; Téléverser un thème** et importez le fichier :
     `dist/joyeux-royale-nuptiale-theme.zip`, puis activez-le.
  3. Allez dans **Extensions &rarr; Ajouter &rarr; Téléverser une extension** et importez le fichier :
     `dist/jrn-evenementiel-plugin.zip`, puis activez-le.
  4. Le plugin crée automatiquement vos **3 pages**, le **menu principal**, les **coordonnées de l'entreprise** et les **6 réalisations d'exemple**.
  5. Dans **Réglages &rarr; Permaliens**, choisissez **Titre de la publication** et enregistrez.

- **Méthode B (Transfert complet FTP + MySQL) :**
  1. Utilisez l'exemple fourni dans `deploy/wp-config-mysql-exemple.php` en renseignant vos identifiants MySQL d'hébergement.
  2. Transférez le contenu de `wordpress/` via FileZilla (en supprimant `wp-content/db.php` si vous passez sur MySQL), puis activez le thème et l'extension dans `wp-admin`.

### Bonnes pratiques avant la mise en ligne publique :
- Changez le mot de passe administrateur dans **Utilisateurs &rarr; Profil**.
- Créez une adresse email professionnelle liée à votre domaine ou configurez une extension SMTP (ex. *WP Mail SMTP*) si votre hébergeur bloque `wp_mail()` par défaut, afin que chaque réservation arrive instantanément dans `royalnuptiale237@yahoo.com`.
- Soumettez votre sitemap (`/wp-sitemap.xml`) dans **Google Search Console** pour accélérer le référencement sur Yaoundé et le Cameroun.
