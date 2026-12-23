<?php
// ==========================================================
// =
// =	CLASSE PASSERELLE POUR LA GESTION DE STRIPE CONNECT
// =
// ==========================================================
// Les constantes STRIPE_TEST_PUBLISHABLE_KEY et STRIPE_TEST_SECRET_KEY
// doivent être définies dans wp-config.php (jamais en dur dans le dépôt).

class cStripeGateway 
{
    // ------------------------------------------------------------------------
    // Propriétés privées pour stocker les clés d'API
    // ------------------------------------------------------------------------
    private $secret_key;
    private $publishable_key;
    private $stripe_client;

    // ------------------------------------------------------------------------
    /**
     * Constructeur de la passerelle Stripe
     * Initialise les clés de test et le client Stripe API
     */
    // ------------------------------------------------------------------------
    public function __construct() 
    {
        // Récupération des clés définies de manière sécurisée
        // Idéalement définies dans wp-config.php pour éviter de les mettre en dur
        $this->secret_key      = defined('STRIPE_TEST_SECRET_KEY') ? STRIPE_TEST_SECRET_KEY : '';
        $this->publishable_key = defined('STRIPE_TEST_PUBLISHABLE_KEY') ? STRIPE_TEST_PUBLISHABLE_KEY : '';

        // Initialisation du client officiel Stripe si la clé secrète est présente
        if (!empty($this->secret_key) && class_exists('\Stripe\StripeClient')) {
            $this->stripe_client = new \Stripe\StripeClient($this->secret_key);
        }
    }

    // ------------------------------------------------------------------------
    /**
     * Getter pour récupérer le client Stripe initialisé
     * * @return \Stripe\StripeClient|null
     */
    // ------------------------------------------------------------------------
    public function getClient() 
    {
        return $this->stripe_client;
    }

    // ------------------------------------------------------------------------
    /**
     * Getter pour la clé publique (utile pour l'injecter côté script JS)
     * * @return string
     */
    // ------------------------------------------------------------------------
    public function getPublishableKey() : string 
    {
        return $this->publishable_key;
    }

    // ------------------------------------------------------------------------
    /**
     * Récupère un client Stripe existant par son email ou le crée s'il n'existe pas.
     * Sauvegarde ensuite l'identifiant Stripe dans les métas de l'utilisateur WordPress.
     *
     * @param int $wp_client_id ID de l'utilisateur WordPress
     * @return string ID du client Stripe (cus_...) ou chaîne vide en cas d'échec
     */
    // ------------------------------------------------------------------------
    /**
     * Récupère un client Stripe existant par son email ou le crée s'il n'existe pas.
     *
     * @param cMission $mission L'objet de la mission concernée
     * @return string ID du client Stripe (cus_...) ou chaîne vide en cas d'échec
     */
    private function getOrCreateStripeCustomer(cMission $mission) : string
    {
        if (!$this->stripe_client) {
            return '';
        }

        // 1. Instanciation de l'objet Client à l'aide de l'ID stocké dans la mission
        $oClient = new cClient(['ID' => $mission->getClientID()]);
            jsLogs("ID = ".$mission->getClientID());        
        // 2. Récupération sécurisée de l'email et du nom via les méthodes de l'objet
        $email = method_exists($oClient, 'getEmail') ? sanitize_email($oClient->getEmail()) : '';
        $name  = method_exists($oClient, 'getPrenomNom') ? trim($oClient->getPrenomNom()) : '';
            jsLogs("email = ".$email);        

        // Sécurité de secours : si l'objet est vide, on tente via l'utilisateur connecté
        if (empty($email)) {
            $current_user = wp_get_current_user();
            $email = $current_user->user_email;
            $name  = $current_user->first_name . ' ' . $current_user->last_name;
        }

        if (empty($email)) {
            return '';
        }

        try {
            // 3. Recherche sur Stripe pour voir si cet email existe déjà (comme ton ancien projet)
            $existing_customers = $this->stripe_client->customers->all([
                'email' => $email,
                'limit' => 1
            ]);
            jsLogs($existing_customers->data);        

            if (!empty($existing_customers->data)) 
            {
                return $existing_customers->data[0]->id;
            }

            // 4. Si le client n'existe pas, on le crée sur Stripe
            $customer = $this->stripe_client->customers->create([
                'email'    => $email,
                'name'     => !empty($name) ? $name : 'Client JFA',
                'metadata' => [
                    'client_internal_id' => $mission->getClientID(),
                    'creation_source'    => 'Paiement Mission ' . $mission->getMissionRef()
                ]
            ]);
                jsLogs($customer);        

            return $customer->id;

        } 
        catch (\Exception $e) 
        {
            jsLogs($e->getMessage());        

            error_log('Erreur JFA - getOrCreateStripeCustomer : ' . $e->getMessage());
            return '';
        }
    }


