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


wp_mail('dev@6temflex.com' , 'cron Résiliation Terminer', "ok");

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
            'terms' 	=> "resiliation-effectuee",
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

		$today 		= new DateTime("today");
		$tmpDate 	= new DateTime( $laReservation->getDateFin("Y-m-d") );
		//$tmpDate->modify('-'.$relaceXJoursAvantFin.' days');  // subtract X days from due date
		# -----------------------------------------------------------
		# - 
		# - EST ON LA VEILLE
		# - SI OUI - RELANCE
		# - SINON PAS DE RELANCE, rien à faire
		# - 
		# -----------------------------------------------------------
		if ($laReservation->getDateFin("Ymd") == $today->format("Ymd")) 
		{
			$leClient		= new cClient( ["ID" => $laReservation->getClientID()] );
			//$leBox			= new cBox( ["ID" => $laReservation->getBoxID()] );
				
			# -----------------------------------------------------------
			# - SI OUI EST-CE QUE LA PHOTO A DEJA ETE DONNEE ?
			# - ALORS ON LIBERE SI ON EST LA VEILLE
			# -----------------------------------------------------------
			$linfo =  '<br>Jour de fin de la réservation';
		    
			// -------------------------------------------------------
			// C'est le jour de fin
			// -------------------------------------------------------
			$laReservation->setEtatTermine();
			// -------------------------------------------------------
			// Historique client
			// -------------------------------------------------------
			$linfo = 'Réservation #'.$laReservation->ID().'Jour de fin => passage au status terminé'; 
		    $leClient->addInfoHistorique(
		    					$linfo
			    				// type
			                    ,  "reservation"
			                    // source
			                    ,  "automatique"
		    				);			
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