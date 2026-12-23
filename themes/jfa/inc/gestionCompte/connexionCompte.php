<?php
/**
 * Connexion d'un compte
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    pcn
 * @subpackage pcn/inc/gestionCompte
 */

require_once( '../../../../../wp-load.php' );
session_start();

# --------------------------------------------------------
# Get the login parameters

$login = isset($_POST['login']) ? $_POST['login'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$redirectTo = isset($_POST['redirectTo']) ? $_POST['redirectTo'] : '';
$redirectToActivation = isset($_POST['redirectToActivation']) ? $_POST['redirectToActivation'] : '';
$rememberMe = isset($_POST['rememberMe']) ? $_POST['rememberMe'] : '';
$favoriteID = isset( $_POST['favoriteID'] ) && $_POST['favoriteID'] != '' ? $_POST['favoriteID'] : '';
$favoritemetakey = isset( $_POST['favoritemetakey'] ) && $_POST['favoritemetakey'] != '' ? $_POST['favoritemetakey'] : '';
$redirectCustom = isset( $_POST['redirect_to'] ) && $_POST['redirect_to'] != '' ? $_POST['redirect_to'] : '';

$redirectTo = $redirectCustom != '' ? $redirectCustom : $redirectTo;
$redirectToActivation =  $redirectCustom != '' ? $redirectCustom : $redirectToActivation;

$tabUserLoginData = array(); // Contains all the user login informations
$returnTab = array(); // Returned table, with codes for error or success messages

// If the login is an email address
if ( filter_var($login, FILTER_VALIDATE_EMAIL) )
{
	// We get the user login linked to the address
	$user = get_user_by( 'email', $login );
	$tabUserLoginData['user_login'] = $user->user_login;
} 
else if ( $login != "" ) 
{
	$user = get_user_by( 'login', $login );
	$tabUserLoginData['user_login'] = $login;
}

$tabUserLoginData['user_password'] = $password;
$tabUserLoginData['remember'] = $rememberMe;

if ( email_exists($user->user_email) && !is_user_member_of_blog($user->ID) && get_current_blog_id() != 1 )
{
	// User don't associate to the blog
	// redirect to account activation
	$_SESSION['email'] = $user->user_email;
	$returnTab['codeRetour'] = "success";
	$returnTab['redirect'] = $redirectToActivation;	

    if ( $favoriteID != '' && $favoritemetakey != '' )
    {
        $favorite = new favoriteManager('log');
        $favorite->addFavoriteByUserID( $user->ID, $favoriteID, $favoritemetakey);
    }
}
else
{
	$user = wp_signon( $tabUserLoginData ); // Login
	if ( is_wp_error($user) )
	{
		$returnTab['codeRetour'] = "error";
		$returnTab['message'] = '<div class="alert alert-warning p-2 mt-1 mb-2">' . __( 'Incorrect username or password.' ) . '</div>';
		$returnTab['redirect'] = '';
	}
	else
	{  
		// User associate to the blog
		$returnTab['codeRetour'] = "success";
		$returnTab['message'] = '<div class="alert alert-success p-2 mt-1 mb-2">' . __( 'You have logged in successfully.' ) . '</div>';
		$returnTab['redirect'] = get_home_url()."/espace-personnel-tableau-de-bord/";//$redirectTo;
		wp_set_current_user( $user->ID );

		if ( $favoriteID != '' && $favoritemetakey != '' )
	    {
	        $favorite = new favoriteManager('log');
	        $favorite->addFavoriteByUserID( $user->ID, $favoriteID, $favoritemetakey);
	    }
	}
}

echo json_encode($returnTab);
?>