<?php 
/*
Template Name: Page de base
*/ 
?>


<?php
get_header(); 
//get_header('elcydee'); 
// VU MODELE
?>

<div class="container-flex pt-2 mt-2">

    <div class="simplegray-back pt-2 my-2 pb-6 bb-1">
<?php
        if ( have_posts() ) : 
            while (have_posts()) : the_post();

?>
        <div >
<?php
# Featured image

                if ( has_post_thumbnail( $post->ID ) )
                {
                    echo  get_the_post_thumbnail($post->ID, 'large_intro_landscape', array('class' => ' ', 'title'=> trim(strip_tags($post->post_title)), 'alt'=> trim(strip_tags($post->post_title)))); 
                }
                else
                {
?>                    
                    <div class="row my-2 mb-2">
                           <!-- <img src="<?php echo _IMG_ENTETE_PAGES_; ?>" class=""> -->
                    </div>                    
<?php 
                }
?>            
        </div>
        <div class="container page-rehausse container-page z-depth-1 mt-2 pt-2 " >
            <div class="row mt-2 pt-2"> 
                <div class="col-lg-12  pt-2 mt-2 ">                   
<?php
                    # -----
                    # Display the posts

                    // if ( have_posts() ) : 
                    //     while (have_posts()) : the_post();
?>                        
                            <h1 class="main-title mb-2 wow fadeIn bold lcdcolortexte text-center mt-2 ">
                                
                                <?php the_title(); ?>
                            </h1><hr>
<?php
                            if ( $post->post_content != '' )
                            {
?>
                                <div class="editor-content wow fadeIn" data-wow-delay="0.2s">
                                    <?php the_content(); ?>
                                </div>                      
<?php
                            }
                    //     endwhile;
                    // endif;
?>
                </div>  
                                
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

</div>

