<?php
/**
 * Barre de navigation publique fidèle aux maquettes Stitch :
 * - Desktop B2C : AccueilB2C.html / DevenirPartenaire.html
 * - Header Pro sombre : ConnexionPartenaire.html / InscriptionPartenaire.html
 * - Mobile : App Bar compacte
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_partner_page = is_page_template( 'page-devenir-partenaire.php' ) || is_page( 'devenir-partenaire' );
$is_pro_auth     = is_page_template( 'page-connexion-partenaire.php' )
    || is_page_template( 'page-inscription-partenaire.php' )
    || is_page( [ 'connexion-partenaire', 'inscription-partenaire' ] );
$is_login_page   = is_page_template( 'page-connexion.php' ) || is_page( 'connexion' );
$is_signup_page  = is_page_template( 'page-inscription-membre.php' ) || is_page( 'inscription-membre' );
$home_url        = home_url( '/' );
?>
<?php if ( $is_pro_auth ) : ?>
<header id="menuPublic" class="td-public-header td-public-header-pro">
    <div class="td-container td-header-inner">
        <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>" class="td-brand" aria-label="Tadaam Pro Accueil">
            <?php echo tadaam_brand_svg( 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span class="td-brand-name text-white">Tadaam</span>
            <span class="td-badge" style="background: var(--td-turquoise); color: var(--td-primary); font-size: 11px; padding: 2px 8px; text-transform: uppercase; letter-spacing: 0.04em;">Pro</span>
        </a>

        <nav class="td-public-nav" aria-label="Navigation Partenaires">
            <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>">Devenir Partenaire</a>
            <a href="<?php echo esc_url( home_url( '/devenir-partenaire/#modes-de-vente' ) ); ?>">Tarifs &amp; Stripe</a>
            <a href="<?php echo esc_url( $home_url ); ?>">Espace Membre B2C</a>
        </nav>

        <div class="td-header-actions">
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ); ?>" class="td-btn td-btn-mint">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">dashboard</span>
                    <span>Mon espace Pro</span>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/connexion-partenaire/' ) ); ?>" class="td-btn td-btn-pro-ghost td-btn-desktop-only">Connexion Pro</a>
                <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-mint td-btn-desktop-only">Ouvrir ma boutique</a>
                <a href="<?php echo esc_url( home_url( '/connexion-partenaire/' ) ); ?>" class="td-btn td-btn-sm td-btn-pro-ghost td-btn-mobile-only">Connexion</a>
                <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-sm td-btn-mint td-btn-mobile-only">Ouvrir</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php else : ?>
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
                <a href="<?php echo esc_url( home_url( '/connexion-partenaire/' ) ); ?>" class="td-btn td-btn-secondary td-btn-desktop-only">Espace Pro</a>
                <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-primary td-btn-desktop-only">Ouvrir ma boutique</a>
                <a href="<?php echo esc_url( home_url( '/connexion-partenaire/' ) ); ?>" class="td-btn td-btn-sm td-btn-mobile-soft td-btn-mobile-only">Espace Pro</a>
                <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-sm td-btn-primary td-btn-mobile-only">Ouvrir</a>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-btn td-btn-secondary td-btn-desktop-only<?php echo $is_login_page ? ' td-btn-nav-active' : ''; ?>">Connexion</a>
                <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="td-btn td-btn-primary td-btn-desktop-only">Créer un compte gratuit</a>
                <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-btn td-btn-sm td-btn-mobile-soft td-btn-mobile-only<?php echo $is_login_page ? ' td-btn-nav-active' : ''; ?>">Connexion</a>
                <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="td-btn td-btn-sm td-btn-primary td-btn-mobile-only<?php echo $is_signup_page ? ' td-btn-nav-active' : ''; ?>">S'inscrire</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php endif; ?>
