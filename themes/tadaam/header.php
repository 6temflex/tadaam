<?php
/**
 * En-tête global des pages publiques du thème Giftoom.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$show_bottom_nav = true;
$body_classes    = [ 'td-public-page', 'td-has-bottom-nav' ];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class( $body_classes ); ?>>
<?php wp_body_open(); ?>

<?php get_template_part( 'template-parts/navbar' ); ?>

<?php
if ( ! is_user_logged_in() && ! is_page_template( 'page-connexion.php' ) && ! is_page_template( 'page-connexion-partenaire.php' ) && ! is_page( [ 'connexion', 'connexion-partenaire' ] ) ) {
    get_template_part( 'template-parts/modal-connexion' );
}
?>
