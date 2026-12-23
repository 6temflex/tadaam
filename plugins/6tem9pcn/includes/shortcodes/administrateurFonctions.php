<?php
// --------------------------------------------------------------------------------
//
//		actions possibles pour les MISSIONS
//		coté EMISSAIRE (livreur)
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
// Liste des Emissaires à valider
// avec option ex : [liste_emissaires status="refuse"] par defaut "en-attente"
add_shortcode('liste_emissaires_en_attente', 'market_render_admin_emissaires_queue');

// =================================================================================
//
// ajout des actions
//
// =================================================================================
// validation emissaire
add_action('admin_post_market_admin_validate_emissaire', 'handle_market_admin_validate');
// refus emissaire
add_action('admin_post_market_admin_refuse_emissaire', 'handle_market_admin_refuse');



// =================================================================================
//
// FONCTIONS
//
// =================================================================================
// --------------------------------------------------------------------------------
// 
// --------------------------------------------------------------------------------
// On renomme le shortcode pour que ce soit plus générique
add_shortcode('liste_emissaires', 'market_render_admin_emissaires_queue');

function market_render_admin_emissaires_queue($atts) 
{
    // 1. Gestion des arguments du shortcode
    $a = shortcode_atts([
        'status' => 'en_attente' // Statut par défaut si non précisé
    ], $atts);

    $status_cible = sanitize_text_field($a['status']);

    // 2. Contrôle d'accès
    $admin = new cAdministrateur(get_current_user_id());
    if (!$admin->estAdmin()) {
        return '<div class="alert alert-danger">Accès refusé. Privilèges administrateur requis.</div>';
    }

    // 3. Requête WP_Query avec le statut dynamique
    $args = [
        'post_type'      => CPT_Client::fGetSlug(),
        'posts_per_page' => -1,
        'meta_query'     => [
            [
                'key'     => 'emissaire_status',
                'value'   => $status_cible,
                'compare' => '='
            ]
        ]
    ];
    $query = new WP_Query($args);

    // Textes dynamiques selon le statut
    $titre_carte = 'Émissaires à vérifier';
    $icone_carte = 'fa-user-shield';
    $couleur_carte = '#8A1538';
    $message_vide = 'Aucun profil émissaire n\'est en attente de validation.';

    if ($status_cible === 'refuse') {
        $titre_carte = 'Émissaires refusés';
        $icone_carte = 'fa-user-times';
        $couleur_carte = '#dc3545'; // Rouge
        $message_vide = 'Aucun profil n\'a été refusé.';
    } elseif ($status_cible === 'valide') {
        $titre_carte = 'Émissaires actifs';
        $icone_carte = 'fa-user-check';
        $couleur_carte = '#28a745'; // Vert
        $message_vide = 'Aucun émissaire actif pour le moment.';
    }

    // 4. Affichage si vide
    if (!$query->have_posts()) {
        return '<div class="alert alert-borderless shadow-sm rounded-4 p-4 text-center text-muted" style="background-color: #fdfbfb;">
                    <i class="fas ' . esc_attr($icone_carte) . ' fs-2 mb-3" style="color: ' . esc_attr($couleur_carte) . ';"></i><br>
                    ' . esc_html($message_vide) . '
                </div>';
    }

    // 5. Rendu du tableau
    ob_start();
    ?>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            
            <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: <?php echo esc_attr($couleur_carte); ?>;">
                    <i class="fas <?php echo esc_attr($icone_carte); ?>"></i>
                </div>
                <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;"><?php echo esc_html($titre_carte); ?></h5>
            </div>

            <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="text-uppercase small fw-bold text-muted">Inscription</th>
                        <th scope="col" class="text-uppercase small fw-bold text-muted">Émissaire</th>
                        <th scope="col" class="text-uppercase small fw-bold text-muted">Contact</th>
                        <th scope="col" class="text-uppercase small fw-bold text-muted">Transport</th>
                        <th scope="col" class="text-uppercase small fw-bold text-muted">Documents</th>
                        <th scope="col" class="text-uppercase small fw-bold text-muted">Stripe Connect</th> 
                        <th scope="col" class="text-uppercase small fw-bold text-muted">Profil</th> 
                        <th scope="col" class="text-uppercase small fw-bold text-muted text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while ($query->have_posts()) : $query->the_post(); 
                        
                        $user_id = get_post_field('post_author', get_the_ID());
                        $client = new cClient(['ID' => get_the_ID()]); 
                        
                        $docIdentite       = $client->getDocumentOne('identite');
                        $docAssurance      = $client->getDocumentOne('assurance');
                        $docResponsabilite = $client->getDocumentOne('responsabilite');
                        $docKbis           = $client->getDocumentOne('kbis');
                        
                        // Récupération du jeton Stripe Connect lié à l'auteur
                        $stripe_id  = $client->getStripeAccountID();
                        $is_complet = $client->estProfilComplet();
                    ?>
                    <tr>
                        <td>
                            <?php
                                if ($status_cible === 'valide') 
                                {
                                    $auditData = $client->getAuditValidation();
                                    $dateValidation = '';
                                    $adminID = '';

                                    if (!empty($auditData)) {
                                        foreach (array_reverse($auditData) as $entry) {
                                            if ($entry['action'] === 'validation_emissaire') 
                                            {
                                                $dateValidation = $entry['date'];
                                                $adminID = $entry['admin_id'];
                                                break;
                                            }
                                        }
                                    }
                                }
                            ?>
                            <div class="small fw-bold">Inscrit:</div>
                            <div class="small text-muted mb-2"><?php echo esc_html($client->getMembreDepuis('d/m/Y')); ?></div>
                            
                            <?php 
                                if (!empty($dateValidation)): 
                                    $admin_user = get_userdata($adminID);
                                    $admin_name = $admin_user ? $admin_user->display_name : 'Admin #' . $adminID;
                            ?>
                                <div class="small fw-bold text-success">Validé le:</div>
                                <div class="small text-muted">
                                    <?php echo date('d/m/Y H:i', strtotime($dateValidation)); ?>
                                    <br>
                                    <span class="badge bg-light text-dark border cursor-help" 
                                          data-bs-toggle="tooltip" 
                                          data-bs-placement="top" 
                                          title="Validé par : <?php echo esc_attr($admin_name); ?>">
                                        <i class="fas fa-user-shield me-1"></i> #<?php echo esc_html($adminID); ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td>
                            <div class="fw-bold text-dark">
                                <a href="<?php echo get_home_url().'/espace-admin-fiche-client/?client_id='.$client->ID(); ?>">
                                <?php echo esc_html(method_exists($client, 'getPrenomNom') ? $client->getPrenomNom() : $client->getPrenom() . ' ' . $client->getNom()); ?>
                                </a>
                            </div>
                        </td>
                        
                        <td>
                            <div class="small text-muted"><i class="fas fa-envelope me-1"></i> <?php echo esc_html($client->getEmail()); ?></div>
                            <?php 
                            $phone = method_exists($client, 'getTelephone') ? $client->getTelephone() : (method_exists($client, 'getPhone') ? $client->getPhone() : '');
                            if (!empty($phone)): ?>
                                <div class="small text-muted mt-0"><i class="fas fa-phone me-1"></i> <?php echo esc_html($phone); ?></div>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="fas fa-motorcycle me-1"></i> <?php echo esc_html(ucfirst($client->getVehicleType() ?: 'Non renseigné')); ?>
                            </span>
                        </td>
                        
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <?php if (!empty($docIdentite['url'])) : ?>
                                    <a href="<?php echo esc_url($docIdentite['url']); ?>" target="_blank" class="badge bg-primary text-decoration-none" title="Identité">ID</a>
                                <?php else: ?>
                                    <span class="badge bg-danger text-white" title="Identité manquante">ID</span>
                                <?php endif; ?>

                                <?php if (!empty($docAssurance['url'])) : ?>
                                    <a href="<?php echo esc_url($docAssurance['url']); ?>" target="_blank" class="badge bg-secondary text-decoration-none" title="Assurance">Assur.</a>
                                <?php endif; ?>

                                <?php if (!empty($docResponsabilite['url'])) : ?>
                                    <a href="<?php echo esc_url($docResponsabilite['url']); ?>" target="_blank" class="badge bg-info text-decoration-none" title="Responsabilité Civile">RC</a>
                                <?php endif; ?>

                                <?php if (!empty($docKbis['url'])) : ?>
                                    <a href="<?php echo esc_url($docKbis['url']); ?>" target="_blank" class="badge bg-dark text-decoration-none" title="KBIS">KBIS</a>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td>
                            <?php if (!empty($stripe_id)) : ?>
                                <span class="badge bg-success text-white px-2 py-1 cursor-help" data-bs-toggle="tooltip" title="ID complet : <?php echo esc_attr($stripe_id); ?>" style="font-size: 0.75rem;">
                                    <i class="fab fa-stripe me-1"></i> Lié<br><span class="text-white  pl-1 ts-07em" style="font-size: 0.7rem; font-family: monospace; font-weight: 600;"><?php echo esc_html(substr($stripe_id, 0, 11)); ?>...</span>
                                </span>
                                
                            <?php else : ?>
                                <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.75rem;">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Non configuré
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                        <?php if ($is_complet) : ?>
                            <span class="badge bg-success text-white px-2 py-1" title="Profil complet et compte Stripe actif">
                                <i class="fas fa-check-circle me-1"></i> OK
                            </span>
                        <?php else : ?>
                            <div class="d-flex flex-column gap-1">
                                    <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.7rem;">
                                        <i class="fas fa-exclamation-triangle me-1"></i> Incomplet
                                    </span>
                            </div>
                        <?php endif; ?>
                    </td>
                        
                        <td class="text-end">
                            <?php if ($status_cible !== 'valide'): ?>
                            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" class="d-inline">
                                <input type="hidden" name="action" value="market_admin_validate_emissaire">
                                <input type="hidden" name="client_id" value="<?php echo get_the_ID(); ?>">
                                <input type="hidden" name="admin_nonce" value="<?php echo wp_create_nonce('admin_decision_nonce'); ?>">
                                <button type="submit" class="btn btn-sm" style="background-color: #28a745; color: white;" title="Valider ce profil">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                            
                            <?php if ($status_cible !== 'refuse'): ?>
                            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" class="d-inline">
                                <input type="hidden" name="action" value="market_admin_refuse_emissaire">
                                <input type="hidden" name="client_id" value="<?php echo get_the_ID(); ?>">
                                <input type="hidden" name="admin_nonce" value="<?php echo wp_create_nonce('admin_decision_nonce'); ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger ms-1" title="Refuser ce profil">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; wp_reset_postdata(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
    return ob_get_clean();
}


// --------------------------------------------------------------------------------
// Hook pour la validation
// --------------------------------------------------------------------------------
function handle_market_admin_validate() 
{
    // 1. Vérification de sécurité (CSRF)
    if (!isset($_POST['admin_nonce']) || !wp_verify_nonce($_POST['admin_nonce'], 'admin_decision_nonce')) {
        wp_die('Action non autorisée.');
    }

    // 2. Exécution via la classe métier
    $admin = new cAdministrateur(get_current_user_id());
    $client_id = intval($_POST['client_id']);

    if ($admin->validerEmissaire($client_id)) 
    {
        // Optionnel : Tu pourrais déclencher un email ici pour prévenir l'émissaire
    }

    wp_redirect(wp_get_referer());
    exit;
}

// --------------------------------------------------------------------------------
// Hook pour le refus
// --------------------------------------------------------------------------------
function handle_market_admin_refuse() 
{
    if (!isset($_POST['admin_nonce']) || !wp_verify_nonce($_POST['admin_nonce'], 'admin_decision_nonce')) {
        wp_die('Action non autorisée.');
    }

    $admin = new cAdministrateur(get_current_user_id());
    $client_id = intval($_POST['client_id']);

    if ($admin->refuserEmissaire($client_id)) 
    {
        // Optionnel : Notifier le refus
    }

    wp_redirect(wp_get_referer());
    exit;
}





// 
/**
 * REQUÊTE AJAX POUR LA SAUVEGARDE CRM ADMIN
 * À placer obligatoirement dans functions.php ou un plugin actif
 */
// 1. Déclaration de l'action pour les utilisateurs connectés
add_action('wp_ajax_market_admin_update_client_data', 'market_admin_ajax_update_client_data');
// 2. Déclaration de l'action au cas où le front-end perd le contexte de session
add_action('wp_ajax_nopriv_market_admin_update_client_data', 'market_admin_ajax_update_client_data');

if (!function_exists('market_admin_ajax_update_client_data')) {
    function market_admin_ajax_update_client_data() 
    {
        // Récupération sécurisée des données POST
        $client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;
        $field     = isset($_POST['field']) ? sanitize_text_field($_POST['field']) : '';
        $value     = isset($_POST['value']) ? wp_unslash($_POST['value']) : '';

        if ($client_id === 0 || empty($field)) {
            wp_send_json_error('Données manquantes ou client introuvable.');
        }

        $client = new cClient(['ID' => $client_id]);
        $args = [];
        
        // --- TRAITEMENT DU PAQUET ADRESSE (JSON) ---
        if ($field === 'admin_address_payload') {
            $data = json_decode($value, true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                if (isset($data['adressDelivery'])) {
                    $args['adressDelivery'] = $data['adressDelivery'];
                }
                if (isset($data['geolocationClient'])) {
                    $args['geolocationClient'] = $data['geolocationClient'];
                }
            } else {
                wp_send_json_error('Erreur de décodage des données d\'adresse.');
            }
        } 
        // --- TRAITEMENT DES CHAMPS CLASSIQUES ---
        else {
            $args = [$field => sanitize_text_field($value)];
        }
        
        // --- SAUVEGARDE EN BASE ---
        try {
            $client->update($args, get_current_user_id());
            wp_send_json_success('Mise à jour effectuée avec succès.');
        } catch (Exception $e) {
            wp_send_json_error($e->getMessage());
        }
    }
}


/**

 * Génère le rendu HTML de l'onglet "Profil Général"

 * 

 * @param cClient $client L'objet client courant

 * @return string Le code HTML du formulaire

 */

if (!function_exists('market_render_admin_tab_general')) 
{
    function market_render_admin_tab_general($client) 
    {
       

        ob_start();
        ?>
        <div class="admin-client-update-box" id="general-tab-container">
            <input type="hidden" class="action" value="market_admin_update_client_data">
            <input type="hidden" class="client_id" value="<?php echo esc_attr($client->ID()); ?>">
            <input type="hidden" class="security" value="<?php echo wp_create_nonce('admin_update_client_nonce'); ?>">

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <h5 class="fw-bold mb-0 text-dark text-uppercase small" style="letter-spacing: 0.5px;">Identité & Compte</h5>

                                

                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Civilité</label>
                                    <select name="sexe" class="form-select auto-save-admin">
                                        <option value="Homme" <?php selected($client->getSexe(), 'Homme'); ?>>Monsieur</option>
                                        <option value="Femme" <?php selected($client->getSexe(), 'Femme'); ?>>Madame</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Prénom</label>
                                    <input type="text" name="prenom" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getPrenom()); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Nom</label>
                                    <input type="text" name="nom" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getNom()); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Date de Naissance</label>
                                    <input type="date" name="ddn" class="form-control auto-save-admin" value="<?php echo $client->getDDN() > 0 ? date('Y-m-d', $client->getDDN()) : ''; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Langue préférée</label>
                                    <input type="text" name="langue" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getLanguePreferee()); ?>" placeholder="fr_FR">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Adresse Email</label>
                                    <input type="email" name="email" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getEmail()); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Téléphone</label>
                                    <input type="tel" name="tel" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getTelephone()); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h5 class="fw-bold mb-0 text-dark text-uppercase small" style="letter-spacing: 0.5px;">Informations d'Entreprise</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Raison Sociale / Société</label>
                                    <input type="text" name="societe" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getSociete()); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Type de client</label>
                                    <input type="text" name="typeClient" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getTypeClient()); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Numéro SIRET</label>
                                    <input type="text" name="siret" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getSiret()); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">TVA Intracommunautaire</label>
                                    <input type="text" name="tvaIntracom" class="form-control auto-save-admin" value="<?php echo esc_attr($client->getTvaIntracom()); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5" id="address-geolocation-block">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label">Rechercher l'adresse</label>
                                <input type="text" id="admin_client_search" class="form-control fw-bold" placeholder="Commencez à taper l'adresse...">
                            </div>

                            <div id="admin_address_feedback" class="small mb-3 text-success fw-bold" style="display:none;">
                            <i class="fas fa-check-circle me-1"></i> <span id="admin_address_text"></span>
                            </div>

                            <input type="hidden" id="admin_street" value="<?php echo esc_attr($client->getRue()); ?>">
                            <input type="hidden" id="admin_cp" value="<?php echo esc_attr($client->getCP()); ?>">
                            <input type="hidden" id="admin_city" value="<?php echo esc_attr($client->getVille()); ?>">
                            <input type="hidden" id="admin_lat" value="<?php echo esc_attr($client->getLat()); ?>">
                            <input type="hidden" id="admin_lng" value="<?php echo esc_attr($client->getLng()); ?>">

                            <input type="hidden" id="admin_address_payload" name="admin_address_payload" class="auto-save-admin" value="">


                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}



