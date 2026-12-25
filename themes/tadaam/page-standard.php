<?php
/*
Template Name: Page standard
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main>
    <?php while ( have_posts() ) : the_post(); ?>
        <?php if ( has_post_thumbnail() ) : ?>
            <div class="tadaam-page-banner">
                <?php the_post_thumbnail( 'tadaam_hero', [ 'class' => 'w-100 h-auto object-fit-cover' ] ); ?>
            </div>
        <?php endif; ?>

        <section class="bg-white border-bottom py-4">
            <div class="container">
                <h1 class="h2 tadaam-text-navy mb-0"><?php the_title(); ?></h1>
            </div>
        </section>

        <section class="container py-5">
            <div class="tadaam-content">
                <?php the_content(); ?>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<?php
get_footer();
