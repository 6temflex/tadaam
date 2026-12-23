<?php

/* ***** TEMPORAIRE */
remove_role( 'reseller' );
remove_role( 'custom1' );
// remove_role( 'diet' );

// $result = add_role(
//     'gerant',
//     __( 'Gérant(e)' ),
//     array(
//             'read' => false,
//              'edit_posts' => true,
//              'edit_pages' => true,
//              'edit_others_posts' => true,
//              'create_posts' => true,
//              'manage_categories' => true,
//              'publish_posts' => true,
//              'edit_themes' => false,
//              'install_plugins' => false,
//              'update_plugin' => false,
//              'update_core' => false
//         )
// ); 
// $role = get_role( 'gerant' );
// $role->add_cap('level_1');
 
// $result = add_role(
//     'comptable',
//     __( 'Comptable' ),
//     array(
//             'read' => false,
//              'edit_posts' => false,
//              'edit_pages' => false,
//              'edit_others_posts' => false,
//              'create_posts' => false,
//              'manage_categories' => false,
//              'publish_posts' => false,
//              'edit_themes' => false,
//              'install_plugins' => false,
//              'update_plugin' => false,
//              'update_core' => false
//         )
// ); 
// $role = get_role( 'comptable' );
// $role->add_cap('level_1');
 
// $result = add_role(
//     'customer',
//     __( 'Client' ),
//     array(
//             'read' => false,
//              'edit_posts' => false,
//              'edit_pages' => false,
//              'edit_others_posts' => false,
//              'create_posts' => false,
//              'manage_categories' => false,
//              'publish_posts' => false,
//              'edit_themes' => false,
//              'install_plugins' => false,
//              'update_plugin' => false,
//              'update_core' => false
//         )
// ); 
// $role = get_role( 'customer' );
// $role->add_cap('level_1');
 
// $result = add_role(
//     'clientsecondaire',
//     __( 'Client secondaire' ),
//     array(
//             'read' => false,
//              'edit_posts' => true,
//              'edit_pages' => true,
//              'edit_others_posts' => true,
//              'create_posts' => true,
//              'manage_categories' => true,
//              'publish_posts' => true,
//              'edit_themes' => false,
//              'install_plugins' => false,
//              'update_plugin' => false,
//              'update_core' => false
//         )
// ); 
// $role = get_role( 'clientsecondaire' );
// $role->add_cap('level_1');

/*

$result = add_role(
    'diet',
    __( 'Diététicien(ne)' ),
    array(
            'read' => false,
             'edit_posts' => true,
             'edit_pages' => true,
             'edit_others_posts' => true,
             'create_posts' => true,
             'manage_categories' => true,
             'publish_posts' => true,
             'edit_themes' => false,
             'install_plugins' => false,
             'update_plugin' => false,
             'update_core' => false
        )
); 
$role = get_role( 'diet' );
$role->add_cap('level_1');

remove_role( 'gerant' );
$result = add_role(
    'gerant',
    __( 'Gérant de centre' ),
    array(
            'read' => false,
             'edit_posts' => true,
             'edit_pages' => true,
             'edit_others_posts' => true,
             'create_posts' => true,
             'manage_categories' => true,
             'publish_posts' => true,
             'edit_themes' => false,
             'install_plugins' => false,
             'update_plugin' => false,
             'update_core' => false
        )
); 
$role = get_role( 'pro' );
$role->add_cap('level_1');
*/
/*
 remove_role( 'pro' );
//add_role('pro', 'pro');
$result = add_role(
    'pro',
    __( 'pro Contributor' ),
    array(
            'read' => false,
             'edit_posts' => true,
             'edit_pages' => true,
             'edit_others_posts' => true,
             'create_posts' => true,
             'manage_categories' => true,
             'publish_posts' => true,
             'edit_themes' => false,
             'install_plugins' => false,
             'update_plugin' => false,
             'update_core' => false
        )
); 
$role = get_role( 'pro' );
 $role->add_cap('level_1');
*/
 /*remove_role( 'partenaire' );
//add_role('pro', 'pro');
$result = add_role(
    'partenaire',
    __( 'partenaire' ),
    array(
            'read' => false,
             'edit_posts' => true,
             'edit_pages' => true,
             'edit_others_posts' => true,
             'create_posts' => true,
             'manage_categories' => true,
             'publish_posts' => true,
             'edit_themes' => false,
             'install_plugins' => false,
             'update_plugin' => false,
             'update_core' => false
        )
); 
$role = get_role( 'partenaire' );
 $role->add_cap('level_1');

// Remove WooCommerce Updater
remove_action('admin_notices', 'woothemes_updater_notice');

/* ***** TEMPORAIRE */
add_image_size( 'icon_xs', '24', '24', true );
add_image_size( 'tiny', '200', '200', false );
add_image_size( 'little', '300', '300', false );
add_image_size( 'medium', '600', '600', false );
add_image_size( 'medium_thumbnail', '600', '600', true );
add_image_size( 'small_landscape_lt', '400', '260', array( 'left', 'top' ) );

add_image_size( 'tiny_landscape_xs', '210', '133', true );
add_image_size( 'medium_landscape_sm', '330', '209', true );
add_image_size( 'medium_landscape_md', '450', '285', true );
add_image_size( 'medium_landscape', '600', '380', true );

add_image_size( 'large_landscape_sm', '300', '150', true );
add_image_size( 'large_landscape_md', '700', '350', true );
add_image_size( 'large_landscape', '1200', '600', true );

add_image_size( 'large_etired_landscape', '1200', '350', true );
add_image_size( 'large_intro_landscape', '1920', '400', true );

/* ***** TEMPORAIRE */
// ------------------------------------------------
// - STRIPE
// ------------------------------------------------
// Clés Stripe déplacées dans wp-config.php / paramètres du centre


// ------------------------------------------------
// - DEBUG ?
// ------------------------------------------------
define('_DEBUG_BY_MAIL_'		, true );
// ------------------------------------------------
// - GENERIQUE SOCIETE
// ------------------------------------------------
//define('_PROJECT_'			,	'MYSECUREBOX');
define('_SITENAME_'			,	'MYSECUREBOX');
define('_SITEINITIALES_'	,	'MSB');
define('_DOMAINE_ACTIVITE_'	,	'MSB');
define('_SLOGAN_'			,	'');
// ------------------------------------------------
// - LIE AUX PARAMETRES DIVERS
// ------------------------------------------------
define('_GOOGLE_SITE_VERIFICATION_' ,'');


define('_TXT_NAME_MEMBER_'			,'Perso'); // nom de la communauté (ex : jardinaute, ebiker...)
define('_TARGET_CARTE_'             , '_blank');

define('_SEARCH_PER_PAGES_'             , 50);


// ------------------------------------------------
// - INFORMATIONS de la SOCIETE
// ------------------------------------------------
define('_LTD_NAME_'             ,   'MSB');
define('_LTD_ADRESS_'           ,   ' ');
define('_LTD_ADDRESS_'          ,   _LTD_ADRESS_);
define('_LTD_TEL_'              ,   ' ');
define('_LTD_SIRET_'            ,   '');
define('_LTD_CAPITAL_'          ,   ';');
define('_LTD_TVA_INTRACOM_'     ,   'FR');
define('_LTD_RCS_'              ,   '');

define('_FACEBOOK_'				,	'');
define('_TWITTER_'				,	'');
define('_GOOGLEPLUS_'			,	'');
define('_GOOGLE_PLUS_'			,	_GOOGLEPLUS_);
define('_INSTAGRAM_'			,	'');
define('_YOUTUBE_'				,	'');
define('_FOOTER_LEGAL_FACTURE_'	,	' • '._LTD_RCS_.'   • Siège social : '._LTD_ADRESS_.' • TVA Intracomm. '._LTD_TVA_INTRACOM_.' • Téléphone : '._LTD_TEL_);

define('_EMAIL_NO_REPLY_'		,'dev@6tem9.com');//'noreply@plantezcheznous.com');
define('_EMAIL_ADMIN_'			, get_option( 'admin_email' ) );
define('_EMAIL_DEBUG_'			, get_option( 'dev@6tem9.com' ) );

define('_THEME_SLOGAN_'          , ' ' );
define('_CUSTOM_THEME_DEPOSER_UNE_ANNONCE_',' ');

// ------------------------------------------------
// - LIENS INTERNES
// ------------------------------------------------
define('_URL_HP_'		,get_home_url());
define('_URL_DOMAIN_'	,'jaifailliattendre.com');
define('_URL_CONCEPT_'	,_URL_HP_.'');
define('_URL_CONTACT_'  ,_URL_HP_.'/contact/');


// ------------------------------------------------
// - IMAGES
// ------------------------------------------------
define('_IMG_NO_IMG_'               , get_template_directory_uri() . '/img/noImage.png');
define('_IMG_NO_IMG_MEMBRE_'        , get_template_directory_uri() . '/img/noImage.png');
//define('_IMG_NO_IMG_'               , _URL_HP_.'/wp-content/uploads/2018/09/IMG_7341-1-600x380.jpg');
define('_IMG_AVATAR_MEN_'            , get_template_directory_uri().'/img/avatarMan.png');
define('_IMG_BADGE_CONTACT_DEFAULT_'           , get_template_directory_uri().'/img/logos/badge-contact-frp2i.png');

define('_IMG_LOGO_'                 , get_home_url().'/wp-content/uploads/2026/04/logo-jai-failli-attendre-white-1-1536x1536-1.webp');//logo.png'); //get_template_directory_uri().get_option('custom_theme_logo');
define('_IMG_LOGO_ADMIN_'           , _IMG_LOGO_);//logo.png'); //get_template_directory_uri().get_option('custom_theme_logo');
define('_IMG_LOGO_ACCUEIL_'         , _IMG_LOGO_);
define('_IMG_LOGO_BLANC_'           , _IMG_LOGO_);
define('_IMG_AUTHOR_SITE_'			, '/img/authorPCN.png');
define('_IMG_LOGO_PERSONNAGE_SITE_'	, get_template_directory_uri().'/img/perso.png');
define('_IMG_MARKER_DEFAULT_'		, get_template_directory_uri().'/img/marker/markerChouxChoux.png');
define('_IMG_MARKER_ROLL_DEFAULT_'	, get_template_directory_uri().'/img/marker/markerChouxChouxRoll.png');
define('_IMG_MARKER_HERE_'          , get_template_directory_uri().'/img/marker/markerHere.png');
define('_MSG_MARKER_HERE_'          , 'Emplacement exact de votre recherche');
define('_IMG_4INFOS_'               , get_template_directory_uri().'/img/pictos/carte.png');
define('_IMG_OUTIL_COMMUNICATION_'  , get_template_directory_uri().'/img/pictos/outils.png');
define('_IMG_SITE_COLLABO_'         , get_template_directory_uri().'/img/pictos/collaboratif.png');
define('_LOGO_IS_PARTENAIRE_'       , get_template_directory_uri().'/img/logos/logo-rond-plein.png');
define('_LOGO_JOURNEES_PATRIMOINE_'     , get_template_directory_uri().'/img/logos/logo-patrimoine.jpg');
define('_IMG_PICTO_FB_'                 , get_template_directory_uri().'/img/pictos/picto-fb.png');
define('_IMG_PICTO_BOUTIQUE_'                 , get_template_directory_uri().'/img/pictos/shop.png');
define('_IMG_PICTO_BUILDING_'                 , get_template_directory_uri().'/img/pictos/building.png');


