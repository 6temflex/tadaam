<?php
/*
Template Name: Espace Privé / Page privée standard
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// =========================================================================
// 1. CONTRÔLE D'ACCÈS ET DE SÉCURITÉ
// =========================================================================
if ( ! is_user_logged_in() ) {
    auth_redirect();
    exit;
}

// =========================================================================
// 2. CONTEXTE UTILISATEUR (ROUTAGE POO)
// =========================================================================
$current_user_id = get_current_user_id();
$user_obj        = wp_get_current_user();
$roles           = (array) $user_obj->roles;

$is_admin      = in_array( 'administrator', $roles, true );
$is_moderateur = in_array( 'moderateur_plateforme', $roles, true ) || $is_admin;
$is_membre     = in_array( 'membre_b2c', $roles, true );
$is_pro        = in_array( 'partenaire_pro', $roles, true );

$oUserContext = null;
$suffixe_css  = '';
$role_label   = '';

if ( $is_moderateur && class_exists( 'cModerateur' ) ) {
    $oUserContext = new cModerateur( [ 'ID' => $current_user_id ] );
    $suffixe_css  = '_moderateur';
    $role_label   = 'Équipe Modération';
} elseif ( $is_pro && class_exists( 'cPartenairePro' ) ) {
    $oUserContext = new cPartenairePro( [ 'ID' => $current_user_id ] );
    $suffixe_css  = '_pro';
    $role_label   = 'Partenaire Pro';
} elseif ( $is_membre && class_exists( 'cMembre' ) ) {
    $oUserContext = new cMembre( [ 'ID' => $current_user_id ] );
    $suffixe_css  = '_membre';
    $role_label   = 'Membre';
} else {
    wp_die( "Vous n'avez pas les droits nécessaires pour accéder à ce tableau de bord." );
}

// Contexte transmis proprement aux template-parts (sans variables globales)
$sidebar_args = [
    'oUserContext'  => $oUserContext,
    'is_admin'      => $is_admin,
    'is_moderateur' => $is_moderateur,
    'is_membre'     => $is_membre,
    'is_pro'        => $is_pro,
    'role_label'    => $role_label,
];

get_header();
?>

<div class="container-fluid px-0 tadaam-private-shell" id="espaceprive<?php echo esc_attr( $suffixe_css ); ?>">
    <div class="row g-0 min-vh-100">

        <!-- ===================================================== -->
        <!-- COLONNE GAUCHE : SIDEBAR STICKY (Desktop)             -->
        <!-- ===================================================== -->
        <aside class="d-none d-md-block col-md-3 col-lg-2 tadaam-sidebar" id="espaceprive_un<?php echo esc_attr( $suffixe_css ); ?>">
            <div class="tadaam-sidebar-sticky p-3">
                <?php get_template_part( 'template-parts/sidebar-prive', null, $sidebar_args ); ?>
            </div>
        </aside>

        <!-- ===================================================== -->
        <!-- COLONNE DROITE : CONTENU PRINCIPAL                    -->
        <!-- ===================================================== -->
        <div class="col-12 col-md-9 col-lg-10 tadaam-private-main" id="espaceprive_deux<?php echo esc_attr( $suffixe_css ); ?>">

            <!-- Barre d'ouverture menu mobile -->
            <div class="d-md-none bg-white border-bottom px-3 py-2 d-flex justify-content-between align-items-center">
                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#tadaamMobileSidebar" aria-controls="tadaamMobileSidebar">
                    <i class="fa-light fa-bars me-1"></i> Menu
                </button>
                <span class="small fw-semibold tadaam-text-navy"><?php echo esc_html( $role_label ); ?></span>
            </div>

            <!-- En-tête de la page privée -->
            <div class="px-3 px-md-4 pt-4 pb-3 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="h3 tadaam-text-navy mb-1"><?php echo esc_html( get_the_title() ); ?></h1>
                    <p class="small text-muted mb-0">
                        <?php echo esc_html( $role_label ); ?> — <?php echo esc_html( $oUserContext->getFirstName() ); ?>
                    </p>
                </div>

                <!-- Boutons d'action conditionnels selon le rôle (slugs canoniques) -->
                <div class="d-flex align-items-center gap-2">
                    <?php if ( $is_membre ) : ?>
                        <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="btn tadaam-btn-coral">
                            <i class="fa-light fa-user-plus me-1"></i> Ajouter un proche
                        </a>
                    <?php elseif ( $is_pro ) : ?>
                        <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="btn tadaam-btn-coral">
                            <i class="fa-light fa-plus me-1"></i> Proposer un cadeau
                        </a>
                    <?php elseif ( $is_moderateur && method_exists( $oUserContext, 'getNombreProduitsEnAttente' ) ) : ?>
                        <?php $nb_attente = $oUserContext->getNombreProduitsEnAttente(); ?>
                        <a href="<?php echo esc_url( home_url( '/moderation/' ) ); ?>" class="btn btn-warning text-dark fw-semibold">
                            <i class="fa-light fa-shield-check me-1"></i>
                            <?php echo esc_html( $nb_attente ); ?> cadeau(x) à modérer
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Contenu Gutenberg / Shortcodes du plugin moteur-cadeaux -->
            <main class="p-3 p-md-4">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) : the_post();
                        the_content();
                    endwhile;
                endif;
                ?>
            </main>
        </div>
    </div>
</div>

<!-- Offcanvas menu latéral pour mobile -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="tadaamMobileSidebar" aria-labelledby="tadaamMobileSidebarLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title tadaam-text-navy fw-bold" id="tadaamMobileSidebarLabel">🎁 Tadaam</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
    </div>
    <div class="offcanvas-body">
        <?php get_template_part( 'template-parts/sidebar-prive', null, $sidebar_args ); ?>
    </div>
</div>

<?php
get_footer();
