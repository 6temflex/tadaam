<?php

# Define WPSEO PRENIUM constant to disable prenium messages
define('WPSEO_PREMIUM_FILE', false);

# ------------------------------------------------------------------------------------------------------------------
# Modifie le title des pages admin
function my_admin_title( $admin_title, $title )
{
    return $title . ' &lsaquo; Administration ' . get_bloginfo('name');
}

add_filter( 'admin_title', 'my_admin_title', 10, 2 );

# ------------------------------------------------------------------------------------------------------------------
# Permet de récupérer les options définies dans la page d'options
function fGetTabOptionAdminTheme()
{
    // Récupération des options par défaut du mode multisite
    $tabOptionAdminThemeMainDefaut = fGetMainTabOptionAdminTheme();
    $tabOptionAdminThemeDefaut = array();
        
    if ( is_multisite() )
        $tabOptionAdminThemeDefaut = get_site_option( 'defautTabOptionAdminTheme', $tabOptionAdminThemeMainDefaut );

    if ( is_network_admin() )
        $tabOptionAdminTheme = $tabOptionAdminThemeDefaut;
    else
        $tabOptionAdminTheme = get_option( 'tabOptionAdminTheme', $tabOptionAdminThemeDefaut );

    return $tabOptionAdminTheme;
}

function fGetMainTabOptionAdminTheme()
{
    $tabOptionAdminThemeMainDefaut = array(
        "background" => "#b5b5b5",
        "header" => 1,
        "slogan" => 1,
        "sloganTextColor" => "#fff",
        "tinymceType" => "simple",
        "update" => 0,
        "wpVersion" => 0
    );

    return $tabOptionAdminThemeMainDefaut;
}

// Récupération des options 
$tabOptionAdminTheme = fGetTabOptionAdminTheme();

# ------------------------------------------------------------------------------------------------------------------
# Ajout de styles pour l'admin

function fStyleDynamiqueAdmin()
{
    $chemin6tem9AdminThemePlugin = get_settings('siteurl') . '/wp-content/plugins/' . plugin_basename(dirname(__FILE__)) ;
    $tabOptionAdminTheme = fGetTabOptionAdminTheme();

    echo '<link rel="stylesheet" type="text/css" href="' . plugins_url( 'css/customAdmin.css?ver=1.0.0', dirname(__FILE__) ) . '">';

    function fAdminPreHeader() 
    {
        $tabOptionAdminTheme = fGetTabOptionAdminTheme();
?>
        <div id="preHeader">
<?php
            if ( $tabOptionAdminTheme['logo'] != '')
            {
?>        
                <img src="<?php echo $tabOptionAdminTheme['logo']; ?>" />
<?php
            }
?>            
            <h1 id="slogan"><?php bloginfo( 'blogname' ); ?></h1>
        </div>
<?php

    }

    if ($tabOptionAdminTheme['header'] != '')
    {   
        add_action('in_admin_header','fAdminPreHeader');
    } 

?>
    <script type="text/javascript">
        jQuery(document).ready(function() {

            var showHeader = "<?php echo $tabOptionAdminTheme['header']; ?>";

            if ( showHeader == '' )
            {
                jQuery("#preHeader").hide();
                jQuery('#optionSloganColor').parent().parent().hide();
                jQuery("#wpadminbar").css('padding-top','0');
            }
            else
            {
                jQuery("#preHeader").prependTo("#wpadminbar");
                jQuery("#wpadminbar").css('padding-top','0');
                jQuery("#preHeader").show();
            }

            if (!"<?php echo $tabOptionAdminTheme['slogan']; ?>")
                jQuery("#slogan").hide();
        });
    </script>

    <style type="text/css">
<?php
        if ( $tabOptionAdminTheme['header'] != '' )
        {
?>      
            #preHeader { background: <?php echo $tabOptionAdminTheme["background"]!=''?$tabOptionAdminTheme["background"]:'#b5b5b5';?> ; }
            #slogan { color: <?php echo $tabOptionAdminTheme["sloganTextColor"]!=''?$tabOptionAdminTheme["sloganTextColor"]:'#fff';?> ; }

            body.wp-admin { padding-top: 60px; } 
            #wpadminbar { top: 0; height: auto; }
            #wpadminbar { padding-top: 60px; }
<?php
        }
?>
    </style>
<?php
}