define('_IMG_ENTETE_PAGES_',get_template_directory_uri().'/img/fonds/entete-comptoirdiet-standard-simple.jpg');

// ------------------------------------------------
// - MESSAGES
// ------------------------------------------------
define('_MSG_DEVENIR_PRO_','');
define('_MSG_PRESENTATION_DEVENIR_PRO_','');
define('_MSG_CREATE_MAIL_ALERT_','');


// ------------------------------------------------
// - MESSAGES DANS DES EMAILS 
// ------------------------------------------------
define('_MSG_EMAIL_INTRO_PRO_',"Votre compte personnel sur le site vient d'être créé.");
define('_MSG_EMAIL_INTRO_MEMBRE_',"Votre compte personnel sur le site vient d'être créé.");

// -------------------------------------------------
// PUBS
// -------------------------------------------------
define('_6TEM9_PUB_',false);
define('_6TEM9_PUB_CARRE_SINGLE_','');//'[uam_ad id="26205"]');
// ------------------------------------------------
// - CONCEPT
// ------------------------------------------------
define('_CONCEPT_TITLE_','');
 define('_CONCEPT_MSG_',' ');
 //define('_CUSTOM_THEME_DEPOSER_UNE_ANNONCE_','. ');

// -------------------------------------------------
// KEYs
// -------------------------------------------------
//define('_GOOGLE_API_','AIzaSyDjju5GivQaPU2F07id-E5G1492Mi6Ousk&callback=initMap');
define('_GOOGLE_API_','AIzaSyD6y0IM_mCHRR3FAzP0stYSr0q1S5NyWQI');


// -------------------------------------------------
// BOUTIQUE EN LIGNE
// -------------------------------------------------
define('_ACTIVE_ONLINE_STORE_',false);
define('_ACTIVE_MESSAGERIE_',false);

// -------------------------------------------------
// RECAPTCHA
// -------------------------------------------------
define('_RECAPTCHA_PUBLIC_KEY_', '6LfsXfgqAAAAAGMiUqHgRCOsZ8aA3uCl8UjOBleT');//,'6LddPNAUAAAAAJBScOeCQoBMVLXGvk10rnMsNoYL');
define('_RECAPTCHA_SECRET_KEY_', '6LfsXfgqAAAAALIqBx8EO6xayJYWb9SOXqejVBUJ');//'6LddPNAUAAAAALLg0p78ROyH6qD2YtkKJrIh6t1W');




// ---------------------------------
// BRIVE = 29
// ---------------------------------
//$customMaFiche = get_post_meta($tabMesCentres[0]);
$customMaFiche = get_post_meta(29);

//print_r($customMaFiche);
# ----------------------------------------------------
# - RECUPERER LES PARAMETRES DU CENTRE EN QUESTION
# ----------------------------------------------------
global $parametresCentre;
 $parametresCentre = [];

// Clés Stripe retirées (gérées via $parametresCentre / wp-config.php)


$parametresCentre['cp']                     = get_option( 'cp' , "");
$parametresCentre['rue']                    = get_option( 'rue' , "");
$parametresCentre['ville']                  = get_option( 'ville' , "");
$parametresCentre['email']                  = get_option( 'email' , "");
$parametresCentre['rcs']                    = get_option( 'rcs' , "");
$parametresCentre['tvaintracom']            = get_option( 'tvaintracom' , "");
$parametresCentre['naf']                    = get_option( 'naf' , "");
$parametresCentre['siret']                  = get_option( 'siret' , "");
$parametresCentre['basdefacture']           = get_option( 'basdefacture' , "");
$parametresCentre['signatureGerant']        = get_option( 'signatureGerant' , "");
$parametresCentre['stripeModeProduction']   = get_option( 'stripeModeProduction' , "off");
$parametresCentre['stripePublicKey']        = get_option( 'stripePublicKey' , "");
$parametresCentre['stripeSecretKey']        = get_option( 'stripeSecretKey' , "");
$parametresCentre['stripeSecretWebhook']    = get_option( 'stripeSecretWebhook' , "");
$parametresCentre['stripePublicKeyTest']    = get_option( 'stripePublicKeyTest' , "");
$parametresCentre['stripeSecretKeyTest']        = get_option( 'stripeSecretKeyTest' , "");
$parametresCentre['stripeSecretWebhookTest']    = get_option( 'stripeSecretWebhookTest' , "");
$parametresCentre['reservationXDaysBefore'] = get_option( 'reservationXDaysBefore' , "14");
$parametresCentre['planGeneriqueCentre']    = get_option( 'planGeneriqueCentre' , "");
// mails vers gérant
$parametresCentre['mail-RE-G03']    = get_option( 'mail-RE-G03' , "on");
$parametresCentre['mail-WH-G01']    = get_option( 'mail-WH-G01' , "on");
$parametresCentre['mail-EG-G03']    = get_option( 'mail-EG-G03' , "on");
$parametresCentre['mail-WH-G01']    = get_option( 'mail-WH-G02' , "on");
$parametresCentre['mail-WH-G05']    = get_option( 'mail-WH-G05' , "on");
$parametresCentre['mail-WH-G06']    = get_option( 'mail-WH-G06' , "on");
$parametresCentre['mail-WH-G07']    = get_option( 'mail-WH-G07' , "on");
$parametresCentre['mail-EC-G01']    = get_option( 'mail-EC-G01' , "on");
$parametresCentre['mail-EC-G02']    = get_option( 'mail-EC-G02' , "on");
// mails vers client
$parametresCentre['mail-RE-C01']    = get_option( 'mail-RE-C01' , "on");
$parametresCentre['mail-RE-C02']    = get_option( 'mail-RE-C02' , "on");
$parametresCentre['mail-RE-C03']    = get_option( 'mail-RE-C03' , "on");
$parametresCentre['mail-RE-C04']    = get_option( 'mail-RE-C04' , "on");
$parametresCentre['mail-EG-C01']    = get_option( 'mail-EG-C01' , "on");
$parametresCentre['mail-EG-C02']    = get_option( 'mail-EG-C02' , "on");
$parametresCentre['mail-EC-C02']    = get_option( 'mail-EC-C02' , "on");
$parametresCentre['mail-EC-C03']    = get_option( 'mail-EC-C03' , "on");
$parametresCentre['mail-WH-C01']    = get_option( 'mail-WH-C01' , "on");
$parametresCentre['mail-WH-C02']    = get_option( 'mail-WH-C02' , "on");
$parametresCentre['mail-WH-C03']    = get_option( 'mail-WH-C03' , "on");
$parametresCentre['mail-WH-C04']    = get_option( 'mail-WH-C04' , "on");
$parametresCentre['mail-WH-C05']    = get_option( 'mail-WH-C05' , "on");
$parametresCentre['mail-WH-C06']    = get_option( 'mail-WH-C06' , "on");
$parametresCentre['mail-WH-C07']    = get_option( 'mail-WH-C07' , "on");
$parametresCentre['mail-AU-C02']    = get_option( 'mail-AU-C02' , "on");
$parametresCentre['mail-AU-C01']    = get_option( 'mail-AU-C01' , "on");



// -------------------------------------------------
// PARAMETRES DIVERS
// -------------------------------------------------
define('_USE_PROFILE_',false); // définir si on gère un profil d'internaute

global $restrictionLogged;
$restrictionLogged = is_user_logged_in() ? '' : 'data-toggle="modal" data-target="#modal-connexion"';

/**
 * Permet d'ordonnancer les terms d'un post par leur hiérarchie
 *
 * @since    1.0.0
 * @param   array $terms  Tableau contenant des objets terms
 */
function taxonomy_ranks( $terms ) 
{
    // if terms is not array or its empty don't proceed
    if ( ! is_array( $terms ) || empty( $terms ) ) {
        return false;
    }
    $tabTermOrdered = array();

    foreach ( $terms as $term ) 
    {
        if ( $term->parent != 0 )  
        {
            $tabTermOrdered[$term->parent]['child'][] = $term;
        } 
        else 
        {
            // record the parent term
            $tabTermOrdered[$term->term_id]['term'] = $term;
        }
    }
    return $tabTermOrdered;
}

/**
 * Add differents theme supports after the theme has been set
 *
 * @since    1.0.0
 */
function fAddThemeSupport() 
{
    # Translation
    load_theme_textdomain( 'pcn', get_template_directory() . '/languages' );
    load_theme_textdomain( 'conciergerie', get_template_directory() . '/languages' );
    
    
    # custom-header
    $args = array(
        'default-text-color' => '000',
        'header-text'        => true,
        'width'              => 1600,
        'height'             => 700,
        'video'              => true,
        'flex-width'         => true,
        'flex-height'        => true
    );
    add_theme_support( 'custom-header', $args );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' ); 
}

add_action( 'after_setup_theme', 'fAddThemeSupport' );

/**
 * Pas de 404 pour la pagination qui n’existe pas ou plus
 * © Julio Potier BoiteAweb - Modifié par Daniel Roch et correction par Willy
 * ahuaud (ne fonctionnait pas sur la page d’accueil)
 * 
 * @since    1.0.0
 */
function seomix_template_redirect_no_404_pagination() 
{
    //Récupération de la variable "paged"
    $paged = get_query_var( 'paged' );
    $page = get_query_var('page');
    //Si nous sommes sur une page 404 avec une page supérieure à 0
    if ( is_404() && ( $paged || $page ) > 0 ):
        global $wp_rewrite;
        $url = preg_replace( "#$wp_rewrite->pagination_base/$paged(/+)?$#", '',
        $_SERVER['REQUEST_URI'] );
        wp_redirect( $url, 301 );
        die;
    endif;
}
add_action('template_redirect', 'seomix_template_redirect_no_404_pagination' );

/**
 * Change images format crop position
 *
 * @since    1.0.0
 */
function fCustomCropPosition( $payload, $orig_w, $orig_h, $dest_w, $dest_h, $crop )
{

    // Change this to a conditional that decides whether you 
    // want to override the defaults for this image or not.

    if( false )
        return $payload;

    if ( $crop ) {
        // crop the largest possible portion of the original image that we can size to $dest_w x $dest_h
        $aspect_ratio = $orig_w / $orig_h;
        $new_w = min($dest_w, $orig_w);
        $new_h = min($dest_h, $orig_h);

        if ( !$new_w ) {
            $new_w = intval($new_h * $aspect_ratio);
        }

        if ( !$new_h ) {
            $new_h = intval($new_w / $aspect_ratio);
        }

        $size_ratio = max($new_w / $orig_w, $new_h / $orig_h);

        $crop_w = round($new_w / $size_ratio);
        $crop_h = round($new_h / $size_ratio);

        if ( $dest_w == 400 && $dest_h == 260 ) // For format small_landscape_lt
        {
            $s_x = 0;floor( ($orig_w - $crop_w) / 2 );
            $s_y = 0; // [[ formerly ]] ==> floor( ($orig_h - $crop_h) / 2 );
        }
        else
        {
            $s_x = floor( ($orig_w - $crop_w) / 2 );
            $s_y = floor( ($orig_h - $crop_h) / 2 );
        }
    } else {
        // don't crop, just resize using $dest_w x $dest_h as a maximum bounding box
        $crop_w = $orig_w;
        $crop_h = $orig_h;

        $s_x = 0;
        $s_y = 0;

        list( $new_w, $new_h ) = wp_constrain_dimensions( $orig_w, $orig_h, $dest_w, $dest_h );
    }

    // if the resulting image would be the same size or larger we don't want to resize it
    if ( $new_w >= $orig_w && $new_h >= $orig_h )
        return false;

    // the return array matches the parameters to imagecopyresampled()
    // int dst_x, int dst_y, int src_x, int src_y, int dst_w, int dst_h, int src_w, int src_h
    return array( 0, 0, (int) $s_x, (int) $s_y, (int) $new_w, (int) $new_h, (int) $crop_w, (int) $crop_h );

}

