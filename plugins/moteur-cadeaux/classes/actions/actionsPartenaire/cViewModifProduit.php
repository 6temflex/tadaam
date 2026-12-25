<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MODIFICATION PRODUIT B2B (Vue 12 / 12b Stitch)
// =    (Réutilise l'éditeur unifié cViewAjoutProduit::renderEditor)
// =
// ==========================================================

class cViewModifProduit
{
    public function __construct()
    {
        add_shortcode( 'modifier_produit', [ $this, 'renderForm' ] );
    }

    public function renderForm() : string
    {
        if ( ! is_user_logged_in() || ! current_user_can( 'edit_produits' ) ) {
            return '<div class="td-notice is-error">Accès réservé aux partenaires professionnels.</div>';
        }

        $produit_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;
        $post       = get_post( $produit_id );

        if ( ! $post || $post->post_type !== 'produit' || (int) $post->post_author !== get_current_user_id() ) {
            return '<div class="td-notice is-error">Produit introuvable ou accès refusé.</div>';
        }

        $oProduit = new cProduit( [ 'ID' => $produit_id ] );
        return cViewAjoutProduit::renderEditor( $oProduit );
    }
}

new cViewModifProduit();
