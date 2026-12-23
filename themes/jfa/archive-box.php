<?php
# ---------------------------------------------------------------
# Protection 
# ---------------------------------------------------------------
include( 'admin/redirection.php' );
include( 'admin/header-admin.php' );
# ---------------------------------------------------------------
# DROITS SELON LES USERS
# ---------------------------------------------------------------
if ( !$menu_gerant ) 
{
    die(__("Nothing here"));
}
# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    
    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    $now_date   = date("Y-m-d");

?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<link href="<?php echo get_template_directory_uri(); ?>/css/mdb/css/addons/datatables.min.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/css/mdb/js/addons/datatables.min.js"></script>

<?php 

global $post;


$la_classe = "CPT_BOX";
$titlePage  = "Les Box"; //$la_classe::fGetTitleArchive();



function cc_clilist_title_filter($where, &$wp_query) 
{
    global $wpdb;
    if ( $search_term = $wp_query->get( 'cc_search_post_title' ) ) 
    {
        $where .= ' AND ' . $wpdb->posts . '.post_title LIKE \'' . $wpdb->esc_like( $search_term ) . '%\'';
    }
    return $where;
}


/*
    <div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">
        <div class="container  container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'admin/menu.php' ); ?> 
                    </div>
                    <div class="col-12 col-lg-9">
*/
?>                    
                        <div class="row zoneTitreAdmin ">
                            <div class="col-12">                              
                                <h3 class="h3-responsive float-center bold"><?php echo $titlePage; ?>
                                     <a  href="<?php echo get_home_url(); ?>/ajouter-un-box/" 
                                        class="waves-effect btn btn-amber float-right" 
                                        title="Add "
                                        >+ 
                                        <?php echo __("Créer un box","6tem9pcn");?>
                                    </a>
                                </h3>

<?php
                                # -----------------------------------------------------------------------------------------------
                                # Request 

                                global $objTerm;

                                $args = array();

                                // ---------------------------------------------------------
                                # Filter by search
                                // ---------------------------------------------------------
                                if ( isset($_GET['s']) && $_GET['s'] != '' )
                                {
                                    $search = $_GET['s'];
                                    $args['s'] = $search;
                                }
                                // ---------------------------------------------------------
                                # Filter by term
                                // ---------------------------------------------------------
                                // else if ( $term )
                                // {
                                //     $objTerm = get_term_by( 'slug', $term, get_query_var('taxonomy') );

                                //     if ( isset($objTerm->slug) )
                                //         $args[get_query_var('taxonomy')] = $objTerm->slug;

                                //     $search = '';
                                // }

                                # All the parameters for the request
                                $args['post_type']      = $la_classe::fGetSlug();
                                $args['paged']          = $paged;
                                $args['orderby']        = 'date';
                                $args['posts_per_page'] = 300;
                                $args['order']          = 'DESC';
                                // if (isset($_GET['i'])) 
                                // {
                                //     $args['tax_query'] = array( array(
                                //                     'taxonomy' => 'type',     // taxonomy name
                                //                     'field' => 'term_id',                   // term_id, slug or name
                                //                     'terms' => $_GET['i'],                  // term id, term slug or term name
                                //                 ));
                                // }

 

                                // ---------------------------------------------------------
                                // Seulement les appartements de MES CENTRES
                                // ---------------------------------------------------------
                                // $args['meta_query'] = array(
                                //     array(
                                //       'key' => 'residencePostID',
                                //       'value' => $tabMesResidences,
                                //       'compare' => 'IN'
                                //     ));

                                # Do the request
                                $queryPost = new WP_Query( $args );

                                # Pagination parameters
                                $countp = $queryPost->max_num_pages;
                                $current = ( $paged<1 ) ? 1 : $paged;
