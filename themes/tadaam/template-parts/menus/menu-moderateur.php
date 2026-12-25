<?php
/**
 * Liens latéraux spécifiques au Modérateur interne / Admin (slugs canoniques).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_active    = $args['is_active'] ?? fn() => '';
$oUserContext = $args['oUserContext'] ?? null;
$nb_attente   = ( $oUserContext && method_exists( $oUserContext, 'getNombreProduitsEnAttente' ) )
    ? $oUserContext->getNombreProduitsEnAttente()
    : 0;
?>

<li>
    <a href="<?php echo esc_url( home_url( '/moderation/' ) ); ?>" class="td-sidebar-link justify-content-between<?php echo esc_attr( $is_active( '/moderation' ) ); ?>"<?php echo $is_active( '/moderation' ) ? ' aria-current="page"' : ''; ?>>
        <span class="d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">verified_user</span>
            <span>Modération</span>
        </span>
        <?php if ( $nb_attente > 0 ) : ?>
            <span class="td-badge td-badge-gold-solid td-tabular"><?php echo esc_html( $nb_attente ); ?></span>
        <?php endif; ?>
    </a>
</li>
