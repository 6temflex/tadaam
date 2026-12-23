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
                                'key' => 'nhOldCode',
                                //'value' => '1',
                                'compare' => 'EXISTS' // this should work...

                          ),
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
//print_r($tab_correspondance);
	  	
	$args = [];
	$args['post_type']      = CPT_RDV::fGetSlug();
	$args['posts_per_page'] = 7000000;
    $args['post_status'] = array('future','publish');
	$args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => $centreOfUserDeLaMigration , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         'query_one' => array(
                                'key' => 'migrationFutureRdv',
                                'value' => 0,
							    'compare' => '=' // this should work...
                          ),
                         'query_two' => array(
                                'key' => 'tmpPatient',
                                
                                'compare' => 'EXISTS' // this should work...
                          ),
                          
                     );

	$my_rdvs = get_posts( $args );
    //print_r($my_rdvs);

	$i = 0;
	if ( $my_rdvs ) 
	{

    	foreach ( $my_rdvs as $post ) : 
            $tmpPatient  = get_post_meta($post->ID , 'tmpPatient', true);
            echo $i++. ' ------ rdv : '.$post->ID.' ---- cliNH : '.$tmpPatient.' ------ cli : '.$tab_correspondance[$tmpPatient]." - ";

            // update de tous les meta key rdvPatient-prov ayant cette valeur (sans les espaces)
            update_post_meta($post->ID , 'rdvPatient',$tab_correspondance[$tmpPatient] );

            $tmpDate  = get_post_meta($post->ID , 'tmpDate', true);
            $dFin = new Datetime($tmpDate);

            $rdvTimestamp = $dFin->format('U');
            $rdvDatePrise = date("d/m/Y",$rdvTimestamp);
            $rdvTimePrise = date("H:i", $rdvTimestamp);
            $rdvDate = $rdvDatePrise;
            $rdvTime = $rdvTimePrise;

            echo $rdvTimestamp.' - ';
            echo $rdvDatePrise.' - ';
            echo $rdvTimePrise.'\n';



                $tmpType  = get_post_meta($post->ID , 'typeProvisoire', true);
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
                echo "---- oldType = ".$tmpType." ---- TP : ".$typePrincipal." ---- TS : ".$typeSecondaire." \n";
                update_post_meta($post->ID , 'rdvTimestamp' ,$rdvTimestamp );
                update_post_meta($post->ID , 'rdvDatePrise' ,$rdvDatePrise );
                update_post_meta($post->ID , 'rdvTimePrise' ,$rdvTimePrise );
                update_post_meta($post->ID , 'rdvDate'      ,$rdvDate );
                update_post_meta($post->ID , 'rdvTime'      ,$rdvTime );
                update_post_meta($post->ID , 'typePrincipal'      ,$typePrincipal );
                update_post_meta($post->ID , 'typeSecondaire'      ,$typeSecondaire );
             
                update_post_meta($post->ID , 'migrationFutureRdv'      ,1);

        endforeach;
	}
	
	