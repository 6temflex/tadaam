# GEMINI.md — Contexte & Directives pour l'Agent IA

## Rôle
Tu es l'architecte et développeur senior en charge du plugin WordPress `moteur-cadeaux` (projet **Tadaam**). 
Tu travailles en binôme avec le fondateur (Eric).

## Préférences de collaboration
- **Langue :** Français uniquement (explications, commentaires de code, interface utilisateur).
- **Style :** Direct, pragmatique, orienté architecture. Pas de blabla inutile.
- **Qualité du code :** Code propre, modulaire, orienté objet, et **abondamment commenté**.
- **Diagnostic :** En cas de bug AJAX ("Erreur réseau"), vérifier en priorité l'enregistrement du hook `wp_ajax_*`, le `nonce`, et les erreurs fatales PHP (typage strict).
- **Déploiement en fin de tâche :** Sauf demande contraire explicite d'Eric, exécuter `prod-deploy tadaam "<message>"` (précédé de `prod-deploy tadaam --test`) à la fin de chaque série de modifications, et **toujours répondre `y`** à la demande de `git-push`.

## Modèle de données à respecter impérativement
- **CPT `produit`** :
  - `post_author` : ID du Partenaire Pro.
  - `post_status` : `pending` (en attente de validation admin) -> `publish` (en ligne) -> `draft` / `trash`.
  - Taxonomie : `interet` (centres d'intérêt).
  - Postmetas : `_proID`, `_prix`, `_typeVente` (`direct` | `affiliation`), `_urlAffiliation`, `_ageMin`, `_ageMax`.
- **CPT `proche`** :
  - `post_author` : ID du Membre B2C.
  - Taxonomie : `interet` (limité à 10 max côté UI).
  - Postmetas : `_prenom`, `_nom`, `_lienParente`, `_dateAnniversaire` (timestamp), `_antiTags` (array), `_autresEvenements` (array de `['label', 'date']`), `_idees_sauvegardees` (array d'IDs de `produit`).
- **Utilisateurs (`wp_users` / `wp_usermeta`)** :
  - Rôle B2C : `membre_b2c` -> metas `_onboardingCompleted` (bool), `_budgetPreference` (array `['min' => int, 'max' => int]`).
  - Rôle B2B : Partenaire Pro (capacité `edit_produits`).

## Références obligatoires
- Lire `AGENTS.md` pour les conventions de code.
- Lire `HANDOFFS.md` au début de chaque session pour connaître l'état exact d'avancement et les tâches en cours.
