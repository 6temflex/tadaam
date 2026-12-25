<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : PROFIL & SÉCURITÉ (Espace Membre)
// =
// ==========================================================

class cViewProfilMembre
{
    public function __construct()
    {
        add_shortcode('profil_membre', [$this, 'renderForm']);
        add_action('wp_ajax_mc_update_profil_membre', [$this, 'handleUpdateProfil']);
    }

    public function renderForm()
    {
        if (!is_user_logged_in()) {
            return '<div class="mc-notice error">Veuillez vous connecter.</div>';
        }

        $user_id = get_current_user_id();
        $user_data = get_userdata($user_id);
        $oMembre = new cMembre(['ID' => $user_id]);
        $budget = $oMembre->getBudgetPreference();

        ob_start();
        ?>

        <style>
            .mc-profile-wrapper { max-width: 700px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); font-family: sans-serif; }
            .mc-profile-wrapper h2 { margin-top: 0; color: #192F56; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 25px; }
            .mc-section-title { font-size: 1.1em; color: #4ECDC4; margin: 30px 0 15px 0; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; border-bottom: 1px dashed #eee; padding-bottom: 5px; }
            
            .mc-group { margin-bottom: 20px; }
            .mc-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; font-size: 0.9em; }
            .mc-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; transition: border-color 0.2s; }
            .mc-group input:focus { border-color: #4ECDC4; outline: none; }
            .mc-group input[readonly] { background: #f8f9fa; color: #6c757d; cursor: not-allowed; }
            
            .mc-btn-submit { width: 100%; padding: 15px; background: #292F36; color: #fff; border: none; border-radius: 6px; font-weight: bold; font-size: 1.1em; cursor: pointer; transition: background 0.2s; }
            .mc-btn-submit:hover { background: #4ECDC4; }
            
            .mc-notice { padding: 15px; border-radius: 6px; margin-bottom: 25px; display: none; text-align: center; font-weight: bold; }
            .mc-notice.error { background: #ffebee; color: #c62828; display: block; border: 1px solid #ffcdd2; }
            .mc-notice.success { background: #e8f5e9; color: #2e7d32; display: block; border: 1px solid #c8e6c9; }
        </style>

        <div class="mc-profile-wrapper">
            <h2>Mon Profil & Sécurité</h2>
            
            <div id="profil-message" class="mc-notice"></div>

            <form id="form-profil-membre">
                <input type="hidden" id="mc_profil_nonce" value="<?php echo wp_create_nonce('mc_profil_action'); ?>">

                <!-- IDENTITÉ -->
                <h3 class="mc-section-title"><i class="fa-light fa-id-card mr-2"></i> Identité</h3>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mc-group">
                            <label>Prénom</label>
                            <input type="text" id="prof_prenom" value="<?php echo esc_attr($user_data->first_name); ?>" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mc-group">
                            <label>Nom</label>
                            <input type="text" id="prof_nom" value="<?php echo esc_attr($user_data->last_name); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="mc-group">
                    <label>Adresse Email</label>
                    <input type="email" value="<?php echo esc_attr($user_data->user_email); ?>" readonly title="L'email ne peut pas être modifié ici.">
                </div>

                <!-- BUDGET (Pour l'algorithme) -->
                <h3 class="mc-section-title"><i class="fa-light fa-wallet mr-2"></i> Mes Préférences Cadeaux</h3>
                <p style="font-size: 0.85em; color: #666; margin-bottom: 15px;">Définissez le budget par défaut qui sera utilisé par notre algorithme <strong>Tadaam</strong> pour vous suggérer des idées.</p>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mc-group">
                            <label>Budget Minimum (€)</label>
                            <input type="number" id="prof_budget_min" min="0" value="<?php echo esc_attr($budget['min']); ?>">
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mc-group">
                            <label>Budget Maximum (€)</label>
                            <input type="number" id="prof_budget_max" min="1" value="<?php echo esc_attr($budget['max']); ?>">
                        </div>
                    </div>
                </div>

                <!-- SÉCURITÉ -->
                <h3 class="mc-section-title"><i class="fa-light fa-lock-keyhole mr-2"></i> Sécurité</h3>
                <div class="mc-group">
                    <label>Mot de passe actuel (requis pour changer de mot de passe)</label>
                    <input type="password" id="prof_current_password" placeholder="Votre mot de passe actuel">
                </div>
                <div class="mc-group">
                    <label>Nouveau mot de passe (Laissez vide pour conserver l'actuel)</label>
                    <input type="password" id="prof_password" minlength="8" placeholder="********">
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="mc-btn-submit" id="btn-submit-profil">Mettre à jour mon profil</button>
                </div>
            </form>
        </div>

        <script>
            class cProfilManager {
                constructor() {
                    this.form    = document.getElementById('form-profil-membre');
                    this.btn     = document.getElementById('btn-submit-profil');
                    this.msgBox  = document.getElementById('profil-message');
                    this.ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";

                    if(this.form) this.initEvents();
                }

                initEvents() {
                    this.form.addEventListener('submit', (e) => this.submitForm(e));
                }

                async submitForm(e) {
                    e.preventDefault();
                    this.btn.innerText = 'Enregistrement...';
                    this.btn.disabled  = true;
                    this.msgBox.className = 'mc-notice';

                    const formData = new FormData();
                    formData.append('action', 'mc_update_profil_membre');
                    formData.append('nonce', document.getElementById('mc_profil_nonce').value);
                    
                    formData.append('prenom', document.getElementById('prof_prenom').value);
                    formData.append('nom', document.getElementById('prof_nom').value);
                    formData.append('budget_min', document.getElementById('prof_budget_min').value);
                    formData.append('budget_max', document.getElementById('prof_budget_max').value);
                    
                    const password = document.getElementById('prof_password').value;
                    const currentPassword = document.getElementById('prof_current_password').value;
                    if (password) {
                        formData.append('password', password);
                        formData.append('current_password', currentPassword);
                    }

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (result.success) {
                            this.msgBox.classList.add('success');
                            this.msgBox.innerText = result.data.message;
                            if (password) {
                                document.getElementById('prof_password').value = '';
                                document.getElementById('prof_current_password').value = '';
                            }
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        } else {
                            this.msgBox.classList.add('error');
                            this.msgBox.innerText = result.data.message;
                        }
                    } catch (error) {
                        this.msgBox.classList.add('error');
                        this.msgBox.innerText = "Erreur de réseau.";
                    } finally {
                        this.btn.innerText = 'Mettre à jour mon profil';
                        this.btn.disabled  = false;
                    }
                }
            }
            document.addEventListener('DOMContentLoaded', () => new cProfilManager());
        </script>

        <?php
        return ob_get_clean();
    }

    public function handleUpdateProfil()
    {
        check_ajax_referer('mc_profil_action', 'nonce');

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        $user_id      = get_current_user_id();
        $prenom       = sanitize_text_field(wp_unslash($_POST['prenom'] ?? ''));
        $nom          = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
        $b_min        = isset($_POST['budget_min']) ? max(0, intval($_POST['budget_min'])) : 0;
        $b_max        = isset($_POST['budget_max']) ? max(1, intval($_POST['budget_max'])) : 150;
        $pass         = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';
        $current_pass = isset($_POST['current_password']) ? (string) wp_unslash($_POST['current_password']) : '';

        if ($b_min >= $b_max) {
            wp_send_json_error(['message' => 'Le budget maximum doit être supérieur au budget minimum.']);
            exit;
        }

        // Vérification du mot de passe actuel avant tout changement de mot de passe
        if (!empty($pass)) {
            if (strlen($pass) < 8) {
                wp_send_json_error(['message' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.']);
                exit;
            }
            $current_user = get_userdata($user_id);
            if (!$current_user || empty($current_pass) || !wp_check_password($current_pass, $current_user->user_pass, $user_id)) {
                wp_send_json_error(['message' => 'Le mot de passe actuel est incorrect.']);
                exit;
            }
        }

        // 1. Mise à jour des informations natives de WordPress
        $user_data = [
            'ID'         => $user_id,
            'first_name' => $prenom,
            'last_name'  => $nom
        ];

        if (!empty($pass)) {
            $user_data['user_pass'] = $pass;
        }

        $update_result = wp_update_user($user_data);
        if (is_wp_error($update_result)) {
            wp_send_json_error(['message' => $update_result->get_error_message()]);
            exit;
        }

        // Ré-émission du cookie d'authentification si le mot de passe a changé (évite la déconnexion)
        if (!empty($pass)) {
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id, true);
        }

        // 2. Mise à jour des métadonnées du Membre (Le Budget)
        $oMembre = new cMembre(['ID' => $user_id]);
        $oMembre->setBudgetPreference($b_min, $b_max);

        wp_send_json_success(['message' => 'Votre profil a été mis à jour avec succès.']);
        exit;
    }
}

new cViewProfilMembre();