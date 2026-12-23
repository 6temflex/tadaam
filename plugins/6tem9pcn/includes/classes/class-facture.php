<?php
// ==========================================================
// =
// =	CLASSE PASSERELLE POUR LA GESTION 
// = 	DES FACTURES
// =
// ==========================================================
// =
// =
// =
// =
// =
// ==========================================================


class cFacture
{
    // -------------------------------------------------
    // Attributs de la classe
    // -------------------------------------------------
    protected $ID;
    protected $custom;

    // Métadonnées
    protected $_numFactureComptable;
    protected $_typeFacture;
    protected $_missionID;
    protected $_clientID;
    protected $_emissaireID;
    protected $_ht;
    protected $_tva;
    protected $_ttc;
    protected $_tauxTVA;
    protected $_statut;
    protected $_stripePaymentIntentID;
    protected $_stripeInvoiceID;
    protected $_lienPDF;
    protected $_dateFacture;

    
    // -------------------------------------------------
    // Constructeur
    // -------------------------------------------------
    public function __construct($args = []) 
    {
        $this->ID = 0;

        if (isset($args['ID']) && $args['ID'] > 0) {
            $this->ID = (int) $args['ID'];
            $this->getDatas();
        }
    }

    // -------------------------------------------------
    // Initialisation des données
    // -------------------------------------------------
    public function getDatas()
    {
        $this->custom = get_post_custom($this->ID);
        
        // Récupération de la date de publication du CPT
        $post = get_post($this->ID);
        $this->_dateFacture = $post ? $post->post_date : '';

        // Assignation des métadonnées aux attributs (avec valeurs par défaut)
        $this->_numFactureComptable    = (!empty($this->custom["_num_facture_comptable"][0])) ? $this->custom["_num_facture_comptable"][0] : "";
        $this->_typeFacture            = (!empty($this->custom["_type_facture"][0])) ? $this->custom["_type_facture"][0] : "course";
        $this->_missionID              = (!empty($this->custom["_mission_id"][0])) ? (int)$this->custom["_mission_id"][0] : 0;
        $this->_clientID               = (!empty($this->custom["_client_id"][0])) ? (int)$this->custom["_client_id"][0] : 0;
        $this->_emissaireID            = (!empty($this->custom["_emissaire_id"][0])) ? (int)$this->custom["_emissaire_id"][0] : 0;
        
        $this->_ht                     = (!empty($this->custom["_montant_ht"][0])) ? (float)$this->custom["_montant_ht"][0] : 0.0;
        $this->_tva                    = (!empty($this->custom["_montant_tva"][0])) ? (float)$this->custom["_montant_tva"][0] : 0.0;
        $this->_ttc                    = (!empty($this->custom["_montant_ttc"][0])) ? (float)$this->custom["_montant_ttc"][0] : 0.0;
        $this->_tauxTVA                = (!empty($this->custom["_taux_tva"][0])) ? (float)$this->custom["_taux_tva"][0] : 0.0;
        
        $this->_statut                 = (!empty($this->custom["_statut"][0])) ? $this->custom["_statut"][0] : "attente";
        $this->_stripePaymentIntentID  = (!empty($this->custom["_stripe_payment_intent_id"][0])) ? $this->custom["_stripe_payment_intent_id"][0] : "";
        $this->_stripeInvoiceID        = (!empty($this->custom["_stripe_invoice_id"][0])) ? $this->custom["_stripe_invoice_id"][0] : "";
        $this->_lienPDF                = (!empty($this->custom["_lien_pdf"][0])) ? $this->custom["_lien_pdf"][0] : "";
    }

    // -------------------------------------------------
    // Helpers (Méthodes utilitaires génériques)
    // -------------------------------------------------
	    protected function getMetaValue(string $key, $default = '') 
	    {
	        if ($this->ID() <= 0) {
	            return $default;
	        }

	        $value = get_post_meta($this->ID(), $key, true);
	        return ($value !== '' && $value !== null) ? $value : $default;
	    }

	    protected function updateMeta(string $meta_key, $value) : bool 
	    {
	        if ($this->ID() <= 0) return false;

	        $updated = update_post_meta($this->ID(), $meta_key, $value);
	        
	        // Rafraîchir l'attribut local si la mise à jour a réussi
	        if ($updated) {
	            $this->getDatas();
	        }
	        
	        return $updated;
	    }

