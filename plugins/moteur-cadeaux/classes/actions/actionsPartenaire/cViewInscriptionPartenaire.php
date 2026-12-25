<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : INSCRIPTION PARTENAIRE PRO (Vue 18 / 18b Stitch)
// =    (Shortcode [inscription_partenaire] + AJAX mc_inscription_partenaire)
// =
// ==========================================================

class cViewInscriptionPartenaire
{
    public function __construct()
    {
        add_shortcode( 'inscription_partenaire', [ $this, 'renderForm' ] );
        add_action( 'wp_ajax_nopriv_mc_inscription_partenaire', [ $this, 'handleAjaxRequest' ] );
    }

    public function renderForm() : string
    {
        if ( is_user_logged_in() ) {
            return '<div class="td-container td-section"><div class="td-notice is-success">Vous êtes déjà connecté. <a href="' . esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ) . '" class="fw-semibold">Accéder à mon espace</a></div></div>';
        }

        $atelierLogo = get_template_directory_uri() . '/assets/img/stitch/atelier_logo.jpg';

        ob_start();
        ?>
        <div class="td-pro-split flex-grow-1">

            <!-- Colonne gauche : Univers Bleu Nuit & Avantages Pro -->
            <section class="td-pro-split-left">
                <div class="td-blob td-blob-pro-mint" aria-hidden="true"></div>
                <div class="td-blob td-blob-pro-gold" aria-hidden="true"></div>

                <div class="td-relative-z d-flex flex-column gap-4" style="max-width: 440px;">
                    <div class="td-badge align-self-start" style="background: rgba(255,255,255,0.1); color: var(--td-turquoise); border: 1px solid rgba(78,205,196,0.35);">
                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">rocket_launch</span>
                        <span>Onboarding Boutique en 3 min</span>
                    </div>

                    <h1 class="td-display-sm text-white td-text-balance mb-0">
                        Rejoignez 320+ créateurs et artisans sur Giftoom.
                    </h1>

                    <p class="td-body-lg mb-0" style="color: var(--td-primary-container);">
                        Aucune dépense publicitaire : notre algorithme présente vos créations au moment exact où un proche cherche le cadeau idéal.
                    </p>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="td-pro-kpi-glass">
                                <span class="td-headline-sm td-tabular" style="color: var(--td-turquoise); font-family: var(--td-font-mono);">0 €</span>
                                <span class="td-body-sm" style="color: var(--td-primary-container);">Abonnement mensuel fixe</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="td-pro-kpi-glass">
                                <span class="td-headline-sm td-tabular" style="color: var(--td-jaune-solaire); font-family: var(--td-font-mono);">4,2 %</span>
                                <span class="td-body-sm" style="color: var(--td-primary-container);">Taux de conversion moyen</span>
                            </div>
                        </div>
                    </div>

                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="color: var(--td-primary-container);">
                        <li class="d-flex align-items-center gap-2 td-body-md">
                            <span class="material-symbols-outlined" style="font-size: 20px; color: var(--td-turquoise);" aria-hidden="true">check_circle</span>
                            <span>Import catalogue Shopify, WooCommerce ou manuel</span>
                        </li>
                        <li class="d-flex align-items-center gap-2 td-body-md">
                            <span class="material-symbols-outlined" style="font-size: 20px; color: var(--td-turquoise);" aria-hidden="true">check_circle</span>
                            <span>Vente directe Stripe ou redirection vers votre site</span>
                        </li>
                    </ul>
                </div>

                <div class="td-relative-z td-pro-kpi-glass flex-row align-items-center gap-3 mt-4" style="max-width: 440px;">
                    <img src="<?php echo esc_url( $atelierLogo ); ?>" alt="Atelier L'Écume" class="rounded-3 flex-shrink-0" style="width: 44px; height: 44px; object-fit: cover; border: 1px solid rgba(78,205,196,0.4);">
                    <div>
                        <p class="td-label-lg text-white mb-0">Vérifié par l'équipe Giftoom</p>
                        <p class="td-body-sm mb-0" style="color: var(--td-primary-container);">Validation de votre boutique sous 24h ouvrées.</p>
                    </div>
                </div>
            </section>

            <!-- Colonne droite : Formulaire Inscription Pro -->
            <section class="td-pro-split-right">
                <div class="td-card td-card-xl td-card-top-mint p-4 p-md-5 w-100" style="max-width: 540px;">
                    <div class="mb-4">
                        <span class="td-badge td-badge-mint mb-2">
                            <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">add_business</span>
                            <span>Créer un compte Partenaire Pro</span>
                        </span>
                        <h2 class="td-headline-md mb-1">Ouvrir ma boutique Giftoom</h2>
                        <p class="td-body-md td-text-muted mb-0">Renseignez les informations de votre marque pour démarrer.</p>
                    </div>

                    <div id="reg-pro-message" class="td-notice" role="alert" aria-live="polite"></div>

