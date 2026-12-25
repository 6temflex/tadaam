<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : LISTE DES PROCHES
// =    (Gère le Shortcode Front-End du tableau de bord B2C)
// =
// ==========================================================

class cViewListeProches
{
    public function __construct()
    {
        add_shortcode('liste_mes_proches', [$this, 'renderTable']);
    }

    public function renderTable()
    {
        if (!is_user_logged_in()) {
            return '<div class="mc-notice error">Vous devez être connecté pour voir cette page.</div>';
        }

        $user_id = get_current_user_id();
        $oMembre = new cMembre(['ID' => $user_id]);
        $mesProches = $oMembre->getMesProches();

        ob_start();
        ?>

        <!-- STYLES -->
        <style>
            .mc-table-container { max-width: 1000px; margin: 0 auto; font-family: sans-serif; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
            .mc-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            .mc-table th, .mc-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
            .mc-table th { background-color: #f8f9fa; font-weight: bold; color: #333; }
            .mc-table tr:hover { background-color: #fdfdfd; }
            .mc-tag { display: inline-block; background: #e3f2fd; color: #0d47a1; padding: 4px 8px; border-radius: 4px; font-size: 0.85em; margin: 2px 2px 2px 0; }
            
            /* Boutons d'action Icones */
            .mc-actions { display: flex; gap: 10px; }
            .mc-icon-btn { background: none; border: none; cursor: pointer; font-size: 1.2em; color: #6c757d; transition: color 0.2s; padding: 5px; }
            .mc-icon-btn:hover { color: #007bff; }
            .mc-icon-btn.delete:hover { color: #dc3545; }
            .mc-icon-btn.add-date:hover { color: #28a745; }

            /* Bouton principal Trouver un cadeau */
            .mc-btn-action { display: inline-block; padding: 8px 12px; background: #FF6B6B; color: #fff; text-decoration: none; border-radius: 6px; font-size: 0.9em; transition: background 0.2s; font-weight: bold; }
            .mc-btn-action:hover { background: #ff4c4c; color: #fff; }

            /* Styles de la Modale */
            .mc-modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center; }
            .mc-modal-overlay.active { display: flex; animation: fadeIn 0.3s; }
            .mc-modal-box { background: #fff; padding: 25px; border-radius: 12px; width: 100%; max-width: 400px; position: relative; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
            .mc-modal-close { position: absolute; top: 15px; right: 20px; font-size: 1.5em; cursor: pointer; color: #999; }
            .mc-modal-close:hover { color: #333; }
            .mc-group { margin-bottom: 15px; }
            .mc-group label { display: block; margin-bottom: 5px; font-weight: bold; }
            .mc-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
            .mc-btn-submit { width: 100%; padding: 12px; background: #007bff; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
            
            @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        </style>

        <div class="mc-table-container">
            <!-- Jeton de sécurité pour l'AJAX -->
            <input type="hidden" id="mc_proche_nonce" value="<?php echo wp_create_nonce('mc_proche_action'); ?>">
            
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Mes Proches</h2>
                <a href="/ajouter-un-proche/" class="mc-btn-action" style="background: #007bff;">+ Nouveau proche</a>
            </div>
            
            <?php if (empty($mesProches)) : ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <p>Vous n'avez pas encore ajouté de proche à votre liste.</p>
                </div>
            <?php else : ?>
                <table class="mc-table">
                    <thead>
                        <tr>
                            <th>Prénom</th>
                            <th>Lien</th>
                            <th>Anniversaire</th>
                            <th>Intérêts</th>
                            <th>Idées Cadeaux</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mesProches as $oProche) : 
                            $timestamp = $oProche->getDateAnniversaire();
                            $dateAffichee = ($timestamp > 0) ? wp_date('d/m/Y', $timestamp) : 'Non définie';
                            $tags = $oProche->getTagsInteret();
                        ?>
                            <tr id="ligne-proche-<?php echo $oProche->getID(); ?>">
                                <td><strong><?php echo esc_html($oProche->getPrenom()); ?></strong></td>
                                <td><?php echo ucfirst(esc_html($oProche->getLienParente())); ?></td>
                                <td><?php echo esc_html($dateAffichee); ?></td>
                                <td>
                                    <?php 
                                    if (!empty($tags)) {
                                        foreach ($tags as $tag) {
                                            echo '<span class="mc-tag">' . esc_html($tag->name) . '</span>';
                                        }
                                    } else { echo '<em>Aucun</em>'; }
                                    ?>
                                </td>
                                <td>
                                    <a href="/tadaam-resultats/?proche_id=<?php echo $oProche->getID(); ?>" class="button" style="background: #FF6B6B; color: #fff; border: none; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;">
                                        🎁 Tadaam !
                                    </a>                                
                                </td>
                                <td>
                                    <div class="mc-actions">
                                        <!-- Bouton Voir / Modifier -->
                                        <a href="/fiche-proche/?id=<?php echo $oProche->getID(); ?>" class="mc-icon-btn view" title="Modifier le profil">
                                            <i class="fa-light fa-pen-to-square"></i>
                                        </a>
                                        <!-- Bouton Ajouter une date -->
                                        <button type="button" class="mc-icon-btn add-date" data-id="<?php echo $oProche->getID(); ?>" data-nom="<?php echo esc_attr($oProche->getPrenom()); ?>" title="Ajouter un événement">
                                            <i class="fa-light fa-calendar-plus"></i>
                                        </button>
                                        <!-- Bouton Supprimer -->
                                        <button type="button" class="mc-icon-btn delete" data-id="<?php echo $oProche->getID(); ?>" title="Retirer ce proche">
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

        <!-- ========================================== -->
        <!-- LA FENÊTRE MODALE D'AJOUT D'ÉVÉNEMENT      -->
        <!-- ========================================== -->
        <div id="modalAddDate" class="mc-modal-overlay">
            <div class="mc-modal-box">
                <span class="mc-modal-close" id="closeModal">&times;</span>
                <h3 style="margin-top:0;">Nouvel événement</h3>
                <p style="color:#666; font-size:0.9em; margin-bottom:20px;">
                    Ajouter une date importante pour <strong id="modalProcheNom"></strong>.
                </p>

                <form id="form-add-date">
                    <input type="hidden" id="modal_proche_id">
                    <div class="mc-group">
                        <label>Libellé de l'événement</label>
                        <input type="text" id="modal_label" placeholder="Ex: Anniversaire de mariage, Fête..." required>
                    </div>
                    <div class="mc-group">
                        <label>Date</label>
                        <input type="date" id="modal_date" required>
                    </div>
                    <button type="submit" class="mc-btn-submit" id="btn-submit-date">Enregistrer la date</button>
                </form>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- SCRIPT JAVASCRIPT                          -->
        <!-- ========================================== -->
        <script>
            class cProchesManager {
                constructor() {
                    // Initialisation des propriétés de la classe
                    this.ajaxUrl    = "<?php echo admin_url('admin-ajax.php'); ?>";
                    this.nonce      = document.getElementById('mc_proche_nonce').value;
                    
                    // Éléments de la Modale
                    this.modal      = document.getElementById('modalAddDate');
                    this.closeBtn   = document.getElementById('closeModal');
                    this.formDate   = document.getElementById('form-add-date');
                    this.inputID    = document.getElementById('modal_proche_id');
                    this.inputNom   = document.getElementById('modalProcheNom');
                    this.btnSubmit  = document.getElementById('btn-submit-date');

                    // Lancement des écouteurs d'événements
                    this.initEvents();
                }

                initEvents() {
                    // Écouteurs pour la suppression
                    document.querySelectorAll('.mc-icon-btn.delete').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            const procheId = e.currentTarget.getAttribute('data-id');
                            const rowElement = document.getElementById('ligne-proche-' + procheId);
                            this.deleteProche(procheId, rowElement);
                        });
                    });

                    // Écouteurs pour l'ouverture de la modale "Ajouter une date"
                    document.querySelectorAll('.mc-icon-btn.add-date').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            const procheId = e.currentTarget.getAttribute('data-id');
                            const procheNom = e.currentTarget.getAttribute('data-nom');
                            this.openModal(procheId, procheNom);
                        });
                    });

                    // Écouteurs de la Modale
                    this.closeBtn.addEventListener('click', () => this.closeModal());
                    this.modal.addEventListener('click', (e) => {
                        if (e.target === this.modal) this.closeModal(); // Ferme si on clique à l'extérieur
                    });
                    
                    // Soumission du formulaire d'ajout de date
                    this.formDate.addEventListener('submit', (e) => this.submitNewDate(e));
                }

                openModal(procheId, procheNom) {
                    this.inputID.value = procheId;
                    this.inputNom.innerText = procheNom;
                    this.formDate.reset();
                    this.modal.classList.add('active');
                }

                closeModal() {
                    this.modal.classList.remove('active');
                }

                async submitNewDate(e) {
                    e.preventDefault();
                    this.btnSubmit.innerText = "Enregistrement...";
                    this.btnSubmit.disabled = true;

                    const formData = new FormData();
                    formData.append('action', 'mc_add_event_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.inputID.value);
                    formData.append('label', document.getElementById('modal_label').value);
                    formData.append('date', document.getElementById('modal_date').value);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (result.success) {
                            alert("La date a bien été ajoutée !");
                            this.closeModal();
                        } else {
                            alert(result.data.message || "Une erreur est survenue.");
                        }
                    } catch (error) {
                        alert("Erreur de connexion au serveur.");
                    } finally {
                        this.btnSubmit.innerText = "Enregistrer la date";
                        this.btnSubmit.disabled = false;
                    }
                }

                async deleteProche(procheId, rowElement) {
                    if (!confirm("Êtes-vous sûr de vouloir retirer ce proche de votre liste ?")) {
                        return;
                    }

                    const formData = new FormData();
                    formData.append('action', 'mc_delete_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', procheId);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (result.success) {
                            // Disparition en douceur de la ligne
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

            document.addEventListener('DOMContentLoaded', () => {
                new cProchesManager();
            });
        </script>

        <?php
        return ob_get_clean();
    }
}

new cViewListeProches();