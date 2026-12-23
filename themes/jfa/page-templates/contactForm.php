<?php      
// VU MODELE                          
global $styleButtonCustomizer;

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

$prenom = "";
$typePage = "contact";
$objet = "Formulaire de contact";

$message_sent = false;

if (isset(($_POST['nom'])) && $_POST['nom'] != "")
{
	//$prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
	$nom = isset($_POST['nom']) ? $_POST['nom'] : '';
	$email = isset($_POST['email']) ? $_POST['email'] : '';
	$phone = isset($_POST['phone']) ? $_POST['phone'] : '';

	//$post_id = isset($_POST['post_id']) ? $_POST['post_id'] : '';
	$message = isset($_POST['message']) ? $_POST['message'] : '';

	if ( $message == '' )
		$message = isset($_POST['messageContact']) ? $_POST['messageContact'] : '';

	//$typePage = isset($_POST['typePage']) ? $_POST['typePage'] : '';

	$destinataire = array('dev@6tem9.com',get_option( 'admin_email' ));
	if (isset($_POST['sendCopy']) && $_POST['sendCopy'] == 1)
	{
		$destinataire[] = $email;
	}
	$isBlacklisted = false;//fIsEmailBlacklisted($email);

	# -------------------------------------------------------------
	# 
	# -------------------------------------------------------------
	if ( $isBlacklisted == false )
	{
		$cleantalkOK = false;
		//s test cleantalk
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
                    //wp_mail('dev@6tem9.com','cleantalk ok', $ct_result->comment);
                }
                else
                {
                	$isBlacklisted = true;
                	//wp_mail('dev@6tem9.com','cleantalk ERREUR : '.$_POST['email'], $ct_result->comment);
                     //echo 'Message forbidden. Reason ' . $ct_result->comment;
                }
	        }
			else
			{
				$_SESSION['ct_submit_time'] = time(); //save page accessing time when access page via GET method	
			}
		}

		// provisoire ?
		// $cleantalkOK = true;
        // $isBlacklisted = false;

		if ($cleantalkOK)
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
			//echo $content;
			remove_filter( 'wp_mail_from', 'fReturnSenderMail', 11);
			remove_filter( 'wp_mail_from_name', 'fReturnSenderName', 11 );
			remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail

			$message_sent = true;
		}// end cleantalk
	}

	
}	
?>  

<div class="card card-block noshadow  wow fadeIn" data-wow-delay="0.2s">
<?php
	if ($message_sent)
	{
?>
		<div class="alert alert-info mb-2">Votre message a &eacute;t&eacute; envoy&eacute;.</div>
<?php		
	}
?>
<ul id="notificationErrorContact" class="notification-error hidden my-1"></ul>	
<form 	id="formContact" 
		method="post" 
		action="" <?php /*<?php echo get_template_directory_uri() ;/inc/ajaxForm/sendMail.php" */ ?>
		>
	<input type="hidden" id="valueChecking" name="valueChecking" value="" />

<!-- 		<div class="col-lg-12"> 

			<div class="alert alert-success formAlert" >
				<i class="fa fa-check-circle fa-lg"></i>&nbsp;&nbsp;<span class="message"></span>
			</div>

			<div class="alert alert-danger formAlert" >
				<i class="fa fa-times-circle fa-lg"></i>&nbsp;&nbsp;<span class="message"></span>
			</div>	

		</div> -->

<?php
	//if ( !is_user_logged_in() )
	//{
?>		
														

		<div class="row">				
			<div class="col-md-5">
				<div data-mdb-input-init class="form-outline mb-2">
					<input type="text" class="form-control" id="nom" name="nom" required="required" placeholder="Exemple : Pierre Dupont">
					<label class="form-label" for="nom">Votre nom <span class="red-text">*</span></label>
				</div>
				<div data-mdb-input-init class="form-outline mb-2">
					<input type="email" class="form-control " id="email" name="email" placeholder="Exemple : monadresse@monemail.com">
					<label class="form-label" for="email">Votre e-mail <span class="red-text">*</span></label>	
				</div>
				<div data-mdb-input-init class="form-outline mb-2">
					<input type="text" class="form-control " id="phone" name="phone" placeholder="Exemple : 06 00 00 00 00">
					<label class="form-label" for="phone">Votre t&eacute;l&eacute;phone</label>
				</div>
					
			</div>

			<div class="col-md-1"></div>

			<div class="col-md-6">
	
				<input type="hidden" name="typePage" value="contact" />

				<div class="form-outline mb-2" data-mdb-input-init>
					<textarea class="form-control " name="message" id="message" placeholder="Saisissez votre message" rows="5"></textarea>
					<label class="form-label" for="message">Laissez nous un message <span class="red-text">*</span></label>
				</div>
				<div class="form-check m-0">
					    <input type="checkbox" value="1" id="sendCopy" name="sendCopy" class="form-check-input">
					    <label for="sendCopy" class="form-check-label">Je souhaite recevoir une copie de ce message par e-mail.</label>
				</div>
				<div class="form-check m-0">
					    <input type="checkbox" value="1" id="rgpd-contact" name="rgpd" class="form-check-input" required="required">
					    <label for="rgpd-contact" class="form-check-label">J'ai bien compris que les données saisies pourront être utilisées dans l'objectif de traiter ma demande.</label>
				</div>	


				<div id="submitFields" class="form-group mt-1">
					<div id="containerContactButton" class="float-right">
						<button id="btnValidation" type="submit" class="btn btn-amber ml-0">Envoyer le message</button>
					</div>
				</div>

			</div>
		</div>
<?php
	//}
?>

</form>  

</div>   
