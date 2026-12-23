<?php
// =======================================================
// =
// =
// = Retour stripe
// =
// =
// =======================================================
header('Content-Type: application/json');
require_once('../../../../../wp-load.php');
session_start();
global $current_user;
global $moiClient;
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

$tabRetour 					= array();
// $tabRetour['_POST'] 		= $_POST;
// $tabRetour['success'] 		= true;

global $parametresCentre;
if ( $parametresCentre['stripeModeProduction'] == "on" )
{
    $apiKey         = $parametresCentre['stripeSecretKey'];
    $laPublicKey    = $parametresCentre['stripePublicKey'];
    $webhook_secret = $parametresCentre['stripeSecretWebhook'];
}
else
{
    $apiKey         = $parametresCentre['stripeSecretKeyTest'];
    $laPublicKey    = $parametresCentre['stripePublicKeyTest'];
    $webhook_secret = $parametresCentre['stripeSecretWebhookTest'];    
}
require_once $_SERVER['DOCUMENT_ROOT'] . 'wp-content/themes/mysecure/stripe-php/init.php';
//$stripe = new \Stripe\StripeClient($apiKey);
\Stripe\Stripe::setApiKey($apiKey); // Remplacez par votre clé secrète


$input 				= json_decode(file_get_contents('php://input'), true);
$paymentMethodId 	= $input['paymentMethodId'] ?? null;
$customerId 		= $input['customerId'] ?? null; // Assurez-vous de valider et sécuriser cette entrée !

if (!$paymentMethodId || !$customerId) 
{
    http_response_code(400);
    echo json_encode(['error' => 'Données manquantes. methode = '.$paymentMethodId . ' // customerId= '.$customerId]);
    exit;
}

try {
    // 1. Attacher le PaymentMethod au Customer
    $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentMethodId);
    $paymentMethod->attach(['customer' => $customerId]);

    // 2. Mettre à jour le Customer pour qu'il utilise cette PaymentMethod par défaut
    // C'est important pour les futurs paiements récurrents de l'abonnement
    \Stripe\Customer::update(
        $customerId,
        ['invoice_settings' => ['default_payment_method' => $paymentMethod->id]]
    );

    // 3. (Optionnel mais recommandé) Mettre à jour les abonnements existants
    // Si le client a déjà des abonnements, assurez-vous qu'ils utilisent la nouvelle méthode par défaut
    $subscriptions = \Stripe\Subscription::all([
        'customer' => $customerId,
        'status' => 'active', // Ou 'all' si vous voulez couvrir d'autres statuts
    ]);

    foreach ($subscriptions->data as $subscription) {
        if ($subscription->default_payment_method !== $paymentMethod->id) {
            \Stripe\Subscription::update(
                $subscription->id,
                ['default_payment_method' => $paymentMethod->id]
            );
        }
    }

    echo json_encode(['success' => true]);

} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}


/*


$stripe_payment_method		= $_POST['payment_method'];
$paymentIntentID 			= $_POST['paymentIntentID'];
// ------------------------------------------------
// VALEURS OBLIGATOIRES
// ------------------------------------------------
//$leCurrentID			= isset($_POST['idUser']) ? $_POST['idUser'] : "";
$rID			= isset($_POST['rID']) ? $_POST['rID'] : "";
$dateCreation	= date("Y-m-d h:i:s");

//$goToTraitement = ($leCurrentID != '')  ;
$goToTraitement = ($rID != '')  ;
// ------------------------------------------------
// SI PAS DE POST (ce qui ne devrait pas arriver, on vient depuis le post)
// ------------------------------------------------
if ( !$goToTraitement )
{
	$tabRetour['success'] = false;
	$tabRetour['reason'] = 'ERR01 => goToTraitement : rID';
}
else
{
	// la réservation
	$laReservation = new cReservation(["ID"=>$rID]);
	
	//if ($laReservation->getClientID() != $current_user->ID) $goToTraitement = false;
	if ( !$goToTraitement )
	{
		$tabRetour['success'] = false;
		$tabRetour['reason'] = 'ERR02 => goToTraitement : current_user '.$current_user->ID . ' moicliID '.$laReservation->getClientID();
	}

	// ------------------------------------------------
	// SINON TRAITEMENT
	// ------------------------------------------------
	else
	{
		// ------------------------------------------------
		// SI ON N'EST PAS DANS SUCCEEDED (NORMALEMENT C EST IMPOSSIBLE)
		// ------------------------------------------------
		if ($_POST['stripeStatus'] != "succeeded")
		{
		}
		// ------------------------------------------------
		// SINON ONTRAITE 
		// ------------------------------------------------

		// ------------------------------------------------
		// METTRE LA RESERVATION EN PAYEE (non, c'est dans le WH)
		// ------------------------------------------------
		// ------------------------------------------------
		// SUPPRIMER LA SESSION rID
		// ------------------------------------------------
		$_SESSION['reservationID'] = "";		
		// ------------------------------------------------
		// ASSOCIER BOX AU CLIENT
		// ------------------------------------------------
		$leBox 		= new cBox(['ID' => $laReservation->getBoxID()]	);
        $leClient       = new cClient(['ID' => $laReservation->getClientID()]   );
		// ------------------------------------------------
		// METTRE DANS LA RESERVATION LE PAIEMENT INTENT 
		// dans un tableau de paiement intent ?
		// ------------------------------------------------
		$laReservation->setStripeArchivePaymentIntentID($paymentIntentID);
		// ------------------------------------------------
		// ASSOCIER RESERVATION AU CLIENT et AU BOX (non, c'est dans le WH)
		// ------------------------------------------------
		// ------------------------------------------------
		// METTRE LA DATE D'OCCUPATION
		// ET LIBERATION INCONNUE
		// ------------------------------------------------
		$leBox->setDateOccupation( $laReservation->getDateReservation("Y-m-d") );//date("Y-m-d"));
		$leBox->setDateLiberation("");
		//wp_mail("dev@6tem9.com","setDateOccupation",$leBox->getDateOccupation());
		
		// ------------------------------------------------
		// ENVOYER MAIL DE CONFIRMATION AU CLIENT ?
		// ------------------------------------------------
		if (isset($leClient))
		{
			$argsEmail =    [
			                      "from_email"      => get_bloginfo( 'admin_email' )
			                    , "from_name"       => get_bloginfo( 'name' )
			                    , "email_client"    => $leClient->getEmail()
			                    , "nom_client"      => $leClient->getPrenomNom()
			                    , "debug_echo"      => false
			                    , "boxName"         => $leBox->getName()
			                    , "leBox"           => $leBox
			                    , "laReservation"   => $laReservation
			                ];
			$leMail = new cEmails($argsEmail);                  

			$leMail->sendMail("RE-C03");
			$leClient->addInfoHistorique(
						'Le client vient de valider une nouvelle réservation (#'.$laReservation->ID().'), paiement en attente de retour de la part de Stripe'
                        // type
                        ,  "réservation"
                        // source
                        ,  "client"
					);
		}

		// ------------------------------------------------
		// ENVOYER MAIL DE CONFIRMATION A L'ADMIN ?
		// ------------------------------------------------
		$leMail->sendMail("RE-G03");

		// $tabRetour['tabFiche'] 	= $tabFiche;
		//$tabRetour['args'] = $args;

	}

}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        
*/
?>