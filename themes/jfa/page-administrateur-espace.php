<?php 
/*
Template Name: Page Administrateur (Privée)
*/ 
    # ---------
    # Protection 
    # ---------
    include( 'admin/redirection.php' );
    include( 'admin/header-admin.php' ); 
    add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );

     global $menu_superadmin
             , $menu_gerant;
    global $post;

    $admin = new cAdministrateur(get_current_user_id());
    // _---------------------------------------_
    // - PROTECTION
    // _---------------------------------------_
    if (!$menu_gerant) 
    {
        die("Page indisponible !");
    }
    if (!$admin->estAdmin()) {
        return "Accès refusé.";
    }

    # ---------------------------------------------------------------
    # Scripts
    # ---------------------------------------------------------------
    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    // $leClientID     = $moiClient->ID();
    // $leIDPourModale = $moiClient->ID() ;
    $titlePage = $post->post_title;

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
                                <h3 class="float-center bold"><?php echo $admin->getNomComplet(); ?><bR><?php echo $titlePage; ?>                                   
                                </h3>
                            </div>
                        </div>
<?php
                        // ----------------------------
                        // CONTENU
                        // ----------------------------
                        $content = apply_filters( 'the_content', get_the_content() );
                        echo $content;
?>
                    </div> 
                </div>
            </div>
        </div>       

    <?php get_footer(); ?>
</div>






