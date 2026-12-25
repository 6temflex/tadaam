<?php
/**
 * Liens latéraux spécifiques au Partenaire Pro B2B (slugs canoniques).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_active = $args['is_active'] ?? fn() => '';
?>

<li class="nav-item">
    <a href="<?php echo esc_url( home_url( '/mon-catalogue/' ) ); ?>" class="nav-link<?php echo esc_attr( $is_active( '/mon-catalogue' ) ); ?>">
        <i class="fa-light fa-boxes-stacked me-2"></i> Mon catalogue
    </a>
</li>
<li class="nav-item">
    <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="nav-link<?php echo esc_attr( $is_active( '/ajouter-un-produit' ) ); ?>">
        <i class="fa-light fa-circle-plus me-2"></i> Ajouter un produit
    </a>
</li>
<li class="nav-item">
    <a href="<?php echo esc_url( home_url( '/mes-ventes/' ) ); ?>" class="nav-link<?php echo esc_attr( $is_active( '/mes-ventes' ) ); ?>">
        <i class="fa-brands fa-stripe me-2"></i> Mes ventes
    </a>
</li>
