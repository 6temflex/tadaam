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
    private string $_preferredSellMode = 'direct';   // 'direct' ou 'affiliation'
    private string $_stripeAccountId = '';           // ID compte Stripe Connect
    private string $_siret = '';                     // SIRET optionnel
    private string $_shopStatus = 'verified';        // 'pending' | 'verified'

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
        $mode                      = (string) $this->getUserMetaValue('_preferredSellMode', 'direct');
        $this->_preferredSellMode  = in_array($mode, ['direct', 'affiliation'], true) ? $mode : 'direct';
        $this->_stripeAccountId    = (string) $this->getUserMetaValue('_stripeAccountId', '');
        $this->_siret              = (string) $this->getUserMetaValue('_siret', '');
        $shopStatus                = (string) $this->getUserMetaValue('_shopStatus', 'verified');
        $this->_shopStatus         = in_array($shopStatus, ['pending', 'verified'], true) ? $shopStatus : 'verified';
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

    // --- preferredSellMode ---
    public function getPreferredSellMode() : string
    {
        return $this->_preferredSellMode;
    }
    public function setPreferredSellMode(string $p = 'direct') : void
    {
        $clean = in_array($p, ['direct', 'affiliation'], true) ? $p : 'direct';
        if ($this->_preferredSellMode !== $clean) {
            $this->_preferredSellMode = $clean;
            $this->updateUserMeta('_preferredSellMode', $this->_preferredSellMode);
        }
    }

    // --- stripeAccountId ---
    public function getStripeAccountId() : string
    {
        return $this->_stripeAccountId;
    }
    public function setStripeAccountId(string $p = '') : void
    {
        $clean = sanitize_text_field($p);
        if ($this->_stripeAccountId !== $clean) {
            $this->_stripeAccountId = $clean;
            $this->updateUserMeta('_stripeAccountId', $this->_stripeAccountId);
        }
    }

    // --- siret ---
    public function getSiret() : string
    {
        return $this->_siret;
    }
    public function setSiret(string $p = '') : void
    {
        $clean = sanitize_text_field($p);
        if ($this->_siret !== $clean) {
            $this->_siret = $clean;
            $this->updateUserMeta('_siret', $this->_siret);
        }
    }

    // --- shopStatus ('pending' | 'verified') ---
    public function getShopStatus() : string
    {
        return $this->_shopStatus;
    }
    public function setShopStatus(string $p = 'pending') : void
    {
        $clean = in_array($p, ['pending', 'verified'], true) ? $p : 'pending';
        if ($this->_shopStatus !== $clean) {
            $this->_shopStatus = $clean;
            $this->updateUserMeta('_shopStatus', $this->_shopStatus);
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

    /**
     * Calcule les statistiques réelles du catalogue du partenaire.
     *
     * @return array<string, mixed>
     */
    public function getCatalogueStats() : array
    {
        $catalogue = $this->getCatalogue();
        $stats = [
            'total'                 => count($catalogue),
            'published'             => 0,
            'pending'               => 0,
            'draft'                 => 0,
            'pending_list'          => [],
            'total_vues'            => 0,
            'total_clics'           => 0,
            'total_shortlists'      => 0,
            'shortlists_by_product' => [],
        ];

        $productIdsMap = [];
        foreach ($catalogue as $oProduit) {
            $pid    = $oProduit->getID();
            $status = get_post_status($pid);

            $productIdsMap[$pid] = true;
            $stats['shortlists_by_product'][$pid] = 0;

            if ($status === 'publish') {
                $stats['published']++;
            } elseif ($status === 'pending') {
                $stats['pending']++;
                $stats['pending_list'][] = $oProduit;
            } else {
                $stats['draft']++;
            }

            $stats['total_vues']  += max(0, (int) get_post_meta($pid, '_td_vues', true));
            $stats['total_clics'] += max(0, (int) get_post_meta($pid, '_td_clics', true));
        }

        // Compte des ajouts en Boîte à idées à partir des CPT 'proche'
        if (!empty($productIdsMap)) {
            $procheQuery = new WP_Query([
                'post_type'      => 'proche',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'no_found_rows'  => true,
            ]);

            if ($procheQuery->have_posts()) {
                foreach ($procheQuery->posts as $procheId) {
                    $saved = get_post_meta((int) $procheId, '_idees_sauvegardees', true);
                    if (!is_array($saved)) {
                        continue;
                    }
                    foreach (array_unique(array_map('intval', $saved)) as $savedPid) {
                        if (isset($productIdsMap[$savedPid])) {
                            $stats['shortlists_by_product'][$savedPid]++;
                            $stats['total_shortlists']++;
                        }
                    }
                }
            }
        }

        return $stats;
    }

} // End cPartenairePro