<?php
/**
 * Template par défaut des pages WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="td-container py-5">
    <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class( 'tadaam-surface p-4 p-md-5 mx-auto td-legal-card' ); ?>>
            <h1 class="td-headline-lg tadaam-text-navy mb-4"><?php the_title(); ?></h1>
            <div class="tadaam-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>

<?php
get_footer();
