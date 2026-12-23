<?php

// ==========================================================
// =
// =
// =	CLASSE QUI VA GERER LES Profs
// =
// =
// ==========================================================
// fonctions
// ----------------
// initCompteurs()
// getAllEleves($tab_criteres = array() )
// fGetPrivatePage() 	-> le lien privé de l'élève
// fIsInContract()		-> retourne si contrat current/past/future
// getAllCreneauxDetail() -> détail de tous les créneaux de l'user (pour l'admin)
//
// mails
// fSendMailCreneauDeleted()


class Class_SMS_Centre //extends 
{

	// ================================================================
	// = 
	// = CONSTANTES
	// =
	// ================================================================
	const _SMS_TAILLE_MAX_ = 153;

	// ================================================================
	// = 
	// = PROPRIETES
	// =
	// ================================================================
	public 	$parentTokenSMS; // token de la franchise
	public 	$idCentre;
	public 	$tokenSMS;
	private $subAccountIDSmsFactor;

	private $sender;

	// ================================================================
	// = 
	// = ACCESSEURS
	// =
	// ================================================================
	public function getTokenSMS() 	{ return $this->tokenSMS; }
	public function getSender() 	{ return $this->sender; }

	public static function getSMSAuto()
	{
		return [
                    [
                        "title"     => "Message vide à remplir",
                        "message"   => ""
                    ],
                    [
                        "title" => "Tentation est grande",
                        "message"   => "%{Client.Prenom}%, aujourd'hui la tentation est grande. Gardez bien en tête mes astuces pour limiter les excès."
                    ],
                    [
                        "title" => "Joyeux Anniversaire",
                        "message"   => "Bonjour %{Client.Prenom}%, toute l'équipe du centre %{Centre.Nom}% vous souhaite un Joyeux Anniversaire! Passez une agréable journée."
                    ],
                    [
                        "title" => "Bonnes vacances",
                        "message"   => "Bonnes vacances %{Client.Prenom}%. Suivez bien le programme remis. Je vs contacte ds qq jours pr faire le point. %{Utilisateur.Prenom}% %{Centre.Nom}%"
                    ],
                    [
                        "title" => "Confirmation 1er rdv",
                        "message"   => "Confirmation de votre 1er RDV le %{Visite.Date}% à %{Visite.Heure}% avec votre diététicienne du centre %{Centre.Nom}% Ne pas répondre à ce SMS"
                    ],
                    [
                        "title" => "Confirmation Rdv entretien",
                        "message"   => "Confirmation de votre rendez-vous d'entretien le %{Visite.Date}% à %{Visite.Heure}%. Merci de prendre contact en cas d'annulation.Ne pas répondre à ce SMS"
                    ],
                    [
                        "title" => "Fêtes fin d'année",
                        "message"   => "Bonjour %{Client.Prenom}%, nous vous souhaitons d'excellentes fêtes de fin d'année! A bientôt dans votre centre %{Centre.Nom}%. Ne pas répondre à ce SMS"
                    ],
                    [
                        "title" => "Confirmation bilan entretien",
                        "message"   => "Confirmation de votre 1er bilan d'entretien avec votre diététicienne le %{Visite.Date}% à %{Visite.Heure}%. %{Centre.Nom}%, Ne pas répondre à ce SMS"
                    ],
                    [
                        "title" => "Confirmation bilan gratuit",
                        "message"   => "Confirmation de votre bilan gratuit avec votre diététicienne le %{Visite.Date}% à %{Visite.Heure}%. Votre Centre %{Centre.Nom}%. Ne pas répondre à ce SMS"
                    ],
                    [
                        "title" => "Bonnes fêtes",
                        "message"   => "Bonnes fêtes %{Client.Prenom}%! Faites vous plaisir tout en suivant les conseils du programme Fêtes ".date("Y")." L'équipe %{Centre.Nom}%"
                    ],
                    [
                        "title" => "Gardez l'objectif en vue",
                        "message"   => "%{Client.Prenom}%, Gardez votre objectif en vue, appliquez bien mes conseils. Ensemble nous allons y arriver!"
                    ],
                    [
                        "title" => "Nouveaux Horaires !",
                        "message"   => "Nouveaux Horaires ! Nous vous accueillons du lundi au samedi. Une bonne nouvelle pour de bonnes résolutions. Vos diététiciennes"
                    ],
                    [
                        "title" => "Gardez astuces en tête",
                        "message"   => "%{Client.Prenom}%, Aujourd'hui la tentation est grande. Gardez bien en tête mes astuces pour limiter les excès. %{Utilisateur.Prenom}% %{Centre.Nom}% Ne pas répondre à ce sms"
                    ],
                    [
                        "title" => "Nouveau",
                        "message"   => "Nouveau ! Venez découvrir la nouvelle gamme de produits disponibles en EXCLUSIVITE dans votre centre de %{Centre.Nom}% Ne pas repondre a ce SMS"
                    ],
                    [
                        "title" => "Plein de nouveautés",
                        "message"   => "Pleins de Nouveautés Objectif Soleil,Solution Ventre Plat,Bronisan,Reductor nuit, Prenez Rdv %{Centre.Numero}% Ne pas repondre à ce sms"
                    ]
                ];
	}
	// ================================================================
	// = 
	// = ACCESSEURS
	// =
	// ================================================================
	public function getProduitsPack() 	{ return $this->lesProduitsPack; }
	// ================================================================
	// = 
	// = METHODES
	// =
	// ================================================================
	public function __construct($args = "")
	{
		if (!isset($args["idCentre"])) 
		{
			return false;
		}

		//$this->parentTokenSMS 			= "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiIzMjQzOSIsImlhdCI6MTYwMDYyOTcwNn0.73U8TUM6tEbcZ-jtW1MJ5mXddzpf9KDjuRX9PnVxTEA"; // en dev compte test
		$this->parentTokenSMS 			= "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiIzNDMzNiIsImlhdCI6MTYwMTQwNzMxN30.3nczMcQvGw2gvFfgTzqeuDbA1io1fgH6bKEayy9KLtg"; // en prod

		$this->idCentre 				= $args["idCentre"];
		$this->tokenSMS 				= get_post_meta($this->idCentre , 'tokenSMS' , true ) ;
		$this->subAccountIDSmsFactor 	= get_post_meta($this->idCentre , 'subAccountIDSmsFactor' , true ) ;

		$this->lesProduitsPack =	[
							"pack1000" 	=> [ 	"description" 	=> "Pack 1000 sms" , 
												"credits"	 	=> 1000 	, 
												"tarifHT"	 	=> 60 		, 
												"tarifTTC"	 	=> 72 	, 
												"image" 		=> get_template_directory_uri() . '/img/sms/pack1000.png'
											],											
							"pack2500" 	=> [ 
												"description" 	=> "Pack 2500 sms" , 
												"credits"	 	=> 2500 	, 
												"tarifHT" 		=> 135 	, 
												"tarifTTC" 		=> 162 	, 
												"image" 		=> get_template_directory_uri() . '/img/sms/pack2500.png'
											],
							"pack5000" 	=> [ 
												"description" 	=> "Pack 5000 sms" , 
												"credits"	 	=> 5000 	, 
												"tarifHT" 		=> 270 	, 
												"tarifTTC" 		=> 324 	, 
												"image" 		=> get_template_directory_uri() . '/img/sms/pack5000.png'
											],
							"pack10000" 	=> [ 
												"description" 	=> "Pack 10 000 sms" , 
												"credits"	 	=> 10000 	, 
												"tarifHT" 		=> 500 	, 
												"tarifTTC" 		=> 600 	, 
												"image" 		=> get_template_directory_uri() . '/img/sms/pack10000.png'
											],
						];
		// -----------------------------------------
		// PAR DEFAUT EXPEDITEUR
		// -----------------------------------------
		$this->sender = 'LECOMPTOIRD';

		return true;
	}
	// =================================================================
	// =
	// =	AVOIR MES CREDITS
	// =
	// =	postdata => les données préparées avant
	// = 	$envoiPourDeVrai => false si on veut juste faire des simulates
	// =
	// =================================================================	
	public function getCredits()
	{
		$ch = curl_init();
		
		curl_setopt($ch, CURLOPT_URL, "https://api.smsfactor.com/credits");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		//curl_setopt($ch, CURLOPT_POST, 1);
		//curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([]));
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json', 'Authorization: Bearer ' . $this->tokenSMS));
		$response = curl_exec($ch);
		curl_close($ch);
		$tmpretour = json_decode($response);

		return $tmpretour->credits;
	}
	// =================================================================
	// =
	// =	ENVOI DU SMS VIA L'API SMSFACTOR
	// =
	// =	postdata => les données préparées avant
	// = 	$envoiPourDeVrai => false si on veut juste faire des simulates
	// =
	// =================================================================
	public function sendOneSMS($postdata = [] , $envoiPourdeVrai = true)
	{
		$ch = curl_init();
		
		if ($envoiPourdeVrai)
		{
			// envoi en vrai
			curl_setopt($ch, CURLOPT_URL, "https://api.smsfactor.com/send");
		}
		else
		{
			// envoi simulé
			curl_setopt($ch, CURLOPT_URL, "https://api.smsfactor.com/send/simulate");
		}

		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postdata));
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json', 'Authorization: Bearer ' . $this->tokenSMS));
		$response = curl_exec($ch);
		curl_close($ch);

		return json_decode($response);
	}

	// =================================================================
	// =
	// =	ENVOI DU SMS VIA L'API SMSFACTOR
	// =
	// =	postdata => les données préparées avant
	// = 	$envoiPourDeVrai => false si on veut juste faire des simulates
	// = 
	// = Attention : c'est le parentTokenSMS qui se connecte pour donner des crédut à un enfant
	// =
	// =================================================================
	public function transferCreditToSubAccount( /*$to_account = "" ,*/ $credits = "")
	{
		$postdata =  	[
							"transfer" =>
							[
        						"to_account" 	=> $this->subAccountIDSmsFactor,//$to_account,
        						"credits" 		=> $credits
        					]
						];

		$ch = curl_init();
		
		curl_setopt($ch, CURLOPT_URL, "https://api.smsfactor.com/account/transfer");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postdata));
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json', 'Authorization: Bearer ' . $this->parentTokenSMS));
		//curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json', 'Authorization: Bearer ' . $this->tokenSMS));	
		$response = curl_exec($ch);
		curl_close($ch);

		return json_decode($response);
	}


	// =================================================================
	// =
	// =	ENREGISTRER COMMANDE ENBDD POUR HHISTORIQUE DES COMMANDES
	// =	
	// =================================================================
	public function saveCommandeBDD( $args )
	{
		if ($args == "") return false;
		global $wpdb;

		$wpdb->query(
		   	$wpdb->prepare(
			   "
			   INSERT INTO ".$wpdb->prefix ."achats 
			   ( 
			   		date, 
			   		moyenPaiement, 
			   		produit , 
			   		prixHT , 
			   		prixTTC, 
			   		centre, 
			   		userID,
			   		customerID, 
			   		receipt_email  
			   	) 
			   VALUES 
			   ( 
			   		%s, 
			   		%s, 
			   		%s, 
			   		%s,  
			   		%s,  
			   		%d,  
			   		%d,  
			   		%s,  
			   		%s 
			   	)",
			   array
			   (
			         $args['date'],
			         $args['moyenPaiement'],
			         $args['produit'],
			         $args['prixHT'],
			         $args['prixTTC'],
			         $args['centre'],
			         $args['userID'],
			         $args['customerID'],
			         $args['receipt_email']
			    )
			)
		);
         // echo htmlspecialchars( $wpdb->last_query, ENT_QUOTES );
         // echo '<br>'.htmlspecialchars( $wpdb->last_error, ENT_QUOTES );

		return true;
	}

	// =================================================================
	// =
	// =	RECUPERER HISTORIQUE DES COMMANDES DU CENTRE
	// =	
	// =================================================================
	public function getHistoryCommandes()
	{
		global $wpdb;

		$tab = $wpdb->get_results(
		   	$wpdb->prepare(
			   "SELECT id, date , produit, prixHT FROM {$wpdb->prefix}achats WHERE centre = %s ORDER BY date desc ",
			   	array
			   	(
			         $this->idCentre
			    )
			)
		);
        //echo htmlspecialchars( $wpdb->last_query, ENT_QUOTES );
        //echo '<br>'.htmlspecialchars( $wpdb->last_error, ENT_QUOTES );

		return $tab;
	}

	
	// =================================================================
	// =
	// =	PROCEDER A L'ACHAT VIA STRIPE
	// =	
	// =================================================================
	public function stripeProcessAchat()
	{		
		// -----------------------------------------------
		//
		// TRAITEMENT DU PAIEMENT
		//
		// -----------------------------------------------
		if (isset($_POST['produitCommande']))
		{
			// -------------------------------------
			// ELEMENTS STRIPE
			// -------------------------------------
			 //$stripe_key_secrete = _STRIPE_TEST_SECRET_KEY;
			 //$stripe_key_public  = _STRIPE_TEST_PUBLIC_KEY;
			 $stripe_key_secrete = _STRIPE_LIVE_SECRET_KEY;
			 $stripe_key_public  = _STRIPE_LIVE_PUBLIC_KEY;
			
			include(get_template_directory()."/inc/stripe-php-7.53.0/init.php");

			$lesProduitsPack = $this->getProduitsPack();			
			// -------------------------------------
			// SEULEMENT SI LE PRODUIT EXISTE
			// -------------------------------------
			if ( isset($lesProduitsPack[$_POST['produitCommande']]) )
			{
				$leProduitCommande = $lesProduitsPack[$_POST['produitCommande']];
				// -------------------------------------
				// STRIPE
				// -------------------------------------
				\Stripe\Stripe::setApiKey($stripe_key_secrete);
				$token  = $_POST['stripeToken'];
				$email  = $_POST['stripeEmail'];
				// -------------------------------------
				// STRIPE CUSTOMER
				// -------------------------------------
				$customer = \Stripe\Customer::create(array(
				      'email' => $email,
				      'source'  => $token
				));
				// -------------------------------------
				// STRIPE CHARGE CUSTOMER
				// -------------------------------------
				$charge = \Stripe\Charge::create(array(
				      'customer' 		=> $customer->id,
				      'amount'   		=> $leProduitCommande["tarifTTC"]*100,
				      'currency' 		=> 'eur',
				      'description' 	=> $leProduitCommande["description"],
				      'receipt_email' 	=> $email  
				));
				// -------------------------------------
				// MESSAGE DE CONFIRMATION
				// -------------------------------------
				echo '<div class="alert alert-success" role="alert"><h2 class="alert-heading">Paiement enregistré !</h2><p>Le compte SMS a été crédité de '.$leProduitCommande["credits"].' crédits.</p></div>';
				// -------------------------------------
				// SAVE EN BDD DE CETTE COMMANDE
				// -------------------------------------
				$current_user           = wp_get_current_user();
				$args = [ 
							'date' 				=> date('Y-m-d H:i:s') ,
							'moyenPaiement' 	=> "stripe" ,
							'produit' 			=> $leProduitCommande["description"] ,
							'prixHT' 			=> $leProduitCommande["tarifHT"] ,
							'prixTTC' 			=> $leProduitCommande["tarifTTC"] ,
							'centre' 			=> $this->idCentre ,
							'userID'			=> $current_user->ID,
							'customerID' 		=> $customer->id ,
							'receipt_email' 	=> $email ,
						];
				$this->saveCommandeBDD($args);
				// -------------------------------------
				// ON CREDITE LE COMPTE DU CENTRE
				// -------------------------------------
				$this->transferCreditToSubAccount( $leProduitCommande["credits"] ) ;
				//print($this->subAccountIDSmsFactor);
			}
			// -------------------------------------
			// SINON ERREUR
			// -------------------------------------
			else
			{
				echo '<div class="alert alert-danger" role="alert"><h2 class="alert-heading">Une erreur s\'est produite !</h2><p>Aucune transaction n\'a été effectuée, merci de recommencer ou contacter le support.</p></div>'; 
			}
		}

		return;
	}


// END OF CLASS@	
}