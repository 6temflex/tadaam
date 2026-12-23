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
// Liste des missions qui sont dispos pour MOi
// * Utilisation : [missions_disponibles compact="true" radius="15"]
add_shortcode('missions_disponibles', 'market_list_available_missions');

// =================================================================================
//
// ajout des actions
//
// =================================================================================


if (!function_exists('market_calculate_distance_km')) 
{
    /**
     * Calcule la distance à vol d'oiseau entre deux points géolocalisés (Formule de Haversine).
     * * @param float $lat1 Latitude du point de départ
     * @param float $lon1 Longitude du point de départ
     * @param float $lat2 Latitude du point d'arrivée
     * @param float $lon2 Longitude du point d'arrivée
     * @return float Distance en kilomètres (arrondie à 1 décimale)
     */
    function market_calculate_distance_km($lat1, $lon1, $lat2, $lon2) {
        // Sécurité : Si les deux points sont strictement identiques, la distance est nulle
        if (($lat1 == $lat2) && ($lon1 == $lon2)) {
            return 0.0;
        }
        
        // 1. Calcul de la différence de longitude
        $theta = $lon1 - $lon2;
        
        // 2. Formule trigonométrique de Haversine
        $dist = sin(deg2rad((float)$lat1)) * sin(deg2rad((float)$lat2)) +  cos(deg2rad((float)$lat1)) * cos(deg2rad((float)$lat2)) * cos(deg2rad((float)$theta));
        
        // 3. Sécurisation de la valeur pour la fonction arc cosinus (doit être entre -1 et 1)
        $dist = max(-1.0, min(1.0, $dist));
        $dist = acos($dist);
        
        // 4. Conversion des radians en degrés
        $dist = rad2deg($dist);
        
        // 5. Conversion en miles (1 degré = 60 minutes d'arc, 1 minute d'arc = 1.1515 miles)
        $miles = $dist * 60 * 1.1515;
        
        // 6. Conversion finale des miles en kilomètres (1 mile = 1.609344 km) et arrondi
        return round($miles * 1.609344, 1);
    }
}


// =================================================================================
//
// FONCTIONS
//
// =================================================================================

