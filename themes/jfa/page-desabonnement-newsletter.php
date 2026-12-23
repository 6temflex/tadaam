<?php

/*
Template Name: Désabonnement newsletter
*/

get_header(); ?>

<div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">

        <div class="container">
            <div class="row"> 
                <div class="col-lg-12">                 
<?php
                    # ------------------------------------------------------------------
                    # Display the posts

                    $page = get_page_by_path('desabonnement-newsletter');

                    if ( $page != '' )
                    {
?>  
                            <h2 class="display-4 mb-2 wow fadeIn">
                                <img class="align-middle mr-1" src="<?php echo get_template_directory_uri(); ?>/img/pictoEvent.png" alt="Plan du site">
                                <?php echo $page->post_title;?>
                            </h2>
                            
                            <div class="editor-content my-2 clear wow fadeIn" data-wow-delay="0.2s">
                                <?php echo apply_filters('the_content', $page->post_content); ?>
                            </div>
<?php
                    }
?>
                </div>          
            </div>                                                    
        </div>
        <img class="img-bottom" src="<?php echo get_template_directory_uri(); ?>/img/pictoTouffes.png" alt="<?=_SITENAME_?>">
    </div>

    <!-- CHOUX-CHOUX -->
    <?php /*get_template_part( 'page-templates/panelChouxChoux' );*/ ?> 
    <!-- /.CHOUX-CHOUX -->      

<?php get_footer(); ?> 

</div>