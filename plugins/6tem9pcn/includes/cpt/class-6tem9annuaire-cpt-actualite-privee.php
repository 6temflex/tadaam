<?php

/**
 * "Actualite PCN" custom post type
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



class CPT_ActualitePrivee extends PCN6tem9_CPT
{

    // ================================
    // = 
    // = PROPRIETES
    // =
    // ================================
    protected $wpuf_id;
    public $slug;
    // ================================
    // = 
    // = LIBELLES DIVERS
    // =
    // ================================ 
    static function fGetSlug()              {   return "actualite-privee";     }
    static function fGetURLSearch()         {   return get_home_url() . '/liste-des-actualites-privees/';         }    

	/**
	 * Initialize main parameters of a custom post type
	 *
	 * @since    1.0.0
	 */
	public function __construct()
	{
		$slug = CPT_ActualitePrivee::fGetSlug(); ;
        $this->slug = $slug;
		$tabArgCPT = array(
			'singular' => 'Actualité privée',
			'plural' => 'Actualités privées',
			'gender' => 'femininie',
            'menu_icon' => 'dashicons-products',
			'useComments' => false,
            'supports' => array( 'title', 'editor', 'thumbnail', 'author' ),
			'taxonomies' => array(
               
			)
		);
		parent::__construct( $slug, $tabArgCPT );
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
            
            add_action( 'manage_edit-'.$this->slug.'_columns', array($this, 'fDefineColumnCPT') ); 
            add_action( 'manage_'.$this->slug.'_posts_custom_column', array($this, 'fFillColumnCPT'), 1, 2 ); 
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

    /**
    * Admin list customization fill
    *
    * @since    1.0.0
    * @param    array    $tabColumn    Columns admin of post type.
    */
    public function fDefineColumnCPT( $tabColumn ) 
    {
        $tabColumn = parent::fDefineColumnCPT( $tabColumn );

        $tabColumn = fInsertBeforeKey( $tabColumn, 'title', array('thumbnailPost' => '<i class="fa fa-picture-o"></i>') );

        return $tabColumn;
    }   

    /**
    * Admin list customization special fields
    *
    * @since    1.0.0
    * @param    string  $column     Columns post type.
    * @param    int     $postId     ID of the curent post.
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
            default :
                echo '';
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

			add_filter( 'htmlGlobalOptions', array($this, 'fAddGlobalOption'), 50, 1 );        
        }
    }

}

?>