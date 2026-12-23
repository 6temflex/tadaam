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


wp_mail('dev@6temflex.com' , 'cron reset numFactureComptable', "ok");

# -----------------------------------------------------------
// PARAMETRES
# -----------------------------------------------------------

# -----------------------------------------------------------
// IL FAUT LE FAIRE SITE PAR SITE
# -----------------------------------------------------------
//$retourALaLigne = "\n"; //"<br>"


if ( function_exists( 'get_sites' ) && class_exists( 'WP_Site_Query' ) ) 
{
	$sites = get_sites();
	foreach ( $sites as $site ) 
	{
		switch_to_blog( $site->blog_id );
        update_option("numFactureComptable" , 1);

        // ==========================================
	    // --------------------------------
        // =
        // = fin pour ce site là
        // =
        // --------------------------------
		// ==========================================
	    restore_current_blog();
	}

}

	



# -----------------------------------------------------------
# LOG DE FIN
# -----------------------------------------------------------
//echo "------------------------------".$retourALaLigne;
//echo "Debut : ".date('d-m-Y H:i:s', $debutTimestamp ).$retourALaLigne;
//echo "Fin   : ".date('d-m-Y H:i:s', strtotime('now') ).$retourALaLigne;
//echo "RDV TOTAL : ".$nb_rdv."\n";



?>