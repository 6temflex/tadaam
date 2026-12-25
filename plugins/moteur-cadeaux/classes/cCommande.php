<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    CLASSE COMMANDE (Gère le CPT 'commande')
// =    (Ventes directes B2C -> Partenaires B2B + Stripe Connect)
// =
// ==========================================================

class cCommande
{
    public const ALLOWED_STATUSES = [
        'pending_payment',
        'paid',
        'shipped',
        'delivered',
        'refunded',
    ];

    private int $ID = 0;
    private $post = null;

    private string $_reference = '';
    private int $_produitId = 0;
    private int $_procheId = 0;
    private int $_acheteurId = 0;
    private int $_vendeurId = 0;
    private float $_montantTtc = 0.0;
    private float $_commissionTadaam = 0.0;
    private float $_netVendeur = 0.0;
    private string $_statut = 'pending_payment';
    private string $_numeroSuivi = '';
    private array $_adresseLivraison = [];
    private string $_stripePaymentIntent = '';
    private bool $_modeDemo = false;

    public function __construct( $args = '' )
    {
        if ( $args === '' ) {
            return;
        }
        if ( isset( $args['post'] ) && $args['post'] instanceof WP_Post ) {
            $this->post = $args['post'];
        } elseif ( isset( $args['ID'] ) && (int) $args['ID'] > 0 ) {
            $this->post = get_post( (int) $args['ID'] );
        }

        if ( $this->post instanceof WP_Post ) {
            $this->ID = (int) $this->post->ID;
            $this->getDatas();
        }
    }

    protected function getDatas() : void
    {
        $raw = get_post_custom( $this->ID );
        $raw = is_array( $raw ) ? $raw : [];

        $this->_reference           = (string) ( $raw['_reference'][0] ?? ( 'TDM-' . $this->ID ) );
        $this->_produitId           = (int) ( $raw['_produit_id'][0] ?? 0 );
        $this->_procheId            = (int) ( $raw['_proche_id'][0] ?? 0 );
        $this->_acheteurId          = (int) ( $raw['_acheteur_id'][0] ?? 0 );
        $this->_vendeurId           = (int) ( $raw['_vendeur_id'][0] ?? 0 );
        $this->_montantTtc          = (float) ( $raw['_montant_ttc'][0] ?? 0.0 );
        $this->_commissionTadaam    = (float) ( $raw['_commission_tadaam'][0] ?? 0.0 );
        $this->_netVendeur          = (float) ( $raw['_net_vendeur'][0] ?? 0.0 );
        $statut                     = (string) ( $raw['_statut'][0] ?? 'pending_payment' );
        $this->_statut              = in_array( $statut, self::ALLOWED_STATUSES, true ) ? $statut : 'pending_payment';
        $this->_numeroSuivi         = (string) ( $raw['_numero_suivi'][0] ?? '' );
        $addr                       = isset( $raw['_adresse_livraison'][0] ) ? maybe_unserialize( $raw['_adresse_livraison'][0] ) : [];
        $this->_adresseLivraison    = is_array( $addr ) ? $addr : [];
        $this->_stripePaymentIntent = (string) ( $raw['_stripe_payment_intent'][0] ?? '' );
        $this->_modeDemo            = filter_var( $raw['_mode_demo'][0] ?? false, FILTER_VALIDATE_BOOLEAN );
    }

    public function getID() : int { return $this->ID; }
    public function getReference() : string { return $this->_reference; }
    public function getProduitId() : int { return $this->_produitId; }
    public function getProcheId() : int { return $this->_procheId; }
    public function getAcheteurId() : int { return $this->_acheteurId; }
    public function getVendeurId() : int { return $this->_vendeurId; }
    public function getMontantTtc() : float { return $this->_montantTtc; }
    public function getCommissionTadaam() : float { return $this->_commissionTadaam; }
    public function getNetVendeur() : float { return $this->_netVendeur; }
    public function getStatut() : string { return $this->_statut; }
    public function getNumeroSuivi() : string { return $this->_numeroSuivi; }
    public function getAdresseLivraison() : array { return $this->_adresseLivraison; }
    public function getStripePaymentIntent() : string { return $this->_stripePaymentIntent; }
    public function isModeDemo() : bool { return $this->_modeDemo; }

    public function getDateCreated() : string
    {
        return $this->post instanceof WP_Post ? wp_date( 'd/m/Y', strtotime( $this->post->post_date ) ) : '';
    }

    public function getDateTimestamp() : int
    {
        return $this->post instanceof WP_Post ? (int) strtotime( $this->post->post_date ) : 0;
    }

    public function setStatut( string $statut ) : void
    {
        $clean = in_array( $statut, self::ALLOWED_STATUSES, true ) ? $statut : 'pending_payment';
        if ( $this->_statut !== $clean ) {
            $this->_statut = $clean;
            update_post_meta( $this->ID, '_statut', $this->_statut );
        }
    }

