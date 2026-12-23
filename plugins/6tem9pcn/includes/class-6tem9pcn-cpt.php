<?php

/**
 * The class for custom post types creation.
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

class PCN6tem9_CPT
{
	/**
	 * The slug of the custom post type
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $slug    The slug used to identify and create the custom post type.
	 */
	public $slug;

    /**
     * The plural form for the label
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $labelPlural    The labelPlural containing a plural nomination.
     */
    public $labelPlural;

	/**
	 * The array of parameters for the custom post type
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      array    $args    The array containing all parameters defining the custom post type
	 */
	public $args;

	/**
	 * Initialize main parameters of a custom post type
	 *
	 * @since    1.0.0
     * @param      string    $slug    The slug of custom post type.
     * @param      array    $tabArg    Params for creation.
	 */
	public function __construct( $slug, $tabArg )
	{ 
        $this->loader = new PCN6tem9_Loader();

        $tabDefautArg = array(
            'gender' => 'masculine',
            'private' => false,
            'useSingle' => true,
            'useComments' => false,
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true, 
            'query_var' => true,            
            'map_meta_cap' => true,
            'hierarchical' => false,
            'menu_position' => 120,
            'show_in_nav_menus' => true,
            'menu_icon' => null,
            'supports' => array( 'title', 'editor', 'thumbnail', 'author', 'comments' ),
            'rewrite' => array( 'slug' => $slug )
        );

        // Fusionne le tableau des variables passe en argument avec le tableau des variables par defaut
        $tabArgFinal = array_replace( $tabDefautArg, $tabArg );

        // Attribut
        $this->slug = $slug;
        $this->labelPlural = $tabArgFinal['plural'];
		$this->args = $tabArgFinal;
	}

    /**
     * Create a custom post type
     *
     * @since    1.0.0
     */
    public function create()
    {
        $textAddNew = '';
        if ( $this->args['gender'] == 'masculine' )
            $textAddNew = _x('Add a', 'masculine', '6tem9pcn');
        else if ( $this->args['gender'] == 'feminine' )
            $textAddNew = _x('Add a', 'feminine', '6tem9pcn');

        $tabArgLabels = array(
            'name' => $this->args['plural'],
            'singular_name' => $this->args['singular'],
            'add_new' => $textAddNew . ' ' . lcfirst($this->args['singular']),
            'add_new_item' =>  $textAddNew . ' ' . lcfirst($this->args['singular']),
            'edit_item' =>  __('Edit', '6tem9pcn') . ' ' . lcfirst($this->args['singular']),
            'new_item' => __('New', '6tem9pcn'),
            'view_item' => __('View', '6tem9pcn'),
            'search_items' => __('Search', '6tem9pcn'),
            'not_found' =>  __('No items found', '6tem9pcn'),
            'not_found_in_trash' => __('No items found in trash', '6tem9pcn'), 
            'parent_item_colon' => ''
        );

        $tabArgRegister = array(
            'labels' => $tabArgLabels,
            'public' => $this->args['public'],
            'publicly_queryable' => $this->args['publicly_queryable'],
            'show_ui' => $this->args['show_ui'], 
            'query_var' => $this->args['query_var'],
            'rewrite' => $this->args['rewrite'],
            'capabilities' => array(
                'edit_post'         => 'edit_own_' . $this->slug, 
                'edit_posts'         => 'edit_' . $this->slug, 
                'edit_others_posts'  => 'edit_others_' . $this->slug, 
                'edit_private_posts' => 'edit_' . $this->slug, 
                'edit_published_posts' => 'publish_' . $this->slug,
                'read_post'         => 'read_posts',
                'read_private_posts' => 'read_posts', 
                'delete_posts'        => 'delete_' . $this->slug, 
                'delete_others_posts' => 'delete_others_' . $this->slug, 
                'delete_private_posts' => 'delete_' . $this->slug,
                'delete_published_posts' => 'publish_' . $this->slug,
                'publish_posts'      => 'publish_' . $this->slug,    
                'create_posts'      => 'edit_' . $this->slug,    
            ),
            'map_meta_cap' => $this->args['map_meta_cap'],
            'hierarchical' => $this->args['hierarchical'],
            'menu_position' => $this->args['menu_position'],
            'show_in_nav_menus' => $this->args['show_in_nav_menus'],
            'menu_icon' => $this->args['menu_icon'],
            'supports' => $this->args['supports'],
            'has_archive' =>  $this->slug
        );

        register_post_type( $this->slug, $tabArgRegister );
        fInitFilterCapabilitiesSlugCpt( $this->slug );

        if ( ! get_option('capablities_'.$this->slug) )
        {
            # New custom cap
            $tabAllCustomCap = array(
                'edit_' . $this->slug,
                'edit_others_' . $this->slug,
                'delete_' . $this->slug,
                'delete_others_' . $this->slug, 
                'publish_' . $this->slug,
                'manage_options_' . $this->slug,
                'manage_categories_' . $this->slug,
                'delete_categories_' . $this->slug,
                'manage_keywords' . $this->slug,
                'manage_keywords',
                'manage_categories_' . $this->slug,
                'delete_categories_' . $this->slug,
                'edit_' . $this->slug
            );

            fAjouterMultiCap('administrator', $tabAllCustomCap); // administrator      
            fAjouterMultiCap('editor', $tabAllCustomCap); // administrator      
            update_option( 'capablities_'.$this->slug, 1 );      
        }
    }

    /**
     * Create the custom post type taxonomy
     *
     * @since    1.0.0
     */
    public function addTaxonomies()
    {
        if ( ! isset($this->args['taxonomies']) || ! is_array($this->args['taxonomies']) || empty($this->args['taxonomies']) ) 
            return;

        foreach ( $this->args['taxonomies'] as $key => $taxonomy ) 
        {
            $tabArgDefaut = array(
                'sort'              => true, 
                'hierarchical'      => true, 
                'label'             => 'no_present',
                'labels'            => array(),
                'show_admin_column' => true,
                'show_ui' => true,
                'public' => true,
                'show_in_nav_menus' => true, 
                'query_var'         => true,
                'query_var'         => true, 
                'rewrite'           => array( 
                    'slug'          => 'no_present',
                    'with_front'    => false, 
                    'hierarchical'  => false 
                    ) 
                );

            $tabArgFinal = array_replace( $tabArgDefaut, $taxonomy );

            $capabilities = array (
                'manage_terms'     => 'manage_categories_' . $this->slug,
                'edit_terms'       => 'manage_categories_' . $this->slug,
                'delete_terms'     => 'delete_categories_' . $this->slug,
                'assign_terms'     => 'edit_' . $this->slug
            );

            register_taxonomy( 
                $tabArgFinal['slug'], 
                $this->slug, 
                array( 
                    'sort'              => $tabArgFinal['sort'], 
                    'hierarchical'      => $tabArgFinal['hierarchical'], 
                    'label'             => $tabArgFinal['singular'],
                    'label'             => $tabArgFinal['singular'],
                    'show_ui'           => $tabArgFinal['show_ui'], 
                    'show_admin_column' => $tabArgFinal['show_admin_column'], 
                    'show_in_nav_menus' => $tabArgFinal['show_in_nav_menus'], 
                    'query_var'         => $tabArgFinal['query_var'], 
                    'rewrite'           => array( 'slug' => $tabArgFinal['slug'] ), 
                    'capabilities'      => $capabilities 
                    ) 
            ); 

            if ( ! get_option('capablities_'.$this->slug.'_'.$tabArgFinal['slug']) )
            {
                # New custom cap
                $tabAllCustomCap = array(
                    'edit_' . $this->slug,
                    'edit_others_' . $this->slug,
                    'delete_' . $this->slug,
                    'delete_others_' . $this->slug, 
                    'publish_' . $this->slug,
                    'manage_options_' . $this->slug,
                    'manage_categories_' . $this->slug,
                    'delete_categories_' . $this->slug,
                    'manage_keywords' . $this->slug,
                    'manage_keywords'
                );

                fAjouterMultiCap('administrator', $tabAllCustomCap); // administrator      
                update_option( 'capablities_'.$this->slug.'_'.$tabArgFinal['slug'], 1 );      
            }

        }

    }

    /**
     * Create a shared taxonomy
     *
     * @since    1.0.0
     */
    public static function addSharedTaxonomy( $tabArgs )
    {
        $tabArgDefaut = array(
                'hierarchical' => true, 
                'label' => 'no_present',
                'labels' => array(), 
                'show_admin_column' => true, 
                'query_var' => true, 
                'rewrite' => array( 'slug' => 'no_present' ), 
                );

        $tabArgFinal = array_replace( $tabArgDefaut, $tabArgs );

        foreach ( $tabArgs['object_type'] as $key => $slugPostType ) 
        {
            $capabilities = array (
                 'manage_terms' => 'manage_categories_' . $slugPostType,
                 'edit_terms' => 'manage_categories_' . $slugPostType,
                 'delete_terms' => 'delete_categories_' . $slugPostType,
                 'assign_terms' => 'edit_' . $slugPostType 
            );

        }

        register_taxonomy( 
            $tabArgFinal['slug'], 
            $tabArgFinal['object_type'], 
            array( 
                'hierarchical' => $tabArgFinal['hierarchical'], 
                'label' => $tabArgFinal['singular'],
                'labels' => $tabArgFinal['labels'], 
                'show_admin_column' => $tabArgFinal['show_admin_column'], 
                'query_var' => $tabArgFinal['query_var'], 
                'rewrite' => array( 'slug' => $tabArgFinal['slug'] ), 
                'capabilities' => $capabilities 
                ) 
        ); 


        foreach ( $tabArgs['object_type'] as $key => $slugPostType ) 
        {            
            if ( ! get_option('capablities_'.$slugPostType.'_'.$tabArgFinal['slug']) )
            {               
                # New custom cap
                $tabAllCustomCap = array(
                    'edit_' . $slugPostType,
                    'edit_others_' . $slugPostType,
                    'delete_' . $slugPostType,
                    'delete_others_' . $slugPostType, 
                    'publish_' . $slugPostType,
                    'manage_options_' . $slugPostType,
                    'manage_categories_' . $slugPostType,
                    'delete_categories_' . $slugPostType,
                    'manage_keywords' . $slugPostType,
                    'manage_keywords'
                );

                fAjouterMultiCap('administrator', $tabAllCustomCap); // administrator      
                update_option( 'capablities_'.$slugPostType.'_'.$tabArgFinal['slug'], 1 );     
            } 
        }


    }

    /**
     * Appel des filtres externes
     *
     * @since    1.0.0
     */
    public function fRunExternalFilter()
    {
        global $post;

        // Filtre externe : 6tem9Share
        $tabCpt = array( $this->slug, $this->args['useSingle'], !$this->args['private'] );
        add_filter( 'filterAjoutSharingBar', function( $tabSharingBar ) use ( $tabCpt ) {
            return fFilterAjoutSharingBar( $tabSharingBar, $tabCpt );
        } );
    }


    /**
    * Content admin header source
    *
    * @since    1.0.0
    */
    public function fAdminHeader()
    {
?>
        <style>
            .wptab { display: none; }
            .wptab.active { display: block; }

            .wptab > h3 { margin: 30px 0 0 0;}
            
            input[type=text].largeField,
            input[type=url].largeField {
            line-height: 30px;
            height: auto;
            outline: 0;
            margin: 0 0 3px;
            background-color: #fff;
            }

            select.largeField {
            line-height: 30px;
            height: 40px;
            outline: 0;
            margin: 0 0 3px;
            background-color: #fff;
            }

            input[type=radio].largeField {
            width: 25px;
            height: 25px;
            line-height: 25px;
            }

            input[type=radio].largeField:checked:before {
            width: 9px;
            height: 9px;
            margin: 7px;
            }
            .hidden( display: none; )
            #titleUseDetailedPage { margin: 0; }
            #description #update-nag, #description .update-nag { margin-top: 0; }
            .nav-tab-wrapper { margin: 0.5em 0 0.2em; }
            .nav-tab-wrapper .nav-tab:not(.nav-tab-active) { border-bottom: 1px #ccc !important; }
            .tabwrapper .update-nag { margin-top: 0; }
            .form-table th { padding: 12px 10px 10px 0; }
            .form-table td { padding: 12px 0; }

            #titleLinkedContents { display: inline; }

            #containerPrivateCheckbox { line-height: 30px; margin: 0; }

            input.fullWidth { width: 100%; }
            select.fullWidth { width: 100%; }

            .subtab { list-style: none; margin-top: 0; }
            .subtab li { display: inline-block; }
            .subtab a { text-decoration: none; line-height: 2; padding: .2em; }
            .subtab .active { color: #000; font-weight: 600; border: none; }

        </style>
<?php
    }

    # ----------------------------------------------------------------------------------
    # Admin list

    /**
    * Actions and filters on List page
    *
    * @since    1.0.0
    */
    public function fLoadListCPT()
    {
        # Header Columns for the list of post types            
        add_action( 'admin_head', array($this, 'fHeaderAdminColumnCPT') ); 
        add_action( 'pre_get_posts', array($this, 'fFilterPreGetAdminColumnCPT'), 1 );

    }

    /**
    * Actions and filters on edit post page
    *
    * @since    1.0.0
    */
    public function fLoadPostCPT()
    {

    }

    /**
    * Insert on header list 
    *
    * @since    1.0.0
    */
    function fHeaderAdminColumnCPT()
    {
    ?>
        <style type="text/css" media="screen">

            .widefat th.column-orderPostType,
            .column-orderPostType{width: 3em;text-align:center;}
            td.column-orderPostType{ color:#ccc; }

            .red{ color: #ff4444; }
            .green{ color: #00C851; }
            
            @media screen and (max-width: 782px) { 
                .post-type-event .wp-list-table .column-title, .post-type-slide .wp-list-table .column-title { display: table-cell !important; }
            }
        </style>
    <?php
    }

    /**
    * Filter columns of admin post type list
    *
    * @since    1.0.0
    */
    public function fFilterPreGetAdminColumnCPT( $query )
    {
		/**
		* We only want our code to run in the main WP query
		* AND if an orderby query variable is designated.
		*/
		if ( $query->is_main_query() && ( $orderby = $query->get( 'orderby' ) ) ) 
		{
			switch( $orderby ) 
			{
				// If we're ordering by 'report'
				case 'reportCount':
					// set our query's meta_key, which is used for custom fields
					$query->set( 'meta_key', 'reportCount' );
					$query->set( 'orderby', 'meta_value' );
					$query->set( 'order', 'desc' );
					break;
			}
		}
    }

    // /**
    // * Admin list customization declaration
    // *
    // * @since    1.0.0
    // */
    // public function fAdminColumnCPT()
    // {
    //     // $this->loader->add_action( 'manage_edit-' . $this->slug . '_columns', $objCPT, 'fDefineColumnCPT' );
    //     add_filter( 'manage_edit-' . $this->slug . '_columns', array($this, 'fDefineColumnCPT') );
    // }

    /**
    * Admin list customization fill
    *
    * @since    1.0.0
    * @param    array    $tabColumn    Columns admin of post type.
    */
    public function fDefineColumnCPT( $tabColumn ) 
    {
        $tabColumnInitial = $tabColumn;
        $tabColumn = array();

        $tabColumn['cb'] = '<input type="checkbox" />';
        $tabColumn['title'] = $tabColumnInitial['title'];
       
        // if ( isset($this->args['taxonomies']) && is_array($this->args['taxonomies']) ) 
        //     foreach ( $this->args['taxonomies'] as $key => $taxonomy ) 
        //     {
        //         if ( !isset($taxonomy['show_admin_column']) ) 
        //             $tabColumn['taxonomy-'.$taxonomy['slug']] = $tabColumnInitial['taxonomy-'.$taxonomy['slug']];
        //         else if ( isset($taxonomy['show_admin_column']) && $taxonomy['show_admin_column'] ) 
        //             $tabColumn['taxonomy-'.$taxonomy['slug']] = $tabColumnInitial['taxonomy-'.$taxonomy['slug']];
        //         else if ( isset($taxonomy['show_admin_column']) && !$taxonomy['show_admin_column'] ) 
        //             unset( $tabColumnInitial['taxonomy-'.$taxonomy['slug']] );
        //     }

        $tabColumn['comments'] = $tabColumnInitial['comments'];
        $tabColumn['date'] = $tabColumnInitial['date'];
        $tabColumn['author'] = $tabColumnInitial['author'];

        $tabColumnInitial = array_merge( $tabColumn, $tabColumnInitial );

        if ( !current_user_can('manage_box_seo') )
        {   
            unset( $tabColumnInitial['wpseo-score'] );
            unset( $tabColumnInitial['wpseo-score-readability'] );
            unset( $tabColumnInitial['wpseo-title'] );
            unset( $tabColumnInitial['wpseo-metadesc'] );
        }

        return $tabColumnInitial;
    }

    /**
    * Admin list customization special fields
    *
    * @since    1.0.0
    * @param    string  $column     Columns post type.
    * @param    int     $post_id    ID of the curent post.
    */
    public function fFillColumnCPT( $column, $postId ) 
    {
        switch ( $column ) 
        {
            default :
                echo '';
        }
    }

    # ==============================================================================================================
    # CLEAN METABOXES

    /**
    * Ajout de la selection d'auteur dans la metabox "Publier"
    * 
    * @since    1.0.0
    */    
    public function fFilterMetaboxesPostType()
    {
        $screen = get_current_screen();

        remove_meta_box( 'postlock', $screen->post_type, 'advanced' );
        remove_meta_box( 'slugdiv', $screen->post_type, 'advanced' );
        remove_meta_box( 'authordiv', $screen->post_type, 'normal' );
        //remove_meta_box( 'commentstatusdiv', $screen->post_type, 'normal' );
        remove_meta_box( 'google_analytics_dashboard', $screen->post_type, 'normal' );

        // Ajout de la liste des auteurs dans la metabox de publication
        if ( current_user_can('edit_others_posts') )
            add_action( 'post_submitbox_misc_actions', array($this, 'fAddBoxAuthorGeneratedCPT'), 10, 1 );
    }

    /**
    * Ajout de la selection d'auteur dans la metabox "Publier"
    * 
    * @since    1.0.0
    */
    public function fAddBoxAuthorGeneratedCPT() 
    {
        global $user_ID;
        global $post_ID;
        global $post;

        # Liste des roles WordPress
        $wpRoles = new WP_Roles();
        $tabRoles = $wpRoles->get_names();
        
        // Seul les administrateurs peuvent sélectionner des administrateurs
        // if ( !in_array( 'administrator', $curentUser->roles ) )
        //     unset($tabRoles['administrator']);

        // $tabRoles = array_map( 'translate_user_role', $tabRoles );

        // $tabUser = array();
        // foreach ( $tabRoles as $slugRole => $nameRole ) 
        // {
        //     $tabUser[$slugRole]['nameRole'] = $nameRole;
        //     $tabUser[$slugRole]['users'] = get_users('role=' . $slugRole );
        // }

        echo '<div class="misc-pub-section">';
            echo '<label for="post_author_override">' . __('Author') . '</label><p style="witdh:100%">';
            echo '<select name="post_author_override" id="post_author_override" class="">';

            if ( $post->post_author )
            {
                $author = get_userdata( $post->post_author );
                echo ' <option value="' . $post->post_author . '">' . $author->first_name . ' ' . $author->last_name . '</option>';

            }
            echo '</select>';
        echo '</div></p><!-- .misc-pub-section -->';

    }

    /**
    * Ajout de l'option 'Ne pas modifier la date de mise à jour' pour les adminsitrateurs
    * 
    * @since    1.0.0
    */
    public function fAddOptionNoUpdatePostModified() 
    {
        $screen = get_current_screen();
        global $post;
        if ( $this->slug == $post->post_type )
        {
            $curentUser = wp_get_current_user();

            echo '<div class="misc-pub-section">';
            echo '<input id="hiddenPublishing" name="hiddenPublishing" type="checkbox" value="yes" checked="checked" /><label for="hiddenPublishing">Ne pas modifier la date de mise &agrave; jour</label>';
            echo '</div>';
        }
    }

    /**
    * If checked, don't modify the post modified date
    * 
    * @since    1.0.0
    */
    public function fDontModifyPostDate( $post_id, $post, $update )
    {
        if ( isset($_POST['hiddenPublishing']) && $_POST['hiddenPublishing'] == 'yes' ) 
        {
            global $wpdb;
            $query = $wpdb->prepare( "UPDATE $wpdb->posts SET post_modified = %s, post_modified_gmt = %s WHERE ID = %d", $post->post_date, $post->post_date_gmt, $post_id );
            $result = $wpdb->query( $query );
        }

    }

    # ==============================================================================================================
    # METABOX "General options"

    /**
    * Metabox d'options generales
    * 
    * @since    1.0.0
    */   
    public function fAddMetabox()
    {
        global $post;
        $screen = get_current_screen();

        $htmlGlobalOptions = array();
        $htmlGlobalOptions = apply_filters( 'htmlGlobalOptions', $htmlGlobalOptions ); 

        // Creation de la metabox d'options generales
        if ( isset($htmlGlobalOptions) && ! empty($htmlGlobalOptions) )
            add_meta_box( 'boxGlobalOptions', __('Options', '6tem9pcn'), array($this, 'fContentBoxGlobalOptions'), $this->slug, 'side', 'low', $post );
    }

    /**
    * Contenu de la Metabox d'options generales
    * 
    * @since    1.0.0
    * @param    object $post    
    */       
    public function fContentBoxGlobalOptions( $post )
    {
        // Filtre d'ajout d'options générales
        $htmlGlobalOptions = apply_filters( 'htmlGlobalOptions', $htmlGlobalOptions ); 
        // Affichage de chaque option dans la box d'options générales
        foreach ( $htmlGlobalOptions as $option )
            echo $option;
    }

    /**
    * Ajout de l'option générale "Autoriser les commentaires"
    * 
    * @since    1.0.0
    * @param    array $htmlGlobalOptions Contient la liste des options d'un type de contenu   
    */
    public function fAddGlobalOption( $htmlGlobalOptions )
    {
        global $post;

        $option = '<p><label for="comment_status" class="selectit"><input name="comment_status" type="checkbox" id="comment_status" value="open" ' . checked($post->comment_status, 'open', false) . ' /> ' . __( 'Allow comments.' ) . '</label></p>';
        $htmlGlobalOptions[] = $option;

        return $htmlGlobalOptions;
    }

}

?>