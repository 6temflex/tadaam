<?php
/*
Plugin Name: 6tem9Fonction
Plugin URI: http://www.6tem9.com
Description: Bibliothèque de fonctions utilitaires.
Version: 1.6.5
Author: 6tem9
Author URI: http://www.6tem9.com
*/

# ===============================================================================================================================
# INCLUSIONS 
require( dirname(__FILE__) . '/inc/general.php' );
require( dirname(__FILE__) . '/inc/walker.php' );
require( dirname(__FILE__) . '/inc/utilisateur.php' );
require( dirname(__FILE__) . '/inc/nettoyage.php' );
require( dirname(__FILE__) . '/inc/backOffice.php' );
require( dirname(__FILE__) . '/inc/debug.php' );
// require( dirname(__FILE__) . '/inc/iconPicker/main.php' );
require( dirname(__FILE__) . '/inc/class/dateTimeFrench.class.php' );
require( dirname(__FILE__) . '/inc/class/classEditorCannotManageAdmin.php' );
require( dirname(__FILE__) . '/inc/class/localisation.class.php' );
require( dirname(__FILE__) . '/inc/Mobile-Detect-master/Mobile_Detect.php' );

# ===============================================================================================================================
# INITIALISATION DU PLUGIN 
function fInitialisation6tem9Fonction()
{
    // wp_register_style( 'fontawesome', plugins_url() . '/' . dirname( plugin_basename( __FILE__ ) ) . '/inc/font-awesome/css/font-awesome.css', '', '1.2' );

    wp_register_style( '6tem9fonction', plugins_url() . '/' . dirname( plugin_basename( __FILE__ ) ) . '/inc/css/6tem9fonction.css', '', '1.2' );
    wp_enqueue_style( '6tem9fonction' );

    // Activation de fonctionnalités WordPress 
    add_theme_support( 'post-thumbnails' ); 

    // Languages
    load_plugin_textdomain( '6tem9Fonction', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
    load_plugin_textdomain( '6tem9Countries', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );

}
add_action( 'plugins_loaded', 'fInitialisation6tem9Fonction' );

# ===============================================================================================================================
# STYLES ET SCRIPTS

# -------------------------------------------------------------------------------------------------------------------------------
# Ajout de bilbiotheques Javascript et feuilles de style CSS pour l'adminisatration
function fAdminScriptStyle6tem9Fonction() 
{
    wp_register_script( 'fonction6tem9', plugins_url() . '/' . dirname( plugin_basename( __FILE__ ) ) . '/js/function.6tem9.js', '', true );
    wp_enqueue_script( 'fonction6tem9' );
}
add_action( 'admin_enqueue_scripts', 'fAdminScriptStyle6tem9Fonction' );
add_action( 'wp_enqueue_scripts', 'fAdminScriptStyle6tem9Fonction' );

# -------------------------------------------------------------------------------------------------------------------------------
# Filter the default list of post mime types.
function fAddMimeTypesToListFilter( $post_mime_types ) 
{
    $post_mime_types['application/pdf'] = array( __( 'PDF\'s' ), __( 'Manage PDFs' ), _n_noop( 'PDF <span class="count">(%s)</span>', 'PDF\'s <span class="count">(%s)</span>' ) );
    // $post_mime_types['application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document'] = array( __( 'Documents' ), __( 'Manage Documents' ), _n_noop( 'Documents <span class="count">(%s)</span>', 'Documents <span class="count">(%s)</span>' ) );

    return $post_mime_types;
}
add_filter( 'post_mime_types', 'fAddMimeTypesToListFilter' );

# -------------------------------------------------------------------------------------------------------------------------------
function fInit6tem9Fonction() 
{
    if ( fPluginIsActivate( '6tem9PostType/6tem9PostType.php' ) && function_exists('fInitFilterProtectedSlugPostType') )
    {
        fInitFilterProtectedSlugPostType( 'faq' ); // Add slug to protected list 
        fInitFilterProtectedSlugPostType( 'post' ); // Add slug to protected list 
        fInitFilterProtectedSlugPostType( 'attachment' ); // Add slug to protected list 
    }
}

$baseName = basename($_SERVER['PHP_SELF']);
if ( $baseName != 'wp-activate.php' && $baseName != 'wp-signup.php' )
    add_filter( 'init', 'fInit6tem9Fonction', 15 );

?>