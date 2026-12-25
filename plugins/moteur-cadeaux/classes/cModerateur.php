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

    public function getProduitsEnAttente(): array
    {
        if (!$this->estModerateur()) return [];

        $query = new WP_Query([
            'post_type'      => 'produit',
            'post_status'    => 'pending',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'ASC',
        ]);

        $items = [];
        if ($query->have_posts()) {
            foreach ($query->posts as $post) {
                $items[] = new cProduit(['ID' => $post->ID]);
            }
        }
        return $items;
    }

    public function validerProduit(int $produitID): bool
    {
        if (!$this->estModerateur()) return false;

        $post_cible = get_post($produitID);
        if (!$post_cible || $post_cible->post_type !== 'produit') {
            return false;
        }

        $result = wp_update_post([
            'ID'          => $produitID,
            'post_status' => 'publish'
        ]);

        if (!is_wp_error($result)) {
            delete_post_meta($produitID, '_moderation_motif');
            $this->logAction("Validation du produit ID: $produitID");

            $author = get_userdata((int) $post_cible->post_author);
            if ($author && is_email($author->user_email)) {
                wp_mail(
                    $author->user_email,
                    'Votre produit Giftoom est en ligne !',
                    "Bonjour,\n\nVotre produit « " . $post_cible->post_title . " » a été validé par notre équipe et est désormais visible dans les recommandations Giftoom.\n\nCatalogue : " . home_url('/mon-catalogue/')
                );
            }
            return true;
        }
        return false;
    }

    public function refuserProduit(int $produitID, string $motif = ''): bool
    {
        if (!$this->estModerateur()) return false;

        $post_cible = get_post($produitID);
        if (!$post_cible || $post_cible->post_type !== 'produit') {
            return false;
        }

        $cleanMotif = sanitize_textarea_field($motif);
        $result = wp_update_post([
            'ID'          => $produitID,
            'post_status' => 'draft',
        ]);

        if (!is_wp_error($result)) {
            update_post_meta($produitID, '_moderation_motif', $cleanMotif);
            $this->logAction("Refus (renvoi brouillon) du produit ID: $produitID");

            $author = get_userdata((int) $post_cible->post_author);
            if ($author && is_email($author->user_email)) {
                $body = "Bonjour,\n\nVotre produit « " . $post_cible->post_title . " » nécessite quelques ajustements avant publication et a été replacé en brouillon.";
                if ($cleanMotif !== '') {
                    $body .= "\n\nMotif : " . $cleanMotif;
                }
                $body .= "\n\nModifier : " . home_url('/modifier-produit/?id=' . $produitID);
                wp_mail($author->user_email, 'Ajustements requis sur votre produit Giftoom', $body);
            }
            return true;
        }
        return false;
    }

    // =========================================================================
    // MÉTHODES MÉTIER : MODÉRATION DES BOUTIQUES PARTENAIRES
    // =========================================================================

    public function getBoutiquesEnAttente(): array
    {
        if (!$this->estModerateur()) return [];

        $users = get_users([
            'role'       => 'partenaire_pro',
            'meta_key'   => '_shopStatus',
            'meta_value' => 'pending',
            'orderby'    => 'registered',
            'order'      => 'ASC',
        ]);

        $boutiques = [];
        foreach ($users as $u) {
            $boutiques[] = new cPartenairePro(['ID' => (int) $u->ID]);
        }
        return $boutiques;
    }

    public function validerBoutique(int $proUserID): bool
    {
        if (!$this->estModerateur() || $proUserID <= 0) return false;

        $u = get_userdata($proUserID);
        if (!$u || !in_array('partenaire_pro', (array) $u->roles, true)) {
            return false;
        }

        $oPro = new cPartenairePro(['ID' => $proUserID]);
        $oPro->setShopStatus('verified');
        $this->logAction("Validation de la boutique Pro User ID: $proUserID");

        if (is_email($u->user_email)) {
            $shop = $oPro->getCompanyName() !== '' ? $oPro->getCompanyName() : $u->display_name;
            wp_mail(
                $u->user_email,
                'Votre boutique Giftoom Pro est activée !',
                "Bonjour,\n\nBonne nouvelle ! Votre boutique « " . $shop . " » a été validée par notre équipe.\n\nAccéder à votre tableau de bord : " . home_url('/espace-personnel-tableau-de-bord/')
            );
        }
        return true;
    }

    public function logAction(string $message): void 
    {
        error_log('[MOTEUR-CADEAUX MODERATION] ' . $this->getFirstName() . ' : ' . $message);
    }
}