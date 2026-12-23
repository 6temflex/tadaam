<?php
// --------------------------------------------------------------------------------
//
//      actions possibles pour les CLIENTS / EMISSAIREs
//      pour gérer leurs données et préférences
// --------------------------------------------------------------------------------
//
//
//
//
//
//
//
// --------------------------------------------------------------------------------



// =================================================================================
//
// ajout des shortcodes
//
// =================================================================================
// affichage globale de la page profil
add_shortcode('market_mes_donnees', 'market_render_mes_donnees_page');

// =================================================================================
//
// ajout des actions
//
// =================================================================================
/**
 * TRAITEMENT AJAX : Auto-sauvegarde du profil Client/Émissaire
 */
add_action('wp_ajax_market_auto_save_profile', 'market_handle_auto_save_profile');



// =================================================================================
//
// FONCTIONS
//
// =================================================================================

/**
 * SHORTCODE PRINCIPAL : [market_mes_donnees]
 * Gère l'affichage global de la page de profil avec onglets
 */

function market_render_mes_donnees_page() 
{
    if (!is_user_logged_in()) return '<div class="alert alert-warning">Connectez-vous.</div>';
    
    $current_user_id = get_current_user_id();
    $client = new cClient(['wpUserID' => $current_user_id]);
    $nonce = wp_create_nonce('market_profile_nonce');

    ob_start();
    ?>
    
    <style>
        /* Amélioration visuelle des onglets pour coller au thème moderne */
        .profile-custom-tabs {
            border-bottom: 2px solid #e9ecef;
        }
        .profile-custom-tabs .nav-link {
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            border: none;
            border-bottom: 3px solid transparent;
            padding: 12px 20px;
            background: transparent;
            transition: all 0.3s ease;
        }
        .profile-custom-tabs .nav-link:hover {
            color: #8A1538;
        }
        .profile-custom-tabs .nav-link.active {
            color: #8A1538;
            border-bottom: 3px solid #8A1538;
            background: transparent;
        }
        /* Style des inputs pour un look "Pro" */
        .pro-input {
            background-color: #f8f9fa !important;
            border: 1px solid #e9ecef !important;
            border-radius: 8px !important;
            font-size: 0.95rem;
            padding: 10px 15px;
            box-shadow: none !important;
            transition: border-color 0.3s ease;
        }
        .pro-input:focus {
            border-color: #8A1538 !important;
            background-color: #ffffff !important;
        }
    </style>

    <!-- LE TOAST A ETE DEPLACE ICI POUR ETRE VISIBLE SUR TOUS LES ONGLETS -->
    <div id="save-toast" class="position-fixed top-0 end-0 p-3" style="z-index: 1050; display: none;">
        <div class="toast align-items-center text-white bg-success border-0 show shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 10px;">
            <div class="d-flex p-1">
                <div class="toast-body fw-bold fs-6">
                    <i class="fas fa-check-circle me-2 fs-5 align-middle"></i> <span id="toast-msg" class="align-middle">Modifications enregistrées</span>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN DU DEPLACEMENT -->

    <?php
        // ----------------------------------------------
        // C'est la validation de la création du compte client STRIPE pour l'emissaire
        // ----------------------------------------------
        if (isset($_GET['stripe_status'])) 
        {
            if ($_GET['stripe_status'] === 'success') 
            {
                echo '<div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i><strong>Félicitations !</strong> Votre compte de paiement sécurisé Stripe a été configuré et lié avec succès. Vous pouvez maintenant recevoir vos gains.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      </div>';
            } 
            elseif ($_GET['stripe_status'] === 'refresh') 
            {
                echo '<div class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>La session de configuration Stripe a expiré ou a été interrompue. Veuillez réessayer.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      </div>';
            }
        }
    ?>


    <div class="container my-2">
        <!-- Navigation modernisée -->
        <ul class="nav nav-tabs nav-justified mb-4 profile-custom-tabs" id="profileTabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#content-perso" role="tab">Données Perso</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#content-emissaire" role="tab">Émissaire</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#content-prefs" role="tab">Préférences</a></li>
        </ul>
        
        <div class="tab-content">
            <div class="tab-pane fade show active" id="content-perso"><?php echo market_render_tab_perso($client, $nonce); ?></div>
            <div class="tab-pane fade" id="content-emissaire"><?php echo market_render_tab_emissaire($client); ?></div>
            <div class="tab-pane fade" id="content-prefs"><?php echo market_render_tab_prefs($client, $nonce); ?></div>
        </div>
    </div>

    <script>
    (function() {
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
        const ajaxNonce = '<?php echo $nonce; ?>';

        window.autoSaveField = function(fieldName, fieldValue) {
            const formData = new FormData();
            formData.append('action', 'market_auto_save_profile');
            formData.append('security', ajaxNonce);
            formData.append('field', fieldName);
            
            if (typeof fieldValue === 'object') {
                for (const key in fieldValue) {
                    formData.append('value[' + key + ']', fieldValue[key]);
                }
            } else {
                formData.append('value', fieldValue);
            }

            fetch(ajaxUrl, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => { if(data.success) console.log("Saved:", fieldName); });
        };

        // Initialisation globale au chargement
        document.addEventListener('DOMContentLoaded', function() {
            // Écouteurs pour les inputs auto-save
            document.querySelectorAll('.auto-save, .auto-save-pref').forEach(input => {
                input.addEventListener('change', function() {
                    let val = this.type === 'checkbox' ? this.checked : this.value;
                    window.autoSaveField(this.name, val);
                });
            });

            // Google Places (si présent)
            if (typeof google !== 'undefined' && document.getElementById('search_profile_address')) {
                const input = document.getElementById('search_profile_address');
                const autocomplete = new google.maps.places.Autocomplete(input, { types: ['geocode'], componentRestrictions: {country: 'fr'} });
                autocomplete.addListener('place_changed', function() {
                    const place = autocomplete.getPlace();
                    if (!place.geometry) return;
                    window.autoSaveField('address', {
                        STREET: place.name, 
                        lat: place.geometry.location.lat(), 
                        lng: place.geometry.location.lng()
                    });
                });
            }
        });
    })();
    </script>
    <?php
    return ob_get_clean();
}

