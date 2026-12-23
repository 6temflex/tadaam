<?php
require_once('../../../../../../wp-load.php'); 
if ( is_plugin_active( 'cleantalk-spam-protect/cleantalk.php' ) )
	require_once('../../../../../plugins/cleantalk-spam-protect/inc/cleantalk.class.php');

$alertSearchEngine = new alertSearchEngine();

$critere = isset($_POST['critere']) ? $_POST['critere'] : '';
$urlAlerte = isset($_POST['urlAlerte']) ? $_POST['urlAlerte'] : '';

$bounds = isset($_POST['bounds']) ? $_POST['bounds'] : '';
$center = isset($_POST['center']) ? $_POST['center'] : '';
$zoom = isset($_POST['zoom']) ? $_POST['zoom'] : '';
$nomAlerte = isset($_POST['nomAlerte']) ? $_POST['nomAlerte'] : 'Alerte mail provenant de ' . get_bloginfo( 'name' );

$email = isset($_POST['email']) ? $_POST['email'] : '';
$typeAlerte = isset($_POST['typeAlerte']) ? $_POST['typeAlerte'] : '';
$dureeValidite = !isset($_POST['dureeValidite']) && $_POST['dureeValidite']!='' ? $_POST['dureeValidite'] : '+3 month';

$isBlacklisted = fIsEmailBlacklisted($email);

if ( $isBlacklisted == '' )
{
	$tabRetour['codeRetour'] = $alertSearchEngine->add( $email, $critere, $urlAlerte, $typeAlerte, $bounds, $center, $zoom, $nomAlerte, $dureeValidite );

	switch ($typeAlerte) 
	{
		case 'pret-jardin':
			if ( $tabRetour['codeRetour'] )
				$tabRetour['message'] = '<div class="notification-success mt-1">Votre alerte est créée. Vous recevrez dès demain et pour une période de 3 mois les nouvelles annonces de jardin correspondant à votre recherche.</div>';
			else
				$tabRetour['message'] = '<div class="notification-warning mt-1">Vous avez déjà une alerte correspondante aux filtres que vous avez sélectionné.</div>';
			break;
			
		case 'annonce-jardinier':
			if ( $tabRetour['codeRetour'] )
				$tabRetour['message'] = '<div class="notification-success mt-1">Votre alerte est créée. Vous recevrez dès demain et pour une période de 3 mois les nouvelles annonces de jardiniers correspondant à votre recherche.</div>';
			else
				$tabRetour['message'] = '<div class="notification-warning mt-1">Vous avez déjà une alerte correspondante aux filtres que vous avez sélectionné.</div>';
			break;

		case 'echange-graines':
			if ( $tabRetour['codeRetour'] )
				$tabRetour['message'] = '<div class="notification-success mt-1">Votre alerte est créée. Vous recevrez dès demain et pour une période de 3 mois les nouvelles annonces de graines et de plantes correspondantes à votre recherche.</div>';
			else
				$tabRetour['message'] = '<div class="notification-warning mt-1">Vous avez déjà une alerte correspondante aux filtres que vous avez sélectionné.</div>';
			break;

		case CPT_Professionnel::fGetSlug() /*'professionnel-jardin'*/:
			if ( $tabRetour['codeRetour'] )
				$tabRetour['message'] = '<div class="notification-success mt-1">Votre alerte est créée. Vous recevrez dès demain et pour une période de 3 mois les nouveaux choux-choux correspondants à votre recherche.</div>';
			else
				$tabRetour['message'] = '<div class="notification-warning mt-1">Vous avez déjà une alerte correspondante aux filtres que vous avez sélectionné.</div>';
			break;

		case CPT_AnnonceEquipement::fGetSlug() :
			if ( $tabRetour['codeRetour'] )
				$tabRetour['message'] = '<div class="notification-success mt-1">Votre alerte est créée. Vous recevrez dès demain et pour une période de 3 mois les nouveaux éléments correspondants à votre recherche.</div>';
			else
				$tabRetour['message'] = '<div class="notification-warning mt-1">Vous avez déjà une alerte correspondante aux filtres que vous avez sélectionné.</div>';
			break;
		
		default:
			if ( $tabRetour['codeRetour'] )
				$tabRetour['message'] = '<div class="notification-success mt-1">Votre alerte est créée. Vous recevrez dès demain et pour une période de 3 mois les nouveaux éléments correspondants à votre recherche.</div>';
			else
				$tabRetour['message'] = '<div class="notification-warning mt-1">Vous avez déjà une alerte correspondante aux filtres que vous avez sélectionné.</div>';
			break;
	}
}
else
{
	$tabRetour['codeRetour'] = 'blacklisted';
	$tabRetour['message'] = '<div class="notification-error mt-1">Votre adresse e-mail est bloquée par notre service anti-spam.</div>';
}

echo json_encode( $tabRetour );
?>