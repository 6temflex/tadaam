<?php
/********************************************
 *
 *
 * 	Dans le but de désabonner une personne aux emails
 * envoyés automatiquement
 *
 *
 ********************************************/

//require_once('../../../../../wp-load.php');




$encrypted = $_GET["cleanID"];

$decrypted = fSimpleCrypt( $encrypted , 'd' );
$lesDatas = explode(' - ', $decrypted);
// O => email ou sms
// 1 => postID
// 2 => email
$quoi 				= $lesDatas[0];
$clientID 			= $lesDatas[1];
$emailEnQuestion 	= $lesDatas[2];

$centerOfUser 	= get_post_meta($clientID , 'centreOfUser', true );
$emailCentre 	= get_post_meta($centerOfUser , 'mail', true );

// SI C'EST BIEN LE BON EMAIL
if (get_post_meta($clientID , 'email', true ) == $emailEnQuestion )
{
	if ( isset($quoi) )
	{
		switch ($quoi)
		{
			// -----------------------------------------------------
			// email à désincrire
			// -----------------------------------------------------
			case  'email' : 
				update_post_meta($clientID, 'emailAutorise', 0);
				echo "Votre email a bien été retiré de la liste d'envoi";

				// -----------------------------------------------------
				// ENVOI MAIL POUR INFORMER LE CENTRE
				// -----------------------------------------------------
				$mailHeaders = [];
				$mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode($nomCentre, ENT_QUOTES), 'UTF-8', 'Q') . ' <' . $emailSite . '>';
				$mailObject = "Un client ne veut plus recevoir d'email";

				add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail												
						// en prod
				$mailContent = "<p>Bonjour,</p><p>Ceci est un message automatique pour prévenir que le client <b>".UnClientCentre::_static_getNom($clientID)."</b> a cliqué sur un lien pour ne plus recevoir d'email de la part du centre.</p><p><a href=\"".get_permalink($clientID).'">Vous pouvez consulter sa fiche ici</a></p><p>Lors d\'un prochain rendez-vous pensez à lui parler de ce sujet.</p>';
				
				switch ($centerOfUser)
				{
					// ---------------------------------
					// epinal
					// ---------------------------------
					case "392482" : 
						add_filter( 'wp_mail_from', function() { return 'epinal@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique Epinal'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// Mazamet
					// ---------------------------------
					case "392481" : 
						add_filter( 'wp_mail_from', function() { return 'mazamet@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Mazamet'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// Castres
					// ---------------------------------
					case "392480" : 
						add_filter( 'wp_mail_from', function() { return 'castres@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Castres'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// Pamiers
					// ---------------------------------
					case "392479" : 
						add_filter( 'wp_mail_from', function() { return 'pamiers@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Pamiers'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// Portet
					// ---------------------------------
					case "392478" : 
						add_filter( 'wp_mail_from', function() { return 'portet@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Portet'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// carcassonne
					// ---------------------------------
					case "392477" : 
						add_filter( 'wp_mail_from', function() { return 'carcassonne@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Carcassonne'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// limoux
					// ---------------------------------
					case "392476" : 
						add_filter( 'wp_mail_from', function() { return 'limoux@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Limoux'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// narbonne
					// ---------------------------------
					case "392475" : 
						add_filter( 'wp_mail_from', function() { return 'narbonne@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Narbonne'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// deauville
					// ---------------------------------
					case "529256" : 
						add_filter( 'wp_mail_from', function() { return 'deauville@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Deauville'; /*get_bloginfo( 'name' );*/ });
						break;			
					// ---------------------------------
					// portet
					// ---------------------------------
					case "392478" : 
						add_filter( 'wp_mail_from', function() { return 'portet@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Portet-sur-Garonne'; /*get_bloginfo( 'name' );*/ });
						break;							
					// ---------------------------------
					// portet
					// ---------------------------------
					case "392479" : 
						add_filter( 'wp_mail_from', function() { return 'pamiers@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Pamiers'; /*get_bloginfo( 'name' );*/ });
						break;
					// ---------------------------------
					// castres
					// ---------------------------------
					case "392480" : 
						add_filter( 'wp_mail_from', function() { return 'castres@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
						add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Castres'; /*get_bloginfo( 'name' );*/ });
						break;			
					// ---------------------------------
					// 
					// ---------------------------------
					default :
						add_filter( 'wp_mail_from', function() { return _EMAIL_NO_REPLY_; });
						add_filter( 'wp_mail_from_name', function() { return get_bloginfo( 'name' ); });
						break;
				}
				# -----------------------------------------------------------
				# - ENVOI DU MAIL
				# -----------------------------------------------------------										
				$destinataire = array('dev@6tem9.com',$emailCentre);
				@wp_mail( $destinataire, $mailObject, $mailContent, $mailHeaders );
				remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail


				break;
			// -----------------------------------------------------
			// sms à désincrire
			// -----------------------------------------------------
			case  'sms' : 
				update_post_meta($clientID, 'smsAutorise', 0);
				echo "Votre téléphone a bien été retiré de la liste d'envoi SMS";
				break;
			// rien
			default :
				echo "Aucune action n'a été réalisée, merci de nous contacter si nécessaire.";
				break;	
		
		}
	}
}






//
?>