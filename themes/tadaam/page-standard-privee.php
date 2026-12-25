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
    $login_url = home_url( '/connexion/' );
    wp_safe_redirect( $login_url );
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
$bottom_mode  = 'membre';

if ( $is_moderateur && class_exists( 'cModerateur' ) ) {
    $oUserContext = new cModerateur( [ 'ID' => $current_user_id ] );
    $suffixe_css  = '_moderateur';
    $role_label   = 'Équipe Modération';
    $bottom_mode  = 'membre';
} elseif ( $is_pro && class_exists( 'cPartenairePro' ) ) {
    $oUserContext = new cPartenairePro( [ 'ID' => $current_user_id ] );
    $suffixe_css  = '_pro';
    $role_label   = 'Partenaire Pro';
    $bottom_mode  = 'pro';
} elseif ( $is_membre && class_exists( 'cMembre' ) ) {
    $oUserContext = new cMembre( [ 'ID' => $current_user_id ] );
    $suffixe_css  = '_membre';
    $role_label   = 'Membre';
    $bottom_mode  = 'membre';
} else {
    wp_die( "Vous n'avez pas les droits nécessaires pour accéder à ce tableau de bord." );
}

$display_first = $oUserContext->getFirstName() !== '' ? $oUserContext->getFirstName() : $user_obj->display_name;
if ( $is_pro && method_exists( $oUserContext, 'getCompanyName' ) && $oUserContext->getCompanyName() !== '' ) {
    $topbar_title = $oUserContext->getCompanyName();
} else {
    $topbar_title = 'Bonjour ' . $display_first;
}
$is_dashboard  = is_page( 'espace-personnel-tableau-de-bord' );
$has_custom_header = is_page( [
    'espace-personnel-tableau-de-bord',
    'mes-proches',
    'ajouter-un-proche',
    'fiche-proche',
    'tadaam-resultats',
    'fiche-cadeau',
    'mon-profil-membre',
    'mon-catalogue',
    'ajouter-un-produit',
    'modifier-produit',
    'mes-ventes',
    'mon-profil-pro',
    'moderation',
    'paiement',
    'mes-commandes',
] );

// Compteur événements du mois (pour Top App Bar Mobile membre)
$nb_events_mois = 0;
if ( $is_membre && class_exists( 'cViewDashboardMembre' ) ) {
    $nb_events_mois = count( cViewDashboardMembre::getUpcomingEvents( $oUserContext, 30 ) );
}

$sidebar_args = [
    'oUserContext'  => $oUserContext,
    'is_admin'      => $is_admin,
    'is_moderateur' => $is_moderateur,
    'is_membre'     => $is_membre,
    'is_pro'        => $is_pro,
    'role_label'    => $role_label,
    'display_first' => $display_first,
];

get_header( 'prive' );
?>

