<?php
/**
 * Fonctions et configuration principale du thème Giftoom.
 *
 * Basé fidèlement sur le Design System Stitch (Giftoom Design System & UI) :
 * Plus Jakarta Sans, Inter, Spline Sans Mono, Material Symbols Outlined,
 * Bootstrap 5.3.3 (grille & compatibilité vues existantes), Vanilla ES6.
 */

// Sécurité : empêche l'accès direct au fichier
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// =========================================================================
// 1. CONSTANTES DU THÈME
// =========================================================================
if ( ! defined( '_SITENAME_' ) ) {
    define( '_SITENAME_', 'Giftoom' );
}
if ( ! defined( '_URL_HP_' ) ) {
    define( '_URL_HP_', home_url( '/' ) );
}

// =========================================================================
// 2. INITIALISATION & SUPPORTS WORDPRESS
// =========================================================================
/**
 * Configure les fonctionnalités supportées par le thème Giftoom.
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
// 3. HELPERS VISUELS & URLs
// =========================================================================
/**
 * Retourne le pictogramme officiel Giftoom (PNG transparent issu de Stitch).
 *
 * @param int $size Largeur/hauteur en pixels.
 */
function tadaam_brand_svg( int $size = 36 ) : string
{
    $size = max( 16, $size );
    $path = get_template_directory() . '/assets/img/giftoom-mark.png';
    $ver  = file_exists( $path ) ? (string) filemtime( $path ) : '1';
    $url  = get_template_directory_uri() . '/assets/img/giftoom-mark.png?v=' . $ver;

    return sprintf(
        '<img src="%1$s" alt="" width="%2$d" height="%2$d" class="td-brand-mark" decoding="async" aria-hidden="true">',
        esc_url( $url ),
        $size
    );
}

/**
 * Retourne l'URL de l'image par défaut du thème (fallback produits).
 */
function tadaam_get_fallback_image() : string
{
    return get_template_directory_uri() . '/assets/img/noImage.png';
}

/**
 * Retourne les URLs canoniques utilisées par le thème et le JS front.
 *
 * @return array<string, string>
 */
function tadaam_get_urls() : array
{
    return [
        'home'        => home_url( '/' ),
        'login'       => home_url( '/connexion/' ),
        'register'    => home_url( '/inscription-membre/' ),
        'registerPro' => home_url( '/inscription-partenaire/' ),
        'partner'     => home_url( '/devenir-partenaire/' ),
        'dashboard'   => home_url( '/espace-personnel-tableau-de-bord/' ),
        'proches'     => home_url( '/mes-proches/' ),
        'addProche'   => home_url( '/ajouter-un-proche/' ),
        'results'     => home_url( '/tadaam-resultats/' ),
        'profile'     => home_url( '/mon-profil-membre/' ),
        'profilePro'  => home_url( '/mon-profil-pro/' ),
        'catalogue'   => home_url( '/mon-catalogue/' ),
        'addProduct'  => home_url( '/ajouter-un-produit/' ),
        'sales'       => home_url( '/mes-ventes/' ),
        'orders'      => home_url( '/mes-commandes/' ),
        'moderation'   => home_url( '/moderation/' ),
        'contact'      => home_url( '/contact/' ),
        'lostPassword' => home_url( '/mot-de-passe-oublie/' ),
    ];
}

// =========================================================================
// 4. CHARGEMENT DES STYLES & SCRIPTS
// =========================================================================
/**
 * Enregistre et charge les polices Stitch, Bootstrap 5 et assets du thème.
 */
