<?php
  	require_once('../../../../../wp-load.php');
 /*******************************************
 **
 ** DIVISE PAR 1000 LA masseG
 **
 ********************************************/
	//$centreOfUserDeLaMigration = -1;//392475;
  //$pamiers = 392479;
    $castres = 392480;
    $centreOfUserDeLaMigration = array($castres);    
    

    $args = [];
    $args['post_type']      = CPT_RDV::fGetSlug();
    $args['posts_per_page'] = 100000;
    $args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => array($centreOfUserDeLaMigration) , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         'query_two' => array(
                                'key' => 'nhOldCode',
                                //'value' => '1',
                                'compare' => 'EXISTS' // this should work...

                          ),
                         'query_two' => array(
                                'key' => 'masseGraisseuse',
                                'value' => 'NULL',
                                'compare' => '!=' // this should work...

                          ),
                         'query_three' => array(
                                'key' => 'masseGraisseuseModifiee',
                                //'value' => '1',
                                'compare' => 'NOT EXISTS' // this should work...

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
                           
            $mg  = get_post_meta($post->ID , 'masseGraisseuse', true);
            //echo $nhID."<br>";
            $tab_correspondance[$nhID] = $post->ID;
            $newMG =   ((int)$mg)/1000 ;
            echo $i++.' -- MG avant : '.$mg.' ---- MG apres :  '.round((float)$newMG,2);
            update_post_meta($post->ID , 'masseGraisseuse', round((float)$newMG,2) );
            update_post_meta($post->ID , 'masseGraisseuseModifiee', 1 );
        endforeach;
    }

        echo "\n";
        

	