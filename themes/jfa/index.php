<?php 

get_header();

// function mytraining_widgets_init() {
//   register_sidebar( array(
//     'name' => 'Header Sidebar',
//     'id' => 'header_sidebar',
//     'before_widget' => '<div id="mytraining-widget">',
//     'after_widget' => '</div>',
//     'before_title' => '<h2>',
//     'after_title' => '</h2>', ) );
// }
// add_action( 'widgets_init', 'mytraining_widgets_init' );

global $restrictionLogged;

	//set_query_var( 'queryPost'	, $queryPost );	
	// 	include('inc/searchEngine/crossSearch/functions.php');
	// 	//set_query_var( 'latitude_initiale'	, '' );
	// 	//set_query_var( 'longitude_initiale'	, '' );			
	// 	set_query_var( 'showOnlyWithImages'	, true );		
	// 	get_template_part( 'page-templates/panelCentreCarousel' ); 
	// 	//get_template_part( 'page-templates/panelRevendeurCarousel' ); 
	// 	//get_template_part( 'page-templates/part-nousrejoindre' ); 
	// 	get_template_part( 'page-templates/part-carousel' );
	// 	get_template_part( 'page-templates/panelActusCarousel' ); 
	// 	get_template_part( 'page-templates/part-temoignages' ); 
	

?>
	<div class="accueilCarousel mt3">
		<div class="d-some-none">
<?php
			//	echo do_shortcode('[smartslider3 slider="3"]');
?>
		</div>
	</div>


<?php
	 get_template_part( 'page-templates/part-concept' );
	 
	// //get_template_part( 'page-templates/panelItineraireCarousel' ); 
	//get_template_part( 'page-templates/panelGrandItineraireCarousel' ); 

	//echo do_shortcode('[smartslider3 slider="5"]');



 
 get_footer(); 
 
 ?>