add_filter( 'image_resize_dimensions', 'fCustomCropPosition', 10, 6 );


/**
 * Add defer attribute to script call
 *
 * @since    1.0.0
 * @param   string  $tag    Contient l'appel javascript
 * @param   string  $handle     handle du scrpit
 */
// function fAddDeferAttribute( $tag, $handle ) 
// {
//     // add script handles to the array below
//     $tabScripts = array( 'googleApiRecaptcha' );

//     foreach ( $tabScripts as $unScript ) 
//         if ( $unScript === $handle ) 
//             return str_replace( ' src', ' defer src', $tag );
//     return $tag;
// }
// add_filter( 'script_loader_tag', 'fAddDeferAttribute', 11, 2);


/**
 * Add async attribute to script call
 *
 * @since    1.0.0
 * @param   string  $tag    Contient l'appel javascript
 * @param   string  $handle     handle du scrpit
 */
// function fAddAsyncAttribute( $tag, $handle ) 
// {
//     // add script handles to the array below
//     $tabScripts = array( 'googleApiRecaptcha' );

//     foreach ( $tabScripts as $unScript ) 
//         if ( $unScript === $handle ) 
//             return str_replace( ' src', ' async src', $tag );
//     return $tag;
// }
// add_filter( 'script_loader_tag', 'fAddAsyncAttribute', 10, 2);

/**
 * Includes classes need for the theme
 *
 * @since    1.0.0
 */
function fLoadClasses()
{
     require_once  get_template_directory() . '/inc/searchEngine/class/searchEngine.class.php';
    // require_once  get_template_directory() . '/inc/searchEngine/alerte/alertSearchMapEngine.class.php';
    // require_once  get_template_directory() . '/inc/favorite/favorite.class.php';
    // require_once  get_template_directory() . '/inc/report/report.class.php';
    // require_once  get_template_directory() . '/inc/messagerie/messagerie.class.php';
    // require_once  get_template_directory() . '/inc/nouveautes/class_nouveautes.php';
    // require_once  get_template_directory() . '/inc/countJardin/countJardin.class.php';
    require_once  get_template_directory() . '/inc/exportData/utilisateurs.class.php';
    // require_once  get_template_directory() . '/inc/exportData/annonces_jardins.class.php';
    // require_once  get_template_directory() . '/inc/exportData/annonces_jardiniers.class.php';
    // require_once  get_template_directory() . '/inc/exportData/annonces_graines.class.php';
    // require_once  get_template_directory() . '/inc/exportData/factures.class.php';
    // require_once  get_template_directory() . '/inc/messagerie/messagerie.class.php';
    // // require_once  get_template_directory() . '/inc/googleReCaptcha/googleReCaptcha.class.php';

    // $googleReCaptcha = new googleReCaptcha();
     // $favoriteJardin = new favoriteManager( 'annonce-jardin');
     // $favoriteJardinier = new favoriteManager( 'annonce-jardinier');
     // $reportManager = new reportManager();
     // $countJardin = new countJardin();
}

add_action( 'init', 'fLoadClasses' );

/**
 * Includes classes need for the theme
 *
 * @since    1.0.0
 */
function fLoadClassesPrimary()
{
    //require_once  get_template_directory() . '/inc/boutique/boutique.class.php';
}
add_action( 'widgets_init', 'fLoadClassesPrimary' );

/**
 * Register sidebars
 *
 * @since    1.0.0
 */
function fRegisterSidebars() 
{
    // register_sidebar( array(
    //     'name' => 'Blog - Colonne latérale',
    //     'id' => 'blog-sidebar',
    //     'description' => 'Widgets de la colonne latérale du blog',
    //     'before_widget' => '',
    //     'after_widget' => '',
    //     'before_title' => '',
    //     'after_title' => '',
    // ) );
    // register_sidebar( array(
    //     'name' => 'Site - Colonne latérale',
    //     'id' => 'site-sidebar',
    //     'description' => 'Widgets de la colonne latérale du site',
    //     'before_widget' => '',
    //     'after_widget' => '',
    //     'before_title' => '',
    //     'after_title' => '',
    // ) ); 
    // register_sidebar( array(
    //     'name' => 'Fiches pratiques - Colonne latérale',
    //     'id' => 'fiches-sidebar',
    //     'description' => 'Widgets de la colonne latérale des fiches pratiques',
    //     'before_widget' => '',
    //     'after_widget' => '',
    //     'before_title' => '',
    //     'after_title' => '',
    // ) );           
}

add_action( 'widgets_init', 'fRegisterSidebars' );

/**
 * Unregister widgets
 *
 * @since    1.0.0
 */
function fSuppressionWidgetDefaut() 
{
    unregister_widget('WP_Widget_Pages');
    unregister_widget('WP_Widget_Archives');
    unregister_widget('WP_Widget_Links');
    unregister_widget('WP_Widget_Meta');
    unregister_widget('WP_Widget_Search');
    unregister_widget('WP_Widget_Text');
    unregister_widget('WP_Widget_Categories');
    unregister_widget('WP_Widget_Recent_Posts');
    unregister_widget('WP_Widget_Recent_Comments');
    unregister_widget('WP_Widget_RSS');
    unregister_widget('WP_Widget_Tag_Cloud');
    unregister_widget('WP_Nav_Menu_Widget');
    unregister_widget('Twenty_Eleven_Ephemera_Widget');
    unregister_widget('WP_Widget_gform');
    unregister_widget('WP_Widget_wysija');
    unregister_widget('WP_Widget_Calendar');              
    unregister_widget('PLL_WIDGET_CALENDAR');
    unregister_widget('PLL_Widget_Languages'); 
    unregister_widget('Google_Analytics_Async_Frontend_Widget');
    unregister_widget('\MailPoet\Form\Widget');
}

add_action( 'widgets_init', 'fSuppressionWidgetDefaut', 11 );

/**
 * Define scripts and css styles used in the theme
 *
 * @since    1.0.0
 */
/*
function fRegisterGeneral() 
{
    wp_register_script( 'google-maps', 'https://maps.googleapis.com/maps/api/js?key='._GOOGLE_API_.'&libraries=places', array( 'jquery' ), '', true );
    
    wp_deregister_script('jquery');
    wp_register_script( 'jquery', get_template_directory_uri() . '/js/jquery-3.1.1.min.js' );
    wp_enqueue_script( 'jquery');

    wp_register_script( 'tether', get_template_directory_uri() . '/js/tether.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'tether' );

    wp_register_script( 'bootstrap', get_template_directory_uri() . '/js/bootstrap.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'bootstrap' );

    wp_register_script( 'mdb', get_template_directory_uri() . '/js/mdb.min.js', array( 'jquery', 'bootstrap' ), '', true );
    wp_enqueue_script( 'mdb' );

    wp_register_script( 'wow', get_template_directory_uri() . '/custom/wow.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'wow' );

    wp_register_script( 'googleApiRecaptcha', 'https://www.google.com/recaptcha/api.js?render=explicit', array( 'jquery' ), '1.0.5', true );
    wp_enqueue_script( 'googleApiRecaptcha' );

    if ( !is_user_logged_in() )
    {
        wp_register_script( 'recaptcha', "https://www.google.com/recaptcha/api.js" );
        wp_enqueue_script( 'recaptcha' );
    }
    
    wp_register_script( 'jquery-validate', get_template_directory_uri() . '/js/jqueryValidate/jquery.validate.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'jquery-validate' );

    wp_register_script( 'jquery-validate-lang', get_template_directory_uri() . '/js/jqueryValidate/localization/messages_' . explode('_', get_locale())[0] . '.min.js', array( 'jquery', 'jquery-validate' ), '', true );
    wp_enqueue_script( 'jquery-validate-lang' );

    wp_register_script( 'jquery-validate-lang-extend', get_template_directory_uri() . '/js/jqueryValidate/jqueryValidate.localizationExtend/messages_' . explode('_', get_locale())[0] . '.js', array( 'jquery', 'jquery-validate' ), null, true );
    wp_enqueue_script( 'jquery-validate-lang-extend' );

    wp_register_script( 'jquery-validate-additional-methods', get_template_directory_uri() . '/js/jqueryValidate/additional-methods.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'jquery-validate-additional-methods' );

    wp_register_script( 'jquery-forms', get_template_directory_uri() . '/js/jquery.forms.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'jquery-forms' );
    
    wp_register_style( 'font-awesome', get_template_directory_uri() . '/font/font-awesome-4.7.0/css/font-awesome.min.css' );
    wp_enqueue_style( 'font-awesome' );

    // wp_register_style( 'font-awesome-2', get_template_directory_uri() . '/font/fontawesome-free-5.7.2/css/all.min.css' );
    // wp_enqueue_style( 'font-awesome-2' );


    wp_register_style( 'bootstrap', get_template_directory_uri() . '/css/bootstrap.min.css' );
    wp_enqueue_style( 'bootstrap' );

    wp_register_style( 'mdb', get_template_directory_uri() . '/css/mdb.css', array( 'bootstrap' ), rand(1, 15000)  );
    wp_enqueue_style( 'mdb' );

    wp_register_style( 'google-font', 'https://fonts.googleapis.com/css?family=Open+Sans:400,700' );
    wp_enqueue_style( 'google-font' );

    wp_register_style( 'style', get_template_directory_uri() . '/css/style.css' );
    wp_enqueue_style( 'style' );

    wp_register_script( 'history', get_template_directory_uri(). '/inc/searchEngine/js/jquery.history.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'history' );    

    if ( is_header_video_active() && ( has_header_video() || is_customize_preview() ) ) 
    {
        wp_enqueue_script( 'wp-custom-header' );
        wp_localize_script( 'wp-custom-header', '_wpCustomHeaderSettings', get_header_video_settings() );
    }

    if ( is_single() || is_page() || is_tax( 'dossier-presse', 'presse-ecrite' ) )
    {
        wp_register_script( 'photoGallery', get_template_directory_uri() . '/custom/photoGallery.js', array( 'jquery' ), rand(1, 15000), true );
        wp_enqueue_script( 'photoGallery' );

        wp_register_script( 'photoswipe', get_template_directory_uri() . '/js/photoswipe.min.js', array( 'jquery' ), '', true );
        wp_enqueue_script( 'photoswipe' );

        wp_register_style( 'photoswipe', get_template_directory_uri() . '/css/photoswipe.css' );
        wp_enqueue_style( 'photoswipe' );
    }

    if ( is_tax( 'dossier-presse', 'presse-ecrite' ) )
    {
        wp_enqueue_script( 'jquery-masonry' );
        wp_register_style( 'UltraSimpleGallery', plugins_url() . '/UltraSimpleGallery/css/UltraSimpleGallery.css' );
        wp_enqueue_style( 'UltraSimpleGallery' );
        wp_register_script( 'UltraSimpleGallery', plugins_url() . '/UltraSimpleGallery/js/UltraSimpleGallery.js', array( 'jquery' ), '', true );
        wp_enqueue_script( 'UltraSimpleGallery' );
    }
}

add_action( 'wp_enqueue_scripts', 'fRegisterGeneral' );

//========
 // Define scripts and css styles FRONT
 // * @since    1.0.0
 ///
function fRegisterFront() 
{
    wp_register_script( 'custom-front-js', get_template_directory_uri() . '/custom/6tem9.js', array( 'jquery', 'mdb', 'bootstrap' ), rand(1, 15000), true );
    wp_enqueue_script( 'custom-front-js' );
    wp_localize_script( 'custom-front-js', 'ajaxObject', array( 'urlTheme' => get_template_directory_uri() ) );

    wp_register_style( 'custom-front-css', get_template_directory_uri() . '/custom/style.css', array( 'mdb', 'bootstrap', 'font-awesome' ), rand(0,15000)  );
    wp_enqueue_style( 'custom-front-css' );

    if (       is_post_type_archive('echange-graines') 
            //|| is_post_type_archive('pret-jardin') 
            //|| is_post_type_archive('annonce-jardinier') 
            //|| is_post_type_archive(CPT_Professionnel::fGetSlug()) 
            //|| is_post_type_archive(CPT_POI::fGetSlug()) 
            //|| is_post_type_archive(CPT_Vitrine::fGetSlug()) 
            //|| is_post_type_archive(CPT_Annonce::fGetSlug() ) 
            || is_post_type_archive(CPT_Revendeur::fGetSlug() ) 
            || ( is_singular() && !is_singular('blog') && !is_singular(CPT_ActualitePrivee::fGetSlug() ) ) 
            //&& !is_product() 
        )
    {
        wp_enqueue_script( 'google-maps' );    
    }
}
*/

