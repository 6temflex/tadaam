<?php

// ==========================================================
// =
// =
// =	CLASSE QUI VA GERER LES MISSIONS
// =
// =
// ==========================================================
// fonctions
// ----------------
// 
//
// ----------------
// 
// 


class cMission
{
    private $ID;
    private $post;
    public  $custom;

    private $_timezone; // Stockera l'objet DateTimeZone Paris

    // taxonomies
    public  $_status ; 					// c'est la taxonomiea

    /**
     * Référence unique de la mission (ex: M26-00123-C00042-P854)
     * @var string
     */
    private $_mission_ref = '';
	// ------------------------------------------------------
    // DATAs du Client (de cette mission)
	// ------------------------------------------------------
    private $_clientID; 				// (int) (default : 0) ID du client(cpt) qui fait la demande
    private $_allowShowIdentityCard; 	// (bool) (default : false)  autorise ou non l'emissaire à avoir accès à la CI
    private $_adressDelivery; 			// (array) (default : tableau initialisé avec des strings vides) adresse où le client veut son paquet [CP, CITY, STREET, COUNTRY]
    private $_geolocationDelivery; 		// (array) (default : latitude et longitude à 0) GEO où le client veut son paquet [latitude, longitude]


	// ------------------------------------------------------
    // DATAs de la Mission
	// ------------------------------------------------------
    private $_dateCreation;  			// (timestamp) (default : now) date de création de la mission
    private $_dateAvailability; 		// (timestamp) (default : now) date de disponibilité au point de retrait
    private $_dateDeliveryWanted; 		// (timestamp) (default : $this->getDateAvailability() ) date désirée de livraison 
    private $_namePickup;				// (string) (default : "") nom du lieu où est le colis
	private $_adressPickup; 			// (array) (default : tableau initialisé avec des strings vides) adresse de retrait du paquet [CP, CITY, STREET, COUNTRY] 
    private $_geolocationPickup; 		// (array) (default : latitude et longitude à 0) GEO de retrait du paquet [latitude, longitude]

    private $_proofOfCommand; 			// (string - path on server) (default : "") document preuve du colis
    private $_codePickup    ; 			// (string) (default : "") code de récupération colis (par exemple si locker)
    private $_isCodePickup; 			// (bool) (default : false) true si il y a un code false sinon
    

    private $_priceCalculated; 			// (float) (default : valeurs du tableau à 0) tarif calculé selon les critères [HT, TVA%, TTC]
    private $_price; 					// (float) (default : valeurs du tableau à 0) tarif réel appliqué [HT, TVA%, TTC]
    private $_codePromo; 				// (string) (default : "") S'il y a eu un code promo

    private $_distanceRouteCourse; // (float) Distance entre retrait et livraison
	// ------------------------------------------------------
    // DATAs de la Livraison
	// ------------------------------------------------------
    private $_codeCloture; 				// (string) (default : "") code pour confirmer la fin de la prestation
    private $_sizeParcel; 				// (string) (default : "") ... à definir... taille 
    private $_weightParcel; 			// (float) (default : 0) ... à definir... poids 
    private $_dateDeliveryDone;

	// ------------------------------------------------------
    // DATAs de l'Emissaire (de la prise en charge)
	// ------------------------------------------------------
	private $_emissaireID; 			// (int) (default : 0) ID du client(cpt) qui correspond à l'emissaire
	private $_dateMissionAccepted ; 	// (timestamp) (default : 0) datetime où l'emissaire a accepté la récupération du colis
	private $_isParcelRecovered ; 		// (bool) (default : false) est ce que le paquet est récupéré (par défaut false)
	private $_dateRecoveryParcel ; 		// (timestamp) (default : 0) date de récupération du paquet par emissaire


	// ------------------------------------------------------
    // DATAs du Paiement
	// ------------------------------------------------------
	private $_paymentEmpreinteSucces; 	// (bool) (default : false) empreinte Stripe a t elle fonctionné ?
	private $_payementEmpreinteDate; 	// (timestamp) (default : 0) date empreinte paypal
	private $_paymentFinalDone; 		// (bool) (default : false) mission terminée, le paiement est il fait ?
	private $_paymentFinalDoneDate; 	// (timestamp) (default : 0) date paiement final
	private $_paymentDetail;			// (array) (default : valeurs du tableau à 0) [HT => ["commission" => xx , "plateforme" => xx] , TTC => ["commission" => xx , "plateforme" => xx] ]



    // ------------------------------------------------------
    // pour la geoloc et recherche des missions
    // ------------------------------------------------------
    private $_pickup_lat;
    private $_pickup_lng;

    //public $_logo;

    public $_dateReservation;
    public $_dateDebut;
    public $_dateDebutPeriode; /// c'est à chaque fois le début de la nouvelle période qd il ya renouvellement
    public $_dateProchaineEcheance;
    public $_dateFin;
    public $_dateResiliation;
    public $_boxID;
    public $_statutPaiement;
    public $_ttc;

    // contrat
    public $_contrat;
    public $_signatureContratImage;
    public $_signatureContratDate ;
    public $_signatureGerant;

    //public $_etat;

    // données de stripe
    private $_stripe_payment_intent_id; // (string) ID de l'intention de paiement Stripe

    public $_stripePlanID;
    public $_stripeSubscriptionID;
    public $_stripeSubscriptionStatus;
    public $_stripeTabArchiveStripePaymentIntentID;
    public $_stripeTabArchiveStripeInvoiceID;

    public $_nbPaiements;

    //
    public $_imagePreuveBoxVide;

    // pour du "tracage"
    private $_last_update;
    private $_last_update_by;

    // -------------------------------------------------------------------------------------------
    // les object liés
    // -------------------------------------------------------------------------------------------
    //public $o_Residence;

    // -------------------------------------------------------------------------------------------
    // Valeurs calculées
    // -------------------------------------------------------------------------------------------

    // -------------------------------------------------------------------------------------------
    // CONSTANTES
    // -------------------------------------------------------------------------------------------
   
    // -------------------------------------------------------------------------------------------
    //
    // constructeur
    //
    // -------------------------------------------------------------------------------------------
    function __construct($args = "" ) 
    {
        if ($args == "") return;
        // cas de récupération par le num du user (cas courant)

        if ( isset($args['post']) && $args['post'] != '' )
        {
            $this->post = $args['post'];
        }
        else
        {
            // -----------------------------------------------------
            // sinon si on a l'ID on repart de là
            // -----------------------------------------------------            
            if ( isset($args['ID']) && $args['ID'] != '' )
            {
                $this->post = get_post($args['ID']);
            }
            else return;
        }

        

        $this->ID           = $this->post->ID;
        $this->getDatas();
    }

    public function getDatas()
    {

    	$this->_timezone = new DateTimeZone('Europe/Paris');

        $this->custom       = get_post_custom($this->ID);
        $this->permalink    = get_permalink($this->ID);
        // Structures de secours pour les tableaux
        $defaultAddress = ['CP' => '', 'CITY' => '', 'STREET' => '', 'COUNTRY' => ''];
        $defaultGeo     = ['latitude' => 0.0, 'longitude' => 0.0];
        $defaultPrice   = ['HT' => 0.0, 'TVA%' => 0.0, 'TTC' => 0.0];
        $defaultPaymentDetail = [
            'HT'  => [
                'total'               => 0.0, // Ce que paye le client hors taxe
                'emissaire'           => 0.0, // Ce que gagne l'émissaire
                'plateforme_variable' => 0.0, // Les 5% de la plateforme
                'plateforme_fixe'     => 0.0  // Le 1€ fixe de la plateforme
            ],
            'TTC' => [
                'total'               => 0.0,
                'emissaire'           => 0.0,
                'plateforme_variable' => 0.0,
                'plateforme_fixe'     => 0.0
            ]
        ];

        $this->_mission_ref = (!empty($this->custom["_mission_ref"][0])) ? $this->custom["_mission_ref"][0] : "";

        // ---------------------------------------------------------------------
        // DATAs du Client (de cette mission)
        // ---------------------------------------------------------------------
        $this->_clientID 							= (!empty($this->custom["_clientID"][0])) ? (int)$this->custom["_clientID"][0] : 0;
        $this->_allowShowIdentityCard 				= (isset($this->custom["_allowShowIdentityCard"][0])) ? filter_var($this->custom["_allowShowIdentityCard"][0], FILTER_VALIDATE_BOOLEAN) : false;
        $this->_adressDelivery 						= (!empty($this->custom["_adressDelivery"][0])) ? maybe_unserialize($this->custom["_adressDelivery"][0]) : $defaultAddress;
        if (!is_array($this->_adressDelivery)) 		{ $this->_adressDelivery = $defaultAddress; }
        $this->_geolocationDelivery 				= (!empty($this->custom["_geolocationDelivery"][0])) ? maybe_unserialize($this->custom["_geolocationDelivery"][0]) : $defaultGeo;
        if (!is_array($this->_geolocationDelivery)) { $this->_geolocationDelivery = $defaultGeo; }

        // ---------------------------------------------------------------------
        // DATAs de la Mission
        // ---------------------------------------------------------------------
        $this->_dateCreation 						= (!empty($this->custom["_dateCreation"][0])) ? (int)$this->custom["_dateCreation"][0] : time();
        $this->_dateAvailability 					= (!empty($this->custom["_dateAvailability"][0])) ? (int)$this->custom["_dateAvailability"][0] : time();
        $this->_dateDeliveryWanted 					= (!empty($this->custom["_dateDeliveryWanted"][0])) ? (int)$this->custom["_dateDeliveryWanted"][0] : $this->_dateAvailability;
        $this->_namePickup 							= (!empty($this->custom["_namePickup"][0])) ? sanitize_text_field($this->custom["_namePickup"][0]) : "";
        $this->_adressPickup 						= (!empty($this->custom["_adressPickup"][0])) ? maybe_unserialize($this->custom["_adressPickup"][0]) : $defaultAddress;
        if (!is_array($this->_adressPickup)) 		{ $this->_adressPickup = $defaultAddress; }
        $this->_geolocationPickup 					= (!empty($this->custom["_geolocationPickup"][0])) ? maybe_unserialize($this->custom["_geolocationPickup"][0]) : $defaultGeo;
        if (!is_array($this->_geolocationPickup)) 	{ $this->_geolocationPickup = $defaultGeo; }
        $this->_proofOfCommand 						= (!empty($this->custom["_proofOfCommand"][0])) ? sanitize_text_field($this->custom["_proofOfCommand"][0]) : "";
        $this->_codePickup 							= (!empty($this->custom["_codePickup"][0])) ? sanitize_text_field($this->custom["_codePickup"][0]) : "";
        $this->_isCodePickup 						= (isset($this->custom["_isCodePickup"][0])) ? filter_var($this->custom["_isCodePickup"][0], FILTER_VALIDATE_BOOLEAN) : false;
        $this->_priceCalculated 					= (!empty($this->custom["_priceCalculated"][0])) ? maybe_unserialize($this->custom["_priceCalculated"][0]) : $defaultPrice;
        if (!is_array($this->_priceCalculated)) 	{ $this->_priceCalculated = $defaultPrice; }
        $this->_price 								= (!empty($this->custom["_price"][0])) ? maybe_unserialize($this->custom["_price"][0]) : $defaultPrice;
        if (!is_array($this->_price)) 				{ $this->_price = $defaultPrice; }
        $this->_codePromo 							= (!empty($this->custom["_codePromo"][0])) ? sanitize_text_field($this->custom["_codePromo"][0]) : "";


        $this->_distanceRouteCourse = (!empty($this->custom["_distanceRouteCourse"][0])) ? (float)$this->custom["_distanceRouteCourse"][0] : 0.0;

        // ---------------------------------------------------------------------
        // DATAs de la Livraison
        // ---------------------------------------------------------------------
        $this->_codeCloture 						= (!empty($this->custom["_codeCloture"][0])) ? sanitize_text_field($this->custom["_codeCloture"][0]) : "";
        $this->_sizeParcel 							= (!empty($this->custom["_sizeParcel"][0])) ? sanitize_text_field($this->custom["_sizeParcel"][0]) : "";
        $this->_weightParcel 						= (!empty($this->custom["_weightParcel"][0])) ? (float)$this->custom["_weightParcel"][0] : 0.0;
        $this->_dateDeliveryDone                = (!empty($this->custom["_dateDeliveryDone"][0])) ? (int)$this->custom["_dateDeliveryDone"][0] : 0;

        // ---------------------------------------------------------------------
        // DATAs de l'Emissaire (de la prise en charge)
        // ---------------------------------------------------------------------
        $this->_emissaireID 						= (!empty($this->custom["_emissaireID"][0])) ? (int)$this->custom["_emissaireID"][0] : 0;
        $this->_dateMissionAccepted 				= (!empty($this->custom["_dateMissionAccepted"][0])) ? (int)$this->custom["_dateMissionAccepted"][0] : 0;
        $this->_isParcelRecovered 					= (isset($this->custom["_isParcelRecovered"][0])) ? filter_var($this->custom["_isParcelRecovered"][0], FILTER_VALIDATE_BOOLEAN) : false;
        $this->_dateRecoveryParcel 					= (!empty($this->custom["_dateRecoveryParcel"][0])) ? (int)$this->custom["_dateRecoveryParcel"][0] : 0;

        // ---------------------------------------------------------------------
        // DATAs du Paiement
        // ---------------------------------------------------------------------
        $this->_paymentEmpreinteSucces 				= (isset($this->custom["_paymentEmpreinteSucces"][0])) ? filter_var($this->custom["_paymentEmpreinteSucces"][0], FILTER_VALIDATE_BOOLEAN) : false;
        $this->_payementEmpreinteDate 				= (!empty($this->custom["_payementEmpreinteDate"][0])) ? (int)$this->custom["_payementEmpreinteDate"][0] : 0;
        $this->_paymentFinalDone 					= (isset($this->custom["_paymentFinalDone"][0])) ? filter_var($this->custom["_paymentFinalDone"][0], FILTER_VALIDATE_BOOLEAN) : false;
        $this->_paymentFinalDoneDate 				= (!empty($this->custom["_paymentFinalDoneDate"][0])) ? (int)$this->custom["_paymentFinalDoneDate"][0] : 0;
        
        $this->_paymentDetail 						= (!empty($this->custom["_paymentDetail"][0])) ? maybe_unserialize($this->custom["_paymentDetail"][0]) : $defaultPaymentDetail;
        if (!is_array($this->_paymentDetail)) 		{ $this->_paymentDetail = $defaultPaymentDetail; }


        $this->_stripe_payment_intent_id            = (!empty($this->custom["_stripe_payment_intent_id"][0])) ? sanitize_text_field($this->custom["_stripe_payment_intent_id"][0]) : "";
        


        // ---------------------------------------------------------------------
        // --- NOUVEAU SYSTÈME GEO (PLATS) ---
        // pour la recherche des missions
        // ---------------------------------------------------------------------
        $this->_pickup_lat                          = (!empty($this->custom["_pickup_lat"][0])) ? (float)$this->custom["_pickup_lat"][0] : 0.0;
        $this->_pickup_lng                          = (!empty($this->custom["_pickup_lng"][0])) ? (float)$this->custom["_pickup_lng"][0] : 0.0;
       
       	//$this->get_taxonomies_slug('etat');


    } // getDatas