<div class="td-private-shell" id="espaceprive<?php echo esc_attr( $suffixe_css ); ?>">

    <!-- ============================================================= -->
    <!-- SIDEBAR FIXE GAUCHE (Desktop >= 992px)                        -->
    <!-- ============================================================= -->
    <aside class="td-private-sidebar" id="espaceprive_un<?php echo esc_attr( $suffixe_css ); ?>">
        <?php get_template_part( 'template-parts/sidebar-prive', null, $sidebar_args ); ?>
    </aside>

    <!-- ============================================================= -->
    <!-- TOP APP BAR MOBILE (< 992px — TableauDeBordMembreMobile.html) -->
    <!-- ============================================================= -->
    <header class="td-private-topbar-mobile">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <button type="button" class="btn btn-sm p-1 border-0 bg-transparent text-dark" data-bs-toggle="offcanvas" data-bs-target="#tadaamMobileSidebar" aria-controls="tadaamMobileSidebar" aria-label="Ouvrir le menu">
                <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">menu</span>
            </button>
            <?php echo get_avatar( $current_user_id, 36, '', esc_attr( $display_first ), [ 'class' => 'rounded-circle border flex-shrink-0', 'style' => 'object-fit: cover;' ] ); ?>
            <div class="text-truncate">
                <p class="td-title-md mb-0 text-truncate"><?php echo esc_html( $topbar_title ); ?></p>
                <p class="td-body-sm td-text-muted mb-0">
                    <?php if ( $is_membre ) : ?>
                        <?php echo esc_html( $nb_events_mois ); ?> événement<?php echo $nb_events_mois > 1 ? 's' : ''; ?> ce mois-ci
                    <?php else : ?>
                        <?php echo esc_html( $role_label ); ?>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <?php if ( $is_membre ) : ?>
            <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="td-btn td-btn-mint td-btn-sm">
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">person_add</span>
                <span>+ Proche</span>
            </a>
        <?php elseif ( $is_pro ) : ?>
            <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="td-btn td-btn-mint td-btn-sm">
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">add</span>
                <span>+ Produit</span>
            </a>
        <?php endif; ?>
    </header>

    <!-- ============================================================= -->
    <!-- ZONE DE CONTENU PRINCIPALE                                    -->
    <!-- ============================================================= -->
    <main class="td-private-main td-private-main-has-bnav" id="espaceprive_deux<?php echo esc_attr( $suffixe_css ); ?>">
        <?php
        $rendered_content = '';
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                ob_start();
                the_content();
                $rendered_content .= (string) ob_get_clean();
            endwhile;
        endif;

        // Si le tableau de bord membre ou partenaire est vide dans WP, on rend automatiquement le bon dashboard
        $plain_content = trim( wp_strip_all_tags( $rendered_content ) );
        if ( $is_dashboard && $is_membre && $plain_content === '' && shortcode_exists( 'dashboard_membre' ) ) {
            echo do_shortcode( '[dashboard_membre]' );
        } elseif ( $is_dashboard && $is_pro && $plain_content === '' && shortcode_exists( 'dashboard_partenaire' ) ) {
            echo do_shortcode( '[dashboard_partenaire]' );
        } elseif ( $is_dashboard && $is_moderateur && ! $is_pro && ! $is_membre && $plain_content === '' && shortcode_exists( 'moderation_tadaam' ) ) {
            echo do_shortcode( '[moderation_tadaam]' );
        } else {
            if ( ! $has_custom_header ) :
                ?>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--td-outline-variant) !important;">
                    <div>
                        <h1 class="td-headline-md mb-0"><?php echo esc_html( get_the_title() ); ?></h1>
                        <p class="td-body-sm td-text-muted mb-0"><?php echo esc_html( $role_label ); ?> &mdash; <?php echo esc_html( $display_first ); ?></p>
                    </div>
                    <?php if ( $is_membre ) : ?>
                        <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="td-btn td-btn-mint">
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">person_add</span>
                            <span>+ Ajouter un proche</span>
                        </a>
                    <?php elseif ( $is_pro ) : ?>
                        <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="td-btn td-btn-tadaam">
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add</span>
                            <span>Proposer un cadeau</span>
                        </a>
                    <?php elseif ( $is_moderateur && method_exists( $oUserContext, 'getNombreProduitsEnAttente' ) ) : ?>
                        <a href="<?php echo esc_url( home_url( '/moderation/' ) ); ?>" class="td-btn td-btn-gold">
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">shield</span>
                            <span><?php echo esc_html( $oUserContext->getNombreProduitsEnAttente() ); ?> cadeau(x) à modérer</span>
                        </a>
                    <?php endif; ?>
                </div>
                <?php
            endif;

            echo $rendered_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        ?>
    </main>

</div>

<!-- Tiroir Offcanvas mobile (accès complet au menu) -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="tadaamMobileSidebar" aria-labelledby="tadaamMobileSidebarLabel" style="width: 280px;">
    <div class="offcanvas-header border-bottom" style="border-color: var(--td-outline-variant) !important;">
        <div class="d-flex align-items-center gap-2" id="tadaamMobileSidebarLabel">
            <?php echo tadaam_brand_svg( 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span class="td-headline-sm">Giftoom</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <?php get_template_part( 'template-parts/sidebar-prive', null, $sidebar_args ); ?>
    </div>
</div>

<!-- Bottom Navigation Bar Native App Mobile -->
<?php get_template_part( 'template-parts/bottom-nav-mobile', null, [ 'mode' => $bottom_mode ] ); ?>

<?php wp_footer(); ?>
</body>
</html>