    // -------------------------------------------------------------------------------------------
    //
    // CREATION D'UNE FACTURE EN BASE DE DONNÉES (CPT)
    //
    // -------------------------------------------------------------------------------------------
    public static function createFacture($args)
    {
        $missionID = isset($args['mission_id']) ? (int)$args['mission_id'] : 0;
        $type      = isset($args['type']) ? sanitize_text_field($args['type']) : 'commission';
        $statut    = isset($args['statut']) ? sanitize_text_field($args['statut']) : 'payee';
        $dateFact  = isset($args['dateFacture']) ? $args['dateFacture'] : current_time('mysql');

        if ($missionID === 0) return 0;

        $thisMonth = date("m");
        $prefix = ($type === 'commission') ? 'JFA-COM' : 'EMI-FAC';
        
        $option_name = "numFactureComptable_" . $type;
        $option_month_name = "numFactureComptableLastMonth_" . $type;
        
        $numFactureComptableActuel = (int) get_option($option_name, 1);
        $numFactureComptableLastMonth = get_option($option_month_name, 0);

        if ((int)$thisMonth !== (int)$numFactureComptableLastMonth) {
            $numFactureComptableActuel = 1;
        }

        $numFactureComptable = sprintf("%s-%s-%s-%04d", $prefix, date("y"), date("m"), $numFactureComptableActuel);

        $post_data = [
            'post_title'   => 'Facture ' . $numFactureComptable,
            'post_type'    => CPT_Facture::fGetSlug(),
            'post_status'  => 'publish',
            'post_date'    => $dateFact,
            'post_author'  => get_current_user_id()
        ];
        
        $newFactureID = wp_insert_post($post_data);

        if (is_wp_error($newFactureID) || $newFactureID === 0) {
            return 0;
        }

    	// -------------------------------------------------------------------------------------------
        // Utilisation des fonctions natives WordPress pour le premier jet
    	// -------------------------------------------------------------------------------------------
        update_post_meta($newFactureID, '_num_facture_comptable', $numFactureComptable);
        update_post_meta($newFactureID, '_type_facture', $type);
        update_post_meta($newFactureID, '_mission_id', $missionID);
        update_post_meta($newFactureID, '_client_id', $args['client_id'] ?? 0);
        update_post_meta($newFactureID, '_emissaire_id', $args['emissaire_id'] ?? 0);
        update_post_meta($newFactureID, '_montant_ht', $args['ht'] ?? 0);
        update_post_meta($newFactureID, '_montant_tva', $args['tva'] ?? 0);
        update_post_meta($newFactureID, '_montant_ttc', $args['ttc'] ?? 0);
        update_post_meta($newFactureID, '_taux_tva', $args['taux_tva'] ?? 0);
        update_post_meta($newFactureID, '_statut', $statut);
        
        if (isset($args['stripePaymentIntentID'])) {
            update_post_meta($newFactureID, '_stripe_payment_intent_id', $args['stripePaymentIntentID']);
        }
        if (isset($args['stripeInvoiceID'])) {
            update_post_meta($newFactureID, '_stripe_invoice_id', $args['stripeInvoiceID']);
        }

        update_option($option_name, $numFactureComptableActuel + 1);
        update_option($option_month_name, $thisMonth);

        return $newFactureID;
    }

    // -------------------------------------------------------------------------------------------
    // 
    // GETTERS (Récupération via attributs locaux)
    // 
    // -------------------------------------------------------------------------------------------
    public function ID()                        { return $this->ID; }
    public function getNumFactureComptable()    { return $this->_numFactureComptable; }
    public function getTypeFacture()            { return $this->_typeFacture; }
    public function getMissionID()              { return $this->_missionID; }
    public function getClientID()               { return $this->_clientID; }
    public function getEmissaireID()            { return $this->_emissaireID; }
    
    public function getHT()                     { return $this->_ht; }
    public function getTVAMontant()             { return $this->_tva; }
    public function getTTC()                    { return $this->_ttc; }
    public function getTauxTVA()                { return $this->_tauxTVA; }
    
    public function getStripePaymentIntentID()  { return $this->_stripePaymentIntentID; }
    public function getStripeInvoiceID()        { return $this->_stripeInvoiceID; }
    public function getLink()                   { return $this->_lienPDF; } // Alias pour correspondre à ton ancien code
    public function getStatut()                 { return $this->_statut; }

    public function getDateFacture($format = "d/m/Y") 
    {
        if (empty($this->_dateFacture)) return "";
        $tmp = DateTime::createFromFormat('Y-m-d H:i:s', $this->_dateFacture);
        return $tmp ? $tmp->format($format) : "";
    }

