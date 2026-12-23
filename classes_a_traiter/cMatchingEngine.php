<?php

// ==========================================================
// =
// =    CLASSE MOTEUR DE MATCHING (cMatchingEngine)
// =    "Le cerveau de l'application"
// =
// =
// = La classe cMatchingEngine est un Service ou un Manager. Elle ne contiendra que des méthodes statiques (des outils) pour croiser les données.
// = 
// = Pour que cette classe soit la plus complète et intelligente possible pour ton MVP, elle va effectuer 4 tâches successives lors d'une recommandation :
// = 
// = La Requête SQL (WP_Query) : Trouver tous les produits qui ont au moins un tag en commun avec le proche et qui rentrent dans le budget.
// = 
// = Le Filtrage (Anti-Tags) : Exclure les produits dont le titre ou la description contient un mot que le proche déteste.
// = 
// = Le Scoring : Attribuer une "note" à chaque produit (ex: un produit qui partage 3 tags avec le proche aura un meilleur score qu'un produit qui n'en partage qu'un).
// = 
// = Le Tri : Renvoyer les résultats classés du plus pertinent au moins pertinent.
// = 
// ==========================================================

class cMatchingEngine
{
    /**
     * Génère une liste d'idées cadeaux ciblées pour un proche donné.
     * 
     * @param cProche $oProche L'objet du proche pour qui on cherche un cadeau
     * @param int $limit Le nombre maximum de recommandations à renvoyer
     * @return array Tableau associatif contenant les ID des produits et leur score
     */
    public static function generer_recommandations(cProche $oProche, int $limit = 5) : array
    {
        // ---------------------------------------------------------------------
        // 1. Récupération des critères de recherche
        // ---------------------------------------------------------------------
        
        // A. Les centres d'intérêt du proche
        $tags_proche = $oProche->getTagsInteret();
        if (empty($tags_proche)) {
            // S'il n'y a aucun tag, on ne peut pas faire de matching précis.
            // On pourrait renvoyer les cadeaux les plus populaires par défaut.
            return []; 
        }

        // On extrait juste les IDs des termes (taxonomies) pour la requête
        $term_ids = [];
        foreach ($tags_proche as $term) {
            $term_ids[] = (int) $term->term_id;
        }

        // B. Le budget du Membre (qui a créé ce profil de proche)
        // L'auteur du CPT 'proche' correspond à l'ID de l'utilisateur Membre
        $membre_id = get_post_field('post_author', $oProche->getID());
        $oMembre   = new cMembre(['ID' => $membre_id]);
        $budget    = $oMembre->getBudgetPreference(); // array ['min' => X, 'max' => Y]

        // ---------------------------------------------------------------------
        // 2. Construction de la requête principale (WP_Query)
        // ---------------------------------------------------------------------
        // On cherche les produits qui ont AU MOINS UN tag en commun
        // ET qui respectent la fourchette de prix.
        $args = [
            'post_type'      => 'produit',       // Le CPT des professionnels
            'post_status'    => 'publish',       // Uniquement les produits en ligne
            'posts_per_page' => 50,              // On en récupère un panel large pour pouvoir les trier en PHP ensuite
            'fields'         => 'ids',           // Optimisation SQL : on ne ramène que les IDs des posts
            
            // Filtre sur les Tags (Centres d'intérêt)
            'tax_query'      => [
                [
                    'taxonomy' => 'interet',
                    'field'    => 'term_id',
                    'terms'    => $term_ids,
                    'operator' => 'IN'           // 'IN' = Il suffit d'une correspondance
                ]
            ],
            
            // Filtre sur le Prix (Budget)
            // *Prérequis : La classe cProduit devra sauvegarder le prix dans la meta '_prix'
            'meta_query'     => [
                [
                    'key'     => '_prix',
                    'value'   => [(int)$budget['min'], (int)$budget['max']],
                    'type'    => 'NUMERIC',
                    'compare' => 'BETWEEN'
                ]
            ]
        ];

        $query = new WP_Query($args);
        
        if (!$query->have_posts()) {
            return []; // Aucun produit ne correspond
        }

        // ---------------------------------------------------------------------
        // 3. Affinage en PHP : Anti-Tags et Scoring
        // ---------------------------------------------------------------------
        $produits_potentiels = [];
        $anti_tags = $oProche->getAntiTags(); // Ce qu'il/elle n'aime pas

        foreach ($query->posts as $produit_id) {
            
            // A. Filtrage des Anti-Tags
            // Si le produit contient un mot interdit, on l'exclut immédiatement
            if (self::contientAntiTags($produit_id, $anti_tags)) {
                continue; // On passe au produit suivant
            }

            // B. Calcul du Score de Pertinence
            $score = self::calculerScorePertinence($produit_id, $term_ids);

            // C. Ajout au tableau temporaire
            $produits_potentiels[] = [
                'produit_id' => $produit_id,
                'score'      => $score
            ];
        }

        // ---------------------------------------------------------------------
        // 4. Tri par pertinence (Du plus grand score au plus petit)
        // ---------------------------------------------------------------------
        usort($produits_potentiels, function($a, $b) {
            // Compare les scores : renvoie -1, 0, ou 1 (spaceship operator)
            return $b['score'] <=> $a['score']; 
        });

        // ---------------------------------------------------------------------
        // 5. Limitation et Retour
        // ---------------------------------------------------------------------
        // On ne garde que les X meilleurs résultats (ex: les 5 meilleurs)
        $resultats_finaux = array_slice($produits_potentiels, 0, $limit);

        /* 
         * Note d'implémentation : 
         * Ici, on retourne un tableau de données brutes : [['produit_id' => 12, 'score' => 3], ...]
         * Dans ton code d'affichage (ta vue), tu pourras instancier les objets :
         * foreach($resultats as $res) { $oProduit = new cProduit(['ID' => $res['produit_id']]); }
         */

        return $resultats_finaux;
    }


