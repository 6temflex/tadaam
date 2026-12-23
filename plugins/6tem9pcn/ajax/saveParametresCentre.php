<?php
// =======================================================
// =
// =
// = AJAX pour changer un type de contenu vers un autre
// =
// =
// =======================================================
header('Content-Type: application/json');

require_once('../../../../wp-load.php');

global $current_user;
setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
date_default_timezone_set('Europe/Paris');

$tabRetour = array();
$tabRetour['success'] 		= true;
$tabRetour['score'] 		= 1;
$tabRetour['redirectTo'] 	= ''; // A priori on ne redirige pas (sauf si fin demandée (voir plus bas))
$tabRetour['_post'] 		= $_POST;

// ------------------------------------------------
// le POST D'ORiGINE
// ------------------------------------------------
$centreID 		= isset($_POST['centreID']) ? $_POST['centreID'] : "";
$timestampDebut 	= isset($_POST['timestampDebut']) ? $_POST['timestampDebut'] : "";
$conciergeEnCharge 		= isset($_POST['conciergeEnCharge']) ? $_POST['conciergeEnCharge'] : "";


$tabRetour['centreID'] 		= $centreID;
$tabRetour['timestampDebut'] 	= $timestampDebut;
$tabRetour['conciergeEnCharge'] 		= $conciergeEnCharge;

$goToTraitement = ($timestampDebut != '') && ($conciergeEnCharge != '')  ;

if ($conciergeEnCharge != $current_user->ID) $goToTraitement = false;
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
	# ----------------------------------------------
	# - RECUPERER LES VALEURS
	# ----------------------------------------------
	$lesCentres     = explode(',',$lesCentresID);	//= get_post($lesCentresID);
	//$customCentre  	= get_post_custom($leCentre->ID);

	$tabDonnees = 	array 
					(
						[
							'meta' 	=> 'cp' ,							
							'msgdebug'	=> 'cp modifié',
						],
						[
							'meta' 	=> 'rue' ,							
							'msgdebug'	=> 'rue modifiée',
						],
						[
							'meta' 	=> 'ville' ,							
							'msgdebug'	=> 'ville modifiée',
						],
						[
							'meta' 	=> 'email' ,							
							'msgdebug'	=> 'email modifiée',
						],
						[
							'meta' 	=> 'tel' ,							
							'msgdebug'	=> 'tel modifiée',
						],
						[
							'meta' 	=> 'rcs' ,							
							'msgdebug'	=> 'rcs modifiée',
						],
						[
							'meta' 	=> 'tvaintracom' ,							
							'msgdebug'	=> 'tvaintracom modifiée',
						],
						[
							'meta' 	=> 'naf' ,							
							'msgdebug'	=> 'naf modifiée',
						],

						[
							'meta' 	=> 'siret' ,							
							'msgdebug'	=> 'siret modifiée',
						],

						[
							'meta' 	=> 'basdefacture' ,							
							'msgdebug'	=> 'basdefacture modifiée',
						],
						[
							'meta' 	=> 'signatureGerant' ,							
							'msgdebug'	=> 'signatureGerant modifiée',
						],
						[
							'meta' 	=> 'planGeneriqueCentre' ,							
							'msgdebug'	=> 'planGeneriqueCentre modifiée',
						],

						

						// STRIPE
						
						[
							'meta' 	=> 'stripePublicKey' ,							
							'msgdebug'	=> 'stripePublicKey modifiée',
						],
						[
							'meta' 	=> 'stripeSecretKey' ,							
							'msgdebug'	=> 'stripeSecretKey modifiée',
						],
						[
							'meta' 	=> 'stripeSecretWebhook' ,							
							'msgdebug'	=> 'stripeSecretWebhook modifiée',
						],
						[
							'meta' 	=> 'stripePublicKeyTest' ,							
							'msgdebug'	=> 'stripePublicKeyTest modifiée',
						],
						[
							'meta' 	=> 'stripeSecretKeyTest' ,							
							'msgdebug'	=> 'stripeSecretKeyTest modifiée',
						],
						[
							'meta' 	=> 'stripeSecretWebhookTest' ,							
							'msgdebug'	=> 'stripeSecretWebhookTest modifiée',
						],
						// RESERVATION
						[
							'meta' 	=> 'reservationXDaysBefore' ,							
							'msgdebug'	=> 'reservationXDaysBefore modifiée',
						],

					);

		//------------------------------------------------
		// CHAQUE VALEUR PARAMETRE
		// ------------------------------------------------
		foreach ($tabDonnees as $key => $uneDonnee) 
		{
			if ( isset($_POST[$uneDonnee['meta']]) && ($_POST[$uneDonnee['meta']] != '') && ($_POST[$uneDonnee['meta']] != $customCentre[$uneDonnee['meta']][0]) )
			{
				//update_post_meta( $centreID 		, $uneDonnee['meta'] , $_POST[$uneDonnee['meta']]);
				$tabRetour['msg'][] = $uneDonnee['meta'].$_POST[$uneDonnee['meta']];

				update_option( $uneDonnee['meta'] , stripcslashes( $_POST[$uneDonnee['meta']] ) );


			}
		}	
		

