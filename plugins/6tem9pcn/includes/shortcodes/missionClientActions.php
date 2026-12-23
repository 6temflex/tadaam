<?php
// --------------------------------------------------------------------------------
//
//		actions possibles pour les MISSIONS
//		coté CLIENT (demandeur)
// --------------------------------------------------------------------------------
//
//
//
//
//
//
//
// --------------------------------------------------------------------------------



// --------------------------------------------------------------------------------
// ajout des shortcodes
// --------------------------------------------------------------------------------
// rendu du formulaire de création d'une mission
add_shortcode('market_form_mission', 'market_render_mission_form');
// Page paiement mission 
add_shortcode('market_paiement_mission', 'market_render_paiement_page');
// Listing des missions
add_shortcode('market_list_missions', 'market_render_mission_list');

// --------------------------------------------------------------------------------
// ajout des actions
// --------------------------------------------------------------------------------
// controle du formulaire
add_action('wp_ajax_market_create_mission', 'market_handle_mission_creation');




/**
 * Rendu du formulaire de création de mission via Shortcode [market_form_mission]
 */
function market_render_mission_form() 
{
    if (!is_user_logged_in()) {
        return '<div class="alert alert-warning text-center my-5 shadow-sm rounded-4">Veuillez vous connecter pour créer une mission de livraison.</div>';
    }

    $user_id = get_current_user_id();
    $oClient = new cClient(['wpUserID' => $user_id]);
    $addr = $oClient->getAddress(); // Retourne ['STREET' => ..., 'CP' => ..., 'CITY' => ...]


    $current_client = new cClient(['wpUserID' => get_current_user_id()]);
    $fav_address = $current_client->getAddress();

    $timezone = new DateTimeZone('Europe/Paris');
    
    $date_now = new DateTime('now', $timezone);
    $default_availability = $date_now->format('Y-m-d\TH:i');

    $date_delivery = new DateTime('now', $timezone);
    $date_delivery->modify('+3 hours');
    $default_delivery_wanted = $date_delivery->format('Y-m-d\TH:i');

    ob_start();
    ?>
    <style>
        :root {
            --jfa-bordeaux: #8A1538;
            --jfa-vert: #27AE60;
            --jfa-orange: #E67E22;
            --jfa-bg-light: #fdfbfb;
        }

        .jfa-mission-card { border-radius: 1rem; border: none; overflow: hidden; background-color: var(--jfa-bg-light); }
        .jfa-mission-header { background-color: var(--jfa-bordeaux); color: white; padding: 1.5rem; text-align: center; }
        .jfa-section-title { color: var(--jfa-bordeaux); font-weight: 700; font-size: 1.2rem; border-bottom: 2px solid rgba(138, 21, 56, 0.1); padding-bottom: 0.5rem; margin-bottom: 1.2rem; }
        .jfa-section-title i { color: var(--jfa-orange); }
        .jfa-form-group { position: relative; margin-bottom: 1rem; }
        .jfa-form-group label { display: block; font-weight: 600; font-size: 0.85rem; color: #4f4f4f; margin-bottom: 0.2rem; }
        .jfa-form-control { width: 100%; padding: 0.5rem 0.75rem; font-size: 0.95rem; color: #4f4f4f; background-color: #fff; border: 1px solid #ced4da; border-radius: 0.4rem; transition: all 0.2s ease-in-out; }
        .jfa-form-control:focus { border-color: var(--jfa-orange); outline: 0; box-shadow: 0 0 0 0.2rem rgba(230, 126, 34, 0.2); }
        .jfa-form-control.pre-filled { background-color: #f8f9fa; font-weight: 600; color: var(--jfa-bordeaux); }
        .jfa-price-box { background-color: var(--jfa-vert); color: white; border-radius: 0.8rem; padding: 1.2rem; box-shadow: 0 4px 10px rgba(39, 174, 96, 0.2); }
        .btn-jfa-submit { background-color: var(--jfa-orange); color: white; border: none; border-radius: 0.5rem; padding: 0.8rem 2rem; font-size: 1.1rem; transition: all 0.3s; width: 100%; }
        .btn-jfa-submit:hover { background-color: #d67118; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(230, 126, 34, 0.3); }
    </style>

    <div class="container my-4">
        <div class="card shadow-4 jfa-mission-card">
            
            <div class="jfa-mission-header">
                <h3 class="mb-1 fw-bold"><i class="fas fa-box-open me-2 text-warning"></i> Programmer un Enlèvement</h3>
                <p class="mb-0 small opacity-75">Dites-nous où récupérer votre colis, on s'occupe du reste !</p>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form id="form-create-mission" method="POST" enctype="multipart/form-data">
                    
                    
                    <div id="mission-feedback" class="alert alert-danger d-none mb-4"></div>

                    <div class="row g-4">
                        <div class="col-lg-6 pe-lg-4 border-end-lg">
                            <h5 class="jfa-section-title"><i class="fas fa-store me-2"></i> 1. Le Point de Retrait (Pickup)</h5>
                            

                            <div class="jfa-form-group">
                                <label for="mission_address">Rechercher l'adresse de retrait</label>
                                <input type="text" id="mission_address" class="jfa-form-control" placeholder="Commencez à taper l'adresse..." />
                            </div>
                            <div id="mission_address_feedback" class="small mt-05 text-success fw-bold" style="display:none;">
                                <i class="fas fa-check-circle me-1"></i> <span id="mission_address_text"></span>
                            </div>

                            
                            <div class="jfa-form-group">
                                <label for="namePickup">Nom du lieu (Boutique, Point Relais...)</label>
                                <input type="text" id="namePickup" name="namePickup" class="jfa-form-control" placeholder="ex: Carrefour Market" required />
                            </div>

                            <input type="hidden" id="pickup_street" name="adressPickup[STREET]" class="jfa-form-control" required />
                            <input type="hidden" id="pickup_cp" name="adressPickup[CP]" class="jfa-form-control" required />
                            <input type="hidden" id="pickup_city" name="adressPickup[CITY]" class="jfa-form-control" required /> <input type="hidden" id="pickup_lat" name="geolocationPickup[latitude]" value="">
                            <input type="hidden" id="pickup_lng" name="geolocationPickup[longitude]" value="">

                            <div class="row g-2 mt-2">
                                <div class="col-md-6">
                                    <div class="jfa-form-group">
                                        <label for="dateAvailability">Disponible à partir du :</label>
                                        <input type="datetime-local" id="dateAvailability" name="dateAvailability" value="<?php echo esc_attr($default_availability); ?>" class="jfa-form-control" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="jfa-form-group">
                                        <label for="dateDeliveryWanted">Livraison souhaitée avant le :</label>
                                        <input type="datetime-local" id="dateDeliveryWanted" name="dateDeliveryWanted" value="<?php echo esc_attr($default_delivery_wanted); ?>" class="jfa-form-control" required />
                                    </div>
                                </div>
                            </div>

                            <div class="jfa-form-group mt-2">
                                <label for="codePickup">Code de retrait secret <span class="text-muted fw-normal">(optionnel)</span></label>
                                <input type="text" id="codePickup" name="codePickup" class="jfa-form-control" placeholder="Si colis en locker ou consigne" />
                            </div>
                        </div>

                        <div class="col-lg-6 ps-lg-4">
                            <h5 class="jfa-section-title"><i class="fas fa-home me-2"></i> 2. Destination & Colis</h5>
                            
                            <div class="jfa-form-group">
                                <label for="delivery_search">Rechercher l'adresse de livraison</label>
                                <input type="text" id="delivery_search" class="jfa-form-control" placeholder="Commencez à taper l'adresse..." />
                                <div id="delivery_feedback" class="small mt-05 text-success fw-bold" style="display:none;">
                                    <i class="fas fa-check-circle me-1"></i> <span id="delivery_text"></span>
                                </div>
                            </div>

                                <input type="hidden" id="delivery_street" name="adressDelivery[STREET]" value="<?php echo esc_attr($addr['STREET']); ?>" />
                            <input type="hidden" id="delivery_cp" name="adressDelivery[CP]" value="<?php echo esc_attr($addr['CP']); ?>" />
                            <input type="hidden" id="delivery_city" name="adressDelivery[CITY]" value="<?php echo esc_attr($addr['CITY']); ?>" />

                            <input type="hidden" id="delivery_lat" name="geolocationDelivery[latitude]" value="">
                            <input type="hidden" id="delivery_lng" name="geolocationDelivery[longitude]" value="">





                            <hr class="text-muted my-3 opacity-25">

                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="jfa-form-group">
                                        <label for="weight_tranche">Poids estimé</label>
                                        <select name="weight_tranche" id="weight_tranche" class="jfa-form-control pricing-trigger" required>
                                            <option value="light">Léger (Moins de 1kg)</option>
                                            <option value="medium">Standard (1 à 5kg)</option>
                                            <option value="heavy">Lourd (5 à 10kg)</option>
                                            <option value="extra">Très lourd (Plus de 10kg)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="jfa-form-group">
                                        <label for="sizeParcel">Taille du colis</label>
                                        <select name="sizeParcel" id="sizeParcel" class="jfa-form-control pricing-trigger" required>
                                            <option value="S">Petit (S)</option>
                                            <option value="M">Moyen (M)</option>
                                            <option value="L">Grand (L)</option>
                                            <option value="XL">Volumineux (XL)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="jfa-form-group mt-2">
                                <label for="proof_file">Preuve de commande (Photo / Ticket)</label>
                                <input type="file" id="proof_file" name="proof_file" class="jfa-form-control" accept="image/*,application/pdf" />
                            </div>


                            <div id="distance_container" style="display:none; padding:10px; background:#f8f9fa; border-left:4px solid #007bff; margin-bottom:15px;">
                                <span id="distance_display" style="font-weight:bold; color:#333;"></span>
                            </div>

                            <input type="hidden" id="distance_val" name="distance_km" value="0">

                            <div class="jfa-price-box mt-4">
                                <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom border-white border-opacity-25">
                                    <span class="small opacity-75"><i class="fas fa-route me-1"></i> Distance estimée</span>
                                    <span id="summary-distance" class="fw-bold">-- km</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-1 mt-2">
                                    <span class="small opacity-75">Frais de service & Transport (HT)</span>
                                    <span id="price-ht" class="fw-bold">5.00 €</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-white border-opacity-25">
                                    <span class="small opacity-75">TVA (20%)</span>
                                    <span id="price-tva" class="fw-bold">1.00 €</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="fs-5 fw-bold">TOTAL TTC</span>
                                    <span class="fs-3 fw-bold" id="price-ttc">6.00 €</span>
                                </div>
                            </div>
                            <input type="hidden" id="final_price_ht" name="final_price_ht" value="0.00">
                            <input type="hidden" id="final_price_ttc" name="final_price_ttc" value="0.00">

                            

                        </div>
                    </div>

                    <?php wp_nonce_field('market_create_mission_action', 'security'); ?>
                    <input type="hidden" name="action" value="market_create_mission">
                    
                    <div style="display:none;">
                        <label for="market_honey_field">Ne pas remplir</label>
                        <input type="text" name="market_honey_field" id="market_honey_field" value="" autocomplete="off" />
                    </div>
                    

                    <div id="form-warning" class="alert alert-warning d-none mb-3 text-center fw-bold"></div>

                    <div class="row mt-2">
                        <div class="col-12 text-center">
                            <button type="submit" id="btn-submit-mission" class="btn-jfa-submit shadow-sm fw-bold" disabled>
                                Valider & Payer ma Livraison <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                </form> 
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- PARAMÈTRES MÉTIERS ---
            const MAX_DISTANCE_KM = 50; // Limite de livraison fixée à 50 km
            const pricePerKm = 1.20; 
            const weightPrices = { light: 0, medium: 5, heavy: 10, extra: 20 };
            const sizePrices = { S: 0, M: 5, L: 10, XL: 15 };

            // --- GESTION DU PRIX ---
            window.updatePrice = function() {
                const w_val = document.getElementById('weight_tranche').value;
                const s_val = document.getElementById('sizeParcel').value;
                const dist_val = parseFloat(document.getElementById('distance_val').value) || 0;
                
                const w_price = weightPrices[w_val] || 0;
                const s_price = sizePrices[s_val] || 0;
                const distance_price = dist_val * pricePerKm;
                
                const base_ht = 5.00;
                const total_ht = base_ht + w_price + s_price + distance_price;
                const total_tva = total_ht * 0.20;
                const total_ttc = total_ht + total_tva;

                // Mise à jour de l'affichage
                document.getElementById('price-ht').innerText = total_ht.toFixed(2) + ' €';
                document.getElementById('price-tva').innerText = total_tva.toFixed(2) + ' €';
                document.getElementById('price-ttc').innerText = total_ttc.toFixed(2) + ' €';

                // Mise à jour des champs cachés pour le PHP
                document.getElementById('final_price_ht').value = total_ht.toFixed(2);
                document.getElementById('final_price_ttc').value = total_ttc.toFixed(2);
            };

            // --- VALIDATION GLOBALE DU FORMULAIRE ---
            // --- VALIDATION GLOBALE DU FORMULAIRE ---
            window.checkFormValidity = function() {
                const btnSubmit = document.getElementById('btn-submit-mission');
                const warningBox = document.getElementById('form-warning');
                
                const pLat = document.getElementById('pickup_lat').value;
                const dLat = document.getElementById('delivery_lat').value;
                const dateDispo = document.getElementById('dateAvailability').value;
                const dateLiv = document.getElementById('dateDeliveryWanted').value;
                const distVal = parseFloat(document.getElementById('distance_val').value) || 0;

                let hasError = false;
                let errorMessage = '';

                // 1. Vérification des adresses géocodées
                if (!pLat || !dLat) {
                    hasError = true;
                }

                // 2. Vérification de la distance max
                if (pLat && dLat && distVal > MAX_DISTANCE_KM) {
                    hasError = true;
                    errorMessage = `La distance (${distVal.toFixed(1)} km) dépasse notre zone de couverture maximale de ${MAX_DISTANCE_KM} km.`;
                }

                // 3. Vérification de la présence et cohérence des dates
                if (!dateDispo || !dateLiv) {
                    hasError = true; // S'il manque une date, on bloque silencieusement
                } else {
                    const d1 = new Date(dateDispo);
                    const d2 = new Date(dateLiv);
                    if (d2 <= d1) {
                        hasError = true;
                        if (!errorMessage) { // Ne pas écraser l'erreur de distance si elle existe déjà
                            errorMessage = 'La date de livraison souhaitée doit être ultérieure à la date de disponibilité.';
                        }
                    }
                }

                // 4. Affichage ou masquage de la BOÎTE DE MESSAGE (Uniquement s'il y a un texte)
                if (errorMessage !== '') {
                    warningBox.innerHTML = `<i class="fas fa-exclamation-circle me-2"></i> ${errorMessage}`;
                    warningBox.classList.remove('d-none');
                } else {
                    warningBox.classList.add('d-none');
                }

                // 5. État VISUEL ET FONCTIONNEL DU BOUTON (Basé uniquement sur hasError)
                if (hasError) {
                    btnSubmit.disabled = true;
                    btnSubmit.style.opacity = '0.5';
                    btnSubmit.style.cursor = 'not-allowed';
                } else {
                    btnSubmit.disabled = false;
                    btnSubmit.style.opacity = '1';
                    btnSubmit.style.cursor = 'pointer';
                }
            };
            // --- ÉCOUTEURS D'ÉVÉNEMENTS ---
            // Sur les changements de tarifs
            document.querySelectorAll('.pricing-trigger').forEach(t => t.addEventListener('change', window.updatePrice));
            
            // Sur les changements de dates
            document.getElementById('dateAvailability').addEventListener('change', window.checkFormValidity);
            document.getElementById('dateDeliveryWanted').addEventListener('change', window.checkFormValidity);

            // --- ENVOI AJAX ---
            document.getElementById('form-create-mission').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Ultime vérification avant soumission (au cas où l'attribut disabled a été contourné)
                const distVal = parseFloat(document.getElementById('distance_val').value) || 0;
                if (distVal > MAX_DISTANCE_KM) {
                     alert('La distance dépasse la limite autorisée.');
                     return;
                }

                const btnSubmit = document.getElementById('btn-submit-mission');
                const feedbackBox = document.getElementById('mission-feedback');
                
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Création en cours...';
                feedbackBox.classList.add('d-none');
                
                fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                    method: 'POST',
                    body: new FormData(this)
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        window.location.href = data.data.redirect + '?mission_id=' + data.data.mission_id;
                    } else {
                        feedbackBox.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>' + data.data.message;
                        feedbackBox.classList.remove('d-none');
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = 'Valider & Payer ma Livraison <i class="fas fa-arrow-right ms-2"></i>';
                    }
                })
                .catch(error => {
                    console.error('Erreur Fetch:', error);
                    feedbackBox.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Une erreur technique est survenue.';
                    feedbackBox.classList.remove('d-none');
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = 'Valider & Payer ma Livraison <i class="fas fa-arrow-right ms-2"></i>';
                });
            });

            // Appel initial
            window.checkFormValidity();
        });
    </script>

    <?php
    return ob_get_clean();
}


