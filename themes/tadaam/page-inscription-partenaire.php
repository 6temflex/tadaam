<?php
/*
Template Name: Page Inscription Partenaire
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<main class="flex-grow-1 d-flex flex-column">
    <?php
    if ( shortcode_exists( 'inscription_partenaire' ) ) {
        echo do_shortcode( '[inscription_partenaire]' );
    } else {
        echo '<div class="td-container td-section"><div class="td-notice is-error">Le plugin Moteur de Cadeaux n\'est pas actif.</div></div>';
    }
    ?>
</main>
<?php
get_footer();
