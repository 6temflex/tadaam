# HANDOFFS.md — État du projet & Continuité multi-postes

**Dernière mise à jour :** 25/12/2026  
**Branche / Environnement :** Développement (`moteur-cadeaux` + thème `tadaam`)  
**Statut global :** Phases 0, 1A, 1B (B2C + B2B + Planche 2 Pro + `19/19b` Validation Boutique + Modération Front), **Phase 2 (Affiliation V2, CPT `commande`, Stripe Connect & Mode Démo)**, **Phase 3 (Rappels WP-CLI J-15/J-7 + CRON actif)** et **Point 3 (Politique de confidentialité RGPD publiée + correctif warning `reseller`)** livrés et déployés. Seule la configuration des clés Stripe Connect reste à effectuer.

---

## 1. Ce qui est TERMINÉ et VALIDÉ

### Phase 0 — Stabilisation, Sécurité & Compatibilité PHP 8.5
- **Nettoyage racine :** suppression du dossier obsolète `classes_a_traiter/` (archive V0 déjà intégrée dans `plugins/moteur-cadeaux/classes/`).
- **Garde-fous `ABSPATH` & PHP 8.5 :** ajout de `if ( ! defined( 'ABSPATH' ) ) { exit; }` dans les 22 fichiers PHP du plugin ; déclaration/initialisation explicite de toutes les propriétés de classe (`cUser`, `cMembre`, `cPartenairePro`, `cProche`, `cProduit`).
- **Bootstrap (`moteur-cadeaux.php`) :** en-tête mis à jour (`Tadaam — Moteur de Cadeaux (Core)`, `6tem9`) et hook renommé `tadaam_activer_moteur_cadeaux`.
- **Rôles & capacités (`setupPlugin.php`) :** ajout de `delete_published_produits` à `partenaire_pro` et des capacités manquantes à `moderateur_plateforme` (`edit_published_produits`, `edit_private_produits`, `delete_published_produits`, `delete_private_produits`) avec synchronisation des rôles déjà existants en BDD.
- **Corrections métiers critiques :**
  - `cProduit::getDatas()` charge désormais `_ageMin` et `_ageMax` (déblocage du filtre d'âge dans `cMatchingEngine`).
  - `cPartenairePro::getCatalogue()` ne duplique plus les IDs bruts.
  - `cProche` : `_dateAnniversaire` à `0` par défaut (plus `time()`), ajout de `getAge() : ?int` (calcul exact en années révolues via `DateTimeImmutable` + `wp_timezone()`), ajout des helpers Boîte à idées (`getIdeesSauvegardees()`, `addIdeeSauvegardee()`, `removeIdeeSauvegardee()`).
  - `cMatchingEngine` : filtre d'âge exact (ignoré si date non renseignée), `DECIMAL(10,2)` sur `_prix`, `mb_strtolower(..., 'UTF-8')` + frontières de mots Unicode sur `contientAntiTags()`, suppression du double PHPDoc.
  - `cModerateur::validerProduit()` vérifie `post_type === 'produit'`.
- **Sécurité AJAX & fonctionnalités B2C/B2B :**
  - `cViewAjoutProche` : suppression de `wp_ajax_nopriv_mc_ajout_proche`, vérification `is_user_logged_in()`, limite 10 tags côté serveur, validation étape 1 et redirection `/fiche-proche/?id=X`.
  - `cAjaxProcheActions` : helper `verifyProcheOwnership()` (auth + `post_type === 'proche'` + `post_author`), liste blanche stricte (`switch`) sur `handleUpdateField()`, vérification `term_exists()` + limite 10 tags sur `handleToggleTag()`, nouveau endpoint `mc_update_antitags_proche`.
  - `cViewFicheProche` : ajout de la gestion complète des **Anti-Tags** (chips + ajout/suppression AJAX), `wp_date()`, `.mc-shortlist-card:hover` déplacé dans le `<style>` principal.
  - `cViewProfilMembre` : mot de passe actuel requis et vérifié via `wp_check_password()` pour tout changement de mot de passe + ré-émission `wp_set_auth_cookie()`.
  - `cViewFicheCadeau` : délégation à `cProche::addIdeeSauvegardee()`/`removeIdeeSauvegardee()` + vérification `post_type` sur proche et produit.
  - `cViewTadaamResults` : utilise `cProche::getAge()` et `cProche::getIdeesSauvegardees()`.
  - `cAjaxProduitActions` : helper `verifyProduitOwnership()`, validation `$prix > 0` et `$ageMin <= $ageMax`, validation upload image (`<= 2 Mo`, JPEG/PNG/WEBP via `wp_check_filetype_and_ext`).
  - `cViewInscriptionPartenaire` : validations email/username/mot de passe >= 8/société obligatoire.

### Nouveau thème `themes/tadaam/` (remplace `themes/jfa/`)
- Suppression complète de `themes/jfa/` (MDB v4/v5 dupliqué, anciennes fonts FA4/FA5/Roboto, jQuery 2.2/3.1, FullCalendar, Datepicker, PhotoSwipe, templates legacy Box/PCN/MySecureBox).
- Reconstruction ultra-légère de `themes/tadaam/` :
  - **Bootstrap 5.3.3** (CDN jsDelivr), **Google Fonts** (`Plus Jakarta Sans`, `Inter`, `Spline Sans Mono`), **Material Symbols Outlined**, **FontAwesome Kit**, **Vanilla ES6**.
  - Design tokens CSS dans `assets/css/tadaam.css` (tokens `--td-*` extraits de Stitch `DESIGN.md` / `tailwind.config.js` + shims BS4 temporaires `mr-*`, `ml-*`, `float-right`).
  - Connexion AJAX native `tadaam_login` (`admin-ajax.php`) et formulaire partenaire `tadaam_demande_partenaire` dans `functions.php` + `assets/js/tadaam.js` (`cTadaamTheme`).
  - Helper SVG vectoriel `tadaam_brand_svg()` et helpers d'URL `tadaam_get_urls()`.
  - `page-standard-privee.php` avec `header-prive.php`, sidebar fixe desktop (`260px`), Top App Bar + offcanvas mobile + bottom nav bar (`template-parts/sidebar-prive.php`, `template-parts/menus/menu-{membre,pro,moderateur}.php`, `template-parts/bottom-nav-mobile.php`).
  - Assets conservés dans `themes/tadaam/assets/img/` (`logo.webp`, `favicon.png`, `faviconAdmin.png`, `avatarDefault.png`, `noImage.png`) + 7 visuels téléchargés depuis Stitch dans `themes/tadaam/assets/img/stitch/` (`gift_wine_box.jpg`, `gift_wireless_speaker.jpg`, `gift_leather_journal.jpg`, `gift_ceramic_mug.jpg`, `gift_botanical_candle.jpg`, `gift_gourmet_tea.jpg`, `atelier_logo.jpg`).

### Phase 1A — Site Public (Vues 1–2), Auth & Squelette Espace Privé Client (Stitch `627146812868409053`)
- **4 écrans créés dans Stitch** (absents initialement du projet `627146812868409053`) :
  - `node_16863740920368983554` — `15. Connexion` (`Connexion.html`)
  - `node_4296826262319314366` — `15b. Connexion Mobile` (`ConnexionMobile.html`)
  - `node_17649672337841589131` — `16. Inscription Membre` (`InscriptionMembre.html`)
  - `node_13771504779008418496` — `16b. Inscription Membre Mobile` (`InscriptionMembreMobile.html`)
- **Templates publics intégrés (desktop + mobile) :**
  - `front-page.php`, `page-accueil.php` + `template-parts/landing-b2c.php` (Vue 1 Accueil B2C fidèle à `AccueilB2C.html` / `AccueilB2CMobile.html` avec mini-widget interactif de tags).
  - `page-devenir-partenaire.php` + `template-parts/landing-b2b.php` (Vue 2 Devenir Partenaire B2B fidèle à `DevenirPartenaire.html` + formulaire de demande AJAX).
  - `page-connexion.php`, `template-parts/auth-connexion.php`, `template-parts/modal-connexion.php` + shortcode `[connexion_tadaam]` (`autocomplete`, `spellcheck="false"`, toggle visibilité mot de passe accessible `aria-pressed`).
  - `page-inscription-membre.php` + refonte Stitch de `cViewInscriptionMembre.php` (zéro CSS inline, validations client/serveur, AJAX `mc_inscription_membre` conservé).
  - `header.php`, `template-parts/navbar.php`, `footer.php`, `template-parts/bottom-nav-mobile.php` (modes `public`, `membre`, `pro`).
- **Squelette Espace Privé Client + Dashboard Membre :**
  - `header-prive.php` + `page-standard-privee.php` (redirection `/connexion/` si non connecté, routage POO `cModerateur`/`cPartenairePro`/`cMembre`, rendu auto de `[dashboard_membre]` si le contenu de `/espace-personnel-tableau-de-bord/` est vide pour un `membre_b2c`).
  - Nouveau contrôleur `plugins/moteur-cadeaux/classes/actions/actionsMembre/cViewDashboardMembre.php` (`[dashboard_membre]` + `getUpcomingEvents(cMembre $oMembre, int $windowDays = 0)` avec gestion années bissextiles, proches récents et Boîte à idées).

### Phase 1B — Lot 1 : Refonte Stitch & Fonctionnalités Espace Membre B2C (`04/04b` à `09/09b`)
- **Base de données & WP-CLI :**
  - Pages publiques créées via WP-CLI (`/accueil/` ID 43 définie en `page_on_front`, `/devenir-partenaire/` ID 44, `/connexion/` ID 45) ; pages existantes normalisées (`/inscription-membre/` ID 12, `/fiche-proche/` ID 21, `/ajouter-un-proche/` ID 6, `/espace-personnel-tableau-de-bord/` ID 17, `/tadaam-resultats/` ID 35).
  - Ancien rôle `reseller` supprimé de `wp_user_roles` en BDD (note : le warning résiduel `class-wp-roles.php:310` provient de `6tem9Fonction/inc/utilisateur.php:272` qui recrée l'entrée en mémoire sans clé `capabilities`).
- **Modèles & AJAX enrichis :**
  - `cProche` : ajout `_budgetDedie` (optionnel, surcharge le budget global), `_cadeaux_offerts` (`toggleCadeauOffert()`) et `getDaysUntilNextOccurrence()`.
  - `cMembre` : ajout `_rappelsPreferences` (`j15`, `j7`).
  - `cMatchingEngine` : ajout `getEffectiveBudget(cProche)` et `getMatchingTags(cProche, cProduit)` (filtrage PHP d'âge et `DECIMAL(10,2)` préservés).
  - `cAjaxProcheActions` : support `field=budgetDedie` dans `handleUpdateField()` + nouveau endpoint `mc_toggle_offert_proche`.
- **Vues B2C refondues (zéro `<style>` inline, Material Symbols Outlined, Desktop + Mobile) :**
  - `cViewListeProches` (`04/04b`) : bannière pastel, recherche temps réel, filtres par lien, cartes avec `J-X`, tags, modale ajout événement et suppression AJAX.
  - `cViewAjoutProche` (`05/05b`) : stepper 3 étapes, accordéons hiérarchiques dynamiques des 7 univers `interet`, compteur `X / 10`, anti-tags en chips + suggestions, budget dédié optionnel.
  - `cViewFicheProche` (`06/06b`) : grille 3 colonnes inline-edit (`prenom`, `nom`, `lienParente`, `dateAnniversaire`, `budgetDedie`), sélecteur hiérarchique passions + anti-tags AJAX, dates secondaires, Boîte à idées avec retrait shortlist AJAX et toggle `Déjà offert ✓`.
  - `cViewTadaamResults` (`07/07b`) : bandeau célébration, critères actifs (budget effectif), Matchs Parfaits + Inspirations Découverte horizontales, Quick Save cœur AJAX, nom de la boutique partenaire.
  - `cViewFicheCadeau` (`08/08b`) : PDP 2 colonnes + encadré dynamique « Pourquoi ce cadeau est fait pour [Prénom] ? », CTA adapté `direct`/`affiliation`, barre d'action fixe mobile synchronisée.
  - `cViewProfilMembre` (`09/09b`) : double curseur interactif budget Min/Max, interrupteurs rappels `J-15` / `J-7` persistés, panneau sécurité mot de passe dépliable avec toggles œil (`js-toggle-password`).
  - `page-standard-privee.php` : suppression du double en-tête sur les vues B2C Stitch + `padding-bottom` mobile pour la bottom nav bar.
  - `themes/tadaam/assets/css/tadaam.css` : section complète des composants B2C `td-*`.

### Phase 1B — Lot 2 : Espace Partenaire B2B complet (`10/10b` à `14/14b`, `17/17b`, `18/18b`, `02b`)
- **Modèles & AJAX enrichis :**
  - `cPartenairePro` : ajout `_preferredSellMode`, `_stripeAccountId`, `_siret` et `getCatalogueStats()` (comptages réels `publish`/`pending`/`draft`, vues `_td_vues`, clics `_td_clics` et ajouts Boîte à idées agrégés depuis les CPT `proche`).
  - `cAjaxProduitActions` : support transition `draft` / `pending` sur création et édition (sans jamais publier directement sans capacité `publish_produits`).
  - `cViewFicheCadeau` : incrémentation réelle de `_td_vues` lors de la consultation d'une fiche cadeau par un membre (hors auteur du produit).
- **Vues B2B créées / refondues (zéro `<style>` inline, Desktop + Mobile) :**
  - `cViewDashboardPartenaire` (`10/10b`, `[dashboard_partenaire]`) : 4 KPIs réels, graphique 30 jours SVG, bloc `Actions requises` dynamique (produits en attente, statut Stripe, catalogue vide) ; auto-rendu sur `/espace-personnel-tableau-de-bord/` pour `partenaire_pro`.
  - `cViewListeProduits` (`11/11b`, `[mon_catalogue]`) : onglets filtrants par statut, recherche live, tableau moderne desktop + cartes empilées mobile, suppression AJAX + mise à jour des compteurs.
  - `cViewAjoutProduit` / `cViewModifProduit` (`12/12b`, `[ajouter_produit]` / `[modifier_produit]`) : éditeur unifié `cViewAjoutProduit::renderEditor()`, calcul live Net vendeur (85 %), sélecteur visuel mode de vente, accordéons hiérarchiques `interet`, dropzone 4:3 drag-and-drop et aperçu carte Tadaam sticky en temps réel.
  - `cViewVentesPartenaire` (`13/13b`, `[mes_ventes_pro]`) : 4 KPIs financiers, onglets Commandes Vente Directe (prêt pour Phase 2 Stripe Connect) et Historique Affiliation réel.
  - `cViewBoutiquePartenaire` (`14/14b`, `[mon_profil_pro]` + AJAX `mc_update_boutique_pro`) : identité marque + upload logo sécurisé (`<= 2 Mo`, JPG/PNG/WEBP), encart Stripe Connect, changement de mot de passe vérifié.
  - `cViewInscriptionPartenaire` (`18/18b`, `[inscription_partenaire]`) : split-screen bleu nuit/menthe fidèle à Stitch + mode de vente préféré + validations strictes.
- **Templates thème & pages WP :**
  - `page-connexion-partenaire.php` (`17/17b`), `page-inscription-partenaire.php`, Header Pro sombre dans `navbar.php`, logo/nom boutique dans `sidebar-prive.php` & Top App Bar mobile, ancre `#modes-de-vente` dans `landing-b2b.php`, section CSS B2B `td-*` dans `tadaam.css`.
  - Pages WP provisionnées via WP-CLI : `/connexion-partenaire/` (ID 50), `/inscription-partenaire/` (ID 23), `/mes-ventes/` (ID 51), `/mon-profil-pro/` (ID 52).

### Phase 1C, Phase 2 & Phase 3 — Planche 2 Pro, Validation `19/19b`, Modération, Monétisation & Rappels
- **Planche 2 Stitch & Écrans `19/19b` :**
  - `landing-b2b.php` & `navbar.php` : refonte en univers sombre **Tadaam Pro** (`#192F56` + halos menthe/soleil + CTA `#4ECDC4` texte `#192F56`).
  - `cPartenairePro` : ajout `_shopStatus` (`pending` | `verified`, défaut `verified` pour rétrocompatibilité ; `pending` à l'inscription avec redirection `/validation-boutique/`).
  - `page-validation-boutique.php` (`19/19b`, ID 53) : timeline 3 étapes (desktop & mobile sombre relevé), bandeau d'alerte jaune sur `[dashboard_partenaire]` tant que `pending`.
- **Modération Front (`/moderation/`, ID 54) :**
  - `cModerateur` : `getProduitsEnAttente()`, `refuserProduit($id, $motif)`, `getBoutiquesEnAttente()`, `validerBoutique($proUserId)` avec emails `wp_mail()`.
  - `cViewModeration.php` (`[moderation_tadaam]`) : validation/renvoi brouillon produits + activation boutiques partenaires via AJAX.
- **Phase 2 — Monétisation (Affiliation V2 + Stripe Connect + CPT `commande`) :**
  - `setupPlugin.php` : nouveau CPT `commande`.
  - `cCommande.php` : gestion complète (`pending_payment`, `paid`, `shipped`, `delivered`, `refunded`), split commission 15 %, numéro de suivi.
  - `cAffiliationTracker.php` : redirection 302 sécurisée (`http/https` uniquement, zéro open-redirect), compteur `_td_clics`, journal 200 entrées, `utm_source=tadaam`. Branché dans `cViewFicheCadeau`.
  - `cStripeService.php` : lecture constantes `TADAAM_STRIPE_PUBLISHABLE_KEY`, `TADAAM_STRIPE_SECRET_KEY`, `TADAAM_STRIPE_WEBHOOK_SECRET` (aucune clé en dur) + `createPaymentIntent()` + endpoint REST `POST /wp-json/tadaam/v1/stripe-webhook` (HMAC-SHA256 `hash_equals()` + tolérance 300 s).
  - `cViewPaiement.php` (`/paiement/`, ID 55) : mode Stripe live OU mode démonstration si clés absentes, crée la commande et redirige vers `/mes-commandes/?confirmation=1`.
  - `cViewCommandesMembre.php` (`/mes-commandes/`, ID 56) & `cViewVentesPartenaire.php` (`/mes-ventes/`, ID 51) : vraies commandes, vrais KPIs financiers, saisie du n° de suivi AJAX (`mc_save_tracking_commande`) + email client.
- **Phase 3 — Rétention (Rappels WP-CLI) :**
  - `cRappelsService.php` : commande `wp tadaam rappels [--dry-run]`, idempotence `_rappels_envoyes`, emails HTML avec 3 recommandations `cMatchingEngine` branchés sur `_rappelsPreferences` (`j15`, `j7`).
  - **CRON quotidien configuré en production** (confirmé actif).

### Point 3 — Conformité RGPD & Nettoyage warning `reseller`
- **Politique de confidentialité RGPD (`/politique-de-confidentialite/`, ID `3`) :** rédigée pour Tadaam (B2C, B2B, CRM proches, rappels J-15/J-7, Stripe Connect, affiliation, durées de conservation, cookies techniques, droits RGPD/CNIL) et **publiée** (`wp_page_for_privacy_policy = 3`).
- **Footer & gabarit pages légales :** lien desktop harmonisé vers `/politique-de-confidentialite/` + lien ajouté sur le footer mobile (`themes/tadaam/footer.php`) ; styles éditoriaux `.td-legal-card` / `.tadaam-content` ajoutés dans `themes/tadaam/assets/css/tadaam.css` et gabarit `themes/tadaam/page.php` aligné sur le Design System.
- **Correctif warning `reseller` (`class-wp-roles.php:310`) :**
  - Garde-fou défensif ajouté dans `cSetupPlugin::cleanupBrokenResellerRole()` (`init`, priorité `20`) pour purger en mémoire tout rôle `reseller` orphelin dépourvu de clé `capabilities` (actif immédiatement en production).
  - Patch local appliqué dans `plugins/6tem9Fonction/inc/utilisateur.php` (`isset()` sur `editor`/`reseller`/`author` dans `fChangeRolesNames()` et sur `$user->data->user_login` dans `fHideRoleFromUserList()`).

### Page Contact (Stitch `20/20b`) & Mentions légales Marketplace/Affiliation
- **2 écrans créés dans Stitch (`627146812868409053`) :**
  - `node_3479578094983383984` — `20. Contact` (`screens/20-contact/Contact.html`, 1280×1024)
  - `node_5701486936499073043` — `20b. Contact Mobile` (`screens/20-contact-mobile/ContactMobile.html`, 390×884)
- **Page `/contact/` (ID `58`) :** template `themes/tadaam/page-contact.php` fidèle aux maquettes (formulaire en premier sur mobile, coordonnées & 3 cartes raccourcis, sélecteur de motif radio à 4 options), validation accessible après interaction (`:user-invalid` + sync `aria-invalid`/`aria-describedby` + région live), honeypot anti-spam, anti-flood par IP (5 envois / 15 min) et endpoint AJAX `tadaam_contact_submit` envoyant vers `tadaam_get_contact_email()` (`dev@6tem9.com` par défaut, surchargeable via `TADAAM_CONTACT_EMAIL`).
- **Page `/mentions-legales/` (ID `59`) :** publiée avec les mentions obligatoires France 2026 adaptées au modèle hybride **Marketplace B2B2C + Affiliation** (LCEN art. 1-1, SARL 6TEM9, statut plateforme, transparence algorithmique art. L.111-7, DSA, médiation L.616-1 sans RLL) — champs à compléter balisés `[À compléter]`.
- **Page `/conditions-generales/` (ID `60`) :** publiée avec structure tripartite complète (**CGU**, **CGV Acheteurs B2C** avec L.221-18/L.221-21/L.221-28 et garanties légales, **Conditions Partenaires Pro B2B `#partenaires-pro`** avec commission 15 %, Stripe Connect KYC/DSP2, DAC7 et Règlement P2B). Lien corrigé dans `cViewInscriptionPartenaire.php` vers `/conditions-generales/#partenaires-pro`.

### Finitions UX : Erreur 404 (Stitch `21/21b`) & Mot de passe oublié
- **2 écrans créés dans Stitch (`627146812868409053`) :**
  - `node_11118236618880832226` — `21. Erreur 404` (`screens/21-erreur-404/Erreur404.html`, 1280×1024)
  - `node_3603714657137836446` — `21b. Erreur 404 Mobile` (`screens/21-erreur-404-mobile/Erreur404Mobile.html`, 390×884)
- **`themes/tadaam/404.php` :** refondu fidèlement aux maquettes Stitch `21/21b` (`4 [cadeau] 4`, actions principales, 3 liens rapides, zéro CSS inline et zéro FontAwesome legacy).
- **Page `/mot-de-passe-oublie/` (ID `61`) :** `themes/tadaam/page-mot-de-passe-oublie.php` couvrant demande de lien + définition du nouveau mot de passe (`?action=rp&key=...&login=...`), filtres `lostpassword_url` et `retrieve_password_message`, endpoints AJAX `tadaam_lost_password` (anti-flood + anti-énumération) et `tadaam_reset_password`.
- **Google Drive — Business Plan :** dossier [`Tadaam`](https://drive.google.com/drive/folders/1zTdZahQ4vEEn8mrHHLXJc8wXB-DWsvUd) et Google Doc [`Tadaam — Business Plan & Stratégie`](https://docs.google.com/document/d/1B7MYsZeKK3tn0ERLdNmwcgkbBHrv1lYrDq_IzjLQjxM/edit?usp=drivesdk).

---

## 2. Table canonique des slugs WordPress (état réel vérifié via WP-CLI)

| Page | ID | Slug canonique | Template / Shortcode |
|---|---|---|---|
| Accueil B2C | `43` | `/` (`/accueil/`) | Template `Page Accueil` (`page_on_front=43`) |
| Devenir Partenaire (B2B) | `44` | `/devenir-partenaire/` | Template `Devenir Partenaire (Landing B2B)` |
| Connexion | `45` | `/connexion/` | Template `Page Connexion` |
| Inscription Membre | `12` | `/inscription-membre/` | Template `Page Inscription Membre` (`[inscription_membre]`) |
| Connexion Partenaire (B2B) | `50` | `/connexion-partenaire/` | Template `Page Connexion Partenaire` |
| Inscription Partenaire | `23` | `/inscription-partenaire/` | Template `Page Inscription Partenaire` (`[inscription_partenaire]`) |
| Tableau de bord privé | `17` | `/espace-personnel-tableau-de-bord/` | Template `Espace Privé / Page privée standard` (`[dashboard_membre]` / `[dashboard_partenaire]` auto) |
| Liste des proches | `10` | `/mes-proches/` | `[liste_mes_proches]` |
| Ajouter un proche | `6` | `/ajouter-un-proche/` | `[wizard_ajout_proche]` |
| Fiche proche | `21` | `/fiche-proche/` (`?id=X`) | `[fiche_proche]` |
| Résultats Tadaam | `35` | `/tadaam-resultats/` (`?proche_id=X`) | `[tadaam_resultats]` |
| Fiche cadeau | `39` | `/fiche-cadeau/` (`?produit_id=X&proche_id=Y`) | `[fiche_cadeau]` |
| Profil membre | `37` | `/mon-profil-membre/` | `[profil_membre]` |
| Mon catalogue | `29` | `/mon-catalogue/` | `[mon_catalogue]` |
| Ajouter un produit | `25` | `/ajouter-un-produit/` | `[ajouter_produit]` |
| Modifier un produit | `31` | `/modifier-produit/` (`?id=X`) | `[modifier_produit]` |
| Mes ventes & Revenus | `51` | `/mes-ventes/` | Template `Espace Privé / Page privée standard` (`[mes_ventes_pro]`) |
| Ma boutique & Paramètres Pro | `52` | `/mon-profil-pro/` | Template `Espace Privé / Page privée standard` (`[mon_profil_pro]`) |
| Validation Boutique Pro | `53` | `/validation-boutique/` | Template `Validation Boutique Partenaire` |
| Mes commandes (Membre) | `56` | `/mes-commandes/` | Template `Espace Privé / Page privée standard` (`[mes_commandes_membre]`) |
| Paiement direct | `55` | `/paiement/` (`?produit_id=X`) | Template `Espace Privé / Page privée standard` (`[paiement_tadaam]`) |
| Modération Front | `54` | `/moderation/` | Template `Espace Privé / Page privée standard` (`[moderation_tadaam]`) |
| Politique de confidentialité | `3` | `/politique-de-confidentialite/` | Publiée — Page de confidentialité WP (`page.php`) |
| Contact | `58` | `/contact/` | Template `Page Contact` (`page-contact.php`) |
| Mentions légales | `59` | `/mentions-legales/` | Publiée (`page.php`, champs `[À compléter]`) |
| Conditions générales (CGU/CGV) | `60` | `/conditions-generales/` | Publiée (`page.php`, ancres `#cgu`, `#cgv-acheteurs`, `#partenaires-pro`) |
| Mot de passe oublié | `61` | `/mot-de-passe-oublie/` | Template `Page Mot de passe oublié` (`page-mot-de-passe-oublie.php`) |
| Erreur 404 | — | *(route inconnue)* | Template `404.php` (fidèle Stitch `21/21b`) |

---

## 3. Checklist complète (Bêta, Go-Live & Scale)

### A. Phase Bêta / Test réel (à faire en priorité)
- [ ] **Pointer les DNS (`giftoom.fr` & `giftoom.com`) vers `51.210.6.37`**, configurer le vhost Apache + **HTTPS (Certbot / SSL)** et basculer WordPress (`anniversaires.6tem9-dev.com` → domaine canonique choisi + redirection 301 de l'autre).
- [ ] **Délivrabilité e-mail (SMTP authentifié)** : créer l'adresse finale `@giftoom.fr` / `@giftoom.com` (bascule de `dev@6tem9.com` via `TADAAM_CONTACT_EMAIL` + `admin_email`), configurer un relais SMTP propre + SPF/DKIM/DMARC (ex. Brevo/Mailjet) et tester `/contact/`, `/mot-de-passe-oublie/` et `wp tadaam rappels`.
- [ ] **Peupler un catalogue pilote crédible** : importer **40 à 60 vrais produits** couvrant les 7 univers `interet`, 15 € à 200 €, tous âges, mix affiliation + vente directe *(état actuel : 1 produit publié)*.
- [ ] **Clés Stripe Connect mode `test`** (`pk_test_` / `sk_test_` + webhook test) pour valider le checkout sans argent réel.
- [ ] **Recette guidée (2 semaines)** : 10–15 testeurs B2C (3 proches dont 1 anniversaire J-7/J-15) + 3–5 marchands B2B (onboarding boutique + 5 produits en autonomie).

### B. Go-Live / Ouverture commerciale
- [ ] **Clés Stripe Connect mode `live`** (`TADAAM_STRIPE_PUBLISHABLE_KEY`, `TADAAM_STRIPE_SECRET_KEY`, `TADAAM_STRIPE_WEBHOOK_SECRET` dans `wp-config.php`) + webhook `https://<domaine>/wp-json/tadaam/v1/stripe-webhook`.
- [ ] **Compléter les `[À compléter]`** des Mentions légales & CGV (SIRET, TVA intracommunautaire, Directeur de publication, téléphone, confirmation hébergeur, médiateur de la consommation `L.616-1`) + relecture juridique.
- [ ] **Stock & livraison simples sur `cProduit`** : ajouter un champ stock (et démarrer en « port inclus » sur les ventes directes).
- [ ] **Bouton/formulaire « Exercer mon droit de rétractation »** dans `/mes-commandes/` (conformité art. `L.221-21` C. conso. / directive UE 2023/2673).

### C. Évolutions Catalogue & Scale (Post-bêta)
- [ ] **Palier 1 — Import CSV / Excel guidé** dans l'espace Partenaire (`modele-tadaam.csv`, `_sku_externe` anti-doublon, lots AJAX de 25 lignes, modération groupée).
- [ ] **Palier 2 — Synchro auto par URL de flux** (Google Shopping XML/CSV, Lengow, Channable, Awin/Effinity) + CRON nocturne `wp tadaam sync-feeds` (prix + rupture de stock).
- [ ] **Palier 3 — Auto-tagging IA à l'import** (API Gemini en JSON structuré pour proposer 3–5 tags `interet`, tranche d'âge et pertinence cadeau).
- [ ] *(Long terme)* Connecteurs natifs Shopify / WooCommerce / PrestaShop, abonnement SaaS Pro (19–39 €/mois), sponsoring ciblé transparent (`L.111-7`) et verticale Corporate/CSE.

### D. Terminé et validé
- [x] **40/40 écrans Stitch initiaux + `21/21b` 404** intégrés (42 écrans au total dans Stitch).
- [x] **Page `/mot-de-passe-oublie/` (ID `61`) & refonte `404.php`**.
- [x] **Pages `/contact/` (ID `58`), `/mentions-legales/` (ID `59`), `/conditions-generales/` (ID `60`), `/politique-de-confidentialite/` (ID `3`)**.
- [x] **Espace B2C, Espace B2B, Modération Front, Affiliation V2, CPT `commande` + Stripe Mode Démo**.
- [x] **CRON quotidien** (`wp tadaam rappels`) actif + **warning `reseller`** corrigé.
- [x] **Déploiement automatisé `prod-deploy tadaam`** (`moteur-cadeaux`, `6tem9Fonction`, `themes/tadaam`) sans mot de passe.
- [x] **Google Drive :** dossier `Tadaam` + Google Doc Business Plan créés (`Tadaam — Business Plan & Stratégie`).
- [x] **Marque & Domaines :** interface rebrandée en **Giftoom** et domaines **`giftoom.fr` + `giftoom.com` réservés**.

---

## 4. Notes techniques
- Ne jamais remettre `_ageMin`/`_ageMax` dans la `meta_query` SQL de `WP_Query` : conserver le filtrage PHP dans `cMatchingEngine`.
- `reseller` est absent de `wp_user_roles` ; le garde-fou `cSetupPlugin::cleanupBrokenResellerRole()` (`init` priorité `20`) purge en mémoire l'entrée incomplète si réinjectée. Le patch `plugins/6tem9Fonction/inc/utilisateur.php` est appliqué localement et synchronisé automatiquement sur le VPS par `prod-deploy tadaam` (`DEPLOY_DIRS` inclut `plugins/6tem9Fonction`, ACL + sudoers NOPASSWD en place).
- Autre plugin présent dans le dépôt non modifié : `plugins/6tem9pcn` (contient encore une ancienne référence `jfa-theme/img/logo-jfa.png` dans `class-facture.php`).
