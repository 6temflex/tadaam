<?php

require_once('../../../../../wp-load.php');

$email = $_POST['user_email'];

// Si l'utilisateur est connecté, on ne le bloque pas s'il indique sa propre adresse mail dans le formulaire

$emailConnecte = '';

if ( is_user_logged_in() ) 
{
    global $current_user;
    get_currentuserinfo();

    $emailConnecte = $current_user->user_email;
}


// Contrôle de l'existence de l'adresse e-mail
if( email_exists($email) )
{
	if(is_user_logged_in() && $email == $emailConnecte)
		$retour = true;
	else
    	$retour = false;
}
else
{
    $retour = true;
}
    
echo json_encode($retour);
        
?>