                    <form id="form-inscription-partenaire" class="d-flex flex-column gap-3" novalidate>
                        <input type="hidden" id="reg_pro_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_register_pro_nonce' ) ); ?>">

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="reg_pro_prenom" class="td-label-md d-block mb-1">Prénom *</label>
                                <input type="text" id="reg_pro_prenom" class="td-input" autocomplete="given-name" placeholder="Ex : Claire" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="reg_pro_nom" class="td-label-md d-block mb-1">Nom *</label>
                                <input type="text" id="reg_pro_nom" class="td-input" autocomplete="family-name" placeholder="Ex : Bernard" required>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="reg_pro_company" class="td-label-md d-block mb-1">Nom de l'atelier / marque *</label>
                                <input type="text" id="reg_pro_company" class="td-input" placeholder="Ex : Atelier L'Écume" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="reg_pro_url" class="td-label-md d-block mb-1">Site web *</label>
                                <input type="url" id="reg_pro_url" class="td-input" placeholder="https://mon-atelier.fr" required>
                            </div>
                        </div>

                        <div>
                            <label for="reg_pro_email" class="td-label-md d-block mb-1">Email professionnel *</label>
                            <div class="td-input-group-icon">
                                <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">mail</span>
                                <input type="email" id="reg_pro_email" class="td-input has-icon-left" autocomplete="username" spellcheck="false" placeholder="contact@atelier-ecume.fr" required>
                            </div>
                        </div>

                        <div>
                            <span class="td-label-md d-block mb-2">Mode de vente préféré</span>
                            <div class="row g-2">
                                <div class="col-12 col-sm-6">
                                    <label class="td-sell-mode-option is-active w-100 d-flex align-items-center gap-2" style="cursor: pointer;">
                                        <input type="radio" name="sell_mode" value="direct" checked class="js-pro-sell-radio">
                                        <span>
                                            <span class="td-label-md td-text-primary d-block">Vente directe (Stripe)</span>
                                            <span class="td-body-sm td-text-muted d-block">Achat en 1 clic sur Giftoom</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="td-sell-mode-option w-100 d-flex align-items-center gap-2" style="cursor: pointer;">
                                        <input type="radio" name="sell_mode" value="affiliation" class="js-pro-sell-radio">
                                        <span>
                                            <span class="td-label-md td-text-primary d-block">Lien vers mon site</span>
                                            <span class="td-body-sm td-text-muted d-block">Redirection affiliée</span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="reg_pro_password" class="td-label-md d-block mb-1">Mot de passe *</label>
                            <div class="td-input-group-icon">
                                <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">lock</span>
                                <input type="password" id="reg_pro_password" class="td-input has-icon-left has-icon-right" autocomplete="new-password" minlength="8" placeholder="8 caractères minimum" required>
                                <button type="button" class="td-password-toggle js-toggle-password" data-target="reg_pro_password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>

                        <label class="d-flex align-items-start gap-2 td-body-sm td-text-muted" style="cursor: pointer;">
                            <input type="checkbox" id="reg_pro_cgu" class="mt-1" required>
                            <span>J'accepte les <a href="<?php echo esc_url( home_url( '/conditions-generales/#partenaires-pro' ) ); ?>" class="td-text-secondary">Conditions Partenaires Giftoom Pro</a> et la <a href="<?php echo esc_url( home_url( '/politique-de-confidentialite/' ) ); ?>" class="td-text-secondary">politique de confidentialité</a>.</span>
                        </label>

                        <button type="submit" id="btn-register-pro" class="td-btn td-btn-mint td-btn-lg w-100">
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">storefront</span>
                            <span>Créer ma boutique partenaire</span>
                        </button>
                    </form>

                    <div class="border-top pt-3 mt-4 text-center d-flex flex-column gap-2" style="border-color: var(--td-outline-variant) !important;">
                        <p class="td-body-sm td-text-muted mb-0">
                            Déjà inscrit sur Giftoom Pro ?
                            <a href="<?php echo esc_url( home_url( '/connexion-partenaire/' ) ); ?>" class="td-label-md td-text-secondary text-decoration-none">Se connecter à ma boutique</a>
                        </p>
                        <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="td-label-sm td-text-muted text-decoration-none d-inline-flex align-items-center justify-content-center gap-1">
                            <span class="material-symbols-outlined" style="font-size: 16px; color: var(--td-corail);" aria-hidden="true">card_giftcard</span>
                            <span>Vous cherchez un cadeau ? Créer un compte Membre</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <script>
            class cRegisterProApp {
                constructor() {
                    this.form    = document.getElementById('form-inscription-partenaire');
                    this.btn     = document.getElementById('btn-register-pro');
                    this.msgBox  = document.getElementById('reg-pro-message');
                    this.ajaxUrl = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";

                    if (this.form) this.initEvents();
                }

                initEvents() {
                    this.form.addEventListener('submit', (e) => this.submitForm(e));
                    document.querySelectorAll('.js-pro-sell-radio').forEach(radio => {
                        radio.addEventListener('change', () => {
                            document.querySelectorAll('.js-pro-sell-radio').forEach(r => {
                                r.closest('.td-sell-mode-option').classList.toggle('is-active', r.checked);
                            });
                        });
                    });
                }

