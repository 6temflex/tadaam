<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : TABLEAU DE BORD PARTENAIRE B2B (Vue 10 / 10b Stitch)
// =    (Shortcode [dashboard_partenaire])
// =
// ==========================================================

class cViewDashboardPartenaire
{
    public function __construct()
    {
        add_shortcode( 'dashboard_partenaire', [ $this, 'renderDashboard' ] );
    }

    public function renderDashboard() : string
    {
        if ( ! is_user_logged_in() || ! current_user_can( 'edit_produits' ) ) {
            return '<div class="td-notice is-error">Accès réservé aux partenaires professionnels.</div>';
        }

        $user_id  = get_current_user_id();
        $oPro     = new cPartenairePro( [ 'ID' => $user_id ] );
        $shopName = $oPro->getCompanyName() !== '' ? $oPro->getCompanyName() : wp_get_current_user()->display_name;
        $stats    = $oPro->getCatalogueStats();
        $hasStripe = ( $oPro->getStripeAccountId() !== '' );

        $actionsCount = (int) $stats['pending'];
        if ( ! $hasStripe ) {
            $actionsCount++;
        }
        if ( (int) $stats['total'] === 0 ) {
            $actionsCount++;
        }

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4">

            <?php if ( $oPro->getShopStatus() === 'pending' ) : ?>
                <div class="td-notice is-warning mb-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="d-inline-flex align-items-center gap-2">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">hourglass_top</span>
                        <span><strong>Boutique en cours de vérification</strong> (&lt; 24h ouvrées). Vous pouvez déjà préparer vos produits.</span>
                    </span>
                    <a href="<?php echo esc_url( home_url( '/validation-boutique/' ) ); ?>" class="td-label-md text-decoration-underline" style="color: inherit;">Suivre ma validation</a>
                </div>
            <?php endif; ?>

            <!-- En-tête pastel B2B -->
            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <h1 class="td-headline-lg mb-1">Tableau de bord Partenaire</h1>
                    <p class="td-body-md td-text-muted mb-0">
                        Performances de <strong><?php echo esc_html( $shopName ); ?></strong> sur les 30 derniers jours.
                    </p>
                </div>
                <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="td-btn td-btn-mint flex-shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">add</span>
                    <span>+ Proposer un produit</span>
                </a>
            </header>

            <!-- 4 cartes KPIs -->
            <section class="row g-3">
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-navy h-100">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="td-label-md td-text-muted">Produits en ligne</span>
                            <span class="material-symbols-outlined td-text-primary" style="font-size: 20px;" aria-hidden="true">inventory_2</span>
                        </div>
                        <p class="td-headline-lg td-tabular mb-0"><?php echo esc_html( (int) $stats['published'] ); ?></p>
                        <span class="td-label-sm td-text-secondary">sur <?php echo esc_html( (int) $stats['total'] ); ?> au catalogue</span>
                    </article>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-mint h-100">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="td-label-md td-text-muted">Vues ciblées Giftoom</span>
                            <span class="td-badge td-badge-white td-tabular" style="font-size: 11px; padding: 2px 8px;">Live</span>
                        </div>
                        <p class="td-headline-lg td-tabular mb-0"><?php echo esc_html( number_format( (int) $stats['total_vues'], 0, ',', ' ' ) ); ?></p>
                        <span class="td-body-sm td-text-muted">Affichages fiches cadeaux</span>
                    </article>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-coral h-100">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="td-label-md td-text-muted">Ajouts Boîte à idées</span>
                            <span class="material-symbols-outlined" style="font-size: 20px; color: var(--td-corail);" aria-hidden="true">favorite</span>
                        </div>
                        <p class="td-headline-lg td-tabular mb-0"><?php echo esc_html( number_format( (int) $stats['total_shortlists'], 0, ',', ' ' ) ); ?></p>
                        <span class="td-body-sm td-text-muted">Intentions d'achat</span>
                    </article>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-gold h-100">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="td-label-md td-text-muted">Clics / Ventes du mois</span>
                            <span class="material-symbols-outlined" style="font-size: 20px; color: var(--td-warning);" aria-hidden="true">ads_click</span>
                        </div>
                        <p class="td-headline-lg td-tabular mb-0"><?php echo esc_html( number_format( (int) $stats['total_clics'], 0, ',', ' ' ) ); ?></p>
                        <span class="td-body-sm td-text-muted">Tracking complet Phase 2</span>
                    </article>
                </div>
            </section>

            <!-- Graphique 30 jours + Actions requises -->
            <div class="row g-4 align-items-stretch">

                <!-- Graphique d'évolution 30 jours -->
                <div class="col-12 col-lg-8">
                    <section class="td-card p-4 h-100 d-flex flex-column justify-content-between gap-3">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                            <div>
                                <h2 class="td-title-lg mb-1">Évolution des performances (30 jours)</h2>
                                <p class="td-body-sm td-text-muted mb-0">Vues ciblées vs Ajouts en Boîte à idées</p>
                            </div>
                            <div class="d-flex align-items-center gap-3 td-label-sm">
                                <span class="d-inline-flex align-items-center gap-1">
                                    <span style="width: 10px; height: 10px; border-radius: 50%; background: var(--td-primary); display: inline-block;"></span>
                                    Vues
                                </span>
                                <span class="d-inline-flex align-items-center gap-1">
                                    <span style="width: 10px; height: 10px; border-radius: 50%; background: var(--td-turquoise); display: inline-block;"></span>
                                    Boîte à idées
                                </span>
                            </div>
                        </div>

                        <div class="w-100 pt-2">
                            <svg viewBox="0 0 600 180" class="w-100" style="height: 190px;" role="img" aria-label="Graphique indicatif des performances sur 30 jours">
                                <line x1="0" y1="40" x2="600" y2="40" stroke="#DDE3EC" stroke-dasharray="4 4"/>
                                <line x1="0" y1="90" x2="600" y2="90" stroke="#DDE3EC" stroke-dasharray="4 4"/>
                                <line x1="0" y1="140" x2="600" y2="140" stroke="#DDE3EC"/>
                                <path d="M0,130 C80,120 140,95 210,85 C280,75 340,90 420,55 C500,30 550,25 600,18 L600,140 L0,140 Z" fill="#EDF0FF"/>
                                <path d="M0,130 C80,120 140,95 210,85 C280,75 340,90 420,55 C500,30 550,25 600,18" fill="none" stroke="#192F56" stroke-width="3" stroke-linecap="round"/>
                                <path d="M0,138 C90,132 150,122 220,115 C300,108 360,112 440,92 C520,76 560,72 600,64" fill="none" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
                                <text x="0" y="165" fill="#75777F" font-size="11" font-family="Inter, sans-serif">J-30</text>
                                <text x="190" y="165" fill="#75777F" font-size="11" font-family="Inter, sans-serif">J-20</text>
                                <text x="380" y="165" fill="#75777F" font-size="11" font-family="Inter, sans-serif">J-10</text>
                                <text x="538" y="165" fill="#75777F" font-size="11" font-family="Inter, sans-serif">Aujourd'hui</text>
                            </svg>
                            <p class="td-body-sm td-text-muted mb-0 mt-1">Courbe illustrative — l'historique journalier détaillé sera activé en Phase 2.</p>
                        </div>
                    </section>
                </div>

                <!-- Actions requises -->
                <div class="col-12 col-lg-4">
                    <section class="td-card p-4 h-100 d-flex flex-column gap-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <h2 class="td-title-lg mb-0">Actions requises</h2>
                            <span class="td-badge td-badge-coral td-tabular"><?php echo esc_html( $actionsCount ); ?></span>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <?php if ( (int) $stats['total'] === 0 ) : ?>
                                <div class="p-3 rounded-3 d-flex align-items-start justify-content-between gap-2" style="background: var(--td-tertiary-container); color: var(--td-on-tertiary-container);">
                                    <div>
                                        <p class="td-label-md mb-0">Catalogue vide</p>
                                        <p class="td-body-sm mb-0">Ajoutez votre premier cadeau pour apparaître dans les résultats.</p>
                                    </div>
                                    <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="td-label-sm text-decoration-underline flex-shrink-0" style="color: inherit;">Ajouter</a>
                                </div>
                            <?php endif; ?>

                            <?php if ( ! empty( $stats['pending_list'] ) ) : ?>
                                <?php foreach ( array_slice( $stats['pending_list'], 0, 3 ) as $pendingProd ) : ?>
                                    <div class="p-3 rounded-3 border d-flex align-items-start justify-content-between gap-2" style="background: var(--td-surface); border-color: var(--td-outline-variant) !important;">
                                        <div class="min-w-0">
                                            <p class="td-label-md td-text-primary mb-0 text-truncate"><?php echo esc_html( $pendingProd->getTitre() ); ?></p>
                                            <p class="td-body-sm td-text-muted mb-0">Validation équipe en cours</p>
                                        </div>
                                        <a href="<?php echo esc_url( home_url( '/mon-catalogue/' ) ); ?>" class="td-badge td-badge-gold-solid flex-shrink-0 text-decoration-none" style="font-size: 11px;">En attente</a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="p-3 rounded-3 border d-flex align-items-center gap-2" style="background: var(--td-surface); border-color: var(--td-outline-variant) !important;">
                                    <span class="material-symbols-outlined td-text-secondary" style="font-size: 20px;" aria-hidden="true">task_alt</span>
                                    <p class="td-body-sm td-text-muted mb-0">Aucun produit en attente de validation.</p>
                                </div>
                            <?php endif; ?>

                            <?php if ( $hasStripe ) : ?>
                                <div class="p-3 rounded-3 d-flex align-items-start gap-2" style="background: var(--td-secondary-container); color: var(--td-on-secondary-container);">
                                    <span class="material-symbols-outlined flex-shrink-0" style="font-size: 20px;" aria-hidden="true">verified</span>
                                    <p class="td-body-sm mb-0">Compte Stripe Connect actif et prêt pour les virements.</p>
                                </div>
                            <?php else : ?>
                                <div class="p-3 rounded-3 d-flex align-items-start justify-content-between gap-2" style="background: var(--td-accent-container); color: var(--td-on-accent-container);">
                                    <div>
                                        <p class="td-label-md mb-0">Stripe Connect non configuré</p>
                                        <p class="td-body-sm mb-0">Requis pour les ventes directes (Phase 2).</p>
                                    </div>
                                    <a href="<?php echo esc_url( home_url( '/mon-profil-pro/' ) ); ?>" class="td-label-sm text-decoration-underline flex-shrink-0" style="color: inherit;">Configurer</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>

            </div>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewDashboardPartenaire();
