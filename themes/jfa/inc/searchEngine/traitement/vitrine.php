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

$searchEngine 	= new searchEngineMap();
$postType		= 'fiche-pro';
$favorite 		= new favoriteManager( $postType );
$tabCritere 	= unserialize(stripslashes($_REQUEST['critere']));
$theTerm 		= null; // On cherche la taxonomie corps-metier
$la_classe		= 'CPT_Vitrine';

foreach ($tabCritere['critere'] as $key => $value) 
{
	if ( $value['type']=='taxonomie' )
	{
		$termId =  $value['valeurRecherche'][0][0];
		// echo 'termeisid ' . $termId;
		$theTerm = get_term_by( 'id', $value['valeurRecherche'][0][0], 'corps-metier' );
		break;
	}
}



# --------------------------------------------
# Fenetre de geoloc
# --------------------------------------------
$tabNewArgs['ne_lat'] = isset($_GET['ne_lat']) && $_GET['ne_lat']!='' ? $_GET['ne_lat'] : '';
$tabNewArgs['ne_lng'] = isset($_GET['ne_lng']) && $_GET['ne_lng']!='' ? $_GET['ne_lng'] : '';
$tabNewArgs['sw_lat'] = isset($_GET['sw_lat']) && $_GET['sw_lat']!='' ? $_GET['sw_lat'] : '';
$tabNewArgs['sw_lng'] = isset($_GET['sw_lng']) && $_GET['sw_lng']!='' ? $_GET['sw_lng'] : '';
$extendSearch = isset($_GET['extendSearch']) ? $_GET['extendSearch'] : 'no';

// ---------------------------------------------------------
// Coordonnees de lieu recherché à partir de la zone de recherche
// ---------------------------------------------------------
$placeLat = isset($_GET['placeLat']) ? $_GET['placeLat'] : '';
$placeLng = isset($_GET['placeLng']) ? $_GET['placeLng'] : '';	
if ( !isset($placeLat) || $placeLat =='' ) $placeLat = $tabNewArgs['ne_lat']-($tabNewArgs['ne_lat']-$tabNewArgs['sw_lat'])/2;
if ( !isset($placeLng) || $placeLng =='' ) $placeLng = $tabNewArgs['ne_lng']-($tabNewArgs['ne_lng']-$tabNewArgs['sw_lng'])/2;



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