/**
 * TRAITEMENT DU FORMULAIRE DE CRÉATION DE MISSION (admin-post.php)
 */
// Hook pour utilisateurs connectés (le 'wp_ajax_' est le bon hook pour le front-end)
function market_handle_mission_creation() 
{
    // Sécurité Nonce
    if (!check_ajax_referer('market_create_mission_action', 'security', false)) {
        wp_send_json_error(['message' => 'Action non autorisée ou session expirée.']);
    }

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Vous devez être connecté pour publier une mission.']);
    }

    $current_user_id = get_current_user_id();

    // Honeypot
    if (!empty($_POST['market_honey_field'])) {
        wp_send_json_error(['message' => 'Activité suspecte détectée.']);
    }

    // On cherche le client qui a ce wpUserID
    $client = new cClient(['wpUserID' => $current_user_id]);
    
    // Récupération de l'ID du CPT Client (et pas le WP User ID)
    $my_client_id = $client->ID();

    // Récupération des données de base
    $namePickup          = sanitize_text_field($_POST['namePickup']);
    $codePickup          = sanitize_text_field($_POST['codePickup']);
    $weight_tranche      = sanitize_text_field($_POST['weight_tranche']);
    $sizeParcel          = sanitize_text_field($_POST['sizeParcel']);
    $distance_km         = isset($_POST['distance_km']) ? (float)$_POST['distance_km'] : 0.0;
    
    // Prix envoyés par le front-end pour vérification
    $client_ht           = isset($_POST['final_price_ht']) ? (float)$_POST['final_price_ht'] : 0.0;
    $client_ttc          = isset($_POST['final_price_ttc']) ? (float)$_POST['final_price_ttc'] : 0.0;
    
    $dateAvailability    = isset($_POST['dateAvailability']) ? strtotime($_POST['dateAvailability']) : 0;
    $dateDeliveryWanted  = isset($_POST['dateDeliveryWanted']) ? strtotime($_POST['dateDeliveryWanted']) : 0;

    $posted_pickup = isset($_POST['adressPickup']) ? $_POST['adressPickup'] : [];
    $address_pickup = [
        'STREET'  => isset($posted_pickup['STREET']) ? sanitize_text_field($posted_pickup['STREET']) : '',
        'CP'      => isset($posted_pickup['CP']) ? sanitize_text_field($posted_pickup['CP']) : '',
        'CITY'    => isset($posted_pickup['CITY']) ? sanitize_text_field($posted_pickup['CITY']) : '',
        'COUNTRY' => 'France'
    ];

    $posted_delivery = isset($_POST['adressDelivery']) ? $_POST['adressDelivery'] : [];
    $address_delivery = [
        'STREET'  => isset($posted_delivery['STREET']) ? sanitize_text_field($posted_delivery['STREET']) : '',
        'CP'      => isset($posted_delivery['CP']) ? sanitize_text_field($posted_delivery['CP']) : '',
        'CITY'    => isset($posted_delivery['CITY']) ? sanitize_text_field($posted_delivery['CITY']) : '',
        'COUNTRY' => 'France'
    ];

    // Vérification champs obligatoires
    if (empty($namePickup) || empty($address_pickup['STREET']) || empty($address_pickup['CITY']) || empty($address_delivery['STREET']) || empty($dateAvailability)) {
        wp_send_json_error(['message' => 'Veuillez remplir tous les champs obligatoires.']);
    }

    // ===========================================================================================
    // VÉRIFICATIONS MÉTIERS (Sécurité)
    // ===========================================================================================
    
    // 1. Calcul du prix théorique côté serveur pour comparaison
    $server_pricing = cMission::calculatePrice($weight_tranche, $sizeParcel, $distance_km);

    // 2. Intégrité des prix (Tolérance 0.02€ pour les arrondis)
    // if (abs($client_ht - (float)$server_pricing['ht']) > 0.02 || abs($client_ttc - (float)$server_pricing['ttc']) > 0.02) {
    //     wp_send_json_error(['message' => 'Une incohérence tarifaire a été détectée. Veuillez rafraîchir la page.']);
    // }

    // 3. Contrôle distance maximale
    if ($distance_km > 50.0) {
        wp_send_json_error(['message' => 'La distance dépasse notre zone de couverture maximale.']);
    }

    // 4. Contrôle cohérence dates
    if ($dateDeliveryWanted <= $dateAvailability) {
        wp_send_json_error(['message' => 'La date de livraison doit être postérieure à la date de disponibilité.']);
    }

    // Récupération des coordonnées (Geo)
    $posted_geo_pickup = isset($_POST['geolocationPickup']) ? $_POST['geolocationPickup'] : [];
    $geolocation_pickup = ['latitude' => (float)($posted_geo_pickup['latitude'] ?? 0), 'longitude' => (float)($posted_geo_pickup['longitude'] ?? 0)];

    $posted_geo_delivery = isset($_POST['geolocationDelivery']) ? $_POST['geolocationDelivery'] : [];
    $geolocation_delivery = ['latitude' => (float)($posted_geo_delivery['latitude'] ?? 0), 'longitude' => (float)($posted_geo_delivery['longitude'] ?? 0)];

    // Upload fichier
    $proof_attachment_id = 0;
    if (!empty($_FILES['proof_file']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');

        if (!in_array($_FILES['proof_file']['type'], ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'])) {
            wp_send_json_error(['message' => 'Format de fichier non autorisé.']);
        }

        $proof_attachment_id = media_handle_upload('proof_file', 0);
        if (is_wp_error($proof_attachment_id)) {
            wp_send_json_error(['message' => 'Erreur lors du traitement du fichier de preuve.']);
        }
    }

    $weight_map = ['light' => 1.0, 'medium' => 5.0, 'heavy' => 10.0, 'extra' => 20.0];
    $weightParcelFloat = isset($weight_map[$weight_tranche]) ? $weight_map[$weight_tranche] : 0.0;

    $mission_args = [
        'clientID'            => $my_client_id,
        'dateAvailability'    => $dateAvailability,
        'dateDeliveryWanted'  => $dateDeliveryWanted,
        'namePickup'          => $namePickup,
        'adressPickup'        => $address_pickup,
        'geolocationPickup'   => $geolocation_pickup, 
        'adressDelivery'      => $address_delivery,
        'geolocationDelivery' => $geolocation_delivery, 
        'codePickup'          => $codePickup,
        'isCodePickup'        => !empty($codePickup),
        'proofOfCommand'      => (string)$proof_attachment_id,
        'priceCalculated'     => [
            'HT'   => $client_ht,
            'TVA%' => 20.0,
            'TTC'  => $client_ttc
        ],
        'sizeParcel'          => $sizeParcel,
        'weightParcel'        => $weightParcelFloat,
        'status_slug'         => 'en-attente'
    ];

    $mission_id = cMission::create($mission_args, $current_user_id);

    if (is_wp_error($mission_id) || $mission_id <= 0) {
        if ($proof_attachment_id > 0) wp_delete_attachment($proof_attachment_id, true);
        wp_send_json_error(['message' => 'Une erreur est survenue lors de l’enregistrement de votre mission.']);
    }

    if ($proof_attachment_id > 0) {
        wp_update_post(['ID' => $proof_attachment_id, 'post_parent' => $mission_id]);
    }

    wp_send_json_success([
        'message'    => 'Mission créée avec succès !',
        'mission_id' => $mission_id,
        'redirect'   => home_url('/paiement-mission/')
    ]);
}






/**
 * Rendu de la page de récapitulatif et de paiement via Shortcode [market_paiement_mission]
 */
function market_render_paiement_page() 
{
    // 1. Récupération et sécurisation de l'ID depuis l'URL
    $mission_id = isset($_GET['mission_id']) ? (int)$_GET['mission_id'] : 0;

    if ($mission_id <= 0) {
        return '<div class="alert alert-danger text-center my-5 shadow-sm rounded-4">
                    <i class="fas fa-exclamation-circle me-2"></i>Aucune mission sélectionnée pour le paiement.
                </div>';
    }

    // 2. Instanciation de la mission pour récupérer ses données
    $oMission = new cMission(['ID' => $mission_id]);

    // 3. Sécurité : Vérifier que l'utilisateur connecté est bien le propriétaire de la mission
    // On récupère le client associé à l'utilisateur connecté
    $clientConnecte = new cClient(['wpUserID' => get_current_user_id()]);
    if ($oMission->getClientID() !== $clientConnecte->ID()) {
        return '<div class="alert alert-danger text-center my-5 shadow-sm rounded-4">
                    <i class="fas fa-ban me-2"></i>Accès interdit. Vous n\'êtes pas le propriétaire de cette commande.
                </div>';
    }

    // Récupération des sous-tableaux financiers et géographiques de la mission
    $priceCalculated = $oMission->getPriceCalculated(); // [HT, 'TVA%', TTC]
    $address_pickup  = $oMission->getAdressPickup();   // [STREET, CP, CITY, COUNTRY]
    $address_delivery = $oMission->getAdressDelivery(); // [STREET, CP, CITY, COUNTRY]

    // ---------------------------------------------------------
    // 4. INITIALISATION STRIPE ET CRÉATION DU PAYMENT INTENT
    // ---------------------------------------------------------
    $stripe_gateway = new cStripeGateway();
    $id_stripe_connect_emissaire = get_user_meta($oMission->getEmmissaireID(), '_stripe_connect_id', true);
    
    $client_secret = '';
    $stripe_pub_key = $stripe_gateway->getPublishableKey();

    // On génère l'intention de paiement
    $payment_intent = $stripe_gateway->createPaymentIntentForMission($oMission);

    
    if ($payment_intent) {
        $client_secret = $payment_intent->client_secret;
        
        // Mise à jour propre via la classe
        $oMission->update(['stripe_payment_intent_id' => $payment_intent->id]);
    }

    ob_start();
    ?>
    <style>
        /* --- PALETTE DE COULEURS JFA --- */
        :root {
            --jfa-bordeaux: #8A1538;
            --jfa-vert: #27AE60;
            --jfa-orange: #E67E22;
            --jfa-bg-light: #fdfbfb;
        }

        .jfa-pay-card {
            border-radius: 1rem;
            border: none;
            background-color: #fff;
        }

        .jfa-recap-sidebar {
            background-color: #f8f9fa;
            border-left: 4px solid var(--jfa-bordeaux);
            border-radius: 0.5rem;
        }

        .jfa-step-badge {
            background-color: rgba(138, 21, 56, 0.1);
            color: var(--jfa-bordeaux);
            font-weight: 700;
            padding: 0.3rem 0.6rem;
            border-radius: 0.25rem;
            font-size: 0.8rem;
        }

        /* Style ticket de caisse pour le récap financier */
        .jfa-ticket-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .btn-jfa-disabled {
            background-color: #ced4da;
            color: #6c757d;
            border: none;
            cursor: not-allowed;
        }
    </style>

    <div class="container my-5">
        
        <div class="mb-4 d-flex align-items-center opacity-75">
            <span class="text-muted">1. Commande</span>
            <i class="fas fa-chevron-right mx-3 text-muted small"></i>
            <span class="fw-bold" style="color: var(--jfa-bordeaux);">2. Règlement de la course</span>
            <i class="fas fa-chevron-right mx-3 text-muted small"></i>
            <span class="text-muted">3. Confirmation</span>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-7">
                <div class="card shadow-4 jfa-pay-card h-100">
                    <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="fw-bold mb-4" style="color: var(--jfa-bordeaux);">
                                <i class="fas fa-credit-card me-2 text-warning"></i>Finaliser votre paiement
                            </h4>
                            <form id="payment-form">
                                <div id="jfa-stripe-container" 
                                     data-secret="<?php echo esc_attr($client_secret); ?>" 
                                     data-pubkey="<?php echo esc_attr($stripe_pub_key); ?>">
                                     
                                     <div id="payment-element"></div>
                                </div>
                                
                                <div id="payment-message" class="alert alert-danger mt-3 d-none"></div>

                                <button id="submit" class="btn btn-lg btn-success w-100 mt-4 fw-bold shadow-sm">
                                    <span id="button-text">Confirmer l'empreinte bancaire</span>
                                    <div class="spinner-border spinner-border-sm text-light d-none" id="spinner" role="status"></div>
                                </button>
                            </form>

                            <div class="alert alert-info small border-0 shadow-0 rounded-3 mb-0">
                                <i class="fas fa-shield-alt me-2 text-info"></i>
                                <strong>Garantie JFA :</strong> Le montant ne sera définitivement prélevé que lorsque l'émissaire aura validé la bonne livraison de votre colis à votre domicile.
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card shadow-4 jfa-pay-card jfa-recap-sidebar h-100">
                    <div class="card-body p-4">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0" style="color: var(--jfa-bordeaux);">Résumé de la course</h5>
                            <span class="jfa-step-badge">Réf: <?php echo esc_html($oMission->getMissionRef()); ?></span>
                        </div>

                        <div class="mb-2 position-relative p-1 bg-white rounded-3 border mb-2 shadow-0">
                            <div class="fw-bold text-dark small mb-1">
                                <i class="fas fa-store me-2" style="color: var(--jfa-orange);"></i> POINT D'ENLÈVEMENT
                            </div>
                            <div class="ps-4">
                                <span class="fw-bold text-primary d-block"><?php echo esc_html($oMission->getNamePickup()); ?></span>
                                <span class="text-muted small d-block">
                                    <?php echo esc_html($address_pickup['STREET'] ?? ''); ?><br>
                                    <?php echo esc_html($address_pickup['CP'] ?? '') . ' ' . esc_html($address_pickup['CITY'] ?? ''); ?>
                                </span>
                                <span class="badge bg-light text-dark border mt-1 small">
                                    <i class="far fa-clock me-1 text-warning"></i> Dès le : <?php echo esc_html($oMission->getDateAvailabilityFormatted());; ?>
                                </span>
                            </div>
                        </div>

                        <div class="mb-2 p-1 bg-white rounded-3 border mb-2 shadow-0">
                            <div class="fw-bold text-dark small mb-1">
                                <i class="fas fa-home me-2" style="color: var(--jfa-vert);"></i> DESTINATION DE LIVRAISON
                            </div>
                            <div class="ps-4">
                                <span class="text-muted small d-block">
                                    <?php echo esc_html($address_delivery['STREET'] ?? ''); ?><br>
                                    <?php echo esc_html($address_delivery['CP'] ?? '') . ' ' . esc_html($address_delivery['CITY'] ?? ''); ?>
                                </span>
                                <span class="badge bg-light text-dark border mt-1 small">
                                    <i class="far fa-calendar-alt me-1 text-danger"></i> Avant le : <?php echo $oMission->getDateDeliveryWantedFormatted(); ?>
                                </span>
                            </div>
                        </div>

                        <div class="p-3 bg-white rounded-3 border mb-2 shadow-0">
                            <div class="row text-center g-0">
                                <div class="col-6 border-end">
                                    <span class="text-muted d-block small uppercase" style="font-size: 0.75rem; font-weight: 700;">FORMAT</span>
                                    <span class="fw-bold text-dark"><i class="fas fa-cubes me-1 text-muted"></i> Taille <?php echo esc_html($oMission->getSizeParcel()); ?></span>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted d-block small uppercase" style="font-size: 0.75rem; font-weight: 700;">POIDS MAX</span>
                                    <span class="fw-bold text-dark"><i class="fas fa-weight-hanging me-1 text-muted"></i> <?php echo number_format($oMission->getWeightParcel(), 1, ',', ' '); ?> kg</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-3">
                            <div class="jfa-ticket-line text-muted">
                                <span>Frais de livraison (HT)</span>
                                <span><?php echo number_format($priceCalculated['HT'], 2, ',', ' '); ?> €</span>
                            </div>
                            <div class="jfa-ticket-line text-muted">
                                <span>TVA (<?php echo number_format($priceCalculated['TVA%'], 0); ?>%)</span>
                                <span><?php echo number_format(($priceCalculated['TTC'] - $priceCalculated['HT']), 2, ',', ' '); ?> €</span>
                            </div>
                            
                            <hr class="my-2">
                            
                            <div class="jfa-ticket-line fw-bold fs-5" style="color: var(--jfa-vert);">
                                <span>Total à régler</span>
                                <span><?php echo number_format($priceCalculated['TTC'], 2, ',', ' '); ?> €</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>


    <script src="https://js.stripe.com/v3/"></script>


    <script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // Récupération des clés passées via les attributs data HTML
        const container = document.getElementById('jfa-stripe-container'); // Assure-toi que cet ID existe sur ta div conteneur
        if(!container) return;

        const stripePubKey = container.getAttribute('data-pubkey');
        const clientSecret = container.getAttribute('data-secret');

        // Initialisation de Stripe
        const stripe = Stripe(stripePubKey);

        // Initialisation des Elements avec le jeton secret de la mission
        const elements = stripe.elements({ 
            clientSecret: clientSecret,
            appearance: { theme: 'stripe' } // Tu peux customiser le design ici
        });

        // Création et montage du composant de paiement
        const paymentElement = elements.create("payment");
        paymentElement.mount("#payment-element");

        // Gestion de la soumission du formulaire
        const form = document.getElementById('payment-form');
        
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            setLoading(true);

            // Confirmation du paiement auprès de Stripe
            const { error } = await stripe.confirmPayment({
                elements,
                confirmParams: {
                    // L'URL vers laquelle le client sera redirigé après le paiement
                    // À adapter selon ton architecture (ex: page de confirmation)
                    return_url: window.location.origin + "/confirmation-paiement-mission/?mission_id=<?php echo $oMission->getID(); ?>",
                },
            });

            // Si on arrive ici, c'est qu'il y a une erreur immédiate (ex: carte refusée)
            if (error.type === "card_error" || error.type === "validation_error") {
                showMessage(error.message);
            } else {
                showMessage("Une erreur inattendue s'est produite.");
            }

            setLoading(false);
        });

        // --- Fonctions utilitaires ---
        function showMessage(messageText) {
            const messageContainer = document.querySelector("#payment-message");
            messageContainer.classList.remove("d-none");
            messageContainer.textContent = messageText;
        }

        function setLoading(isLoading) {
            const submitBtn = document.querySelector("#submit");
            const spinner = document.querySelector("#spinner");
            const buttonText = document.querySelector("#button-text");
            
            if (isLoading) {
                submitBtn.disabled = true;
                spinner.classList.remove("d-none");
                buttonText.classList.add("d-none");
            } else {
                submitBtn.disabled = false;
                spinner.classList.add("d-none");
                buttonText.classList.remove("d-none");
            }
        }
    });
    </script>


    <?php

   // echo '<pre class="bg-dark text-white p-3">'; print_r($oMission); echo '</pre>';

    return ob_get_clean();
}






