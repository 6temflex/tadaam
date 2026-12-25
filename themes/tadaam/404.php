<?php
/**
 * Page d'erreur 404 fidèle aux maquettes Stitch `21. Erreur 404` et `21b. Erreur 404 Mobile`.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="td-gradient-pastel td-auth-wrap flex-grow-1">
    <div class="td-blob td-blob-gold" aria-hidden="true"></div>
    <div class="td-blob td-blob-mint" aria-hidden="true"></div>

    <div class="td-404-card td-relative-z">
        <!-- Badge Erreur 404 -->
        <div class="td-badge td-badge-coral">
            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">sentiment_dissatisfied</span>
            <span>Erreur 404</span>
        </div>

        <!-- Visuel typographique fort : 4 [cadeau] 4 -->
        <div class="td-404-number" aria-hidden="true">
            <span class="td-404-digit">4</span>
            <span class="td-404-emblem">
                <span class="material-symbols-outlined" aria-hidden="true">redeem</span>
            </span>
            <span class="td-404-digit">4</span>
        </div>

        <!-- Titre & Sous-titre -->
        <div class="d-flex flex-column gap-2" style="max-width: 440px;">
            <h1 class="td-headline-lg td-text-balance mb-0">
                Oups, ce cadeau est introuvable !
            </h1>
            <p class="td-body-lg td-text-muted td-text-pretty mb-0">
                La page que vous cherchez a peut-être été déplacée, ou l'idée cadeau n'existe plus.
            </p>
        </div>

        <!-- Actions principales -->
        <div class="td-404-actions">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="td-btn td-btn-tadaam td-btn-lg">
                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">home</span>
                <span>Retour à l'accueil</span>
            </a>
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="td-btn td-btn-secondary td-btn-lg">
                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">mail</span>
                <span>Contacter l'équipe</span>
            </a>
        </div>

        <!-- 3 liens rapides en pied de carte (ligne desktop, liste à chevrons mobile) -->
        <div class="td-404-links">
            <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="td-404-quick-link">
                <span class="d-inline-flex align-items-center gap-2">
                    <span class="material-symbols-outlined td-text-secondary" style="font-size: 18px;" aria-hidden="true">group</span>
                    <span>Mes proches</span>
                </span>
                <span class="material-symbols-outlined td-404-chevron d-md-none" aria-hidden="true">chevron_right</span>
            </a>
            <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>" class="td-404-quick-link">
                <span class="d-inline-flex align-items-center gap-2">
                    <span class="material-symbols-outlined td-text-secondary" style="font-size: 18px;" aria-hidden="true">storefront</span>
                    <span>Devenir Partenaire Pro</span>
                </span>
                <span class="material-symbols-outlined td-404-chevron d-md-none" aria-hidden="true">chevron_right</span>
            </a>
            <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-404-quick-link">
                <span class="d-inline-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 18px; color: var(--td-accent-deep);" aria-hidden="true">login</span>
                    <span>Se connecter</span>
                </span>
                <span class="material-symbols-outlined td-404-chevron d-md-none" aria-hidden="true">chevron_right</span>
            </a>
        </div>
    </div>
</main>

<?php
get_footer();
