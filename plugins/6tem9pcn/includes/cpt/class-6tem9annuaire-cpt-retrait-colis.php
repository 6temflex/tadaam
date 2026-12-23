<?php

/**
 * "Sortie Vélo2" custom post type
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/includes
 */

/**
 * Defines the creation of a custom post type
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/admin
 * @author     6tem9 <contact@6tem9.com>
 */

class CPT_RetraitColis extends PCN6tem9_CPT
{
	// ================================
	// = 
	// = PROPRIETES
	// =
	// ================================
	protected $wpufID;
	// ================================
	// = 
	// = LIBELLES DIVERS
	// =
	// ================================	
	static function fGetSlug()				{	return "retrait-colis";						}
    static function fGetLibelle()			{	return "retrait-colis";							}
    static function fGetDescriptionListing()           {   return "Description listing";                            }

    static function fGetPagination()		{	return " retrait-colis";					}
    static function fGetATitle()			{	return "boxs";			}
    static function fGetSimpleTitle()		{	return "boxs";		}
    static function fGetReelTitle()			{	return "boxs";			}
    static function fGetAnnonceBtnTitle()	{	return "Ajouter un box";		}
    static function fGetTitleArchive()		{	return "Les boxs ";			}
    static function fGetSubtitleArchive()   {   return "";            }
    static function fGetAddTitle()			{	return "Proposer une box";			}
    // url principales
    static function fGetURLAjout()			{	return get_home_url() . '/'."ajout-annonce-".CPT_RetraitColis::fGetSlug();			}
    static function fGetURLAdd()			{	return CPT_RetraitColis::fGetURLAjout();			}
    static function fGetURLSearch()			{	return get_home_url() . '/'.CPT_RetraitColis::fGetSlug().'?pt='.CPT_RetraitColis::fGetSlug();			}    
    static function fGetArchive()           {   return get_home_url() . '/'.CPT_RetraitColis::fGetSlug(). '/';         }    
    // dans l'espace perso
    static function fGetMsgEdit()			{	return "Modifier une résidence";			}
    static function fGetMsgAdd()			{	return "Ajouter une résidence";			}
    static function fGetMsgSuppr()			{	return "Supprimer une résidence";			}
    static function fGetMsgSupprConfirm()	{	return "Etes-vous certain(e) de vouloir supprimer ?";		}
    // images
    static function fGetPictoDefault()      {   return get_template_directory_uri() .'/img/pictos/balade.png';        }
    static function fGetMarker()			{	return get_template_directory_uri()      .'/img/marker/markerFRP2i.png'; 		}
    static function fGetMarkerRoll()		{	return get_template_directory_uri()      .'/img/marker/markerFRP2iRoll.png'; 	}
	static function fGetMarkerChemin()		{	return get_template_directory()          .'/img/marker/markerFRP2i.png'; 		}
    static function fGetMarkerRollChemin()	{	return get_template_directory()          .'/img/marker/markerFRP2iRoll.png'; 	}    
	static function fGetNoImage()			{	return get_template_directory_uri()      .'/img/noImage.png'; 		     	}
    static function fGetIcon()              {   return get_template_directory_uri()      .'/img/pictos/balade.png';      }
    static function fGetPictoRond()          {   return get_template_directory_uri() .'/img/pictos/balades-rond.png';        }

      static function fGetWpufId()            {   return 392421;}

    static function fGetCouleurBootstrap()          {   return "lcdcolor";         }
    static function fGetCouleurCode()               {   return "#005d8a";         }
 
     // LIE a L'ABONNEMENT
    static function fGetTarifAboHT()                {   return 100;         } 
   
