<?php
/**
 * The library functions for the reCaptcha protection
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    boutique
 */

class googleReCaptcha {

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct( ) 
	{
		$this->load_dependencies();

		add_action( 'admin_menu', array( $this, 'fCreateMenuPageCaptcha') );
		// add_filter('script_loader_tag', array($this, 'fAddExtraAttributesEnqueeScript'), 1, 2);

		// if ( get_option('captcha_site_key') != '' && get_option('captcha_secret_key') != '' )
		// {
			// add_filter('preprocess_comment', array( $this, 'fVerifyCommentCaptcha') );
		// }
	}

	/**
	 * Define scripts and css styles used in the theme by template archive-annonce-xxx
	 *
	 * @since    1.0.0
	 */
	public function load_register() 
	{
		// wp_register_script( 'recaptcha', "https://www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit" );
		// wp_register_script( 'recaptcha', "https://www.google.com/recaptcha/api.js" );
		// wp_enqueue_script( 'recaptcha' );

		// wp_register_script( 'captchaComments', get_template_directory_uri() . '/inc/googleReCaptcha/googleReCaptcha.js', array( 'jquery'), '', true );
	 //    wp_enqueue_script( 'captchaComments' ); 
	}

	/**
	 * Add extra attributes for recaptcha script
	 *
	 * @since    1.0.0
	 */
	public function fAddExtraAttributesEnqueeScript($tag, $handle) 
	{
	    if ( 'recaptcha' !== $handle )
	        return $tag;

	    return str_replace( ' src', ' async defer src', $tag );
	}

	/**
	 * Define scripts and css styles used in the theme by template archive-annonce-xxx
	 *
	 * @since    1.0.0
	 */
	private function load_dependencies() 
	{
		$this->load_register();
	}


	/**
	 * Create the menu item for the option page
	 *
	 * @since    1.0.0
	 */
    public function fCreateMenuPageCaptcha()
    {
		add_options_page( 'Anti-spam', 'Anti-spam', 'manage_options', 'captchas', array($this, 'fCaptchasOptionContent') );
    }

    /**
	 * Option page content to enter the captcha site keys
	 *
	 * @since    1.0.0
	 */
    public function fCaptchasOptionContent()
    {
		if ( $_POST['action'] )
	    {
			if ( isset($_POST['captcha_site_key']) )
			{
				update_option('rg_gforms_captcha_public_key', $_POST['captcha_site_key']);
				update_option('captcha_site_key', $_POST['captcha_site_key']);
			}

			if ( isset($_POST['captcha_secret_key']) )
			{
				update_option('rg_gforms_captcha_private_key', $_POST['captcha_secret_key']);
				update_option('captcha_secret_key', $_POST['captcha_secret_key']);
			}
		}
?>
		<div class="wrap">
			<h1>Protection anti-spam</h1>
<?php
			if ( get_option('captcha_site_key') != '' && get_option('captcha_secret_key') != '' )
			{
?>
				<p class="notice-success notice">
					Vos clés ont bien été enregistrées.
				</p>
<?php			
			}
?>
			<form method="post" action="options-general.php?page=captchas">

				<p>Vous devez <a href="https://www.google.com/recaptcha/intro/index.html" rel="external" target="_blank">enregistrer votre nom de domaine</a> et récupérer les clés afin de faire apparaître les champs Google reCaptcha sur vos formulaires.</p>

				<p>Le champ captcha est appliqué sur tous vos formulaires (formulaire de contact, commentaires, formulaires personnalisés). Ce champ vous protège contre les robots et les empêche d’envoyer des commentaires indésirables.</p>
				<p>
					Ce champ apparaîtra pour les utilisateurs déconnectés.
				</p>
				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">Clé du site</th>
							<td>
								<input type="text" name="captcha_site_key" id="captcha_site_key" size="50" value="<?php echo get_option('captcha_site_key'); ?>">
							</td>
						</tr>
						<tr>
							<th scope="row">Clé secrète</th>
							<td>
								<input type="text" name="captcha_secret_key" id="captcha_secret_key" size="50" value="<?php echo get_option('captcha_secret_key'); ?>">
							</td>
						</tr>
					</tbody>
				</table>

				<input type="hidden" name="action" value="save">

				<p class="submit clear">
	                <input type="submit" class="button-primary" value="Enregistrer" name="submit">
	            </p>       
			</form>
		</div>
<?php
    }

     /**
	 * Check if the recaptcha key is valid
	 *
	 * @since    1.0.0
	 */

	// public function fVerifyCommentCaptcha($commentdata)
	// {
	// 	if ( (isset($_POST['g-recaptcha-response'])) || is_admin() ) 
	// 	{
	// 		$recaptcha_secret = get_option('captcha_secret_key', '6LcDohsUAAAAAHjhlnXzLSYVyUPKrTrOtjho6e2X');
	// 		$response = wp_remote_get("https://www.google.com/recaptcha/api/siteverify?secret=". $recaptcha_secret ."&response=". $_POST['g-recaptcha-response']);
	// 		$response = json_decode($response["body"], true);
	// 		if (true == $response["success"] || is_admin() )
	// 			return $commentdata;
	// 		else
	// 		{
	// 			echo "Les robots ne sont pas autorisés à poster des commentaires";
	// 			return null;
	// 		}
	// 	} 
	// 	else
	// 	{
	// 		echo "Les robots ne sont pas autorisés à poster des commentaires. Si vous n'êtes pas un robot, veuillez activer le Javascript sur votre navigateur.";
	// 		return null;
	// 	}
	// }

}
?>