// ===========================================================================================
// SOUS-FONCTIONS DE RENDU (Pour la lisibilité)
// ===========================================================================================

/**
 * Rendu de l'onglet : Données Personnelles avec Auto-save AJAX
 */
function market_render_tab_perso($client) 
{
    ob_start();
    $nonce = wp_create_nonce('market_profile_nonce');
    ?>
    
    <div class="card border-0 shadow-sm rounded-4 mb-2">
        <div class="card-body p-4">
            <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                    <i class="fas fa-id-card"></i>
                </div>
                <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Mes informations</h5>
            </div>
            
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group mb-1">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-1" for="profile_prenom">Prénom</label>
                                <input type="text" id="profile_prenom" name="prenom" class="form-control pro-input auto-save" value="<?php echo esc_attr($client->getPrenom()); ?>" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-1">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-1" for="profile_nom">Nom</label>
                                <input type="text" id="profile_nom" name="nom" class="form-control pro-input auto-save" value="<?php echo esc_attr($client->getNom()); ?>" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-1">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-1" for="profile_email">Adresse Email</label>
                                <input type="email" id="profile_email" name="email" class="form-control pro-input auto-save" value="<?php echo esc_attr($client->getEmail()); ?>" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-1">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-1" for="profile_tel">Téléphone</label>
                                <input type="tel" id="profile_tel" name="tel" class="form-control pro-input auto-save" value="<?php echo esc_attr($client->getTelephone()); ?>" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 d-flex flex-column justify-content-center align-items-center text-center border-start">
                    <div class="mb-2">
                        <?php 
                        // Récupération de l'avatar via Gravatar
                        $avatar_url = get_avatar_url($client->getUserID(), ['size' => 150]); 
                        ?>
                        <img src="<?php echo esc_url($avatar_url); ?>" class="rounded-circle shadow-sm border border-light" width="100" height="100" alt="Avatar">
                    </div>
                    <p class="small text-muted mb-2">Photo de profil</p>
                    <a href="https://fr.gravatar.com/" target="_blank" class="btn btn-sm" style="background-color: #8A1538; color: #fff; border-radius: 20px; font-size: 0.75rem;">
                        Changer sur Gravatar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-2">
        <div class="card-body p-4">
            <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Localisation</h5>
            </div>
            
            <p class="text-muted small mb-3">Modifiez votre adresse en la recherchant ci-dessous. Votre position de recherche pour les missions s'ajustera automatiquement.</p>
            
            <div class="form-group mb-2">
                <input type="text" id="search_profile_address" class="form-control pro-input fw-bold" placeholder="Commencez à taper votre adresse..." value="<?php echo esc_attr($client->getAdresseFormatee()); ?>" />
            </div>
            
            <div class="text-success small fw-bold mt-2" id="address-status" style="display: none;">
                <i class="fas fa-satellite-dish me-1"></i> Coordonnées GPS synchronisées avec succès
            </div>
        </div>
    </div>

    <?php
    return ob_get_clean();
}

