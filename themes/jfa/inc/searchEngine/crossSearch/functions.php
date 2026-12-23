<?php
get_header();

/********************************************
 *
 * Function in order to have Pros on POI, 
 * inverse
 *
 **************/

// ------------------------------------------------
// -
// - Get criterias and give the query and posts 
// -
// ------------------------------------------------
function fSearchNearMe($tabVal = '')
{
	# --------------------------------------------
	// initialisation des valeurs
	# --------------------------------------------
	$latitude		= $tabVal['latitude'];
	$longitude		= $tabVal['longitude'];
	$slug_cherche	= (isset($tabVal['slug'])) ? $tabVal['slug'] : CPT_Professionnel::fGetSlug();
	$orderby		= isset($tabVal['orderby'])?$tabVal['orderby']:'rand';
	$limit			= isset($tabVal['limit'])?$tabVal['limit']:4;
	
	$searchEngine 	= new searchEngineMap('');
	$postType		= 'fiche-pro';
	//$tabCritere 	= unserialize(stripslashes($_REQUEST['critere']));
	$theTerm 		= null; // On cherche la taxonomie corps-metier
	# --------------------------------------------
	# Fenetre de geoloc
	# --------------------------------------------
	$tabNewArgs['ne_lat'] = floatval($latitude) 	+ 0.1;
	$tabNewArgs['ne_lng'] = floatval($longitude) 	+ 0.1;
	$tabNewArgs['sw_lat'] = floatval($latitude) 	- 0.1;
	$tabNewArgs['sw_lng'] = floatval($longitude) 	- 0.1;
	$extendSearch = 'no';
	# --------------------------------------------
	# Recherche
	# --------------------------------------------
	$foundPosts = 0;
	//echo '<br>--------------------';
	//echo '<br>'.$latitude;
	//echo '<br>--------------------';

	if ( $extendSearch =='no' )
	{
		switch (slug_cherche) {
			// ---------------------------------
			// Fiche professionnels
			// ---------------------------------		
			case CPT_Professionnel::fGetSlug():
				$args = array(
							'orderby' 			=> $orderby,
							'posts_per_page' 	=> $limit,
							'post_type' 		=> $slug_cherche,

							'meta_query' => array(
												array(
													'key' => 'ficheProPublique',
													'value' => 'yes'
													)
												,array(
													'key'     => 'lat',
													'value'   => array( $tabNewArgs['sw_lat'], $tabNewArgs['ne_lat'] ),
													'type'    => 'DECIMAL(10,3)',
													'compare' => 'BETWEEN',
													)
												,array(
													'key'     => 'lng',
													'value'   => array( $tabNewArgs['sw_lng'], $tabNewArgs['ne_lng'] ),
													'type'    => 'DECIMAL(10,3)',
													'compare' => 'BETWEEN',
													)
											)
						);
				break;	
			// ---------------------------------
			// SINON
			// ---------------------------------		
			default:
				$args = array(
							'orderby' 			=> $orderby,
							'posts_per_page' 	=> $limit,
							'post_type' 		=> $slug_cherche,

							'meta_query' => array(
												array(
													'key'     => 'lat',
													'value'   => array( $tabNewArgs['sw_lat'], $tabNewArgs['ne_lat'] ),
													'type'    => 'DECIMAL(10,3)',
													'compare' => 'BETWEEN',
													)
												,array(
													'key'     => 'lng',
													'value'   => array( $tabNewArgs['sw_lng'], $tabNewArgs['ne_lng'] ),
													'type'    => 'DECIMAL(10,3)',
													'compare' => 'BETWEEN',
													)
											)
						);
				break;
		}
		
		// ---------------------------------
		// EXECUTION DE LA REQUETE
		// ---------------------------------			
		$queryPost 		= new WP_Query($args);
		//echo $queryPost->request;
		$tabPosts 		= $queryPost->posts;
		$newPosition 	= 'no';
	}
	else
	{
		// On cherche des resultats jusqu'à en obtenir un certain nombre

		// Coordonnees de lieu rechercher
		$placeLat = $latitude;
		$placeLng = $longitude;	
		
		// Indique au script js qu'il s'agit d'un positionnement automatique 
		$newPosition = 'yes';
	}
	//echo '<br>Nb post'.$foundPosts.'<br>' ;
	//echo "Last SQL-Query: {$queryPost->request}";


	$htmlTaxonomy = '<div class="col-12 mb-1">';
	$htmlTaxonomy .= $descriptionActive;
	$htmlTaxonomy .= '</div>';

	return array('query'=>$queryPost , 'posts' => $tabPosts );
}

