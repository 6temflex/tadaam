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


$la_classe = "CPT_Reservation";
$titlePage  = "Les Réservations"; //$la_classe::fGetTitleArchive();



function cc_clilist_title_filter($where, &$wp_query) 
{
    global $wpdb;
    if ( $search_term = $wp_query->get( 'cc_search_post_title' ) ) 
    {
        $where .= ' AND ' . $wpdb->posts . '.post_title LIKE \'' . $wpdb->esc_like( $search_term ) . '%\'';
    }
    return $where;
}

if (isset($_GET["i"]))
{
    $reservationEnCoursVoulus = false;
    $titlePage  = "Anciennes réservations";
}
else 
{
    $titlePage = "Réservations actuelles";
    $reservationEnCoursVoulus = true;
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
<?php
                                    
                                    // BOUTON VOIR ANCIENS/ACTIFS
                                    if ($reservationEnCoursVoulus)
                                    {
?>                                        
                                        <a href="<?php echo get_home_url().'/'.CPT_Reservation::fGetSlug() ;?>?i=1" class="btn btn-yellow float-right mr-1"><i class="fa-sharp fa-solid fa-rectangle-history-circle-user"></i> Anciennes réservations</a>
<?php
                                    }
                                    else
                                    {
?>                                        
                                        <a href="<?php echo get_home_url().'/'.CPT_Reservation::fGetSlug(); ?>" class="btn btn-yellow float-right mr-1"><i class="fa-sharp fa-solid fa-person"></i> Réservations actuelles</a>
<?php
                                     
                                    }
?>                                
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
                                else if ( $term )
                                {
                                    $objTerm = get_term_by( 'slug', $term, get_query_var('taxonomy') );

                                    if ( isset($objTerm->slug) )
                                        $args[get_query_var('taxonomy')] = $objTerm->slug;

                                    $search = '';
                                }

                                # All the parameters for the request
                                $args['post_type']      = $la_classe::fGetSlug();
                                $args['paged']          = $paged;
                                $args['orderby']        = 'date';
                                $args['posts_per_page'] = 300;
                                $args['order']          = 'DESC';
                                if (isset($_GET['i'])) 
                                {
                                    // $args['tax_query'] = array( array(
                                    //                 'taxonomy' => 'etat',     // taxonomy name
                                    //                 'field' => 'term_id',                   // term_id, slug or name
                                    //                 'terms' => $_GET['i'],                  // term id, term slug or term name
                                    //             ));
                                    $args['tax_query'] = array( array(
                                                    'taxonomy' => 'etat',     // taxonomy name
                                                    'field' => 'term_id',                   // term_id, slug or name
                                                    'terms' => [18,17,20,21],            // 22 reservation effectuee
                                                    "operator" => "NOT IN"                  // term id, term slug or term name
                                                ));
                                }
                                else
                                {
                                    $args['tax_query'] = array( array(
                                                    'taxonomy' => 'etat',     // taxonomy name
                                                    'field' => 'term_id',                   // term_id, slug or name
                                                    'terms' => [18,17,20,21],                  // term id, term slug or term name
                                                ));
                                }

 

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
                                                        <th class="align-middle text-center"><?php _e('#'   , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e(''  , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Date Réserv.'  , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Box'  , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Client'  , '6tem9pcn'); ?></th>


                                                        <th class="align-middle text-center"><?php _e('Début Période'  , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Prochaine Echéance'  , '6tem9pcn'); ?></th>
                                                        <th class="align-middle text-center"><?php _e('Nb'  , '6tem9pcn'); ?></th>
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

                                                    $lObjet = new cReservation(['post' => $post]);

                                                    // CAS d'UNE RESERVATION MANUELLE PAR ADMIN
                                                    // if ( $lObjet->ID() == 643)
                                                    // {
                                                    //     $lObjet->adminOnlyTotalResiliation();
                                                    //     continue;
                                                    // }
?>
                                                     <tr>
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // #
                                                        // 
                                                        // ----------------------------------------------------
?>                                                                                                                
                                                        <td class="align-middle  text-center ts-09em ">
                                                            <a href="<?php //echo $lObjet->getPermalink(); ?>">
                                                                <?php echo $lObjet->ID(); ?>
                                                            </a>
                                                        </td>  

<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // Status
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle  text-center ts-09em ">
                                                            <span class="badge badge-reservation rounded-pill badge-reservation-<?php echo $lObjet->getEtatSlug() ;?>">
<?php                                                            
                                                                     printf("%s", $lObjet->getEtatName() ); 
?>                                
                                                            </span>
                                                        </td>
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // DAte Reservation
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle  text-center ts-09em ">
                                                            <?php 
                                                                echo $lObjet->getDateReservation("d.m.Y h:i");


                                                            ?>
                                                        </td> 
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // Box
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle  text-center ts-09em ">
<?php 
                                                            //$customBox = get_post_custom($lObjet->getBoxID());
                                                            printf('<a href="%s">%s</a>'
                                                                        , get_permalink($lObjet->getBoxID())
                                                                        , get_the_title($lObjet->getBoxID())
                                                                        //$customBox["idUnique"][0]
                                                                    );
?>
                                                        </td> 
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // Client
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle  text-center ts-09em ">
<?php 
                                                            $customClient = get_post_custom($lObjet->getClientID());

                                                            printf('<a href="%s">%s %s</a>'
                                                                        , get_permalink($lObjet->getClientID())
                                                                        , $customClient["prenom"][0]
                                                                        , $customClient["nom"][0]
                                                                    );

                                                            // print_r( $lObjet->getStripeArchiveInvoiceID() );
                                                            // print_r( $lObjet->getStripeArchivePaymentIntentID() );
?>
                                                        </td> 
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // Debut
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle text-center  ts-09em ">
<?php                                                            
                                                            printf("%s", $lObjet->getDateDebutPeriode("d.m.Y") ); 
?>                                
                                                        </td>
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // Echeance prochaine
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td class="align-middle  text-center ts-09em ">
<?php                                                            
                                                            switch ($lObjet->getEtatSlug())
                                                            {
                                                                case "resiliation-en-cours" : 
                                                                       
                                                                        $tmpPreuve = $lObjet->getImagePreuveBoxVide();
                                                                        
                                                                        if ($tmpPreuve == "" || !is_array($tmpPreuve))
                                                                        {
                                                                            echo "à libérer le "
                                                                            .$lObjet->getDateProchaineEcheance("d.m.Y");
                                                                            echo '<br><span class="ts-07em text-muted">Aucune image preuve</span>'; 
                                                                        }
                                                                        else
                                                                        {
                                                                            jsLogs($tmpPreuve);
                                                                            if (array_key_exists("url", $tmpPreuve))
                                                                            {
                                                                                echo "Libéré le "
                                                                                .$lObjet->getDateProchaineEcheance("d.m.Y");
                                                                                echo '<a href="'.$tmpPreuve["url"].'" target="_blank"><img src="'.$tmpPreuve["url"].'" width="80"></a>';
                                                                            }
                                                                            else echo "pas d'image";
                                                                        }
                                                                        break;
                                                                case 'paiement-en-echec' :
                                                                        echo "à régler (relance par stripe)";
                                                                        break;

                                                                case "paiement-accepte" : 
                                                                        echo "renouvellement le ".$lObjet->getDateProchaineEcheance("d.m.Y");
                                                                        break;
                                                                case "resiliation-effectuee" : 
                                                                        $tmpPreuve = $lObjet->getImagePreuveBoxVide();
                                                                        echo "libéré (photo envoyée)<br>date de fin réelle ".$lObjet->getDateFin("d.m.Y");
                                                                        echo '<br><a href="'.$tmpPreuve["url"].'" target="_blank"><img src="'.$tmpPreuve["url"].'" width="60"></a>';
                                                                        break;

                                                                case "termine" : 
                                                                        echo "-";
                                                                        break;

                                                                default : 
                                                                        echo "-";
                                                                        break;
                                                            }
                                                            //printf("%s",  ); 
?>                                
                                                        </td>
                                                        <td>
                                                            <?php echo $lObjet->getNbPaiements(); ?>
                                                        </td>
<?php
                                                        // ----------------------------------------------------
                                                        // 
                                                        // ACTIONS
                                                        // 
                                                        // ----------------------------------------------------
?>                                                       
                                                        <td>
                                                           
                                                            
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
    , "order" : [0, "desc"]
                    ,   "paging":false
                    ,   "oLanguage": {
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