    // ------------------------------------------------------------------------
    /**
     * Crée une intention de paiement (PaymentIntent) liée à une mission spécifique
     * et configure le partage des fonds avec le compte Connect de l'émissaire.
     *
     * @param cMission $mission            L'objet de la mission concernée
     * @param string   $emissaire_stripe_id L'identifiant du compte Stripe Connect de l'émissaire (acct_...)
     * @return \Stripe\PaymentIntent|null
     */
    // ------------------------------------------------------------------------    
    /**
     * Crée une intention de paiement (Empreinte) sur la plateforme.
     * Associe un client Stripe de manière dynamique et sécurisée.
     *
     * @param cMission $mission L'objet de la mission concernée
     * @return \Stripe\PaymentIntent|null
     */
/**
     * Crée ou récupère une intention de paiement (Empreinte) sur la plateforme.
     * Évite la duplication des transactions lors des rafraîchissements de page (F5).
     *
     * @param cMission $mission L'objet de la mission concernée
     * @return \Stripe\PaymentIntent|null
     */
    public function createPaymentIntentForMission(cMission $mission) 
    {
        if (!$this->stripe_client) {
            return null;
        }

        // Calcul et conversion du montant total TTC en centimes
        $price_data = $mission->getPriceCalculated();
        $total_ttc  = (float)($price_data['TTC'] ?? 0.0);
        $amount_in_cents = (int)round($total_ttc * 100);

        if ($amount_in_cents <= 0) {
            return null;
        }

        // -------------------------------------------------------------------------
        // GESTION DU F5 : Réutilisation de l'intention existante
        // -------------------------------------------------------------------------
        $existing_intent_id = $mission->getStripePaymentIntentId();
        
        if (!empty($existing_intent_id)) {
            try {
                // On récupère l'intention directement sur les serveurs de Stripe
                $existing_intent = $this->stripe_client->paymentIntents->retrieve($existing_intent_id);
                
                // Si l'intention attend toujours le paiement du client, on la réutilise
                if (in_array($existing_intent->status, ['requires_payment_method', 'requires_confirmation'])) {
                    
                    // Si le montant de la mission a changé entre-temps, on met à jour Stripe
                    if ($existing_intent->amount !== $amount_in_cents) {
                        $this->stripe_client->paymentIntents->update($existing_intent_id, [
                            'amount' => $amount_in_cents
                        ]);
                        // Récupération de la version fraîchement mise à jour
                        $existing_intent = $this->stripe_client->paymentIntents->retrieve($existing_intent_id);
                    }
                    
                    return $existing_intent;
                }
            } catch (\Exception $e) {
                // Si l'intention est introuvable ou expirée sur Stripe, on log l'erreur 
                // et le script continuera naturellement pour en créer une nouvelle.
                error_log('JFA - Intention existante obsolète ou introuvable : ' . $e->getMessage());
            }
        }

        // Récupération ou création centralisée du client Stripe
        $stripe_customer_id = $this->getOrCreateStripeCustomer($mission);

        // -------------------------------------------------------------------------
        // CRÉATION D'UNE NOUVELLE INTENTION (Si aucune existante ou valide)
        // -------------------------------------------------------------------------
        try {
            $params = [
                'amount'               => $amount_in_cents,
                'currency'             => 'eur',
                'payment_method_types' => ['card'],
                'capture_method'       => 'manual', // Mode empreinte différée
                'metadata' => [
                    'mission_id'  => $mission->getID(),
                    'mission_ref' => $mission->getMissionRef()
                ]
            ];

            if (!empty($stripe_customer_id)) {
                $params['customer'] = $stripe_customer_id;
            }

            $intent = $this->stripe_client->paymentIntents->create($params);
            return $intent;

        } catch (\Stripe\Exception\ApiErrorException $e) {
            error_log('Erreur Stripe PaymentIntent : ' . $e->getMessage());
            return null;
        }
    }


