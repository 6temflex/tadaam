<?php
  	require_once('../../../../../wp-load.php');
 setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
date_default_timezone_set('Europe/Paris');
$debut = new Datetime("now");

 /*******************************************
 **
 ** RECUP DATAS
 **
 ********************************************/
// ON MODIFIE TOUS LES RDVs maintenant
    //$pamiers = 392479;
    $castres = 392480;
    $centreOfUserDeLaMigration = array($castres);  ;//array(392476,392475);//
    $args = [];
    $args['post_type']      = CPT_RDV::fGetSlug();
    $args['posts_per_page'] = 4000;
    $args['post_status'] = array('draft','publish','pending','future');
    $args['meta_query'] = array(
                        'relation' => 'AND',
                         array(
                                'key' => 'centreOfUser',
                                'value' => $centreOfUserDeLaMigration , //$custom['centreOfUser']
                                'compare'   => 'IN'
                         ),
                         // 'query_two' => array(
                         //        'key' => 'fromNH',
                         //        'value' => '1',
                         //        'compare' => '=' // this should work...
                         //  ),
                         array(
                                'key' => 'migrationRdvChangeTitle',
                                'compare'   => 'NOT EXISTS'
                         ),
                     );

    $my_rdvs = get_posts( $args );
    
    $i = 0;
    if ( $my_rdvs ) 
    {
        foreach ( $my_rdvs as $post ) : 

            $customRdv      = get_post_custom($post->ID);

            $nvTitle = $customRdv['centreOfUser'][0].' - '.$post->post_title;
            $nvDate = date('Y-m-d H:i:s', $customRdv['rdvTimestamp'][0]);
            

            echo $i++. ' ------ rdv : '.$post->ID.' ---- Nv Title : '.$nvTitle.' ------ NvDate : '. $nvDate."\n";

            $tabFiche = array(
                            'post_type'     => CPT_RDV::fGetSlug(),
                            //'post_title'    => $nvTitle,
                            'post_date'     => $nvDate,
                            
                        );
            $tabFiche['ID'] = $post->ID;
            $retourInsert = wp_update_post( $tabFiche );
            



            // juste une fois parce que l'on avait oublie ce champ
           update_post_meta($post->ID , 'migrationRdvChangeTitle',"1" );
        endforeach;
    }

echo "------------------------------"."\n";
echo "Debut : ".date('d-m-Y H:i:s', $debut->format('U') )."\n";
echo "Fin   : ".date('d-m-Y H:i:s', strtotime('now') )."\n";
echo "RDV TOTAL : ".$i."\n";
echo "------------------------------"."\n";

	