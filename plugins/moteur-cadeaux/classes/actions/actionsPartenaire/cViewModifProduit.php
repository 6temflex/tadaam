<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class cViewModifProduit
{
    public function __construct()
    {
        add_shortcode('modifier_produit', [$this, 'renderForm']);
    }

    public function renderForm()
    {
        if (!is_user_logged_in() || !current_user_can('edit_produits')) {
            return '<div class="mc-notice error">Accès réservé aux partenaires.</div>';
        }

        $produit_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $post = get_post($produit_id);

        if (!$post || $post->post_type !== 'produit' || (int) $post->post_author !== get_current_user_id()) {
            return '<div class="mc-notice error">Produit introuvable ou accès refusé.</div>';
        }

        $oProduit = new cProduit(['ID' => $produit_id]);
        
        $tousLesTags = get_terms(['taxonomy' => 'interet', 'hide_empty' => false]);
        if (!is_wp_error($tousLesTags) && is_array($tousLesTags)) {
            usort($tousLesTags, function($a, $b) { return strcasecmp($a->name, $b->name); });
        }
        
        $tagsActuels = wp_get_object_terms($produit_id, 'interet', ['fields' => 'ids']);
        if (!is_array($tagsActuels)) $tagsActuels = [];

        $thumbnail_url = get_the_post_thumbnail_url($produit_id, 'large');

        ob_start();
        ?>
        <!-- Utiliser les mêmes styles CSS que cViewAjoutProduit -->
        <style>
            /* ... (Copier les styles CSS de cViewAjoutProduit.php ici) ... */
            .mc-pro-form-wrapper { width: 100%; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
            .mc-group { margin-bottom: 20px; }
            .mc-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; font-size: 0.9em; }
            .mc-group input[type="text"], .mc-group input[type="number"], .mc-group input[type="url"], .mc-group select, .mc-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
            .mc-group textarea { resize: vertical; min-height: 100px; }
            .mc-tags-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #eee; max-height: 350px; overflow-y: auto; }
            .mc-checkbox-item { display: flex; align-items: center; font-size: 0.9em; color: #555; cursor: pointer; }
            .mc-checkbox-item input { margin-right: 8px; }
            .mc-btn-submit { width: 100%; padding: 15px; background: #007bff; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; transition: background 0.2s; }
            .mc-notice { padding: 15px; border-radius: 6px; margin-bottom: 25px; display: none; text-align: center; font-weight: bold; }
            .mc-notice.error { background: #ffebee; color: #c62828; display: block; border: 1px solid #ffcdd2; }
            .mc-notice.success { background: #e8f5e9; color: #2e7d32; display: block; border: 1px solid #c8e6c9; }
            .mc-img-preview-box { width: 100%; height: 250px; background: #f0f0f0; border-radius: 8px; border: 2px dashed #ccc; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; }
            .mc-img-preview-box img { max-width: 100%; max-height: 100%; object-fit: contain; }
            .mc-img-icon { color: #999; font-size: 3em; }
            .mc-btn-file { display: block; width: 100%; text-align: center; background: #fff; border: 1px solid #007bff; color: #007bff; padding: 10px; border-radius: 6px; cursor: pointer; font-weight: bold; transition: all 0.2s; }
        </style>

        <div class="mc-pro-form-wrapper">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 25px;">
                <h2 style="margin: 0; color: #192F56;">Modifier le produit</h2>
                <a href="/mon-catalogue/" class="button"><i class="fa-light fa-arrow-left"></i> Retour au catalogue</a>
            </div>
            
            <div id="produit-message" class="mc-notice"></div>

            <form id="form-modif-produit" enctype="multipart/form-data">
                <input type="hidden" id="mc_produit_nonce" value="<?php echo wp_create_nonce('mc_produit_action'); ?>">
                <input type="hidden" id="prod_id" value="<?php echo $produit_id; ?>">

                <div class="row">
                    <div class="col-12 col-md-4 mb-4">
                        <div class="mc-group">
                            <label>Nom du produit</label>
                            <input type="text" id="prod_titre" required value="<?php echo esc_attr($oProduit->getTitre()); ?>">
                        </div>
                        <div class="mc-group">
                            <label>Description</label>
                            <textarea id="prod_description"><?php echo esc_textarea($oProduit->getDescription()); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="mc-group">
                                    <label>Prix TTC (€)</label>
                                    <input type="number" id="prod_prix" step="0.01" min="0.50" required value="<?php echo esc_attr($oProduit->getPrix()); ?>">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mc-group">
                                    <label>Vente</label>
                                    <select id="prod_typeVente">
                                        <option value="affiliation" <?php selected($oProduit->getTypeVente(), 'affiliation'); ?>>Affiliation</option>
                                        <option value="direct" <?php selected($oProduit->getTypeVente(), 'direct'); ?>>Directe</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mc-group">
                            <label>Lien boutique (URL)</label>
                            <input type="url" id="prod_url" value="<?php echo esc_url($oProduit->getUrlAffiliation()); ?>">
                        </div>
                    </div>

                    <div class="col-12 col-md-4 mb-4">
                        <div class="row mb-4">
                            <div class="col-6">
                                <label>Âge Min</label>
                                <input type="number" id="prod_ageMin" min="0" value="<?php echo esc_attr($oProduit->getAgeMin()); ?>" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ddd;">
                            </div>
                            <div class="col-6">
                                <label>Âge Max</label>
                                <input type="number" id="prod_ageMax" min="0" value="<?php echo esc_attr($oProduit->getAgeMax()); ?>" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ddd;">
                            </div>
                        </div>
                        <label style="display: block; font-weight: bold; margin-bottom: 10px; font-size: 0.9em;">Centres d'intérêt</label>
                        <div class="mc-tags-grid">
                            <?php if (!empty($tousLesTags)) : foreach ($tousLesTags as $tag) : ?>
                                <label class="mc-checkbox-item">
                                    <input type="checkbox" class="prod_tags" value="<?php echo esc_attr($tag->term_id); ?>" <?php checked(in_array($tag->term_id, $tagsActuels)); ?>>
                                    <?php echo esc_html($tag->name); ?>
                                </label>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 mb-4">
                        <div class="mc-img-preview-box" id="preview-container">
                            <i class="fa-light fa-camera mc-img-icon" id="preview-icon" style="display: <?php echo $thumbnail_url ? 'none' : 'block'; ?>;"></i>
                            <img id="preview-image" src="<?php echo esc_url($thumbnail_url); ?>" style="display: <?php echo $thumbnail_url ? 'block' : 'none'; ?>;">
                        </div>
                        <div class="mc-group">
                            <label for="prod_image" class="mc-btn-file"><i class="fa-light fa-upload mr-2"></i> Changer la photo</label>
                            <input type="file" id="prod_image" accept="image/jpeg, image/png, image/webp" style="display: none;">
                        </div>
                    </div>
                </div>

                <div style="margin-top: 20px; text-align: center;">
                    <button type="submit" class="mc-btn-submit" id="btn-submit-produit" style="max-width: 400px; margin: 0 auto;">Mettre à jour le produit</button>
                </div>
            </form>
        </div>

        <script>
            class cEditProduitManager {
                constructor() {
                    this.form       = document.getElementById('form-modif-produit');
                    this.btn        = document.getElementById('btn-submit-produit');
                    this.msgBox     = document.getElementById('produit-message');
                    this.ajaxUrl    = "<?php echo admin_url('admin-ajax.php'); ?>";
                    
                    this.imgInput   = document.getElementById('prod_image');
                    this.imgPreview = document.getElementById('preview-image');
                    this.imgIcon    = document.getElementById('preview-icon');

                    if(this.form) this.initEvents();
                }

                initEvents() {
                    this.form.addEventListener('submit', (e) => this.submitForm(e));
                    if (this.imgInput) this.imgInput.addEventListener('change', (e) => this.handleImagePreview(e));
                }

                handleImagePreview(event) {
                    const file = event.target.files[0];
                    if (file) {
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

                    this.btn.innerText = 'Enregistrement...';
                    this.btn.disabled  = true;
                    this.msgBox.className = 'mc-notice';

                    const selectedTags = [];
                    document.querySelectorAll('.prod_tags:checked').forEach(checkbox => selectedTags.push(checkbox.value));

                    const formData = new FormData();
                    formData.append('action', 'mc_edit_produit');
                    formData.append('nonce', document.getElementById('mc_produit_nonce').value);
                    formData.append('produit_id', document.getElementById('prod_id').value);
                    formData.append('titre', document.getElementById('prod_titre').value);
                    formData.append('description', document.getElementById('prod_description').value);
                    formData.append('prix', document.getElementById('prod_prix').value);
                    formData.append('typeVente', document.getElementById('prod_typeVente').value);
                    formData.append('urlAffiliation', document.getElementById('prod_url').value);
                    formData.append('ageMin', document.getElementById('prod_ageMin').value);
                    formData.append('ageMax', document.getElementById('prod_ageMax').value);
                    formData.append('tags_interet', JSON.stringify(selectedTags));

                    const file = this.imgInput.files[0];
                    if (file) formData.append('image_produit', file);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (result.success) {
                            this.msgBox.classList.add('success');
                            this.msgBox.innerText = result.data.message;
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                            this.btn.innerText = 'Mettre à jour le produit';
                            this.btn.disabled  = false;
                        } else {
                            this.msgBox.classList.add('error');
                            this.msgBox.innerText = result.data.message;
                            this.btn.innerText = 'Mettre à jour le produit';
                            this.btn.disabled  = false;
                        }
                    } catch (error) {
                        this.msgBox.classList.add('error');
                        this.msgBox.innerText = "Erreur réseau.";
                        this.btn.innerText = 'Mettre à jour le produit';
                        this.btn.disabled  = false;
                    }
                }
            }
            document.addEventListener('DOMContentLoaded', () => new cEditProduitManager());
        </script>
        <?php
        return ob_get_clean();
    }
}
new cViewModifProduit();