/**
 * Génère le rendu HTML de l'onglet "Profil Émissaire"
 * 
 * @param cClient $client L'objet client courant
 * @return string Le code HTML du formulaire
 */
if (!function_exists('market_render_admin_tab_emissaire')) {
    function market_render_admin_tab_emissaire($client) {
        ob_start();
        ?>
        <div class="admin-client-update-box" id="emissaire-tab-container">
            <input type="hidden" class="client_id" value="<?php echo esc_attr($client->ID()); ?>">
            <input type="hidden" class="security" value="<?php echo wp_create_nonce('admin_update_client_nonce'); ?>">

            <div class="row g-4">
                <div class="col-lg-5">
                    
                    <?php
                    $status = $client->getEmissaireStatus();
                    $status_text = "Profil non configuré";
                    $bg_color = "rgba(108, 117, 125, 0.1)"; $text_color = "#6c757d"; $icon = "fas fa-file-signature";

                    if ($status === 'en_attente') {
                        $status_text = "En attente de validation"; $bg_color = "rgba(138, 21, 56, 0.1)"; $text_color = "#8A1538"; $icon = "fas fa-hourglass-half";
                    } elseif ($status === 'valide') {
                        $status_text = "Profil validé et actif"; $bg_color = "rgba(40, 167, 69, 0.1)"; $text_color = "#28a745"; $icon = "fas fa-check-circle";
                    } elseif ($status === 'refuse') {
                        $status_text = "Dossier refusé"; $bg_color = "rgba(220, 53, 69, 0.1)"; $text_color = "#dc3545"; $icon = "fas fa-exclamation-triangle";
                    }
                    ?>
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: #fdfbfb;">
                        <div class="card-body p-4 text-center">
                            <h6 class="text-uppercase text-muted small fw-bold mb-3">Statut Émissaire Actuel</h6>
                            <div class="d-inline-block px-4 py-2 rounded-pill" style="background-color: <?php echo esc_attr($bg_color); ?>; color: <?php echo esc_attr($text_color); ?>;">
                                <i class="<?php echo esc_attr($icon); ?> me-2"></i> <span class="fw-bold"><?php echo esc_html($status_text); ?></span>
                            </div>
                        </div>
                    </div>

                    <?php 
                        $stripe_id = $client->getStripeAccountID();
                    ?>
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: #fdfbfb;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #6772E5;">
                                    <i class="fab fa-stripe-s"></i>
                                </div>
                                <h5 class="fw-bold mb-0 text-dark text-uppercase small" style="letter-spacing: 0.5px;">Compte Stripe Connect</h5>
                            </div>
                            
                            <?php if (!empty($stripe_id)): ?>
                                <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded border-start border-success border-3">
                                    <div>
                                        <span class="badge bg-success text-white fw-bold"><i class="fas fa-check-circle me-1"></i> Compte lié</span>
                                        <div class="text-muted mt-2 small" style="font-size: 0.8rem;">ID : <code class="text-dark fw-bold"><?php echo esc_html($stripe_id); ?></code></div>
                                    </div>
                                    <a href="https://dashboard.stripe.com/test/connect/accounts/<?php echo esc_attr($stripe_id); ?>" target="_blank" class="btn btn-sm btn-outline-primary shadow-0 py-2 px-3" title="Ouvrir dans Stripe Dashboard">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-2 bg-light rounded border-start border-warning border-3 p-3">
                                    <span class="badge bg-warning text-dark fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Non configuré</span>
                                    <p class="text-muted small mt-2 mb-0" style="font-size: 0.8rem;">L'émissaire n'a pas encore procédé à l'enregistrement de ses informations bancaires.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <h5 class="fw-bold mb-0 text-dark text-uppercase small" style="letter-spacing: 0.5px;">Statistiques & Fiabilité</h5>
                            </div>
                            
                            <div class="row text-center mb-3">
                                <div class="col-6 border-end">
                                    <p class="mb-1 text-muted fw-bold small text-uppercase">Livrées</p>
                                    <h3 class="fw-bold mb-0 text-dark"><?php echo esc_html($client->getMissionsCompleted()); ?></h3>
                                </div>
                                <div class="col-6">
                                    <p class="mb-1 text-muted fw-bold small text-uppercase">Ponctualité</p>
                                    <h3 class="fw-bold mb-0" style="color: #28a745;"><?php echo esc_html($client->getPunctualityScore()); ?>%</h3>
                                </div>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo esc_attr($client->getPunctualityScore()); ?>%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <h5 class="fw-bold mb-0 text-dark text-uppercase small" style="letter-spacing: 0.5px;">Pièces Justificatives</h5>
                            </div>

                            <?php
                            $liste_docs = [
                                'identite'       => ['label' => 'Pièce d\'identité', 'icon' => 'fa-id-card'],
                                'assurance'      => ['label' => 'Attestation d\'assurance', 'icon' => 'fa-file-shield'],
                                'responsabilite' => ['label' => 'Responsabilité Civile', 'icon' => 'fa-gavel'],
                                'kbis'           => ['label' => 'Extrait KBIS', 'icon' => 'fa-building-columns']
                            ];

                            foreach ($liste_docs as $slug => $metaDoc):
                                $docData = $client->getDocumentOne($slug);
                                $url = !empty($docData['url']) ? $docData['url'] : '';
                                $timestamp = !empty($docData['timestamp']) ? $docData['timestamp'] : null;
                            ?>
                                <div class="d-flex align-items-center justify-content-between p-2 mb-2 rounded bg-light border-start border-3 <?php echo !empty($url) ? 'border-primary' : 'border-danger'; ?>">
                                    <div class="small">
                                        <i class="fas <?php echo $metaDoc['icon']; ?> me-2 text-muted"></i>
                                        <span class="fw-bold text-dark"><?php echo $metaDoc['label']; ?></span>
                                        <?php if ($timestamp): ?>
                                            <div class="text-muted mt-1" style="font-size:0.75rem;">Le <?php echo date('d/m/Y à H:i', $timestamp); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <?php if (!empty($url)): ?>
                                            <a href="<?php echo esc_url($url); ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2"><i class="fas fa-eye"></i></a>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Manquant</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                                    <i class="fas fa-truck-ramp-box"></i>
                                </div>
                                <h5 class="fw-bold mb-0 text-dark text-uppercase small" style="letter-spacing: 0.5px;">Profil logistique de livraison</h5>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-1">Présentation / Atouts émissaire</label>
                                <textarea name="bio" class="form-control auto-save-admin" rows="3" placeholder="Description de l'émissaire..."><?php echo esc_textarea($client->getBio()); ?></textarea>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Véhicule principal utilisé</label>
                                    <select name="vehicleType" class="form-select auto-save-admin">
                                        <option value="" <?php selected($client->getVehicleType(), ''); ?>>Non renseigné</option>
                                        <option value="velo" <?php selected($client->getVehicleType(), 'velo'); ?>>🚲 Vélo</option>
                                        <option value="scooter" <?php selected($client->getVehicleType(), 'scooter'); ?>>🛵 Scooter</option>
                                        <option value="voiture" <?php selected($client->getVehicleType(), 'voiture'); ?>>🚗 Voiture</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">Taille max colis accepté</label>
                                    <select name="maxParcelSize" class="form-select auto-save-admin">
                                        <option value="extra" <?php selected($client->getMaxParcelSize(), 'extra'); ?>>Tous les colis (Très Lourd)</option>
                                        <option value="heavy" <?php selected($client->getMaxParcelSize(), 'heavy'); ?>>Jusqu'à Lourd (Voiture)</option>
                                        <option value="medium" <?php selected($client->getMaxParcelSize(), 'medium'); ?>>Jusqu'à Moyen (Scooter)</option>
                                        <option value="light" <?php selected($client->getMaxParcelSize(), 'light'); ?>>Léger uniquement (Sac à dos)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4 p-3 bg-light rounded border-0">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-2 d-block">
                                    Rayon de recherche maximal : <span id="adm_radius_display" class="text-primary fw-bold fs-5"><?php echo esc_html($client->getRayonRecherche()); ?></span> km
                                </label>
                                <input type="range" class="form-range auto-save-admin" id="adm_pref_rayon" name="rayonRecherche" min="1" max="100" value="<?php echo esc_attr($client->getRayonRecherche()); ?>">
                            </div>

                            <div class="form-check form-switch p-3 rounded border" style="background-color: #fff9e6; border-color: #ffeeba !important;">
                                <input class="form-check-input ms-0 me-2 auto-save-admin" type="checkbox" role="switch" id="adm_pref_dnd" name="doNotDisturb" value="true" <?php checked($client->isDoNotDisturb(), true); ?>>
                                <label class="form-check-label fw-bold text-warning" style="color: #d39e00 !important;" for="adm_pref_dnd">
                                    <i class="fas fa-moon me-1"></i> Mode "Ne pas déranger" actif (Mode vacances)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                                <div class="text-white rounded d-flex justify-content-center align-items-center me-3 shadow-sm" style="width: 35px; height: 35px; background-color: #8A1538;">
                                    <i class="fas fa-comment-medical"></i>
                                </div>
                                <h5 class="fw-bold mb-0 text-dark text-uppercase small" style="letter-spacing: 0.5px;">Remarques administratives</h5>
                            </div>

                            <div class="form-group mb-0">
                                <label class="form-label small text-muted mb-2">Ces notes seront lues par le client sur son espace personnel (idéal pour motiver un refus).</label>
                                <textarea class="form-control fw-bold auto-save-admin" name="emissaire_remarques" rows="4" placeholder="Ex: KBIS manquant ou non conforme..." style="border-left: 4px solid #8A1538; background-color: #fdfbfb;"><?php echo esc_textarea($client->getEmissaireRemarquesValidation()); ?></textarea>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var slider = document.getElementById('adm_pref_rayon');
                var output = document.getElementById('adm_radius_display');
                if(slider && output) {
                    slider.addEventListener('input', function() {
                        output.innerText = this.value;
                    });
                }
            });
        </script>
        <?php
        return ob_get_clean();
    }
}


