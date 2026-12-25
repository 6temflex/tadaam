<?php
/**
 * Pied de page global du thème Tadaam.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<footer class="tadaam-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-md-4">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tadaam-footer-brand text-decoration-none">
                    🎁 Tadaam
                </a>
                <p class="text-white-50 mt-2 mb-0 small">
                    Ne soyez plus jamais à court d'idées cadeaux pour vos proches.
                </p>
            </div>

            <div class="col-6 col-md-4">
                <h6 class="text-white text-uppercase small fw-bold mb-3">Découvrir</h6>
                <ul class="list-unstyled tadaam-footer-links mb-0">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>">Créer un compte Membre</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>">Devenir Partenaire Pro</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4">
                <h6 class="text-white text-uppercase small fw-bold mb-3">Informations</h6>
                <ul class="list-unstyled tadaam-footer-links mb-0">
                    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/conditions-generales/' ) ); ?>">Conditions générales</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>">Mentions légales</a></li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary opacity-25 my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-white-50 gap-2">
            <span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Tadaam — Tous droits réservés.</span>
            <span>Propulsé par <a href="https://www.6tem9.com" class="text-white-50 text-decoration-underline" target="_blank" rel="noopener noreferrer">6tem9</a></span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
