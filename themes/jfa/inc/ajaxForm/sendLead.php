<?php
/**
 * Send AJAX e-mails
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    pcn
 * @subpackage pcn/inc/ajaxForm
 * @version 1.0.1
 */

require_once( '../../../../../wp-load.php' );

//if ( is_plugin_active( 'cleantalk-spam-protect/cleantalk.php' ) )
//	require_once('../../../../plugins/cleantalk-spam-protect/inc/cleantalk.class.php');

$isBlacklisted = false;//fIsEmailBlacklisted($email);

# Get the informations (if logged or not)

	$nom = isset($_POST['formHomeLeadName']) ? $_POST['formHomeLeadName'] : '';
	$ville = isset($_POST['formHomeLeadVille']) ? $_POST['formHomeLeadVille'] : '';
	$email = isset($_POST['formHomeLeadEmail']) ? $_POST['formHomeLeadEmail'] : '';
	$phone = isset($_POST['formHomeLeadTel']) ? $_POST['formHomeLeadTel'] : '';

if ($nom == "" || $email == "" || $ville == "" ) $isBlacklisted = true;


switch ( trim($ville) )
{
	case 'Limoux (11300)' 				: $centreDestinataire = 'limoux@lecomptoirdietetique.fr'			; break;
	case 'Pamiers (09100)' 				: $centreDestinataire = 'pamiers@lecomptoirdietetique.fr'			; break;
	case 'Carcassonne (11000)' 			: $centreDestinataire = 'carcassonne@lecomptoirdietetique.fr'		; break;
	case 'Narbonne (11100)'	 			: $centreDestinataire = 'narbonne@lecomptoirdietetique.fr'			; break;
	case 'Castres (81100)' 				: $centreDestinataire = 'castres@lecomptoirdietetique.fr'			; break;
	case 'Portet-sur-Garonne (31120)' 	: $centreDestinataire = 'portet-sur-garonne@lecomptoirdietetique.fr'; break;
	case 'Deauville (14800)' 			: $centreDestinataire = 'deauville@lecomptoirdietetique.fr '			; break;
	case 'Epinal (88000)' 				: $centreDestinataire = 'epinal@lecomptoirdietetique.fr '			; break;
	default 	  						: $isBlacklisted = true;//$centreDestinataire = get_option( 'admin_email' )					; break;
}

if (!$isBlacklisted)
{
	$isBlacklisted = true;

	$destinataire = array(/*'dev@6tem9.com',*/get_option( 'admin_email' ) , $centreDestinataire);
	//$destinataire = array('dev@6tem9.com');

	# -------------------------------------------------------------
	# CAPTCHA
	# -------------------------------------------------------------
	$clef_secret = "6LcmxroZAAAAAFCRB4HzMbaRDNnR-HbIupMGKYug";
	$clef_public = "6LcmxroZAAAAAGdmirwDa29LU9FhE1d_RHpxQZGZ";


	$recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
	$recaptcha_response = $_POST['recaptcha'];
	$recaptcha = file_get_contents($recaptcha_url . '?secret=' . $clef_secret . '&response=' . $recaptcha_response);
	$recaptcha = json_decode($recaptcha);

	// echo $recaptcha->score;

	if ( floatval($recaptcha->score) > 0.4) $isBlacklisted = false;
	$isBlacklisted = false;



	# -------------------------------------------------------------
	# 
	# -------------------------------------------------------------
	if ( $isBlacklisted == false )
	{

		//cleantalk
		$cleantalkOK = false;
		// test cleantalk
		session_start();
		if (count($_POST))
		{
		        $sender_info = array(
		                'user_agent' => $_SERVER['HTTP_USER_AGENT'],
		                'referer' => $_SERVER['HTTP_REFERER'],
		        );
		        $js_on = 0;
		        if (isset($_POST['js_on']) && $_POST['js_on'] == date("Y")) //comparing dates from browser and server - it should be equal if JavaScript is enabled
		                $js_on = 1;
		        $params = array(
		                'method_name' => 'check_newuser',
		                'auth_key' => 'ra3e7y9uhehu',
		                'sender_email' => is_email($_POST['formHomeLeadEmail'])  ? $_POST['formHomeLeadEmail'] : 'stop_email@example.com',
		                'sender_nickname' => isset($_POST['formHomeLeadName']) ? $_POST['formHomeLeadName'] : '',
		                'sender_ip' => $_SERVER['REMOTE_ADDR'],
		                'js_on' => $js_on ,
		                'submit_time' => time() - (int) $_SESSION['ct_submit_time'], //"submitting time" minus "accessing time" = submit_time
		                'sender_info' => json_encode($sender_info),
		        );
		        $check = curl_init();
		        curl_setopt($check, CURLOPT_URL, 'https://moderate.cleantalk.org/api2.0');
		        curl_setopt($check, CURLOPT_TIMEOUT, 10);
		        curl_setopt($check, CURLOPT_POST, true);
		        curl_setopt($check, CURLOPT_POSTFIELDS, json_encode($params)); // receive server response ...
		        curl_setopt($check, CURLOPT_RETURNTRANSFER, true); // resolve 'Expect: 100-continue' issue
		        curl_setopt($check, CURLOPT_HTTPHEADER, array('Expect:'));
		        curl_setopt($check, CURLOPT_SSL_VERIFYPEER, false);
		        curl_setopt($check, CURLOPT_SSL_VERIFYHOST, false);
		        $result = curl_exec($check);
		        curl_close($check);
		 
		        if ($result)
		        {
		                $ct_result = json_decode($result);
		                if ($ct_result->allow == 1)
		                {
		                	$cleantalkOK = true;
		                	$isBlacklisted = false;
		                    //echo 'Message allowed. Reason ' . $ct_result->comment;
		                   // wp_mail('dev@6tem9.com','lead cleantalk ok', $ct_result->comment);
		                }
		                else
		                {
		                	$isBlacklisted = true;
		                	//wp_mail('dev@6tem9.com','lead cleantalk ERREUR', $ct_result->comment);
		                     //echo 'Message forbidden. Reason ' . $ct_result->comment;
		                }
		                //echo '<br /><br />';
		        }
				else
				{
					$_SESSION['ct_submit_time'] = time(); //save page accessing time when access page via GET method	
				}
		        
		}


		if ($cleantalkOK)
		{
			# Send the e-mail
			$mailHeaders[] = 'From: ' . _SITENAME_ . ' <'._EMAIL_NO_REPLY_.'>';
			$mailObject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . "] Message depuis l'accueil (".$recaptcha->score.")";

			add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail
			
			# Send mail to the receiver
			ob_start();
			include get_template_directory() . '/emails/header.php';
			include get_template_directory() . '/emails/email-lead.php';
			include get_template_directory() . '/emails/footer.php';
			$content = ob_get_contents();
			ob_end_clean();

			@wp_mail( $destinataire, $mailObject, $content, $mailHeaders );

			remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail	
		}
	}
}


echo json_encode( array( 'success' => !$isBlacklisted, 'score' => $recaptcha->score , 'post' => $_POST , 'postrecapthca' => $recaptcha) );        
?>