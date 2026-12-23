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
//$tabRetour['score'] 	= 1;
//$tabRetour['redirectTo'] = $_POST['redirectTo'];

// ------------------------------------------------
// VALEURS OBLIGATOIRES
// ------------------------------------------------
$clientMajSonPrenom			= isset($_POST['clientMajSonPrenom']) ? $_POST['clientMajSonPrenom'] : "";
$clientMajSonNom			= isset($_POST['clientMajSonNom']) ? $_POST['clientMajSonNom'] : "";
$clientMajModifiePar		= isset($_POST['clientMajModifiePar']) ? $_POST['clientMajModifiePar'] : "";
//$centreOfUser		= isset($_POST['centreOfUser']) ? $_POST['centreOfUser'] : "";
$clientMajID			= isset($_POST['clientMajID']) ? $_POST['clientMajID'] : "";


$tabRetour['clientMajSonNom'] 			= $clientMajSonNom;
$tabRetour['clientMajModifiePar'] 		= $clientMajModifiePar;
$tabRetour['clientMajID'] 				= $clientMajID;

$goToTraitement = ($clientMajID != '')  &&  ($clientMajModifiePar != '')  && ($clientMajSonNom != '')   ;

if ($clientMajModifiePar != $current_user->ID) $goToTraitement = false;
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
	$clientMajSexe					= isset($_POST['clientMajSexe'])		 	? $_POST['clientMajSexe'] : "Femme";
	$clientMajDDN					= isset($_POST['clientMajDDN'])		 	? $_POST['clientMajDDN'] : "";
	$clientMajEmail					= isset($_POST['clientMajEmail']) 			? $_POST['clientMajEmail'] : "";
	$clientMajTel					= isset($_POST['clientMajTel'])		 	? $_POST['clientMajTel'] : "";	
	$clientRue					= isset($_POST['clientRue'])		 	? $_POST['clientRue'] : "";
	$clientCP					= isset($_POST['clientCP']) 			? $_POST['clientCP'] : "";
	$clientVille				= isset($_POST['clientVille']) 			? $_POST['clientVille'] : "";

	$clientMajCommentaires			= isset($_POST['clientMajCommentaires']) 	? $_POST['clientMajCommentaires'] : "";
	$clientMajEmailAutorise			= isset($_POST['clientMajEmailAutorise']) 	? $_POST['clientMajEmailAutorise'] : 0;
	if (strtolower($clientMajEmailAutorise) == "on") 	$clientMajEmailAutorise = 1;
	else $clientMajEmailAutorise = 0;

	$clientMajSMSAutorise			= isset($_POST['clientMajSMSAutorise']) 	? $_POST['clientMajSMSAutorise'] : 0;
	if (strtolower($clientMajSMSAutorise) == "on") 		$clientMajSMSAutorise = 1;
	else 	$clientMajSMSAutorise = 0;

	$clientMajAppelAutorise			= isset($_POST['clientMajAppelAutorise']) 	? $_POST['clientMajAppelAutorise'] : 0;
	if (strtolower($clientMajAppelAutorise) == "on") 		$clientMajAppelAutorise = 1;
	else 	$clientMajAppelAutorise = 0;

	$clientMajWhatsappAutorise			= isset($_POST['clientMajWhatsappAutorise']) 	? $_POST['clientMajWhatsappAutorise'] : 0;
	if (strtolower($clientMajWhatsappAutorise) == "on") 	$clientMajWhatsappAutorise = 1;
	else 	$clientMajWhatsappAutorise = 0;
	
	// $clientMajAppartementID			= isset($_POST['clientMajAppartementID']) 	? $_POST['clientMajAppartementID'] : "0";
	// $clientMajTypeClient			= isset($_POST['clientMajTypeClient']) 	? $_POST['clientMajTypeClient'] : "0";
	$clientMajLangue				= isset($_POST['clientMajLangue']) 	? $_POST['clientMajLangue'] : "FR";
	
	$clientCentreID					= isset($_POST['clientCentreIDMaj']) 	? $_POST['clientCentreIDMaj'] : "";
	
	
	$args["clientCentreID"] 		= $clientCentreID;
	$args["clientSonNom"] 			= trim(strtoupper($clientMajSonNom));
	$args["clientSonPrenom"]  		= $clientMajSonPrenom;
	$args["clientCommentaires"] 	= $clientMajCommentaires;
	$args["clientDDN"] 				= $clientMajDDN;
	$args["clientSexe"]  			= $clientMajSexe;
	$args["clientEmail"] 			= $clientMajEmail;
	$args["clientTel"] 				= $clientMajTel;
	$args["clientRue"] 				= $clientRue;
	$args["clientCP"] 				= $clientCP;
	$args["clientVille"] 				= $clientVille;

	$args["clientEmailAutorise"] 	= $clientMajEmailAutorise;
	$args["clientSMSAutorise"] 		= $clientMajSMSAutorise;
	$args["clientAppelAutorise"] 	= $clientMajAppelAutorise;
	$args["clientWhatsappAutorise"] 	= $clientMajWhatsappAutorise;

	$args["clientTypeClient"] 		= $clientMajTypeClient;
	$args["clientLangue"] 			= $clientMajLangue;
	$args["clientMajDateAdmission"] = isset($_POST['clientMajDateAdmission']) 	? $_POST['clientMajDateAdmission'] : "";


	
	$tmpCli = new cClient(["ID" => $clientMajID ]);
	$retourInsert = $tmpCli->update($args,$clientMajModifiePar);

	// $unstatut 			= get_term_by('slug', $clientMajStatutClient, 'statut-client');
    // wp_set_post_terms( $retourInsert, array($unstatut->term_id), 'statut-client' );

	// $tabRetour['tabFiche'] 	= $tabFiche;
	$tabRetour['args'] 	= $args;
	$tabRetour['redirectTo'] = get_permalink($clientMajID);


	if ( is_wp_error($retourInsert) )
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

}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>