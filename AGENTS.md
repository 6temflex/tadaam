# AGENTS.md — Règles de développement & Architecture (Tadaam)

## 1. Identité du projet
- **Nom :** Tadaam (`moteur-cadeaux`)
- **Type :** Plugin WordPress sur-mesure (Marketplace B2B2C de recommandation de cadeaux).
- **Environnement :** WordPress, PHP 8+ (typage strict obligatoire), MariaDB/MySQL, JavaScript Vanilla (ES6+ orienté objet), Bootstrap (grille), FontAwesome Light/Solid.
- **Philosophie :** Code natif, léger, zéro dépendance lourde. Pas de plugins tiers superflus.

## 2. Conventions de code strictes
- **PHP 8+ Strict Typing :**
  - Toujours typer les paramètres et les retours de méthodes (`: int`, `: array`, `: bool`, `: void`).
  - Toujours caster les métadonnées récupérées de WordPress (ex: `(int)`, `(float)`) et initialiser les propriétés privées avec des valeurs par défaut pour éviter les `TypeError` sur des `null` (ex: `private $_ageMin = 0; private $_ageMax = 99;`).
- **Commentaires :**
  - Le code fourni doit **impérativement être bien commenté** (blocs d'en-tête, PHPDoc sur les méthodes, explication des étapes clés).
- **JavaScript :**
  - Encapsuler la logique front-end dans des classes ES6 (ex: `class cFicheManager`).
  - Toujours utiliser `this.` pour accéder aux propriétés et méthodes de la classe.
  - Utiliser `fetch()` + `FormData` vers `admin-ajax.php` avec vérification systématique du `nonce`.
- **Sécurité WordPress :**
  - Toujours vérifier `is_user_logged_in()`, les capacités (`current_user_can('edit_produits')`), et l'ownership (`(int) $post->post_author === get_current_user_id()`) avant toute lecture/écriture/suppression.
  - Toujours utiliser `check_ajax_referer()` sur les endpoints AJAX.
  - Ne jamais faire confiance à un ID utilisateur envoyé depuis le front-end : utiliser `get_current_user_id()`.
  - Nettoyer toutes les entrées (`sanitize_text_field`, `intval`, `esc_url_raw`, `wp_kses_post`) et échapper toutes les sorties (`esc_html`, `esc_attr`, `esc_url`).

## 3. Règles d'architecture WordPress
- **Requêtes complexes (`WP_Query`) :**
  - Éviter les `meta_query` imbriquées avec `OR` + `NOT EXISTS` (sources de jointures SQL instables).
  - Privilégier l'**approche hybride** : requête SQL simple (statut, taxonomie, prix `BETWEEN`) + filtrage fin en PHP via les objets métiers (`cProduit`, `cProche`).
- **Enregistrement des hooks AJAX :**
  - Chaque nouvelle action `wp_ajax_*` doit être déclarée dans le `__construct()` de son contrôleur et le fichier doit être inclus dans le chargeur principal du plugin.
- **Prudence opérationnelle :**
  - Ne jamais supprimer de données en dur sans validation (préférer `wp_trash_post()` pour les produits).
  - Mettre à jour `HANDOFFS.md` à la fin de chaque session de travail.
  - **Déploiement automatique (règle projet) :** après chaque série de modifications sur Tadaam (sauf demande contraire explicite d'Eric), lancer `prod-deploy tadaam --test` pour contrôle puis `prod-deploy tadaam "<message>"` en répondant **toujours `y`** à la confirmation `git-push tadaam`.

##4. Règles de réflexion
Quand tu as un doute demande à Eric.
N'hésite pas à proposer ou demander des maquettes Stitch avant toute réalisation graphique, tu peux aussi les créer et proposer à Eric de les valider
