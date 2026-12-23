<?php
/*
Template Name: Espace Admin / Fiche Client
*/

// ============================================================================
// 1. INCLUSIONS ET CONFIGURATION INITIALE
// ============================================================================
include( 'redirection.php' );
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
include( 'header-admin.php' ); 

setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

global $menu_superadmin, $menu_gerant, $post;

// ============================================================================
// 2. VÉRIFICATION DES DROITS ET RÉCUPÉRATION DU CLIENT
// ============================================================================
$admin = new cAdministrateur(get_current_user_id());

// Sécurité : Blocage si l'utilisateur n'a pas les droits nécessaires
if (!$menu_gerant) {
    die("Page indisponible");
}
if (!$admin->estAdmin()) {
     die("Accès refusé.");
}

// Sécurité : Assainissement du paramètre GET (On force en entier)
$client_id = isset($_GET['client_id']) ? intval($_GET['client_id']) : 0;

if ($client_id <= 0) {
     die("Erreur de client. Aucun ID valide fourni.");
}

// Instanciation de l'objet Client cible
$client = new cClient(['ID' => $client_id]);


    // Calcul des stats avec transient (via les méthodes créées précédemment)
    $nb_crees       = $client->countMissionsCrees();
    $nb_delivrees   = $client->countMissionsDelivrees();
    $ca_client      = $client->getCA_HT_Plateforme();
// ============================================================================
// 3. DÉFINITION DES FONCTIONS DE RENDU (Doivent être chargées AVANT le HTML)
// ============================================================================


// ============================================================================
// 4. STRUCTURE HTML PRINCIPALE
// ============================================================================
?>
<script src="<?php echo get_template_directory_uri(); ?>/admin/custom/autocomplete.js?v=<?php echo time(); ?>"></script>
<style>
    /* Style ultra-compact pour le back-office */
    .admin-client-update-box { padding: 0.5rem; }
    .card-body { padding: 1rem !important; }
    .mb-4 { margin-bottom: 0.5rem !important; }
    .mb-3 { margin-bottom: 0.3rem !important; }
    .form-label { font-size: 0.75rem; font-weight: bold; text-transform: uppercase; margin-bottom: 0.1rem !important; }
    .form-control, .form-select { padding: 0.3rem 0.6rem !important; font-size: 0.85rem !important; }
</style>

<div class="row">
    <div class="col-12 zoneTitreAdmin">
      <h3 class="float-center bold"><?php echo $admin->getNomComplet(); ?><br>Espace Gérant - Fiche client</h3>  
   </div>
</div>

