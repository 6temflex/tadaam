<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MA BOUTIQUE & PARAMÈTRES PRO (Vue 14 / 14b Stitch)
// =    (Shortcode [mon_profil_pro] + AJAX mc_update_boutique_pro)
// =
// ==========================================================

class cViewBoutiquePartenaire
{
    private const MAX_LOGO_BYTES     = 2097152; // 2 Mo max
    private const ALLOWED_MIME_TYPES = [ 'image/jpeg', 'image/png', 'image/webp' ];

    public function __construct()
    {
        add_shortcode( 'mon_profil_pro', [ $this, 'renderForm' ] );
        add_action( 'wp_ajax_mc_update_boutique_pro', [ $this, 'handleUpdateBoutique' ] );
    }

    public function renderForm() : string
    {
        if ( ! is_user_logged_in() || ! current_user_can( 'edit_produits' ) ) {
            return '<div class="td-notice is-error">Accès réservé aux partenaires professionnels.</div>';
        }

        $user_id   = get_current_user_id();
        $oPro      = new cPartenairePro( [ 'ID' => $user_id ] );
        $logoUrl   = $oPro->getShopLogo();
        $hasStripe = ( $oPro->getStripeAccountId() !== '' );
        $sellMode  = $oPro->getPreferredSellMode();

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4 mx-auto" style="max-width: 860px;">

            <!-- En-tête pastel -->
            <header class="td-page-banner td-page-banner-mint td-page-banner-stack gap-1">
                <h1 class="td-headline-lg mb-0">Ma Boutique &amp; Paramètres Pro</h1>
                <p class="td-body-md td-text-muted mb-0">Gérez votre identité de marque, votre compte Stripe Connect et la sécurité de votre espace.</p>
            </header>

            <div id="boutique-message" class="td-notice mb-0" role="alert" aria-live="polite"></div>

            <form id="form-boutique-pro" class="d-flex flex-column gap-4" enctype="multipart/form-data">
                <input type="hidden" id="mc_boutique_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_boutique_pro_action' ) ); ?>">

                <!-- Identité de la marque -->
                <section class="td-card td-card-top-coral p-4 d-flex flex-column gap-3">
                    <h2 class="td-title-lg mb-0">Identité de la marque</h2>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="rounded-3 border overflow-hidden flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: var(--td-surface-variant); border-color: var(--td-outline-variant) !important;">
                            <?php if ( $logoUrl !== '' ) : ?>
                                <img id="pro-logo-preview" src="<?php echo esc_url( $logoUrl ); ?>" alt="Logo boutique" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else : ?>
                                <span id="pro-logo-placeholder" class="material-symbols-outlined td-text-muted" style="font-size: 32px;" aria-hidden="true">storefront</span>
                                <img id="pro-logo-preview" src="" alt="Logo boutique" class="d-none" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <label for="pro_logo_file" class="td-btn td-btn-outline td-btn-sm mb-0" style="cursor: pointer;">
                                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">upload</span>
                                <span>Changer le logo</span>
                            </label>
                            <input type="file" id="pro_logo_file" accept="image/jpeg,image/png,image/webp" class="d-none">
                            <span class="td-body-sm td-text-muted">JPG, PNG ou WEBP · max 2 Mo</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="pro_company" class="td-label-md d-block mb-1">Nom de la boutique / artisan *</label>
                            <input type="text" id="pro_company" class="td-input" value="<?php echo esc_attr( $oPro->getCompanyName() ); ?>" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="pro_url" class="td-label-md d-block mb-1">URL de votre boutique</label>
                            <input type="url" id="pro_url" class="td-input" value="<?php echo esc_url( $oPro->getShopUrl() ); ?>" placeholder="https://mon-atelier.fr">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="pro_siret" class="td-label-md d-block mb-1">SIRET <span class="td-text-muted fw-normal">(optionnel)</span></label>
                            <input type="text" id="pro_siret" class="td-input td-tabular" value="<?php echo esc_attr( $oPro->getSiret() ); ?>" placeholder="123 456 789 00012">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="pro_sell_mode" class="td-label-md d-block mb-1">Mode de vente préféré</label>
                            <select id="pro_sell_mode" class="td-select">
                                <option value="direct" <?php selected( $sellMode, 'direct' ); ?>>Vente directe sur Giftoom (Stripe)</option>
                                <option value="affiliation" <?php selected( $sellMode, 'affiliation' ); ?>>Redirection affiliée vers mon site</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="pro_desc" class="td-label-md d-block mb-1">Présentation artisan / créateur</label>
                            <textarea id="pro_desc" rows="3" class="td-input" placeholder="Présentez votre savoir-faire en quelques lignes..."><?php echo esc_textarea( $oPro->getShortDescription() ); ?></textarea>
                        </div>
                    </div>
                </section>

                <!-- Encart Connexion Stripe Connect -->
                <section class="td-mode-card td-mode-direct p-4" style="border-radius: var(--td-r-lg);">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <span class="td-step-icon td-step-icon-mint" style="width: 48px; height: 48px; border-radius: 12px;">
                                <span class="material-symbols-outlined" style="font-size: 26px;" aria-hidden="true">account_balance</span>
                            </span>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h2 class="td-title-lg mb-0">Connexion Stripe Connect</h2>
                                    <?php if ( $hasStripe ) : ?>
                                        <span class="td-badge td-badge-white" style="color: var(--td-on-secondary-container); border: 1px solid var(--td-turquoise);">Compte connecté ✓</span>
                                    <?php else : ?>
                                        <span class="td-badge td-badge-gold-solid">À connecter (Phase 2)</span>
                                    <?php endif; ?>
                                </div>
                                <p class="td-body-sm td-text-muted mb-0">
                                    <?php if ( $hasStripe ) : ?>
                                        Identifiant Stripe : <code><?php echo esc_html( $oPro->getStripeAccountId() ); ?></code>. Virements automatisés actifs.
                                    <?php else : ?>
                                        L'onboarding Stripe Connect (KYC &amp; virements automatiques sur votre IBAN) sera activé lors de la Phase 2.
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <span class="td-badge td-badge-white flex-shrink-0" style="padding: 8px 14px;">Commission 15 %</span>
                    </div>
                </section>

                <!-- Sécurité du compte Pro -->
                <section class="td-card td-card-top-gold p-4 d-flex flex-column gap-3">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                        <div>
                            <h2 class="td-title-lg mb-0">Sécurité du compte Pro</h2>
                            <p class="td-body-sm td-text-muted mb-0">Changez votre mot de passe d'accès partenaire si nécessaire.</p>
                        </div>
                        <button type="button" id="btn-toggle-pro-pwd" class="td-btn td-btn-outline td-btn-sm flex-shrink-0" aria-expanded="false" aria-controls="pro-password-panel">
                            Modifier mon mot de passe
                        </button>
                    </div>

                    <div id="pro-password-panel" class="d-none pt-3 border-top row g-3" style="border-color: var(--td-outline-variant) !important;">
                        <div class="col-12 col-sm-6">
                            <label for="pro_current_password" class="td-label-md d-block mb-1">Mot de passe actuel</label>
                            <div class="td-input-group-icon">
                                <input type="password" id="pro_current_password" class="td-input has-icon-right" autocomplete="current-password">
                                <button type="button" class="td-password-toggle js-toggle-password" data-target="pro_current_password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="pro_new_password" class="td-label-md d-block mb-1">Nouveau mot de passe (8 car. min)</label>
                            <div class="td-input-group-icon">
                                <input type="password" id="pro_new_password" class="td-input has-icon-right" autocomplete="new-password" minlength="8">
                                <button type="button" class="td-password-toggle js-toggle-password" data-target="pro_new_password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="d-flex justify-content-end">
                    <button type="submit" id="btn-submit-boutique" class="td-btn td-btn-primary td-btn-lg">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        <script>
            class cBoutiqueProManager {
                constructor() {
                    this.form       = document.getElementById('form-boutique-pro');
                    this.btn        = document.getElementById('btn-submit-boutique');
                    this.msgBox     = document.getElementById('boutique-message');
                    this.logoInput  = document.getElementById('pro_logo_file');
                    this.logoPrev   = document.getElementById('pro-logo-preview');
                    this.logoHolder = document.getElementById('pro-logo-placeholder');
                    this.togglePwd  = document.getElementById('btn-toggle-pro-pwd');
                    this.pwdPanel   = document.getElementById('pro-password-panel');
                    this.ajaxUrl    = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";

                    if (this.form) this.initEvents();
                }

                initEvents() {
                    this.form.addEventListener('submit', (e) => this.submitForm(e));

                    if (this.logoInput) {
                        this.logoInput.addEventListener('change', (e) => {
                            const file = e.target.files[0];
                            if (!file) return;
                            const reader = new FileReader();
                            reader.onload = (ev) => {
                                if (this.logoPrev) {
                                    this.logoPrev.src = ev.target.result;
                                    this.logoPrev.classList.remove('d-none');
                                }
                                if (this.logoHolder) this.logoHolder.classList.add('d-none');
                            };
                            reader.readAsDataURL(file);
                        });
                    }

                    if (this.togglePwd && this.pwdPanel) {
                        this.togglePwd.addEventListener('click', () => {
                            const hidden = this.pwdPanel.classList.toggle('d-none');
                            this.togglePwd.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                        });
                    }
                }

                showNotice(msg, type) {
                    this.msgBox.className = 'td-notice mb-0 is-' + type;
                    this.msgBox.textContent = msg;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }

                async submitForm(e) {
                    e.preventDefault();
                    this.btn.disabled = true;
                    this.btn.textContent = 'Enregistrement...';
                    this.msgBox.className = 'td-notice mb-0';

                    const formData = new FormData();
                    formData.append('action', 'mc_update_boutique_pro');
                    formData.append('nonce', document.getElementById('mc_boutique_nonce').value);
                    formData.append('company', document.getElementById('pro_company').value.trim());
                    formData.append('shop_url', document.getElementById('pro_url').value.trim());
                    formData.append('siret', document.getElementById('pro_siret').value.trim());
                    formData.append('sell_mode', document.getElementById('pro_sell_mode').value);
                    formData.append('short_desc', document.getElementById('pro_desc').value.trim());

                    const curPwd = document.getElementById('pro_current_password').value;
                    const newPwd = document.getElementById('pro_new_password').value;
                    if (newPwd) {
                        formData.append('current_password', curPwd);
                        formData.append('new_password', newPwd);
                    }

                    if (this.logoInput && this.logoInput.files[0]) {
                        formData.append('shop_logo', this.logoInput.files[0]);
                    }

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            this.showNotice(result.data.message, 'success');
                            if (newPwd) {
                                document.getElementById('pro_current_password').value = '';
                                document.getElementById('pro_new_password').value = '';
                            }
                        } else {
                            this.showNotice((result.data && result.data.message) || 'Erreur.', 'error');
                        }
                    } catch (error) {
                        this.showNotice('Erreur réseau lors de la sauvegarde.', 'error');
                    } finally {
                        this.btn.disabled = false;
                        this.btn.textContent = 'Enregistrer les modifications';
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cBoutiqueProManager());
        </script>
        <?php
        return (string) ob_get_clean();
    }

