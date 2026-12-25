<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    CLASSE PRODUIT (Gère le CPT 'produit')
// =
// ==========================================================

class cProduit
{
    private int $ID = 0;
    private $post = null;
    public array $custom = [];

    // ------------------------------------------------------
    // DATAs du Produit (issues de wp_postmeta)
    // ------------------------------------------------------
    private int $_proID = 0;                // ID de l'utilisateur (Partenaire Pro) propriétaire
    private float $_prix = 0.0;             // Prix TTC du produit
    private string $_typeVente = 'affiliation'; // 'affiliation' ou 'direct'

    // Si type = 'affiliation'
    private string $_urlAffiliation = '';   // URL de redirection avec code de tracking

    // Si type = 'direct'
    private float $_tauxCommission = 0.15;  // % que prend la plateforme (ex: 0.15 pour 15%)
    private int $_ageMin = 0;               // Âge minimum recommandé
    private int $_ageMax = 99;              // Âge maximum recommandé (99 pour sans limite)

    // -------------------------------------------------------------------------------------------
    // Constructeur
    // -------------------------------------------------------------------------------------------
    function __construct($args = "") 
    {
        if ($args == "") return;

        if (isset($args['post']) && $args['post'] != '') {
            $this->post = $args['post'];
        } else {
            if (isset($args['ID']) && (int)$args['ID'] > 0) {
                $this->post = get_post((int)$args['ID']);
            } else {
                return;
            }
        }

        if ($this->post) {
            $this->ID = $this->post->ID;
            $this->getDatas();
        }
    }

    // -------------------------------------------------------------------------------------------
    // Initialisation des données
    // -------------------------------------------------------------------------------------------
    protected function getDatas() : void
    {
        $rawCustom = get_post_custom($this->ID);
        $this->custom = is_array($rawCustom) ? $rawCustom : [];

        $this->_proID          = (!empty($this->custom["_proID"][0])) ? (int) $this->custom["_proID"][0] : 0;
        $this->_prix           = (!empty($this->custom["_prix"][0])) ? (float) $this->custom["_prix"][0] : 0.0;
        $this->_typeVente      = (!empty($this->custom["_typeVente"][0])) ? sanitize_text_field($this->custom["_typeVente"][0]) : "affiliation";
        $this->_urlAffiliation = (!empty($this->custom["_urlAffiliation"][0])) ? esc_url_raw($this->custom["_urlAffiliation"][0]) : "";

        // Taux par défaut à 15% si non renseigné
        $this->_tauxCommission = (isset($this->custom["_tauxCommission"][0]) && $this->custom["_tauxCommission"][0] !== '') ? (float) $this->custom["_tauxCommission"][0] : 0.15;

        // Tranche d'âge recommandée (indispensable pour le filtrage PHP de cMatchingEngine)
        $this->_ageMin = (isset($this->custom["_ageMin"][0]) && $this->custom["_ageMin"][0] !== '') ? max(0, (int) $this->custom["_ageMin"][0]) : 0;
        $this->_ageMax = (isset($this->custom["_ageMax"][0]) && $this->custom["_ageMax"][0] !== '') ? max(0, (int) $this->custom["_ageMax"][0]) : 99;
    }

    // =========================================================================
    // MÉTHODE CENTRALE DE MISE À JOUR
    // =========================================================================
    protected function updateMeta(string $meta_key, $value) : bool 
    {
        return update_post_meta($this->ID, $meta_key, $value);
    }

    // =========================================================================
    // GETTERS & SETTERS
    // =========================================================================

    public function getID() : int 
    {
        return (int) $this->ID;
    }

    public function getTitre() : string 
    {
        return get_the_title($this->ID);
    }

    public function getDescription() : string 
    {
        return get_post_field('post_content', $this->ID);
    }

    // --- proID ---
    public function getProID() : int { return $this->_proID; }
    public function setProID(int $p = 0) : void 
    {
        if ($this->_proID !== $p) {
            $this->_proID = $p;
            $this->updateMeta('_proID', $this->_proID);
        }
    }

    // --- prix ---
    public function getPrix() : float { return $this->_prix; }
    public function setPrix(float $p = 0.0) : void 
    {
        if ($this->_prix !== $p) {
            $this->_prix = $p;
            $this->updateMeta('_prix', $this->_prix);
        }
    }

    // --- typeVente ---
    public function getTypeVente() : string { return $this->_typeVente; }
    public function setTypeVente(string $p = "affiliation") : void 
    {
        $valides = ['affiliation', 'direct'];
        $p = in_array($p, $valides) ? $p : 'affiliation';

        if ($this->_typeVente !== $p) {
            $this->_typeVente = $p;
            $this->updateMeta('_typeVente', $this->_typeVente);
        }
    }