/**
 * Rendu de l'onglet : Profil Émissaire
 */
/**
 * Rendu de l'onglet : Profil Émissaire
 * Contient les informations métier, les statistiques et les documents
 */
function market_render_tab_emissaire($client) 
{
    ob_start();
    ?>
    <div class="row g-4">
        
        <div class="col-lg-5">
            
            <?php
            // Récupération du statut via le getter
            $status = $client->getEmissaireStatus();
            // Configuration par défaut (Dossier incomplet / Aucun document)
            $status_text = "Profil incomplet";
            $status_desc = "Veuillez charger vos documents légaux pour soumettre votre profil émissaire à la validation.";
            $bg_color    = "rgba(108, 117, 125, 0.1)"; // Gris clair
            $text_color  = "#6c757d"; // Gris foncé (muted)
            $icon        = "fas fa-file-signature";

            // Personnalisation selon le statut
            if ($status === 'en_attente') {
                $status_text = "En attente de validation";
                $status_desc = "Votre dossier est en cours de vérification par nos équipes.";
                $bg_color    = "rgba(138, 21, 56, 0.1)"; // Ton Bordeaux en transparence
                $text_color  = "#8A1538"; // Ton Bordeaux
                $icon        = "fas fa-hourglass-half";
            } elseif ($status === 'valide') {
                $status_text = "Profil vérifié et actif";
                $status_desc = "Félicitations ! Vous pouvez dès à présent accepter des missions de livraison.";
                $bg_color    = "rgba(40, 167, 69, 0.1)"; // Vert succès en transparence
                $text_color  = "#28a745"; // Vert succès
                $icon        = "fas fa-check-circle";
            } elseif ($status === 'refuse') {
                $status_text = "Dossier refusé";
                $status_desc = "Vos documents ne sont pas conformes. Veuillez charger de nouveaux fichiers pour relancer la vérification.";
                $bg_color    = "rgba(220, 53, 69, 0.1)"; // Rouge danger en transparence
                $text_color  = "#dc3545"; // Rouge danger
                $icon        = "fas fa-exclamation-triangle";
            }
            ?>

            <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: #fdfbfb;">
                <div class="card-body p-4 text-center">
                    <h6 class="text-uppercase text-muted small fw-bold mb-3">Statut du compte</h6>
                    <div class="d-inline-block px-4 py-2 rounded-pill" style="background-color: <?php echo esc_attr($bg_color); ?>; color: <?php echo esc_attr($text_color); ?>;">
                        <i class="<?php echo esc_attr($icon); ?> me-2"></i> <span class="fw-bold"><?php echo esc_html($status_text); ?></span>
                    </div>
                    <p class="small text-muted mt-3 mb-0"><?php echo esc_html($status_desc); ?></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                        <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Ma Fiabilité</h5>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <p class="mb-0 text-muted fw-bold small text-uppercase">Missions réalisées</p>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo esc_html($client->getMissionsCompleted()); ?></h3>
                        </div>
                        <div class="text-end">
                            <p class="mb-0 text-muted fw-bold small text-uppercase">Ponctualité</p>
                            <h3 class="fw-bold mb-0" style="color: #28a745;">
                                <?php echo esc_html($client->getPunctualityScore()); ?>%
                            </h3>
                        </div>
                    </div>
                    
                    <div class="progress" style="height: 10px; border-radius: 5px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?php echo esc_attr($client->getPunctualityScore()); ?>%;" 
                             aria-valuenow="<?php echo esc_attr($client->getPunctualityScore()); ?>" 
                             aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="col-lg-7">
            
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                        <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                            <i class="fas fa-motorcycle"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Profil de livraison</h5>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase mb-1" for="emissaire_bio">Ma présentation / Mes atouts</label>
                        <textarea id="emissaire_bio" name="bio" class="form-control pro-input auto-save" rows="3" placeholder="Ex: Habitué aux colis fragiles..."><?php echo esc_textarea($client->getBio()); ?></textarea>
                    </div>

                    <div class="form-group mb-2">
                        <label class="form-label fw-bold text-muted small text-uppercase mb-1" for="emissaire_vehicle">Véhicule principal utilisé</label>
                        <select id="emissaire_vehicle" name="vehicleType" class="form-select pro-input auto-save">
                            <option value="" disabled <?php selected($client->getVehicleType(), ''); ?>>Sélectionnez...</option>
                            <option value="velo" <?php selected($client->getVehicleType(), 'velo'); ?>>🚲 Vélo</option>
                            <option value="scooter" <?php selected($client->getVehicleType(), 'scooter'); ?>>🛵 Scooter</option>
                            <option value="voiture" <?php selected($client->getVehicleType(), 'voiture'); ?>>🚗 Voiture</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                        <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                            <i class="fas fa-file-upload"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Documents légaux</h5>
                    </div>
                    
                    <?php 
                    $docs_to_upload = [
                        'identite' => 'Pièce d\'identité',
                        'assurance' => 'Attestation d\'assurance'
                    ];

                    // $debug_docs = $client->getDocumentOne('identite');
                    // echo '<pre>DEBUG: '; print_r($debug_docs); echo '</pre>';

                    foreach($docs_to_upload as $key => $label): 
                        $doc = $client->getDocumentOne($key);
                        $url = is_array($doc) ? $doc['url'] : '';
                        $hasDoc = !empty($url);
                    ?>

                    <div class="mb-4">
                        <form method="post" enctype="multipart/form-data" action="<?php echo admin_url('admin-post.php'); ?>">
                            <input type="hidden" name="action" value="market_upload_doc">
                            <input type="hidden" name="doc_type" value="<?php echo $key; ?>">
                            <input type="hidden" name="doc_nonce" value="<?php echo wp_create_nonce('market_upload_nonce'); ?>">
                            
                            <label class="form-label small fw-bold text-muted"><?php echo $label; ?></label>
                            
                            <div class="input-group">
                                <input type="file" 
                                       class="form-control pro-input mt-0" 
                                       name="doc_file" 
                                       style="height: 45px !important;" 
                                       required>
                                
                                <button type="submit" 
                                        class="btn m-0" 
                                        style="background-color: #8A1538; color: white; height: 45px !important; padding: 0 20px;">
                                    Envoyer
                                </button>
                            </div>

                            <div class="form-text small text-muted mt-1">
                                <?php echo $hasDoc ? 'Un document existe. Chargez-en un nouveau pour le remplacer.' : 'Aucun document chargé.'; ?>
                            </div>
                            
                            <?php if($hasDoc): ?>
                                <a href="<?php echo esc_url($url); ?>" target="_blank" class="small text-primary fw-bold">
                                    <i class="fas fa-eye me-1"></i> Voir le document actuel
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php
            // ---------------------------------------------------------
            // BLOC : CONFIGURATION DES PAIEMENTS (STRIPE CONNECT)
            // ---------------------------------------------------------
            $stripe_connect_id = get_user_meta($client->getUserID(), '_stripe_connect_id', true);
            $has_stripe_account = !empty($stripe_connect_id);
            ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: <?php echo $has_stripe_account ? '#f8fff9' : '#f8f9fa'; ?>; border: 2px <?php echo $has_stripe_account ? 'solid #28a745' : 'dashed #dee2e6'; ?> !important;">
                <div class="card-body p-4 text-center">
                    
                    <?php if ($has_stripe_account): ?>
                        <i class="fas fa-check-circle fs-1 text-success mb-3"></i>
                        <h5 class="fw-bold text-dark text-uppercase mb-2">Compte bancaire lié</h5>
                        <p class="text-muted small mb-4">Votre profil de paiement est actif. Vous pouvez mettre à jour vos coordonnées bancaires directement sur notre partenaire sécurisé Stripe.</p>
                        
                        <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                            <input type="hidden" name="action" value="market_stripe_onboarding">
                            <input type="hidden" name="stripe_nonce" value="<?php echo wp_create_nonce('market_stripe_nonce'); ?>">
                            <button type="submit" class="btn btn-outline-success fw-bold rounded-pill px-4">
                                <i class="fas fa-external-link-alt me-2"></i>Gérer mes paiements
                            </button>
                        </form>

                    <?php else: ?>
                        <i class="fas fa-credit-card fs-1 text-muted mb-3 opacity-50"></i>
                        <h5 class="fw-bold text-muted text-uppercase mb-2">Configuration des paiements</h5>
                        <p class="text-muted small mb-4">Pour recevoir l'argent de vos courses, vous devez configurer un compte de reversement sécurisé chez notre partenaire Stripe.</p>
                        
                        <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                            <input type="hidden" name="action" value="market_stripe_onboarding">
                            <input type="hidden" name="stripe_nonce" value="<?php echo wp_create_nonce('market_stripe_nonce'); ?>">
                            <button type="submit" class="btn text-white fw-bold rounded-pill px-4 shadow-sm" style="background-color: #6772E5;">
                                <i class="fab fa-stripe-s me-2"></i>Configurer mon compte bancaire
                            </button>
                        </form>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

            


/**
 * Rendu de l'onglet : Préférences
 */
function market_render_tab_prefs($client) {
    ob_start();
    ?>
    
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: #fff3cd; border-left: 5px solid #ffc107 !important;">
        <div class="card-body p-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1 text-warning text-darken-2 text-uppercase">
                    <i class="fas fa-bed me-2"></i>Mode "Ne pas déranger"
                </h5>
                <p class="small text-muted mb-0">Activez ce mode pour suspendre temporairement toutes vos alertes (vacances, pause, etc.). Vous pourrez toujours consulter les missions manuellement.</p>
            </div>
            <div class="form-check form-switch fs-4">
                <input class="form-check-input auto-save-pref" type="checkbox" role="switch" id="pref_dnd" name="doNotDisturb" 
                       <?php checked($client->isDoNotDisturb(), true); ?> style="cursor: pointer;" />
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                        <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                            <i class="fas fa-filter"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Critères</h5>
                    </div>
                    
                    <div class="mb-4">
                        <label for="pref_rayon" class="form-label fw-bold small text-muted text-uppercase mb-1">
                            Distance maximale : <span id="radius_display" class="text-primary fs-5"><?php echo esc_html($client->getRayonRecherche()); ?></span> km
                        </label>
                        <div class="range">
                            <input type="range" class="form-range auto-save-pref" min="1" max="100" step="1" 
                                   id="pref_rayon" name="rayonRecherche" 
                                   value="<?php echo esc_attr($client->getRayonRecherche()); ?>" />
                        </div>
                        <div class="d-flex justify-content-between text-muted small mt-1">
                            <span>1 km</span>
                            <span>100 km</span>
                        </div>
                    </div>

                    <div>
                        <label for="pref_parcel" class="form-label fw-bold small text-muted text-uppercase mb-1">Taille maximale acceptée</label>
                        <select class="form-select form-control-lg pro-input auto-save-pref" id="pref_parcel" name="maxParcelSize">
                            <option value="extra" <?php selected($client->getMaxParcelSize(), 'extra'); ?>>Tous les colis (jusqu'à Très Lourd)</option>
                            <option value="heavy" <?php selected($client->getMaxParcelSize(), 'heavy'); ?>>Jusqu'à Lourd (Coffre de voiture)</option>
                            <option value="medium" <?php selected($client->getMaxParcelSize(), 'medium'); ?>>Jusqu'à Moyen (Scooter / Siège passager)</option>
                            <option value="light" <?php selected($client->getMaxParcelSize(), 'light'); ?>>Léger uniquement (Sac à dos / Vélo)</option>
                        </select>
                        <div class="form-text mt-2"><i class="fas fa-info-circle me-1"></i>Définissez ce que votre véhicule actuel vous permet de transporter.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                        <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Mes Alertes</h5>
                    </div>
                    <p class="small text-muted mb-4">Comment souhaitez-vous être informé des nouvelles missions ?</p>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input auto-save-pref" type="checkbox" role="switch" id="pref_app" name="appAutorise" 
                               <?php checked($client->isAppAutorise(), true); ?> style="transform: scale(1.3); margin-right: 10px; cursor: pointer;" />
                        <label class="form-check-label fw-bold text-muted" for="pref_app" style="cursor: pointer;">
                            <i class="fas fa-mobile-alt me-2" style="color: #8A1538;"></i>Notifications App
                        </label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input auto-save-pref" type="checkbox" role="switch" id="pref_email" name="emailAutorise" 
                               <?php checked($client->isEmailAutorise(), true); ?> style="transform: scale(1.3); margin-right: 10px; cursor: pointer;" />
                        <label class="form-check-label fw-bold text-muted" for="pref_email" style="cursor: pointer;">
                            <i class="fas fa-envelope me-2" style="color: #8A1538;"></i>Alertes Email
                        </label>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input auto-save-pref" type="checkbox" role="switch" id="pref_sms" name="smsAutorise" 
                               <?php checked($client->isSMSAutorise(), true); ?> style="transform: scale(1.3); margin-right: 10px; cursor: pointer;" />
                        <label class="form-check-label fw-bold text-muted" for="pref_sms" style="cursor: pointer;">
                            <i class="fas fa-comment-sms me-2" style="color: #8A1538;"></i>Alertes SMS (Urgences)
                        </label>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Mise à jour visuelle du Range Slider en temps réel
            const radiusSlider = document.getElementById('pref_rayon');
            const radiusDisplay = document.getElementById('radius_display');
            
            if(radiusSlider && radiusDisplay) {
                radiusSlider.addEventListener('input', function() {
                    // Utilisation de this.
                    radiusDisplay.innerText = this.value;
                });
            }

            // 2. Écouteur AJAX spécifique pour ce bloc
            document.querySelectorAll('.auto-save-pref').forEach(input => {
                input.addEventListener('change', function() {
                    let val = this.type === 'checkbox' ? this.checked : this.value;
                    
                    if (typeof window.autoSaveField === 'function') {
                        // Utilisation de this.
                        window.autoSaveField(this.name, val);
                    } else {
                        console.error("La fonction d'auto-sauvegarde n'est pas chargée. Vérifiez l'onglet Données Personnelles.");
                    }
                });
            });
        });
    </script>
    <?php
    return ob_get_clean();
}

