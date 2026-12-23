<?php
/**
 * Vérifie qu'un utilisateur existe avec cet email
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    pcn
 * @subpackage pcn/inc/gestionCompte
 */

require_once( '../../../../../wp-load.php' );

$user_login = isset($_POST['user_login']) ? $_POST['user_login'] : '';
if ( $user_login!='' )
	$retour = email_exists($user_login) ? true : false;
else
	$retour = false;
    
echo json_encode( $retour );        
?>