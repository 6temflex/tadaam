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



# Get the informations (if logged or not)
// if ( is_user_logged_in() )
// {
// 	$userID = get_current_user_id();
// 	$prenom = get_userdata( $userID )->first_name;	
// 	$nom = get_userdata( $userID )->last_name;
// 	$email = get_userdata( $userID )->user_email;
// }
// else
// {
	$prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
	$nom = isset($_POST['nom']) ? $_POST['nom'] : '';
	$email = isset($_POST['email']) ? $_POST['email'] : '';
	$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
// }

$post_id = isset($_POST['post_id']) ? $_POST['post_id'] : '';
$message = isset($_POST['message']) ? $_POST['message'] : '';

if ( $message == '' )
	$message = isset($_POST['messageContact']) ? $_POST['messageContact'] : '';

$typePage = isset($_POST['typePage']) ? $_POST['typePage'] : '';

// if ( $typePage == 'contact' )
// {
// 	$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
	

// 	$utilisationMultiObjet = get_post_meta( $post_id, 'utilisationMultiObjet', true ); 
// 	$tabMultiObjet = get_post_meta( $post_id, 'tabMultiObjet', true ); 
// 	$destinataireContactMonoObjet = get_post_meta( $post_id, 'destinataireContactMonoObjet', true ); 
				
// 	if ($utilisationMultiObjet == "true")
// 	{
// 		// récupération de l'objet
// 		$le_i_multiobjet 	= isset($_POST['le_i_multiobjet']) ? $_POST['le_i_multiobjet'] : '';
// 		$objet 				= $tabMultiObjet[$le_i_multiobjet]['objet'];
// 		// récupération du destinataire
// 		$destinataire 		= $tabMultiObjet[$le_i_multiobjet]['destinataire']; 
// 	}
// 	else $destinataire = isset($_POST['destinataire']) ? $_POST['destinataire'] : '';

// }
// else if ( $typePage == 'profile' )
// {
// 	$idDestinataire = isset($_POST['idDestinataire']) ? $_POST['idDestinataire'] : '';
// 	$author = get_user_by('ID', $idDestinataire);
// 	$destinataire = $author->user_email;
// }
// else
// {
// 	$idDestinataire = isset($_POST['idDestinataire']) ? $_POST['idDestinataire'] : '';
// 	$destinataire = get_post_meta( $idDestinataire, 'email', true );
// 	$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
// }

$destinataire = array('dev@6tem9.com',get_option( 'admin_email' ));
$isBlacklisted = true;//fIsEmailBlacklisted($email);


# -------------------------------------------------------------
# CAPTCHA
# -------------------------------------------------------------
$clef_secret = _RECAPTCHA_SECRET_KEY_;
$clef_public = _RECAPTCHA_PUBLIC_KEY_;

 if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recaptcha'])) 
 {
	$recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
	$recaptcha_response = $_POST['recaptcha'];
	$recaptcha = file_get_contents($recaptcha_url . '?secret=' . $clef_secret . '&response=' . $recaptcha_response);
	$recaptcha = json_decode($recaptcha);

	//echo $recaptcha->score;

	if ( floatval($recaptcha->score) > 0.4) $isBlacklisted = false;
	//wp_mail('dev@6tem9.com','cap',floatval($recaptcha->score));
 }

# -------------------------------------------------------------
# 
# -------------------------------------------------------------
if ( $isBlacklisted == false )
{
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
	                'sender_email' => isset($_POST['email']) ? $_POST['email'] : 'stop_email@example.com',
	                'sender_nickname' => isset($_POST['nom']) ? $_POST['nom'] : 'John Doe',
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
	                    wp_mail('dev@6tem9.com','cleantalk ok', $ct_result->comment);
	                }
	                else
	                {
	                	$isBlacklisted = true;
	                	wp_mail('dev@6tem9.com','cleantalk ERREUR', $ct_result->comment);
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
		$headers[] = 'From: '. mb_encode_mimeheader(wp_specialchars_decode($nom, ENT_QUOTES), 'UTF-8', 'Q')  .' <' . $email . '>';

		if ( $typePage == 'contact' )
		{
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

		}
		else
		{
			$mailHeaders[] = 'From: ' . _SITENAME_ . ' <'._EMAIL_NO_REPLY_.'>';
			$mailObject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] Message reçu depuis '._SITENAME_;

			add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail
			// add_filter( 'wp_mail_from', 'fReturnSenderMail', 11);
			// add_filter( 'wp_mail_from_name', 'fReturnSenderName', 11 );

			# Send mail to the receiver
			ob_start();
			include get_template_directory() . '/emails/header.php';
			include get_template_directory() . '/emails/email-message-fiche-professionnel-jardin.php';
			include get_template_directory() . '/emails/footer.php';
			$content = ob_get_contents();
			ob_end_clean();

			@wp_mail( $destinataire, $mailObject, $content, $mailHeaders );

			// remove_filter( 'wp_mail_from', 'fReturnSenderMail', 11);
			// remove_filter( 'wp_mail_from_name', 'fReturnSenderName', 11 );

			# Send copy to the admin
			$mailHeaders[] = 'From: ' . _SITENAME_ . ' <'._EMAIL_NO_REPLY_.'>';
			$mailObject = '['._SITENAME_.' - Copie "' . get_the_title($idDestinataire) . '" ]';

			ob_start();
			include get_template_directory() . '/emails/header.php';
			include get_template_directory() . '/emails/email-admin-message-fiche-professionnel-jardin.php';
			include get_template_directory() . '/emails/footer.php';
			$content = ob_get_contents();
			ob_end_clean();

			@wp_mail( get_option( 'admin_email' ), $mailObject, $content, $mailHeaders );

			remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail
		}


		# If enabled, send a copy to the sender
		if ( isset($_POST['sendCopy']) && $_POST['sendCopy'] != '' && $typePage == 'contact' )
		{
			$mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q') . ' <'._EMAIL_NO_REPLY_.'>';
			$mailObject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] Copie de votre message';

			add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail

			ob_start();
			include get_template_directory() . '/emails/header.php';
			include get_template_directory() . '/emails/email-contact-copie.php';
			include get_template_directory() . '/emails/footer.php';
			$content = ob_get_contents();
			ob_end_clean();

			@wp_mail( $email, $mailObject, $content, $mailHeaders );

			remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail
		}
	}// end cleantalk
}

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
		$email = isset($_POST['email']) ? $_POST['email'] : '';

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
		$prenom = get_userdata( $userID )->first_name;
		$nom = get_userdata( $userID )->last_name;
	}
	else
	{
		$prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
		$nom = isset($_POST['nom']) ? $_POST['nom'] : '';
	}

	return $prenom . ' ' . $nom;
}

echo json_encode( array( 'success' => !$isBlacklisted, 'score' => $recaptcha->score ) );        
?>