<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    CLASSE PARTENAIRE PRO B2B (Hérite de cUser)
// =
// ==========================================================

class cPartenairePro extends cUser
{
    // ------------------------------------------------------
    // DATAs Spécifiques au Partenaire Pro (issues de wp_usermeta)
    // ------------------------------------------------------
    private string $_companyName = '';          // Nom de la boutique / société
    private string $_shopUrl = '';              // URL du site e-commerce du pro
    private string $_shopLogo = '';             // URL ou ID de l'image du logo
    private string $_shortDescription = '';     // Courte description de l'activité
    private string $_subscriptionStatus = 'gratuit'; // Statut (ex: 'gratuit', 'premium')

    // Données Mémoires (Cache)
    private ?array $_catalogue = null;          // Stockera le tableau d'objets 'cProduit'

    // -------------------------------------------------------------------------------------------
    // Initialisation Surchargée
    // -------------------------------------------------------------------------------------------
    protected function getDatas() : void
    {
        // 1. Appel de l'initialisation de la classe Mère (cUser)
        parent::getDatas();

        // 2. Chargement des métadonnées spécifiques au Pro
        $this->_companyName        = (string) $this->getUserMetaValue('_companyName', '');
        $this->_shopUrl            = (string) $this->getUserMetaValue('_shopUrl', '');
        $this->_shopLogo           = (string) $this->getUserMetaValue('_shopLogo', '');
        $this->_shortDescription   = (string) $this->getUserMetaValue('_shortDescription', '');
        $this->_subscriptionStatus = (string) $this->getUserMetaValue('_subscriptionStatus', 'gratuit');
    }

    // =========================================================================
    // GETTERS & SETTERS (Spécifiques Partenaire Pro)
    // =========================================================================

    // --- companyName ---
    public function getCompanyName() : string 
    { 
        return $this->_companyName; 
    }
    public function setCompanyName(string $p = "") : void 
    {
        $p = sanitize_text_field($p);
        if ($this->getCompanyName() !== $p) {
            $this->_companyName = $p;
            $this->updateUserMeta('_companyName', $this->_companyName);
        }
    }

    // --- shopUrl ---
    public function getShopUrl() : string 
    { 
        return $this->_shopUrl; 
    }
    public function setShopUrl(string $p = "") : void 
    {
        $p = esc_url_raw($p);
        if ($this->getShopUrl() !== $p) {
            $this->_shopUrl = $p;
            $this->updateUserMeta('_shopUrl', $this->_shopUrl);
        }
    }

    // --- shopLogo ---
    public function getShopLogo() : string 
    { 
        return $this->_shopLogo; 
    }
    public function setShopLogo(string $p = "") : void 
    {
        $p = esc_url_raw($p);
        if ($this->getShopLogo() !== $p) {
            $this->_shopLogo = $p;
            $this->updateUserMeta('_shopLogo', $this->_shopLogo);
        }
    }

    // --- shortDescription ---
    public function getShortDescription() : string 
    { 
        return $this->_shortDescription; 
    }
    public function setShortDescription(string $p = "") : void 
    {
        $p = sanitize_textarea_field($p);
        if ($this->getShortDescription() !== $p) {
            $this->_shortDescription = $p;
            $this->updateUserMeta('_shortDescription', $this->_shortDescription);
        }
    }

    // --- subscriptionStatus ---
    public function getSubscriptionStatus() : string 
    { 
        return $this->_subscriptionStatus; 
    }
    public function setSubscriptionStatus(string $p = "") : void 
    {
        $p = sanitize_key($p);
        if ($this->getSubscriptionStatus() !== $p) {
            $this->_subscriptionStatus = $p;
            $this->updateUserMeta('_subscriptionStatus', $this->_subscriptionStatus);
        }
    }

    // =========================================================================
    // MÉTHODES MÉTIER (Gestion du Catalogue)
    // =========================================================================

    /**
     * Récupère tous les produits (CPT 'produit') créés par ce Pro.
     * @return array Tableau d'objets cProduit
     */
    public function getCatalogue() : array
    {
        if ($this->_catalogue === null) {
            $this->_catalogue = [];
            
            $args = [
                'post_type'      => 'produit',
                'posts_per_page' => -1,
                'author'         => $this->getID(),
                'post_status'    => ['publish', 'draft', 'pending']
            ];

            $query = new WP_Query($args);
            if ($query->have_posts()) {
                foreach ($query->posts as $post) {
                    $this->_catalogue[] = new cProduit(['ID' => $post->ID]);
                }
            }
        }

        return $this->_catalogue;
    }

} // End cPartenairePro