function jfa_enqueue_google_places() 
{
    $api_key = _GOOGLE_API_;
    
    // On charge l'API Google
    wp_enqueue_script('google-maps-api', 'https://maps.googleapis.com/maps/api/js?key=' . $api_key . '&libraries=places', [], null, false);
    
    // On charge ton JS avec un chemin absolu pour tester
    wp_enqueue_script('jfa-autocomplete', get_template_directory_uri() . '/admin/custom/autocomplete.js', ['google-maps-api'], time(), true);
}
add_action('wp_enqueue_scripts', 'jfa_enqueue_google_places');



function fRegisterGeneral() 
{
    // wp_register_script( 'google-maps', 'https://maps.googleapis.com/maps/api/js?key='._GOOGLE_API_.'&libraries=places', array( 'jquery' ), '', true );

    wp_deregister_script('jquery');
     wp_register_script( 'jquery', get_template_directory_uri() . '/js/jquery-3.1.1.min.js' );
     wp_enqueue_script( 'jquery');

    wp_register_script( 'tether', get_template_directory_uri() . '/js/tether.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'tether' );

     wp_register_script( 'bootstrap', get_template_directory_uri() . '/js/bootstrap.min.js', array( 'jquery' ), '', true );
     wp_enqueue_script( 'bootstrap' );

 
    // -------------------------------------------------------------------
    // - MDB PRO v4
    // -------------------------------------------------------------------
    $mdb_pro_directory = get_template_directory_uri().'/css/mdb';
    wp_enqueue_script( 'jquery', $mdb_pro_directory . '/js/jquery.min.js', array(), '3.3.1', true );
    wp_enqueue_style( 'bootstrap', $mdb_pro_directory . '/css/bootstrap.min.css' );
    // -------------------------------------------------------------------
    // - FIN - MDB PRO v4
    // -------------------------------------------------------------------
    // -------------------------------------------------------------------
    // - MDB PRO v5
    // -------------------------------------------------------------------
    $mdb_pro_directory = get_template_directory_uri().'/css/MDB5';
    
    wp_enqueue_style( 'Font_Awesome', 'https://use.fontawesome.com/releases/v5.6.1/css/all.css' );

    wp_enqueue_style( 'mdb', $mdb_pro_directory . '/css/mdb.min.css' );
    wp_enqueue_style( 'mdb_css', $mdb_pro_directory . '/plugins/css/all.min.css' );
    wp_enqueue_script( 'mdb_js', $mdb_pro_directory . '/js/mdb.umd.min.js', NULL, NULL, true );
    wp_enqueue_script( 'mdb_js_all', $mdb_pro_directory . '/plugins/js/all.min.js' , NULL, NULL, true);

    // -------------------------------------------------------------------
    // - FIN - MDB PRO v5
    // -------------------------------------------------------------------
    
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/web-animations/2.2.2/web-animations.min.js"></script>



<?php   

    wp_register_script( 'wow', get_template_directory_uri() . '/custom/wow.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'wow' );

    wp_register_script( 'jquery-validate', get_template_directory_uri() . '/js/jqueryValidate/jquery.validate.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'jquery-validate' );

if ( explode('_', get_locale())[0] != "en")
{
    wp_register_script( 'jquery-validate-lang', get_template_directory_uri() . '/js/jqueryValidate/localization/messages_' . explode('_', get_locale())[0] . '.min.js', array( 'jquery', 'jquery-validate' ), '', true );
    wp_enqueue_script( 'jquery-validate-lang' );

    wp_register_script( 'jquery-validate-lang-extend', get_template_directory_uri() . '/js/jqueryValidate/jqueryValidate.localizationExtend/messages_' . explode('_', get_locale())[0] . '.js', array( 'jquery', 'jquery-validate' ), null, true );
    wp_enqueue_script( 'jquery-validate-lang-extend' );
}

    wp_register_script( 'jquery-validate-additional-methods', get_template_directory_uri() . '/js/jqueryValidate/additional-methods.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'jquery-validate-additional-methods' );

    wp_register_script( 'jquery-forms', get_template_directory_uri() . '/js/jquery.forms.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'jquery-forms' );
    
    wp_register_style( 'font-awesome', get_template_directory_uri() . '/font/font-awesome-4.7.0/css/font-awesome.min.css' );
    wp_enqueue_style( 'font-awesome' );

    wp_register_style( 'font-awesome-2', get_template_directory_uri() . '/font/fontawesome-free-5.7.2/css/all.min.css' );
    wp_enqueue_style( 'font-awesome-2' );
?>
    <script src="https://kit.fontawesome.com/efc35fd68b.js" crossorigin="anonymous"></script>
<?php

   
    // wp_register_style( 'google-font', 'https://fonts.googleapis.com/css?family=Quicksand:300,500,700&display=swap');//|Montserrat:400,700,800' );
    // wp_enqueue_style( 'google-font' );
    wp_register_style( 'google-font', 'https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');//|Montserrat:400,700,800' );
    wp_enqueue_style( 'google-font' );

    wp_register_style( 'style', get_template_directory_uri() . '/css/style.css' );
    wp_enqueue_style( 'style' );

    wp_register_script( 'history', get_template_directory_uri(). '/inc/searchEngine/js/jquery.history.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'history' );    

    if ( is_header_video_active() && ( has_header_video() || is_customize_preview() ) ) 
    {
        wp_enqueue_script( 'wp-custom-header' );
        wp_localize_script( 'wp-custom-header', '_wpCustomHeaderSettings', get_header_video_settings() );
    }

    if ( is_single() || is_page() || is_tax( 'dossier-presse', 'presse-ecrite' ) )
    {
        wp_register_script( 'photoGallery', get_template_directory_uri() . '/custom/photoGallery.js', array( 'jquery' ), rand(1, 15000), true );
        wp_enqueue_script( 'photoGallery' );

        wp_register_script( 'photoswipe', get_template_directory_uri() . '/js/photoswipe.min.js', array( 'jquery' ), '', true );
        wp_enqueue_script( 'photoswipe' );

        wp_register_style( 'photoswipe', get_template_directory_uri() . '/css/photoswipe.css' );
        wp_enqueue_style( 'photoswipe' );
    }

    if ( is_tax( 'dossier-presse', 'presse-ecrite' ) )
    {
        wp_enqueue_script( 'jquery-masonry' );
        wp_register_style( 'UltraSimpleGallery', plugins_url() . '/UltraSimpleGallery/css/UltraSimpleGallery.css' );
        wp_enqueue_style( 'UltraSimpleGallery' );
        wp_register_script( 'UltraSimpleGallery', plugins_url() . '/UltraSimpleGallery/js/UltraSimpleGallery.js', array( 'jquery' ), '', true );
        wp_enqueue_script( 'UltraSimpleGallery' );
    }


wp_register_script( 'monstripe', get_template_directory_uri() . '/stripe-php/init.php', array( 'jquery' ), '', true );
        wp_enqueue_script( 'monstripe' );

}

add_action( 'wp_enqueue_scripts', 'fRegisterGeneral' );

/**
 * Define scripts and css styles FRONT
 *
 * @since    1.0.0
 */
function fRegisterFront() 
{
    wp_register_script( 'custom-front-js', get_template_directory_uri() . '/custom/6tem9.js', array( 'jquery', 'mdb', 'bootstrap' ), rand(1, 15000), true );
    wp_enqueue_script( 'custom-front-js' );
    wp_localize_script( 'custom-front-js', 'ajaxObject', array( 'urlTheme' => get_template_directory_uri() ) );

    wp_register_style( 'custom-front-css', get_template_directory_uri() . '/custom/style.css', array( 'mdb', 'bootstrap', 'font-awesome' ), rand(0,15000)  );
    wp_enqueue_style( 'custom-front-css' );

    
    
}

/**
 * Define scripts and css styles admin WordPress
 *
 * @since    1.0.0
 */
function fRegisterAdminWp() 
{
    wp_register_style( 'adminCss', get_template_directory_uri() . '/custom/css/admin.css' );
    wp_enqueue_style( 'adminCss' );

    // wp_register_script( 'google-maps', 'https://maps.googleapis.com/maps/api/js?key='._GOOGLE_API_.'&libraries=places', array( 'jquery' ), '', true );
    // wp_enqueue_script( 'google-maps' );
}

add_action( 'admin_enqueue_scripts', 'fRegisterAdminWp' );

/**
 * Define scripts and css styles used in personal space
 *
 * @since    1.0.0
 */
function fRegisterAdminFront()
{

    //wp_register_script( 'custom-js-admin-front', get_template_directory_uri() . '/admin/custom/6tem9.js', array( 'jquery', 'bootstrap', 'mdb' ), rand(0,1500), true );
    wp_register_script( 'custom-js-admin-front', get_bloginfo( 'template_directory' ) . '/admin/custom/6tem9.js', array( 'jquery' ,'mdb_js','mdb_js_all' ), rand(0,1500), true );
     
    wp_enqueue_script( 'custom-js-admin-front' );
    wp_localize_script( 'custom-js-admin-front', 'objectCustomJsAdmin', array( 'ajaxDir' => get_template_directory_uri().'/admin/ajax/' ) );

     wp_register_style( 'custom-private-css', get_template_directory_uri() . '/admin/custom/style.css'  );
    wp_enqueue_style( 'custom-private-css' );
}

/**
 * Edit WordPress embed result
 *
 * @since    1.0.0
 * @param   string $html
 * @param   string $url
 * @param   array $args 
 */
function fEditReturnEmbed( $html, $url, $args )
{
    if ( isset($args['type']) && $args['type'] == 'carouselHome' )
        $html = str_replace("?feature=oembed", "?feature=oembed&autoplay=1&loop=1", $html);
    
    return str_replace("?feature=oembed", "?feature=oembed&autoplay=1&loop=1&controls=0&showinfo=0", $html);
}

add_filter( 'oembed_result','fEditReturnEmbed', 10, 3 );


# =======================================================================================================================================
# PAGINATION MDB

/**
 * fPagination($url, $tabArgs['param'], $tabArgs['total'], $tabArgs['current'] [, $tabArgs['adj']]) appelée à chaque affichage de la pagination
 * 
 * @since   1.0.0
 * @param   string $url URL ou nom de la page appelant la fonction, ex: 'index.php' ou 'http://example.com/'
 * @param   string $tabArgs['param'] Paramètre à ajouter à l'URL, ex: '?page=' ou '&amp;p='
 * @param   int $tabArgs['total'] Nombre total de pages
 * @param   int $tabArgs['current'] Numéro de la page courante
 * @param   int $tabArgs['adj'] Nombre de numéros de chaque côté du numéro de la page courante (défaut : 3) (facultatif)
 * @return  string $pagination
 */
if ( !function_exists('fPaginationMDB') )
{
    function fPaginationMDB( $tabArgs )
    {

        $tabArgs['url'] = isset($tabArgs['url']) ? $tabArgs['url'] : '';
        $tabArgs['param'] = isset($tabArgs['param']) ? $tabArgs['param'] : '';
        $tabArgs['total'] = isset($tabArgs['total']) ? $tabArgs['total'] : '';
        $tabArgs['current'] = isset($tabArgs['current']) ? $tabArgs['current'] : '';
        $tabArgs['adj'] = isset($tabArgs['adj']) ? $tabArgs['adj'] : 3;
        $tabArgs['paramPers'] = isset($tabArgs['paramPers']) ? $tabArgs['paramPers'] : '';
        $tabArgs['fullMobile'] = isset($tabArgs['fullMobile']) ? $tabArgs['fullMobile'] : false;
        $tabArgs['mode'] = isset($tabArgs['mode']) ? $tabArgs['mode'] : 'classic';
        $tabArgs['listClass'] = isset($tabArgs['listClass']) ? $tabArgs['listClass'] : '';

         // echo "$tabArgs['url'], $tabArgs['param'], $tabArgs['total'], $tabArgs['current']";
        # Déclaration des variables 
        $first = 1; // numéro de la première page
        $prev = $tabArgs['current'] - 1; // numéro de la page précédente
        $next = $tabArgs['current'] + 1; // numéro de la page suivante
        $n2l = $tabArgs['total'] - 1; // numéro de l'avant-dernière page (n2l = next to last)
        $last = $tabArgs['total']; // numéro de la dernière page

        # Initialisation : s'il n'y a pas au moins deux pages, l'affichage reste vide 
        $pagination = '';

        # Sinon ... 
        if ($tabArgs['total'] > 1)
        {

            $hrefFirst = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$first}/{$tabArgs['paramPers']}\"" : "";
            $hrefLast = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$last}/{$tabArgs['paramPers']}\"" : "";
            $hrefNext = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$next}/{$tabArgs['paramPers']}\"" : "";
            $hrefPrev = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$prev}/{$tabArgs['paramPers']}\"" : "";
            $hrefN2l = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$n2l}{$tabArgs['paramPers']}\"" : "";
            $hrefCurrentPage1 = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}1{$tabArgs['paramPers']}\"" : "";
            $hrefCurrentPage2 = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}2{$tabArgs['paramPers']}\"" : "";

            # -----------------------------------------------------------------------------------
            # Pagination sur smartphone

            // $classSmartphone = $tabArgs['fullMobile'] ? '' : ' pagination-lg visible-xs';
            // $classSmartphone = $tabArgs['fullMobile'] ? '' : ' visible-xs hidden-sm hidden-md hidden-lg ';


            // $pagination .= "<div id=\"systemePaginationSmartphone\" class=\"pagination{$classSmartphone} btn-group mt-0 mb-3\" role=\"group\">\n";

            // # Affichage du bouton [début] et [précédent]
            // if ($tabArgs['current'] == $first) // la page courante est supérieure à 2, le bouton renvoit sur la page dont le numéro est immédiatement inférieur
            // {
            //     $pagination .= "<a " . $hrefFirst . " class='disabled page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='1'><i class='fa fa-angle-double-left'></i></a>";
            //     $pagination .= "<a " . $hrefPrev . " class='disabled page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$prev}'><i class='fa fa-angle-left'></i></a>";
            // }
            // else // dans tous les autres, cas la page est 1 : désactivation du bouton [précédent]
            // {
            //     $pagination .= "<a " . $hrefFirst . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='1'><i class='fa fa-angle-double-left'></i></a>";
            //     $pagination .= "<a " . $hrefPrev . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$prev}'><i class='fa fa-chevron-left'></i><span class='sr-only'>Précédent</span></a>";
            // }

            // # Page courante
            // $onChange = $tabArgs['mode'] == 'classic' ? '' : " onchange='location = this.options[this.selectedIndex].value;'";
            // $pagination .= "<div class='btn-group' role='group'>";
            // // $pagination .= "<a href=\"#\" class='page-link waves-effect dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>Page ".$tabArgs['current']."  <span class='caret'></span></a>";
            // $pagination .= "<div id=\"selectPagePagination\" class='btn-group role='menu' {$onChange}>";
            //  $pagination .= "<a class='page-link waves-effect dropdown-toggle' id='dropdownMobile' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>Page ".$tabArgs['current']."</a>";
            // $pagination .= "<div class='dropdown-menu dropdown' aria-labelledby='dropdownMobile'>";
            // for ($i = 1; $i<=$tabArgs['total']; $i++)
            // {
            //     $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$i}/{$tabArgs['paramPers']}\"" : "";
            //     $pagination .=  "<a " . $hrefCurrent . " " . selected( $i, $tabArgs['current'], false ) . " class='dropdown-item' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}'>Page ".$i."</a>";
            // }
            // $pagination .= "</div>";         
            // $pagination .= "</div>";         
            // $pagination .= "</div>\n";

            // # Affichage du bouton [suivant] et [fin]
            // if ($tabArgs['current'] == $last)
            // {
            //     $pagination .= "<a " . $hrefNext . " data-birdseye-role='change-page' data-birdseye-pagenumber='{$next}' class=\"inactive disabled page-link waves-effect\"><i class='fa fa-angle-right'></i></a>\n";
            //     $pagination .= "<a " . $hrefLast . " data-birdseye-role='change-page' data-birdseye-pagenumber='{$tabArgs['total']}' class=\"inactive disabled page-link waves-effect\" ><i class='fa fa-angle-double-right'></i></a>\n";
            // }
            // else
            // {
            //     $pagination .= "<a " . $hrefNext . " data-birdseye-role='change-page' data-birdseye-pagenumber='{$next}' class='page-link waves-effect' aria-label='Next'><i class='fa fa-chevron-right'></i><span class='sr-only'>Next</span></a>\n";
            //     $pagination .= "<a " . $hrefLast . " data-birdseye-role='change-page' data-birdseye-pagenumber='{$tabArgs['total']}' class=\"page-link waves-effect\"><i class='fa fa-angle-double-right'></i></a>\n";
            // }

            // $pagination .= "</div>";

            // $pagination .= "<div class='spacer'></div>";

            # -----------------------------------------------------------------------------------
            # Pagination sur tablette et pc

            if ( !$tabArgs['fullMobile'] )
            {

                #  Concaténation du <div> d'ouverture à $pagination 
                $pagination .= "<nav>";
                $pagination .= "<ul class='pagination " . $tabArgs['listClass'] . "'>\n";

                # Affichage du bouton [précédent] 
                if ($tabArgs['current'] == 2) // la page courante est la 2, le bouton renvoit donc sur la page 1, remarquez qu'il est inutile de mettre ?p=1
                    $pagination .= "<li class='page-item'><a " . $hrefPrev . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='1' ><i class='fa fa-chevron-left'></i><span class='sr-only'>Previous</span></a></li>";
                elseif ($tabArgs['current'] > 2) // la page courante est supérieure à 2, le bouton renvoit sur la page dont le numéro est immédiatement inférieur
                    $pagination .= "<li class='page-item'><a " . $hrefPrev . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$prev}' ><i class='fa fa-chevron-left'></i><span class='sr-only'>Previous</span></a></li>";
                // else // dans tous les autres, cas la page est 1 : désactivation du bouton [précédent]
                //     $pagination .= "<li class='page-item disabled'><a " . $href . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' ><i class='fa fa-chevron-left'></i><span class='sr-only'>Previous</span></a></li>";

                /* 
                Début affichage des pages, l'exemple reprend le cas de 3 numéros de pages adjacents (par défaut) de chaque côté du numéro courant
                - CAS 1 : il y a au plus 12 pages, insuffisant pour faire une troncature
                - CAS 2 : il y a au moins 13 pages, on effectue la troncature pour afficher 11 numéros de pages au total
                */

                # CAS 1 
                if ($tabArgs['total'] < 7 + ($tabArgs['adj'] * 2))
                {
                    $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}1{$tabArgs['paramPers']}\"" : "";

                    # Ajout de la page 1 : on la traite en dehors de la boucle pour n'avoir que index.php au lieu de index.php?p=1 et ainsi éviter le duplicate content 
                    $pagination .= ($tabArgs['current'] == 1) ? "<li class='page-item active disabled hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect'>1</a></li>" : "<li class='page-item'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >1</a></li>"; // Opérateur ternaire : (condition) ? 'valeur si vrai' : 'valeur si fausse'

                    #  Pour les pages restantes on utilise une boucle for 
                    for ($i = 2; $i<=$tabArgs['total']; $i++)
                    {
                        $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$i}/{$tabArgs['paramPers']}\"" : "";

                        if ($i == $tabArgs['current']) // Le numéro de la page courante est mis en évidence (cf fichier CSS)
                        $pagination .= "<li class='page-item active disabled hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >{$i}</a></li>";
                        else // Les autres sont affichés normalement
                        $pagination .= "<li class='page-item hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >{$i}</a></li>";
                    }
                }

                #  CAS 2 : au moins 13 pages, troncature 
                else
                {
                    /*
                    Troncature 1 : on se situe dans la partie proche des premières pages, on tronque donc la fin de la pagination.
                    l'affichage sera de neuf numéros de pages à gauche ... deux à droite (cf figure 1)
                    */
                    if ($tabArgs['current'] < 2 + ($tabArgs['adj'] * 2))
                    {
                        $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}1{$tabArgs['paramPers']}\"" : "";

                        #  Affichage du numéro de page 1 
                        $pagination .= ($tabArgs['current'] == 1) ? "<li class='page-item active disabled hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='1' >1</a></li>" : "<li class='page-item'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='1' >1</a></li>";

                        #  puis des huit autres suivants 
                        for ($i = 2; $i < 4 + ($tabArgs['adj'] * 2); $i++)
                        {
                            $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$i}/{$tabArgs['paramPers']}\"" : "";
                            if ($i == $tabArgs['current'])
                                $pagination .= "<li class='page-item active disabled hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >{$i}</a></li>";
                            else
                                $pagination .= "<li class='page-item hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >{$i}</a></li>";
                        }

                        #  ... pour marquer la troncature 
                        $pagination .= "<li class='page-item disabled hidden-xs' ><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' > ... </a></li>";

                        #  et enfin les deux derniers numéros 
                        $pagination .= "<li class='page-item hidden-xs'><a " . $hrefN2l . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$n2l}' >{$n2l}</a></li>";
                        $pagination .= "<li class='page-item'><a " . $hrefLast . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$tabArgs['total']}' >{$tabArgs['total']}</a></li>";
                    }

                    /*
                    Troncature 2 : on se situe dans la partie centrale de notre pagination, on tronque donc le début et la fin de la pagination.
                    l'affichage sera deux numéros de pages à gauche ... sept au centre ... deux à droite (cf figure 2)
                    */
                    elseif ( (($tabArgs['adj'] * 2) + 1 < $tabArgs['current']) && ($tabArgs['current'] < $tabArgs['total'] - ($tabArgs['adj'] * 2)) )
                    {
                        #  Affichage des numéros 1 et 2 
                        
                        $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$i}/{$tabArgs['paramPers']}\"" : "";
                        $pagination .= "<li class='page-item hidden-xs'><a " . $hrefCurrentPage1 . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='1' >1</a></li>";
                        $pagination .= "<li class='page-item hidden-xs'><a " . $hrefCurrentPage2 . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='2' >2</a></li>";

                        $pagination .= "<li class='page-item disabled hidden-xs' ><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' href=\"#\"> ... </a></li>";

                        #  les septs du milieu : les trois précédents la page courante, la page courante, puis les trois lui succédant 
                        for ($i = $tabArgs['current'] - $tabArgs['adj']; $i <= $tabArgs['current'] + $tabArgs['adj']; $i++)
                        {
                            $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$i}/{$tabArgs['paramPers']}\"" : "";

                            if ($i == $tabArgs['current'])
                                $pagination .= "<li class='page-item active hidden-xs disabled'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >{$i}</a></li>";
                            else
                                $pagination .= "<li class='page-item hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >{$i}</a></li>";
                        }

                        $pagination .= "<li class='page-item disabled hidden-xs' ><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' href=\"#\"> ... </a></li>";

                        #  et les deux derniers numéros 
                        $pagination .= "<li class='page-item hidden-xs'><a " . $hrefN2l . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$n2l}' >{$n2l}</a></li>";
                        $pagination .= "<li class='page-item'><a " . $hrefLast . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$tabArgs['total']}' >{$tabArgs['total']}</a></li>";
                    }

                    /*
                    Troncature 3 : on se situe dans la partie de droite, on tronque donc le début de la pagination.
                    l'affichage sera deux numéros de pages à gauche ... neuf à droite (cf figure 3)
                    */
                    else
                    {
                        #  Affichage des numéros 1 et 2 
                        $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$i}/{$tabArgs['paramPers']}\"" : "";                        
                        $pagination .= "<li class='page-item hidden-xs'><a " . $hrefCurrentPage1 . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='1' >1</a></li>";
                        $pagination .= "<li class='page-item hidden-xs'><a " . $hrefCurrentPage2 . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='2' >2</a></li>";

                        $pagination .= "<li class='page-item disabled hidden-xs' ><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' href=\"#\"> ... </a></li>";

                        #  puis des neufs dernières 
                        for ($i = $tabArgs['total'] - (2 + ($tabArgs['adj'] * 2)); $i <= $tabArgs['total']; $i++)
                        {
                            $hrefCurrent = $tabArgs['mode'] == 'classic' ? "href=\"{$tabArgs['url']}{$tabArgs['param']}{$i}/{$tabArgs['paramPers']}\"" : "";                        
                            if ($i == $tabArgs['current'])
                                $pagination .= "<li class='page-item active disabled hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >{$i}</a></li>";
                            else
                                $pagination .= "<li class='page-item hidden-xs'><a " . $hrefCurrent . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$i}' >{$i}</a></li>";
                        }
                    }
                }

                # Affichage du bouton [suivant] 
                if ($tabArgs['current'] != $tabArgs['total'])
                    $pagination .= "<li class='page-item'><a " . $hrefNext . " class='page-link waves-effect' data-birdseye-role='change-page' data-birdseye-pagenumber='{$next}' ><i class='fa fa-chevron-right'></i><span class='sr-only'>Next</span></a></li>\n";

                # </div> de fermeture 
                $pagination .= "</ul>";
                $pagination .= "</nav>\n";   
            }
        }
        
        #  Fin de la fonction, renvoi de $pagination 
        return ($pagination);
    }
}

