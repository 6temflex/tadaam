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
$clientMajSonPrenom			= isset($_POST['reservationClientPrenom']) ? $_POST['reservationClientPrenom'] : "";
$clientMajSonNom			= isset($_POST['reservationClientNom']) ? $_POST['reservationClientNom'] : "";
$clientMajModifiePar		= isset($_POST['clientMajModifiePar']) ? $_POST['clientMajModifiePar'] : "";
//$centreOfUser		= isset($_POST['centreOfUser']) ? $_POST['centreOfUser'] : "";
$clientMajID			= isset($_POST['clientMajID']) ? $_POST['clientMajID'] : "";


$tabRetour['clientMajSonNom'] 			= $clientMajSonNom;
$tabRetour['clientMajModifiePar'] 		= $clientMajModifiePar;
$tabRetour['clientMajID'] 				= $clientMajID;

$goToTraitement = ($clientMajID != '')  && ($clientMajSonNom != '')   ;

//if ($clientMajModifiePar != $current_user->ID) $goToTraitement = false;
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
	$clientMajEmail					= isset($_POST['reservationClientEmail']) 			? $_POST['reservationClientEmail'] : "";
	$clientMajTel					= isset($_POST['reservationClientTel'])		 	? $_POST['reservationClientTel'] : "";	
	$clientRue					= isset($_POST['reservationClientRue'])		 	? $_POST['reservationClientRue'] : "";
	$clientCP					= isset($_POST['reservationClientCP']) 			? $_POST['reservationClientCP'] : "";
	$clientVille				= isset($_POST['reservationClientVille']) 			? $_POST['reservationClientVille'] : "";

	$clientMajCommentaires			= isset($_POST['reservationClientCommentaires']) 	? $_POST['reservationClientCommentaires'] : "";
	$societe			= isset($_POST['reservationClientSociete']) 	? $_POST['reservationClientSociete'] : "";
	
	$args["clientTvaIntracom"]			= isset($_POST['reservationClientTvaIntracom']) 	? $_POST['reservationClientTvaIntracom'] : "";
	$args["clientSiret"]			= isset($_POST['reservationClientSiret']) 	? $_POST['reservationClientSiret'] : "";
	
	
	$args["clientSonNom"] 			= trim(strtoupper($clientMajSonNom));
	$args["clientSonPrenom"]  		= trim(strtoupper($clientMajSonPrenom));
	$args["clientCommentaires"] 	= $clientMajCommentaires;
	//$args["clientDDN"] 				= $clientMajDDN;
	//$args["clientSexe"]  			= $clientMajSexe;
	$args["clientEmail"] 			= $clientMajEmail;
	$args["clientTel"] 				= $clientMajTel;
	$args["clientRue"] 				= $clientRue;
	$args["clientCP"] 				= $clientCP;
	$args["clientVille"] 				= $clientVille;
	$args["clientSociete"] 				= $societe;

	// $args["clientEmailAutorise"] 	= $clientMajEmailAutorise;
	// $args["clientSMSAutorise"] 		= $clientMajSMSAutorise;
	// $args["clientAppelAutorise"] 	= $clientMajAppelAutorise;
	// $args["clientWhatsappAutorise"] 	= $clientMajWhatsappAutorise;

	// $args["clientTypeClient"] 		= $clientMajTypeClient;
	// $args["clientLangue"] 			= $clientMajLangue;
	// $args["clientMajDateAdmission"] = isset($_POST['clientMajDateAdmission']) 	? $_POST['clientMajDateAdmission'] : "";


	
	$tmpCli = new cClient(["ID" => $clientMajID ]);
	$retourInsert = $tmpCli->update($args,$clientMajModifiePar);
	
	//$tabRetour['_FILES'] = $_FILES;

    // ---------------------------------------------------------------
	// LES DOCUMENTS
    // ---------------------------------------------------------------
	// These files need to be included as dependencies when on the front end.
    require_once( ABSPATH . 'wp-admin/includes/image.php' );
    require_once( ABSPATH . 'wp-admin/includes/file.php' );
    require_once( ABSPATH . 'wp-admin/includes/media.php' );
    // ---------------------------------------------------------------
    // IDENTITE CHARGEE ??
    // ---------------------------------------------------------------
    if ( 
            //isset( $_POST['formClientMesDonneesPersonnelles-responsabilite_nonce'], $retourInsert ) 
             wp_verify_nonce( $_POST['formClientMesDonneesPersonnelles-responsabilite_nonce'], 'formClientMesDonneesPersonnelles-responsabilite' )
            // && current_user_can( 'edit_post', $retourInsert )
    		// isset($_FILES["formClientMesDonneesPersonnelles-ci"]) 
    		// && $_FILES['formClientMesDonneesPersonnelles-ci'] != ""
        ) 
    {
        // The nonce was valid and the user has the capabilities, it is safe to continue.
         // Let WordPress handle the upload.
        $uploadedfile = $_FILES['formClientMesDonneesPersonnelles-ci'];
        $attachment_id = media_handle_upload( 'formClientMesDonneesPersonnelles-ci', $retourInsert );
        
        if ( is_wp_error( $attachment_id ) ) 
        {
            // There was an error uploading the image.
            $tabRetour['fichier-ci'] = "Erreur dans le chargement du fichier";
        } 
        else 
        {
            // The image was uploaded successfully!
            $tmpCli->setDocumentOne("identite",wp_get_attachment_url($attachment_id));
            $tabRetour['fichier-ci'] = "fichier chargé";
        }
    }
    else
    {
        //$tabRetour['nonce'] = "error";
        $tabRetour['fichier-ci'] = "pas de fichier";
    }
    // ---------------------------------------------------------------
    // REsponsabilite CHARGEE ??
    // ---------------------------------------------------------------
    if ( 
            //isset( $_POST['formClientMesDonneesPersonnelles-responsabilite_nonce'], $retourInsert ) 
             wp_verify_nonce( $_POST['formClientMesDonneesPersonnelles-responsabilite_nonce'], 'formClientMesDonneesPersonnelles-responsabilite' )
            // && current_user_can( 'edit_post', $retourInsert )
    		// isset($_FILES["formClientMesDonneesPersonnelles-ci"]) 
    		// && $_FILES['formClientMesDonneesPersonnelles-ci'] != ""
        ) 
    {
        // The nonce was valid and the user has the capabilities, it is safe to continue.
         // Let WordPress handle the upload.
        $uploadedfile = $_FILES['formClientMesDonneesPersonnelles-responsabilite'];
        $attachment_id = media_handle_upload( 'formClientMesDonneesPersonnelles-responsabilite', $retourInsert );
        
        if ( is_wp_error( $attachment_id ) ) 
        {
            // There was an error uploading the image.
            $tabRetour['fichier-responsabilite'] = "Erreur dans le chargement du fichier";
        } 
        else 
        {
            // The image was uploaded successfully!
            $tmpCli->setDocumentOne("responsabilite",wp_get_attachment_url($attachment_id));
            $tabRetour['fichier-responsabilite'] = "fichier chargé";
        }
    }
    else
    {
        //$tabRetour['nonce'] = "error";
        $tabRetour['fichier-responsabilite'] = "pas de fichier";
    }
    // ---------------------------------------------------------------
    // CI CHARGEE ??
    // ---------------------------------------------------------------
    if ( 
            //isset( $_POST['formClientMesDonneesPersonnelles-responsabilite_nonce'], $retourInsert ) 
             wp_verify_nonce( $_POST['formClientMesDonneesPersonnelles-ci_nonce'], 'formClientMesDonneesPersonnelles-ci' )
            // && current_user_can( 'edit_post', $retourInsert )
    		// isset($_FILES["formClientMesDonneesPersonnelles-ci"]) 
    		// && $_FILES['formClientMesDonneesPersonnelles-ci'] != ""
        ) 
    {
        // The nonce was valid and the user has the capabilities, it is safe to continue.
         // Let WordPress handle the upload.
        $uploadedfile = $_FILES['formClientMesDonneesPersonnelles-ci'];
        $attachment_id = media_handle_upload( 'formClientMesDonneesPersonnelles-ci', $retourInsert );
        
        if ( is_wp_error( $attachment_id ) ) 
        {
            // There was an error uploading the image.
            $tabRetour['fichier-ci'] = "Erreur dans le chargement du fichier";
        } 
        else 
        {
            // The image was uploaded successfully!
            $tmpCli->setDocumentOne("identite",wp_get_attachment_url($attachment_id));
            $tabRetour['fichier-ci'] = "fichier chargé";
        }
    }
    else
    {
        //$tabRetour['nonce'] = "error";
        $tabRetour['fichier-ci'] = "pas de fichier";
    }
    // ---------------------------------------------------------------
    // ASSURANCE CHARGEE ??
    // ---------------------------------------------------------------
    if ( 
            //isset( $_POST['formClientMesDonneesPersonnelles-responsabilite_nonce'], $retourInsert ) 
             wp_verify_nonce( $_POST['formClientMesDonneesPersonnelles-assurance_nonce'], 'formClientMesDonneesPersonnelles-assurance' )
            // && current_user_can( 'edit_post', $retourInsert )
    		// isset($_FILES["formClientMesDonneesPersonnelles-ci"]) 
    		// && $_FILES['formClientMesDonneesPersonnelles-ci'] != ""
        ) 
    {
        // The nonce was valid and the user has the capabilities, it is safe to continue.
         // Let WordPress handle the upload.
        $uploadedfile = $_FILES['formClientMesDonneesPersonnelles-assurance'];
        $attachment_id = media_handle_upload( 'formClientMesDonneesPersonnelles-assurance', $retourInsert );
        
        if ( is_wp_error( $attachment_id ) ) 
        {
            // There was an error uploading the image.
            $tabRetour['fichier-assurance'] = "Erreur dans le chargement du fichier";
        } 
        else 
        {
            // The image was uploaded successfully!
            $tmpCli->setDocumentOne("assurance",wp_get_attachment_url($attachment_id));
            $tabRetour['fichier-assurance'] = "fichier chargé";
        }
    }
    else
    {
        //$tabRetour['nonce'] = "error";
        $tabRetour['fichier-assurance'] = "pas de fichier";
    }
    // ---------------------------------------------------------------
    // KBIS CHARGEE ??
    // ---------------------------------------------------------------
    if ( 
            //isset( $_POST['formClientMesDonneesPersonnelles-responsabilite_nonce'], $retourInsert ) 
             wp_verify_nonce( $_POST['formClientMesDonneesPersonnelles-kbis_nonce'], 'formClientMesDonneesPersonnelles-kbis' )
            // && current_user_can( 'edit_post', $retourInsert )
    		// isset($_FILES["formClientMesDonneesPersonnelles-ci"]) 
    		// && $_FILES['formClientMesDonneesPersonnelles-ci'] != ""
        ) 
    {
        // The nonce was valid and the user has the capabilities, it is safe to continue.
         // Let WordPress handle the upload.
        $uploadedfile = $_FILES['formClientMesDonneesPersonnelles-kbis'];
        $attachment_id = media_handle_upload( 'formClientMesDonneesPersonnelles-kbis', $retourInsert );
        
        if ( is_wp_error( $attachment_id ) ) 
        {
            // There was an error uploading the image.
            $tabRetour['fichier-kbis'] = "Erreur dans le chargement du fichier";
        } 
        else 
        {
            // The image was uploaded successfully!
            $tmpCli->setDocumentOne("kbis",wp_get_attachment_url($attachment_id));
            $tabRetour['fichier-kbis'] = "fichier chargé";
        }
    }
    else
    {
        //$tabRetour['nonce'] = "error";
        $tabRetour['fichier-kbis'] = "pas de fichier";
    }

	$tabRetour['retourInsert'] 	= $retourInsert;
	$tabRetour['args'] 	= $args;
	$tabRetour['redirectTo'] = get_home_url().'/espace-client-mes-informations-personnelles';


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