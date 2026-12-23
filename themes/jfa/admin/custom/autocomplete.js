document.addEventListener("DOMContentLoaded", function() {
    console.log("DOM chargé, initialisation des adresses...");

    /**
     * Fonction générique pour initialiser l'autocomplétion
     */
    function initAutocompleteField(inputId, nameId, streetId, cpId, cityId, latId, lngId, feedbackDivId, feedbackTextId) {
        const input = document.getElementById(inputId);
        if (!input) return;

        const autocomplete = new google.maps.places.Autocomplete(input, {
            types: ['establishment','geocode'],
            componentRestrictions: {country: 'fr'}
        });

        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            if (!place.geometry) return;
            updateFields(place, nameId, streetId, cpId, cityId, latId, lngId, feedbackDivId, feedbackTextId);
            calculateDistance(); 
        });
    }

    /**
     * Helper pour remplir les inputs et le feedback
     */
    /**
     * Helper pour remplir les inputs et le feedback
     */
/**
 * Helper pour remplir les inputs et le feedback
 */
    function updateFields(place, nameId, streetId, cpId, cityId, latId, lngId, feedbackDivId, feedbackTextId) {
        // 1. Mise à jour des valeurs des inputs
        if(document.getElementById(latId)) document.getElementById(latId).value = place.geometry.location.lat();
        if(document.getElementById(lngId)) document.getElementById(lngId).value = place.geometry.location.lng();

        // 2. NOUVEAU : Récupération du nom de l'établissement
        if (nameId && document.getElementById(nameId)) {
            // On vérifie si c'est bien un établissement (Boutique, Musée, Relais...)
            if (place.types && place.types.includes('establishment')) {
                document.getElementById(nameId).value = place.name || '';
            } else {
                // Si c'est juste une adresse de maison, on vide le champ
                document.getElementById(nameId).value = ''; 
            }
        }

        let street_number = '', route = '', cp = '', city = '';
        place.address_components.forEach(comp => {
            if (comp.types.includes('street_number')) street_number = comp.long_name;
            if (comp.types.includes('route')) route = comp.long_name;
            if (comp.types.includes('postal_code')) cp = comp.long_name;
            if (comp.types.includes('locality')) city = comp.long_name;
        });

        if(document.getElementById(streetId)) document.getElementById(streetId).value = (street_number + ' ' + route).trim();
        if(document.getElementById(cpId)) document.getElementById(cpId).value = cp;
        if(document.getElementById(cityId)) document.getElementById(cityId).value = city;

        // 2. Mise à jour du texte de feedback
        const feedbackDiv = document.getElementById(feedbackDivId);
        const feedbackText = document.getElementById(feedbackTextId);
        if (feedbackDiv && feedbackText) {
            feedbackText.innerText = place.formatted_address || (street_number + ' ' + route + ', ' + cp + ' ' + city);
            feedbackDiv.style.display = 'block';
        }

        // 3. NOUVEAU : Auto-save via Payload (Uniquement pour le CRM / Espace Admin)
        const payloadInput = document.getElementById('admin_address_payload');
        
        // Si ce champ existe (donc on est sur la fiche client et pas sur une mission)
        if (payloadInput) {
            // On construit le paquet structuré avec les valeurs qu'on vient d'injecter
            const addressPayload = {
                adressDelivery: {
                    STREET: document.getElementById(streetId)?.value || '',
                    CP: document.getElementById(cpId)?.value || '',
                    CITY: document.getElementById(cityId)?.value || '',
                    COUNTRY: 'France'
                },
                geolocationClient: {
                    latitude: document.getElementById(latId)?.value || '',
                    longitude: document.getElementById(lngId)?.value || ''
                }
            };

            // On convertit l'objet en texte JSON et on le met dans l'input caché maître
            payloadInput.value = JSON.stringify(addressPayload);
            
            // On déclenche l'événement 'change' UNIQUEMENT sur ce champ
            // Ainsi, 1 seule requête AJAX partira avec toute l'adresse d'un coup
            payloadInput.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    /**
     * Calcul de la distance routière
     */
    function calculateDistance() {
        const pLatEl = document.getElementById('pickup_lat');
        const pLngEl = document.getElementById('pickup_lng');
        const dLatEl = document.getElementById('delivery_lat');
        const dLngEl = document.getElementById('delivery_lng');

        // Sécurité : Vérifier que les inputs existent avant de lire leur valeur
        if (!pLatEl || !pLngEl || !dLatEl || !dLngEl) return;

        const pLat = pLatEl.value;
        const pLng = pLngEl.value;
        const dLat = dLatEl.value;
        const dLng = dLngEl.value;

        if (pLat && pLng && dLat && dLng) {
            const origin = new google.maps.LatLng(pLat, pLng);
            const destination = new google.maps.LatLng(dLat, dLng);
            const service = new google.maps.DistanceMatrixService();

            service.getDistanceMatrix({
                origins: [origin],
                destinations: [destination],
                travelMode: 'DRIVING',
                unitSystem: google.maps.UnitSystem.METRIC,
            }, (response, status) => {
                if (status === 'OK' && response.rows[0].elements[0].status === 'OK') {
                    const distText = response.rows[0].elements[0].distance.text;
                    const distVal = response.rows[0].elements[0].distance.value / 1000;
                    
                    const distValEl = document.getElementById('distance_val');
                    if (distValEl) distValEl.value = distVal;
                    
                    const summaryDistance = document.getElementById('summary-distance');
                    if (summaryDistance) summaryDistance.innerText = distText;
                    
                    if (typeof window.updatePrice === 'function') window.updatePrice();
                    if (typeof window.checkFormValidity === 'function') window.checkFormValidity();
                }
            });
        }
    }

    /**
     * Géocodage automatique au chargement
     */
    function geocodeAddressOnLoad(streetId, cpId, cityId, latId, lngId, feedbackDivId, feedbackTextId) {
        const streetEl = document.getElementById(streetId);
        const cpEl = document.getElementById(cpId);
        const cityEl = document.getElementById(cityId);
        const latEl = document.getElementById(latId);

        if (!streetEl || !cpEl || !cityEl || !latEl) return;

        const street = streetEl.value;
        const cp = cpEl.value;
        const city = cityEl.value;
        const lat = latEl.value;

        if (street && cp && city && !lat) {
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({ 'address': `${street}, ${cp} ${city}, France` }, (results, status) => {
                if (status === 'OK' && results[0]) {
                    updateFields(results[0], streetId, cpId, cityId, latId, lngId, feedbackDivId, feedbackTextId);
                    calculateDistance(); 
                }
            });
        } else if (street && cp && city) {
            const feedbackDiv = document.getElementById(feedbackDivId);
            const feedbackText = document.getElementById(feedbackTextId);
            if (feedbackDiv && feedbackText) {
                feedbackText.innerText = street + ', ' + cp + ' ' + city;
                feedbackDiv.style.display = 'block';
            }
            calculateDistance();
        }
    }

    // --- INITIALISATION DES CHAMPS ---
    // initAutocompleteField('mission_address', 'pickup_street', 'pickup_cp', 'pickup_city', 'pickup_lat', 'pickup_lng', 'mission_address_feedback', 'mission_address_text');
    // initAutocompleteField('delivery_search', 'delivery_street', 'delivery_cp', 'delivery_city', 'delivery_lat', 'delivery_lng', 'delivery_feedback', 'delivery_text');

    // geocodeAddressOnLoad('pickup_street', 'pickup_cp', 'pickup_city', 'pickup_lat', 'pickup_lng', 'mission_address_feedback', 'mission_address_text');
    // geocodeAddressOnLoad('delivery_street', 'delivery_cp', 'delivery_city', 'delivery_lat', 'delivery_lng', 'delivery_feedback', 'delivery_text');

    

    // 1. Initialisation pour le formulaire de Mission (si présent)
    if (document.getElementById('mission_address')) 
    {
        initAutocompleteField('mission_address', 'namePickup', 'pickup_street', 'pickup_cp', 'pickup_city', 'pickup_lat', 'pickup_lng', 'mission_address_feedback', 'mission_address_text');
        initAutocompleteField('delivery_search', null, 'delivery_street', 'delivery_cp', 'delivery_city', 'delivery_lat', 'delivery_lng', 'delivery_feedback', 'delivery_text');

        geocodeAddressOnLoad('pickup_street', 'pickup_cp', 'pickup_city', 'pickup_lat', 'pickup_lng', 'mission_address_feedback', 'mission_address_text');
        geocodeAddressOnLoad('delivery_street', 'delivery_cp', 'delivery_city', 'delivery_lat', 'delivery_lng', 'delivery_feedback', 'delivery_text');
        // --- Pré-remplissage sécurisé ---
        const deliverySearchInput = document.getElementById('delivery_search');
        const deliveryStreetEl = document.getElementById('delivery_street');
        const deliveryCpEl = document.getElementById('delivery_cp');
        const deliveryCityEl = document.getElementById('delivery_city');

        if (deliverySearchInput && deliveryStreetEl && deliveryCpEl && deliveryCityEl) {
            const dStreet = deliveryStreetEl.value;
            const dCp = deliveryCpEl.value;
            const dCity = deliveryCityEl.value;
            
            if (dStreet) {
                deliverySearchInput.value = `${dStreet}, ${dCp} ${dCity}`;
                deliverySearchInput.style.borderColor = "#28a745";
            }
        }
    }

    // 2. Initialisation pour le formulaire Admin Client (si présent)
    if (document.getElementById('admin_client_search')) 
    {
        initAutocompleteField('admin_client_search', null, 'admin_street', 'admin_cp', 'admin_city', 'admin_lat', 'admin_lng', 'admin_address_feedback', 'admin_address_text');
        geocodeAddressOnLoad('admin_street', 'admin_cp', 'admin_city', 'admin_lat', 'admin_lng', 'admin_address_feedback', 'admin_address_text');
    }


    


});