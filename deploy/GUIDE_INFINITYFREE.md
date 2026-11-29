# Déploiement sur InfinityFree — Joyeux Royale Nuptiale

## Pourquoi utiliser Softaculous + nos 2 packages ZIP ?
InfinityFree supprime automatiquement tout fichier `.js`/`.php` dépassant ~1 à 1,3 Mo lors d'un transfert FTP (or WordPress récent inclut des fichiers cœur comme `worker.min.js` de 13,4 Mo).
En installant WordPress directement côté serveur via **Softaculous** puis en chargeant nos deux packages sur mesure :
- `dist/joyeux-royale-nuptiale-theme.zip` (4,44 Mo — chaque image < 1,2 Mo, chaque code < 35 Ko)
- `dist/jrn-evenementiel-plugin.zip` (16 Ko)

tout s'installe proprement, sans perte de fichiers et avec une base MySQL configurée automatiquement.

---

## Étapes (10 minutes)

1. **Connectez-vous à InfinityFree** : `https://app.infinityfree.com/` (créez votre compte ou connectez-vous et validez la vérification humaine si demandée).
2. **Créez un compte d'hébergement gratuit** : choisissez un sous-domaine (ex. `joyeuxroyale.rf.gd` ou `joyeuxroyalenuptiale.epizy.com`) ou reliez votre propre nom de domaine.
3. **Installez WordPress via Softaculous** :
   - Ouvrez **Control Panel** -> **Softaculous Apps Installer** -> **WordPress** -> **Install Now**.
   - Choisissez le protocole `https://` (ou `http://` avant activation SSL), laissez le champ *In Directory* **vide**, choisissez la langue **French (`fr_FR`)**, définissez votre identifiant & mot de passe admin, puis lancez l'installation.
4. **Installez le Thème & l'Extension** :
   - Connectez-vous à `https://votre-domaine/wp-admin/`.
   - **Apparence -> Thèmes -> Ajouter -> Téléverser un thème** -> sélectionnez `dist/joyeux-royale-nuptiale-theme.zip` -> **Installer** -> **Activer**.
   - **Extensions -> Ajouter -> Téléverser une extension** -> sélectionnez `dist/jrn-evenementiel-plugin.zip` -> **Installer** -> **Activer**.
   - *(Alternative FTP si votre connexion est lente : lancez `python deploy/DEPLOYER_THEME_PLUGIN_FTP.py` avec vos identifiants FTP InfinityFree, puis activez simplement dans `wp-admin`.)*
5. **Vérification finale** :
   - L'activation de l'extension crée automatiquement les **3 pages** (`Accueil`, `Services & Réalisations`, `Contact & Réservation`), le menu principal, les coordonnées (**Cassandra Manga Lelina Tindi**, **Nouvelle Route Bastos**, **671 69 10 42 / 656 45 23 12**, **`royalnuptiale237@yahoo.com`**) et les **6 réalisations** du portfolio.
   - Allez dans **Réglages -> Permaliens**, sélectionnez **Titre de la publication**, puis cliquez sur **Enregistrer les modifications**.
   - Supprimez l'article par défaut « Bonjour tout le monde ! » et la « Page d'exemple » si Softaculous les a créés.
   - *(Optionnel)* Activez un certificat SSL gratuit depuis **InfinityFree Client Area -> Free SSL Certificates**.
