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

if ( !isset($_POST['userID']) || ( $_POST['userID'] == '' )   )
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
	
	$userID 		= ( isset($_POST['userID']) 		&& ( $_POST['userID'] != '') ) 			?  trim($_POST['userID']) 			: '' ;	
	$userPass 		= ( isset($_POST['userPass']) 		&& ( $_POST['userPass'] != '') ) 		?  trim($_POST['userPass']) 		: '' ;	
	$userName 		= ( isset($_POST['userName']) 		&& ( $_POST['userName'] != '') ) 		?  trim($_POST['userName']) 		: '' ;	
	$userLastname 	= ( isset($_POST['userLastname']) 	&& ( $_POST['userLastname'] != '') ) 	?  trim($_POST['userLastname']) 	: '' ;	
	$userEmail 		= ( isset($_POST['userEmail']) 		&& ( $_POST['userEmail'] != '') ) 		?  trim($_POST['userEmail']) 		: '' ;	
	$userRole 		= ( isset($_POST['userRoleModify']) 		&& ( $_POST['userRoleModify'] != '') ) 		?  $_POST['userRoleModify'] 				: '' ;	
	$userActive 	= ( isset($_POST['userActiveModify']) 	&& ( $_POST['userActiveModify'] != '') ) 		?  $_POST['userActiveModify']			 	: '' ;	
	$centres 		= ( isset($_POST['centres']) 		&& ( $_POST['centres'] != '') ) 		?  $_POST['centres'] 				: '' ;	
	$userAdeliModify 		= ( isset($_POST['userAdeliModify']) 		&& ( $_POST['userAdeliModify'] != '') ) 		?  $_POST['userAdeliModify'] 				: '' ;	

	$tabRetour["userRole"] = $userRole;
	// -------------------------------------------------
	// Tout doit être saisi
	// sauf l'email
	// -------------------------------------------------
	if ( $userID == '' || /*$userPass == '' ||*/ $userName == '' || $userLastname == '' || $userEmail == '' || $userRole == '' || $userActive == '' || $centres == ''  )
	{
		$tabRetour['success'] = false;
		$tabRetour['reason'] = 'ERR02 => Data empty';
		// if ( $userPass == '' ) $tabRetour['reason'] .= 'userPass'; 
		 if ( $userID == '' ) $tabRetour['reason'] .= 'userID'; 
		 if ( $userName == '' ) $tabRetour['reason'] .= 'userName'; 
		 if ( $userLastname == '' ) $tabRetour['reason'] .= 'userLastname'; 
		 if ( $userEmail == '' ) $tabRetour['reason'] .= 'userEmail'; 
		 if ( $userRole == '' ) $tabRetour['reason'] .= 'userRoleModify'; 
		 if ( $userActive == '' ) $tabRetour['reason'] .= 'userActive'; 
	}
	// -------------------------------------------------
	// On peut traiter
	// -------------------------------------------------
	else
	{
		
		// -------------------------------------------------
		// SAUF SI MAUVAIS EMAIL
		// -------------------------------------------------
		if (!is_email($userEmail))
		{
			$tabRetour['success'] = false;
			$tabRetour['reason'] = 'ERR03 => email error';
		}
		// -------------------------------------------------
		// ON CREE
		// -------------------------------------------------
		else
		{
			
			// Vérifier la complexité du mot de passe
			// si le mot de passe est donné
			if ( ($userPass != '') && (strlen($userPass) < 8) )
			{
				$tabRetour['success'] = false;
				$tabRetour['reason'] = 'ERR04 => pwd weak';
			}
			else
			{			
				$tabRetour['success'] = true;
	
				$userdata = array
							(
								'ID'			=> $userID ,
								//'user_login'	=> strtolower($userName.$userLastname) ,
								'user_email'	=> $userEmail ,
								'display_name'	=> $userName.' '.$userLastname ,
								'first_name'	=> $userName ,
								'last_name'		=> $userLastname ,
								'role'			=> $userRole 
							);
				if ($userPass != '') $userdata['user_pass'] = $userPass;

				$tabRetour['userdata'] = $userdata;

				
				$new_user_id = wp_update_user( $userdata ) ;
 
				$tabRetour['new_user_id'] = $new_user_id;
		
				if ( ! is_wp_error( $new_user_id ) ) 
				{
					//$tabRetour['message'] = 'User created : '. $new_user_id;
			    	// on dit s'il est actif ou non
					update_user_meta( $new_user_id , 'userActive' , $userActive );					
					update_user_meta( $new_user_id , 'creePar' , $author_id );
					update_user_meta( $new_user_id , 'adeli' , $userAdeliModify );

					// ne pas sérialiser les centres
					delete_user_meta( $new_user_id , 'centres');
					foreach ($centres as $key => $unCentre) 
					{
						add_user_meta( $new_user_id , 'centres' , $unCentre );
					}			
				}
				else
				{					
					$tabRetour['success'] = false;
					$tabRetour['reason'] = 'ERR05 => error while creating user';
				}
				
			}
			

		}
		


	}






}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>