// =================================================================================
// ONGLET : MISSIONS PROPOSÉES (Le client est le donneur d'ordre)
// =================================================================================
if (!function_exists('market_render_admin_tab_missions_creees')) 
{
    function market_render_admin_tab_missions_creees($client) 
    {
        ob_start();

        // 1. Récupération des statuts existants dans la taxonomie
        $missions = cMission::getMissionsByClient($client->ID(), -1);
        $terms = get_terms(['taxonomy' => 'statut-mission', 'hide_empty' => false]);

        // --- FILTRE DÉROULANT ---
        if (!is_wp_error($terms) && !empty($terms) && !empty($missions)) : ?>
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h6 class="mb-0 fw-bold text-muted text-uppercase small">Missions proposées par le client</h6>
                <select class="form-select form-select-sm w-auto fw-bold mission-status-filter" style="border-radius: 0.5rem;">
                    <option value="all">Tous les statuts</option>
                    <?php foreach ($terms as $term) : ?>
                        <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif;

        if (!empty($missions)) : ?>
            <div class="row g-3 missions-grid">
                <?php foreach ($missions as $mission) : 
                    //$mission = new cMission(['ID' => get_the_ID()]);
                    $ref    = $mission->getMissionRef();
                    $pickup = $mission->getNamePickup();
                    $prices = $mission->getPriceCalculated();
                    $ttc    = isset($prices['TTC']) ? $prices['TTC'] : 0.00;
                    $status_slug = $mission->getStatusSlug(); // On récupère le slug exact
                ?>
                    <div class="col-md-6 col-lg-4 mission-card-wrapper" data-status="<?php echo esc_attr($status_slug); ?>">
                        <div class="card p-3 shadow-sm h-100 border-0 rounded-4" style="background-color: #fdfbfb; border-left: 4px solid #8A1538 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <?php echo $mission->getStatusBadge(); ?>
                                <span class="text-muted fw-bold" style="font-size: 0.75rem;"><?php echo esc_html($ref); ?></span>
                            </div>
                            
                            <h6 class="fw-bold text-dark mb-4" style="font-size: 0.9rem;">
                                <i class="fas fa-map-marker-alt me-2 text-warning"></i><?php echo esc_html($pickup ?: 'Adresse non définie'); ?>
                            </h6>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                <span class="text-success fw-bold"><?php echo number_format((float)$ttc, 2, ',', ' '); ?> €</span>
                                <a href="<?php echo get_edit_post_link($mission->ID()); ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 text-uppercase" style="font-size: 0.7rem; font-weight: 700;">
                                    Éditer <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="alert alert-secondary text-center rounded-4 border-0 shadow-sm p-4">
                <i class="fas fa-folder-open mb-2 fs-3 text-muted d-block"></i>
                Ce client n'a encore proposé aucune mission.
            </div>
        <?php endif; 
        
        wp_reset_postdata();
        return ob_get_clean();
    }
}

