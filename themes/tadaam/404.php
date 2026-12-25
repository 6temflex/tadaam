<?php
/**
 * Page d'erreur 404 du thème Tadaam.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="container py-5 text-center">
    <div class="tadaam-surface p-5 mx-auto" style="max-width: 600px;">
        <div class="display-1 fw-bold tadaam-text-coral mb-3">404</div>
        <h1 class="h3 tadaam-text-navy mb-3">Oups, ce cadeau est introuvable !</h1>
        <p class="text-muted mb-4">
            La page que vous recherchez n'existe pas ou a été déplacée.
        </p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn tadaam-btn-coral px-4 py-2">
            <i class="fa-light fa-arrow-left me-2"></i>Retour à l'accueil
        </a>
    </div>
</main>

<?php
get_footer();
