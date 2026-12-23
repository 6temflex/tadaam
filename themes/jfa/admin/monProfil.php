<?php

/*
Template Name: Espace personnel / Mon profil
*/

// VU MODELE 

# ---------
# Protection 
include( 'redirection.php' );

add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
//get_header(); 
include( 'header-admin.php' ); 


?>
<?php /*    
    <div class="container-flex">

        <div class="main-back pt-6 pb-3 bb-1">

            <div class="container container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'menu.php' ); ?
                    </div>
                    <div class="col-12 col-lg-9">
*/ ?>  
				    <div class="row">
                        <div class="col-12 zoneTitreAdmin">
                            <h3 class="h3-responsive "><?php _e("My profile","conciergerie"); ?></h3>
                            <h4 class="ts-08em"><?php echo $firstname." ".$lastname
                                    ."<br>".$moiClient->o_Appartement->getNom()
                                    ; 

                        ?> </h4>
                        </div>
                    </div>
                  
                   <ul class="notification-error hidden"></ul>
<?php
                    if (have_posts()) : while (have_posts()) : the_post(); 
                        do_shortcode( the_content() );
                    endwhile;
                    endif;
?>
                </div>
            </div>
        </div>
<!--         <img class="img-bottom" src="<?php echo get_template_directory_uri(); ?>/img/pictoTouffes.png" alt="_SITENAME_">
 -->    </div>

    <?php get_template_part( 'admin/modalUploadError' ); ?>

<?php get_footer("admindiet"); ?>

</div>    