function market_render_mission_list($atts) 
{
    // 1. Paramètres par défaut
    $a = shortcode_atts([     
        'limit' => -1,
        'view' => 'full',
        'title' => '', 
        'subtitle' => '', // Ajouté pour éviter un warning PHP
        'icon'  => 'fa-clipboard-list',
    ], $atts);
    
    $user_id = get_current_user_id();

    if (!$user_id) return '<p>Veuillez vous connecter.</p>';
    
    // --- CORRECTION : Récupérer le CPT Client via l'utilisateur ---
    $client = new cClient(['wpUserID' => $user_id]);
    $client_id = $client->ID(); // C'est cet ID qui doit servir pour filtrer les missions

    // 2. Récupération des missions via la méthode statique que nous avons définie
    $aMissions = cMission::getMissionsByClient($client_id, (int)$a['limit']);

    if (empty($aMissions)) return '<p class="text-muted text-center py-4">Aucune mission en cours.</p>';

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

        /* La petite barre d'accent Bordeaux JFA */
        .jfa-dashboard-header::after {
            content: "";
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--jfa-bordeaux);
            border-radius: 3px;
        }

        .jfa-icon-container {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--jfa-bordeaux) 0%, #a31d45 100%);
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

        /* Optimisation de la table pour le mode compact */
        .jfa-table-compact {
            font-size: 0.9rem;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>

    <div class="jfa-mission-wrapper card bg-white mb-1 p-1">
        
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
            <div class="text-center p-5 bg-light rounded-4">
                <i class="fas fa-box-open fa-3x text-muted mb-3 opacity-25"></i>
                <p class="text-muted mb-0">Vous n'avez pas encore créé de mission.</p>
            </div>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0 bg-white jfa-table-compact shadow-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="border-0">Mission</th>
                            <th class="border-0">Retrait</th>
                            <th class="border-0">Réception</th>
                            
                            <?php if ($a['view'] === 'full') : ?>
                                <th class="border-0 text-center">Prix</th>
                                <th class="border-0">Émissaire</th>
                            <?php endif; ?>
                            
                            <th class="border-0 text-center">Statut</th>
                            <th class="border-0 text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aMissions as $oMission) : 
                            $statut_actuel = $oMission->getStatusSlug();
                            $est_annulable = in_array($statut_actuel, ['empreinte-acceptee', 'en-attente', 'mission-en-attente-emissaire']);
                            $est_visualisable = in_array($statut_actuel, ['empreinte-acceptee', 'en-attente', 'mission-en-attente-emissaire','livraison-en-cours','mission-acceptee-par-emissaire','mission-cloturee','mission-terminee','recuperation-en-cours']);
                        ?>
                        <tr class="border-bottom">
                            <td class="border-0">
                                <div class="fw-bold text-dark">#<?php echo esc_html($oMission->getID()); ?></div>
                                <div class="text-muted small" style="font-size: 0.7rem;">Ref: <?php echo esc_html($oMission->getMissionRef()); ?></div>
                            </td>
                            <td class="border-0">
                                <div class="text-dark small fw-bold"><?php echo esc_html($oMission->getAdressPickup()['CITY'] ?? ''); ?></div>
                                <div class="text-muted small"><?php echo esc_html($oMission->getDateAvailabilityFormatted('d/m')); ?></div>
                            </td>
                            <td class="border-0">
                                <div class="text-dark small fw-bold"><?php echo esc_html($oMission->getAdressDelivery()['CITY'] ?? ''); ?></div>
                                <div class="text-muted small"><?php echo esc_html($oMission->getDateDeliveryWantedFormatted('d/m')); ?></div>
                            </td>
                            
                            <?php if ($a['view'] === 'full') : ?>
                                <td class="border-0 small text-center fw-bold">
                                    <?php echo number_format($oMission->getPriceCalculated()['TTC'], 2, ',', ' '); ?> €
                                </td>
                                <td class="border-0 small">
                                    <?php echo esc_html($oMission->getEmissaireName() ?: '-'); ?>
                                </td>
                            <?php endif; ?>

                            <td class="border-0 text-center">
                                <?php echo $oMission->getStatusBadge(); ?>
                                
                                <?php if ($oMission->isInTransport()) : ?>
                                    <div class="mt-1 fw-bold text-danger" style="font-size: 0.75rem;">
                                        <i class="fas fa-key me-1"></i><?php echo $oMission->getCodeCloture(); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            
                            <td class="border-0 text-start pe-3">
                                <?php if ($est_visualisable) : ?>
                                    <a href="<?php echo $oMission->getPermalink(); ?>" 
                                       class="btn btn-outline-success btn-sm fw-bold p-1 shadow-0 ">
                                       Détails <i class="fas fa-chevron-right ms-1" style="font-size: 0.7rem;"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ($est_annulable) : ?>
                                    <button class="btn btn-sm btn-outline-danger btn-cancel-mission p-1 ml-1 " 
                                            data-mission-id="<?php echo esc_attr($oMission->getID()); ?>" 
                                            data-nonce="<?php echo wp_create_nonce('jfa_cancel_nonce'); ?>"
                                            style="font-size: 0.7rem;" 
                                            title="Annuler cette mission et libérer l'empreinte">
                                        <i class="fas fa-times me-1"></i> Annuler
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($a['view'] === 'compact') : ?>
                <div class="text-center mt-3 pt-2 border-top">
                    <a href="<?php echo home_url('/mes-missions/'); ?>" class="text-muted small fw-bold text-decoration-none">
                        Voir toutes mes missions <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            <?php endif; ?>
            
        <?php endif; ?>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const cancelButtons = document.querySelectorAll('.btn-cancel-mission');
        
        cancelButtons.forEach(button => {
            button.addEventListener('click', function() {
                if (!confirm("Êtes-vous sûr de vouloir annuler cette course ? Votre empreinte bancaire sera immédiatement libérée.")) {
                    return;
                }
                
                const missionId = this.getAttribute('data-mission-id');
                const nonce = this.getAttribute('data-nonce');
                const originalText = this.innerHTML;
                
                // Mode chargement visuel
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>...';
                this.disabled = true;

                // Appel AJAX
                const jfa_ajax_url = "<?php echo admin_url('admin-ajax.php'); ?>";
                fetch(jfa_ajax_url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'jfa_cancel_client_mission',
                        mission_id: missionId,
                        security: nonce
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.data); // Affiche le message de succès
                        location.reload(); // Rafraîchit la page pour actualiser le tableau
                    } else {
                        alert("Erreur : " + data.data);
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }
                })
                .catch(error => {
                    console.error("Erreur AJAX:", error);
                    alert("Une erreur de communication est survenue.");
                    this.innerHTML = originalText;
                    this.disabled = false;
                });
            });
        });
    });
    </script>
    <?php

    return ob_get_clean();
}