    public function handleUpdateBoutique() : void
    {
        check_ajax_referer( 'mc_boutique_pro_action', 'nonce' );

        if ( ! is_user_logged_in() || ! current_user_can( 'edit_produits' ) ) {
            wp_send_json_error( [ 'message' => 'Action non autorisée.' ] );
            exit;
        }

        $user_id   = get_current_user_id();
        $company   = sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) );
        $shopUrl   = esc_url_raw( wp_unslash( $_POST['shop_url'] ?? '' ) );
        $siret     = sanitize_text_field( wp_unslash( $_POST['siret'] ?? '' ) );
        $sellMode  = sanitize_key( wp_unslash( $_POST['sell_mode'] ?? 'direct' ) );
        $shortDesc = sanitize_textarea_field( wp_unslash( $_POST['short_desc'] ?? '' ) );
        $curPwd    = isset( $_POST['current_password'] ) ? (string) wp_unslash( $_POST['current_password'] ) : '';
        $newPwd    = isset( $_POST['new_password'] ) ? (string) wp_unslash( $_POST['new_password'] ) : '';

        if ( $company === '' ) {
            wp_send_json_error( [ 'message' => 'Le nom de votre boutique est obligatoire.' ] );
            exit;
        }

        if ( $newPwd !== '' ) {
            if ( strlen( $newPwd ) < 8 ) {
                wp_send_json_error( [ 'message' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.' ] );
                exit;
            }
            $u = get_userdata( $user_id );
            if ( ! $u || $curPwd === '' || ! wp_check_password( $curPwd, $u->user_pass, $user_id ) ) {
                wp_send_json_error( [ 'message' => 'Le mot de passe actuel est incorrect.' ] );
                exit;
            }
            $res = wp_update_user( [ 'ID' => $user_id, 'user_pass' => $newPwd ] );
            if ( is_wp_error( $res ) ) {
                wp_send_json_error( [ 'message' => $res->get_error_message() ] );
                exit;
            }
            wp_set_current_user( $user_id );
            wp_set_auth_cookie( $user_id, true );
        }

        $oPro = new cPartenairePro( [ 'ID' => $user_id ] );
        $oPro->setCompanyName( $company );
        $oPro->setShopUrl( $shopUrl );
        $oPro->setSiret( $siret );
        $oPro->setPreferredSellMode( $sellMode );
        $oPro->setShortDescription( $shortDesc );

        // Upload sécurisé du logo boutique
        if ( ! empty( $_FILES['shop_logo']['name'] ) ) {
            $file = $_FILES['shop_logo'];
            if ( ! empty( $file['error'] ) && (int) $file['error'] !== UPLOAD_ERR_OK ) {
                wp_send_json_error( [ 'message' => 'Erreur lors du transfert du logo.' ] );
                exit;
            }
            if ( (int) ( $file['size'] ?? 0 ) > self::MAX_LOGO_BYTES ) {
                wp_send_json_error( [ 'message' => 'Le logo ne doit pas dépasser 2 Mo.' ] );
                exit;
            }
            $checked = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'] );
            if ( empty( $checked['type'] ) || ! in_array( $checked['type'], self::ALLOWED_MIME_TYPES, true ) ) {
                wp_send_json_error( [ 'message' => 'Format de logo non autorisé (JPG, PNG ou WEBP).' ] );
                exit;
            }

            require_once ABSPATH . 'wp-admin/includes/image.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/media.php';

            $attachment_id = media_handle_upload( 'shop_logo', 0 );
            if ( is_wp_error( $attachment_id ) ) {
                wp_send_json_error( [ 'message' => $attachment_id->get_error_message() ] );
                exit;
            }
            $url = wp_get_attachment_url( (int) $attachment_id );
            if ( $url ) {
                $oPro->setShopLogo( $url );
            }
        }

        wp_send_json_success( [ 'message' => 'Paramètres de votre boutique enregistrés avec succès.' ] );
        exit;
    }
}

new cViewBoutiquePartenaire();
