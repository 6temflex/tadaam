<?php
# ==================================================================================================
# =
# =
# =
# =    CLASSE QUI VA GERER L'ENVOI DE TOUS LES EMAILS
# =
# =
# =
// -------------------------------
// Depuis la réservation
// -------------------------------
// RE-C01 : votre compte est bien créé
// RE-C02 : Vos documents viennent d'être chargés dans votre espace personnel
// RE-C03 : Pour le client, réservation validée, en attente de confirmation du paiement
// RE-C03 : Pour le client, instructions d'arrivée
// RE-G03 : Pour le gérant, Nouvelle réservation validée, en attente de confirmation du paiement => Faire un whatsapp
// Depuis l'espace gérant

// EG-C01 : contact gérant vers client
// EG-C02 : confirmation par gérant de la résiliation (avec photos) 
// EG-G03 : rappel au gérant d'une résiliation à date d'aujourd'hui
// -------------------------------
// Depuis l'espace client
// -------------------------------
// EC-G01 : contact client vers gérant
// EC-G02 : informe gérant d'une résiliation demandée
// EC-C02 : informe client que sa résiliation va être traitée
// EC-C03 : J-3 rappel de vider le box+photo (ou tout de suite si résiliation avant j-3)
// -------------------------------
// Dans le process automatique webhook
// -------------------------------
// WH-C01 : paiement ok, confirmation et envoi facture (dans l'espace client)
// WH-G01 : mail pour avertir d'un paiement ok
// WH-C02 : paiement ko, envoi mail au client pour l'informer
// WH-GP2 : paiement ko, informer gérant
// WH-C03 : relance pour paiement ko
// WH-C04 : dernière relance pour paiement ko
// WH-C05 : paiement ko final, résiliation automatique, envoi mail au client
// WH-G05 : paiement ko final, résiliation automatique, envoi mail au gérant
// WH-C06 : résiliation confirmée par Stripe, informer client
// WH-G06 : résiliation confirmée par Stripe, informer gérant
// -------------------------------
// Mails automatiques
// -------------------------------
// videz votre box pensez à la photo
// relance si documents non chargés par le client
// relance avant expiration de carte (++ info dans l'espace client)
# =
# =
# =
# =
# ==================================================================================================      
class cEmails 
{
    public $doDebug;
    public $_echo;

    public $_from_name;
    public $_from_email;
    public $_to;
    public $_object;
    public $_headers;
    public $_linkContent;

    // datas
    public $_email_gerant;
    public $_email_client;
    public $_email_debug;


    // choix du mail dans les pré-concus
    public $_which;


    // Données potentiellement utiles
    public $_nomClient;

    // tous les arguments
    public $_args;


    // -------------------------------------------------------------------------------------------
    //
    // liste de tous les emails
    // ---  0 => TEST (vers gérant)
    //
    // -------------------------------------------------------------------------------------------

    // -------------------------------------------------------------------------------------------
    //
    // constructeur
    //
    // -------------------------------------------------------------------------------------------
    function __construct($args = "" ) 
    {
        $this->doDebug = false;
        $this->_echo = "";
        if (isset($args["debug_echo"])) $this->_echo = $args["debug_echo"];
        
        // --------------------------------------
        // Init des données de l'email
        // --------------------------------------
        $this->_from_email = get_bloginfo( 'admin_email' ); 
        if (isset($args["from_email"])) $this->_from_email = $args["from_email"];

        $this->_from_name = get_bloginfo( 'name' ); 
        if (isset($args["from_name"])) $this->_from_name = $args["from_name"];

        $this->_mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode($this->_from_name, ENT_QUOTES), 'UTF-8', 'Q') . ' <' . $this->_from_email . '>';

        //echo '<pre>';print_r($args);echo '</pre>';
        $this->_email_gerant = get_bloginfo( 'admin_email' );//$args["from_email"];
        
        $this->_email_client  = "dev@6tem9.com";
        if (isset($args["email_client"])) 
        {
            $this->_email_client = $args["email_client"];
        }
        $this->_email_debug  = "dev@6tem9.com";


        $this->_linkContent = "";


        // Données potentiellement utiles
        $this->_nomClient = "";
        if (isset($args["nom_client"])) $this->_nomClient = $args["nom_client"];


        $this->_args = $args;


