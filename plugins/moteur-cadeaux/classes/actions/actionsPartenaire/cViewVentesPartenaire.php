<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MES VENTES & REVENUS (Vue 13 / 13b Stitch)
// =    (Shortcode [mes_ventes_pro] + AJAX mc_save_tracking_commande)
// =
// ==========================================================

class cViewVentesPartenaire
{
    public function __construct()
    {
        add_shortcode( 'mes_ventes_pro', [ $this, 'renderPage' ] );
        add_action( 'wp_ajax_mc_save_tracking_commande', [ $this, 'handleSaveTracking' ] );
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
        $commandes = class_exists( 'cCommande' ) ? cCommande::getCommandesPartenaire( $user_id ) : [];

        $affilProducts = [];
        foreach ( $catalogue as $oProd ) {
            if ( $oProd->getTypeVente() === 'affiliation' ) {
                $affilProducts[] = $oProd;
            }
        }

        // Calcul réel des KPIs financiers
        $soldeDispo   = 0.0;
        $revenusMois  = 0.0;
        $commissions  = 0.0;
        $debutMois    = strtotime( wp_date( 'Y-m-01 00:00:00' ) );

        foreach ( $commandes as $cmd ) {
            if ( in_array( $cmd->getStatut(), [ 'paid', 'shipped', 'delivered' ], true ) ) {
                $soldeDispo += $cmd->getNetVendeur();
                if ( $cmd->getDateTimestamp() >= $debutMois ) {
                    $revenusMois += $cmd->getNetVendeur();
                    $commissions += $cmd->getCommissionTadaam();
                }
            }
        }

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4">
            <input type="hidden" id="mc_tracking_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_tracking_action' ) ); ?>">

            <!-- En-tête pastel -->
            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <h1 class="td-headline-lg mb-1">Mes Ventes &amp; Revenus</h1>
                    <p class="td-body-md td-text-muted mb-0">Suivez vos encaissements Stripe Connect et vos expéditions en cours.</p>
                </div>
                <a href="<?php echo esc_url( home_url( '/mon-profil-pro/' ) ); ?>" class="td-btn td-btn-primary flex-shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">account_balance</span>
                    <span><?php echo $hasStripe ? 'Gérer Stripe Connect' : 'Configurer Stripe Connect'; ?></span>
                </a>
            </header>

            <div id="td-ventes-notice" class="td-notice mb-0" role="status" aria-live="polite"></div>

            <!-- 4 cartes synthèse financière -->
            <section class="row g-3">
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-mint h-100" style="border-width: 2px; border-color: var(--td-turquoise);">
                        <span class="td-label-md td-text-secondary">Solde net cumulé</span>
                        <p class="td-headline-lg td-tabular mb-0"><?php echo esc_html( number_format( $soldeDispo, 2, ',', ' ' ) ); ?> €</p>
                        <span class="td-body-sm td-text-muted"><?php echo $hasStripe ? 'Virements Stripe Connect actifs' : 'Stripe Connect (à connecter)'; ?></span>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-navy h-100">
                        <span class="td-label-md td-text-muted">Revenus du mois</span>
                        <p class="td-headline-lg td-tabular mb-0"><?php echo esc_html( number_format( $revenusMois, 2, ',', ' ' ) ); ?> €</p>
                        <span class="td-body-sm td-text-muted">Ventes directes nettes</span>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="td-kpi-card td-kpi-card-coral h-100">
                        <span class="td-label-md td-text-muted">Commissions Giftoom (15 %)</span>
                        <p class="td-headline-lg td-tabular mb-0"><?php echo esc_html( number_format( $commissions, 2, ',', ' ' ) ); ?> €</p>
                        <span class="td-body-sm td-text-muted">Ce mois-ci</span>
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
                    <button type="button" class="td-filter-pill is-active js-ventes-tab" data-panel="direct">Commandes Vente Directe (<?php echo esc_html( count( $commandes ) ); ?>)</button>
                    <button type="button" class="td-filter-pill js-ventes-tab" data-panel="affiliation">Historique Affiliation (<?php echo esc_html( count( $affilProducts ) ); ?>)</button>
                </div>

                <!-- Panel 1 : Vente directe -->
                <div id="panel-ventes-direct">
                    <?php if ( empty( $commandes ) ) : ?>
                        <div class="p-4">
                            <div class="td-empty-card border-0 py-4">
                                <span class="material-symbols-outlined td-text-muted" style="font-size: 40px;" aria-hidden="true">payments</span>
                                <h2 class="td-title-lg mb-0">Aucune commande en vente directe pour le moment</h2>
                                <p class="td-body-md td-text-muted mb-0" style="max-width: 520px;">
                                    Dès qu'un membre commande l'un de vos produits en vente directe, elle apparaîtra ici avec son adresse et la saisie du numéro de suivi.
                                </p>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="table-responsive">
                            <table class="td-table-pro">
                                <thead>
                                    <tr>
                                        <th>Commande</th>
                                        <th>Produit &amp; Client</th>
                                        <th>Net vendeur</th>
                                        <th>Statut</th>
                                        <th class="text-end">Suivi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ( $commandes as $cmd ) :
                                        $oProd = new cProduit( [ 'ID' => $cmd->getProduitId() ] );
                                        $addr  = $cmd->getAdresseLivraison();
                                        $dest  = trim( (string) ( $addr['destinataire'] ?? '' ) . ' · ' . (string) ( $addr['ville'] ?? '' ) );
                                        $badge = match ( $cmd->getStatut() ) {
                                            'paid'      => 'td-badge-gold-solid',
                                            'shipped'   => 'td-badge-primary',
                                            'delivered' => 'td-badge-mint',
                                            'refunded'  => 'td-badge-coral',
                                            default     => 'td-badge-neutral',
                                        };
                                    ?>
                                        <tr>
                                            <td>
                                                <span class="td-label-md" style="font-family: var(--td-font-mono);">#<?php echo esc_html( $cmd->getReference() ); ?></span>
                                                <span class="d-block td-body-sm td-text-muted"><?php echo esc_html( $cmd->getDateCreated() ); ?></span>
                                            </td>
                                            <td>
                                                <p class="td-title-md mb-0"><?php echo esc_html( $oProd->getTitre() ?: 'Cadeau Giftoom' ); ?></p>
                                                <p class="td-body-sm td-text-muted mb-0"><?php echo esc_html( $dest ); ?></p>
                                            </td>
                                            <td>
                                                <span class="td-title-md td-text-secondary td-tabular"><?php echo esc_html( number_format( $cmd->getNetVendeur(), 2, ',', ' ' ) ); ?> €</span>
                                            </td>
                                            <td>
                                                <span class="td-badge <?php echo esc_attr( $badge ); ?> js-cmd-status" data-cid="<?php echo esc_attr( $cmd->getID() ); ?>"><?php echo esc_html( $cmd->getStatutLabel() ); ?></span>
                                            </td>
                                            <td class="text-end js-cmd-tracking-cell" data-cid="<?php echo esc_attr( $cmd->getID() ); ?>">
                                                <?php if ( $cmd->getNumeroSuivi() !== '' ) : ?>
                                                    <span class="td-body-sm td-text-muted" style="font-family: var(--td-font-mono);"><?php echo esc_html( $cmd->getNumeroSuivi() ); ?></span>
                                                <?php elseif ( $cmd->getStatut() === 'paid' ) : ?>
                                                    <button type="button" class="td-btn td-btn-primary td-btn-sm js-open-tracking" data-cid="<?php echo esc_attr( $cmd->getID() ); ?>" data-ref="<?php echo esc_attr( $cmd->getReference() ); ?>">
                                                        Saisir n° de suivi
                                                    </button>
                                                <?php else : ?>
                                                    <span class="td-body-sm td-text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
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

        <!-- Modale saisie numéro de suivi -->
        <div id="modalTracking" class="td-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modalTrackingTitle">
            <div class="td-modal-box">
                <button type="button" class="td-icon-btn td-modal-close" id="closeTrackingModal" aria-label="Fermer">
                    <span class="material-symbols-outlined" aria-hidden="true">close</span>
                </button>
                <h3 class="td-headline-sm mb-1" id="modalTrackingTitle">Expédier la commande</h3>
                <p class="td-body-sm td-text-muted mb-3">Commande <strong id="trackingRefLabel"></strong></p>
                <form id="form-tracking" class="d-flex flex-column gap-3">
                    <input type="hidden" id="tracking_cmd_id">
                    <div>
                        <label for="tracking_number" class="td-label-md d-block mb-1">Numéro de suivi colis</label>
                        <input type="text" id="tracking_number" class="td-input" style="font-family: var(--td-font-mono);" placeholder="Ex : 6A184920194FR" required>
                    </div>
                    <button type="submit" id="btn-save-tracking" class="td-btn td-btn-mint w-100">Enregistrer &amp; notifier le client</button>
                </form>
            </div>
        </div>

        <script>
            class cVentesManager {
                constructor() {
                    this.ajaxUrl  = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";
                    this.nonce    = document.getElementById('mc_tracking_nonce') ? document.getElementById('mc_tracking_nonce').value : '';
                    this.tabs     = document.querySelectorAll('.js-ventes-tab');
                    this.direct   = document.getElementById('panel-ventes-direct');
                    this.affil    = document.getElementById('panel-ventes-affiliation');
                    this.notice   = document.getElementById('td-ventes-notice');
                    this.modal    = document.getElementById('modalTracking');
                    this.closeBtn = document.getElementById('closeTrackingModal');
                    this.form     = document.getElementById('form-tracking');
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

                    document.querySelectorAll('.js-open-tracking').forEach(btn => {
                        btn.addEventListener('click', () => {
                            document.getElementById('tracking_cmd_id').value = btn.getAttribute('data-cid');
                            document.getElementById('trackingRefLabel').textContent = '#' + btn.getAttribute('data-ref');
                            this.form.reset();
                            document.getElementById('tracking_cmd_id').value = btn.getAttribute('data-cid');
                            this.modal.classList.add('is-open');
                        });
                    });

                    if (this.closeBtn) this.closeBtn.addEventListener('click', () => this.modal.classList.remove('is-open'));
                    if (this.modal) this.modal.addEventListener('click', (e) => { if (e.target === this.modal) this.modal.classList.remove('is-open'); });
                    if (this.form) this.form.addEventListener('submit', (e) => this.saveTracking(e));
                }

                showNotice(msg, type = 'success') {
                    if (!this.notice) return;
                    this.notice.className = 'td-notice mb-0 is-' + type;
                    this.notice.textContent = msg;
                }

                async saveTracking(e) {
                    e.preventDefault();
                    const cid      = document.getElementById('tracking_cmd_id').value;
                    const tracking = document.getElementById('tracking_number').value.trim();
                    const btn      = document.getElementById('btn-save-tracking');
                    btn.disabled   = true;

                    const fd = new FormData();
                    fd.append('action', 'mc_save_tracking_commande');
                    fd.append('nonce', this.nonce);
                    fd.append('commande_id', cid);
                    fd.append('tracking_number', tracking);

                    try {
                        const res  = await fetch(this.ajaxUrl, { method: 'POST', body: fd });
                        const json = await res.json();
                        if (json.success) {
                            const cell = document.querySelector('.js-cmd-tracking-cell[data-cid="' + cid + '"]');
                            if (cell) cell.innerHTML = '<span class="td-body-sm td-text-muted" style="font-family: var(--td-font-mono);"></span>';
                            if (cell) cell.firstChild.textContent = tracking;
                            const badge = document.querySelector('.js-cmd-status[data-cid="' + cid + '"]');
                            if (badge) {
                                badge.className = 'td-badge td-badge-primary js-cmd-status';
                                badge.textContent = 'Expédiée';
                            }
                            this.modal.classList.remove('is-open');
                            this.showNotice('Numéro de suivi enregistré et client notifié.', 'success');
                        } else {
                            this.showNotice((json.data && json.data.message) || 'Erreur.', 'error');
                        }
                    } catch (err) {
                        this.showNotice('Erreur réseau.', 'error');
                    } finally {
                        btn.disabled = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cVentesManager());
        </script>
        <?php
        return (string) ob_get_clean();
    }

    public function handleSaveTracking() : void
    {
        check_ajax_referer( 'mc_tracking_action', 'nonce' );

        if ( ! is_user_logged_in() || ! current_user_can( 'edit_produits' ) ) {
            wp_send_json_error( [ 'message' => 'Action non autorisée.' ] );
            exit;
        }

        $cid      = isset( $_POST['commande_id'] ) ? intval( $_POST['commande_id'] ) : 0;
        $tracking = sanitize_text_field( wp_unslash( $_POST['tracking_number'] ?? '' ) );

        if ( $cid <= 0 || $tracking === '' ) {
            wp_send_json_error( [ 'message' => 'Numéro de suivi requis.' ] );
            exit;
        }

        $post = get_post( $cid );
        if ( ! $post || $post->post_type !== 'commande' ) {
            wp_send_json_error( [ 'message' => 'Commande introuvable.' ] );
            exit;
        }

        $cmd = new cCommande( [ 'ID' => $cid ] );
        if ( $cmd->getVendeurId() !== get_current_user_id() ) {
            wp_send_json_error( [ 'message' => 'Action non autorisée sur cette commande.' ] );
            exit;
        }

        $cmd->setNumeroSuivi( $tracking );

        $buyer = get_userdata( $cmd->getAcheteurId() );
        if ( $buyer && is_email( $buyer->user_email ) ) {
            wp_mail(
                $buyer->user_email,
                'Votre commande Giftoom #' . $cmd->getReference() . ' est expédiée !',
                "Bonjour,\n\nVotre commande #" . $cmd->getReference() . " a été expédiée.\nNuméro de suivi : " . $tracking . "\n\nSuivre mes commandes : " . home_url( '/mes-commandes/' )
            );
        }

        wp_send_json_success( [ 'message' => 'Expédition enregistrée.' ] );
        exit;
    }
}

new cViewVentesPartenaire();
