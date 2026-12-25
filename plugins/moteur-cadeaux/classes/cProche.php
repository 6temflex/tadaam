<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    CLASSE PROCHE (Gère le CPT 'proche')
// =
// ==========================================================

class cProche
{
    private int $ID = 0;
    private $post = null;
    public array $custom = [];

    // Propriétés spécifiques initialisées pour compatibilité PHP 8.5
    private string $_prenom = '';
    private string $_nom = '';
    private string $_lienParente = '';          // ex: 'conjoint', 'maman', 'ami'
    private int $_dateAnniversaire = 0;         // Timestamp UNIX (0 = non renseigné)
    private array $_antiTags = [];              // Ce que la personne n'aime pas
    private array $_autresEvenements = [];      // Dates secondaires (Noël, Mariage...)
    private array $_ideesSauvegardees = [];    // IDs des produits en Boîte à idées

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
    protected function getDatas() : void
    {
        $rawCustom = get_post_custom($this->ID);
        $this->custom = is_array($rawCustom) ? $rawCustom : [];

        $this->_prenom      = (!empty($this->custom["_prenom"][0])) ? sanitize_text_field($this->custom["_prenom"][0]) : "";
        $this->_nom         = (!empty($this->custom["_nom"][0])) ? sanitize_text_field($this->custom["_nom"][0]) : "";
        $this->_lienParente = (!empty($this->custom["_lienParente"][0])) ? sanitize_text_field($this->custom["_lienParente"][0]) : "";

        // Chargement de l'anniversaire principal (0 si non renseigné, jamais time() par défaut)
        $this->_dateAnniversaire = (!empty($this->custom["_dateAnniversaire"][0])) ? (int) $this->custom["_dateAnniversaire"][0] : 0;

        // Chargement des antitags (désérialisation sécurisée)
        $antiTags = (!empty($this->custom["_antiTags"][0])) ? maybe_unserialize($this->custom["_antiTags"][0]) : [];
        $this->_antiTags = is_array($antiTags) ? array_values(array_map('sanitize_text_field', $antiTags)) : [];

        // Chargement des événements secondaires (désérialisation sécurisée)
        $autresEvts = (!empty($this->custom["_autresEvenements"][0])) ? maybe_unserialize($this->custom["_autresEvenements"][0]) : [];
        $this->_autresEvenements = is_array($autresEvts) ? $autresEvts : [];

        // Chargement de la Boîte à idées (IDs de produits en entiers uniques)
        $shortlist = (!empty($this->custom["_idees_sauvegardees"][0])) ? maybe_unserialize($this->custom["_idees_sauvegardees"][0]) : [];
        $this->_ideesSauvegardees = is_array($shortlist)
            ? array_values(array_unique(array_filter(array_map('intval', $shortlist))))
            : [];
    }

    // =========================================================================
    // MÉTHODE CENTRALE DE MISE À JOUR
    // =========================================================================
    protected function updateMeta(string $meta_key, $value) : bool 
    {
        return update_post_meta($this->ID, $meta_key, $value);
    }

    // =========================================================================
    // GETTERS & SETTERS STANDARDS
    // =========================================================================

    public function getID() : int 
    {
        return (int) $this->ID;
    }