add_action( 'admin_head', 'fStyleDynamiqueAdmin' );

# ------------------------------------------------------------------------------------------------------------------
# Ajout de styles pour la page de login

function fLoginEnqueueScript() 
{
    wp_enqueue_script('jquery');
}

add_action( 'login_enqueue_scripts', 'fLoginEnqueueScript', 1 );

function fStyleDynamiqueLogin()
{
    $chemin6tem9AdminThemePlugin = get_settings('siteurl') . '/wp-content/plugins/' . plugin_basename(dirname(__FILE__) ) ;
    $tabOptionAdminTheme = fGetTabOptionAdminTheme();
    echo '<link rel="stylesheet" type="text/css" href="' . plugins_url('/css/login.css', dirname(__FILE__) )  . '">';

?>

        <script type="text/javascript">
            jQuery(document).ready(function() 
            {
<?php
                if (array_key_exists("logo", $tabOptionAdminTheme))
                {
                    if ( $tabOptionAdminTheme['logo'] != '')
                    {
?>                
                        var urlLogo = "<?php echo $tabOptionAdminTheme['logo']; ?>";

                        jQuery('#login h1 a').append('<img src="'+urlLogo+'" />');
<?php
                    }
                    else
                    {
?>
                        jQuery('#login h1').html('');
<?php                                   
                    }
                }
                else
                {
?>
                    jQuery('#login h1').html('');
<?php                                   
                }
  ?>               
            });
                   
        </script>

        <style type="text/css">
            html, body { background: <?php echo $tabOptionAdminTheme["background"]!=''?$tabOptionAdminTheme["background"]:'#b5b5b5';?> !important; }
            .login #nav a, .login #backtoblog a { color: <?php echo $tabOptionAdminTheme["sloganTextColor"]!=''?$tabOptionAdminTheme["sloganTextColor"]:'#fff';?> !important; }
        </style>
<?php
    // }
}
add_action( 'login_head', 'fStyleDynamiqueLogin' );

function fUrlLogoLogin() {
    return get_bloginfo( 'url' );
}
add_filter( 'login_headerurl', 'fUrlLogoLogin' );

# ------------------------------------------------------------------------------------------------------------------
# Personnalisation du favicon avec celui du theme en cours

function fAjoutFavicon() 
{
    if ( get_site_icon_url() == '' )
    {
        $tabOptionAdminTheme = fGetTabOptionAdminTheme();
?>
        <link id="favicon" rel="shortcut icon" type="image/png" href="<?php echo '';//$tabOptionAdminTheme['favicon']; ?>"/>
<?php
    }
}

add_action( 'customize_controls_init', 'fAjoutFavicon' );
add_action( 'wp_head', 'fAjoutFavicon' );
add_action( 'admin_head', 'fAjoutFavicon' );
add_action(' login_head', 'fAjoutFavicon' );

# ------------------------------------------------------------------------------------------------------------------
# Personnalisation du footer

function fAdminFooterTextLeft($text) 
{   
    $tabOptionAdminTheme = fGetTabOptionAdminTheme();
    $footerText = isset($tabOptionAdminTheme['footerText']) ? stripslashes($tabOptionAdminTheme['footerText']) : '';
    return '<label class="texteFooterLeft">' . $footerText . '</label>';
}

add_filter( 'admin_footer_text', 'fAdminFooterTextLeft', 10000 ); //left side

