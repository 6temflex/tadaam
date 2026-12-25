<?php
/*
Template Name: Page Connexion
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<main class="flex-grow-1 d-flex flex-column">
    <?php get_template_part( 'template-parts/auth-connexion' ); ?>
</main>
<?php
get_footer();
