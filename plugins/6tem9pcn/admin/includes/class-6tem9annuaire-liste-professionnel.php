<?php

/**
 * List for 'professionnel'
 *
 * @link       http://www.6tem9.com
 * @since      1.1.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/admin/includes
 */

/**
 * List for 'professionnel'
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/admin/includes
 * @author     6tem9 <contact@6tem9.com>
 */

class PCN6tem9_LISTE_Professionnel
{
	/**
	 * Slug du type de contenu pour le select generator  
	 *
	 * @since    1.1.0
	 * @access   public
	 * @var      string    $slug 	Slug du type de contenu pour le select generator.
	 */	
	public $slug;

	/**
	 * Nom de la post_meta qui contiend le tableau sauvegardant les professionnels particpant et informations diverses
	 *
	 * @since    1.1.0
	 * @access   public
	 * @var      string    $post_meta_name 	Nom de la post_meta.
	 */	
	public $post_meta_name;

	/**
	 * Placeholder pour de la liste
	 *
	 * @since    1.1.0
	 * @access   public
	 * @var      string    $placeholder Placeholder pour de la liste.
	 */	
	public $placeholder;

	public $nameInputId;
	public $nameInput;

	/**
	 * Initialize main parameters
	 *
	 * @since    1.1.0
	 * @param   array $args Contient les paramètres de construction du select 
	 */
	public function __construct( $args )
	{
		$this->slug = CPT_Professionnel::fGetSlug();//'professionnel-jardin';
		$this->post_meta_name = $args['post_meta_name'] ;
		$this->placeholder = $args['placeholder'];
		$this->nameInputId = $args['nameInputId'];
		$this->nameInput = $args['nameInput'];

		add_action( 'admin_enqueue_scripts', array($this, 'fAdminEnqueueScripts') );
	}

    /**
    * Ajoute les scripts nécessaires pour la gestion d'une liste professionnel avec jquery.select2  
    * 
    * @since    1.1.0
    * @param 	int 	$postId 	ID du post courant
    */
	public function fAdminEnqueueScripts()
	{
		wp_enqueue_script( 'jQuery-Impromptu', plugin_dir_url( dirname(__FILE__) ) . 'assets/jQuery-Impromptu/dist/jquery-impromptu.min.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_style( 'jQuery-Impromptu', plugin_dir_url( dirname(__FILE__) ) . 'assets/jQuery-Impromptu/dist/jquery-impromptu.min.css', array(), $this->version );

		wp_enqueue_script( '6tem9pcn-list-professionnel-jardin', plugin_dir_url( dirname(__FILE__) ) . 'js/6tem9pcn-list-professionnel-jardin.library.js', array( 'select2' ), $this->version, false );
		
		wp_enqueue_script( '6tem9annuaire-liste-professionnel.php', plugin_dir_url( dirname(__FILE__) ) . 'js/6tem9pcn-list-professionnel.library.js', array( 'select2' ), $this->version, false );
	    
	    $arrayArgs = array(
	    	'urlAjaxSelect2' => plugins_url( 'admin/ajax/liste_professionnel_jardin.select2.php', dirname(dirname(__FILE__)) ),
	    	'placeholder' => $this->placeholder
	    	);
	     wp_localize_script( '6tem9pcn-list-professionnel-jardin', 'professionnelObject', $arrayArgs );		
	}

    /**
    * Affiche et initilialise un select de professionnel du jardin  
    * 
    * @since    1.1.0
    * @param 	array 	$postId 	ID du post courant
    */
	public function display_list()
	{
		global $post;
?>
		<select id="<?php echo $this->nameInputId; ?>" name="<?php echo $this->nameInput; ?>" data-idpost="<?php echo $post->ID; ?>" class="mdb-select" data-type="select">
		</select>	
		<div id="messageAlert-<?php echo $this->nameInput; ?>"></div>	
<?php
	}

}
?>