    // =========================================================================
    // MÉTHODES PRIVÉES (Utilitaires de calcul)
    // =========================================================================

    /**
     * Vérifie si le produit contient un "Anti-Tag" dans son titre ou sa description.
     * 
     * @param int $produit_id L'ID du produit
     * @param array $anti_tags Tableau de mots-clés interdits
     * @return bool True si un mot interdit est trouvé, False sinon.
     */
    private static function contientAntiTags(int $produit_id, array $anti_tags) : bool
    {
        if (empty($anti_tags)) return false;

        $titre = get_the_title($produit_id);
        
        // Attention : si tu utilises un constructeur de page pour tes produits, 
        // post_content pourrait contenir des balises. On nettoie tout ça.
        $description = wp_strip_all_tags(get_post_field('post_content', $produit_id)); 
        
        // On concatène et on passe tout en minuscules pour comparer sans distinction de casse
        $texte_a_verifier = strtolower($titre . ' ' . $description);

        foreach ($anti_tags as $mot_interdit) {
            $mot = strtolower(trim($mot_interdit));
            if (empty($mot)) continue;

            // Si le mot interdit est trouvé dans la chaine
            if (strpos($texte_a_verifier, $mot) !== false) {
                return true; 
            }
        }

        return false;
    }

    /**
     * Calcule le niveau de correspondance entre le produit et le proche.
     * Le score est basé sur le nombre exact de tags (taxonomies) en commun.
     * 
     * @param int $produit_id L'ID du produit testé
     * @param array $proche_term_ids Les IDs des tags du proche
     * @return int Le nombre de tags en commun (le score)
     */
    private static function calculerScorePertinence(int $produit_id, array $proche_term_ids) : int
    {
        // On récupère uniquement les IDs des tags attachés au produit
        $produit_term_ids = wp_get_post_terms($produit_id, 'interet', ['fields' => 'ids']);
        
        if (is_wp_error($produit_term_ids) || empty($produit_term_ids)) {
            return 0;
        }

        // On compare les deux tableaux : array_intersect garde uniquement les IDs présents dans les deux
        $tags_en_commun = array_intersect($proche_term_ids, $produit_term_ids);

        // Le score est tout simplement le nombre d'éléments en commun
        return count($tags_en_commun);
    }
}