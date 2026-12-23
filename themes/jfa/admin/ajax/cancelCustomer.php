<?php
// ------------------------------------------------
//
// ARRET DE LA PRISE EN CHARGE DE LA PERSONNE
// => sa fiche passe en statut brouillon, 
// -> sa taxonomie statut passe en arreté
//
// ------------------------------------------------
header( "Content-Type: application/json" );

require_once('../../../../../wp-load.php');
global $current_user;
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');


$tabRetour = array();
$tabRetour['success'] 	= 1;
$tabRetour['code'] 		= 'success';

// ------------------------------------------------
// RECUPERATION DE LA PERSONNE EN QUESTION
// ------------------------------------------------
$idCustomer = isset($_POST['idCustomer']) && $_POST['idCustomer'] != '' ? $_POST['idCustomer'] : '';
if ($idCustomer == '') 
{
	$tabRetour['success'] 	= 0;
	$tabRetour['code'] 		= 'error : pas de fiche a modifier';
}
else
{
	// ------------------------------------------------
	// L'UTILISATEUR DU SITE QUI FAIT L'ACTION
	// ------------------------------------------------
	$current_user = wp_get_current_user();

	// ------------------------------------------------
	// SI PAS DE POST (ce qui ne devrait pas arriver, on vient depuis le post)
	// ------------------------------------------------
	if ($current_user->ID == NULL) 
	{
		$tabRetour['success'] 	= 0;
		$tabRetour['code'] 		= 'error : aucun utilisateur abilité';
	}
	// ------------------------------------------------
	// SINON TRAITEMENT
	// ------------------------------------------------
	else
	{
		// --------------------------------------------
		// FUTUR STATUT
		// -------------------------------------------
		$raisonArret	= isset($_POST['raisonArret']) 	? $_POST['raisonArret'] : '';
		$extraInfo		= isset($_POST['extraInfo']) 	? $_POST['extraInfo'] 	: '';
		// --------------------------------------------
		// On modifie le CPT
		// statut brouillon
		// -------------------------------------------		
		// $tabFiche = array(
	 //      	'ID'           	=> $idCustomer,
	 //      	'post_status'	=>'draft'
		// );
		// wp_update_post( $tabFiche );

		update_post_meta( $idCustomer , 'raisonArret' 		, $raisonArret);
		update_post_meta( $idCustomer , 'extraInfo' 		, $extraInfo);
		update_post_meta( $idCustomer , 'arretTimestamp' 	, strtotime('now'));
		update_post_meta( $idCustomer , 'arretPar' 			, get_current_user_id());
		// --------------------------------------------
		// Mettre le statut arreté
		// -------------------------------------------		
		wp_set_object_terms($idCustomer ,'arrete' ,'statut-client' );

		$tabRetour['success'] 	= 1;
		$tabRetour['code'] 		= 'success ';		
		
		// --------------------------------------------
		// Supprimer ces futurs RDVs
		// -------------------------------------------		
		//$tabRetour["futur"] = [];	
		$LeCLIENT = new UnClientCentre(['ID' => $idCustomer ]);
		$tabFutureRdv = $LeCLIENT->getFutureRDV();
		if ( $tabFutureRdv->have_posts() )
		{
			 while ($tabFutureRdv->have_posts()) : $tabFutureRdv->the_post();
			 	wp_delete_post( $post->ID);
			 	//$tabRetour["futur"][] = $post->ID;
			 endwhile;
		}
	}
}
// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode($tabRetour);


?>