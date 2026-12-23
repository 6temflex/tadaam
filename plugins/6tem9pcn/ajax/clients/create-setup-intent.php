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
$tabRetour['_POST'] 		= $_POST;
$tabRetour['success'] 		= true;
$tabRetour['redirectTo'] 	= $_POST['redirectTo'];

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


$input = json_decode(file_get_contents('php://input'), true);
$customerId = $input['userId'] ?? null;


//$customerId = 'cus_XXXXXXXXXXXXXX';

// --- Création du SetupIntent ---
try {
    // Le SetupIntent est créé avec l'ID du client et l'usage 'off_session'.
    // 'off_session' indique que la méthode de paiement sera utilisée pour des transactions
    // futures sans la présence du client (parfait pour les abonnements).
    $setupIntent = \Stripe\SetupIntent::create([
        'customer' => $customerId,
        'usage' => 'off_session',
    ]);

    // Retourner le client_secret au frontend.
    // C'est la seule information que le frontend a besoin pour finaliser le processus.
    echo json_encode([
        'clientSecret' => $setupIntent->client_secret,
        'customerId' => $customerId // Optionnel : Utile si vous avez créé un nouveau client ici
    ]);

} catch (\Stripe\Exception\ApiErrorException $e) {
    // Gérer les erreurs de l'API Stripe
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Exception $e) {
    // Gérer d'autres types d'erreurs
    http_response_code(500);
    echo json_encode(['error' => 'Une erreur interne est survenue : ' . $e->getMessage()]);
}

?>