<div class="row white pt-1">    
    <div class="container-fluid py-4">
        
        <!-- ==================== BANDEAU CLIENT HAUT ==================== -->
        <div class="card border-0 shadow-sm rounded-4 mb-2" style="background-color: #fdfbfb;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex justify-content-center align-items-center text-white fs-4 me-3 shadow-sm" 
                         style="width: 60px; height: 60px; background-color: #8A1538;">
                        <?php echo esc_html(strtoupper(substr($client->getPrenom(), 0, 1) . substr($client->getNom(), 0, 1))); ?>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0 text-dark">
                            <?php echo esc_html($client->getPrenomNom()); ?>
                        </h4>
                        <div class="small text-muted">
                            <i class="fas fa-envelope me-1"></i> <?php echo esc_html($client->getEmail()); ?> | 
                            <i class="fas fa-clock me-1"></i> le <?php echo esc_html($client->getMembreDepuis('d/m/Y')); ?>
                            <br> 
                            <i class="fas fa-box me-1"></i> <span class="fw-bold text-info" style="font-size: 0.9rem;"><?php echo $nb_crees; ?></span> M.créées
                            <?php if ($client->isEmissaireValide()): ?>
                                <span class="fw-bold text-success" style="font-size: 0.9rem;"><?php echo $nb_delivrees; ?></span> M.délivrées
                            <?php endif; ?>
                            | 
                             <span class="fw-bold text-warning" style="font-size: 0.9rem;"><?php echo $ca_client; ?></span> €
                            <br> 
                            <i class="fas fa-clock me-1"></i> <span class="fw-bold text-info" style="font-size: 0.9rem;"></span> Dernière mission : 
                            <?php echo $client->getDerniereMissionRelative(); ?>
                        </div>
                                                           
                                
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <?php 
                    $status = $client->getEmissaireStatus();
                    if($status === 'valide') echo '<span class="badge bg-success d-flex align-items-center px-3"><i class="fas fa-check-circle me-1"></i> Émissaire Actif</span>';
                    elseif($status === 'en_attente') echo '<span class="badge d-flex align-items-center px-3" style="background-color:#8A1538;"><i class="fas fa-hourglass-half me-1"></i> En attente</span>';
                    elseif($status === 'refuse') echo '<span class="badge bg-danger d-flex align-items-center px-3"><i class="fas fa-times-circle me-1"></i> Refusé</span>';
                    else echo '<span class="badge bg-secondary d-flex align-items-center px-3">Client Standard</span>';
                    
                    // 2. Ajout de l'alerte de complétion du profil
                    if ($client->estProfilComplet()) {
                        echo '<span class="badge bg-light text-success border border-success d-flex align-items-center px-3" title="Profil complet et Stripe configuré">
                                <i class="fa-duotone fa-thin fa-badge-check me-1"></i> Profil complet
                              </span>';
                    } else {
                        echo '<span class="badge bg-light text-warning border border-warning d-flex align-items-center px-3" title="Profil incomplet : vérifiez les documents ou Stripe">
                                <i class="fas fa-exclamation-triangle me-1"></i> Profil Incomplet
                              </span>';
                    }
                    ?>

                    <button class="btn btn-outline-secondary border"><i class="fas fa-paper-plane"></i></button>
                    <button class="btn btn-outline-danger border" title="Suspendre le compte"><i class="fas fa-ban"></i></button>
                </div>
            </div>
        </div>

        <!-- ==================== ONGLETS ET CONTENU ==================== -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 rounded-top-4">
                <ul class="nav nav-tabs fw-bold" id="clientTabs" role="tablist" style="border-bottom: 2px solid #f0f0f0;">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="general-tab" data-toggle="tab" data-target="#general" type="button" role="tab" style="color: #8A1538;">
                            <i class="fas fa-user me-2"></i>Profil Général
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-muted" id="emissaire-tab" data-toggle="tab" data-target="#emissaire" type="button" role="tab">
                            <i class="fas fa-motorcycle me-2"></i>Profil Émissaire
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-muted" id="missions-creees-tab" data-toggle="tab" data-target="#missions-creees" type="button" role="tab">
                            <i class="fas fa-box-open me-2"></i>Missions Créées
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-muted" id="missions-effectuees-tab" data-toggle="tab" data-target="#missions-effectuees" type="button" role="tab">
                            <i class="fas fa-route me-2"></i>Missions Effectuées
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-muted" id="historique-tab" data-toggle="tab" data-target="#historique" type="button" role="tab">
                            <i class="fas fa-history me-2"></i>Historique / Contact
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="clientTabsContent">
                    
                    <!-- ONGLET : PROFIL GÉNÉRAL -->
                    <div class="tab-pane fade show active" id="general" role="tabpanel">
                        <h6 class="text-uppercase text-muted small fw-bold mb-4">Informations Personnelles & Contact</h6>
                        <?php echo market_render_admin_tab_general($client); ?>
                    </div>
                    
                    <!-- ONGLET : PROFIL ÉMISSAIRE -->
                    <div class="tab-pane fade" id="emissaire" role="tabpanel">
                        <?php echo market_render_admin_tab_emissaire($client); ?>
                    </div>
                    
                    <!-- ONGLET : Missions Créées -->
                    <div class="tab-pane fade" id="missions-creees" role="tabpanel">
                        <?php echo market_render_admin_tab_missions_creees($client); ?>
                    </div>
                    
                    <!-- ONGLET : Missions Effectuées -->
                    <div class="tab-pane fade" id="missions-effectuees" role="tabpanel">
                        <?php echo market_render_admin_tab_missions_effectuees($client); ?>
                    </div>
                    
                    
                </div>
            </div>
        </div>

        <div id="save-toast" class="position-fixed top-0 end-0 p-3" style="z-index: 1050; display: none;">
            <div class="toast align-items-center text-white bg-success border-0 show shadow-lg" role="alert">
                <div class="d-flex">
                    <div class="toast-body fw-bold"><i class="fas fa-check-circle me-2"></i> Modifications enregistrées</div>
                </div>
            </div>
        </div>
    </div>
</div></div>

<!-- ============================================================================
// 5. SCRIPTS GLOBAUX DU FICHIER (AJAX)
// ============================================================================ -->
<script>
    jQuery(document).ready(function($) 
    {
        // Variable globale définie en haut du fichier
        var ajaxurl = "<?php echo admin_url('admin-ajax.php'); ?>";

        $('.auto-save-admin').on('change', function() {
            var $input = $(this);
            var $box = $input.closest('.admin-client-update-box');
            
            // Données à envoyer
            var data = {
                'action': 'market_admin_update_client_data',
                'security': $box.find('.security').val(),
                'client_id': $box.find('.client_id').val(),
                'field': $input.attr('name'),
                'value': $input.is(':checkbox') ? ($input.is(':checked') ? 'true' : 'false') : $input.val()
            };

            // UI : Petit indicateur de chargement sur le champ
            $input.css('border-color', '#8A1538');

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: data,
                success: function(response) {
                    if (response.success) {
                        // Succès : Toast + retour couleur normale
                        $('#save-toast').fadeIn().delay(2000).fadeOut();
                        $input.css('border-color', '#ced4da');
                    } else {
                        alert('Erreur: ' + response.data);
                    }
                }
            });
        });
    });


    /// --- INITIALISATION ADMIN CLIENT ---
    // On laisse autocomplete.js gérer l'initialisation de Google Maps
    // On ne fait que remplir le champ texte si les cachés ont une valeur
    window.addEventListener('load', function() {
        const searchInput = document.getElementById('admin_client_search');
        const street = document.getElementById('admin_street');
        const cp = document.getElementById('admin_cp');
        const city = document.getElementById('admin_city');
        const feedbackDiv = document.getElementById('admin_address_feedback');
        const feedbackText = document.getElementById('admin_address_text');

        if (searchInput && street && street.value) {
            searchInput.value = `${street.value}, ${cp.value} ${city.value}`;
            searchInput.style.borderColor = "#28a745";
            if (feedbackDiv) feedbackDiv.style.display = 'block';
            if (feedbackText) feedbackText.innerText = searchInput.value;
        }
    });


</script>

<?php get_footer(); ?>