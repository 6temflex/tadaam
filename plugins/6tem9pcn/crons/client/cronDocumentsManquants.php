<?php
/*********************************************
 * 
 * Documents manquants
 * un client a réservé mais nous n'avons pas son document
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

//wp_mail('dev@6temflex.com' , 'cron documents manquants', "ok");

# -----------------------------------------------------------
// PARAMETRES
# -----------------------------------------------------------
$relaceXJoursAvantFin = 3 ; // peut etre à mettre en paramètres options ?
# -----------------------------------------------------------
// 
# -----------------------------------------------------------
$retourALaLigne = "\n"; //"<br>"

# -----------------------------------------------------------
# - RECUPERATION DE TOUTES LES RESERVATIONS QUI SONT EN STATUT
# - résiliation en cours
# -----------------------------------------------------------
$args['post_type']   = CPT_Reservation::fGetSlug();
$args['post_status'] = 'publish';
$args['tax_query']  = array(
        array(
            'taxonomy' 	=> "etat",
            'field' 	=> 'slug',
            'terms' 	=> ['en-cours','paiement-accepte'],
            'compare'	=> "IN"
        ),
    );
$queryFichePro      = new WP_Query($args);

# -----------------------------------------------------------
# - POUR CHAQUE RESERVATION
# -----------------------------------------------------------
if ( $queryFichePro->have_posts() )
{
	while ($queryFichePro->have_posts()) : $queryFichePro->the_post();
	//{
		$laReservation  = new cReservation( ["post" => $post] ) ;
		$leClient		= new cClient( ["ID" => $laReservation->getClientID()] );
		//$leBox			= new cBox( ["ID" => $laReservation->getBoxID()] );
		# -----------------------------------------------------------
		# - SI OUI EST-CE QUE LA PHOTO A DEJA ETE DONNEE ?
		# - SI NON ENVOI DU MAIL QUI DEMANDE DE VIDER ET ENVOYER PHOTO
		# -----------------------------------------------------------
		$tabManquant = $leClient->isOneDocumentManquant();
		if ( count($tabManquant) > 0 )
		{
			$argsEmail =    [
                      "from_email"      => get_bloginfo( 'admin_email' )
                    , "from_name"       => get_bloginfo( 'name' )
                    , "email_client"    => $leClient->getEmail()
                    , "nom_client"      => $leClient->getPrenomNom()
                    , "debug_echo"      => false
                    //, "boxName"         => $leBox->getName()
                    //, "leBox"           => $leBox
                    , "laReservation"   => $laReservation
                    , "tabManquant"		=> $tabManquant
            ];
			$leMail = new cEmails($argsEmail);                  
			$leMail->sendMail("AU-C02");
			// -------------------------------------------------------
			// Historique client
			// -------------------------------------------------------
			$linfo = "Relance mail suite à l'absence d'un ou plusieurs document après inscription (AU-C02)"; 
		    $leClient->addInfoHistorique(
		    				$linfo                               
                            // type
                            ,  "relance"
                            // source
                            ,  "gerant"
		    			);			
		}
		
		
		echo "<br>log : ".$linfo."<br>";
		
	//}
	endwhile;

}

# -----------------------------------------------------------
# LOG DE FIN
# -----------------------------------------------------------
//echo "------------------------------".$retourALaLigne;
//echo "Debut : ".date('d-m-Y H:i:s', $debutTimestamp ).$retourALaLigne;
//echo "Fin   : ".date('d-m-Y H:i:s', strtotime('now') ).$retourALaLigne;
//echo "RDV TOTAL : ".$nb_rdv."\n";



?>