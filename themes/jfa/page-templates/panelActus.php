<?php
	# Query for the 4 last news
	$args = array(
		'orderby' => 'date',
		'order' => 'DESC',
		'posts_per_page' => 3,
		'post_type' => 'blog',
	);

	$queryListNews = new WP_Query($args);
	$tabFichePro = $queryListNews->posts;

	if ($queryListNews->have_posts() )
	{
?>	
		<div class="pt-3 pb-3 main-container bb-1 main-back">
			<div class="container">
			  	<div class="row">
			    	<div class="col-sm-12">	
						<h2 class="display-4 mb-2 text-center wow fadeIn frp2icolor-text" data-wow-delay="0.2s">Les <b>actualités</b> de la FRP2i</h2>
						<p class="lead wow fadeIn" data-wow-delay="0.4s">
						</p>					
					</div>
				</div>

				<div class="row">
<?php
					$i = 0;
					$delayWow = 0.6;
					while ($queryListNews->have_posts()) : $queryListNews->the_post();
						
						# Hide some posts for responsive
						if ( $i == 1 )
							$hiddenClass = 'hidden-sm-down ';
						else if ( $i > 1 )
							$hiddenClass = 'hidden-md-down ';
						else
							$hiddenClass = '';
						
						# Get post categories
						$tabCategoriesNews = get_the_terms( $post->id, 'categorie-blog' ); 
						$tabCategoriesNews = is_wp_error($tabCategoriesNews) ? array() : $tabCategoriesNews;

						# Get post tags
						$tabKeywordsNews = get_the_terms( $post->id, 'mot-cle-blog' );  
						$tabKeywordsNews = is_wp_error($tabKeywordsNews) ? array() : $tabKeywordsNews;

?>
		  				<div class="<?php echo $hiddenClass; ?>col-md-6 col-lg-4">
			                <div class="card wow fadeIn noshadow mb-0" data-wow-delay="<?php echo $delayWow; ?>s">
								<div class="view overlay hm-white-slight">
<?php 
									if ( has_post_thumbnail() )
			  							the_post_thumbnail('medium_landscape', array('class' => 'img-fluid img-thumbnail', 'alt' => get_the_title()));
			  						else
			  						{
?>
										<img class="img-fluid img-thumbnail" src="<?php echo get_template_directory_uri(); ?>/img/noImage.png" alt="No image">
<?php
			  						}
?>								
									<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
										<div class="mask"></div>
									</a>
								</div>	                    
			                    <div class="card-block pt-1 px-0">
			                        <h3 class="card-title"><a href="<?php the_permalink(); ?>" title=""><?php the_title(); ?></a></h3>
			                        <p class="small text-muted text-uppercase">
<?php 
										echo fAfficherInfosPost(
											array(
												'date' => true, 
												'dateFormat' => 'd/m/y', 
												//'commentaires' => true,
												'categories' => true, 
			                        			'iconeCategories' => false, 
			                        			'tabCategoryPost' => $tabCategoriesNews, 
			                        			'tags' => true,
			                        			'tabKeywordsPost' => $tabKeywordsNews,
												'before' => '', 
												'after' => ''
											)
										); 
?>
			                        	
			                        </p>
			                        <p class="card-text">
<?php 
										if ( $post->post_excerpt != '' )
											echo $post->post_excerpt;
										else
											echo fDebutTexte( 35, get_the_content() );

?>        	
			                        </p>
			                    </div>
			                </div>
			            </div>
<?php
					$i++;
					$delayWow += 0.2;

					endwhile;
?>					
				</div>
			</div>
			<a href="<?php echo get_post_type_archive_link( 'blog' ); ?>" class="btn-lg btn-plus-frp2icolor waves-effect text-center wow fadeInUp" data-wow-delay="<?php echo $delayWow; ?>s"><i class="fa fa-2x fa-plus"></i></a>
		</div>
<?php
	}
?>