<?php
/**
 * Sidebar gauche de l'espace privé fidèle à TableauDeBordMembre.html.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$oUserContext  = $args['oUserContext'] ?? null;
$is_membre     = ! empty( $args['is_membre'] );
$is_pro        = ! empty( $args['is_pro'] );
$is_moderateur = ! empty( $args['is_moderateur'] );
$role_label    = $args['role_label'] ?? '';
$display_first = $args['display_first'] ?? ( $oUserContext ? $oUserContext->getFirstName() : '' );

if ( ! $oUserContext ) {
    return;
}

$current_path = trailingslashit( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) );
$is_active    = function ( string $slug ) use ( $current_path ) : string {
    return ( strpos( $current_path, trailingslashit( $slug ) ) === 0 ) ? ' is-active' : '';
};

$menu_args = [
    'is_active'    => $is_active,
    'oUserContext' => $oUserContext,
];
?>

<div class="d-flex flex-column gap-4">
    <!-- Logo Giftoom / Giftoom Pro -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="td-brand px-1" aria-label="<?php echo $is_pro ? 'Giftoom Pro Accueil' : 'Giftoom Accueil'; ?>">
        <?php echo tadaam_brand_svg( 32 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <span class="td-brand-name"><?php echo $is_pro ? 'Giftoom Pro' : 'Giftoom'; ?></span>
    </a>

    <!-- Mini carte profil -->
    <div class="td-sidebar-profile-card">
        <?php
        $shopLogo  = ( $is_pro && method_exists( $oUserContext, 'getShopLogo' ) ) ? $oUserContext->getShopLogo() : '';
        $cardName  = ( $is_pro && method_exists( $oUserContext, 'getCompanyName' ) && $oUserContext->getCompanyName() !== '' )
            ? $oUserContext->getCompanyName()
            : $display_first;
        $badgeText = $is_pro ? 'Partenaire Vérifié' : $role_label;

        if ( $shopLogo !== '' ) :
        ?>
            <img src="<?php echo esc_url( $shopLogo ); ?>" alt="<?php echo esc_attr( $cardName ); ?>" class="rounded-circle border" style="width: 40px; height: 40px; object-fit: cover; border-color: var(--td-outline-variant) !important;">
        <?php else : ?>
            <?php echo get_avatar( $oUserContext->getID(), 40, '', esc_attr( $cardName ), [ 'class' => 'rounded-circle', 'style' => 'object-fit: cover;' ] ); ?>
        <?php endif; ?>
        <div class="min-w-0">
            <p class="td-label-lg td-text-navy mb-0 text-truncate"><?php echo esc_html( $cardName ); ?></p>
            <span class="td-badge td-badge-mint" style="padding: 2px 8px; font-size: 11px;"><?php echo esc_html( $badgeText ); ?></span>
        </div>
    </div>

    <!-- Navigation par rôle -->
    <nav aria-label="Menu <?php echo esc_attr( $role_label ); ?>">
        <ul class="td-sidebar-nav">
            <li>
                <a href="<?php echo esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ); ?>" class="td-sidebar-link<?php echo esc_attr( $is_active( '/espace-personnel-tableau-de-bord' ) ); ?>"<?php echo $is_active( '/espace-personnel-tableau-de-bord' ) ? ' aria-current="page"' : ''; ?>>
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">dashboard</span>
                    <span>Tableau de bord</span>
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
        </ul>
    </nav>
</div>

<!-- Pied de sidebar : Déconnexion -->
<div class="pt-3 mt-4 border-top" style="border-color: var(--td-outline-variant) !important;">
    <a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="td-sidebar-link is-logout">
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">logout</span>
        <span>Déconnexion</span>
    </a>
</div>
