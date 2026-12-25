<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MODÉRATION FRONT-END (/moderation/)
// =    Validation/refus des produits pending + activation boutiques Pro
// =
// ==========================================================

class cViewModeration
{
    public function __construct()
    {
        add_shortcode( 'moderation_tadaam', [ $this, 'renderPage' ] );
        add_action( 'wp_ajax_mc_mod_valider_produit', [ $this, 'handleValiderProduit' ] );
        add_action( 'wp_ajax_mc_mod_refuser_produit', [ $this, 'handleRefuserProduit' ] );
        add_action( 'wp_ajax_mc_mod_valider_boutique', [ $this, 'handleValiderBoutique' ] );
    }

    private function getCurrentModerator() : ?cModerateur
    {
        if ( ! is_user_logged_in() || ! class_exists( 'cModerateur' ) ) {
            return null;
        }
        $oMod = new cModerateur( [ 'ID' => get_current_user_id() ] );
        return $oMod->estModerateur() ? $oMod : null;
    }

    public function renderPage() : string
    {
        $oMod = $this->getCurrentModerator();
        if ( ! $oMod ) {
            return '<div class="td-notice is-error">Accès réservé à l\'équipe de modération.</div>';
        }

        $produits  = $oMod->getProduitsEnAttente();
        $boutiques = $oMod->getBoutiquesEnAttente();

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4" id="td-moderation-app">
            <input type="hidden" id="mc_mod_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_moderation_action' ) ); ?>">

            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <h1 class="td-headline-lg mb-1">Modération Plateforme</h1>
                    <p class="td-body-md td-text-muted mb-0">Validez les créations soumises et activez les nouvelles boutiques partenaires.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="td-badge td-badge-gold-solid td-tabular"><span id="mod-badge-prod"><?php echo esc_html( count( $produits ) ); ?></span> produit(s)</span>
                    <span class="td-badge td-badge-primary td-tabular"><span id="mod-badge-shop"><?php echo esc_html( count( $boutiques ) ); ?></span> boutique(s)</span>
                </div>
            </header>

            <div id="td-mod-notice" class="td-notice mb-0" role="status" aria-live="polite"></div>

            <div class="td-filter-pills" role="tablist">
                <button type="button" class="td-filter-pill is-active js-mod-tab" data-panel="produits">Produits en attente (<span id="mod-tab-prod"><?php echo esc_html( count( $produits ) ); ?></span>)</button>
                <button type="button" class="td-filter-pill js-mod-tab" data-panel="boutiques">Boutiques à valider (<span id="mod-tab-shop"><?php echo esc_html( count( $boutiques ) ); ?></span>)</button>
            </div>

            <!-- Onglet 1 : Produits en attente -->
            <div id="panel-mod-produits" class="d-flex flex-column gap-3">
                <?php if ( empty( $produits ) ) : ?>
                    <div class="td-empty-card">
                        <span class="material-symbols-outlined td-text-secondary" style="font-size: 40px;" aria-hidden="true">task_alt</span>
                        <p class="td-body-md td-text-muted mb-0">Aucun produit en attente de modération. Tout est à jour !</p>
                    </div>
                <?php else : ?>
                    <?php foreach ( $produits as $oProduit ) :
                        $pid   = $oProduit->getID();
                        $thumb = get_the_post_thumbnail_url( $pid, 'medium' );
                        $proId = $oProduit->getProID() > 0 ? $oProduit->getProID() : (int) get_post_field( 'post_author', $pid );
                        $oPro  = new cPartenairePro( [ 'ID' => $proId ] );
                        $shop  = $oPro->getCompanyName() !== '' ? $oPro->getCompanyName() : ( get_userdata( $proId )->display_name ?? 'Partenaire' );
                        $tags  = $oProduit->getTagsInteret();
                        $age   = $oProduit->getAgeMin() . ' – ' . ( $oProduit->getAgeMax() >= 99 ? '99+' : $oProduit->getAgeMax() ) . ' ans';
                    ?>
                        <article class="td-card td-card-top-gold p-4 js-mod-prod-card" data-pid="<?php echo esc_attr( $pid ); ?>">
                            <div class="row g-3 align-items-start">
                                <div class="col-12 col-sm-3 col-lg-2">
                                    <div class="rounded-3 overflow-hidden border" style="aspect-ratio: 4/3; background: var(--td-surface-variant); border-color: var(--td-outline-variant) !important;">
                                        <?php if ( $thumb ) : ?>
                                            <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $oProduit->getTitre() ); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else : ?>
                                            <div class="d-flex align-items-center justify-content-center h-100 td-text-muted">
                                                <span class="material-symbols-outlined" style="font-size: 32px;" aria-hidden="true">image</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-9 col-lg-6 d-flex flex-column gap-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="td-badge td-badge-primary"><?php echo esc_html( $shop ); ?></span>
                                        <span class="td-badge <?php echo $oProduit->getTypeVente() === 'direct' ? 'td-badge-mint' : 'td-badge-neutral'; ?>">
                                            <?php echo $oProduit->getTypeVente() === 'direct' ? 'Vente directe' : 'Affiliation'; ?>
                                        </span>
                                        <span class="td-body-sm td-text-muted td-tabular"><?php echo esc_html( $age ); ?></span>
                                    </div>
                                    <h2 class="td-title-lg mb-0"><?php echo esc_html( $oProduit->getTitre() ); ?></h2>
                                    <p class="td-title-md td-text-secondary td-tabular mb-0"><?php echo esc_html( number_format( $oProduit->getPrix(), 2, ',', ' ' ) ); ?> € TTC</p>
                                    <p class="td-body-sm td-text-muted mb-0"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $oProduit->getDescription() ), 28, '…' ) ); ?></p>
                                    <?php if ( ! empty( $tags ) ) : ?>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php foreach ( $tags as $t ) : ?>
                                                <span class="td-badge td-badge-mint" style="padding: 2px 8px; font-size: 11px;"><?php echo esc_html( $t->name ); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-12 col-lg-4 d-flex flex-column gap-2">
                                    <button type="button" class="td-btn td-btn-mint w-100 js-mod-approve-prod" data-pid="<?php echo esc_attr( $pid ); ?>">
                                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">check_circle</span>
                                        <span>Valider &amp; Publier</span>
                                    </button>
                                    <input type="text" class="td-input js-mod-motif" data-pid="<?php echo esc_attr( $pid ); ?>" placeholder="Motif si renvoi en brouillon (optionnel)">
                                    <button type="button" class="td-btn td-btn-outline w-100 js-mod-reject-prod" data-pid="<?php echo esc_attr( $pid ); ?>" style="color: var(--td-error); border-color: rgba(186,26,26,0.35);">
                                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">cancel</span>
                                        <span>Renvoyer en brouillon</span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Onglet 2 : Boutiques à valider -->
            <div id="panel-mod-boutiques" class="d-none d-flex flex-column gap-3">
                <?php if ( empty( $boutiques ) ) : ?>
                    <div class="td-empty-card">
                        <span class="material-symbols-outlined td-text-secondary" style="font-size: 40px;" aria-hidden="true">verified</span>
                        <p class="td-body-md td-text-muted mb-0">Aucune nouvelle boutique en attente de vérification.</p>
                    </div>
                <?php else : ?>
                    <?php foreach ( $boutiques as $oShop ) :
                        $uid  = $oShop->getID();
                        $ud   = get_userdata( $uid );
                        $name = $oShop->getCompanyName() !== '' ? $oShop->getCompanyName() : ( $ud->display_name ?? 'Boutique' );
                    ?>
                        <article class="td-card td-card-top-mint p-4 js-mod-shop-card" data-uid="<?php echo esc_attr( $uid ); ?>">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <h2 class="td-title-lg mb-0"><?php echo esc_html( $name ); ?></h2>
                                        <span class="td-badge td-badge-gold-solid">En attente</span>
                                        <span class="td-badge td-badge-primary"><?php echo $oShop->getPreferredSellMode() === 'affiliation' ? 'Affiliation' : 'Vente directe Stripe'; ?></span>
                                    </div>
                                    <p class="td-body-sm td-text-muted mb-0">
                                        <?php echo esc_html( $ud->user_email ?? '' ); ?>
                                        <?php if ( $oShop->getShopUrl() !== '' ) : ?>
                                            &middot; <a href="<?php echo esc_url( $oShop->getShopUrl() ); ?>" target="_blank" rel="noopener noreferrer" class="td-text-secondary"><?php echo esc_html( $oShop->getShopUrl() ); ?></a>
                                        <?php endif; ?>
                                    </p>
                                    <?php if ( $oShop->getSiret() !== '' ) : ?>
                                        <p class="td-body-sm td-text-muted mb-0 td-tabular">SIRET : <?php echo esc_html( $oShop->getSiret() ); ?></p>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="td-btn td-btn-mint flex-shrink-0 js-mod-approve-shop" data-uid="<?php echo esc_attr( $uid ); ?>">
                                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">verified</span>
                                    <span>Activer la boutique</span>
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <script>
            class cModerationApp {
                constructor() {
                    this.ajaxUrl = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";
                    this.nonce   = document.getElementById('mc_mod_nonce') ? document.getElementById('mc_mod_nonce').value : '';
                    this.notice  = document.getElementById('td-mod-notice');
                    this.tabs    = document.querySelectorAll('.js-mod-tab');
                    this.pProd   = document.getElementById('panel-mod-produits');
                    this.pShop   = document.getElementById('panel-mod-boutiques');
                    this.initEvents();
                }

                initEvents() {
                    this.tabs.forEach(tab => {
                        tab.addEventListener('click', () => {
                            this.tabs.forEach(t => t.classList.remove('is-active'));
                            tab.classList.add('is-active');
                            const target = tab.getAttribute('data-panel');
                            if (this.pProd) this.pProd.classList.toggle('d-none', target !== 'produits');
                            if (this.pShop) this.pShop.classList.toggle('d-none', target !== 'boutiques');
                        });
                    });

                    document.querySelectorAll('.js-mod-approve-prod').forEach(btn => {
                        btn.addEventListener('click', () => this.actionProduit('mc_mod_valider_produit', btn.getAttribute('data-pid'), '', btn));
                    });
                    document.querySelectorAll('.js-mod-reject-prod').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const pid = btn.getAttribute('data-pid');
                            const inp = document.querySelector('.js-mod-motif[data-pid="' + pid + '"]');
                            this.actionProduit('mc_mod_refuser_produit', pid, inp ? inp.value.trim() : '', btn);
                        });
                    });
                    document.querySelectorAll('.js-mod-approve-shop').forEach(btn => {
                        btn.addEventListener('click', () => this.actionBoutique(btn.getAttribute('data-uid'), btn));
                    });
                }

                showNotice(msg, type = 'success') {
                    if (!this.notice) return;
                    this.notice.className = 'td-notice mb-0 is-' + type;
                    this.notice.textContent = msg;
                }

                updateCounters() {
                    const np = document.querySelectorAll('.js-mod-prod-card').length;
                    const ns = document.querySelectorAll('.js-mod-shop-card').length;
                    ['mod-badge-prod', 'mod-tab-prod'].forEach(id => { const el = document.getElementById(id); if (el) el.textContent = String(np); });
                    ['mod-badge-shop', 'mod-tab-shop'].forEach(id => { const el = document.getElementById(id); if (el) el.textContent = String(ns); });
                }

                async actionProduit(action, pid, motif, btn) {
                    btn.disabled = true;
                    const fd = new FormData();
                    fd.append('action', action);
                    fd.append('nonce', this.nonce);
                    fd.append('produit_id', pid);
                    fd.append('motif', motif);

                    try {
                        const res  = await fetch(this.ajaxUrl, { method: 'POST', body: fd });
                        const json = await res.json();
                        if (json.success) {
                            const card = document.querySelector('.js-mod-prod-card[data-pid="' + pid + '"]');
                            if (card) card.remove();
                            this.updateCounters();
                            this.showNotice(json.data.message, 'success');
                        } else {
                            this.showNotice((json.data && json.data.message) || 'Erreur.', 'error');
                            btn.disabled = false;
                        }
                    } catch (e) {
                        this.showNotice('Erreur réseau.', 'error');
                        btn.disabled = false;
                    }
                }

                async actionBoutique(uid, btn) {
                    btn.disabled = true;
                    const fd = new FormData();
                    fd.append('action', 'mc_mod_valider_boutique');
                    fd.append('nonce', this.nonce);
                    fd.append('pro_user_id', uid);

                    try {
                        const res  = await fetch(this.ajaxUrl, { method: 'POST', body: fd });
                        const json = await res.json();
                        if (json.success) {
                            const card = document.querySelector('.js-mod-shop-card[data-uid="' + uid + '"]');
                            if (card) card.remove();
                            this.updateCounters();
                            this.showNotice(json.data.message, 'success');
                        } else {
                            this.showNotice((json.data && json.data.message) || 'Erreur.', 'error');
                            btn.disabled = false;
                        }
                    } catch (e) {
                        this.showNotice('Erreur réseau.', 'error');
                        btn.disabled = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cModerationApp());
        </script>
        <?php
        return (string) ob_get_clean();
    }

    public function handleValiderProduit() : void
    {
        check_ajax_referer( 'mc_moderation_action', 'nonce' );
        $oMod = $this->getCurrentModerator();
        if ( ! $oMod ) {
            wp_send_json_error( [ 'message' => 'Accès refusé.' ] );
            exit;
        }
        $pid = isset( $_POST['produit_id'] ) ? intval( $_POST['produit_id'] ) : 0;
        if ( $oMod->validerProduit( $pid ) ) {
            wp_send_json_success( [ 'message' => 'Produit validé et publié.' ] );
        } else {
            wp_send_json_error( [ 'message' => 'Impossible de valider ce produit.' ] );
        }
        exit;
    }

    public function handleRefuserProduit() : void
    {
        check_ajax_referer( 'mc_moderation_action', 'nonce' );
        $oMod = $this->getCurrentModerator();
        if ( ! $oMod ) {
            wp_send_json_error( [ 'message' => 'Accès refusé.' ] );
            exit;
        }
        $pid   = isset( $_POST['produit_id'] ) ? intval( $_POST['produit_id'] ) : 0;
        $motif = sanitize_textarea_field( wp_unslash( $_POST['motif'] ?? '' ) );
        if ( $oMod->refuserProduit( $pid, $motif ) ) {
            wp_send_json_success( [ 'message' => 'Produit renvoyé en brouillon.' ] );
        } else {
            wp_send_json_error( [ 'message' => 'Impossible de refuser ce produit.' ] );
        }
        exit;
    }

    public function handleValiderBoutique() : void
    {
        check_ajax_referer( 'mc_moderation_action', 'nonce' );
        $oMod = $this->getCurrentModerator();
        if ( ! $oMod ) {
            wp_send_json_error( [ 'message' => 'Accès refusé.' ] );
            exit;
        }
        $uid = isset( $_POST['pro_user_id'] ) ? intval( $_POST['pro_user_id'] ) : 0;
        if ( $oMod->validerBoutique( $uid ) ) {
            wp_send_json_success( [ 'message' => 'Boutique partenaire activée !' ] );
        } else {
            wp_send_json_error( [ 'message' => 'Impossible d\'activer cette boutique.' ] );
        }
        exit;
    }
}

new cViewModeration();