    /**
     * Capture les fonds de l'empreinte et transfère la part à l'émissaire
     *
     * @param cMission $mission L'objet de la mission terminée
     * @return bool True si la capture a réussi, False sinon
     */
    public function captureMissionPayment(cMission $mission) : bool
    {
        if (!$this->stripe_client) {
            return false;
        }

        // 1. Récupération de l'ID du paiement Stripe
        $payment_intent_id = get_post_meta($mission->getID(), '_stripe_payment_intent_id', true);
        if (empty($payment_intent_id)) {
            return false;
        }

        // 2. Vérification de l'Émissaire
        $emissaire_uid = $mission->getEmmissaireID();
        $emissaire = new cClient(['wpUserID' => $emissaire_uid]);
        
        if (!($emissaire->hasStripeAccount())) 
        {
            error_log("JFA ERROR : Impossible de transférer les fonds. L'émissaire (WP User ID #" . $emissaire_uid . ") n'a pas de compte Stripe Connect configuré.");
            return false;
        }

        // 3. Calcul de la part de l'émissaire
        $payment_detail = $mission->getPaymentDetail();
        $montant_emissaire_ttc = (float)($payment_detail['TTC']['emissaire'] ?? 0.0);
        $amount_to_transfer_cents = (int)round($montant_emissaire_ttc * 100);

        try {
            // 4. RÉCUPÉRATION DE L'ÉTAT RÉEL CHEZ STRIPE (La clé de la robustesse)
            $pi = $this->stripe_client->paymentIntents->retrieve($payment_intent_id);

            // 5. ETAPE A : Capture conditionnelle
            if ($pi->status === 'requires_capture') {
                // Le paiement attend d'être capturé, on y va
                $pi = $this->stripe_client->paymentIntents->capture($payment_intent_id);
            } elseif ($pi->status === 'succeeded') {
                // Le paiement est DÉJÀ capturé (ton cas actuel). On ne fait rien et on continue !
            } else {
                // Autre statut inattendu (ex: annulé, échoué)
                error_log("JFA ERROR : Statut inattendu pour la capture : " . $pi->status);
                return false;
            }

            // On vérifie qu'on a bien une charge (transaction source) associée
            $charge_id = $pi->latest_charge;
            if (empty($charge_id)) {
                error_log("JFA ERROR : Impossible de trouver la charge Stripe associée au PaymentIntent.");
                return false;
            }

            // 6. ETAPE B : Transfert sécurisé
            if ($amount_to_transfer_cents > 0) {
                // Sécurité anti-double virement : on vérifie si on n'a pas déjà fait le transfert
                $transfer_done = get_post_meta($mission->getID(), '_stripe_transfer_done', true);
                
                if (!$transfer_done) {
                    $this->stripe_client->transfers->create([
                        'amount'             => $amount_to_transfer_cents,
                        'currency'           => 'eur',
                        'destination'        => $emissaire->getStripeAccountID(),
                        'source_transaction' => $charge_id, // Utilise les fonds en attente
                        'metadata'           => [
                            'mission_id'  => $mission->getID(),
                            'mission_ref' => $mission->getMissionRef()
                        ]
                    ]);
                    
                    // On sauvegarde que le transfert a été fait pour cette mission
                    update_post_meta($mission->getID(), '_stripe_transfer_done', true);
                }
            }
            
            return true;

        } catch (\Stripe\Exception\ApiErrorException $e) {
            error_log('Erreur Capture/Transfert Stripe : ' . $e->getMessage());
            return false;
        }
    }



