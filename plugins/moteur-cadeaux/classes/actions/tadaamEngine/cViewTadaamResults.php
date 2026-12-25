<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : RÉSULTATS TADAAM (Le moteur en action)
// =
// ==========================================================

class cViewTadaamResults
{
    public function __construct()
    {
        add_shortcode('tadaam_resultats', [$this, 'renderPage']);
    }

    public function renderPage()
    {
        if (!is_user_logged_in()) {
            return '<div class="mc-notice error">Veuillez vous connecter pour voir ces recommandations.</div>';
        }

        $membre_id = get_current_user_id();
        $proche_id = isset($_GET['proche_id']) ? intval($_GET['proche_id']) : 0;
        $post = get_post($proche_id);

        if (!$post || $post->post_type !== 'proche' || (int) $post->post_author !== $membre_id) {
            return '<div class="mc-notice error">Profil introuvable ou accès refusé.</div>';
        }

        $oProche = new cProche(['ID' => $proche_id]);
        $oMembre = new cMembre(['ID' => $membre_id]);

        // --- PRÉPARATION DES DONNÉES ---
        $budget = $oMembre->getBudgetPreference();
        
        $age_proche = $oProche->getAge();
        if ($age_proche === null) {
            $age_text = 'Âge non renseigné';
        } elseif ($age_proche === 0) {
            $age_text = 'Moins d\'un an';
        } else {
            $age_text = $age_proche . ' an' . ($age_proche > 1 ? 's' : '');
        }

        $tags_proche = $oProche->getTagsInteret();
        $noms_tags = [];
        if (!empty($tags_proche)) {
            foreach ($tags_proche as $tag) {
                $noms_tags[] = esc_html($tag->name);
            }
        }
        $tags_text = !empty($noms_tags) ? implode(', ', $noms_tags) : 'Aucun thème';

        // Récupération de la shortlist actuelle pour savoir quels cœurs doivent être pleins
        $shortlist = $oProche->getIdeesSauvegardees();

        // --- APPEL DU MOTEUR ---
        $resultats = cMatchingEngine::generer_recommandations($oProche, 12);
        
        $resultats_elargis = [];
        if (count($resultats) < 5) {
            $ids_deja_trouves = array_column($resultats, 'produit_id');
            $resultats_elargis = cMatchingEngine::generer_recommandations_elargies($oProche, $ids_deja_trouves, 4);
        }

        ob_start();
        ?>

        <style>
            .mc-tadaam-container { max-width: 1200px; margin: 0 auto; font-family: sans-serif; }
            .mc-tadaam-header { text-align: center; margin-bottom: 40px; padding: 30px 20px; background: #fdfdfd; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
            .mc-tadaam-header h2 { margin: 0; color: #192F56; font-size: 2em; }
            .mc-tadaam-header p { color: #666; font-size: 1.1em; margin-top: 10px; margin-bottom: 20px; }
            
            .mc-criteria-bar { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-bottom: 25px; }
            .mc-criteria-badge { background: #f0fbfb; border: 1px solid #4ECDC4; color: #00766c; padding: 6px 15px; border-radius: 20px; font-size: 0.9em; display: flex; align-items: center; gap: 8px; }
            
            .mc-products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px; }
            .mc-product-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.06); transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column; position: relative; }
            .mc-product-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.12); }
            
