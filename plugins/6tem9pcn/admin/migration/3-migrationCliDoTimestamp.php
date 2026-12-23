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
                                'key' => 'rdvTimestamp',
                                'compare'   => 'NOT EXISTS'
                         ),
                     );

	$my_rdvs = get_posts( $args );

	$i = 0;
	if ( $my_rdvs ) 
	{
    	foreach ( $my_rdvs as $post ) : 
    		$rdvDateVisite_prov  = get_post_meta($post->ID , 'rdvDateVisite-prov', true);


            if (isset($rdvDateVisite_prov) && $rdvDateVisite_prov !='')
            {
                $dFin = new Datetime($rdvDateVisite_prov);

            	echo $i++. ' ------ rdv : '.$post->ID.' ---- date :'.$rdvDateVisite_prov.' ----- time : '.$dFin->format('U');

                $rdvTimestamp = $dFin->format('U');
                $rdvDatePrise = date("d/m/Y",$rdvTimestamp);
                $rdvTimePrise = date("H:i", $rdvTimestamp);
                $rdvDate = $rdvDatePrise;
                $rdvTime = $rdvTimePrise;

                // echo $rdvTimestamp.' -- ';
                // echo $rdvDatePrise.' -- ';
                // echo $rdvTimePrise.' -- ';
                update_post_meta($post->ID , 'rdvTimestamp' ,$rdvTimestamp );
                update_post_meta($post->ID , 'rdvDatePrise' ,$rdvDatePrise );
                update_post_meta($post->ID , 'rdvTimePrise' ,$rdvTimePrise );
                update_post_meta($post->ID , 'rdvDate'      ,$rdvDate );
                update_post_meta($post->ID , 'rdvTime'      ,$rdvTime );
                update_post_meta($post->ID , 'timestampDebut' ,$rdvTimestamp );

                $tmpType  = get_post_meta($post->ID , 'type-visite-NH', true);
                switch ($tmpType) 
                {
                    case 'E': // ENFANT
                        $typePrincipal  = 'enfant';
                        $typeSecondaire = 'suivi';
                        
                        break;
                    case 'RRT': // RETOUR
                        $typePrincipal  = 'poids' ;
                        $typeSecondaire = 'retour';
                        break;
                    case 'RS': // STABILISATION
                        $typePrincipal  = 'poids' ;
                        $typeSecondaire = 'stabilisation';
                        break;
                    case 'RP': // NOUVEAU
                        $typePrincipal  = 'poids' ;
                        $typeSecondaire = 'premiere';
                        break;
                    case 'A': // SPECIFIQUE
                        $typePrincipal  =  'specifique';
                        $typeSecondaire = 'suivi';
                        break;
                    case 'RPTS': // MAINTIEN/ENTRETIEN
                        $typePrincipal  = 'poids' ;
                        $typeSecondaire = 'entretien';
                        break;
                    case 'R': // Suivi normal
                        $typePrincipal  = 'poids' ;
                        $typeSecondaire = 'suivi';
                        break;
                    
                    default:
                        $typePrincipal  = 'poids' ;
                        $typeSecondaire = 'suivi';
                        break;
                }
                echo " -- oldType = ".$tmpType." -- TP : ".$typePrincipal." -- TS : ".$typeSecondaire." \n";
                update_post_meta($post->ID , 'typePrincipal'      ,$typePrincipal );
                update_post_meta($post->ID , 'typeSecondaire'      ,$typeSecondaire );

            }


    	endforeach;
	}

