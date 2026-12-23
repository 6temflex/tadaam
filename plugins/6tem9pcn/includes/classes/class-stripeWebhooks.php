<?php
// ==========================================================
// =
// =    CLASSE DE GESTION DES WEBHOOKS STRIPE
// =
// ==========================================================

// Les constantes STRIPE_TEST_SECRET_WEBHOOK et STRIPE_TEST_SECRET_WEBHOOK_CLASSIC
// doivent être définies dans wp-config.php (jamais en dur dans le dépôt).
 
class cStripeWebhookHandler 
{
    // -------------------------------------------------------------------------------------------
    /**
     * Initialise et enregistre la route REST WordPress pour le Webhook
     */
    // -------------------------------------------------------------------------------------------
    public function registerRoutes() 
    {
        register_rest_route('jfa/v1', '/stripe-webhook', [
            'methods'             => 'POST',
            'callback'            => [get_class($this), 'handleWebhookRequest'],
            'permission_callback' => '__return_true', // Stripe doit pouvoir y accéder librement
        ]);
    }

    // -------------------------------------------------------------------------------------------
    /**
     * Traite la requête envoyée par Stripe
     * * @param WP_REST_Request $request
     * @return WP_REST_Response
     */
    // -------------------------------------------------------------------------------------------
    public static function handleWebhookRequest(WP_REST_Request $request) 
    {
        $sig_header = $request->get_header('stripe-signature');
        $payload    = $request->get_body();
        
        $endpoint_secret = defined('STRIPE_TEST_SECRET_WEBHOOK') ? STRIPE_TEST_SECRET_WEBHOOK : '';

        // ------------------------------------------------------------------
        // 1. Débogage de base : Vérification de la présence des éléments
        // ------------------------------------------------------------------
        if (empty($sig_header)) {
            error_log('JFA Webhook - Échec : En-tête stripe-signature manquant.');
            return new WP_REST_Response('Configuration manquante', 400);
        }

        if (empty($endpoint_secret)) {
            error_log('JFA Webhook - Échec : STRIPE_TEST_SECRET_WEBHOOK est vide ou non défini.');
            return new WP_REST_Response('Configuration manquante', 400);
        }

        // ------------------------------------------------------------------
        // 2. Authentification de l'événement auprès de Stripe
        // ------------------------------------------------------------------
        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, 
                $sig_header, 
                $endpoint_secret
            );
            
