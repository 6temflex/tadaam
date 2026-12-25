<?php
/**
 * Template d'article / CPT public (ex: single produit /idee-cadeau/...).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="container py-5">
    <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class( 'tadaam-surface p-4 p-md-5' ); ?>>
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="mb-4 text-center">
                    <?php the_post_thumbnail( 'large', [ 'class' => 'img-fluid rounded-3' ] ); ?>
                </div>
            <?php endif; ?>
            <h1 class="tadaam-text-navy mb-3"><?php the_title(); ?></h1>
            <div class="tadaam-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>

<?php
get_footer();
