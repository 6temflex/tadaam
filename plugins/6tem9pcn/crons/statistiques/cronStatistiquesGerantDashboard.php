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


wp_mail('dev@6temflex.com' , 'cron statistiques gerant dashboard', "ok");

# -----------------------------------------------------------
// PARAMETRES
# -----------------------------------------------------------

# -----------------------------------------------------------
// IL FAUT LE FAIRE SITE PAR SITE
# -----------------------------------------------------------
$retourALaLigne = "\n"; //"<br>"


if ( function_exists( 'get_sites' ) && class_exists( 'WP_Site_Query' ) ) 
{
	$sites = get_sites();
	foreach ( $sites as $site ) 
	{
		switch_to_blog( $site->blog_id );
        // --------------------------------
        // DEBUT POUR CE SITE Là
        // --------------------------------

		// ===========================================================================
		// = 
		// = OCCUPATION DES BOXS
		// = 
		// ===========================================================================
		$args = [];
	    $args['post_type']      = CPT_BOX::fGetSlug();
	    $args['post_status']    = ['publish'];
	    $args['posts_per_page'] = 1000;

		// ------------------------------------
	    # Do the request
		// ------------------------------------
	    $queryPost = new WP_Query( $args );

		// ------------------------------------
	    // Pour l'occupation globale
		// ------------------------------------
	    $nbBoxs = 0;
	    $occupe = 0;	    
		// ------------------------------------
	    // Pour l'occupation par dimension
		// ------------------------------------
	    $dimensionLabel 	= [];
	    $dimensionNB 		= [];
	    $dimensionOccupe 	= [];
	    $indexDeLaDimension = [];
	    $index 				= 0;
		// ------------------------------------
	    // Pour les ID de boxs libres
		// ------------------------------------
	    $tabBoxLibres = [];

	    while ($queryPost->have_posts()) : $queryPost->the_post();

	        $lObjet = new cBox(['post' => $post]);
	        $nbBoxs++;

	        // la dimension
	        if (!in_array($lObjet->getDimensionName() , $dimensionLabel ) )
	        {
	            $dimensionLabel[] = $lObjet->getDimensionName();
	            $indexDeLaDimension[$lObjet->getDimensionName()] = $index;

	            $dimensionNB[$indexDeLaDimension[$lObjet->getDimensionName()]] = 1;
	            $dimensionOccupe[$indexDeLaDimension[$lObjet->getDimensionName()]]=0;
	            // pour la prochaine dimension plus tard
	            $index++;
	        }
	        else
	        {
	            $dimensionNB[$indexDeLaDimension[$lObjet->getDimensionName()]]++;
	        }

	        if ( $lObjet->isOccupe() )
	        {
	            $occupe++;
	            $dimensionOccupe[$indexDeLaDimension[$lObjet->getDimensionName()]]++;

	        }
	        else
	        {
	            if (array_key_exists($lObjet->getDimensionName(), $tabBoxLibres))
	            {
	                //$tabBoxLibres[] = $lObjet->getName(). " (".$lObjet->getDimensionID()." m<sup>3</sup>)";
	                $tabBoxLibres[$lObjet->getDimensionName()][] = $lObjet->getName();
	            }
	            else
	            {
	                $tabBoxLibres[$lObjet->getDimensionName()] = [$lObjet->getName()];
	            }

	        }
	    endwhile;

	    $tabOccupationTotaleDatas = [ $occupe , ($nbBoxs - $occupe) ];
	    $tabOccupationTotaleLabels = [ "Occupés" , "Libres" ];

		// ------------------------------------
	    // liste des boxs libres
		// ------------------------------------
	    update_option( "tabBoxLibres" , $tabBoxLibres);	   
		// ------------------------------------
	    // NB par dimension
		// ------------------------------------
	    update_option( "dimensionLabel"  	, $dimensionLabel);
	    update_option( "dimensionNB"  		, $dimensionNB);
	    update_option( "dimensionOccupe"  	, $dimensionOccupe);
		// ------------------------------------
	    // doughnut occupation des boxs
		// ------------------------------------
	    update_option( "tabOccupationTotaleDatas"  , $tabOccupationTotaleDatas);
	    update_option( "tabOccupationTotaleLabels" , $tabOccupationTotaleLabels);




		// ===========================================================================
	    // =
	    // = CALCUL DES CAs
		// =
		// ===========================================================================
	    $sql = "SELECT sum(ttc) as ca , MONTH(dateFacture) as camonth, YEAR(dateFacture) as cayear
	            FROM ".cFacture::getTableFacture()
	            ." GROUP BY camonth
	            ORDER BY cayear,camonth asc
	            LIMIT 0,12";

	    $tmpSQL  = $wpdb->get_results(  $wpdb->prepare($sql) );
	    $tabCA = [];
	    foreach ($tmpSQL as $key => $unCA) 
	    {
	        $tabCA[sprintf("%02d",$unCA->camonth)] = $unCA->ca;
	    }

	    // echo '<br>'.$tmpSQL;
	    //  print_r($tmpSQL);


	    $sqlCAYear = "SELECT sum(ttc) as ca , YEAR(dateFacture) as cayear
	            FROM ".cFacture::getTableFacture()
	            ." GROUP BY cayear
	            ORDER BY cayear asc";
	            //LIMIT 0,5";

	    $tmpSQLCAYear  = $wpdb->get_results(  $wpdb->prepare($sqlCAYear) );
	    $tabCAYear = [];
	    foreach ($tmpSQLCAYear as $key => $unCA) 
	    {
	        $tabCAYear[$unCA->cayear] = $unCA->ca;
	    }
	    // echo '<br>'.$sqlCAYear;
	    // print_r($tmpSQLCAYear);

	    // ------------------------------------
	    //  enregistrement des CAs
		// ------------------------------------
	    update_option( "tabCA"  	, $tabCA);
	    update_option( "tabCAYear" 	, $tabCAYear);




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