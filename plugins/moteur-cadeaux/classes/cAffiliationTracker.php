<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    SERVICE : TRACKING DES CLICS D'AFFILIATION (Phase 2)
// =    Redirection 302 sécurisée (zéro open-redirect) + compteur _td_clics
// =
// ==========================================================

class cAffiliationTracker
{
    public function __construct()
    {
        add_action( 'wp_ajax_mc_track_affiliate_click', [ $this, 'handleRedirect' ] );
        add_action( 'wp_ajax_nopriv_mc_track_affiliate_click', [ $this, 'handleRedirect' ] );
    }

    /**
     * Génère l'URL de suivi pour un produit affilié.
     */
    public static function getTrackedUrl( int $produitId ) : string
    {
        return add_query_arg(
            [
                'action'     => 'mc_track_affiliate_click',
                'produit_id' => $produitId,
            ],
            admin_url( 'admin-ajax.php' )
        );
    }

    /**
     * Valide la cible, incrémente _td_clics, ajoute utm_source=tadaam et redirige.
     */
    public function handleRedirect() : void
    {
        $produitId = isset( $_GET['produit_id'] ) ? intval( $_GET['produit_id'] ) : 0;
        $post      = get_post( $produitId );

        if ( ! $post || $post->post_type !== 'produit' || $post->post_status !== 'publish' ) {
            wp_safe_redirect( home_url( '/' ) );
            exit;
        }

        $oProduit = new cProduit( [ 'ID' => $produitId ] );
        $target   = trim( $oProduit->getUrlAffiliation() );

        if ( $oProduit->getTypeVente() !== 'affiliation' || $target === '' ) {
            wp_safe_redirect( home_url( '/' ) );
            exit;
        }

        // Validation stricte du schéma (évite javascript:, data:, etc.)
        $scheme = strtolower( (string) wp_parse_url( $target, PHP_URL_SCHEME ) );
        $host   = (string) wp_parse_url( $target, PHP_URL_HOST );
        if ( ! in_array( $scheme, [ 'http', 'https' ], true ) || $host === '' ) {
            wp_safe_redirect( home_url( '/' ) );
            exit;
        }

        // Incrémentation du compteur de clics
        $clics = max( 0, (int) get_post_meta( $produitId, '_td_clics', true ) );
        update_post_meta( $produitId, '_td_clics', $clics + 1 );

        // Journal compact des 200 derniers clics
        $log = get_post_meta( $produitId, '_td_clics_log', true );
        $log = is_array( $log ) ? $log : [];
        $log[] = [
            'ts'      => time(),
            'user_id' => get_current_user_id(),
        ];
        if ( count( $log ) > 200 ) {
            $log = array_slice( $log, -200 );
        }
        update_post_meta( $produitId, '_td_clics_log', $log );

        // Ajout utm_source=tadaam si non présent
        if ( ! str_contains( $target, 'utm_source=' ) ) {
            $target = add_query_arg( 'utm_source', 'tadaam', $target );
        }

        wp_redirect( esc_url_raw( $target ), 302 );
        exit;
    }
}

new cAffiliationTracker();
