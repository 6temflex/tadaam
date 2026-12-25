<?php
/**
 * Fonctions et configuration principale du thème Tadaam.
 *
 * Thème volontairement minimaliste : Bootstrap 5.3.3, Vanilla ES6,
 * zéro MDB et zéro dépendance legacy.
 */

// Sécurité : empêche l'accès direct au fichier
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// =========================================================================
// 1. CONSTANTES DU THÈME
// =========================================================================
if ( ! defined( '_SITENAME_' ) ) {
    define( '_SITENAME_', 'Tadaam' );
}
if ( ! defined( '_URL_HP_' ) ) {
    define( '_URL_HP_', home_url( '/' ) );
}

// =========================================================================
// 2. INITIALISATION & SUPPORTS WORDPRESS
// =========================================================================
/**
 * Configure les fonctionnalités supportées par le thème Tadaam.
 */
function tadaam_setup() : void
{
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', [
        'height'      => 64,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ] );

    // Menus de navigation
    register_nav_menus( [
        'primary' => 'Menu principal',
        'footer'  => 'Menu pied de page',
    ] );

    // Tailles d'images adaptées aux cartes cadeaux et bannières
    add_image_size( 'tadaam_card', 600, 450, true );
    add_image_size( 'tadaam_square', 400, 400, true );
    add_image_size( 'tadaam_hero', 1600, 600, true );
}
add_action( 'after_setup_theme', 'tadaam_setup' );

// =========================================================================
// 3. CHARGEMENT DES STYLES & SCRIPTS (Zéro MDB, Zéro jQuery)
// =========================================================================
/**
 * Enregistre et charge les feuilles de style et scripts du front-end.
 */
function tadaam_enqueue_assets() : void
{
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    // Polices Google Fonts : Plus Jakarta Sans (titres) + Inter (UI)
    wp_enqueue_style(
        'tadaam-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
        [],
        null
    );

    // Bootstrap 5.3.3 CSS (CDN jsDelivr, aucune dépendance jQuery)
    wp_enqueue_style(
        'bootstrap-5',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );

    // Feuille de style principale du thème (cache-busting via filemtime)
    $css_path = $theme_dir . '/assets/css/tadaam.css';
    $css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.0.0';
    wp_enqueue_style(
        'tadaam-style',
        $theme_uri . '/assets/css/tadaam.css',
        [ 'bootstrap-5', 'tadaam-fonts' ],
        $css_ver
    );

    // Bootstrap 5.3.3 JS bundle (inclut Popper)
    wp_enqueue_script(
        'bootstrap-5-bundle',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.3',
        true
    );

    // Script JS Vanilla ES6 du thème
    $js_path = $theme_dir . '/assets/js/tadaam.js';
    $js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.0.0';
    wp_enqueue_script(
        'tadaam-app',
        $theme_uri . '/assets/js/tadaam.js',
        [ 'bootstrap-5-bundle' ],
        $js_ver,
        true
    );

    // Exposition de la configuration AJAX pour la modale de connexion
    wp_localize_script(
        'tadaam-app',
        'tadaamConfig',
        [
            'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
            'loginNonce' => wp_create_nonce( 'tadaam_login_nonce' ),
        ]
    );
}
add_action( 'wp_enqueue_scripts', 'tadaam_enqueue_assets' );

/**
 * Charge le kit FontAwesome Pro avec l'attribut crossorigin requis.
 */
function tadaam_add_fontawesome_kit() : void
{
    echo '<script src="https://kit.fontawesome.com/efc35fd68b.js" crossorigin="anonymous"></script>' . "\n";
}
add_action( 'wp_head', 'tadaam_add_fontawesome_kit', 5 );

// =========================================================================
// 4. CONNEXION AJAX NATIVE (Remplace inc/gestionCompte/connexionCompte.php)
// =========================================================================
/**
 * Traite la connexion utilisateur depuis la modale front-end via admin-ajax.php.
 */
