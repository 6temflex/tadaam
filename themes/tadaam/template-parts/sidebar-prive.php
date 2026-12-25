<?php
/**
 * Menu latéral de l'espace privé (sans variables globales, via $args).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$oUserContext  = $args['oUserContext'] ?? null;
$is_membre     = ! empty( $args['is_membre'] );
$is_pro        = ! empty( $args['is_pro'] );
$is_moderateur = ! empty( $args['is_moderateur'] );
$role_label    = $args['role_label'] ?? '';

if ( ! $oUserContext ) {
    return;
}

// Détection fiable de la route active basée sur le chemin d'URL uniquement
$current_path = trailingslashit( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) );
$is_active    = function ( string $slug ) use ( $current_path ) : string {
    return ( strpos( $current_path, trailingslashit( $slug ) ) === 0 ) ? ' active' : '';
};

$menu_args = [
    'is_active'    => $is_active,
    'oUserContext' => $oUserContext,
];

// Lien profil unique selon le rôle (supprime le doublon de l'ancien thème)
$profil_url  = $is_pro ? '/mon-profil-pro/' : '/mon-profil-membre/';
$profil_text = $is_pro ? 'Ma boutique & Sécurité' : 'Mon profil & Budget';
?>

<!-- Carte profil utilisateur -->
<div class="tadaam-sidebar-profile mb-3 p-3 rounded-3 bg-white border">
    <div class="d-flex align-items-center gap-2">
        <?php echo get_avatar( $oUserContext->getID(), 44, '', 'Avatar', [ 'class' => 'rounded-circle flex-shrink-0' ] ); ?>
        <div class="overflow-hidden">
            <div class="fw-bold small tadaam-text-navy text-truncate">
                <?php echo esc_html( trim( $oUserContext->getFirstName() . ' ' . $oUserContext->getLastName() ) ); ?>
            </div>
            <div class="text-muted" style="font-size: 0.75rem;">
                <?php echo esc_html( $role_label ); ?>
            </div>
        </div>
    </div>
</div>

<!-- Navigation principale de l'espace privé -->
<nav aria-label="Menu espace privé">
    <ul class="nav flex-column tadaam-sidebar-nav gap-1">
        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ); ?>" class="nav-link<?php echo esc_attr( $is_active( '/espace-personnel-tableau-de-bord' ) ); ?>">
                <i class="fa-light fa-grid-2 me-2"></i> Tableau de bord
            </a>
        </li>

        <?php
        if ( $is_moderateur ) {
            get_template_part( 'template-parts/menus/menu', 'moderateur', $menu_args );
        } elseif ( $is_pro ) {
            get_template_part( 'template-parts/menus/menu', 'pro', $menu_args );
        } elseif ( $is_membre ) {
            get_template_part( 'template-parts/menus/menu', 'membre', $menu_args );
        }
        ?>

        <li class="nav-item mt-2 pt-2 border-top">
            <a href="<?php echo esc_url( home_url( $profil_url ) ); ?>" class="nav-link<?php echo esc_attr( $is_active( rtrim( $profil_url, '/' ) ) ); ?>">
                <i class="fa-light fa-user-gear me-2"></i> <?php echo esc_html( $profil_text ); ?>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link">
                <i class="fa-light fa-arrow-up-right-from-square me-2"></i> Site public
            </a>
        </li>

        <li class="nav-item">
            <a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="nav-link text-danger">
                <i class="fa-light fa-power-off me-2"></i> Déconnexion
            </a>
        </li>
    </ul>
</nav>
