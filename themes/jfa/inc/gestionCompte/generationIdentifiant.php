<?php

require_once('../../../../../wp-load.php');

// Recuperation des variables transmises
$nomStructure = $_POST['nomStructure'];
$userNicename = sanitize_title($nomStructure);

if ( strlen($userNicename) > 49 )
{
	while ( strlen($userNicename) > 49)
	{
		$userNicename = substr( $userNicename, 0, strripos( $userNicename, '-' ) );
	}
}

// On crée un identifiant à partir du nom de la structure
$identifiant = $userNicename;

// On vérifie que l'identifiant n'existe pas déjà, sinon on retourne un identifiant former identifiant-x (exemple: darjanoub-1)
$identifiantModifie = false;

while ( !validate_username($identifiant) || username_exists($identifiant) )
{
	$identifiant = $identifiant . "-" . mt_rand(1, 100);
	$identifiantModifie = true;
}

if ( $identifiantModifie && strlen($userNicename) < 46 )
	$userNicename .= "-" . mt_rand(1, 100);
else if ( $identifiantModifie && strlen($userNicename) > 45 )
{
	while ( strlen($userNicename) > 45)
	{
		$userNicename = substr( $userNicename, 0, strripos( $userNicename, '-' ) );
	}
	$userNicename .= "-" . mt_rand(1, 100);
}

$retour = array();
$retour['identifiant'] = $identifiant;
$retour['userNicename'] = $identifiant;
$retour['urlAuteur'] = get_site_url()."/acteur/".$userNicename;
 	 
echo json_encode($retour);
?>