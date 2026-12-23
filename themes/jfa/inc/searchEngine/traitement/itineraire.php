 <?php
/**
 * The file that defines the main custom post type functionnalities
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    searchEngine
 * @subpackage searchEngine/traitement
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    searchEngine
 * @subpackage searchEngine/traitement
 * @author     6tem9 <contact@6tem9.com>
 */
require_once('../../../../../../wp-load.php'); 

$la_classe = 'CPT_Itineraire';
$postType		= 'itineraire';

// --------------------------------
// Calcul de distance entre 2 points
//-------------------------------
function fdeg2rad($x) {return M_PI*$x/180;}
function get_distance_m($lat1, $lng1, $lat2, $lng2) 
{
  $earth_radius = 6378137;   // Terre = sphère de 6378km de rayon
  $rlo1 = fdeg2rad($lng1);    // CONVERSION
  $rla1 = fdeg2rad($lat1);
  $rlo2 = fdeg2rad($lng2);
  $rla2 = fdeg2rad($lat2);
  $dlo = ($rlo2 - $rlo1) / 2;
  $dla = ($rla2 - $rla1) / 2;
  $a = (sin($dla) * sin($dla)) + cos($rla1) * cos($rla2) * (sin($dlo) * sin($dlo));
  $d = 2 * atan2(sqrt($a), sqrt(1 - $a));
  return round(($earth_radius * $d),0);
}

# --------------------------------------------
#  LES IDs
# --------------------------------------------
$itemsID = isset($_GET['itemsID']) ? $_GET['itemsID'] : [];
$countItems=0;
$html = '';

# -----------------------------------------------------------------------------------------------------
# Partie à personnaliser selon chaque type de contenu
foreach ($itemsID as $key => $unItemID) 
{
		$countItems ++;
		$post = get_post($unItemID);
		$custom = get_post_custom( $post->ID );
		// if ($geolocDemandee)
		// {		$dist = get_distance_m($custom['lat'][0],$custom['lng'][0] , $placeLat,$placeLng);//$lat1, $lng1, $lat2, $lng2);
		// 		$dist = round($dist/1000,2);
		// 		$tabdesposts[$dist] = $post;//array('post'=>$post ,'custom'=>$custom);
		// }
		// else 
		// {
		// 	$tabdesposts[$cpteposts++]  = $post;//array('post'=>$post ,'custom'=>$custom);
		// }
	


		# Type Equipement
		// $tabDomaine = get_the_terms( $post->ID, 'competence' ); 
		// $tabDomaine = is_array($tabDomaine) ? $tabDomaine : array();
		// $termDomaine = $tabDomaine[ current(array_keys($tabDomaine)) ];

		
		# Images
		$im_args['alaune'] = true;
		$im_args['custom'] = false;
		$imageIllustration = fGetImagePostAnnuaire($custom ,$post , $im_args, false);
		
		ob_start();
    	include( locate_template( 'page-templates/content-'.$la_classe::fGetSlug().'.php' ) );
    	$html .= ob_get_contents();
		ob_end_clean();
		
		$icon_marker 			=	$la_classe::fGetMarker();
		$iconover_marker 	= $la_classe::fGetMarkerRoll();

		if (!file_exists($la_classe::fGetMarkerChemin())) $icon_marker = _IMG_MARKER_DEFAULT_;
		if (!file_exists($la_classe::fGetMarkerRollChemin())) $iconover_marker = _IMG_MARKER_ROLL_DEFAULT_;


}

// Information pour la pagination
// $tabMeta = array();
// $tabMeta['page'] = $queryPost->query['paged'];
// $tabMeta['per_page'] = $queryPost->query['posts_per_page'];
// $tabMeta['total_pages'] = $queryPost->max_num_pages;
// $tabMeta['count'] = $queryPost->found_posts;
// $tabMeta['newPosition'] = $newPosition;
// $tabMeta['beforeList'] = '';

// if ( function_exists( 'fPaginationMDB' ) )
// {
// 	$tabArgsPagination = array(
// 		'total' => $queryPost->max_num_pages,
// 		'current' => $queryPost->query['paged'],
// 		'adj' => 1,
// 		'fullMobile' => false,
// 		'mode' => 'searchMap',
// 		'listClass' => 'mt-0 mb-3'

// 	);
//     $tabMeta['html'] = fPaginationMDB( $tabArgsPagination );
// }

$tabFinal = array(
	// 'annonces' => $tabitem,
	// 'meta' => $tabMeta,
	// 'query' => $queryPost,
	  "html"=> $html
	, "GET"=> $_GET
	, "countItems"=> $countItems
	);

echo json_encode( $tabFinal );
?>