// MAILS et parametres ON/OFF autres
		$tabMails = array 
					(
						// -------------------------------------
                        // STRIPE MODE
                        // -------------------------------------
						[
							'meta' 	=> 'stripeModeProduction' ,							
							'msgdebug'	=> 'stripeModeProduction modifiée',
						],
						// -------------------------------------
                        // MAILS GERANT
                        // -------------------------------------
						[
							'meta' 		=> 'mail-RE-G03' ,							
							'msgdebug'	=> 'mail-RE-G03',
						],	
						[
							'meta' 		=> 'mail-WH-G01' ,							
							'msgdebug'	=> 'mail-WH-G01',
						],		
						[
							'meta' 		=> 'mail-EG-G03' ,							
							'msgdebug'	=> 'mail-EG-G03',
						],		
						[
							'meta' 		=> 'mail-WH-G02' ,							
							'msgdebug'	=> 'mail-WH-G02',
						],	
						[
							'meta' 		=> 'mail-WH-G05' ,							
							'msgdebug'	=> 'mail-WH-G05',
						],	
						[
							'meta' 		=> 'mail-WH-G06' ,							
							'msgdebug'	=> 'mail-WH-G06',
						],	
						[
							'meta' 		=> 'mail-WH-G07' ,							
							'msgdebug'	=> 'mail-WH-G07',
						],	
						[
							'meta' 		=> 'mail-EC-G02' ,							
							'msgdebug'	=> 'mail-EC-G02',
						],	
						[
							'meta' 		=> 'mail-EC-G01' ,							
							'msgdebug'	=> 'mail-EC-G01',
						],
						// -------------------------------------
                        // MAILS Clients
                        // -------------------------------------
						
						[
							'meta' 		=> 'mail-RE-C01' ,							
							'msgdebug'	=> 'mail-RE-C01',
						],

						[
							'meta' 		=> 'mail-RE-C02' ,							
							'msgdebug'	=> 'mail-RE-C02',
						],
						[
							'meta' 		=> 'mail-RE-C03' ,							
							'msgdebug'	=> 'mail-RE-C03',
						],
						[
							'meta' 		=> 'mail-RE-C04' ,							
							'msgdebug'	=> 'mail-RE-C04',
						],
						[
							'meta' 		=> 'mail-EG-C01' ,							
							'msgdebug'	=> 'mail-EG-C01',
						],
						[
							'meta' 		=> 'mail-EG-C02' ,							
							'msgdebug'	=> 'mail-EG-C02',
						],
						[
							'meta' 		=> 'mail-EC-C02' ,							
							'msgdebug'	=> 'mail-EC-C02',
						],
						[
							'meta' 		=> 'mail-EC-C03' ,							
							'msgdebug'	=> 'mail-EC-C03',
						],
						[
							'meta' 		=> 'mail-WH-C01' ,							
							'msgdebug'	=> 'mail-WH-C01',
						],
						[
							'meta' 		=> 'mail-WH-C02' ,							
							'msgdebug'	=> 'mail-WH-C02',
						],
						[
							'meta' 		=> 'mail-WH-C03' ,							
							'msgdebug'	=> 'mail-WH-C03',
						],
						[
							'meta' 		=> 'mail-WH-C04' ,							
							'msgdebug'	=> 'mail-WH-C04',
						],
						[
							'meta' 		=> 'mail-WH-C05' ,							
							'msgdebug'	=> 'mail-WH-C05',
						],
						[
							'meta' 		=> 'mail-WH-C06' ,							
							'msgdebug'	=> 'mail-WH-C06',
						],
						[
							'meta' 		=> 'mail-WH-C07' ,							
							'msgdebug'	=> 'mail-WH-C07',
						],
						[
							'meta' 		=> 'mail-AU-C02' ,							
							'msgdebug'	=> 'mail-AU-C02',
						],
						[
							'meta' 		=> 'mail-AU-C01' ,							
							'msgdebug'	=> 'mail-AU-C01',
						],





					);

		foreach ($tabMails as $key => $uneDonneeMail) 
		{
			if ($_POST[$uneDonneeMail['meta']] == "on")
			{
				update_option( $uneDonneeMail['meta'] , "on" );
				$tabRetour['msg'][] = $uneDonneeMail['meta']."on";
			}
			else
			{
				update_option( $uneDonneeMail['meta'] , "off" );
				$tabRetour['msg'][] = $uneDonneeMail['meta']."off";
			}
		}


		if ( isset($_POST["termmeta"] ) )
		{
			foreach ($_POST["termmeta"] as $key => $unensemblededonnees) 
			{
				// update_term_meta( $key , "slogan" , stripslashes( $value )   );
				

				$tabTermMeta    = get_option( 'taxonomy_'.$key );	
				$tabRetour['msg'][] = "avant " .print_r($tabTermMeta , true);
				foreach ($unensemblededonnees as $lameta => $lavalue) 
				{
					$tabTermMeta[$lameta] = $lavalue;
					$tabRetour['msg'][] = $lameta." = ".$lavalue;
				}
				
				$tabRetour['msg'][] = "apres " .print_r($tabTermMeta , true);
				update_option( 'taxonomy_'.$key , $tabTermMeta) ;

			}
		}


}


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>