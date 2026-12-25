<?php
/**
 * Liens latéraux spécifiques au Membre B2C (slugs canoniques).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_active = $args['is_active'] ?? fn() => '';
?>

<li class="nav-item">
    <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="nav-link<?php echo esc_attr( $is_active( '/mes-proches' ) ); ?>">
        <i class="fa-light fa-users me-2"></i> Mes proches
    </a>
</li>
<li class="nav-item">
    <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="nav-link<?php echo esc_attr( $is_active( '/ajouter-un-proche' ) ); ?>">
        <i class="fa-light fa-user-plus me-2"></i> Ajouter un proche
    </a>
</li>
