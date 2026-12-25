<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : AJOUT PROCHE
// =    (Gère le Shortcode Front-End ET le traitement AJAX)
// =
// ==========================================================

class cViewAjoutProche
{
    public function __construct()
    {
        // 1. Déclaration du shortcode d'affichage
        add_shortcode('wizard_ajout_proche', [$this, 'renderForm']);

        // 2. Déclaration de l'écouteur AJAX (membres connectés uniquement)
        add_action('wp_ajax_mc_ajout_proche', [$this, 'handleAjaxRequest']);
    }

    // =========================================================================
    // PARTIE 1 : L'AFFICHAGE (La Vue)
    // =========================================================================
    public function renderForm()
    {
        if (!is_user_logged_in()) {
            return '<div class="mc-notice error">Veuillez vous connecter pour ajouter un proche.</div>';
        }

        // Récupération dynamique des Univers (Niveau 1 de la taxonomie)
        $univers_terms = get_terms([
            'taxonomy'   => 'interet',
            'parent'     => 0,
            'hide_empty' => false, 
        ]);

        ob_start();
        ?>

        <!-- STYLES DU WIZARD -->
        <style>
            .mc-wizard-container { max-width: 600px; margin: 0 auto; font-family: sans-serif; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
            .mc-step { display: none; animation: fadeIn 0.4s ease; }
            .mc-step.active { display: block; }
            .mc-progress { display: flex; justify-content: space-between; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
            .mc-progress-step { color: #ccc; font-weight: bold; }
            .mc-progress-step.active { color: #007bff; }
            .mc-group { margin-bottom: 15px; }
            .mc-group label { display: block; margin-bottom: 5px; font-weight: bold; }
            .mc-group input, .mc-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
            .mc-tiles { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
            .mc-tile { border: 2px solid #eee; border-radius: 8px; padding: 15px; text-align: center; cursor: pointer; transition: all 0.2s; }
            .mc-tile.selected { border-color: #007bff; background-color: #f0f7ff; }
            .mc-nav { display: flex; justify-content: space-between; margin-top: 30px; }
            .mc-btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
            .mc-btn-prev { background: #eee; color: #333; }
            .mc-btn-next { background: #007bff; color: #fff; }
            .mc-notice { padding: 10px; border-radius: 6px; margin-bottom: 15px; display: none; }
            .mc-notice.error { background: #ffebee; color: #c62828; display: block; }
            .mc-notice.success { background: #e8f5e9; color: #2e7d32; display: block; }
            @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        </style>

        <div class="mc-wizard-container" id="mc-wizard">
            
            <div id="mc-form-message" class="mc-notice"></div>

            <div class="mc-progress">
                <div class="mc-progress-step active" data-step="1">1. Identité</div>
                <div class="mc-progress-step" data-step="2">2. Passions</div>
                <div class="mc-progress-step" data-step="3">3. Détails</div>
            </div>

            <form id="form-ajout-proche">
                
                <input type="hidden" id="mc_nonce" value="<?php echo wp_create_nonce('mc_ajax_nonce'); ?>">

                <!-- ÉTAPE 1 : IDENTITÉ -->
                <div class="mc-step active" data-step="1">
                    <h3>Pour qui cherchez-vous un cadeau ?</h3>
                    <div class="mc-group">
                        <label>Prénom</label>
                        <input type="text" id="w_prenom" required placeholder="Ex: Thomas">
                    </div>
                    <div class="mc-group">
                        <label>Nom</label>
                        <input type="text" id="w_nom" required placeholder="Ex: Dupont">
                    </div>
                    <div class="mc-group">
                        <label>Lien de parenté</label>
                        <select id="w_lien">
                            <option value="conjoint">Conjoint(e)</option>
                            <option value="famille">Famille (Enfant, Parent...)</option>
                            <option value="ami">Ami(e)</option>
                            <option value="collegue">Collègue</option>
                        </select>
                    </div>
                    <div class="mc-group">
                        <label>Date de l'événement (Anniversaire)</label>
                        <input type="date" id="w_date" required>
                    </div>
                </div>

                <!-- ÉTAPE 2 : INTÉRÊTS -->
                <div class="mc-step" data-step="2">
                    <h3>Quels sont ses grands centres d'intérêt ?</h3>
                    <p style="font-size:0.9em; color:#666;">Sélectionnez-en au moins un.</p>
                    <div class="mc-tiles">
                        <?php 
                        if (!is_wp_error($univers_terms) && !empty($univers_terms)) {
                            foreach ($univers_terms as $term) {
                                echo '<div class="mc-tile" data-val="' . esc_attr($term->term_id) . '">' . esc_html($term->name) . '</div>';
                            }
                        } else {
                            echo '<p>Aucun centre d\'intérêt configuré.</p>';
                        }
                        ?>
                    </div>
                </div>

                <!-- ÉTAPE 3 : ANTI-TAGS -->
                <div class="mc-step" data-step="3">
                    <h3>Ce qu'il faut éviter absolument</h3>
                    <div class="mc-group">
                        <label>Anti-Tags (Séparés par des virgules)</label>
                        <input type="text" id="w_antitags" placeholder="Ex: Alcool, Vêtements, Bibelots...">
                    </div>
                    <p><em>Nous utiliserons ces filtres pour garantir une idée 100% pertinente.</em></p>
                </div>

                <!-- NAVIGATION -->
                <div class="mc-nav">
                    <button type="button" class="mc-btn mc-btn-prev" id="btn-prev" style="visibility: hidden;">Retour</button>
                    <button type="button" class="mc-btn mc-btn-next" id="btn-next">Suivant</button>
                </div>

            </form>
        </div>

        <script>
            class cWizardApp {
                constructor() {
                    this.currentStep = 1;
                    this.totalSteps  = 3;
                    this.btnNext     = document.getElementById('btn-next');
                    this.btnPrev     = document.getElementById('btn-prev');
                    this.steps       = document.querySelectorAll('.mc-step');
                    this.progress    = document.querySelectorAll('.mc-progress-step');
                    this.tiles       = document.querySelectorAll('.mc-tile');
                    this.msgBox      = document.getElementById('mc-form-message');
                    
                    this.selectedTags = [];

                    this.ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";

                    this.initEvents();
                }

                initEvents() {
                    this.btnNext.addEventListener('click', () => this.goNext());
                    this.btnPrev.addEventListener('click', () => this.goPrev());

                    this.tiles.forEach(tile => {
                        tile.addEventListener('click', (e) => this.toggleTile(e.target));
                    });
                }

                goNext() {
                    // Validation de l'étape 1 avant d'avancer
                    if (this.currentStep === 1) {
                        const prenom = document.getElementById('w_prenom').value.trim();
                        const nom = document.getElementById('w_nom').value.trim();
                        if (!prenom || !nom) {
                            this.msgBox.className = 'mc-notice error';
                            this.msgBox.innerText = "Le prénom et le nom sont obligatoires.";
                            return;
                        }
                        this.msgBox.className = 'mc-notice';
                    }

                    if (this.currentStep < this.totalSteps) {
                        this.currentStep++;
                        this.updateUI();
                    } else {
                        this.submitForm();
                    }
                }

                goPrev() {
                    if (this.currentStep > 1) {
                        this.currentStep--;
                        this.updateUI();
                    }
                }

                toggleTile(element) {
                    const val = element.getAttribute('data-val');

                    if (this.selectedTags.includes(val)) {
                        this.selectedTags = this.selectedTags.filter(t => t !== val);
                        element.classList.remove('selected');
                    } else {
                        if (this.selectedTags.length >= 10) {
                            this.msgBox.className = 'mc-notice error';
                            this.msgBox.innerText = "Maximum 10 centres d'intérêt par proche.";
                            return;
                        }
                        this.selectedTags.push(val);
                        element.classList.add('selected');
                    }
                }

                updateUI() {
                    this.steps.forEach(step => {
                        if (parseInt(step.getAttribute('data-step')) === this.currentStep) {
                            step.classList.add('active');
                        } else {
                            step.classList.remove('active');
                        }
                    });

                    this.progress.forEach(prog => {
                        if (parseInt(prog.getAttribute('data-step')) <= this.currentStep) {
                            prog.classList.add('active');
                        } else {
                            prog.classList.remove('active');
                        }
                    });

                    this.btnPrev.style.visibility = (this.currentStep === 1) ? 'hidden' : 'visible';
                    this.btnNext.innerText = (this.currentStep === this.totalSteps) ? 'Terminer et Sauvegarder' : 'Suivant';
                }

                async submitForm() {
                    this.btnNext.innerText = 'Enregistrement...';
                    this.btnNext.disabled = true;
                    this.msgBox.className = 'mc-notice';

                    const formData = new FormData();
                    formData.append('action', 'mc_ajout_proche');
                    formData.append('nonce', document.getElementById('mc_nonce').value);
                    formData.append('prenom', document.getElementById('w_prenom').value);
                    formData.append('nom', document.getElementById('w_nom').value);
                    formData.append('lien', document.getElementById('w_lien').value);
                    formData.append('date', document.getElementById('w_date').value);
                    formData.append('tags', JSON.stringify(this.selectedTags));
                    formData.append('antitags', document.getElementById('w_antitags').value);

                    try {
                        const response = await fetch(this.ajaxUrl, {
                            method: 'POST',
                            body: formData
                        });
                        
                        const result = await response.json();

                        if (result.success) {
                            this.msgBox.classList.add('success');
                            this.msgBox.innerText = "Profil enregistré avec succès ! Redirection...";
                            if (result.data && result.data.proche_id) {
                                setTimeout(() => {
                                    window.location.href = '/fiche-proche/?id=' + encodeURIComponent(result.data.proche_id);
                                }, 800);
                            } else {
                                document.getElementById('form-ajout-proche').reset();
                                this.selectedTags = [];
                                this.tiles.forEach(t => t.classList.remove('selected'));
                            }
                        } else {
                            this.msgBox.classList.add('error');
                            this.msgBox.innerText = result.data.message || "Une erreur est survenue.";
                        }
                    } catch (error) {
                        this.msgBox.classList.add('error');
                        this.msgBox.innerText = "Erreur de connexion au serveur.";
                    } finally {
                        this.btnNext.innerText = 'Terminer et Sauvegarder';
                        this.btnNext.disabled = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cWizardApp();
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
        // 1. Vérification de l'authentification et du nonce
        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => 'Veuillez vous connecter pour ajouter un proche.']);
            exit;
        }
        check_ajax_referer('mc_ajax_nonce', 'nonce');

        // 2. Nettoyage et récupération des données
        $prenom   = sanitize_text_field(wp_unslash($_POST['prenom'] ?? ''));
        $nom      = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
        $lien     = sanitize_text_field(wp_unslash($_POST['lien'] ?? ''));
        $dateEvt  = sanitize_text_field(wp_unslash($_POST['date'] ?? ''));

        $antitags_str = sanitize_text_field(wp_unslash($_POST['antitags'] ?? ''));
        $antitags_arr = array_values(array_filter(array_map('trim', explode(',', $antitags_str))));

        $tags_json = wp_unslash($_POST['tags'] ?? '[]');
        $tags_arr  = json_decode($tags_json, true);

        if (!is_array($tags_arr)) {
            $tags_arr = [];
        }
        // Cast en int et limite serveur à 10 tags maximum
        $tags_arr = array_slice(array_values(array_unique(array_filter(array_map('intval', $tags_arr)))), 0, 10);

        if (empty($prenom) || empty($nom)) {
            wp_send_json_error(['message' => 'Le nom et le prénom sont obligatoires.']);
            exit;
        }

        // Conversion sécurisée de la date de naissance (0 si vide ou invalide)
        $ts = !empty($dateEvt) ? strtotime($dateEvt) : 0;
        $ts = ($ts !== false) ? (int) $ts : 0;

        // 3. Préparation des arguments pour cProche
        $args = [
            'prenom'           => $prenom,
            'nom'              => $nom,
            'lienParente'      => $lien,
            'dateAnniversaire' => $ts,
            'antiTags'         => $antitags_arr,
            'tags_interet'     => $tags_arr
        ];

        // 4. Appel à notre méthode métier (avec ID utilisateur courant explicite)
        $result = cProche::create($args, get_current_user_id());

        // 5. Réponse
        if ($result > 0) {
            wp_send_json_success([
                'message'   => 'Proche créé avec succès.',
                'proche_id' => $result
            ]);
        } else {
            wp_send_json_error(['message' => 'Erreur lors de la création en base de données.']);
        }
        exit;
    }


    


}

// Initialisation de la classe
new cViewAjoutProche();