// =================================================================================
// ONGLET : MISSIONS EFFECTUÉES (Le client est l'émissaire)
// =================================================================================
if (!function_exists('market_render_admin_tab_missions_effectuees')) {
    function market_render_admin_tab_missions_effectuees($client) {
        ob_start();

        if (!$client->isMyProfileEmissaire()) {
            echo '<div class="alert alert-info text-center rounded-4 border-0 shadow-sm p-4">';
            echo '<i class="fas fa-user-lock mb-2 fs-3 text-muted d-block"></i>';
            echo '<span class="fw-bold">Ce client n\'est pas un émissaire.</span><br><small>Son profil doit être complété et validé pour effectuer des missions.</small>';
            echo '</div>';
            return ob_get_clean();
        }

        $missions = cMission::getMissionsEffectueesByEmissaire($client->ID(), -1);
        $terms = get_terms(['taxonomy' => 'statut-mission', 'hide_empty' => false]);

        // --- FILTRE DÉROULANT ---
        if (!is_wp_error($terms) && !empty($terms) && !empty($missions)) : ?>
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h6 class="mb-0 fw-bold text-muted text-uppercase small">Missions proposées par le client</h6>
                <select class="form-select form-select-sm w-auto fw-bold mission-status-filter" style="border-radius: 0.5rem;">
                    <option value="all">Tous les statuts</option>
                    <?php foreach ($terms as $term) : ?>
                        <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif;

        if (!empty($missions)) : ?>
            <div class="row g-3 missions-grid">
                <?php foreach ($missions as $mission) :
                    //$mission = new cMission(['ID' => get_the_ID()]);
                    $ref    = $mission->getMissionRef();
                    $pickup = $mission->getNamePickup();
                    $paymentDetail = $mission->getPaymentDetail();
                    $gain = isset($paymentDetail['TTC']['commission']) ? $paymentDetail['TTC']['commission'] : 0.00;
                    $status_slug = $mission->getStatusSlug();
                ?>
                    <div class="col-md-6 col-lg-4 mission-card-wrapper" data-status="<?php echo esc_attr($status_slug); ?>">
                        <div class="card p-3 shadow-sm h-100 border-0 rounded-4" style="background-color: #fdfbfb; border-left: 4px solid #28a745 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <?php echo $mission->getStatusBadge(); ?>
                                <span class="text-muted fw-bold" style="font-size: 0.75rem;"><?php echo esc_html($ref); ?></span>
                            </div>
                            
                            <h6 class="fw-bold text-dark mb-4" style="font-size: 0.9rem;">
                                <i class="fas fa-box-open me-2 text-success"></i><?php echo esc_html($pickup ?: 'Lieu non défini'); ?>
                            </h6>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                <span class="text-dark fw-bold small">Gain : <span class="text-success"><?php echo number_format((float)$gain, 2, ',', ' '); ?> €</span></span>
                                <a href="<?php echo get_edit_post_link($mission->ID()); ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 text-uppercase" style="font-size: 0.7rem; font-weight: 700;">
                                    Détails <i class="fas fa-search ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="alert alert-secondary text-center rounded-4 border-0 shadow-sm p-4">
                <i class="fas fa-motorcycle mb-2 fs-3 text-muted d-block"></i>
                Cet émissaire n'a encore pris en charge aucune mission.
            </div>
        <?php endif; 
        
        wp_reset_postdata();

        // --- SCRIPT DE FILTRAGE INSTANTANÉ ---
        ?>
        <script>
        jQuery(document).ready(function($) {
            // Empêcher d'attacher l'événement plusieurs fois si l'onglet est rechargé en AJAX
            $('.mission-status-filter').off('change').on('change', function() {
                var selectedStatus = $(this).val();
                
                // Trouve la grille de missions juste en dessous de CE filtre spécifique
                var $grid = $(this).closest('.tab-pane, .container, body').find('.missions-grid').first();
                
                if (selectedStatus === 'all') {
                    // On réaffiche tout avec une petite animation fondue
                    $grid.find('.mission-card-wrapper').fadeIn(200);
                } else {
                    // On cache tout...
                    $grid.find('.mission-card-wrapper').hide();
                    // ... et on n'affiche que ceux qui ont le bon data-status
                    $grid.find('.mission-card-wrapper[data-status="' + selectedStatus + '"]').fadeIn(200);
                }
            });
        });
        </script>
        <?php

        return ob_get_clean();
    }
}




// --------------------------------------------------
// POUR LISTER TOUTES LES MISSIONS EN COURS
// --------------------------------------------------
// Enregistrement du shortcode pour le suivi des missions en cours
add_shortcode('market_admin_missions_queue', 'market_render_admin_missions_queue');

function market_render_admin_missions_queue($atts) 
{
    // 1. Contrôle d'accès de sécurité (identique à ton module émissaires)
    $admin = new cAdministrateur(get_current_user_id());
    if (!$admin->estAdmin()) {
        return '<div class="alert alert-danger">Accès refusé. Privilèges administrateur requis.</div>';
    }

    // 2. Définition des statuts cibles "en cours de traitement"
    // Clés = Slugs de la taxonomie 'statut-mission' | Valeurs = Libellés pour le filtre dropdown
    $statuts_actifs = [
        'empreinte-acceptee'             => 'Empreinte acceptée',
        'en-attente'                     => 'En attente',
        'livraison-en-cours'             => 'Livraison en cours',
        'mission-acceptee-par-emissaire' => 'Mission acceptée par émissaire',
        'mission-en-attente-emissaire'   => 'Mission en attente émissaire'
    ];

    // Récupération du filtre sélectionné via l'URL
    $status_filtre = isset($_GET['status_filter']) ? sanitize_text_field($_GET['status_filter']) : 'all';

    // 3. Construction de la requête WP_Query
    $args = [
        'post_type'      => CPT_Mission::fGetSlug(),
        'posts_per_page' => -1,
        'post_status'    => ['publish', 'draft', 'pending'], // Ajuster selon tes habitudes d'insertion
        'tax_query'      => [
            [
                'taxonomy' => 'statut-mission',
                'field'    => 'slug',
                // Si 'all', on charge tous les statuts actifs, sinon uniquement celui sélectionné
                'terms'    => ($status_filtre === 'all') ? array_keys($statuts_actifs) : [$status_filtre],
                'compare'  => 'IN',
            ]
        ]
    ];

    $query = new WP_Query($args);

    // 4. Rendu de la vue
    ob_start();
    ?>
    <style>
        /* Style général aligné sur la charte JFA (Bordeaux #8A1538) */
        .jfa-queue-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #ececec;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .jfa-queue-icon {
            width: 40px;
            height: 40px;
            background-color: #8A1538;
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 8px rgba(138, 21, 56, 0.15);
        }
        .th-sortable {
            cursor: pointer;
            position: relative;
            transition: background-color 0.2s;
        }
        .th-sortable:hover {
            background-color: #f1f1f1 !important;
        }
        .th-sortable::after {
            content: "\f0dc";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            float: right;
            color: #ccc;
            font-size: 0.8rem;
            margin-top: 3px;
        }
        .cursor-pointer {
            cursor: pointer;
        }
    </style>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-4">
        
        <div class="jfa-queue-header flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="jfa-queue-icon me-3">
                    <i class="fas fa-tasks"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Suivi des Missions Actives</h5>
                    <span class="small text-muted">File de traitement en temps réel</span>
                </div>
            </div>
            
            <div>
                <form method="get" action="" class="d-flex align-items-center gap-2">
                    <?php foreach ($_GET as $key => $value) : 
                        if ($key !== 'status_filter') : ?>
                            <input type="hidden" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($value); ?>">
                        <?php endif; 
                    endforeach; ?>
                    
                    <label for="status_filter" class="small fw-bold text-muted text-nowrap mb-0">Filtrer par statut :</label>
                    <select name="status_filter" id="status_filter" class="form-select form-select-sm rounded-3" onchange="this.form.submit();" style="min-width: 200px;">
                        <option value="all" <?php selected($status_filtre, 'all'); ?>>Tous les statuts actifs</option>
                        <?php foreach ($statuts_actifs as $slug => $label) : ?>
                            <option value="<?php echo esc_attr($slug); ?>" <?php selected($status_filtre, $slug); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <?php if (!$query->have_posts()) : ?>
            <div class="alert alert-borderless shadow-sm rounded-4 p-5 text-center text-muted" style="background-color: #fdfbfb;">
                <i class="fas fa-box-open fs-1 mb-3 opacity-50" style="color: #8A1538;"></i><br>
                Aucune mission en cours de traitement ne correspond à vos critères actuels.
            </div>
        <?php else : ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="adminMissionsTable">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="th-sortable text-uppercase small fw-bold text-muted" data-sort="int">Date Création</th>
                            <th scope="col" class="text-uppercase small fw-bold text-muted">Retrait</th>
                            <th scope="col" class="text-uppercase small fw-bold text-muted">Livraison</th>
                            <th scope="col" class="th-sortable text-uppercase small fw-bold text-muted" data-sort="string">Statut</th>
                            <th scope="col" class="th-sortable text-uppercase small fw-bold text-muted" data-sort="string">Émissaire</th>
                            <th scope="col" class="th-sortable text-uppercase small fw-bold text-muted text-end" data-sort="float">Prix TTC</th>
                            <th scope="col" class="text-uppercase small fw-bold text-muted text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        while ($query->have_posts()) : $query->the_post(); 
                            // Instanciation de la classe cMission pour la ligne courante
                            $oMission = new cMission(['ID' => get_the_ID()]);
                            
                            // Récupération et instanciation du Client demandeur
                            $client_id = $oMission->getClientID();
                            $oClient = $client_id ? new cClient(['ID' => $client_id]) : null;
                            
                            // Récupération de l'Émissaire (Basé sur le WP User ID stocké)
                            $emissaire_uid = $oMission->getEmmissaireID();
                            $oEmissaire = $emissaire_uid ? new cClient(['wpUserID' => $emissaire_uid]) : null;
                            
                            // Formats d'adresses harmonisés
                            $addr_pickup = $oMission->getAdressPickup();
                            $addr_delivery = $oMission->getAdressDelivery();
                            
                            // Format de la date brute (timestamp) pour faciliter le tri JS
                            $timestamp_creation = strtotime($oMission->getDateCreation('Y-m-d H:i:s'));
                            $prix_ttc = (float)($oMission->getPriceCalculated()['TTC'] ?? 0.0);
                        ?>
                        <tr>
                            <td data-value="<?php echo esc_attr($timestamp_creation); ?>">
                                <div class="fw-bold text-dark mb-0"><?php echo esc_html($oMission->getDateCreation('d/m/Y')); ?></div>
                                <div class="small text-muted"><?php echo esc_html($oMission->getDateCreation('H:i')); ?></div>
                            </td>
                            
                            <td>
                                <div class="small fw-bold text-dark"><?php echo esc_html($oMission->getNamePickup() ?: 'Point Enlèvement'); ?></div>
                                <div class="small text-muted"><i class="fas fa-map-marker-alt me-1 text-danger"></i> <?php echo esc_html($addr_pickup['CITY'] . ' (' . $addr_pickup['CP'] . ')'); ?></div>
                            </td>
                            
                            <td>
                                <div class="small text-dark fw-bold"><a href="<?php echo esc_url(get_home_url() . '/espace-admin-fiche-client/?client_id=' . $oClient->ID()); ?>" class="text-decoration-none "><?php echo esc_html($oClient ? $oClient->getPrenomNom() : 'Destinataire'); ?></a></div>
                                <div class="small text-muted"><i class="fas fa-flag-checkered me-1 text-success"></i> <?php echo esc_html($addr_delivery['CITY'] . ' (' . $addr_delivery['CP'] . ')'); ?></div>
                            </td>
                            
                            <td data-value="<?php echo esc_attr($oMission->getStatusSlug()); ?>">
                                <?php echo $oMission->getStatusBadge(); ?>
                            </td>
                            
                           
                            <td data-value="<?php echo esc_attr($oEmissaire ? $oEmissaire->getPrenomNom() : 'zzz'); ?>">
                                <?php if ($oEmissaire) : ?>
                                    <a href="<?php echo esc_url(get_home_url() . '/espace-admin-fiche-client/?client_id=' . $oEmissaire->ID()); ?>" class="fw-bold text-decoration-none text-primary">
                                        <i class="fas fa-motorcycle me-1"></i> <?php echo esc_html($oEmissaire->getPrenomNom()); ?>
                                    </a>
                                <?php else : ?>
                                    <span class="badge bg-light text-muted border border-dashed"><i class="fas fa-hourglass me-1"></i> Recherche...</span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="text-end fw-bold text-dark" data-value="<?php echo esc_attr($prix_ttc); ?>">
                                <?php echo number_format($prix_ttc, 2, ',', ' '); ?> €
                            </td>
                            
                            <td class="text-end">
                                <a href="<?php echo esc_url($oMission->getPermalink()); ?>" class="btn btn-sm btn-outline-secondary rounded-3 px-2 py-1" title="Voir les détails de la mission">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </tbody>
                </table>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const table = document.getElementById('adminMissionsTable');
                    if (!table) return;

                    table.querySelectorAll('.th-sortable').forEach(header => {
                        header.addEventListener('click', function() {
                            const tbody = table.querySelector('tbody');
                            const rows = Array.from(tbody.querySelectorAll('tr'));
                            const index = Array.from(header.parentNode.children).indexOf(header);
                            const type = header.dataset.sort;
                            const currentOrder = header.dataset.order || 'desc';
                            const newOrder = currentOrder === 'asc' ? 'desc' : 'asc';
                            
                            // Stockage de la direction de tri
                            header.dataset.order = newOrder;

                            rows.sort((rowA, rowB) => {
                                let cellA = rowA.children[index].dataset.value || rowA.children[index].textContent.trim();
                                let cellB = rowB.children[index].dataset.value || rowB.children[index].textContent.trim();

                                if (type === 'int' || type === 'float') {
                                    return newOrder === 'asc' ? parseFloat(cellA) - parseFloat(cellB) : parseFloat(cellB) - parseFloat(cellA);
                                }
                                
                                return newOrder === 'asc' ? cellA.localeCompare(cellB) : cellB.localeCompare(cellA);
                            });

                            // Ré-injection des lignes triées dans le DOM
                            rows.forEach(row => tbody.appendChild(row));
                        });
                    });
                });
            </script>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}





