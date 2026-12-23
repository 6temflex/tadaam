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

class CPT_Centre extends PCN6tem9_CPT
{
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
	static function fGetSlug()				{	return "centre";						}
    static function fGetLibelle()			{	return "Centress";							}
    static function fGetDescriptionListing()           {   return "Description listing";                            }

    static function fGetPagination()		{	return " revendeurs";					}
    static function fGetATitle()			{	return "Revendeurs";			}
    static function fGetSimpleTitle()		{	return "Revendeurs";		}
    static function fGetReelTitle()			{	return "Revendeurs";			}
    static function fGetAnnonceBtnTitle()	{	return "Ajouter un revendeur";		}
    static function fGetTitleArchive()		{	return "Les revendeurs affiliés au réseau FRP2i";			}
    static function fGetSubtitleArchive()   {   return "";            }
    static function fGetAddTitle()			{	return "Proposer un revendeur";			}
    // url principales
    static function fGetURLAjout()			{	return get_home_url() . '/'."ajout-annonce-".CPT_Centre::fGetSlug();			}
    static function fGetURLAdd()			{	return CPT_Centre::fGetURLAjout();			}
    static function fGetURLSearch()			{	return get_home_url() . '/'.CPT_Centre::fGetSlug().'?pt='.CPT_Centre::fGetSlug();			}    
    // dans l'espace perso
    static function fGetMsgEdit()			{	return "Modifier un revendeur";			}
    static function fGetMsgAdd()			{	return "Ajouter un revendeur";			}
    static function fGetMsgSuppr()			{	return "Supprimer un revendeur";			}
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

      static function fGetWpufId()            {   return 345641;}

    static function fGetCouleurBootstrap()          {   return "frp2icolor";         }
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
		$slug = CPT_Centre::fGetSlug();//'sortie-velo';
        $this->wpuf_id = CPT_Centre::fGetWpufId();