	// ================================
	// = 
	// = METHODES
	// =
	// ================================
	/**
	 * Initialize main parameters of a custom post type
	 *
	 * @since    1.0.0
	 */
	public function __construct()
	{
		$slug = CPT_RetraitColis::fGetSlug();//'sortie-velo';
        $this->wpufID = CPT_RetraitColis::fGetWpufId();

		$tabArgCPT = array(
			'singular' => "Retrait colis",
			'plural' => "Retrait colis",
			'gender' => 'masculine',
			'menu_icon' => 'dashicons-palmtree',
			'useComments' => true,
            'supports' => array( 'title', 'editor', 'author', 'comments','thumbnail' ),
			'taxonomies' => array(
                array(
                    'slug' => 'category-retrait-colis',
                    'singular' => 'Categorie Retrait Colis',
                    'plural' => 'Categories Retrait Colis',
                ),
				  
			),
		);

		parent::__construct( $slug, $tabArgCPT );

       // add_action( 'wpuf_edit_post_after_update', array($this, 'fSaveWpuf') );
        //add_action( 'wpuf_add_post_after_insert', array($this, 'fSaveWpuf') );

       // add_action( 'post_updated', array($this, 'save_test') );

        
	}


    /**
     * Add taxonomies
     *
     * @since    1.0.0
     */
    public function addTaxonomies()
    {
        parent::addTaxonomies();

        // Add m3
        // $tabArg['slugtaxonomy'] = 'dimension';
        // $tabArg['name'] = 'm3';
        // $tabArg['label'] = __('m3', '6tem9pcn');
        // $tabArg['description'] = __('Valeur en m3', '6tem9pcn');
        // $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 

    }


	/**
	 * Creation of the custom post type
	 *
	 * @since    1.0.0
	 */
	public function create()
	{
		parent::create();
	}

    
     /************************************************************************
    * Sur la mise à jour d'un post
    *
    * @since    1.0.0
    * @param    int     $postId     Identifiant du post courant
    * @param    object  $post   Post courant
    *************************************************************************/
	public function fSavePost( $postId, $post )
	{
        if ($post == '') return;
        if ($postId == '') return;
        if ($postId != $post->ID) return;

        static $recursing_save = false;
        if ( ! $recursing_save ) 
        {
            
        }
	}

    /**
    * Sur l'insertion d'un post
    *
    * @since    1.0.0
    * @param 	int $postId 	Identifiant du post courant
    * @param 	object $post 	Post courant
    */
	public function fInsertPost( $postId, $post  )
	{
        return;
        
	}	

    /**
    * Content admin header source
    *
    * @since    1.0.0
    */
	public function fAdminHeader()
	{
		parent::fAdminHeader();
	}

    /**
    * Actions and filters on List page
    *
    * @since    1.0.0
    */
    public function fLoadListCPT()
    {
        if ( $this->slug==$_REQUEST['post_type'] )
        {
        	parent::fLoadListCPT();
	        add_action( 'admin_head', array($this, 'fHeaderAdminColumnCPT') ); 
	        
            add_filter( 'manage_edit-'.$this->slug.'_columns', array($this, 'fDefineColumnCPT')  );
            add_filter( 'manage_'.$this->slug.'_posts_custom_column', array($this, 'fFillColumnCPT'), 10, 2 ); 
            add_filter( 'manage_edit-'.$this->slug.'_sortable_columns', array($this, 'fSortColumnCPT'), 10, 2 );
        }
    }

    /**
    * Actions and filters on edit post page
    *
    * @since    1.0.0
    */
    public function fLoadPostCPT()
    {
        $screen = get_current_screen();
        if ( $this->slug==$screen->post_type )
        {
        	parent::fLoadPostCPT();
            # Custom header : css, js
            add_action( 'admin_head', array($this, 'fAdminHeader') ); 
        }
    }

    /**
    * Admin list customization fill
    *
    * @since    1.0.0
    * @param    array    $tabColumn    Columns admin of post type.
    */
    public function fDefineColumnCPT( $tabColumn ) 
    {
        $tabColumn = fInsertBeforeKey( $tabColumn, 'title', array('thumbnailPost' => '<i class="fa fa-picture-o"></i>') );
        //$tabColumn['report'] = 'Signalements';

        return $tabColumn;
    }	

    /**
    * Admin list customization sort
    *
    * @since    1.0.0
    * @param    array    $tabColumn    Columns admin of post type.
    */
    public function fSortColumnCPT( $tabColumn ) 
    {
       // $tabColumn['report'] = 'reportCount';

        return $tabColumn;
    }