// =================================================================================
//
// MISSIONS Terminées
// il faut capturer stripe et clore définitivement
//
// =================================================================================

// --------------------------------------------------
/**
 * Intercepte la soumission du formulaire de clôture (Capture Stripe)
 * Utilise l'action admin_post de WordPress
 */
// --------------------------------------------------
    add_action('admin_post_market_admin_close_mission', 'market_handle_admin_close_mission');
    function market_handle_admin_close_mission() 
    {
        // 1. Vérification du jeton de sécurité (Nonce)
        if (!isset($_POST['admin_cloture_nonce']) || !wp_verify_nonce($_POST['admin_cloture_nonce'], 'cloture_mission_action')) {
            wp_die('Action non autorisée ou lien expiré.');
        }

        // 2. Vérification des privilèges
        $admin = new cAdministrateur(get_current_user_id());
        if (!$admin->estAdmin()) {
            wp_die('Accès refusé. Privilèges administrateur requis.');
        }

        // 3. Récupération de l'ID de la mission
        $mission_id = isset($_POST['mission_id']) ? (int)$_POST['mission_id'] : 0;
        if ($mission_id <= 0) {
            wp_die('ID de mission invalide.');
        }

        // 4. Instanciation de la mission et lancement de la clôture
        $oMission = new cMission(['ID' => $mission_id]);
        
        // La méthode closeMission() gère la capture Stripe et l'update du statut via this.update()
        $capture_success = $oMission->closeMission();

        // 5. Redirection vers la page précédente avec un paramètre de résultat
        $referer = wp_get_referer();
        if (!$referer) {
            $referer = admin_url(); // Fallback si pas de referer
        }
        
        $redirect_url = add_query_arg('cloture_result', $capture_success ? 'success' : 'error', $referer);
        wp_safe_redirect($redirect_url);
        exit;
    }

// --------------------------------------------------
/**
 * Shortcode pour lister les missions "Terminées" en attente de capture financière
 */
// --------------------------------------------------
    add_shortcode('market_admin_missions_terminees', 'market_render_admin_missions_terminees');
    function market_render_admin_missions_terminees($atts) 
    {
        // 1. Contrôle d'accès de sécurité
        $admin = new cAdministrateur(get_current_user_id());
        if (!$admin->estAdmin()) {
            return '<div class="alert alert-danger">Accès refusé. Privilèges administrateur requis.</div>';
        }

        // 2. Construction de la requête WP_Query (Uniquement "mission-terminee")
        $args = [
            'post_type'      => CPT_Mission::fGetSlug(),
            'posts_per_page' => -1,
            'tax_query'      => [
                [
                    'taxonomy' => 'statut-mission',
                    'field'    => 'slug',
                    'terms'    => ['mission-terminee'], // Le statut cible
                    'compare'  => 'IN',
                ]
            ]
        ];

        $query = new WP_Query($args);

        // 3. Gestion des messages de retour (Succès ou Erreur de capture)
        $message_html = '';
        if (isset($_GET['cloture_result'])) {
            if ($_GET['cloture_result'] === 'success') {
                $message_html = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i> Mission clôturée avec succès ! Le paiement a été capturé.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                 </div>';
            } elseif ($_GET['cloture_result'] === 'error') {
                $message_html = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i> <strong>Erreur :</strong> La capture Stripe a échoué. Consultez les logs.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                 </div>';
            }
        }

        // 4. Rendu de la vue
        ob_start();
        echo $message_html; // Affichage de l'alerte éventuelle
        ?>
        
        <style>
            /* Réutilisation de la charte JFA */
            .jfa-queue-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 2px solid #ececec;
                padding-bottom: 15px;
                margin-bottom: 25px;
            }
            .jfa-queue-icon.icon-success {
                width: 40px;
                height: 40px;
                background-color: #198754; /* Vert pour indiquer l'étape finale */
                color: white;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                box-shadow: 0 4px 8px rgba(25, 135, 84, 0.15);
            }
        </style>

        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-4">
            
            <div class="jfa-queue-header flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="jfa-queue-icon icon-success me-3">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Missions à Facturer</h5>
                        <span class="small text-muted">Missions livrées en attente de capture Stripe</span>
                    </div>
                </div>
            </div>

            <?php if (!$query->have_posts()) : ?>
                <div class="alert alert-borderless shadow-sm rounded-4 p-5 text-center text-muted" style="background-color: #fdfbfb;">
                    <i class="fas fa-check-double fs-1 mb-3 opacity-50" style="color: #198754;"></i><br>
                    Aucune mission en attente de facturation. Tout est à jour !
                </div>
            <?php else : ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="adminClotureTable">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Référence</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Livrée le</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Client</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Émissaire</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Détail Prix (TTC)</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted text-end">Validation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            while ($query->have_posts()) : $query->the_post(); 
                                // Instanciation de la mission
                                $oMission = new cMission(['ID' => get_the_ID()]);
                                
                                // Récupération du Client (Demandeur)
                                $client_id = $oMission->getClientID();
                                $oClient = $client_id ? new cClient(['ID' => $client_id]) : null;

                                // Récupération de l'Émissaire
                                $emissaire_uid = $oMission->getEmmissaireID();
                                $oEmissaire = $emissaire_uid ? new cClient(['wpUserID' => $emissaire_uid]) : null;
                                
                                // Données financières
                                $paymentDetail = $oMission->getPaymentDetail();
                                $prix_total_ttc = (float)($paymentDetail['TTC']['total'] ?? 0.0);
                                $prix_emissaire = (float)($paymentDetail['TTC']['emissaire'] ?? 0.0);
                                $prix_plateforme = (float)($paymentDetail['TTC']['plateforme_variable'] ?? 0.0) + (float)($paymentDetail['TTC']['plateforme_fixe'] ?? 0.0);
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark mb-0">#<?php echo esc_html($oMission->getID()); ?></div>
                                    <div class="small text-muted" style="font-size: 0.75rem;"><?php echo esc_html($oMission->getMissionRef()); ?></div>
                                </td>
                                
                                <td>
                                    <div class="small fw-bold text-dark"><?php echo esc_html($oMission->getDateDeliveryDoneFormatted('d/m/Y')); ?></div>
                                    <div class="small text-muted"><?php echo esc_html($oMission->getDateDeliveryDoneFormatted('H:i')); ?></div>
                                </td>
                                
                                <td>
                                    <?php if ($oClient) : ?>
                                        <div class="fw-bold text-dark small">
                                            <a href="<?php echo esc_url(get_home_url() . '/espace-admin-fiche-client/?client_id=' . $oClient->ID()); ?>" class="text-decoration-none text-dark">
                                                <i class="fas fa-user me-1 text-muted"></i> <?php echo esc_html($oClient->getPrenomNom()); ?>
                                            </a>
                                        </div>
                                    <?php else : ?>
                                        <span class="text-muted small">Inconnu</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($oEmissaire) : ?>
                                        <div class="fw-bold text-primary small">
                                            <a href="<?php echo esc_url(get_home_url() . '/espace-admin-fiche-client/?client_id=' . $oEmissaire->ID()); ?>" class="text-decoration-none text-primary">
                                                <i class="fas fa-motorcycle me-1"></i> <?php echo esc_html($oEmissaire->getPrenomNom()); ?>
                                            </a>
                                        </div>
                                    <?php else : ?>
                                        <span class="text-muted small">Inconnu</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <div class="fw-bold text-dark mb-1"><?php echo number_format($prix_total_ttc, 2, ',', ' '); ?> € <span class="badge bg-light text-dark border ms-1">Client</span></div>
                                    <div class="d-flex flex-column gap-1" style="font-size: 0.75rem;">
                                        <span class="text-success"><i class="fas fa-arrow-right me-1"></i> <?php echo number_format($prix_emissaire, 2, ',', ' '); ?> € (Émissaire)</span>
                                        <span class="text-danger"><i class="fas fa-arrow-right me-1"></i> <?php echo number_format($prix_plateforme, 2, ',', ' '); ?> € (Plateforme)</span>
                                    </div>
                                </td>
                                
                                <td class="text-end">
                                    <a href="<?php echo esc_url($oMission->getPermalink()); ?>" class="btn btn-sm btn-outline-secondary rounded-3 px-2 py-1 me-1" title="Vérifier la mission avant clôture" target="_blank">
                                        <i class="fas fa-search"></i>
                                    </a>

                                    <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" class="d-inline" onsubmit="return confirm('Attention : Confirmez-vous la capture finale des fonds via Stripe pour la mission <?php echo esc_js($oMission->getMissionRef()); ?> ? Cette action est irréversible.');">
                                        <input type="hidden" name="action" value="market_admin_close_mission">
                                        <input type="hidden" name="mission_id" value="<?php echo esc_attr($oMission->getID()); ?>">
                                        <input type="hidden" name="admin_cloture_nonce" value="<?php echo wp_create_nonce('cloture_mission_action'); ?>">
                                        
                                        <button type="submit" class="btn btn-sm btn-success rounded-3 fw-bold shadow-sm" title="Capturer le paiement et clôturer la mission">
                                            <i class="fas fa-lock me-1"></i> Clôturer & Capturer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
