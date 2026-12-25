<?php
/**
 * Barre de navigation principale publique (Bootstrap 5).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$logo_path = get_template_directory() . '/assets/img/logo.webp';
$logo_url  = get_template_directory_uri() . '/assets/img/logo.webp';
?>
<nav id="menuPublic" class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top tadaam-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold tadaam-text-navy" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php elseif ( file_exists( $logo_path ) ) : ?>
                <img src="<?php echo esc_url( $logo_url ); ?>" alt="Tadaam" height="36" class="d-inline-block align-text-top">
            <?php else : ?>
                <span>🎁 Tadaam</span>
            <?php endif; ?>
        </a>

        <button
            class="navbar-toggler border-0"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#tadaamNavbarContent"
            aria-controls="tadaamNavbarContent"
            aria-expanded="false"
            aria-label="Ouvrir le menu"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="tadaamNavbarContent">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2',
                    'depth'          => 1,
                ] );
            } else {
                ?>
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>">Devenir Partenaire</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
                    </li>
                </ul>
                <?php
            }
            ?>

            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if ( is_user_logged_in() ) : ?>
                    <a href="<?php echo esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ); ?>" class="btn btn-sm tadaam-btn-outline-navy d-inline-flex align-items-center gap-2">
                        <?php echo get_avatar( get_current_user_id(), 24, '', 'Avatar', [ 'class' => 'rounded-circle' ] ); ?>
                        <span>Mon espace</span>
                    </a>
                <?php else : ?>
                    <button type="button" class="btn btn-sm tadaam-btn-outline-navy" data-bs-toggle="modal" data-bs-target="#modal-connexion">
                        <i class="fa-light fa-right-to-bracket me-1"></i> Connexion
                    </button>
                    <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="btn btn-sm tadaam-btn-coral">
                        Créer un compte
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
