<?php

/*
Template Name: Mon compte
*/

// VU MODELE

# ---------
# Protection 
include( 'redirection.php' );

add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
?>

<?php 
//get_header(); 
include( 'header-admin.php' ); 

 ?>
<?php /* 

<div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">

        <div class="container">

            <div class="row">

                <div class="col-12 col-lg-3">
                    <?php include( 'menu.php' ); ?> 
                </div>
                <div id="creationCompte" class="col-12 col-lg-9 wow fadeIn">
*/ ?>                      
					<div class="row">
                        <div class="col-12 zoneTitreAdmin">
                            <h2 class="h2-responsive"><?php _e("My datas","conciergerie"); ?></h2>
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
<!--         <img class="img-bottom" src="<?php echo get_template_directory_uri(); ?>/img/pictoTouffes.png" alt="<?=_SITENAME_?>">
 -->    </div>


    <?php get_template_part( 'admin/modalUploadError' ); ?>

<?php get_footer("admindiet"); ?>

</div>