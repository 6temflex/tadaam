<?php
// =======================================================
// =
// =
// = AJAX pour CREER un nouveau client
// =
// =
// =======================================================
header('Content-Type: application/json');

require_once('../../../../../wp-load.php');
$current_user           = wp_get_current_user();

global $current_user;
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

$tabRetour 				= array();
$tabRetour['success'] 	= true;
$tabRetour['lepost'] 	= $_POST;
//$tabRetour['retourCreationWPUser'] = "inconnu";

// ------------------------------------------------
// VALEURS OBLIGATOIRES
// ------------------------------------------------
$clientID		= isset($_POST['leClientID']) ? $_POST['leClientID'] : "";
$rID		= isset($_POST['formRemoveBoxToClient-rID']) ? $_POST['formRemoveBoxToClient-rID'] : "";
$date			= date("Y-m-d H:i:s");
$idUser			= isset($_POST['idUser']) ? $_POST['idUser'] : "";


$tabRetour['clientID'] 			= $clientID;
$tabRetour['rID'] 			= $rID;
$tabRetour['date'] 				= $date;
$tabRetour['idUser'] 			= $idUser;
$tabRetour['current_userID']  	= $current_user->ID;
$tabRetour['boxID'] = $_POST['formRemoveBoxToClient-BoxID'];
$tabRetour['redirectTo'] = $_POST['redirectTo'];

$goToTraitement = ($clientID != '') && ($idUser != '')  ;
if ( !$goToTraitement )
{
	$tabRetour['success'] = false;
	$tabRetour['reason'] = 'ERR01 => goToTraitement';
}
else
{
	if ($idUser != $current_user->ID) $goToTraitement = false;
	if ( !$goToTraitement )
	{
		$tabRetour['success'] = false;
		$tabRetour['reason'] = 'ERR02 => goToTraitement';
	}
}

// ------------------------------------------------
// GO ?
// ------------------------------------------------
if ( $goToTraitement )
{
    require_once $_SERVER['DOCUMENT_ROOT'] . 'wp-content/themes/mysecure/stripe-php/init.php';
    global $parametresCentre;

    $apiKey            = $parametresCentre['stripeSecretKey'];
    $stripe            = new \Stripe\StripeClient($apiKey);
	$leClient          = new cClient(['ID' => $clientID] , $idUser	);
	$laReservation     = new cReservation(["ID" => $rID]);

	//$laReservation->resilier();
    $tabRetour['getStripeSubscriptionID'] = $laReservation->getStripeSubscriptionID();

    // ----------------------------------------------
    // Pour résilier on utilise les webhooks de stripe
    // Donc on lance via stripe la dé-subscription
    // ----------------------------------------------
    if ($laReservation->getStripeSubscriptionID() != "")
    {
        try 
        {
            $tmpSubscription = $stripe->subscriptions->retrieve($laReservation->getStripeSubscriptionID());

            if (isset($tmpSubscription) && $tmpSubscription->id != "")
            {
                $stripe->subscriptions->cancel($tmpSubscription->id, []);
            }
        	// ----------------------------------------------
    		// cas de phase de test pour dissocier immédiatement
        	// ----------------------------------------------
    		if ($_POST['formRemoveBoxToClient-provisoire'] == "oui")
    		{
    			$leClient->removeFromABox($_POST['formRemoveBoxToClient-BoxID']);
                $tabRetour['formRemoveBoxToClient-provisoire'] = $_POST['formRemoveBoxToClient-provisoire'];
    		}

    		$tabRetour['success'] = true;
    		$tabRetour['message'] = '<div class="alert alert-success mt-1 p-2">'.__('Le client vient d\être retiré au box',"6tem9pcn").'</div>';
        } 
        // ----------------------------------------------
        // Si une erreur se produit 
        // ----------------------------------------------
        catch (\Stripe\Exception\ApiErrorException $e) 
        {
        	wp_mail( 		"dev@6tem9.com" 
        				, 	"ERREUR Résiliation - subscription inconnue"
        				, 	"Subscription stripe : ".$tmpSubscription->id
        					. "Reservation ID : "   .$rID
        					. "Client : ID "		.$leClient->ID()
        					. "BOX : ID "			.$_POST['formRemoveBoxToClient-BoxID']
        			);
        	$tabRetour['success'] = false;
        }
    }

        
      	

}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>