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

$author_id = $_POST['author_id'];


$goToTraitement = true;

if ($author_id != $current_user->ID) 
{
	$tabRetour['success'] = false;
	$tabRetour['reason'] = 'ERR01 => wrong user';
	$goToTraitement = false;
}

if ( !isset($_POST['userIDaSupprimer']) || ( $_POST['userIDaSupprimer'] == '' )   )
{
	
	$tabRetour['success'] 	= false;
	$tabRetour['reason'] 	= 'ERR02 => no user to modify';
	$goToTraitement 		= false;
	
}

// ------------------------------------------------
// TRAITEMENT SI OK
// ------------------------------------------------
if ( $goToTraitement )
{
	
	$userID 		= ( isset($_POST['userIDaSupprimer']) 		&& ( $_POST['userIDaSupprimer'] != '') ) 			?  trim($_POST['userIDaSupprimer']) 			: '' ;	
	// -------------------------------------------------
	// Tout doit être saisi
	// sauf l'email
	// -------------------------------------------------
	if ( $userID == '' )
	{
		$tabRetour['success'] = false;
		$tabRetour['reason'] = 'ERR02 => Data empty';
		// if ( $userPass == '' ) $tabRetour['reason'] .= 'userPass'; 
		 if ( $userID == '' ) $tabRetour['reason'] .= 'userID'; 
	}
	// -------------------------------------------------
	// On peut traiter
	// -------------------------------------------------
	else
	{					
		$tabRetour['success'] = true;

		$userdata = array
					(
						'ID'			=> $userID ,
						//'user_login'	=> strtolower($userName.$userLastname) ,
						// 'user_email'	=> $userEmail ,
						// 'display_name'	=> $userName.' '.$userLastname ,
						// 'first_name'	=> $userName ,
						// 'last_name'		=> $userLastname ,
						'role'			=> 'ancien'
					);

		$tabRetour['userdata'] = $userdata;
		
		$new_user_id = wp_update_user( $userdata ) ;

		$tabRetour['new_user_id'] = $new_user_id;

		if ( ! is_wp_error( $new_user_id ) ) 
		{
			//$tabRetour['message'] = 'User created : '. $new_user_id;
	    	// on dit s'il est actif ou non
			update_user_meta( $new_user_id , 'userActive' , 0 );					
			update_user_meta( $new_user_id , 'supprimePar' , $author_id );
			// ne pas sérialiser les centres								
		}
		else
		{					
			$tabRetour['success'] = false;
			$tabRetour['reason'] = 'ERR05 => error while deleting user';
		}	

	}

}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>