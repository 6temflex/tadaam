<?php
/**
 * En-tête minimal des espaces privés (sans navbar ni footer public),
 * fidèle à TableauDeBordMembre.html et TableauDeBordMembreMobile.html.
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
<body <?php body_class( [ 'td-private-page', 'td-has-bottom-nav' ] ); ?>>
<?php wp_body_open(); ?>
