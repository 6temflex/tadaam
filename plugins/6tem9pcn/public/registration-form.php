<?php

add_shortcode('market_formulaire_inscription', 'market_render_registration_form');

/**
 * 1. FONCTION D'AFFICHAGE DU FORMULAIRE (Shortcode)
 */

function market_render_registration_form() 
{
    ob_start();
    ?>
    <style>
        /* ... [Garde TOUTES tes CSS existantes : .jfa-form-group, .pwd-rules, #submit-container, etc.] ... */
        .jfa-form-group { position: relative; margin-bottom: 1.5rem; }
        .jfa-form-group label { display: block; font-weight: 600; font-size: 0.9rem; color: #4f4f4f; margin-bottom: 0.4rem; text-align: left; }
        .jfa-form-group .form-control-custom { width: 100%; padding: 0.6rem 0.75rem; font-size: 1rem; color: #4f4f4f; background-color: #fff; border: 1px solid #ced4da; border-radius: .25rem; transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out; }
        .jfa-form-group .form-control-custom:focus { border-color: #1266f1; outline: 0; box-shadow: 0 0 0 0.2rem rgba(18, 102, 241, 0.25); }
        .jfa-input-group { display: flex; position: relative; }
        .jfa-input-group .form-control-custom { border-top-right-radius: 0; border-bottom-right-radius: 0; flex: 1 1 auto; }
        .jfa-input-group .btn-toggle { border: 1px solid #ced4da; border-left: none; background: #fff; color: #1266f1; padding: 0 0.75rem; border-top-right-radius: .25rem; border-bottom-right-radius: .25rem; cursor: pointer; }
        .pwd-rules { list-style: none; padding-left: 0; margin-top: 0.5rem; font-size: 0.85rem; }
        .pwd-rules li { margin-bottom: 0.2rem; transition: color 0.3s; }
        #submit-container { opacity: 0; visibility: hidden; transform: translateY(10px); transition: all 0.4s ease-out; }
        #submit-container.visible { opacity: 1; visibility: visible; transform: translateY(0); }
    </style>

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card shadow-3-strong">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h4 class="mb-0 fw-bold">Créer mon compte Client</h4>
                        <p class="mb-0 small opacity-75">Rejoignez notre marketplace de livraison en quelques instants</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <div id="registration-feedback"></div>

                        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" id="wp-market-registration-form">
                            
                            <?php wp_nonce_field('market_user_registration_action', 'market_registration_nonce'); ?>
                            
                            <div style="display:none;">
                                <label for="market_honey_field">Ne pas remplir</label>
                                <input type="text" name="market_honey_field" id="market_honey_field" value="" autocomplete="off" />
                            </div>

                            <input type="hidden" name="action" value="market_register_user_handler">

                            <div class="row g-5">
                                <div class="col-lg-6 pe-lg-5 border-end h-100">
                                    <h5 class="mb-4 text-primary border-bottom pb-2">
                                        <i class="fas fa-user-circle me-2"></i>Informations personnelles
                                    </h5>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <div class="jfa-form-group">
                                                <label for="client_prenom">Prénom *</label>
                                                <input type="text" name="client_prenom" id="client_prenom" class="form-control-custom required-field" required autocomplete="given-name" />
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="jfa-form-group">
                                                <label for="client_nom">Nom *</label>
                                                <input type="text" name="client_nom" id="client_nom" class="form-control-custom required-field" required autocomplete="family-name" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="jfa-form-group">
                                        <label for="client_email">Adresse Email *</label>
                                        <input type="email" name="client_email" id="client_email" class="form-control-custom required-field" required autocomplete="email" />
                                        <div id="email-feedback" class="text-danger small mt-1 d-none">
                                            <i class="fas fa-times-circle me-1"></i>Format de l'email invalide
                                        </div>
                                    </div>

                                    <div class="jfa-form-group mb-1">
                                        <label for="client_password">Mot de passe *</label>
                                        <div class="jfa-input-group">
                                            <input type="password" name="client_password" id="client_password" class="form-control-custom required-field" required minlength="8" autocomplete="new-password" />
                                            <button class="btn-toggle" type="button" id="toggle-password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <ul class="pwd-rules" id="password-rules">
                                            <li id="rule-length" class="text-danger"><i class="fas fa-times me-2"></i>8 caractères minimum</li>
                                            <li id="rule-upper" class="text-danger"><i class="fas fa-times me-2"></i>1 lettre majuscule</li>
                                            <li id="rule-lower" class="text-danger"><i class="fas fa-times me-2"></i>1 lettre minuscule</li>
                                            <li id="rule-number" class="text-danger"><i class="fas fa-times me-2"></i>1 chiffre</li>
                                        </ul>
                                    </div>

                                    <div class="jfa-form-group mt-4">
                                        <label for="client_phone">Téléphone *</label>
                                        <input type="tel" name="client_phone" id="client_phone" class="form-control-custom required-field" required autocomplete="tel" />
                                    </div>
                                </div>

                                <div class="col-lg-6 ps-lg-5 h-100">
                                    <h5 class="mb-4 text-primary border-bottom pb-2">
                                        <i class="fas fa-map-marker-alt me-2"></i>Adresse de base
                                    </h5>

                                    <div class="jfa-form-group">
                                        <label for="search_address">Rechercher votre adresse *</label>
                                        <input type="text" id="search_address" class="form-control-custom required-field" placeholder="Commencez à taper..." required />
                                        
                                        <div id="address-feedback" class="small mt-2 text-success fw-bold" style="display:none;">
                                            <i class="fas fa-check-circle me-1"></i> <span id="address-text"></span>
                                        </div>
                                    </div>

                                    <input type="hidden" name="address[STREET]" id="client_street" />
                                    <input type="hidden" name="address[CP]" id="client_cp" />
                                    <input type="hidden" name="address[CITY]" id="client_city" />
                                    <input type="hidden" name="address[COUNTRY]" id="client_country" value="France" />
                                    
                                    <input type="hidden" name="geolocation[latitude]" id="client_lat" />
                                    <input type="hidden" name="geolocation[longitude]" id="client_lng" />
                                </div>
                            </div>

                            <div class="row mt-4" id="submit-container">
                                <div class="col-12 text-center">
                                    <button type="submit" id="submit-btn" class="btn btn-primary btn-lg shadow-2 px-5 fw-bold" disabled>
                                        M'inscrire et continuer <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- Elements du DOM ---
            const passwordInput = document.getElementById('client_password');
            const emailInput = document.getElementById('client_email');
            const emailFeedback = document.getElementById('email-feedback');
            const togglePassword = document.getElementById('toggle-password');
            // La liste des champs requis n'inclut plus le champ recherche texte mais les champs cachés générés
            const requiredFields = document.querySelectorAll('.required-field:not(#search_address)');
            const submitContainer = document.getElementById('submit-container');
            const submitBtn = document.getElementById('submit-btn');

            let isPasswordValid = false;
            let isEmailValid = false;
            let isAddressValid = false; // NOUVEAU : Validation d'adresse

            // --- Google Places Autocomplete ---
            function initAutocomplete() {
                const input = document.getElementById('search_address');
                if (!input) return;

                const autocomplete = new google.maps.places.Autocomplete(input, {
                    types: ['geocode'],
                    componentRestrictions: {country: 'fr'}
                });

                autocomplete.addListener('place_changed', function() {
                    const place = autocomplete.getPlace();
                    if (!place.geometry) {
                        isAddressValid = false;
                        checkFormValidity();
                        return;
                    }

                    // On remplit les coordonnées GPS
                    document.getElementById('client_lat').value = place.geometry.location.lat();
                    document.getElementById('client_lng').value = place.geometry.location.lng();

                    // On parse l'adresse
                    let street_number = '', route = '', cp = '', city = '';
                    place.address_components.forEach(comp => {
                        if (comp.types.includes('street_number')) street_number = comp.long_name;
                        if (comp.types.includes('route')) route = comp.long_name;
                        if (comp.types.includes('postal_code')) cp = comp.long_name;
                        if (comp.types.includes('locality')) city = comp.long_name;
                    });

                    // On remplit les champs cachés
                    document.getElementById('client_street').value = (street_number + ' ' + route).trim();
                    document.getElementById('client_cp').value = cp;
                    document.getElementById('client_city').value = city;

                    // Affichage feedback visuel
                    document.getElementById('address-text').innerText = place.formatted_address;
                    document.getElementById('address-feedback').style.display = 'block';

                    isAddressValid = true;
                    checkFormValidity();
                });
            }
            // Lancer l'initialisation de Google si l'API est chargée
            if (typeof google === 'object' && typeof google.maps === 'object') {
                initAutocomplete();
            } else {
                // S'assurer que le script s'exécute quand Google est prêt (si chargé en asynchrone)
                window.initAutocompleteFallback = initAutocomplete;
            }

            // --- 1. Gestion affichage mot de passe ---
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    const icon = this.querySelector('i');
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            }

            // --- 2. Validation Email ---
            function validateEmailFormat() {
                const email = emailInput.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (email === '') {
                    isEmailValid = false;
                    emailFeedback.classList.add('d-none');
                } else {
                    isEmailValid = emailRegex.test(email);
                    if (isEmailValid) emailFeedback.classList.add('d-none');
                }
                checkFormValidity();
            }

            function showEmailErrorOnBlur() {
                if (emailInput.value.trim() !== '' && !isEmailValid) {
                    emailFeedback.classList.remove('d-none');
                }
            }

            // --- 3. Validation Mot de passe ---
            function validatePasswordRules() {
                const pass = passwordInput.value;
                const rules = {
                    length: pass.length >= 8,
                    upper: /[A-Z]/.test(pass),
                    lower: /[a-z]/.test(pass),
                    number: /[0-9]/.test(pass)
                };

                updateRuleDOM('rule-length', rules.length);
                updateRuleDOM('rule-upper', rules.upper);
                updateRuleDOM('rule-lower', rules.lower);
                updateRuleDOM('rule-number', rules.number);

                isPasswordValid = Object.values(rules).every(Boolean);
                checkFormValidity();
            }

            function updateRuleDOM(id, isValid) {
                const element = document.getElementById(id);
                if (!element) return;
                const icon = element.querySelector('i');
                if (isValid) {
                    element.classList.remove('text-danger'); element.classList.add('text-success');
                    icon.classList.remove('fa-times'); icon.classList.add('fa-check');
                } else {
                    element.classList.remove('text-success'); element.classList.add('text-danger');
                    icon.classList.remove('fa-check'); icon.classList.add('fa-times');
                }
            }

            // --- 4. Validation globale du formulaire ---
            function checkFormValidity() {
                let allFieldsFilled = true;
                requiredFields.forEach(field => {
                    if (field.value.trim() === '') allFieldsFilled = false;
                });

                if (allFieldsFilled && isPasswordValid && isEmailValid && isAddressValid) {
                    submitContainer.classList.add('visible');
                    submitBtn.disabled = false;
                } else {
                    submitContainer.classList.remove('visible');
                    submitBtn.disabled = true;
                }
            }

            // --- 5. Écouteurs ---
            if (emailInput) {
                emailInput.addEventListener('input', validateEmailFormat);
                emailInput.addEventListener('blur', showEmailErrorOnBlur);
            }
            if (passwordInput) {
                passwordInput.addEventListener('input', validatePasswordRules);
            }
            requiredFields.forEach(field => {
                field.addEventListener('input', checkFormValidity);
            });
        });
    </script>
    <?php
    return ob_get_clean();
}


/**
 * 2. TRAITEMENT PHP DE L'INSCRIPTION (admin-post.php)
 */
add_action('admin_post_nopriv_market_register_user_handler', 'market_handle_user_registration');
add_action('admin_post_market_register_user_handler', 'market_handle_user_registration');

function market_handle_user_registration() 
{
    // 1. Vérification du Nonce
    if (!isset($_POST['market_registration_nonce']) || !wp_verify_nonce($_POST['market_registration_nonce'], 'market_user_registration_action')) {
        wp_die('Action non autorisée.', 'Erreur de sécurité', ['response' => 403]);
    }

    // 2. Vérification du Honeypot (Spam)
    if (!empty($_POST['market_honey_field'])) {
        wp_redirect(home_url('/inscription-reussie/'));
        exit;
    }

    // 3. Assainissement des données
    $email    = sanitize_email($_POST['client_email']);
    $password = $_POST['client_password'];
    $nom      = sanitize_text_field($_POST['client_nom']);
    $prenom   = sanitize_text_field($_POST['client_prenom']);
    $phone    = sanitize_text_field($_POST['client_phone']);
    
    // Récupération Adresse
    $posted_address = isset($_POST['address']) ? $_POST['address'] : [];
    $address = [
        'CP'      => isset($posted_address['CP']) ? sanitize_text_field($posted_address['CP']) : '',
        'CITY'    => isset($posted_address['CITY']) ? sanitize_text_field($posted_address['CITY']) : '',
        'STREET'  => isset($posted_address['STREET']) ? sanitize_text_field($posted_address['STREET']) : '',
        'COUNTRY' => isset($posted_address['COUNTRY']) ? sanitize_text_field($posted_address['COUNTRY']) : ''
    ];

    // Récupération Géolocalisation
    $posted_geo = isset($_POST['geolocation']) ? $_POST['geolocation'] : [];
    $latitude  = isset($posted_geo['latitude']) ? (float)$posted_geo['latitude'] : 0.0;
    $longitude = isset($posted_geo['longitude']) ? (float)$posted_geo['longitude'] : 0.0;

    // 4. Vérifications serveur
    if (empty($email) || empty($password) || empty($nom) || empty($prenom)) {
        wp_die('Veuillez remplir tous les champs obligatoires.');
    }
    if (!is_email($email)) {
        wp_die('L’adresse email fournie n’est pas valide.');
    }
    if (email_exists($email)) {
        wp_die('Cette adresse email est déjà associée à un compte.');
    }
    if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        wp_die('Le mot de passe ne respecte pas les exigences de sécurité.');
    }

    // 5. Insertion du compte WordPress
    $userdata = array(
        'user_login'   => $email,
        'user_email'   => $email,
        'user_pass'    => $password,
        'first_name'   => $prenom,
        'last_name'    => $nom,
        'role'         => 'customer' 
    );

    $wp_user_id = wp_insert_user($userdata);

    if (is_wp_error($wp_user_id)) {
        error_log('MARKETPLACE ERROR - Création User WP échouée : ' . $wp_user_id->get_error_message());
        wp_die('Erreur d\'inscription : ' . $wp_user_id->get_error_message());
    }

    // 6. Création du profil technique CPT_Client (la géoloc WP_User y est désormais gérée !)
    $client_args = [
        'userID'            => $wp_user_id,
        'nom'               => $nom,
        'prenom'            => $prenom,
        'tel'               => $phone,
        'email'             => $email,
        'adressDelivery'    => $address, 
        'geolocationClient' => ['latitude' => $latitude, 'longitude' => $longitude] 
    ];

    $cpt_client_id = cClient::create($client_args);

    if (is_wp_error($cpt_client_id) || $cpt_client_id <= 0) {
        error_log("MARKETPLACE ERROR - Création CPT Client échouée pour le UserID $wp_user_id");
        wp_delete_user($wp_user_id);
        wp_die('Erreur lors de la configuration de votre profil.');
    }

    // Identité client
    update_user_meta($wp_user_id , "clientID" , $cpt_client_id );

    // 7. Connexion auto et redirection
    wp_clear_auth_cookie();
    wp_set_current_user($wp_user_id);
    wp_set_auth_cookie($wp_user_id);

    wp_redirect(home_url('/creer-une-mission/')); 
    exit;
}


?>