    public function setStripePaymentIntent( string $piId ) : void
    {
        $clean = sanitize_text_field( $piId );
        if ( $this->_stripePaymentIntent !== $clean ) {
            $this->_stripePaymentIntent = $clean;
            update_post_meta( $this->ID, '_stripe_payment_intent', $this->_stripePaymentIntent );
        }
    }

    public function setModeDemo( bool $demo ) : void
    {
        $this->_modeDemo = $demo;
        update_post_meta( $this->ID, '_mode_demo', $demo ? '1' : '0' );
    }

    public function setNumeroSuivi( string $tracking ) : void
    {
        $clean = sanitize_text_field( trim( $tracking ) );
        $this->_numeroSuivi = $clean;
        update_post_meta( $this->ID, '_numero_suivi', $this->_numeroSuivi );
        if ( $clean !== '' && in_array( $this->_statut, [ 'paid', 'pending_payment' ], true ) ) {
            $this->setStatut( 'shipped' );
        }
    }

    public function getStatutLabel() : string
    {
        return match ( $this->_statut ) {
            'paid'            => 'Payée — À expédier',
            'shipped'         => 'Expédiée',
            'delivered'       => 'Livrée',
            'refunded'        => 'Remboursée',
            default           => 'En attente de paiement',
        };
    }

    public static function create( array $args ) : int
    {
        $produitId = (int) ( $args['produit_id'] ?? 0 );
        $acheteurId = (int) ( $args['acheteur_id'] ?? get_current_user_id() );
        $vendeurId  = (int) ( $args['vendeur_id'] ?? 0 );
        $procheId   = (int) ( $args['proche_id'] ?? 0 );
        $ttc        = (float) ( $args['montant_ttc'] ?? 0.0 );
        $commission = (float) ( $args['commission_tadaam'] ?? round( $ttc * 0.15, 2 ) );
        $netVendeur = (float) ( $args['net_vendeur'] ?? max( 0.0, round( $ttc - $commission, 2 ) ) );
        $statut     = (string) ( $args['statut'] ?? 'pending_payment' );
        $statut     = in_array( $statut, self::ALLOWED_STATUSES, true ) ? $statut : 'pending_payment';
        $adresse    = is_array( $args['adresse_livraison'] ?? null ) ? $args['adresse_livraison'] : [];
        $modeDemo   = ! empty( $args['mode_demo'] );

        $ref = 'TDM-' . strtoupper( substr( wp_hash( uniqid( '', true ) ), 0, 6 ) );

        $postId = wp_insert_post( [
            'post_type'   => 'commande',
            'post_title'  => 'Commande #' . $ref,
            'post_status' => 'publish',
            'post_author' => $acheteurId,
            'meta_input'  => [
                '_reference'             => $ref,
                '_produit_id'            => $produitId,
                '_proche_id'             => $procheId,
                '_acheteur_id'           => $acheteurId,
                '_vendeur_id'            => $vendeurId,
                '_montant_ttc'           => $ttc,
                '_commission_tadaam'     => $commission,
                '_net_vendeur'           => $netVendeur,
                '_statut'                => $statut,
                '_numero_suivi'          => '',
                '_adresse_livraison'     => $adresse,
                '_stripe_payment_intent' => sanitize_text_field( (string) ( $args['stripe_payment_intent'] ?? '' ) ),
                '_mode_demo'             => $modeDemo ? '1' : '0',
            ],
        ] );

        return is_wp_error( $postId ) ? 0 : (int) $postId;
    }

    /**
     * @return array<int, cCommande>
     */
    public static function getCommandesMembre( int $userId ) : array
    {
        if ( $userId <= 0 ) {
            return [];
        }
        $query = new WP_Query( [
            'post_type'      => 'commande',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_key'       => '_acheteur_id',
            'meta_value'     => $userId,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );
        $items = [];
        foreach ( $query->posts as $post ) {
            $items[] = new self( [ 'post' => $post ] );
        }
        return $items;
    }

    /**
     * @return array<int, cCommande>
     */
    public static function getCommandesPartenaire( int $proId ) : array
    {
        if ( $proId <= 0 ) {
            return [];
        }
        $query = new WP_Query( [
            'post_type'      => 'commande',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_key'       => '_vendeur_id',
            'meta_value'     => $proId,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );
        $items = [];
        foreach ( $query->posts as $post ) {
            $items[] = new self( [ 'post' => $post ] );
        }
        return $items;
    }

    public static function findByPaymentIntent( string $piId ) : ?cCommande
    {
        $piId = sanitize_text_field( $piId );
        if ( $piId === '' ) {
            return null;
        }
        $query = new WP_Query( [
            'post_type'      => 'commande',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'meta_key'       => '_stripe_payment_intent',
            'meta_value'     => $piId,
        ] );
        if ( ! empty( $query->posts[0] ) ) {
            return new self( [ 'post' => $query->posts[0] ] );
        }
        return null;
    }
}
