<?php
/**
 * En-tête global du thème Tadaam.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="site-header" class="tadaam-header">
    <?php get_template_part( 'template-parts/navbar' ); ?>
</header>

<?php
if ( ! is_user_logged_in() ) {
    get_template_part( 'template-parts/modal-connexion' );
}
?>
