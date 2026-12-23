<?php	
	# -----------------------------------------------------------------------------------------------
	# Request 

	global $objTerm;

	$eventObj = new PCN6tem9_CPT_Evenements_Jardin();

	$args = array();

	# All the parameters for the request
	$args['post_type'] = 'evenements-jardin';
	$args['paged'] = $paged;
    $args['posts_per_page'] = 4;
    $args['meta_query'] = array(
    	'relation' => 'OR',
    	array(
			'key'     => 'startEventTimestamp',
			'value' => date("U"),
            'compare' => '>=',
            'type' => 'NUMERIC'
		),
    	array(
			'key'     => 'endEventTimestamp',
			'value' => date("U"),
            'compare' => '>=',
            'type' => 'NUMERIC'
		)		
	);
	$args['order'] = 'ASC';
	$args['orderby'] = 'meta_value';
	$args['meta_key'] = 'startEventTimestamp';

	# Do the request
	$queryEvenement = new WP_Query($args);

	if ( $queryEvenement->have_posts() )
	{
?>	
		<div class="pt-3 pb-3 main-container bb-1 main-back">
			<div class="container">
			  	<div class="row">
			    	<div class="col-sm-12">	
						<h2 class="display-4 mb-2 text-center wow fadeIn" data-wow-delay="0.2s"><img class="align-middle mr-1" src="<?php echo get_template_directory_uri(); ?>/img/pictoPotArrosoir.png" alt="Les &eacute;v&eacute;nements du jardin">Les &eacute;v&eacute;nements du jardin</h2>
						<p class="lead wow fadeIn" data-wow-delay="0.4s">
							F&ecirc;tes des plantes, march&eacute;s aux fleurs, expositions-ventes sur les th&egrave;mes du potager, du jardin, des plantes ou de la nature.
							D&eacute;couvrez les &eacute;v&eacute;nements jardin pr&egrave;s de chez vous pour passer un agr&eacute;able moment !
						</p>					
					</div>
				</div>

				<div class="row">
<?php
					$i = 0;
					$delayWow = 0.6;
					while ($queryEvenement->have_posts()) : $queryEvenement->the_post();
						
						# Hide some posts for responsive
						if ( $i == 1 )
							$hiddenClass = 'hidden-sm-down ';
						else if ( $i > 1 )
							$hiddenClass = 'hidden-md-down ';
						else
							$hiddenClass = '';

						$listEventStartDate = get_post_meta( $post->ID, 'startEventTimestamp', true );
                        $listEventEndDate = get_post_meta( $post->ID, 'endEventTimestamp', true );

                        $tabOptionEvent = get_post_meta( $post->ID, 'optionEvent', true );
                        $showStartTime = $tabOptionEvent['checkboxStartTime'];
                        $showEndDate = $tabOptionEvent['checkboxEndDate'];
                        $showEndTime = $tabOptionEvent['checkboxEndTime'];
                        $city = get_post_meta( $post->ID, 'city', true );
						$postalCode = get_post_meta( $post->ID, 'postalCode', true );
?>						
	  					<div class="<?php echo $hiddenClass; ?>col-md-6 col-lg-3">
							<div class="card wow fadeIn noshadow" data-wow-delay="<?php echo $delayWow; ?>s">
								<div class="view overlay hm-white-slight">
<?php
									if ( has_post_thumbnail( $post->ID ) )
										echo get_the_post_thumbnail( $post->ID, 'large', array('class' => 'img-fluid img-thumbnail', 'title'=> trim(strip_tags($post->post_title)), 'alt'=> trim(strip_tags($post->post_title))) );
									else
										echo '<img class="img-fluid img-thumbnail" src="' . get_template_directory_uri() . '/img/noEvent.png' . '" alt="' . get_the_title() . '">';
?>								
									<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"><div class="mask"></div></a>
								</div>
			                    <div class="card-block pt-1 px-0">
			                        <h3 class="card-title">
			                        	<strong><a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"><?php the_title(); ?></a></strong>
			                        </h3>
									<p class="text-uppercase m-0">
										<strong>
<?php
											echo $eventObj->fShowEventDateBy('timestamp', 
                                                array(
                                                'startEventTimestamp' => $listEventStartDate,
                                                'endEventTimestamp' => $listEventEndDate, 
                                                'showStartTime' => $showStartTime,
                                                'showEndDate' => $showEndDate,
                                                'showEndTime' => $showEndTime)); ?>
                                        </strong>
                                    </p>
<?php                                    
									if ( $city != '' )
					            	{
?>				            		
					            		<p class="small text-muted text-uppercase"><i class="fa fa-map-marker"></i>&nbsp;
<?php 
											echo $city;
					            		
						            		if ( $postalCode != '' )
						            			echo '&nbsp;(' . $postalCode . ')';
?>					            		
					            		</p>     
<?php					            	                 
				            		}
?>				            		                 
								</div>                
							</div>
			            </div>
<?php
						$delayWow += 0.2;
						$i++;

					endwhile;
?>

				</div>

			</div>
			<a href="<?php echo get_post_type_archive_link('evenements-jardin'); ?>" class="btn-lg btn-plus-black waves-effect text-center wow fadeInUp" data-wow-delay="<?php echo $delayWow; ?>s" title="Plus d'&eacute;v&eacute;nements"><i class="fa fa-2x fa-plus"></i></a>
		</div>
<?php
	}
?>		