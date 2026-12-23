<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/includes
 * @author     6tem9 <contact@6tem9.com>
 */
class PCN6tem9 
{

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      6tem9pcn_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() 
	{
		$this->plugin_name = '6tem9pcn';
		$this->version = '1.0.0';

		$this->load_dependencies();
		$this->set_locale();

		# Define hooks
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_cpt_hooks();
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
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-6tem9pcn-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-6tem9pcn-i18n.php';
		
		/**
		 * The class responsible for defining extra fields on taxonomy_exists( $taxonomy )
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-6tem9pcn-taxonomy-field.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-6tem9pcn-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-6tem9pcn-public.php';

		/**
		 * The class managing all the custom post types
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/cpt/class-6tem9pcn-cpt-main.php';
	/**
		 * The class managing all the custom post types
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/classes/class-6tem9pcn-classes-main.php';


		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/shortcodes/class-6tem9pcn-shortcodes-main.php';


		$this->loader = new PCN6tem9_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the PCN6tem9_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale()
	{

		$plugin_i18n = new PCN6tem9_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() 
	{

		$plugin_admin = new PCN6tem9_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

		// Ordre du menu 
		$this->loader->add_filter( 'custom_menu_order', $plugin_admin, 'fReturnTrue', 999 );
		$this->loader->add_filter( 'menu_order', $plugin_admin, 'fCustomAdminMenuOrder', 999 );

		// Configuration des e-mails
		$this->loader->add_filter( 'wp_mail_from', $plugin_admin, 'fEmailSenderWordpress' );
		$this->loader->add_filter( 'wp_mail_from_name', $plugin_admin, 'fNameEmailSenderWordpress' );
 
 		// Init display name
		$this->loader->add_action( 'edit_user_profile_update', $plugin_admin, 'updateDisplayName', 10, 1 );
		$this->loader->add_action( 'personal_options_update', $plugin_admin, 'updateDisplayName', 10, 1 );
		$this->loader->add_action( 'wpuf_update_profile', $plugin_admin, 'updateDisplayName', 10, 1 );
		$this->loader->add_action( 'wpuf_after_register', $plugin_admin, 'updateDisplayName', 10, 1 );

		// Init birthday
		$this->loader->add_action( 'edit_user_profile_update', $plugin_admin, 'updateBirthday', 10, 1 );
		$this->loader->add_action( 'personal_options_update', $plugin_admin, 'updateBirthday', 10, 1 );
		$this->loader->add_action( 'wpuf_update_profile', $plugin_admin, 'updateBirthday', 10, 1 );
	
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() 
	{

		$plugin_public = new PCN6tem9_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );

	}

	/**
	 * Register all of the hooks related to the custom post types
	 *
	 * @since    1.0.0
	 * @access   private
	 */

	private function define_cpt_hooks()
	{
		$plugin_cpt = new PCN6tem9_CPT_Main( $this->get_plugin_name(), $this->get_version(), $this->loader );

		$this->loader->add_action( 'init', $plugin_cpt, 'fDefineCustomPostTypes' );


		// aDD CLASSES
		$plugin_cpt = new PCN6tem9_CLASSES_Main( $this->get_plugin_name(), $this->get_version(), $this->loader );
		// aDD SHORTCODES
		$plugin_cpt = new PCN6tem9_SHORTCODES_Main( $this->get_plugin_name(), $this->get_version(), $this->loader );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    6tem9pcn_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

}