    // -------------------------------------------------------------------------------------------
    // 
    // SETTERS (Utilisant la méthode updateMeta)
    // 
    // -------------------------------------------------------------------------------------------
	    public function setStripePaymentIntentID($p) 
	    {
	        $this->updateMeta('_stripe_payment_intent_id', $p);
	    }

	    public function setStripeInvoiceID($p) 
	    {
	        $this->updateMeta('_stripe_invoice_id', $p);
	    }

    // -------------------------------------------------------------------------------------------
    // 
    // METHODES STRIPE (Adaptées)
    // 
    // -------------------------------------------------------------------------------------------

	    public function getCardDetails()
	    {
	        if ($this->getStripePaymentIntentID() == "") return "";

	        // 1. On utilise ta Gateway centralisée
	        $gateway = new cStripeGateway();
	        $stripe = $gateway->getClient();

	        if (!$stripe) return "";

	        try {
	            $pi = $stripe->paymentIntents->retrieve($this->getStripePaymentIntentID(), []);
	            
	            if (!empty($pi->invoice)) {
	                $inv = $stripe->invoices->retrieve($pi->invoice, []);
	                
	                if (!empty($inv->charge)) {
	                    $charge = $stripe->charges->retrieve($inv->charge, []);
	                    
	                    if ($charge->payment_method_details->type == "card") {
	                        $card = $charge->payment_method_details->card;
	                        return '<i class="fa-brands mr-05 fa-xl fa-cc-' . $card->brand . '"></i>'
	                             . '****-' . $card->last4 . ' '
	                             . '<i class="ml-1 fa-duotone fa-thin fa-calendar"></i> '
	                             . $card->exp_month . "/" . $card->exp_year;
	                    } else {
	                        return $charge->payment_method_details->type;
	                    }
	                }
	            }
	        } catch (\Stripe\Exception\ApiErrorException $e) {
	            error_log("JFA ERROR Stripe getCardDetails : " . $e->getMessage());
	        } 

	        return "";
	    }

	    public function getCardExpirationDate()
	    {
	        if ($this->getStripePaymentIntentID() == "") return "";

	        // 1. On utilise ta Gateway centralisée
	        $gateway = new cStripeGateway();
	        $stripe = $gateway->getClient();

	        if (!$stripe) return "";

	        try {
	            $pi = $stripe->paymentIntents->retrieve($this->getStripePaymentIntentID(), []);
	            
	            if (!empty($pi->invoice)) {
	                $inv = $stripe->invoices->retrieve($pi->invoice, []);
	                
	                if (!empty($inv->charge)) {
	                    $charge = $stripe->charges->retrieve($inv->charge, []);
	                    
	                    if ($charge->payment_method_details->type == "card") {
	                        return [ 
	                            "month" => $charge->payment_method_details->card->exp_month,
	                            "year"  => $charge->payment_method_details->card->exp_year
	                        ];
	                    }
	                }
	            }
	        } catch (\Stripe\Exception\ApiErrorException $e) {
	            error_log("JFA ERROR Stripe getCardExpirationDate : " . $e->getMessage());
	        } 

	        return "";
	    }

    // -------------------------------------------------------------------------------------------
    // VERIFICATION DOUBLONS FACTURE STRIPE
    // Refait avec WP_Query pour chercher dans le CPT jfa_facture
    // -------------------------------------------------------------------------------------------
	    public static function checkInvoiceAlreadyPaid($p = "")
	    {
	        if ($p == "") return false;

	        $args = [
	            'post_type'  => CPT_Facture::fGetSlug(),
	            'meta_query' => [
	                [
	                    'key'     => '_stripe_invoice_id',
	                    'value'   => $p,
	                    'compare' => '='
	                ]
	            ],
	            'fields'         => 'ids',
	            'posts_per_page' => 1
	        ];

	        $query = new WP_Query($args);
	        return $query->have_posts();
	    }