function fAdminFooterTextRight($text) 
{
    // $wordpressVersion = $text; 

    // $tabOptionAdminTheme = fGetTabOptionAdminTheme();

    // $text = 'Site Version ';
    // $text .= $tabOptionAdminTheme['siteVersion']!=''?stripslashes($tabOptionAdminTheme['siteVersion']):'1.0';

    // if($tabOptionAdminTheme['wpVersion'] != '')
    //     $text.= ' | WordPress '.$wordpressVersion;

    // $tabOptionResellerInfo = get_option( 'tabOptionResellerInfo' ); 

    // if ( !$tabOptionResellerInfo['mask6temFlex'] )
    //     $footerValue = '6temFlex ' . wp_get_theme( '6temflex' )->get( 'Version' );
    // else
        $footerValue = '';

    return $footerValue;
}
add_filter('update_footer', 'fAdminFooterTextRight', 10000); //right side

# ------------------------------------------------------------------------------------------------------------------
# Suppression des alertes

function fRemoveUpdate6tem9AdminTheme()
{
    # Current user roles
    $currentUser = wp_get_current_user();
    $tabRole = $currentUser->roles;

    if ( !in_array("administrator", $tabRole) )
    {
        if ( class_exists('OS_Disable_WordPress_Updates') )
            $OS_Disable_WordPress_Updates = new OS_Disable_WordPress_Updates();
    }
}
add_action( 'init', 'fRemoveUpdate6tem9AdminTheme' );

# ------------------------------------------------------------------------------------------------------------------
# Hide toolbar if user can't access admin

// function fHideToolbar( $content ) 
// {
//     return false;
// }
// add_filter( 'show_admin_bar', 'fHideToolbar' );

# ------------------------------------------------------------------------------------------------------------------
# Désactiver l'affichage des "score" SEO

// function fRemoveSEOScore()
// {
//     global $current_user;
//     $tabOptionAdminTheme = fGetTabOptionAdminTheme();

//     if ( !in_array($current_user->roles[0], $tabOptionAdminTheme['seoScore']['roles']) )
//     {
//         add_filter( 'wpseo_use_page_analysis', '__return_false' );
//     }
// }

// add_action( 'admin_init', 'fRemoveSEOScore' );

# ----------------------------------------------------------------------------------------
# Remove SEO metabox

function fRemoveSEOMetaboxGeneratedCPT() 
{
    $tabOptionAdminTheme = fGetTabOptionAdminTheme();

    global $current_user;

    # All custom post types
    $tabPostType = get_post_types( array('public' => true, 'show_ui' => true ) );

    # Remove seo for carousel
    remove_meta_box( 'wpseo_meta', 'slide', 'normal' );

    foreach ( $tabPostType as $postType )
    {
        # Options of dynamic custom post type
        $postTypeObject = get_post_type_object($postType);
        $cptSlug = $postTypeObject->name;

        if ( !current_user_can('manage_box_seo') )
            remove_meta_box( 'wpseo_meta', $cptSlug, 'normal' );
    }
}
add_action( 'add_meta_boxes', 'fRemoveSEOMetaboxGeneratedCPT', 9999 );

function fDequeueSEOScriptIfDisabled()
{
    if ( !current_user_can('manage_box_seo') )
    {
        wp_deregister_script( 'yoast-seo' );
        wp_deregister_script( 'yoast-seo-post-scraper' );
        wp_deregister_script( 'yoast-seo-featured-image' );
        wp_dequeue_script( 'yoast-seo' );
        wp_dequeue_script( 'yoast-seo-post-scraper' );
        wp_dequeue_script( 'yoast-seo-featured-image' );
    }
}
add_action('admin_enqueue_scripts', 'fDequeueSEOScriptIfDisabled', 9999);

# ============================================================================================================================
# ADMIN NOTICE - Suppression des notifications de plugins

