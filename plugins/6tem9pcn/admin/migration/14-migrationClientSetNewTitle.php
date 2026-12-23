<?php
  	require_once('../../../../../wp-load.php');
     setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');
 /*******************************************
 **
 ** RECUP DATAS
 **
 ********************************************/
   //  $limoux 		= 392476;
    // $narbonne 	= 392475;
    // $carcassonne = 392477;
    // $epinal 		= 392482 
    // $deauville 	= 529256;
    $centreOfUserDeLaMigration = $limoux;  

	$args = [];
    $args['post_type']      = CPT_CLIENT::fGetSlug();
    $args['posts_per_page'] = 70000;
    $args['post_status'] = array('draft','publish','pending','future');
    $args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => $centreOfUserDeLaMigration , //$custom['centreOfUser']
                                'compare'   => '='
                         ),
                         array(
                                'key' => 'migrationClientSetNewTitle',
                                'compare'   => 'NOT EXISTS'
                         ),
                     );

    $my_posts = get_posts( $args );
    
    $i = 0;
    if ( $my_posts ) 
    {
        foreach ( $my_posts as $post ) : 
            //$LeClient = new UnClientCentre($post->ID);
            $nvTitle = $centreOfUserDeLaMigration.'-'.$post->post_title;

            echo $i++. ' ------ client : '.$post->ID.' ---- Old Title : '.$post->post_title.' ------ New Title : '. $nvTitle."\n";

            $tab = array(
                            'post_type'     => CPT_CLIENT::fGetSlug(),
                            'post_title'    => $nvTitle,
                        );
            $tab['ID'] = $post->ID;
            $retourInsert = wp_update_post( $tab );

            // juste une fois parce que l'on avait oublie ce champ
            update_post_meta($post->ID , 'migrationClientSetNewTitle',"1" );
        endforeach;
    }
    else echo "rien";

	

?>