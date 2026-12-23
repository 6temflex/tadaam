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

wp_mail('dev@6temflex.com' , 'cron expiration cb', "ok");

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

		$lastFactureID = $laReservation->getLastFacture();
		# -----------------------------------------------------------
		// S'il n'y en a pas on passe à la suivante		
		# -----------------------------------------------------------
		if ($lastFactureID == 0) continue;


		# -----------------------------------------------------------
		// Sinon on va vérifier	
		# -----------------------------------------------------------
		$lastFacture	= new cFacture( $lastFactureID );

		$cardDetails = $lastFacture->getCardExpirationDate();
		# -----------------------------------------------------------
		# - SI ON A BIEN L'INFO
		# - on va vérifier la date
		# -----------------------------------------------------------
		if ( isset($cardDetails) && is_array($cardDetails) )
		{
			$today 			= new DateTime("today");
			$todayYM 	= intval($today->format("Ym"));
			$cardYM 	= intval($cardDetails["year"]. str_pad($cardDetails["month"], 2, "0", STR_PAD_LEFT));

			$diff = (int)$cardYM-(int)$todayYM;
			//echo $cardYM.' - '.$todayYM." =".$diff;
			# -----------------------------------------------------------
			# - s'il y a moins de 1 mois
			# -----------------------------------------------------------
			if ( $diff <= 0 ) 
			{
				$jourAjdhui 	= intval($today->format("d"));				
				// -------------------------------
				// Tous les 5 jours on relance
				// -------------------------------
				if ( ($jourAjdhui % 5) == 0 )
				{ 
					$leClient 	= new cClient(["ID"=> $laReservation->getClientID() ]);
					$leBox 		= new cBox(["ID"=> $laReservation->getBoxID() ]);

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
					$leMail->sendMail("AU-C01");
					// -------------------------------------------------------
					// Historique client
					// -------------------------------------------------------
					$linfo = "Relance mail car la CB enregistrée arrive bientôt à expiration"; 
				    $leClient->addInfoHistorique(
				    				$linfo
		                            // type
		                            ,  "relance"
		                            // source
		                            ,  "stripe");
				}
			}
			else 
			{
				$linfo = "Date non atteinte";
			}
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