// ------------------------------------------------
// -
// - Create All Items in Order to have them on a map 
// -
// ------------------------------------------------
function fGetItemNearMeForMap($queryPost = '', $la_classe='')
{
	if ($queryPost == '') return;
	
	if ( $queryPost->have_posts() ) : 
	$cpt = $cptCarousel = 0;

    while ( $queryPost->have_posts() ) : $queryPost->the_post();

		$post = get_post();
		$custom2 			= get_post_custom( $post->id );
		if ( $post->post_type == CPT_Professionnel::fGetSlug() ) $la_classe = 'CPT_Professionnel';
		if ( $post->post_type == CPT_Vitrine::fGetSlug() ) $la_classe = 'CPT_Vitrine';
		//echo $post->post_type.' - '.$la_classe;


		// ----------------------------------------------
		// enlever les espaces du nom du metier
		// ----------------------------------------------
		$tabCar 			= array(" ", "\t", "\n", "\r", "\0", "\x0B", "\xA0");
		$nameMetier 		= str_replace($tabCar, array(), $nameMetier);	
		// ----------------------------------------------
		// Construction du marqueur
		// ----------------------------------------------
		// Icon
		/*$icon_marker 			= get_template_directory_uri().'/img/markerPro'.$nameMetier.'.png';
		$iconover_marker_chemin	= get_template_directory().'/img/markerPro'.$nameMetier.'.png';
		if (!file_exists($icon_marker_chemin)) $icon_marker = get_template_directory_uri().'/img/markerChouxChoux.png';
		// Icon over
		$iconover_marker 		= get_template_directory_uri().'/img/markerPro'.$nameMetier.'Roll.png';
		$iconover_marker_chemin	= get_template_directory().'/img/markerPro'.$nameMetier.'Roll.png';
		if (!file_exists($iconover_marker_chemin)) $iconover_marker = get_template_directory_uri().'/img/markerChouxChouxRoll.png';
*/

		$icon_marker 		= $la_classe::fGetMarker();
		if (!file_exists($la_classe::fGetMarkerChemin())) $icon_marker = _IMG_MARKER_DEFAULT_;
		$iconover_marker 	= $la_classe::fGetMarkerRoll();
		if (!file_exists($la_classe::fGetMarkerRollChemin())) $iconover_marker = _IMG_MARKER_ROLL_DEFAULT_;

		# ----------------------------------------
		# Tab marker
		# ----------------------------------------
		$tabItem[] = array(
			//"cpt" => $cpt,
			//"html" => $html,
			//"id" => $post->ID,
			//"idMarker" => 'marker_'.$post->ID,
			//"title" => get_the_title(), // si on veut debug pour nom image : $icon_marker
		    "lat" => $custom2['lat'][0],
		    "lng" => $custom2['lng'][0],
		    "icon" => $icon_marker,
		    //"iconOver" => $iconover_marker,
		    "description" => '<div class="infowindow-content">
				            	<div class="card noshadow mb-0">
				                	<div class="view overlay hm-white-slight">' .
				                		$imageIllustration . '
										<a href="' . get_the_permalink() . '" title="' . get_the_title() . '" target=""><div class="mask"></div></a>
								    </div>
				                    <div class="card-block p-0 pt-0">
				                        <h3 class="card-title"><a href="' . get_the_permalink() . '" title="' . get_the_title() . '" target="">' . get_the_title() . '</a></h3>' .$sousTitre . '
				                        <p class="small text-muted text-uppercase mb-0"><i class="fa fa-map-marker"></i> ' . $custom2['ville'][0] . ' (' . $custom2['codepostal'][0] . ')' . $corpsMetier . '</p>
				                    </div>
				                </div>
						      </div>',
			); 

		$cpt++;
		print_r($tabitem);

	endwhile;  
endif; 


	return $tabItem;
}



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
  $a = (sin($dla) * sin($dla)) + cos($rla1) * cos($rla2) * (sin($dlo) * sin($dlo
));
  $d = 2 * atan2(sqrt($a), sqrt(1 - $a));
  return round(($earth_radius * $d),0);
}





?>