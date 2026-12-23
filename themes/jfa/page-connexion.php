<?php
/*
Template Name: Espace personnel / Connexion
*/ 

get_header(); 
?>

<div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">

        <div class="container">

            <div class="row">
                <div class="col-12">	
    <?php 
                  if ( have_posts() ) : 
                  	while (have_posts()) : the_post(); 
          						the_content();
          					endwhile;
          				endif;
    ?>
                </div>
            </div>
        </div>
        <img class="img-bottom" src="<?php echo get_template_directory_uri(); ?>/img/pictoTouffes.png" alt="<?=_SITENAME_?>">
    </div>

<?php get_footer(); ?>

</div>