/**
 * Show the list of comments
 * 
 * @since    1.0.0
 * @param   object $comment     WordPress comment object
 * @param   string $args
 * @param   string $depth
 */ 
function fCommentList( $comment, $args, $depth ) 
{
    $GLOBALS['comment'] = $comment;
    extract($args, EXTR_SKIP);
    
    $max_depth = get_option('thread_comments_depth');
    //add max_depth to the array and give it the value from above and set the depth to 1

    if ( isset($comment->user_id) && $comment->user_id != '' && $comment->user_id != 0 )
    {                        
        $user = new WP_User($comment->user_id);
        $firstname = $user->first_name;
    }
    else
    {
        $firstname = $comment->comment_author;
    }

    $avatar = fGetUserAvatar($comment->user_id, 'avatar-fluid', $comment->comment_author[0], $comment->comment_author_email,  $firstname);
    $rate = get_comment_meta( $comment->comment_ID, 'rate', true );
    $city = get_comment_meta( $comment->comment_ID, 'city', true );

    $htmlCity = $city != '' ? '&nbsp;|&nbsp;<i class="fa fa-map-marker"></i>&nbsp;' . $city : '';
?>

    <div id="div-comment-<?php comment_ID() ?>" <?php comment_class( empty( $args['has_children'] ) ? 'row mb-2 ml-4 wow fadeIn' : 'row mb-2 parent wow fadeIn' ) ?> data-wow-delay="0.2s">
        <div class="col-3 col-md-2">
            <div class="avatar">
                <?php echo $avatar; ?>
            </div>
        </div>
        <div class="col-9 col-md-10">
            <div class="<?php echo $comment->comment_author_email != get_bloginfo( 'admin_email' ) ? 'comment-b' : 'comment-pcn'; ?> p-1">
                <p class="bloc-title">
<?php
                    echo $firstname;
?>
                    <?php // comment_reply_link( array_merge( $args, array( 'add_below' => $add_below, 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); ?>
                    <small class="text-muted text-uppercase">|&nbsp;<i class="fa fa-clock-o"></i> le <?php echo date_i18n( 'd/m/Y', strtotime( $comment->comment_date ) ); ?><?php echo $htmlCity; ?></small>
                </p>
<?php
                if ( $rate != '' )
                {
?>            
                    <div class="orange-text mb-1 wow fadeIn">
<?php
                        for ( $i = 1; $i <= 5; $i++ )
                        {
?>            
                            <i class="<?php echo $rate >= $i ? 'fas fa-star' : 'far fa-star'; ?>"> </i>
<?php
                        }
?>                    
                    </div>  
<?php
                }
?>            
                <?php comment_text(); ?>
            </div>
        </div>
    </div>

<?php
}

