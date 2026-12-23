<?php
/*
Plugin Name: 6tem9AdminTheme
Plugin URI: http://www.6tem9.com
Description: Personnalisation de l'espace d'administration.
Author: 6tem9
Version: 3.6.2
Author URI: http://www.6tem9.com
*/

require( dirname(__FILE__) . '/inc/pageOptionSite.php' );
require( dirname(__FILE__) . '/inc/pageOptionNetwork.php' );
require( dirname(__FILE__) . '/inc/classDisableUpdate.php' );
require( dirname(__FILE__) . '/inc/functions.php' );

# ===================================================================================================================
# Appelle les fichiers de langue 

function fAdminThemeLangue()
{
    load_plugin_textdomain( '6tem9AdminTheme', false, basename( dirname( __FILE__ ) ) . '/languages/' );
}
add_action( 'init', 'fAdminThemeLangue' );

# ===================================================================================================================
# Capabilities

function f6tem9AdminThemeCapabilities()
{
    $role = 'administrator';

    # Customize admin header
    // fAjouterCap( $role, '6tem9_custom_admin_header' );

    // # Choose a favicon
    // fAjouterCap( $role, '6tem9_favicon' );

    // # Admin theme advanced options
    // fAjouterCap( $role, '6tem9_advanced_admin_options' );  

    // # Yoast SEO
    // fAjouterCap( $role, 'manage_box_seo' );
    // fAjouterCap( 'support6temflex', 'manage_box_seo' );
    // fAjouterCap( 'reseller', 'manage_box_seo' );
}

add_action( 'init', 'f6tem9AdminThemeCapabilities' );

?>