function fRemoveAction()
{
    if ( is_multisite() ) 
    {
        remove_action( 'network_admin_notices', 'ithemes_plugin_support_notice' ); // iThemeSecurity
        remove_action( 'network_admin_notices', 'wdp_un_check' );  // WPMU

        if ( is_plugin_active('wordpress-seo/wp-seo.php') ) 
        {
            remove_action( 'admin_notices', array(Yoast_Notification_Center::get(), 'display_notifications') );
            remove_action( 'all_admin_notices', array(Yoast_Notification_Center::get(), 'display_notifications') );
        }
    } 
    else 
    {
        remove_action( 'admin_notices', 'ithemes_plugin_support_notice' ); // iThemeSecurity
        remove_action( 'admin_notices', 'wdp_un_check' ); // WPMU   

        // WP-ROCKET
        remove_action( 'admin_notices', '__rocket_imagify_notice' );
        remove_action( 'admin_notices', 'rocket_thank_you_license' );
        remove_action( 'admin_notices', 'rocket_warning_minify_cache_dir_permissions' );
        remove_action( 'admin_notices', 'rocket_warning_cache_dir_permissions' );
        remove_action( 'admin_notices', 'rocket_warning_config_dir_permissions' );
        remove_action( 'admin_notices', 'rocket_warning_htaccess_permissions' );

        remove_action( 'admin_notices', 'rocket_warning_advanced_cache_not_ours' );
        remove_action( 'admin_notices', 'rocket_warning_advanced_cache_permissions' );
        remove_action( 'admin_notices', 'rocket_warning_wp_config_permissions' );
        remove_action( 'admin_notices', 'rocket_warning_using_permalinks' );
        remove_action( 'admin_notices', 'rocket_plugins_to_deactivate' );
        remove_action( 'admin_notices', 'rocket_warning_plugin_modification' );
        remove_action( 'admin_notices', 'rocket_bad_deactivations' );
        remove_action( 'admin_notices', 'rocket_need_api_key' );
    }

    remove_all_actions( 'all_admin_notices', 5 );

}
add_action( 'admin_init', 'fRemoveAction', 11 );

# ==========================================================================================================
# CSS DYNAMIQUE Pour l'ajout des icônes

function fAdminThemeStyleDynamique()
{
    $tabOptionAdminTheme = fGetTabOptionAdminTheme();
    $optionAdminThemeTabIconePostType = isset($tabOptionAdminTheme['iconePostType']) ? $tabOptionAdminTheme['iconePostType'] : array();

    if ( is_array($optionAdminThemeTabIconePostType) || is_object($optionAdminThemeTabIconePostType) )
    {
        echo '<style type="text/css">';
            foreach( $optionAdminThemeTabIconePostType as $postType => $unicodeIcone )
            {
                if( $unicodeIcone != '' )
                {
                    echo "#adminmenu #menu-posts-" . $postType . ".menu-icon-post div.wp-menu-image:before { font: normal 20px/1 'FontAwesome' !important; }";
                    echo "#adminmenu #menu-posts-" . $postType . ".menu-icon-post div.wp-menu-image:before { content: '\\" . $unicodeIcone . "'; }";
                    echo ".buttonChoseIconPostType .iconeEnregistre" . $postType . ":before { content: '\\" . $unicodeIcone ."'; }";
                }
            }
        echo "</style>";
    }
}

add_action( 'admin_head', 'fAdminThemeStyleDynamique');

