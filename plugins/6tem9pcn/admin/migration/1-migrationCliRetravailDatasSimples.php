<?php


  require_once('../../../../../wp-load.php');



 /*******************************************
 **
 ** RECUP DATAS
 **
 ********************************************/
	// 392475 = narbonne
	// 392477 = carcassonne 
 	// 392482 = epinal
 	// 529256 = deauville
	//$deauville = 529256;
 	//$portet = 392478;
 	//$pamiers = 392479;
 	$castres = 392480;
	$tabcentre = array($castres);
	  	
		$args = [];
		$args['post_type']      = CPT_CLIENT::fGetSlug();
		$args['posts_per_page'] = 10000;
		$args['meta_query'] = array(
                            'relation' => 'AND',
                             array(
                                    'key' => 'centreOfUser',
                                    'value' => $tabcentre , //$custom['centreOfUser']
                                    'compare'   => 'IN'
                             ),
                              'query_one' => array(
                                     'key' => 'nhOldCode',
								     'compare' => 'EXISTS' // this should work...

                             ),
                             'query_two' => array(
                                    'key' => 'retraiteAfterMigrationDatasSimples',
								     'compare' => 'NOT EXISTS' // this should work...

                              ),
             //                 'query_three' => array(
             //                        'key' => 'rattrapage',
             //                        'value' => '1',
								     // 'compare' => '=' // this should work...

             //                  ),
                         );

		$my_posts = get_posts( $args );

		$i = 0;
		if ( $my_posts ) 
		{

        	foreach ( $my_posts as $post ) : 
        		$custom = get_post_custom($post->ID);
        		echo $i++.' - '.$post->ID."\n";
				
        		if ( isset($custom['nhOldCode'][0]) &&  $custom['nhOldCode'][0] != '' )
        		{
	        		if ($custom['sexe'][0] == 'F') update_post_meta( $post->ID , 'sexe' , 'Femme');    
	        		if ($custom['sexe'][0] == 'H') update_post_meta( $post->ID , 'sexe' , 'Homme');    
	        		if ($custom['constitution'][0] == 'S') 
        			{
        				update_post_meta( $post->ID , 'constitution' , 'Sportive');    
        			}
	        		else
        			{
        				update_post_meta( $post->ID , 'constitution' , 'Normale');    	
        			} 
	        		if ($custom['isArret'][0] == '1') 
	        		{
	        			$unstatut = get_term_by('slug', 'arrete', 'statut-client');
	                    wp_set_post_terms( $post->ID, array($unstatut->term_id), 'statut-client' );
	        		}
	        		else
	        		{
		        		if ($custom['isActivate'][0] == '1') 
		        		{
		        			$unstatut = get_term_by('slug', 'en-cours', 'statut-client');
		                    wp_set_post_terms( $post->ID, array($unstatut->term_id), 'statut-client' );
		        		}
		        		else
		        		{
		        			$unstatut = get_term_by('slug', 'arrete', 'statut-client');
		                    wp_set_post_terms( $post->ID, array($unstatut->term_id), 'statut-client' );
		        		}	        			
	        		}
	        		// on dit qu'il a été retraité
	        		update_post_meta( $post->ID , 'retraiteAfterMigrationDatasSimples' , '1'); 
	        	}
        	endforeach;
    	}
		
?>