function tadaam_enqueue_assets() : void
{
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    // Polices exactes Stitch : Plus Jakarta Sans + Inter + Spline Sans Mono
    wp_enqueue_style(
        'tadaam-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&family=Spline+Sans+Mono:wght@500&display=swap',
        [],
        null
    );

    // Icônes Material Symbols Outlined (identiques aux maquettes Stitch)
    wp_enqueue_style(
        'tadaam-material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block',
        [],
        null
    );

    // Bootstrap 5.3.3 CSS (conservé pour la grille et compatibilité des vues plugin)
    wp_enqueue_style(
        'bootstrap-5',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );

    // Feuille de style principale Giftoom Design System (chargée après Bootstrap)
    $css_path = $theme_dir . '/assets/css/tadaam.css';
    $css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.1.0';
    wp_enqueue_style(
        'tadaam-style',
        $theme_uri . '/assets/css/tadaam.css',
        [ 'bootstrap-5', 'tadaam-fonts', 'tadaam-material-symbols' ],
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
    $js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.1.0';
    wp_enqueue_script(
        'tadaam-app',
        $theme_uri . '/assets/js/tadaam.js',
        [ 'bootstrap-5-bundle' ],
        $js_ver,
        true
    );

    // Configuration exposée au JS front (nonces + URLs canoniques)
    wp_localize_script(
        'tadaam-app',
        'tadaamConfig',
        [
            'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
            'loginNonce'       => wp_create_nonce( 'tadaam_login_nonce' ),
            'partnerLeadNonce' => wp_create_nonce( 'tadaam_partner_lead_nonce' ),
            'contactNonce'     => wp_create_nonce( 'tadaam_contact_nonce' ),
            'lostPwdNonce'     => wp_create_nonce( 'tadaam_lost_password_nonce' ),
            'resetPwdNonce'    => wp_create_nonce( 'tadaam_reset_password_nonce' ),
            'isLoggedIn'       => is_user_logged_in(),
            'urls'             => tadaam_get_urls(),
        ]
    );
}
add_action( 'wp_enqueue_scripts', 'tadaam_enqueue_assets' );

/**
 * Charge le kit FontAwesome Pro (utilisé par les vues existantes du plugin).
 */
function tadaam_add_fontawesome_kit() : void
{
    echo '<script src="https://kit.fontawesome.com/efc35fd68b.js" crossorigin="anonymous"></script>' . "\n";
}
add_action( 'wp_head', 'tadaam_add_fontawesome_kit', 5 );

// =========================================================================
// 5. SHORTCODE CONNEXION DÉDIÉ ([connexion_tadaam])
// =========================================================================
/**
 * Affiche le formulaire de connexion Stitch via le shortcode [connexion_tadaam].
 */
function tadaam_shortcode_connexion() : string
{
    ob_start();
    get_template_part( 'template-parts/auth-connexion' );
    return (string) ob_get_clean();
}
add_shortcode( 'connexion_tadaam', 'tadaam_shortcode_connexion' );

// =========================================================================
// 6. ENDPOINTS AJAX NATIFS (Connexion & Demande Partenaire B2B)
// =========================================================================
/**
 * Traite la connexion utilisateur (page dédiée /connexion/ et modale).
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

/**
 * Traite le formulaire rapide "Demander l'ouverture de votre espace Partenaire".
 */
function tadaam_handle_partner_lead() : void
{
    check_ajax_referer( 'tadaam_partner_lead_nonce', 'nonce' );

    $company = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
    $email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $url     = isset( $_POST['url'] ) ? esc_url_raw( wp_unslash( $_POST['url'] ) ) : '';

    if ( $company === '' ) {
        wp_send_json_error( [ 'message' => 'Le nom de votre marque ou atelier est obligatoire.' ] );
    }
    if ( $email === '' || ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Veuillez saisir une adresse email professionnelle valide.' ] );
    }

    // Notification email à l'administrateur du site
    $admin_email = get_option( 'admin_email' );
    $subject     = '[Giftoom] Nouvelle demande partenaire : ' . $company;
    $body        = "Une nouvelle demande d'ouverture d'espace Partenaire a été envoyée.\n\n"
        . 'Marque / Atelier : ' . $company . "\n"
        . 'Email pro : ' . $email . "\n"
        . 'Site web : ' . ( $url !== '' ? $url : 'Non renseigné' ) . "\n";

    $headers = [ 'Reply-To: ' . $email ];
    wp_mail( $admin_email, $subject, $body, $headers );

    wp_send_json_success( [
        'message' => 'Merci ! Votre demande a bien été transmise. Notre équipe curation vous répond sous 24 h ouvrées.',
    ] );
}
add_action( 'wp_ajax_tadaam_demande_partenaire', 'tadaam_handle_partner_lead' );
add_action( 'wp_ajax_nopriv_tadaam_demande_partenaire', 'tadaam_handle_partner_lead' );

/**
 * Retourne l'adresse e-mail de réception du formulaire de contact.
 * Surchargeable via la constante TADAAM_CONTACT_EMAIL dans wp-config.php.
 */
function tadaam_get_contact_email() : string
{
    if ( defined( 'TADAAM_CONTACT_EMAIL' ) && is_email( (string) TADAAM_CONTACT_EMAIL ) ) {
        return (string) TADAAM_CONTACT_EMAIL;
    }

    return 'dev@6tem9.com';
}

/**
 * Traite le formulaire public /contact/ (AJAX, honeypot anti-spam, anti-flood).
 */
function tadaam_handle_contact_submit() : void
{
    check_ajax_referer( 'tadaam_contact_nonce', 'nonce' );

    // Honeypot anti-spam : si rempli par un bot, on simule un succès silencieux
    $honeypot = isset( $_POST['website'] ) ? trim( (string) wp_unslash( $_POST['website'] ) ) : '';
    if ( $honeypot !== '' ) {
        wp_send_json_success( [
            'message' => 'Merci ! Votre message a bien été envoyé. Notre équipe vous répondra sous 24 h ouvrées.',
        ] );
    }

    // Limitation de débit légère par IP (5 envois / 15 minutes)
    $ip_raw   = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) : 'unknown';
    $rl_key   = 'tadaam_contact_rl_' . md5( $ip_raw );
    $attempts = (int) get_transient( $rl_key );
    if ( $attempts >= 5 ) {
        wp_send_json_error( [
            'message' => 'Vous avez envoyé plusieurs messages récemment. Merci de patienter 15 minutes avant de réessayer.',
        ] );
    }

    $motifs = [
        'membre'     => 'Membre / Question',
        'partenaire' => 'Partenaire / Créateur',
        'presse'     => 'Presse & Partenariat',
        'rgpd'       => 'Données personnelles (RGPD)',
    ];

    $motif   = isset( $_POST['motif'] ) ? sanitize_key( wp_unslash( $_POST['motif'] ) ) : '';
    $nom     = isset( $_POST['nom'] ) ? sanitize_text_field( wp_unslash( $_POST['nom'] ) ) : '';
    $email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $sujet   = isset( $_POST['sujet'] ) ? sanitize_text_field( wp_unslash( $_POST['sujet'] ) ) : '';
    $message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
    $rgpd    = isset( $_POST['rgpd'] ) ? (string) wp_unslash( $_POST['rgpd'] ) : '';

    if ( ! array_key_exists( $motif, $motifs ) ) {
        wp_send_json_error( [ 'message' => 'Veuillez sélectionner un motif valide.' ] );
    }
    if ( mb_strlen( $nom, 'UTF-8' ) < 2 ) {
        wp_send_json_error( [ 'message' => 'Veuillez indiquer votre nom complet (2 caractères minimum).' ] );
    }
    if ( $email === '' || ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Veuillez saisir une adresse e-mail valide.' ] );
    }
    if ( mb_strlen( $sujet, 'UTF-8' ) < 3 ) {
        wp_send_json_error( [ 'message' => 'Veuillez préciser le sujet de votre message (3 caractères minimum).' ] );
    }
    $msg_len = mb_strlen( $message, 'UTF-8' );
    if ( $msg_len < 10 || $msg_len > 5000 ) {
        wp_send_json_error( [ 'message' => 'Votre message doit contenir entre 10 et 5 000 caractères.' ] );
    }
    if ( $rgpd !== '1' ) {
        wp_send_json_error( [ 'message' => 'Veuillez accepter la politique de confidentialité pour envoyer votre demande.' ] );
    }

    // Nettoyage anti-injection d'en-têtes SMTP
    $safe_nom   = trim( str_replace( [ "\r", "\n", '<', '>' ], '', $nom ) );
    $safe_email = trim( str_replace( [ "\r", "\n" ], '', $email ) );
    $safe_sujet = trim( str_replace( [ "\r", "\n" ], '', $sujet ) );

    $dest        = tadaam_get_contact_email();
    $motif_label = $motifs[ $motif ];
    $mail_subj   = '[Giftoom Contact — ' . $motif_label . '] ' . $safe_sujet;
    $mail_body   = "Nouveau message reçu depuis le formulaire /contact/ de Giftoom.\n\n"
        . 'Motif : ' . $motif_label . "\n"
        . 'Nom : ' . $safe_nom . "\n"
        . 'E-mail : ' . $safe_email . "\n"
        . 'Sujet : ' . $safe_sujet . "\n"
        . "Date : " . wp_date( 'd/m/Y H:i' ) . "\n\n"
        . "Message :\n" . $message . "\n";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $safe_nom . ' <' . $safe_email . '>',
    ];

    $sent = wp_mail( $dest, $mail_subj, $mail_body, $headers );
    if ( ! $sent ) {
        wp_send_json_error( [
            'message' => 'L\'envoi automatique a échoué temporairement. Vous pouvez nous écrire directement à ' . $dest . '.',
        ] );
    }

    set_transient( $rl_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );

    wp_send_json_success( [
        'message' => 'Merci ' . $safe_nom . ' ! Votre message a bien été transmis. Notre équipe vous répond sous 24 h ouvrées.',
    ] );
}
add_action( 'wp_ajax_tadaam_contact_submit', 'tadaam_handle_contact_submit' );
add_action( 'wp_ajax_nopriv_tadaam_contact_submit', 'tadaam_handle_contact_submit' );