# ==========================================================================================================
# Personnalisation de Tinymce
function fCustomTinyMCE($in)
{
    $tabOptionAdminTheme = fGetTabOptionAdminTheme();
    $optionAdminTinymceType = $tabOptionAdminTheme['tinymceType'];

    if ($optionAdminTinymceType != "rich" && $optionAdminTinymceType != "")
    {

        if ($optionAdminTinymceType == "simple")
        {
            $in['block_formats'] = 'Paragraph=p;Heading 2=h2;Heading 3=h3';
            $in['toolbar1']='undo,redo,|,bold,italic,underline,strikethrough,|,bullist,numlist,|,alignleft,aligncenter,alignright,|,link,unlink,|,table,columns,|';
            $in['toolbar2']='formatselect,fontsizeselect,forecolor,|,outdent,indent,|,charmap,removeformat,|';
            $in['toolbar3']='';
            $in['toolbar4']='';
        }
        else if($optionAdminTinymceType == "essential")
        {
            $in['block_formats'] = 'Paragraph=p;Heading 2=h2;Heading 3=h3';
            $in['toolbar1']='undo,redo,|,bold,italic,underline,|,alignleft,aligncenter,alignright,|,link,unlink,|,formatselect,fontsizeselect,|';
            $in['toolbar2']='';
            $in['toolbar3']='';
            $in['toolbar4']='';
        }

        $in['fontsize_formats']='14px 16px 18px 20px 22px 24px';
    }
    else
    {
        $in['toolbar1']='bold,italic,strikethrough,|,bullist,numlist,blockquote,hr,|,alignjustify,alignleft,aligncenter,alignright,|,link,unlink';
        $in['toolbar2']='wpe_addon_col_12_12,wpe_addon_col_13_23,wpe_addon_col_23_13,wpe_addon_col_13_13_13,formatselect,fontsizeselect,|,underline,forecolor,backcolor,pastetext,removeformat,charmap,|,outdent,indent,|,table,undo,redo,wp_help,|,wp_more,|,bs_shortcodes';
    }

    // $in['wpautop']=true;
    $in['keep_styles']=true;
    $in['tabfocus_elements']='major-publishing-actions';
    $in['paste_as_text']= true;
    $in['wordpress_adv_hidden'] = false;

    return $in;
}

if ( is_admin() )
    add_filter('tiny_mce_before_init', 'fCustomTinyMCE' );
else
    remove_filter('tiny_mce_before_init', 'fCustomTinyMCE' );

# ----------------------------------------------------------------------
# Permettre les iframe dans TinyMCE


function fAllowIframeTinyMCE( $allowedposttags ) 
{

    # Here put your conditions, depending your context

    if ( !current_user_can( 'publish_posts' ) )
    return $allowedposttags;

    # Here add tags and attributes you want to allow

    $allowedposttags['iframe']=array(

    'align' => true,
    'width' => true,
    'height' => true,
    'frameborder' => true,
    'name' => true,
    'src' => true,
    'id' => true,
    'class' => true,
    'style' => true,
    'scrolling' => true,
    'marginwidth' => true,
    'marginheight' => true,

    );
    return $allowedposttags;

}

add_filter( 'wp_kses_allowed_html', 'fAllowIframeTinyMCE',1,1 );

# ==========================================================================================================
# Personnalisation de la barre d'admin

