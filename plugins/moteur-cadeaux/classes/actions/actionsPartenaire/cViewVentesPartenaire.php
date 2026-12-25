<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MES VENTES & REVENUS (Vue 13 / 13b Stitch)
// =    (Shortcode [mes_ventes_pro])
// =
// ==========================================================

class cViewVentesPartenaire
{
    public function __construct()
    {
        add_shortcode( 'mes_ventes_pro', [ $this, 'renderPage' ] );
    }

    public function renderPage() : string
    {
        if ( ! is_user_logged_in() || ! current_user_can( 'edit_produits' ) ) {
            return '<div class="td-notice is-error">Accès réservé aux partenaires professionnels.</div>';
        }

        $user_id   = get_current_user_id();
        $oPro      = new cPartenairePro( [ 'ID' => $user_id ] );
        $stats     = $oPro->getCatalogueStats();
        $catalogue = $oPro->getCatalogue();
        $hasStripe = ( $oPro->getStripeAccountId() !== '' );

        $affilProducts = [];
        foreach ( $catalogue as $oProd ) {
            if ( $oProd->getTypeVente() === 'affiliation' ) {
                $affilProducts[] = $oProd;
            }
        }

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4">

            <!-- En-tête pastel -->
            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <h1 class="td-headline-lg mb-1">Mes Ventes &amp; Revenus</h1>
                    <p class="td-body-md td-text-muted mb-0">Suivez vos encaissements Stripe Connect et vos redirections affiliées.</p>
                </div>
                <a href="<?php echo esc_url( home_url( '/mon-profil-pro/' ) ); ?>" class="td-btn td-btn-primary flex-shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">account_balance</span>
                    <span><?php echo $hasStripe ? 'Gérer Stripe Connect' : 'Configurer Stripe Connect'; ?></span>
                </a>
            </header>

            <!-- 4 cartes synthèse financière -->
            <section class="row g-3">
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-mint h-100" style="border-width: 2px; border-color: var(--td-turquoise);">
                        <span class="td-label-md td-text-secondary">Solde disponible Stripe</span>
                        <p class="td-headline-lg td-tabular mb-0">0,00 €</p>
                        <span class="td-body-sm td-text-muted"><?php echo $hasStripe ? 'En attente des premières ventes' : 'Stripe Connect (Phase 2)'; ?></span>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-navy h-100">
                        <span class="td-label-md td-text-muted">Revenus du mois</span>
                        <p class="td-headline-lg td-tabular mb-0">0,00 €</p>
                        <span class="td-body-sm td-text-muted">Ventes directes nettes</span>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-coral h-100">
                        <span class="td-label-md td-text-muted">Commissions Tadaam (15 %)</span>
                        <p class="td-headline-lg td-tabular mb-0">0,00 €</p>
                        <span class="td-body-sm td-text-muted">Uniquement sur vente validée</span>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-gold h-100">
                        <span class="td-label-md td-text-muted">Clics affiliés</span>
                        <p class="td-headline-lg td-tabular mb-0"><?php echo esc_html( number_format( (int) $stats['total_clics'], 0, ',', ' ' ) ); ?></p>
                        <span class="td-body-sm td-text-muted">Redirections vers votre site</span>
                    </article>
                </div>
            </section>

            <!-- Onglets Commandes Vente Directe / Historique Affiliation -->
            <section class="td-card td-card-top-mint overflow-hidden">
                <div class="p-3 border-bottom d-flex flex-wrap gap-2" style="border-color: var(--td-outline-variant) !important;">
                    <button type="button" class="td-filter-pill is-active js-ventes-tab" data-panel="direct">Commandes Vente Directe (0)</button>
                    <button type="button" class="td-filter-pill js-ventes-tab" data-panel="affiliation">Historique Affiliation (<?php echo esc_html( count( $affilProducts ) ); ?>)</button>
                </div>

                <!-- Panel 1 : Vente directe -->
                <div id="panel-ventes-direct" class="p-4">
                    <div class="td-empty-card border-0 py-4">
                        <span class="material-symbols-outlined td-text-muted" style="font-size: 40px;" aria-hidden="true">payments</span>
                        <h2 class="td-title-lg mb-0">Aucune commande en vente directe pour le moment</h2>
                        <p class="td-body-md td-text-muted mb-2" style="max-width: 520px;">
                            Le tunnel d'encaissement Stripe Connect (commandes, commissions automatiques 15 % et saisie du n° de suivi) sera activé lors de la Phase 2.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/mon-profil-pro/' ) ); ?>" class="td-btn td-btn-outline td-btn-sm">
                            Préparer mon compte boutique
                        </a>
                    </div>
                </div>

                <!-- Panel 2 : Affiliation -->
                <div id="panel-ventes-affiliation" class="d-none">
                    <?php if ( empty( $affilProducts ) ) : ?>
                        <div class="p-4">
                            <div class="td-empty-card border-0 py-4">
                                <span class="material-symbols-outlined td-text-muted" style="font-size: 38px;" aria-hidden="true">open_in_new</span>
                                <p class="td-body-md td-text-muted mb-0">Vous n'avez encore aucun produit configuré en mode Affiliation.</p>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="table-responsive">
                            <table class="td-table-pro">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th>Prix TTC</th>
                                        <th>Lien cible</th>
                                        <th class="text-end">Vues / Clics</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ( $affilProducts as $oProd ) :
                                        $pid   = $oProd->getID();
                                        $vues  = max( 0, (int) get_post_meta( $pid, '_td_vues', true ) );
                                        $clics = max( 0, (int) get_post_meta( $pid, '_td_clics', true ) );
                                        $url   = $oProd->getUrlAffiliation();
                                    ?>
                                        <tr>
                                            <td><span class="td-title-md"><?php echo esc_html( $oProd->getTitre() ); ?></span></td>
                                            <td><span class="td-title-md td-text-secondary td-tabular"><?php echo esc_html( number_format( $oProd->getPrix(), 2, ',', ' ' ) ); ?> €</span></td>
                                            <td>
                                                <?php if ( $url !== '' ) : ?>
                                                    <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="td-label-sm td-text-secondary text-decoration-none d-inline-flex align-items-center gap-1">
                                                        <span><?php echo esc_html( wp_parse_url( $url, PHP_URL_HOST ) ?: 'Voir le lien' ); ?></span>
                                                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">open_in_new</span>
                                                    </a>
                                                <?php else : ?>
                                                    <span class="td-badge td-badge-coral" style="font-size: 11px;">URL manquante</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end td-tabular td-body-sm td-text-muted">
                                                <?php echo esc_html( $vues ); ?> vues &middot; <?php echo esc_html( $clics ); ?> clics
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <script>
            class cVentesTabs {
                constructor() {
                    this.tabs = document.querySelectorAll('.js-ventes-tab');
                    this.direct = document.getElementById('panel-ventes-direct');
                    this.affil  = document.getElementById('panel-ventes-affiliation');
                    this.initEvents();
                }

                initEvents() {
                    this.tabs.forEach(tab => {
                        tab.addEventListener('click', () => {
                            this.tabs.forEach(t => t.classList.remove('is-active'));
                            tab.classList.add('is-active');
                            const target = tab.getAttribute('data-panel');
                            if (this.direct) this.direct.classList.toggle('d-none', target !== 'direct');
                            if (this.affil) this.affil.classList.toggle('d-none', target !== 'affiliation');
                        });
                    });
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cVentesTabs());
        </script>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewVentesPartenaire();
