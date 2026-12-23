<?php 

/*
Template Name: 404
*/

get_header();

?>

<div class="container-flex">

	<div class="container-detail pt-4 bb-1">

		<div class="pt-3 pb-3 main-back">

			<div class="container">

				<div class="row">	
					<div class="col-lg-12">							
<?php
	                    # ------------------------------------------------------------------
	                    # Display the posts

						$page = get_page_by_path('page-404');

	                    if ( $page != '' )
	                    {
?>  
								<h2 class="display-4 mb-2 wow fadeIn">
									<!-- <img class="align-middle mr-1" src="<?php echo get_template_directory_uri(); ?>/img/pictoEvent.png" alt="Plan du site"> -->
									<?php echo $page->post_title;?>
								</h2>
								
								<div class="editor-content my-2 clear wow fadeIn" data-wow-delay="0.2s">
									<?php echo apply_filters('the_content', $page->post_content); ?>
								</div>
<?php
	                    }
?>
						<?php echo get_template_part('page-templates/templateSitemap'); ?>					

					</div>			
				</div>						                				     		        

			</div>
			
		</div>
		<!-- <img class="img-bottom" src="<?php echo get_template_directory_uri(); ?>/img/pictoTouffes.png" alt="<?=_SITENAME_?>"> -->
	</div>

	<?php get_footer(); ?> 

</div>