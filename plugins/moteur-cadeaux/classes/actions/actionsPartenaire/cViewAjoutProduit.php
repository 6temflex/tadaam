<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : FORMULAIRE D'AJOUT D'UN PRODUIT (B2B)
// =    (3 Colonnes avec upload d'image et prévisualisation)
// =
// ==========================================================

class cViewAjoutProduit
{
    public function __construct()
    {
        add_shortcode('ajouter_produit', [$this, 'renderForm']);
    }

    public function renderForm()
    {
        if (!is_user_logged_in() || !current_user_can('edit_produits')) {
            return '<div class="mc-notice error">Accès réservé aux partenaires professionnels.</div>';
        }

        $tousLesTags = get_terms([
            'taxonomy'   => 'interet',
            'hide_empty' => false,
        ]);
        if (!is_wp_error($tousLesTags) && is_array($tousLesTags)) {
            usort($tousLesTags, function($a, $b) { return strcasecmp($a->name, $b->name); });
        }

        ob_start();
        ?>

        <style>
            .mc-pro-form-wrapper { width: 100%; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
            .mc-pro-form-wrapper h2 { margin-top: 0; color: #192F56; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 25px; }
            .mc-group { margin-bottom: 20px; }
            .mc-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; font-size: 0.9em; }
            .mc-group input[type="text"], .mc-group input[type="number"], .mc-group input[type="url"], .mc-group select, .mc-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
            .mc-group textarea { resize: vertical; min-height: 100px; }
            
            .mc-tags-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #eee; max-height: 350px; overflow-y: auto; }
            .mc-checkbox-item { display: flex; align-items: center; font-size: 0.9em; color: #555; cursor: pointer; }
            .mc-checkbox-item input { margin-right: 8px; }
            
            .mc-btn-submit { width: 100%; padding: 15px; background: #007bff; color: #fff; border: none; border-radius: 6px; font-weight: bold; font-size: 1.1em; cursor: pointer; transition: background 0.2s; }
            .mc-btn-submit:hover { background: #0056b3; }
            
            .mc-notice { padding: 15px; border-radius: 6px; margin-bottom: 25px; display: none; text-align: center; font-weight: bold; }
            .mc-notice.error { background: #ffebee; color: #c62828; display: block; border: 1px solid #ffcdd2; }
            .mc-notice.success { background: #e8f5e9; color: #2e7d32; display: block; border: 1px solid #c8e6c9; }

            /* Styles spécifiques à l'image */
            .mc-img-preview-box { width: 100%; height: 250px; background: #f0f0f0; border-radius: 8px; border: 2px dashed #ccc; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; }
            .mc-img-preview-box img { max-width: 100%; max-height: 100%; object-fit: contain; display: none; }
            .mc-img-icon { color: #999; font-size: 3em; }
            .mc-btn-file { display: block; width: 100%; text-align: center; background: #fff; border: 1px solid #007bff; color: #007bff; padding: 10px; border-radius: 6px; cursor: pointer; font-weight: bold; transition: all 0.2s; }
            .mc-btn-file:hover { background: #007bff; color: #fff; }
        </style>

        <div class="mc-pro-form-wrapper">
            <h2>Proposer une nouvelle idée cadeau</h2>
            
            <div id="produit-message" class="mc-notice"></div>

            <!-- Ajout de l'attribut enctype pour permettre l'envoi de fichiers -->
            <form id="form-ajout-produit" enctype="multipart/form-data">
                <input type="hidden" id="mc_produit_nonce" value="<?php echo wp_create_nonce('mc_produit_action'); ?>">

                <!-- GRILLE 3 COLONNES -->
                <div class="row">
                    
                    <!-- COLONNE 1 : INFOS PRODUIT -->
                    <div class="col-12 col-md-4 mb-4">
                        <h4 style="margin-top:0; color: #192F56; border-bottom: 1px solid #eee; padding-bottom: 10px;"><i class="fa-light fa-info-circle mr-2"></i> Informations</h4>
                        
                        <div class="mc-group">
                            <label>Nom du produit / Expérience *</label>
                            <input type="text" id="prod_titre" required placeholder="Ex: Coffret Dégustation">
                        </div>

                        <div class="mc-group">
                            <label>Description accrocheuse</label>
                            <textarea id="prod_description" placeholder="Décrivez le cadeau..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="mc-group">
                                    <label>Prix TTC (€) *</label>
                                    <input type="number" id="prod_prix" step="0.01" min="0.50" required placeholder="49.90">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mc-group">
                                    <label>Vente</label>
                                    <select id="prod_typeVente">
                                        <option value="affiliation">Affiliation</option>
                                        <option value="direct">Directe</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mc-group">
                            <label>Lien boutique (URL)</label>
                            <input type="url" id="prod_url" placeholder="https://www.votre-boutique.com/produit">
                        </div>
                    </div>

                    <!-- COLONNE 2 : CIBLAGE ALGORITHMIQUE -->
                    <div class="col-12 col-md-4 mb-4">
                        <h4 style="margin-top:0; color: #192F56; border-bottom: 1px solid #eee; padding-bottom: 10px;"><i class="fa-light fa-bullseye-pointer mr-2"></i> Algorithme</h4>
                            
                        <label style="display: block; font-weight: bold; margin-bottom: 10px; font-size: 0.9em; color: #333;">Tranche d'âge recommandée</label>
                        <div class="row mb-4">
                            <div class="col-6">
                                <input type="number" id="prod_ageMin" placeholder="Âge Min" min="0" value="0" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ddd;">
                            </div>
                            <div class="col-6">
                                <input type="number" id="prod_ageMax" placeholder="Âge Max" min="0" value="99" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ddd;">
                            </div>
                        </div>

                        <label style="display: block; font-weight: bold; margin-bottom: 10px; font-size: 0.9em; color: #333;">Centres d'intérêt</label>
                        <div class="mc-tags-grid">
                            <?php if (!empty($tousLesTags)) : foreach ($tousLesTags as $tag) : ?>
                                <label class="mc-checkbox-item">
                                    <input type="checkbox" class="prod_tags" value="<?php echo esc_attr($tag->term_id); ?>">
                                    <?php echo esc_html($tag->name); ?>
                                </label>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>

                    <!-- COLONNE 3 : VISUEL -->
                    <div class="col-12 col-md-4 mb-4">
                        <h4 style="margin-top:0; color: #192F56; border-bottom: 1px solid #eee; padding-bottom: 10px;"><i class="fa-light fa-image mr-2"></i> Visuel</h4>
                        
                        <!-- Zone de prévisualisation de l'image -->
                        <div class="mc-img-preview-box" id="preview-container">
                            <i class="fa-light fa-camera mc-img-icon" id="preview-icon"></i>
                            <img id="preview-image" src="" alt="Aperçu">
                        </div>

                        <div class="mc-group">
                            <!-- Label stylisé remplaçant visuellement l'input file -->
                            <label for="prod_image" class="mc-btn-file"><i class="fa-light fa-upload mr-2"></i> Sélectionner une photo</label>
                            <input type="file" id="prod_image" accept="image/jpeg, image/png, image/webp" style="display: none;">
                        </div>
                        <p style="text-align: center; font-size: 0.8em; color: #888;">Format recommandé : JPG, PNG ou WEBP. Poids max : 2 Mo.</p>
                    </div>

                </div>

                <div style="margin-top: 20px; text-align: center;">
                    <button type="submit" class="mc-btn-submit" id="btn-submit-produit" style="max-width: 400px; margin: 0 auto;">Soumettre ce cadeau</button>
                    <p style="font-size: 0.8em; color: #888; margin-top: 10px;">Le produit sera enregistré en statut brouillon avant validation par notre équipe.</p>
                </div>
            </form>
        </div>

        <script>
            class cProduitManager {
                constructor() {
                    // Éléments du formulaire
                    this.form       = document.getElementById('form-ajout-produit');
                    this.btn        = document.getElementById('btn-submit-produit');
                    this.msgBox     = document.getElementById('produit-message');
                    this.ajaxUrl    = "<?php echo admin_url('admin-ajax.php'); ?>";
                    
                    // Éléments de l'image
                    this.imgInput   = document.getElementById('prod_image');
                    this.imgPreview = document.getElementById('preview-image');
                    this.imgIcon    = document.getElementById('preview-icon');

                    if(this.form) {
                        this.initEvents();
                    }
                }

                initEvents() {
                    // Écouteur pour la soumission
                    this.form.addEventListener('submit', (e) => this.submitForm(e));
                    
                    // Écouteur pour la prévisualisation de l'image (FileReader)
                    if (this.imgInput) {
                        this.imgInput.addEventListener('change', (e) => this.handleImagePreview(e));
                    }
                }

                handleImagePreview(event) {
                    const file = event.target.files[0];
                    if (file) {
                        // Utilisation de FileReader pour générer l'aperçu côté navigateur
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.imgPreview.src = e.target.result;
                            this.imgPreview.style.display = 'block';
                            this.imgIcon.style.display = 'none';
                        };
                        reader.readAsDataURL(file);
                    }
                }

                async submitForm(e) {
                    e.preventDefault();

                    this.btn.innerText = 'Enregistrement et Upload...';
                    this.btn.disabled  = true;
                    this.msgBox.className = 'mc-notice';

                    const selectedTags = [];
                    document.querySelectorAll('.prod_tags:checked').forEach(checkbox => {
                        selectedTags.push(checkbox.value);
                    });

                    // FormData gère nativement les fichiers et les champs textes
                    const formData = new FormData();
                    formData.append('action', 'mc_add_produit');
                    formData.append('nonce', document.getElementById('mc_produit_nonce').value);
                    
                    formData.append('titre', document.getElementById('prod_titre').value);
                    formData.append('description', document.getElementById('prod_description').value);
                    formData.append('prix', document.getElementById('prod_prix').value);
                    formData.append('typeVente', document.getElementById('prod_typeVente').value);
                    formData.append('urlAffiliation', document.getElementById('prod_url').value);
                    formData.append('ageMin', document.getElementById('prod_ageMin').value);
                    formData.append('ageMax', document.getElementById('prod_ageMax').value);
                    formData.append('tags_interet', JSON.stringify(selectedTags));

                    // Ajout du fichier image s'il a été sélectionné
                    const file = this.imgInput.files[0];
                    if (file) {
                        formData.append('image_produit', file);
                    }

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (result.success) {
                            this.msgBox.classList.add('success');
                            this.msgBox.innerText = result.data.message;
                            this.form.reset();
                            
                            // Réinitialisation de l'aperçu image
                            this.imgPreview.src = '';
                            this.imgPreview.style.display = 'none';
                            this.imgIcon.style.display = 'block';
                            
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                            
                            setTimeout(() => {
                                window.location.href = '/mon-catalogue/';
                            }, 2500);
                        } else {
                            this.msgBox.classList.add('error');
                            this.msgBox.innerText = result.data.message || "Une erreur est survenue.";
                            this.btn.innerText = 'Soumettre ce cadeau';
                            this.btn.disabled  = false;
                        }
                    } catch (error) {
                        this.msgBox.classList.add('error');
                        this.msgBox.innerText = "Erreur réseau. Si votre image est trop lourde, essayez de la réduire.";
                        this.btn.innerText = 'Soumettre ce cadeau';
                        this.btn.disabled  = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cProduitManager();
            });
        </script>

        <?php
        return ob_get_clean();
    }
}

new cViewAjoutProduit();