# HANDOFFS.md — État du projet & Continuité multi-postes

**Dernière mise à jour :** 25/12/2026  
**Branche / Environnement :** Développement (`moteur-cadeaux` + thème `tadaam`)  
**Statut global :** Phase 0 terminée (socle stabilisé, sécurisé, PHP 8.5, slugs unifiés, thème `tadaam` reconstruit sans MDB ni legacy). En attente de validation des maquettes Stitch pour attaquer la Phase 1.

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
  - **Bootstrap 5.3.3** (CDN jsDelivr), **Google Fonts** (`Plus Jakarta Sans` + `Inter`), **FontAwesome Kit**, **Vanilla ES6**.
  - Design tokens CSS dans `assets/css/tadaam.css` (palette Tadaam + shims BS4 temporaires `mr-*`, `ml-*`, `float-right`).
  - Connexion AJAX native `tadaam_login` (`admin-ajax.php`) dans `functions.php` + `assets/js/tadaam.js` (`cTadaamTheme`).
  - `page-standard-privee.php` avec sidebar sticky desktop + menu offcanvas mobile (`template-parts/sidebar-prive.php` sans variables globales, slugs unifiés, zéro doublon de lien profil).
  - Assets conservés depuis l'ancien thème dans `themes/tadaam/assets/img/` : `logo.webp`, `favicon.png`, `faviconAdmin.png`, `avatarDefault.png`, `noImage.png`.

---

## 2. Table canonique des slugs WordPress (à vérifier dans le back-office)

| Page | Slug canonique | Shortcode |
|---|---|---|
| Tableau de bord privé | `/espace-personnel-tableau-de-bord/` | *(futur dashboard)* |
| Inscription Membre | `/inscription-membre/` | `[inscription_membre]` |
| Inscription Partenaire | `/inscription-partenaire/` | `[inscription_partenaire]` |
| Liste des proches | `/mes-proches/` | `[liste_mes_proches]` |
| Ajouter un proche | `/ajouter-un-proche/` | `[wizard_ajout_proche]` |
| Fiche proche | `/fiche-proche/` (`?id=X`) | `[fiche_proche]` |
| Résultats Tadaam | `/tadaam-resultats/` (`?proche_id=X`) | `[tadaam_resultats]` |
| Fiche cadeau | `/fiche-cadeau/` (`?produit_id=X&proche_id=Y`) | `[fiche_cadeau]` |
| Profil membre | `/mon-profil-membre/` | `[profil_membre]` |
| Mon catalogue | `/mon-catalogue/` | `[mon_catalogue]` |
| Ajouter un produit | `/ajouter-un-produit/` | `[ajouter_produit]` |
| Modifier un produit | `/modifier-produit/` (`?id=X`) | `[modifier_produit]` |
| Mes ventes *(futur)* | `/mes-ventes/` | *(à créer)* |
| Profil pro *(futur)* | `/mon-profil-pro/` | *(à créer)* |
| Modération *(futur)* | `/moderation/` | *(à créer)* |
| Paiement direct *(futur)* | `/paiement/` (`?produit_id=X`) | *(à créer)* |

> **Action post-déploiement :** Dans l'admin WordPress, **activer le thème `Tadaam`** (remplace `JFA`), vérifier la réactivation du plugin `Tadaam — Moteur de Cadeaux (Core)` pour synchroniser les capacités des rôles, et vérifier les slugs ci-dessus.

---

## 3. Prochaines étapes (Backlog priorisé)
1. **Phase 1 — Design System (Stitch) & Refactoring CSS/JS :** Intégrer les maquettes validées avec Stitch, extraire les `<style>`/`<script>` inline des vues vers `assets/css/` et `assets/js/`, créer les vues manquantes (Dashboard Membre, Dashboard Pro, Profil Pro, Modération Front), passer les intérêts en sélecteur hiérarchique partout.
2. **Phase 2 — Monétisation (Stripe Connect & Affiliation V2) :** Tracker d'impressions/clics sortants + whitelist domaines/tag affilié ; intégration Stripe Connect (`/paiement/`, CPT `commande`, webhooks, `/mes-ventes/`).
3. **Phase 3 — Rétention & Acquisition :** Script WP-CLI + Cron Debian de rappels d'anniversaires/événements (J-15, J-7, `--dry-run`), budget par proche, historique « Déjà offert », mini-simulateur Tadaam sur l'accueil.

---

## 4. Notes techniques
- Ne jamais remettre `_ageMin`/`_ageMax` dans la `meta_query` SQL de `WP_Query` : conserver le filtrage PHP dans `cMatchingEngine`.
- Autre plugin présent dans le dépôt non modifié : `plugins/6tem9pcn` (contient encore une ancienne référence `jfa-theme/img/logo-jfa.png` dans `class-facture.php`).