	/**
	 * Retourne le badge HTML correspondant au statut de la facture.
	 * 
	 * @param string $pClass Classes CSS additionnelles.
	 * @return string
	 */
	public function getStatusBadge($pClass = "") 
	{
	    $statut = $this->getStatut();
	    
	    switch ($statut) {
	        case 'payee':
	            return '<span class="badge rounded-pill bg-success ' . esc_attr($pClass) . '">
	                        <i class="fas fa-check-circle me-1"></i> Payée
	                    </span>';
	        
	        case 'en-attente':
	            return '<span class="badge rounded-pill bg-warning text-dark ' . esc_attr($pClass) . '">
	                        <i class="fas fa-clock me-1"></i> En attente
	                    </span>';
	        
	        case 'remboursee':
	            return '<span class="badge rounded-pill bg-info text-white ' . esc_attr($pClass) . '">
	                        <i class="fas fa-undo me-1"></i> Remboursée
	                    </span>';
	        
	        case 'annulee':
	            return '<span class="badge rounded-pill bg-danger ' . esc_attr($pClass) . '">
	                        <i class="fas fa-times-circle me-1"></i> Annulée
	                    </span>';
	        
	        case 'avoir':
	            return '<span class="badge rounded-pill bg-secondary text-white ' . esc_attr($pClass) . '">
	                        <i class="fas fa-file-invoice me-1"></i> Avoir
	                    </span>';
	        
	        default:
	            return '<span class="badge rounded-pill bg-light text-muted border ' . esc_attr($pClass) . '">
	                        <i class="fas fa-question-circle me-1"></i> ' . esc_html(ucfirst($statut)) . '
	                    </span>';
	    }
	}