    protected function getMetaValue(string $key, $default = '') 
    {
        // On vérifie que l'ID est bien valide
        if ($this->getID() <= 0) {
            return $default;
        }

        $value = get_post_meta($this->getID(), $key, true);

        // Si la valeur est vide, on retourne la valeur par défaut
        return ($value !== '' && $value !== null) ? $value : $default;
    }

    
    //---------------------------------------------------------------------------------
    //
    // GET SOME PROPERTYS
    //
    // -------------------------------------------------------------------------------------------
    public function ID()                {return $this->ID;}
    public function getID() : int 
        {
            return (int) $this->ID(); // Ou $this->id, vérifie le nom de ta propriété privée
        }
    public function custom()                    { return $this->custom;     }
    public function getCustom()                 { return $this->custom();   }
    public function getContent()                 { return $this->post->post_content;   }
    public function getPermalink()                 
    { 
        if (empty($this->permalink)) 
        {
            $this->permalink = get_permalink($this->ID);
        }
        return $this->permalink;   
    }
    


    // =========================================================================
    //
    // MÉTHODE CENTRALE DE MISE À JOUR (Proposition B)
    /**
     * Centralise la mise à jour des métadonnées WordPress
     *
     * @param string $meta_key Nom de la meta en BDD (ex: '_clientID')
     * @param mixed $value Nouvelle valeur nettoyée
     * @return bool True si la mise à jour a eu lieu, false sinon
     */
    // =========================================================================        
	    protected function updateMeta(string $meta_key, $value) : bool 
	    {
	        // update_post_meta renvoie true si la BDD est mise à jour, false si échec ou valeur identique
	        $updated = update_post_meta($this->ID(), $meta_key, $value);
	        
	        // C'est ici que tu pourras ajouter un log, déclencher un webhook ou un action hook WP
	        // do_action('mission_meta_updated', $this->ID(), $meta_key, $value);
	        
	        return $updated;
	    }



