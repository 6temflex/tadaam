<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : FICHE DÉTAIL D'UN CADEAU (Vue Membre)
// =
// ==========================================================

class cViewFicheCadeau
{
    public function __construct()
    {
        add_shortcode('fiche_cadeau', [$this, 'renderPage']);
        add_action('wp_ajax_mc_sauvegarder_idee', [$this, 'handleSauvegarderIdee']);
    }

    public function renderPage()
    {
        if (!is_user_logged_in()) {
            return '<div class="mc-notice error">Veuillez vous connecter.</div>';
        }

        // 1. Récupération du contexte via l'URL
        $produit_id = isset($_GET['produit_id']) ? intval($_GET['produit_id']) : 0;
        $proche_id  = isset($_GET['proche_id']) ? intval($_GET['proche_id']) : 0;

        $post_produit = get_post($produit_id);
        $post_proche  = get_post($proche_id);

        if (!$post_produit || $post_produit->post_type !== 'produit' || $post_produit->post_status !== 'publish') {
            return '<div class="mc-notice error">Ce produit n\'est plus disponible.</div>';
        }
        
        // Vérification de sécurité pour le proche
        if (!$post_proche || $post_proche->post_type !== 'proche' || (int) $post_proche->post_author !== get_current_user_id()) {
            return '<div class="mc-notice error">Accès au profil refusé.</div>';
        }

        $oProduit = new cProduit(['ID' => $produit_id]);
        $oProche  = new cProche(['ID' => $proche_id]);

        // Vérifier si le produit est déjà dans la shortlist du proche
        $shortlist = $oProche->getIdeesSauvegardees();
        $is_saved  = in_array($produit_id, $shortlist, true);

        $thumbnail_url = get_the_post_thumbnail_url($produit_id, 'large');

        ob_start();
        ?>

        <style>
            .mc-pdp-container { max-width: 1000px; margin: 0 auto; font-family: sans-serif; }
            .mc-pdp-back { margin-bottom: 25px; display: inline-block; color: #666; text-decoration: none; font-weight: bold; transition: color 0.2s; }
            .mc-pdp-back:hover { color: #007bff; }
            
            .mc-pdp-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); display: flex; flex-wrap: wrap; overflow: hidden; }
            
            .mc-pdp-image-col { flex: 1 1 50%; background: #f8f9fa; min-height: 400px; position: relative; }
            .mc-pdp-image-col img { width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; }
            .mc-pdp-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 5em; color: #dee2e6; }
            
            .mc-pdp-info-col { flex: 1 1 50%; padding: 40px; box-sizing: border-box; display: flex; flex-direction: column; }
            .mc-pdp-title { font-size: 2.2em; color: #192F56; margin: 0 0 15px 0; line-height: 1.2; }
            .mc-pdp-price { font-size: 2em; font-weight: bold; color: #4ECDC4; margin-bottom: 25px; }
            
            .mc-pdp-desc { color: #555; line-height: 1.6; font-size: 1.05em; margin-bottom: 30px; flex-grow: 1; }
            
            .mc-pdp-meta { border-top: 1px solid #eee; padding-top: 20px; margin-bottom: 30px; display: flex; gap: 15px; flex-wrap: wrap; }
            .mc-pdp-badge { background: #f0fbfb; color: #00766c; padding: 6px 12px; border-radius: 6px; font-size: 0.85em; font-weight: bold; }
            
            .mc-pdp-actions { display: flex; gap: 15px; flex-direction: column; }
            
            .mc-btn-buy { padding: 16px; background: #292F36; color: #fff; text-align: center; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 1.1em; transition: background 0.2s; }
            .mc-btn-buy:hover { background: #192F56; color: #fff; }
            
            .mc-btn-save { padding: 16px; background: #fff; color: #FF6B6B; border: 2px solid #FF6B6B; text-align: center; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 1.1em; transition: all 0.2s; display: flex; justify-content: center; align-items: center; gap: 8px; }
            .mc-btn-save:hover { background: #fff5f5; }
            .mc-btn-save.saved { background: #FF6B6B; color: #fff; border-color: #FF6B6B; }
            
            @media (max-width: 768px) {
                .mc-pdp-image-col, .mc-pdp-info-col { flex: 1 1 100%; }
                .mc-pdp-image-col { min-height: 300px; }
            }
        </style>

        <div class="mc-pdp-container">
            <!-- Bouton de retour contextuel vers le matching -->
            <a href="/tadaam-resultats/?proche_id=<?php echo $proche_id; ?>" class="mc-pdp-back">
                <i class="fa-light fa-arrow-left mr-2"></i> Retour aux recommandations
            </a>

            <div class="mc-pdp-card">
                <div class="mc-pdp-image-col">
                    <?php if ($thumbnail_url) : ?>
                        <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($oProduit->getTitre()); ?>">
                    <?php else : ?>
                        <div class="mc-pdp-placeholder"><i class="fa-light fa-image"></i></div>
                    <?php endif; ?>
                </div>
                
                <div class="mc-pdp-info-col">
                    <h1 class="mc-pdp-title"><?php echo esc_html($oProduit->getTitre()); ?></h1>
                    <div class="mc-pdp-price"><?php echo number_format($oProduit->getPrix(), 2, ',', ' '); ?> €</div>
                    
                    <div class="mc-pdp-desc">
                        <?php echo nl2br(esc_html($oProduit->getDescription())); ?>
                    </div>
                    
                    <div class="mc-pdp-meta">
                        <div class="mc-pdp-badge"><i class="fa-light fa-cake-candles mr-1"></i> <?php echo $oProduit->getAgeMin(); ?> à <?php echo ($oProduit->getAgeMax() == 99 ? '99+' : $oProduit->getAgeMax()); ?> ans</div>
                        <?php
                        $tags = $oProduit->getTagsInteret();
                        if (!empty($tags)) {
                            foreach (array_slice($tags, 0, 2) as $tag) {
                                echo '<div class="mc-pdp-badge"><i class="fa-light fa-tag mr-1"></i> ' . esc_html($tag->name) . '</div>';
                            }
                        }
                        ?>
                    </div>
                    
                    <div class="mc-pdp-actions">
                        <!-- 1. Bouton d'Achat (Adapté selon le modèle de vente) -->
                        <?php 
                        $type_vente = $oProduit->getTypeVente();
                        $url_sortie = $oProduit->getUrlAffiliation();

                        if ($type_vente === 'direct') : 
                            // Vente Directe : Redirection vers la future page de paiement interne
                        ?>
                            <a href="/paiement/?produit_id=<?php echo $produit_id; ?>" class="mc-btn-buy" style="background: #4ECDC4; color: #fff;">
                                Acheter ce cadeau (Paiement sécurisé) <i class="fa-light fa-cart-shopping ml-2"></i>
                            </a>

                        <?php elseif ($type_vente === 'affiliation' && !empty($url_sortie)) : 
                            // Affiliation : Redirection externe
                        ?>
                            <a href="<?php echo esc_url($url_sortie); ?>" target="_blank" rel="noopener noreferrer" class="mc-btn-buy">
                                Voir sur le site marchand <i class="fa-light fa-arrow-up-right-from-square ml-2"></i>
                            </a>

                        <?php else : 
                            // Erreur : Affiliation mais le partenaire a oublié de mettre le lien
                        ?>
                            <button class="mc-btn-buy" disabled style="background: #ccc; cursor: not-allowed;">
                                Lien d'achat indisponible
                            </button>
                        <?php endif; ?>

                        <!-- 2. Bouton Sauvegarder (Toujours présent) -->
                        <button type="button" id="btn-save-idea" class="mc-btn-save <?php echo $is_saved ? 'saved' : ''; ?>">
                            <?php if ($is_saved) : ?>
                                <i class="fa-solid fa-heart"></i> Idée sauvegardée
                            <?php else : ?>
                                <i class="fa-regular fa-heart"></i> Garder l'idée pour <?php echo esc_html($oProche->getPrenom()); ?>
                            <?php endif; ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" id="pd_produit_id" value="<?php echo $produit_id; ?>">
        <input type="hidden" id="pd_proche_id" value="<?php echo $proche_id; ?>">
        <input type="hidden" id="pd_nonce" value="<?php echo wp_create_nonce('mc_save_idea_action'); ?>">

        <script>
            class cFicheProduitApp {
                constructor() {
                    // Utilisation de this. pour accéder aux éléments de la classe
                    this.btnSave = document.getElementById('btn-save-idea');
                    this.produitId = document.getElementById('pd_produit_id').value;
                    this.procheId = document.getElementById('pd_proche_id').value;
                    this.nonce = document.getElementById('pd_nonce').value;
                    this.ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";

                    if(this.btnSave) {
                        this.initEvents();
                    }
                }

                initEvents() {
                    this.btnSave.addEventListener('click', () => this.toggleSaveIdea());
                }

                async toggleSaveIdea() {
                    const isCurrentlySaved = this.btnSave.classList.contains('saved');
                    
                    // Retour visuel immédiat pour une UI réactive
                    if (isCurrentlySaved) {
                        this.btnSave.classList.remove('saved');
                        this.btnSave.innerHTML = `<i class="fa-regular fa-heart"></i> Garder l'idée`;
                    } else {
                        this.btnSave.classList.add('saved');
                        this.btnSave.innerHTML = `<i class="fa-solid fa-heart"></i> Idée sauvegardée`;
                    }

                    const formData = new FormData();
                    formData.append('action', 'mc_sauvegarder_idee');
                    formData.append('nonce', this.nonce);
                    formData.append('produit_id', this.produitId);
                    formData.append('proche_id', this.procheId);
                    formData.append('sub_action', isCurrentlySaved ? 'remove' : 'add');

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (!result.success) {
                            // En cas d'erreur serveur, on annule l'effet visuel
                            if (isCurrentlySaved) {
                                this.btnSave.classList.add('saved');
                                this.btnSave.innerHTML = `<i class="fa-solid fa-heart"></i> Idée sauvegardée`;
                            } else {
                                this.btnSave.classList.remove('saved');
                                this.btnSave.innerHTML = `<i class="fa-regular fa-heart"></i> Garder l'idée`;
                            }
                            alert(result.data.message);
                        }
                    } catch (error) {
                        alert("Erreur réseau lors de la sauvegarde.");
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cFicheProduitApp());
        </script>

        <?php
        return ob_get_clean();
    }

    /**
     * Contrôleur AJAX pour enregistrer ou retirer un ID produit dans la meta du proche.
     */
    public function handleSauvegarderIdee()
    {
        check_ajax_referer('mc_save_idea_action', 'nonce');

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => 'Veuillez vous connecter.']);
            exit;
        }

        $produit_id = isset($_POST['produit_id']) ? intval($_POST['produit_id']) : 0;
        $proche_id  = isset($_POST['proche_id']) ? intval($_POST['proche_id']) : 0;
        $sub_action = isset($_POST['sub_action']) ? sanitize_text_field(wp_unslash($_POST['sub_action'])) : 'add';

        // Sécurité : le proche existe-t-il, est-il de type 'proche' et appartient-il au membre connecté ?
        $post_proche = get_post($proche_id);
        if (!$post_proche || $post_proche->post_type !== 'proche' || (int) $post_proche->post_author !== get_current_user_id()) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        // Vérification que le produit existe et est publié
        $post_produit = get_post($produit_id);
        if ($sub_action === 'add' && (!$post_produit || $post_produit->post_type !== 'produit' || $post_produit->post_status !== 'publish')) {
            wp_send_json_error(['message' => 'Ce produit n\'est plus disponible.']);
            exit;
        }

        $oProche = new cProche(['ID' => $proche_id]);
        if ($sub_action === 'add') {
            $oProche->addIdeeSauvegardee($produit_id);
        } else {
            $oProche->removeIdeeSauvegardee($produit_id);
        }

        wp_send_json_success();
        exit;
    }
}

new cViewFicheCadeau();