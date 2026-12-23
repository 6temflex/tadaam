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
class PCN6tem9_CPT_Main {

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
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      6tem9pcn_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	public $loader;
	
	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version, &$loader ) 
	{
		$this->plugin_name = $plugin_name;
		$this->version = $version;
		$this->loader = $loader;
		
		define('_PROJECT_'			,	'VLD');

		$this->load_dependencies();
	}

	private function load_dependencies() 
	{
	
		/**
		 * The main custom post type class.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'class-6tem9pcn-cpt.php';
		// -------------------------------------------------------------
		// - Projet ITINERAIRES
		// -------------------------------------------------------------		
		// require_once plugin_dir_path( dirname( __FILE__ ) ) . 'cpt/class-6tem9annuaire-cpt-centre.php';
		// require_once plugin_dir_path( dirname( __FILE__ ) ) . 'cpt/class-6tem9annuaire-cpt-client.php';
		// require_once plugin_dir_path( dirname( __FILE__ ) ) . 'cpt/class-6tem9annuaire-cpt-box.php';
		// require_once plugin_dir_path( dirname( __FILE__ ) ) . 'cpt/class-6tem9annuaire-cpt-reservation.php';
		
		// -------------------------------------------------------------
		// - Projet JFA
		// -------------------------------------------------------------		
		 require_once plugin_dir_path( dirname( __FILE__ ) ) . 'cpt/class-6tem9annuaire-cpt-mission.php';
		 require_once plugin_dir_path( dirname( __FILE__ ) ) . 'cpt/class-6tem9annuaire-cpt-retrait-colis.php';
		 require_once plugin_dir_path( dirname( __FILE__ ) ) . 'cpt/class-6tem9annuaire-cpt-client.php';
		 require_once plugin_dir_path( dirname( __FILE__ ) ) . 'cpt/class-6tem9annuaire-cpt-facture.php';
	}

	/**
	 * Register all the plugin custom post types of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	public function fDefineCustomPostTypes()
	{
		$isAdmin = is_admin();
		# -----------------------------------------------------
		#
		# -----------------------------------------------------
		$les_classes_annonces = array 
								(
									'CPT_Client','CPT_Mission','CPT_RetraitColis'
									, 'CPT_Facture'
									// ------------------------
									// Multi projets
									// ------------------------
									//'CPT_AnnonceEmploi',
									// ------------------------
									// Spécifique BIKE
									// ------------------------
									//,'CPT_SortieVelo','CPT_AnnonceEquipement'
									// ------------------------
									// Spécifique VLD
									// ------------------------
									//'CPT_POI'
									//'CPT_revendeur'
									//'CPT_Client'
									//,
									//'CPT_Annonce'
									///,'CPT_Mairie'
								);
		
		foreach ($les_classes_annonces as $value)
		{
			if (class_exists($value))
			{
				$objCPT = new $value();
				if (is_object($objCPT))
				{					
 					$objCPT->create();
    		    	$objCPT->addTaxonomies();
	    		    $objCPT->fRunExternalFilter();
    	    		if ( $isAdmin )
		        	{
						# Boxes
						$this->loader->add_action( 'add_meta_boxes', $objCPT, 'fAddMetabox' ); 
						# Admin list and edit page
						$this->loader->add_action( 'admin_init', $objCPT, 'fLoadListCPT' );
						$this->loader->add_action( 'post_submitbox_misc_actions', $objCPT, 'fAddOptionNoUpdatePostModified', 11, 2 );
						$this->loader->add_action( 'load-post.php', $objCPT, 'fLoadPostCPT' );
						$this->loader->add_action( 'load-post-new.php', $objCPT, 'fLoadPostCPT' );
						# Data custom post type
						$this->loader->add_action( 'wp_insert_post', $objCPT, 'fInsertPost', 10, 2 );
						$this->loader->add_action( 'save_post', $objCPT, 'fSavePost', 10, 2 );
					}
				}
			}
		}
		
		
		if ( $isAdmin )
		{
			// Metaboxes
			$this->loader->add_action( 'add_meta_boxes', $objCPT, 'fFilterMetaboxesPostType', 15 ); 
		}
		
		# -----------------------------------------------------
		# Taxonomies shared
		# -----------------------------------------------------
		// $tabSharedTaxonomy = array(
		// 		'slug' => 'type-prestataire',
		// 		'singular' => 'Type prestataire',
		// 		'object_type' => array( CPT_Prestation::fGetSlug() , CPT_Prestataire::fGetSlug() , CPT_Service::fGetSlug()  )
		// 	);
		// 	PCN6tem9_CPT::addSharedTaxonomy( $tabSharedTaxonomy );


		# -----
		# Launch all the loaders

		$this->loader->run();
		
	}

}
