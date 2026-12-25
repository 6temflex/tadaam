<?php
/**
 * Liens latéraux spécifiques au Partenaire Pro B2B (slugs canoniques).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_active = $args['is_active'] ?? fn() => '';
?>

<li>
    <a href="<?php echo esc_url( home_url( '/mon-catalogue/' ) ); ?>" class="td-sidebar-link<?php echo esc_attr( $is_active( '/mon-catalogue' ) ); ?>"<?php echo $is_active( '/mon-catalogue' ) ? ' aria-current="page"' : ''; ?>>
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">inventory_2</span>
        <span>Mon catalogue</span>
    </a>
</li>
<li>
    <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="td-sidebar-link is-cta<?php echo esc_attr( $is_active( '/ajouter-un-produit' ) ); ?>"<?php echo $is_active( '/ajouter-un-produit' ) ? ' aria-current="page"' : ''; ?>>
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">add_box</span>
        <span>+ Ajouter un produit</span>
    </a>
</li>
<li>
    <a href="<?php echo esc_url( home_url( '/mes-ventes/' ) ); ?>" class="td-sidebar-link<?php echo esc_attr( $is_active( '/mes-ventes' ) ); ?>"<?php echo $is_active( '/mes-ventes' ) ? ' aria-current="page"' : ''; ?>>
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">payments</span>
        <span>Mes ventes &amp; Revenus</span>
    </a>
</li>
<li>
    <a href="<?php echo esc_url( home_url( '/mon-profil-pro/' ) ); ?>" class="td-sidebar-link<?php echo esc_attr( $is_active( '/mon-profil-pro' ) ); ?>"<?php echo $is_active( '/mon-profil-pro' ) ? ' aria-current="page"' : ''; ?>>
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">storefront</span>
        <span>Ma boutique &amp; Stripe</span>
    </a>
</li>
