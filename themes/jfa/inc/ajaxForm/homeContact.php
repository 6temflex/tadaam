<?php
require_once( '../../../../../wp-load.php' );


	$nom = isset($_POST['homename']) ? $_POST['homename'] : '';
	$email = isset($_POST['homemail']) ? $_POST['homemail'] : '';
	$phone = isset($_POST['hometel']) ? $_POST['hometel'] : '';
	$message = isset($_POST['homemessage']) ? $_POST['homemessage'] : '';
	

	$destinataire = array('dev@6tem9.com',get_option( 'admin_email' ));

$tab_retour = [];
$isBlacklisted = true;//fIsEmailBlacklisted($email);
$success = false;
$cleantalkOK = false;

# -------------------------------------------------------------
# CAPTCHA
# -------------------------------------------------------------
$clef_secret = _RECAPTCHA_SECRET_KEY_;
$clef_public = _RECAPTCHA_PUBLIC_KEY_;
$clef_secret = "6LcmxroZAAAAAFCRB4HzMbaRDNnR-HbIupMGKYug";
	$clef_public = "6LcmxroZAAAAAGdmirwDa29LU9FhE1d_RHpxQZGZ";

 if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recaptcha2'])) 
 {
	$recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
	$recaptcha_response = $_POST['recaptcha2'];
	$recaptcha = file_get_contents($recaptcha_url . '?secret=' . $clef_secret . '&response=' . $recaptcha_response);
	$recaptcha = json_decode($recaptcha);

	//echo $recaptcha->score;

	if ( floatval($recaptcha->score) > 0.4) $isBlacklisted = false;
	//wp_mail('dev@6tem9.com','cap',floatval($recaptcha->score));
	$tab_retour['recaptchaScore'] = $recaptcha->score;
 }

if ( $isBlacklisted == false )
{
	// test cleantalk
	if (count($_POST))
	{
	        $sender_info = array(
	                'user_agent' => $_SERVER['HTTP_USER_AGENT'],
	                'referer' => $_SERVER['HTTP_REFERER'],
	        );
	        $js_on = 0;
	        if (isset($_POST['js_on2']) && $_POST['js_on2'] == date("Y")) //comparing dates from browser and server - it should be equal if JavaScript is enabled
	                $js_on = 1;
	        $params = array(
	                'method_name' => 'check_newuser',
	                'auth_key' => 'ra3e7y9uhehu',
	                'sender_email' => isset($_POST['homemail']) ? $_POST['homemail'] : 'stop_email@example.com',
	                'sender_nickname' => isset($_POST['homename']) ? $_POST['homename'] : 'John Doe',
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
	                    wp_mail('dev@6tem9.com','cleantalk ok home', $ct_result->comment);
	                }
	                else
	                {
	                	$isBlacklisted = true;
	                	wp_mail('dev@6tem9.com','cleantalk ERREUR home', $ct_result->comment);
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


		$retour = __('Email error !','6tem9pcn');
		$success = false;

		if ($name === '')
		{
			$retour =  'Name cannot be empty';
		}
		else if ($email === '')
			{
				$retour =  'Email cannot be empty';
			}
			else 
			{
				if (!filter_var($email, FILTER_VALIDATE_EMAIL))
				{
					$retour =  'Email format invalid';
				}
				else  	if ($message === '')
						{
							$retour =  'Message cannot be empty';						
						}
						else
						{	
							

							# Send the e-mail
							$headers[] = 'From: '. mb_encode_mimeheader(wp_specialchars_decode($nom, ENT_QUOTES), 'UTF-8', 'Q')  .' <' . $email . '>';

							$mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode($nom, ENT_QUOTES), 'UTF-8', 'Q') . ' <' . $email . '>';
							$mailObject = '['._SITENAME_.'] Page Contact';

							add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail
							add_filter( 'wp_mail_from', 'fReturnSenderMail', 11);
							add_filter( 'wp_mail_from_name', 'fReturnSenderName', 11 );

							ob_start();
							include get_template_directory() . '/emails/email-contact.php';
							$content = ob_get_contents();
							ob_end_clean();

							@wp_mail( $destinataire, $mailObject, $content, $mailHeaders );

							remove_filter( 'wp_mail_from', 'fReturnSenderMail', 11);
							remove_filter( 'wp_mail_from_name', 'fReturnSenderName', 11 );
							remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail

							$retour = __('Email successfully sent!','6tem9pcn');
							$success = true;


						}
		}
	}
}	

$tab_retour['success'] =  $success;
$tab_retour['retour'] =  $retour;
$tab_retour['cleantalkOK'] =  $cleantalkOK;
$tab_retour['isBlacklisted'] =  $isBlacklisted;

	echo json_encode( $tab_retour );        



/**
 * Override filter wp_mail_from by sending sender email
 */
function fReturnSenderMail()
{
	# Get the informations (if logged or not)
	if ( is_user_logged_in() )
	{
		$userID = get_current_user_id();
		$email = get_userdata( $userID )->user_email;
	}
	else
		$email = isset($_POST['homemail']) ? $_POST['homemail'] : '';

	return $email;
}

/**
 * Override filter wp_mail_from by sending sender name
 */
function fReturnSenderName()
{
	# Get the informations (if logged or not)
	if ( is_user_logged_in() )
	{
		$userID = get_current_user_id();
		$name = get_userdata( $userID )->first_name.' '.get_userdata( $userID )->last_name;
	}
	else
	{
		$name = isset($_POST['homename']) ? $_POST['homename'] : '';
	}

	return $nom;
}

?>