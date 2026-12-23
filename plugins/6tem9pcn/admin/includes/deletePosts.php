<?php
// if ( !defined('ABSPATH') ) {
//         /** Set up WordPress environment */
//        // require_once( dirname( __FILE__ ) . '/wp-load.php' );
//     }
  require_once('../../../../../wp-load.php');
//      $mycustomposts = get_posts( array( 'post_type' => 'professionnel-jardin', 'numberposts' => 1000)); // presse fiches-pratiques temoignages actualite-pro evenements-jardin
//      foreach( $mycustomposts as $mypost ) {
//     //     // Delete's each post.
//          wp_delete_post( $mypost->ID, true);
//     //     // Set to False if you want to send them to Trash.
//      }
//     echo '<h1 style="color:red;"> DELETED ALL</h1>';

set_time_limit(0);

 /*******************************************
 **
 ** SUPPRIMER DE X a Y
 **
 ********************************************/


$tab_slug = array (
	'ajyeweb-com-' 
	, 'ara-informatique-' 
	, 'ide-germignac-' 
	, 'micro-contact-'
	,'st-informatique-'
	,'la-bureautique-'
	,'loire-informatique-'
	,'multi-copy-services-'
	,'webin-informatique-'
	,'ultrasyd-informatique-'
	,'acolit-gayan-micro-sarl-'
	,'a6-landes-informatique-'
	,'aide-informatique-'
	,'adeo-informatique-global-dynamics-'
	,'ada-conseils-'
	,'ardeche-computer-'
	,'infotec-'
	,'a2m-solutions-techniques-'
	,'adeo-informatique-global-dynamics-'
	,'dauphine-informatique-'
	,'novagency-'
	,'cyberpoint-'
	,'assistance-pc-62-'
	,'intuidis-'
);

foreach ($tab_slug as $key => $un_slug) 
{
	$start = 1;
 	$end   = 2000;
 	$diddedoublonnage = false;

  	for ($i = $start ; $i < $end ; $i++) //192769
  	{
		$the_slug = $un_slug.$i;
	  	
		$args = array(
			'name'           => $the_slug,
			'post_type'      => 'revendeur',
			'post_status'    => 'publish',
			'posts_per_page' => 1
		);
		
		$my_posts = get_posts( $args );
		
		if( $my_posts ) 
		{
			$diddedoublonnage = true;
			//echo '<br>'.$i.'ID on the first post found' . $my_posts[0]->ID;
			$args = array( 'ID' => $my_posts[0]->ID, 'post_status' => 'trash' );
			//if ($diddedoublonnage) echo '<h1 style="color:red;">Dédoublonné pour '.$my_posts[0]->ID.'</h1>';
		 	wp_update_post($args);
		}
  	}
	if ($diddedoublonnage) echo '<h1 style="color:red;">Dédoublonné pour '.$un_slug.'</h1>';
}


 /*******************************************
 **
 ** SUPPRIMER LES POSTS QUI N ONT PAS LE CP EN FIN DE GUID
 **
 ********************************************/
//global $wpdb;
// $query = "SELECT * FROM pcnposts
// WHERE guid  NOT REGEXP '-[0-9]{5}/$' and post_type = 'annonce'
// LIMIT 0,800";

// $query = "SELECT * FROM pcnposts
// WHERE post_type IN ".
// 		//"('produit','annonce-jardinier','blog','presse','echange-graines','evenements-jardin','fiches-pratiques','pret-jardin','professionnel-jardin','temoignages','actualite-internaute','actualite-pro','vitrine','lieu-visite','annonce','mairie')""
// 		" ('revendeur')"
// ."LIMIT 0,800";
//


//$mycustomposts = $wpdb->get_results($query);


// foreach( $mycustomposts as $mypost ) 
// {     
// //     // Delete's each post.

// //          wp_delete_post( $mypost->ID, true);
	

// //     //     // Set to False if you want to send them to Trash.
// 	//echo $mypost->ID.' - '.$mypost->guid.'<br>';
// }
// echo '<h1 style="color:red;"> DELETED ALL</h1>';

?>