/**
 * TRAITEMENT AJAX : Auto-sauvegarde du profil Client/Émissaire
 */
function market_handle_auto_save_profile() {
    if (!check_ajax_referer('market_profile_nonce', 'security', false)) {
        wp_send_json_error(['message' => 'Session expirée.']);
    }

    $user_id = get_current_user_id();
    if (!$user_id) wp_send_json_error(['message' => 'Non connecté.']);

    $client = new cClient(['wpUserID' => $user_id]);
    if ($client->ID() <= 0) wp_send_json_error(['message' => 'Profil introuvable.']);

    $field = sanitize_text_field($_POST['field']);
    $value = $_POST['value'];
    
    $update_args = [];

    if ($field === 'address' && is_array($value)) {
        $update_args['adressDelivery'] = [
            'STREET'  => sanitize_text_field($value['STREET'] ?? ''),
            'CP'      => sanitize_text_field($value['CP'] ?? ''),
            'CITY'    => sanitize_text_field($value['CITY'] ?? ''),
            'COUNTRY' => 'France'
        ];
        if (isset($value['lat']) && isset($value['lng'])) {
            $update_args['geolocationClient'] = [
                'latitude'  => (float)$value['lat'],
                'longitude' => (float)$value['lng']
            ];
        }
    } else {
        $update_args[$field] = is_string($value) ? sanitize_text_field($value) : $value;
    }

    try {
        $client->update($update_args);
        wp_send_json_success(['message' => 'Enregistré']);
    } catch (Exception $e) {
        wp_send_json_error(['message' => $e->getMessage()]);
    }

    // 3. FORCE LA FIN POUR ÉVITER LES SORTIES PARASITES
    wp_die();
}