# --------------------------------------------
# Recherche
# --------------------------------------------
$foundPosts = 0;
if ( $extendSearch=='no' )
{
	//wp_mail("dev@6tem9.com","etape 1",'oui');
	
	// On execute une seule fois le requete de recherche
	$searchEngine->fInitFilterMetaQuerySearchEngine( $tabArgsNewRequete );
	$tabArgRecherche['orderby'] = "rand";//"image1";
	$tabArgRecherche['order'] 	= "asc";
	$queryPost 		= $searchEngine->fRequestGenerator($tabArgRecherche);
	$foundPosts 	= $queryPost->found_posts;
	$newPosition 	= 'no';
}
else
{
	// On cherche des resultats jusqu'à en obtenir un certain nombre
	$limitationBoucle = 20; // on limite le nombre de boucle 
	$cpt 			  = 0;
	$pas			  = 0.1; 
	While ( $foundPosts<2 && $cpt<$limitationBoucle )
	{
		$searchEngine->fInitFilterMetaQuerySearchEngine( $tabArgsNewRequete );
		$tabArgRecherche['orderby'] = "rand";//"image1";
		$tabArgRecherche['order'] 	= "asc";

		
		$queryPost 		= $searchEngine->fRequestGenerator($tabArgRecherche);
		$foundPosts 	= $queryPost->found_posts;
		if ( $foundPosts<2 ) 
		{
			$cpt++;
			// calcul "exponentiel" du pas suivant
			$pas = $pas*$cpt;
			// nouvelle zone de recherche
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
$tabitem = array();


if ( $theTerm === null || $theTerm->description=='' )
{
	$descriptionActive = $la_classe::fGetDescriptionListing();//'D&eacute;couvrez les <strong>meilleurs professionnels </strong> s&eacute;lectionn&eacute;s par '._SITENAME_.' .';
}
else
{
	$descriptionActive = $theTerm->description;
}

$htmlTaxonomy = '<div class="col-12 mb-1">';
$htmlTaxonomy .= $descriptionActive;
$htmlTaxonomy .= '</div>';

// n_print( $queryPost );
# -----------------------------------------------------------------------------------------------------
if ( $queryPost->have_posts() ) : 
	$cpt = $cptCarousel = 0;
	// Favoris de l'utilisateur
	$tabidItemFavoris = $favorite->listFavorite();

    while ( $queryPost->have_posts() ) : $queryPost->the_post();
		$html = '';
		# -----------------------------------------------------------------------------------------------------
		# Images
		# -----------------------------------------------------------------------------------------------------
		$custom 			= get_post_custom( $post->id );
		$imageIllustration = fGetImagePostAnnuaire($custom ,$post , '', false);


		
		ob_start();
    	//include( locate_template( 'page-templates/content-professionnel-jardin.php' ) );
    	include( locate_template( 'page-templates/content-'.CPT_Vitrine::fGetSlug().'.php' ) );
    	$html .= ob_get_contents();
		ob_end_clean();

		

		// ----------------------------------------------------------------------
		// Travail sur le corps du metier
		// +
		// Cas particulier le bon detour : vitrine / pas vitrine
		// ----------------------------------------------------------------------
		$postID = get_the_ID();
		$custom = get_post_custom( $postID );

		if ($custom['isVitrine'] == '0') $isVitrine = false;
		else if ($custom['isVitrine'] == '1') 
		{
			$isVitrine = true;
			$la_classe = 'CPT_Vitrine';
		}
		else 
		{
			$tabCorpsMetier = get_the_terms( $postID, 'corps-metier' ); 
			$tabCorpsMetier = is_array($tabCorpsMetier) ? $tabCorpsMetier : array();
	        $tab_des_taxonomies['vitrine'] 	= array('produits-du-terroir','artisanat','vitrines');
			
			if ( !empty( $tabCorpsMetier ) )
			{

				$vitrinemetier = '';
				
				$tabCorpsMetierOrdered = taxonomy_ranks( $tabCorpsMetier );
				$tabCorpsMetierOrderedDisplay = array();
				foreach ( $tabCorpsMetierOrdered as $key => $metier )
				{
					if ( isset($metier['term']) )
					{
						// cas particulier du bon détour pour vitrine
						if ($vitrinemetier == '') $vitrinemetier = $metier['term']->slug;
					}

					if ( isset( $metier['child'] ) )
					{	
						foreach ( $metier['child'] as $keyChild => $metierChild  )
						{
							if ($vitrinemetier == '') $vitrinemetier = $metierChild->slug;
						}
						
					}
				}
				// -----------------------------------------------
				// cas particulier des vitrines
				// -----------------------------------------------
				$isVitrine = in_array($vitrinemetier,$tab_des_taxonomies['vitrine']) ;
				//var_dump($isVitrine);
				if ($isVitrine) 
				{
					$la_classe = 'CPT_Vitrine';
					update_post_meta( $postID, 'isVitrine', 1);
				}
				else update_post_meta( $postID, 'isVitrine', 0);
			}
		}
		// enlever les espaces du nom du metier
		$tabCar 			= array(" ", "\t", "\n", "\r", "\0", "\x0B", "\xA0");
		$nameMetier 		= str_replace($tabCar, array(), $nameMetier);
		$tabCar 			= array("é");
		$nameMetier 		= str_replace($tabCar, array("e"), $nameMetier);		


		$icon_marker 		= $la_classe::fGetMarker();
		$iconover_marker 	= $la_classe::fGetMarkerRoll();

		if (!file_exists($la_classe::fGetMarkerChemin())) $icon_marker = _IMG_MARKER_DEFAULT_;
		if (!file_exists($la_classe::fGetMarkerRollChemin())) $iconover_marker = _IMG_MARKER_ROLL_DEFAULT_;
		# Tab marker
		$tabitem[] = array(
			"cpt" 		=> $cpt,
			"html" 		=> $html,
			"id" 		=> $post->ID,
			"idMarker" 	=> 'marker_'.$post->ID,
			"title" 	=> get_the_title(), // si on veut debug pour nom image : $icon_marker
		    "lat" 		=> $custom['lat'][0],
		    "lng" 		=> $custom['lng'][0],
		    "icon" 		=> $icon_marker,
		    "iconOver" 	=> $iconover_marker,
		    "description" => '<div class="infowindow-content">
				            	<div class="card noshadow mb-0">
				                	<div class="view overlay hm-white-slight">' .
				                		$imageIllustration . '
										<a href="' . get_the_permalink() . '" title="' . get_the_title() . '" target="_blank"><div class="mask"></div></a>
								    </div>
				                    <div class="card-block p-0 pt-0">
				                        <h3 class="card-title"><a href="' . get_the_permalink() . '" title="' . get_the_title() . '" target="_blank">' . get_the_title() . '</a></h3>' .$sousTitre . '
				                        <p class="small text-muted text-uppercase mb-0"><i class="fa fa-map-marker"></i> ' 
				                        . $custom['ville'][0] 
				                        . ' (' . $custom['codepostal'][0] . ')' 
				                        . $corpsMetier 
				                        . '</p>
				                    </div>
				                </div>
						      </div>',
			); 

		$cpt++;

	endwhile; 
endif; 


if ( isset($placeLat) && $placeLat!='' && isset($placeLng) && $placeLat!='' && $cpt>0 )
{
		$icon_marker 		= _IMG_MARKER_HERE_;//$la_classe::fGetMarker();
		$iconover_marker 	= _IMG_MARKER_HERE_;//$la_classe::fGetMarkerRoll();
		$message_here		= _MSG_MARKER_HERE_;
		//if (!file_exists($la_classe::fGetMarkerChemin())) $icon_marker = _IMG_MARKER_DEFAULT_;
		//if (!file_exists($la_classe::fGetMarkerRollChemin())) $iconover_marker = _IMG_MARKER_ROLL_DEFAULT_;
		$tabitem[] = array(
		"cpt" 			=> -1,
		"html" 			=> '',
		"id" 			=> $post->ID,
		"idMarker" 		=> 'marker_-1',
		"title" 		=> $message_here,
	    "lat" 			=> $placeLat,
	    "lng"	 		=> $placeLng,
	    "icon" 			=> $icon_marker,//get_template_directory_uri().'/img/markerInvisible.png',
	    "iconOver" 		=> $icon_marker,//get_template_directory_uri().'/img/markerInvisible.png',
	    "description" 	=> '<h3>'.$message_here.'</h3>'
		); 
}

// Information pour la pagination
$tabMeta = array();
$tabMeta['page'] = $queryPost->query['paged'];
$tabMeta['per_page'] = $queryPost->query['posts_per_page'];
$tabMeta['total_pages'] = $queryPost->max_num_pages;
$tabMeta['count'] = $queryPost->found_posts;
$tabMeta['newPosition'] = $newPosition;
$tabMeta['beforeList'] = $htmlTaxonomy;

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