function fCustomAdminBar() 
{
    global $wp_admin_bar, $wp_query;

    $wp_admin_bar->remove_node('comments');
    $wp_admin_bar->remove_node('wpseo-menu');
    $wp_admin_bar->remove_node('edit');
    $wp_admin_bar->remove_node('customize');
    $wp_admin_bar->remove_node('new-content');

    # If admin
    if ( is_admin() )
    {
        # Go to the site
        $titreLienVersFO = __("Show the website", "6tem9AdminTheme");
        $wp_admin_bar->add_node(array(
            'parent' => false,
            'id' => 'goToFront',
            'title' => $titreLienVersFO,
            'href' => site_url(),
            "meta" => array("target" => "_blank", "class" => "adminbarExternalLink")
        ));

        $wp_admin_bar->remove_node('view');
    }
    
    # If front
    else
    {
        # Go to the administration
        $titreLienVersFO = __("Administration", "6tem9AdminTheme");
        $wp_admin_bar->add_node(array(
            'parent' => false,
            'id' => 'goToAdmin',
            'title' => $titreLienVersFO,
            'href' => admin_url(),
            "meta" => array("class" => "adminbarExternalLink")
        ));

        # Go to Customization and Widgets
        $wp_admin_bar->add_node(array(
            'parent' => false,
            'id' => 'customize',
            'title' => __('Customization and Widgets', '6tem9AdminTheme'),
            'href' => admin_url() . 'customize.php?url=http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'],
            "meta" => array("class" => "hide-if-no-customize")
        ));

        # Create content
        $wp_admin_bar->add_node(array(
            'parent' => false,
            'id' => 'new-content',
            'title' => '<span class="ab-icon"></span><span class="ab-label">' . __('Create', '6tem9AdminTheme') . '</span>',
            'href' => admin_url() . 'post-new.php?post_type=page',
            "meta" => array("class" => "ab-item")
        ));

        # Manage menu
        $wp_admin_bar->add_node(array(
            'parent' => false,
            'id' => 'manage-menu',
            'title' => __('Manage menu', '6tem9AdminTheme'),
            'href' => admin_url() . 'nav-menus.php',
            "meta" => array("class" => "adminbarManageMenu")
        ));

        # If single
        if ( is_single() || is_page() )
        {
            $isHiddenPage = get_post_meta( $wp_query->post->ID, 'hiddenPage', true );

            if ( !$isHiddenPage || is_single() )
            {

            	# Special condition for cgv
            	if ( $wp_query->post->post_name == 'conditions-generales-de-vente' )
            		$href = admin_url() . 'admin.php?page=optionWoocommerceCGV';
            	else
            		$href = admin_url() . 'post.php?post=' . $wp_query->post->ID . '&action=edit';   		

                # Edit the current content
                $wp_admin_bar->add_node(array(
                    'parent' => false,
                    'id' => 'edit',
                    'title' => __('Edit this content', '6tem9AdminTheme'),
                    'href' => $href,
                    "meta" => array("class" => "ab-item")
                ));
            }
        }

        # Remove unwanted nodes
        $wp_admin_bar->remove_node('my-sites');
        $wp_admin_bar->remove_node('updates');
        $wp_admin_bar->remove_node('new-post');
        $wp_admin_bar->remove_node('new-media');
        $wp_admin_bar->remove_node('new-dyncpt');
        $wp_admin_bar->remove_node('new-slide');
        $wp_admin_bar->remove_node('new-user');
        $wp_admin_bar->remove_menu('gravityforms-new-form');
        $wp_admin_bar->remove_node('new_draft');
    }
    
    $wp_admin_bar->remove_node('wp-logo');
    $wp_admin_bar->remove_node('site-name');

    # Extra custom nodes
    $tabNode = array();
    $tabAllExtraNode = apply_filters('filterAddAdminNode', $tabNode);

    foreach( $tabAllExtraNode as $node )
        $wp_admin_bar->add_node($node);
}
add_action( 'wp_before_admin_bar_render', 'fCustomAdminBar', 11 );
add_action( 'admin_bar_menu', 'fCustomAdminBar', 5 );

# ================================================================================================================================
# "Aucun" est l'option par défaut du lien vers l'image d'un article

update_option('image_default_link_type','none');

# ==========================================================================================================
# Ajout du bouton de tableau dans TinyMce (WP > 3.9)

global $tinymce_version;

if ( version_compare( $tinymce_version, '400', '>=' ) ) 
{
    add_filter( 'the_editor', 'fAjoutFiltreEditeur' ); // most convenient hook
    add_action( 'content_save_pre', 'fActionPreSave', 100 );

    /**
     * The Editor is really a filter, but happens to be our most convenient hook to set everything up
     *
     * @param string $editor
     * @return string Editor fields
     */
    function fAjoutFiltreEditeur( $editor ) {
        
        add_filter( 'mce_external_plugins', 'fInitialiserPluginTableTinymce' );
        // add_filter( 'mce_buttons_2', 'fAjoutBoutonTableauDefaut' );

        remove_filter( 'the_editor', 'fAjoutFiltreEditeur' ); // only needs to run once

        return $editor;
    }

    /**
     * Initialize TinyMCE 4.x table plugin
     *
     * @param array $plugin_array Array of TinyMCE plugins
     * @return array Array of TinyMCE plugins
     */
    function fInitialiserPluginTableTinymce( $plugin_array ) {
        $plugin_array['table'] = plugin_dir_url( __FILE__ ) . 'tinymce4-table/plugin.js';
        return $plugin_array;
    }

    /**
     * Add TinyMCE 4.x table control to the second row, after other formatting controls
     *
     * @param array $buttons Buttons for the second row
     * @return array Buttons for the second row
     */
    function fAjoutBoutonTableauDefaut( $buttons ) {
        // in case someone is manipulating other buttons, drop table controls at the end of the row
        if ( ! $pos = array_search( 'undo', $buttons ) ) {
            array_push( $buttons, 'table' );
            return $buttons;
        }

        return array_merge( array_slice( $buttons, 0, $pos ), array( 'table' ), array_slice( $buttons, $pos ) );
    }

    /**
     * Fixes weirdness resulting from wpautop and formatting clean up not built for tables
     *
     * @param string $content Editor content before WordPress massaging
     * @return string Editor content before WordPress massaging
     */
    function fActionPreSave( $content ) {
        if ( substr( $content, -8 ) == '</table>' )
            $content .= "\n<br />";
        
        return $content;
    }
}

