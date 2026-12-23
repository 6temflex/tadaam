<?php
  	require_once('../../../../../wp-load.php');
    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');
 
if (!function_exists('array_key_first')) {
    function array_key_first(array $arr) {
        foreach($arr as $key => $unused) {
            return $key;
        }
        return NULL;
    }
}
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
    
    
	  	
	//print_r($tab_correspondance);

	// ON MODIFIE TOUS LES RDVs maintenant
	$args = [];
	$args['post_type']      = CPT_CLIENT::fGetSlug();
	$args['posts_per_page'] = 100000;
	$args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => $centreOfUserDeLaMigration , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         'query_two' => array(
                                'key' => 'nhOldCode',
                                //'value' => '1',
							    'compare' => 'EXISTS' // this should work...
                          ),
                         array(
                                'key' => 'migrationGetInitMesures',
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
            $tmpTabRdv = $tmpCli->getTabHistoryRDVReverse();

            $lastRdv = '';
            if (is_array($tmpTabRdv)) $lastRDVID = reset($tmpTabRdv);
            
            echo  $i++.' ----- client :'.$post->ID . ' ------ lastRdv : '.$lastRDVID;
            update_post_meta( $post->ID, 'lastRDV', $lastRDVID);
             
           
            // poids_initial
            // poids_objectif
            // taille
            // poids
            // tourTaille
            // tourVentre
            // tourHanche
            // tourCuisseDroite
            // tourBrasDroite
            // masseGraisseuse
            $datasAFaire = array('poidsObjectif','taille','poids','tourTaille','tourVentre','tourHanche','tourCuisseDroite','masseGraisseuse');

            // on recupere le tableau de ses rdv historyRDV
            foreach ($datasAFaire as $key => $unedata) 
            {
                # code...
                $tmp = '';
                if ( metadata_exists('post', $lastRDVID, $unedata) ) 
                {
                    $tmp = get_post_meta($lastRDVID, $unedata, true);
                }

                echo  ' ----- '.$unedata.' : '.$tmp ;
                // on met a jour le client
                update_post_meta($post->ID , $unedata      ,$tmp );
            }

            // pour le poids initial
            $firstRdv = '';
            if (is_array($tmpTabRdv)) $firstRDVID = end($tmpTabRdv);
            $tmp = '';
                if ( metadata_exists('post', $firstRDVID, 'poids') ) 
                {
                    $tmp = get_post_meta($firstRDVID, 'poids', true);
                }

                echo  ' ----- poidsInitial : '.$tmp ;
                print_r([]);
                // on met a jour le client
                update_post_meta($post->ID , 'poids_initial'      ,$tmp );

            // Pour dire qu'on ne retraitera plus ce rdv
            update_post_meta($post->ID , 'migrationGetInitMesures'      ,1 );


    	endforeach;
	}

