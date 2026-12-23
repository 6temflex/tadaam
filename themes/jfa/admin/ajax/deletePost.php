<?php

header('Content-Type: application/json');

require_once('../../../../../wp-load.php');

global $current_user;


$tabRetour = array();
$tabRetour['success'] = true;
$tabRetour['redirectTo'] = $_POST['redirectTo'];

global $current_user;

// PAS D'UTILISATEUR ON FAIT RIEN
if ($current_user == '') 
{
	$tabRetour['success'] = false;
	$tabRetour['reason'] = 'no user';
}
else
{
	// PAS DE POST ON FAIT RIEN
	if (!isset($_POST['postID']) || $_POST['postID'] == ''  ) 
	{
		$tabRetour['success'] = false;
		$tabRetour['reason'] = 'no post';
	}
	else
	{
		// MAUVAIS UTILISATEUR ON FAIT RIEN
		if (!isset($_POST['userID']) || $_POST['userID'] == '' || $_POST['userID'] != $current_user->ID  ) 
		{
			$tabRetour['success'] = false;
			$tabRetour['reason'] = 'wrong user';

		}
		else
		{
			$lePostADelete = get_post($_POST['postID']);
			if ($lePostADelete->post_author != $_POST['userID'] ) 
			{
				$tabRetour['success'] = false;
				$tabRetour['reason'] = 'wrong user form post '.$lePostADelete->post_author;
			}
			else
			{
				wp_delete_post($_POST['postID']);
			}
		}
		
	}	
}




// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

        
?>