    // =========================================================================
    //
    // DATAs du Client (de cette mission)
    //
    // =========================================================================
        /**
         * Retourne la référence formatée de la mission.
         * Si elle n'existe pas, retourne l'ID brut par sécurité.
         * * @return string
         */
        public function getMissionRef() : string 
        {
            if (empty($this->_mission_ref)) {
                return "ID-" . $this->getID();
            }
            
            return (string) $this->_mission_ref;
        }
	    // -------------------------------------------------------------------------------------------
	    // --- _clientID (int) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getClientID() 
	    {
	        // Vérification de la validité de la valeur actuelle
	        if (!isset($this->_clientID) || !is_numeric($this->_clientID) || (int)$this->_clientID < 0) {
	            $this->_clientID = 0;
	        }
	        return (int)$this->_clientID;
	    }
	    public function setClientID(int $p = 0) 
	    {
	        // Validation : l'identifiant doit être positif ou nul
	        if ($p < 0) {
	            return;
	        }

	        // Mise à jour uniquement si la valeur change
	        if ($this->getClientID() !== $p) {
	            $this->_clientID = $p;
	            $this->updateMeta("_clientID", $this->_clientID);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _allowShowIdentityCard (bool) (default : false) ---
	    // -------------------------------------------------------------------------------------------
	    public function getAllowShowIdentityCard() 
	    {
	        if (!isset($this->_allowShowIdentityCard)) {
	            $this->_allowShowIdentityCard = false;
	        }
	        return (bool)$this->_allowShowIdentityCard;
	    }
	    public function setAllowShowIdentityCard(bool $p = false) 
	    {
	        if ($this->getAllowShowIdentityCard() !== $p) {
	            $this->_allowShowIdentityCard = $p;
	            $this->updateMeta( "_allowShowIdentityCard", $this->_allowShowIdentityCard);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _adressDelivery (array) (default : [CP, CITY, STREET, COUNTRY] vides) ---
	    // -------------------------------------------------------------------------------------------

	    public function getAdressDelivery() 
	    {
	        $default = ['CP' => '', 'CITY' => '', 'STREET' => '', 'COUNTRY' => ''];
	        if (!isset($this->_adressDelivery) || !is_array($this->_adressDelivery)) {
	            $this->_adressDelivery = $default;
	        } else {
	            // Fusion pour garantir la présence de toutes les clés
	            $this->_adressDelivery = array_merge($default, $this->_adressDelivery);
	        }
	        return $this->_adressDelivery;
	    }
	    public function setAdressDelivery(array $p = []) 
	    {
	        // Nettoyage et forçage de la structure attendue
	        $clean = [
	            'CP'      => isset($p['CP']) ? sanitize_text_field($p['CP']) : '',
	            'CITY'    => isset($p['CITY']) ? sanitize_text_field($p['CITY']) : '',
	            'STREET'  => isset($p['STREET']) ? sanitize_text_field($p['STREET']) : '',
	            'COUNTRY' => isset($p['COUNTRY']) ? sanitize_text_field($p['COUNTRY']) : ''
	        ];

	        if ($this->getAdressDelivery() !== $clean) {
	            $this->_adressDelivery = $clean;
	            $this->updateMeta( "_adressDelivery", $this->_adressDelivery);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _geolocationDelivery (array) (default : [latitude => 0, longitude => 0]) ---
	    // -------------------------------------------------------------------------------------------
	    public function getGeolocationDelivery() 
	    {
	        $default = ['latitude' => 0.0, 'longitude' => 0.0];
	        if (!isset($this->_geolocationDelivery) || !is_array($this->_geolocationDelivery)) {
	            $this->_geolocationDelivery = $default;
	        } else {
	            $this->_geolocationDelivery = array_merge($default, $this->_geolocationDelivery);
	        }
	        return $this->_geolocationDelivery;
	    }
	    public function setGeolocationDelivery(array $p = []) 
	    {
	        $clean = [
	            'latitude'  => isset($p['latitude']) ? (float)$p['latitude'] : 0.0,
	            'longitude' => isset($p['longitude']) ? (float)$p['longitude'] : 0.0
	        ];

	        if ($this->getGeolocationDelivery() !== $clean) {
	            $this->_geolocationDelivery = $clean;
	            $this->updateMeta( "_geolocationDelivery", $this->_geolocationDelivery);
	        }
	    }

    // =========================================================================
    // DATAs de la Mission
    // =========================================================================
	    // -------------------------------------------------------------------------------------------
	    // --- _dateCreation (timestamp) (default : now) ---
	    // -------------------------------------------------------------------------------------------
	    public function getDateCreation($format = 'd-m-Y H:i:s') 
	    {
	        if (!isset($this->_dateCreation) || !is_numeric($this->_dateCreation) || (int)$this->_dateCreation <= 0) {
	            $this->_dateCreation = time();
	        }
	        
	        $date = new DateTime();
	        $date->setTimestamp((int)$this->_dateCreation);
	        $date->setTimezone($this->_timezone);
	        return $date->format($format);
	    }
	    public function setDateCreation(int $p = 0) 
	    {
	        if ($p <= 0) {
	            $p = time();
	        }

	        // On compare les timestamps (valeurs brutes)
	        if (!isset($this->_dateCreation) || (int)$this->_dateCreation !== $p) {
	            $this->_dateCreation = $p;
	            $this->updateMeta( "_dateCreation", $this->_dateCreation);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _dateAvailability (timestamp) (default : now) ---
	    // -------------------------------------------------------------------------------------------
	    public function getDateAvailabilityTimestamp() : int 
        {
            if (!isset($this->_dateAvailability) || (int)$this->_dateAvailability <= 0) {
                return time();
            }
            return (int)$this->_dateAvailability;
        }

        /**
         * 2. Getter pour obtenir la date formatée (pour l'affichage)
         */
        public function getDateAvailabilityFormatted($format = 'd/m à H:i') : string 
        {
            $timestamp = $this->getDateAvailabilityTimestamp();
            
            $date = new DateTime();
            $date->setTimestamp($timestamp);
            // Assure-toi que $this->_timezone est bien défini dans le constructeur
            if (isset($this->_timezone)) {
                $date->setTimezone($this->_timezone);
            }
            
            return $date->format($format);
        }
	    public function setDateAvailability(int $p = 0) 
	    {
	        if ($p <= 0) {
	            $p = time();
	        }

	        if (!isset($this->_dateAvailability) || (int)$this->_dateAvailability !== $p) {
	            $this->_dateAvailability = $p;
	            $this->updateMeta( "_dateAvailability", $this->_dateAvailability);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _dateDeliveryWanted (timestamp) (default : $this->getDateAvailability('U')) ---
	    // -------------------------------------------------------------------------------------------
	    /**
         * Getter pour obtenir le Timestamp pur de livraison souhaitée
         */
        public function getDateDeliveryWantedTimestamp() : int 
        {
            if (!isset($this->_dateDeliveryWanted) || (int)$this->_dateDeliveryWanted <= 0) {
                // Fallback sur la disponibilité
                return $this->getDateAvailabilityTimestamp();
            }
            return (int)$this->_dateDeliveryWanted;
        }

        /**
         * Getter pour obtenir la date de livraison formatée pour l'affichage
         */
        public function getDateDeliveryWantedFormatted($format = 'd/m à H:i') : string 
        {
            $timestamp = $this->getDateDeliveryWantedTimestamp();
            
            $date = new DateTime();
            $date->setTimestamp($timestamp);
            if (isset($this->_timezone)) {
                $date->setTimezone($this->_timezone);
            }
            
            return $date->format($format);
        }
	    public function setDateDeliveryWanted(int $p = 0) 
        {
            // 1. Fallback si le timestamp est vide ou invalide
            if ($p <= 0) {
                // On appelle le getter pur, sans argument
                $p = $this->getDateAvailabilityTimestamp();
            }

            // 2. Mise à jour conditionnelle (optimisation SQL)
            $current = isset($this->_dateDeliveryWanted) ? (int)$this->_dateDeliveryWanted : 0;
            
            if ($current !== $p) {
                $this->_dateDeliveryWanted = $p;
                $this->updateMeta("_dateDeliveryWanted", $this->_dateDeliveryWanted);
            }
        }


	    // -------------------------------------------------------------------------------------------
	    // --- _namePickup (string) (default : "") ---
	    // -------------------------------------------------------------------------------------------
	    public function getNamePickup() 
	    {
	        if (!isset($this->_namePickup) || !is_string($this->_namePickup)) {
	            $this->_namePickup = "";
	        }
	        return $this->_namePickup;
	    }
	    public function setNamePickup(string $p = "") 
	    {
	        $p = sanitize_text_field($p);
	        if ($this->getNamePickup() !== $p) {
	            $this->_namePickup = $p;
	            $this->updateMeta( "_namePickup", $this->_namePickup);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _adressPickup (array) (default : [CP, CITY, STREET, COUNTRY] vides) ---
	    // -------------------------------------------------------------------------------------------
	    public function getAdressPickup() 
	    {
	        $default = ['CP' => '', 'CITY' => '', 'STREET' => '', 'COUNTRY' => ''];
	        if (!isset($this->_adressPickup) || !is_array($this->_adressPickup)) {
	            $this->_adressPickup = $default;
	        } else {
	            $this->_adressPickup = array_merge($default, $this->_adressPickup);
	        }
	        return $this->_adressPickup;
	    }
	    public function setAdressPickup(array $p = []) 
	    {
	        $clean = [
	            'CP'      => isset($p['CP']) ? sanitize_text_field($p['CP']) : '',
	            'CITY'    => isset($p['CITY']) ? sanitize_text_field($p['CITY']) : '',
	            'STREET'  => isset($p['STREET']) ? sanitize_text_field($p['STREET']) : '',
	            'COUNTRY' => isset($p['COUNTRY']) ? sanitize_text_field($p['COUNTRY']) : ''
	        ];

	        if ($this->getAdressPickup() !== $clean) {
	            $this->_adressPickup = $clean;
	            $this->updateMeta( "_adressPickup", $this->_adressPickup);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _geolocationPickup (array) (default : [latitude => 0, longitude => 0]) ---
	    // -------------------------------------------------------------------------------------------
	    public function getGeolocationPickup() 
	    {
	        $default = ['latitude' => 0.0, 'longitude' => 0.0];
	        if (!isset($this->_geolocationPickup) || !is_array($this->_geolocationPickup)) {
	            $this->_geolocationPickup = $default;
	        } else {
	            $this->_geolocationPickup = array_merge($default, $this->_geolocationPickup);
	        }
	        return $this->_geolocationPickup;
	    }
	    public function setGeolocationPickup(array $p = []) 
	    {
	        $clean = [
	            'latitude'  => isset($p['latitude']) ? (float)$p['latitude'] : 0.0,
	            'longitude' => isset($p['longitude']) ? (float)$p['longitude'] : 0.0
	        ];

	        if ($this->getGeolocationPickup() !== $clean) {
	            $this->_geolocationPickup = $clean;
	            $this->updateMeta( "_geolocationPickup", $this->_geolocationPickup);
	        }
	    }

        // --- Getters pour les coordonnées ---
        public function getLatPickup(): float {
            $geo = $this->getGeolocationPickup();
            return (float) ($geo['latitude'] ?? 0.0);
        }

        public function getLngPickup(): float {
            $geo = $this->getGeolocationPickup();
            return (float) ($geo['longitude'] ?? 0.0);
        }

        public function getLatDelivery(): float {
            $geo = $this->getGeolocationDelivery();
            return (float) ($geo['latitude'] ?? 0.0);
        }

        public function getLngDelivery(): float {
            $geo = $this->getGeolocationDelivery();
            return (float) ($geo['longitude'] ?? 0.0);
        }

	    // -------------------------------------------------------------------------------------------
	    // --- _proofOfCommand (string - path on server) (default : "") ---
	    // -------------------------------------------------------------------------------------------
	    public function getProofOfCommand() 
	    {
	        if (!isset($this->_proofOfCommand) || !is_string($this->_proofOfCommand)) {
	            $this->_proofOfCommand = "";
	        }
	        return $this->_proofOfCommand;
	    }
	    public function setProofOfCommand(string $p = "") 
	    {
	        $p = sanitize_text_field($p);
	        if ($this->getProofOfCommand() !== $p) {
	            $this->_proofOfCommand = $p;
	            $this->updateMeta( "_proofOfCommand", $this->_proofOfCommand);
	        }
	    }
	    // -------------------------------------------------------------------------------------------
	    // --- _codePickup (string) (default : "") ---
	    // -------------------------------------------------------------------------------------------
	    public function getCodePickup() 
	    {
	        if (!isset($this->_codePickup) || !is_string($this->_codePickup)) {
	            $this->_codePickup = "";
	        }
	        return $this->_codePickup;
	    }
	    public function setCodePickup(string $p = "") 
	    {
	        $p = sanitize_text_field($p);
	        if ($this->getCodePickup() !== $p) {
	            $this->_codePickup = $p;
	            $this->updateMeta( "_codePickup", $this->_codePickup);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _isCodePickup (bool) (default : false) ---
	    // -------------------------------------------------------------------------------------------
	    public function getIsCodePickup() 
	    {
	        if (!isset($this->_isCodePickup)) {
	            $this->_isCodePickup = false;
	        }
	        return (bool)$this->_isCodePickup;
	    }
	    public function setIsCodePickup(bool $p = false) 
	    {
	        if ($this->getIsCodePickup() !== $p) {
	            $this->_isCodePickup = $p;
	            $this->updateMeta( "_isCodePickup", $this->_isCodePickup);
	        }
	    }
	    // -------------------------------------------------------------------------------------------
	    // --- _priceCalculated (array - HT, TVA%, TTC) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getPriceCalculated() 
	    {
	        $default = ['HT' => 0.0, 'TVA%' => 0.0, 'TTC' => 0.0];
	        if (!isset($this->_priceCalculated) || !is_array($this->_priceCalculated)) {
	            $this->_priceCalculated = $default;
	        } else {
	            $this->_priceCalculated = array_merge($default, $this->_priceCalculated);
	        }
	        return $this->_priceCalculated;
	    }
	    public function setPriceCalculated(array $p = []) 
	    {
	        $clean = [
	            'HT'   => isset($p['HT']) ? (float)$p['HT'] : 0.0,
	            'TVA%' => isset($p['TVA%']) ? (float)$p['TVA%'] : 0.0,
	            'TTC'  => isset($p['TTC']) ? (float)$p['TTC'] : 0.0
	        ];

	        if ($this->getPriceCalculated() !== $clean) {
	            $this->_priceCalculated = $clean;
	            $this->updateMeta( "_priceCalculated", $this->_priceCalculated);

                // AUTOMATISATION : Si le prix global change, la répartition est recalculée immédiatement
                $this->computePaymentDistribution();
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _price (array - HT, TVA%, TTC) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getPrice() 
	    {
	        $default = ['HT' => 0.0, 'TVA%' => 0.0, 'TTC' => 0.0];
	        if (!isset($this->_price) || !is_array($this->_price)) {
	            $this->_price = $default;
	        } else {
	            $this->_price = array_merge($default, $this->_price);
	        }
	        return $this->_price;
	    }
	    public function setPrice(array $p = []) 
	    {
	        $clean = [
	            'HT'   => isset($p['HT']) ? (float)$p['HT'] : 0.0,
	            'TVA%' => isset($p['TVA%']) ? (float)$p['TVA%'] : 0.0,
	            'TTC'  => isset($p['TTC']) ? (float)$p['TTC'] : 0.0
	        ];

	        if ($this->getPrice() !== $clean) {
	            $this->_price = $clean;
	            $this->updateMeta( "_price", $this->_price);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _codePromo (string) (default : "") ---
	    // -------------------------------------------------------------------------------------------
	    public function getCodePromo() 
	    {
	        if (!isset($this->_codePromo) || !is_string($this->_codePromo)) {
	            $this->_codePromo = "";
	        }
	        return $this->_codePromo;
	    }

	    public function setCodePromo(string $p = "") 
	    {
	        $p = sanitize_text_field($p);
	        if ($this->getCodePromo() !== $p) {
	            $this->_codePromo = $p;
	            $this->updateMeta( "_codePromo", $this->_codePromo);
	        }
	    }

        // -------------------------------------------------------------------------------------------
        // --- _distanceRouteCourse (float) (default : 0.0) ---
        // -------------------------------------------------------------------------------------------
        public function getCourseDistanceKm() : float 
        {
            if (!isset($this->_distanceRouteCourse) || (float)$this->_distanceRouteCourse <= 0) {
                
                // Auto-réparation / Initialisation si la donnée est vide
                $lat1 = $this->getLatPickup();
                $lng1 = $this->getLngPickup();
                $lat2 = $this->getLatDelivery();
                $lng2 = $this->getLngDelivery();

                if ($lat1 != 0 && $lat2 != 0 && function_exists('market_calculate_distance_km')) {
                    $calc = market_calculate_distance_km($lat1, $lng1, $lat2, $lng2);
                    $this->setCourseDistanceKm($calc); // On sauvegarde pour les prochaines fois
                    return $calc;
                }
                return 0.0;
            }
            return (float)$this->_distanceRouteCourse;
        }
        

        public function setCourseDistanceKm(float $p = 0.0) 
        {
            if ($this->getCourseDistanceKm() !== $p) {
                $this->_distanceRouteCourse = $p;
                $this->updateMeta("_distanceRouteCourse", $this->_distanceRouteCourse);
            }
        }
    // =========================================================================
    // DATAs de la Livraison
    // =========================================================================
	    // -------------------------------------------------------------------------------------------
	    // --- _codeCloture (string) (default : "") ---
	    // -------------------------------------------------------------------------------------------
	    public function getCodeCloture() 
	    {
	        if (!isset($this->_codeCloture) || !is_string($this->_codeCloture)) {
	            $this->_codeCloture = "------";
	        }
	        return $this->_codeCloture;
	    }
	    public function setCodeCloture(string $p = "") 
	    {
	        $p = sanitize_text_field($p);
	        if ($this->getCodeCloture() !== $p) {
	            $this->_codeCloture = $p;
	            $this->updateMeta( "_codeCloture", $this->_codeCloture);
	        }
	    }

        /**
         * Getter pour obtenir le Timestamp pur de livraison réelle
         */
        public function getDateDeliveryDoneTimestamp() : int 
        {
            return (int)$this->_dateDeliveryDone;
        }

        /**
         * Getter pour obtenir la date de livraison réelle formatée
         */
        public function getDateDeliveryDoneFormatted($format = 'd/m à H:i') : string 
        {
            $timestamp = $this->getDateDeliveryDoneTimestamp();
            if ($timestamp <= 0) return 'Non effectuée';
            
            $date = new DateTime();
            $date->setTimestamp($timestamp);
            if (isset($this->_timezone)) {
                $date->setTimezone($this->_timezone);
            }
            
            return $date->format($format);
        }

        /**
         * Setter pour la date de livraison réelle
         */
        public function setDateDeliveryDone(int $p = 0) 
        {
            $current = isset($this->_dateDeliveryDone) ? (int)$this->_dateDeliveryDone : 0;
            
            if ($current !== $p) {
                $this->_dateDeliveryDone = $p;
                $this->updateMeta("_dateDeliveryDone", $this->_dateDeliveryDone);
            }
        }


	    // -------------------------------------------------------------------------------------------
	    // --- _sizeParcel (string) (default : "") ---
	    // -------------------------------------------------------------------------------------------
	    public function getSizeParcel() 
	    {
	        if (!isset($this->_sizeParcel) || !is_string($this->_sizeParcel)) {
	            $this->_sizeParcel = "";
	        }
	        return $this->_sizeParcel;
	    }
	    public function setSizeParcel(string $p = "") 
	    {
	        $p = sanitize_text_field($p);
	        if ($this->getSizeParcel() !== $p) {
	            $this->_sizeParcel = $p;
	            $this->updateMeta("_sizeParcel", $this->_sizeParcel);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _weightParcel (float) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getWeightParcel() 
	    {
	        if (!isset($this->_weightParcel) || !is_numeric($this->_weightParcel) || (float)$this->_weightParcel < 0) {
	            $this->_weightParcel = 0.0;
	        }
	        return (float)$this->_weightParcel;
	    }
	    public function setWeightParcel(float $p = 0.0) 
	    {
	        if ($p < 0.0) {
	            return;
	        }

	        if ($this->getWeightParcel() !== $p) {
	            $this->_weightParcel = $p;
	            $this->updateMeta( "_weightParcel", $this->_weightParcel);
	        }
	    }

        // -----------------------------------------
        // POUR LA GEOLOC
        // -----------------------------------------
        public function getPickupLat() 
        {
        if (!isset($this->_pickup_lat)) {
            $this->_pickup_lat = 0.0;
        }
        return (float)$this->_pickup_lat;
        }

        public function getPickupLng() {
            if (!isset($this->_pickup_lng)) {
                $this->_pickup_lng = 0.0;
            }
            return (float)$this->_pickup_lng;
        }
    // =========================================================================
    // DATAs de l'Emissaire (de la prise en charge)
    // =========================================================================
	    // -------------------------------------------------------------------------------------------
	    // --- _emissaireID (int) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getEmmissaireID() 
	    {
	        if (!isset($this->_emissaireID) || !is_numeric($this->_emissaireID) || (int)$this->_emissaireID < 0) {
	            $this->_emissaireID = 0;
	        }
	        return (int)$this->_emissaireID;
	    }
	    public function setEmmissaireID(int $p = 0) 
	    {
	        if ($p < 0) {
	            return;
	        }

	        if ($this->getEmmissaireID() !== $p) {
	            $this->_emissaireID = $p;
	            $this->updateMeta( "_emissaireID", $this->_emissaireID);
	        }
	    }


        public function getEmissaireName(): string 
        {
            // Si l'émissaire est lié via une meta '_emissaireID'
            $emissaireID = $this->getEmmissaireID();
            if (!$emissaireID) return 'En attente';
            $user = get_userdata($emissaireID);
            return $user ? $user->first_name : 'Inconnu';
        }


	    // -------------------------------------------------------------------------------------------
	    // --- _dateMissionAccepted (timestamp) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getDateMissionAccepted($format = 'd-m-Y H:i:s') 
	    {
	        if (!isset($this->_dateMissionAccepted) || !is_numeric($this->_dateMissionAccepted) || (int)$this->_dateMissionAccepted < 0) {
	            $this->_dateMissionAccepted = 0;
	        }

	        if ((int)$this->_dateMissionAccepted === 0) {
	            return "0"; // Permet de savoir qu'aucune date n'est définie
	        }

	        $date = new DateTime();
	        $date->setTimestamp((int)$this->_dateMissionAccepted);
	        $date->setTimezone($this->_timezone);
	        return $date->format($format);
	    }
	    public function setDateMissionAccepted(int $p = 0) 
	    {
	        if ($p < 0) {
	            return;
	        }

	        if (!isset($this->_dateMissionAccepted) || (int)$this->_dateMissionAccepted !== $p) {
	            $this->_dateMissionAccepted = $p;
	            $this->updateMeta( "_dateMissionAccepted", $this->_dateMissionAccepted);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _isParcelRecovered (bool) (default : false) ---
	    // -------------------------------------------------------------------------------------------
	    public function getIsParcelRecovered() 
	    {
	        if (!isset($this->_isParcelRecovered)) {
	            $this->_isParcelRecovered = false;
	        }
	        return (bool)$this->_isParcelRecovered;
	    }
	    public function setIsParcelRecovered(bool $p = false) 
	    {
	        if ($this->getIsParcelRecovered() !== $p) {
	            $this->_isParcelRecovered = $p;
	            $this->updateMeta( "_isParcelRecovered", $this->_isParcelRecovered);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _dateRecoveryParcel (timestamp) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getDateRecoveryParcel($format = 'd-m-Y H:i:s') 
	    {
	        if (!isset($this->_dateRecoveryParcel) || !is_numeric($this->_dateRecoveryParcel) || (int)$this->_dateRecoveryParcel < 0) {
	            $this->_dateRecoveryParcel = 0;
	        }

	        if ((int)$this->_dateRecoveryParcel === 0) {
	            return "0";
	        }

	        $date = new DateTime();
	        $date->setTimestamp((int)$this->_dateRecoveryParcel);
	        $date->setTimezone($this->_timezone);
	        return $date->format($format);
	    }
	    public function setDateRecoveryParcel(int $p = 0) 
	    {
	        if ($p < 0) {
	            return;
	        }

	        if (!isset($this->_dateRecoveryParcel) || (int)$this->_dateRecoveryParcel !== $p) {
	            $this->_dateRecoveryParcel = $p;
	            $this->updateMeta( "_dateRecoveryParcel", $this->_dateRecoveryParcel);
	        }
	    }

    // =========================================================================
    // DATAs du Paiement
    // =========================================================================
	    // -------------------------------------------------------------------------------------------
	    // --- _paymentEmpreinteSucces (bool) (default : false) ---
	    // -------------------------------------------------------------------------------------------
	    public function getPaymentEmpreinteSucces() 
	    {
	        if (!isset($this->_paymentEmpreinteSucces)) {
	            $this->_paymentEmpreinteSucces = false;
	        }
	        return (bool)$this->_paymentEmpreinteSucces;
	    }
	    public function setPaymentEmpreinteSucces(bool $p = false) 
	    {
	        if ($this->getPaymentEmpreinteSucces() !== $p) {
	            $this->_paymentEmpreinteSucces = $p;
	            $this->updateMeta( "_paymentEmpreinteSucces", $this->_paymentEmpreinteSucces);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _payementEmpreinteDate (timestamp) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getPayementEmpreinteDate($format = 'd-m-Y H:i:s') 
	    {
	        if (!isset($this->_payementEmpreinteDate) || !is_numeric($this->_payementEmpreinteDate) || (int)$this->_payementEmpreinteDate < 0) {
	            $this->_payementEmpreinteDate = 0;
	        }

	        if ((int)$this->_payementEmpreinteDate === 0) {
	            return "0";
	        }

	        $date = new DateTime();
	        $date->setTimestamp((int)$this->_payementEmpreinteDate);
	        $date->setTimezone($this->_timezone);
	        return $date->format($format);
	    }

	    public function setPayementEmpreinteDate(int $p = 0) 
	    {
	        if ($p < 0) {
	            return;
	        }

	        if (!isset($this->_payementEmpreinteDate) || (int)$this->_payementEmpreinteDate !== $p) {
	            $this->_payementEmpreinteDate = $p;
	            $this->updateMeta( "_payementEmpreinteDate", $this->_payementEmpreinteDate);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _paymentFinalDone (bool) (default : false) ---
	    // -------------------------------------------------------------------------------------------
	    public function getPaymentFinalDone() 
	    {
	        if (!isset($this->_paymentFinalDone)) {
	            $this->_paymentFinalDone = false;
	        }
	        return (bool)$this->_paymentFinalDone;
	    }
	    public function setPaymentFinalDone(bool $p = false) 
	    {
	        if ($this->getPaymentFinalDone() !== $p) {
	            $this->_paymentFinalDone = $p;
	            $this->updateMeta( "_paymentFinalDone", $this->_paymentFinalDone);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _paymentFinalDoneDate (timestamp) (default : 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getPaymentFinalDoneDate($format = 'd-m-Y H:i:s') 
	    {
	        if (!isset($this->_paymentFinalDoneDate) || !is_numeric($this->_paymentFinalDoneDate) || (int)$this->_paymentFinalDoneDate < 0) {
	            $this->_paymentFinalDoneDate = 0;
	        }

	        if ((int)$this->_paymentFinalDoneDate === 0) {
	            return "0";
	        }

	        $date = new DateTime();
	        $date->setTimestamp((int)$this->_paymentFinalDoneDate);
	        $date->setTimezone($this->_timezone);
	        return $date->format($format);
	    }
	    public function setPaymentFinalDoneDate(int $p = 0) 
	    {
	        if ($p < 0) {
	            return;
	        }

	        if (!isset($this->_paymentFinalDoneDate) || (int)$this->_paymentFinalDoneDate !== $p) {
	            $this->_paymentFinalDoneDate = $p;
	            $this->updateMeta( "_paymentFinalDoneDate", $this->_paymentFinalDoneDate);
	        }
	    }

	    // -------------------------------------------------------------------------------------------
	    // --- _paymentDetail (array) (default : structure complexe initialisée à 0) ---
	    // -------------------------------------------------------------------------------------------
	    public function getPaymentDetail() 
        {
            // 1. On définit la structure de base attendue
            $default = [
                'HT'  => ['total' => 0.0, 'emissaire' => 0.0, 'plateforme_variable' => 0.0, 'plateforme_fixe' => 0.0],
                'TTC' => ['total' => 0.0, 'emissaire' => 0.0, 'plateforme_variable' => 0.0, 'plateforme_fixe' => 0.0]
            ];

            // 2. Si la donnée en base n'existe pas ou n'est pas un tableau
            if (!isset($this->_paymentDetail) || !is_array($this->_paymentDetail)) {
                $this->_paymentDetail = $default;
            } else {
                // 3. Recréation sécurisée pour éviter les sous-clés manquantes (ex: anciennes missions)
                $this->_paymentDetail = [
                    'HT'  => array_merge($default['HT'], isset($this->_paymentDetail['HT']) ? $this->_paymentDetail['HT'] : []),
                    'TTC' => array_merge($default['TTC'], isset($this->_paymentDetail['TTC']) ? $this->_paymentDetail['TTC'] : [])
                ];
            }
            return $this->_paymentDetail;
        }
	    public function setPaymentDetail(array $p = []) 
        {
            // Nettoyage strict et sécurisation de toutes les clés
            $clean = [
                'HT' => [
                    'total'               => isset($p['HT']['total']) ? (float)$p['HT']['total'] : 0.0,
                    'emissaire'           => isset($p['HT']['emissaire']) ? (float)$p['HT']['emissaire'] : 0.0,
                    'plateforme_variable' => isset($p['HT']['plateforme_variable']) ? (float)$p['HT']['plateforme_variable'] : 0.0,
                    'plateforme_fixe'     => isset($p['HT']['plateforme_fixe']) ? (float)$p['HT']['plateforme_fixe'] : 0.0,
                ],
                'TTC' => [
                    'total'               => isset($p['TTC']['total']) ? (float)$p['TTC']['total'] : 0.0,
                    'emissaire'           => isset($p['TTC']['emissaire']) ? (float)$p['TTC']['emissaire'] : 0.0,
                    'plateforme_variable' => isset($p['TTC']['plateforme_variable']) ? (float)$p['TTC']['plateforme_variable'] : 0.0,
                    'plateforme_fixe'     => isset($p['TTC']['plateforme_fixe']) ? (float)$p['TTC']['plateforme_fixe'] : 0.0,
                ]
            ];

            // Mise à jour uniquement si les valeurs ont changé
            if ($this->getPaymentDetail() !== $clean) {
                $this->_paymentDetail = $clean;
                $this->updateMeta("_paymentDetail", $this->_paymentDetail);
            }
        }


        // -------------------------------------------------------------------------------------------
        // --- _stripe_payment_intent_id (string) (default : "") ---
        // -------------------------------------------------------------------------------------------
        public function getStripePaymentIntentId() : string 
        {
            if (!isset($this->_stripe_payment_intent_id) || !is_string($this->_stripe_payment_intent_id)) {
                $this->_stripe_payment_intent_id = "";
            }
            return $this->_stripe_payment_intent_id;
        }

        public function setStripePaymentIntentId(string $p = "") 
        {
            $p = sanitize_text_field($p);
            if ($this->getStripePaymentIntentId() !== $p) {
                $this->_stripe_payment_intent_id = $p;
                $this->updateMeta("_stripe_payment_intent_id", $this->_stripe_payment_intent_id);
            }
        }


    // =========================================================================
    // GESTION DU STATUT (Taxonomie : statut-mission)
    // =========================================================================
	    // -------------------------------------------------
	    // Récupère le SLUG du statut de la mission.
	    // @return string Le slug du statut (ex: 'en-cours', 'termine') ou 'draft' par défaut.
	    // -------------------------------------------------
	    public function getStatusSlug() : string
	    {
	        // Récupère les termes de la taxonomie 'statut-mission' liés à ce post
	        $terms = wp_get_post_terms($this->ID(), 'statut-mission');

	        // Si un terme existe et qu'il n'y a pas d'erreur WP_Error
	        if (!is_wp_error($terms) && !empty($terms) && isset($terms[0]->slug)) {
	            return $terms[0]->slug;
	        }

	        // Valeur de repli (Fallback) si aucun statut n'est attribué
	        return 'draft'; 
	    }

	    // -------------------------------------------------
	    // Récupère le NOM (libellé) du statut de la mission.
	    // @return string Le nom affichable du statut (ex: 'En cours', 'Terminé') ou 'Brouillon' par défaut.
	    // -------------------------------------------------
	    public function getStatusName() : string
	    {
	        $terms = wp_get_post_terms($this->ID(), 'statut-mission');

	        if (!is_wp_error($terms) && !empty($terms) && isset($terms[0]->name)) {
	            return $terms[0]->name;
	        }

	        // Valeur de repli (Fallback) pour l'affichage humain
	        return 'Brouillon';
	    }
        public function getStatut() 
        {
            // Si tu utilises des taxonomies, c'est ce slug qu'il faut renvoyer
            return $this->getStatusSlug(); 
        }
	    // -------------------------------------------------
	    /* Modifie le statut de la mission (Taxonomie : statut-mission).
	     *
	     * @param int|string $p ID (int) ou Slug (string) du nouveau statut.
	     * @return bool True si le statut a été modifié, false s'il était déjà identique ou en cas d'erreur.
	     */
	    // -------------------------------------------------
	    public function setStatus(int|string $p) : bool
	    {
            //error_log("JFA TEST - debut setStatus : on fait wp_set_post_terms pour ID " . $this->ID()." avec le term : ".$p);

	    	// -------------------------------------------------
	        // 1. Sécurité : On s'assure que le paramètre n'est pas vide
	    	// -------------------------------------------------
	        if (empty($p)) return false;
	    	// -------------------------------------------------
	        // 2. Optimisation : On récupère le slug actuel pour comparer
	    	// -------------------------------------------------
	        $current_slug = $this->getStatusSlug();
	    	// -------------------------------------------------
	        // 3. Préparation de la valeur pour WordPress
	        // Si c'est un ID numérique, on le force en entier, sinon on nettoie le slug string
	    	// -------------------------------------------------
	        $term_identifier = is_numeric($p) ? (int)$p : sanitize_title($p);
	    	// -------------------------------------------------
	        // Si le paramètre fourni correspond déjà au slug actuel, on ne fait rien
	    	// -------------------------------------------------
	        if (!is_numeric($p) && $current_slug === $term_identifier) {
	            return false;
	        }
            $term_id = is_numeric($p) ? (int)$p : term_exists($p, 'statut-mission')['term_taxonomy_id'];
            // On utilise l'ID numérique (converti en string pour la fonction WP)
            $result = wp_set_post_terms($this->ID(), [(int)$term_id], 'statut-mission', false);
            // -------------------------------------------------
            // 3. Récupération sécurisée de l'ID du terme
            // -------------------------------------------------
            $term_id = 0;
            if (is_numeric($p)) 
            {
                $term_id = (int)$p;
            } 
            else 
            {
                // On vérifie que le terme existe bien avant d'essayer de lire son tableau
                $term_check = term_exists($p, 'statut-mission');
                if ($term_check !== 0 && $term_check !== null) 
                {
                    $term_id = (int)$term_check['term_taxonomy_id'];
                } 
                else 
                {
                    error_log("JFA ERROR : setStatus a échoué. Le statut '$p' n'existe pas dans la taxonomie.");
                    return false;
                }
            }
            // -------------------------------------------------
            // 4. Exécution de la mise à jour
            // -------------------------------------------------
            $result = wp_set_post_terms($this->ID(), [$term_id], 'statut-mission', false);

	        // -------------------------------------------------
            // 5. Vérification stricte du résultat
            // -------------------------------------------------
            if (!is_wp_error($result) && !empty($result)) 
            {
                // === CAS DE SUCCÈS ===
                // Optionnel : tu peux décommenter la ligne dessous si tu veux vraiment tracer les succès
                // error_log("JFA INFO : Statut '$term_identifier' appliqué avec succès à la mission " . $this->ID());
                
                clean_post_cache($this->ID()); // Force WordPress à oublier l'ancien statut
                
                // do_action('mission_status_updated', $this->ID(), $term_identifier);
                return true;
            } 
            else 
            {
                // === CAS D'ÉCHEC ===
                // On extrait le message d'erreur natif de WP s'il y en a un pour comprendre pourquoi ça a bloqué
                $error_msg = is_wp_error($result) ? $result->get_error_message() : "Résultat vide ou terme invalide.";
                error_log("JFA ERROR : Échec de wp_set_post_terms pour la mission ID " . $this->ID() . " | Raison : " . $error_msg);
                
                return false;
            }

	        return false;
	    }





    public function publish()           
    {
        wp_publish_post($this->ID()); 
    }
    public function unpublish()           
    {
        $post = array( 'ID' => $this->ID(), 'post_status' => "draft" );
        wp_update_post($post);
    }


    // -------------------------------------------------------------------------------------------
    //
    // Creation de l'OBJET
    //
    // -------------------------------------------------------------------------------------------
	public static function create(array $args, int $pUserID = 0)
    {
        // ---------------------------------
        // 1. Sécurité : Si les arguments sont vides, on stoppe immédiatement
        // ---------------------------------
        if (empty($args))  return -1;
        // ---------------------------------
        // 2. Gestion automatique de l'auteur
        // ---------------------------------
        if ($pUserID <= 0)   $pUserID = get_current_user_id();
        // ---------------------------------
        // 3. Définition des structures de secours (Fallbacks) pour les tableaux
        // ---------------------------------
	        $defaultAddress = ['CP' => '', 'CITY' => '', 'STREET' => '', 'COUNTRY' => ''];
	        $defaultGeo     = ['latitude' => 0.0, 'longitude' => 0.0];
	        $defaultPrice   = ['HT' => 0.0, 'TVA%' => 0.0, 'TTC' => 0.0];
	        $defaultPaymentDetail = [
                'HT'  => [
                    'total'               => 0.0,
                    'emissaire'           => 0.0,
                    'plateforme_variable' => 0.0,
                    'plateforme_fixe'     => 0.0
                ],
                'TTC' => [
                    'total'               => 0.0,
                    'emissaire'           => 0.0,
                    'plateforme_variable' => 0.0,
                    'plateforme_fixe'     => 0.0
                ]
            ];

        // ---------------------------------
        // 4. Extraction et nettoyage rigoureux des données reçues du formulaire ($args)
        // ---------------------------------       
	        // Bloc Client
	        $clientID               = isset($args['clientID']) ? (int)$args['clientID'] : 0;
	        $allowShowIdentityCard   = isset($args['allowShowIdentityCard']) ? filter_var($args['allowShowIdentityCard'], FILTER_VALIDATE_BOOLEAN) : false;
	        $adressDelivery         = (isset($args['adressDelivery']) && is_array($args['adressDelivery'])) ? array_merge($defaultAddress, $args['adressDelivery']) : $defaultAddress;
	        $geolocationDelivery    = (isset($args['geolocationDelivery']) && is_array($args['geolocationDelivery'])) ? array_merge($defaultGeo, $args['geolocationDelivery']) : $defaultGeo;

	        // Bloc Mission
	        $now                     = time();
	        $dateCreation           = isset($args['dateCreation']) ? (int)$args['dateCreation'] : $now;
	        $dateAvailability       = isset($args['dateAvailability']) ? (int)$args['dateAvailability'] : $now;
	        $dateDeliveryWanted     = isset($args['dateDeliveryWanted']) ? (int)$args['dateDeliveryWanted'] : $dateAvailability; // Fallback sur dispo
	        $namePickup             = isset($args['namePickup']) ? sanitize_text_field($args['namePickup']) : "";
	        $adressPickup           = (isset($args['adressPickup']) && is_array($args['adressPickup'])) ? array_merge($defaultAddress, $args['adressPickup']) : $defaultAddress;
	        $geolocationPickup      = (isset($args['geolocationPickup']) && is_array($args['geolocationPickup'])) ? array_merge($defaultGeo, $args['geolocationPickup']) : $defaultGeo;
	        $proofOfCommand         = isset($args['proofOfCommand']) ? sanitize_text_field($args['proofOfCommand']) : "";
	        $codePickup             = isset($args['codePickup']) ? sanitize_text_field($args['codePickup']) : "";
	        $isCodePickup           = isset($args['isCodePickup']) ? filter_var($args['isCodePickup'], FILTER_VALIDATE_BOOLEAN) : false;
	        $priceCalculated        = (isset($args['priceCalculated']) && is_array($args['priceCalculated'])) ? array_merge($defaultPrice, $args['priceCalculated']) : $defaultPrice;
	        $price                  = (isset($args['price']) && is_array($args['price'])) ? array_merge($defaultPrice, $args['price']) : $defaultPrice;
	        $codePromo              = isset($args['codePromo']) ? sanitize_text_field($args['codePromo']) : "";

	        // Bloc Livraison
	        $codeCloture            = isset($args['codeCloture']) ? sanitize_text_field($args['codeCloture']) : "";
	        $sizeParcel             = isset($args['sizeParcel']) ? sanitize_text_field($args['sizeParcel']) : "";
	        $weightParcel           = isset($args['weightParcel']) ? (float)$args['weightParcel'] : 0.0;

	        // Bloc Émissaire
	        $emmissaireID           = isset($args['emmissaireID']) ? (int)$args['emmissaireID'] : 0;
	        $dateMissionAccepted    = isset($args['dateMissionAccepted']) ? (int)$args['dateMissionAccepted'] : 0;
	        $isParcelRecovered      = isset($args['isParcelRecovered']) ? filter_var($args['isParcelRecovered'], FILTER_VALIDATE_BOOLEAN) : false;
	        $dateRecoveryParcel     = isset($args['dateRecoveryParcel']) ? (int)$args['dateRecoveryParcel'] : 0;

	        // Bloc Paiement
	        $paymentEmpreinteSucces = isset($args['paymentEmpreinteSucces']) ? filter_var($args['paymentEmpreinteSucces'], FILTER_VALIDATE_BOOLEAN) : false;
	        $payementEmpreinteDate  = isset($args['payementEmpreinteDate']) ? (int)$args['payementEmpreinteDate'] : 0;
	        $paymentFinalDone       = isset($args['paymentFinalDone']) ? filter_var($args['paymentFinalDone'], FILTER_VALIDATE_BOOLEAN) : false;
	        $paymentFinalDoneDate   = isset($args['paymentFinalDoneDate']) ? (int)$args['paymentFinalDoneDate'] : 0;
	        
	        // Structure imbriquée pour le détail du paiement
	        if (isset($args['paymentDetail']) && is_array($args['paymentDetail'])) {
	            $paymentDetail = [
	                'HT'  => array_merge($defaultPaymentDetail['HT'], isset($args['paymentDetail']['HT']) ? $args['paymentDetail']['HT'] : []),
	                'TTC' => array_merge($defaultPaymentDetail['TTC'], isset($args['paymentDetail']['TTC']) ? $args['paymentDetail']['TTC'] : [])
	            ];
	        } else {
	            $paymentDetail = $defaultPaymentDetail;
	        }

            // ---  Calcul de la distance statique de la course ---
            $distanceRouteCourse = 0.0;
            if (function_exists('market_calculate_distance_km') && $geolocationPickup['latitude'] != 0 && $geolocationDelivery['latitude'] != 0) {
                $distanceRouteCourse = market_calculate_distance_km(
                    (float)$geolocationPickup['latitude'], (float)$geolocationPickup['longitude'],
                    (float)$geolocationDelivery['latitude'], (float)$geolocationDelivery['longitude']
                );
            }

        // ---------------------------------       
        // 5. Génération dynamique du titre (Sécurisé pour éviter les erreurs d'index)
        // Résultat exemple : 20260608163000-CLI42
        // ---------------------------------       
        $client_suffix = ($clientID > 0) ? $clientID : 'anon';
		$postTitle     = date("YmdHis") . "-CLI" . $client_suffix;    	

        // ---------------------------------       
        // 6. Construction du tableau pour wp_insert_post
        // ---------------------------------       
        $tabFiche = array(
            'post_type'    => CPT_Mission::fGetSlug(),
            'post_title'   => wp_strip_all_tags($postTitle),
            'post_name'    => sanitize_title($postTitle),
            'post_content' => '',
            'post_status'  => 'draft', // Par défaut en brouillon à la création
            'post_author'  => $pUserID,
            'meta_input'   => array(
                '_creePar'                 => $pUserID,
                '_last_update_by'          => get_current_user_id(),
                '_timestamp_creation'      => $now,
                
                // Métadonnées Client
                '_clientID'                => $clientID,
                '_allowShowIdentityCard'   => $allowShowIdentityCard,
                '_adressDelivery'          => $adressDelivery,
                '_geolocationDelivery'     => $geolocationDelivery,
                
                // Métadonnées Mission
                '_dateCreation'            => $dateCreation,
                '_dateAvailability'        => $dateAvailability,
                '_dateDeliveryWanted'      => $dateDeliveryWanted,
                '_namePickup'              => $namePickup,
                '_adressPickup'            => $adressPickup,
                '_geolocationPickup'       => $geolocationPickup,
                '_proofOfCommand'          => $proofOfCommand,
                '_codePickup'              => $codePickup,
                '_isCodePickup'            => $isCodePickup,
                '_priceCalculated'         => $priceCalculated,
                '_price'                   => $price,
                '_codePromo'               => $codePromo,
                // Métadonnées Mission
                '_distanceRouteCourse'     => $distanceRouteCourse, 

                // Métadonnées Livraison
                '_codeCloture'             => $codeCloture,
                '_sizeParcel'              => $sizeParcel,
                '_weightParcel'            => $weightParcel,
                
                // Métadonnées Émissaire
                '_emissaireID'            => $emmissaireID,
                '_dateMissionAccepted'     => $dateMissionAccepted,
                '_isParcelRecovered'       => $isParcelRecovered,
                '_dateRecoveryParcel'      => $dateRecoveryParcel,
                
                // Métadonnées Paiement
                '_paymentEmpreinteSucces'  => $paymentEmpreinteSucces,
                '_payementEmpreinteDate'   => $payementEmpreinteDate,
                '_paymentFinalDone'        => $paymentFinalDone,
                '_paymentFinalDoneDate'    => $paymentFinalDoneDate,
                '_paymentDetail'           => $paymentDetail,

                // NOUVEAU : Stockage séparé pour le filtrage SQL performant
                '_pickup_lat'              => $geolocationPickup['latitude'],
                '_pickup_lng'              => $geolocationPickup['longitude'],
            )
        );

        $codeCloture = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $tabFiche['meta_input']['_codeCloture'] = $codeCloture;

        // ---------------------------------       
        // 7. Insertion de la fiche en Base de Données
        // ---------------------------------       
        $retourInsert = wp_insert_post($tabFiche);

        // ---------------------------------       
        // 8. Association du Statut (Taxonomie : statut-mission)
        // ---------------------------------       
        if (!is_wp_error($retourInsert) && $retourInsert > 0) 
        {
            $status_slug = (!empty($args["status_slug"])) ? sanitize_title($args["status_slug"]) : 'draft';
            $unterm = get_term_by('slug', $status_slug, 'statut-mission');
            
            if ($unterm) {
                wp_set_post_terms($retourInsert, [$unterm->term_id], 'statut-mission', false);
            }
            // --- NOUVEAU : 2. Génération de la référence ---
            self::generateReference($retourInsert, $clientID);

            // =================================================================
            // AUTOMATISATION : Calcul et enregistrement de la répartition
            // =================================================================
            // On instancie l'objet fraîchement créé grâce à son ID
            $oMission = new self(['ID' => $retourInsert]);
            
            // On lance le calcul de la ventilation (part émissaire / plateforme)
            $oMission->computePaymentDistribution();

        }

        // ---------------------------------    
        // fin create   
        // ---------------------------------       
        return $retourInsert;
    } 
    // -------------------------------------------------------------------------------------------
    //
    // UPDATE de l'OBJET
    //
    // -------------------------------------------------------------------------------------------
    /**
     * Met à jour un ou plusieurs attributs de la mission à partir d'un tableau d'arguments.
     * Utilise les setters internes pour garantir la sécurité et l'optimisation SQL.
     *
     * @param array $args Tableau associatif contenant les clés à modifier
     * @param int $pUserID ID de l'utilisateur qui effectue la modification
     * @return void
     */
    public function update(array $args, int $pUserID = 0)
    {
        // Sécurité : si aucun argument, on ne fait rien
        if (empty($args))  return;
        
        // Si aucun ID utilisateur n'est fourni, on récupère l'utilisateur connecté
        if ($pUserID <= 0) {
            $pUserID = get_current_user_id();
        }

        // =====================================================================
        // 1. DATAs du Client (de cette mission)
        // =====================================================================
        if (array_key_exists("clientID", $args)) {
            $this->setClientID((int)$args["clientID"]);
        }
        if (array_key_exists("allowShowIdentityCard", $args)) {
            $this->setAllowShowIdentityCard(filter_var($args["allowShowIdentityCard"], FILTER_VALIDATE_BOOLEAN));
        }
        if (array_key_exists("adressDelivery", $args) && is_array($args["adressDelivery"])) {
            $this->setAdressDelivery($args["adressDelivery"]);
        }
        if (array_key_exists("geolocationDelivery", $args) && is_array($args["geolocationDelivery"])) {
            $this->setGeolocationDelivery($args["geolocationDelivery"]);
        }

        // =====================================================================
        // 2. DATAs de la Mission
        // =====================================================================
        if (array_key_exists("dateCreation", $args)) {
            $this->setDateCreation((int)$args["dateCreation"]);
        }
        if (array_key_exists("dateAvailability", $args)) {
            $this->setDateAvailability((int)$args["dateAvailability"]);
        }
        if (array_key_exists("dateDeliveryWanted", $args)) {
            $this->setDateDeliveryWanted((int)$args["dateDeliveryWanted"]);
        }
        if (array_key_exists("namePickup", $args)) {
            $this->setNamePickup($args["namePickup"]);
        }
        if (array_key_exists("adressPickup", $args) && is_array($args["adressPickup"])) {
            $this->setAdressPickup($args["adressPickup"]);
        }
        if (array_key_exists("geolocationPickup", $args) && is_array($args["geolocationPickup"])) {
            $this->setGeolocationPickup($args["geolocationPickup"]);
        }
        if (array_key_exists("proofOfCommand", $args)) {
            $this->setProofOfCommand($args["proofOfCommand"]);
        }
        if (array_key_exists("codePickup", $args)) {
            $this->setCodePickup($args["codePickup"]);
        }
        if (array_key_exists("isCodePickup", $args)) {
            $this->setIsCodePickup(filter_var($args["isCodePickup"], FILTER_VALIDATE_BOOLEAN));
        }
        if (array_key_exists("priceCalculated", $args) && is_array($args["priceCalculated"])) {
            $this->setPriceCalculated($args["priceCalculated"]);
        }
        if (array_key_exists("price", $args) && is_array($args["price"])) {
            $this->setPrice($args["price"]);
        }
        if (array_key_exists("codePromo", $args)) {
            $this->setCodePromo($args["codePromo"]);
        }

        // =====================================================================
        // 3. DATAs de la Livraison
        // =====================================================================
        if (array_key_exists("codeCloture", $args)) {
            $this->setCodeCloture($args["codeCloture"]);
        }
        if (array_key_exists("sizeParcel", $args)) {
            $this->setSizeParcel($args["sizeParcel"]);
        }
        if (array_key_exists("weightParcel", $args)) {
            $this->setWeightParcel((float)$args["weightParcel"]);
        }
        if (array_key_exists("dateDeliveryDone", $args)) {
            $this->setDateDeliveryDone((int)$args["dateDeliveryDone"]);
        }


        // =====================================================================
        // 4. DATAs de l'Emissaire (de la prise en charge)
        // =====================================================================
        if (array_key_exists("emmissaireID", $args)) {
            $this->setEmmissaireID((int)$args["emmissaireID"]);
        }
        if (array_key_exists("dateMissionAccepted", $args)) {
            $this->setDateMissionAccepted((int)$args["dateMissionAccepted"]);
        }
        if (array_key_exists("isParcelRecovered", $args)) {
            $this->setIsParcelRecovered(filter_var($args["isParcelRecovered"], FILTER_VALIDATE_BOOLEAN));
        }
        if (array_key_exists("dateRecoveryParcel", $args)) {
            $this->setDateRecoveryParcel((int)$args["dateRecoveryParcel"]);
        }

        // =====================================================================
        // 5. DATAs du Paiement
        // =====================================================================
        if (array_key_exists("paymentEmpreinteSucces", $args)) {
            $this->setPaymentEmpreinteSucces(filter_var($args["paymentEmpreinteSucces"], FILTER_VALIDATE_BOOLEAN));
        }
        if (array_key_exists("payementEmpreinteDate", $args)) {
            $this->setPayementEmpreinteDate((int)$args["payementEmpreinteDate"]);
        }
        if (array_key_exists("paymentFinalDone", $args)) {
            $this->setPaymentFinalDone(filter_var($args["paymentFinalDone"], FILTER_VALIDATE_BOOLEAN));
        }
        if (array_key_exists("paymentFinalDoneDate", $args)) {
            $this->setPaymentFinalDoneDate((int)$args["paymentFinalDoneDate"]);
        }
        if (array_key_exists("paymentDetail", $args) && is_array($args["paymentDetail"])) {
            $this->setPaymentDetail($args["paymentDetail"]);
        }

        // ...
        if (array_key_exists("stripe_payment_intent_id", $args)) {
            $this->setStripePaymentIntentId($args["stripe_payment_intent_id"]);
        }

        // =====================================================================
        // 6. Gestion du Statut (Taxonomie)
        // =====================================================================
        if (array_key_exists("status_slug", $args)) {
            $this->setStatus($args["status_slug"]);
        }

        // =====================================================================
        // 7. Traçabilité & Logs de modification
        // =====================================================================
        // Utilisation de notre méthode centrale updateMeta pour garder l'historique propre
        $this->updateMeta("_last_update", time()); // Stockage en timestamp pour uniformiser
        $this->updateMeta("_last_update_by", $pUserID);
    
    } // end update





   

    # --------------------------------------------------------------------------------
    //
    // ANNULER UNE MISSION (Par le client)
    //
    # --------------------------------------------------------------------------------
    public function cancelMission() : bool
    {
        // 1. On s'assure que la mission est bien instanciée
        if ($this->ID() <= 0) {
            return false;
        }

        // 2. On vérifie que la mission est dans un statut qui autorise l'annulation
        $statuts_annulables = ['empreinte-acceptee', 'en-attente', 'mission-en-attente-emissaire'];
        
        if (!in_array($this->getStatusSlug(), $statuts_annulables)) {
            return false; 
        }

        // 3. Annulation de l'empreinte bancaire sur Stripe
        $pi_id = $this->getStripePaymentIntentID(); 
        
        if (!empty($pi_id)) {
            $gateway = new cStripeGateway();
            $stripe_canceled = $gateway->cancelPaymentIntent($pi_id);
            
            // Si Stripe refuse l'annulation (ex: erreur réseau ou statut bloqué), on stoppe
            if (!$stripe_canceled) {
                error_log("JFA ERROR : Impossible d'annuler le PaymentIntent $pi_id pour la mission " . $this->ID());
                return false;
            }
        }

        // 4. Mise à jour de la taxonomie en utilisant la méthode métier centralisée
        return $this->setStatus('mission-annulee');
    }
    # --------------------------------------------------------------------------------
    //
    // Terminer une mission
    // cad que la mission est finie (complétée)
     // ...
    // ...
    // ...
    //
    # --------------------------------------------------------------------------------   
    public function closeMission() : bool
    {
        // -------------------------------------------------------------------------
        // 1. Initialisation de la passerelle
        // -------------------------------------------------------------------------
        $gateway = new cStripeGateway();

        // -------------------------------------------------------------------------
        // 2. Tentative de capture via Stripe
        // On passe l'instance courante en utilisant $this
        // -------------------------------------------------------------------------
        $capture_success = $gateway->captureMissionPayment($this);

        if ($capture_success) 
        {
            // ---------------------------------------------------------------------
            // 3. Mise à jour des propriétés locales si le paiement est validé
            // ---------------------------------------------------------------------
            $this->update([
                'status_slug'          => 'mission-cloturee',
                'dateDeliveryDone'     => time(),
                'paymentFinalDone'     => true,
                'paymentFinalDoneDate' => time()
            ]);

            // ---------------------------------------------------------------------
            // 4. Déclenchement d'un "Hook" (Action WordPress)
            // C'est ICI que la magie opère. Au lieu d'ajouter le code des emails 
            // directement dans cette classe, on prévient simplement WordPress que 
            // la mission est close. Tu pourras créer une fonction séparée 
            // (ex: jfa_send_closing_emails) qui "écoutera" cette action.
            // ---------------------------------------------------------------------
            do_action('jfa_mission_successfully_closed', $this->ID());

            // ---------------------------------------------------------------------
            // Purge des stats
            // ---------------------------------------------------------------------
            $tmpClient = new cClient(["ID" => $this->getClientID()]);
            $tmpClient->purgeStats(); 
            unset($tmpClient);
            $emissaire_id = $this->getEmmissaireID();
            if ($emissaire_id > 0) 
            {
                $tmpEmissaire = new cClient(["ID" => $emissaire_id]);
                $tmpEmissaire->purgeStats(); 
                unset($tmpEmissaire);
            }

            return true;
        }

        // -------------------------------------------------------------------------
        // 5. Gestion de l'échec
        // Optionnel : tu pourrais mettre à jour un statut "erreur-paiement" ici
        // -------------------------------------------------------------------------
        error_log("JFA ERROR : Impossible de clôturer la mission " . $this->ID() . " suite à un échec Stripe.");
        return false;
    }

    
    


    // -------------------------------------------------------------------------------------------
    //
    // GENERATION DOCUMENTs
    //
    // -------------------------------------------------------------------------------------------    
    function generateProcuration()
    {
        global $wpdb;
        

        return ;



    } // end of function





    # --------------------------------------------------------------------------------
    // ZONE POUR LES EMAILS
    // param :
    //      both    => mail pour l'admin et le client
    //      admin   => mail pour l'admin uniquement
    //      client  => mail pour le client uniquement
    //      debug   => mail pour le dev uniquement
    # --------------------------------------------------------------------------------
    


 
    /**
     * Calcule le tarif d'une mission selon le poids et la taille (Règle métier)
     * * @param string $weight_key La clé de la tranche de poids ('light', 'medium', etc.)
     * @param string $size_key La clé de la tranche de taille ('S', 'M', 'L', 'XL')
     * @return array [ht, ttc, tva] au format string pour la BDD
     */
    public static function calculatePrice(string $weight_key, string $size_key, float $distance_km = 0.0) : array 
    {
        $base_price = 5.00; // Frais de service de base fixes
        $price_per_km = 0.80; // Tarif au kilomètre (Modifie-le selon tes besoins)
        
        // Grille de tarifs
        $weight_prices = ['light' => 0.00, 'medium' => 2.00, 'heavy' => 4.00, 'extra' => 6.00];
        $size_prices   = ['S' => 0.00, 'M' => 2.00, 'L' => 4.00, 'XL' => 6.00];

        $w_extra = isset($weight_prices[$weight_key]) ? $weight_prices[$weight_key] : 0.00;
        $s_extra = isset($size_prices[$size_key]) ? $size_prices[$size_key] : 0.00;
        $distance_price = $distance_km * $price_per_km;

        $price_ht   = $base_price + $w_extra + $s_extra + $distance_price;
        $tva_rate   = 0.20; // TVA à 20%
        $tva_amount = $price_ht * $tva_rate;
        $price_ttc  = $price_ht + $tva_amount;

        return [
            'ht'  => number_format($price_ht, 2, '.', ''),
            'ttc' => number_format($price_ttc, 2, '.', ''),
            'tva' => number_format($tva_amount, 2, '.', '')
        ];
    }



    # --------------------------------------------------------------------------------
    /**
     * Génère une référence unique et incrémentale pour la mission
     * Format : M{AA}-{COMPTEUR}-C{CLIENT}-P{POST_ID}
     */
    # --------------------------------------------------------------------------------
    public static function generateReference(int $postID, int $clientID) : string 
    {
        // -------------------------------------------------
        // 1. Récupération et incrémentation sécurisée du compteur global
        // -------------------------------------------------
        $counter = (int) get_option('jfa_mission_counter', 1);
        
        // -------------------------------------------------
        // On sauvegarde immédiatement le prochain numéro (+1)
        // -------------------------------------------------
        update_option('jfa_mission_counter', $counter + 1);

        // -------------------------------------------------
        // 2. Formatage des éléments
        // -------------------------------------------------
        $year        = date('y'); // Ex: 26
        $pad_counter = str_pad((string)$counter, 5, '0', STR_PAD_LEFT); // Ex: 00123
        $pad_client  = str_pad((string)$clientID, 5, '0', STR_PAD_LEFT); // Ex: 00042

        // -------------------------------------------------
        // 3. Construction de la chaîne finale
        // -------------------------------------------------
        $reference = sprintf('M%s-%s-C%s-P%d', $year, $pad_counter, $pad_client, $postID);

        // -------------------------------------------------
        // 4. Enregistrement de la référence (Méta + Titre du Post)
        // -------------------------------------------------
        update_post_meta($postID, '_mission_ref', $reference);
        
        // -------------------------------------------------
        // Optionnel mais très pratique : Remplacer le titre du Post dans le back-office
        // -------------------------------------------------
        wp_update_post([
            'ID'         => $postID,
            'post_title' => $reference
        ]);

        return $reference;
    }



    /**
     * Récupère toutes les missions d'un client spécifique
     */
    public static function getMissionsByClient(int $client_id, int $limit = -1) : array 
    {
        $args = [
            'post_type'      => CPT_Mission::fGetSlug(), // Ton post type de mission
            'posts_per_page' => $limit,        // -1 pour toutes, ou limite à 10 pour l'accueil
            'meta_query'     => [
                [
                    'key'     => '_clientID', // Assure-toi que c'est bien la clé méta que tu utilises
                    'value'   => $client_id,
                    'compare' => '=',
                    'type'    => 'NUMERIC' // Force la comparaison numérique
                ]
            ],
            'post_status'    => ['publish', 'draft', 'private', 'en-attente'],
            'orderby'        => 'date',
            'order'          => 'DESC'
        ];

        $query = new WP_Query($args);
        $missions = [];

        if ($query->have_posts()) 
        {
            foreach ($query->posts as $post) 
            {
                // On instancie un objet cMission pour chaque résultat
                $missions[] = new cMission(['ID' => $post->ID]);
            }
        }

        
        return $missions;
    }

 
    # --------------------------------------------------------------------------------
    /**
     * Récupère toutes les missions effectuées PAR l'émissaire
     */
    # --------------------------------------------------------------------------------
    public static function getMissionsEffectueesByEmissaire(int $client_id, int $limit = -1) : array 
    {
        $args = [
            'post_type'      => CPT_Mission::fGetSlug(), // Ton post type de mission
            'posts_per_page' => $limit,        // -1 pour toutes, ou limite à 10 pour l'accueil
            'meta_query'     => [
                [
                    'key'     => '_emissaireID', // Assure-toi que c'est bien la clé méta que tu utilises
                    'value'   => $client_id,
                    'compare' => '=',
                    'type'    => 'NUMERIC' // Force la comparaison numérique
                ]
            ],
            'post_status'    => ['publish', 'draft', 'private', 'en-attente'],
            'orderby'        => 'date',
            'order'          => 'DESC'
        ];

        $query = new WP_Query($args);
        $missions = [];

        if ($query->have_posts()) 
        {
            foreach ($query->posts as $post) 
            {
                // On instancie un objet cMission pour chaque résultat
                $missions[] = new cMission(['ID' => $post->ID]);
            }
        }

        
        return $missions;
    }
    



    public function getStatusBadge() : string 
    {
        $status = $this->getStatusSlug(); // Ex: 'en-attente', 'payee', 'livree'
        
        $config = [
            'en-attente' => ['color' => 'warning', 'label' => 'Attente paiement'],
            'payee'      => ['color' => 'info',    'label' => 'Payée'],
            'transport'  => ['color' => 'primary', 'label' => 'En cours'],
            'livree'     => ['color' => 'success', 'label' => 'Livrée'],
            'refused'    => ['color' => 'danger',  'label' => 'Refusée']
        ];
        
        // Valeur par défaut si le statut n'est pas trouvé
        $default = ['color' => 'secondary', 'label' => ucfirst($status)];
        $badge = isset($config[$status]) ? $config[$status] : $default;
        
        return sprintf(
            '<span class="badge bg-%s rounded-pill shadow-0 p-05" style="font-size: 0.75rem;">%s</span>',
            $badge['color'],
            $badge['label']
        );
    }




    // -------------------------------------------------
    //
    // TEST DE CERTAINS STATUS DE LIVRAISONS
    //
    // -------------------------------------------------
    public function isInTransport() : bool 
    {
        // Liste des statuts où le code de clôture est pertinent
        $statuses = ['transport', 'en-cours']; 
        return in_array($this->getStatusSlug(), $statuses);
    }



    // =========================================================================
    // CALCUL DE DISTANCE GEO-SPATIALE
    // =========================================================================
    /**
     * Calcule la distance en kilomètres entre un point donné (l'émissaire) 
     * et le point de retrait de la mission.
     * * @param float $user_lat Latitude de l'utilisateur
     * @param float $user_lng Longitude de l'utilisateur
     * @return float Distance en kilomètres (arrondie à 1 décimale)
     */
    public function getDistanceFrom(float $user_lat, float $user_lng) : float 
    {
        $pickup_lat = $this->getLatPickup();
        $pickup_lng = $this->getLngPickup();

        // Retourne 0 si les coordonnées sont identiques ou invalides
        if (($user_lat == $pickup_lat && $user_lng == $pickup_lng) || ($pickup_lat == 0.0 && $pickup_lng == 0.0)) {
            return 0.0;
        }

        // Formule de Haversine pour le calcul à vol d'oiseau
        $theta = $user_lng - $pickup_lng;
        $dist = sin(deg2rad($user_lat)) * sin(deg2rad($pickup_lat)) +  cos(deg2rad($user_lat)) * cos(deg2rad($pickup_lat)) * cos(deg2rad($theta));
        
        // Sécurisation de l'intervalle pour la fonction acos
        $dist = max(-1.0, min(1.0, $dist));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        
        $miles = $dist * 60 * 1.1515;
        
        return round($miles * 1.609344, 1); // Conversion en kilomètres
    }








    // =========================================================================
    // 
    // PARTIE PLATEFORME ET COUTS
    // 
    // =========================================================================
    /**
     * Calcule et enregistre la répartition des coûts entre l'émissaire et la plateforme.
     * Applique la règle métier : 5% de commission variable + 1€ de frais fixes.
     * * @return void
     */
    public function computePaymentDistribution() : void
    {
        // -------------------------------------------------
        // Récupération du prix global calculé pour le client [HT, TVA%, TTC]
        // -------------------------------------------------
        $priceCalculated = $this->getPriceCalculated();
        
        $total_ht  = (float)$priceCalculated['HT'];
        $total_ttc = (float)$priceCalculated['TTC'];
        $tva_rate  = (float)($priceCalculated['TVA%'] ?? 20.0);

        // -------------------------------------------------
        // Si aucun prix n'est encore calculé pour la mission, on stoppe
        // -------------------------------------------------
        if ($total_ttc <= 0.0) {
            return;
        }

        // -------------------------------------------------
        // --- CONFIGURATION DES RÈGLES DE LA PLATEFORME ---
        // -------------------------------------------------
        $taux_commission = 0.12; // 5%
        $fixe_ttc        = 0.50; // 1.00 € fixe TTC
        
        // -------------------------------------------------
        // Rétro-calcul du frais fixe en HT selon le taux de TVA appliqué à la mission
        // -------------------------------------------------
        $fixe_ht         = $fixe_ttc / (1 + ($tva_rate / 100));

        // -------------------------------------------------
        // --- CALCULS DES PARTS SUR LE MONTANT TTC ---
        // -------------------------------------------------
        $plateforme_variable_ttc = round($total_ttc * $taux_commission, 2);
        $plateforme_total_ttc    = $plateforme_variable_ttc + $fixe_ttc;
        // -------------------------------------------------
        // L'émissaire touche le reste du TTC payé par le client
        // -------------------------------------------------
        $emissaire_ttc           = max(0.0, $total_ttc - $plateforme_total_ttc);

        // -------------------------------------------------
        // --- CALCULS DES PARTS SUR LE MONTANT HT ---
        // -------------------------------------------------
        $plateforme_variable_ht  = round($total_ht * $taux_commission, 2);
        $plateforme_total_ht     = $plateforme_variable_ht + $fixe_ht;
        // L'émissaire au prorata du HT
        $emissaire_ht            = max(0.0, $total_ht - $plateforme_total_ht);

        // -------------------------------------------------
        // Enregistrement de la structure complète nettoyée via le setter de la classe
        // -------------------------------------------------
        $this->setPaymentDetail([
            'HT' => [
                'total'               => $total_ht,
                'emissaire'           => round($emissaire_ht, 2),
                'plateforme_variable' => $plateforme_variable_ht,
                'plateforme_fixe'     => round($fixe_ht, 2)
            ],
            'TTC' => [
                'total'               => $total_ttc,
                'emissaire'           => round($emissaire_ttc, 2),
                'plateforme_variable' => $plateforme_variable_ttc,
                'plateforme_fixe'     => $fixe_ttc
            ]
        ]);
    }

    /**
     * Retourne le montant précis que l'émissaire va toucher pour cette course.
     * * @param bool $ttc Si true retourne le TTC, si false retourne le HT.
     * @return float Le gain de l'émissaire.
     */
    public function getPriceForEmissaire(bool $ttc = true) : float
    {
        $detail = $this->getPaymentDetail();
        $key    = $ttc ? 'TTC' : 'HT';
        
        return (float)($detail[$key]['emissaire'] ?? 0.0);
    }

    





    
// -------------------------------------------------
// 
// ------------------------------------------------- 
} //end of class