// -----------------------------------------------------
// CONFIRMATION DU PAIEMENT REUSSI ?
// À ajouter dans ton fichier de fonctions ou plugin
// -----------------------------------------------------
add_shortcode('jfa_confirmation_paiement', 'market_render_confirmation_page');

function market_render_confirmation_page() {
    $mission_id = isset($_GET['mission_id']) ? (int)$_GET['mission_id'] : 0;
    
    if ($mission_id <= 0) {
        return '<p>Erreur : aucune mission trouvée.</p>';
    }

    $oMission = new cMission(['ID' => $mission_id]);
    
    ob_start();
    ?>
    <div class="container my-5 text-center">
        <div class="card p-5 shadow-sm border-0 rounded-4">
            <i class="fas fa-check-circle fa-4x text-success mb-4"></i>
            <h2 class="fw-bold">Merci ! Votre demande est enregistrée. Le paiement en cours de validation...</h2>
            <p class="text-muted">Votre mission <strong><?php echo esc_html($oMission->getMissionRef()); ?></strong> est bien prise en compte.</p>
            <p class="text-muted" id="status-text">Nous traitons votre demande, celle ci sera validée très rapiement, et vous trouverez toutes les informations dans votre espace personnel.</p>
            
        </div>
    </div>
    <?php
    return ob_get_clean();
}






