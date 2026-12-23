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
// ------------------------------------------------
// TRAITEMENT SI OK
// ------------------------------------------------
if ( $goToTraitement )
{
	$userPass 		= ( isset($_POST['userPass']) 		&& ( $_POST['userPass'] != '') ) 		?  trim($_POST['userPass']) 		: '' ;	
	$userName 		= ( isset($_POST['userName']) 		&& ( $_POST['userName'] != '') ) 		?  trim($_POST['userName']) 		: '' ;	
	$userLastname 	= ( isset($_POST['userLastname']) 	&& ( $_POST['userLastname'] != '') ) 	?  trim($_POST['userLastname']) 	: '' ;	
	$userEmail 		= ( isset($_POST['userEmail']) 		&& ( $_POST['userEmail'] != '') ) 		?  trim($_POST['userEmail']) 		: '' ;	
	$userRole 		= ( isset($_POST['userRole']) 		&& ( $_POST['userRole'] != '') ) 		?  $_POST['userRole'] 				: '' ;	
	$userActive 	= ( isset($_POST['userActive']) 	&& ( $_POST['userActive'] != '') ) 		?  $_POST['userActive']			 	: '' ;	
	$centres 		= ( isset($_POST['centres']) 		&& ( $_POST['centres'] != '') ) 		?  $_POST['centres'] 				: '' ;	
	$userAdeli 		= ( isset($_POST['userAdeli']) 	&& ( $_POST['userAdeli'] != '') ) 		?  $_POST['userAdeli']			 	: '' ;	

	//$tabRetour["centre"] = $centre;
	// -------------------------------------------------
	// Tout doit être saisi
	// -------------------------------------------------
	if ( $userPass == '' || $userName == '' || $userLastname == '' || $userEmail == '' || $userRole == '' || $userActive == '' || $centres == ''  )
	{
		$tabRetour['success'] = false;
		$tabRetour['reason'] = 'ERR02 => Data empty';
		// if ( $userPass == '' ) $tabRetour['reason'] .= 'userPass'; 
		// if ( $userName == '' ) $tabRetour['reason'] .= 'userName'; 
		// if ( $userLastname == '' ) $tabRetour['reason'] .= 'userLastname'; 
		// if ( $userEmail == '' ) $tabRetour['reason'] .= 'userEmail'; 
		// if ( $userRole == '' ) $tabRetour['reason'] .= 'userRole'; 
		// if ( $userActive == '' ) $tabRetour['reason'] .= 'userActive'; 
		// if ( $centres == '' ) $tabRetour['reason'] .= 'centres'; 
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
			if (strlen($userPass) < 8)
			{
				$tabRetour['success'] = false;
				$tabRetour['reason'] = 'ERR04 => pwd weak';
			}
			else
			{			
				$tabRetour['success'] = true;
	
				$userdata = array
							(
								'user_pass'		=> $userPass ,
								'user_login'	=> strtolower($userName.$userLastname) ,
								'user_email'	=> $userEmail ,
								'display_name'	=> $userName.' '.$userLastname ,
								'first_name'	=> $userName ,
								'last_name'		=> $userLastname ,
								'role'			=> $userRole 
							);

				$tabRetour['userdata'] = $userdata;

				$new_user_id = wp_insert_user( $userdata ) ;
 
				
				if ( ! is_wp_error( $new_user_id ) ) 
				{
				    //$tabRetour['message'] = 'User created : '. $new_user_id;
			    	// on dit s'il est actif ou non
					update_user_meta( $new_user_id , 'userActive' , $userActive );					
					update_user_meta( $new_user_id , 'creePar' , $author_id );
					update_user_meta( $new_user_id , 'adeli' , $userAdeli );
					// ne pas sérialiser les centres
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