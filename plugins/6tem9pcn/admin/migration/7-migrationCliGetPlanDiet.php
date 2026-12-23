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
    $centreOfUserDeLaMigration = array($castres);   
      	
	$args = [];
	$args['post_type']      = CPT_CLIENT::fGetSlug();
	$args['posts_per_page'] = 10000;
	$args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => $centreOfUserDeLaMigration , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         'query_two' => array(
                                'key' => 'migrationDesPlansDiet',
                                
							    'compare' => 'NOT EXISTS' // this should work...
                          ),
                     );

	$my_posts = get_posts( $args );

	$i = 0;
	if ( $my_posts ) 
	{
    	foreach ( $my_posts as $post ) : 
            $LeCLIENT   = new UnClientCentre( ['post' => $post ] );
            // LES VALEURS
            $planDietID         = get_post_meta($post->ID , 'planDiet', true);
            $planDietProvNH     = get_post_meta($post->ID , 'planDietProvNH', true);
            $lastRdvID          = get_post_meta($post->ID , 'lastRDV', true);
            // ----------------------------------------------------------------------
            // D'abord le client on va créer son planDietContent
            // ----------------------------------------------------------------------
            $tab                = array( $planDietID => $planDietProvNH);
            update_post_meta($post->ID , 'planDietContent' , $tab);

            // ----------------------------------------------------------------------
            // ON VA CREER LE LAST RDV s'il n'existe pas
            // ----------------------------------------------------------------------
            if (!isset($lastRdvID) || ($lastRdvID == '')) $lastRdvID = reset($LeCLIENT->getTabHistoryRDVReverse()) ;
            if ($lastRdvID != '')
            {
                update_post_meta($lastRdvID , 'planDiet', $planDietID );
                update_post_meta($lastRdvID , 'planDietContent' , $tab);
            }

            // ----------------------------------------------------------------------
            // AU LAST RDV ON CREE PLAN DIET
            // ----------------------------------------------------------------------

			
            echo $i++.'<br>cli : '.$LeCLIENT->ID().' ---- lastRDV : '.$lastRdvID."\n";
        	//echo $nhID."<br>";
        	update_post_meta($post->ID , 'migrationDesPlansDiet' , 1);
    	endforeach;
	}
	
	