<?php
require_once('../../../../../wp-load.php');
$retour['succes'] = 0;

// On vide les variables ciblees
if ( update_post_meta($_POST['idPost'], $_POST['nomVariable'], '') )
	$retour['succes'] = 1;

if ( update_post_meta($_POST['idPost'], $_POST['nomVariable'].'Id', '') )
	$retour['succes'] = 1;

echo json_encode($retour);
?>