/**
 * Prepend text before each comment content
 * 
 * @since    1.0.0
 * @param   string $commentText Comment content
 * @return  string 
 */ 
function fBeforeCommentText( $commentText, $comment )
{
    $retour = '<i class="fa fa-quote-left"></i> ' . $commentText;

    if ( !$comment->comment_approved )
        $retour .= '&nbsp;<em>(Ce commentaire est en cours d\'approbation)</em>';

    return $retour;
}

add_filter( 'comment_text', 'fBeforeCommentText', 10, 2 );

# =======================================================================================================================================
# Gravatar

if ( !function_exists('fValidateGravatar') )
{
    /**
     * Check if a user have an associated avatar
     * 
     * @since   1.0.0
     * @param   string $email - E-mail for the gravatar
     * @return  boolean $hasValidAvatar
     */    
    function fValidateGravatar( $email ) 
    {
        // Craft a potential url and test its headers
        $hash = md5(strtolower(trim($email)));
        $uri = 'http://www.gravatar.com/avatar/' . $hash . '?d=404';
        $headers = @get_headers($uri);

        if (!preg_match("|200|", $headers[0]))
            $hasValidAvatar = FALSE;
        else
            $hasValidAvatar = TRUE;

        return $hasValidAvatar;
    }
}

/**
 * Set color for default user avatar
 * 
 * @since    1.0.0
 * @param    int $user_id ID of the user
 */
function fSetDefaultColorUserAvatar( $userId ) 
{
    $arrayDefaultColors = array('red', 'pink', 'purple', 'indigo', 'blue', 'cyan', 'teal', 'green', 'lime', 'yellow', 'orange', 'brown', 'grey');
    $userDefaultColor = $arrayDefaultColors[array_rand($arrayDefaultColors)];
    update_user_meta( $userId, 'avatarColor', $userDefaultColor );
}
add_action( 'user_register', 'fSetDefaultColorUserAvatar', 10, 1 );

/**
 * Get a user avatar
 * 
 * @since   1.0.0
 * @param   string  $userId     ID of the user
 * @param   string  $classAvatar     list of CSS class
 * @param   string  $customLetter     Letter to display for default avatar
 * @param   string  $email    Email of the user
 * @return  sting $userAvatar
 */
function fGetUserAvatar( $userId, $classAvatar='', $customLetter='U', $email='', $firstname='' )
{    
    $communicantInfo = get_user_by( 'ID', $userId ); 
    $userEmail = $communicantInfo != '' ? $communicantInfo->data->user_email : $email;
    $firstname = $firstname != '' ? $firstname : get_user_meta( $userId, 'first_name', true );
    $alt = $firstname != '' ? ' alt= ' . $firstname : '';

    # If the user have defined an avatar in his profile
    $imgURL = get_user_meta($userId, 'user_avatar', true);
    if ( $imgURL != '' )
    {
        $imgURL = ( is_ssl() && strpos($imgURL, 'https' ) === false ) ? str_replace('http', 'https', $imgURL) : $imgURL;
        $userAvatar = '<img' . $alt . ' src="' . esc_url( $imgURL ) . '" class="img-responsive img-thumbnail rounded-circle ' . $classAvatar . '"/>';
    }
    # If facebook connect
    else if ( $fbId = get_user_meta( $userId, '_fb_user_id', true ) )
    {
        $fbUrl = 'https://graph.facebook.com/' . $fbId . '/picture?width=150&height=150';
        $userAvatar = "<img" . $alt . " src='{$fbUrl}' class='img-responsive img-thumbnail rounded-circle {$classAvatar}' />";        
    }
    # If google connect
    else if ( $googleSrc = get_user_meta($userId, 'google_profile_picture', true)  )
    {
        $userAvatar = "<img" . $alt . " src='{$googleSrc}' class='img-responsive img-thumbnail rounded-circle {$classAvatar}' />";        
    }
    # If the user have a gravatar linked to his e-mail
    else if ( fValidateGravatar($userEmail) )
    {   
        $idOrEmail = $userId != 0 ? $userId : $userEmail;

        $userAvatar = '<img' . $alt . ' src="' . get_avatar_url( $idOrEmail ) . '" class="img-responsive img-thumbnail rounded-circle ' . $classAvatar . '"/>';
    }
    else
    {
        $urlAvatar = get_template_directory_uri() . '/img/avatarDefault.jpg';

        $userAvatar = '<img' . $alt . ' src="' . $urlAvatar . '" class="img-responsive img-thumbnail rounded-circle ' . $classAvatar . '"/>';
    }
    // else 
    // {
        // $arrayDefaultColors = array('red', 'pink', 'purple', 'indigo', 'blue', 'cyan', 'teal', 'green', 'lime', 'yellow', 'orange', 'brown', 'grey');
        // $userDefaultColor = get_user_meta( $userId, 'avatarColor', true );

        // if ( $userDefaultColor == '' )
        // {
        //     $userDefaultColor = $arrayDefaultColors[array_rand($arrayDefaultColors)];
        //     update_user_meta( $userId, 'avatarColor', $userDefaultColor );
        // }

        // $gender = get_user_meta( $userId, 'civilite', true );
        // $urlAvatar = $gender > 2 ? get_template_directory_uri() . '/img/avatarMan.png' : get_template_directory_uri() . '/img/avatarWoman.png';
        // $userAvatar = '<img src="' . $urlAvatar . '" class="img-responsive img-thumbnail rounded-circle ' . $classAvatar . '"/>';

        // $userAvatar = '<span class="avatar-placeholder avatarUser ' . $userDefaultColor . ' ' . $classAvatar . '">';
        // if ( $communicantInfo != '' )
        //     $userAvatar .= strtoupper($communicantInfo->data->display_name[0]);
        // else 
        //     $userAvatar .= $customLetter;
        // $userAvatar .= '</span>';
    // }

    return $userAvatar;
}

