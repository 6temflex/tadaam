<?php

/**
 * The file that defines the main custom post type functionnalities
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/public
 * @author     6tem9 <contact@6tem9.com>
 */
class PCN6tem9_SHORTCODES_Main {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name = '', $version = '', &$loader = '' ) 
	{
		$this->plugin_name = $plugin_name;
		$this->version = $version;
		$this->loader = $loader;
		
		$this->load_dependencies();
	}

	private function load_dependencies() 
	{
	
		/**
		 * The main custom post type class.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'shortcodes/administrateurFonctions.php';
		// require_once plugin_dir_path( dirname( __FILE__ ) ) . 'classes/class-client-centre.php';
		// require_once plugin_dir_path( dirname( __FILE__ ) ) . 'classes/class-sms-centre.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'shortcodes/missionClientActions.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'shortcodes/missionEmissaireActions.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'shortcodes/clientMonProfil.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'shortcodes/facturationFonctions.php';
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'shortcodes/messagerieFonctions.php';

	}



}
