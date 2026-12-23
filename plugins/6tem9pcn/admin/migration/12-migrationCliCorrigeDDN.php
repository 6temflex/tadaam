<?php
  	require_once('../../../../../wp-load.php');
    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');
 
 /*******************************************
 **
 ** RECUP DATAS
 **
 ********************************************/
// 392475 = narbonne
// 392477 = carcassonne 
 // 392482 = epinal 
// 392476 = limoux
    // $deauville = 529256;
    // $portet = 392478;
    //$pamiers = 392479;
    $castres = 392480;
    $centreOfUserDeLaMigration = array($castres);    
    	
	//print_r($tab_correspondance);

	// ON MODIFIE TOUS LES RDVs maintenant
	$args = [];
	$args['post_type']      = CPT_CLIENT::fGetSlug();
	$args['posts_per_page'] = 20000;
	$args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => $centreOfUserDeLaMigration , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         //'query_two' => array(
                         //       'key' => 'nhOldCode',
                                //'value' => '1',
					//		    'compare' => 'EXISTS' // this should work...
                      //    ),
                         array(
                                'key' => 'correctionDDN',
                                'compare'   => 'NOT EXISTS'
                         ),
                         // 'query_three' => array(
                         //            'key' => 'rattrapage',
                         //             'value' => '1',
                         //             'compare' => '=' // this should work...

                         //       ),
                     );

	$my_rdvs = get_posts( $args );

	$i = 0;
	if ( $my_rdvs ) 
	{
        // pour chaque rdv
    	foreach ( $my_rdvs as $post ) : 
    		
            $tmpCli = new UnClientCentre(['post'=>$post]);
            $ddn = $tmpCli->getDDN();
           // $depuis = $tmpCli->getMembreDepuis();
            echo $tmpCli->ID().' -- ddn : '.$ddn;//.' -- depuis : '.$depuis;
//$date1 = '22/11/2013';
//$date2 = '2013-11-22';
//$motif="/^(\d{1,2}\/){2}\d{4}$/";

            $testDDN = DateTime::createFromFormat("Y-m-d", $ddn);
            //return $ && !array_sum($dt::getLastErrors());

            if ($testDDN !== false)
            {
                echo " -- ddn americaine ";            
                echo " -- newDDN : ".$testDDN->format('d/m/Y');
                update_post_meta( $tmpCli->ID() , 'ddn' ,$testDDN->format('d/m/Y') );
            }
            else
            {
                echo " -- ddn french";              
            }            

            echo "\n";

            // Pour dire qu'on ne retraitera plus ce rdv
            update_post_meta($tmpCli->ID() , 'correctionDDN'      ,1 );


    	endforeach;
	}