add_action('admin_post_market_upload_doc', 'market_handle_doc_upload');
function market_handle_doc_upload() 
{
    // 1. Sécurité
    if (!isset($_POST['doc_nonce']) || !wp_verify_nonce($_POST['doc_nonce'], 'market_upload_nonce')) {
        wp_die('Accès non autorisé.');
    }

    $user_id = get_current_user_id();
    $client = new cClient(['wpUserID' => $user_id]);

    // DEBUG : Si le client n'existe pas, on arrête tout
    if ($client->ID() <= 0) {
        wp_die('Profil client introuvable pour cet utilisateur (ID: ' . $user_id . ')');
    }
    
    // 2. Vérification du fichier
    if (!empty($_FILES['doc_file']) && $_FILES['doc_file']['error'] === UPLOAD_ERR_OK && !empty($_POST['doc_type'])) 
    {
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        
        // On tente l'upload
        $attachment_id = media_handle_upload('doc_file', $client->ID());
        
        if (is_wp_error($attachment_id)) {
            // DEBUG : Affiche l'erreur si l'upload échoue
            wp_die('Erreur d\'upload : ' . $attachment_id->get_error_message());
        } else {
            // Succès
            $url = wp_get_attachment_url($attachment_id);
            $client->setDocumentOne($_POST['doc_type'], $url);
        }
    } else {
        // DEBUG : Si le fichier est vide ou erreur d'upload
        wp_die('Erreur : Aucun fichier reçu ou erreur d\'upload (Code: ' . ($_FILES['doc_file']['error'] ?? 'inconnu') . ')');
    }

    wp_redirect(wp_get_referer());
    exit;
}






