<?php
/*********************************************
 * 
 * Relance chaque jour pour les rdvs des centres
 *
 *
 *********************************************/
//require_once('../../../../wp-load.php');
//require_once('/home/elcydee/public_html/wp-load.php');
require_once('/var/www/html/conciergerie/public_html/wp-load.php');


global $wpdb;
global $current_user;

define('WP_USE_THEMES', false);
define('DOING_CRON', true);
setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
date_default_timezone_set('Europe/Paris');

$retourALaLigne = "\n"; //"<br>"
$weekBefore 	= new Datetime("now -1 week");
$debut 			= new Datetime("now");
$debutTimestamp = $debut->format('U');

// pour avoir le tableau des rdvs usuels (plus simples à rechercher)
# -----------------------------------------------------------
# - RECUPERATION DE TOUS LES PRESTATIONS EN STATUS TERMINE
# -----------------------------------------------------------
$args['post_type']  = CPT_Prestation::fGetSlug();
$args['post_status']= 'publish';
$args['posts_per_page'] = 300;

// $args['orderby']    = 'date';
// $args['order']      = 'DESC';
//$args['author']      = get_current_user_id();
// par statut
// note :45=termine
$args['tax_query'] = array( array(
                'taxonomy' => 'statut-prestation',     // taxonomy name
                'field' => 'term_id',                   // term_id, slug or name
                'terms' => [/*42,*/45],                  // term id, term slug or term name
            ));

$queryFichePro      = new WP_Query($args);

# -----------------------------------------------------------
# - POUR CHAQUE CENTRE
# -----------------------------------------------------------
if ( $queryFichePro->have_posts() )
{
	while ($queryFichePro->have_posts()) : $queryFichePro->the_post();
		# -----------------------------------------------------------
		# - METTRE DANS LA BDD EN UTILISANT LA BONNE FONCTION
		# -----------------------------------------------------------
		$tmpPresta = new cPrestation(["post" => $post]);
		echo $post->ID.'<br>';

		# -----------------------------------------------------------
		# - ajout dans la base
		# -----------------------------------------------------------
		$tmpPresta->statistiquesCreate();
	endwhile;
}

# -----------------------------------------------------------
# LOG DE FIN
# -----------------------------------------------------------
echo "------------------------------".$retourALaLigne;
echo "Debut : ".date('d-m-Y H:i:s', $debutTimestamp ).$retourALaLigne;
echo "Fin   : ".date('d-m-Y H:i:s', strtotime('now') ).$retourALaLigne;
echo "------------------------------".$retourALaLigne;


?>