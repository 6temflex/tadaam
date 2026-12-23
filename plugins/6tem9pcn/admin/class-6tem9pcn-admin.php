<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/admin
 * @author     6tem9 <contact@6tem9.com>
 */
class PCN6tem9_Admin 
{

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_name       The name of this plugin.
	 * @param    string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name = "", $version= "" ) 
	{

		$this->plugin_name = $plugin_name;
		$this->version = $version;
		$this->load_dependencies();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - PCN6tem9_Loader. Orchestrates the hooks of the plugin.
	 * - PCN6tem9_i18n. Defines internationalization functionality.
	 * - PCN6tem9_Admin. Defines all hooks for the admin area.
	 * - PCN6tem9_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() 
	{
		/**
		 * The class generate "professionnel du jardin" list.
		 */
		// require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/includes/class-6tem9pcn-liste-professionnel-jardin.php';
		// require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/includes/class-6tem9annuaire-liste-professionnel.php';
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles()
	{

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in 6tem9pcn_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The 6tem9pcn_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/6tem9pcn-admin.css', array(), $this->version, 'all' );
		
		// $page = isset($_GET['page']) ? $_GET['page'] : FALSE;
		// if ( strstr( $_GET['page'], 'wc-')==FALSE )
		// 	wp_enqueue_style( '6tem9pcn-select2', plugin_dir_url( __FILE__ ) . 'assets/select2/css/select2.min.css', array(), rand(1, 15000), 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts()
	{

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in 6tem9pcn_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The 6tem9pcn_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		global $post;


		$page = isset($_GET['page']) ? $_GET['page'] : FALSE;
		if ( strstr( $page, 'wc-')==FALSE &&  get_post_type( $post )!='product' )
		{
			wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/6tem9pcn-admin.js', array( 'jquery', 'select2' ), $this->version, false );
			wp_localize_script( $this->plugin_name, 'ajaxSelect2', $this->getAjaxData() );
			wp_enqueue_script( 'select2', plugin_dir_url( __FILE__ ) . 'assets/select2/js/select2.min.js', array( 'jquery' ), $this->version, false );
		}

	}

    /**
     * Get the AJAX data that WordPress needs to output.
     *
     * @return array
     */
    private function getAjaxData()
    {
        $tab = array(
			'url' => plugin_dir_url( __FILE__ ) . 'ajax/listAuthor.php',
        );
        return $tab;
    }

	/**
	 * Retourne true, équivalent à de WordPress.
	 *
	 * @since    1.0.0
	 */
	public function fReturnTrue()
	{
		return true;
	}
	
	/**
	 * Redefini l'ordonnancement du menu adminstratif.
	 *
	 * @since    1.0.0
	 * @param    array    $menuOrder       Contient l'ordonnancement du menu adminsatratif.
	 */
	public function fCustomAdminMenuOrder( $menuOrder ) 
	{
  		global $menu;
		remove_menu_page( 'edit.php' ); // Remove "Posts" page from admin menu

		# -----
		# Fill the admin menu
	    $tabOrder = array();
	    $tabOrder[] = 'index.php';
	    $tabOrder[] = 'separator1';
		if (class_exists('CPT_Client'))				$tabOrder[] = 'edit.php?post_type='. CPT_Client::fGetSlug() ;
	    if (class_exists('CPT_Mission')) $tabOrder[] = 'edit.php?post_type='.CPT_Mission::fGetSlug();
	    if (class_exists('CPT_Facture')) $tabOrder[] = 'edit.php?post_type='.CPT_Facture::fGetSlug();
	    if (class_exists('CPT_RetraitColis'))$tabOrder[] = 'edit.php?post_type='.CPT_RetraitColis::fGetSlug();
		$tabOrder[] = 'edit.php?post_type=page';
	    $tabOrder[] = 'separator2';
		
		if (class_exists('CPT_BOX'))				$tabOrder[] = 'edit.php?post_type='. CPT_BOX::fGetSlug() ;
		if (class_exists('CPT_Reservation'))				$tabOrder[] = 'edit.php?post_type='. CPT_Reservation::fGetSlug() ;
		if (class_exists('CPT_Centre'))				$tabOrder[] = 'edit.php?post_type='. CPT_Centre::fGetSlug() ;
		
		if (class_exists('CPT_ActualitePrivee'))	$tabOrder[] = 'edit.php?post_type='. CPT_ActualitePrivee::fGetSlug() ;
		
	    $tabOrder[] = 'separator4';
		$tabOrder[] = 'edit-comments.php';
		$tabOrder[] = 'wysija_campaigns';
		$tabOrder[] = 'separator7';
		$tabOrder[] = 'edit.php?post_type=carousel';
		
		if ( current_user_can( 'edit_theme_options' ) )
		{
			$tabOrder[] = 'customize.php?return=index.php';
			$tabOrder[] = 'nav-menus.php';
		}

		$tabOrder[] = 'users.php';		
		$tabOrder[] = 'upload.php';
		$tabOrder[] = 'advancedOptions';
		$tabOrder[] = 'options-general.php';
		$tabOrder[] = 'separator-last';
		$tabOrder[] = 'plugins.php';
		$tabOrder[] = 'tools.php';
		$tabOrder[] = 'wpseo_dashboard';
		$tabOrder[] = 'wsal-auditlog';

		//print_r($tabOrder);

    	return $tabOrder;
	}

	/**
	 * Change name of email sender
	 *
	 * @since 1.0.0
	 * @param array $nameEmail New email name from sender
	 */
	public function fNameEmailSenderWordpress( $nameEmail )
	{
	    return get_bloginfo( 'name' );
	}

	/**
	 * Change email sender
	 *
	 * @since 1.0.0
	 * @param string $email New email
	 */
	public function fEmailSenderWordpress( $email )
	{
	    return get_option( 'admin_email' );
	}

	/**
	 * Met à jour le display name d'un utilisateur
	 * 
	 * @since   1.0.0
	 * @param 	int $userID Identifiant user
	 */
	public function updateDisplayName( $user_id ) 
	{
		$display_name = trim($_POST['first_name']);
		if ( !$display_name )
			$display_name = $_POST['user_login'];

		$_POST['display_name'] = $display_name;
		$_POST['nickname'] = $display_name;

		wp_update_user( array( 
			'ID' => $user_id, 
			'display_name' => $display_name,
			'nickname' => $display_name,
			) 
		);
	}

	/**
	 * Met à jour la date d'anniversaire de l'utilisateur
	 * 
	 * @since   1.0.0
	 * @param 	int $userID Identifiant user
	 */
	public function updateBirthday( $user_id ) 
	{
		if ( isset($_POST['dateNaissance_submit']) )
		{
			$_POST['dateNaissance'] = $_POST['dateNaissance_submit'];
			update_user_meta( $user_id, 'dateNaissance', $_POST['dateNaissance'] );
		}
	}

}