                showNotice(msg, type) {
                    this.msgBox.className = 'td-notice is-' + type;
                    this.msgBox.textContent = msg;
                }

                async submitForm(e) {
                    e.preventDefault();

                    const cgu = document.getElementById('reg_pro_cgu');
                    if (cgu && !cgu.checked) {
                        this.showNotice('Veuillez accepter les conditions partenaires pour continuer.', 'warning');
                        return;
                    }

                    const selectedMode = document.querySelector('input[name="sell_mode"]:checked');
                    const origHtml = this.btn.innerHTML;
                    this.btn.textContent = 'Création en cours...';
                    this.btn.disabled = true;
                    this.msgBox.className = 'td-notice';

                    const formData = new FormData();
                    formData.append('action', 'mc_inscription_partenaire');
                    formData.append('nonce', document.getElementById('reg_pro_nonce').value);
                    formData.append('prenom', document.getElementById('reg_pro_prenom').value.trim());
                    formData.append('nom', document.getElementById('reg_pro_nom').value.trim());
                    formData.append('email', document.getElementById('reg_pro_email').value.trim());
                    formData.append('password', document.getElementById('reg_pro_password').value);
                    formData.append('company', document.getElementById('reg_pro_company').value.trim());
                    formData.append('url', document.getElementById('reg_pro_url').value.trim());
                    formData.append('preferred_sell_mode', selectedMode ? selectedMode.value : 'direct');

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();

                        if (result.success) {
                            this.showNotice(result.data.message, 'success');
                            this.form.reset();
                            const dest = (result.data && result.data.redirect) ? result.data.redirect : '/validation-boutique/';
                            setTimeout(() => {
                                window.location.href = dest;
                            }, 900);
                        } else {
                            this.showNotice((result.data && result.data.message) || 'Une erreur est survenue.', 'error');
                            this.btn.innerHTML = origHtml;
                            this.btn.disabled = false;
                        }
                    } catch (error) {
                        this.showNotice('Erreur de réseau. Veuillez réessayer.', 'error');
                        this.btn.innerHTML = origHtml;
                        this.btn.disabled = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cRegisterProApp());
        </script>
        <?php
        return (string) ob_get_clean();
    }

    public function handleAjaxRequest() : void
    {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['nonce'] ), 'mc_register_pro_nonce' ) ) {
            wp_send_json_error( [ 'message' => 'Requête non autorisée.' ] );
            exit;
        }

        $email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
        $password = (string) wp_unslash( $_POST['password'] ?? '' );
        $prenom   = sanitize_text_field( wp_unslash( $_POST['prenom'] ?? '' ) );
        $nom      = sanitize_text_field( wp_unslash( $_POST['nom'] ?? '' ) );
        $company  = sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) );
        $url      = esc_url_raw( wp_unslash( $_POST['url'] ?? '' ) );
        $sellMode = sanitize_key( wp_unslash( $_POST['preferred_sell_mode'] ?? 'direct' ) );

        if ( empty( $email ) || ! is_email( $email ) ) {
            wp_send_json_error( [ 'message' => "L'adresse email fournie est invalide." ] );
            exit;
        }
        if ( email_exists( $email ) || username_exists( $email ) ) {
            wp_send_json_error( [ 'message' => 'Cette adresse email est déjà utilisée.' ] );
            exit;
        }
        if ( strlen( $password ) < 8 ) {
            wp_send_json_error( [ 'message' => 'Le mot de passe doit contenir au moins 8 caractères.' ] );
            exit;
        }
        if ( empty( $company ) ) {
            wp_send_json_error( [ 'message' => 'Le nom de votre société / marque est obligatoire.' ] );
            exit;
        }

        $user_id = wp_insert_user( [
            'user_login' => $email,
            'user_email' => $email,
            'user_pass'  => $password,
            'first_name' => $prenom,
            'last_name'  => $nom,
            'role'       => 'partenaire_pro',
        ] );

        if ( is_wp_error( $user_id ) ) {
            wp_send_json_error( [ 'message' => $user_id->get_error_message() ] );
            exit;
        }

        $oPartenaire = new cPartenairePro( [ 'ID' => $user_id ] );
        $oPartenaire->setCompanyName( $company );
        $oPartenaire->setShopUrl( $url );
        $oPartenaire->setPreferredSellMode( $sellMode );
        $oPartenaire->setShopStatus( 'pending' );

        wp_clear_auth_cookie();
        wp_set_current_user( $user_id );
        wp_set_auth_cookie( $user_id, true );

        wp_send_json_success( [
            'message'  => 'Votre demande de boutique est bien enregistrée ! Redirection...',
            'redirect' => home_url( '/validation-boutique/' ),
        ] );
        exit;
    }
}

new cViewInscriptionPartenaire();
