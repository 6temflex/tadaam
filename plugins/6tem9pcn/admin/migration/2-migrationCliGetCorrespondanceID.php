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
//$centreOfUserDeLaMigration = 392482;	  	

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
                         'query_two' => array(
                                'key' => 'retraiteAfterMigrationDatasSimples',
                                'value' => '1',
							    'compare' => '=' // this should work...
                          ),
                             // 'query_three' => array(
                             //        'key' => 'rattrapageNB',
                             //        //'value' => '',
                             //     'compare'   => 'NOT EXISTS'
                             //  ),
                     );

	$my_posts = get_posts( $args );

	$i = 0;
	if ( $my_posts ) 
	{
		$tab_correspondance = [];
    	foreach ( $my_posts as $post ) : 
    		//$custom = get_post_custom($post->ID);
    		//echo $post->ID.' - ';
    		$i++;				
    		$nhID  = get_post_meta($post->ID , 'nhOldCode', true);
        	//echo $nhID."<br>";
        	$tab_correspondance[$nhID] = $post->ID;
    	endforeach;
	}
	
	print_r($tab_correspondance);

	// ON MODIFIE TOUS LES RDVs maintenant
	$args = [];
	$args['post_type']      = CPT_RDV::fGetSlug();
	$args['posts_per_page'] = 100000;
	$args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => $tabcentre , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         'query_two' => array(
                                'key' => 'fromNH',
                                'value' => '1',
							    'compare' => '=' // this should work...
                          ),
                         // 'query_three' => array(
                         //        'key' => 'rdvPatient',
                         //        //'value' => '',
                         //        'compare'   => 'NOT EXISTS'
                         // ),
                     );

	$my_rdvs = get_posts( $args );
    // echo "Last SQL-Query: {$my_rdvs->request}";
    // print_r($args);
    // print_r($my_rdvs);

	$i = 0;
	if ( $my_rdvs ) 
	{
    	foreach ( $my_rdvs as $post ) : 
    		$rdvPatient_prov  = get_post_meta($post->ID , 'rdvPatient-prov', true);
          

            //update_post_meta( $post->ID , 'rdvPatient-prov', $rdvPatient_prov );
        	echo $i++. ' ------ rdv : '.$post->ID.' ---- cliNH : '.$rdvPatient_prov.' ------ cli : '.$tab_correspondance[$rdvPatient_prov]."\n";


        	// update de tous les meta key rdvPatient-prov ayant cette valeur (sans les espaces)
            if ( isset($tab_correspondance[$rdvPatient_prov]) && ($tab_correspondance[$rdvPatient_prov] != '') )
            {
                update_post_meta($post->ID , 'rdvPatient',$tab_correspondance[$rdvPatient_prov] );
            }
            // update_post_meta($post->ID , 'rattrapageNB',"1" );
        	// juste une fois parce que l'on avait oublie ce champ
        	//update_post_meta($post->ID , 'centreOfUser',$centreOfUserDeLaMigration );
    	endforeach;
	}

