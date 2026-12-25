<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    CLASSE MÈRE QUI GÈRE LES UTILISATEURS (Base)
// =
// ==========================================================

class cUser
{
    protected int $_ID = 0;
    protected $_user = null; // Objet WP_User natif

    // ------------------------------------------------------
    // DATAs Natives WordPress (issues de wp_users)
    // ------------------------------------------------------
    protected string $_email = '';
    protected string $_login = '';
    protected string $_dateRegistered = '';

    // ------------------------------------------------------
    // DATAs Métas Communes (issues de wp_usermeta)
    // ------------------------------------------------------
    protected string $_firstName = '';
    protected string $_lastName = '';
    protected string $_phone = '';

    // Tracabilité
    protected int $_lastLoginDate = 0;

    // -------------------------------------------------------------------------------------------
    // Constructeur
    // -------------------------------------------------------------------------------------------
    function __construct($args = "") 
    {
        if ($args == "") return;

        // Si on passe un objet WP_User directement
        if (isset($args['user']) && is_a($args['user'], 'WP_User')) {
            $this->_user = $args['user'];
        } 
        // Sinon on instancie via l'ID
        else if (isset($args['ID']) && (int)$args['ID'] > 0) {
            $this->_user = get_userdata((int)$args['ID']);
        } 
        else {
            return;
        }

        if ($this->_user) {
            $this->_ID = $this->_user->ID;
            $this->getDatas();
        }
    }

    // -------------------------------------------------------------------------------------------
    // Initialisation des données
    // -------------------------------------------------------------------------------------------
    protected function getDatas() : void
    {
        // Données de la table wp_users
        $this->_email          = (string) $this->_user->user_email;
        $this->_login          = (string) $this->_user->user_login;
        $this->_dateRegistered = (string) $this->_user->user_registered; // Format "Y-m-d H:i:s"

        // Données de la table wp_usermeta
        $this->_firstName      = (string) $this->getUserMetaValue('first_name', '');
        $this->_lastName       = (string) $this->getUserMetaValue('last_name', '');
        $this->_phone          = (string) $this->getUserMetaValue('_phone', '');
        $this->_lastLoginDate  = (int) $this->getUserMetaValue('_last_login_date', 0);
    }

    // =========================================================================
    // MÉTHODES CENTRALES POUR LES METADATAS (Adaptation pour User)
    // =========================================================================
    protected function getUserMetaValue(string $key, $default = '') 
    {
        if ($this->getID() <= 0) return $default;
        
        $value = get_user_meta($this->getID(), $key, true);
        return ($value !== '' && $value !== null) ? $value : $default;
    }

    protected function updateUserMeta(string $meta_key, $value) : bool 
    {
        // update_user_meta renvoie true si BDD mise à jour, false si échec ou identique
        return update_user_meta($this->getID(), $meta_key, $value);
    }

    // =========================================================================
    // GETTERS & SETTERS (Propriétés communes)
    // =========================================================================
    
    public function getID() : int 
    {
        return (int) $this->_ID;
    }

    public function getEmail() : string { return $this->_email; }
    // Note : Pas de setter pour l'email ici car cela implique une modif dans wp_users (wp_update_user) et potentiellement une validation.

    // --- firstName ---
    public function getFirstName() : string 
    { 
        return $this->_firstName; 
    }
    public function setFirstName(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->getFirstName() !== $p) {
            $this->_firstName = $p;
            $this->updateUserMeta('first_name', $this->_firstName);
        }
    }

    // --- lastName ---
    public function getLastName() : string 
    { 
        return $this->_lastName; 
    }
    public function setLastName(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->getLastName() !== $p) {
            $this->_lastName = $p;
            $this->updateUserMeta('last_name', $this->_lastName);
        }
    }

    // --- phone ---
    public function getPhone() : string 
    { 
        return $this->_phone; 
    }
    public function setPhone(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->getPhone() !== $p) {
            $this->_phone = $p;
            $this->updateUserMeta('_phone', $this->_phone);
        }
    }

    // --- Rôles ---
    public function hasRole(string $role_slug) : bool
    {
        if(empty($this->_user)) return false;
        return in_array($role_slug, (array) $this->_user->roles);
    }

} // End cUser