// --------------------------------------------------
/**
 * Shortcode pour lister les missions "CLOTUREES" en attente de capture financière
 */
// --------------------------------------------------
    add_shortcode('market_admin_missions_cloturees', 'market_render_admin_missions_cloturees');
    function market_render_admin_missions_cloturees($atts) 
    {
        // 1. Contrôle d'accès de sécurité
        $admin = new cAdministrateur(get_current_user_id());
        if (!$admin->estAdmin()) {
            return '<div class="alert alert-danger">Accès refusé. Privilèges administrateur requis.</div>';
        }

        // 2. Construction de la requête WP_Query (Uniquement "mission-terminee")
        $args = [
            'post_type'      => CPT_Mission::fGetSlug(),
            'posts_per_page' => -1,
            'tax_query'      => [
                [
                    'taxonomy' => 'statut-mission',
                    'field'    => 'slug',
                    'terms'    => ['mission-cloturee','mission-annulee'], // Le statut cible
                    'compare'  => 'IN',
                ]
            ]
        ];

        $query = new WP_Query($args);

        // 4. Rendu de la vue
        ob_start();
        $message_html = $message_html ?? ''; // Précaution au cas où $message_html n'est pas défini avant
        echo $message_html; // Affichage de l'alerte éventuelle
        ?>
        
        <style>
            /* Réutilisation de la charte JFA */
            .jfa-queue-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 2px solid #ececec;
                padding-bottom: 15px;
                margin-bottom: 25px;
            }
            .jfa-queue-icon.icon-success {
                width: 40px;
                height: 40px;
                background-color: #198754; /* Vert pour indiquer l'étape finale */
                color: white;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                box-shadow: 0 4px 8px rgba(25, 135, 84, 0.15);
            }
        </style>

        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white p-4">
            
            <div class="jfa-queue-header flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="jfa-queue-icon icon-success me-3">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark text-uppercase" style="letter-spacing: 0.5px;">Missions cloturées</h5>
                        <span class="small text-muted">Missions en statut cloturées ou annulées</span>
                    </div>
                </div>
            </div>

            <?php if (!$query->have_posts()) : ?>
                <div class="alert alert-borderless shadow-sm rounded-4 p-5 text-center text-muted" style="background-color: #fdfbfb;">
                    <i class="fas fa-check-double fs-1 mb-3 opacity-50" style="color: #198754;"></i><br>
                    Aucune mission cloturée ou annulée.
                </div>
            <?php else : ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="adminClotureTable">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Référence</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Livrée le</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Client</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Émissaire</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted">Détail Prix (TTC)</th>
                                <th scope="col" class="text-uppercase small fw-bold text-muted text-end">Statut & Factures</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            while ($query->have_posts()) : $query->the_post(); 
                                // Instanciation de la mission
                                $oMission = new cMission(['ID' => get_the_ID()]);
                                
                                // Récupération du Client (Demandeur)
                                $client_id = $oMission->getClientID();
                                $oClient = $client_id ? new cClient(['ID' => $client_id]) : null;

                                // Récupération de l'Émissaire
                                $emissaire_uid = $oMission->getEmmissaireID();
                                $oEmissaire = $emissaire_uid ? new cClient(['wpUserID' => $emissaire_uid]) : null;
                                
                                // Données financières
                                $paymentDetail = $oMission->getPaymentDetail();
                                $prix_total_ttc = (float)($paymentDetail['TTC']['total'] ?? 0.0);
                                $prix_emissaire = (float)($paymentDetail['TTC']['emissaire'] ?? 0.0);
                                $prix_plateforme = (float)($paymentDetail['TTC']['plateforme_variable'] ?? 0.0) + (float)($paymentDetail['TTC']['plateforme_fixe'] ?? 0.0);
                                
                                // Récupération des IDs de factures générées lors de la clôture
                                $id_facture_course = get_post_meta($oMission->getID(), '_facture_course_id', true);
                                $id_facture_commission = get_post_meta($oMission->getID(), '_facture_commission_id', true);
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark mb-0">#<?php echo esc_html($oMission->getID()); ?></div>
                                    <div class="small text-muted" style="font-size: 0.75rem;"><?php echo esc_html($oMission->getMissionRef()); ?></div>
                                </td>
                                
                                <td>
                                    <div class="small fw-bold text-dark"><?php echo esc_html($oMission->getDateDeliveryDoneFormatted('d/m/Y')); ?></div>
                                    <div class="small text-muted"><?php echo esc_html($oMission->getDateDeliveryDoneFormatted('H:i')); ?></div>
                                </td>
                                
                                <td>
                                    <?php if ($oClient) : ?>
                                        <div class="fw-bold text-dark small">
                                            <a href="<?php echo esc_url(get_home_url() . '/espace-admin-fiche-client/?client_id=' . $oClient->ID()); ?>" class="text-decoration-none text-dark">
                                                <i class="fas fa-user me-1 text-muted"></i> <?php echo esc_html($oClient->getPrenomNom()); ?>
                                            </a>
                                        </div>
                                    <?php else : ?>
                                        <span class="text-muted small">Inconnu</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($oEmissaire) : ?>
                                        <div class="fw-bold text-primary small">
                                            <a href="<?php echo esc_url(get_home_url() . '/espace-admin-fiche-client/?client_id=' . $oEmissaire->ID()); ?>" class="text-decoration-none text-primary">
                                                <i class="fas fa-motorcycle me-1"></i> <?php echo esc_html($oEmissaire->getPrenomNom()); ?>
                                            </a>
                                        </div>
                                    <?php else : ?>
                                        <span class="text-muted small">Inconnu</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <div class="fw-bold text-dark "><?php echo number_format($prix_total_ttc, 2, ',', ' '); ?> € <span class="badge bg-light text-dark border ms-1">Client</span></div>
                                    <div class="d-flex flex-column " style="font-size: 0.75rem;">
                                        <span class="text-success"><i class="fas fa-arrow-right me-1"></i> <?php echo number_format($prix_emissaire, 2, ',', ' '); ?> € (Émissaire)</span>
                                        <span class="text-danger"><i class="fas fa-arrow-right me-1"></i> <?php echo number_format($prix_plateforme, 2, ',', ' '); ?> € (Plateforme)</span>
                                    </div>
                                </td>
                                
                                <td class="text-end">
                                    <div class="mb-1">
                                        <?php echo $oMission->getStatusBadge(); ?>
                                    </div>
                                    
                                    <div class=" align-items-end gap-1">
                                        <?php 
                                        // Bouton Facture Course
                                        if ($id_facture_course) : 
                                            $oFactCourse = new cFacture(['ID' => $id_facture_course]);
                                            if ($oFactCourse->ID() > 0) :
                                        ?>
                                            <a href="<?php echo esc_url($oFactCourse->getSecureDownloadLink()); ?>" target="_blank" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;" title="Facture de la course">
                                                <i class="fas fa-file-pdf me-1"></i> F. Course
                                            </a>
                                        <?php 
                                            endif; 
                                        endif; 
                                        
                                        // Bouton Facture Commission
                                        if ($id_facture_commission) : 
                                            $oFactCom = new cFacture(['ID' => $id_facture_commission]);
                                            if ($oFactCom->ID() > 0) :
                                        ?>
                                            <a href="<?php echo esc_url($oFactCom->getSecureDownloadLink()); ?>" target="_blank" class="btn btn-sm btn-outline-primary" style="font-size: 0.75rem;" title="Facture de commission JFA">
                                                <i class="fas fa-file-invoice-dollar me-1"></i> F. JFA
                                            </a>
                                        <?php 
                                            endif; 
                                        endif; 
                                        ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }


