<?php 
/*
Template Name: Sitemap
*/
// VU MODELE
get_header();

?>

<div class="container-detail pt-4">

    <div class="pt-3 pb-3 bb-1 main-back">

        <div class="container container-page">

            <div class="row">   
                <div class="col-lg-12">        
                       
                    <h1 class="main-title mb-1 wow fadeIn"><?php the_title(); ?></h1>

                    <p class="lead wow fadeIn">Cliquez directement sur les liens ci-dessous pour naviguer dans le site.</p>    

                    <?php echo get_template_part('page-templates/templateSitemap'); ?>

                </div>      
            </div>                                                    
        </div>

    </div>
<?php get_template_part( 'page-templates/panelRevendeurCarousel' ); ?> 
    
  </div>

<?php get_footer(); ?> 