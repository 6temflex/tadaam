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
$searchEngine = new searchEngineMap();
$la_classe = 'CPT_Mairie';

# --------------------------------------------
# Fenetre de geoloc
# --------------------------------------------
$tabNewArgs['ne_lat'] = isset($_GET['ne_lat']) && $_GET['ne_lat']!='' ? $_GET['ne_lat'] : '';
$tabNewArgs['ne_lng'] = isset($_GET['ne_lng']) && $_GET['ne_lng']!='' ? $_GET['ne_lng'] : '';
$tabNewArgs['sw_lat'] = isset($_GET['sw_lat']) && $_GET['sw_lat']!='' ? $_GET['sw_lat'] : '';
$tabNewArgs['sw_lng'] = isset($_GET['sw_lng']) && $_GET['sw_lng']!='' ? $_GET['sw_lng'] : '';
$extendSearch = isset($_GET['extendSearch']) ? $_GET['extendSearch'] : 'no';
//$extendSearch = 'no';

// ---------------------------------------------------------
// Coordonnees de lieu recherché à partir de la zone de recherche
// ---------------------------------------------------------
$placeLat = isset($_GET['placeLat']) ? $_GET['placeLat'] : '';
$placeLng = isset($_GET['placeLng']) ? $_GET['placeLng'] : '';	
if ( !isset($placeLat) || $placeLat =='' ) $placeLat = $tabNewArgs['ne_lat']-($tabNewArgs['ne_lat']-$tabNewArgs['sw_lat'])/2;
if ( !isset($placeLng) || $placeLng =='' ) $placeLng = $tabNewArgs['ne_lng']-($tabNewArgs['ne_lng']-$tabNewArgs['sw_lng'])/2;
//wp_mail('e.perdigau@6tem9.com','test',$_GET['l']);
// ---------------------------------------------------------
// Paramètres poru le moteur de recherche
// ---------------------------------------------------------
$tabArgsNewRequete['lng'] = array(
		'key'     => 'lat',
		'value'   => array( $tabNewArgs['sw_lat'], $tabNewArgs['ne_lat'] ),
		'type'    => 'DECIMAL(10,3)',
		'compare' => 'BETWEEN',
	);

$tabArgsNewRequete['lat'] = array(
		'key'     => 'lng',
		'value'   => array( $tabNewArgs['sw_lng'], $tabNewArgs['ne_lng'] ),
		'type'    => 'DECIMAL(10,3)',
		'compare' => 'BETWEEN',
	);

$foundPosts = 0;
$tabitem = array();
$countItem = 0;


if ( $extendSearch=='no' )
{
	// On execute une seule fois le requete de recherche
	$searchEngine->fInitFilterMetaQuerySearchEngine( $tabArgsNewRequete );
	$tabArgRecherche['orderby_meta_key'] = "codepostal";//"image1";
	$tabArgRecherche['order'] 	= "asc";
	$queryPost 					= $searchEngine->fRequestGenerator($tabArgRecherche);
	$foundPosts 				= $queryPost->found_posts;
	$newPosition 				= 'no';
}
else
{
	// On cherche des resultats jusqu'à en obtenir un certain nombre
	$limitationBoucle 	= 20; // on limite le nombre de boucle 
	$cpt 				= 0;
	$pas			  	= 0.1; 

	While ( $foundPosts<2 && $cpt<$limitationBoucle )
	{
		$searchEngine->fInitFilterMetaQuerySearchEngine( $tabArgsNewRequete );
		$tabArgRecherche['orderby_meta_key'] = "codepostal";//"image1";
		$tabArgRecherche['order'] 	= "asc";		
		$queryPost 					= $searchEngine->fRequestGenerator($tabArgRecherche);
		$foundPosts 				= $queryPost->found_posts;
		if ( $foundPosts<2 ) 
		{
			$cpt++;
			// calcul "exponentiel" du pas suivant
			$pas = $pas*$cpt;
			$tabNewArgs['ne_lat'] = floatval($tabNewArgs['ne_lat']) + $pas;
			$tabNewArgs['ne_lng'] = floatval($tabNewArgs['ne_lng']) + $pas;
			$tabNewArgs['sw_lat'] = floatval($tabNewArgs['sw_lat']) - $pas;
			$tabNewArgs['sw_lng'] = floatval($tabNewArgs['sw_lng']) - $pas;
			$tabArgsNewRequete['lng'] = array(
					'key'     => 'lat',
					'value'   => array( $tabNewArgs['sw_lat'], $tabNewArgs['ne_lat'] ),
					'type'    => 'DECIMAL(10,3)',
					'compare' => 'BETWEEN',
				);

			$tabArgsNewRequete['lat'] = array(
					'key'     => 'lng',
					'value'   => array( $tabNewArgs['sw_lng'], $tabNewArgs['ne_lng'] ),
					'type'    => 'DECIMAL(10,3)',
					'compare' => 'BETWEEN',
				);

			wp_reset_postdata();
			$cpt++;
		}
	}
	

	// Indique au script js qu'il s'agit d'un positionnement automatique 
	$newPosition = 'yes';
}

