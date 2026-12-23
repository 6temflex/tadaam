<?php
/*
Template Name: Espace Client / Factures / Nouvelle CB
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
global $monClientID ,  $moiClient;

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
require_once $_SERVER['DOCUMENT_ROOT'] . 'wp-content/themes/mysecure/stripe-php/init.php';
$stripe = new \Stripe\StripeClient($apiKey);
 $lePI =  $stripe->paymentIntents->retrieve('pi_3QNaPgHUVJCHuZLq1Uu4MZxh', []);

jsLogs($lePI);
echo '<pre>';print_R($lePI);echo '</pre>';
$clientSecret = $lePI->client_secret;
jsLogs($clientSecret);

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
                            <div class="col-md-6 col-12 bg-white rounded p-2 ">
                            	<h3>Nouvelle tentative de règlement de votre abonnement</h3>
                            	<p>Votre précédente facture était en erreur de règlement, merci de renseigner vos nouvelle données de Carte Bancaire</p>
								<!-- Display a payment form -->
							    <form id="payment-form">
							      <div id="payment-element">
							        <!--Stripe.js injects the Payment Element-->
							      </div>
							      <button id="submit" class="mt-1 float-end btn btn-amber">
							        <div class="spinner hidden" id="spinner"></div>
							        <span id="button-text">Régler avec ces informations</span>
							      </button>
							      <div id="payment-message" class="hidden"></div>
							    </form>
								                                            



                        	</div>
                        </div>
  
                    </div> 
                </div>

            </div>
            
        </div>       
<?php
?>

<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe("<?php echo $laPublicKey; ?>");

const clientSecret = "<?php echo $clientSecret; ?>";
const appearance = { /* appearance */ };
const options = { layout: 'accordion', /* options */ };
const elements = stripe.elements({ clientSecret, appearance });
const paymentElement = elements.create('payment', options);
paymentElement.mount('#payment-element');


	const form = document.getElementById('payment-form');
	form.addEventListener('submit', async (event) => {
	  event.preventDefault();

	  const { error, paymentMethod } = await stripe.createPaymentMethod({
	    type: 'card',
	    card: cardElement
	  });

	  if (error) {
	    // Afficher un message d'erreur
	  } else {
	    // Envoyer le token du mode de paiement au serveur
	    fetch('/create-customer', {
	      method: 'POST',
	      headers: {
	        'Content-Type': 'application/json'
	      },
	      body: JSON.stringify({ token: paymentMethod.id })
	    })
	    .then(response => {
	      // Rediriger ou afficher un message de succès
	    })
	    .catch(error => {
	      // Gérer les erreurs
	    });
	  }
	});

</script>


                            
    <?php get_footer(); ?>
</div>


<?php

