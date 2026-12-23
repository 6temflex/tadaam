<?php
/*
Template Name: Espace Client / Accueil
*/
    # ---------
    # Protection 
    # ---------

    include( 'redirection.php' );
    include( 'header-admin.php' ); 
    add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );



    global $monClientID ,  $moiClient;
    global $post;

    // _---------------------------------------_
    // - PROTECTION
    // _---------------------------------------_
    if (!$menu_client|| $monClientID == "" || $monClientID <1 ) 
    {
        die("Page indisponible");
    }

        $moiClient->checkSuspension();

    # ---------------------------------------------------------------
    # Scripts
    # ---------------------------------------------------------------
    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    $leClientID     = $moiClient->ID();
    $leIDPourModale = $moiClient->ID() ;

    // Récupérer toutes mes réservations
    //$allReservationsID = $moiClient->getAllMyReservations();


    $titlePage = $post->post_title;

    // DE BASE ON VEUT SEULEMENT LES EN COURS
    $boxEnCoursVoulus = true;

    if (isset($_GET["oldonly"]) && $_GET["oldonly"]==1)
    {
        $boxEnCoursVoulus = false;
        $titlePage  = "Mes anciens Boxs";
    }
    else $titlePage = "Votre espace personnel";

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
                        <div class="row zoneTitreClient mx-0">
                            <div class="col-12">                              
                                <h3 class="float-center bold"><?php echo $titlePage; ?>
                                    <a href="<?php echo get_home_url().'/espace-personnel-creer-une-mission/' ;?>" class="btn btn-amber float-right  "><i class="fa-sharp fa-solid fa-plus-circle"></i> Demander un pickup</a>

<?php
/*
                                    // BOUTON VOIR ANCIENS/ACTIFS
                                    if ($boxEnCoursVoulus)
                                    {
?>                                        
                                        <a href="<?php echo get_home_url().'/espace-client-mes-boxs/' ;?>?oldonly=1" class="btn btn-vert float-right mr-1 d-none-sm">Mes anciens Boxs</a>
<?php
                                    }
                                    else
                                    {
?>                                        
                                        <a href="<?php echo get_home_url().'/espace-client-mes-boxs/'; ?>" class="btn btn-vert float-right mr-1">Mes Boxs actuels</a>
<?php
                                     
                                    }
*/
?>                                
                                </h3>
                            </div>
                        </div>
<?php
                        // ----------------------------
                        // CONTENU
                        // ----------------------------
?>
                        <div class="row ">
                            <div class="col-md-6">
                                <?php echo do_shortcode('[market_list_missions icon="fa-bolt" limit="3" view="compact" title="Mes dernières demandes"]'); ?>
                            </div>
                            <div class="col-md-6">
                                <?php echo do_shortcode('[missions_disponibles compact="true"]'); ?>
                            </div>
                        </div>
                    
  
                    </div> 
                </div>

            </div>
            
        </div>       




                            
    <?php get_footer(); ?>
</div>