// --------------------------------------------------
//
// FACTURES
// Listing pour l'admin
//
// --------------------------------------------------
    // Enregistrement du shortcode [jfa_admin_listing_factures]
    add_shortcode('jfa_admin_listing_factures', 'market_render_admin_listing_factures');
    function market_render_admin_listing_factures($atts) 
    {
        // 1. Contrôle d'accès de sécurité
        $admin = new cAdministrateur(get_current_user_id());
        if (!$admin->estAdmin()) {
            return '<div class="alert alert-danger">Accès refusé. Privilèges administrateur requis.</div>';
        }

        // 2. Récupération de TOUTES les factures
        $args = [
            'post_type'      => CPT_Facture::fGetSlug(),
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC'
        ];

        $query = new WP_Query($args);

        // Listes temporaires pour remplir dynamiquement nos filtres HTML
        $liste_clients    = [];
        $liste_emissaires = [];

        ob_start();
        ?>
        
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
        
        <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

        <style>
            .jfa-filter-label {
                font-size: 0.8rem;
                font-weight: bold;
                text-uppercase: uppercase;
                color: #6c757d;
                margin-bottom: 5px;
            }
            /* Aligner les boutons d'export DataTables avec le style Bootstrap */
            .dt-buttons .btn {
                font-size: 0.85rem;
                border-radius: 8px;
            }
        </style>

        <div class="card border-0 shadow-sm rounded-4 mb-2 bg-white p-4">
            
            <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                <div class="bg-primary text-white rounded-3 p-2 me-3">
                    <i class="fas fa-file-invoice fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark text-uppercase">Registre des Factures</h5>
                    <span class="small text-muted">Gestion comptable, filtrage et exports CSV</span>
                </div>
            </div>

            <?php if (!$query->have_posts()) : ?>
                <div class="alert alert-info rounded-4 p-4 text-center">
                    <i class="fas fa-info-circle fs-4 mb-2"></i><br> Aucune facture n'a encore été générée sur la plateforme.
                </div>
            <?php else : 
                // Premier parcours de boucle pour collecter les clients/émissaires uniques pour les filtres
                while ($query->have_posts()) {
                    $query->the_post();
                    $oFact = new cFacture(['ID' => get_the_ID()]);
                    
                    $cID = $oFact->getClientID();
                    if ($cID > 0 && !isset($liste_clients[$cID])) {
                        $oCl = new cClient(['ID' => $cID]);
                        $liste_clients[$cID] = $oCl->getPrenomNom();
                    }
                    
                    $eID = $oFact->getEmissaireID();
                    if ($eID > 0 && !isset($liste_emissaires[$eID])) {
                        $oEm = new cClient(['wpUserID' => $eID]);
                        $liste_emissaires[$eID] = $oEm->getPrenomNom();
                    }
                }
                $query->rewind_posts(); // On rembobine la requête pour le tableau HTML
                asort($liste_clients);
                asort($liste_emissaires);
            ?>

                <div class="row g-3 mb-2 p-32 bg-light rounded-4">
                    <div class="col-md-4">
                        <div class="jfa-filter-label">Type de document</div>
                        <select id="jfa-filter-type" class="form-select form-select-sm rounded-3">
                            <option value="COMMISSION">Uniquement Commissions JFA (Notre CA)</option>
                            <option value="COURSE">Uniquement Courses Émissaires (Mandat)</option>
                            <option value="">Tous les types</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="jfa-filter-label">Filtrer par Client</div>
                        <select id="jfa-filter-client" class="form-select form-select-sm rounded-3">
                            <option value="">Tous les clients</option>
                            <?php foreach ($liste_clients as $id => $nom) : ?>
                                <option value="<?php echo esc_html($nom); ?>"><?php echo esc_html($nom); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="jfa-filter-label">Filtrer par Émissaire</div>
                        <select id="jfa-filter-emissaire" class="form-select form-select-sm rounded-3">
                            <option value="">Tous les émissaires</option>
                            <?php foreach ($liste_emissaires as $id => $nom) : ?>
                                <option value="<?php echo esc_html($nom); ?>"><?php echo esc_html($nom); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 w-100" id="jfaPostFacturesTable">
                        <thead class="table-light">
                            <tr>
                                <th class="small fw-bold text-muted text-uppercase">Date</th>
                                <th class="small fw-bold text-muted text-uppercase">Numéro</th>
                                <th class="small fw-bold text-muted text-uppercase">Type</th>
                                <th class="small fw-bold text-muted text-uppercase">Mission</th>
                                <th class="small fw-bold text-muted text-uppercase">Client</th>
                                <th class="small fw-bold text-muted text-uppercase">Émissaire</th>
                                <th class="small fw-bold text-muted text-uppercase">Montant HT</th>
                                <th class="small fw-bold text-muted text-uppercase">Montant TTC</th>
                                <th class="small fw-bold text-muted text-uppercase text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            while ($query->have_posts()) : $query->the_post(); 
                                $oFacture = new cFacture(['ID' => get_the_ID()]);
                                $oMission = new cMission(['ID' => $oFacture->getMissionID()]);
                                
                                $oClient = $oFacture->getClientID() ? new cClient(['ID' => $oFacture->getClientID()]) : null;
                                $oEmissaire = $oFacture->getEmissaireID() ? new cClient(['wpUserID' => $oFacture->getEmissaireID()]) : null;
                                
                                $isComm = ($oFacture->getTypeFacture() === 'commission');
                            ?>
                            <tr>
                                <td>
                                    <span class="d-none"><?php echo esc_attr(get_the_date('Ymd')); // Pour trier proprement par date invisiblement ?></span>
                                    <div class="fw-bold text-dark small"><?php echo esc_html($oFacture->getDateFacture('d/m/Y')); ?></div>
                                </td>
                                <td>
                                    <span class="font-monospace small fw-bold"><?php echo esc_html($oFacture->getNumFactureComptable()); ?></span>
                                </td>
                                <td>
                                    <?php if ($isComm) : ?>
                                        <span class="badge bg-light text-primary border border-primary-subtle fw-bold" style="font-size:0.7rem;">COMMISSION</span>
                                    <?php else : ?>
                                        <span class="badge bg-light text-secondary border border-secondary-subtle fw-bold" style="font-size:0.7rem;">COURSE</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="small fw-bold text-muted">#<?php echo esc_html($oFacture->getMissionID()); ?></span>
                                    <div class="small text-muted" style="font-size: 0.7rem;"><?php echo esc_html($oMission->getMissionRef()); ?></div>
                                </td>
                                <td class="small fw-bold">
                                    <?php echo $oClient ? esc_html($oClient->getPrenomNom()) : '<span class="text-muted">-</span>'; ?>
                                </td>
                                <td class="small">
                                    <?php echo $oEmissaire ? esc_html($oEmissaire->getPrenomNom()) : '<span class="text-muted">-</span>'; ?>
                                </td>
                                <td class="font-monospace small">
                                    <?php echo number_format($oFacture->getHT(), 2, ',', ' '); ?> €
                                </td>
                                <td class="font-monospace small fw-bold text-dark">
                                    <?php echo number_format($oFacture->getTTC(), 2, ',', ' '); ?> €
                                </td>
                                <td class="text-end">
                                    <a href="<?php echo esc_url($oFacture->getSecureDownloadLink()); ?>" target="_blank" class="btn btn-sm btn-light border" title="Voir le PDF protégé">
                                        <i class="fas fa-file-pdf text-danger me-1"></i> PDF
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </tbody>
                    </table>
                </div>

                <script type="text/javascript">
                    jQuery(document).ready(function($) {
                        // Initialisation de la table
                        var table = $('#jfaPostFacturesTable').DataTable({
                            "pageLength": 25,
                            "order": [[0, "desc"]], // Tri par défaut sur la date décroissante
                            "language": {
                                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json" // Traduction complète en français
                            },
                            "dom": "<'row mb-3'<'col-sm-6'B><'col-sm-6'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
                            "buttons": [
                                {
                                    extend: 'csvHtml5',
                                    text: '<i class="fas fa-file-csv me-1"></i> Exporter au format CSV',
                                    className: 'btn btn-success shadow-sm btn-sm',
                                    title: 'JFA_Registre_Factures_' + new Date().toISOString().slice(0,10),
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4, 5, 6, 7] // Exclut la colonne Action (PDF) de l'export
                                    }
                                }
                            ]
                        });

                        // 1. Application immédiate du filtre de base sur la COMMISSION au chargement
                        table.column(2).search($('#jfa-filter-type').val()).draw();

                        // 2. Événement lors du changement du filtre de TYPE
                        $('#jfa-filter-type').on('change', function() {
                            table.column(2).search(this.value).draw();
                        });

                        // 3. Événement lors du changement du filtre CLIENT
                        $('#jfa-filter-client').on('change', function() {
                            table.column(4).search(this.value).draw();
                        });

                        // 4. Événement lors du changement du filtre ÉMISSAIRE
                        $('#jfa-filter-emissaire').on('change', function() {
                            table.column(5).search(this.value).draw();
                        });
                    });
                </script>

            <?php endif; ?>
        </div>
        
        <?php
        return ob_get_clean();
    }





// =================================================================================
//
// PARTIE CRM ?
//
// =================================================================================
add_shortcode('jfa_crm_global', 'market_render_admin_crm_global');

