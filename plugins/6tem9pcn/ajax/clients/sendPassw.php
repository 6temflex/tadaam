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

global $current_user;
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

$tabRetour 				= array();
$tabRetour['success'] 	= true;
$tabRetour['redirectTo'] 	= $_POST5["redirectTo"];
//$tabRetour['lepost'] 	= $_POST;

// ------------------------------------------------
// VALEURS OBLIGATOIRES
// ------------------------------------------------
$sendPassUserID		= isset($_POST['sendPassUserID']) ? $_POST['sendPassUserID'] : "";
$sendPassEnvoyePar	= isset($_POST['sendPassEnvoyePar']) ? $_POST['sendPassEnvoyePar'] : "";
$idUser	= isset($_POST['idUser']) ? $_POST['idUser'] : "";

$goToTraitement = ($sendPassUserID != '') && ($sendPassEnvoyePar != '') && ($idUser != '') && ($idUser == $sendPassEnvoyePar)  ;

if ($sendPassEnvoyePar != $current_user->ID) $goToTraitement = false;
// ------------------------------------------------
// SI PAS DE POST (ce qui ne devrait pas arriver, on vient depuis le post)
// ------------------------------------------------
if ( !$goToTraitement )
{
	$tabRetour['success'] = false;
	$tabRetour['reason'] = 'ERR01 => goToTraitement';
}
// ------------------------------------------------
// SINON TRAITEMENT
// ------------------------------------------------
else
{
		$tabRetour['success'] = true;
		$tabRetour['sendPassUserID'] = $sendPassUserID;
	wp_new_user_notification( $sendPassUserID, null , 'both' );
}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>