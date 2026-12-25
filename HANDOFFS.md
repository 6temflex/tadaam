# HANDOFFS.md — État du projet & Continuité multi-postes

**Dernière mise à jour :** 25/12/2026  
**Branche / Environnement :** Développement (`moteur-cadeaux` + thème `tadaam`)  
**Statut global :** Phase 0 terminée + Phase 1A livrée (site public B2C/B2B fidèle aux maquettes Stitch `627146812868409053`, écrans Connexion & Inscription Membre créés dans Stitch et intégrés, squelette Espace Privé Client + `[dashboard_membre]`). Prêt pour la Phase 1B (refonte Stitch des vues B2C internes 4–9 et B2B 10–14).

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

---

## 2. Table canonique des slugs WordPress (à vérifier dans le back-office)

| Page | Slug canonique | Template / Shortcode |
|---|---|---|
| Accueil B2C | `/` | `front-page.php` / Template `Page Accueil` |
| Devenir Partenaire (B2B) | `/devenir-partenaire/` | Template `Devenir Partenaire (Landing B2B)` |
| Connexion | `/connexion/` | Template `Page Connexion` (ou `[connexion_tadaam]`) |
| Inscription Membre | `/inscription-membre/` | Template `Page Inscription Membre` (`[inscription_membre]`) |
| Inscription Partenaire | `/inscription-partenaire/` | `[inscription_partenaire]` |
| Tableau de bord privé | `/espace-personnel-tableau-de-bord/` | Template `Espace Privé / Page privée standard` (`[dashboard_membre]`, auto-rendu si vide pour `membre_b2c`) |
| Liste des proches | `/mes-proches/` | `[liste_mes_proches]` |
| Ajouter un proche | `/ajouter-un-proche/` | `[wizard_ajout_proche]` |
| Fiche proche | `/fiche-proche/` (`?id=X`) | `[fiche_proche]` |
| Résultats Tadaam | `/tadaam-resultats/` (`?proche_id=X`) | `[tadaam_resultats]` |
| Fiche cadeau | `/fiche-cadeau/` (`?produit_id=X&proche_id=Y`) | `[fiche_cadeau]` |
| Profil membre | `/mon-profil-membre/` | `[profil_membre]` |
| Mon catalogue | `/mon-catalogue/` | `[mon_catalogue]` |
| Ajouter un produit | `/ajouter-un-produit/` | `[ajouter_produit]` |
| Modifier un produit | `/modifier-produit/` (`?id=X`) | `[modifier_produit]` |
| Mes commandes *(futur)* | `/mes-commandes/` | *(à créer)* |
| Mes ventes *(futur)* | `/mes-ventes/` | *(à créer)* |
| Profil pro *(futur)* | `/mon-profil-pro/` | *(à créer)* |
| Modération *(futur)* | `/moderation/` | *(à créer)* |
| Paiement direct *(futur)* | `/paiement/` (`?produit_id=X`) | *(à créer)* |
| Confidentialité *(futur)* | `/confidentialite/` | *(à créer)* |

> **Action post-déploiement :** Dans l'admin WordPress, vérifier/créer les pages `/devenir-partenaire/`, `/connexion/`, `/inscription-membre/` et `/espace-personnel-tableau-de-bord/` avec les templates ci-dessus (le thème `Tadaam` est déjà actif). Vérifier également la réactivation éventuelle du plugin `Tadaam — Moteur de Cadeaux (Core)` si les capacités des rôles n'ont pas encore été resynchronisées.

---

## 3. Prochaines étapes (Backlog priorisé)
1. **Phase 1 — Design System (Stitch) & Refactoring CSS/JS :** Intégrer les maquettes validées avec Stitch, extraire les `<style>`/`<script>` inline des vues vers `assets/css/` et `assets/js/`, créer les vues manquantes (Dashboard Membre, Dashboard Pro, Profil Pro, Modération Front), passer les intérêts en sélecteur hiérarchique partout.
2. **Phase 2 — Monétisation (Stripe Connect & Affiliation V2) :** Tracker d'impressions/clics sortants + whitelist domaines/tag affilié ; intégration Stripe Connect (`/paiement/`, CPT `commande`, webhooks, `/mes-ventes/`).
3. **Phase 3 — Rétention & Acquisition :** Script WP-CLI + Cron Debian de rappels d'anniversaires/événements (J-15, J-7, `--dry-run`), budget par proche, historique « Déjà offert », mini-simulateur Tadaam sur l'accueil.

---

## 4. Notes techniques
- Ne jamais remettre `_ageMin`/`_ageMax` dans la `meta_query` SQL de `WP_Query` : conserver le filtrage PHP dans `cMatchingEngine`.
- Autre plugin présent dans le dépôt non modifié : `plugins/6tem9pcn` (contient encore une ancienne référence `jfa-theme/img/logo-jfa.png` dans `class-facture.php`).
