<?php 
/*
Template Name: Page unsuscribe
*/ 
?>


<?php
get_header(); 
//get_header('elcydee'); 
// VU MODELE
?>

<div class="container-flex">
    <div class="simplegray-back pb-6 mt-3 bb-1">
<?php
        if ( have_posts() ) : 
            while (have_posts()) : the_post();
?>
        <div class="row mt-2  mb-2">
            <img src="<?php echo _IMG_ENTETE_PAGES_; ?>" class="img-fluid">
       </div>    
        
        <div class="container page-rehausse container-page z-depth-1 " >
            <div class="row"> 
                <div class="col-lg-12 ">                                                           
                    <h1 class="main-title mb-2 wow fadeIn bold lcdcolortexte text-center ">Désinscription des envois d'informations</h1><hr>
                </div>  
                <div class="col-lg-12 mt-1 text-center ">                                          
<?php
                    get_template_part( 'inc/gestionCompte/stopEmail');
?>                        
                </div>  
            </div>                                                    
        </div>
<?php
            endwhile;
        endif;
?>
    </div> 
</div>     
<?php 
    get_footer(); 
?> 
</div>

