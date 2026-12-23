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
$tabRetour['lepost'] 	= $_POST;
$tabRetour['retourCreationWPUser'] = "inconnu";
//$tabRetour['redirectTo'] = $_POST['redirectTo'];

// ------------------------------------------------
// VALEURS OBLIGATOIRES
// ------------------------------------------------
$clientSonNom		= isset($_POST['clientSonNom']) ? $_POST['clientSonNom'] : "";
$clientSonPrenom	= isset($_POST['clientSonPrenom']) ? $_POST['clientSonPrenom'] : "";
$clientDateCreation	= isset($_POST['clientDateCreation']) ? $_POST['clientDateCreation'] : "";
$clientCreePar		= isset($_POST['clientCreePar']) ? $_POST['clientCreePar'] : "";
//$centreOfUser		= isset($_POST['centreOfUser']) ? $_POST['centreOfUser'] : "";

$tabRetour['clientSonNom'] 			= $clientSonNom;
$tabRetour['clientDateCreation'] 	= $clientDateCreation;
$tabRetour['clientCreePar'] 		= $clientCreePar;

$goToTraitement = ($clientSonNom != '') && ($clientDateCreation != '') && ($clientCreePar != '')  ;

if ($clientCreePar != $current_user->ID) $goToTraitement = false;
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
	//$clientOrigine				= isset($_POST['clientOrigine']) 		? $_POST['clientOrigine'] : "";
	$clientDateAdmission		= isset($_POST['clientDateAdmission']) 	? $_POST['clientDateAdmission'] : date('Y-m-d');
	$clientSexe					= isset($_POST['clientSexe'])		 	? $_POST['clientSexe'] : "Femme";
	$clientDDN					= isset($_POST['clientDDN'])		 	? $_POST['clientDDN'] : "";
	$clientEmail				= isset($_POST['clientEmail']) 			? $_POST['clientEmail'] : "";
	$clientTel					= isset($_POST['clientTel'])		 	? $_POST['clientTel'] : "";
	$clientRue					= isset($_POST['clientRue'])		 	? $_POST['clientRue'] : "";
	$clientCP					= isset($_POST['clientCP']) 			? $_POST['clientCP'] : "";
	$clientVille				= isset($_POST['clientVille']) 			? $_POST['clientVille'] : "";
	// $clientSituationF			= isset($_POST['clientSituationF']) 	? $_POST['clientSituationF'] : "";
	// $clientCSP					= isset($_POST['clientCSP']) 			? $_POST['clientCSP'] : "";
	$clientLangue			= isset($_POST['clientLangue']) 	? $_POST['clientLangue'] : "";
	// $clientEntreprise			= isset($_POST['clientEntreprise']) 	? $_POST['clientEntreprise'] : "";
	// $clientEntrepriseVille		= isset($_POST['clientEntrepriseVille']) 	? $_POST['clientEntrepriseVille'] : "";
	// $clientConstitution			= isset($_POST['clientConstitution']) 	? $_POST['clientConstitution'] : "";
	//$clientStatutClient			= isset($_POST['clientStatutClient']) 	? $_POST['clientStatutClient'] : "";
	$clientCentreID					= isset($_POST['clientCentreID']) 	? $_POST['clientCentreID'] : "";
	//$clientTypeClient				= isset($_POST['clientTypeClient']) 	? $_POST['clientTypeClient'] : "";

	$clientCommentaires				= isset($_POST['clientCommentaires']) 	? $_POST['clientCommentaires'] : "";
	$clientEmailAutorise			= isset($_POST['clientEmailAutorise']) 	? $_POST['clientEmailAutorise'] : 0;
	if (strtolower($clientEmailAutorise) == "on") 	$clientEmailAutorise = 1;
	else	$clientEmailAutorise = 0;

	$clientSMSAutorise			= isset($_POST['clientSMSAutorise']) 	? $_POST['clientSMSAutorise'] : 0;
	if (strtolower($clientSMSAutorise) == "on") 		$clientSMSAutorise = 1;
	else	$clientSMSAutorise = 0;

	$clientAppelAutorise			= isset($_POST['clientAppelAutorise']) 	? $_POST['clientAppelAutorise'] : 0;
	if (strtolower($clientAppelAutorise) == "on") 		$clientAppelAutorise = 1;
	else	$clientAppelAutorise = 0;

	$clientWhatsappAutorise			= isset($_POST['clientWhatsappAutorise']) 	? $_POST['clientWhatsappAutorise'] : 0;
	if (strtolower($clientWhatsappAutorise) == "on") 		$clientAppelAutorise = 1;
	else	$clientWhatsappAutorise = 0;

	// $clientMedecinTraitant			= isset($_POST['clientMedecinTraitant']) 	? $_POST['clientMedecinTraitant'] : "";


	
	// $tmpDate = new DateTime($rdvDate." ".$rdvTime , new DateTimeZone('Europe/Paris'));
	// //$rdvTimestamp =  $tmpDate->format("U");
	// $rdvTimestamp =  $tmpDate->getTimestamp();

	// Create post object	
	$args["clientCentreID"] 		= $clientCentreID;
	$args["clientSonNom"] 			= trim(strtoupper($clientSonNom));
	$args["clientSonPrenom"]  		= $clientSonPrenom;
	$args["clientCommentaires"] 	= $clientCommentaires;
	$args["clientDateCreation"] 	= $clientDateCreation;
	$args["clientDDN"] 				= $clientDDN;
	$args["clientSexe"]  			= $clientSexe;
	$args["clientEmail"] 			= $clientEmail;
	$args["clientTel"] 				= $clientTel;
	$args["clientRue"] 				= $clientRue;
	$args["clientCP"] 				= $clientCP;
	$args["clientVille"] 			= $clientVille;
	$args["clientDateAdmission"] 	= $clientDateAdmission;
	$args["clientEmailAutorise"] 	= $clientEmailAutorise;
	$args["clientSMSAutorise"] 		= $clientSMSAutorise;
	$args["clientAppelAutorise"] 	= $clientAppelAutorise;
	$args["clientWhatsappAutorise"] = $clientWhatsappAutorise;

	//$args["clientTypeClient"] 		= $clientTypeClient;
	$args["clientLangue"] 			= $clientLangue;


	$retourInsert = cClient::create($args,$clientCreePar);


	//$tabFiche['ID'] = $_POST['modal_rdv_id'];
	//$retourInsert = wp_update_post( $tabFiche );

	// $unstatut 			= get_term_by('slug', $clientStatutClient, 'statut-client');
    // wp_set_post_terms( $retourInsert, array($unstatut->term_id), 'statut-client' );

	$tabRetour['tabFiche'] 	= $tabFiche;
	$tabRetour['redirectTo'] = get_permalink($retourInsert);


	if ( is_wp_error($retourInsert) || $retourInsert == -1 )
	{
		$tabRetour['code'] = 'error';
		$tabRetour['erreur'] = 'postNoCreate';
		$tabRetour['message'] = '
			<blockquote class="blockquote bq-danger">
			    <p class="bq-title">Erreur</p>
			    <p>
			    Une erreur est survenue,  Essayez à nouveau de valider le formulaire.
			    <br/>Si l\'erreur persiste veuillez contacter le responsable du site.
			    </p>
			</blockquote>
		';
	}
	// SI C'EST BON ON CREE Le USER CORRESPONDANT
	else
	{
		$leClient = new cClient(["ID" => $retourInsert] );
		$retourCreationWPUser = $leClient->createWPUser();
		$tabRetour['retourCreationWPUser'] = $retourCreationWPUser;

		// Provisoire le temps de trouver pourquoi l'ajax ne marche pas
		header("Location: ".$tabRetour['redirectTo']);
	}

}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>