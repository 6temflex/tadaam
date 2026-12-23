<?php
/*********************************************
 * 
 * Relance J-3 avant résiliation effective
 * le client doit vider son box (s'il ne l'a pas fait)
 *
 *
 *********************************************/
//require_once('../../../../wp-load.php');
require_once('/var/www/html/mysecurebox/public_html/wp-load.php');



global $wpdb;
global $current_user;
define('WP_USE_THEMES', false);
define('DOING_CRON', true);
setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
date_default_timezone_set('Europe/Paris');

$laReservation  = new cReservation( ["ID" => 1165 ]);
$leBox          = new cBox(['ID' => $laReservation->getBoxID() ] );
$leClient       = new cClient(['ID' => $laReservation->getClientID() ]   );
$pi         = "pi_3SyAobGML7w1BSmt0oIftpNJ";
$invoiceID  = "in_1T9CoAGML7w1BSmtam4UglQ1";

$date       = date("2026-03-10");

$dateDebutPeriode = $date;
$o_dateFinPeriode = new DateTime($date);
$o_dateFinPeriode->add(DateInterval::createFromDateString("1 month"));
$dateFinPeriode = $o_dateFinPeriode->format("Y-m-d");


 // $newNumFactureComptable     = get_option( "numFactureComptable" , 1);
 // echo $newNumFactureComptable;
//update_option( "numFactureComptable" , 5);


// $laReservation->setDateDebutPeriode($dateDebutPeriode);
// $laReservation->setDateProchaineEcheance($dateFinPeriode);
$go = 0;
if (!$go) die;

// ------------------------------------------------
// METTRE LA RESERVATION EN PAYEE
// ------------------------------------------------
$laReservation->setStatutPaiement("succes");
$laReservation->setStripeSubscriptionStatus("ok");
$laReservation->setEtatPaiementAccepte();
// ------------------------------------------------
// ASSOCIER BOX AU CLIENT (normalement c'est déja le cas)
// sauf la toute 1ere fois
// ------------------------------------------------                
$leClient->associateToBox($leBox->ID());
// ------------------------------------------------
// METTRE DANS LA RESERVATION LE INVOICE ID DE STRIPE 
// dans un tableau de invoiceStripe ?
// ------------------------------------------------


$laReservation->setStripeArchiveInvoiceID($pi);
// ------------------------------------------------
// CREER LA FACTURE CONCERNANT CE PAIEMENT
// ------------------------------------------------
$args = [   "methodePaiement"           => "stripe",//$stripe_payment_method,
            "stripePaymentIntentID"     => $pi,
            "stripeInvoiceID"           => $invoiceID,
            "statut"                    => "ok",
            "boxID"                     => $leBox->ID(),
            "clientID"                  => $leClient->ID(),
            "reservationID"             => $laReservation->ID(),
            "ttc"                       => $laReservation->getTTC(),
            "tva"                       => $leBox->getTVA(),
            "dateFacture"                   => $date ,
            "dateDerniereTentativePaiement" => $date ,
            "datePaiement"                  => $date ,
            "dateDebutPeriode"          => $dateDebutPeriode ,
            "dateFinPeriode"             => $dateFinPeriode

        ];
// wp_mail("dev@6tem9.com" , "ARGS FACTURE" , implode(" , ",$args) );
$tmpFactureID = cFacture::createFacture($args);
$leClient->addInfoHistorique(
                'Le paiement de la réservation #'.$laReservation->ID().' est validée par stripe.'
                // type
                ,  "reservation"
                // source
                ,  "stripe"
            );

echo "ok ".$tmpFactureID;
if ($tmpFactureID != false)
{
    $laReservation->setDateDebutPeriode($dateDebutPeriode);
    $laReservation->setDateProchaineEcheance($dateFinPeriode);
    $avantDateProchaineEc = $laReservation->getDateProchaineEcheance();

    // ------------------------------------------------
    // car c'est fait au tout début de la créa de reservation pour les nouvelles
    // ------------------------------------------------
    if ($laReservation->getNbPaiements() > 0 )
    {
    //    $laReservation->increaseProchaineEcheance();
    }
    // ------------------------------------------------
    // on compte un nouveau paiement
    // ------------------------------------------------
    $laReservation->addOneNbPaiement();

    $laReservation->publish();

    $objFacture = new cFacture($tmpFactureID);
    $objFacture->createPDF();

    $leClient->addInfoHistorique(
            'Une nouvelle facture pour la réservation #'.$laReservation->ID().' vient d\être créée : <a href="'.$objFacture->getLink().'" target="_blank">voir le document</a>'
                // type
                ,  "facturation"
                // source
                ,  "stripe"
        );
}
else
{
    wp_mail(      "dev@6tem9.com" 
                , "problème dans la creation de facture" 
                , "Reservation ID = ".$laReservation->ID() . " -- tmpFactureID = ".$tmpFactureID
    );
}



?>