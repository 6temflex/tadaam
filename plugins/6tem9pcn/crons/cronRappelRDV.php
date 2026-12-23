<?php
/*********************************************
 * 
 * Relance chaque jour pour les rdvs des centres
 *
 *
 *********************************************/
//require_once('../../../../wp-load.php');
//require_once('/home/6tem9dev/domains/elcydee.6tem9-dev.com/public_html/wp-load.php');
//require_once('/home/elcydee/public_html/wp-load.php');
require_once('/var/www/html/lcd/public_html/wp-load.php');


define('WP_USE_THEMES', false);
define('DOING_CRON', true);
setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
date_default_timezone_set('Europe/Paris');

global $wpdb;
global $current_user;

$doEMAIL 	= true;
$doSMS 		= true;

# -----------------------------------------------------------
# - RECUPERATION DE TOUS LES CENTRES ACTIFS 
# -----------------------------------------------------------
$args['post_type']  = CPT_Centre::fGetSlug();
// $args['orderby']    = 'date';
// $args['order']      = 'DESC';
$args['post_status']= 'publish';
//$args['author']      = get_current_user_id();

$queryFichePro      = new WP_Query($args);
$nb_mails = 0;
$tab_mails = [];
$nb_mails_tot = 0;
# -----------------------------------------------------------
# - POUR CHAQUE CENTRE
# -----------------------------------------------------------
if ( $queryFichePro->have_posts() )
{
	while ($queryFichePro->have_posts()) : $queryFichePro->the_post();
		# -----------------------------------------------------------
		# - SES DONNEES CUSTOM
		# -----------------------------------------------------------
		$customCentre  	= get_post_custom($post->ID);
		$nomCentre 		= $post->post_title;
		$IDCentre		= $post->ID;
		# -----------------------------------------------------------
		# - LOG POUR HISTORIQUE
		# -----------------------------------------------------------
		$log = '<h4 class="elegant-color white-text p-1 bold">Relance du '.date("d/m/Y H:i").'</h4>';
		
		# -----------------------------------------------------------
		# - SON PARAMETRE rappelRdvXjours
		# -----------------------------------------------------------
		$parametresCentre['rappelRdvXjours'] = ( !isset($customCentre['rappelRdvXjours'][0]) || ($customCentre['rappelRdvXjours'][0] == '' ) ) ? 1 : $customCentre['rappelRdvXjours'][0];
		$parametresCentre['rappelRdvMoyen']     = ( !isset($customCentre['rappelRdvMoyen'][0]) || ($customCentre['rappelRdvMoyen'][0] == '' ) ) ? "les2" : $customCentre['rappelRdvMoyen'][0];

		# -----------------------------------------------------------
		# - REQUETE LISTING DE TOUS LES RDV A J+rappelRdvXjours
		# -----------------------------------------------------------
		$args = array();
		$args['post_status']         = array('publish','future');
		$args['meta_query'] = array(
		                        'relation' => 'AND',
		                         array(
		                                'key' => 'centreOfUser',
		                                'value' => $post->ID
		                         ),
		                         // 'query_one' => array(
		                         //        'key' => 'rdvDate',
		                         //        'value' => date('Y-m-d', strtotime('today +' . $parametresCentre['rappelRdvXjours']. ' days')),
		                         //        'compare'   => '='
		                         // ),
		                         'query_one' => array(
		                                'key' => 'rdvTimestamp',
		                                'value' => strtotime('today +' . $parametresCentre['rappelRdvXjours']. ' days'),
		                                'compare'   => '>='
		                         ),
		                         'query_two' => array(
		                                'key' => 'rdvTimestamp',
		                                'value' => strtotime('today +' . (1+(int)$parametresCentre['rappelRdvXjours']). ' days'),
		                                'compare'   => '<'
		                         ),

		                     );

		# ------------------------
		# All the parameters for the request
		# ------------------------
		$args['post_type']      = CPT_RDV::fGetSlug();
		$args['paged']          = $paged;
		$args['orderby']        = 'meta_value';
		$args['meta_key']       = 'rdvTimestamp';
		$args['order']          = 'ASC';
		$args['posts_per_page'] = 500;


		$queryPostRdv = new WP_Query( $args );
		//echo "Last SQL-Query: {$queryPostRdv->request}\n";
		$villeDuCentre = $customCentre['ville'][0];
		$tab_mails[$villeDuCentre] = 0;

		# -----------------------------------------------------------
		# - POUR CHACUN DES RDVs 
		# -----------------------------------------------------------
		if ( $queryPostRdv->have_posts() )
		{
			# -----------------------------------------------------------
			# - LOG POUR HISTORIQUE
			# -----------------------------------------------------------
			$log .= '<table class="table table-striped table-sm">';
			$log .= '<thead>';
			$log .= '<tr>';
			$log .= '<th>Par</th>';
			$log .= '<th>Client</th>';
			$log .= '<th>Date RDV</th>';
			$log .= '<th>Statut</th>';
			$log .= '<th>Remarque</th>';
			$log .= '</tr>';
			$log .= '</thead>';
			$log .= '<tbody>';

			while ($queryPostRdv->have_posts()) : $queryPostRdv->the_post();
				
				$nb_mails ++;
				
				$tab_mails[$villeDuCentre]++;
				# -----------------------------------------------------------
				# - RECUPERER EMAIL DU PATIENT
				# -----------------------------------------------------------
				
				$customRdv 		= get_post_custom($post->ID);
	            $lePatient 		= get_post($customRdv['rdvPatient'][0]);   
				$customPatient 	= get_post_custom($lePatient->ID);
				$LeCLIENT      	= new UnClientCentre( ['post' => $lePatient] );

				echo "rdv : ".$post->ID." -- ";




				//SI LE PATIENT ACCEPTE LES EMAILS
				if ($customPatient['emailAutorise'][0] == 1)
				{
					// S'IL A UN EMAIL
					if (isset($customPatient['email'][0]) && ($customPatient['email'][0] != ''))
					{

						# -----------------------------------------------------------
						# - CONSTRUCTION DU MAIL
						# -----------------------------------------------------------
						$emailSite = $customCentre['email'][0];// _EMAIL_NO_REPLY_;
						// $mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q') . ' <' . $emailSite . '>';
						// $mailObject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] Rappel de votre rendez-vous du '.$customRdv['rdvDate'][0] ;
						$mailHeaders = [];
						$mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode($nomCentre, ENT_QUOTES), 'UTF-8', 'Q') . ' <' . $emailSite . '>';
						$mailObject = 'Rappel de votre rendez-vous du '.date('d/m/Y à H:i',$customRdv['rdvTimestamp'][0]);//$customRdv['rdvDate'][0] ;

						add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail												
						// en prod
						// 392475 = narbonne
						// 392477 = carcassonne 
						switch ($IDCentre)
						{
							// ---------------------------------
							// epinal
							// ---------------------------------
							case "392482" : // en dev 392482 Epinal 
								add_filter( 'wp_mail_from', function() { return 'epinal@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
								add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique Epinal'; /*get_bloginfo( 'name' );*/ });
								break;
							// ---------------------------------
							// Mazamet
							// ---------------------------------
							case "392481" : // en dev 392482 Epinal 
								add_filter( 'wp_mail_from', function() { return 'mazamet@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
								add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Mazamet'; /*get_bloginfo( 'name' );*/ });
								break;
							// ---------------------------------
							// Castres
							// ---------------------------------
							case "392480" : // en dev 392482 Epinal 
								add_filter( 'wp_mail_from', function() { return 'castres@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
								add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Castres'; /*get_bloginfo( 'name' );*/ });
								break;
							// ---------------------------------
							// Pamiers
							// ---------------------------------
							case "392479" : // en dev 392482 Epinal 
								add_filter( 'wp_mail_from', function() { return 'pamiers@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
								add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Pamiers'; /*get_bloginfo( 'name' );*/ });
								break;
							// ---------------------------------
							// Portet
							// ---------------------------------
							case "392478" : // en dev 392482 Epinal 
								add_filter( 'wp_mail_from', function() { return 'portet-sur-garonne@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
								add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Portet'; /*get_bloginfo( 'name' );*/ }); 
								break;
							// ---------------------------------
							// carcassonne
							// ---------------------------------
							case "392477" : // en dev 392482 Epinal 
								add_filter( 'wp_mail_from', function() { return 'carcassonne@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
								add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Carcassonne'; /*get_bloginfo( 'name' );*/ });
								break;
							// ---------------------------------
							// limoux
							// ---------------------------------
							case "392476" : // en dev 392482 Epinal 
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
							// pamiers
							// ---------------------------------
							case "392480" : 
								add_filter( 'wp_mail_from', function() { return 'castres@lecomptoirdietetique.fr';/*_EMAIL_NO_REPLY_;*/ });
								add_filter( 'wp_mail_from_name', function() { return 'Le Comptoir Diététique de Castres'; /*get_bloginfo( 'name' );*/ });
								break;						
							// ---------------------------------
							// ---------------------------------
							// ---------------------------------
							default :
								add_filter( 'wp_mail_from', function() { return _EMAIL_NO_REPLY_; });
								add_filter( 'wp_mail_from_name', function() { return get_bloginfo( 'name' ); });
								break;
						}
	
						# -----------------------------------------------------------
						# Inclusion du contenu du mail 
						# -----------------------------------------------------------
						ob_start();
						include get_template_directory() . '/emails/header.php';
						include ABSPATH . 'wp-content/plugins/6tem9pcn/includes/email/rappelRDVmail.php';
						include get_template_directory() . '/emails/footer.php';
						$content = ob_get_contents();
						ob_end_clean();				
						# -----------------------------------------------------------
						# - ENVOI DU MAIL
						# -----------------------------------------------------------										
						$destinataire = $customPatient['email'][0];//array($customPatient['email'][0],'narbonne@lecomptoirdietetique.fr');
						@wp_mail( $destinataire, $mailObject, $content, $mailHeaders );
						remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail
						# -----------------------------------------------------------
						# - MISE A JOUR DES DONNEES DE DATE DE RELANCE PAR MAIL
						# -----------------------------------------------------------
						// $d2 = new Datetime("now");
						// update_post_meta($post->ID, 'rappelRDV',$d2->format('U') );

						echo $IDCentre.' - '.$villeDuCentre .' - Mail ENVOYE : '.$customPatient['email'][0]. '('.UnClientCentre::_static_getNomFromTitle($lePatient->post_title).")\n";

						# -----------------------------------------------------------
						# - LOG POUR HISTORIQUE
						# -----------------------------------------------------------
						$log .= "<tr>";
						$log .= '<td><i class="fas fa-envelope-open-text"></i> email</td>';
						$log .= '<td><a href="'.get_permalink($lePatient->ID).'">'.$LeCLIENT->getNom().'</a></td>';
						$log .= '<td>'.date('d/m/Y à H:i',$customRdv['rdvTimestamp'][0]).'</td>';
						$log .= '<td><a href="#" class="badge badge-success">Mail envoyé</a></td>';
						$log .= '<td></td>';
						$log .= "</tr>";
					}
					// SINON IL N'A PAS D'EMAIL
					else 
					{
						# -----------------------------------------------------------
						# - LOG POUR HISTORIQUE
						# -----------------------------------------------------------
						$log .= "<tr>";
						$log .= '<td><i class="fas fa-envelope-open-text"></i> email</td>';
						$log .= '<td><a href="'.get_permalink($lePatient->ID).'">'.$LeCLIENT->getNom().'</a></td>';
						$log .= '<td>'.date('d/m/Y à H:i',$customRdv['rdvTimestamp'][0]).'</td>';
						$log .= '<td><a href="#" class="badge badge-warning">échec</a></td>';
						$log .= '<td>Aucun email de renseigné</td>';
						$log .= "</tr>";

						echo $villeDuCentre ." - Mail IMPOSSIBLE : ".UnClientCentre::_static_getNomFromTitle($lePatient->post_title)." car sans email\n";
					}
				}
				// LE CLENT N'ACCEPTE PAS LES EMAILS
				else
				{
					echo $villeDuCentre ." - Mail REFUSE : ".UnClientCentre::_static_getNomFromTitle($lePatient->post_title)." n'accepte pas les emails\n";
					# -----------------------------------------------------------
					# - LOG POUR HISTORIQUE
					# -----------------------------------------------------------
					$log .= "<tr>";
					$log .= '<td><i class="fas fa-envelope-open-text"></i> email</td>';
					$log .= '<td><a href="'.get_permalink($lePatient->ID).'">'.$LeCLIENT->getNom().'</a></td>';
					$log .= '<td>'.date('d/m/Y à H:i',$customRdv['rdvTimestamp'][0]).'</td>';
					$log .= '<td><a href="#" class="badge badge-warning">échec</a></td>';
					$log .= '<td>Email refusé par le client ou non paramétré par le centre</td>';
					$log .= "</tr>";
				}
				//echo "oui1 \n";
				// ---------------------------------
				// PAR SMS ?
				// ---------------------------------
				if ($doSMS  )
				{
					if ( $parametresCentre['rappelRdvMoyen'] == "sms" ||  $parametresCentre['rappelRdvMoyen'] == "les2"  )
					{
						if ( $customPatient['smsAutorise'][0] == 1) 						
						{		
							# -----------------------------------------------------------
							// S'IL A UN TEL
							# -----------------------------------------------------------
							if ( $LeCLIENT->getTelephone() != '' )
							{
								$classSMS 	= new Class_SMS_Centre( [ "idCentre" => $IDCentre ] );
								# -----------------------------------------------------------
								# - CONSTRUCTION DU SMS
								# -----------------------------------------------------------
								$sender 				= $nomCentre;//$current_user->display_name;//"PHP";
								$recipients 			= array();
								$recipients[] 				= array('value' => preg_replace("/\s+/", "", $LeCLIENT->getTelephone() ) );
								$tabRetour['recipients'] 	= $recipients;

								$content = "Bonjour, Confirmation de votre rendez-vous du "
											.date('d/m/Y à H:i',$customRdv['rdvTimestamp'][0])
											.". Merci de prendre contact en cas d'annulation au ".$customCentre['tel'][0];
								// ------------------------------------------------
								// données pour l'aPI
								// ------------------------------------------------
								$postdata = array
											(
												'sms' => array
														(
															'message' 	=> array
															(
																'text' 		=> $content,
																'sender' 	=> $sender
															),
															'recipients' => array('gsm' => $recipients)
														)
											);
								// ------------------------------------------------
								// On envoie le sms
								// ------------------------------------------------
								$envoiPourdeVrais = true;
								$leretour = $classSMS->sendOneSMS( $postdata , $envoiPourdeVrais);
								//print_r($leretour);
								# -----------------------------------------------------------
								# - MISE A JOUR DES DONNEES DE DATE DE RELANCE PAR MAIL
								# -----------------------------------------------------------
								$d2 = new Datetime("now");
								update_post_meta($post->ID, 'rappelRDVSMS',$d2->format('U') );

								echo $IDCentre.' - '.$villeDuCentre .' - SMS ENVOYE : '.$LeCLIENT->getTelephone(). '('.$LeCLIENT->getNom().")\n";
								# -----------------------------------------------------------
								# - LOG POUR HISTORIQUE
								# -----------------------------------------------------------
								$log .= "<tr>";
								$log .= '<td><i class="fas fa-sms"></i> SMS</td>';
								$log .= '<td><a href="'.get_permalink($lePatient->ID).'">'.$LeCLIENT->getNom().'</a></td>';
								$log .= '<td>'.date('d/m/Y à H:i',$customRdv['rdvTimestamp'][0]).'</td>';
								$log .= '<td><a href="#" class="badge badge-success">SMS envoyé</a></td>';
								$log .= '<td></td>';
								$log .= "</tr>";
							}
							else
							{
								echo $IDCentre.' - '.$villeDuCentre .' - SMS REFUSE : aucun téléphone '.$LeCLIENT->getTelephone(). '('.$LeCLIENT->getNom().")\n";
								# -----------------------------------------------------------
								# - LOG POUR HISTORIQUE
								# -----------------------------------------------------------
								$log .= "<tr>";
								$log .= '<td><i class="fas fa-sms"></i> SMS</td>';
								$log .= '<td><a href="'.get_permalink($lePatient->ID).'">'.$LeCLIENT->getNom().'</a></td>';
								$log .= '<td>'.date('d/m/Y à H:i',$customRdv['rdvTimestamp'][0]).'</td>';
								$log .= '<td><a href="#" class="badge badge-warning">échec</a></td>';
								$log .= '<td>Aucun téléphone de renseigné</td>';
								$log .= "</tr>";
							}
						}
						// -----------------------------------
						// LE CLENT N'ACCEPTE PAS LES SMS
						// -----------------------------------
						else
						{
							echo $villeDuCentre ." - SMS REFUSE : ".$LeCLIENT->getNom()." n'accepte pas les sms\n";
							# -----------------------------------------------------------
							# - LOG POUR HISTORIQUE
							# -----------------------------------------------------------
							$log .= "<tr>";
							$log .= '<td><i class="fas fa-sms"></i> SMS</td>';
							$log .= '<td><a href="'.get_permalink($lePatient->ID).'">'.$LeCLIENT->getNom().'</a></td>';
							$log .= '<td>'.date('d/m/Y à H:i',$customRdv['rdvTimestamp'][0]).'</td>';
							$log .= '<td><a href="#" class="badge badge-warning">échec</a></td>';
							$log .= '<td>SMS Refusé par le client</td>';
							$log .= "</tr>";
						}
					} // fin du centre qui envoie par SMS
				} // fin doSMS
				
		
			endwhile;
			# -----------------------------------------------------------
			# - LOG POUR HISTORIQUE
			# -----------------------------------------------------------
			$log .= '</tbody>';
			$log .= '</table>';
			# -----------------------------------------------------------
			# - SAVE DU LOG EN BDD
			# -----------------------------------------------------------
			echo "boucle 1";
			// date
			// centre id
			// message
			global $wpdb;

			$wpdb->query(
			   	$wpdb->prepare(
				   "
				   INSERT INTO ".$wpdb->prefix ."historique_relances
				   ( 
				   		dateRelance, 
				   		centre, 
				   		message  
				   	) 
				   VALUES 
				   ( 
				   		%s, 
				   		%d, 
				   		%s 
				   	)",
				   array
				   (
				         date('Y-m-d H:i', strtotime('now') ),
				         $IDCentre,
				         $log
				    )
				)
			); 
		
		}
	endwhile;

}

echo "------------------------------\n";
echo "Le ".date('d-m-Y H:i', strtotime('now') )."\n";
echo "Mails envoyes : ".$nb_mails ."\n";
foreach ($tab_mails as $key => $value) 
{
	echo " - pour ".$key." : ".$value ."\n";	
}
echo "------------------------------\n";


?>