<?php
/*
Template Name: Espace Client / Factures / ADD CB
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
global $monClientID ,  $moiClient;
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

// ini_set('error_reporting', E_ALL);//E_ALL );
//         define('WP_DEBUG', true);
//         define('WP_DEBUG_DISPLAY', true);
//         define( 'WP_DEBUG_LOG', true ); // Enregistrées dans un fichier
//         ini_set('display_errors','on');//'on');
//         @ini_set('log_errors', 1);

// _---------------------------------------_
// - PROTECTION
// _---------------------------------------_
if (!$menu_client|| $monClientID == "" || $monClientID <1 ) 
{
    die("Page indisponible");
}


# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');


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
// ----------------------------------------------
// création du formulaire stripe
// ----------------------------------------------
$customerId = '#';

require_once $_SERVER['DOCUMENT_ROOT'] . 'wp-content/themes/mysecure/stripe-php/init.php';
$stripe = new \Stripe\StripeClient($apiKey);
\Stripe\Stripe::setApiKey($apiKey); // Remplacez par votre clé secrète

//  $lePI =  $stripe->paymentIntents->retrieve('pi_3QNaPgHUVJCHuZLq1Uu4MZxh', []);

// jsLogs($lePI);
// echo '<pre>';print_R($lePI);echo '</pre>';
// $clientSecret = $lePI->client_secret;
// jsLogs($clientSecret);

try 
{    
    $customers = \Stripe\Customer::all( ["email" => $moiClient->getEmail()] ); 
    if (count($customers->data) > 0 && $customers->data[0]->email == $moiClient->getEmail() ) 
    {
        $customerId =  $customers->data[0]->id;
    }
} 
// ----------------------------------------------
// Si une erreur se produit (client introuvable), on ignore
// ----------------------------------------------
catch (\Stripe\Exception\ApiErrorException $e) {}

// Supposons que vous avez un moyen d'identifier votre client et son ID Stripe Customer
$setupIntent = "";
try {
    // 1. Créer un SetupIntent
    $setupIntent = \Stripe\SetupIntent::create([
        'customer' => $customerId,
        'usage' => 'off_session', // Indique que la carte sera utilisée en dehors de la session du client (pour les abonnements)
    ]);

    //echo json_encode(['clientSecret' => $setupIntent->client_secret]);

} catch (\Exception $e) {
    http_response_code(500);
    //echo json_encode(['error' => $e->getMessage()]);
}


global $post;
$titlePage = $post->post_title;


function stripeApiKeyValide($apiKey) 
{
    // ----------------------------------------------
    // Clé est elle valide ?
    // ----------------------------------------------
    try 
    {
        \Stripe\Stripe::setApiKey($apiKey);        
        $account = \Stripe\Account::retrieve();
        return true; // Clé API valide
    } 
    // ----------------------------------------------
    // Sinon la clé ne l'est pas
    // ----------------------------------------------
    catch (\Stripe\Exception\AuthenticationException $e) 
    {
        return false; // Clé API invalide
    }
}

/*
    <div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">
        <div class="container  container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'admin/menu.php' ); ?> 
                    </div>
                    <div class="col-12 col-lg-9">
*/
?>               
                        <div class="row zoneTitreClient ">
                            <div class="col-12">                              
                                <h3 class="float-center bold"><?php echo $titlePage; ?>
                                </h3>
                            </div>
                        </div>

                        <div class="row ">
                            <div class="col-md-3 col-12 "></div>
                            <div class="col-md-6 col-12 bg-white rounded p-2 ">
<?php
                                //echo "oui : ".$customerId;
                                if (isset($_GET['go']))
                                {
                                    if ($_GET['go'] == "ok")
                                    {
?>
                                        <div data-mdb-alert-init class="alert" role="alert" data-mdb-color="success">
                                            Votre carte vient d'être enregistrée
                                        </div>
<?php                                        
                                    }
                                }

?>                                
                                <h3>Enregistrer une nouvelle Carte Bancaire</h3>
                                <p>Si vous souhaitez remplacer la carte bancaire utilisée pour les règlements mensuels veuillez utiliser le formulaire ci-dessous.</p>
                                                                        
                                <form id="payment-form" class="mt-2">
                                    <div id="card-element"></div>

                                    <button id="submit-button" class="mt-2 btn btn-amber">Valider la carte</button>
                                    <div id="card-errors" role="alert" style="color: red;"></div>
                                    <div id="success-message"   style="color: green; display: none;">Carte ajoutée avec succès ! </div>
                                </form>                                    
                            </div>
                        </div>
                    </div> 
                </div>
            </div>            
        </div>       


