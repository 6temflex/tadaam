<?php
/*
Template Name: Mon compte
*/

# Template utile pour que les pages Woocommerce de l'espace personnel  (Commandes, adresses), s'affichent correctement
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );

get_header(); 
?>

<div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">

        <div class="container">
            <div class="row"> 
                <div class="col-lg-12 wow fadeIn">     

                    <div class="row">
                    
					<?php do_action( 'woocommerce_account_navigation' ); ?>
					<?php do_action( 'woocommerce_account_content' ); ?>

                    </div>      
                </div>      
            </div>                                                    
        </div>

        <img class="img-bottom" src="<?php echo get_template_directory_uri(); ?>/img/pictoTouffes.png" alt="<?=_SITENAME_?>">

    </div>
        

<?php get_template_part( 'admin/modalUploadError' ); ?>
<?php get_footer(); ?>

</div>