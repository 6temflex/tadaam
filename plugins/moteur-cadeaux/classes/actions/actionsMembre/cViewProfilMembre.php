<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MON PROFIL, BUDGET & RAPPELS (Vue 09 / 09b Stitch)
// =    (Shortcode [profil_membre] + AJAX mc_update_profil_membre)
// =
// ==========================================================

class cViewProfilMembre
{
    public function __construct()
    {
        add_shortcode( 'profil_membre', [ $this, 'renderForm' ] );
        add_action( 'wp_ajax_mc_update_profil_membre', [ $this, 'handleUpdateProfil' ] );
    }

    public function renderForm() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Veuillez vous connecter.</div>';
        }

        $user_id   = get_current_user_id();
        $user_data = get_userdata( $user_id );
        $oMembre   = new cMembre( [ 'ID' => $user_id ] );
        $budget    = $oMembre->getBudgetPreference();
        $rappels   = $oMembre->getRappelsPreferences();

        $sliderMax = max( 500, (int) $budget['max'] );
        $bMin      = (int) $budget['min'];
        $bMax      = (int) $budget['max'];

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4 mx-auto" style="max-width: 820px;">

            <!-- En-tête pastel -->
            <header class="td-page-banner td-page-banner-mint td-page-banner-stack gap-1">
                <h1 class="td-headline-lg mb-0">Mon Profil, Budget &amp; Rappels</h1>
                <p class="td-body-md td-text-muted mb-0">Personnalisez vos préférences par défaut pour des recommandations encore plus justes.</p>
            </header>

            <div id="profil-message" class="td-notice mb-0" role="alert" aria-live="polite"></div>

            <form id="form-profil-membre" class="d-flex flex-column gap-4">
                <input type="hidden" id="mc_profil_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_profil_action' ) ); ?>">

                <!-- Carte 1 : Identité -->
                <section class="td-card td-card-top-coral p-4 d-flex flex-column gap-3">
                    <h2 class="td-title-lg mb-0">Identité</h2>
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                        <?php echo get_avatar( $user_id, 64, '', esc_attr( $user_data->display_name ), [ 'class' => 'rounded-circle border flex-shrink-0', 'style' => 'object-fit: cover;' ] ); ?>
                        <div class="row g-3 flex-grow-1">
                            <div class="col-12 col-sm-6">
                                <label for="prof_prenom" class="td-label-md d-block mb-1">Prénom</label>
                                <input type="text" id="prof_prenom" class="td-input" autocomplete="given-name" value="<?php echo esc_attr( $user_data->first_name ); ?>" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="prof_nom" class="td-label-md d-block mb-1">Nom</label>
                                <input type="text" id="prof_nom" class="td-input" autocomplete="family-name" value="<?php echo esc_attr( $user_data->last_name ); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="prof_email" class="td-label-md d-block mb-1">Adresse email</label>
                                <input type="email" id="prof_email" class="td-input" value="<?php echo esc_attr( $user_data->user_email ); ?>" readonly style="background: var(--td-surface); color: var(--td-on-surface-variant);" title="L'email ne peut pas être modifié ici.">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Carte 2 : Budget cadeau par défaut -->
                <section class="td-card td-card-top-mint p-4 d-flex flex-column gap-3">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                        <div>
                            <h2 class="td-title-lg mb-1">Budget cadeau par défaut</h2>
                            <p class="td-body-sm td-text-muted mb-0">Appliqué automatiquement lorsque aucun budget spécifique n'est défini sur un proche.</p>
                        </div>
                        <span class="td-badge td-badge-mint td-title-md td-tabular" id="prof-budget-pill" style="padding: 6px 14px;">
                            <?php echo esc_html( $bMin ); ?> € – <?php echo esc_html( $bMax ); ?> €
                        </span>
                    </div>

                    <!-- Double curseur interactif -->
                    <div class="td-dual-range" data-max="<?php echo esc_attr( $sliderMax ); ?>">
                        <div class="td-dual-range-track">
                            <div class="td-dual-range-fill" id="prof-range-fill"></div>
                        </div>
                        <input type="range" id="prof_range_min" min="0" max="<?php echo esc_attr( $sliderMax ); ?>" step="5" value="<?php echo esc_attr( $bMin ); ?>" aria-label="Curseur budget minimum">
                        <input type="range" id="prof_range_max" min="0" max="<?php echo esc_attr( $sliderMax ); ?>" step="5" value="<?php echo esc_attr( $bMax ); ?>" aria-label="Curseur budget maximum">
                    </div>

                    <div class="d-flex justify-content-between td-label-sm td-text-muted td-tabular">
                        <span>0 €</span>
                        <span><?php echo esc_html( (int) round( $sliderMax * 0.25 ) ); ?> €</span>
                        <span><?php echo esc_html( (int) round( $sliderMax * 0.5 ) ); ?> €</span>
                        <span><?php echo esc_html( $sliderMax ); ?> €+</span>
                    </div>

                    <div class="row g-3 pt-1">
                        <div class="col-6">
                            <label for="prof_budget_min" class="td-label-sm td-text-muted d-block mb-1">Budget minimum (€)</label>
                            <input type="number" id="prof_budget_min" class="td-input td-tabular" min="0" value="<?php echo esc_attr( $bMin ); ?>">
                        </div>
                        <div class="col-6">
                            <label for="prof_budget_max" class="td-label-sm td-text-muted d-block mb-1">Budget maximum (€)</label>
                            <input type="number" id="prof_budget_max" class="td-input td-tabular" min="1" value="<?php echo esc_attr( $bMax ); ?>">
                        </div>
                    </div>
                </section>

                <!-- Carte 3 : Préférences de rappels email -->
                <section class="td-card td-card-top-gold p-4 d-flex flex-column gap-2">
                    <h2 class="td-title-lg mb-1">Préférences de rappels email</h2>

                    <label class="td-toggle-row">
                        <div>
                            <p class="td-label-lg td-text-primary mb-0">Rappel anticipé à J-15</p>
                            <p class="td-body-sm td-text-muted mb-0">Recevez une première sélection Giftoom deux semaines avant l'événement.</p>
                        </div>
                        <span class="td-switch">
                            <input type="checkbox" id="prof_rappel_j15" <?php checked( $rappels['j15'], true ); ?>>
                            <span class="td-switch-slider"></span>
                        </span>
                    </label>

                    <label class="td-toggle-row">
                        <div>
                            <p class="td-label-lg td-text-primary mb-0">Rappel urgent à J-7</p>
                            <p class="td-body-sm td-text-muted mb-0">Pour commander à temps avec la livraison avant le jour J.</p>
                        </div>
                        <span class="td-switch">
                            <input type="checkbox" id="prof_rappel_j7" <?php checked( $rappels['j7'], true ); ?>>
                            <span class="td-switch-slider"></span>
                        </span>
                    </label>
                </section>

                <!-- Carte 4 : Sécurité & Mot de passe -->
                <section class="td-card p-4 d-flex flex-column gap-3">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                        <div>
                            <h2 class="td-title-lg mb-0">Sécurité &amp; Mot de passe</h2>
                            <p class="td-body-sm td-text-muted mb-0">Laissez fermé si vous ne souhaitez pas changer votre mot de passe.</p>
                        </div>
                        <button type="button" class="td-btn td-btn-outline td-btn-sm flex-shrink-0" id="btn-toggle-pwd" aria-expanded="false" aria-controls="prof-password-panel">
                            Modifier mon mot de passe
                        </button>
                    </div>

                    <div id="prof-password-panel" class="d-none pt-3 border-top row g-3" style="border-color: var(--td-outline-variant) !important;">
                        <div class="col-12 col-sm-6">
                            <label for="prof_current_password" class="td-label-md d-block mb-1">Mot de passe actuel</label>
                            <div class="td-input-group-icon">
                                <input type="password" id="prof_current_password" class="td-input has-icon-right" autocomplete="current-password" placeholder="Votre mot de passe actuel">
                                <button type="button" class="td-password-toggle js-toggle-password" data-target="prof_current_password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="prof_password" class="td-label-md d-block mb-1">Nouveau mot de passe (8 car. min)</label>
                            <div class="td-input-group-icon">
                                <input type="password" id="prof_password" class="td-input has-icon-right" autocomplete="new-password" minlength="8" placeholder="Nouveau mot de passe">
                                <button type="button" class="td-password-toggle js-toggle-password" data-target="prof_password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="td-btn td-btn-primary td-btn-lg" id="btn-submit-profil">
                        Enregistrer mes préférences
                    </button>
                </div>
            </form>
        </div>

        <script>
            class cProfilManager {
                constructor() {
                    this.form       = document.getElementById('form-profil-membre');
                    this.btn        = document.getElementById('btn-submit-profil');
                    this.msgBox     = document.getElementById('profil-message');
                    this.ajaxUrl    = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";

                    this.rangeMin   = document.getElementById('prof_range_min');
                    this.rangeMax   = document.getElementById('prof_range_max');
                    this.rangeFill  = document.getElementById('prof-range-fill');
                    this.inputMin   = document.getElementById('prof_budget_min');
                    this.inputMax   = document.getElementById('prof_budget_max');
                    this.budgetPill = document.getElementById('prof-budget-pill');

                    this.togglePwd  = document.getElementById('btn-toggle-pwd');
                    this.pwdPanel   = document.getElementById('prof-password-panel');

                    if (this.form) {
                        this.initEvents();
                        this.updateRangeVisual();
                    }
                }

                initEvents() {
                    this.form.addEventListener('submit', (e) => this.submitForm(e));

                    if (this.rangeMin && this.rangeMax) {
                        this.rangeMin.addEventListener('input', () => {
                            let minV = parseInt(this.rangeMin.value, 10) || 0;
                            let maxV = parseInt(this.rangeMax.value, 10) || 0;
                            if (minV >= maxV) {
                                minV = Math.max(0, maxV - 5);
                                this.rangeMin.value = minV;
                            }
                            this.inputMin.value = minV;
                            this.updateRangeVisual();
                        });

                        this.rangeMax.addEventListener('input', () => {
                            let minV = parseInt(this.rangeMin.value, 10) || 0;
                            let maxV = parseInt(this.rangeMax.value, 10) || 0;
                            if (maxV <= minV) {
                                maxV = minV + 5;
                                this.rangeMax.value = maxV;
                            }
                            this.inputMax.value = maxV;
                            this.updateRangeVisual();
                        });
                    }

                    if (this.inputMin && this.inputMax) {
                        this.inputMin.addEventListener('input', () => {
                            const v = Math.max(0, parseInt(this.inputMin.value, 10) || 0);
                            if (this.rangeMin) this.rangeMin.value = Math.min(v, parseInt(this.rangeMin.max, 10));
                            this.updateRangeVisual();
                        });
                        this.inputMax.addEventListener('input', () => {
                            const v = Math.max(1, parseInt(this.inputMax.value, 10) || 1);
                            if (this.rangeMax) this.rangeMax.value = Math.min(v, parseInt(this.rangeMax.max, 10));
                            this.updateRangeVisual();
                        });
                    }

                    if (this.togglePwd && this.pwdPanel) {
                        this.togglePwd.addEventListener('click', () => {
                            const hidden = this.pwdPanel.classList.toggle('d-none');
                            this.togglePwd.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                        });
                    }
                }

                updateRangeVisual() {
                    const maxCap = this.rangeMax ? parseInt(this.rangeMax.max, 10) : 500;
                    const minV   = Math.max(0, parseInt(this.inputMin.value, 10) || 0);
                    const maxV   = Math.max(minV, parseInt(this.inputMax.value, 10) || 0);

                    const leftPct  = Math.min(100, (Math.min(minV, maxCap) / maxCap) * 100);
                    const rightPct = Math.max(0, 100 - (Math.min(maxV, maxCap) / maxCap) * 100);

                    if (this.rangeFill) {
                        this.rangeFill.style.left  = leftPct + '%';
                        this.rangeFill.style.right = rightPct + '%';
                    }
                    if (this.budgetPill) {
                        this.budgetPill.textContent = minV + ' € – ' + maxV + ' €';
                    }
                }

                showNotice(msg, type) {
                    this.msgBox.className = 'td-notice mb-0 is-' + type;
                    this.msgBox.textContent = msg;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }

                async submitForm(e) {
                    e.preventDefault();
                    this.btn.textContent = 'Enregistrement...';
                    this.btn.disabled    = true;
                    this.msgBox.className = 'td-notice mb-0';

                    const formData = new FormData();
                    formData.append('action', 'mc_update_profil_membre');
                    formData.append('nonce', document.getElementById('mc_profil_nonce').value);
                    formData.append('prenom', document.getElementById('prof_prenom').value.trim());
                    formData.append('nom', document.getElementById('prof_nom').value.trim());
                    formData.append('budget_min', this.inputMin.value);
                    formData.append('budget_max', this.inputMax.value);
                    formData.append('rappel_j15', document.getElementById('prof_rappel_j15').checked ? '1' : '0');
                    formData.append('rappel_j7', document.getElementById('prof_rappel_j7').checked ? '1' : '0');

                    const password        = document.getElementById('prof_password').value;
                    const currentPassword = document.getElementById('prof_current_password').value;
                    if (password) {
                        formData.append('password', password);
                        formData.append('current_password', currentPassword);
                    }

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();

                        if (result.success) {
                            this.showNotice(result.data.message, 'success');
                            if (password) {
                                document.getElementById('prof_password').value = '';
                                document.getElementById('prof_current_password').value = '';
                            }
                        } else {
                            this.showNotice((result.data && result.data.message) || 'Erreur.', 'error');
                        }
                    } catch (error) {
                        this.showNotice('Erreur de réseau.', 'error');
                    } finally {
                        this.btn.textContent = 'Enregistrer mes préférences';
                        this.btn.disabled    = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cProfilManager());
        </script>
        <?php
        return (string) ob_get_clean();
    }

    public function handleUpdateProfil() : void
    {
        check_ajax_referer( 'mc_profil_action', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( [ 'message' => 'Action non autorisée.' ] );
            exit;
        }

        $user_id      = get_current_user_id();
        $prenom       = sanitize_text_field( wp_unslash( $_POST['prenom'] ?? '' ) );
        $nom          = sanitize_text_field( wp_unslash( $_POST['nom'] ?? '' ) );
        $b_min        = isset( $_POST['budget_min'] ) ? max( 0, intval( $_POST['budget_min'] ) ) : 0;
        $b_max        = isset( $_POST['budget_max'] ) ? max( 1, intval( $_POST['budget_max'] ) ) : 150;
        $rappel_j15   = ( ( $_POST['rappel_j15'] ?? '0' ) === '1' );
        $rappel_j7    = ( ( $_POST['rappel_j7'] ?? '0' ) === '1' );
        $pass         = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : '';
        $current_pass = isset( $_POST['current_password'] ) ? (string) wp_unslash( $_POST['current_password'] ) : '';

        if ( $b_min >= $b_max ) {
            wp_send_json_error( [ 'message' => 'Le budget maximum doit être supérieur au budget minimum.' ] );
            exit;
        }

        if ( ! empty( $pass ) ) {
            if ( strlen( $pass ) < 8 ) {
                wp_send_json_error( [ 'message' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.' ] );
                exit;
            }
            $current_user = get_userdata( $user_id );
            if ( ! $current_user || empty( $current_pass ) || ! wp_check_password( $current_pass, $current_user->user_pass, $user_id ) ) {
                wp_send_json_error( [ 'message' => 'Le mot de passe actuel est incorrect.' ] );
                exit;
            }
        }

        $user_data = [
            'ID'         => $user_id,
            'first_name' => $prenom,
            'last_name'  => $nom,
        ];
        if ( ! empty( $pass ) ) {
            $user_data['user_pass'] = $pass;
        }

        $update_result = wp_update_user( $user_data );
        if ( is_wp_error( $update_result ) ) {
            wp_send_json_error( [ 'message' => $update_result->get_error_message() ] );
            exit;
        }

        if ( ! empty( $pass ) ) {
            wp_set_current_user( $user_id );
            wp_set_auth_cookie( $user_id, true );
        }

        $oMembre = new cMembre( [ 'ID' => $user_id ] );
        $oMembre->setBudgetPreference( $b_min, $b_max );
        $oMembre->setRappelsPreferences( $rappel_j15, $rappel_j7 );

        wp_send_json_success( [ 'message' => 'Vos préférences ont été mises à jour avec succès.' ] );
        exit;
    }
}

new cViewProfilMembre();