    /**
    * Admin list customization special fields
    *
    * @since    1.0.0
    * @param    string  $column 	Columns post type.
    * @param    int     $postId 	ID of the curent post.
    */
    public function fFillColumnCPT( $column, $postId ) 
    {
        parent::fFillColumnCPT( $column, $postId );
        $custom = get_post_custom( $postId );

        switch ( $column ) 
        {      
            case 'thumbnailPost' :
                if ( has_post_thumbnail($postId) )
                    echo '<a href="' . get_edit_post_link( $postId, true) . '" title="' . esc_attr(__( 'Edit this item' )) . '">' . get_the_post_thumbnail( $postId, array(100,100)). '</a>';
                else
                    echo '<a href="' . get_edit_post_link( $postId, true) . '" title="' . esc_attr(__( 'Edit this item' )) . '"><img src="' . plugins_url( 'images/noImage.png', dirname( dirname(__FILE__) ) ) . '" width="100px" height="100px"/></a>';
                break;             
            
            case 'report' :
                echo get_post_meta( $postId, 'reportCount', true );
                break;
            default :
            	echo '';
        }
    }  

    /**
    * Insert on header list 
    *
    * @since    1.0.0
    */
    function fHeaderAdminColumnCPT()
    {
        parent::fHeaderAdminColumnCPT();
    ?>
        <style type="text/css" media="screen">
            .widefat th.column-1,
            .column-1{width: 100px;text-align:center;}

            .widefat th.column-orderPostType,
            .column-orderPostType{width: 3em;text-align:center;}
            td.column-thumbnailPost, th.column-thumbnailPost{text-align:center;width:100px;}
            td.column-orderPostType{ color:#ccc;  }

            @media screen and (max-width: 782px) { 
                .column-slideThumbnail,
                td.column-thumbnailPost, th.column-thumbnailPost { display: none !important; }
                .post-type-event .wp-list-table .column-title, .post-type-slide .wp-list-table .column-title { display: table-cell !important; }
            }
        </style>
    <?php
    } 

    /****************************************************************************
    * Action supplémentaire sur la sauvegarde d'un post via Wpuf  
    * 
    * @since    1.0.0
    * @param    int     $postId     ID du post courant
    *****************************************************************************/
    function fSaveWpuf( $postId )
    {
    }

    /*******************************************************************************
    * Add meta box
    *
    * @since    1.0.0
    *******************************************************************************/
    public function fAddMetabox()
    {
        global $post;

        parent::fAddMetabox();

        add_meta_box( 'boxDatas', 'Méta Données', array($this, 'fContentMetaboxDatas'), $this->slug, 'side', 'high', $post);    
    }


    /*********************************************************************************
    * Metabox for the meta information "Gallery"
    *
    * @since    1.0.0
    ********************************************************************************/
    public function fContentMetaboxDatas()
    {
        global $post;

        $datas = array();

        $custom = get_post_custom($post->ID);
        $datas['occupantID']   = isset($custom["occupantID"][0])  ? $custom["occupantID"][0]  : 0;
       //print_r($droits);

        //print_r($custom);
        ?>
        <input type="hidden" name="datas" value="modify">
        <table class="form-table wpuf-cf-table">
            <tbody>
                 <tr>
                    <th><strong>ID DES RESIDENT</strong></th>
                    <td>
                        <input type="text" name="datas_occupantID" id="datas_occupantID" value="<?php echo $datas['occupantID']; ?>"   >                 
                    </td>
                </tr>
            </tbody>
        </table>
        <?php
        return 0;
    }
    /*********************************************************************************
    * Metabox for the meta information "Gallery"
    *
    * @since    1.0.0
    ********************************************************************************/
    public function fContentMetaboxMessageSpecifique()
    {
        global $post;

        $droits = array();

        $custom = get_post_custom($post->ID);
        $messageSpecifque                  = isset($custom["messageSpecifque"][0])               ? $custom["messageSpecifque"][0]                  : '';

        

        ?>
        <input type="hidden" name="droits" value="modify">
        <table class="form-table wpuf-cf-table">
            <tbody>
                <tr>
                    <th><strong>Message specifique</strong></th>
                    <td>
                        <?php wp_editor( $messageSpecifque, 'messageSpecifque', array('media_buttons' => true, 'editor_height' => '180px') ); ?>
                    </td>
                </tr>
                
            </tbody>
        </table>
        <?php
        return 0;
    }





   


// END OF CLASS	
}



// + ================================================================
// + 
// + la classe BOX
// + qui gère l'utilisateion des données
// + 
// + ================================================================
class cRetraitColis
{
    private $ID;
    private $post;
    public $custom;