/**
 * Transform a date to text
 * 
 * @since    1.0.0
 * @param    string  $date   the date to transform
 * @return  array $tabReturnedDate
 */

function fDateToTextMessaging( $date, $dateFormat = '%e %B %Y' )
{
    # Set locale to french
    setlocale(LC_TIME, "fr_FR");

    # Convert the date to timestamp
    $timestamp = strtotime($date);

    # Get the current date to compare
    $today = new DateTime(); // This object represents current date/time
    $today->setTime( 0, 0, 0 ); // reset time part, to prevent partial comparison

    # Transform the timestamp to date object
    $matchDate = new DateTime();
    $matchDate->setTimestamp($timestamp);
    $matchDate->setTime( 0, 0, 0 ); // reset time part, to prevent partial comparison

    # Get the difference between today and the date in param
    $diff = $today->diff( $matchDate );
    $diffDays = (integer)$diff->format( "%R%a" ); // Extract days count in interval

    $tabReturnedDate = array();

    switch( $diffDays ) 
    {
        case 0:
            $tabReturnedDate['date'] = 'Aujourd\'hui';
            break;
        case -1:
            $tabReturnedDate['date'] = 'Hier';
            break;
        default:
            $tabReturnedDate['date'] = utf8_encode(strftime($dateFormat, $timestamp));  
            break;
    }

    $tabReturnedDate['time'] = ' <i class="fa fa-clock-o"></i> ' . date('H:i', $timestamp);

    return $tabReturnedDate;
}

/**
 * Transform a date to time between today and this date
 * 
 * @since    1.0.0
 * @param    string  $date   the date to transform
 * @param    string  $full   show all the intervals of time (2 years, 3 months, 2 days, 20 minutes, 3 seconds) or just the main interval (2 years)
 * @return  string 
 */
function fDateToTextTimeAgo($date, $full = false) 
{
    $now = new DateTime;
    $ago = new DateTime($date);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'an',
        'm' => 'mois',
        'w' => 'semaine',
        'd' => 'jour',
        'h' => 'heure',
        'i' => 'minute',
        's' => 'seconde',
    );
    foreach ($string as $k => &$v) 
    {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) : '&agrave; l\'instant';
}

/**
 * Check if a user profile is fully completed
 * 
 * @since    1.0.0
 * @param    string  $date   the date to transform
 * @param    string  $full   show all the intervals of time (2 years, 3 months, 2 days, 20 minutes, 3 seconds) or just the main interval (2 years)
 * @return  string 
 */
function fIsProfileCompleted( $userID )
{
    $civilite = get_user_meta( $userID, 'civilite', true );
    $firstname = get_user_meta( $userID, 'first_name', true );
    $lastname = get_user_meta( $userID, 'last_name', true );
    $postalCode = get_user_meta( $userID, 'billing_postcode', true );
    $city = get_user_meta( $userID, 'billing_city', true );
    $country = get_user_meta( $userID, 'billing_country', true );
    $phone = get_user_meta( $userID, 'telephone', true );

    return $civilite != '' && $firstname != '' && $lastname != '' && $postalCode != '' && $city != '' && $country != '' && $phone != '';
}

/**
 * Send an e-mail to a comment author when his comment is aproved
 * 
 * @since    1.0.0
 * @param    string  $newStatus   the new status of the comment
 * @param    string  $oldStatus   the old status of the comment
 * @param    string  $comment     the comment data object
 * @return  string 
 */
function fApproveCommentCallback($newStatus, $oldStatus, $comment)
{
    if ($oldStatus != $newStatus)
    {
        if ( $newStatus == 'approved' ) 
        {   
            # Notify by e-mail the comment author
            $mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q') . ' <'._EMAIL_NO_REPLY_.'>';
            $mailObject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] Votre commentaire a été validé';

            add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail

            ob_start();
            include get_template_directory() . '/emails/header.php';
            include get_template_directory() . '/emails/email-commentaire-publie.php';
            include get_template_directory() . '/emails/footer.php';
            $message = ob_get_contents();
            ob_end_clean();

            @wp_mail( $comment->comment_author_email, $mailObject, $message, $mailHeaders );

            remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail

            # Notify the post author
            $post = get_post($comment->comment_post_ID);

            // if ( $post->post_type == CPT_Professionnel::fGetSlug() )
            // {
            //     $custom = get_post_custom( $post->ID );
            //     $emailChouxChoux = $custom['email'][0];

            //     $authorData = get_userdata($post->post_author);
            //     $emailJardinaute = $authorData->data->user_email;

            //     if ( $emailChouxChoux != '' && $emailJardinaute != '' )
            //     {
            //         $mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q') . ' <'._EMAIL_NO_REPLY_.'>';
            //         $mailHeaders[] = 'BCC: ' . mb_encode_mimeheader(wp_specialchars_decode(get_comment_meta($post->ID, 'name'), ENT_QUOTES), 'UTF-8', 'Q') . ' <' . get_bloginfo( 'admin_email' ) . '>';

            //         $mailObject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] Un avis a été déposé sur votre fiche pro';

            //         add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail

            //         ob_start();
            //         include get_template_directory() . '/emails/header.php';
            //         include get_template_directory() . '/emails/email-avis-professionnel-jardin.php';
            //         include get_template_directory() . '/emails/footer.php';
            //         $message = ob_get_contents();
            //         ob_end_clean();

            //         @wp_mail( $emailChouxChoux, $mailObject, $message, $mailHeaders );

            //         remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail

            //     }
            // }
           
        }
    }
}

add_action( 'transition_comment_status', 'fApproveCommentCallback', 10, 3 );



/**
 * Add styles to the TinyMCE editor
 * 
 * @since    1.0.0
 */

function fAddStyleTinyMCE() 
{
    add_editor_style( 'custom/editor-style.css' );
}

add_action( 'init', 'fAddStyleTinyMCE' );
add_action( 'admin_init', 'fAddStyleTinyMCE' );

/**
 * Manage the log out link
 * 
 * @since    1.0.0
 */
function fRedirectLogout()
{
    $redirectUrl = get_home_url();//$_SERVER['HTTP_REFERER'];

    if (!empty($_REQUEST['redirect_to']))
        wp_safe_redirect($_REQUEST['redirect_to']);
    else
        wp_redirect($redirectUrl);

    exit();
}

add_filter( 'wp_logout', 'fRedirectLogout' );

/**
 * Favicon call on front
 * 
 * @since    1.0.0
 */

function fAddFaviconFront() 
{

?>
    <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/img/favicon.png" />
<?php

}

add_action('wp_head', 'fAddFaviconFront');

/**
 * Favicon call on admin
 * 
 * @since    1.0.0
 */
function fAddFaviconAdmin() 
{
    echo '<link rel="icon" type="image/png" href="' . get_template_directory_uri() . '/img/faviconAdmin.png" />';
}

add_action( 'customize_controls_init', 'fAddFaviconAdmin' );
add_action( 'admin_head', 'fAddFaviconAdmin' );
add_action( 'login_head', 'fAddFaviconAdmin' );

/**
 * Add meta date
 * 
 * @since    1.0.0
 */
function fMetaDatePost( $post, $tabArg=array() ) 
{
    $tabArgDefaut = array(
            'display' => true, 
            'textePublier' => 'D&Eacute;POS&Eacute;E LE ',
            'texteMaj' => 'MISE &Agrave; JOUR LE ', 
        );
    $tabArgFinal = array_replace( $tabArgDefaut, $tabArg );

    if ( get_the_time('j F Y', $post->ID) == get_the_modified_date('j F Y', $post->ID) )
        $infoPost = $tabArgFinal['textePublier'] . get_the_time('j F Y', $post->ID);
    else
        $infoPost = $tabArgFinal['texteMaj'] . get_the_modified_date('j F Y', $post->ID);

    if ( $tabArgFinal['display'] == true )
        echo $infoPost;
    else
        return $infoPost;
}

/**
 * Show or hide admin toolbar
 * 
 * @since    1.0.0
 */

function fShowAdminBar() 
{
    $user = new WP_User(get_current_user_id());
    // jsLogs("role");
    // jsLogs($user->roles);
    if (is_array($user->roles))
    {
        $showAdminBar =  in_array('administrator' , $user->roles )
                    && get_user_meta( get_current_user_id(), 'show_admin_bar_front', true ) != 'false';
    }
    else
    {
        $showAdminBar =   $user->roles[0] == 'administrator'
                    && get_user_meta( get_current_user_id(), 'show_admin_bar_front', true ) != 'false';
    }

    return $showAdminBar;
}

add_filter( 'show_admin_bar', 'fShowAdminBar' );

/**
 * Edit embed youtube iframe
 * 
 * @since    1.0.0
 */

function fEditYoutubeEmbed($html,$url,$args)
{
    $url_string = parse_url($url, PHP_URL_QUERY);
    parse_str($url_string, $id);
    if (isset($id['v'])) {

        if ( is_ssl() )
            $youtubeLink = 'https://www.youtube.com/embed/'.$id['v'].'?rel=0&showinfo=0&enablejsapi=1';
        else
            $youtubeLink = 'http://www.youtube.com/embed/'.$id['v'].'?rel=0&showinfo=0&enablejsapi=1';

        return '<iframe width="'.$args['width'].'" height="'.$args['height'].'" src="' . $youtubeLink . '" frameborder="0" class="yt_players" allowfullscreen></iframe>';
    }
    return $html;
}

add_filter( 'oembed_result', 'fEditYoutubeEmbed', 10 ,3 );


