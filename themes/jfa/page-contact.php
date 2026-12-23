<?php
/*
Template Name: Contact
*/

get_header();
?> 
<div class="container-flex">



        <div class="bb-1" style="background-color:#efefef" >
            <div class="container pt-2 pb-2" >
                <div class=" row "  >
                    <div data-mdb-ripple-init class="col-md-8" >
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

                <?php get_template_part( 'page-templates/contactForm' ); ?>     

            </div>  
        </div>   


	<?php get_footer(); ?>

</div>

<script>
    
    $("#formContact").on("submit",function(e)
    {
       // alert("oui");

       // e.preventDefault();
       // e.stopPropagation();
       // return false;          

    });
</script>