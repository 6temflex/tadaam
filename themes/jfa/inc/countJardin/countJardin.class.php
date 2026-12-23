<?php
/**
 * The library functions for the reCaptcha protection
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    boutique
 */

class countJardin {

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct( ) 
	{
		$this->load_dependencies();

		add_action( 'admin_menu', array( $this, 'fCreateMenuOptionPage') );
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
    public function fCreateMenuOptionPage()
    {
		add_options_page( 'Compteur échanges concrétisés', 'Compteur échanges concrétisés', 'edit_theme_options', 'countJardin', array($this, 'fPageOptionContent') );
    }

    /**
	 * Option page content to enter the captcha site keys
	 *
	 * @since    1.0.0
	 */
    public function fPageOptionContent()
    {
		if ( $_POST['action'] )
	    {
			if ( isset($_POST['fixedCountTradeDone']) )
			{
				update_option('fixedCountTradeDone', $_POST['fixedCountTradeDone']);
			}
		}
?>
		<div class="wrap">
			<h1>Compteur échanges concrétisés</h1>

			<form method="post" action="options-general.php?page=countJardin">

				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">Total</th>
							<td>
								<input type="text" name="fixedCountTradeDone" id="fixedCountTradeDone" size="10" value="<?php echo get_option('fixedCountTradeDone'); ?>">
								+ <?php echo get_option( 'dynamicCountTradeDone', 0 ); ?>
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