    // pour du "tracage"
    private $_last_update;
    private $_last_update_by;

    public $_taxonomy;

    // -------------------------------------------------------------------------------------------
    // les object liés
    // -------------------------------------------------------------------------------------------
    //public $o_Residence;

    // -------------------------------------------------------------------------------------------
    // Valeurs calculées
    // -------------------------------------------------------------------------------------------


    // -------------------------------------------------------------------------------------------
    // CONSTANTES
    // -------------------------------------------------------------------------------------------
   
    // -------------------------------------------------------------------------------------------
    //
    // constructeur
    //
    // -------------------------------------------------------------------------------------------
    function __construct($args = "" ) 
    {
        if ($args == "") return;
        // cas de récupération par le num du user (cas courant)

        if ( isset($args['post']) && $args['post'] != '' )
        {
            $this->post = $args['post'];
        }
        else
        {
            // -----------------------------------------------------
            // sinon si on a l'ID on repart de là
            // -----------------------------------------------------            
            if ( isset($args['ID']) && $args['ID'] != '' )
            {
                $this->post = get_post($args['ID']);
            }
            else return;
        }

        $this->ID = $this->post->ID;

        $this->custom           = get_post_custom($this->ID);
        $this->permalink        = get_permalink($this->ID);
        // -------------------------------------------------
        // .. toutes les propriétés à construire
        // -------------------------------------------------
        //$this->_nom                          = isset( $this->post->post_title ) ? $this->post->post_title : '';
       
        $this->get_taxonomies_slug('category-retrait-colis');

    } // en construc


    // -------------------------------------------------------------------------------------------
    //
    // GET SOME PROPERTYS
    //
    // -------------------------------------------------------------------------------------------
    public function ID()                {return $this->ID;}
    public function custom()                    { return $this->custom;     }
    public function getCustom()                 { return $this->custom();   }
    public function getContent()                 { return $this->post->post_content;   }
    public function getPermalink()                 { return $this->permalink;   }
   // public function getModifyLink()                 { return get_home_url()."/modifier-un-box/?rubstik=".$this->ID;   }

    // -------------------------------------------------
    //
    // Get all taxonomy slug of a post
    //
    // -------------------------------------------------
    function get_taxonomies_slug( $tax_name = 'dimension' ) 
    {
        $terms = wp_get_post_terms( $this->ID(), $tax_name, array( "fields" => "slugs" ) );
   
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) 
        {
            $term_array = array();
            foreach ( $terms as $term ) 
            {
                $term_array[] = $term;
            }
            $this->_taxonomy     = $term_array;
        }
        // No taxonomie
        else 
        {
            $this->_taxonomy    = '';
        }

        $term = get_term_by('slug', $this->_taxonomy[0], $tax_name);
        $tabTermMeta    = get_option( 'taxonomy_'.$term->term_id );

        return;
    } // end get_taxonomies_slug

    // -------------------------------------------------------------------------------------------
    //
    // Creation de l'OBJET
    //
    // -------------------------------------------------------------------------------------------
    public static function create( array $args , $pUserID = 0  )
    {
        setlocale(LC_ALL, 'fr_FR');
        setlocale(LC_TIME, "fr_FR");
        date_default_timezone_set('Europe/Paris');
        if (!isset($args) || $args == '' || $pUserID == 0) return -1;



        //return $retourInsert;
    }

    // -------------------------------------------------------------------------------------------
    //
    // UPDATE de l'OBJET
    //
    // -------------------------------------------------------------------------------------------
    public function update( array $args , $pUserID )
    {
        // -------------------------------------------------
        // if no object selected or no user changing
        // -------------------------------------------------
        if ($this->ID <= 0 || $pUserID ==0 ) return;

        $hasBeenUpdated = false;

        return;
    } // end update








// -------------------------------------------------
// 
// ------------------------------------------------- 
} //end of class


?>