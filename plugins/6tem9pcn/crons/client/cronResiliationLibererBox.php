<?php
/*********************************************
 * 
 * CRON LIBERATION DU BOX
 * LA VEILLE AU SOIR DE FIN D'UNE RESERVATION
 * LIBERATION TOTALE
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


wp_mail('dev@6temflex.com' , 'cron LIBERATION DU BOX', "ok");

# -----------------------------------------------------------
// PARAMETRES
# -----------------------------------------------------------
$liberationXJoursAvantFin = 1 ; // peut etre à mettre en paramètres options ?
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
            'terms' 	=> "resiliation-en-cours",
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

		$tomorrow 		= new DateTime("tomorrow");
		$tmpDate 		= new DateTime( $laReservation->getDateFin("Y-m-d"));
		$tmpDate->modify('-'.$relaceXJoursAvantFin.' days');  // subtract X days from due date
		# -----------------------------------------------------------
		# - 
		# - EST ON LA VEILLE
		# - SI OUI - RELANCE
		# - SINON PAS DE RELANCE, rien à faire
		# - 
		# -----------------------------------------------------------
		if ($laReservation->getDateFin("Ymd") ==  $tomorrow->format("Ymd")) 
		{
			$leClient		= new cClient( ["ID" => $laReservation->getClientID()] );
			$leBox			= new cBox( ["ID" => $laReservation->getBoxID()] );
				
			# -----------------------------------------------------------
			# - SI OUI EST-CE QUE LA PHOTO A DEJA ETE DONNEE ?
			# - ALORS ON LIBERE SI ON EST LA VEILLE
			# -----------------------------------------------------------
			if ( $laReservation->getImagePreuveBoxVide())
			{
			   $linfo =  '<br>Libération';
			    
				// -------------------------------------------------------
				// Libération effective
				// -------------------------------------------------------
				$laReservation->liberer();
				// -------------------------------------------------------
				// Historique client
				// -------------------------------------------------------
				$linfo = "J-1 avant fin de réservation, le Box est libéré"; 
			    $leClient->addInfoHistorique(
			    				$linfo                            
	                            // type
	                            ,  "relance"
	                            // source
	                            ,  "automatique"
			    			);
			}
			else 
			{
				// -------------------------------------------------------
				// Historique client
				// -------------------------------------------------------
				$linfo =  "Réservation #".$laReservation->ID()." : J-1 avant libération du Box ".$leBox->getNom().", réservation #".$laReservation->ID()." :: le client n'a toujours pas envoyé sa preuve.";
				$leClient->addInfoHistorique(
									$linfo
		                            // type
		                            ,  "reservation"
		                            // source
		                            ,  "automatique"
		                        );

				// -------------------------------------------------------
				// IL FAUT INFORMER LE CLIENT ET LE GERANT DU PROBLEME
				// -------------------------------------------------------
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
				$leMail->sendMail("WH-C07");
				$leMail->sendMail("WH-G07");
				
			}
		}
		# -----------------------------------------------------------
		# - SINON PAS DE RELANCE
		# -----------------------------------------------------------
		else 
		{			
			$linfo = "Date non atteinte";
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