# -----------------------------------------------------------------------------------------------------
# Partie à personnaliser selon chaque type de contenu
if ( $queryPost->have_posts() ) : 

    while ( $queryPost->have_posts() ) : $queryPost->the_post();
		$html = '';

		$custom = get_post_custom( $post->ID );

		# Taxonomy surface
		//$tabSurface = get_the_terms( $post->id, 'surface-partagee' ); 
		//$tabSurface = is_array($tabSurface) ? $tabSurface : array();
		//$termSurface = $tabSurface[ current(array_keys($tabSurface)) ];

		# Type Equipement
		$tabDomaine = get_the_terms( $post->id, 'domaine' ); 
		$tabDomaine = is_array($tabDomaine) ? $tabDomaine : array();
		$termDomaine = $tabDomaine[ current(array_keys($tabDomaine)) ];

		
		# Images
		$tabImage = array();
		for ( $i=1; $i<4; $i++ )
			if ( isset($custom['image'.$i][0]) && $custom['image'.$i][0]!='' )
			{
				$les_images = explode ( '|', $custom['image1'][0]);				
				$tabImage[] = wp_get_attachment_image( trim($les_images[0]), 'medium_landscape', false, array( 'class'=>'img-fluid img-thumbnail', 'alt'=>get_the_title() ) );
			}

		if ( sizeof($tabImage)==0 )
		{
			$imageIllustration = '<img class="img-fluid img-thumbnail" src="' . _IMG_NO_IMG_ . '" alt="' . get_the_title() . '">';
		}
		else if ( sizeof($tabImage)==1 )
		{
			$imageIllustration = $tabImage[0];
		}
		else if ( sizeof($tabImage)>1 )
		{
			$imageIllustration = $tabImage[0];
		}

		ob_start();
    	include( locate_template( 'page-templates/content-'.$la_classe::fGetSlug().'.php' ) );
    	$html .= ob_get_contents();
		ob_end_clean();
		
		$icon_marker 		= $la_classe::fGetMarker();
		$iconover_marker 	= $la_classe::fGetMarkerRoll();

		if (!file_exists($la_classe::fGetMarkerChemin())) $icon_marker = _IMG_MARKER_DEFAULT_;
		if (!file_exists($la_classe::fGetMarkerRollChemin())) $iconover_marker = _IMG_MARKER_ROLL_DEFAULT_;


		# Tab marker
		$tabitem[] = array(
			"cpt" => $countItem,
			"html" => $html,
			"id" => $post->ID,
			"idMarker" => 'marker_'.$post->ID,
			"title" => get_the_title(),
		    "lat" => $custom['lat'][0],
		    "lng" => $custom['lng'][0],
		    "icon" => $icon_marker,
		    "iconOver" => $iconover_marker,
		    "description" => '<div class="infowindow-content">
					            <div class="card noshadow m-0" data-wow-delay="0.6s">
					                <div class="view overlay hm-white-slight">'.
					                    $imageIllustration.
					                    '<a href="' . get_the_permalink() . '" title="' . get_the_title() . '" target="_blank"><div class="mask"></div></a>
					                </div>
					                <div class="card-block px-0 pt-0 pb-0">
	                    				<h3 class="card-title pr-4"><a href="' . get_the_permalink() . '" target="_blank" title="' . get_the_title() . '" target="_blank">' . get_the_title() . '</a></h3>'
	                    			.'<p class="small text-muted text-uppercase m-0"><i class="fa fa-map-marker"></i>&nbsp;' . $custom['ville'][0] . ' (' . $custom['codepostal'][0] . ')</p>'
	                    			/*.'<p class="small text-muted text-uppercase m-0"><i class="fa fa-clock-o"></i>&nbsp;' . fMetaDatePost($post, array('display'=>false)) . ' PAR <a href="' . get_author_posts_url($post->post_author)  . '" title="Profil de ' . get_the_author_meta('display_name') . '" target="_blank">' . get_the_author_meta('display_name') . '</a> | <i class="fa fa-map-marker"></i>&nbsp;' . $custom['ville'][0] . ' (' . $custom['codePostal'][0] . ')</p>'*/
					                .'</div>
					            </div>                   
					      	</div>'
			); 

		$countItem++;

	endwhile; 
endif; 

if ( isset($placeLat) && $placeLat!='' && isset($placeLng) && $placeLat!='' && $countItem>0 )
{
		$icon_marker 		= _IMG_MARKER_HERE_;//$la_classe::fGetMarker();
		$iconover_marker 	= _IMG_MARKER_HERE_;//$la_classe::fGetMarkerRoll();
		$message_here		= _MSG_MARKER_HERE_;
		//if (!file_exists($la_classe::fGetMarkerChemin())) $icon_marker = _IMG_MARKER_DEFAULT_;
		//if (!file_exists($la_classe::fGetMarkerRollChemin())) $iconover_marker = _IMG_MARKER_ROLL_DEFAULT_;


		$tabitem[] = array(
		"cpt" => -1,
		"html" => '',
		"id" => $post->ID,
		"idMarker" => 'marker_-1',
		"title" => $message_here,
	    "lat" => $placeLat,
	    "lng" => $placeLng,
	    "icon" => $icon_marker,//get_template_directory_uri().'/img/markerInvisible.png',
	    "iconOver" => $iconover_marker,//get_template_directory_uri().'/img/markerInvisible.png',
	    "description" => '<h3>'.$message_here.'</h3>'
		); 
}

// Information pour la pagination
$tabMeta = array();
$tabMeta['page'] = $queryPost->query['paged'];
$tabMeta['per_page'] = $queryPost->query['posts_per_page'];
$tabMeta['total_pages'] = $queryPost->max_num_pages;
$tabMeta['count'] = $queryPost->found_posts;
$tabMeta['newPosition'] = $newPosition;
$tabMeta['beforeList'] = '';

if ( function_exists( 'fPaginationMDB' ) )
{
	$tabArgsPagination = array(
		'total' => $queryPost->max_num_pages,
		'current' => $queryPost->query['paged'],
		'adj' => 1,
		'fullMobile' => false,
		'mode' => 'searchMap',
		'listClass' => 'mt-0 mb-3'

	);
    $tabMeta['html'] = fPaginationMDB( $tabArgsPagination );
}

$tabFinal = array(
	'annonces' => $tabitem,
	'meta' => $tabMeta,
	'query' => $queryPost,
	);

echo json_encode( $tabFinal );
?>