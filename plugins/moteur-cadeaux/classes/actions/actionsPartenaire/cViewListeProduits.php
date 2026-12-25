<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MON CATALOGUE (Dashboard B2B)
// =
// ==========================================================

class cViewListeProduits
{
    public function __construct()
    {
        add_shortcode('mon_catalogue', [$this, 'renderTable']);
    }

    public function renderTable()
    {
        // 1. Sécurité : Réservé aux partenaires pros
        if (!is_user_logged_in() || !current_user_can('edit_produits')) {
            return '<div class="mc-notice error">Accès réservé aux partenaires professionnels.</div>';
        }

        $user_id = get_current_user_id();

        // 2. Récupération des produits du partenaire (Via WP_Query pour pouvoir trier facilement)
        $args = [
            'post_type'      => 'produit',
            'posts_per_page' => -1,
            'author'         => $user_id,
            'post_status'    => ['pending', 'publish', 'draft'],
            // On trie par date de modification pour avoir les plus récents en haut
            'orderby'        => 'modified', 
            'order'          => 'DESC'
        ];
        
        $query = new WP_Query($args);
        $produits = $query->posts;

        ob_start();
        ?>

        <style>
            .mc-table-container { max-width: 1000px; margin: 0 auto; font-family: sans-serif; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
            .mc-table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
            .mc-table-header h2 { margin: 0; color: #192F56; }
            
            .mc-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            .mc-table th, .mc-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
            .mc-table th { background-color: #f8f9fa; font-weight: bold; color: #333; text-transform: uppercase; font-size: 0.85em; letter-spacing: 0.5px; }
            .mc-table tr:hover { background-color: #fdfdfd; }
            
            /* Miniature image */
            .mc-thumb { width: 50px; height: 50px; border-radius: 6px; object-fit: cover; background: #f0f0f0; border: 1px solid #ddd; }
            .mc-thumb-placeholder { width: 50px; height: 50px; border-radius: 6px; background: #f8f9fa; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; color: #aaa; font-size: 1.2em; }
            
            /* Badges de statuts */
            .mc-status-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 0.8em; font-weight: bold; }
            .mc-status-pending { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
            .mc-status-publish { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
            .mc-status-draft { background: #e2e3e5; color: #383d41; border: 1px solid #d6d8db; }

            /* Boutons d'action */
            .mc-actions { display: flex; gap: 10px; }
            .mc-icon-btn { background: none; border: none; cursor: pointer; font-size: 1.2em; color: #6c757d; transition: color 0.2s; padding: 5px; text-decoration: none; display: inline-block; }
            .mc-icon-btn.view:hover { color: #007bff; }
            .mc-icon-btn.delete:hover { color: #dc3545; }

            .mc-btn-action { display: inline-block; padding: 10px 15px; background: #007bff; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 0.9em; transition: background 0.2s; }
            .mc-btn-action:hover { background: #0056b3; }
        </style>

        <div class="mc-table-container">
            <div class="mc-table-header">
                <h2>Mon Catalogue</h2>
                <a href="/ajouter-un-produit/" class="mc-btn-action">+ Ajouter un produit</a>
            </div>
            <input type="hidden" id="mc_produit_nonce" value="<?php echo wp_create_nonce('mc_produit_action'); ?>">
            
            <?php if (empty($produits)) : ?>
                <div style="text-align: center; padding: 50px 20px; background: #f8f9fa; border-radius: 8px; border: 1px dashed #ccc;">
                    <i class="fa-light fa-box-open" style="font-size: 3em; color: #ccc; margin-bottom: 15px; display: block;"></i>
                    <p style="color: #666; font-size: 1.1em; margin-bottom: 20px;">Vous n'avez pas encore proposé de produit.</p>
                    <a href="/ajouter-un-produit/" class="mc-btn-action">Commencer</a>
                </div>
            <?php else : ?>
                <table class="mc-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Image</th>
                            <th>Produit</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $post) : 
                            // Instanciation de notre classe pour récupérer les données propres
                            $oProduit = new cProduit(['ID' => $post->ID]);
                            
                            // Gestion de l'image à la une
                            $thumbnail_url = get_the_post_thumbnail_url($post->ID, 'thumbnail');
                            
                            // Détermination du badge visuel selon le statut WordPress
                            $status_label = '';
                            $status_class = '';
                            switch ($post->post_status) {
                                case 'pending':
                                    $status_label = '<i class="fa-regular fa-clock mr-1"></i> En attente';
                                    $status_class = 'mc-status-pending';
                                    break;
                                case 'publish':
                                    $status_label = '<i class="fa-regular fa-check-circle mr-1"></i> En ligne';
                                    $status_class = 'mc-status-publish';
                                    break;
                                default:
                                    $status_label = 'Brouillon';
                                    $status_class = 'mc-status-draft';
                            }
                        ?>
                            <tr id="ligne-produit-<?php echo $oProduit->getID(); ?>">
                                <td>
                                    <?php if ($thumbnail_url) : ?>
                                        <img src="<?php echo esc_url($thumbnail_url); ?>" alt="Miniature" class="mc-thumb">
                                    <?php else : ?>
                                        <div class="mc-thumb-placeholder"><i class="fa-light fa-image"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong style="color: #333; font-size: 1.05em; display: block; margin-bottom: 4px;">
                                        <?php echo esc_html($oProduit->getTitre()); ?>
                                    </strong>
                                    <small style="color: #888;">
                                        <?php echo ucfirst(esc_html($oProduit->getTypeVente())); ?> 
                                        &bull; Âge : <?php echo $oProduit->getAgeMin() . ' à ' . ($oProduit->getAgeMax() == 99 ? '99+' : $oProduit->getAgeMax()); ?> ans
                                    </small>
                                </td>
                                <td>
                                    <strong><?php echo number_format($oProduit->getPrix(), 2, ',', ' '); ?> €</strong>
                                </td>
                                <td>
                                    <span class="mc-status-badge <?php echo $status_class; ?>">
                                        <?php echo $status_label; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="mc-actions">
                                        <!-- Modifier -->
                                        <a href="/modifier-produit/?id=<?php echo $oProduit->getID(); ?>" class="mc-icon-btn view" title="Modifier">
                                            <i class="fa-light fa-pen-to-square"></i>
                                        </a>
                                        <!-- Supprimer (Action AJAX à venir) -->
                                        <button type="button" class="mc-icon-btn delete btn-delete-produit" data-id="<?php echo $oProduit->getID(); ?>" title="Supprimer">
                                            <i class="fa-light fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <script>
            class cCatalogueManager {
                constructor() {
                    this.ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";
                    this.nonce = document.getElementById('mc_produit_nonce') ? document.getElementById('mc_produit_nonce').value : '';
                    this.deleteBtns = document.querySelectorAll('.btn-delete-produit');
                    this.initEvents();
                }

                initEvents() {
                    this.deleteBtns.forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.preventDefault();
                            this.deleteProduit(e.currentTarget);
                        });
                    });
                }

                async deleteProduit(btnElement) {
                    if (!confirm("Voulez-vous vraiment retirer ce produit de votre catalogue ?")) return;

                    const produitId = btnElement.getAttribute('data-id');
                    const rowElement = document.getElementById('ligne-produit-' + produitId);

                    const formData = new FormData();
                    formData.append('action', 'mc_delete_produit');
                    formData.append('nonce', this.nonce);
                    formData.append('produit_id', produitId);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (result.success) {
                            rowElement.style.transition = "opacity 0.4s";
                            rowElement.style.opacity = "0";
                            setTimeout(() => rowElement.remove(), 400);
                        } else {
                            alert(result.data.message);
                        }
                    } catch (error) {
                        alert("Erreur de réseau lors de la suppression.");
                    }
                }
            }
            document.addEventListener('DOMContentLoaded', () => new cCatalogueManager());
        </script>

        <?php
        return ob_get_clean();
    }
}

new cViewListeProduits();