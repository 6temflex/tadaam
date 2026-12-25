<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : PAIEMENT DIRECT (/paiement/)
// =    (Shortcode [paiement_tadaam] + AJAX mc_initier_paiement)
// =
// ==========================================================

class cViewPaiement
{
    public function __construct()
    {
        add_shortcode( 'paiement_tadaam', [ $this, 'renderPage' ] );
        add_action( 'wp_ajax_mc_initier_paiement', [ $this, 'handleInitierPaiement' ] );
    }

    public function renderPage() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Veuillez vous connecter pour finaliser votre commande.</div>';
        }

        $produitId = isset( $_GET['produit_id'] ) ? intval( $_GET['produit_id'] ) : 0;
        $procheId  = isset( $_GET['proche_id'] ) ? intval( $_GET['proche_id'] ) : 0;
        $post      = get_post( $produitId );

        if ( ! $post || $post->post_type !== 'produit' || $post->post_status !== 'publish' ) {
            return '<div class="td-notice is-error">Ce produit n\'est plus disponible à l\'achat.</div>';
        }

        $oProduit = new cProduit( [ 'ID' => $produitId ] );
        if ( $oProduit->getTypeVente() !== 'direct' ) {
            return '<div class="td-notice is-warning">Ce cadeau est vendu chez notre partenaire en affiliation.</div>';
        }

        $proId    = $oProduit->getProID() > 0 ? $oProduit->getProID() : (int) $post->post_author;
        $oPro     = new cPartenairePro( [ 'ID' => $proId ] );
        $shopName = $oPro->getCompanyName() !== '' ? $oPro->getCompanyName() : ( get_userdata( $proId )->display_name ?? 'Boutique partenaire' );
        $thumb    = get_the_post_thumbnail_url( $produitId, 'medium' );
        $isLive   = cStripeService::isConfigured();

        $prochePrenom = '';
        if ( $procheId > 0 ) {
            $pp = get_post( $procheId );
            if ( $pp && $pp->post_type === 'proche' && (int) $pp->post_author === get_current_user_id() ) {
                $prochePrenom = ( new cProche( [ 'ID' => $procheId ] ) )->getPrenom();
            } else {
                $procheId = 0;
            }
        }

        $user = wp_get_current_user();

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4 mx-auto" style="max-width: 960px;">
            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <h1 class="td-headline-lg mb-1">Finaliser votre commande</h1>
                    <p class="td-body-md td-text-muted mb-0">
                        <?php echo $isLive ? 'Paiement sécurisé par Stripe Connect.' : 'Mode démonstration actif (ajoutez les constantes Stripe dans wp-config.php pour les vrais paiements).'; ?>
                    </p>
                </div>
                <span class="td-badge <?php echo $isLive ? 'td-badge-mint' : 'td-badge-gold-solid'; ?>">
                    <?php echo $isLive ? 'Stripe Live' : 'Mode Démo'; ?>
                </span>
            </header>

            <div id="paiement-message" class="td-notice mb-0" role="alert" aria-live="polite"></div>

            <div class="row g-4 align-items-start">
                <!-- Colonne gauche : Formulaire livraison -->
                <div class="col-12 col-lg-7">
                    <form id="form-paiement-tadaam" class="td-card td-card-top-mint p-4 d-flex flex-column gap-3">
                        <input type="hidden" id="pay_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_paiement_action' ) ); ?>">
                        <input type="hidden" id="pay_produit_id" value="<?php echo esc_attr( $produitId ); ?>">
                        <input type="hidden" id="pay_proche_id" value="<?php echo esc_attr( $procheId ); ?>">

                        <h2 class="td-title-lg mb-0">Adresse de livraison</h2>

                        <div>
                            <label for="pay_destinataire" class="td-label-md d-block mb-1">Nom complet du destinataire *</label>
                            <input type="text" id="pay_destinataire" class="td-input" value="<?php echo esc_attr( trim( $user->first_name . ' ' . $user->last_name ) ); ?>" required>
                        </div>
                        <div>
                            <label for="pay_adresse" class="td-label-md d-block mb-1">Adresse postale *</label>
                            <input type="text" id="pay_adresse" class="td-input" placeholder="12 rue des Lilas" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-5">
                                <label for="pay_cp" class="td-label-md d-block mb-1">Code postal *</label>
                                <input type="text" id="pay_cp" class="td-input td-tabular" placeholder="75011" required>
                            </div>
                            <div class="col-7">
                                <label for="pay_ville" class="td-label-md d-block mb-1">Ville *</label>
                                <input type="text" id="pay_ville" class="td-input" placeholder="Paris" required>
                            </div>
                        </div>
                        <div>
                            <label for="pay_message" class="td-label-md d-block mb-1">Mot cadeau <span class="td-text-muted fw-normal">(optionnel)</span></label>
                            <textarea id="pay_message" rows="2" class="td-input" placeholder="Joyeux anniversaire !"></textarea>
                        </div>

                        <button type="submit" id="btn-submit-paiement" class="td-btn td-btn-mint td-btn-lg w-100 mt-2">
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">lock</span>
                            <span><?php echo $isLive ? 'Payer ' : 'Confirmer (démo) — '; ?><?php echo esc_html( number_format( $oProduit->getPrix(), 2, ',', ' ' ) ); ?> €</span>
                        </button>
                    </form>
                </div>

                <!-- Colonne droite : Récapitulatif -->
                <div class="col-12 col-lg-5">
                    <aside class="td-card td-card-top-coral p-4 d-flex flex-column gap-3">
                        <h2 class="td-title-lg mb-0">Récapitulatif</h2>
                        <div class="d-flex gap-3 align-items-center">
                            <?php if ( $thumb ) : ?>
                                <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $oProduit->getTitre() ); ?>" class="td-thumb-pro" style="width: 72px; height: 72px;">
                            <?php endif; ?>
                            <div class="min-w-0">
                                <span class="td-label-sm td-text-muted d-block"><?php echo esc_html( $shopName ); ?></span>
                                <p class="td-title-md mb-0"><?php echo esc_html( $oProduit->getTitre() ); ?></p>
                                <?php if ( $prochePrenom !== '' ) : ?>
                                    <span class="td-badge td-badge-coral mt-1" style="font-size: 11px; padding: 2px 8px;">Pour <?php echo esc_html( $prochePrenom ); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="border-top pt-3 d-flex flex-column gap-1 td-body-md" style="border-color: var(--td-outline-variant) !important;">
                            <div class="d-flex justify-content-between">
                                <span class="td-text-muted">Sous-total TTC</span>
                                <span class="td-tabular"><?php echo esc_html( number_format( $oProduit->getPrix(), 2, ',', ' ' ) ); ?> €</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="td-text-muted">Expédition artisan</span>
                                <span class="td-text-secondary fw-semibold">Incluse</span>
                            </div>
                            <div class="d-flex justify-content-between pt-2 mt-1 border-top td-title-lg" style="border-color: var(--td-outline-variant) !important;">
                                <span>Total à payer</span>
                                <span class="td-text-secondary td-tabular"><?php echo esc_html( number_format( $oProduit->getPrix(), 2, ',', ' ' ) ); ?> €</span>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>

        <script>
            class cPaiementApp {
                constructor() {
                    this.form    = document.getElementById('form-paiement-tadaam');
                    this.btn     = document.getElementById('btn-submit-paiement');
                    this.msgBox  = document.getElementById('paiement-message');
                    this.ajaxUrl = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";
                    if (this.form) this.form.addEventListener('submit', (e) => this.submit(e));
                }

                showNotice(msg, type) {
                    this.msgBox.className = 'td-notice mb-0 is-' + type;
                    this.msgBox.textContent = msg;
                }

                async submit(e) {
                    e.preventDefault();
                    this.btn.disabled = true;
                    const fd = new FormData();
                    fd.append('action', 'mc_initier_paiement');
                    fd.append('nonce', document.getElementById('pay_nonce').value);
                    fd.append('produit_id', document.getElementById('pay_produit_id').value);
                    fd.append('proche_id', document.getElementById('pay_proche_id').value);
                    fd.append('destinataire', document.getElementById('pay_destinataire').value.trim());
                    fd.append('adresse', document.getElementById('pay_adresse').value.trim());
                    fd.append('code_postal', document.getElementById('pay_cp').value.trim());
                    fd.append('ville', document.getElementById('pay_ville').value.trim());
                    fd.append('message_cadeau', document.getElementById('pay_message').value.trim());

                    try {
                        const res  = await fetch(this.ajaxUrl, { method: 'POST', body: fd });
                        const json = await res.json();
                        if (json.success) {
                            this.showNotice(json.data.message, 'success');
                            if (json.data.redirect) {
                                setTimeout(() => { window.location.href = json.data.redirect; }, 900);
                            }
                        } else {
                            this.showNotice((json.data && json.data.message) || 'Erreur.', 'error');
                            this.btn.disabled = false;
                        }
                    } catch (err) {
                        this.showNotice('Erreur réseau.', 'error');
                        this.btn.disabled = false;
                    }
                }
            }
            document.addEventListener('DOMContentLoaded', () => new cPaiementApp());
        </script>
        <?php
        return (string) ob_get_clean();
    }

    public function handleInitierPaiement() : void
    {
        check_ajax_referer( 'mc_paiement_action', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( [ 'message' => 'Veuillez vous connecter.' ] );
            exit;
        }

        $produitId = isset( $_POST['produit_id'] ) ? intval( $_POST['produit_id'] ) : 0;
        $procheId  = isset( $_POST['proche_id'] ) ? intval( $_POST['proche_id'] ) : 0;
        $dest      = sanitize_text_field( wp_unslash( $_POST['destinataire'] ?? '' ) );
        $adresse   = sanitize_text_field( wp_unslash( $_POST['adresse'] ?? '' ) );
        $cp        = sanitize_text_field( wp_unslash( $_POST['code_postal'] ?? '' ) );
        $ville     = sanitize_text_field( wp_unslash( $_POST['ville'] ?? '' ) );
        $msgCad    = sanitize_textarea_field( wp_unslash( $_POST['message_cadeau'] ?? '' ) );

        if ( $dest === '' || $adresse === '' || $cp === '' || $ville === '' ) {
            wp_send_json_error( [ 'message' => 'Veuillez renseigner une adresse de livraison complète.' ] );
            exit;
        }

        $post = get_post( $produitId );
        if ( ! $post || $post->post_type !== 'produit' || $post->post_status !== 'publish' ) {
            wp_send_json_error( [ 'message' => 'Produit indisponible.' ] );
            exit;
        }

        $oProduit = new cProduit( [ 'ID' => $produitId ] );
        if ( $oProduit->getTypeVente() !== 'direct' ) {
            wp_send_json_error( [ 'message' => 'Ce produit n\'est pas en vente directe.' ] );
            exit;
        }

        if ( $procheId > 0 ) {
            $pp = get_post( $procheId );
            if ( ! $pp || $pp->post_type !== 'proche' || (int) $pp->post_author !== get_current_user_id() ) {
                $procheId = 0;
            }
        }

        $vendeurId = $oProduit->getProID() > 0 ? $oProduit->getProID() : (int) $post->post_author;
        $split     = $oProduit->calculerVentilationStripe();
        $isLive    = cStripeService::isConfigured();

        $commandeId = cCommande::create( [
            'produit_id'        => $produitId,
            'proche_id'         => $procheId,
            'acheteur_id'       => get_current_user_id(),
            'vendeur_id'        => $vendeurId,
            'montant_ttc'       => $oProduit->getPrix(),
            'commission_tadaam' => $split['commission_plateforme'] / 100,
            'net_vendeur'       => $split['part_vendeur'] / 100,
            'statut'            => $isLive ? 'pending_payment' : 'paid',
            'mode_demo'         => ! $isLive,
            'adresse_livraison' => [
                'destinataire'   => $dest,
                'adresse'        => $adresse,
                'code_postal'    => $cp,
                'ville'          => $ville,
                'message_cadeau' => $msgCad,
            ],
        ] );

        if ( $commandeId <= 0 ) {
            wp_send_json_error( [ 'message' => 'Erreur lors de la création de la commande.' ] );
            exit;
        }

        if ( $isLive ) {
            $oPro = new cPartenairePro( [ 'ID' => $vendeurId ] );
            $pi   = cStripeService::createPaymentIntent( $oProduit, $commandeId, $oPro->getStripeAccountId() );
            if ( ! $pi['ok'] ) {
                wp_send_json_error( [ 'message' => $pi['error'] ?? 'Erreur Stripe.' ] );
                exit;
            }
            $oCmd = new cCommande( [ 'ID' => $commandeId ] );
            $oCmd->setStripePaymentIntent( $pi['id'] );

            wp_send_json_success( [
                'mode'          => 'stripe',
                'commande_id'   => $commandeId,
                'client_secret' => $pi['client_secret'],
                'message'       => 'Commande initialisée avec Stripe.',
                'redirect'      => home_url( '/mes-commandes/?confirmation=1' ),
            ] );
            exit;
        }

        wp_send_json_success( [
            'mode'        => 'demo',
            'commande_id' => $commandeId,
            'message'     => 'Commande confirmée (mode démonstration) ! Redirection...',
            'redirect'    => home_url( '/mes-commandes/?confirmation=1' ),
        ] );
        exit;
    }
}

new cViewPaiement();
