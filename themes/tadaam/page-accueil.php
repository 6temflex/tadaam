<?php
/*
Template Name: Page Accueil
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="tadaam-home">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            if ( has_post_thumbnail() ) :
                echo '<div class="tadaam-home-hero-img">';
                the_post_thumbnail( 'tadaam_hero', [ 'class' => 'w-100 h-auto object-fit-cover' ] );
                echo '</div>';
            endif;

            if ( get_the_content() !== '' ) :
                echo '<div class="container py-4">';
                the_content();
                echo '</div>';
            endif;
        endwhile;
    endif;
    ?>
</main>

<?php
get_footer();