// =================================================================================
// TRAITEMENT POST : Initialisation Stripe Connect (Onboarding)
// =================================================================================
add_action('admin_post_market_stripe_onboarding', 'market_handle_stripe_onboarding');

function market_handle_stripe_onboarding() 
{
    // 1. Sécurité anti-CSRF
    if (!isset($_POST['stripe_nonce']) || !wp_verify_nonce($_POST['stripe_nonce'], 'market_stripe_nonce')) {
        wp_die('Accès non autorisé ou session expirée.');
    }

    $user_id = get_current_user_id();
    if ($user_id <= 0) {
        wp_die('Vous devez être connecté pour effectuer cette action.');
    }

    // 2. Préparation des URLs de retour pour l'API Stripe
    // wp_get_referer() permet de renvoyer l'utilisateur exactement sur l'onglet d'où il vient
    $base_url = wp_get_referer() ?: site_url('/mon-profil/');
    
    // On ajoute des paramètres GET pour afficher des messages de succès/erreur au retour
    $url_succes = add_query_arg('stripe_status', 'success', $base_url);
    $url_refresh = add_query_arg('stripe_status', 'refresh', $base_url);

    // 3. Appel de la passerelle Stripe
    $gateway = new cStripeGateway();
    $onboarding_url = $gateway->getEmissaireOnboardingLink($user_id, $url_succes, $url_refresh);

    // 4. Redirection
    if ($onboarding_url) {
        wp_redirect($onboarding_url);
        exit;
    } else {
        wp_die('Erreur lors de la communication avec notre partenaire bancaire Stripe. Veuillez réessayer plus tard.');
    }
}




?>