/**
 * Redirige tous les liens wp_lostpassword_url() vers la page Giftoom dédiée.
 */
function tadaam_custom_lostpassword_url() : string
{
    return home_url( '/mot-de-passe-oublie/' );
}
add_filter( 'lostpassword_url', 'tadaam_custom_lostpassword_url', 20 );

/**
 * Réécrit l'URL de réinitialisation dans l'e-mail WordPress vers le gabarit Giftoom.
 *
 * @param string  $message    Corps du message par défaut.
 * @param string  $key        Clé de réinitialisation.
 * @param string  $user_login Identifiant utilisateur.
 * @param WP_User $user_data  Objet utilisateur.
 */
function tadaam_custom_retrieve_password_message( string $message, string $key, string $user_login, WP_User $user_data ) : string
{
    $reset_url = add_query_arg(
        [
            'action' => 'rp',
            'key'    => rawurlencode( $key ),
            'login'  => rawurlencode( $user_login ),
        ],
        home_url( '/mot-de-passe-oublie/' )
    );

    return "Bonjour,\n\n"
        . "Vous avez demandé la réinitialisation du mot de passe de votre compte Giftoom (" . $user_data->user_login . ").\n\n"
        . "Pour définir un nouveau mot de passe, cliquez sur le lien suivant :\n"
        . $reset_url . "\n\n"
        . "Si vous n'êtes pas à l'origine de cette demande, ignorez simplement cet e-mail : votre mot de passe actuel reste inchangé.\n\n"
        . "L'équipe Giftoom\n";
}
add_filter( 'retrieve_password_message', 'tadaam_custom_retrieve_password_message', 10, 4 );

