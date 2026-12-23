<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              http://www.6tem9.com
 * @since             1.1.0
 * @package           6tem9pcn
 *
 * @wordpress-plugin
 * Plugin Name:       6tem9PCN
 * Plugin URI:        http://www.6tem9.com
 * Description:       Plugin dédié au fonctionnement du site licence.
 * Version:           1.1.0
 * Author:            6tem9
 * Author URI:        http://www.6tem9.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       6tem9pcn
 * Domain Path:       /languages
 */

# If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

require( dirname(__FILE__) . '/admin/includes/pageOptionsAnnuaire.php' );
require( dirname(__FILE__) . '/admin/includes/gestionDoublons.php' );



// Chargement automatique des dépendances via Composer
$autoload_path = plugin_dir_path(__FILE__) . 'vendor/autoload.php';

if (file_exists($autoload_path)) {
    require_once $autoload_path;
}

# ================================================================================================
# Activation / Deactivation

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-6tem9pcn-activator.php
 */
function fActivate6tem9pcn() 
{
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-6tem9pcn-activator.php';
	Activator6tem9pcn::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-6tem9pcn-deactivator.php
 */
function fDeactivate6tem9pcn()
{
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-6tem9pcn-deactivator.php';
	Deactivator6tem9pcn::deactivate();
}

register_activation_hook( __FILE__, 'fActivate6tem9pcn' );
register_deactivation_hook( __FILE__, 'fDeactivate6tem9pcn' );

# ================================================================================================
# Core including

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-6tem9pcn.php';

// Registration
require plugin_dir_path( __FILE__ ) . 'public/registration-form.php';

# ================================================================================================
# RUN

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function fRun6tem9pcn() 
{

	$plugin = new PCN6tem9();
	$plugin->run();

}
fRun6tem9pcn();

/**
 * Redfine e-mail notificaiton for new user
 *
 * @since    1.0.0
 */

if ( !function_exists( 'wp_new_user_notification' ) ) 
{
    function wp_new_user_notification( $user_id, $plaintext_pass = '' ) 
    {
        // ----------------------------------------------------
        // On désactive l'envoi des emails de création
        // ----------------------------------------------------
        return;


        // set content type to html
        add_filter( 'wp_mail_content_type', 'wpmail_content_type' );
 
        $user = new WP_User( $user_id );
        $userEmail = stripslashes( $user->user_email );
        $tabRole = $user->roles;
        $siteUrl = get_site_url();
 		$siteName = get_bloginfo( 'name' );

        $subject = '['._SITENAME_.'] Vos accès à l\'espace conciergerie.';
 
        // Admin email
        ob_start();
        include plugin_dir_path( __FILE__ ) . '/template/email/email_welcome_admin.php';
        $message = ob_get_contents();
        ob_end_clean();
        @wp_mail( get_option( 'admin_email' ), '['._SITENAME_.' - Inscription ] ' . $userEmail, $message, $headers ); 		

            $userData = get_userdata($user_id);             

            $user_login = $userData->user_login;
            $user_email = $userData->user_email;
            $key = get_password_reset_key( $userData );
            $url_password = network_site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user_login), 'login');

        // Pro notification
        if ( in_array('pro', $tabRole) )
        {
            // User notification            
            $subject = '['._SITENAME_.'] Votre compte Professionnel a été créé';
            
            ob_start();
            include get_template_directory() . '/emails/header.php';
            include plugin_dir_path( __FILE__ ) . '/template/email/email_welcome_pro.php';
            include get_template_directory() . '/emails/footer.php';
            $message = ob_get_contents();
            ob_end_clean();
            @wp_mail( $userEmail, $subject, $message, $headers );
        }
        else
        {
            // User notification
            ob_start();
            include get_template_directory() . '/emails/header.php';
            include plugin_dir_path( __FILE__ ) . '/template/email/email_welcome_user.php';
            include get_template_directory() . '/emails/footer.php';
            $message = ob_get_contents();
            ob_end_clean();
            @wp_mail( $userEmail, $subject, $message, $headers );
        }

        remove_filter ( 'wp_mail_content_type', 'wpmail_content_type' );
    }
}

/**
 * Redefine e-mail notificaiton for changed password
 *
 * @since 	1.0.5
 * @param  	$pass_change_mail (array) Used to build wp_mail()
 * @param  	$user (array) The original user array
 * @param  	$userdata (array) The updated user array
 * 
 * @return 	array
 */
function annuaire_change_password_mail_message( $pass_change_mail, $user, $userdata ) 
{
    // set content type to html
    add_filter( 'wp_mail_content_type', 'wpmail_content_type' );

    ob_start();
    include get_template_directory() . '/emails/header.php';
    include plugin_dir_path( __FILE__ ) . '/template/email/email_changed_password.php';
    include get_template_directory() . '/emails/footer.php';
    $message = ob_get_contents();
    ob_end_clean();

	$pass_change_mail[ 'message' ] = $message;
	return $pass_change_mail;;
}
add_filter( 'password_change_email', 'annuaire_change_password_mail_message', 10, 3 );


/**
 * Redefine e-mail notificaiton for changed email
 *
 * @since   1.0.5
 * @param   $pass_change_mail (array) Used to build wp_mail()
 * @param   $user (array) The original user array
 * @param   $userdata (array) The updated user array
 * 
 * @return  array
 */
function annuaire_change_email_mail_message( $email_change_mail, $user, $userdata ) 
{
    // set content type to html
    add_filter( 'wp_mail_content_type', 'wpmail_content_type' );

    ob_start();
    include get_template_directory() . '/emails/header.php';
    include plugin_dir_path( __FILE__ ) . '/template/email/email_changed_email.php';
    include get_template_directory() . '/emails/footer.php';
    $message = ob_get_contents();
    ob_end_clean();

    $email_change_mail[ 'message' ] = $message;
    return $email_change_mail;;
}
add_filter( 'email_change_email', 'annuaire_change_email_mail_message', 10, 3 );


/**
 * wpmail_content_type
 * allow html emails
 *
 * @return string
 */
function wpmail_content_type() 
{
    return 'text/html';
}







?>