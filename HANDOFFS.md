# HANDOFFS.md — État du projet & Continuité multi-postes

**Dernière mise à jour :** 25/12/2026  
**Branche / Environnement :** Développement (`moteur-cadeaux` + thème `tadaam`)  
**Statut global :** Phase 0 + Phase 1A + Phase 1B (Lot 1 B2C `04–09` + Lot 2 B2B `10–14`, `17–18`, `02b`) **entièrement livrées et déployées**. Toutes les pages publiques, B2C et B2B sont créées/assignées dans WordPress. Prêt pour la **Phase 2 (Stripe Connect & Tracking d'affiliation V2)**.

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
| Mes commandes *(futur)* | — | `/mes-commandes/` | *(à créer)* |
| Mes ventes & Revenus | `51` | `/mes-ventes/` | Template `Espace Privé / Page privée standard` (`[mes_ventes_pro]`) |
| Ma boutique & Paramètres Pro | `52` | `/mon-profil-pro/` | Template `Espace Privé / Page privée standard` (`[mon_profil_pro]`) |
| Modération *(futur)* | — | `/moderation/` | *(à créer)* |
| Paiement direct *(futur)* | — | `/paiement/` (`?produit_id=X`) | *(à créer)* |
| Confidentialité *(brouillon)* | `3` | `/politique-de-confidentialite/` | *(à finaliser)* |

---

## 3. Prochaines étapes (Backlog priorisé)
1. **Phase 2 — Monétisation (Stripe Connect & Affiliation V2) :** Tracker d'impressions/clics sortants (`_td_clics`) + whitelist domaines/tag affilié ; intégration Stripe Connect (`/paiement/`, CPT `commande`, webhooks, `/mes-ventes/`).
2. **Phase 3 — Rétention & Acquisition :** Script WP-CLI + Cron Debian de rappels d'anniversaires/événements (J-15, J-7, `--dry-run`) branché sur `_rappelsPreferences`.
3. **Optionnel — Vue Modération Front (`/moderation/`)** & finalisation page `/politique-de-confidentialite/`.

---

## 4. Notes techniques
- Ne jamais remettre `_ageMin`/`_ageMax` dans la `meta_query` SQL de `WP_Query` : conserver le filtrage PHP dans `cMatchingEngine`.
- `reseller` est absent de `wp_user_roles`, mais le plugin partagé `6tem9Fonction/inc/utilisateur.php:272` réinjecte `$wp_roles->roles['reseller']['name']` sans clé `capabilities` (hors scope de modification directe).
- Autre plugin présent dans le dépôt non modifié : `plugins/6tem9pcn` (contient encore une ancienne référence `jfa-theme/img/logo-jfa.png` dans `class-facture.php`).
