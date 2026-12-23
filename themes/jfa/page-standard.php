<?php 
/*
Template Name: Page standard
*/ 
?>


<?php
get_header(); 
//get_header('elcydee'); 
// VU MODELE
?>

    <div class="container-flex ">
<?php
        if ( have_posts() ) : 
            while (have_posts()) : the_post();
# Featured image

                if ( has_post_thumbnail( $post->ID ) )
                {
                    echo  get_the_post_thumbnail($post->ID, 'large_intro_landscape', array('class' => ' ', 'title'=> trim(strip_tags($post->post_title)), 'alt'=> trim(strip_tags($post->post_title)))); 
                }                
?>            
        
                <div class="bb-1" style="background-color:#efefef" >
                    <div class="container pt-2 pb-2" >
                        <div class=" row "  >
                            <div data-mdb-ripple-init class="col-md-12" >
                                <h1 class="main-title ">
                                
                                <?php the_title(); ?>
                            </h1>
                        </div>                        
                    </div>
                </div>
                <div class=" p-2 "  style="background-color:#fff" >
                    <div class="container  pt-2 pb-2" >
<?php
                    if ( $post->post_content != '' )
                    {
                       the_content();
                    }
?>
                    </div>  
                </div>                                                    
<?php
            endwhile;
        endif;
?>
    </div> 

<?php 
        //get_template_part( 'page-templates/panelRevendeurCarousel' ); 

    get_footer(); 
?> 



