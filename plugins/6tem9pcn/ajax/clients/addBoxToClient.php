<?php
// =======================================================
// =
// =
// = AJAX pour CREER un nouveau client
// =
// =
// =======================================================
header('Content-Type: application/json');

require_once('../../../../../wp-load.php');
$current_user           = wp_get_current_user();

global $current_user;
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

$tabRetour 				= array();
$tabRetour['success'] 	= true;
$tabRetour['lepost'] 	= $_POST;
//$tabRetour['retourCreationWPUser'] = "inconnu";

// ------------------------------------------------
// VALEURS OBLIGATOIRES
// ------------------------------------------------
$clientID		= isset($_POST['leClientID']) ? $_POST['leClientID'] : "";
$date			= date("Y-m-d H:i:s");
$idUser			= isset($_POST['idUser']) ? $_POST['idUser'] : "";


$tabRetour['clientID'] 			= $clientID;
$tabRetour['date'] 				= $date;
$tabRetour['idUser'] 			= $idUser;
$tabRetour['current_userID']  	= $current_user->ID;

$goToTraitement = ($clientID != '') && ($idUser != '')  ;
if ( !$goToTraitement )
{
	$tabRetour['success'] = false;
	$tabRetour['reason'] = 'ERR01 => goToTraitement';
}
else
{
	if ($idUser != $current_user->ID) $goToTraitement = false;
	if ( !$goToTraitement )
	{
		$tabRetour['success'] = false;
		$tabRetour['reason'] = 'ERR02 => goToTraitement';
	}
}

// ------------------------------------------------
// GO ?
// ------------------------------------------------
if ( $goToTraitement )
{
	$leClient = new cClient(['ID' => $clientID] , $idUser	);

	
		$tabRetour['boxID'] = $_POST['formAddBoxToClient-BoxID'];
		$tabRetour['success'] = true;
		$tabRetour['tab'] = $leClient->associateToBox($_POST['formAddBoxToClient-BoxID']);
		$tabRetour['redirectTo'] = $_POST['redirectTo'];
		$tabRetour['message'] = '<div class="alert alert-success mt-1 p-2">'.__('Le client vient d\être associé au box',"6tem9pcn").'</div>';
	
}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>