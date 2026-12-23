<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../../../../../wp-load.php');

global $wpdb;

$identifiant 	= isset($_POST['']) ? $_POST[''] : '';
$password1 		= isset($_POST['password1']) ? $_POST['password1'] : '';
$email 			= isset($_POST['email']) ? $_POST['email'] : '';
$nom 			= isset($_POST['nom']) ? $_POST['nom'] : '';
$prenom 		= isset($_POST['prenom']) ? $_POST['prenom'] : '';

if ( !email_exists($email) )
{
	if ( $prenom!='' && $nom!='' && $password1!='' && $email!='' )
	{
		# ----------------------------------------------------------------------
		# Generation d'un identifiant WordPress valide et disponible
		# ----------------------------------------------------------------------
		$identifiantFinal = $identifiant = sanitize_title( $prenom . '_' . $nom );	

		while ( !validate_username($identifiantFinal) || username_exists($identifiantFinal) )
		{
			$identifiantFinal = $identifiant . '_' . mt_rand( 5, 99999 );
		}
		
		$tabRetour['identifiantFinal'] = $identifiantFinal ;
		$tabRetour['password1'] = $password1 ;
		$tabRetour['email'] = $email;

		add_filter( 'wpmu_signup_user_notification', '__return_false' );

		# ----------------------------------------------------------------------
		# Creation du compte WordPress en multisite
		# ----------------------------------------------------------------------
		$idUtilisateur = wpmu_create_user( $identifiantFinal, $password1, $email );
		$tabRetour['idUtilisateur'] = $idUtilisateur;

		if ( $idUtilisateur==false )
		{
			// Creation du compte WordPress a echouee
			$tabRetour['codeRetour'] = 'erreurCreationCompte'; 	
			$tabRetour['message'] = __( 'Your account was not created. An error arose, if the error persists please contact the person in charge of the site.', '6tem9UserAccount' );
		}
		else
		{
			$tabRetour['codeRetour'] = 'succesCreationCompte';
			$tabRetour['redirect'] = get_page_link(get_page_by_path('mon-compte'));  // Adresse vers laquelle le nouvel utilisateur est dirige
			
			$tabUser['ID'] 				=  $idUtilisateur;
			$tabUser['nickname'] 		= $prenom . ' ' . $nom;
			$tabUser['display_name'] 	= $prenom . ' ' . $nom;
			wp_update_user($tabUser);
			
			// ----------------------------------------------------------------------
			// Sauvegarde des user_meta	
			// ----------------------------------------------------------------------
			$globalMultisite = true; // true = User meta communes a tous les sites
			update_user_option( $idUtilisateur, 'dateCreationCompte', date('Y-m-d'), false ); // Date de création sur le blog courant
			update_user_option( $idUtilisateur, 'first_name', stripslashes($prenom), $globalMultisite );
			update_user_option( $idUtilisateur, 'billing_first_name', stripslashes($prenom), $globalMultisite );
			update_user_option( $idUtilisateur, 'last_name', stripslashes($nom), $globalMultisite );
			update_user_option( $idUtilisateur, 'billing_last_name', stripslashes($nom), $globalMultisite );
			update_user_option( $idUtilisateur, 'billing_company', stripslashes($_POST['entreprise']), $globalMultisite );
			update_user_option( $idUtilisateur, 'billing_phone', $_POST['telephone1'], $globalMultisite );
			update_user_option( $idUtilisateur, 'telephone2', $_POST['telephone2'], $globalMultisite );
			update_user_option( $idUtilisateur, 'billing_address_1', stripslashes($_POST['adresse']), $globalMultisite );
			update_user_option( $idUtilisateur, 'billing_address_2', stripslashes($_POST['adresseSuite']), $globalMultisite );
			update_user_option( $idUtilisateur, 'billing_postcode', $_POST['codePostal'], $globalMultisite );
			update_user_option( $idUtilisateur, 'billing_city', stripslashes($_POST['ville']), $globalMultisite );
			//update_user_option( $idUtilisateur, 'abonnement', stripslashes('test'), $globalMultisite );

			// ----------------------------------------------------------------------
			// On associe le nouvel utilisateur au blog courant
			// On lui attribue le role 'registered'pour etre compatible avec WooCommerce si le plugin est activé
			// ----------------------------------------------------------------------
			if ( is_plugin_active( 'woocommerce/woocommerce.php') )
			{
				if ( isset($_POST['devenirMembre']) )
				{
					add_user_to_blog( $wpdb->blogid, $idUtilisateur, 'registeredPrivateAreaAwaiting' ); 
					fNotifyAdminForNewAwaitingMember($idUtilisateur);
				}
				else
					add_user_to_blog( $wpdb->blogid, $idUtilisateur, 'customer' ); 
			}
			else if ( is_plugin_active( '6tem9Membership/6tem9Membership.php') )
			{
				add_user_to_blog( $wpdb->blogid, $idUtilisateur, 'registeredPrivateAreaAwaiting' );
				fNotifyAdminForNewAwaitingMember($idUtilisateur);
			}
			else
				add_user_to_blog( $wpdb->blogid, $idUtilisateur, 'customer' ); 

			# ----------------------------------------------------------------------
			# Confirmation d'inscription
			# ----------------------------------------------------------------------
			fNotifyNewUserRegistration( $idUtilisateur, $password1 );
			// ----------------------------------------------------------------------
			// Connexion de l'utilisateur
			// ----------------------------------------------------------------------
			$tabRetourConnexion = fConnexionWordpress( $email, $password1, '' );
			// Si $tabRetourConnexion['code'] est en erreur si la connexion a echouee
			if ( $tabRetourConnexion['code']=='error' )
				$tabRetour['message'] = __( 'Your account was created.', '6tem9UserAccount' );
			else
				$tabRetour['message'] = __( 'Your account was created. You go to be automatically connected and redirected to the homepage of the site.', '6tem9UserAccount' );
		}	
	}
	else
	{
		$tabRetour['codeRetour'] = 'erreurChampObligatoire';
		$tabRetour['message'] = __( 'Your account was not created. Certain compulsory fields are missing.', '6tem9UserAccount' );
	}
}
else
{
	$tabRetour['codeRetour'] = 'erreurEmailExiste';
	$tabRetour['message'] = __( 'Sorry, that email address is already used!' );
}
echo json_encode($tabRetour);
?>