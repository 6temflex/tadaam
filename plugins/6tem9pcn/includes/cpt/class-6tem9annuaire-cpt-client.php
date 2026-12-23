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

class CPT_Client extends PCN6tem9_CPT
{
    // ================================
    // = 
    // = CONSTANTES
    // =
    // ================================

    // ================================
    // = 
    // = PROPRIETES
    // =
    // ================================
    protected $wpuf_id;
    // ================================
    // = 
    // = LIBELLES DIVERS
    // =
    // ================================ 
    static function fGetSlug()              {   return "client-centre";                     }
    static function fGetLibelle()           {   return "Clients";                           }
    static function fGetDescriptionListing()           {   return "Description listing";                            }

    static function fGetPagination()        {   return " clients";                  }
    static function fGetATitle()            {   return "clients";           }
    static function fGetSimpleTitle()       {   return "clients";       }
    static function fGetReelTitle()         {   return "Les clients du centre";         }
    static function fGetAnnonceBtnTitle()   {   return "Ajouter un client";     }
    static function fGetTitleArchive()      {   return "Les clients  ";         }
    static function fGetSubtitleArchive()   {   return "";            }
    static function fGetAddTitle()          {   return "Proposer un client";            }
    // url principales
    static function fGetURLAjout()          {   return get_home_url() . '/'."ajout-annonce-".CPT_Client::fGetSlug();            }
    static function fGetURLAdd()            {   return CPT_Client::fGetURLAjout();          }
    static function fGetURLSearch()         {   return get_home_url() . '/'.CPT_Client::fGetSlug().'?pt='.CPT_Client::fGetSlug();           }    
    static function fGetArchive()           {   return get_home_url() . '/'.CPT_Client::fGetSlug(). '/';         }    
    // dans l'espace perso
    static function fGetMsgEdit()           {   return "Modifier un client";            }
    static function fGetMsgAdd()            {   return "Ajouter un client";         }
    static function fGetMsgSuppr()          {   return "Supprimer un client";           }
    static function fGetMsgSupprConfirm()   {   return "Etes-vous certain(e) de vouloir supprimer ?";       }
    // images
    static function fGetPictoDefault()      {   return get_template_directory_uri() .'/img/pictos/balade.png';        }
    static function fGetMarker()            {   return get_template_directory_uri()      .'/img/marker/markerFRP2i.png';        }
    static function fGetMarkerRoll()        {   return get_template_directory_uri()      .'/img/marker/markerFRP2iRoll.png';    }
    static function fGetMarkerChemin()      {   return get_template_directory()          .'/img/marker/markerFRP2i.png';        }
    static function fGetMarkerRollChemin()  {   return get_template_directory()          .'/img/marker/markerFRP2iRoll.png';    }    
    static function fGetNoImage()           {   return get_template_directory_uri()      .'/img/noImage.png';               }
    static function fGetIcon()              {   return get_template_directory_uri()      .'/img/pictos/balade.png';      }
    static function fGetPictoRond()         {   return get_template_directory_uri() .'/img/pictos/balades-rond.png';        }

      static function fGetWpufId()            {   return 392691;}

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
        $slug = CPT_Client::fGetSlug();//'sortie-velo';
        $this->wpuf_id = CPT_Client::fGetWpufId();

        $tabArgCPT = array(
            'singular' => "Client",
            'plural' => "Clients",
            'gender' => 'masculine',
            'menu_icon' => 'dashicons-palmtree',
            'useComments' => true,
            'supports' => array( 'title', 'editor', 'author', 'comments','thumbnail' ),
            'taxonomies' => array(
                array(
                    'slug' => 'statut-client',
                    'singular' => 'Statut',
                    'plural' => 'Statuts',
                ),
                array(
                    'slug' => 'type-client',
                    'singular' => 'Type Client',
                    'plural' => 'Types Client',
                ),
                  
            ),
        );

        parent::__construct( $slug, $tabArgCPT );

       // add_action( 'post_updated', array($this, 'save_test') );

        add_action( 'wpuf_edit_post_after_update', array($this, 'fSavePostWpuf') );
        add_action( 'wpuf_add_post_after_insert', array($this, 'fSavePostWpuf') );

        
                add_action( 'hookWpufListCentres', array($this, 'fHookWpufListCentres'), 10, 3 );


        
    }

    /**
    * Action supplémentaire sur la sauvegarde d'un post via Wpuf  
    * 
    * @since    1.0.0
    * @param    int     $postId     ID du post courant
    */
    function fSavePostWpuf( $postId )
    {
        // SI ON A LE centreOfUser dans le form on enregistre
        if (isset($_POST['centreOfUser']) && $_POST['centreOfUser'] != ''  )
        {
            update_post_meta( $postId, 'centreOfUser', $_POST['centreOfUser'] );
        }
        // sinon on prend le 1er centre du diet en cours
        else
        {
            $leCentre = get_user_meta(get_current_user_id() , 'centreOfUser' ) ;
            if ($leCentre == '') $leCentre = 0;

            $post = get_post( $postId );
            if ( $post->post_type == $this->slug ) 
            {
                update_post_meta( $postId, 'centreOfUser', $leCentre[0] );
            }
        }
    }    


    /**
     * Add taxonomies
     *
     * @since    1.0.0
     */
    public function addTaxonomies()
    {
        parent::addTaxonomies();

        // // Add picto
        // $tabArg['slugtaxonomy'] = 'competence';
        // $tabArg['name'] = 'pictogramme';
        // $tabArg['label'] = __('Pictoramme', '6tem9pcn');
        // $tabArg['description'] = __('Url du pictogramme.', '6tem9pcn');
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
                update_post_meta( $postId, '_wpuf_form_id', $this->wpuf_id );            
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


                if ( isset($_POST['client_UserID']) )
                {
                    update_post_meta( $postId, 'userID', $_POST['client_UserID'] );
                    update_user_meta( $_POST['client_UserID'] , "clientID" , $postId);
                }
         
            }
        }
    }

    /**
    * Sur l'insertion d'un post
    *
    * @since    1.0.0
    * @param    int $postId     Identifiant du post courant
    * @param    object $post    Post courant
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
                update_post_meta( $postId, '_wpuf_form_id', $this->wpuf_id  );      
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

        // Ajout des infos d'une fiche pro
        add_meta_box( 'boxUserID', 'User du Client', array($this, 'fContentMetaboxUserID'), $this->slug, 'normal', 'high', $post );

    }


    /*********************************************************************************
    * Metabox for the meta information "Gallery"
    *
    * @since    1.0.0
    ********************************************************************************/
    public function fContentMetaboxUserID()
    {
        global $post;

        $droits = array();

        $custom = get_post_custom($post->ID);
        $droits['userID']                  = isset($custom["userID"][0])               ? $custom["userID"][0]                  : 0;
    ?>
        <input type="hidden" name="droits" value="modify">
        <table class="form-table wpuf-cf-table">
            <tbody>
                <tr>
                    <th><strong>ID USER</strong></th>
                    <td>
                        <input  type="text" 
                                name="client_UserID" 
                                id="client_UserID" 
                                value="<?php echo $droits["userID"];  ?>"    
                                >                 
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
        

    }

// END OF CLASS 
}








// FACTURE



// + ================================================================
// + 
// + la classe Residence
// + qui gère l'utilisateion des données
// + 
// + ================================================================


?>