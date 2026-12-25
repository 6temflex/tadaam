<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : INSCRIPTION MEMBRE B2C
// =    (Shortcode [inscription_membre] — fidèle aux maquettes Stitch
// =    16-inscription-membre & 16b-inscription-membre-mobile)
// =
// ==========================================================

class cViewInscriptionMembre
{
    public function __construct()
    {
        add_shortcode('inscription_membre', [$this, 'renderForm']);

        // Hook AJAX réservé aux visiteurs non connectés
        add_action('wp_ajax_nopriv_mc_inscription_membre', [$this, 'handleAjaxRequest']);
    }

    // =========================================================================
    // PARTIE 1 : L'AFFICHAGE (La Vue Stitch Desktop + Mobile)
    // =========================================================================
    public function renderForm() : string
    {
        ob_start();
        ?>
        <section class="td-gradient-pastel flex-grow-1 d-flex align-items-center" style="padding: 32px 0;">
            <div class="td-blob td-blob-gold" aria-hidden="true"></div>
            <div class="td-blob td-blob-mint" aria-hidden="true"></div>

            <div class="td-container td-relative-z">
                <?php if (is_user_logged_in()) : ?>
                    <div class="td-auth-card mx-auto text-center d-flex flex-column gap-3">
                        <div class="td-notice is-success mb-0">
                            Vous êtes déjà connecté à votre compte Giftoom.
                        </div>
                        <a href="<?php echo esc_url(home_url('/espace-personnel-tableau-de-bord/')); ?>" class="td-btn td-btn-primary td-btn-lg td-btn-block">
                            Accéder à mon espace
                        </a>
                    </div>
                <?php else : ?>
                    <!-- Bandeaux de réassurance compacts en pilules (Mobile uniquement) -->
                    <div class="d-flex d-lg-none flex-wrap align-items-center justify-content-center gap-2 mb-3">
                        <span class="td-badge td-badge-mint" style="border: 1px solid rgba(78, 205, 196, 0.5);">
                            <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">verified</span>
                            <span>Gratuit</span>
                        </span>
                        <span class="td-badge td-badge-gold" style="border: 1px solid rgba(253, 198, 74, 0.55);">
                            <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">notifications_active</span>
                            <span>Rappels J-15 &amp; J-7</span>
                        </span>
                        <span class="td-badge td-badge-coral" style="border: 1px solid rgba(255, 107, 107, 0.4);">
                            <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">auto_awesome</span>
                            <span>Idées ciblées</span>
                        </span>
                    </div>

                    <div class="td-signup-grid">
                        <!-- Colonne Gauche : Réassurance (Desktop) -->
                        <div class="td-signup-benefits d-none d-lg-flex flex-column gap-4">
                            <div class="td-badge td-badge-gold align-self-start">
                                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">auto_awesome</span>
                                <span>Votre CRM affectif personnel</span>
                            </div>

                            <h1 class="td-headline-lg td-text-balance mb-0">
                                Créez votre compte gratuit en 30 secondes
                            </h1>

                            <p class="td-body-lg td-text-muted td-text-pretty mb-0" style="max-width: 52ch;">
                                Centralisez les envies de vos proches et recevez uniquement des pépites adaptées à chaque date clé.
                            </p>

                            <div class="d-flex flex-column gap-3 pt-1">
                                <div class="td-benefit-card">
                                    <div class="td-step-icon td-step-icon-mint" style="width: 44px; height: 44px;">
                                        <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">verified</span>
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        <h2 class="td-title-md mb-0">Gratuit pour toujours</h2>
                                        <p class="td-body-sm td-text-muted mb-0">Aucun abonnement caché, proches illimités et Boîte à idées incluse.</p>
                                    </div>
                                </div>

                                <div class="td-benefit-card">
                                    <div class="td-step-icon td-step-icon-gold" style="width: 44px; height: 44px;">
                                        <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">notifications_active</span>
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        <h2 class="td-title-md mb-0">Rappels automatiques J-15 &amp; J-7</h2>
                                        <p class="td-body-sm td-text-muted mb-0 td-text-balance">Soyez alerté avant chaque anniversaire avec une sélection déjà prête.</p>
                                    </div>
                                </div>

                                <div class="td-benefit-card">
                                    <div class="td-step-icon td-step-icon-coral" style="width: 44px; height: 44px;">
                                        <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">redeem</span>
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        <h2 class="td-title-md mb-0">Idées cadeaux ultra-ciblées sans pub</h2>
                                        <p class="td-body-sm td-text-muted mb-0">Des créations choisies selon les goûts, le budget et les anti-tags de chacun.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Colonne Droite : Carte formulaire blanche -->
                        <div class="td-signup-form-col">
                            <div class="td-card td-card-xl p-4 p-md-5 d-flex flex-column gap-3 gap-md-4">
                                <div class="d-flex flex-column gap-1">
                                    <h2 class="td-headline-md mb-0">Créer mon compte Membre</h2>
                                    <p class="td-body-md td-text-muted mb-0 d-none d-md-block">
                                        Commencez à enregistrer vos proches et vos budgets habituels.
                                    </p>
                                    <p class="td-body-sm td-text-muted mb-0 d-md-none">
                                        Inscription rapide en 30 secondes pour ne plus jamais manquer un anniversaire.
                                    </p>
                                </div>

                                <div id="reg-message" class="td-notice mb-0" role="alert" aria-live="polite"></div>

                                <form id="form-inscription-membre" class="d-flex flex-column gap-3" novalidate>
                                    <input type="hidden" id="reg_nonce" value="<?php echo esc_attr(wp_create_nonce('mc_register_nonce')); ?>">

                                    <div class="row g-2 g-md-3">
                                        <div class="col-6">
                                            <label for="reg_prenom" class="d-flex flex-column gap-1 mb-0">
                                                <span class="td-label-md td-text-navy">Prénom</span>
                                                <input type="text" id="reg_prenom" name="prenom" class="td-input" placeholder="Sophie" autocomplete="given-name" enterkeyhint="next" required>
                                            </label>
                                        </div>
                                        <div class="col-6">
                                            <label for="reg_nom" class="d-flex flex-column gap-1 mb-0">
                                                <span class="td-label-md td-text-navy">Nom</span>
                                                <input type="text" id="reg_nom" name="nom" class="td-input" placeholder="Laurent" autocomplete="family-name" enterkeyhint="next" required>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column gap-1">
                                        <label for="reg_email" class="td-label-md td-text-navy">Adresse email</label>
                                        <div class="td-input-group-icon">
                                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">mail</span>
                                            <input type="email" id="reg_email" name="email" class="td-input has-icon-left" placeholder="sophie@exemple.fr" autocomplete="username" spellcheck="false" enterkeyhint="next" required>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column gap-1">
                                        <label for="reg_password" class="td-label-md td-text-navy">Mot de passe (8 caractères min.)</label>
                                        <div class="td-input-group-icon">
                                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">lock</span>
                                            <input type="password" id="reg_password" name="password" class="td-input has-icon-left has-icon-right" placeholder="8 caractères minimum" minlength="8" autocomplete="new-password" enterkeyhint="next" required>
                                            <button type="button" class="td-password-toggle js-toggle-password" data-target="reg_password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">visibility</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="row g-2 g-md-3">
                                        <div class="col-6">
                                            <label for="reg_budget_min" class="d-flex flex-column gap-1 mb-0">
                                                <span class="td-label-md td-text-navy">
                                                    <span class="d-none d-md-inline">Budget cadeau Min (€)</span>
                                                    <span class="d-md-none">Budget Min (€)</span>
                                                </span>
                                                <input type="number" id="reg_budget_min" name="budget_min" class="td-input td-tabular" value="20" min="0" step="5" inputmode="numeric">
                                            </label>
                                        </div>
                                        <div class="col-6">
                                            <label for="reg_budget_max" class="d-flex flex-column gap-1 mb-0">
                                                <span class="td-label-md td-text-navy">
                                                    <span class="d-none d-md-inline">Budget cadeau Max (€)</span>
                                                    <span class="d-md-none">Budget Max (€)</span>
                                                </span>
                                                <input type="number" id="reg_budget_max" name="budget_max" class="td-input td-tabular" value="100" min="5" step="5" inputmode="numeric" enterkeyhint="done">
                                            </label>
                                        </div>
                                    </div>

                                    <button type="submit" class="td-btn td-btn-tadaam td-btn-lg td-btn-block mt-1" id="btn-register">
                                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">redeem</span>
                                        <span id="btn-register-label">Créer mon compte gratuit</span>
                                    </button>
                                </form>

                                <div class="border-top pt-3 d-flex flex-column gap-1 text-center" style="border-color: var(--td-outline-variant) !important;">
                                    <p class="td-body-md td-text-muted mb-0">
                                        Déjà un compte ?
                                        <a href="<?php echo esc_url(home_url('/connexion/')); ?>" class="td-label-md td-text-navy text-decoration-none">Se connecter</a>
                                    </p>
                                    <p class="td-body-sm td-text-muted mb-0">
                                        Vous êtes créateur ou marchand ?
                                        <a href="<?php echo esc_url(home_url('/devenir-partenaire/')); ?>" class="td-label-sm td-text-secondary text-decoration-none">Ouvrir un espace Partenaire</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <?php if (!is_user_logged_in()) : ?>
        <script>
            class cRegisterApp {
                constructor() {
                    this.form     = document.getElementById('form-inscription-membre');
                    this.btn      = document.getElementById('btn-register');
                    this.btnLabel = document.getElementById('btn-register-label');
                    this.msgBox   = document.getElementById('reg-message');
                    this.ajaxUrl  = "<?php echo esc_url(admin_url('admin-ajax.php')); ?>";

                    if (this.form) {
                        this.initEvents();
                    }
                }

                initEvents() {
                    this.form.addEventListener('submit', (e) => this.submitForm(e));
                }

                showNotice(type, text) {
                    this.msgBox.className = 'td-notice is-' + type;
                    this.msgBox.textContent = text;
                }

                async submitForm(e) {
                    e.preventDefault();

                    const bMin = parseInt(document.getElementById('reg_budget_min').value || '0', 10);
                    const bMax = parseInt(document.getElementById('reg_budget_max').value || '100', 10);
                    if (bMin >= bMax) {
                        this.showNotice('error', 'Le budget maximum doit être supérieur au budget minimum.');
                        return;
                    }

                    this.btnLabel.textContent = 'Création du compte...';
                    this.btn.disabled = true;
                    this.msgBox.className = 'td-notice';

                    const formData = new FormData();
                    formData.append('action', 'mc_inscription_membre');
                    formData.append('nonce', document.getElementById('reg_nonce').value);
                    formData.append('prenom', document.getElementById('reg_prenom').value.trim());
                    formData.append('nom', document.getElementById('reg_nom').value.trim());
                    formData.append('email', document.getElementById('reg_email').value.trim());
                    formData.append('password', document.getElementById('reg_password').value);
                    formData.append('budget_min', bMin);
                    formData.append('budget_max', bMax);

                    try {
                        const response = await fetch(this.ajaxUrl, {
                            method: 'POST',
                            body: formData,
                            credentials: 'same-origin'
                        });

                        const result = await response.json();

                        if (result.success) {
                            this.showNotice('success', result.data.message);
                            this.form.reset();

                            // Redirection vers le tableau de bord privé
                            setTimeout(() => {
                                window.location.href = '/espace-personnel-tableau-de-bord/';
                            }, 1200);
                        } else {
                            this.showNotice('error', (result.data && result.data.message) ? result.data.message : 'Une erreur est survenue.');
                            this.btnLabel.textContent = 'Créer mon compte gratuit';
                            this.btn.disabled = false;
                        }
                    } catch (error) {
                        this.showNotice('error', 'Erreur de connexion au serveur.');
                        this.btnLabel.textContent = 'Créer mon compte gratuit';
                        this.btn.disabled = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cRegisterApp();
            });
        </script>
        <?php endif; ?>
        <?php
        return (string) ob_get_clean();
    }

    // =========================================================================
    // PARTIE 2 : LE TRAITEMENT (Le Contrôleur AJAX)
    // =========================================================================
    public function handleAjaxRequest() : void
    {
        // 1. Vérification de la sécurité
        if (!isset($_POST['nonce']) || !wp_verify_nonce(wp_unslash($_POST['nonce']), 'mc_register_nonce')) {
            wp_send_json_error(['message' => 'Requête non autorisée.']);
            exit;
        }

        $b_min = max(0, (int) ($_POST['budget_min'] ?? 0));
        $b_max = max(0, (int) ($_POST['budget_max'] ?? 100));
        if ($b_min >= $b_max) {
            wp_send_json_error(['message' => 'Le budget maximum doit être supérieur au budget minimum.']);
            exit;
        }

        $password = (string) wp_unslash($_POST['password'] ?? '');
        if (strlen($password) < 8) {
            wp_send_json_error(['message' => 'Le mot de passe doit contenir au moins 8 caractères.']);
            exit;
        }

        // 2. Formatage du tableau d'arguments pour cMembre
        $args = [
            'prenom'   => sanitize_text_field(wp_unslash($_POST['prenom'] ?? '')),
            'nom'      => sanitize_text_field(wp_unslash($_POST['nom'] ?? '')),
            'email'    => sanitize_email(wp_unslash($_POST['email'] ?? '')),
            'password' => $password,
            'budget'   => [
                'min' => $b_min,
                'max' => $b_max
            ]
        ];

        // 3. Appel de la méthode statique métier
        $user_id_or_error = cMembre::createMembre($args);

        // 4. Traitement du résultat
        if (is_wp_error($user_id_or_error)) {
            wp_send_json_error(['message' => $user_id_or_error->get_error_message()]);
            exit;
        }

        // 5. Auto-connexion de l'utilisateur fraîchement créé
        wp_clear_auth_cookie();
        wp_set_current_user($user_id_or_error);
        wp_set_auth_cookie($user_id_or_error, true);

        wp_send_json_success(['message' => 'Compte créé avec succès ! Connexion en cours...']);
        exit;
    }
}

new cViewInscriptionMembre();
