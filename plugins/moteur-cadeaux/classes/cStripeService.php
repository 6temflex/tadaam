<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    SERVICE : STRIPE CONNECT & WEBHOOK REST (Phase 2)
// =    Clés lues exclusivement via constantes wp-config.php :
// =    - TADAAM_STRIPE_PUBLISHABLE_KEY
// =    - TADAAM_STRIPE_SECRET_KEY
// =    - TADAAM_STRIPE_WEBHOOK_SECRET
// =
// ==========================================================

class cStripeService
{
    public function __construct()
    {
        add_action( 'rest_api_init', [ $this, 'registerWebhookRoute' ] );
    }

    public static function getPublishableKey() : string
    {
        return ( defined( 'TADAAM_STRIPE_PUBLISHABLE_KEY' ) && is_string( TADAAM_STRIPE_PUBLISHABLE_KEY ) )
            ? trim( TADAAM_STRIPE_PUBLISHABLE_KEY )
            : '';
    }

    private static function getSecretKey() : string
    {
        return ( defined( 'TADAAM_STRIPE_SECRET_KEY' ) && is_string( TADAAM_STRIPE_SECRET_KEY ) )
            ? trim( TADAAM_STRIPE_SECRET_KEY )
            : '';
    }

    private static function getWebhookSecret() : string
    {
        return ( defined( 'TADAAM_STRIPE_WEBHOOK_SECRET' ) && is_string( TADAAM_STRIPE_WEBHOOK_SECRET ) )
            ? trim( TADAAM_STRIPE_WEBHOOK_SECRET )
            : '';
    }

    public static function isConfigured() : bool
    {
        return ( self::getPublishableKey() !== '' && self::getSecretKey() !== '' );
    }

    /**
     * Crée un PaymentIntent Stripe Connect avec commission plateforme 15 %.
     *
     * @return array{ok: bool, id?: string, client_secret?: string, error?: string}
     */
    public static function createPaymentIntent( cProduit $oProduit, int $commandeId, string $destinationAccountId = '' ) : array
    {
        $secret = self::getSecretKey();
        if ( $secret === '' ) {
            return [ 'ok' => false, 'error' => 'Clés Stripe non configurées.' ];
        }

        $split = $oProduit->calculerVentilationStripe();
        $body  = [
            'amount'                    => (int) $split['total_client'],
            'currency'                  => 'eur',
            'automatic_payment_methods' => [ 'enabled' => 'true' ],
            'description'               => 'Giftoom — ' . $oProduit->getTitre(),
            'metadata'                  => [
                'commande_id' => (string) $commandeId,
                'produit_id'  => (string) $oProduit->getID(),
            ],
        ];

        if ( $destinationAccountId !== '' ) {
            $body['application_fee_amount']      = (int) $split['commission_plateforme'];
            $body['transfer_data']               = [ 'destination' => $destinationAccountId ];
        }

        $response = wp_remote_post( 'https://api.stripe.com/v1/payment_intents', [
            'timeout' => 20,
            'headers' => [
                'Authorization' => 'Bearer ' . $secret,
                'Content-Type'  => 'application/x-www-form-urlencoded',
            ],
            'body'    => $body,
        ] );

        if ( is_wp_error( $response ) ) {
            return [ 'ok' => false, 'error' => $response->get_error_message() ];
        }

        $code = (int) wp_remote_retrieve_response_code( $response );
        $data = json_decode( (string) wp_remote_retrieve_body( $response ), true );

        if ( $code >= 200 && $code < 300 && ! empty( $data['id'] ) && ! empty( $data['client_secret'] ) ) {
            return [
                'ok'            => true,
                'id'            => (string) $data['id'],
                'client_secret' => (string) $data['client_secret'],
            ];
        }

        $errMsg = is_array( $data ) && ! empty( $data['error']['message'] )
            ? (string) $data['error']['message']
            : 'Erreur lors de la création du paiement Stripe.';
        return [ 'ok' => false, 'error' => $errMsg ];
    }

    /**
     * Enregistre l'endpoint REST webhook Stripe.
     */
    public function registerWebhookRoute() : void
    {
        register_rest_route( 'tadaam/v1', '/stripe-webhook', [
            'methods'             => 'POST',
            'callback'            => [ $this, 'handleWebhook' ],
            'permission_callback' => '__return_true',
        ] );
    }

    /**
     * Vérifie la signature HMAC-SHA256 Stripe et met à jour les statuts commandes.
     */
    public function handleWebhook( WP_REST_Request $request ) : WP_REST_Response
    {
        $webhookSecret = self::getWebhookSecret();
        if ( $webhookSecret === '' ) {
            return new WP_REST_Response( [ 'error' => 'Webhook secret non configuré.' ], 503 );
        }

        $payload = $request->get_body();
        $sigHdr  = (string) $request->get_header( 'stripe-signature' );

        if ( $payload === '' || $sigHdr === '' ) {
            return new WP_REST_Response( [ 'error' => 'Signature absente.' ], 400 );
        }

        // Parsing Stripe-Signature: t=...,v1=...
        $timestamp = '';
        $v1Sigs    = [];
        foreach ( explode( ',', $sigHdr ) as $part ) {
            $kv = explode( '=', trim( $part ), 2 );
            if ( count( $kv ) !== 2 ) {
                continue;
            }
            if ( $kv[0] === 't' ) {
                $timestamp = $kv[1];
            } elseif ( $kv[0] === 'v1' ) {
                $v1Sigs[] = $kv[1];
            }
        }

        if ( $timestamp === '' || empty( $v1Sigs ) || abs( time() - (int) $timestamp ) > 300 ) {
            return new WP_REST_Response( [ 'error' => 'Signature invalide ou expirée.' ], 400 );
        }

        $expected = hash_hmac( 'sha256', $timestamp . '.' . $payload, $webhookSecret );
        $valid    = false;
        foreach ( $v1Sigs as $sig ) {
            if ( hash_equals( $expected, $sig ) ) {
                $valid = true;
                break;
            }
        }

        if ( ! $valid ) {
            return new WP_REST_Response( [ 'error' => 'Signature Stripe non reconnue.' ], 400 );
        }

        $event = json_decode( $payload, true );
        if ( ! is_array( $event ) || empty( $event['type'] ) ) {
            return new WP_REST_Response( [ 'error' => 'Payload invalide.' ], 400 );
        }

        $type = (string) $event['type'];
        $obj  = $event['data']['object'] ?? [];

        if ( $type === 'payment_intent.succeeded' && ! empty( $obj['id'] ) ) {
            $cmd = cCommande::findByPaymentIntent( (string) $obj['id'] );
            if ( $cmd ) {
                $cmd->setStatut( 'paid' );
            }
        } elseif ( $type === 'charge.refunded' && ! empty( $obj['payment_intent'] ) ) {
            $cmd = cCommande::findByPaymentIntent( (string) $obj['payment_intent'] );
            if ( $cmd ) {
                $cmd->setStatut( 'refunded' );
            }
        }

        return new WP_REST_Response( [ 'received' => true ], 200 );
    }
}

new cStripeService();
