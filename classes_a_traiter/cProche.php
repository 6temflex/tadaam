<?php

// ==========================================================
// =
// =    CLASSE PROCHE (Gère le CPT 'proche')
// =
// ==========================================================

class cProche
{
    private $ID;
    private $post;
    public  $custom;

    // Propriétés spécifiques
    private $_prenom;
    private $_lienParente;      // (string) ex: 'conjoint', 'maman', 'ami'
    private $_dateEvenement;    // (timestamp) Date clé (anniversaire, etc.)
    private $_antiTags;         // (array) Ce que la personne n'aime pas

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
    // Initialisation des données depuis wp_postmeta
    // -------------------------------------------------------------------------------------------
    protected function getDatas()
    {
        $this->custom = get_post_custom($this->ID);

        $this->_prenom        = (!empty($this->custom["_prenom"][0])) ? sanitize_text_field($this->custom["_prenom"][0]) : "";
        $this->_lienParente   = (!empty($this->custom["_lienParente"][0])) ? sanitize_text_field($this->custom["_lienParente"][0]) : "";
        $this->_dateEvenement = (!empty($this->custom["_dateEvenement"][0])) ? (int)$this->custom["_dateEvenement"][0] : time();
        
        $antiTags = (!empty($this->custom["_antiTags"][0])) ? maybe_unserialize($this->custom["_antiTags"][0]) : [];
        $this->_antiTags      = is_array($antiTags) ? $antiTags : [];
    }

    // =========================================================================
    // MÉTHODE CENTRALE DE MISE À JOUR (Identique à ton modèle cMission)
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

    // --- prenom ---
    public function getPrenom() : string { return $this->_prenom; }
    public function setPrenom(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->_prenom !== $p) {
            $this->_prenom = $p;
            $this->updateMeta('_prenom', $this->_prenom);
        }
    }

    // --- lienParente ---
    public function getLienParente() : string { return $this->_lienParente; }
    public function setLienParente(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->_lienParente !== $p) {
            $this->_lienParente = $p;
            $this->updateMeta('_lienParente', $this->_lienParente);
        }
    }

    // --- dateEvenement ---
    public function getDateEvenement() : int { return $this->_dateEvenement; }
    public function setDateEvenement(int $p = 0) : void 
    {
        if ($this->_dateEvenement !== $p) {
            $this->_dateEvenement = $p;
            $this->updateMeta('_dateEvenement', $this->_dateEvenement);
        }
    }

    // --- antiTags ---
    public function getAntiTags() : array { return $this->_antiTags; }
    public function setAntiTags(array $p = []) : void 
    {
        $clean = array_map('sanitize_text_field', $p);
        if ($this->_antiTags !== $clean) {
            $this->_antiTags = $clean;
            $this->updateMeta('_antiTags', $this->_antiTags);
        }
    }

    // =========================================================================
    // GESTION DES TAXONOMIES (Les Tags / Centres d'intérêt)
    // =========================================================================

    /**
     * Récupère les tags d'intérêt assignés à ce proche.
     * @return array Liste des termes (objets WP_Term)
     */
    public function getTagsInteret() : array
    {
        $terms = wp_get_post_terms($this->ID, 'interet');
        if (!is_wp_error($terms)) {
            return $terms;
        }
        return [];
    }

    /**
     * Assigne des tags d'intérêt à ce proche.
     * @param array $term_ids Tableau d'IDs de termes de la taxonomie 'interet'
     */
    public function setTagsInteret(array $term_ids) : bool
    {
        $term_ids = array_map('intval', $term_ids);
        $result = wp_set_post_terms($this->ID, $term_ids, 'interet', false);
        return !is_wp_error($result);
    }

    // =========================================================================
    // MÉTHODE DE CRÉATION (Static)
    // =========================================================================

    public static function create(array $args, int $pUserID = 0) : int
    {
        if (empty($args)) return -1;
        if ($pUserID <= 0) $pUserID = get_current_user_id();

        $prenom       = isset($args['prenom']) ? sanitize_text_field($args['prenom']) : 'Proche';
        $lien         = isset($args['lienParente']) ? sanitize_text_field($args['lienParente']) : '';
        $dateEvt      = isset($args['dateEvenement']) ? (int)$args['dateEvenement'] : time();
        $antiTags     = isset($args['antiTags']) && is_array($args['antiTags']) ? $args['antiTags'] : [];

        $postTitle = "Proche : " . $prenom . " (Membre #" . $pUserID . ")";

        $tabPost = [
            'post_type'    => 'proche',
            'post_title'   => wp_strip_all_tags($postTitle),
            'post_status'  => 'publish',
            'post_author'  => $pUserID,
            'meta_input'   => [
                '_prenom'        => $prenom,
                '_lienParente'   => $lien,
                '_dateEvenement' => $dateEvt,
                '_antiTags'      => $antiTags
            ]
        ];

        $postID = wp_insert_post($tabPost);

        // Si des tags ont été passés à la création, on les associe
        if (!is_wp_error($postID) && $postID > 0 && !empty($args['tags_interet'])) {
            $oProche = new self(['ID' => $postID]);
            $oProche->setTagsInteret($args['tags_interet']);
        }

        return $postID;
    }

} // End cProche