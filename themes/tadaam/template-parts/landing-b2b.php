<?php
/**
 * Vue 2 — Devenir Partenaire (Landing B2B) fidèle à la Planche 2 mise à jour
 * (screens/02-landing-b2b/DevenirPartenaire.html & DevenirPartenaireMobile.html) :
 * Univers Giftoom Pro Bleu Nuit (#192F56) & Turquoise Menthe (#4ECDC4).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$atelier_logo = get_template_directory_uri() . '/assets/img/stitch/atelier_logo.jpg';
?>
<main class="flex-grow-1">

    <!-- Hero orienté ROI (Univers Giftoom Pro Bleu Nuit) -->
    <section class="td-b2b-hero-dark">
        <div class="td-blob td-blob-pro-mint" aria-hidden="true"></div>
        <div class="td-blob td-blob-pro-gold" aria-hidden="true"></div>

        <div class="td-container td-section td-relative-z">
            <div class="td-hero-grid align-items-center">

                <div class="td-col-7 d-flex flex-column gap-3 gap-md-4">
                    <div class="td-badge align-self-start" style="background: rgba(255,255,255,0.1); color: var(--td-turquoise); border: 1px solid rgba(78,205,196,0.35);">
                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">storefront</span>
                        <span>Pour créateurs, artisans &amp; e-commerçants</span>
                    </div>

                    <h1 class="td-display-lg text-white td-text-balance mb-0">
                        Mettez vos produits devant les bons acheteurs, au bon moment
                    </h1>

                    <p class="td-body-lg mb-0" style="max-width: 60ch; color: var(--td-primary-container);">
                        Zéro publicité à perte. L'algorithme Giftoom recommande vos créations uniquement aux membres dont les proches célèbrent bientôt un événement et partagent vos centres d'intérêt.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-mint-pro td-btn-lg">
                            <span>Créer mon compte Partenaire</span>
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
                        </a>
                        <span class="td-body-md" style="color: var(--td-primary-container);">Inscription gratuite &middot; Sans abonnement mensuel</span>
                    </div>
                </div>

                <!-- Bloc Preuve de valeur : Statistiques Atelier L'Écume -->
                <div class="td-col-5">
                    <div class="td-card td-card-xl td-card-top-mint p-4 d-flex flex-column gap-3" style="color: var(--td-on-surface);">
                        <div class="d-flex align-items-center justify-content-between pb-3 border-bottom" style="border-color: var(--td-outline-variant) !important;">
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo esc_url( $atelier_logo ); ?>" alt="Logo Atelier L'Écume" class="rounded-circle border" style="width: 40px; height: 40px; object-fit: cover; border-color: var(--td-outline-variant) !important;">
                                <div>
                                    <h2 class="td-title-md mb-0">Atelier L'Écume</h2>
                                    <p class="td-body-sm td-text-muted mb-0">Aperçu des performances (30 j)</p>
                                </div>
                            </div>
                            <span class="td-badge td-badge-mint">Vérifié</span>
                        </div>

                        <div class="row g-2">
                            <div class="col-4">
                                <div class="td-kpi-box td-kpi-mint h-100">
                                    <span class="td-body-sm td-text-muted">Vues ciblées</span>
                                    <span class="td-headline-md td-tabular">4 820</span>
                                    <span class="td-label-sm td-text-secondary">+24 %</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="td-kpi-box td-kpi-gold h-100">
                                    <span class="td-body-sm td-text-muted">Boîtes à idées</span>
                                    <span class="td-headline-md td-tabular">318</span>
                                    <span class="td-label-sm td-text-secondary">+19 %</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="td-kpi-box td-kpi-coral h-100">
                                    <span class="td-body-sm td-text-muted">Clics / Ventes</span>
                                    <span class="td-headline-md td-tabular">94</span>
                                    <span class="td-label-sm td-text-secondary">Conv. 6,8 %</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 d-flex align-items-center gap-2" style="background-color: var(--td-tertiary-container); color: var(--td-on-tertiary-container);">
                            <span class="material-symbols-outlined flex-shrink-0" style="font-size: 20px;" aria-hidden="true">verified</span>
                            <p class="td-body-sm mb-0">&laquo; 72 % de nos commandes Giftoom proviennent de rappels d'anniversaire à J-7. &raquo;</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Comparatif visuel des 2 modes de vente -->
    <section id="modes-de-vente" class="bg-white border-bottom td-section" style="border-color: var(--td-outline-variant) !important;">
        <div class="td-container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;">
                <h2 class="td-headline-lg mb-2">Deux modes de vente adaptés à votre activité</h2>
                <p class="td-body-lg td-text-muted mb-0">Choisissez produit par produit entre l'encaissement intégré ou la redirection vers votre site.</p>
            </div>

            <div class="row g-4">
                <!-- Mode 1 : Vente Directe -->
                <div class="col-md-6">
                    <article class="td-mode-card td-mode-direct">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="td-badge" style="background-color: var(--td-secondary); color: #fff; padding: 6px 14px;">Recommandé &middot; Achat 1 clic</span>
                                <span class="material-symbols-outlined td-text-secondary" style="font-size: 26px;" aria-hidden="true">credit_score</span>
                            </div>
                            <h3 class="td-headline-md mb-0">Vente Directe sur Giftoom</h3>
                            <p class="td-body-md td-text-muted mb-0">
                                L'acheteur règle directement sur Giftoom via Stripe Connect sécurisé. Vous recevez la commande et l'expédiez depuis votre espace pro.
                            </p>
                            <ul class="list-unstyled d-flex flex-column gap-2 mb-0 td-body-md">
                                <li class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined td-text-secondary" style="font-size: 18px;" aria-hidden="true">check_circle</span>
                                    <span>Paiement Stripe sécurisé &amp; virements automatiques</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined td-text-secondary" style="font-size: 18px;" aria-hidden="true">check_circle</span>
                                    <span>Taux de conversion optimal (zéro friction)</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined td-text-secondary" style="font-size: 18px;" aria-hidden="true">check_circle</span>
                                    <span>Commission transparente de 15 % uniquement sur vente</span>
                                </li>
                            </ul>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-mint td-btn-lg td-btn-block">
                            Vendre en direct avec Stripe
                        </a>
                    </article>
                </div>

                <!-- Mode 2 : Affiliation -->
                <div class="col-md-6">
                    <article class="td-mode-card td-mode-affiliate">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="td-badge" style="background-color: var(--td-primary); color: #fff; padding: 6px 14px;">Trafic qualifié</span>
                                <span class="material-symbols-outlined td-text-navy" style="font-size: 26px;" aria-hidden="true">open_in_new</span>
                            </div>
                            <h3 class="td-headline-md mb-0">Lien d'Affiliation</h3>
                            <p class="td-body-md td-text-muted mb-0">
                                Idéal si vous avez déjà votre propre e-commerce (Shopify, WooCommerce). Giftoom redirige l'acheteur qualifié vers votre fiche produit.
                            </p>
                            <ul class="list-unstyled d-flex flex-column gap-2 mb-0 td-body-md">
                                <li class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined td-text-navy" style="font-size: 18px;" aria-hidden="true">check_circle</span>
                                    <span>Gestion de stock inchangée sur votre boutique</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined td-text-navy" style="font-size: 18px;" aria-hidden="true">check_circle</span>
                                    <span>Suivi détaillé des clics sortants en temps réel</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined td-text-navy" style="font-size: 18px;" aria-hidden="true">check_circle</span>
                                    <span>Mise en ligne de vos fiches en 5 minutes</span>
                                </li>
                            </ul>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-btn td-btn-primary td-btn-lg td-btn-block">
                            Connecter mes liens produits
                        </a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulaire rapide d'inscription Partenaire -->
    <section id="demande-partenaire" class="td-section" style="background-color: var(--td-surface);">
        <div class="td-container" style="max-width: 780px;">
            <div class="td-card td-card-xl td-card-top-mint p-4 p-md-5">
                <h2 class="td-headline-md mb-1">Demander l'ouverture de votre espace Partenaire</h2>
                <p class="td-body-md td-text-muted mb-4">Validation sous 24 h ouvrées par notre équipe curation.</p>

                <div id="partner-lead-message" class="td-notice" role="status" aria-live="polite"></div>

                <form id="form-demande-partenaire" class="row g-3" novalidate>
                    <div class="col-sm-6">
                        <label for="partner_lead_company" class="d-flex flex-column gap-1">
                            <span class="td-label-md td-text-navy">Nom de votre marque / atelier</span>
                            <input type="text" id="partner_lead_company" name="company" class="td-input" style="background-color: var(--td-surface);" placeholder="Ex : Atelier L'Écume" required>
                        </label>
                    </div>
                    <div class="col-sm-6">
                        <label for="partner_lead_email" class="d-flex flex-column gap-1">
                            <span class="td-label-md td-text-navy">Email professionnel</span>
                            <input type="email" id="partner_lead_email" name="email" class="td-input" style="background-color: var(--td-surface);" placeholder="bonjour@atelier-ecume.fr" autocomplete="email" spellcheck="false" required>
                        </label>
                    </div>
                    <div class="col-12">
                        <label for="partner_lead_url" class="d-flex flex-column gap-1">
                            <span class="td-label-md td-text-navy">Site web ou boutique en ligne</span>
                            <input type="url" id="partner_lead_url" name="url" class="td-input" style="background-color: var(--td-surface);" placeholder="https://atelier-ecume.fr">
                        </label>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" id="btn-partner-lead" class="td-btn td-btn-mint td-btn-lg td-btn-block">
                            Envoyer ma demande partenaire
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

</main>