/**
 * Traite la demande d'envoi d'un lien de réinitialisation (AJAX + anti-énumération).
 */
function tadaam_handle_lost_password() : void
{
    check_ajax_referer( 'tadaam_lost_password_nonce', 'nonce' );

    $ip_raw   = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) : 'unknown';
    $rl_key   = 'tadaam_lp_rl_' . md5( $ip_raw );
    $attempts = (int) get_transient( $rl_key );
    if ( $attempts >= 5 ) {
        wp_send_json_error( [
            'message' => 'Trop de demandes récentes. Merci de patienter 15 minutes avant de réessayer.',
        ] );
    }

    $user_login = isset( $_POST['user_login'] ) ? sanitize_text_field( wp_unslash( $_POST['user_login'] ) ) : '';
    if ( $user_login === '' ) {
        wp_send_json_error( [ 'message' => 'Veuillez saisir votre adresse e-mail ou votre identifiant.' ] );
    }

    set_transient( $rl_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );

    $result = retrieve_password( $user_login );
    if ( is_wp_error( $result ) && $result->get_error_code() === 'retrieve_password_email_failure' ) {
        wp_send_json_error( [
            'message' => 'L\'envoi de l\'e-mail a échoué temporairement. Merci de réessayer plus tard ou de nous contacter.',
        ] );
    }

    // Réponse neutre systématique (anti-énumération de comptes)
    wp_send_json_success( [
        'message' => 'Si un compte correspond à cet identifiant ou cette adresse e-mail, un lien de réinitialisation vient d\'être envoyé.',
    ] );
}
add_action( 'wp_ajax_nopriv_tadaam_lost_password', 'tadaam_handle_lost_password' );
add_action( 'wp_ajax_tadaam_lost_password', 'tadaam_handle_lost_password' );