// -----------------------------------------------------
// CLEINT OU EMISSAIRE
// Liste de ses factures
// -----------------------------------------------------
function market_render_user_factures_dashboard($atts) 
{
    // 1. On récupère l'ID de l'utilisateur WordPress connecté
    $current_user_id = get_current_user_id();
    if ($current_user_id === 0) {
        return '<div class="alert alert-warning rounded-4 p-3"><i class="fas fa-lock me-2"></i>Vous devez être connecté pour accéder à vos factures.</div>';
    }

    // 2. On récupère sa fiche CPT correspondante pour le côté Client
    $oCurrentAccount = new cClient(['wpUserID' => $current_user_id]);
    $current_cpt_id  = $oCurrentAccount->ID(); 

    if (!$current_cpt_id || $current_cpt_id <= 0) {
        return '<div class="text-center p-5 bg-light rounded-4 text-muted border border-dashed">
                    <i class="fas fa-user-slash fs-2 mb-3 opacity-50"></i><br>
                    Aucun profil associé à votre compte utilisateur.
                </div>';
    }

    // 3. LA CORRECTION DE LA REQUÊTE : On utilise le CPT ID pour le client, et l'User ID pour l'émissaire
    $args = [
        'post_type'      => CPT_Facture::fGetSlug(),
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => [
            'relation' => 'OR',
            [
                'key'     => '_client_id',
                'value'   => $current_cpt_id,    // ID du Post CPT (ex: 152)
                'compare' => '='
            ],
            [
                'key'     => '_emissaire_id',
                'value'   => $current_user_id,   // ID de l'utilisateur WP (ex: 4) -> CORRIGÉ
                'compare' => '='
            ]
        ]
    ];

    $query = new WP_Query($args);

    ob_start();
    ?>
    <div class="jfa-user-invoices-container my-4">
        
        <div class="d-flex align-items-center mb-4">
            <div class="bg-dark text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                <i class="fas fa-file-pdf"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0 text-dark">Mes Factures</h4>
                <span class="small text-muted">Retrouvez l'historique de vos documents comptables</span>
            </div>
        </div>

        <?php if (!$query->have_posts()) : ?>
            <div class="text-center p-5 bg-light rounded-4 text-muted border border-dashed">
                <i class="fas fa-receipt fs-2 mb-3 opacity-50"></i><br>
                Vous n'avez pas encore de facture disponible.
            </div>
        <?php else : ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle bg-white border-0" style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.04);">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="small text-uppercase text-center px-3">Date</th>
                            <th scope="col" class="small text-uppercase">N° Facture</th>
                            <th scope="col" class="small text-uppercase text-center">Votre rôle</th>
                            <th scope="col" class="small text-uppercase text-center">Type</th>
                            <th scope="col" class="small text-uppercase text-center">Réf. Mission</th>
                            <th scope="col" class="small text-uppercase text-end">Montant TTC</th>
                            <th scope="col" class="small text-uppercase text-end px-3">Action</th></tr>
                    </thead>
                    <tbody>
                        <?php 
                        $has_visible_invoice = false;

                        while ($query->have_posts()) : $query->the_post();
                            $oFacture = new cFacture(['ID' => get_the_ID()]);
                            $oMission = new cMission(['ID' => $oFacture->getMissionID()]);
                            
                            // LA CORRECTION DES COMPARAISONS ICI AUSSI
                            $isClient    = ($current_cpt_id == $oFacture->getClientID());
                            $isEmissaire = ($current_user_id == $oFacture->getEmissaireID()); // Comparaison sur l'User ID WP
                            $isComm      = ($oFacture->getTypeFacture() === 'commission');

                            // Sécurité commission cachée pour l'émissaire
                            if ($isComm && $isEmissaire && !$isClient) {
                                continue;
                            }

                            $has_visible_invoice = true;
                        ?>
                        <tr class="border-bottom align-middle">
                            <td class="px-3 fw-bold text-secondary small text-center">
                                <?php echo esc_html($oFacture->getDateFacture('d/m/Y')); ?>
                            </td>
                            <td>
                                <span class="font-monospace small fw-bold text-dark"><?php echo esc_html($oFacture->getNumFactureComptable()); ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($isClient && $isEmissaire) : ?>
                                    <span class="badge bg-purple text-white small" style="background-color: #6f42c1;">Client & Émissaire</span>
                                <?php elseif ($isClient) : ?>
                                    <span class="badge bg-light text-dark border small"><i class="fas fa-shopping-bag me-1 text-muted"></i> Demandeur</span>
                                <?php else : ?>
                                    <span class="badge bg-light text-primary border border-primary-subtle small"><i class="fas fa-motorcycle me-1"></i> Émissaire</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isComm) : ?>
                                    <span class="small fw-bold text-primary">Frais de service JFA</span>
                                <?php else : ?>
                                    <span class="small fw-bold text-success">Course / Livraison</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="text-muted small fw-bold">#<?php echo esc_html($oMission->getMissionRef() ? $oMission->getMissionRef() : $oFacture->getMissionID()); ?></span>
                            </td>
                            <td class="fw-bold text-dark smalltext-end">
                                <?php echo number_format($oFacture->getTTC(), 2, ',', ' '); ?> €
                            </td>
                            <td class="text-end px-3">
                                <a href="<?php echo esc_url($oFacture->getSecureDownloadLink()); ?>" target="_blank" class="btn btn-sm btn-outline-dark rounded-3 px-3" style="font-size: 0.8rem;">
                                    <i class="fas fa-download me-1 text-danger"></i> PDF
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; wp_reset_postdata(); ?>

                        <?php if (!$has_visible_invoice) : ?>
                            <tr>
                                <td colspan="7" class="text-center p-5 text-muted">
                                    <i class="fas fa-receipt fs-2 mb-3 opacity-50"></i><br>
                                    Vous n'avez pas encore de facture disponible.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('jfa_mes_factures', 'market_render_user_factures_dashboard');




