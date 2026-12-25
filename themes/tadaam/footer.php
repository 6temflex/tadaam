<?php
/**
 * Pied de page public fidèle à AccueilB2C.html (Desktop) & AccueilB2CMobile.html (Mobile).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$home_url = home_url( '/' );
?>
<footer class="td-footer">
    <!-- Version Desktop & Tablette -->
    <div class="td-container d-none d-md-block" style="padding-top: 48px; padding-bottom: 32px;">
        <div class="row g-4 align-items-start">
            <div class="col-md-5 d-flex flex-column gap-3">
                <a href="<?php echo esc_url( $home_url ); ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none" style="width: fit-content;" aria-label="Giftoom Accueil">
                    <?php echo tadaam_brand_svg( 32 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="td-headline-sm text-white">Giftoom</span>
                </a>
                <p class="td-body-md td-text-pretty mb-0" style="color: var(--td-primary-container); max-width: 340px;">
                    Ne soyez plus jamais à court d'idées cadeaux pour vos proches.
                </p>
                <div class="td-footer-verified" style="width: fit-content;">
                    <span class="material-symbols-outlined td-text-mint" style="font-size: 16px;" aria-hidden="true">verified</span>
                    <span>Artisans &amp; créateurs français vérifiés</span>
                </div>
            </div>

            <div class="col-md-3 d-flex flex-column gap-3">
                <h3 class="td-label-lg text-uppercase text-white mb-0" style="letter-spacing: 0.06em;">Découvrir</h3>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 td-body-md">
                    <li><a href="<?php echo esc_url( $home_url ); ?>">Accueil</a></li>
                    <li><a href="<?php echo esc_url( $home_url . '#selection-createurs' ); ?>">Idées cadeaux</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>">Créer un compte Membre</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>">Devenir Partenaire Pro</a></li>
                </ul>
            </div>

            <div class="col-md-4 d-flex flex-column gap-3">
                <h3 class="td-label-lg text-uppercase text-white mb-0" style="letter-spacing: 0.06em;">Informations</h3>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 td-body-md">
                    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/conditions-generales/' ) ); ?>">Conditions générales</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/politique-de-confidentialite/' ) ); ?>">Confidentialité</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>">Mentions légales</a></li>
                </ul>
            </div>
        </div>

        <div class="td-footer-divider mt-5 pt-4 d-flex flex-row align-items-center justify-content-between td-body-sm" style="color: var(--td-primary-container);">
            <span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Giftoom — Tous droits réservés.</span>
            <span>Propulsé par <a href="https://www.6tem9.com" target="_blank" rel="noopener noreferrer" style="text-decoration: underline; text-decoration-color: rgba(78, 205, 196, 0.7);">6tem9</a></span>
        </div>
    </div>

    <!-- Version Mobile compacte (AccueilB2CMobile.html) -->
    <div class="d-md-none px-3 py-4 d-flex flex-column gap-3">
        <div class="d-flex align-items-center justify-content-between">
            <span class="td-title-lg text-white">Giftoom</span>
            <span class="td-body-sm" style="color: var(--td-primary-container);">Propulsé par <a href="https://www.6tem9.com" target="_blank" rel="noopener noreferrer" style="text-decoration: underline; text-decoration-color: rgba(78, 205, 196, 0.7);">6tem9</a></span>
        </div>
        <div class="d-flex flex-wrap gap-3 td-body-sm">
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
            <a href="<?php echo esc_url( home_url( '/conditions-generales/' ) ); ?>">Conditions générales</a>
            <a href="<?php echo esc_url( home_url( '/politique-de-confidentialite/' ) ); ?>">Confidentialité</a>
            <a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>">Mentions légales</a>
        </div>
        <span class="td-body-sm" style="color: rgba(237, 240, 255, 0.8);">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Giftoom — Tous droits réservés.</span>
    </div>
</footer>

<?php get_template_part( 'template-parts/bottom-nav-mobile', null, [ 'mode' => 'public' ] ); ?>

<?php wp_footer(); ?>
</body>
</html>
