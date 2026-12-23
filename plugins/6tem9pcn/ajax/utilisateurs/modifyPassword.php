<?php
// =======================================================
// =
// =
// = AJAX pour changer un type de contenu vers un autre
// =
// =
// =======================================================
header('Content-Type: application/json');

require_once('../../../../../wp-load.php');

global $current_user;


$tabRetour = array();
$tabRetour['success'] 		= false;
$tabRetour['score'] 		= 0;
$tabRetour['redirectTo'] 	= $_POST['redirectTo'];
//$tabRetour['_POST'] 		= $_POST;

$user_id = $_POST['modifyPasswordUserID'];

$goToTraitement = true;

if ($user_id != $current_user->ID) 
{
	$tabRetour['success'] = false;
	$tabRetour['reason'] = 'ERR01 => wrong user';
	$goToTraitement = false;
}
// ------------------------------------------------
// TRAITEMENT SI OK
// ------------------------------------------------
if ( $goToTraitement )
{
	
	$modifyPassword1 		= ( isset($_POST['modifyPassword1']) && ( $_POST['modifyPassword1'] != '') ) 			
									?  trim($_POST['modifyPassword1']) 			
									: '' ;	
	$modifyPassword2 		= ( isset($_POST['modifyPassword2']) && ( $_POST['modifyPassword2'] != '') ) 		
									?  trim($_POST['modifyPassword2']) 		
									: '' ;	
	// -------------------------------------------------
	// Tout doit être saisi
	// sauf l'email
	// -------------------------------------------------
	if (   ($modifyPassword1 != $modifyPassword2 )
		|| ($modifyPassword1 == "" )
		)
	{
		$tabRetour['success'] = false;
		$tabRetour['reason'] = 'ERR02 => Data empty';
	}
	// -------------------------------------------------
	// On peut traiter
	// -------------------------------------------------
	else
	{
		$user = wp_get_current_user();
		wp_set_password( $modifyPassword1, $user_id );
		// Log-in again.
		wp_set_auth_cookie($user->ID);
		wp_set_current_user($user->ID);
		do_action('wp_login', $user->user_login, $user);
		$tabRetour['success'] = true;
	}
}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>