    /**
     * Initialise le compte Stripe Connect d'un émissaire et retourne le lien d'onboarding
     *
     * @param int $emissaire_wp_id L'ID WordPress de l'utilisateur (émissaire)
     * @param string $return_url L'URL où Stripe doit renvoyer l'utilisateur en cas de succès
     * @param string $refresh_url L'URL où Stripe doit renvoyer l'utilisateur s'il annule ou si le lien expire
     * @return string|bool L'URL de redirection Stripe, ou false en cas d'échec
     */
    public function getEmissaireOnboardingLink(int $emissaire_wp_id, string $return_url, string $refresh_url): string|bool
    {
        if (!$this->stripe_client) {
            return false;
        }

        // -------------------------------------------------------------------------
        // 1 & 2. Création ou récupération du compte Stripe (acct_...)
        // -------------------------------------------------------------------------
        $stripe_connect_id = get_user_meta($emissaire_wp_id, '_stripe_connect_id', true);

        if (empty($stripe_connect_id)) {
            try {
                // L'émissaire n'a pas encore de compte Stripe, on lui en crée un vide
                $account = $this->stripe_client->accounts->create([
                    'type' => 'express', // 'express' est le standard pour les livreurs/vendeurs
                    'country' => 'FR',
                    'capabilities' => [
                        'card_payments' => ['requested' => true],
                        'transfers' => ['requested' => true],
                    ],
                ]);

                $stripe_connect_id = $account->id;
                
                // On sauvegarde cet ID précieux dans le profil de l'utilisateur
                update_user_meta($emissaire_wp_id, '_stripe_connect_id', $stripe_connect_id);

            } catch (\Exception $e) {
                error_log('Erreur création compte Stripe Connect : ' . $e->getMessage());
                return false;
            }
        }

        // -------------------------------------------------------------------------
        // 3 & 4. Génération du lien d'enrôlement (Account Link)
        // -------------------------------------------------------------------------
        try {
            $account_link = $this->stripe_client->accountLinks->create([
                'account'     => $stripe_connect_id,
                'refresh_url' => $refresh_url,
                'return_url'  => $return_url,
                'type'        => 'account_onboarding',
            ]);

            // On retourne l'URL générée par Stripe pour pouvoir faire la redirection
            return $account_link->url;

        } catch (\Exception $e) {
            error_log('Erreur génération Account Link Stripe : ' . $e->getMessage());
            return false;
        }
    }




    // ------------------------------------------------------------------------
    // ANNULER UNE EMPREINTE (PaymentIntent)
    // ------------------------------------------------------------------------
    public function cancelPaymentIntent(string $payment_intent_id) : bool 
    {
        if (!$this->stripe_client || empty($payment_intent_id)) {
            return false;
        }

        try {
            $pi = $this->stripe_client->paymentIntents->retrieve($payment_intent_id);
            
            // On ne peut annuler que si c'est en attente de capture ou de méthode de paiement
            $cancellable_statuses = ['requires_payment_method', 'requires_capture', 'requires_confirmation', 'requires_action'];
            
            if (in_array($pi->status, $cancellable_statuses)) {
                $this->stripe_client->paymentIntents->cancel($payment_intent_id);
                return true;
            }
            
            // Si c'est déjà annulé côté Stripe, on renvoie true pour que notre BDD puisse se synchroniser
            if ($pi->status === 'canceled') {
                return true;
            }

            return false; // Trop tard, les fonds sont déjà capturés (succeeded)
            
        } catch (\Exception $e) {
            error_log('JFA ERROR - Annulation Stripe impossible : ' . $e->getMessage());
            return false;
        }
    }



}