<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    CLASSE MODÉRATEUR (Hérite de cUser)
// =    Gère la validation du catalogue B2B depuis le Front-End
// =
// ==========================================================

class cModerateur extends cUser
{
    public function __construct($args = "") 
    {
        parent::__construct($args);
        
        // Sécurité : on vide l'instance si l'utilisateur n'a pas les droits
        if ($this->getID() > 0 && !$this->estModerateur()) {
            $this->_ID = 0;
            $this->_user = null;
        }
    }

    public function estModerateur(): bool 
    {
        if (empty($this->_user)) return false;
        
        $roles = (array) $this->_user->roles;
        // On autorise le rôle métier OU le super-admin technique
        return in_array('moderateur_plateforme', $roles) || in_array('administrator', $roles);
    }

    // =========================================================================
    // MÉTHODES MÉTIER : MODÉRATION DES PRODUITS (B2B)
    // =========================================================================

    public function getNombreProduitsEnAttente(): int 
    {
        if (!$this->estModerateur()) return 0;

        $args = [
            'post_type'   => 'produit',
            'post_status' => 'pending',
            'fields'      => 'ids' 
        ];
        $query = new WP_Query($args);
        
        return $query->found_posts;
    }

    public function validerProduit(int $produitID): bool
    {
        if (!$this->estModerateur()) return false;

        // Vérification que le post ciblé est bien un produit existant
        $post_cible = get_post($produitID);
        if (!$post_cible || $post_cible->post_type !== 'produit') {
            return false;
        }

        $post = [
            'ID'          => $produitID,
            'post_status' => 'publish'
        ];

        $result = wp_update_post($post);

        if (!is_wp_error($result)) {
            $this->logAction("Validation du produit ID: $produitID");
            return true;
        }
        return false;
    }

    public function logAction(string $message): void 
    {
        error_log('[MOTEUR-CADEAUX MODERATION] ' . $this->getFirstName() . ' : ' . $message);
    }
}