    // -------------------------------------------------------------------------------------------
    // GENERATION DU PDF (Gardée identique à ma proposition précédente)
    // ...
    // public function createPDF($storeLinkInBDD = true) { ... }
    // ...
    // -------------------------------------------------------------------------------------------
    // -------------------------------------------------------------------------------------------
    // GENERATION DU PDF
    // -------------------------------------------------------------------------------------------
    public function createPDF($storeLinkInBDD = true)
    {
        if ($this->ID() == 0) {
            error_log("JFA ERROR : Tentative de génération de PDF sans ID de facture.");
            return 'erreur';
        }

        setlocale(LC_TIME, "fr_FR");
        date_default_timezone_set('Europe/Paris');

        // Instanciation des objets liés
        $mission   = new cMission(['ID' => $this->getMissionID()]);
        $client    = new cClient(['ID' => $this->getClientID()]);
        $emissaire = new cClient(['wpUserID' => $this->getEmissaireID()]);

        $typeFacture = $this->getTypeFacture();
        $dateJour    = $this->getDateFacture('d/m/Y');

        // ---------------------------------------------------------
        // NOUVEAU MODÈLE DE FACTURATION : LE CLIENT PAIE TOUT
        // ---------------------------------------------------------
        // L'acheteur est TOUJOURS le client dans ce modèle
        $acheteur_nom = $client->getPrenomNom();
        $acheteur_adr = $client->getCP() . " " . $client->getVille() . "\n" . $client->getEmail();

        if ($typeFacture === 'commission') {
            // JFA facture sa commission au Client
            $vendeur_nom = "J'AI FAILLIT ATTENDRE";
            $vendeur_adr = "123 Rue de la Logistique\n75000 Paris\ncontact@jaifailliattendre.com\nSIRET : XXXXXXX";
            
            $designation = "Frais de service et de mise en relation JFA - Mission #" . $mission->getMissionRef();
        } else {
            // L'Émissaire facture sa course au Client
            $vendeur_nom = $emissaire->getPrenomNom();
            $vendeur_adr = $emissaire->getCP() . " " . $emissaire->getVille() . "\n" . $emissaire->getEmail();
            // Note : L'émissaire devrait renseigner son SIRET dans son profil à terme
            
            $designation = "Prestation de livraison colis - Mission #" . $mission->getMissionRef();
        }

        // =========================================================
        // INITIALISATION TCPDF 
        // =========================================================
        if (!class_exists('PDF6TEM9BC')) {
            $pdf_lib_path = $_SERVER['DOCUMENT_ROOT'] . '/wp-content/plugins/6tem9pcn/includes/libs/class-pdf6tem9bc.php';
            if (file_exists($pdf_lib_path)) {
                require_once $pdf_lib_path;
            } else {
                error_log("JFA ERROR : Fichier PDF6TEM9BC introuvable.");
                return 'erreur';
            }
        }
        $pdf = new PDF6TEM9BC(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor("JFA");
        $pdf->SetTitle("Facture " . $this->getNumFactureComptable());
        $pdf->SetMargins(15, 20, 15);
        $pdf->SetAutoPageBreak(TRUE, 20);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        $largeurPage = 180; 
        $largeurDemiPage = $largeurPage / 2;

        // ---------------------------------------------------------
        // EN TÊTE : Logo et Adresses
        // ---------------------------------------------------------
        $logo = ABSPATH . 'wp-content/themes/jfa-theme/img/logo-jfa.png'; 
        if (file_exists($logo)) {
            $pdf->Image($logo, 15, 15, 40);
        }
        $pdf->Ln(25);

        // Vendeur (Gauche)
        $htmlVendeur = '<span style="font-size:14px; font-weight:bold">' . nl2br(esc_html($vendeur_nom)) . '</span><br>'
                     . '<span style="font-size:11px;">' . nl2br(esc_html($vendeur_adr)) . '</span>';
        
        // Acheteur (Droite - Encadré)
        $htmlAcheteur = '<div style="border:1px solid #ccc; padding:10px; background-color:#f9f9f9;">'
                      . '<span style="font-size:10px; color:#666;">Facturé à :</span><br>'
                      . '<span style="font-size:14px; font-weight:bold">' . nl2br(esc_html($acheteur_nom)) . '</span><br>'
                      . '<span style="font-size:11px;">' . nl2br(esc_html($acheteur_adr)) . '</span></div>';

        $pdf->writeHTMLCell($largeurDemiPage, 0, 15, $pdf->getY(), $htmlVendeur, 0, 0, 0, true, 'L');
        $pdf->writeHTMLCell($largeurDemiPage, 0, 15 + $largeurDemiPage, $pdf->getY(), $htmlAcheteur, 0, 1, 0, true, 'L');
        $pdf->Ln(15);

        // ---------------------------------------------------------
        // BLOC INFO FACTURE
        // ---------------------------------------------------------
        $htmlInfo = '<b>Facture N° : </b>' . $this->getNumFactureComptable() . '<br>'
                  . '<b>Date : </b>' . $dateJour . '<br>'
                  . '<b>Mission Réf : </b>' . $mission->getMissionRef();
        $pdf->writeHTMLCell($largeurPage, 0, 15, $pdf->getY(), $htmlInfo, 0, 1, 0, true, 'L');
        $pdf->Ln(10);

        // ---------------------------------------------------------
        // TABLEAU DES LIGNES
        // ---------------------------------------------------------
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(230, 230, 230);
        $pdf->writeHTMLCell(100, 7, 15, $pdf->getY(), "Désignation", 1, 0, 1, true, 'L');
        $pdf->writeHTMLCell(20, 7, 115, $pdf->getY(), "Qte", 1, 0, 1, true, 'C');
        $pdf->writeHTMLCell(30, 7, 135, $pdf->getY(), "PU HT", 1, 0, 1, true, 'C');
        $pdf->writeHTMLCell(30, 7, 165, $pdf->getY(), "Total TTC", 1, 1, 1, true, 'C');

        $pdf->SetFont('helvetica', '', 10);
        $pdf->writeHTMLCell(100, 10, 15, $pdf->getY(), $designation, 1, 0, 0, true, 'L');
        $pdf->writeHTMLCell(20, 10, 115, $pdf->getY(), "1", 1, 0, 0, true, 'C');
        $pdf->writeHTMLCell(30, 10, 135, $pdf->getY(), number_format($this->getHT(), 2, ',', ' ') . " €", 1, 0, 0, true, 'C');
        $pdf->writeHTMLCell(30, 10, 165, $pdf->getY(), number_format($this->getTTC(), 2, ',', ' ') . " €", 1, 1, 0, true, 'C');

        $pdf->Ln(5);

        // ---------------------------------------------------------
        // TOTAUX (Alignés à droite)
        // ---------------------------------------------------------
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->writeHTMLCell(30, 7, 135, $pdf->getY(), "Total HT", 1, 0, 0, true, 'R');
        $pdf->writeHTMLCell(30, 7, 165, $pdf->getY(), number_format($this->getHT(), 2, ',', ' ') . " €", 1, 1, 0, true, 'C');
        
        $pdf->writeHTMLCell(30, 7, 135, $pdf->getY(), "TVA (" . $this->getTauxTVA() . "%)", 1, 0, 0, true, 'R');
        $pdf->writeHTMLCell(30, 7, 165, $pdf->getY(), number_format($this->getTVAMontant(), 2, ',', ' ') . " €", 1, 1, 0, true, 'C');
        
        $pdf->writeHTMLCell(30, 7, 135, $pdf->getY(), "Total TTC", 1, 0, 1, true, 'R');
        $pdf->writeHTMLCell(30, 7, 165, $pdf->getY(), number_format($this->getTTC(), 2, ',', ' ') . " €", 1, 1, 1, true, 'C');

        // ---------------------------------------------------------
        // SAUVEGARDE ET SÉCURISATION DU DOSSIER
        // ---------------------------------------------------------
        $upload_dir = wp_upload_dir();
        $invoice_dir = $upload_dir['basedir'] . '/jfa_invoices';

        if (!file_exists($invoice_dir)) {
            wp_mkdir_p($invoice_dir);
            file_put_contents($invoice_dir . '/index.php', '<?php // Silence is golden.');
            file_put_contents($invoice_dir . '/.htaccess', 'Require all denied');
        }

        $nomFichier = $this->getNumFactureComptable() . ".pdf";
        $nomDocument = $invoice_dir . '/' . $nomFichier;

        $pdf->Output($nomDocument, 'F');

        if ($storeLinkInBDD && $this->ID() > 0) {
            update_post_meta($this->ID(), '_chemin_pdf', $nomDocument);
        }

        return $nomDocument;
    }


    /**
     * Génère une URL de téléchargement sécurisée pour cette facture
     */
    public function getSecureDownloadLink() 
    {
        if ($this->ID() <= 0) return "#";
        
        // On utilise wp_nonce_url pour empêcher les attaques CSRF
        $url = admin_url('admin-post.php?action=jfa_download_invoice&facture_id=' . $this->ID());
        return wp_nonce_url($url, 'download_invoice_' . $this->ID());
    }




} // end of class





