<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : INSCRIPTION PARTENAIRE PRO (B2B)
// =
// ==========================================================

class cViewInscriptionPartenaire
{
    public function __construct()
    {
        add_shortcode('inscription_partenaire', [$this, 'renderForm']);

        // Hook AJAX nopriv car l'utilisateur n'est pas encore connecté
        add_action('wp_ajax_nopriv_mc_inscription_partenaire', [$this, 'handleAjaxRequest']);
    }

    // =========================================================================
    // LA VUE (HTML / CSS / JS)
    // =========================================================================
    public function renderForm()
    {
        if (is_user_logged_in()) {
            return '<div class="mc-notice success">Vous êtes déjà connecté.</div>';
        }

        ob_start();
        ?>

        <style>
            .mc-register-pro-container { max-width: 600px; margin: 0 auto; font-family: sans-serif; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
            .mc-register-pro-container h2 { text-align: center; margin-bottom: 5px; color: #192F56; }
            .mc-register-pro-container p.subtitle { text-align: center; color: #666; margin-bottom: 30px; font-size: 0.9em; }
            .mc-group { margin-bottom: 20px; }
            .mc-group label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 0.9em; color: #333; }
            .mc-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; transition: border-color 0.2s; }
            .mc-group input:focus { border-color: #007bff; outline: none; }
            .mc-row { display: flex; gap: 15px; }
            .mc-row .mc-group { flex: 1; }
            .mc-btn-submit { width: 100%; padding: 14px; background: #292F36; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 1.1em; transition: background 0.2s; }
            .mc-btn-submit:hover { background: #4ECDC4; }
            .mc-notice { padding: 15px; border-radius: 6px; margin-bottom: 25px; display: none; text-align: center; font-weight: bold; }
            .mc-notice.error { background: #ffebee; color: #c62828; display: block; border: 1px solid #ffcdd2; }
            .mc-notice.success { background: #e8f5e9; color: #2e7d32; display: block; border: 1px solid #c8e6c9; }
            .mc-section-title { font-size: 1em; color: #4ECDC4; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 15px; margin-top: 30px; text-transform: uppercase; letter-spacing: 1px; }
        </style>

        <div class="mc-register-pro-container">
            <h2>Devenir Partenaire Tadaam</h2>
            <p class="subtitle">Proposez vos produits et expériences à nos membres.</p>
            
            <div id="reg-pro-message" class="mc-notice"></div>

            <form id="form-inscription-partenaire">
                <input type="hidden" id="reg_pro_nonce" value="<?php echo wp_create_nonce('mc_register_pro_nonce'); ?>">

                <h3 class="mc-section-title">Le Responsable</h3>
                <div class="mc-row">
                    <div class="mc-group">
                        <label>Prénom</label>
                        <input type="text" id="reg_pro_prenom" required>
                    </div>
                    <div class="mc-group">
                        <label>Nom</label>
                        <input type="text" id="reg_pro_nom" required>
                    </div>
                </div>

                <div class="mc-group">
                    <label>Email de connexion</label>
                    <input type="email" id="reg_pro_email" required>
                </div>

                <div class="mc-group">
                    <label>Mot de passe</label>
                    <input type="password" id="reg_pro_password" required minlength="8">
                </div>

                <h3 class="mc-section-title">La Boutique</h3>
                <div class="mc-group">
                    <label>Nom de votre société / Marque</label>
                    <input type="text" id="reg_pro_company" required placeholder="Ex: Les Jouets en Bois SAS">
                </div>

                <div class="mc-group">
                    <label>URL de votre site internet</label>
                    <input type="url" id="reg_pro_url" required placeholder="https://www.votre-site.com">
                </div>

                <button type="submit" class="mc-btn-submit" id="btn-register-pro">Créer mon compte Partenaire</button>
            </form>
        </div>

        <script>
            class cRegisterProApp {
                constructor() {
                    this.form    = document.getElementById('form-inscription-partenaire');
                    this.btn     = document.getElementById('btn-register-pro');
                    this.msgBox  = document.getElementById('reg-pro-message');
                    this.ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";

                    if(this.form) {
                        this.initEvents();
                    }
                }

                initEvents() {
                    this.form.addEventListener('submit', (e) => this.submitForm(e));
                }

                async submitForm(e) {
                    e.preventDefault();

                    this.btn.innerText = 'Création en cours...';
                    this.btn.disabled  = true;
                    this.msgBox.className = 'mc-notice';

                    const formData = new FormData();
                    formData.append('action', 'mc_inscription_partenaire');
                    formData.append('nonce', document.getElementById('reg_pro_nonce').value);
                    
                    formData.append('prenom', document.getElementById('reg_pro_prenom').value);
                    formData.append('nom', document.getElementById('reg_pro_nom').value);
                    formData.append('email', document.getElementById('reg_pro_email').value);
                    formData.append('password', document.getElementById('reg_pro_password').value);
                    formData.append('company', document.getElementById('reg_pro_company').value);
                    formData.append('url', document.getElementById('reg_pro_url').value);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (result.success) {
                            this.msgBox.classList.add('success');
                            this.msgBox.innerText = result.data.message;
                            this.form.reset();
                            
                            // Redirection vers le dashboard B2B
                            setTimeout(() => {
                                window.location.href = '/espace-personnel-tableau-de-bord/';
                            }, 2000);
                        } else {
                            this.msgBox.classList.add('error');
                            this.msgBox.innerText = result.data.message || "Une erreur est survenue.";
                            this.btn.innerText = 'Créer mon compte Partenaire';
                            this.btn.disabled  = false;
                        }
                    } catch (error) {
                        this.msgBox.classList.add('error');
                        this.msgBox.innerText = "Erreur de réseau. Veuillez réessayer.";
                        this.btn.innerText = 'Créer mon compte Partenaire';
                        this.btn.disabled  = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cRegisterProApp();
            });
        </script>

        <?php
        return ob_get_clean();
    }

    // =========================================================================
    // LE CONTRÔLEUR AJAX (Traitement de l'inscription)
    // =========================================================================
    public function handleAjaxRequest()
    {
        // 1. Sécurité
        if (!isset($_POST['nonce']) || !wp_verify_nonce(wp_unslash($_POST['nonce']), 'mc_register_pro_nonce')) {
            wp_send_json_error(['message' => 'Requête non autorisée.']);
            exit;
        }

        // 2. Nettoyage des données reçues
        $email    = sanitize_email(wp_unslash($_POST['email'] ?? ''));
        $password = (string) wp_unslash($_POST['password'] ?? '');
        $prenom   = sanitize_text_field(wp_unslash($_POST['prenom'] ?? ''));
        $nom      = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
        $company  = sanitize_text_field(wp_unslash($_POST['company'] ?? ''));
        $url      = esc_url_raw(wp_unslash($_POST['url'] ?? ''));

        // 3. Validations strictes
        if (empty($email) || !is_email($email)) {
            wp_send_json_error(['message' => 'L\'adresse email fournie est invalide.']);
            exit;
        }
        if (email_exists($email) || username_exists($email)) {
            wp_send_json_error(['message' => 'Cette adresse email est déjà utilisée.']);
            exit;
        }
        if (strlen($password) < 8) {
            wp_send_json_error(['message' => 'Le mot de passe doit contenir au moins 8 caractères.']);
            exit;
        }
        if (empty($company)) {
            wp_send_json_error(['message' => 'Le nom de votre société / marque est obligatoire.']);
            exit;
        }

        // 4. Création de l'utilisateur natif WordPress
        $user_id = wp_insert_user([
            'user_login' => $email, // On utilise l'email comme identifiant
            'user_email' => $email,
            'user_pass'  => $password,
            'first_name' => $prenom,
            'last_name'  => $nom,
            'role'       => 'partenaire_pro' // Affectation immédiate du rôle B2B
        ]);

        if (is_wp_error($user_id)) {
            wp_send_json_error(['message' => $user_id->get_error_message()]);
            exit;
        }

        // 5. Hydratation des données spécifiques via notre classe cPartenairePro
        $oPartenaire = new cPartenairePro(['ID' => $user_id]);
        $oPartenaire->setCompanyName($company);
        $oPartenaire->setShopUrl($url);
        // Le statut par défaut "gratuit" est géré par la classe cPartenairePro à l'initialisation

        // 6. Auto-connexion du nouveau partenaire
        wp_clear_auth_cookie();
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id, true);

        wp_send_json_success(['message' => 'Compte créé avec succès. Redirection vers votre tableau de bord...']);
        exit;
    }
}

new cViewInscriptionPartenaire();