            /* Bouton Quick Save (Cœur) */
            .mc-btn-quick-save { position: absolute; top: 12px; left: 12px; width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.95); border: none; color: #ccc; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); transition: all 0.2s; z-index: 10; font-size: 1.1em; }
            .mc-btn-quick-save:hover { color: #FF6B6B; transform: scale(1.08); background: #fff; }
            .mc-btn-quick-save.saved { color: #FF6B6B; }

            .mc-product-img { width: 100%; height: 220px; object-fit: cover; background: #f8f9fa; border-bottom: 1px solid #eee; }
            .mc-product-img-placeholder { width: 100%; height: 220px; background: #f8f9fa; display: flex; justify-content: center; align-items: center; font-size: 3em; color: #dee2e6; border-bottom: 1px solid #eee; }
            .mc-product-body { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
            .mc-product-title { margin: 0 0 10px 0; font-size: 1.1em; color: #192F56; line-height: 1.3; }
            .mc-product-price { font-size: 1.3em; font-weight: bold; color: #4ECDC4; margin-bottom: 15px; }
            
            .mc-match-badge { position: absolute; top: 15px; right: 15px; background: #FF6B6B; color: #fff; padding: 5px 10px; border-radius: 20px; font-size: 0.8em; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 10; display: flex; align-items: center; gap: 5px; }
            .mc-match-badge.discovery { background: #4ECDC4; }

            .mc-btn-buy { margin-top: auto; display: block; width: 100%; text-align: center; padding: 12px; background: #292F36; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; transition: background 0.2s; box-sizing: border-box; }
            .mc-btn-buy:hover { background: #192F56; color: #fff; }
            
            .mc-empty-state { text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 12px; border: 2px dashed #ddd; margin-bottom: 40px; }
            .mc-empty-state i { font-size: 4em; color: #ccc; margin-bottom: 20px; }
            .mc-empty-state h3 { color: #192F56; margin-bottom: 10px; }
            .mc-empty-state p { color: #666; max-width: 500px; margin: 0 auto; }
            .mc-section-title { font-size: 1.4em; color: #192F56; margin: 50px 0 20px 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        </style>

        <div class="mc-tadaam-container">
            <div class="mc-tadaam-header">
                <h2>🎁 Tadaam !</h2>
                <p>Voici nos meilleures idées cadeaux pour <strong><?php echo esc_html($oProche->getPrenom()); ?></strong>.</p>
                
                <div class="mc-criteria-bar">
                    <div class="mc-criteria-badge" title="Votre budget"><i class="fa-light fa-wallet"></i> <?php echo esc_html($budget['min']); ?>€ - <?php echo esc_html($budget['max']); ?>€</div>
                    <div class="mc-criteria-badge" title="Âge cible"><i class="fa-light fa-cake-candles"></i> <?php echo esc_html($age_text); ?></div>
                    <div class="mc-criteria-badge" title="Passions"><i class="fa-light fa-heart"></i> <?php echo esc_html($tags_text); ?></div>
                </div>

                <div>
                    <a href="/mes-proches/" style="color: #007bff; text-decoration: none; font-size: 0.9em;"><i class="fa-light fa-arrow-left mr-1"></i> Retour à mes proches</a>
                </div>
            </div>

            <!-- BLOC 1 : MATCHS PARFAITS -->
            <?php if (empty($resultats)) : ?>
                <div class="mc-empty-state">
                    <i class="fa-light fa-box-open"></i>
                    <h3>Aucune idée parfaite pour le moment</h3>
                    <p>L'algorithme n'a trouvé aucun cadeau correspondant exactement à l'âge, au budget et aux centres d'intérêt de <?php echo esc_html($oProche->getPrenom()); ?>.</p>
                </div>
            <?php else : ?>
                <div class="mc-products-grid mb-5">
                    <?php 
                    foreach ($resultats as $resultat) : 
                        $p_id = $resultat['produit_id'];
                        $oProduit = new cProduit(['ID' => $p_id]);
                        $thumbnail_url = get_the_post_thumbnail_url($p_id, 'medium');
                        $is_saved = in_array($p_id, $shortlist); // Vérifie si déjà liké
                    ?>
                        <div class="mc-product-card">
                            
                            <!-- NOUVEAU : BOUTON QUICK SAVE -->
                            <button type="button" class="mc-btn-quick-save <?php echo $is_saved ? 'saved' : ''; ?>" data-pid="<?php echo $p_id; ?>" title="Garder cette idée">
                                <i class="fa-<?php echo $is_saved ? 'solid' : 'regular'; ?> fa-heart"></i>
                            </button>

                            <div class="mc-match-badge" title="<?php echo $resultat['score']; ?> point(s) de correspondance">
                                <i class="fa-solid fa-fire-flame-curved"></i> <?php echo $resultat['score']; ?> Match
                            </div>
                            <?php if ($thumbnail_url) : ?>
                                <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($oProduit->getTitre()); ?>" class="mc-product-img">
                            <?php else : ?>
                                <div class="mc-product-img-placeholder"><i class="fa-light fa-image"></i></div>
                            <?php endif; ?>
                            <div class="mc-product-body">
                                <h3 class="mc-product-title"><?php echo esc_html($oProduit->getTitre()); ?></h3>
                                <div class="mc-product-price"><?php echo number_format($oProduit->getPrix(), 2, ',', ' '); ?> €</div>
                                <a href="/fiche-cadeau/?produit_id=<?php echo $p_id; ?>&proche_id=<?php echo $proche_id; ?>" class="mc-btn-buy">
                                    Découvrir <i class="fa-light fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- BLOC 2 : INSPIRATIONS SUPPLÉMENTAIRES -->
            <?php if (!empty($resultats_elargis)) : ?>
                <h3 class="mc-section-title"><i class="fa-light fa-lightbulb-on mr-2" style="color: #FDC64A;"></i> Inspirations : Laissez-vous surprendre...</h3>
                <p style="color: #666; margin-bottom: 25px;">Ces idées ne correspondent pas à ses centres d'intérêt habituels, mais elles sont parfaites pour son âge et votre budget.</p>
                
                <div class="mc-products-grid">
                    <?php 
                    foreach ($resultats_elargis as $resultat) : 
                        $p_id = $resultat['produit_id'];
                        $oProduit = new cProduit(['ID' => $p_id]);
                        $thumbnail_url = get_the_post_thumbnail_url($p_id, 'medium');
                        $is_saved = in_array($p_id, $shortlist); // Vérifie si déjà liké
                    ?>
                        <div class="mc-product-card">
                            
                            <!-- NOUVEAU : BOUTON QUICK SAVE -->
                            <button type="button" class="mc-btn-quick-save <?php echo $is_saved ? 'saved' : ''; ?>" data-pid="<?php echo $p_id; ?>" title="Garder cette idée">
                                <i class="fa-<?php echo $is_saved ? 'solid' : 'regular'; ?> fa-heart"></i>
                            </button>

                            <div class="mc-match-badge discovery">
                                <i class="fa-regular fa-compass"></i> Découverte
                            </div>
                            <?php if ($thumbnail_url) : ?>
                                <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($oProduit->getTitre()); ?>" class="mc-product-img">
                            <?php else : ?>
                                <div class="mc-product-img-placeholder"><i class="fa-light fa-image"></i></div>
                            <?php endif; ?>
                            <div class="mc-product-body">
                                <h3 class="mc-product-title"><?php echo esc_html($oProduit->getTitre()); ?></h3>
                                <div class="mc-product-price"><?php echo number_format($oProduit->getPrix(), 2, ',', ' '); ?> €</div>
                                <a href="/fiche-cadeau/?produit_id=<?php echo $p_id; ?>&proche_id=<?php echo $proche_id; ?>" class="mc-btn-buy">
                                    Découvrir <i class="fa-light fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- Champs cachés pour l'AJAX -->
        <input type="hidden" id="qs_proche_id" value="<?php echo $proche_id; ?>">
        <!-- Utilisation exacte du même jeton de sécurité (nonce) que dans la Fiche Cadeau -->
        <input type="hidden" id="qs_nonce" value="<?php echo wp_create_nonce('mc_save_idea_action'); ?>">

        <script>
            class cQuickSaveApp {
                constructor() {
                    this.btns = document.querySelectorAll('.mc-btn-quick-save');
                    this.procheId = document.getElementById('qs_proche_id') ? document.getElementById('qs_proche_id').value : 0;
                    this.nonce = document.getElementById('qs_nonce') ? document.getElementById('qs_nonce').value : '';
                    this.ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";

                    if (this.btns.length > 0) this.initEvents();
                }

                initEvents() {
                    this.btns.forEach(btn => {
                        btn.addEventListener('click', (e) => this.toggleSave(e.currentTarget));
                    });
                }

                async toggleSave(btnElement) {
                    const produitId = btnElement.getAttribute('data-pid');
                    const isCurrentlySaved = btnElement.classList.contains('saved');
                    const icon = btnElement.querySelector('i');
                    
                    // 1. Retour visuel immédiat (optimistic UI)
                    if (isCurrentlySaved) {
                        btnElement.classList.remove('saved');
                        icon.classList.remove('fa-solid');
                        icon.classList.add('fa-regular');
                    } else {
                        btnElement.classList.add('saved');
                        icon.classList.remove('fa-regular');
                        icon.classList.add('fa-solid');
                    }

                    // 2. Préparation de la requête AJAX (on tape sur l'action existante mc_sauvegarder_idee)
                    const formData = new FormData();
                    formData.append('action', 'mc_sauvegarder_idee');
                    formData.append('nonce', this.nonce);
                    formData.append('produit_id', produitId);
                    formData.append('proche_id', this.procheId);
                    formData.append('sub_action', isCurrentlySaved ? 'remove' : 'add');

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (!result.success) {
                            // En cas d'échec serveur, on annule l'effet visuel
                            if (isCurrentlySaved) {
                                btnElement.classList.add('saved');
                                icon.classList.add('fa-solid');
                                icon.classList.remove('fa-regular');
                            } else {
                                btnElement.classList.remove('saved');
                                icon.classList.add('fa-regular');
                                icon.classList.remove('fa-solid');
                            }
                            alert(result.data.message || "Erreur de sauvegarde.");
                        }
                    } catch (error) {
                        alert("Erreur réseau lors de la sauvegarde.");
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cQuickSaveApp());
        </script>

        <?php
        return ob_get_clean();
    }
}

new cViewTadaamResults();