# ==========================================================================================================
# Cacher l'option "Visibilité" sur les types de contenus

function fHideOptionVisibilityPost()
{
    echo '<style type="text/css">';

    if ( !current_user_can( 'manage_box_seo' ) )
        echo '#content-score, #keyword-score { display: none; }';
    
    echo '#misc-publishing-actions #visibility { display: none; }';
    echo '</style>';
}

add_action('admin_head-post.php', 'fHideOptionVisibilityPost');
add_action('admin_head-post-new.php', 'fHideOptionVisibilityPost');

function fHideOptionVisibilityListPost()
{
    echo '
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                $("input[name=\'keep_private\']").parents("div.inline-edit-group:first").hide();
            });
        </script>
    ';
}

add_action('restrict_manage_posts', 'fHideOptionVisibilityListPost');
    
# ==========================================================================================================
# Clean Google Analytics plugin options

function fCleanGoogleAnalyticsOptions()
{
    if ( !current_user_can('update_core') )
    {
?>
        <style>
            .ga-stats, #google-analytics-advanced-settings { display: none; }
        </style>
<?php    
    }
}

add_action('admin_head-settings_page_google-analytics', 'fCleanGoogleAnalyticsOptions');

# ==========================================================================================================
# Uploader - Hide "Link to" button

function fHideUploaderFieldLinkTo() 
{
?>
    <script type="text/javascript">
        jQuery(document).ready( function($) {
            $( 'li.attachment' ).live( 'click', function( event ) {
                $( ".link-to > [value='none']").attr( "selected", true ); // selected none in select field
                $( ".link-to-custom" ).val( '' ); // clear input field for target of link
                $( '.media-sidebar div.setting, .media-sidebar .media-types-required-info, .embed-media-settings .setting link-to' ).remove(); // remove link field
            });
        } );
    </script>
<?php
}

add_action( 'admin_footer-post-new.php', 'fHideUploaderFieldLinkTo' );
add_action( 'admin_footer-post.php', 'fHideUploaderFieldLinkTo' );

# ==========================================================================================================
# Personnalisation du menu de l'administration en fonction du du rôle de l'utilisateur courant

    // function fCustomMenuOrder($menuOrder) {

    //     if (!$menuOrder) return true;

    //     # Get current user and his roles
    //     // $currentUser = wp_get_current_user();
    //     // $tabRole = $currentUser->roles;
        
    //     // $tabAdminMenuAdministrator = array();
    //     // $tabAdminMenuReseller = array();
    //     // $tabAdminMenuEditor = array();

    //     // return in_array("administrator", $tabRole) |
                
    //     return array(
    //         'index.php', // Dashboard
    //         'separator1', // First separator
    //         'edit.php', // Posts
    //         'upload.php', // Media
    //         'link-manager.php', // Links
    //         'edit.php?post_type=page', // Pages
    //         'edit-comments.php', // Comments
    //         'separator2', // Second separator
    //         'themes.php', // Appearance
    //         'plugins.php', // Plugins
    //         'users.php', // Users
    //         'tools.php', // Tools
    //         'options-general.php', // Settings
    //         'separator-last', // Last separator
    //     );
    // }
    // add_filter( 'custom_menu_order' , '__return_true');
    // add_filter('menu_order', 'fCustomMenuOrder');

?>