// --------------------------------------------------------------------------------
// Liste des missions qui sont dispos pour MOi
// --------------------------------------------------------------------------------
function market_list_available_missions($atts) 
{
    // -------------------------------------
    // 1. Paramétrage du shortcode
    // -------------------------------------
    $atts = shortcode_atts([
        'compact' => 'false', 
        'radius'  => 20, // Rayon par défaut
        'title'   => 'Missions disponibles' // Titre par défaut
    ], $atts);
    
    $is_compact = ($atts['compact'] === 'true');
    $section_title = $atts['title'];

    // -------------------------------------
    // 2. Vérifications
    // -------------------------------------
    if (!is_user_logged_in()) {
        return '<div class="alert alert-warning text-center">Connectez-vous pour voir les missions disponibles.</div>';
    }

    $current_user_id = get_current_user_id();
    $client = new cClient(['wpUserID' => $current_user_id]);
    
    if (!$client->isMyProfileEmissaire()) {
        return '<div class="alert alert-info text-center">Veuillez valider votre profil émissaire pour accéder aux missions.</div>';
    }

    $user_lat = (float) get_user_meta($current_user_id, '_lat', true);
    $user_lng = (float) get_user_meta($current_user_id, '_lng', true);

    if (!$user_lat || !$user_lng) {
        return '<div class="alert alert-warning text-center">Veuillez configurer votre adresse géolocalisée dans votre profil.</div>';
    }

    $client_radius = $client->getRayonRecherche();
    $radius = ($client_radius > 0) ? (float)$client_radius : (float)$atts['radius'];

    $dnd_notice = '';
    if ($client->isDoNotDisturb()) {
        $dnd_notice = '<div class="alert alert-warning small text-center mb-1"><i class="fas fa-bed me-2"></i><strong>Mode "Ne pas déranger" actif.</strong> Vous pouvez tout de même consulter les missions.</div>';
    }

    // -------------------------------------
    // 3. Calcul spatial (Haversine SQL)
    // -------------------------------------
    $spatial_filter = function($clauses) use ($user_lat, $user_lng, $radius) {
        global $wpdb;
        $clauses['join'] .= " 
            INNER JOIN {$wpdb->postmeta} AS lat_meta ON ({$wpdb->posts}.ID = lat_meta.post_id AND lat_meta.meta_key = '_pickup_lat')
            INNER JOIN {$wpdb->postmeta} AS lng_meta ON ({$wpdb->posts}.ID = lng_meta.post_id AND lng_meta.meta_key = '_pickup_lng') ";
        
        $haversine = " (6371 * acos(cos(radians($user_lat)) * cos(radians(lat_meta.meta_value)) * cos(radians(lng_meta.meta_value) - radians($user_lng)) + sin(radians($user_lat)) * sin(radians(lat_meta.meta_value)))) ";
        $clauses['where'] .= " AND $haversine <= $radius ";
        return $clauses;
    };

    add_filter('posts_clauses', $spatial_filter);

    // -------------------------------------
    // 4. Requête WP_Query
    // -------------------------------------
    $args = [
        'post_type'      => CPT_Mission::fGetSlug(),
        'post_status'    => ['publish', 'draft'], // Ajuster selon le statut des missions "ouvertes"
        'posts_per_page' => $is_compact ? 5 : 15,

        // FILTRE PAR TAXONOMIE : On cible uniquement les missions avec l'empreinte acceptée
        'tax_query'      => [
            [
                'taxonomy' => 'statut-mission',
                'field'    => 'slug',
                'terms'    => 'empreinte-acceptee',
            ],
        ],
        'meta_query'     => [
            'relation' => 'AND',
            [
                'key'     => '_clientID',
                'value'   => $client->ID(),
                'compare' => '!='
            ]
        ]
    ];


    $query = new WP_Query($args);
    remove_filter('posts_clauses', $spatial_filter); 
    
    // -------------------------------------
    // 5. Rendu HTML
    // -------------------------------------
    ob_start();
    
    // NOUVEAU : En-tête de section
    if (!empty($section_title)) : ?>
        <div class="d-flex align-items-center mb-2">
            <div class="d-flex align-items-center justify-content-center rounded-3 me-3 shadow-sm" style="background-color: #E67E22; color: white; width: 42px; height: 42px;">
                <i class="fas fa-motorcycle fs-5"></i>
            </div>
            <h5 class="fw-bold mb-0 text-uppercase" style="color: #2c3e50; font-size: 1.1rem; letter-spacing: 0.5px;">
                <?php echo esc_html($section_title); ?>
            </h5>
        </div>
    <?php endif;

    echo $dnd_notice;

    if ($query->have_posts()) : ?>
    
        <div class="row g-3">
            <?php while ($query->have_posts()) : $query->the_post();
                $oMission = new cMission(['ID' => get_the_ID()]);
                
                $gain = $oMission->getPriceForEmissaire(true);

                $pickupData   = $oMission->getAdressPickup();
                $deliveryData = $oMission->getAdressDelivery();

                $pickupCity   = $pickupData['CITY'] ?: 'À définir';
                $deliveryCity = $deliveryData['CITY'] ?: 'À définir';
                
                // Construction de l'adresse complète pour le retrait
                $namePickup   = $oMission->getNamePickup();
                $fullPickupAddress = ($namePickup ? $namePickup . ' - ' : '') . ($pickupData['STREET'] ?? '') . ', ' . ($pickupData['CP'] ?? '') . ' ' . $pickupCity;

                $size         = $oMission->getSizeParcel() ?: 'NC';
                $weight       = number_format($oMission->getWeightParcel(), 1, ',', '');

                // Distance d'approche
                $distanceApproche = $oMission->getDistanceFrom($user_lat, $user_lng);
            ?>
                <div class="<?php echo $is_compact ? 'col-md-12' : 'col-12 col-xl-6'; ?>">
                    <div class="card p-2 shadow-sm h-100 border-0 rounded-4 transition-hover" style="background-color: #ffffff; border-left: 4px solid #E67E22 !important;">
                        
                        <div class="position-relative ps-2">
                            <div style="position: absolute; left: 11px; top: 18px; bottom: 18px; width: 2px; background-color: #e9ecef; z-index: 0;"></div>

                            <div class="d-flex align-items-center mb-4 position-relative" style="z-index: 1;">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center border border-2 border-warning shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                    <div class="bg-warning rounded-circle" style="width: 8px; height: 8px;"></div>
                                </div>
                                <div class="ms-3 d-flex flex-column flex-sm-row align-items-sm-center w-100">
                                    <div class="me-4" style="min-width: 80px;">
                                        <span class="d-block text-muted lh-1 mb-1" style="font-size: 0.65rem; text-transform: uppercase; font-weight: 700;">Retrait</span>
                                        <span class="fw-bold text-dark fs-6 lh-1"><?php echo esc_html($pickupCity); ?></span>
                                    </div>
                                    <div class="text-dark mt-1 mt-sm-0" style="font-size: 0.9rem; line-height: 1.2;">
                                        <?php echo esc_html($fullPickupAddress); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center position-relative" style="z-index: 1;">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center border border-2 border-success shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                    <i class="fas fa-flag-checkered text-success" style="font-size: 0.6rem;"></i>
                                </div>
                                <div class="ms-3 d-flex flex-column flex-sm-row align-items-sm-center w-100">
                                    <div class="me-4" style="min-width: 80px;">
                                        <span class="d-block text-muted lh-1 mb-1" style="font-size: 0.65rem; text-transform: uppercase; font-weight: 700;">Livraison</span>
                                        <span class="fw-bold text-dark fs-6 lh-1"><?php echo esc_html($deliveryCity); ?></span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                                        <span class="badge bg-light text-dark border shadow-0 px-3 py-2 fw-normal" style="font-size: 0.8rem;">
                                            <i class="fas fa-location-arrow text-primary me-2"></i> à <?php echo esc_html($distanceApproche); ?> km
                                        </span>
                                        <span class="badge bg-light text-secondary border shadow-0 px-3 py-2 fw-normal" style="font-size: 0.8rem;">
                                            <i class="fas fa-eye-slash me-2"></i> Dest. masquée
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-1 text-muted opacity-25">

                        <div class="d-flex justify-content-between align-items-end mt-auto">
                            <div class="mb-1">
                                <span class="badge bg-secondary rounded-pill fw-bold px-2" style="font-size: 0.8rem;">
                                    <i class="fas fa-box-open me-2"></i>Taille <?php echo esc_html($size); ?> • <?php echo esc_html($weight); ?> kg
                                </span>
                            </div>
                            
                            <div class="d-flex align-items-end gap-4">
                                <div class="text-end mb-1">
                                    <span class="d-block text-muted lh-1 mb-1" style="font-size: 0.65rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Gain</span>
                                    <h4 class="text-success fw-bold mb-0 lh-1"><?php echo number_format((float)$gain, 2, ',', ' '); ?> €</h4>
                                </div>
                                <a href="<?php echo $oMission->getPermalink(); ?>" class="btn text-white px-2 fw-bold rounded-pill shadow-sm text-uppercase" style="background-color: #E67E22; font-size: 0.85rem;">
                                    Détails <i class="fas fa-chevron-right ms-1" style="font-size: 0.75rem;"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>        
        </div>
        
        <style>
            .transition-hover { transition: transform 0.15s ease, box-shadow 0.15s ease; }
            .transition-hover:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important; }
        </style>
        
    <?php else : ?>
        <div class="alert alert-secondary text-center rounded-4 border-0 shadow-sm p-4">
            <i class="fas fa-satellite-dish fa-2x text-muted mb-3 opacity-50"></i>
            <h6 class="fw-bold text-dark mb-1">Aucune mission à proximité</h6>
            <p class="text-muted small mb-0">Nous n'avons trouvé aucune course dans un rayon de <?php echo esc_html($radius); ?> km autour de chez vous.</p>
        </div>
    <?php endif; 
    
    wp_reset_postdata();
    return ob_get_clean();
}