/*

// changer la carte du client 
\Stripe\Stripe::setApiKey('votre_cle_api_stripe');

// Supposons que vous ayez déjà récupéré l'ID de la souscription et de l'utilisateur depuis votre base de données
$subscriptionId = 'sub_1234567890abcdef';
$customerId = 'cus_1234567890abcdef';

// Données de la nouvelle carte provenant du formulaire
$token = $_POST['stripeToken']; // Le token Stripe obtenu lors de la saisie des informations de carte

try {
    // Récupérer le client
    $customer = \Stripe\Customer::retrieve($customerId);

    // Mettre à jour le mode de paiement par défaut du client
    $customer->default_source = $token;
    $customer->save();

    // Mettre à jour la souscription avec le nouveau mode de paiement
    $subscription = \Stripe\Subscription::retrieve($subscriptionId);
    $subscription->default_payment_method = $token;
    $subscription->save();

    // Rediriger l'utilisateur vers une page de confirmation
    header('Location: confirmation.php');
} catch (\Stripe\Exception\CardException $e) {
    // Gérer les erreurs de carte (par exemple, carte refusée)
    echo 'Erreur de carte : ' . $e->getMessage();
} catch (\Stripe\Exception\RateLimitException $e) {
    // Trop de requêtes
} catch (\Stripe\Exception\InvalidRequestException $e) {
    // Invalid parameters
} catch (\Stripe\Exception\AuthenticationException $e) {
    // Invalid credentials
} catch (\Stripe\Exception\ApiConnectionException $e) {
    // Network issues
} catch (\Stripe\Exception\ApiErrorException $e) {
    // Other API error
} catch (Exception $e) {
    // Something else went wrong
}



Absolument ! Voici un exemple détaillé d'un formulaire de paiement Stripe à intégrer dans votre application PHP, en utilisant la bibliothèque Stripe.js pour gérer la saisie des informations de carte :

1. Intégrez la bibliothèque Stripe.js:

Dans votre fichier HTML, incluez la bibliothèque Stripe.js avant la fermeture de la balise </body> :

HTML

<script src="https://js.stripe.com/v3/"></script>
2. Créez un formulaire HTML:

HTML

<form id="payment-form">
  <div id="card-element"></div>
  <button id="submit">
    Mettre à jour la carte
  </button>
</form>
id="payment-form": Cet attribut permettra d'identifier le formulaire dans votre code JavaScript.
id="card-element": Cet élément sera remplacé par le composant Stripe Elements pour la saisie de la carte.
3. Initialisez Stripe.js et créez un élément de carte:

Dans votre fichier JavaScript, initialisez Stripe.js avec votre clé publishable et créez un élément de carte :

JavaScript


votre_cle_publishable_stripe: Remplacez par votre clé publishable Stripe.
cardElement.mount('#card-element'): Cette ligne associe l'élément de carte à l'élément HTML avec l'ID card-element.
4. Gérer la soumission du formulaire:

JavaScript

<script>
  const form = document.getElementById('payment-form');
  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const { error, paymentMethod } = await stripe.createPaymentMethod({
      type: 'card',
      card: cardElement
    });

    if (error) {
      // Afficher un message d'erreur à l'utilisateur
      console.error(error);
    } else {
      // Envoyer le token du mode de paiement au serveur
      const token = paymentMethod.id;
      fetch('/update_card', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ token })
      })
      .then(response => {
        // Rediriger l'utilisateur vers une page de confirmation ou afficher un message de succès
      })
      .catch(error => {
        // Gérer les erreurs
      });
    }
  });
</script>
stripe.createPaymentMethod: Cette méthode crée un mode de paiement à partir des informations de la carte.
fetch: Cette requête envoie le token du mode de paiement à votre serveur PHP.
5. Traiter le token sur le serveur PHP:

Le fichier update_card.php contient le code PHP que je vous ai fourni précédemment, qui utilise le token reçu pour mettre à jour la souscription.

Points clés:

Sécurité: Stripe.js gère la saisie des informations de carte de manière sécurisée, en évitant d'exposer les données sensibles sur votre serveur.
Personnalisation: Vous pouvez personnaliser l'apparence du formulaire en modifiant les styles CSS.
Flexibilité: Stripe Elements offre de nombreuses options de configuration pour personnaliser l'expérience utilisateur.
Conseils supplémentaires:

Messages d'erreur clairs: Fournissez des messages d'erreur clairs et concis à l'utilisateur en cas de problème.
Chargement conditionnel: Chargez la bibliothèque Stripe.js uniquement sur les pages où le formulaire de paiement est nécessaire pour améliorer les performances.
Tests: Testez soigneusement votre intégration pour vous assurer qu'elle fonctionne correctement dans différents navigateurs.
En suivant ces étapes et en adaptant le code à votre application, vous pourrez facilement intégrer un formulaire de paiement Stripe pour permettre à vos utilisateurs de mettre à jour leurs informations de carte.





----

// Remplacez par vos clés API et secret webhook
\Stripe\Stripe::setApiKey('votre_cle_api_stripe');
\Stripe\Webhook::setSecret('votre_cle_webhook_secret');

// Récupération du payload et de la signature
$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
$event = null;

try {
    $event = \Stripe\Webhook::constructEvent(
        $payload, $sig_header, 'votre_cle_webhook_secret'
    );
} catch(\UnexpectedValueException $e) {
    // Invalid payload
    http_response_code(400);
    exit();
} catch(\Stripe\Exception\SignatureVerificationException $e) {
    // Invalid signature
    http_response_code(400);
    exit();
}

// Traitement de l'événement
switch ($event->type) {
    case 'payment_method.attached':
        $payment_method = $event->data->object;
        $customer = $payment_method->customer;

        // Récupérer l'ID de la souscription (à remplacer par votre logique)
        $subscription_id = 'sub_votre_souscription';

        try {
            // Attacher le nouveau mode de paiement à la souscription
            $subscription = \Stripe\Subscription::update(
                $subscription_id,
                ['default_payment_method' => $payment_method->id]
            );

            echo 'Nouveau mode de paiement attaché à la souscription avec succès.';
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Gérer les erreurs Stripe
            echo 'Erreur lors de la mise à jour de la souscription : ' . $e->getMessage();
        }
        break;
    default:
        echo 'Événement inconnu reçu : ' . $event->type;
}



-----
RECAP
----

Absolument ! Je vais vous guider étape par étape pour mettre en place un système complet de gestion des paiements Stripe, en incluant un formulaire pour ajouter une nouvelle carte, l'association de cette carte à un client et à une souscription, et la gestion des webhooks pour automatiser le processus.

1. Intégration du formulaire de paiement Stripe:

Côté client (HTML/JavaScript):

HTML


JavaScript

const stripe = Stripe('votre_cle_publishable_stripe');
const elements = stripe.elements();
const cardElement = elements.create('card');
cardElement.mount('#card-element');

const form = document.getElementById('payment-form');
form.addEventListener('submit', async (event) => {
  event.preventDefault();

  const { error, paymentMethod } = await stripe.createPaymentMethod({
    type: 'card',
    card: cardElement
  });

  if (error) {
    // Afficher un message d'erreur
  } else {
    // Envoyer le token du mode de paiement au serveur
    fetch('/create-customer', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ token: paymentMethod.id })
    })
    .then(response => {
      // Rediriger ou afficher un message de succès
    })
    .catch(error => {
      // Gérer les erreurs
    });
  }
});
Côté serveur (PHP):

PHP

// create-customer.php
require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('votre_cle_api_stripe');

$data = json_decode(file_get_contents('php://input'), true);
$token = $data['token'];

try {
 $customer = \Stripe\Customer::search(['email' => $customerEmail], ['limit' => 1]);

  if (count($customer->data) > 0) {
    // Client existant, mettre à jour le mode de paiement
    $customer = $customer->data[0];
    $customer = \Stripe\Customer::update(
      $customer->id,
      ['default_payment_method' => $token]
    );
  } else {
    // Nouveau client, créer un profil
	}
  // Enregistrer l'ID du client dans votre base de données
  // ...

  echo json_encode(['customerId' => $customer->id]);
} catch (\Stripe\Exception\ApiErrorException $e) {
  // Gérer les erreurs Stripe
}
2. Configuration des webhooks:

Dans votre tableau de bord Stripe:

Créez un endpoint webhook avec l'URL de votre serveur (par exemple, https://votresite.com/webhook).
Sélectionnez l'événement payment_method.attached.
Côté serveur (PHP):

PHP

// webhook.php
require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('votre_cle_api_stripe');
\Stripe\Webhook::setSecret('votre_cle_webhook_secret');

// ... (même code que précédemment pour vérifier la signature et traiter l'événement)

switch ($event->type) {
    case 'payment_method.attached':
        $payment_method = $event->data->object;
        $customer_email = 'client@exemple.com'; // Remplacez par l'email du client

        try {
            // Rechercher le client par son email
            $customer = \Stripe\Customer::search(['email' => $customer_email], ['limit' => 1]);
            $customer = $customer->data[0];

            // Mettre à jour le client avec le nouveau mode de paiement par défaut
            $customer = \Stripe\Customer::update(
                $customer->id,
                ['default_payment_method' => $payment_method->id]
            );

            echo 'Nouveau mode de paiement associé au client avec succès.';
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Gérer les erreurs Stripe
            echo 'Erreur lors de la mise à jour du client : ' . $e->getMessage();
        }
        break;
}
Explications:

Formulaire: Le formulaire capture les informations de la carte et envoie le token à votre serveur.
Création du client: Le serveur crée un nouveau client Stripe avec le mode de paiement par défaut.
Webhooks: Le webhook écoute l'événement payment_method.attached et met à jour la souscription existante avec le nouveau mode de paiement.
Points clés:

Sécurité: Protégez vos clés API et votre clé secrète webhook.
Gestion des erreurs: Implémentez une gestion robuste des erreurs pour les requêtes Stripe et les opérations de base de données.
Personnalisation: Adaptez le code à votre structure de base de données et à votre logique métier.
Tests: Testez soigneusement votre intégration pour vous assurer qu'elle fonctionne correctement.
Ce code vous donne une base solide pour mettre en place un système de paiement avec Stripe. N'hésitez pas à me poser d'autres questions si vous avez besoin de plus de précisions.

Note: Pour une meilleure expérience utilisateur, vous pouvez ajouter des fonctionnalités supplémentaires comme :

Enregistrement des cartes: Permettre aux utilisateurs d'enregistrer plusieurs cartes.
Gestion des abonnements: Permettre aux utilisateurs de gérer leurs abonnements.
Notifications: Envoyer des notifications par email ou par d'autres moyens pour confirmer les mises à jour
*/
?>