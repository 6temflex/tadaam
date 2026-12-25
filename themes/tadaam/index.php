<?php
/**
 * Template par défaut (fallback) du thème Giftoom.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="container py-5">
    <?php if ( have_posts() ) : ?>
        <div class="row g-4">
            <?php while ( have_posts() ) : the_post(); ?>
                <article <?php post_class( 'col-12 col-md-6 col-lg-4' ); ?>>
                    <div class="card h-100 tadaam-card">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'tadaam_card', [ 'class' => 'card-img-top' ] ); ?>
                            </a>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h2 class="h5 card-title">
                                <a href="<?php the_permalink(); ?>" class="text-decoration-none tadaam-text-navy">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <div class="card-text text-muted small mb-3">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn btn-sm tadaam-btn-coral mt-auto align-self-start">
                                Lire la suite
                            </a>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <div class="mt-5">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <div class="text-center py-5">
            <h1 class="h3 tadaam-text-navy">Aucun contenu trouvé</h1>
            <p class="text-muted">Cette section ne contient pas encore d'articles ou d'idées cadeaux.</p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn tadaam-btn-coral mt-2">Retour à l'accueil</a>
        </div>
    <?php endif; ?>
</main>

<?php
get_footer();
