<?php
  	require_once('../../../../../wp-load.php');
    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');
 /*******************************************
 **
 ** RECUP DATAS
 ** dans le logiciel actuel il y avoir les valeurs
 ** sans virgules, il faut tout retraiter
 **
 ********************************************/
// 392475 = narbonne
// 392477 = carcassonne 
    // 392482 = epinal
// 529256 = deauville
    //$deauville = 529256;
   // $portet = 392478;
   //$pamiers = 392479;
    $castres = 392480;
    $centreOfUserDeLaMigration = array($castres);   
    
    
	  	
	// ON MODIFIE TOUS LES RDVs maintenant
	$args = [];
	$args['post_type']      = CPT_RDV::fGetSlug();
	$args['posts_per_page'] = 100000;
	$args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' =>$centreOfUserDeLaMigration , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         'query_two' => array(
                                'key' => 'fromNH',
                                'value' => '1',
							    'compare' => '=' // this should work...
                          ),
                         array(
                                'key' => 'migrationRecalculMesure',
                                'compare'   => 'NOT EXISTS'
                         ),
                     );

	$my_rdvs = get_posts( $args );

	$i = 0;
	if ( $my_rdvs ) 
	{
    	foreach ( $my_rdvs as $post ) : 
    		
            // ----------------------------------------
            $taille  = (int)get_post_meta($post->ID , 'taille', true);
            $taille = $taille/10;
            update_post_meta($post->ID , 'taille'      ,$taille );
            // ----------------------------------------
            $poids  = (int)get_post_meta($post->ID , 'poids', true);
            $poids = $poids/1000;
            update_post_meta($post->ID , 'poids'      ,$poids );
            // ----------------------------------------
            $tourTaille  = (int)get_post_meta($post->ID , 'tourTaille', true);
            $tourTaille = $tourTaille/10;
            update_post_meta($post->ID , 'tourTaille'      ,$tourTaille );
            // ----------------------------------------
            $tourVentre  = (int)get_post_meta($post->ID , 'tourVentre', true);
            $tourVentre = $tourVentre/10;
            update_post_meta($post->ID , 'tourVentre'      ,$tourVentre );
            // ----------------------------------------
            $tourHanche  = (int)get_post_meta($post->ID , 'tourHanche', true);
            $tourHanche = $tourHanche/10;
            update_post_meta($post->ID , 'tourHanche'      ,$tourHanche );
            // ----------------------------------------
            $tourCuisseDroite  = (int)get_post_meta($post->ID , 'tourCuisseDroite', true);
            $tourCuisseDroite = $tourCuisseDroite/10;
            update_post_meta($post->ID , 'tourCuisseDroite'      ,$tourCuisseDroite );
            // ----------------------------------------
            $poidsObjectif  = (int)get_post_meta($post->ID , 'poidsObjectif', true);
            $poidsObjectif = $poidsObjectif/1000;
            update_post_meta($post->ID , 'poidsObjectif'      ,$poidsObjectif );
            // ----------------------------------------
            $mg  = (int)get_post_meta($post->ID , 'masseGraisseuse', true);
            $newMG =   ((int)$mg)/1000 ;
            update_post_meta($post->ID , 'masseGraisseuse', round((float)$newMG,2) );
            // ----------------------------------------
            $masseGraisseuseKg  = (int)get_post_meta($post->ID , 'masseGraisseuseKg', true);
            $masseGraisseuseKg = $masseGraisseuseKg/1000;
            update_post_meta($post->ID , 'masseGraisseuseKg'      ,$masseGraisseuseKg );
            // ----------------------------------------
            $masseGraisseuseKgAPerdre  = (int)get_post_meta($post->ID , 'masseGraisseuseKgAPerdre', true);
            $masseGraisseuseKgAPerdre = $masseGraisseuseKgAPerdre/1000;
            update_post_meta($post->ID , 'masseGraisseuseKgAPerdre'      ,$masseGraisseuseKgAPerdre );
            // ----------------------------------------
            $masseNonGrasseKg  = (int)get_post_meta($post->ID , 'masseNonGrasseKg', true);
            $masseNonGrasseKg = $masseNonGrasseKg/1000;
            update_post_meta($post->ID , 'masseNonGrasseKg'      ,$masseNonGrasseKg );
            // ----------------------------------------
            $masseEauKg  = (int)get_post_meta($post->ID , 'masseEauKg', true);
            $masseEauKg = $masseEauKg/1000;
             update_post_meta($post->ID , 'masseEauKg'      ,$masseEauKg );
            // ----------------------------------------
            $excendenteau  = (int)get_post_meta($post->ID , 'excedent-eau', true);
            $excendenteau = $excendenteau/1000;
            update_post_meta($post->ID , 'excedent-eau'      ,$excendenteau );
            
            echo $i++. ' ------ rdv : '.$post->ID.' ---- tmpTaille :'.$taille.' ----- poids : '.$poids.' ----- tourTaille : '.$tourTaille.' ----- tourVentre : '.$tourVentre."\n";

            
                // echo $rdvTimestamp.'<br>';
                // taille /10
                // poids /1000 
                // tourTaille /10
                // tourVentre /10
                // tourHanche /10
                // tourCuisseDroite /10
                // poidsObjectif /1000
                // masseGraisseuseKg/1000
                // masseGraisseuseKgAPerdre/1000
                // masseNonGrasseKg/1000
                // masseEauKg/1000

            update_post_meta($post->ID , 'migrationRecalculMesure'      ,1 );
            


    	endforeach;
	}

