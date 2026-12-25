<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : INSCRIPTION MEMBRE B2C
// =    (Gère le Shortcode Front-End et le traitement AJAX)
// =
// ==========================================================

class cViewInscriptionMembre
{
    public function __construct()
    {
        add_shortcode('inscription_membre', [$this, 'renderForm']);

        // Hooks AJAX (Uniquement nopriv car ce formulaire cible les visiteurs non connectés)
        add_action('wp_ajax_nopriv_mc_inscription_membre', [$this, 'handleAjaxRequest']);
    }

    // =========================================================================
    // PARTIE 1 : L'AFFICHAGE (La Vue)
    // =========================================================================
    public function renderForm()
    {
        // Si l'utilisateur est déjà connecté, on n'affiche pas l'inscription
        if (is_user_logged_in()) {
            return '<div class="mc-notice success">Vous êtes déjà connecté à votre compte.</div>';
        }

        ob_start();
        ?>

        <style>
            .mc-register-container { max-width: 500px; margin: 0 auto; font-family: sans-serif; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
            .mc-register-container h2 { text-align: center; margin-bottom: 20px; }
            .mc-group { margin-bottom: 15px; }
            .mc-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9em; }
            .mc-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
            .mc-row { display: flex; gap: 15px; }
            .mc-row .mc-group { flex: 1; }
            .mc-btn-submit { width: 100%; padding: 12px; background: #007bff; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 1em; transition: background 0.2s; }
            .mc-btn-submit:hover { background: #0056b3; }
            .mc-notice { padding: 12px; border-radius: 6px; margin-bottom: 20px; display: none; text-align: center; }
            .mc-notice.error { background: #ffebee; color: #c62828; display: block; }
            .mc-notice.success { background: #e8f5e9; color: #2e7d32; display: block; }
        </style>

        <div class="mc-register-container">
            <h2>Créer mon compte Membre</h2>
            <div id="reg-message" class="mc-notice"></div>

            <form id="form-inscription-membre">
                <input type="hidden" id="reg_nonce" value="<?php echo wp_create_nonce('mc_register_nonce'); ?>">

                <div class="mc-row">
                    <div class="mc-group">
                        <label>Prénom</label>
                        <input type="text" id="reg_prenom" required>
                    </div>
                    <div class="mc-group">
                        <label>Nom</label>
                        <input type="text" id="reg_nom" required>
                    </div>
                </div>

                <div class="mc-group">
                    <label>Adresse Email</label>
                    <input type="email" id="reg_email" required>
                </div>

                <div class="mc-group">
                    <label>Mot de passe</label>
                    <input type="password" id="reg_password" required minlength="8">
                </div>

                <div class="mc-row">
                    <div class="mc-group">
                        <label>Budget Cadeau Min (€)</label>
                        <input type="number" id="reg_budget_min" value="20" min="0">
                    </div>
                    <div class="mc-group">
                        <label>Budget Cadeau Max (€)</label>
                        <input type="number" id="reg_budget_max" value="100" min="0">
                    </div>
                </div>

                <button type="submit" class="mc-btn-submit" id="btn-register">Je m'inscris</button>
            </form>
        </div>

        <script>
            class cRegisterApp {
                constructor() {
                    this.form    = document.getElementById('form-inscription-membre');
                    this.btn     = document.getElementById('btn-register');
                    this.msgBox  = document.getElementById('reg-message');
                    this.ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";

                    if(this.form) {
                        this.initEvents();
                    }
                }

                initEvents() {
                    this.form.addEventListener('submit', (e) => this.submitForm(e));
                }

                async submitForm(e) {
                    e.preventDefault(); // Empêche le rechargement classique de la page

                    this.btn.innerText = 'Création du compte...';
                    this.btn.disabled  = true;
                    this.msgBox.className = 'mc-notice';

                    const formData = new FormData();
                    formData.append('action', 'mc_inscription_membre');
                    formData.append('nonce', document.getElementById('reg_nonce').value);
                    formData.append('prenom', document.getElementById('reg_prenom').value);
                    formData.append('nom', document.getElementById('reg_nom').value);
                    formData.append('email', document.getElementById('reg_email').value);
                    formData.append('password', document.getElementById('reg_password').value);
                    formData.append('budget_min', document.getElementById('reg_budget_min').value);
                    formData.append('budget_max', document.getElementById('reg_budget_max').value);

                    try {
                        const response = await fetch(this.ajaxUrl, {
                            method: 'POST',
                            body: formData
                        });
                        
                        const result = await response.json();

                        if (result.success) {
                            this.msgBox.classList.add('success');
                            this.msgBox.innerText = result.data.message;
                            this.form.reset();
                            
                            // Redirection vers le tableau de bord privé
                            setTimeout(() => {
                                window.location.href = '/espace-personnel-tableau-de-bord/';
                            }, 1500);
                        } else {
                            this.msgBox.classList.add('error');
                            this.msgBox.innerText = result.data.message || "Une erreur est survenue.";
                            this.btn.innerText = 'Je m\'inscris';
                            this.btn.disabled  = false;
                        }
                    } catch (error) {
                        this.msgBox.classList.add('error');
                        this.msgBox.innerText = "Erreur de connexion au serveur.";
                        this.btn.innerText = 'Je m\'inscris';
                        this.btn.disabled  = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cRegisterApp();
            });
        </script>

        <?php
        return ob_get_clean();
    }

    // =========================================================================
    // PARTIE 2 : LE TRAITEMENT (Le Contrôleur AJAX)
    // =========================================================================
    public function handleAjaxRequest()
    {
        // 1. Vérification de la sécurité
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'mc_register_nonce')) {
            wp_send_json_error(['message' => 'Requête non autorisée.']);
            exit;
        }

        // 2. Formatage du tableau d'arguments pour cMembre
        $args = [
            'prenom'   => sanitize_text_field($_POST['prenom'] ?? ''),
            'nom'      => sanitize_text_field($_POST['nom'] ?? ''),
            'email'    => sanitize_email($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'budget'   => [
                'min' => (int) ($_POST['budget_min'] ?? 0),
                'max' => (int) ($_POST['budget_max'] ?? 100)
            ]
        ];

        // 3. Appel de la méthode statique métier
        $user_id_or_error = cMembre::createMembre($args);

        // 4. Traitement du résultat
        if (is_wp_error($user_id_or_error)) {
            // Renvoie le message d'erreur généré par wp_create_user ou nos validations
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