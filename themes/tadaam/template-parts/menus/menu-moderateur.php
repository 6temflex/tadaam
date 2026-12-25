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

<li class="nav-item">
    <a href="<?php echo esc_url( home_url( '/moderation/' ) ); ?>" class="nav-link d-flex justify-content-between align-items-center<?php echo esc_attr( $is_active( '/moderation' ) ); ?>">
        <span><i class="fa-light fa-shield-check me-2"></i> Modération</span>
        <?php if ( $nb_attente > 0 ) : ?>
            <span class="badge bg-warning text-dark rounded-pill"><?php echo esc_html( $nb_attente ); ?></span>
        <?php endif; ?>
    </a>
</li>
