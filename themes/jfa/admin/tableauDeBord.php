<?php
/*
Template Name: Espace personnel / Tableau de bord
*/

    if ( ! is_user_logged_in() ) wp_redirect( '/wp-admin' );

    //add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );

    // ------------------------------------------------------------
    // RECUPERATION DE LA FICHE PRO PRINCIPALE
    // ------------------------------------------------------------
    $current_user       = wp_get_current_user();
    $author_id          = $current_user->ID;//get_current_user_id();
    $customUser         = get_user_meta($author_id );
    $isPro              = true; 

    //get_header(); 
    include( 'header-admin.php' ); 
    //jsLogs($menu_client);
    die($menu_gerant);
    // SI C'EST UN CLIENT REDIRECTION VERS LES BOXs
    if ($menu_gerant)
    {
        header("Location:".get_home_url().'/espace-gerant');
    }



?>
<?php /* 
<div class="container-flex">
    <div class="main-back pt-6 pb-3 bb-1">
        <div class="container  container-page">
            <div class="row">
<?php
                // ------------------------------------------------------------
                // AFFICHAGE MENU
                // ------------------------------------------------------------
?>                
                <div class="col-12 col-lg-3">
                    <?php include( 'menu.php' ); ?> 
                </div>
<?php
                // ------------------------------------------------------------
                // INTRO
                // ------------------------------------------------------------
?>                
                <div class="col-12 col-lg-9 wow fadeIn">
*/ ?>                  


            <div class="row">
                <div class="col-12 zoneTitreAdmin">
                    <h2 class="h2-responsive">Espace personnel</h2>
                   
                    <p class="">A gérer
                    </p>
                </div>
            </div>
<?php
                    # -----------------------------------------------------
                    # Alert if profile not completed
                    # -----------------------------------------------------
                    // if ( _USE_PROFILE_ && !fIsProfileCompleted(get_current_user_id()) )
                    // {
                    //     echo '<blockquote class="bq-inf">';
                    //         echo '<p>Pour une utilisation optimale de tous les services du site, nous vous encourageons &agrave; compl&eacute;ter votre profil.</p>';
                    //         echo '<a href="' . get_home_url() . '/espace-personnel-mon-profil/" class="btn btn-white btn-sm noshadow mt-1">Compl&eacute;ter mon profil</a>';
                    //     echo '</blockquote>';
                    // }
?>
                    <section id="dashboard">
                        <div class="row p-1">                          

<?php
                            // ------------------------------------------------------------
                            // 2EME COLONNE
                            // ------------------------------------------------------------
?>
                            <div class="col-12 col-md-7 col-sm-12 col-xl-8">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        col1
<?php
                                        // set_query_var( 'lePatient' , $lePatient );     
                                        // set_query_var( 'customPatient' , $customPatient );       
                                        //get_template_part( 'admin/page-templates/dashboard','rdv' ); 
?>
            
                                    </div>
                                    <div class="col-12 col-md-6">
                                        col2

<?php
                                        // set_query_var( 'lePatient' , $lePatient );     
                                        // set_query_var( 'customPatient' , $customPatient );       
                                        //get_template_part( 'admin/page-templates/dashboard','search-client' ); 
?>
                                    </div>
                                </div>
                                <div class="row">
                                
                                </div>

                            </div> 

                         

<?php
                            // ------------------------------------------------------------
                            // COLONNE AVEC UN MESSAGE
                            // ------------------------------------------------------------
?>
                            <div class="col-12 col-sm-12 col-md-5 col-xl-4">    
<?php
                                // set_query_var( 'lePatient' , $lePatient );     
                                // set_query_var( 'customPatient' , $customPatient );       
                                get_template_part( 'admin/page-templates/dashboard','message' ); 
?>
                            </div>


                        </div>
                    </section>                    

                </div>
            </div>
        </div>

    </div>



<?php get_footer("admindiet"); ?>

</div>