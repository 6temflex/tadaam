<?php

/*
Template Name: Espace personnel / Inscription
*/

get_header(); 
?>

	<!-- CONCEPT -->
	<div class="container-detail pt-0">

	    <div class="pt-2 bb-1 main-back">

	        <div class="container">
	            <div class="row">
		    		<div class="col-sm-12" id="creationCompte">	
<?php 
		                if ( have_posts() ) : 
		                	while (have_posts()) : the_post(); 
		  						echo '<h2 class="display-4 text-center mb-1 wow fadeIn">' . get_the_title() . '</h2>';
		  						the_content();


?>



<?php

							endwhile;
						endif;
?>
					</div>
				</div>
			</div>
		</div>
	</div>
		  	
<?php get_footer(); ?>
