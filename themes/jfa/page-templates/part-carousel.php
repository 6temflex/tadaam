
<?php
	# Query all the carousel photos
	$args = array(
		'orderby' => 'menu_order',
		'order' => 'ASC',
		'posts_per_page' => -1,
		'post_type' => 'carousel',
		'post_status' => 'publish',
	);

	$queryCarousel = new WP_Query($args);

	if ($queryCarousel->have_posts() )
	{
?>
    	<div id="carousel-une" class="carousel carousel-mdb slide" data-ride="carousel" data-interval="false">
<?php
			if ( sizeof($queryCarousel->posts) > 1 )
			{
?>
				<ol class="carousel-indicators">
<?php
					for ( $i = 0; $i < sizeof($queryCarousel->posts); $i++ )
					{
?>									
            			<li data-target="#carousel-une" data-slide-to="<?php echo $i; ?>" <?php echo $i == 0 ? 'class="active"' : ''; ?>></li>
<?php
					}
?>							            
    			</ol>
<?php
			}
?>
        	<div class="carousel-inner animatedHeight" role="listbox" >
			
<?php		
				$i = 0;

				while ($queryCarousel->have_posts()) : $queryCarousel->the_post();

					$subtitle = get_post_meta( $post->ID, 'subtitle', true );
			        $slideLink = get_post_meta( $post->ID, 'slideLink', true );
			        $textButtonMore = get_post_meta( $post->ID, 'textButtonMore', true );
?>
            		<div class="carousel-item<?php echo $i == 0 ? ' active' : ''; ?>" style="background-image: url('<?php echo wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'large' )[0]; ?>');">
            			<div class="view hm-black-light">            				
		                    <div class="full-bg-img"></div>
		                    <div class="mask"></div>
		                </div>
		                <div class="container pt-4 pb-4">
			                <div class="row">
			                	<div class="col-sm-10 offset-1">
				                    <div class="animated fadeIn">
				                        <ul class="smooth-scroll text-center pl-0">
							                <li><h2 class="display-4 white-text"><?php the_title(); ?></h2></li>
<?php
											if ( $subtitle != '' )
											{
?>							                
							                	<li><a class="<?php echo $subtitle; ?>" href="<?php echo $slideLink; ?>"><p class="lead white-text"><?php echo $subtitle; ?></p></a></li>
<?php
											}

											if ( $slideLink != '' )
											{
?>							                	

							                	<!-- <li><a href="<?php echo $slideLink; ?>" class="btn btn-warning btn-lg"><?php echo $textButtonMore != '' ? $textButtonMore : 'Plus d\'informations'; ?></a></li> -->
<?php
											}
?>							                	
				                        </ul>
<?php
											if ( $slideLink != '' )
											{
?>											
				                        		<center><a class="btn btn-yellow btn-lg" href="<?php echo $slideLink; ?>"><?php echo $textButtonMore != '' ? $textButtonMore : 'Plus d\'informations'; ?></a></center>
<?php
											}
?>				                        		
				                    </div>
				                </div>
			                </div> 
			            </div>  
					</div>
	
<?php
					$i++;
				endwhile;
?>	
			</div>	
<?php
			if ( sizeof($queryCarousel->posts) > 1 )
			{
?>			

				<a class="carousel-arrows carousel-control-prev flex-center white-text" href="#carousel-une" role="button" data-slide="prev">
		            <i class="fa fa-chevron-left fa-3x"></i>
		            <span class="sr-only">Previous</span>
		        </a>
		        <a class="carousel-arrows carousel-control-next flex-center white-text" href="#carousel-une" role="button" data-slide="next">
		            <i class="fa fa-chevron-right fa-3x"></i>
		            <span class="sr-only">Next</span>
		        </a>
<?php
			}
?>		        
		</div>
<?php
	}
?>   