// -----------------------------------------------------
/**
 * HANDLER AJAX : Annulation de mission par le client
 */
// -----------------------------------------------------
add_action('wp_ajax_jfa_cancel_client_mission', 'jfa_ajax_cancel_client_mission');

function jfa_ajax_cancel_client_mission() 
{
    // 1. Vérification du jeton de sécurité
    check_ajax_referer('jfa_cancel_nonce', 'security');

    $mission_id = isset($_POST['mission_id']) ? (int)$_POST['mission_id'] : 0;
    if ($mission_id <= 0) {
        wp_send_json_error("ID de mission invalide.");
    }

    $oMission = new cMission(['ID' => $mission_id]);

    // 2. Sécurité : Vérifier que l'utilisateur est bien l'auteur de la mission
    $current_user_id = get_current_user_id();
    $oClient = new cClient(['wpUserID' => $current_user_id]);
    
    if ($oMission->getClientID() !== $oClient->ID()) {
        wp_send_json_error("Accès refusé. Vous n'êtes pas propriétaire de cette mission.");
    }

    // 3. Exécution de l'annulation
    if ($oMission->cancelMission()) {
        wp_send_json_success("Votre demande a été annulée. L'empreinte bancaire a été libérée.");
    } else {
        wp_send_json_error("Impossible d'annuler cette mission. Elle a peut-être déjà été acceptée par un émissaire.");
    }
}

?>