        return;
    }


    // -------------------------------------------------------------------------------------------
    //
    // pour les filters
    //
    // -------------------------------------------------------------------------------------------
   public function filter_mail_from_name( $from_name ) 
    {
        // the $from_name comes from WordPress, this is the default $from_name
        // you must modify the $from_name from within this function before returning it
        return $this->_from_name;
    }

    public function filter_mail_from( $from_email ) 
    {
        // the $from_email comes from WordPress, this is the default $from_name
        // you must modify the $from_email from within this function before returning it
        return $this->_from_email;
    }

    // -------------------------------------------------------------------------------------------
    //
    // objet/destinataire du mail
    //
    // -------------------------------------------------------------------------------------------
    public function selectMailToSend($p = "")
    {
        $this->_which = $p;

        switch ($this->_which)
        {
            // -------------------------------------------------------
            // 
            // inconnu
            // -------------------------------------------------------
            case "" :
                $this->_object  = "Autre Mail de test";
                $this->_to      = ["perdigau@free.fr"];//$this->_email_client;
                $this->_linkContent  = get_template_directory() . '/emails/gerant/'.'email-test.php';
                break;
            // -------------------------------------------------------
            //
            // depuis la réservation
            //
            // -------------------------------------------------------
                // -------------------------------------------------------
                // RE-C01 : votre compte est bien créé (vers client)
                // -------------------------------------------------------
                case "RE-C01" :
                    $this->_object  = "[MySecureBox] Votre compte personnel";
                    $this->_to      = [$this->_email_client];
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // RE-C02 : Vos documents viennent d'être chargés dans votre espace personnel
                // -------------------------------------------------------
                case "RE-C02" :
                    $this->_object  = "[MySecureBox] Vos documents sont enregistrés";
                    $this->_to      = [$this->_email_client];//;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // RE-C03 : Pour le client, réservation validée, en attente de confirmation du paiement
                // -------------------------------------------------------
                case "RE-C03" :
                    $this->_object  = "[MySecureBox] Votre réservation est en cours de traitement";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // RE-C04 : Pour le client, réservation validée, en attente de confirmation du paiement
                // -------------------------------------------------------
                case "RE-C04" :
                    $this->_object  = "[MySecureBox] Votre réservation est validée, voici vos instructions d'arrivée";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // RE-G03 : Pour le gérant, Nouvelle réservation validée, en attente de confirmation du paiement => Faire un whatsapp
                // -------------------------------------------------------
                case "RE-G03" :
                    $this->_object  = "[MySecureBox] Nouvelle réservation en cours de traitement";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;
            // -------------------------------------------------------
            //
            // depuis l'espace client
            //
            // -------------------------------------------------------
                // -------------------------------------------------------
                // EC-G01 : contact client vers gérant
                // -------------------------------------------------------
                case "EC-G01" :
                    $this->_object  = "[MySecureBox] Un client a une question";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // EC-G02 : informe gérant d'une résiliation demandée
                // -------------------------------------------------------
                case "EC-G02" :
                    $this->_object  = "[MySecureBox] Une résiliation vient d'être demandée";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // EC-C02 : informe client que sa résiliation va être traitée
                // -------------------------------------------------------
                case "EC-C02" :
                    $this->_object  = "[MySecureBox] Votre demande de résiliation";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                //  EC-C03 : J-3 rappel de vider le box+photo (ou tout de suite si résiliation avant j-3)
                // -------------------------------------------------------
                case "EC-C03" :
                    $this->_object  = "[MySecureBox] Rappel, videz votre box et envoyez une photo preuve";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
            
            // -------------------------------------------------------
            //
            // depuis l'espace gérant
            //
            // -------------------------------------------------------
                // -------------------------------------------------------
                // EG-C01 : contact gérant vers client
                // -------------------------------------------------------
                case "EG-C01" :
                    $this->_object  = "[MySecureBox] Vous avez un message dans votre espace personnel";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // EG-C02 : confirmation par gérant de la résiliation (avec photos) 
                // -------------------------------------------------------
                case "EG-C02" :
                    $this->_object  = "[MySecureBox] Votre demande de résilisation";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // EG-G03 : rappel au gérant d'une résiliation à date d'aujourd'hui
                // -------------------------------------------------------
                case "EG-G03" :
                    $this->_object  = "[MySecureBox] Un box se libère aujourd'hui";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;

            // -------------------------------------------------------
            //
            // Dans le process automatique webhook
            //
            // -------------------------------------------------------
                // -------------------------------------------------------
                // WH-C01 : paiement ok, confirmation et envoi facture (dans l'espace client)
                // -------------------------------------------------------
                case "WH-C01" :
                    $this->_object  = "[MySecureBox] Votre réservation est bien confirmée";
                    $this->_to      = [$this->_email_client];
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-WH-C01-reservation-paiement-first-ok.php';
                    break;
                // -------------------------------------------------------
                // WH-G01 : mail pour avertir d'un paiement ok
                // -------------------------------------------------------
                case "WH-G01" :
                    $this->_object  = "[MySecureBox] Nouvelle réservation - paiement confirmé";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-C02 : paiement ko, envoi mail au client pour l'informer
                // -------------------------------------------------------
                case "WH-C02" :
                    $this->_object  = "[MySecureBox] Le règlement de votre Box a échoué";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-G02 : paiement ko, informer gérant
                // -------------------------------------------------------
                case "WH-G02" :
                    $this->_object  = "[MySecureBox] s";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-C03 : relance pour paiement ko
                // -------------------------------------------------------
                case "WH-C03" :
                    $this->_object  = "";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-C04 : dernière relance pour paiement ko
                // -------------------------------------------------------
                case "WH-C04" :
                    $this->_object  = "";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-C05 : paiement ko final, résiliation automatique, envoi mail au client
                // -------------------------------------------------------
                case "WH-C05" :
                    $this->_object  = "";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-G05 : paiement ko final, résiliation automatique, envoi mail au gérant
                // -------------------------------------------------------
                case "WH-G05" :
                    $this->_object  = "";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-C06 : résiliation confirmée par Stripe, informer client
                // -------------------------------------------------------
                case "WH-C06" :
                    $this->_object  = "";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-G06 : résiliation confirmée par Stripe, informer gérant 
                // -------------------------------------------------------
                case "WH-G06" :
                    $this->_object  = "";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;

                // -------------------------------------------------------
                // WH-G07: résiliation impossible il manque la photo, informer le gérant
                // -------------------------------------------------------
                case "WH-G07" :
                    $this->_object  = "[MySecureBox] Impossible de valider une résiliation, il manque la photo justificative";
                    $this->_to      = [$this->_email_gerant];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // WH-C07: résiliation impossible il manque la photo, informer le client
                // -------------------------------------------------------
                case "WH-C07" :
                    $this->_object  = "[MySecureBox] Votre résiliation n'est pas possible, il manque la photo justificative de libération du Box";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
              


            // -------------------------------------------------------
            //
            // depuis AUTO (crons par exemple)
            //
            // -------------------------------------------------------
                    
                // -------------------------------------------------------
                // AU-C01 : carte arrive bientôt à expiration , informer client 
                // -------------------------------------------------------
                case "AU-C01" :
                    $this->_object  = "[MySecureBox] Votre moyen de paiement arrive à expiration";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
                // -------------------------------------------------------
                // AU-C02 : carte arrive bientôt à expiration , informer client 
                // -------------------------------------------------------
                case "AU-C02" :
                    $this->_object  = "[MySecureBox] Un document est manquant dans votre profil";
                    $this->_to      = [$this->_email_client];//$this->_email_client;
                    $this->_linkContent  = get_template_directory() . '/emails/client/email-'.$this->_which.'.php';
                    break;
             
            // -------------------------------------------------------
            // inconnu
            // -------------------------------------------------------
                default :
                    $this->_object = "ERREUR - Mail inconnu";
                    $this->_to      = [$this->_email_gerant];
                    $this->_linkContent  = get_template_directory() . '/emails/gerant/email-test.php';
                    break;
        }
    }


    // -------------------------------------------------------------------------------------------
    //
    // envoi du mail
    //
    // -------------------------------------------------------------------------------------------
    public function sendMail($p = "")
    {
        if ($p == "") return;

        global $parametresCentre;
        // --------------------------------------
        // on n'envoie pas le mail si le paramétrage général (du gérant)
        // et demandé comme non envoyé
        // --------------------------------------
        if ( $parametresCentre['mail-'.$p] != "on" ) return;

        $this->selectMailToSend($p);
        // --------------------------------------
        // --------------------------------------
        // Config des filters pour bien envoyer les bonnes données d'expéditeur
        // --------------------------------------
        add_filter( 'wp_mail_from_name' , array($this, 'filter_mail_from_name'));
        add_filter( 'wp_mail_from'      , array($this, 'filter_mail_from'));
        add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail

        //$destinataire   = array( $this->_to , $this->_email_debug );
        
        ob_start();
        include get_template_directory() . '/emails/header.php';
        include $this->_linkContent; 
        include get_template_directory() . '/emails/footer.php';
        $messageDuMail = ob_get_contents();
        ob_end_clean();

        if ($this->_echo) 
        {
            echo $this->_object;
            //echo '<br>'.$this->_linkContent;
            echo $messageDuMail;
        }

        @wp_mail( $this->_to, $this->_object, $messageDuMail, $this->mailHeaders );
        if ($this->doDebug) @wp_mail( $this->_email_debug, $this->_object, $messageDuMail, $this->mailHeaders );

        remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail



    }





}// end of class cEmails
?>