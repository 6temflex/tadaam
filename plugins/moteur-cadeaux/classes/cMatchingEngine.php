<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    CLASSE MOTEUR DE MATCHING (cMatchingEngine)
// =    "Le cerveau de l'application Giftoom"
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
     * Retourne la fourchette de budget effective pour un proche :
     * son budget dédié s'il est défini, sinon le budget global du membre.
     *
     * @return array{min: int, max: int}
     */
    public static function getEffectiveBudget(cProche $oProche) : array
    {
        $dedie = $oProche->getBudgetDedie();
        if (is_array($dedie) && isset($dedie['min'], $dedie['max'])) {
            return [
                'min' => max(0, (int) $dedie['min']),
                'max' => max(max(0, (int) $dedie['min']), (int) $dedie['max']),
            ];
        }

        $membre_id = (int) get_post_field('post_author', $oProche->getID());
        $oMembre   = new cMembre(['ID' => $membre_id]);
        return $oMembre->getBudgetPreference();
    }

    /**
     * Retourne les termes 'interet' (WP_Term) partagés entre un proche et un produit.
     *
     * @return array<int, WP_Term>
     */
    public static function getMatchingTags(cProche $oProche, cProduit $oProduit) : array
    {
        $procheTags  = $oProche->getTagsInteret();
        $produitTags = $oProduit->getTagsInteret();

        if (empty($procheTags) || empty($produitTags)) {
            return [];
        }

        $procheIds = [];
        foreach ($procheTags as $term) {
            $procheIds[(int) $term->term_id] = true;
        }

        $matching = [];
        foreach ($produitTags as $term) {
            if (isset($procheIds[(int) $term->term_id])) {
                $matching[] = $term;
            }
        }

        return $matching;
    }

    /**
     * Génère une liste d'idées cadeaux ciblées pour un proche donné.
     * 
     * @param cProche $oProche L'objet du proche pour qui on cherche un cadeau
     * @param int $limit Le nombre maximum de recommandations à renvoyer
     * @return array Tableau associatif contenant les ID des produits et leur score
     */
    public static function generer_recommandations(cProche $oProche, int $limit = 5) : array
    {
        // 1. Récupération des critères de recherche
        $tags_proche = $oProche->getTagsInteret();
        if (empty($tags_proche)) {
            return []; // Sans centre d'intérêt, le matching personnalisé est impossible
        }

        $term_ids = [];
        foreach ($tags_proche as $term) {
            $term_ids[] = (int) $term->term_id;
        }

        $budget     = self::getEffectiveBudget($oProche);
        $age_proche = $oProche->getAge(); // null si date de naissance non renseignée

        // 2. Requête SQL allégée (Statut, Tags et Budget DECIMAL uniquement)
        $args = [
            'post_type'      => 'produit',
            'post_status'    => 'publish',
            'posts_per_page' => 100, // Large échantillon pour le tri PHP
            'fields'         => 'ids',

            'tax_query'      => [
                [
                    'taxonomy' => 'interet',
                    'field'    => 'term_id',
                    'terms'    => $term_ids,
                    'operator' => 'IN'
                ]
            ],

            'meta_query'     => [
                [
                    'key'     => '_prix',
                    'value'   => [(float) $budget['min'], (float) $budget['max']],
                    'type'    => 'DECIMAL(10,2)',
                    'compare' => 'BETWEEN'
                ]
            ]
        ];

        $query = new WP_Query($args);
        
        if (!$query->have_posts()) {
            return []; 
        }

        // 3. Affinage en PHP (Âge, Anti-Tags et Scoring)
        $produits_potentiels = [];
        $anti_tags = $oProche->getAntiTags(); 

        foreach ($query->posts as $produit_id) {
            
            $oProduit = new cProduit(['ID' => $produit_id]);

            // A. Filtrage de l'âge en PHP (uniquement si la date de naissance est renseignée)
            if ($age_proche !== null && ($age_proche < $oProduit->getAgeMin() || $age_proche > $oProduit->getAgeMax())) {
                continue;
            }
            
            // B. Filtrage des mots interdits (Anti-Tags)
            if (self::contientAntiTags($produit_id, $anti_tags)) {
                continue; 
            }

            // C. Calcul du Score de Pertinence
            $score = self::calculerScorePertinence($produit_id, $term_ids);

            $produits_potentiels[] = [
                'produit_id' => $produit_id,
                'score'      => $score
            ];
        }

        // 4. Tri par pertinence et limitation
        usort($produits_potentiels, function($a, $b) {
            return $b['score'] <=> $a['score']; 
        });

        return array_slice($produits_potentiels, 0, $limit);
    }

    // =========================================================================
    // MÉTHODES PRIVÉES (Utilitaires de calcul)
    // =========================================================================

    /**
     * Vérifie si le produit contient un "Anti-Tag" dans son titre ou sa description.
     */
    private static function contientAntiTags(int $produit_id, array $anti_tags) : bool
    {
        if (empty($anti_tags)) return false;

        $titre = get_the_title($produit_id);
        $description = wp_strip_all_tags(get_post_field('post_content', $produit_id));

        // Passage en minuscules UTF-8 pour gérer correctement les accents français
        $texte_a_verifier = mb_strtolower($titre . ' ' . $description, 'UTF-8');

        foreach ($anti_tags as $mot_interdit) {
            $mot = mb_strtolower(trim((string) $mot_interdit), 'UTF-8');
            if ($mot === '') continue;

            // Frontières de mots Unicode : évite que "vin" n'exclue "vintage" ou "divin"
            $pattern = '/(?<![\p{L}\p{N}])' . preg_quote($mot, '/') . '(?![\p{L}\p{N}])/u';
            if (preg_match($pattern, $texte_a_verifier) === 1) {
                return true;
            }
        }

        return false;
    }

    /**
     * Calcule le niveau de correspondance (score) basé sur le nombre exact de tags en commun.
     */
    private static function calculerScorePertinence(int $produit_id, array $proche_term_ids) : int
    {
        $produit_term_ids = wp_get_post_terms($produit_id, 'interet', ['fields' => 'ids']);
        
        if (is_wp_error($produit_term_ids) || empty($produit_term_ids)) {
            return 0;
        }

        $tags_en_commun = array_intersect($proche_term_ids, $produit_term_ids);
        
        return count($tags_en_commun);
    }

    /**
     * Génère des recommandations de secours (basées uniquement sur l'âge et le budget).
     *
     * @param cProche $oProche L'objet du proche
     * @param array $exclure_ids Tableau des IDs de produits déjà affichés pour ne pas faire de doublons
     * @param int $limit Nombre de suggestions
     * @return array
     */
    public static function generer_recommandations_elargies(cProche $oProche, array $exclure_ids = [], int $limit = 4) : array
    {
        // 1. Budget effectif et Âge
        $budget     = self::getEffectiveBudget($oProche);
        $age_proche = $oProche->getAge(); // null si non renseigné

        // 2. Requête SQL simple et performante (Uniquement le Budget en DECIMAL)
        $args = [
            'post_type'      => 'produit',
            'post_status'    => 'publish',
            'posts_per_page' => 50, // On récupère un lot pour le filtrer en PHP
            'fields'         => 'ids',
            'orderby'        => 'rand',
            'meta_query'     => [
                [
                    'key'     => '_prix',
                    'value'   => [(float) $budget['min'], (float) $budget['max']],
                    'type'    => 'DECIMAL(10,2)',
                    'compare' => 'BETWEEN'
                ]
            ]
        ];

        if (!empty($exclure_ids)) {
            $args['post__not_in'] = $exclure_ids;
        }

        $query = new WP_Query($args);

        // 3. Filtrage précis en PHP (Âge + Anti-tags)
        $resultats = [];
        if ($query->have_posts()) {
            foreach ($query->posts as $produit_id) {

                // On arrête si on a atteint notre limite (ex: 4 produits)
                if (count($resultats) >= $limit) {
                    break;
                }

                $oProduit = new cProduit(['ID' => $produit_id]);

                // Vérification de l'âge uniquement si renseigné
                if ($age_proche !== null && ($age_proche < $oProduit->getAgeMin() || $age_proche > $oProduit->getAgeMax())) {
                    continue; // Ce produit ne correspond pas à l'âge, on passe au suivant
                }

                // Vérification des mots interdits
                if (self::contientAntiTags($produit_id, $oProche->getAntiTags())) {
                    continue; // Contient un mot interdit, on passe au suivant
                }

                // Si tout est bon, on l'ajoute à la sélection !
                $resultats[] = [
                    'produit_id' => $produit_id,
                    'score'      => 0 
                ];
            }
        }
        
        return $resultats;
    }




}