<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe("<?php echo $laPublicKey; ?>");

const clientSecret =  "<?php echo $setupIntent->client_secret; ?>";
const appearance = { /* appearance */ };
const options = { layout: 'accordion', /* options */ };
//const elements = stripe.elements({ clientSecret, appearance });
// const paymentElement = elements.create('payment', options);
// paymentElement.mount('#payment-element');



const elements = stripe.elements();
const cardElement = elements.create('card');
cardElement.mount('#card-element');

const form = document.getElementById('payment-form');
const cardErrors = document.getElementById('card-errors');
const submitButton = document.getElementById('submit-button');
const successMessage = document.getElementById('success-message');

console.log(clientSecret);
//console.log(arr);

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    submitButton.disabled = true; // Désactiver le bouton pour éviter les doubles soumissions

    // ------------------------------------------------------------
    // 1. Récupérer le client_secret de votre backend
    // ------------------------------------------------------------
    // const response = await fetch('<?php echo get_home_url()."/wp-content/plugins/6tem9pcn/ajax/clients/create-setup-intent.php"; ?>', { // Remplacez par l'URL de votre API
    //     method: 'POST',
    //     headers: {
    //         'Content-Type': 'application/json',
    //     },
    //     // Envoyez ici toute information nécessaire pour identifier le client sur votre backend
    //     // Par exemple: body: JSON.stringify({ userId: 'votre_id_utilisateur' })
    //     body: JSON.stringify({ userId: "<?php echo $customerId; ?>" })
    // });

    // const { clientSecret, error: backendError } = await response.json();

    // if (backendError) {
    //     cardErrors.textContent = backendError;
    //     submitButton.disabled = false;
    //     return;
    // }
//     const setupIntent = await stripe.setupIntents.retrieve(
//   clientSecret
// );

    // Retourner le client_secret au frontend.
    // C'est la seule information que le frontend a besoin pour finaliser le processus.
    //clientSecret=  setupIntent->client_secret;

    // ------------------------------------------------------------
    // 2. Confirmer le SetupIntent avec la carte fournie
    // ------------------------------------------------------------
    const { setupIntent, error: stripeError } = await stripe.confirmCardSetup(
        clientSecret,
        {
            payment_method: {
                card: cardElement,
                // Si vous collectez d'autres informations (nom, email), vous pouvez les ajouter ici:
                // billing_details: {
                //     name: 'Nom du client',
                //     email: 'client@example.com',
                // },
            },
        }
    );

    if (stripeError) 
    {
        cardErrors.textContent = stripeError.message;
        submitButton.disabled = false;
    } 
    else 
    {
        // La carte a été ajoutée avec succès !
        // Maintenant, envoyez setupIntent.payment_method.id à votre backend
        // pour l'attacher au client et mettre à jour l'abonnement.
        // console.log('SetupIntent successful:', setupIntent);
        // console.log('SetupIntent successful:', setupIntent.payment_method);

        // ------------------------------------------------------------
        // 3. Envoyer le PaymentMethod ID à votre backend
        // ------------------------------------------------------------
        const updateResponse = await fetch( '<?php echo get_home_url()."/wp-content/plugins/6tem9pcn/ajax/clients/addCB.php"; ?>', { 
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                paymentMethodId: setupIntent.payment_method,
                // Ajoutez l'ID du client ou d'autres infos si nécessaire
                customerId: "<?php echo $customerId; ?>" // L'ID du client Stripe
            }),
        });

        const { success, error: updateError } = await updateResponse.json();

        if (updateError) 
        {
            cardErrors.textContent = updateError;
            submitButton.disabled = false;
        } 
        else 
        {
            if (success) 
            {
                successMessage.style.display = 'block';
                cardErrors.textContent = ''; // Effacer les erreurs précédentes
                // Rediriger le client ou afficher un message de succès
                setTimeout(() => {
                    window.location.href = '<?php echo get_home_url(); ?>/client-ajouter-une-carte/?go=ok'; // Exemple de redirection
                }, 1000);
            } 
            else 
            {
                cardErrors.textContent = "Une erreur inattendue est survenue lors de la mise à jour de l'abonnement.";
                submitButton.disabled = false;
            }
        }
    }
});

// Gérer les erreurs en temps réel sur le champ de carte
cardElement.addEventListener('change', (event) => {
    if (event.error) {
        cardErrors.textContent = event.error.message;
    } else {
        cardErrors.textContent = '';
    }
});




</script>


                            
    <?php get_footer(); ?>
</div>