add_shortcode('market_list_emissary_missions', 'market_render_emissary_mission_list');
function market_render_emissary_mission_list($atts) 
{
    // 1. Paramètres par défaut adaptés pour l'émissaire
    $a = shortcode_atts([
        'limit'    => -1,
        'view'     => 'full',
        'title'    => 'Mes missions',
        'subtitle' => 'Livraisons dont vous avez la charge',
        'icon'     => 'fa-motorcycle',
    ], $atts);

    $user_id = get_current_user_id();
    if (!$user_id) return '<p class="alert alert-warning text-center">Veuillez vous connecter.</p>';

    // 2. Appel de la méthode existante dans ta classe cMission
    $aMissions = cMission::getMissionsEffectueesByEmissaire($user_id, (int)$a['limit']);

    ob_start();
    ?>
    <style>
        /* --- STYLE EN-TÊTE PROFESSIONNEL --- */
        .jfa-dashboard-header {
            display: flex;
            align-items: center;
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 1px solid #ececec;
            position: relative;
        }
        .jfa-dashboard-header::after {
            content: "";
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--jfa-bordeaux, #8a1538); 
            border-radius: 3px;
        }
        .jfa-icon-container {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--jfa-bordeaux, #8a1538) 0%, #a31d45 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.4rem;
            margin-right: 15px;
            box-shadow: 0 4px 10px rgba(138, 21, 56, 0.2);
        }
        .jfa-title-text h5 {
            font-weight: 800;
            color: #2c3e50;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 1.1rem;
        }
        .jfa-title-text span {
            font-size: 0.85rem;
            color: #95a5a6;
        }
        .jfa-table-compact {
            font-size: 0.9rem;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>

    <div class="jfa-mission-wrapper card bg-white mb-3 p-3 border-0 shadow-sm rounded-4">
        
        <div class="jfa-dashboard-header">
            <div class="jfa-icon-container">
                <i class="fas <?php echo esc_attr($a['icon']); ?>"></i>
            </div>
            <div class="jfa-title-text">
                <h5><?php echo esc_html($a['title']); ?></h5>
                <span><?php echo esc_html($a['subtitle']); ?></span>
            </div>
        </div>

        <?php if (empty($aMissions)) : ?>
            <div class="text-center p-5 bg-light rounded-4 border border-dashed">
                <i class="fas fa-route fa-3x text-muted mb-3 opacity-25"></i>
                <p class="text-muted mb-0 fw-bold">Vous n'avez aucune mission en cours.</p>
                <a href="<?php echo home_url('/marche-aux-missions/'); ?>" class="btn btn-outline-primary rounded-pill mt-3 btn-sm fw-bold">
                    Trouver une mission
                </a>
            </div>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0 bg-white jfa-table-compact shadow-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="border-0 text-uppercase" style="font-size: 0.75rem;">Mission</th>
                            <th class="border-0 text-uppercase" style="font-size: 0.75rem;">Itinéraire</th>
                            <th class="border-0 text-uppercase" style="font-size: 0.75rem;">Gain</th>
                            <th class="border-0 text-center text-uppercase" style="font-size: 0.75rem;">Statut</th>
                            <th class="border-0 text-end text-uppercase" style="font-size: 0.75rem;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aMissions as $oMission) : 
                            $gain = $oMission->getPriceForEmissaire(true);
                        ?>
                        <tr>
                            <td class="border-bottom border-light">
                                <div class="fw-bold text-dark">#<?php echo esc_html($oMission->getID()); ?></div>
                                <div class="text-muted font-monospace" style="font-size: 0.7rem;"><?php echo esc_html($oMission->getMissionRef()); ?></div>
                            </td>
                            
                            <td class="border-bottom border-light">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-circle text-warning me-2" style="font-size: 0.5rem;"></i>
                                    <div>
                                        <span class="text-dark small fw-bold"><?php echo esc_html($oMission->getAdressPickup()['CITY'] ?: 'NC'); ?></span>
                                        <span class="text-muted ms-1" style="font-size: 0.7rem;">(Dès <?php echo esc_html($oMission->getDateAvailabilityFormatted('d/m')); ?>)</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt text-success me-2" style="font-size: 0.7rem; margin-left: -1px;"></i>
                                    <div>
                                        <span class="text-dark small fw-bold"><?php echo esc_html($oMission->getAdressDelivery()['CITY'] ?: 'NC'); ?></span>
                                        <span class="text-danger ms-1" style="font-size: 0.7rem;">(Max <?php echo esc_html($oMission->getDateDeliveryWantedFormatted('d/m')); ?>)</span>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="border-bottom border-light">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 fs-6">
                                    <?php echo number_format((float)$gain, 2, ',', ' '); ?> €
                                </span>
                            </td>

                            <td class="border-bottom border-light text-center">
                                <?php echo $oMission->getStatusBadge(); ?>
                                
                                <?php if ($oMission->getIsCodePickup() && !$oMission->getIsParcelRecovered() && $oMission->getStatusSlug() !== 'mission-terminee') : ?>
                                    <div class="mt-1 fw-bold text-info" style="font-size: 0.75rem;" title="Code à donner au point de retrait">
                                        <i class="fas fa-unlock-alt me-1"></i><?php echo esc_html($oMission->getCodePickup()); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            
                            <td class="border-bottom border-light text-end">
                                <a href="<?php echo $oMission->getPermalink(); ?>" class="btn btn-primary btn-sm rounded-pill fw-bold px-3 shadow-sm transition-hover">
                                    Gérer <i class="fas fa-chevron-right ms-1" style="font-size: 0.7rem;"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($a['view'] === 'compact') : ?>
                <div class="text-center mt-3 pt-2 border-top">
                    <a href="<?php echo home_url('/mes-livraisons/'); ?>" class="text-primary text-decoration-none small fw-bold">
                        Voir tout mon historique <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            <?php endif; ?>
            
        <?php endif; ?>
    </div>

    <?php
    return ob_get_clean();
}


// --------------------------------------------------------------------------------
// Détail d'une mission
// --------------------------------------------------------------------------------
function market_display_mission_detail_page() {
    // ---------------------------------------------------------
    // 1. INITIALISATION DE LA MISSION ET DE L'UTILISATEUR
    // ---------------------------------------------------------
    $mission_id = get_the_ID();
    if (get_post_type($mission_id) !== CPT_Mission::fGetSlug()) {
        $mission_id = isset($_GET['mission_id']) ? (int)$_GET['mission_id'] : 0;
    }

    if (!$mission_id) {
        return '<div class="alert alert-danger text-center">Mission introuvable.</div>';
    }

    $oMission = new cMission(['ID' => $mission_id]);

    if (!is_user_logged_in()) {
        return '<div class="alert alert-warning text-center">Vous devez être connecté pour accéder à cette page.</div>';
    }

    $current_user_id = get_current_user_id();
    $oEmissaire      = new cClient(['wpUserID' => $current_user_id]);

    // ---------------------------------------------------------
    // 2. IDENTIFICATION DU RÔLE DE L'UTILISATEUR ET SÉCURITÉ
    // ---------------------------------------------------------
    $is_assigned_to_me = ($oMission->getEmmissaireID() === $current_user_id);
    $is_my_mission     = ($oMission->getClientID() === $oEmissaire->ID());
    $is_admin          = current_user_can('manage_options');

    if ($oMission->getEmmissaireID() > 0 && !$is_assigned_to_me && !$is_my_mission && !$is_admin) {
        return '<div class="alert alert-danger text-center fw-bold mt-5"><i class="fas fa-lock me-2"></i>Cette mission est déjà en cours et réservée à ses participants.</div>';
    }

    // ---------------------------------------------------------
    // 3. VÉRIFICATION DES CONDITIONS D'ACCEPTATION
    // ---------------------------------------------------------
    $can_accept = true;
    $blocking_reason = '';
    
    // On récupère l'ID Stripe Connect de l'utilisateur connecté
    $stripe_connect_id = get_user_meta($current_user_id, '_stripe_connect_id', true);

    if ($oEmissaire->getEmissaireStatus() !== 'valide') {
        $can_accept = false;
        $blocking_reason = "Pour répondre à cette demande, veuillez charger vos documents légaux pour valider votre profil émissaire.";
    } elseif (empty($stripe_connect_id)) {
        $can_accept = false;
        $blocking_reason = "Pour répondre à cette demande, veuillez remplir les informations bancaires nécessaires (Stripe) pour recevoir vos paiements.";
    } elseif ($oMission->getEmmissaireID() > 0) {
        $can_accept = false;
        $blocking_reason = "Cette mission a déjà été attribuée à un autre émissaire.";
    } elseif ($is_my_mission) {
        $can_accept = false;
        $blocking_reason = "Vous ne pouvez pas vous attribuer votre propre mission.";
    } elseif ($oEmissaire->isDoNotDisturb()) {
        $can_accept = false;
        $blocking_reason = "Vous êtes en mode 'Ne pas déranger'. Désactivez-le dans vos préférences pour accepter des missions.";
    }

    // ---------------------------------------------------------
    // 4. PRÉ-DÉTECTION DE L'ÉTAT TERMINÉ
    // ---------------------------------------------------------
    $is_completed = false;
    $date_completed = '';
    
    if ($oMission->getStatusSlug() === 'mission-terminee' || (method_exists($oMission, 'getDateDeliveryDoneTimestamp') && $oMission->getDateDeliveryDoneTimestamp() > 0)) {
        $is_completed = true;
        $date_completed = method_exists($oMission, 'getDateDeliveryDoneFormatted') ? $oMission->getDateDeliveryDoneFormatted('d/m/Y à H:i') : date('d/m/Y à H:i');
    }

    // ---------------------------------------------------------
    // 5. TRAITEMENT DES FORMULAIRES (POST ACTIONS)
    // ---------------------------------------------------------
    $msg_notif = '';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mission_id']) && (int)$_POST['mission_id'] === $mission_id) {
        
        if (isset($_POST['action_accept_mission']) && $can_accept) {
            global $wpdb;
            if (get_post_meta($mission_id, '_emissaireID', true) === '') {
                add_post_meta($mission_id, '_emissaireID', 0, true);
            }
            $sql = $wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value = %d WHERE post_id = %d AND meta_key = %s AND meta_value = '0'", $current_user_id, $mission_id, '_emissaireID');
            
            if ($wpdb->query($sql) > 0) {
                $oMission->update(['dateMissionAccepted' => time(), 'status_slug' => 'mission-acceptee-par-emissaire']);
                $oMission = new cMission(['ID' => $mission_id]); 
                $is_assigned_to_me = true;
                $can_accept = false;
                $msg_notif = '<div class="alert alert-success fw-bold text-center rounded-3 mb-3 shadow-sm py-2"><i class="fas fa-check-circle me-2"></i>Mission acceptée avec succès !</div>';
            } else {
                $msg_notif = '<div class="alert alert-danger fw-bold text-center rounded-3 mb-3 shadow-sm py-2"><i class="fas fa-exclamation-triangle me-2"></i>Mission déjà remportée par un autre émissaire.</div>';
                $can_accept = false;
            }
        }
        
        elseif (isset($_POST['action_recovery_parcel']) && $is_assigned_to_me) {
            if (!$oMission->getIsParcelRecovered()) {
                $oMission->update(['isParcelRecovered' => true, 'dateRecoveryParcel' => time(), 'status_slug' => 'livraison-en-cours']);
                $oMission = new cMission(['ID' => $mission_id]); 
                $msg_notif = '<div class="alert alert-info fw-bold text-center rounded-3 mb-3 shadow-sm py-2"><i class="fas fa-box-open me-2"></i>Colis récupéré. Bonne route vers la destination !</div>';
            }
        }

        elseif (isset($_POST['action_close_mission']) && $is_assigned_to_me) {
            $input_code = isset($_POST['code_cloture']) ? sanitize_text_field(trim($_POST['code_cloture'])) : '';
            
            if (strtoupper($input_code) === strtoupper($oMission->getCodeCloture())) {
                $oMission->update([
                    'status_slug' => 'mission-terminee', 
                    'dateDeliveryDone' => time() 
                ]);
                $oMission = new cMission(['ID' => $mission_id]); 
                $msg_notif = '<div class="alert alert-success fw-bold text-center rounded-3 mb-3 shadow-sm py-2"><i class="fas fa-trophy me-2"></i>Félicitations ! La livraison est officiellement validée.</div>';
                
                $is_completed = true;
                $date_completed = method_exists($oMission, 'getDateDeliveryDoneFormatted') ? $oMission->getDateDeliveryDoneFormatted('d/m/Y à H:i') : date('d/m/Y à H:i');
            } else {
                $msg_notif = '<div class="alert alert-danger fw-bold text-center rounded-3 mb-3 shadow-sm py-2"><i class="fas fa-times-circle me-2"></i>Code de clôture incorrect. Demandez au destinataire de vérifier.</div>';
            }
        }
    }

    // ---------------------------------------------------------
    // 6. PRÉPARATION DES DONNÉES POUR L'AFFICHAGE
    // ---------------------------------------------------------
    $gain = $oMission->getPriceForEmissaire(true);
    
    $oDemandeur = new cClient(['ID' => $oMission->getClientID()]);
    $prenomDemandeur = $oDemandeur->getPrenom() ?: 'un client';
    
    if ($is_completed) {
        $titre_bandeau = "Mission accomplie";
    } else {
        $titre_bandeau = $is_my_mission ? "Livraison de votre colis" : "Livraison d'un colis pour " . esc_html($prenomDemandeur);
    }

    $emissaire_assigne_id = $oMission->getEmmissaireID();
    $prenom_emissaire_assigne = '';
    $avatar_emissaire = '';
    $date_acceptation = '';
    
    $is_recovered = $oMission->getIsParcelRecovered();
    $date_recovered = $is_recovered ? $oMission->getDateRecoveryParcel('d/m/Y à H:i') : '';

    if ($emissaire_assigne_id > 0) {
        $oEmissaireAssigne = new cClient(['wpUserID' => $emissaire_assigne_id]);
        $prenom_emissaire_assigne = $oEmissaireAssigne->getPrenom() ?: 'un émissaire';
        $avatar_emissaire = get_avatar($emissaire_assigne_id, 40, '', 'Photo', ['class' => 'rounded-circle shadow-sm']);
        $date_acceptation = $oMission->getDateMissionAccepted('d/m/Y à H:i');
    }

    $pickupData   = $oMission->getAdressPickup();
    $deliveryData = $oMission->getAdressDelivery();
    $pickupCity   = $pickupData['CITY'] ?: 'À définir';
    $deliveryCity = $deliveryData['CITY'] ?: 'À définir';

    $namePickup   = $oMission->getNamePickup();
    $fullPickupAddress = ($namePickup ? $namePickup . ' - ' : '') . ($pickupData['STREET'] ?? '') . ', ' . ($pickupData['CP'] ?? '') . ' ' . $pickupCity;

    $has_access_to_private_data = ($is_assigned_to_me || $is_my_mission || $is_admin);
    if ($has_access_to_private_data) {
        $fullDeliveryAddress = ($deliveryData['STREET'] ?? '') . ', ' . ($deliveryData['CP'] ?? '') . ' ' . $deliveryCity;
    } else {
        $fullDeliveryAddress = '••••••••••••••••••••••••, ' . ($deliveryData['CP'] ?? '') . ' ' . $deliveryCity;
    }

    $size   = $oMission->getSizeParcel() ?: 'NC';
    $weight = number_format($oMission->getWeightParcel(), 1, ',', '');
    $distanceCourse = $oMission->getCourseDistanceKm();

    if (!$is_completed) {
        $latP = $oMission->getLatPickup();
        $lngP = $oMission->getLngPickup();
        if ($emissaire_assigne_id > 0) {
            $latD = $oMission->getLatDelivery();
            $lngD = $oMission->getLngDelivery();
            $map_title = "Itinéraire de livraison";
            $map_icon  = "fa-route text-primary";
            $map_iframe_src = "https://maps.google.com/maps?saddr={$latP},{$lngP}&daddr={$latD},{$lngD}&output=embed";
        } else {
            $map_title = "Zone d'enlèvement";
            $map_icon  = "fa-map-marker-alt text-danger";
            $map_iframe_src = "https://maps.google.com/maps?q={$latP},{$lngP}&hl=fr&z=14&output=embed";
        }
    }

    // ---------------------------------------------------------
    // 7. GÉNÉRATION DU HTML
    // ---------------------------------------------------------
    ob_start();
    ?>
    

    <div class="container my-4">
        <?php echo $msg_notif; ?>

        <div class="card p-4 rounded-4 border-0 shadow-sm mb-4" style="background-color: #ffffff; border-left: 6px solid <?php echo $is_completed ? '#198754' : '#E67E22'; ?> !important;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">

                <div class="d-flex flex-column gap-3 w-100">
                    
                    <h4 class="fw-bold <?php echo $is_completed ? 'text-success' : 'text-dark'; ?> mb-0">
                        <i class="fas <?php echo $is_completed ? 'fa-check-circle' : 'fa-box'; ?> me-2 <?php echo $is_completed ? '' : 'text-secondary'; ?>"></i> 
                        <?php echo esc_html($titre_bandeau); ?>
                    </h4>
                    
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <span class="text-secondary font-monospace fw-semibold" style="font-size: 0.95rem;">
                            <i class="fas fa-hashtag me-1"></i><?php echo esc_html($oMission->getMissionRef()); ?>
                        </span>
                        <?php if ($is_my_mission) : ?>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle px-3 py-2 rounded-2 fw-bold" style="font-size: 0.75rem;">Vous êtes le destinataire</span>
                        <?php elseif ($is_assigned_to_me) : ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-2 rounded-2 fw-bold" style="font-size: 0.75rem;">Vous êtes l'émissaire</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <div class="border rounded-3 px-3 py-2 bg-white text-dark d-inline-flex align-items-center shadow-sm" style="font-size: 0.85rem;">
                            <i class="fas fa-route text-muted me-2"></i> Course : <strong class="ms-1"><?php echo esc_html($distanceCourse); ?> km</strong>
                        </div>
                        <div>
                            <?php echo $oMission->getStatusBadge(); ?>
                        </div>
                    </div>

                    <?php if ($emissaire_assigne_id > 0) : ?>
                        <div class="d-inline-flex align-items-center border rounded-pill bg-white shadow-sm pe-4 mt-1" style="max-width: max-content;">
                            <div class="me-3 p-1">
                                <?php echo $avatar_emissaire; ?>
                            </div>
                            <div class="d-flex flex-column justify-content-center py-1">
                                <span class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Prise en charge par</span>
                                <strong class="text-dark fs-6 lh-1 mt-1"><?php echo esc_html($prenom_emissaire_assigne); ?></strong>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <?php if (!$is_my_mission || $is_admin) : ?>
                    <div class="border rounded-4 bg-white p-4 text-center shadow-sm ms-md-auto" style="min-width: 220px;">
                        <span class="d-block text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">Rémunération Nette</span>
                        <h2 class="text-success fw-bold mb-0"><?php echo number_format((float)$gain, 2, ',', ' '); ?> €</h2>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <div class="row g-3">
            <div class="<?php echo $is_completed ? 'col-12' : 'col-lg-7 col-xl-8'; ?>">
                <div class="card p-3 rounded-4 border-0 shadow-sm h-100">
                    
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-map-marked-alt text-primary me-2"></i>Suivi de l'itinéraire</h6>
                    
                    <div class="position-relative ps-3 mb-3">
                        <div style="position: absolute; left: 23px; top: 28px; bottom: 28px; width: 2px; background-color: #e9ecef; z-index: 0;"></div>

                        <div class="d-flex align-items-start mb-3 position-relative" style="z-index: 1;">
                            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center border border-2 border-warning shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                <div class="bg-warning rounded-circle" style="width: 8px; height: 8px;"></div>
                            </div>
                            <div class="ms-3">
                                <span class="d-block text-muted small text-uppercase fw-bold lh-1 mb-1" style="font-size: 0.70rem;">Point de retrait (A)</span>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 1rem;"><?php echo esc_html($pickupCity); ?></h6>
                                <p class="text-secondary mb-1" style="font-size: 0.85rem;"><?php echo esc_html($fullPickupAddress); ?></p>
                            </div>
                        </div>

                        <?php if ($emissaire_assigne_id > 0) : ?>
                            <div class="d-flex align-items-start mb-3 position-relative" style="z-index: 1;">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center border border-2 border-primary shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                    <i class="fas fa-motorcycle text-primary" style="font-size: 0.6rem;"></i>
                                </div>
                                <div class="ms-3 w-100 pe-3">
                                    <div class="p-2 border rounded-3 bg-light border-primary" style="border-left: 3px solid #0d6efd !important;">
                                        <span class="d-block text-primary text-uppercase fw-bold lh-1 mb-1" style="font-size: 0.65rem;">Mission attribuée</span>
                                        <p class="text-dark mb-0" style="font-size: 0.85rem;">Prise en charge par <?php echo esc_html($prenom_emissaire_assigne); ?> le <?php echo esc_html($date_acceptation); ?>.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start mb-3 position-relative" style="z-index: 1;">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center border border-2 <?php echo $is_recovered ? 'border-info' : 'border-secondary border-opacity-50'; ?> shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                    <i class="fas fa-box-open <?php echo $is_recovered ? 'text-info' : 'text-secondary opacity-50'; ?>" style="font-size: 0.6rem;"></i>
                                </div>
                                <div class="ms-3 w-100 pe-3">
                                    <div class="p-2 border rounded-3 <?php echo $is_recovered ? 'bg-light border-info' : 'bg-transparent border-secondary border-opacity-25'; ?>" style="border-left: 3px solid <?php echo $is_recovered ? '#0dcaf0' : '#dee2e6'; ?> !important;">
                                        <span class="d-block text-uppercase fw-bold lh-1 mb-1 <?php echo $is_recovered ? 'text-info' : 'text-secondary'; ?>" style="font-size: 0.65rem;">Colis récupéré</span>
                                        <?php if ($is_recovered) : ?>
                                            <p class="text-dark mb-0" style="font-size: 0.85rem;">En route vers la destination depuis le <?php echo esc_html($date_recovered); ?>.</p>
                                        <?php else : ?>
                                            <p class="text-muted mb-0" style="font-size: 0.85rem; font-style: italic;">En attente d'enlèvement par l'émissaire.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start mb-3 position-relative" style="z-index: 1;">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center border border-2 <?php echo $is_completed ? 'border-success' : 'border-secondary border-opacity-50'; ?> shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                    <i class="fas fa-flag-checkered <?php echo $is_completed ? 'text-success' : 'text-secondary opacity-50'; ?>" style="font-size: 0.6rem;"></i>
                                </div>
                                <div class="ms-3 w-100 pe-3">
                                    <div class="p-2 border rounded-3 <?php echo $is_completed ? 'bg-success bg-opacity-10 border-success' : 'bg-transparent border-secondary border-opacity-25'; ?>" style="border-left: 3px solid <?php echo $is_completed ? '#198754' : '#dee2e6'; ?> !important;">
                                        <span class="d-block text-uppercase fw-bold lh-1 mb-1 <?php echo $is_completed ? 'text-success' : 'text-secondary'; ?>" style="font-size: 0.65rem;">Livraison confirmée</span>
                                        <?php if ($is_completed) : ?>
                                            <p class="text-dark mb-0" style="font-size: 0.85rem;">Le colis a bien été remis au destinataire.</p>
                                            <span class="text-success fw-bold" style="font-size: 0.75rem;"><i class="far fa-clock me-1"></i>le <?php echo esc_html($date_completed); ?></span>
                                        <?php else : ?>
                                            <p class="text-muted mb-0" style="font-size: 0.85rem; font-style: italic;">En attente de remise au destinataire.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex align-items-start position-relative" style="z-index: 1;">
                            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center border border-2 border-secondary shadow-sm" style="width: 24px; height: 24px; min-width: 24px;">
                                <i class="fas fa-map-pin text-secondary" style="font-size: 0.6rem;"></i>
                            </div>
                            <div class="ms-3">
                                <span class="d-block text-muted text-uppercase fw-bold lh-1 mb-1" style="font-size: 0.70rem;">Point de livraison (B)</span>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 1rem;"><?php echo esc_html($deliveryCity); ?></h6>
                                <p class="text-secondary mb-1" style="font-size: 0.85rem;">
                                    <?php echo esc_html($fullDeliveryAddress); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <?php if ($has_access_to_private_data && !$is_completed) : ?>
                        <hr class="my-3 opacity-25">
                        <div class="alert alert-info border-info border-2 bg-white rounded-3 shadow-sm p-3 mt-2 mb-0">
                            <h6 class="fw-bold text-dark mb-2" style="font-size: 0.9rem;"><i class="fas fa-user-shield text-info me-2"></i>Instructions confidentielles</h6>
                            <div class="row g-2">
                                <?php if ($is_my_mission || $is_admin) : ?>
                                    <div class="col-12 col-md-6">
                                        <div class="p-2 border border-success rounded-3 bg-light h-100">
                                            <span class="d-block text-muted text-uppercase fw-bold mb-1" style="font-size: 0.65rem;">Votre Code de Clôture</span>
                                            <span class="fs-5 fw-bold text-success font-monospace"><?php echo esc_html($oMission->getCodeCloture()); ?></span>
                                            <p class="text-muted mb-0 mt-1 lh-sm" style="font-size: 0.7rem;">À communiquer à l'émissaire lors de la remise.</p>
                                        </div>
                                    </div>
                                <?php elseif ($is_assigned_to_me) : ?>
                                    <div class="col-12 col-md-6">
                                        <div class="p-2 border border-warning rounded-3 bg-light h-100">
                                            <span class="d-block text-muted text-uppercase fw-bold mb-1" style="font-size: 0.65rem;">Validation de livraison</span>
                                            <span class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="fas fa-key text-warning me-2"></i>Code de clôture requis</span>
                                            <p class="text-muted mb-0 mt-1 lh-sm" style="font-size: 0.7rem;">Demandez-le au destinataire lors de la remise.</p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!$is_completed) : ?>
                <div class="col-lg-5 col-xl-4">
                    <div class="card p-2 rounded-4 border-0 shadow-sm mb-3">
                        <h6 class="fw-bold text-dark mb-2 px-2 pt-2" style="font-size: 0.9rem;">
                            <i class="fas <?php echo esc_attr($map_icon); ?> me-2"></i><?php echo esc_html($map_title); ?>
                        </h6>
                        <div class="bg-light rounded-3 overflow-hidden" style="height: 220px;">
                            <iframe width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="<?php echo esc_url($map_iframe_src); ?>" style="border:0;" loading="lazy"></iframe>
                        </div>
                    </div>

                    <div class="card p-3 rounded-4 border-0 shadow-sm bg-white text-center border-top border-4 <?php echo $is_assigned_to_me ? 'border-primary' : ($can_accept ? 'border-success' : 'border-warning'); ?>">
                        
                        <?php if ($can_accept) : ?>
                            <h6 class="fw-bold text-dark mb-1">Prise en charge</h6>
                            <p class="text-muted mb-3" style="font-size: 0.8rem;">En acceptant cette mission, vous vous engagez à respecter les délais.</p>
                            <form action="" method="POST" id="form-accept-mission">
                                <input type="hidden" name="action_accept_mission" value="1">
                                <input type="hidden" name="mission_id" value="<?php echo esc_attr($mission_id); ?>">
                                <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold py-2 shadow-sm text-uppercase transition-hover" style="font-size: 0.9rem;">
                                    <i class="fas fa-check-circle me-2"></i> Accepter la mission
                                </button>
                            </form>
                            
                        <?php elseif ($is_assigned_to_me) : ?>
                            <h6 class="fw-bold text-primary mb-1">Mission en cours</h6>
                            <div class="d-grid gap-2 mt-3">
                                <?php if (!$is_recovered) : ?>
                                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $oMission->getLatPickup(); ?>,<?php echo $oMission->getLngPickup(); ?>" target="_blank" class="btn btn-outline-primary rounded-pill fw-bold py-2 shadow-sm" style="font-size: 0.85rem;">
                                        <i class="fas fa-location-arrow me-2"></i> Naviguer vers le Retrait
                                    </a>
                                    <form action="" method="POST" id="form-recovery-parcel">
                                        <input type="hidden" name="action_recovery_parcel" value="1">
                                        <input type="hidden" name="mission_id" value="<?php echo esc_attr($mission_id); ?>">
                                        <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold py-2 shadow-sm text-uppercase transition-hover" style="font-size: 0.85rem;">
                                            <i class="fas fa-box-open me-2"></i> Colis récupéré
                                        </button>
                                    </form>
                                <?php else : ?>
                                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $oMission->getLatDelivery(); ?>,<?php echo $oMission->getLngDelivery(); ?>" target="_blank" class="btn btn-outline-info rounded-pill fw-bold py-2 shadow-sm" style="font-size: 0.85rem;">
                                        <i class="fas fa-location-arrow me-2"></i> Naviguer vers la Livraison
                                    </a>
                                    <form action="" method="POST" id="form-close-mission" class="mt-2 p-3 bg-light rounded-3 border border-warning">
                                        <h6 class="text-dark fw-bold mb-2" style="font-size: 0.85rem;"><i class="fas fa-key text-warning me-2"></i>Validation finale</h6>
                                        <p class="text-muted small mb-2" style="font-size: 0.75rem;">Saisissez le code fourni par le destinataire :</p>
                                        <div class="input-group mb-2">
                                            <input type="text" name="code_cloture" class="form-control font-monospace text-center fw-bold fs-5" placeholder="----" required maxlength="10">
                                        </div>
                                        <input type="hidden" name="action_close_mission" value="1">
                                        <input type="hidden" name="mission_id" value="<?php echo esc_attr($mission_id); ?>">
                                        <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold shadow-sm py-2 text-uppercase transition-hover" style="font-size: 0.85rem;">
                                            <i class="fas fa-flag-checkered me-2"></i> Confirmer
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                            
                        <?php elseif ($is_my_mission) : ?>
                            <h6 class="fw-bold text-dark mb-1">Votre demande</h6>
                            <p class="text-muted mb-0 mt-2" style="font-size: 0.8rem;">
                                <?php if ($emissaire_assigne_id > 0) : ?>
                                    <?php if ($is_recovered) : ?>
                                        <strong class="text-info">Votre colis est en route.</strong> Gardez votre code secret sous la main.
                                    <?php else : ?>
                                        En attente d'enlèvement par <?php echo esc_html($prenom_emissaire_assigne); ?>.
                                    <?php endif; ?>
                                <?php else : ?>
                                    En attente d'un émissaire.
                                <?php endif; ?>
                            </p>
                            
                        <?php elseif (!$is_admin && $blocking_reason !== '') : ?>
                            <h6 class="fw-bold text-danger mb-1"><i class="fas fa-lock me-2"></i>Action requise</h6>
                            <p class="text-muted mt-2 mb-3 lh-sm" style="font-size: 0.8rem;"><?php echo esc_html($blocking_reason); ?></p>
                            
                            <?php if ($oEmissaire->getEmissaireStatus() !== 'valide' || empty($stripe_connect_id)) : ?>
                                <a href="<?php echo site_url('/mon-profil/'); ?>" class="btn btn-outline-danger w-100 rounded-pill fw-bold py-2 shadow-sm text-uppercase transition-hover" style="font-size: 0.8rem;">
                                    <i class="fas fa-user-edit me-2"></i> Mettre à jour mon profil
                                </a>
                            <?php endif; ?>
                            
                        <?php endif; ?>
                    </div>

                    <?php formulaireMessagerieDansMission( $oMission->ID() ); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        .transition-hover { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .transition-hover:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(40,167,69,.25)!important; }
    </style>

    <?php
    return ob_get_clean();
}



