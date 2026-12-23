<?php


  require_once('../../../../../wp-load.php');

// -----------------------------------------------------------------
// ON REMET A 0 TOUS LES SERVICES DU cPrestataire
// -----------------------------------------------------------------

		$args = [];
		$args['post_type']      = CPT_Prestataire::fGetSlug();
		$args['posts_per_page'] = 10000;
		$my_posts = get_posts( $args );

		$i = 0;
		if ( $my_posts ) 
		{

        		foreach ( $my_posts as $post ) : 

	        					
	        		$tmpPresta       = new cPrestataire( ['ID' => $post->ID] );

        			//echo "<br>--------<br>Remove pour ".$post->ID." all, il y avait <br>";
        			//print_r($tmpPresta->getTabServices());

	                	$tmpPresta->resetAllServices();
        			//echo "<br> et maintenant :<br>";
        			//print_r($tmpPresta->getTabServices());

        		endforeach;
    		}

 /*******************************************
 **
 ** RECUP DATAS
 **
 ********************************************/
	  	
		$args = [];
		$args['post_type']      = CPT_Service::fGetSlug();
		$args['posts_per_page'] = 10000;
	// 	$args['meta_query'] = array(
             //                'relation' => 'AND',
             //                 array(
             //                        'key' => 'centreOfUser',
             //                        'value' => $tabcentre , //$custom['centreOfUser']
             //                        'compare'   => 'IN'
             //                 ),
             //                  'query_one' => array(
             //                         'key' => 'nhOldCode',
	// 							     'compare' => 'EXISTS' // this should work...

             //                 ),
             //                 'query_two' => array(
             //                        'key' => 'retraiteAfterMigrationDatasSimples',
	// 							     'compare' => 'NOT EXISTS' // this should work...

             //                  ),
             // //                 'query_three' => array(
             // //                        'key' => 'rattrapage',
             // //                        'value' => '1',
	// 							     // 'compare' => '=' // this should work...

             // //                  ),
             //             );

		$my_posts = get_posts( $args );

		$i = 0;
		if ( $my_posts ) 
		{

        		foreach ( $my_posts as $post ) : 
	        		$custom = get_post_custom($post->ID);

	        		$lePrestaID = $custom["idPrestataire"][0];

	        		if (isset($lePrestaID ) && $lePrestaID  > 0)
	        		{
	        			echo $i++.' - '.$post->ID." - ".$lePrestaID ."<br>";
	        		}
					
	        		$tmpPresta       = new cPrestataire( ['ID' => $lePrestaID] );
	                	$tmpPresta->attacheService( $post->ID );

        		endforeach;
    		}
		
?>