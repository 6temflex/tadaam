<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : FICHE PROCHE (CRM B2C)
// =    (Gère l'affichage 3 colonnes et l'édition en ligne)
// =
// ==========================================================

class cViewFicheProche
{
    public function __construct()
    {
        add_shortcode('fiche_proche', [$this, 'renderFiche']);
    }

    public function renderFiche()
    {
        if (!is_user_logged_in()) {
            return '<div class="mc-notice error">Veuillez vous connecter.</div>';
        }

        // On récupère l'ID passé dans l'URL (ex: /fiche-proche/?id=42)
        $proche_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if ($proche_id === 0) {
            return '<div class="mc-notice error">Aucun profil sélectionné.</div>';
        }

        // Vérification de sécurité : ce proche existe-t-il, est-il de type 'proche' et appartient-il au membre connecté ?
        $post = get_post($proche_id);
        if (!$post || $post->post_type !== 'proche' || (int) $post->post_author !== get_current_user_id()) {
            return '<div class="mc-notice error">Vous n\'avez pas accès à ce profil.</div>';
        }

        // Hydratation de l'objet
        $oProche = new cProche(['ID' => $proche_id]);
        
        // Formatage de la date pour le champ type="date" HTML5 (YYYY-MM-DD)
        $dateAnniv = $oProche->getDateAnniversaire();
        $dateAnnivFormattee = ($dateAnniv > 0) ? wp_date('Y-m-d', $dateAnniv) : '';

        // Récupération des tags actuels du proche et de tous les tags existants du site
        $tagsActuelsIds = wp_get_object_terms($proche_id, 'interet', ['fields' => 'ids']);
        if (!is_array($tagsActuelsIds)) $tagsActuelsIds = [];

        $tousLesTags = get_terms([
            'taxonomy'   => 'interet',
            'hide_empty' => false,
        ]);

        // 2. On force le tri alphabétique strict en PHP (insensible à la casse)
        if (!is_wp_error($tousLesTags) && is_array($tousLesTags)) {
            usort($tousLesTags, function($a, $b) {
                // strcasecmp compare de A à Z en ignorant les majuscules/minuscules
                return strcasecmp($a->name, $b->name); 
            });
        }



        ob_start();
        ?>

        <style>
            .mc-crm-wrapper { background: #f8f9fa; padding: 30px; border-radius: 12px; }
            .mc-crm-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #e9ecef; padding-bottom: 15px; }
            
            /* Style des cartes en colonnes */
            .mc-crm-card { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); height: 100%; border: 1px solid #eee; }
            .mc-crm-card h4 { color: #192F56; font-size: 1.1em; margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #f0f0f0; padding-bottom: 10px; }
            
            /* Édition en ligne (Inline Editing) */
            .mc-inline-group { margin-bottom: 20px; position: relative; }
            .mc-inline-group label { display: block; font-size: 0.85em; color: #6c757d; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
            
            /* Le champ de saisie ressemble à du texte normal jusqu'au survol */
            .mc-inline-input { width: 100%; border: 1px solid transparent; background: transparent; padding: 8px 10px; border-radius: 6px; font-size: 1em; color: #333; font-weight: 500; transition: all 0.2s; }
            .mc-inline-input:hover { background: #f4f6f8; border-color: #e9ecef; cursor: text; }
            .mc-inline-input:focus { background: #fff; border-color: #4ECDC4; outline: none; box-shadow: 0 0 0 3px rgba(78, 205, 196, 0.15); }
            
            /* Indicateur de sauvegarde */
            .mc-save-status { position: absolute; right: 10px; top: 32px; font-size: 0.8em; font-weight: bold; opacity: 0; transition: opacity 0.3s; }
            .mc-save-status.saving { color: #f39c12; opacity: 1; }
            .mc-save-status.saved { color: #2ecc71; opacity: 1; }

            /* Boutons de tags interactifs */
            .mc-tag-pill { display: inline-block; padding: 6px 12px; margin: 4px; border-radius: 20px; font-size: 0.85em; cursor: pointer; border: 1px solid #ddd; background: #fff; color: #555; transition: all 0.2s; }
            .mc-tag-pill:hover { border-color: #4ECDC4; }
            .mc-tag-pill.active { background: #4ECDC4; color: #fff; border-color: #4ECDC4; font-weight: bold; }

            /* Anti-tags (mots à éviter) */
            .mc-antitags-list { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
            .mc-antitag-chip { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 20px; background: #fff0f0; border: 1px solid #ffcccc; color: #c0392b; font-size: 0.85em; font-weight: 500; }
            .mc-antitag-chip button { background: none; border: none; color: #c0392b; cursor: pointer; font-weight: bold; line-height: 1; padding: 0 2px; font-size: 1.1em; }
            .mc-antitag-form { display: flex; gap: 8px; }
            .mc-antitag-form input { flex: 1; padding: 8px 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 0.9em; }
            .mc-antitag-form button { padding: 8px 14px; background: #292F36; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 0.9em; font-weight: 600; }
            .mc-antitag-form button:hover { background: #FF6B6B; }

            /* Cartes Boîte à idées */
            .mc-shortlist-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.08); }

        </style>

        <div class="mc-crm-wrapper">
            
            <div class="mc-crm-header">
                <h2 style="margin: 0; color: #192F56;">
                    Fiche de <span id="header-prenom"><?php echo esc_html($oProche->getPrenom()); ?></span> <span id="header-nom"><?php echo esc_html($oProche->getNom()); ?></span>
                </h2>
                
                <!-- Regroupement des boutons d'action -->
                <div style="display: flex; gap: 15px; align-items: center;">
                    <a href="/tadaam-resultats/?proche_id=<?php echo $proche_id; ?>" class="button" style="background: #FF6B6B; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 10px rgba(255, 107, 107, 0.3); transition: transform 0.2s;">
                        🎁 Tadaam !
                    </a>
                    <a href="/mes-proches/" class="button" style="background: #f8f9fa; color: #333; border: 1px solid #ddd; padding: 10px 20px; border-radius: 6px; text-decoration: none;">
                        <i class="fa-light fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>

            <input type="hidden" id="mc_proche_id" value="<?php echo $proche_id; ?>">
            <input type="hidden" id="mc_proche_nonce" value="<?php echo wp_create_nonce('mc_proche_action'); ?>">

            <!-- GRILLE 3 COLONNES BOOTSTRAP -->
            <div class="row">
                
                <!-- COLONNE 1 : INFOS GÉNÉRALES -->
                <div class="col-12 col-md-4 mb-4">
                    <div class="mc-crm-card">
                        <h4><i class="fa-light fa-address-card mr-2" style="color: #4ECDC4;"></i> Identité</h4>
                        
                        <div class="mc-inline-group">
                            <label>Prénom</label>
                            <input type="text" class="mc-inline-input mc-updatable" data-field="prenom" value="<?php echo esc_attr($oProche->getPrenom()); ?>">
                            <span class="mc-save-status"></span>
                        </div>

                        <div class="mc-inline-group">
                            <label>Nom</label>
                            <input type="text" class="mc-inline-input mc-updatable" data-field="nom" value="<?php echo esc_attr($oProche->getNom()); ?>">
                            <span class="mc-save-status"></span>
                        </div>
                        
                        <div class="mc-inline-group">
                            <label>Lien de parenté</label>
                            <input type="text" class="mc-inline-input mc-updatable" data-field="lienParente" value="<?php echo esc_attr($oProche->getLienParente()); ?>" placeholder="Ex: Mère, Conjoint, Ami...">
                            <span class="mc-save-status"></span>
                        </div>

                        <div class="mc-inline-group">
                            <label>Date de Naissance (Anniversaire)</label>
                            <input type="date" class="mc-inline-input mc-updatable" data-field="dateAnniversaire" value="<?php echo $dateAnnivFormattee; ?>">
                            <span class="mc-save-status"></span>
                        </div>
                    </div>
                </div>

                <!-- COLONNE 2 : GOÛTS & INTÉRÊTS -->
                <div class="col-12 col-md-4 mb-4">
                    <div class="mc-crm-card">
                        <h4>
                            <i class="fa-light fa-heart mr-2" style="color: #FF6B6B;"></i> Centres d'intérêt
                            <span id="tag-save-status" class="mc-save-status" style="position: static; margin-left: 15px; font-size: 0.8em;"></span>
                        </h4>
                        <p style="font-size: 0.8em; color: #666; margin-bottom: 15px;">Cliquez pour activer/désactiver les passions de ce proche :</p>
                        
                        <div id="container-tags">
                            <?php if (!empty($tousLesTags) && !is_wp_error($tousLesTags)) : ?>
                                <?php foreach ($tousLesTags as $tag) : 
                                    $isActive = in_array($tag->term_id, $tagsActuelsIds);
                                    $activeClass = $isActive ? 'active' : '';
                                ?>
                                    <button type="button" 
                                            class="mc-tag-pill <?php echo $activeClass; ?>" 
                                            data-term-id="<?php echo $tag->term_id; ?>">
                                        <?php echo esc_html($tag->name); ?>
                                    </button>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <em style="font-size: 0.85em; color: #999;">Aucun centre d'intérêt configuré dans le site.</em>
                            <?php endif; ?>
                        </div>

                        <!-- Gestion des Anti-Tags (mots à éviter) -->
                        <hr style="margin: 20px 0; border-color: #f0f0f0;">
                        <h4 style="font-size: 0.95em; margin-bottom: 10px;">
                            <i class="fa-light fa-ban mr-2" style="color: #c0392b;"></i> À éviter (Anti-tags)
                            <span id="antitag-save-status" class="mc-save-status" style="position: static; margin-left: 10px; font-size: 0.8em;"></span>
                        </h4>
                        <p style="font-size: 0.8em; color: #666; margin-bottom: 10px;">Les cadeaux contenant ces mots seront exclus des recommandations :</p>
                        <div id="container-antitags" class="mc-antitags-list">
                            <?php foreach ($oProche->getAntiTags() as $antiTag) : ?>
                                <span class="mc-antitag-chip" data-tag="<?php echo esc_attr($antiTag); ?>">
                                    <?php echo esc_html($antiTag); ?>
                                    <button type="button" class="btn-remove-antitag" aria-label="Retirer">&times;</button>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        <div class="mc-antitag-form">
                            <input type="text" id="input-new-antitag" placeholder="Ex: Alcool, parfum...">
                            <button type="button" id="btn-add-antitag">Ajouter</button>
                        </div>
                    </div>
                </div>

                <!-- COLONNE 3 : ÉVÉNEMENTS SECONDAIRES -->
                <div class="col-12 col-md-4 mb-4">
                    <div class="mc-crm-card">
                        <h4><i class="fa-light fa-calendar-star mr-2" style="color: #FDC64A;"></i> Dates à me rappeler</h4>

                        <button type="button" id="btn-open-modal-date" class="button" style="width: 100%; border: 1px dashed #4ECDC4; background: #f0fbfb; color: #00766c;">
                            <i class="fa-light fa-plus mr-1"></i> Ajouter un événement
                        </button>
                        
                        <ul style="list-style: none; padding: 0; margin: 10px 0 10px 0;">
                            <?php 
                            $autresEvts = $oProche->getAutresEvenements();
                            if (!empty($autresEvts)) : 
                                foreach ($autresEvts as $index => $evt) : 
                                    $dateFormatted = wp_date('d/m/Y', (int) $evt['date']);
                            ?>
                                <li style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; border: 1px solid #eee;">
                                    <div>
                                        <strong style="color: #192F56; display: block; margin-bottom: 2px;"><?php echo esc_html($evt['label']); ?></strong>
                                        <small style="color: #666;"><i class="fa-regular fa-calendar" style="margin-right: 5px;"></i><?php echo $dateFormatted; ?></small>
                                    </div>
                                    <button type="button" class="mc-icon-btn delete-evt" data-index="<?php echo $index; ?>" title="Supprimer cette date" style="background: none; border: none; cursor: pointer; color: #dc3545; font-size: 1.1em; padding: 5px;">
                                        <i class="fa-light fa-trash"></i>
                                    </button>
                                </li>
                            <?php 
                                endforeach; 
                            else : 
                            ?>
                                <li style="color: #999; font-size: 0.85em; font-style: italic; text-align: center; padding: 20px 0;">
                                    Aucune date secondaire enregistrée.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

            </div>


            <!-- NOUVELLE SECTION : LA SHORTLIST (Boîte à idées) -->
                <div class="row" style="margin-top: 30px;">
                    <div class="col-12">
                        <div class="mc-crm-card">
                            <h4>
                                <i class="fa-light fa-box-heart mr-2" style="color: #FF6B6B;"></i> 
                                La boîte à idées pour <?php echo esc_html($oProche->getPrenom()); ?>
                            </h4>
                            
                            <?php
                            $shortlist_ids = $oProche->getIdeesSauvegardees();

                            if (empty($shortlist_ids)) : ?>
                                <div style="text-align: center; padding: 30px; background: #fdfdfd; border: 1px dashed #ddd; border-radius: 8px;">
                                    <i class="fa-light fa-ghost" style="font-size: 2.5em; color: #ccc; margin-bottom: 10px;"></i>
                                    <p style="color: #666; margin: 0;">Aucune idée cadeau sauvegardée pour le moment.</p>
                                    <a href="/tadaam-resultats/?proche_id=<?php echo $proche_id; ?>" style="display: inline-block; margin-top: 15px; color: #4ECDC4; text-decoration: none; font-weight: bold;">
                                        <i class="fa-light fa-wand-magic-sparkles mr-1"></i> Lancer l'algorithme Tadaam
                                    </a>
                                </div>
                            <?php else : ?>
                                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
                                    <?php 
                                    foreach ($shortlist_ids as $p_id) : 
                                        $post_status = get_post_status($p_id);
                                        // On vérifie que le produit existe toujours et est publié
                                        if ($post_status !== 'publish') continue;
                                        
                                        $oProduit = new cProduit(['ID' => $p_id]);
                                        $thumb = get_the_post_thumbnail_url($p_id, 'medium');
                                    ?>
                                        <a href="/fiche-cadeau/?produit_id=<?php echo $p_id; ?>&proche_id=<?php echo $proche_id; ?>" style="display: block; text-decoration: none; border: 1px solid #eee; border-radius: 8px; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; background: #fff;" class="mc-shortlist-card">
                                            <div style="height: 140px; background: #f8f9fa; position: relative;">
                                                <?php if ($thumb) : ?>
                                                    <img src="<?php echo esc_url($thumb); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                <?php else : ?>
                                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #ddd; font-size: 2em;"><i class="fa-light fa-image"></i></div>
                                                <?php endif; ?>
                                                <div style="position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.9); width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #FF6B6B; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                                    <i class="fa-solid fa-heart"></i>
                                                </div>
                                            </div>
                                            <div style="padding: 15px;">
                                                <h5 style="margin: 0 0 5px 0; color: #192F56; font-size: 1em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo esc_html($oProduit->getTitre()); ?></h5>
                                                <div style="color: #4ECDC4; font-weight: bold; font-size: 1.1em;"><?php echo number_format($oProduit->getPrix(), 2, ',', ' '); ?> €</div>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>




        </div>


        <!-- MODALE D'AJOUT D'ÉVÉNEMENT -->
        <div id="modalAddDate" class="mc-modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
            <div class="mc-modal-box" style="background: #fff; padding: 25px; border-radius: 12px; width: 100%; max-width: 400px; position: relative; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                <span id="closeModal" style="position: absolute; top: 15px; right: 20px; font-size: 1.5em; cursor: pointer; color: #999;">&times;</span>
                <h3 style="margin-top:0; color: #192F56;">Nouvel événement</h3>
                <p style="color:#666; font-size:0.9em; margin-bottom:20px;">
                    Ajouter une date pour <strong id="modalProcheNom"><?php echo esc_html($oProche->getPrenom()); ?></strong>.
                </p>

                <form id="form-add-date">
                    <div class="mc-group" style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.85em; color: #6c757d; text-transform: uppercase;">Libellé de l'événement</label>
                        <input type="text" id="modal_label" placeholder="Ex: Anniversaire de mariage..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                    <div class="mc-group" style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.85em; color: #6c757d; text-transform: uppercase;">Date</label>
                        <input type="date" id="modal_date" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                    <button type="submit" id="btn-submit-date" style="width: 100%; padding: 12px; background: #FF6B6B; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
                        Enregistrer la date
                    </button>
                </form>
            </div>
        </div>

        <script>
            class cFicheManager 
            {
                constructor() {
                    // C'est ici que l'on utilise 'this.' pour bien encadrer nos propriétés
                    this.procheId = document.getElementById('mc_proche_id').value;
                    this.nonce    = document.getElementById('mc_proche_nonce').value;
                    this.ajaxUrl  = "<?php echo admin_url('admin-ajax.php'); ?>";
                    
                    this.inputs   = document.querySelectorAll('.mc-updatable');
                    this.tagPills = document.querySelectorAll('.mc-tag-pill');

                    // Éléments de la modale
                    this.modal = document.getElementById('modalAddDate');
                    this.btnOpenModal = document.getElementById('btn-open-modal-date');
                    this.btnCloseModal = document.getElementById('closeModal');
                    this.formDate = document.getElementById('form-add-date');
                    
                    // Boutons de suppression de date
                    this.deleteEvtBtns = document.querySelectorAll('.delete-evt');

                    // Gestion des anti-tags
                    this.antiTagsContainer = document.getElementById('container-antitags');
                    this.antiTagInput      = document.getElementById('input-new-antitag');
                    this.antiTagAddBtn     = document.getElementById('btn-add-antitag');
                    this.antiTagStatus     = document.getElementById('antitag-save-status');
                    this.antiTags          = [];
                    if (this.antiTagsContainer) {
                        this.antiTagsContainer.querySelectorAll('.mc-antitag-chip').forEach(chip => {
                            const val = chip.getAttribute('data-tag');
                            if (val) this.antiTags.push(val);
                        });
                    }

                    this.initEvents();
                }

                initEvents() {
                    // Sur chaque champ modifiable, on écoute la perte de focus (blur) ou la touche Entrée
                    this.inputs.forEach(input => {
                        // Sauvegarde au clic à l'extérieur
                        input.addEventListener('blur', (e) => this.saveField(e.target));
                        
                        // Sauvegarde en tapant sur Entrée
                        input.addEventListener('keypress', (e) => {
                            if (e.key === 'Enter') {
                                e.target.blur(); // Déclenche l'événement blur artificiellement
                            }
                        });


                    });
                    // 2. Gestion des clics sur les tags d'intérêt
                    this.tagPills.forEach(pill => {
                        pill.addEventListener('click', (e) => this.toggleTag(e.currentTarget));
                    });

                    // Ouverture / Fermeture Modale
                    if(this.btnOpenModal) this.btnOpenModal.addEventListener('click', () => this.modal.style.display = 'flex');
                    if(this.btnCloseModal) this.btnCloseModal.addEventListener('click', () => this.modal.style.display = 'none');
                    if(this.modal) this.modal.addEventListener('click', (e) => { if (e.target === this.modal) this.modal.style.display = 'none'; });
                    
                    // Soumission de la nouvelle date
                    if(this.formDate) this.formDate.addEventListener('submit', (e) => this.submitNewDate(e));

                    // Suppression d'une date
                    this.deleteEvtBtns.forEach(btn => {
                        btn.addEventListener('click', (e) => this.deleteEvent(e.currentTarget));
                    });

                    // Ajout et suppression d'anti-tags
                    if (this.antiTagAddBtn && this.antiTagInput) {
                        this.antiTagAddBtn.addEventListener('click', () => this.addAntiTag());
                        this.antiTagInput.addEventListener('keydown', (e) => {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                this.addAntiTag();
                            }
                        });
                    }
                    if (this.antiTagsContainer) {
                        this.antiTagsContainer.addEventListener('click', (e) => {
                            if (e.target.classList.contains('btn-remove-antitag')) {
                                const chip = e.target.closest('.mc-antitag-chip');
                                if (chip) this.removeAntiTag(chip.getAttribute('data-tag'));
                            }
                        });
                    }
                }

                renderAntiTags() {
                    if (!this.antiTagsContainer) return;
                    this.antiTagsContainer.innerHTML = '';
                    this.antiTags.forEach(tag => {
                        const chip = document.createElement('span');
                        chip.className = 'mc-antitag-chip';
                        chip.setAttribute('data-tag', tag);

                        const label = document.createTextNode(tag + ' ');
                        chip.appendChild(label);

                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'btn-remove-antitag';
                        btn.setAttribute('aria-label', 'Retirer');
                        btn.innerHTML = '&times;';
                        chip.appendChild(btn);

                        this.antiTagsContainer.appendChild(chip);
                    });
                }

                async addAntiTag() {
                    const raw = this.antiTagInput.value.trim();
                    if (!raw) return;

                    // Évite les doublons insensibles à la casse
                    if (!this.antiTags.some(t => t.toLowerCase() === raw.toLowerCase())) {
                        this.antiTags.push(raw);
                        this.renderAntiTags();
                        await this.saveAntiTags();
                    }
                    this.antiTagInput.value = '';
                }

                async removeAntiTag(tag) {
                    this.antiTags = this.antiTags.filter(t => t !== tag);
                    this.renderAntiTags();
                    await this.saveAntiTags();
                }

                async saveAntiTags() {
                    if (this.antiTagStatus) {
                        this.antiTagStatus.style.opacity = '1';
                        this.antiTagStatus.innerText = 'Enregistrement...';
                        this.antiTagStatus.className = 'mc-save-status saving';
                    }

                    const formData = new FormData();
                    formData.append('action', 'mc_update_antitags_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('antitags', JSON.stringify(this.antiTags));

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();
                        if (result.success) {
                            this.antiTags = Array.isArray(result.data.antitags) ? result.data.antitags : this.antiTags;
                            this.renderAntiTags();
                            if (this.antiTagStatus) {
                                this.antiTagStatus.innerText = '✓ Enregistré';
                                this.antiTagStatus.className = 'mc-save-status saved';
                                setTimeout(() => {
                                    this.antiTagStatus.style.opacity = '0';
                                    setTimeout(() => { this.antiTagStatus.innerText = ''; this.antiTagStatus.className = 'mc-save-status'; }, 300);
                                }, 2000);
                            }
                        } else if (this.antiTagStatus) {
                            this.antiTagStatus.innerText = result.data.message || 'Erreur';
                            this.antiTagStatus.style.color = 'red';
                        }
                    } catch (error) {
                        if (this.antiTagStatus) {
                            this.antiTagStatus.innerText = 'Erreur réseau';
                            this.antiTagStatus.style.color = 'red';
                        }
                    }
                }

                async saveField(inputElement) {
                    const fieldName = inputElement.getAttribute('data-field');
                    const newValue  = inputElement.value;
                    const statusSpan = inputElement.nextElementSibling;

                    // Affichage visuel "Enregistrement..."
                    statusSpan.innerText = "Saving...";
                    statusSpan.className = "mc-save-status saving";

                    const formData = new FormData();
                    formData.append('action', 'mc_update_proche_field');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('field', fieldName);
                    formData.append('value', newValue);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();

                        if (result.success) {
                            // Affichage visuel "OK"
                            statusSpan.innerText = "✓ Enregistré";
                            statusSpan.className = "mc-save-status saved";
                            
                            // Si on a modifié le prénom, on met à jour le titre de la page en direct
                            if (fieldName === 'prenom') {
                                const elPrenom = document.getElementById('header-prenom');
                                if (elPrenom) elPrenom.innerText = newValue;
                            }
                            if (fieldName === 'nom') {
                                const elNom = document.getElementById('header-nom');
                                if (elNom) elNom.innerText = newValue;
                            }

                            // Disparition du message après 2 secondes
                            setTimeout(() => {
                                statusSpan.style.opacity = '0';
                                setTimeout(() => { statusSpan.className = "mc-save-status"; statusSpan.style.opacity = ''; statusSpan.innerText = ""; }, 300);
                            }, 2000);

                        } else {
                            statusSpan.innerText = "Erreur";
                            statusSpan.style.color = "red";
                        }
                    } catch (error) {
                        statusSpan.innerText = "Erreur réseau";
                        statusSpan.style.color = "red";
                    }
                }

                async toggleTag(pillElement) {
                    const termId = pillElement.getAttribute('data-term-id');
                    const isCurrentlyActive = pillElement.classList.contains('active');
                    const statusSpan = document.getElementById('tag-save-status');

                    // --- NOUVEAUTÉ : VERIFICATION DE LA LIMITE DE 10 ---
                    if (!isCurrentlyActive) {
                        // On compte combien de pastilles ont la classe 'active'
                        const activeCount = document.querySelectorAll('.mc-tag-pill.active').length;
                        if (activeCount >= 10) {
                            alert("Pour des suggestions optimales, veuillez ne pas dépasser 10 centres d'intérêt.");
                            return; // On arrête tout, la requête AJAX ne part pas
                        }
                    }

                    const subAction = isCurrentlyActive ? 'remove' : 'add';

                    // 1. Affichage "Enregistrement..."
                    if (statusSpan) {
                        statusSpan.style.opacity = '1';
                        statusSpan.innerText = "Enregistrement...";
                        statusSpan.className = "mc-save-status saving";
                    }

                    // Feedback visuel immédiat
                    if (isCurrentlyActive) {
                        pillElement.classList.remove('active');
                    } else {
                        pillElement.classList.add('active');
                    }

                    const formData = new FormData();
                    formData.append('action', 'mc_toggle_tag_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('term_id', termId);
                    formData.append('sub_action', subAction);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();
                        
                        if (result.success) {
                            // 2. Succès : Affichage "Enregistré"
                            if (statusSpan) {
                                statusSpan.innerText = "✓ Enregistré";
                                statusSpan.className = "mc-save-status saved";
                                setTimeout(() => {
                                    statusSpan.style.opacity = '0';
                                    setTimeout(() => { statusSpan.innerText = ""; statusSpan.className = "mc-save-status"; }, 300);
                                }, 2000);
                            }
                        } else {
                            throw new Error(result.data.message);
                        }
                    } catch (error) {
                        // 3. Annulation visuelle en cas d'erreur
                        if (isCurrentlyActive) {
                            pillElement.classList.add('active');
                        } else {
                            pillElement.classList.remove('active');
                        }
                        
                        if (statusSpan) {
                            statusSpan.innerText = "Erreur de sauvegarde";
                            statusSpan.className = "mc-save-status";
                            statusSpan.style.color = "red";
                        }
                    }
                }

                async submitNewDate(e) {
                    e.preventDefault();
                    const btn = document.getElementById('btn-submit-date');
                    btn.innerText = "Enregistrement...";
                    btn.disabled = true;

                    const formData = new FormData();
                    formData.append('action', 'mc_add_event_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('label', document.getElementById('modal_label').value);
                    formData.append('date', document.getElementById('modal_date').value);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();
                        if (result.success) {
                            window.location.reload(); // Recharge la page pour afficher la nouvelle date
                        } else {
                            alert(result.data.message || "Erreur lors de l'enregistrement.");
                            btn.innerText = "Enregistrer la date";
                            btn.disabled = false;
                        }
                    } catch (error) {
                        alert("Erreur de connexion.");
                        btn.innerText = "Enregistrer la date";
                        btn.disabled = false;
                    }
                }

                async deleteEvent(btnElement) {
                    if (!confirm("Voulez-vous vraiment supprimer cet événement ?")) return;

                    const index = btnElement.getAttribute('data-index');
                    const formData = new FormData();
                    formData.append('action', 'mc_remove_event_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('event_index', index);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result = await response.json();
                        if (result.success) {
                            window.location.reload(); // Indispensable pour réaligner les index du tableau
                        } else {
                            alert(result.data.message);
                        }
                    } catch (error) {
                        alert("Erreur réseau lors de la suppression.");
                    }
                }
            
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cFicheManager();
            });
        </script>

        <?php
        return ob_get_clean();
    }
}

new cViewFicheProche();