<?php
/**
 * The library function for favorite
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    pcn
 * @subpackage pcn/inc
 */

/**
 * The library function for the favorite manager.
 *
 * @package    pcn
 * @subpackage pcn/inc
 * @author     6tem9 <contact@6tem9.com>
 */

class favoriteManager {

    /**
     * Action hook used by the AJAX class.
     *
     * @var string
     */
    public $action = 'actionFavorite';
 
    /**
     * Action argument used by the nonce validating the AJAX request.
     *
     * @var string
     */
    public $nonce;

	/**
	 * Name of the user_meta contain id favorite.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $meta    Name of the user_meta contain id favorite in this developpement meta_key equaml to item post_type.
	 */
	public $metaKey;
	
	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct( $metaKey ) 
	{
		$this->metaKey = $metaKey;
		$this->nonce = $this->metaKey . '-nonce';
        // add_action( 'wp_loaded', array( $this, 'scriptsLocalize' ) );
		// $this->load_dependencies();
		$this->load_register();
		
        add_action( 'wp_ajax_' . $this->action, array(&$this, 'actionFavorite') );
        add_action( 'wp_ajax_nopriv_' . $this->action, array(&$this, 'actionFavorite') );
	}

 	/**
	 * Define scripts and css styles 
	 *
	 * @since    1.0.0
	 */
	public function load_register() 
	{
        add_action( 'wp_enqueue_scripts', array( $this, 'scriptsLocalize' ) );
	}

	/**
	 * Define dependencies for manage favorite
	 *
	 * @since    1.0.0
	 */
	private function load_dependencies() 
	{
	}

	/**
	 * Define scripts and css styles
	 *
	 * @since    1.0.0
	 */
	public function scriptsLocalize() 
	{
		wp_enqueue_script( 'favorite', get_template_directory_uri().'/inc/favorite/favorite.js', array('jquery'), '1.0.0', false );
		wp_localize_script( 'favorite', 'ajaxObjectFavorite', $this->getAjaxData() );
		wp_enqueue_script( 'wp_ajax' );		
	}

    /**
     * Get the AJAX data that WordPress needs to output.
     *
     * @return array
     */
    private function getAjaxData()
    {
        $tab = array(
			'url' => admin_url( 'admin-ajax.php' ),
            'action' => $this->action,
            'nonce' => wp_create_nonce( $this->nonce )
        );
        return $tab;
    }

	/**
	 * Add to the favorite the item with this $idItem
	 *
	 * @since    1.0.0
	 */
	public function addFavorite( $idItem, $metaKey )
	{
		return add_user_meta( get_current_user_id(), $metaKey, $idItem );
	}

	/**
	 * Add to the favorite the item with this $idItem by user id
	 *
	 * @since    1.0.0
	 */
	public function addFavoriteByUserID( $idUser, $idItem, $metaKey )
	{
		return update_user_meta( $idUser, $metaKey, $idItem );
	}

	/**
	 * Delete to the favorite the item  $idItem
	 *
	 * @since    1.0.0
	 */
	public function deleteFavorite( $idItem, $metaKey )
	{
    	return delete_user_meta( get_current_user_id(), $metaKey, $idItem );
	}

	/**
	 * Return list favorite of item $idItem
	 *
	 * @since    1.0.0
	 */
	public function listFavorite()
	{
    	return get_user_meta( get_current_user_id(), $this->metaKey );
	}

	/**
	 *  Return list favorite of item $idItem by metakey
	 *
	 * @since    1.0.0
	 */
	public function listFavoriteByMetaKey( $metaKey )
	{
    	return get_user_meta( get_current_user_id(), $metaKey );
	}

	/**
	 * Add or delete favorite
	 *
	 * @since    1.0.0
	 */
	public function actionFavorite()
	{
		if ( ! defined( 'DOING_AJAX' ) ) {
			die();
		}
		// check_ajax_referer($this->nonce);

		$idItem = $_POST['idItem'];
		$favoriteaction = $_POST['favoriteaction'];
		$metaKey = $_POST['metaKey'];

		if ( $favoriteaction=='disable' )
		{	
			if ( $this->deleteFavorite( $idItem, $metaKey ) )
			{
				$data['codeRetour'] = true;
				$data['status'] = 'enable';
				$data['message'] = 'Coup de coeur supprimé';
				$data['data-original-title'] = 'Ajouter à vos coups de coeur';
			}
			else
			{
				$data['codeRetour'] = false;
				$data['message'] = 'L\'annonce n\'a pas été retirée de vos coups de coeur !';
			}
		}
		else if ( $favoriteaction=='enable' )
		{
			if ( $this->addFavorite( $idItem, $metaKey ) )
			{
				$data['codeRetour'] = true;
				$data['status'] = 'disable';
				$data['message'] = 'Coup de coeur enregistré';
				$data['data-original-title'] = 'Retirer de vos coups de coeur';
			}
			else
			{
				$data['codeRetour'] = false;
				$data['message'] = 'Votre coup de coeur n\'a pas été ajouté';
			}
		}
		else
		{
			$data['codeRetour'] = false;
			$data['status'] = $favoriteaction;
			$data['message'] = 'Une erreur est survenue dans la gestion des coups de coeur !';
		}
		echo json_encode( $data );
		die();
	}
}
?>