    // --- urlAffiliation ---
    public function getUrlAffiliation() : string { return $this->_urlAffiliation; }
    public function setUrlAffiliation(string $p = "") : void 
    {
        $p = esc_url_raw($p);
        if ($this->_urlAffiliation !== $p) {
            $this->_urlAffiliation = $p;
            $this->updateMeta('_urlAffiliation', $this->_urlAffiliation);
        }
    }

    // --- tauxCommission ---
    public function getTauxCommission() : float { return $this->_tauxCommission; }
    public function setTauxCommission(float $p = 0.15) : void 
    {
        if ($this->_tauxCommission !== $p) {
            $this->_tauxCommission = $p;
            $this->updateMeta('_tauxCommission', $this->_tauxCommission);
        }
    }

    public function getAgeMin() : int { return (int) $this->_ageMin; }

    public function setAgeMin(int $p = 0) : void
    {
        $p = max(0, $p);
        if ($this->_ageMin !== $p) {
            $this->_ageMin = $p;
            $this->updateMeta('_ageMin', $this->_ageMin);
        }
    }

    public function getAgeMax() : int { return (int) $this->_ageMax; }
    public function setAgeMax(int $p = 99) : void
    {
        $p = max(0, $p);
        if ($this->_ageMax !== $p) {
            $this->_ageMax = $p;
            $this->updateMeta('_ageMax', $this->_ageMax);
        }
    }

    // =========================================================================
    // GESTION DES TAXONOMIES (Les Tags / Centres d'intérêt du produit)
    // =========================================================================

    public function getTagsInteret() : array
    {
        $terms = wp_get_post_terms($this->ID, 'interet');
        if (!is_wp_error($terms)) {
            return $terms;
        }
        return [];
    }

    public function setTagsInteret(array $term_ids) : bool
    {
        $term_ids = array_map('intval', $term_ids);
        $result = wp_set_post_terms($this->ID, $term_ids, 'interet', false);
        return !is_wp_error($result);
    }

    // =========================================================================
    // MÉTHODES UTILITAIRES FINANCIÈRES (Pour Stripe Connect)
    // =========================================================================

    /**
     * Calcule la ventilation financière pour la vente directe via Stripe.
     * @return array Montants en centimes (format requis par Stripe)
     */
    public function calculerVentilationStripe() : array
    {
        // On travaille en centimes pour Stripe (ex: 15.50€ devient 1550)
        $prix_centimes = (int) round($this->_prix * 100);
        
        // Calcul de la commission de la plateforme
        $commission_centimes = (int) round($prix_centimes * $this->_tauxCommission);
        
        // Le reste part au vendeur (Destination account)
        $vendeur_centimes = $prix_centimes - $commission_centimes;

        return [
            'total_client'       => $prix_centimes,
            'part_vendeur'       => $vendeur_centimes,
            'commission_plateforme' => $commission_centimes
        ];
    }

    // =========================================================================
    // MÉTHODE DE CRÉATION (Static)
    // =========================================================================

    public static function create(array $args, int $pUserID = 0) : int
    {
        if (empty($args)) return -1;
        if ($pUserID <= 0) $pUserID = get_current_user_id();

        $titre       = isset($args['titre']) ? sanitize_text_field($args['titre']) : 'Produit sans titre';
        $description = isset($args['description']) ? wp_kses_post($args['description']) : '';
        $prix        = isset($args['prix']) ? (float)$args['prix'] : 0.0;
        $typeVente   = isset($args['typeVente']) ? sanitize_text_field($args['typeVente']) : 'affiliation';
        $urlAffil    = isset($args['urlAffiliation']) ? esc_url_raw($args['urlAffiliation']) : '';
        $ageMin = isset($args['ageMin']) ? (int)$args['ageMin'] : 0;
        $ageMax = isset($args['ageMax']) ? (int)$args['ageMax'] : 99;

        // Le produit commence en brouillon (modération "Human in the loop")
        $tabPost = [
            'post_type'    => 'produit',
            'post_title'   => $titre,
            'post_content' => $description,
            'post_status'  => 'pending', // 'pending' permet à l'admin de valider avant parution
            'post_author'  => $pUserID,
            'meta_input'   => [
                '_proID'          => $pUserID,
                '_prix'           => $prix,
                '_typeVente'      => $typeVente,
                '_urlAffiliation' => $urlAffil,
                '_tauxCommission' => 0.15 , // Valeur par défaut à la création
                '_ageMin' => $ageMin,
                '_ageMax' => $ageMax
            ]
        ];

        $postID = wp_insert_post($tabPost);

        if (!is_wp_error($postID) && $postID > 0 && !empty($args['tags_interet'])) {
            $oProduit = new self(['ID' => $postID]);
            $oProduit->setTagsInteret($args['tags_interet']);
        }

        return $postID;
    }

} // End cProduit