	// Inclusion sécurisée de la librairie TCPDF
	if ( !class_exists('TCPDF') ) {
	    require_once(WP_PLUGIN_DIR . '/6tem9pcn/exports/tcpdf/tcpdf.php');
	    require_once(WP_PLUGIN_DIR . '/6tem9pcn/exports/tcpdf/config/tcpdf_config.php');
	}

	# ==================================================================================================
	# Header et Footer personnalisés (AVEC DONNÉES DE TEST JFA)
	# ==================================================================================================    
	class PDF6TEM9BC extends TCPDF 
	{
	    public function Header() 
	    {
	        // Gardé vide pour l'instant. 
	        // Si tu veux un logo sur chaque page un jour, c'est ici.
	    }

	    public function Footer() 
	    {
	        $this->SetY(-25); // Remonte à 25mm du bas de la page
	        
	        // Ligne de séparation au-dessus du footer
	        $this->Line(PDF_MARGIN_LEFT, $this->getY(), 210-PDF_MARGIN_RIGHT, $this->getY());

	        $this->setCellHeightRatio(1);
	        $this->SetFont('helvetica', '', 9);

	        // ---------------------------------------------------------
	        // VARIABLES DE TEST TEMPORAIRES
	        // À remplacer plus tard par des options du Customizer WP
	        // ---------------------------------------------------------
	        $test_rue   = "123 Avenue de la Logistique";
	        $test_cp    = "75000";
	        $test_ville = "Paris";
	        $test_email = "contact@jaifailliattendre.com";
	        $test_tva   = "FR 12 345678900";
	        $test_siret = "123 456 789 00012";
	        $test_naf   = "6201Z";
	        $test_rcs   = "Paris B 123 456 789";

	        // ---------------------------------------------------------
	        // CONSTRUCTION DU BLOC HTML
	        // ---------------------------------------------------------
	        $htmlFooter = '<span style="font-size:11px; color:#555;">'
	                    . $test_rue . ', ' . $test_cp . ' ' . $test_ville
	                    . '</span> - <span style="font-size:11px; color:#555;">'
	                    . $test_email
	                    . '</span><br><span style="font-size:10px; color:#777;">'
	                    . "N° TVA Intracommunautaire : " . $test_tva
	                    . '</span> - <span style="font-size:10px; color:#777;">'
	                    . "N° SIRET : " . $test_siret
	                    . '</span><br><span style="font-size:10px; color:#777;">'
	                    . "Code NAF : " . $test_naf
	                    . '</span> - <span style="font-size:10px; color:#777;">'
	                    . "RCS : " . $test_rcs
	                    . '</span>';
	        
	        // Injection du HTML centré en bas de page
	        $this->writeHTMLCell(0, 15, PDF_MARGIN_LEFT, $this->getY()+2, $htmlFooter, 0, 0, 0, true, 'C');        
	    }
	}



?>

