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


wp_mail('dev@6temflex.com' , 'cron resiliation vider votre box', "ok");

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
		$leClient		= new cClient( ["ID" => $laReservation->getClientID()] );
		$leBox			= new cBox( ["ID" => $laReservation->getBoxID()] );
		# -----------------------------------------------------------
		# - SI OUI EST-CE QUE LA PHOTO A DEJA ETE DONNEE ?
		# - SI NON ENVOI DU MAIL QUI DEMANDE DE VIDER ET ENVOYER PHOTO
		# -----------------------------------------------------------
		if ( !$laReservation->getImagePreuveBoxVide())
		{
			$today 			= new DateTime("2025-01-22");//"today");
			$tmpDate 		= new DateTime( $laReservation->getDateFin("Y-m-d"));
			$tmpDate->modify('-'.$relaceXJoursAvantFin.' days');  // subtract X days from due date
			# -----------------------------------------------------------
			# - EST CE QUE LA DATE DE FIN est DANS X(3) JOURS ?
			# - SI OUI - RELANCE
			# - SINON PAS DE RELANCE, rien à faire
			# -----------------------------------------------------------
			if ($tmpDate->format("d-m-Y") == $today->format("d-m-Y")) 
			{
			    //echo '<br>date est dans 3 jours';
			    $argsEmail =    [
                      "from_email"      => get_bloginfo( 'admin_email' )
                    , "from_name"       => get_bloginfo( 'name' )
                    , "email_client"    => $leClient->getEmail()
                    , "nom_client"      => $leClient->getPrenomNom()
                    , "debug_echo"      => true
                    , "boxName"         => $leBox->getName()
                    , "leBox"           => $leBox
                    , "laReservation"   => $laReservation
                ];
				$leMail = new cEmails($argsEmail);                  
				$leMail->sendMail("EC-C03");
				// -------------------------------------------------------
				// Historique client
				// -------------------------------------------------------
				$linfo = "Réservation #".$laReservation->ID()." : J-".$relaceXJoursAvantFin." avant libération du Box :: relance par mail pour rappel du vidage de Box (EC-C03)"; 
			    $leClient->addInfoHistorique(
				    				$linfo
				    				// type
				                    ,  "reservation"
				                    // source
				                    ,  "automatique"
				    			);
			}
			else 
			{
				$linfo = "Date non atteinte";
			}
		}
		# -----------------------------------------------------------
		# - SINON PAS DE RELANCE
		# -----------------------------------------------------------
		else 
		{
			// -------------------------------------------------------
			// Historique client
			// -------------------------------------------------------
			$linfo =  "J-".$relaceXJoursAvantFin." avant libération du Box :: aucune relance à faire, preuve déjà donnée.";
			$leClient->addInfoHistorique(
								$linfo								
			    				// type
			                    ,  "reservation"
			                    // source
			                    ,  "automatique"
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