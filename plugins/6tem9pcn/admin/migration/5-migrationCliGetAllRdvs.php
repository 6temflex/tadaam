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
// 529256 = deauville
    //$deauville = 529256;
    //$portet = 392478;
    //$pamiers = 392479;
    $castres = 392480;
    $centreOfUserDeLaMigration = array($castres);    
    
    
	  	
	//print_r($tab_correspondance);

	// ON MODIFIE TOUS LES RDVs maintenant
	$args = [];
	$args['post_type']      = CPT_RDV::fGetSlug();
	$args['posts_per_page'] = 100000;
	$args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => $centreOfUserDeLaMigration , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         'query_two' => array(
                                'key' => 'fromNH',
                                'value' => '1',
							    'compare' => '=' // this should work...
                          ),
                         array(
                                'key' => 'migrationGetAllRdvs',
                                'compare'   => 'NOT EXISTS'
                         ),
                     );

	$my_rdvs = get_posts( $args );

	$i = 0;
	if ( $my_rdvs ) 
	{
        // pour chaque rdv
    	foreach ( $my_rdvs as $post ) : 
    		
            // on récupère le client rdvPatient
            $lecliid = get_post_meta($post->ID , 'rdvPatient' , true);
            //echo $post->ID.'<br>';
            if (isset($lecliid) && ($lecliid != '') )
            {                

                // on récupere le rdvTimestamp
                $rdvTimestamp = get_post_meta($post->ID , 'rdvTimestamp' , true);

                // on recupere le tableau de ses rdv historyRDV
                $historyRDV = [];
                if ( metadata_exists('post', $lecliid, 'historyRDV') ) 
                {
                    $historyRDV = maybe_unserialize(get_post_meta($lecliid, 'historyRDV', true));
                }
                $historyRDV[$rdvTimestamp] = $post->ID;
                ksort($historyRDV);
                echo  $i++.' ----- rdv :'.$post->ID . ' ------ cli : '.$lecliid.' --- time : '.$rdvTimestamp;
                print_r($historyRDV);
                 
                update_post_meta($lecliid , 'historyRDV'      ,$historyRDV );
                
                
                $tabCourbesAFaire = array('courbePoids','courbeIMC','courbeTourTaille','courbeTourVentre','courbeTourHanche','courbeTourCuisseDroite','courbeMasseGraisseuse','courbeTension');
                $tabValeurs = array('poids','IMC','tourTaille','tourVentre','tourHanche','tourCuisseDroite','masseGraisseuse','tension');
                // courbePoids
                // courbeIMC
                // courbeTourTaille
                // courbeTourVentre
                // courbeTourHanche
                // courbeTourCuisseDroite
                // courbeBrasDroite
                // courbeMasseGraisseuse
                // courbeTension
                // on recupere le tableau de ses rdv historyRDV
                foreach ($tabCourbesAFaire as $key => $unecourbe) 
                {
                    # code...
                    $tmp = [];
                    if ( metadata_exists('post', $lecliid, $unecourbe/*'courbePoids'*/) ) 
                    {
                        $tmp = maybe_unserialize(get_post_meta($lecliid, $unecourbe, true));
                    }
                    $val = get_post_meta($post->ID , $tabValeurs[$key] /*'poids'*/ , true);
                    $tmp[$rdvTimestamp] = $val;
                    ksort($tmp);

                    update_post_meta($lecliid , $unecourbe      ,$tmp );
                }
                //print_r($tmp);

                // Pour dire qu'on ne retraitera plus ce rdv
            }
            update_post_meta($post->ID , 'migrationGetAllRdvs'      ,1 );


    	endforeach;
	}

