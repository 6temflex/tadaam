<?php
// Met au client un nouveau title avec le centre devant

  	require_once('../../../../../wp-load.php');
    setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
    date_default_timezone_set('Europe/Paris');
 /*******************************************
 **
 ** RECUP DATAS
 **
 ********************************************/
// ON MODIFIE TOUS LES RDVs maintenant
 //  $limoux    = 392476;
    // $narbonne  = 392475;
    // $carcassonne = 392477;
    // $epinal    = 392482 
    // $deauville   = 529256;
 // pamiers 392479
 // portet 392478
 // castres 392480

    $centreOfUserDeLaMigration = 392480;
    $args = [];
    $args['post_type']      = CPT_CLIENT::fGetSlug();
    $args['posts_per_page'] = 70000;
    $args['post_status'] = array('draft','publish','pending','future');
    $args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => array($centreOfUserDeLaMigration) , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         array(
                                'key' => 'poids_initial',
                                'compare'   => '=',
                                'value'   => ''
                         ),
                     );

    $my_posts = get_posts( $args );
    
    $i = 0;
    if ( $my_posts ) 
    {
        foreach ( $my_posts as $post ) : 
            //$LeClient = new UnClientCentre($post->ID);
            
            $p_i  = get_post_meta($post->ID , 'poids_initial', true);
            $retour = "N/A";
            $poidsDuRdv = "";
            $modifie = "non";
            if ($p_i == "")
            {
              $le_Client = new UnClientCentre(['post' => $post]);
              //print_r($le_Client);echo "\n";
              $retour = $le_Client->getretourRDVID();
              $poidsDuRdv  = get_post_meta($retour , 'poids', true);
              if ($poidsDuRdv !='' && $poidsDuRdv >0 )
              {
                $modifie = 'oui';
                update_post_meta($post->ID , 'poids_initial',$poidsDuRdv );

              }            
            }


            echo $i++. ' ------ client : '.$post->ID.' ---- poids_initial : '.$p_i.' ---- rdv retour : '.$retour.' ---- rdv poids : '.$poidsDuRdv.' ---- modifie : '.$modifie."\n";

        endforeach;
    }
    else echo "rien";

	