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
    $centreOfUserDeLaMigration = array($castres);       
    
   

// ici table de correspondance des pathologies

$tabCorresp  =  array
                (
                    // A => addictions
                    'A1' => 'toxicologie-autres',
                    'A2' => 'toxicologie-autres',
                    'A3' => 'toxicologie-tabac',
                    'A4' => 'toxicologie-sucre',
                    'A5' => 'toxicologie-alcool',
                    'A6' => 'toxicologie-chocolat',
                    'A7' => 'toxicologie-eau',
                    'A8' => 'toxicologie-soda',
                    'A9' => 'toxicologie-cafe',
                    
                    // B => ANTECEDENTS
                    'B2' => 'antecedents-autres',
                    'B1' => 'antecedents-cholesterol',
                    'B3' => 'antecedents-HTA',
                    'B5' => 'antecedents-surpoids',
                    'B6' => 'antecedents-diabete',
                    'B4' => 'antecedents-thyroide',
                    'B7' => 'antecedents-cardio',

                    // C => ALLERGIES
                    'C2' => 'allergies-autres',
                    'C3' => 'allergies-acariens',
                    'C4' => 'allergies-Lait',
                    'C5' => 'allergies-plumes',
                    'C6' => 'allergies-pollenalimentaire',
                    'C7' => 'allergies-chat',
                    'C8' => 'allergies-soleil',
                    'C9' => 'allergies-iode',
                    'C10' => 'allergies-alimentaire',
                    'C11' => 'allergies-gramines',
                    'C12' => 'allergies-kiwi',
                    'C13' => 'allergies-latex',
                    'C14' => 'allergies-fruitsmer',
                    'C15' => 'allergies-aspartame',
                    'C16' => 'allergies-ananas',
                    'C17' => 'allergies-lactose',
                    'C18' => 'allergies-rhumefoin',
                    'C19' => 'allergies-gluten',
                    'C20' => 'allergies-pomme',
                    'C21' => 'allergies-pollenambiant',

                    // D => ANALYSES
                    'D2' => 'analyses-autres',
                    'D3' => 'analyses-gamma',
                    'D4' => 'analyses-anemie',
                    'D5' => 'analyses-triglycerides',
                    'D6' => 'analyses-cholesterol',
                    'D7' => 'analyses-thyroide',
                    'D8' => 'analyses-glycemie',

                    // E => PHYSIOLOGIES
                    'E1' => 'physiologie-autres',
                    'E2' => 'physiologie-intestin',
                    'E3' => 'physiologie-circulatoire',
                    'E4' => 'physiologie-osseux',
                    'E5' => 'physiologie-digestif',
                    'E6' => 'physiologie-diuerese',
                    'E7' => 'physiologie-hormonal',

                    // F => PSYCHOSOCIAL
                    'F1' => 'psychosocial-autres',
                    'F2' => 'psychosocial-stress',
                    'F3' => 'psychosocial-sommeil',
                    'F4' => 'psychosocial-grignotage',
                    'F5' => 'psychosocial-activite',
                    'F6' => 'psychosocial-troubles',
                    'F7' => 'psychosocial-appetence',
                    'F8' => 'psychosocial-horsdomicile',
                    'F9' => 'psychosocial-irregularite',

                    // G => PATHOLOGIES
                    'G2' => 'pathologie-autres',
                    'G3' => 'pathologie-asthme',
                    'G8' => 'pathologie-hypothyroidie',
                    'G9' => 'pathologie-did',
                    'G10' => 'pathologie-hta',
                    'G11' => 'pathologie-diverticulose',
                    'G12' => 'pathologie-insufrenale',
                    'G13' => 'pathologie-cancerhormodependant',
                    'G14' => 'pathologie-cirrhose',
                    'G15' => 'pathologie-hepatitea',
                    'G16' => 'pathologie-hepatiteb',
                    'G17' => 'pathologie-hepatitec',
                    'G18' => 'pathologie-ascite',
                    'G19' => 'pathologie-steatosehepa',
                    'G20' => 'pathologie-polykystosehepatique',
                    'G21' => 'pathologie-insuhepatique',
                    'G22' => 'pathologie-polykystosere',
                    'G23' => 'pathologie-pyelonephrite',
                    'G24' => 'pathologie-lithiaseren',
                    'G25' => 'pathologie-scleroseplaque',
                    'G26' => 'pathologie-dnid',
                    'G27' => 'pathologie-diabeteii',
                    'G28' => 'pathologie-ulceregas',
                    'G29' => 'pathologie-resectionvesicule',
                    'G30' => 'pathologie-goutte',
                    'G31' => 'pathologie-colite',
                    'G32' => 'pathologie-chron',
                    'G33' => 'pathologie-rectocolitehemo',
                    'G34' => 'pathologie-Hypercholes',
                    'G35' => 'pathologie-insuffisancecardiaque',
                    'G36' => 'pathologie-infarctus',
                    'G37' => 'pathologie-endocardite',
                    'G38' => 'pathologie-valvulopathies',
                    'G39' => 'pathologie-pericardite',
                    'G40' => 'pathologie-herniehiatale',
                    'G41' => 'pathologie-parkinson',
                    'G42' => 'pathologie-charcot',
                    'G43' => 'pathologie-dialyse',
                    'G44' => 'pathologie-colopathie',
                    'G45' => 'pathologie-hemorroides',
                    'G46' => 'pathologie-pneumopathie',
                    'G47' => 'pathologie-spondylarthrite',
                    'G48' => 'pathologie-algodystrophe',
                    'G49' => 'pathologie-polyarthriteruma',
                    'G50' => 'pathologie-pacemaker',
                    'G51' => 'pathologie-purpura',
                    'G52' => 'pathologie-epilepsie',
                    'G53' => 'pathologie-gastrite',
                    'G54' => 'pathologie-lithiase',
                    'G55' => 'pathologie-pancreatiteaig',
                    'G56' => 'pathologie-pancreatitechro',
                    'G57' => 'pathologie-hashimoto',
                    'G58' => 'pathologie-souffle',
                    'G59' => 'pathologie-arthrose',
                    'G60' => 'pathologie-avc',
                    'G61' => 'pathologie-displasie',
                    'G62' => 'pathologie-gastrectomie',
                    'G63' => 'pathologie-bypass',
                    'G64' => 'pathologie-anneau',
                    'G65' => 'pathologie-megacolon',
                    'G66' => 'pathologie-sida',
                    'G67' => 'pathologie-psoriasis',
                    'G68' => 'pathologie-hematocromatose',
                    'G69' => 'pathologie-resection',
                    'G70' => 'pathologie-oedeme',
                    'G71' => 'pathologie-hyperthy',
                    'G72' => 'pathologie-raynaud',
                    'G73' => 'pathologie-bpco',
                    'G74' => 'pathologie-angor',
                    'G75' => 'pathologie-bradycardie',
                    'G76' => 'pathologie-ventriculaire',
                    'G77' => 'pathologie-basedow',
                    'G78' => 'pathologie-lyme',
                    'G79' => 'pathologie-verneuil',
                    'G80' => 'pathologie-horton',
                    'G81' => 'pathologie-lupus',
                    'G82' => 'pathologie-periarterite',
                    'G83' => 'pathologie-sclerodermie',
                    'G84' => 'pathologie-berget',
                    'G85' => 'pathologie-bouveret',
                    'G86' => 'pathologie-goitre',
                    'G87' => 'pathologie-wilson',
                    'G88' => 'pathologie-insusurre',
                    'G89' => 'pathologie-myasthenie',
                    'G91' => 'pathologie-dermatite',
                    'G92' => 'pathologie-greffe',
                    'G93' => 'pathologie-cancerencours',
                    'G94' => 'pathologie-antecancer',
                    'G95' => 'pathologie-phlebite',
                    'G96' => 'pathologie-thrombose',
                    'G97' => 'pathologie-embolie',
                    'G98' => 'pathologie-ichemie',
                    'G99' => 'pathologie-autres',
                    'G100' => 'pathologie-meniere',
                    'G101' => 'pathologie-osteoporose',
                    'G102' => 'pathologie-depresson',
                    'G103' => 'pathologie-goujerot',
                    'G104' => 'pathologie-cardio-vasc',
                    'G105' => 'pathologie-demarchegrossesse',
                    'G106' => 'pathologie-intogluten',
                    'G107' => 'pathologie-intolactose',
                   
                    
                    
                    

                    //...
                );

    // SELECTIONNER TOUS LES champs de la base provisoire des pathos
    global $wpdb;
    $myrows = $wpdb->get_results( "SELECT nhOldCode, codePatho, commentaires FROM _migration_pathologies" );


    // Pour chaque ligne
    foreach ( $myrows as $aRow ) 
    {
        echo 'old : '.$aRow->nhOldCode.' -- codePatho : '.$aRow->codePatho;
        // ---------------------------------------------------
        // on ne fait que si on trouve une correspondance
        // ---------------------------------------------------
        if ( isset($tabCorresp[$aRow->codePatho]) && ($tabCorresp[$aRow->codePatho] != '' ))
        {
            $laPathologieCorrespondante = $tabCorresp[$aRow->codePatho];
            // ---------------------------------------------------
            // récupérer le client en fonction de son NHOLDCODE
            // ---------------------------------------------------
            $args = [];
            $args['post_type']      = CPT_CLIENT::fGetSlug();
            $args['posts_per_page'] = 1;
            $args['meta_query'] = array(
                                'relation' => 'AND',
                                 array(
                                        'key' => 'centreOfUser',
                                        'value' => $centreOfUserDeLaMigration , //$custom['centreOfUser']
                                        'compare'   => 'IN'
                                 ),
                                 'query_two' => array(
                                        'key' => 'nhOldCode',
                                        'value' => $aRow->nhOldCode,
                                        'compare' => '=' // this should work...

                                  ),
                             );
            $my_clis = get_posts( $args );
            // ---------------------------------------------------
            // SI ON A UN CLIENT
            // ---------------------------------------------------
            if ( $my_clis ) 
            {
                foreach ( $my_clis as $aCli ) 
                {
                    // provisoire on met la diet author
                    
                    // $arg = array(
                    //     'ID' => $aCli->ID,
                    //     'post_author' => 199491,
                    // );
                    // wp_update_post( $arg );

                    echo ' -- cliID : '.$aCli->ID.' -- corresp : '.$laPathologieCorrespondante ;
                    // ---------------------------------------------------
                    // récupérer son custom       
                    // ---------------------------------------------------
                    $custom = get_post_custom($aCli->ID); 
                    // ---------------------------------------------------
                    // lui ajouter la pathologie
                    // ---------------------------------------------------
                    add_post_meta($aCli->ID , 'pathologies' , $laPathologieCorrespondante );
                    echo ' => MAJ PATHO';
                    // ---------------------------------------------------
                    // récupérer le pahotContent
                    // ---------------------------------------------------
                    $paContent  =[];
                    if ( metadata_exists('post', $aCli->ID, 'pathologiesContent') ) 
                    {
                        $paContent = get_post_meta($aCli->ID, 'pathologiesContent', true);
                    }
                    $paContent[$laPathologieCorrespondante] = $aRow->commentaires  ;
                    update_post_meta($aCli->ID, 'pathologiesContent' , $paContent);
                    echo ' => MAJ PATHOCONTENT';

                    // ---------------------------------------------------
                    // son dernier rdv lui ajouter la patho
                    // son dernier rdv ajouter le pathoContent
                    // ---------------------------------------------------
                    if ( isset($custom['lastRDV'][0]) && ($custom['lastRDV'][0] != '' ))
                    {
                        echo ' => MAJ LAST RDV : '.$custom['lastRDV'][0];    
                        add_post_meta($custom['lastRDV'][0] , 'pathologies' , $laPathologieCorrespondante );
                        update_post_meta($custom['lastRDV'][0], 'pathologiesContent' , $paContent);
                    }
                    

                } 
            }
        }
        echo "\n";
        
    //din de ligne
    }


	