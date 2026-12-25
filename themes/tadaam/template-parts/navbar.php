<?php
/**
 * Barre de navigation publique fidèle aux maquettes Stitch :
 * - Desktop : AccueilB2C.html / DevenirPartenaire.html
 * - Mobile  : App Bar compacte (AccueilB2CMobile.html / ConnexionMobile.html)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_partner_page = is_page_template( 'page-devenir-partenaire.php' ) || is_page( 'devenir-partenaire' );
$is_login_page   = is_page_template( 'page-connexion.php' ) || is_page( 'connexion' );
$is_signup_page  = is_page_template( 'page-inscription-membre.php' ) || is_page( 'inscription-membre' );
$home_url        = home_url( '/' );
?>
<header id="menuPublic" class="td-public-header">
    <div class="td-container td-header-inner">
        <a href="<?php echo esc_url( $home_url ); ?>" class="td-brand" aria-label="Accueil Tadaam">
            <?php echo tadaam_brand_svg( 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span class="td-brand-name">Tadaam</span>
        </a>

        <nav class="td-public-nav" aria-label="Navigation principale">
            <a href="<?php echo esc_url( $home_url . '#comment-ca-marche' ); ?>">Comment ça marche</a>
            <a href="<?php echo esc_url( $home_url . '#selection-createurs' ); ?>">Idées cadeaux</a>
            <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>"<?php echo $is_partner_page ? ' aria-current="page"' : ''; ?>>Devenir Partenaire</a>
        </nav>

        <div class="td-header-actions">
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ); ?>" class="td-btn td-btn-secondary">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">dashboard</span>
                    <span>Mon espace</span>
                </a>
            <?php elseif ( $is_partner_page ) : ?>
                <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-btn td-btn-secondary td-btn-desktop-only">Espace Pro</a>
                <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-primary td-btn-desktop-only">Ouvrir ma boutique</a>
                <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-btn td-btn-sm td-btn-mobile-soft td-btn-mobile-only">Espace Pro</a>
                <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-sm td-btn-primary td-btn-mobile-only">Ouvrir</a>
            <?php else : ?>
                <!-- Boutons Desktop -->
                <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-btn td-btn-secondary td-btn-desktop-only<?php echo $is_login_page ? ' td-btn-nav-active' : ''; ?>">Connexion</a>
                <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="td-btn td-btn-primary td-btn-desktop-only">Créer un compte gratuit</a>
                <!-- Boutons Mobile compacts -->
                <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-btn td-btn-sm td-btn-mobile-soft td-btn-mobile-only<?php echo $is_login_page ? ' td-btn-nav-active' : ''; ?>">Connexion</a>
                <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="td-btn td-btn-sm td-btn-primary td-btn-mobile-only<?php echo $is_signup_page ? ' td-btn-nav-active' : ''; ?>">S'inscrire</a>
            <?php endif; ?>
        </div>
    </div>
</header>
