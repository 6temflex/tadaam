<?php
/**
 * Barre de navigation basse native App pour mobile.
 *
 * Modes supportés :
 * - 'public' : Accueil / Idées / Giftoom / Proches / Compte (AccueilB2CMobile / ConnexionMobile)
 * - 'membre' : Accueil / Proches / Giftoom / Idées / Profil (TableauDeBordMembreMobile)
 * - 'pro'    : Tableau de bord / Catalogue / + Produit / Ventes / Boutique
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$mode         = $args['mode'] ?? 'public';
$current_path = trailingslashit( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) );

$is_current = function ( string $path ) use ( $current_path ) : bool {
    if ( $path === '/' ) {
        return $current_path === '/';
    }
    return strpos( $current_path, trailingslashit( $path ) ) === 0;
};

if ( $mode === 'membre' ) :
    $items = [
        [ 'href' => home_url( '/espace-personnel-tableau-de-bord/' ), 'icon' => 'dashboard', 'label' => 'Accueil', 'active' => $is_current( '/espace-personnel-tableau-de-bord' ) ],
        [ 'href' => home_url( '/mes-proches/' ), 'icon' => 'group', 'label' => 'Proches', 'active' => $is_current( '/mes-proches' ) || $is_current( '/fiche-proche' ) ],
        'center' => [ 'href' => home_url( '/mes-proches/' ), 'icon' => 'redeem', 'label' => 'Giftoom' ],
        [ 'href' => home_url( '/tadaam-resultats/' ), 'icon' => 'favorite', 'label' => 'Idées', 'active' => $is_current( '/tadaam-resultats' ) || $is_current( '/fiche-cadeau' ) ],
        [ 'href' => home_url( '/mon-profil-membre/' ), 'icon' => 'person', 'label' => 'Profil', 'active' => $is_current( '/mon-profil-membre' ) ],
    ];
    $nav_class = 'td-bottom-nav td-bottom-nav-private';
    $aria_label = 'Navigation membre mobile';
elseif ( $mode === 'pro' ) :
    $items = [
        [ 'href' => home_url( '/espace-personnel-tableau-de-bord/' ), 'icon' => 'dashboard', 'label' => 'Accueil', 'active' => $is_current( '/espace-personnel-tableau-de-bord' ) ],
        [ 'href' => home_url( '/mon-catalogue/' ), 'icon' => 'inventory_2', 'label' => 'Catalogue', 'active' => $is_current( '/mon-catalogue' ) || $is_current( '/modifier-produit' ) ],
        'center' => [ 'href' => home_url( '/ajouter-un-produit/' ), 'icon' => 'add', 'label' => 'Produit' ],
        [ 'href' => home_url( '/mes-ventes/' ), 'icon' => 'payments', 'label' => 'Ventes', 'active' => $is_current( '/mes-ventes' ) ],
        [ 'href' => home_url( '/mon-profil-pro/' ), 'icon' => 'storefront', 'label' => 'Boutique', 'active' => $is_current( '/mon-profil-pro' ) ],
    ];
    $nav_class = 'td-bottom-nav td-bottom-nav-private';
    $aria_label = 'Navigation partenaire mobile';
else :
    $is_account = $is_current( '/connexion' ) || $is_current( '/inscription-membre' );
    $is_home    = $is_current( '/' );
    $items = [
        [ 'href' => home_url( '/' ), 'icon' => 'home', 'label' => 'Accueil', 'active' => $is_home ],
        [ 'href' => home_url( '/#selection-createurs' ), 'icon' => 'explore', 'label' => 'Idées', 'active' => false ],
        'center' => [ 'href' => is_user_logged_in() ? home_url( '/mes-proches/' ) : home_url( '/inscription-membre/' ), 'icon' => 'redeem', 'label' => 'Giftoom' ],
        [ 'href' => home_url( '/mes-proches/' ), 'icon' => 'group', 'label' => 'Proches', 'active' => $is_current( '/mes-proches' ) ],
        [ 'href' => is_user_logged_in() ? home_url( '/espace-personnel-tableau-de-bord/' ) : home_url( '/connexion/' ), 'icon' => 'person', 'label' => 'Compte', 'active' => $is_account ],
    ];
    $nav_class = 'td-bottom-nav td-bottom-nav-public';
    $aria_label = 'Navigation mobile';
endif;
?>
<nav class="<?php echo esc_attr( $nav_class ); ?>" aria-label="<?php echo esc_attr( $aria_label ); ?>">
    <div class="td-bottom-nav-grid">
        <?php foreach ( $items as $key => $item ) : ?>
            <?php if ( $key === 'center' ) : ?>
                <a href="<?php echo esc_url( $item['href'] ); ?>" class="td-bottom-nav-center">
                    <span class="td-bottom-nav-fab">
                        <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
                    </span>
                    <span><?php echo esc_html( $item['label'] ); ?></span>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( $item['href'] ); ?>" class="td-bottom-nav-item<?php echo $item['active'] ? ' is-active' : ''; ?>"<?php echo $item['active'] ? ' aria-current="page"' : ''; ?>>
                    <span class="material-symbols-outlined<?php echo $item['active'] ? ' td-icon-filled' : ''; ?>" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
                    <span><?php echo esc_html( $item['label'] ); ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</nav>
