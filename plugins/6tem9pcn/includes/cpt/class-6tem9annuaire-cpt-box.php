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

class CPT_BOX extends PCN6tem9_CPT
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
	static function fGetSlug()				{	return "box";						}
    static function fGetLibelle()			{	return "box";							}
    static function fGetDescriptionListing()           {   return "Description listing";                            }

    static function fGetPagination()		{	return " boxs";					}
    static function fGetATitle()			{	return "boxs";			}
    static function fGetSimpleTitle()		{	return "boxs";		}
    static function fGetReelTitle()			{	return "boxs";			}
    static function fGetAnnonceBtnTitle()	{	return "Ajouter un box";		}
    static function fGetTitleArchive()		{	return "Les boxs ";			}
    static function fGetSubtitleArchive()   {   return "";            }
    static function fGetAddTitle()			{	return "Proposer une box";			}
    // url principales
    static function fGetURLAjout()			{	return get_home_url() . '/'."ajout-annonce-".CPT_BOX::fGetSlug();			}
    static function fGetURLAdd()			{	return CPT_BOX::fGetURLAjout();			}
    static function fGetURLSearch()			{	return get_home_url() . '/'.CPT_BOX::fGetSlug().'?pt='.CPT_BOX::fGetSlug();			}    
    static function fGetArchive()           {   return get_home_url() . '/'.CPT_BOX::fGetSlug(). '/';         }    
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
		$slug = CPT_BOX::fGetSlug();//'sortie-velo';
        $this->wpufID = CPT_BOX::fGetWpufId();

		$tabArgCPT = array(
			'singular' => "Box",
			'plural' => "Boxs",
			'gender' => 'masculine',
			'menu_icon' => 'dashicons-palmtree',
			'useComments' => true,
            'supports' => array( 'title', 'editor', 'author', 'comments','thumbnail' ),
			'taxonomies' => array(
                array(
                    'slug' => 'dimension',
                    'singular' => 'Dimension',
                    'plural' => 'Dimensions',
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
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'm3';
        $tabArg['label'] = __('m3', '6tem9pcn');
        $tabArg['description'] = __('Valeur en m3', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 

        // Hauteur
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'BoxHauteur';
        $tabArg['label'] = __('Box Hauteur', '6tem9pcn');
        $tabArg['description'] = __('en cm', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 
        // Largeur
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'BoxLargeur';
        $tabArg['label'] = __('Box Largeur', '6tem9pcn');
        $tabArg['description'] = __('en cm', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 
        // Profondeur
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'BoxProfondeur';
        $tabArg['label'] = __('Box Profondeur', '6tem9pcn');
        $tabArg['description'] = __('en cm', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 
        // Porte Hauteur
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'PorteHauteur';
        $tabArg['label'] = __('Porte Hauteur', '6tem9pcn');
        $tabArg['description'] = __('en cm', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 
        // Porte Largeur
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'PorteLargeur';
        $tabArg['label'] = __('Porte Largeur', '6tem9pcn');
        $tabArg['description'] = __('en cm', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 



        // illustration
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'illustration';
        $tabArg['label'] = __('Illustration', '6tem9pcn');
        $tabArg['description'] = __('lien', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 

        // slogan
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'slogan';
        $tabArg['label'] = __('slogan', '6tem9pcn');
        $tabArg['description'] = __('texte', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg );

        // slogan
        $tabArg['slugtaxonomy'] = 'dimension';
        $tabArg['name'] = 'prixfacial';
        $tabArg['label'] = __('Prix Facial', '6tem9pcn');
        $tabArg['description'] = __('en euros', '6tem9pcn');
        $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg );

        
        // $tabArg['slugtaxonomy'] = 'competence';
        // $tabArg['name'] = 'image_arriere';
        // $tabArg['label'] = __('Image illustrée arrière', '6tem9pcn');
        // $tabArg['description'] = __("Pour la page d'accueil, après rotation.", '6tem9pcn');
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
    			// Association du formulaire WPUF
    	        update_post_meta( $postId, '_wpuf_formID', $this->wpufID );            
                if ( isset($_POST['geolocalisation']) )
                {
                    list( $lat, $lng ) = explode(',', $_POST['geolocalisation']);
                    update_post_meta( $postId, 'lat', $lat );
                    update_post_meta( $postId, 'lng', $lng );
                    update_post_meta( $postId, 'geolocalisation', $_POST['geolocalisation'] );
                }

                // Image 1
                // if ( isset($_POST['image1']) )
                // update_post_meta( $postId, 'image1', $_POST['image1'] );

                // // Image 2
                // if ( isset($_POST['image2']) )
                // update_post_meta( $postId, 'image2', $_POST['image2'] );

                // // Image 3
                // if ( isset($_POST['image3']) )
                // update_post_meta( $postId, 'image3', $_POST['image3'] );

                if ( isset($_POST['datas_occupantID']) )
                {
                    update_post_meta( $postId, 'occupantID', $_POST['datas_occupantID'] );
                }

    

             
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
    			// Association du formulaire WPUF
    	        update_post_meta( $postId, '_wpuf_formID', $this->wpufID  );		
                if ( isset($_POST['geolocalisation']) )
                {
                    list( $lat, $lng ) = explode(',', $_POST['geolocalisation']);
                    update_post_meta( $postId, 'lat', $lat );
                    update_post_meta( $postId, 'lng', $lng );
                    update_post_meta( $postId, 'geolocalisation', $_POST['geolocalisation'] );
                }	

                // Image 1
                if ( isset($_POST['image1']) )
                update_post_meta( $postId, 'image1', $_POST['image1'] );

                // Image 2
                if ( isset($_POST['image2']) )
                update_post_meta( $postId, 'image2', $_POST['image2'] );

                // Image 3
                if ( isset($_POST['image3']) )
                update_post_meta( $postId, 'image3', $_POST['image3'] );	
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
        // echo '<br><br><br><br><br><br><br><br>ggfgfdgfdgfdgfgfd';
        // print_r($_POST);
        $post = get_post( $postId );
        if ( $post->post_type == $this->slug ) 
        {
            if ( isset($_POST['geolocalisation']) )
            {
                list( $lat, $lng ) = explode(',', $_POST['geolocalisation']);
                update_post_meta( $postId, 'lat', $lat );
                update_post_meta( $postId, 'lng', $lng );
                update_post_meta( $postId, 'geolocalisation', $_POST['geolocalisation'] );
            }
        }
        // wp_mail('dev@6tem9com','test slug','');
        // $codepostal =get_post_meta($post->ID,'codepostal',true);
        // if ($codepostal != '')
        // {
        //     wp_mail('dev@6tem9com','test slug','');
        // //     wp_update_post( array(
        // //         'ID' => $post->ID,
        // //         'post_name' => $post->post_name.'-'.$codepostal // Rewrite based on Post Title
        // //         ));
        // }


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
        // add_meta_box( 'boxMessageSpecifique', 'Message au membre', array($this, 'fContentMetaboxMessageSpecifique'), $this->slug, 'normal', 'high', $post);    

        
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



    /*********************************************************************************
    * Metabox for the meta information "Gallery"
    *
    * @since    1.0.0
    ********************************************************************************/
    public function fContentMetaboxGallery()
    {
        global $post;

        $custom = get_post_custom($post->ID);
        $gallery = isset($custom["gallery"][0]) ? maybe_unserialize($custom["gallery"][0]) : '';
        //print_r($custom);
        $image1 = $custom['image1'][0];//$gallery['image1'];
        $image2 = $custom['image2'][0];//$gallery['image1'];
        $image3 = $custom['image3'][0];//$gallery['image1'];
        $image4 = $gallery['image4'];
        $image5 = $gallery['image5'];
        $image6 = $gallery['image6'];
?>
        <table class="form-table wpuf-cf-table">
            <tbody>
                <tr>
                    <th><strong>Image 1</strong></th>
                    <td>
                        <?php echo $this->fDisplayImageUploadField( 'image1', $image1 ); ?>                     
                    </td>
                </tr>
                <tr>
                    <th><strong>Image 2</strong></th>
                    <td>
                        <?php echo $this->fDisplayImageUploadField( 'image2', $image2 ); ?>                     
                    </td>
                </tr>
                <tr>
                    <th><strong>Image 3</strong></th>
                    <td>
                        <?php echo $this->fDisplayImageUploadField( 'image3', $image3 ); ?>                     
                    </td>
                </tr>                               
                <?php /*<tr>
                    <th><strong>Image 2</strong></th>
                    <td>
                        <?php echo $this->fDisplayImageUploadField( 'gallery[image2]', $image2 ); ?>      
                    </td>
                </tr>
                <tr>
                    <th><strong>Image 3</strong></th>
                    <td>
                        <?php echo $this->fDisplayImageUploadField( 'gallery[image3]', $image3 ); ?>
                    </td>
                </tr>
                <tr>
                    <th><strong>Image 4</strong></th>
                    <td>
                        <?php echo $this->fDisplayImageUploadField( 'gallery[image4]', $image4 ); ?>
                    </td>
                </tr>
                <tr>
                    <th><strong>Image 5</strong></th>
                    <td>
                        <?php echo $this->fDisplayImageUploadField( 'gallery[image5]', $image5 ); ?>
                    </td>
                </tr>
                <tr>
                    <th><strong>Image 6</strong></th>
                    <td>
                        <?php echo $this->fDisplayImageUploadField( 'gallery[image6]', $image6 ); ?>
                    </td>
                </tr>
                */
                ?>
            </tbody>
        </table>
<?php
    }

    /*********************************************************************************
     * Display the image upload field
     * @param string $name Name of option or name of post custom field.
     * @param string $value Optional Attachment ID
     * @return string HTML of the Upload Button
     ********************************************************************************/
    public function fDisplayImageUploadField( $name, $value = '') 
    {
        $image = ' button">Ajouter une image';
        $image_size = 'thumbnail'; // it would be better to use thumbnail size here (150x150 or so)
        $display = 'none'; // display state ot the "Remove image" button
     
        if( $image_attributes = wp_get_attachment_image_src( $value, $image_size ) ) {
     
            // $image_attributes[0] - image URL
            // $image_attributes[1] - image width
            // $image_attributes[2] - image height
     
            $image = '"><img src="' . $image_attributes[0] . '" style="max-width:95%;display:block;" />';
            $display = 'inline-block';
     
        } 
        else
        {
            if ($value != '') 
            {
                $image = '"><img src="' . $value . '" style="max-width:95%;display:block;" />';
                $display = 'inline-block';
            }
        }
     
        return '
        <div>
            <a href="#" class="misha_upload_image_button' . $image . '</a>
            <input type="hidden" name="' . $name . '" id="' . $name . '" value="' . $value . '" />
            <a href="#" class="misha_remove_image_button" style="display:inline-block;display:' . $display . '">Supprimer l\'image</a>
        </div>';
    }





    /*************************************************************************
    * Get all last post of the CPT
    *
    * @since    1.1.0
    *************************************************************************/
    public static function fGetLast($tabArg = array() )
    {
        // ----------------------------------
        // INIT SEARCH VALUES
        // ----------------------------------
        if ($tabArg['paged']  == '')              $tabArg['paged']          = '1';
        if ($tabArg['orderby']  == '')              $tabArg['orderby']          = 'date';
        if ($tabArg['order']    == '')              $tabArg['order']            = 'DESC';
        if ($tabArg['posts_per_page']    == '')     $tabArg['posts_per_page']   = 4;
        if ($tabArg['post_status']    == '')        $tabArg['post_status']            = 'publish';
        if ($tabArg['offset']    == '')             $tabArg['offset']           = 0;
        

        // ----------------------------------
        // PREPARE SEARCH 
        // ----------------------------------
        $args = array(
            'orderby'           => $tabArg['orderby']           ,
            'order'             => $tabArg['order']             ,
            'posts_per_page'    => $tabArg['posts_per_page']    ,
            'offset'            => ( $tabArg['paged'] - 1 ) * $tabArg['posts_per_page']             ,
            'paged'             =>  $tabArg['paged']            ,
            'post_type'         => self::fGetSlug()             ,
            'post_status'       => $tabArg['post_status']       ,
            's'                 => $tabArg['keywords']
        );
        // ---------------------------------------------------------
        // LES TAXONOMIES
        // ---------------------------------------------------------
        if ($tabArg['competence'] != '') 
        {
            $args['tax_query'][] = array(
                                        'taxonomy' => 'competence',
                                        'field'    => 'id',
                                        'terms'    => $tabArg['competence']
                                        );
    
        }
        
        // ---------------------------------------------------------
        // RECHERCHER GEOLOCALISEE
        // ---------------------------------------------------------
        if ($tabArg['lat'] != '' && $tabArg['lng'] != '') 
        {
            $args['meta_query'][] = array(
                                        'relation' => 'AND',
                                        array(
                                            'key'       => 'lat',
                                            'value'     => $tabArg['lat'] - self::_PAS_,
                                            'compare'   => '>=',
                                        ),
                                        array(
                                            'key'       => 'lat',
                                            'value'     => $tabArg['lat'] + self::_PAS_,
                                            'compare'   => '<=',
                                        ),
                                        array(
                                            'key'       => 'lng',
                                            'value'     => $tabArg['lng'] - self::_PAS_,
                                            'compare'   => '>=',
                                        ),
                                        array(
                                            'key'       => 'lng',
                                            'value'     => $tabArg['lng'] - self::_PAS_,
                                            'compare'   => '>=',
                                        )
                                    );


           

        }
        // echo "<pre>";
        // print_r($args['meta_query']);
        // echo "</pre>";
        $query = new WP_Query($args);
        // echo "<br>Last SQL-Query: {$query->request}";
        
        return $query;

    }
    



/*************************************************************************
    * Get all SPECIFICs TERMS
    *
    * @since    1.1.0
    *************************************************************************/
function fGetTermMeta($postID, $args = array() )
{

    if ($args['taxonomy'] == '' )    $taxonomy = 'competence' ;     else $taxonomy = $args['taxonomy'];
    if ($args['termMeta'] == '' )    $termMeta = 'pictogramme' ;    else $termMeta = $args['termMeta'];

    # --------------------------------------------
    # TAXONOMIE
    # --------------------------------------------
    $tabArgsTaxonomy = array( 
                    'taxonomy'      => $taxonomy ,
                    'orderby'       => 'termID',
                    'hide_empty'    => false,
                    //'parent' => 0,
                    );

    $retour_terms = wp_get_post_terms( $postID , 'competence', $tabArgsTaxonomy )               ;
   // print_r($retour_terms);
    # --------------------------------------------
    # LES PICTOS
    # --------------------------------------------
    $pictogrammes = [];
    foreach ( $retour_terms as $key => $item ) 
    {
        # --------------------------------------------
        # POUR N'AVOIR QUE DES ENFANTS -  ATESTER
        # --------------------------------------------
        if ($item->parent != 0) 
        { 
            //echo '<br>'.$item->name;
            $tabTermMeta    = get_option( 'taxonomy_'.$item->termID );
            $pictogrammes[] = $tabTermMeta[$termMeta];
           // print_r($pictogrammes);
        }

    }  

    return $pictogrammes;

}  
    


    /*************************************************************************
    * Get all SPECIFICs TERMS
    *
    * @since    1.1.0
    *************************************************************************/
    function fGetHoraires($custom, $args = array() )
    {
        $msg_horaires = '';
        $tab_days   = ['lundi', "mardi", "mercredi", 'jeudi','vendredi','samedi', 'dimanche'];
        $tab_period = ['matin','apres-midi'];

        setlocale (LC_TIME, 'fr_FR.utf8','fra');
        date_default_timezone_set('Europe/Paris');

        $now_day        = strftime('%u');
        $now_time       = strftime('%H:%M');

        $matin_start    = $custom[$tab_days[$now_day-1].'_'.$tab_period[0].'_start'][0];
        $time_matin_start    = date('Y-m-d '.$matin_start);
        
        $matin_end      = $custom[$tab_days[$now_day-1].'_'.$tab_period[0].'_end'][0];
        $time_matin_end    = date('Y-m-d '.$matin_end);

        $aprem_start    = $custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_start'][0];
        $time_aprem_start    = date('Y-m-d '.$aprem_start);

        $aprem_end      = $custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_end'][0];
        $time_aprem_end    = date('Y-m-d '.$aprem_end);
if ( get_current_userID() == '199239')
{
       // now
        // echo '<br>'. $now_day;
        // echo '<br>'. $tab_days[$now_day-1];
        // echo '<br>'. $tab_period[0];
        // echo '<br>'. $tab_days[$now_day-1].'_'.$tab_period[0].'_start';
        // echo '<br>'. $matin_start;
        // echo '<pre>';print_r($custom); echo '</pre>';

}
        $diff = strtotime($now_time) - strtotime($time_matin_start);
        //echo '<br>'. strtotime($now_time).' - '.strtotime($time_matin_start);
        //print_r($custom);
        //echo '<br>diff matin debut : '.$diff;
        // -------------------------------------------------------
        // MATIN : sI Maintenant est après l'heure d'ouverture
        // -------------------------------------------------------
        if ($diff > 0)
        {
            $diff       = strtotime($now_time) - strtotime($time_matin_end);
            //echo '<br>diff matin fin : '.$diff;

            // -------------------------------------------------------
            // MATIN : Si Maintenant est avant fermeture du matin
            // -------------------------------------------------------
            if ($diff <= 0)
            {
                // alors ca va ouvrir dans l'aprem on le dit
                if (strtolower($custom[$tab_days[$now_day-1].'_'.$tab_period[0].'_open'][0]) == 'on')
                {
                    $msg_horaires .= '<span class="green-text">Ouvert jusqu\'à '.$matin_end.'.</span>';
                }
                // sinon c'est fermé ce matin de toute façon
                else
                {
                    $msg_horaires .= '<span class="pink-text">Fermé.';
                    if (strtolower($custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_open'][0]) == 'on')
                    {
                        // alors ca va ouvrir dans l'aprem on le dit
                        $msg_horaires .= ' Ouvrira à '.$aprem_start;                                        
                    }
                    $msg_horaires .=  '</span>';

                }
            }
            // -------------------------------------------------------
            // SINON ON VA TESTER L'APRES MIDI
            // -------------------------------------------------------
            else
            {

                // -------------------------------------------------------
                // APREM : On a passé l'heure de début de l'aprem
                // -------------------------------------------------------
                $diff = strtotime($now_time) - strtotime($time_aprem_start);
                //echo '<br>diff aprem debut : '.$diff;
                if ($diff > 0)
                {                                   
                    // -------------------------------------------------------
                    // APREM : mais on est après la fermeture de l'amre
                    // -------------------------------------------------------
                    $diff = strtotime($now_time) - strtotime($time_aprem_end);
                    //echo '<br>diff aprem fin : '.$diff;
                    if ($diff >= 0)
                    {
                        // alors on a loupé la date
                        $msg_horaires .= '<span class="pink-text">Fermé';
                        if ( strtolower($custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_open'][0]) == 'on')
                        {
                            // alors ca va ouvrir dans l'aprem on le dit
                            $msg_horaires .= ' depuis '.$aprem_end;
                        }
                        $msg_horaires .= '</span>';
                    }
                    // -------------------------------------------------------
                    // APREM : là on est dans les horaires de l'aprem
                    // -------------------------------------------------------
                    else 
                    {
                        // -------------------------------------------------------
                        // si c'est ouvert cet aprem
                        // -------------------------------------------------------
                        if ( strtolower($custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_open'][0]) == 'on')
                        {
                            $msg_horaires .= '<span class="green-text">Ouvert jusqu\'à '.$aprem_end.'</span>';
                        }
                        // -------------------------------------------------------
                        // sinon c'est fermé
                        // -------------------------------------------------------
                        else 
                        {
                            $msg_horaires .= '<span class="pink-text">Fermé cet après-midi.</span>';
                        }
                    }

                }
                else 
                {
                    // on est entre 12h et 14h et c'est fermé
                    $msg_horaires .= '<span class="pink-text">Fermé';
                    if ( strtolower($custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_open'][0]) == 'on')
                    {
                        // alors ca va ouvrir dans l'aprem on le dit
                        $msg_horaires .= ', ouvrira à '.$aprem_start;
                    }
                    $msg_horaires .= '</span>';
                }
            }

        }
        // -------------------------------------------------------
        // ON EST AVANT L'OUVERTURE
        // -------------------------------------------------------
        else 
        {
            $msg_horaires .= '<span class="pink-text">Fermé';  
            if ($custom[$tab_days[$now_day-1].'_'.$tab_period[0].'_open'][0] == 'on')
            {
                // alors ca va ouvrir dans le matin on le dit
                $msg_horaires .=  ', ouvrira à '.$matin_start;
            }  
            $msg_horaires .= '</span>';
        }


        // 2EME PARTIE : TOUTES LES HORAIRES DANS UN TABLEAI


        $all_horaires  = '<table class="table"><tbody>';
        $all_horaires .= '<tr><th scope="row" class="pb-05 pt-05 "></th>
                    <th scope="row" class="pb-05 pt-05 ">'.$tab_period[0].'</th>
                    <th scope="row" class="pb-05 pt-05 ">'.$tab_period[1].'</th>';
        for ($i = 0 ; $i <7 ; $i++)
        {
            $all_horaires .=  '<tr><th scope="row" class="pb-05 pt-05 ">'.ucfirst($tab_days[$i]).' : </th>';
            for ($j = 0 ; $j < 2 ; $j++)
            {
                $all_horaires .=  '<td class="pb-05 pt-05 ">';
                if (strtolower($custom[$tab_days[$i].'_'.$tab_period[$j].'_open'][0]) != 'on'   )
                {
                    $all_horaires .=  'fermé ';
                }
                else
                {
                    $all_horaires .=  $custom[$tab_days[$i].'_'.$tab_period[$j].'_start'][0].'-'.$custom[$tab_days[$i].'_'.$tab_period[$j].'_end'][0];
                }
                $all_horaires .=  '</td>';
            }
            $all_horaires .=  '</tr>';
        }
        $all_horaires .= '</tbody></table>';

        return array( 'open' => $msg_horaires , 'all' => $all_horaires);

    }

/*************************************************************************
    * Get all SPECIFICs TERMS
    *
    * @since    1.1.0
    *************************************************************************/
    function fGetTabHoraires($custom, $args = array() )
    {
        $tab_days   = [ 'dimanche', 'lundi', "mardi", "mercredi", 'jeudi','vendredi','samedi'];
        $tab_period = ['matin','apres-midi'];

        setlocale (LC_TIME, 'fr_FR.utf8','fra');
        date_default_timezone_set('Europe/Paris');

       foreach ($tab_days as $numjour => $unjour) 
       {
            foreach ($tab_period as $numperiode => $laperiode) 
            {
                $ouvert = 0;
                if ( strtolower($custom[$unjour.'_'.$laperiode.'_open'][0]) == "on") $ouvert = 1;
                $start = '';
                if ( isset($custom[$unjour.'_'.$laperiode.'_start'][0]) ) $start = str_replace('h', ':', $custom[$unjour.'_'.$laperiode.'_start'][0]);
                $end = '';
                if ( isset($custom[$unjour.'_'.$laperiode.'_end'][0]) ) $end = str_replace('h', ':', $custom[$unjour.'_'.$laperiode.'_end'][0]);

                if ($ouvert)
                {
                    $tab[] = 
                    [
                        //lundi
                        "daysOfWeek"    => [$numjour],
                        "startTime"     => "$start",
                        "endTime"       => "$end"                
                    ];
                }
            }
        }
        
        return $tab;

    }





// END OF CLASS	
}



// + ================================================================
// + 
// + la classe BOX
// + qui gère l'utilisateion des données
// + 
// + ================================================================
class cBox
{
    private $ID;
    private $post;
    public $custom;

    public $_idUnique;
    public $_nom;
    //public $residencePostID;    
    

    public $_logo;

    public $_centre;
    public $_rangee;
    public $_positionRangee;
    public $_etage;
    public $_m3;
    public $_largeur;
    public $_profondeur;
    public $_hauteur;
    public $_porteHauteur;
    public $_porteLargeur;
    public $_ttc;
    public $_tva;

    public $_promoPourcent;
    public $_promoMontant;

    public $_etat;
    public $_remarques;
    
    public $_imagePrincipale;
    public $_imagePorte;
    public $_imageAcces;
    public $_imageAutres;
    public $_systemeFermeture;
    
    public $_plan;


    // taxonomies
    public $_dimension;

    public $_dimensionIllustration;

    // pour du "tracage"
    private $_last_update;
    private $_last_update_by;

    // -------------------------------------------------------------------------------------------
    // les object liés
    // -------------------------------------------------------------------------------------------
    //public $o_Residence;

    // -------------------------------------------------------------------------------------------
    // Valeurs calculées
    // -------------------------------------------------------------------------------------------
    public $_isOccupe;
    public $_dateOccupation;
    public $_dateLiberation;
    public $_occupantID;
    public $_allOccupantID;
    
    public $_isLibre;
    public $_isReservableEnAvance;


    // -------------------------------------------------------------------------------------------
    // FACTURES DU BOX
    // -------------------------------------------------------------------------------------------
    public $_tabFactures;
    public $_tableFacture;
    public $_nbFactures;


    // -------------------------------------------------------------------------------------------
    // CONSTANTES
    // -------------------------------------------------------------------------------------------
    const _TAB_CENTRES_ =     // 
                            array 
                            (
                                'brive' => 'Brive la Gaillarde',
                                
                            );
    const _TAB_TVA_ =     // 
                            array 
                            (
                                20 => 'TVA 20%',
                                
                            );                        

    const _TAB_BOX_M3_ =     // 
                            array 
                            (
                                '6' => '6 m3',
                                '10' => '10 m3',
                                '16' => '16 m3',
                                '23' => '23 m3',
                                '33' => '33 m3',
                            );
    const _TAB_BOX_LARGEUR_ =     // 
                            array 
                            (
                                '186' => '186 cm',
                                '211' => '211 cm',
                                '235' => '235 cm',
                            );
    const _TAB_BOX_PROFONDEUR_ =     // 
                            array 
                            (
                                '180' => '180 cm',
                                '238' => '238 cm',
                                '280' => '280 cm',
                                '411' => '411 cm',
                                '590' => '590 cm',
                            );
    const _TAB_BOX_HAUTEUR_ =     // 
                            array 
                            (
                                '173' => '173 cm',
                                '205' => '205 cm',
                                '238' => '238 cm',
                                '240' => '240 cm',
                            );

     const _TAB_PORTE_LARGEUR_ =     // 
                            array 
                            (
                                '176' => '176 cm',
                                '201' => '201 cm',
                                '225' => '225 cm',
                            );

     const _TAB_PORTE_HAUTEUR_ =     // 
                            array 
                            (
                                '169' => '169 cm',
                                '195' => '195 cm',
                                '227' => '227 cm',
                                '228' => '228 cm',
                            );



     const _TAB_RANGEE_ =     // 
                            array 
                            (
                                'A' => 'A',
                                'B' => 'B',
                                
                            );
    const _TAB_RANGEE_POSITION_ =     // 
                            array 
                            (
                                1 => '1',
                                2 => '2',
                                3 => '3',
                                4 => '4',
                                5 => '5',
                            );
     const _TAB_BOX_ETAT_ =     // 
                            array 
                            (
                                'n' => 'neuf',
                                'tb' => 'très bon',
                                'b' => 'bon',
                                'm' => 'mauvais',
                                'ac' => 'à changer',
                                
                            );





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

        $this->custom = get_post_custom($this->ID);
        $this->permalink                    = get_permalink($this->ID);
        // -------------------------------------------------
        // .. toutes les propriétés à construire
        // -------------------------------------------------
        $this->_nom                          = isset( $this->post->post_title ) ? $this->post->post_title : '';
        $this->_logo                         = get_the_post_thumbnail( $this->ID, 'thumbnail' );
        
        $this->_idUnique                     = $this->custom["idUnique"][0];
        $this->_centre                       = $this->custom["centre"][0];
        $this->_rangee                       = $this->custom["rangee"][0];
        $this->_positionRangee               = $this->custom["positionRangee"][0];
        $this->_etage                        = $this->custom["etage"][0];
        if ( $this->_etage == "on") $this->_etage = true; else $this->_etage = false;
       // $this->_m3                           = $this->custom["m3"][0];
        
        
        
       

        $this->_largeur  = 0;
        if (array_key_exists("largeur", $this->custom))
        {
            if (is_array($this->custom["largeur"]))
            {
                $this->_largeur                      = $this->custom["largeur"][0];
            }
        }
        $this->_profondeur  = "";
        if (array_key_exists("profondeur", $this->custom))
        {
            if (is_array($this->custom["profondeur"]))
            {
                $this->_profondeur                   = $this->custom["profondeur"][0];
            }
        }
        $this->_hauteur  = "";
        if (array_key_exists("hauteur", $this->custom))
        {
            if (is_array($this->custom["hauteur"]))
            {
                 $this->_hauteur                      = $this->custom["hauteur"][0];
            }
        }

        $this->_porteHauteur  = "";
        if (array_key_exists("porteHauteur", $this->custom))
        {
            if (is_array($this->custom["porteHauteur"]))
            {
                $this->_porteHauteur                 = $this->custom["porteHauteur"][0];
            }
        }
        
        
        $this->_porteLargeur  = "";
        if (array_key_exists("porteLargeur", $this->custom))
        {
            if (is_array($this->custom["porteLargeur"]))
            {
                $this->_porteLargeur                 = $this->custom["porteLargeur"][0];
            }
        }

        $this->_ttc                          = $this->custom["ttc"][0];
        $this->_tva                          = $this->custom["tva"][0];
        
        if ( !array_key_exists("promoPourcent", $this->custom))  $this->custom["promoPourcent"] = [0=>0]; 
        $this->_promoPourcent                = $this->custom["promoPourcent"][0];
        if ( !array_key_exists("promoMontant", $this->custom))  $this->custom["promoMontant"] = [0=>0]; 
        $this->_promoMontant                 = $this->custom["promoMontant"][0];
        if ( !isset($this->_promoPourcent) || $this->_promoPourcent == "" ) $this->_promoPourcent = 0;
        if ( !isset($this->_promoMontant) || $this->_promoMontant == "" ) $this->_promoMontant = 0;
        
        $this->_etat                         = $this->custom["etat"][0];
        $this->_remarques                    = $this->custom["remarques"][0];
        if ( !array_key_exists("imagePrincipale", $this->custom))  $this->custom["imagePrincipale"] = [0=>""]; 
        $this->_imagePrincipale              = $this->custom["imagePrincipale"][0];
        if ( !array_key_exists("imagePorte", $this->custom))  $this->custom["imagePorte"] = [0=>""]; 
        $this->_imagePorte                   = $this->custom["imagePorte"][0];
        if ( !array_key_exists("_imageAcces", $this->custom))  $this->custom["imageAcces"] = [0=>""]; 
        $this->_imageAcces                   = $this->custom["imageAcces"][0];
        if ( !array_key_exists("imageAutres", $this->custom))  $this->custom["imageAutres"] = [0=>""]; 
        $this->_imageAutres                  = $this->custom["imageAutres"][0];
        if ( !array_key_exists("systemeFermeture", $this->custom))  $this->custom["systemeFermeture"] = [0=>""]; 
        $this->_systemeFermeture             = $this->custom["systemeFermeture"][0];

        $this->_plan  = "";
        if (array_key_exists("plan", $this->custom))
        {
            if (is_array($this->custom["plan"]))
            {
                $this->_plan                         = $this->custom["plan"][0];
            }
        }
        
        // si vide on prend celui du centre
        if ($this->_plan == "")
        {
            global $parametresCentre;
            $this->_plan = $parametresCentre['planGeneriqueCentre'];
        }


        
        $this->_isLibre  = 0;
        if (array_key_exists("isLibre", $this->custom))
        {
            if (is_array($this->custom["isLibre"]))
            {
                $this->_isLibre                        = $this->custom["isLibre"][0];
            }
        }
        
       
        // date occupation
        //$this->_dateOccupation                        = $this->custom["dateOccupation"][0];
        if ($this->custom["dateOccupation"][0] == "" || $this->custom["dateOccupation"][0] == 0) 
        {
            $this->_dateOccupation = 0;
        }
        else 
        {
            //$this->_dateOccupation = 0;
            $this->_dateOccupation = new DateTime($this->custom["dateOccupation"][0]);
        }

        if ($this->custom["dateLiberation"][0] == "" || $this->custom["dateLiberation"][0] == 0) 
        {
            $this->_dateLiberation = 0;
        }
        else 
        {
            $this->_dateLiberation = new DateTime($this->custom["dateLiberation"][0]);
        }


        $this->_isReservableEnAvance            = $this->custom["isReservableEnAvance"][0];
        if ( $this->_isReservableEnAvance == "on") $this->_isReservableEnAvance = true; else $this->_isReservableEnAvance = false;
       
        $this->_allOccupantID = "";

        $this->_tableFacture = cFacture::getTableFacture();
        $this->_tabFactures = [];
        $this->_nbFactures = 0;

        $this->isOccupe();

        $this->get_taxonomies_slug('dimension');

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
    public function getModifyLink()                 { return get_home_url()."/modifier-un-box/?rubstik=".$this->ID;   }


    public function getIDUnique()       {return $this->_idUnique;}
    public function getName()           {return $this->_nom;}
    public function getNom()            {return $this->_nom;}

    public function getCentre()         {return $this->_centre;}
    public function getRangee()         {return $this->_rangee;}
    public function getPositionRangee() {return $this->_positionRangee;}
    public function getEtage()          {return $this->_etage;}
    public function getM3()             {return $this->_m3;}
    public function getLargeur()        {return $this->_largeur;}
    public function getProfondeur()     {return $this->_profondeur;}
    public function getHauteur()        {return $this->_hauteur;}
    public function getPorteHauteur()   {return $this->_porteHauteur;}
    public function getPorteLargeur()   {return $this->_porteLargeur;}
    public function getTTC()            {return $this->_ttc;}
    public function getTVA()            {return $this->_tva;}
    public function getHT()             {return (float) floatval($this->_ttc) /(1+( (float) floatval($this->_tva) )/100 );}
    public function getEtat()           {return $this->_etat;}
    public function getRemarques()      {return $this->_remarques;}
    public function getImagePrincipale()    {return $this->_imagePrincipale;}
    public function getImagePorte()         {return $this->_imagePorte;}
    public function getImageAcces()         {return $this->_imageAcces;}
    public function getImageAutres()        {return $this->_imageAutres;}
    public function getSystemeFermeture()   {return $this->_systemeFermeture;}
    public function getPlan()   {return $this->_plan;}

    public function getIsLibre()                {return !$this->_isOccupe;}
    public function getIsReservableEnAvance()   {return $this->_isReservableEnAvance;}

    public function getDateOccupation($format = 'd/m/Y')           
    {
        if ($this->_dateOccupation == 0 ) return "";
        
        return $this->_dateOccupation->format($format);
    }
    public function getDateLiberation($format = 'd/m/Y')           
    {
        if ($this->_dateLiberation == 0 ) return "";
        return $this->_dateLiberation->format($format);
    }
    // taxonomie
    public function getDimensionSlug()   
    {
        if (!is_array($this->_dimension)) $this->_dimension = [];
        if (count($this->_dimension) == 0)
        {
            return "";
        }
        else
        {
            return $this->_dimension[0];
        }
    }
    public function getDimensionName()   
    {
        if ($this->getDimensionSlug() == "") return "";

        $term = get_term_by('slug', $this->getDimensionSlug(), 'dimension'); 
        return $term->name; 
    }
    public function getDimensionID()   
    {
        if ($this->getDimensionSlug() == "") return "";

        $term = get_term_by('slug', $this->getDimensionSlug(), 'dimension'); 
        return $term->term_id; 
    }
    public function getDimensionIllustration() { return $this->_dimensionIllustration; }


    public function getPromoPourcent() { return $this->_promoPourcent; }
    public function getPromoMontant() { return $this->_promoMontant; }
    // priorité à la réduc en montant
    public function getPromo() 
    { 
        if ($this->getPromoMontant() != 0)  return $this->getPromoMontant();
        if ($this->getPromoPourcent() != 0) return $this->getPromoPourcent();
        return 0;
    }
    function getPriceWithPromo()
    {
        if ($this->getPromoMontant() != 0)
        {
            return (float) $this->getTTC()-$this->getPromo();
        }
        if ($this->getPromoPourcent() != 0)
            {
            return round( (float) $this->getTTC()*(1-$this->getPromo()/100) , 2);
        }
    }
    
    public function setIDUnique($p = "")            { update_post_meta($this->ID(), "idUnique"           , $p ); }
    public function setNom($p = "")                 { update_post_meta($this->ID(), "nom"                , $p ); }

    public function setCentre($p = "")              { update_post_meta($this->ID(), "centre"             , $p ); }
    public function setRangee($p = "")              { update_post_meta($this->ID(), "rangee"             , $p ); }
    public function setPositionRangee($p = "")      { update_post_meta($this->ID(), "positionRangee"     , $p ); }
    public function setEtage($p = "")               { update_post_meta($this->ID(), "etage"              , $p ); }
    public function setM3($p = "")                  { update_post_meta($this->ID(), "m3"                 , $p ); }
    public function setLargeur($p = "")             { update_post_meta($this->ID(), "largeur"            , $p ); }
    public function setProfondeur($p = "")          { update_post_meta($this->ID(), "profondeur"         , $p ); }
    public function setHauteur($p = "")             { update_post_meta($this->ID(), "hauteur"            , $p ); }
    public function setPorteHauteur($p = "")        { update_post_meta($this->ID(), "porteHauteur"       , $p ); }
    public function setPorteLargeur($p = "")        { update_post_meta($this->ID(), "porteLargeur"       , $p ); }
    public function setTTC($p = "")                 { update_post_meta($this->ID(), "ttc"                , $p ); }
    public function setTVA($p = "")                 { update_post_meta($this->ID(), "tva"                , $p ); }
    public function setEtat($p = "")                { update_post_meta($this->ID(), "etat"               , $p ); }
    public function setRemarques($p = "")           { update_post_meta($this->ID(), "remarques"          , $p ); }
    public function setImagePrincipale($p = "")     { update_post_meta($this->ID(), "imagePrincipale"    , $p ); }
    public function setImagePorte($p = "")          { update_post_meta($this->ID(), "imagePorte"         , $p ); }
    public function setImageAcces($p = "")          { update_post_meta($this->ID(), "imageAcces"         , $p ); }
    public function setImageAutres($p = "")         { update_post_meta($this->ID(), "imageAutres"        , $p ); }
    public function setSystemeFermeture($p = "")    { update_post_meta($this->ID(), "systemeFermeture"   , $p ); }
    public function setPlan($p = "")    { update_post_meta($this->ID(), "plan"   , $p ); }

    public function setDateOccupation($p = "")      { update_post_meta($this->ID(), "dateOccupation"   , $p ); }
    public function setDateLiberation($p = "")      { update_post_meta($this->ID(), "dateLiberation"   , $p ); }

    
    public function setPromos($args) 
    { 
        $retour = 0;
        if (isset( $args["promoPourcent"] ) && $args["promoPourcent"] != "" )
        {
            update_post_meta($this->ID(), "promoPourcent"   , $args["promoPourcent"] );
            $retour = 1;
        }
        if (isset( $args["promoMontant"] ) && $args["promoMontant"] != "" )
        {
            update_post_meta($this->ID(), "promoMontant"   , $args["promoMontant"] );
                        $retour = 2;
        }
        return $retour;
    }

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
            $this->_dimension     = $term_array;
        }
        // No taxonomie
        else 
        {
            $this->_dimension    = '';
        }

        $term = get_term_by('slug', $this->_dimension[0], 'dimension');
        $tabTermMeta    = get_option( 'taxonomy_'.$term->term_id );
           
        $this->_m3 = $tabTermMeta["m3"];
        $this->_largeur     = $tabTermMeta["BoxLargeur"];
        $this->_profondeur  = $tabTermMeta["BoxProfondeur"];
        $this->_hauteur     = $tabTermMeta["BoxHauteur"];
        $this->_porteHauteur     = $tabTermMeta["PorteHauteur"];
        $this->_porteLargeur     = $tabTermMeta["PorteLargeur"];
        $this->_dimensionIllustration     = $tabTermMeta["illustration"];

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


        $tabFiche = array(
                        'post_type'     => CPT_BOX::fGetSlug(),
                        'post_title'    => wp_strip_all_tags( $args["boxNom"] ),
                        'post_content'  => wp_strip_all_tags( $args["boxPresentationPublique"]   ),
                        'post_status'   => 'publish',
                        'post_author'   => $pUserID,
                        'meta_input'    => array(
                            
                            'creePar'               => $pUserID, 

                            'centre'                => $args["centre"]  , 
                            'idUnique'              => wp_strip_all_tags( $args["boxNumeroUnique"] )    , 
                            'etat'                  => $args["boxEtat"]                                 , 
                            'rangee'                => wp_strip_all_tags( $args["boxRangee"] )          , 
                            'positionRangee'        => wp_strip_all_tags( $args["boxPositionRangee"] )           , 
                            'etage'                 => wp_strip_all_tags( $args["boxEtage"] )           , 
                            'm3'                    => wp_strip_all_tags( $args["boxm3"] )                    , 
                            'largeur'               => wp_strip_all_tags( $args["boxLargeur"] )         , 
                            'profondeur'            => wp_strip_all_tags( $args["boxProfondeur"] )      , 
                            'hauteur'               => wp_strip_all_tags( $args["boxHauteur"] )         , 
                            'porteLargeur'          => wp_strip_all_tags( $args["boxPorteLargeur"] )    , 
                            'porteHauteur'          => wp_strip_all_tags( $args["boxPorteHauteur"] )    , 
                            
                            'isLibre'               => $args["boxLibre"]                                , 
                            'isReservableEnAvance'  => $args["boxReservationAvance"]                    , 
                            
                            'dateOccupation'        => wp_strip_all_tags( $args["boxOccupationDate"] )  , 
                            'dateLiberation'        => wp_strip_all_tags( $args["boxLiberationDate"] )  , 
                            'ttc'                   => wp_strip_all_tags( $args["boxTTC"] )             , 
                            'tva'                   => wp_strip_all_tags( $args["boxTVA"] )             , 
                            'remarques'             => wp_strip_all_tags( $args["boxRemarquesInternes"] ) , 
                            'systemeFermeture'      => wp_strip_all_tags( $args["boxSystemeFermeture"] ) , 
                            'plan'                  => wp_strip_all_tags( $args["boxPlan"] ) , 
                           
                            'last_update_by'            => get_current_user_id(), 
                            'dateCreation'              => date('Y-m-d H:i:s'), 

                        )
                    );

        // -------------------------------------------------------------------------------------------
        // - Ajout du post
        // -------------------------------------------------------------------------------------------
        $retourInsert = wp_insert_post( $tabFiche );

        // --------------------------------------------------
        // TAXONOMY DIMENSION
        // --------------------------------------------------
        if (isset($args["boxTypeTaille"]) && $args["boxTypeTaille"] != "")
        {
            $unterm             = get_term_by('slug',  $args["boxTypeTaille"], 'dimension');
            wp_set_post_terms(  $retourInsert, [$unterm->term_id], 'dimension' );
        }
        // -------------------------------------------------------------------------------------------
        // NOTE :
        // ....
        // -------------------------------------------------------------------------------------------
        // ...
        // ...

         return $retourInsert;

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

        // -------------------------------------------------
        // Update name
        // -------------------------------------------------
        if ( isset($args["boxNom"]) && $args["boxNom"] != "" )
        {
            $post_update = array
                            (
                                'ID'         => $this->ID,
                                'post_title' => wp_strip_all_tags( $args["boxNom"] )
                            );

            wp_update_post( $post_update );
            $hasBeenUpdated = true;
        }
        // -------------------------------------------------
        // Update content
        // -------------------------------------------------
        if ( isset($args["boxPresentationPublique"]) && $args["boxPresentationPublique"] != "" )
        {
            $post_update = array
                            (
                                'ID'         => $this->ID,
                                'post_content' => wp_strip_all_tags( $args["boxPresentationPublique"] )
                            );

            wp_update_post( $post_update );
            $hasBeenUpdated = true;
        }
        // -------------------------------------------------
        // Update all metas
        // -------------------------------------------------
        $tmpMetas =  [ "idUnique" 
                        , "etat"
                        , "rangee"
                        , "positionRangee"
                        , "etage"
                        , "systemeFermeture"
                        , "largeur"
                        , "profondeur"
                        , "hauteur"
                        , "porteLargeur"
                        , "porteHauteur"
                        , "m3"
                        , "isLibre"
                        , "isReservableEnAvance"
                        , "ttc"
                        , "tva"
                        , "remarques"
                        , "plan"
                    ];
        foreach ($tmpMetas as $key => $uneMeta) 
        {
            if ( isset($args[$uneMeta]) && $args[$uneMeta] != "" )
            {
                update_post_meta( $this->ID, $uneMeta, $args[$uneMeta] ); 
                $hasBeenUpdated = true;
            }
        }

        // --------------------------------------------------
        // TAXONOMY DIMENSION
        // --------------------------------------------------
        if (isset($args["boxTypeTaille"]) && $args["boxTypeTaille"] != "")
        {
            $unterm             = get_term_by('slug',  $args["boxTypeTaille"], 'dimension');
            wp_set_post_terms(  $this->ID(), [$unterm->term_id], 'dimension' );
        }

        // pour tracer
        if ($hasBeenUpdated) 
        {
            update_post_meta( $this->ID, "last_update"   , date("Y-m-d h:i:s") );
            update_post_meta( $this->ID, "last_update_ny", $pUserID );

            // -------------------------------------------------
            // on réinitialise toutes les propriétés
            // -------------------------------------------------
            //$this.__construct($this->ID);
        }

        //
        return;
    } // end update



    // -------------------------------------------------------------------------------------------
    //
    // Le box est il occupé
    //
    // -------------------------------------------------------------------------------------------
    public function isOccupe()
    {
        $this->_isOccupe = true;
        if ($this->ID <= 0) return true;

        $this->_occupantID = get_post_meta($this->ID() , "occupantID" , true);
        if (!isset($this->_occupantID) || $this->_occupantID == "") $this->_occupantID = 0;
        //jsLogs($this->ID.'-'.$this->_occupantID);
        $now = new DateTime();

        $this->_isOccupe = 
            ($this->_occupantID > 0)
            &&//||
            (  $this->_dateOccupation != 0 && ($this->_dateLiberation == 0 || $now <=$this->_dateLiberation ) )
            ;
            //jsLogs($this->_isOccupe);
        return $this->_isOccupe;
       
    }

    public function getAllOccupants()
    {
        if ($this->ID <= 0) return true;

        $this->_allOccupantID = get_post_meta($this->ID() , "occupantID" );
        if (!isset($this->_allOccupantID) || $this->_allOccupantID == "") $this->_allOccupantID = "";

        return $this->_allOccupantID;
    }

    public function removeOneOccupant($idOccupant = "")
    {
        if ($idOccupant == "" ) return;
        delete_post_meta( $this->ID, "occupantID", $idOccupant );
    }
    public function removeAllOccupants()
    {
        delete_post_meta( $this->ID, "occupantID" );
    }


    // -------------------------------------------------------------------------------------------
    //
    // Récupérer toutes les factures du BOX(juste l'ID)
    //
    // -------------------------------------------------------------------------------------------
    public function getMyFactures()
    {
        global $wpdb;
        $sql = "SELECT id FROM ".$this->_tableFacture." WHERE boxID = ".$this->ID()." ORDER BY numFacture desc ";

        $tmpSQL = $wpdb->get_results( $wpdb->prepare($sql) );
        $this->_nbFactures = $wpdb->num_rows;
        $this->_tabFactures = [];
        foreach ($tmpSQL as $key => $uneFacture) 
        {
            $this->_tabFactures[] = $uneFacture->id;
        }

        return $wpdb->num_rows;
    }


    // -------------------------------------------------------------------------------------------
    //
    // Récupérer la DERNIERE réservation de ce box
    //
    // -------------------------------------------------------------------------------------------
    public function getLastReservationID()
    {
        $args['post_type']      = CPT_Reservation::fGetSlug();
        //$args['paged']          = $paged;
        $args['orderby']        = 'date';
        $args['posts_per_page'] = 1;
        $args['order']          = 'DESC';
        
        // ---------------------------------------------------------
        // Seulement les appartements de MES CENTRES
        // ---------------------------------------------------------
        $args['meta_query'] = array(
            array(
              'key' => 'boxID',
              'value' => $this->ID(),
              'compare' => '='
            ));

        # Do the request
        $queryPost = new WP_Query( $args );

        $post_ids = wp_list_pluck( $queryPost->posts, 'ID' );

        return $post_ids;
    }
    


    // ==========================================================================================
    // = 
    // = FONCTIONS STATIQUES DIVERSES
    // = 
    // ==========================================================================================
   
    // -------------------------------------------------------------------------------------------
    //
    // Nombre de boxs libres et bientot libres d'une certaine dimension
    //
    // -------------------------------------------------------------------------------------------
    public static function getNbLibresAndSoonOfDimension($pDimensionID = "")
    {
        $nbLibres = [ "libres" => 0 , "soon" => 0 ];
        if ($pDimensionID == "") return $nbLibres;


        $args = [];        
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'dimension',
                'terms' => $pDimensionID,
                'field' => 'term_id',
            )
        );

        
        $args['post_type']      = CPT_BOX::fGetSlug();
        $args['orderby']        = 'date';
        $args['posts_per_page'] = 1000;
        $args['order']          = 'DESC';
                                
        # Do the request
        $queryPost = new WP_Query( $args );

        if ( $queryPost->have_posts() )
        {
            while ($queryPost->have_posts()) : $queryPost->the_post();
                //$queryPost->the_post();
                $lObjet = new cBox(['post' => get_post()]);
                $lObjet->isOccupe();
                // jsLogs($lObjet);
                 
                // ---------------------------------------------------------
                // le box est libre
                // ---------------------------------------------------------
                if ($lObjet->getIsLibre())
                {
                    $nbLibres["libres"]++;
                }
                else
                {
                    // ------------------------------------------------
                    // sinon ok on cherche parmi ceux en statuts resiliation-effectuee (donc on a eu la photo)
                    // ------------------------------------------------
                    $tmpDateFin = "";
                    $lastResa   = $lObjet->getLastReservationID();
                    $tmpResa    = new cReservation(["ID" => $lastResa[0] ]);

                    // jsLogs($lObjet->ID());
                    // jsLogs($lObjet->getIsLibre());
                    // jsLogs($tmpResa->getEtatSlug());

                    // ------------------------------------------------
                    // si c'est pas en resiliation-effectuee et pas terminé on saute
                    // ------------------------------------------------
                    if ($tmpResa->getEtatSlug() != "resiliation-effectuee" && $tmpResa->getEtatSlug() != "termine" ) continue;
                    // ------------------------------------------------
                    // s'il est en cours de resiliation-effectuee on le prend en compte il sera bientot libre
                    // ------------------------------------------------
                    $nbLibres["soon"]++;
                }
            endwhile;
        }

        return $nbLibres;
    }






// -------------------------------------------------
// 
// ------------------------------------------------- 
} //end of class


?>