// ============================================================
// = 
// = TO GET THE MAIN IMAGE FROM A POST, even if from custom)
// = 
// ============================================================
function fGetImagePostAnnuaire($custom = '',$post = '', $args = '', $echo = true)
{
    
    if ($args['class'] == '') $args['class'] = 'img-fluid img-thumbnail';
    if ( !isset($args['alaune']) ) $args['alaune'] = true;
    if ( !isset($args['custom']) ) $args['custom'] = true;

    // --------------------------------------------------------------------------------------
    // si pas d'information : no image
    // --------------------------------------------------------------------------------------
   
    if ($custom == '' || $post == '')
    {
        $ima_a_aff = _IMG_NO_IMG_;
              // s'il y a une autre image par défaut a mettre
        if (isset($args['img_no_img']) ) $ima_a_aff = $args['img_no_img'];   
        $imageIllustration = '<img class="'.$args["class"].'" src="'.$ima_a_aff.'" alt="">'; //
        if ($echo) echo $imageIllustration;
        return $imageIllustration;
    }

    // --------------------------------------------------------------------------------------
    // sinon on traite
    // --------------------------------------------------------------------------------------
    $tabImage = array();
    $the_title = $post->post_title;

    // --------------------------------------------------------------------------------------
    // CAS 1 : IMAGE A LA UNE PRESENTE, ajout à la liste des images
    // --------------------------------------------------------------------------------------
    if ($args['alaune'] == true)
    {
        if ( has_post_thumbnail($post->ID) )
        {
            //$tabImage[] = get_the_post_thumbnail( $post, 'medium_landscape', array('class' => '') );
            $tabImage[] = fGetAttachmentHtmlTag( array(
                        'idAttachment'  => get_post_thumbnail_id( $post->ID ),
                        'format'        => 'medium_landscape',
                        'alt'           => $the_title,
                        'class'         => $args['class']
                    ));  
        }
        // si on veut pas custom, alors on affiche (si echo demandé)
        if ( !$args['custom'] && $echo )
        {
            echo $tabImage[0];
            return $tabImage[0];
        } 
    }

    if ($args['custom'] == true)
    {
        // --------------------------------------------------------------------------------------
        // PARCOURT DE TOUTES LES IMAGES POUR LES AJOUTER AU TABLEAU DES IMAGES
        // --------------------------------------------------------------------------------------
        for ( $i=1 ; $i < 5 ; $i++ )
        {
            // cas particulier des erreurs de datatourisme
            $custom['image'.$i][0] = str_replace ( 'media.tourinsoft.com' , 'media.tourinsoft.eu' , $custom['image'.$i][0]);
            // récupération des informations
            if ( isset($custom['image'.$i][0]) && $custom['image'.$i][0]!='' && $custom['image'.$i][0]!='000' )
            {

                if (is_numeric($custom['image'.$i][0])) 
                {
                    $tabImage[]    = wp_get_attachment_image( $custom['image'.$i][0], 'large_landscape', false, array( 'class'=>'img-fluid', 'alt'=> $the_title ) );
                }
                else
                {
                    // s'il n'y a pas http c'est qu'il n'y a pas le debut de l'url (vient d'un import)
                    if( !strstr($custom['image'.$i][0], 'http://')) 
                    {
                        // n y est pas
                        $custom['image'.$i][0] = get_home_url().$custom['image'.$i][0];
                    }

                    // try if it is already attachment
                    $try_im = wp_get_attachment_image( $custom['image'.$i][0], 'medium_landscape', false, array( 'class'=>$args['class'], 'alt'=> $the_title ) );
                    // si vide c'est pas bon, on essaye via l'image direct
                    if ($try_im == "") 
                    {
                        $attachment_id = attachment_url_to_postid( $custom['image'.$i][0] );

                        // si pas vide c'est ok
                        if ($attachment_id != '' && $attachment_id != 0) $tabImage[]    = wp_get_attachment_image( $attachment_id, 'medium_landscape', false, array( 'class'=>$args['class'], 'alt'=> $the_title ) );
                    }
                    // sinon c'est ok
                    else 
                    {
                        $tabImage[]        = wp_get_attachment_image( $custom['image'.$i][0], 'medium_landscape', false, array( 'class'=>$args['class'], 'alt'=> $the_title ) );
                        
                    } 
                }   
            }
        }

        // --------------------------------------------------------------------------------------
        // CAS 2 : AUCUNE IMAGE TROUVEE
        // --------------------------------------------------------------------------------------
        if ( sizeof($tabImage)==0 || $tabImage[0] == '' )
        {
            // --------------------------------------------------------------------------------------
            // si ca existe quand meme mais qu'on n'a pas l'attachement
            // --------------------------------------------------------------------------------------
            if ( isset($custom['image1'][0]) && $custom['image1'][0]!='' )
            {
                $les_images         = explode ( '|', $custom['image1'][0]);
                // -----------------------------------------------
                // si plus de 1 alors on créé des metas imageN
                // -----------------------------------------------
                if (count($les_images >1))
                {
                    for ($i_im = 0 ; $i < count($les_images) ; $i++)
                    {
                        update_post_meta( $post->id, 'image'.$i_im, $les_images[$i_im]);
                    }
                }
                $imageIllustration  = '<img class="'.$args['class'].'" src="' . trim($les_images[0]).'" alt="'.$the_title.'">';
            }
            // --------------------------------------------------------------------------------------
            // sinon vraiment 0 image
            // --------------------------------------------------------------------------------------
            else
            {
                $ima_a_aff = _IMG_NO_IMG_;
                // s'il y a une autre image par défaut a mettre
                if (isset($args['img_no_img']) ) $ima_a_aff = $args['img_no_img'];
                $imageIllustration  = '<img class="'.$args['class'].'" src="'.$ima_a_aff.'" alt="'.$the_title.'">';
            }
        
            if ($echo) echo $imageIllustration;
            return $imageIllustration;
        }


        // --------------------------------------------------------------------------------------
        // CAS 3 : 1 seule image de trouvée, on l'affiche
        // --------------------------------------------------------------------------------------
        else if ( sizeof($tabImage)==1 )
        {
            $imageIllustration = $tabImage[0];
            if ($echo) echo $imageIllustration;
            return $imageIllustration;
        }

        // --------------------------------------------------------------------------------------
        // CAS 4 : Plusieurs images => carousel
        // --------------------------------------------------------------------------------------
        else if ( sizeof($tabImage)>1 )
        {
            $imageIllustration = $tabImage[0];

        ?>
            <div id="carousel-liste-<?php echo $post->ID; ?>" class="carousel slide carousel-fade" data-ride="carousel">
                <div class="carousel-inner" role="listbox">
        <?php                   
                    for ( $i=0; $i<sizeof($tabImage); $i++ )
                    {
        ?>                          
                        <div class="carousel-item <?php echo $i==0 ? 'active' : ''; ?>">
                            <?php if ($tabImage[$i] != '') echo $tabImage[$i]; ?>
                        </div>
        <?php                       
                    }
        ?>
                </div>
                <a class="carousel-control-prev flex-center white-text" href="#carousel-liste-<?php echo $post->ID; ?>" role="button" data-slide="prev">
                    <i class="fa fa-chevron-left"></i>
                    <span class="sr-only">Pr&eacute;c&eacute;dent</span>
                </a>
                <a class="carousel-control-next flex-center white-text" href="#carousel-liste-<?php echo $post->ID; ?>" role="button" data-slide="next">
                    <i class="fa fa-chevron-right"></i>
                    <span class="sr-only">Suivant</span>
                </a>
            </div>
        <?php               
        }
    }
  // jsLogs($tabImage);  
   // if ($echo) echo $imageIllustration;
   return $imageIllustration;

}


// ============================================================
// = 
// = ADD A CUSTOM REFUSE STATUS
// = 
// ============================================================
function jc_custom_post_status()
{
register_post_status( 'refused', array(
          'label'                     => _x( 'Refused', 'post' ),
          'public'                    => true,
          'show_in_admin_all_list'    => true,
          'show_in_admin_status_list' => true,
          'label_count'               => _n_noop( 'Refus <span class="count">(%s)</span>', 'Refus <span class="count">(%s)</span>' )
     ) );
}
add_action( 'init', 'jc_custom_post_status' );
add_action('admin_footer-post.php', 'jc_append_post_status_list');
add_action('admin_footer-edit.php', 'jc_append_post_status_list');
function jc_append_post_status_list()
{
     global $post;
     $complete = '';
     $label = '';
     if($post->post_type == 'initiative'){
          if($post->post_status == 'refused'){
               $complete = ' selected=\"selected\"';
               $label = 'Refusé';

          echo '
          <script>
          jQuery(document).ready(function($){
               $("select#post_status").append("<option value=\"refused\" '.$complete.'>Refusé</option>");
               $(".misc-pub-post-status span#post-status-display").append("'.$label.'");
          });
          </script>
          ';
          }
     }
}
/* Adding custom post status to Bulk and Quick Edit boxes: Status dropdown */
function jc_append_post_status_bulk_edit() 
{
    echo '
    <script>
    jQuery(document).ready(function($){
        $(".inline-edit-status select ").append("<option value=\"refused\">Refusé</option>");
    });
    </script>';
}
add_action( 'admin_footer-edit.php', 'jc_append_post_status_bulk_edit' );



function jc_display_archive_state( $states ) {
     global $post;
     $arg = get_query_var( 'post_status' );
     if($arg != 'refused'){
          if($post->post_status == 'refused'){
               return array('refused');
          }
     }
    return $states;
}
add_filter( 'display_post_states', 'jc_display_archive_state' );

// ================================================================================
// =
// =    JS LOGS : logs en console
// =
// ================================================================================
function jsLogs($data) {
    $html = "";

    if (is_array($data) || is_object($data)) {
        $html = "<script>console.log('PHP: ".json_encode($data)."');</script>";
    } else {
        $html = "<script>console.log('PHP: ".$data."');</script>";
    }

    echo($html);
}





function user_last_login($user_login, $user) 
{
    $precedent_login = get_user_meta( $user->ID, 'precedent_login', true );

    update_user_meta( $user->ID, 'last_login', $precedent_login );
    update_user_meta( $user->ID, 'precedent_login', time() );
}
add_action( 'wp_login', 'user_last_login', 10, 2 );






// ------------ ------------ ------------ ------------ ------------ ------------ ------------
// Show wp admin menu bar
// ------------ ------------ ------------ ------------ ------------ ------------ ------------
global $current_user;
$userRole           = $current_user->roles;
$menu_bar = false;

if (in_array( 'author'          , $userRole) )  $menu_bar   = true;
if (in_array( 'administrator'   , $userRole) )  $menu_bar   = true;
if (in_array( 'editor'          , $userRole) )  $menu_bar   = true;
// show admin bar only for admins and editors
if ($menu_bar) 
{

    add_filter('show_admin_bar', '__return_true');
}



// --
//
// --






function custom_upload_mimes ( $existing_mimes = array() ) {
    // add your extension to the array
    $existing_mimes['gpx'] = 'application/vnd.gpxsee.map+xml';
    $existing_mimes['kml'] = 'application/vnd.google-earth.kml+xml';    
    // or: $existing_mimes['ppt|pot|pps'] = 'application/vnd.ms-powerpoint';
    // to add multiple extensions for the same mime type
    // add as many as you like
    // removing existing file types
    //unset( $existing_mimes['exe'] );
    // add as many as you like
    // and return the new full result
    return $existing_mimes;
}

add_filter('upload_mimes', 'custom_upload_mimes');





/**
 * Custom user profile fields.
 *
 * @param $user
 * @author Webkul
 */
function wk_custom_user_profile_fields( $user ) {
    echo '<h3 class="heading">Custom Fields</h3>';
    ?>
    <table class="form-table">
        <tr>
            <th><label for="clientID">clientID</label></th>
            <td>
                <input type="text" name="clientID" id="clientID" value="<?php echo esc_attr( get_the_author_meta( 'clientID', $user->ID ) ); ?>" class="regular-text" />
            </td>
        </tr>
    </table>
    <?php
}
add_action( 'show_user_profile', 'wk_custom_user_profile_fields' );
add_action( 'edit_user_profile', 'wk_custom_user_profile_fields' );


/**
 * Save custom user profile fields.
 *
 * @param User Id $user_id
 */
function wk_save_custom_user_profile_fields( $user_id ) {
    if ( current_user_can( 'edit_user', $user_id ) ) {
        update_user_meta( $user_id, 'clientID', sanitize_text_field( $_POST['clientID'] ) );
    }
}
add_action( 'personal_options_update', 'wk_save_custom_user_profile_fields' );
add_action( 'edit_user_profile_update', 'wk_save_custom_user_profile_fields' );







?>