function tadaam_handle_ajax_login() : void
{
    check_ajax_referer( 'tadaam_login_nonce', 'nonce' );

    $login    = isset( $_POST['login'] ) ? sanitize_text_field( wp_unslash( $_POST['login'] ) ) : '';
    $password = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : '';
    $remember = ! empty( $_POST['remember'] );

    if ( $login === '' || $password === '' ) {
        wp_send_json_error( [ 'message' => 'Veuillez renseigner votre email et votre mot de passe.' ] );
    }

    // Permet de se connecter avec l'email ou l'identifiant WordPress
    $user_login = $login;
    if ( is_email( $login ) ) {
        $user_obj = get_user_by( 'email', $login );
        if ( $user_obj ) {
            $user_login = $user_obj->user_login;
        }
    }

    $user = wp_signon(
        [
            'user_login'    => $user_login,
            'user_password' => $password,
            'remember'      => $remember,
        ],
        is_ssl()
    );

    if ( is_wp_error( $user ) ) {
        wp_send_json_error( [ 'message' => 'Identifiant ou mot de passe incorrect.' ] );
    }

    wp_set_current_user( $user->ID );
    wp_send_json_success( [
        'message'  => 'Connexion réussie ! Redirection en cours...',
        'redirect' => home_url( '/espace-personnel-tableau-de-bord/' ),
    ] );
}
add_action( 'wp_ajax_nopriv_tadaam_login', 'tadaam_handle_ajax_login' );

// =========================================================================
// 5. HOOKS UTILITAIRES (Déconnexion, Barre admin, Traçabilité, Favicons)
// =========================================================================
/**
 * Redirige vers l'accueil (ou redirect_to autorisé) après déconnexion.
 */
function tadaam_redirect_logout() : void
{
    if ( ! empty( $_REQUEST['redirect_to'] ) ) {
        wp_safe_redirect( esc_url_raw( wp_unslash( $_REQUEST['redirect_to'] ) ) );
    } else {
        wp_safe_redirect( home_url( '/' ) );
    }
    exit;
}
add_action( 'wp_logout', 'tadaam_redirect_logout' );

/**
 * Affiche la barre d'administration WordPress uniquement aux administrateurs.
 */
function tadaam_show_admin_bar( bool $show ) : bool
{
    if ( ! is_user_logged_in() ) {
        return false;
    }
    return current_user_can( 'manage_options' ) && $show;
}
add_filter( 'show_admin_bar', 'tadaam_show_admin_bar' );

/**
 * Enregistre le timestamp de dernière connexion (_last_login_date lu par cUser).
 *
 * @param string  $user_login Identifiant utilisateur.
 * @param WP_User $user       Objet utilisateur WordPress.
 */
function tadaam_user_last_login( string $user_login, WP_User $user ) : void
{
    update_user_meta( $user->ID, '_last_login_date', time() );
}
add_action( 'wp_login', 'tadaam_user_last_login', 10, 2 );

/**
 * Injecte le favicon sur le front-end.
 */
function tadaam_add_favicon_front() : void
{
    $url = get_template_directory_uri() . '/assets/img/favicon.png';
    echo '<link rel="icon" type="image/png" href="' . esc_url( $url ) . '" />' . "\n";
}
add_action( 'wp_head', 'tadaam_add_favicon_front' );

/**
 * Injecte le favicon sur le back-office et la page de connexion WP.
 */
function tadaam_add_favicon_admin() : void
{
    $url = get_template_directory_uri() . '/assets/img/faviconAdmin.png';
    echo '<link rel="icon" type="image/png" href="' . esc_url( $url ) . '" />' . "\n";
}
add_action( 'admin_head', 'tadaam_add_favicon_admin' );
add_action( 'login_head', 'tadaam_add_favicon_admin' );

/**
 * Retourne l'URL de l'image par défaut du thème (fallback produits).
 */
function tadaam_get_fallback_image() : string
{
    return get_template_directory_uri() . '/assets/img/noImage.png';
}