/**
 * Traite l'enregistrement du nouveau mot de passe (AJAX).
 */
function tadaam_handle_reset_password() : void
{
    check_ajax_referer( 'tadaam_reset_password_nonce', 'nonce' );

    $key              = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
    $login            = isset( $_POST['login'] ) ? sanitize_user( wp_unslash( $_POST['login'] ), true ) : '';
    $password         = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : '';
    $password_confirm = isset( $_POST['password_confirm'] ) ? (string) wp_unslash( $_POST['password_confirm'] ) : '';

    if ( $key === '' || $login === '' ) {
        wp_send_json_error( [ 'message' => 'Lien de réinitialisation incomplet ou invalide.' ] );
    }
    if ( strlen( $password ) < 8 ) {
        wp_send_json_error( [ 'message' => 'Le mot de passe doit contenir au moins 8 caractères.' ] );
    }
    if ( $password !== $password_confirm ) {
        wp_send_json_error( [ 'message' => 'Les deux mots de passe ne correspondent pas.' ] );
    }

    $user = check_password_reset_key( $key, $login );
    if ( is_wp_error( $user ) ) {
        wp_send_json_error( [ 'message' => 'Ce lien de réinitialisation est invalide ou a expiré.' ] );
    }

    reset_password( $user, $password );

    wp_send_json_success( [
        'message'  => 'Mot de passe mis à jour ! Redirection vers la connexion...',
        'redirect' => home_url( '/connexion/' ),
    ] );
}
add_action( 'wp_ajax_nopriv_tadaam_reset_password', 'tadaam_handle_reset_password' );
add_action( 'wp_ajax_tadaam_reset_password', 'tadaam_handle_reset_password' );

// =========================================================================
// 7. HOOKS UTILITAIRES (Déconnexion, Barre admin, Traçabilité, Favicons)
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
 * Injecte le favicon et l'icône Apple Touch sur le front-end.
 */
function tadaam_add_favicon_front() : void
{
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    $fav_ver = file_exists( $theme_dir . '/assets/img/favicon.png' ) ? (string) filemtime( $theme_dir . '/assets/img/favicon.png' ) : '1';
    $app_ver = file_exists( $theme_dir . '/assets/img/apple-touch-icon.png' ) ? (string) filemtime( $theme_dir . '/assets/img/apple-touch-icon.png' ) : '1';

    echo '<link rel="icon" type="image/png" sizes="64x64" href="' . esc_url( $theme_uri . '/assets/img/favicon.png?v=' . $fav_ver ) . '" />' . "\n";
    echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $theme_uri . '/assets/img/apple-touch-icon.png?v=' . $app_ver ) . '" />' . "\n";
}
add_action( 'wp_head', 'tadaam_add_favicon_front' );

/**
 * Injecte le favicon sur le back-office et la page de connexion WP.
 */
function tadaam_add_favicon_admin() : void
{
    $theme_dir = get_template_directory();
    $ver       = file_exists( $theme_dir . '/assets/img/faviconAdmin.png' ) ? (string) filemtime( $theme_dir . '/assets/img/faviconAdmin.png' ) : '1';
    $url       = get_template_directory_uri() . '/assets/img/faviconAdmin.png?v=' . $ver;
    echo '<link rel="icon" type="image/png" sizes="64x64" href="' . esc_url( $url ) . '" />' . "\n";
}
add_action( 'admin_head', 'tadaam_add_favicon_admin' );
add_action( 'login_head', 'tadaam_add_favicon_admin' );
