<?php
/**
 * Barre de navigation publique fidèle aux maquettes Stitch :
 * - Header Pro sombre (#192F56) : DevenirPartenaire, ConnexionPartenaire, InscriptionPartenaire, ValidationBoutique
 * - Header B2C clair : Accueil, Connexion, Inscription Membre
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_partner_page    = is_page_template( 'page-devenir-partenaire.php' ) || is_page( 'devenir-partenaire' );
$is_validation_page = is_page_template( 'page-validation-boutique.php' ) || is_page( 'validation-boutique' );
$is_pro_auth        = is_page_template( 'page-connexion-partenaire.php' )
    || is_page_template( 'page-inscription-partenaire.php' )
    || is_page( [ 'connexion-partenaire', 'inscription-partenaire' ] );
$is_pro_header      = $is_partner_page || $is_pro_auth || $is_validation_page;
$is_login_page      = is_page_template( 'page-connexion.php' ) || is_page( 'connexion' );
$is_signup_page     = is_page_template( 'page-inscription-membre.php' ) || is_page( 'inscription-membre' );
$home_url           = home_url( '/' );
?>
<?php if ( $is_pro_header ) : ?>
<header id="menuPublic" class="td-public-header td-public-header-pro">
    <div class="td-container td-header-inner">
        <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>" class="td-brand" aria-label="Accueil Giftoom Pro">
            <?php echo tadaam_brand_svg( 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span class="td-brand-name text-white">Giftoom</span>
            <span class="td-badge" style="background: var(--td-turquoise); color: var(--td-primary); font-size: 11px; padding: 2px 8px; text-transform: uppercase; letter-spacing: 0.04em;">Pro</span>
        </a>

        <?php if ( ! $is_validation_page ) : ?>
            <nav class="td-public-nav" aria-label="Navigation Partenaires">
                <?php if ( $is_partner_page ) : ?>
                    <a href="<?php echo esc_url( $home_url . '#comment-ca-marche' ); ?>">Comment ça marche</a>
                    <a href="<?php echo esc_url( $home_url . '#selection-createurs' ); ?>">Idées cadeaux</a>
                    <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>" class="td-nav-pro-active" aria-current="page">Devenir Partenaire</a>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>">Devenir Partenaire</a>
                    <a href="<?php echo esc_url( home_url( '/devenir-partenaire/#modes-de-vente' ) ); ?>">Tarifs &amp; Stripe</a>
                    <a href="<?php echo esc_url( $home_url ); ?>">Espace Membre B2C</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

        <div class="td-header-actions">
            <?php if ( $is_validation_page && is_user_logged_in() ) :
                $oCurPro  = class_exists( 'cPartenairePro' ) ? new cPartenairePro( [ 'ID' => get_current_user_id() ] ) : null;
                $shopLbl  = ( $oCurPro && $oCurPro->getCompanyName() !== '' ) ? $oCurPro->getCompanyName() : wp_get_current_user()->display_name;
            ?>
                <div class="d-none d-sm-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill" style="background: rgba(255,255,255,0.1); color: var(--td-primary-container); font-size: 13px; font-weight: 600;">
                    <span class="material-symbols-outlined" style="font-size: 16px; color: var(--td-turquoise);" aria-hidden="true">storefront</span>
                    <span><?php echo esc_html( $shopLbl ); ?></span>
                </div>
                <a href="<?php echo esc_url( wp_logout_url( home_url( '/devenir-partenaire/' ) ) ); ?>" class="td-btn td-btn-sm td-btn-pro-ghost">Déconnexion</a>
            <?php elseif ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ); ?>" class="td-btn td-btn-mint-pro">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">dashboard</span>
                    <span>Mon espace Pro</span>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/connexion-partenaire/' ) ); ?>" class="td-btn td-btn-pro-ghost td-btn-desktop-only"><?php echo $is_partner_page ? 'Espace Pro' : 'Connexion Pro'; ?></a>
                <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-mint-pro td-btn-desktop-only">Ouvrir ma boutique</a>
                <a href="<?php echo esc_url( home_url( '/connexion-partenaire/' ) ); ?>" class="td-btn td-btn-sm td-btn-pro-ghost td-btn-mobile-only"><?php echo $is_partner_page ? 'Espace Pro' : 'Connexion'; ?></a>
                <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-sm td-btn-mint-pro td-btn-mobile-only">Ouvrir</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php else : ?>
<header id="menuPublic" class="td-public-header">
    <div class="td-container td-header-inner">
        <a href="<?php echo esc_url( $home_url ); ?>" class="td-brand" aria-label="Accueil Giftoom">
            <?php echo tadaam_brand_svg( 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span class="td-brand-name">Giftoom</span>
        </a>

        <nav class="td-public-nav" aria-label="Navigation principale">
            <a href="<?php echo esc_url( $home_url . '#comment-ca-marche' ); ?>">Comment ça marche</a>
            <a href="<?php echo esc_url( $home_url . '#selection-createurs' ); ?>">Idées cadeaux</a>
            <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>">Devenir Partenaire</a>
        </nav>

        <div class="td-header-actions">
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ); ?>" class="td-btn td-btn-secondary">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">dashboard</span>
                    <span>Mon espace</span>
                </a>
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