		$tabArgCPT = array(
			'singular' => "Centre",
			'plural' => "Centres",
			'gender' => 'masculine',
			'menu_icon' => 'dashicons-palmtree',
			'useComments' => true,
            'supports' => array( 'title', 'editor', 'author', 'comments','thumbnail' ),
			'taxonomies' => array(
                
				  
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

        // // Add picto
        // $tabArg['slugtaxonomy'] = 'competence';
        // $tabArg['name'] = 'pictogramme';
        // $tabArg['label'] = __('Pictoramme', '6tem9pcn');
        // $tabArg['description'] = __('Url du pictogramme.', '6tem9pcn');
        // $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 

        // // Add picto
        // $tabArg['slugtaxonomy'] = 'competence';
        // $tabArg['name'] = 'pictogramme_blanc';
        // $tabArg['label'] = __('Pictoramme blanc', '6tem9pcn');
        // $tabArg['description'] = __('Url du pictogramme blanc.', '6tem9pcn');
        // $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg ); 
        // // Add picto
        // $tabArg['slugtaxonomy'] = 'competence';
        // $tabArg['name'] = 'image';
        // $tabArg['label'] = __('Image illustrée avant', '6tem9pcn');
        // $tabArg['description'] = __("Pour la page d'accueil.", '6tem9pcn');
        // $objExtraFields = new PCN6tem9_extraFieldsTaxonomy( $tabArg );
        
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

    //wp_die('eeee'.$_POST['droits']);
                if ( isset($_POST['droits']) && $_POST['droits'] == 'modify' )
                {
                    $ftp = ($_POST['droits_FTP']         == 'on') ? 'on' : 'off';
                    $doc = ($_POST['droits_DOCUMENTS']   == 'on') ? 'on' : 'off';
                    $com = ($_POST['droits_COMPARATEUR'] == 'on') ? 'on' : 'off';
                    $isc = ($_POST['droits_ISCONTACT'] == 'on') ? 'on' : 'off';

                    
                    update_post_meta( $postId, 'droits_FTP'         , $ftp );
                    update_post_meta( $postId, 'droits_DOCUMENTS'   , $doc );
                    update_post_meta( $postId, 'droits_COMPARATEUR' , $com );

                    update_post_meta( $postId, 'droits_DATE_ENTREE'         , $_POST['droits_DATE_ENTREE'] );
                    update_post_meta( $postId, 'droits_REGION'              , $_POST['droits_REGION'] );
                    update_post_meta( $postId, 'droits_RESPONSABLE_REGION'  , $_POST['droits_RESPONSABLE_REGION'] );
                    update_post_meta( $postId, 'droits_PARRAIN'             , $_POST['droits_PARRAIN'] );

                    update_post_meta( $postId, 'droits_ISCONTACT'             , $isc );

                }

                if ($_POST['messageSpecifque'])
                {
                    update_post_meta( $postId, 'messageSpecifque'  , $_POST['messageSpecifque'] );
                    update_user_meta( $post->post_author, 'messageSpecifque'  , $_POST['messageSpecifque'] );
                }
                else 
                {
                    update_post_meta( $postId, 'messageSpecifque'  , '' );
                    update_user_meta( $post->post_author, 'messageSpecifque'  , '' );
                }
                if ($_POST['ref'])
                {
                    update_post_meta( $postId, 'ref'  , $_POST['ref'] );
                }
                // else 
                // {
                //     update_post_meta( $postId, 'ref'  , '' );
                // }

             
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


            if ( isset($_POST['droits']) && $_POST['droits'] == 'modify' )
                {
                    $ftp = ($_POST['droits_FTP']         == 'on') ? 'on' : 'off';
                    $doc = ($_POST['droits_DOCUMENTS']   == 'on') ? 'on' : 'off';
                    $com = ($_POST['droits_COMPARATEUR'] == 'on') ? 'on' : 'off';
                    $isc = ($_POST['droits_ISCONTACT'] == 'on') ? 'on' : 'off';
                    
                    update_post_meta( $postId, 'droits_FTP'         , $ftp );
                    update_post_meta( $postId, 'droits_DOCUMENTS'   , $doc );
                    update_post_meta( $postId, 'droits_COMPARATEUR' , $com );

                    update_post_meta( $postId, 'droits_DATE_ENTREE'         , $_POST['droits_DATE_ENTREE'] );
                    update_post_meta( $postId, 'droits_REGION'              , $_POST['droits_REGION'] );
                    update_post_meta( $postId, 'droits_RESPONSABLE_REGION'  , $_POST['droits_RESPONSABLE_REGION'] );
                    update_post_meta( $postId, 'droits_PARRAIN'             , $_POST['droits_PARRAIN'] );

                    update_post_meta( $postId, 'droits_ISCONTACT'             , $isc );

                }

            if ($_POST['messageSpecifque'])
            {
                update_post_meta( $postId, 'messageSpecifque'  , $_POST['messageSpecifque'] );
                update_user_meta( $post->post_author, 'messageSpecifque'  , $_POST['messageSpecifque'] );
            }
            else 
            {
                update_post_meta( $postId, 'messageSpecifque'  , '' );
                update_user_meta( $post->post_author, 'messageSpecifque'  , '' );
            }
            if ($_POST['ref'])
            {
                update_post_meta( $postId, 'ref'  , $_POST['ref'] );
            }
            // else 
            // {
            //     update_post_meta( $postId, 'ref'  , '' );
            // }


            // if ( defined( 'DOING_AUTOSAVE' ) and DOING_AUTOSAVE ) 
            // {
            //     return;
            // }
            // else
            // {
            //     $post = get_post($postId);
            //     $codepostal =get_post_meta($postId,'codepostal',true);
            //     if ($codepostal != '')
            //     {
            //         wp_mail('dev@6tem9com','test slug','');
            //         wp_update_post( array(
            //              'ID' => $postId,
            //              'post_name' => $post->post_name.'-'.$codepostal // Rewrite based on Post Title
            //              ));
            //     }   
            // }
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

        // Ajout des infos d'une fiche pro
        //add_meta_box( 'boxHoraires', 'Informations du Professionnel - Horaires', array($this, 'fContentMetaboxHoraires'), $this->slug, 'normal', 'high', $post );
        //add_meta_box( 'boxPlusProfesionnel', 'Informations du Professionnel - Le + du Professionnel', array($this, 'fContentMetaboxProfessionnel'), $this->slug, 'normal', 'high', $post );
        //add_meta_box( 'boxGallery', 'Galerie de photos', array($this, 'fContentMetaboxGallery'), $this->slug, 'normal', 'high', $post );    
        //add_meta_box( 'boxFreeBloc', 'Informations du Professionnel - Bloc Libre', array($this, 'fContentMetaboxFreeBloc'), $this->slug, 'normal', 'high', $post);    
        //add_meta_box( 'boxInformationsFacturation', 'Informations de facturation', array($this, 'fContentMetaboxInformationsFacturation'), $this->slug, 'normal', 'high', $post); 

        //add_meta_box( 'boxAbonnement', 'Abonnement', array($this, 'fContentMetaboxAbonnement'), $this->slug, 'normal', 'high', $post);    

        add_meta_box( 'boxDroits', 'Réservé Administration FRP2i', array($this, 'fContentMetaboxDroits'), $this->slug, 'side', 'high', $post);    
        add_meta_box( 'boxMessageSpecifique', 'Message au membre', array($this, 'fContentMetaboxMessageSpecifique'), $this->slug, 'normal', 'high', $post);    

        //$tabStatut = wp_get_post_terms( $post->ID, 'statut');

        //$slugStatut = $tabStatut[0]->slug;

       // if ($slugStatut == "attente-ouverture-compte")
       // {
       //     add_meta_box( 'boxOuvertureInitialeCompte', 'Ouverture initiale du compte', array($this, 'fContentMetaboxOuvertureInitialeCompte'), $this->slug, 'normal', 'high', $post);  
       // }
        //add_meta_box( 'boxForcerManuellementAbonnement', 'Forcer manuellement l\'abonnement', array($this, 'fContentMetaboxForcerManuellementAbonnement'), $this->slug, 'normal', 'high', $post); 

        //add_meta_box( 'boxFactures', 'Historique des abonnements / Factures', array($this, 'fContentMetaboxFactures'), $this->slug, 'normal', 'high', $post); 
    }


    /*********************************************************************************
    * Metabox for the meta information "Gallery"
    *
    * @since    1.0.0
    ********************************************************************************/
    public function fContentMetaboxDroits()
    {
        global $post;

        $droits = array();

        $custom = get_post_custom($post->ID);
        $droits['FTP']                  = isset($custom["droits_FTP"][0])               ? $custom["droits_FTP"][0]                  : 0;
        $droits['DOCUMENTS']            = isset($custom["droits_DOCUMENTS"][0])         ? $custom["droits_DOCUMENTS"][0]            : 0;
        $droits['COMPARATEUR']          = isset($custom["droits_COMPARATEUR"][0])       ? $custom["droits_COMPARATEUR"][0]          : 0;
        $droits['DATE_ENTREE']          = isset($custom["droits_DATE_ENTREE"][0])       ? $custom["droits_DATE_ENTREE"][0]          : '';
        $droits['REGION']               = isset($custom["droits_REGION"][0])            ? $custom["droits_REGION"][0]               : '';
        $droits['RESPONSABLE_REGION']   = isset($custom["droits_RESPONSABLE_REGION"][0]) ? $custom["droits_RESPONSABLE_REGION"][0]  : '';
        $droits['PARRAIN']              = isset($custom["droits_PARRAIN"][0])           ? $custom["droits_PARRAIN"][0]              : '';
        $droits['ISCONTACT']            = isset($custom["droits_ISCONTACT"][0])           ? $custom["droits_ISCONTACT"][0]              : '';

       //print_r($droits);

        

?>
        <input type="hidden" name="droits" value="modify">
        <table class="form-table wpuf-cf-table">
            <tbody>
                <tr>
                    <th><strong>Accès aux documents</strong></th>
                    <td>
                        <input type="checkbox" name="droits_DOCUMENTS" id="droits_DOCUMENTS" value="on" <?php checked( "on", $droits["DOCUMENTS"], true );  ?>    >                 
                    </td>
                </tr>
                <tr>
                    <th><strong>Accès autorisé FTP</strong></th>
                    <td>
                        <input type="checkbox" name="droits_FTP" id="droits_FTP" <?php checked( "on", $droits['FTP'], true );  ?> value="on">                 
                    </td>
                </tr>
                <tr>
                    <th><strong>Accès au comparateur</strong></th>
                    <td>
                        <input type="checkbox" name="droits_COMPARATEUR" id="droits_COMPARATEUR" value="on" <?php checked( "on", $droits["COMPARATEUR"], true );  ?>    >                 
                    </td>
                </tr>
                <tr>
                    <th><strong>Date d'entrée</strong></th>
                    <td>
                        <input type="date" name="droits_DATE_ENTREE" id="droits_DATE_ENTREE" value="<?php echo $droits['DATE_ENTREE']; ?>"   >                 
                    </td>
                </tr>
                 <tr>
                    <th><strong>Attaché à une région</strong></th>
                    <td>
                        <input type="input" name="droits_REGION" id="droits_REGION" value="<?php echo $droits['REGION']; ?>"   >                 
                    </td>
                </tr>
                <tr>
                    <th><strong>Responsable région</strong></th>
                    <td>
                        <input type="input" name="droits_RESPONSABLE_REGION" id="droits_RESPONSABLE_REGION" value="<?php echo $droits['RESPONSABLE_REGION']; ?>"   >                 
                    </td>
                </tr>
                <tr>
                    <th><strong>Parrain</strong></th>
                    <td>
                        <input type="input" name="droits_PARRAIN" id="droits_PARRAIN" value="<?php echo $droits['PARRAIN']; ?>"    >                 
                    </td>
                </tr>
                <tr>
                    <th><strong>Ref interne</strong></th>
                    <td>
                        <input type="input" name="ref" id="ref" value="<?php echo $custom['ref'][0]; ?>"    >                 
                    </td>
                </tr>
                <tr>
                    <th><strong>Est un contact de la FRP2i</strong></th>
                    <td>
                        <input type="checkbox" name="droits_ISCONTACT" id="droits_ISCONTACT" <?php checked( "on", $droits['ISCONTACT'], true );  ?> value="on">                 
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
                    'orderby'       => 'term_id',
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
            $tabTermMeta    = get_option( 'taxonomy_'.$item->term_id );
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
       // now
        //echo '<br>'. $now_day;
        //echo '<br>'. $tab_days[$now_day-1];
        //echo '<br>'. $tab_period[0];
        //echo '<br>'. $tab_days[$now_day-1].'_'.$tab_period[0].'_start';
        //echo '<br>'. $matin_start;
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
                if ($custom[$tab_days[$now_day-1].'_'.$tab_period[0].'_open'][0] == 'on')
                {
                    $msg_horaires .= '<span class="green-text">Ouvert jusqu\'à '.$matin_end.'.</span>';
                }
                // sinon c'est fermé ce matin de toute façon
                else
                {
                    $msg_horaires .= '<span class="pink-text">Fermé.';
                    if ($custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_open'][0] == 'on')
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
                        if ($custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_open'][0] == 'on')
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
                        if ($custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_open'][0] == 'on')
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
                    if ($custom[$tab_days[$now_day-1].'_'.$tab_period[1].'_open'][0] == 'on')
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
                if ($custom[$tab_days[$i].'_'.$tab_period[$j].'_open'][0] != 'on')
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







// END OF CLASS	
}



// + ================================================================
// + 
// + la classe PRESTATAIRE
// + qui gère l'utilisateion des données
// + 
// + ================================================================
class cCentre
{
    private $ID;
    private $post;
    public $custom;

    public $_nom;
    public $_centrePostID;    
    
    public $_logo;

    // pour du "tracage"
    private $last_update;
    private $last_update_by;

    // -------------------------------------------------------------------------------------------
    // les object liés
    // -------------------------------------------------------------------------------------------


    // -------------------------------------------------------------------------------------------
    // Valeurs calculées
    // -------------------------------------------------------------------------------------------

    public $_allBoxID;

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
        // -------------------------------------------------
        // .. toutes les propriétés à construire
        // -------------------------------------------------
        $this->_nom                          = isset( $this->post->post_title ) ? $this->post->post_title : '';
        $this->_logo                         = get_the_post_thumbnail( $this->ID, 'thumbnail' );
        $this->_centrePostID    = $this->ID;
        
        $this->_allBoxID = "";

        //$this->isOccupe();

    } // en construc


    // -------------------------------------------------------------------------------------------
    //
    // GET SOME PROPERTYS
    //
    // -------------------------------------------------------------------------------------------
    public function ID() {return $this->ID;}
    public function getName() {return $this->_nom;}
    public function getNom() {return $this->_nom;}
    






    public function getAllBox()
    {
        if ($this->ID <= 0) return true;

        $this->_allBoxID = get_post_meta($this->ID() , "boxID" );
        if (!isset($this->_allBoxID) || $this->_allBoxID == "") $this->_allBoxID = "";

        return $this->_allBoxID;
    }





}


?>