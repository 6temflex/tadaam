<?php
/*
Template Name: Validation Boutique Partenaire
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! is_user_logged_in() ) {
    wp_safe_redirect( home_url( '/connexion-partenaire/' ) );
    exit;
}

$user_id   = get_current_user_id();
$user      = wp_get_current_user();
$oPro      = class_exists( 'cPartenairePro' ) ? new cPartenairePro( [ 'ID' => $user_id ] ) : null;
$shopName  = ( $oPro && $oPro->getCompanyName() !== '' ) ? $oPro->getCompanyName() : $user->display_name;
$shopUrl   = $oPro ? $oPro->getShopUrl() : '';
$shopLogo  = $oPro ? $oPro->getShopLogo() : '';
$sellMode  = $oPro ? $oPro->getPreferredSellMode() : 'direct';
$isValid   = ( $oPro && $oPro->getShopStatus() === 'verified' );

get_header();
?>
<main class="flex-grow-1 d-flex flex-column">

    <!-- En-tête mobile sombre (ValidationBoutiqueMobile.html) -->
    <div class="td-validation-mobile-header d-md-none">
        <div class="td-blob td-blob-pro-mint" style="width: 180px; height: 180px; top: -60px; right: -60px;" aria-hidden="true"></div>
        <div class="td-relative-z d-flex flex-column gap-2">
            <span class="td-badge align-self-start <?php echo $isValid ? 'td-badge-mint' : 'td-badge-gold-solid'; ?>">
                <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true"><?php echo $isValid ? 'verified' : 'hourglass_top'; ?></span>
                <span><?php echo $isValid ? 'Boutique active' : 'Vérification < 24h ouvrées'; ?></span>
            </span>
            <h1 class="td-headline-md text-white mb-0"><?php echo $isValid ? 'Boutique validée !' : 'Boutique en attente'; ?></h1>
            <p class="td-body-sm mb-0" style="color: var(--td-primary-container);">
                <?php echo $isValid ? 'Votre espace Giftoom Pro est actif et prêt à recevoir vos créations.' : 'Votre dossier est entre de bonnes mains. Notification par email dès validation.'; ?>
            </p>
        </div>
    </div>

    <div class="td-container flex-grow-1 d-flex align-items-center justify-content-center py-4 py-md-5">
        <div class="td-card td-card-xl td-card-top-mint p-4 p-md-5 w-100 d-flex flex-column gap-4" style="max-width: 680px;">

            <!-- En-tête desktop (ValidationBoutique.html) -->
            <div class="d-none d-md-flex flex-column align-items-center text-center gap-3">
                <span class="td-step-icon <?php echo $isValid ? 'td-step-icon-mint' : ''; ?>" style="width: 64px; height: 64px; <?php echo $isValid ? '' : 'background: var(--td-secondary-container); color: var(--td-secondary); border: 1px solid rgba(78,205,196,0.45);'; ?>">
                    <span class="material-symbols-outlined" style="font-size: 32px;" aria-hidden="true"><?php echo $isValid ? 'verified' : 'hourglass_top'; ?></span>
                </span>

                <span class="td-badge <?php echo $isValid ? 'td-badge-mint' : 'td-badge-gold-solid'; ?>">
                    <span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true"><?php echo $isValid ? 'check_circle' : 'schedule'; ?></span>
                    <span><?php echo $isValid ? 'Boutique vérifiée et active' : 'Vérification en cours · Délai moyen < 24h ouvrées'; ?></span>
                </span>

                <div style="max-width: 500px;">
                    <h1 class="td-headline-lg mb-2">
                        <?php echo $isValid ? 'Votre boutique Giftoom Pro est activée !' : 'Votre demande de boutique est bien enregistrée !'; ?>
                    </h1>
                    <p class="td-body-md td-text-muted mb-0">
                        <?php echo $isValid
                            ? 'Vous pouvez publier vos produits, suivre vos statistiques et encaisser vos ventes cadeaux.'
                            : "Notre équipe vérifie l'authenticité de votre atelier afin de garantir la confiance des acheteurs. Vous recevrez un email dès l'activation."; ?>
                    </p>
                </div>
            </div>

            <!-- Récapitulatif boutique soumise -->
            <div class="p-3 rounded-4 border d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3" style="background: var(--td-surface); border-color: var(--td-outline-variant) !important;">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <div class="rounded-3 border overflow-hidden flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: var(--td-surface-variant); border-color: var(--td-outline-variant) !important;">
                        <?php if ( $shopLogo !== '' ) : ?>
                            <img src="<?php echo esc_url( $shopLogo ); ?>" alt="<?php echo esc_attr( $shopName ); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else : ?>
                            <span class="material-symbols-outlined td-text-secondary" style="font-size: 24px;" aria-hidden="true">storefront</span>
                        <?php endif; ?>
                    </div>
                    <div class="min-w-0">
                        <p class="td-title-md mb-0 text-truncate"><?php echo esc_html( $shopName ); ?></p>
                        <p class="td-body-sm td-text-muted mb-0 text-truncate">
                            <?php echo esc_html( $user->user_email ); ?>
                            <?php if ( $shopUrl !== '' ) : ?>
                                &middot; <?php echo esc_html( $shopUrl ); ?>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                <span class="td-badge td-badge-mint flex-shrink-0 align-self-start align-self-sm-center">
                    <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true"><?php echo $sellMode === 'affiliation' ? 'open_in_new' : 'payments'; ?></span>
                    <span><?php echo $sellMode === 'affiliation' ? 'Affiliation' : 'Vente directe Stripe'; ?></span>
                </span>
            </div>

            <!-- Timeline 3 étapes -->
            <div class="d-flex flex-column gap-3">
                <h2 class="td-title-md mb-0">Prochaines étapes</h2>
                <ol class="td-timeline">
                    <li class="td-timeline-item">
                        <span class="td-timeline-dot is-done">
                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">check</span>
                        </span>
                        <div>
                            <p class="td-label-lg td-text-primary mb-0">1. Compte &amp; dossier boutique créés</p>
                            <p class="td-body-sm td-text-muted mb-0">Vos informations professionnelles ont été transmises avec succès.</p>
                        </div>
                    </li>
                    <li class="td-timeline-item">
                        <span class="td-timeline-dot <?php echo $isValid ? 'is-done' : 'is-current'; ?>">
                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true"><?php echo $isValid ? 'check' : 'verified_user'; ?></span>
                        </span>
                        <div>
                            <p class="td-label-lg td-text-primary mb-0">2. Contrôle qualité par l'équipe Giftoom <?php echo $isValid ? '(validé)' : '(en cours)'; ?></p>
                            <p class="td-body-sm td-text-muted mb-0">Validation de votre SIRET et de votre univers créatif sous 24h ouvrées.</p>
                        </div>
                    </li>
                    <li class="td-timeline-item">
                        <span class="td-timeline-dot <?php echo $isValid ? 'is-done' : ''; ?>">
                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true"><?php echo $isValid ? 'check' : 'rocket_launch'; ?></span>
                        </span>
                        <div>
                            <p class="td-label-lg <?php echo $isValid ? 'td-text-primary' : 'td-text-muted'; ?> mb-0">3. Activation du catalogue &amp; Stripe Connect</p>
                            <p class="td-body-sm td-text-muted mb-0">Vos produits deviennent visibles dans les recommandations &laquo; Giftoom ! &raquo;.</p>
                        </div>
                    </li>
                </ol>
            </div>

            <!-- Actions -->
            <div class="border-top pt-4 d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2" style="border-color: var(--td-outline-variant) !important;">
                <a href="<?php echo esc_url( $isValid ? home_url( '/espace-personnel-tableau-de-bord/' ) : home_url( '/devenir-partenaire/' ) ); ?>" class="td-btn td-btn-outline">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true"><?php echo $isValid ? 'dashboard' : 'home'; ?></span>
                    <span><?php echo $isValid ? 'Mon tableau de bord' : "Retour à l'accueil Pro"; ?></span>
                </a>
                <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="td-btn td-btn-mint">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add_box</span>
                    <span>Préparer mon premier produit</span>
                </a>
            </div>

            <p class="td-body-sm td-text-muted text-center mb-0">
                Une question sur votre dossier ? Écrivez-nous à <a href="mailto:partenaires@tadaam.fr" class="td-text-secondary fw-semibold text-decoration-none">partenaires@tadaam.fr</a>
            </p>
        </div>
    </div>
</main>
<?php
get_footer();