function market_render_admin_crm_global($atts) 
{
    $admin = new cAdministrateur(get_current_user_id());
    if (!$admin->estAdmin()) {
        return '<div class="alert alert-danger">Accès refusé. Espace Gérant uniquement.</div>';
    }

    // Gestion des filtres (par défaut : tout le monde)
    $filtre_role = isset($_GET['role']) ? sanitize_text_field($_GET['role']) : 'all';
    $search_query = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';

    // Préparation de la requête WP_Query
    $args = [
        'post_type'      => CPT_Client::fGetSlug(),
        'posts_per_page' => 50, 
        's'              => $search_query,
    ];

    // Application des filtres sur la WP_Query selon la structure de cClient
    if ($filtre_role === 'emissaire') {
        $args['meta_query'] = [
            [
                'key'     => 'emissaire_status',
                'value'   => ['valide', 'en_attente', 'refuse'],
                'compare' => 'IN'
            ]
        ];
    } elseif ($filtre_role === 'client_only') {
        $args['meta_query'] = [
            'relation' => 'OR',
            ['key' => 'emissaire_status', 'compare' => 'NOT EXISTS'],
            ['key' => 'emissaire_status', 'value' => '', 'compare' => '=']
        ];
    } elseif ($filtre_role === 'suspendu') {
        $args['meta_query'] = [
            [
                'key'     => 'isSuspendu',
                'value'   => 'oui',
                'compare' => '='
            ]
        ];
    }

    $query = new WP_Query($args);

    ob_start();
    ?>
    <style>
        /* --- STYLES CRM JFA --- */
        .crm-header { background: #fdfdfd; border-radius: 12px 12px 0 0; padding: 20px; border-bottom: 2px solid #f0f0f0; }
        .crm-tabs a { color: #6c757d; font-weight: 600; padding: 8px 16px; border-radius: 20px; text-decoration: none; transition: 0.2s; font-size: 0.9rem; }
        .crm-tabs a.active { background-color: #8A1538; color: white; }
        .crm-tabs a:hover:not(.active) { background-color: #f0f0f0; }
        .avatar-circle { width: 40px; height: 40px; background: #e9ecef; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #8A1538; }
        .table-crm th { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: #a0a0a0; border-bottom: 2px solid #f0f0f0; }
        .table-crm td { vertical-align: middle; font-size: 0.95rem; }
    </style>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        
        <div class="crm-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h4 class="fw-bold mb-0 text-dark"><i class="fas fa-users me-2" style="color: #8A1538;"></i>Annuaire CRM</h4>
            
            <form method="get" class="d-flex" style="max-width: 300px;">
                <?php if(isset($_GET['page_id'])) : ?><input type="hidden" name="page_id" value="<?php echo $_GET['page_id']; ?>"><?php endif; ?>
                <input type="hidden" name="role" value="<?php echo esc_attr($filtre_role); ?>">
                
                <div class="input-group">
                    <input type="text" name="search" class="form-control rounded-start-pill border-end-0 shadow-none" placeholder="Chercher un nom..." value="<?php echo esc_attr($search_query); ?>">
                    <button class="btn border border-start-0 rounded-end-pill bg-white text-muted shadow-none" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>
        </div>

        <div class="px-4 py-3 border-bottom d-flex flex-wrap gap-2 crm-tabs bg-white">
            <?php $base_url = remove_query_arg(['role', 'search']); ?>
            <a href="<?php echo add_query_arg('role', 'all', $base_url); ?>" class="<?php echo $filtre_role === 'all' ? 'active' : ''; ?>">Tous</a>
            <a href="<?php echo add_query_arg('role', 'client_only', $base_url); ?>" class="<?php echo $filtre_role === 'client_only' ? 'active' : ''; ?>">Clients</a>
            <a href="<?php echo add_query_arg('role', 'emissaire', $base_url); ?>" class="<?php echo $filtre_role === 'emissaire' ? 'active' : ''; ?>">Émissaires</a>
            <a href="<?php echo add_query_arg('role', 'suspendu', $base_url); ?>" class="<?php echo $filtre_role === 'suspendu' ? 'active' : ''; ?> text-danger">Comptes Suspendus</a>
        </div>

        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-hover table-crm mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Utilisateur</th>
                            <th>Contact</th>
                            <th>Type / Statut</th>
                            <th class="text-center">Activité</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($query->have_posts()) : 
                            while ($query->have_posts()) : $query->the_post(); 
                                $client = new cClient(['ID' => get_the_ID()]); 
                                
                                // Utilisation stricte des getters
                                $nom = method_exists($client, 'getNom') ? $client->getNom() : '';
                                $prenom = method_exists($client, 'getPrenom') ? $client->getPrenom() : '';
                                
                                $nom_complet = method_exists($client, 'getPrenomNom') ? $client->getPrenomNom() : trim($prenom . ' ' . $nom);
                                if (empty($nom_complet)) $nom_complet = 'Utilisateur #' . $client->ID();
                                
                                $initiales = strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
                                
                                // Vérification du statut émissaire via un getter supposé getEmissaireStatus()
                                $status_emissaire = method_exists($client, 'getEmissaireStatus') ? $client->getEmissaireStatus() : '';
                                $est_emissaire = in_array($status_emissaire, ['valide', 'en_attente', 'refuse']);
                                
                                // Suspension gérée par ta nouvelle méthode
                                $est_suspendu = method_exists($client, 'isSuspendu') ? $client->isSuspendu() : false;
                        ?>
                        <tr class="<?php echo $est_suspendu ? 'bg-light' : ''; ?>">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3 <?php echo $est_suspendu ? 'opacity-50' : ''; ?>"><?php echo esc_html($initiales); ?></div>
                                    <div>
                                        <div class="fw-bold text-dark mb-1">
                                            <?php echo esc_html($nom_complet); ?>
                                            <?php if($est_suspendu): ?> 
                                                <span class="badge bg-danger ms-1" style="font-size:0.65rem;"><i class="fas fa-ban me-1"></i>Suspendu</span> 
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted small">
                                            ID: #<?php echo $client->ID(); ?> • Inscrit le <?php echo esc_html($client->getMembreDepuis('d/m/y')); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            
                            <td>
                                <div class="small text-muted"><i class="fas fa-envelope me-1"></i> <?php echo esc_html($client->getEmail()); ?></div>
                                <?php $phone = method_exists($client, 'getTelephone') ? $client->getTelephone() : (method_exists($client, 'getPhone') ? $client->getPhone() : ''); ?>
                                <?php if (!empty($phone)): ?>
                                    <div class="small text-muted mt-1"><i class="fas fa-phone me-1"></i> <?php echo esc_html($phone); ?></div>
                                <?php endif; ?>
                            </td>
                            
                            <td>
                                <?php if ($est_emissaire): ?>
                                    <div class="mb-1">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle"><i class="fas fa-motorcycle me-1"></i> Émissaire</span>
                                    </div>
                                    <div class="small text-muted">
                                        Statut: <?php echo esc_html(ucfirst($status_emissaire)); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle"><i class="fas fa-user me-1"></i> Client</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center">
                                <?php 
                                    $nb = $client->countMissionsCrees();
                                    echo '<div class="small fw-bold text-info">'. $nb .' créées</div>';
                                    if ($est_emissaire) 
                                    {
                                        $nb = $client->countMissionsDelivrees();
                                        echo '<div class="small fw-bold text-success">'. $nb .' délivrées</div>';
                                    }
                                ?>
                            </td>
                            
                            <td class="text-end pe-4">
                                <a href="<?php echo get_home_url().'/espace-admin-fiche-client/?client_id='.$client->ID(); ?>" 
                                   class="btn btn-sm btn-light border shadow-sm text-primary" title="Voir la fiche complète">
                                   <i class="fas fa-eye"></i>
                                </a>
                                
                                <?php $user_wp_id = method_exists($client, 'getUserID') ? $client->getUserID() : (method_exists($client, 'getWPUserID') ? $client->getWPUserID() : 0); ?>
                                <button class="btn btn-sm shadow-sm ms-1 btn-toggle-suspend <?php echo $est_suspendu ? 'btn-success' : 'btn-outline-danger'; ?>" 
                                        data-user-id="<?php echo esc_attr($user_wp_id); ?>" 
                                        data-action-suspend="<?php echo $est_suspendu ? '0' : '1'; ?>"
                                        title="<?php echo $est_suspendu ? 'Réactiver le compte' : 'Suspendre le compte'; ?>">
                                    <i class="fas <?php echo $est_suspendu ? 'fa-unlock' : 'fa-ban'; ?>"></i>
                                </button>
                            </td>
                        </tr>
                        <?php 
                            endwhile; 
                            wp_reset_postdata();
                        else : 
                        ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-search fa-2x mb-3 opacity-25"></i><br>Aucun résultat.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // On utilise la délégation d'événement pour que ça marche même si tu recharges une partie du tableau
            document.querySelector('.table-crm').addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-toggle-suspend');
                if (!btn) return;

                const userId = btn.getAttribute('data-user-id');
                const actionSuspend = btn.getAttribute('data-action-suspend');
                const originalHtml = btn.innerHTML;

                // Feedback visuel
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'jfa_toggle_user_suspension',
                        user_id: userId,
                        suspend: actionSuspend,
                        security: '<?php echo wp_create_nonce('jfa_admin_nonce'); ?>'
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        // Inversion visuelle du bouton sans recharger la page
                        const isNowSuspended = (actionSuspend === '1');
                        btn.className = `btn btn-sm shadow-sm ms-1 btn-toggle-suspend ${isNowSuspended ? 'btn-success' : 'btn-outline-danger'}`;
                        btn.setAttribute('data-action-suspend', isNowSuspended ? '0' : '1');
                        btn.innerHTML = `<i class="fas ${isNowSuspended ? 'fa-unlock' : 'fa-ban'}"></i>`;
                        btn.title = isNowSuspended ? 'Réactiver le compte' : 'Suspendre le compte';
                        
                        // Optionnel : ajouter visuellement le badge "Suspendu" dans la colonne Utilisateur
                        // Pour faire simple, un petit rechargement de page est plus sûr pour mettre à jour les badges CSS
                        window.location.reload(); 
                    } else {
                        alert(data.data);
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                    }
                });
            });
        });
    </script>

    <?php
    return ob_get_clean();
}


// ------------------------------------------------
//
// AJAX DE SUSPENSION D'UN COMPTE CLIENT
//
// ------------------------------------------------
    add_action('wp_ajax_jfa_toggle_user_suspension', 'jfa_ajax_toggle_user_suspension');
    function jfa_ajax_toggle_user_suspension() 
    {
        // Sécurité : Vérification du nonce
        check_ajax_referer('jfa_admin_nonce', 'security');

        $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
        $suspendre = isset($_POST['suspend']) && $_POST['suspend'] === '1';

        if ($user_id <= 0) {
            wp_send_json_error("ID utilisateur invalide.");
        }

        $admin = new cAdministrateur(get_current_user_id());
        
        // Appel de la méthode de ta classe
        $success = $admin->toggleUserSuspension($user_id, $suspendre);

        if ($success) {
            wp_send_json_success([
                'message' => $suspendre ? "Utilisateur suspendu." : "Utilisateur réactivé.",
                'new_status' => $suspendre ? '0' : '1' // Renvoie l'inverse pour le prochain clic
            ]);
        } else {
            wp_send_json_error("Impossible de modifier le statut de l'utilisateur.");
        }
    }