            error_log('JFA Webhook - Succès : Événement authentifié. Type : ' . $event->type);

        } catch (\UnexpectedValueException $e) {
            error_log('JFA Webhook - Erreur Payload : ' . $e->getMessage());
            return new WP_REST_Response('Payload invalide', 400);

        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            error_log('JFA Webhook - Erreur Signature : ' . $e->getMessage());
            return new WP_REST_Response('Signature invalide', 400);
        }

        // ==================================================================
        // 3. ROUTAGE SELON LE TYPE D'ÉVÉNEMENT STRIPE
        // ==================================================================
        
        $paymentIntent  = $event->data->object; // Extraction de l'objet PaymentIntent
        $mission_id     = isset($paymentIntent->metadata->mission_id) ? (int)$paymentIntent->metadata->mission_id : 0;

        if ($mission_id <= 0) {
            return new WP_REST_Response(['status' => 'ignored', 'reason' => 'No mission_id'], 200);
        }

        // Instanciation de l'objet mission pour mise à jour
        $oMission = new cMission(['ID' => $mission_id]);

        // ------------------------------------------------------------------
        // --- CAS A : L'EMPREINTE EST ACCEPTÉE ET BLOQUÉE ---
        // ------------------------------------------------------------------
        if ($event->type === 'payment_intent.amount_capturable_updated') 
        {
            // On met à jour le statut pour l'afficher aux émissaires
            $oMission->update([
                'status_slug' => 'empreinte-acceptee', 
            ]);
            if (method_exists($oMission, 'publish')) 
            {
                $oMission->publish();
            }
            
            // Envoi d'un mail de debug au développeur
            $to      = 'dev@6tem9.com';
            $subject = '[JFA DEBUG] ✅ Empreinte validée - Mission #' . $mission_id;
            $message = "Super nouvelle !\n\n";
            $message .= "La banque a accepté l'empreinte pour la mission ID : " . $mission_id . "\n";
            $message .= "Référence Stripe : " . $paymentIntent->id . "\n";
            $message .= "Montant bloqué : " . ($paymentIntent->amount_capturable / 100) . " €\n";
            
            wp_mail($to, $subject, $message);
        }
        
        // ------------------------------------------------------------------
        // --- CAS B : L'EMPREINTE (OU LE PAIEMENT) EST REFUSÉE ---
        // ------------------------------------------------------------------
        elseif ($event->type === 'payment_intent.payment_failed') 
        {
            // On met à jour le statut pour bloquer la mission
            $oMission->setStatus('empreinte-refusee');

            // Extraction du motif du refus fourni par la banque
            $error_message = isset($paymentIntent->last_payment_error->message) ? $paymentIntent->last_payment_error->message : 'Motif inconnu';
            
            // Envoi d'un mail d'alerte au développeur
            $to      = 'dev@6tem9.com';
            $subject = '[JFA DEBUG] ❌ Empreinte REFUSÉE - Mission #' . $mission_id;
            $message = "Attention, une transaction a échoué.\n\n";
            $message .= "Mission ID : " . $mission_id . "\n";
            $message .= "Référence Stripe : " . $paymentIntent->id . "\n";
            $message .= "Motif du rejet : " . $error_message . "\n";
            
            wp_mail($to, $subject, $message);
        }
        // ------------------------------------------------------------------
        // --- CAS C : L'EMPREINTE EXPIRE (Délai de 7 jours dépassé) OU EST ANNULÉE ---
        // ------------------------------------------------------------------
        elseif ($event->type === 'payment_intent.canceled') 
        {
            $statuts_annulables = ['empreinte-acceptee', 'en-attente', 'mission-en-attente-emissaire'];
            
            // On vérifie que la mission est bien dans un état qui peut être annulé
            // (Si elle est 'livree', c'est que l'empreinte a été relâchée manuellement après coup pour une autre raison, on ne touche à rien)
            if (in_array($oMission->getStatusSlug(), $statuts_annulables)) 
            {
                // On archive la mission avec un statut d'échec
                $oMission->setStatus('mission-annulee');
                if (method_exists($oMission, 'unpublish')) 
                {
                    $oMission->unpublish();
                }


                // Envoi d'un mail d'alerte
                $to      = 'dev@6tem9.com';
                $subject = '[JFA DEBUG] ⏰ Empreinte EXPIRÉE - Mission #' . $mission_id;
                $message = "Le délai de capture de l'empreinte a été dépassé.\n\n";
                $message .= "Mission ID : " . $mission_id . "\n";
                $message .= "L'autorisation bancaire a été relâchée et la mission a été retirée du marché des émissaires.\n";
                
                wp_mail($to, $subject, $message);
            } 
            else 
            {
                $to      = 'dev@6tem9.com';
                $subject = '[JFA DEBUG]  Empreinte EXPIRÉE ANNULATION IMPOSSIBLE - Mission #' . $mission_id;
                $message = "Le délai de capture de l'empreinte a été dépassé.\n\nMAis impossible d'annuler à cause de son statut\n\n";
                $message .= "Mission ID : " . $mission_id . "\n";
                $message .= "L'autorisation bancaire a été relâchée MAIS la mission N'a PAS été retirée du marché des émissaires.\n";
                
                wp_mail($to, $subject, $message);

                error_log("JFA Webhook INFO : Empreinte annulée pour mission #$mission_id, mais statut actuel (" . $oMission->getStatusSlug() . ") ignoré.");
            }
        }

        // ------------------------------------------------------------------
        // 4. Réponse obligatoire à Stripe (Code 200)
        // ------------------------------------------------------------------
        return new WP_REST_Response(['status' => 'success'], 200);
    }
}

// -------------------------------------------------------------------------------------------
// Initialisation de la route
// -------------------------------------------------------------------------------------------
add_action('rest_api_init', function() {
    $webhook_handler = new cStripeWebhookHandler();
    $webhook_handler->registerRoutes();
});