?>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-md-12 col-12 white p-1">
                                <div class="content bg-light rounded">
                                    <div class="row  mb-1" >
                                        <div class="table-responsive">
                                            <table id="mesBoxs" class="table table-striped  table-sm  table-hover">
                                                <thead>
                                                    <tr class="defaultcolorbg-private">
                                                        <th class="d-none align-middle text-center"><?php _e(''  , '6tem9pcn'); ?></th>
                                                        <th class=" align-middle text-center"><?php _e('Dimensions'  , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Box'   , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Tarifs'  , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Status'  , '6tem9pcn'); ?></th>


                                                        <th class="align-middle text-center"><?php _e('client'  , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Actions'  , '6tem9pcn'); ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody>  
<?php
                                            # ------------------------------------------------------------------
                                            # Display the posts

                                            $firstItem = $current == 1; // Special case for the first item of the list

                                            //if ( $queryPost->have_posts() )
                                            if ( $queryPost->have_posts() )
                                            {
                                                while ($queryPost->have_posts()) : $queryPost->the_post();

                                                    $lObjet = new cBox(['post' => $post]);
                                                    //echo $lObjet->_dateLiberation;  
                                                    $lastResa = $lObjet->getLastReservationID();



                                                    //805609 - 806001 - 805517
                                                    //POUR NETTOYAGE SI BESOIN
                                                    // if (get_current_user_id() == 1 && $lObjet->getNom() == "061747258")
                                                    // {
                                                    //     $lObjet->removeAllOccupants();
                                                    // }


                                                    if (is_array($lastResa) && count($lastResa) == 1)
                                                    {
                                                        $tmpResa = new cReservation(["ID" => $lastResa[0] ]);
                                                    }                                           
                                                    else  $tmpResa = [];      
?>
                                                     <tr> 
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // DIMENSIOnS BOX
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="d-none align-middle  ts-09em ">
                                                            <?php 
                                                                echo $lObjet->getM3();
                                                                
                                                            ?>
                                                        </td> 
                                                        <td class="align-middle  ts-09em ">
                                                            <?php 
                                                                printf("%02d m<exp>3</exp>" , $lObjet->getM3() );
                                                                echo '<br><span class=" badge badge-primary">'.$lObjet->getDimensionName().'</span>'; 
                                                                // echo "<br>" .  $lObjet->getLargeur() . "*" . $lObjet->getHauteur() . "*" . $lObjet->getProfondeur() . "*" ;
                                                            ?>
                                                        </td> 
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // NOM BOX / EMPLACEMENT BOX
                                                        // 
                                                        // ----------------------------------------------------
?>                                                                                                                
                                                        <td class="align-middle  ts-09em ">
                                                            <a href="<?php echo $lObjet->getPermalink(); ?>">
                                                                <?php echo $lObjet->getNom(); ?>
                                                            </a>
                                                            <br>
                                                            <?php 
                                                                // echo "R : "      . ucfirst($lObjet->getRangee()); 
                                                                // echo ", P : "    . ucfirst($lObjet->getPositionRangee()); 
                                                                // echo ", E : "    . ucfirst($lObjet->getEtage()); 
                                                            ?>
                                                        </td> 
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // TARIFS
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle  ts-09em ">
<?php 
                                                                $classpromo = ($lObjet->getPromo() > 0 ) ?  " text-decoration-line-through text-black-50 " : "";
                                                                printf('<span class="%s">%.2f €</span>'
                                                                            , $classpromo
                                                                            , $lObjet->getTTC() 
                                                                        ); 
                                                                if ($lObjet->getPromo() > 0 ) 
                                                                {
                                                                    echo " ".$lObjet->getPriceWithPromo().' € <span class="ml-05 badge rounded-pill  bg-warning">PROMO</span>';
                                                                } 
?>
                                                        </td> 

<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // Status
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle  ts-09em ">
<?php 
                                                            // provisoire pour sortir un client d'un box
//                                                             if ($lObjet->getNom() == "301489")
//                                                             {
//                                                                 $tmpClient = new cClient ( [ "ID" => 82/*$lObjet->_occupantID*/ ] );
                                                                   // $lObjet->setDateOccupation("");
                                                            //     $lObjet->setDateLiberation("");
                                                            //     delete_post_meta( $lObjet->ID(), "occupantID");
//                                                                 update_post_meta($lObjet->ID() , "dateOccupation" ,0);
//                                                                 $tmpClient->removeFromABox($lObjet->ID());
//                                                             }
 
                                                            if (!$lObjet->isOccupe()) 
                                                            {
                                                                echo '<span class="ts-08em badge rounded-pill px-05 py-05 badge-success">Est Libre</span>';
                                                            }
                                                            else
                                                            {
                                                                echo '<span class="ts-08em badge rounded-pill px-05 py-05  badge-warning">Est Occupé</span>';
                                                                $lastResa = $lObjet->getLastReservationID();
                                                                if (is_array($lastResa) && count($lastResa) == 1)
                                                                {
                                                                    if ($tmpResa->getEtatSlug() == "resiliation-en-cours")
                                                                    {
?>                                                                    
                                                                    <span class="badge 
                                                                                badge-reservation 
                                                                                rounded-pill 
                                                                                badge-danger
                                                                                "><?php echo $tmpResa->ID().$tmpResa->getEtatName().'<br>'.$tmpResa->getDateFin('d.m.Y');?></span>
<?php     
                                                                    }
                                                                }
                                                            }
?>
                                                        </td> 
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // Client
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle  ts-09em ">
<?php                                                            
                                                            $nom = '-';
                                                            if ($lObjet->_occupantID > 0 )
                                                            {
                                                                $tmpClient = new cClient ( [ "ID" => $lObjet->_occupantID ] );
                                                                $nom = $tmpClient->getPrenomNom();
                                                                $link = $tmpClient->getPermalink();
                                                                echo '<a href="'.$link.'">'.$nom.'</a>' ;
                                                                echo '<br><span class="text-muted ts-08em">Depuis : '.$lObjet->getDateOccupation().'</span>';
                                                            }
                                                            else
                                                            {
                                                                echo $nom;
                                                            }
                                                             
?>                                
                                                        </td>

<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // ACTIONS
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td>
                                                            <button class="btn btn-lg px-05 py-05 popconfirm-toggle " 
                                                                    data-mdb-ripple-init="" 
                                                                    data-mdb-popconfirm-initialized="true"
                                                                    data-mdb-tooltip-init title = "Voir ce Box"
                                                                    >
                                                                    <a href="<?php echo $lObjet->getPermalink(); ?>" class="text-black"><i class="far fa-eye"></i></a>
                                                            </button>
                                                            <button class="me-1  btn btn-lg px-05 px-05 py-05 edit-button" 
                                                                    data-mdb-ripple-init="" 
                                                                    style=""
                                                                    data-mdb-tooltip-init title = "Modifier le Box"
                                                                    >
                                                                    <a href="<?php echo $lObjet->getModifyLink(); ?>" class="text-black"><i class="far fa-edit"></i></a>
                                                            </button>
                                                            <button class="me-1  btn btn-lg px-05 py-05 px-05 edit-button" 
                                                                    data-mdb-ripple-init="" 
                                                                    style=""
                                                                    data-mdb-tooltip-init title = "Créer une copie du Box"
                                                                    >
                                                                    <a href="<?php echo  get_home_url().'/ajouter-un-box?mydup=129Dfsd1&hashid='.$lObjet->ID(); ?>" class="text-black" ><i class="fa-light fa-clone"></i></a>
                                                            </button>
                                                            
                                                        </td>
                                                     </tr>

<?php   
                                                endwhile;
                                            }   
?>
                                            </tbody>
                                        </table>                                        
                                    </div>    
                                    </div>

                                </div>   
                            </div>
                        
                        </div>
                    </div> 
                </div>
            </div>
        </div>       

    </div>

<script>

$.noConflict();
jQuery( document ).ready(function( $ ) {

  $('#mesBoxs').DataTable({
          "ordering": true // false to disable sorting (or any other option)
        , "order": [[0, 'asc']]
        , "paging":false
        , "oLanguage": {
                    //"sSearch": "<span>Trouver un produit :</span> _INPUT_" //search
                    "sSearch": "_INPUT_" //search
                    ,"sInfo":           "_START_ &agrave; _END_ sur _TOTAL_",
                    "sInfoEmpty":      "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
                    "sInfoFiltered":   "(filtrage parmis _MAX_ &eacute;l&eacute;ments au total)",       
            }
    });
   $('.dataTables_length').addClass('bs-select');

            //$('.dataTables_filter').addClass('pull-left');
            $('.dataTables_filter').addClass('p-0 m-0');
            $('.dataTables_filter label,.dataTables_filter label input').addClass('float-right m-0');
  });

</script>

    <?php get_footer(); ?>