    public function getPrenom() : string { return $this->_prenom; }
    public function setPrenom(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->_prenom !== $p) {
            $this->_prenom = $p;
            $this->updateMeta('_prenom', $this->_prenom);
        }
    }
    public function getNom() : string { return $this->_nom; }
    public function setNom(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->_nom !== $p) {
            $this->_nom = $p;
            $this->updateMeta('_nom', $this->_nom);
        }
    }

    public function getLienParente() : string { return $this->_lienParente; }
    public function setLienParente(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->_lienParente !== $p) {
            $this->_lienParente = $p;
            $this->updateMeta('_lienParente', $this->_lienParente);
        }
    }

    // --- Anniversaire (Date Principale) ---
    public function getDateAnniversaire() : int { return $this->_dateAnniversaire; }
    public function setDateAnniversaire(int $p = 0) : void
    {
        if ($this->_dateAnniversaire !== $p) {
            $this->_dateAnniversaire = $p;
            $this->updateMeta('_dateAnniversaire', $this->_dateAnniversaire);
        }
    }

    /**
     * Calcule l'âge exact en années révolues à partir de la date de naissance.
     * Retourne null si la date de naissance n'est pas renseignée.
     */
    public function getAge() : ?int
    {
        if ($this->_dateAnniversaire <= 0) {
            return null;
        }

        $tz = wp_timezone();
        $naissance = (new DateTimeImmutable('@' . $this->_dateAnniversaire))->setTimezone($tz);
        $aujourdhui = new DateTimeImmutable('today', $tz);

        if ($naissance > $aujourdhui) {
            return 0;
        }

        return $naissance->diff($aujourdhui)->y;
    }

    public function getAntiTags() : array { return $this->_antiTags; }
    public function setAntiTags(array $p = []) : void
    {
        // Nettoyage, suppression des entrées vides et dédoublonnage
        $clean = array_values(array_unique(array_filter(array_map('sanitize_text_field', array_map('trim', $p)))));
        if ($this->_antiTags !== $clean) {
            $this->_antiTags = $clean;
            $this->updateMeta('_antiTags', $this->_antiTags);
        }
    }

    // =========================================================================
    // GESTION DE LA BOÎTE À IDÉES (Shortlist)
    // =========================================================================

    /**
     * Retourne la liste des IDs produits sauvegardés pour ce proche.
     */
    public function getIdeesSauvegardees() : array
    {
        return $this->_ideesSauvegardees;
    }

    /**
     * Ajoute un produit dans la Boîte à idées du proche.
     */
    public function addIdeeSauvegardee(int $produit_id) : bool
    {
        if ($produit_id <= 0) {
            return false;
        }

        if (!in_array($produit_id, $this->_ideesSauvegardees, true)) {
            $this->_ideesSauvegardees[] = $produit_id;
            $this->_ideesSauvegardees = array_values($this->_ideesSauvegardees);
            return $this->updateMeta('_idees_sauvegardees', $this->_ideesSauvegardees);
        }

        return true;
    }

    /**
     * Retire un produit de la Boîte à idées du proche.
     */
    public function removeIdeeSauvegardee(int $produit_id) : bool
    {
        $filtered = array_values(array_diff($this->_ideesSauvegardees, [$produit_id]));
        if ($filtered !== $this->_ideesSauvegardees) {
            $this->_ideesSauvegardees = $filtered;
            return $this->updateMeta('_idees_sauvegardees', $this->_ideesSauvegardees);
        }

        return true;
    }

    // =========================================================================
    // GESTION DES ÉVÉNEMENTS MULTIPLES
    // =========================================================================

    public function getAutresEvenements() : array 
    { 
        return $this->_autresEvenements; 
    }

    /**
     * Ajoute une nouvelle date secondaire à la liste.
     * @param string $label Ex: "Anniversaire de mariage"
     * @param int $timestamp La date en format UNIX
     * @return bool Vrai si l'enregistrement a réussi
     */
    public function addEvenement(string $label, int $timestamp) : bool 
    {
        $cleanLabel = sanitize_text_field($label);
        
        if (!empty($cleanLabel) && $timestamp > 0) {
            // Ajout au tableau existant en mémoire
            $this->_autresEvenements[] = [
                'label' => $cleanLabel,
                'date'  => $timestamp
            ];
            // Sauvegarde immédiate en base de données et renvoi du résultat (true/false)
            return $this->updateMeta('_autresEvenements', $this->_autresEvenements);
        }
        return false;
    }

    /**
     * Supprime un événement secondaire spécifique basé sur son index dans le tableau.
     * @param int $index La position de l'événement dans le tableau
     */
    public function removeEvenement(int $index) : void
    {
        if (isset($this->_autresEvenements[$index])) {
            unset($this->_autresEvenements[$index]);
            // Réindexation propre du tableau après suppression
            $this->_autresEvenements = array_values($this->_autresEvenements);
            $this->updateMeta('_autresEvenements', $this->_autresEvenements);
        }
    }

    // =========================================================================
    // GESTION DES TAXONOMIES (Les Tags / Centres d'intérêt)
    // =========================================================================

    public function getTagsInteret() : array
    {
        $terms = wp_get_post_terms($this->ID, 'interet');
        if (!is_wp_error($terms)) {
            return $terms;
        }
        return [];
    }

    /**
     * Remplace tous les tags d'un coup (Utilisé à la création du proche)
     * @param array $term_ids Tableau d'IDs
     */
    public function setTagsInteret(array $term_ids) : bool
    {
        $term_ids = array_map('intval', $term_ids);
        $result = wp_set_post_terms($this->ID, $term_ids, 'interet', false);
        return !is_wp_error($result);
    }

    /**
     * Ajoute un tag d'intérêt unique sans écraser les existants (Pour l'AJAX)
     * @param int $term_id ID de la taxonomie
     */
    public function addTagInteret(int $term_id) : bool 
    {
        // Le paramètre "true" dit à WordPress d'ajouter à la liste (append)
        $result = wp_set_post_terms($this->ID, [$term_id], 'interet', true);
        return !is_wp_error($result);
    }

    /**
     * Supprime un tag d'intérêt spécifique (Pour l'AJAX)
     * @param int $term_id ID de la taxonomie
     */
    public function removeTagInteret(int $term_id) : bool 
    {
        // wp_remove_object_terms est la fonction native la plus rapide et sûre
        $result = wp_remove_object_terms($this->ID, $term_id, 'interet');
        return !is_wp_error($result);
    }

    // =========================================================================
    // ACTIONS SUR LE CPT
    // =========================================================================

    /**
     * Place ce proche dans la corbeille WordPress (Réversible).
     * @return bool
     */
    public function trash() : bool
    {
        if ($this->ID > 0) {
            $result = wp_trash_post($this->ID);
            return $result !== false;
        }
        return false;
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
        // 0 par défaut si aucune date n'est fournie
        $dateAnniv    = isset($args['dateAnniversaire']) ? (int) $args['dateAnniversaire'] : 0;
        $antiTags     = isset($args['antiTags']) && is_array($args['antiTags'])
            ? array_values(array_unique(array_filter(array_map('sanitize_text_field', array_map('trim', $args['antiTags'])))))
            : [];

        $nom = isset($args['nom']) ? sanitize_text_field($args['nom']) : '';
        $postTitle = "Proche : " . $prenom . " " . $nom . " (Membre #" . $pUserID . ")";

        $tabPost = [
            'post_type'    => 'proche',
            'post_title'   => wp_strip_all_tags($postTitle),
            'post_status'  => 'publish',
            'post_author'  => $pUserID,
            'meta_input'   => [
                '_prenom'             => $prenom,
                '_nom'                => $nom,
                '_lienParente'        => $lien,
                '_dateAnniversaire'   => $dateAnniv,
                '_antiTags'           => $antiTags,
                '_autresEvenements'   => [], // Tableau vide à la création
                '_idees_sauvegardees' => []  // Boîte à idées initialisée vide
            ]
        ];

        $postID = wp_insert_post($tabPost);

        if (!is_wp_error($postID) && $postID > 0 && !empty($args['tags_interet'])) {
            $oProche = new self(['ID' => $postID]);
            $oProche->setTagsInteret($args['tags_interet']);
        }

        return $postID;
    }

} // End cProche