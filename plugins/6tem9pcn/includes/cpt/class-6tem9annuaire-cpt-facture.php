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

class CPT_Facture extends PCN6tem9_CPT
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
	static function fGetSlug()				{	return "facture";						}
    static function fGetLibelle()			{	return "facture";							}
    static function fGetDescriptionListing()           {   return "Description listing";                            }

    static function fGetPagination()		{	return " reservations";					}
    static function fGetATitle()			{	return "reservations";			}
    static function fGetSimpleTitle()		{	return "reservations";		}
    static function fGetReelTitle()			{	return "reservations";			}
    static function fGetAnnonceBtnTitle()	{	return "Ajouter une reservation";		}
    static function fGetTitleArchive()		{	return "Les reservations ";			}
    static function fGetSubtitleArchive()   {   return "";            }
    static function fGetAddTitle()			{	return "Proposer une reservation";			}
    // url principales
    static function fGetURLAjout()			{	return get_home_url() . '/'."ajout-annonce-".CPT_Facture::fGetSlug();			}
    static function fGetURLAdd()			{	return CPT_Facture::fGetURLAjout();			}
    static function fGetURLSearch()			{	return get_home_url() . '/'.CPT_Facture::fGetSlug().'?pt='.CPT_Facture::fGetSlug();			}    
    static function fGetArchive()           {   return get_home_url() . '/'.CPT_Facture::fGetSlug(). '/';         }    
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
		$slug = CPT_Facture::fGetSlug();//'sortie-velo';
        $this->wpufID = CPT_Facture::fGetWpufId();

		$tabArgCPT = array(
			'singular' => "Facture",
			'plural' => "Facture",
			'gender' => 'feminine',
			'menu_icon' => 'dashicons-cart',
			'useComments' => true,
            'supports' => array( 'title', 'editor', 'author', 'comments','thumbnail' ),
			'taxonomies' => array(
                array(
                    'slug'     => 'statut-facture', // Le nouveau nom
                    'singular' => 'Statut',
                    'plural'   => 'Statuts',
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
        // $tabArg['slugtaxonomy'] = 'statut-mission';
        // $tabArg['name'] = 'Statut mussions';
        // $tabArg['label'] = __('Statut mussions', '6tem9pcn');
        // $tabArg['description'] = __('Statut mussions', '6tem9pcn');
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
            $recursing_save = true;

    		if ( $post->post_type == $this->slug ) 
        	{	
    			
             
               // parent::fDontModifyPostDate( $postId, $post, $update );
    	    }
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
        if ($post == '') return;
        if ($postId == '') return;
        if ($postId != $post->ID) return;
        
        static $recursing_insert = false;
        
        if ( ! $recursing_insert ) 
        {
            $recursing_insert = true;
            // echo '<br><br><br><br><br><br><br><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;INSERTPOST';
            // print_r($_POST);
    		if ( $post->post_type == $this->slug ) 
        	{		
    		
    	    }        
        }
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

        //add_meta_box( 'boxDatas', 'Méta Données', array($this, 'fContentMetaboxDatas'), $this->slug, 'side', 'high', $post);    
        
    }


    /*********************************************************************************
    * Metabox for the meta information "Gallery"
    *
    * @since    1.0.0
    ********************************************************************************/
    public function fContentMetaboxDatas()
    {
       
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

        
        return 0;
    }



    /*********************************************************************************
    * Metabox for the meta information "Gallery"
    *
    * @since    1.0.0
    ********************************************************************************/
    public function fContentMetaboxGallery()
    {
        
    }

    /*********************************************************************************
     * Display the image upload field
     * @param string $name Name of option or name of post custom field.
     * @param string $value Optional Attachment ID
     * @return string HTML of the Upload Button
     ********************************************************************************/
    public function fDisplayImageUploadField( $name, $value = '') 
    {
        
    }





    /*************************************************************************
    * Get all last post of the CPT
    *
    * @since    1.1.0
    *************************************************************************/
    public static function fGetLast($tabArg = array() )
    {

    }
    



    /*************************************************************************
    * Get all SPECIFICs TERMS
    *
    * @since    1.1.0
    *************************************************************************/
    function fGetTermMeta($postID, $args = array() )
    {
        
    }  
    


    /*************************************************************************
    * Get all SPECIFICs TERMS
    *
    * @since    1.1.0
    *************************************************************************/
    function fGetHoraires($custom, $args = array() )
    {

    }

    /*************************************************************************
    * Get all SPECIFICs TERMS
    *
    * @since    1.1.0
    *************************************************************************/
    function fGetTabHoraires($custom, $args = array() )
    {

    }



// END OF CLASS	
}



?>