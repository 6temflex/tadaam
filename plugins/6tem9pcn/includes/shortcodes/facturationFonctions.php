<?php
// --------------------------------------------------------------------------------
//
//		actions possibles pour les FACTURES
//		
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
// DÉCLENCHEUR : Génération automatique des factures à la clôture de la mission
// Écoute l'action 'jfa_mission_successfully_closed' lancée depuis cMission::closeMission()
//
// =================================================================================
add_action('jfa_mission_successfully_closed', 'jfa_generate_billing_documents', 10, 1);
function jfa_generate_billing_documents(int $mission_id) 
{
    // ---------------------------------------------------------------------------------
    // 1. On s'assure que l'ID est valide
    // ---------------------------------------------------------------------------------
    if ($mission_id <= 0) {
        error_log("JFA ERROR : Tentative de facturation avec un ID de mission invalide.");
        return;
    }

    // ---------------------------------------------------------------------------------
    // 2. Instanciation de la mission pour récupérer ses datas
    // ---------------------------------------------------------------------------------
    $oMission = new cMission(['ID' => $mission_id]);
    
    // ---------------------------------------------------------------------------------
    // Récupération des acteurs
    // ---------------------------------------------------------------------------------
    $client_id 		= $oMission->getClientID();
    $emissaire_uid 	= $oMission->getEmmissaireID();
    
    // ---------------------------------------------------------------------------------
    // Récupération des identifiants de paiement (Optionnel mais recommandé pour la traçabilité)
    // ---------------------------------------------------------------------------------
    $payment_intent_id = get_post_meta($mission_id, '_stripe_payment_intent_id', true);

    // ---------------------------------------------------------------------------------
    // Récupération de la ventilation financière
    // ---------------------------------------------------------------------------------
    $paymentDetail = $oMission->getPaymentDetail();
    
    // ---------------------------------------------------------------------------------
    // FACTURE A : La Course (Émissaire -> Client)
    // ---------------------------------------------------------------------------------
	    $course_ttc = (float)($paymentDetail['TTC']['emissaire'] ?? 0.0);
    	$course_ht  = (float)($paymentDetail['HT']['emissaire'] ?? $course_ttc); 
    	$course_tva = $course_ttc - $course_ht;
    	// ---------------------------------------------------------------------------------
	    // Création de l'enregistrement (CPT)
    	// ---------------------------------------------------------------------------------
	    $factureCourseId = cFacture::createFacture([
	        'mission_id'            => $mission_id,
	        'type'                  => 'course',
	        'client_id'             => $client_id,
	        'emissaire_id'          => $emissaire_uid,
	        'ttc'                   => $course_ttc,
	        'ht'                    => $course_ht,
	        'tva'                   => $course_tva,
	        'taux_tva'              => ($course_ht > 0) ? round(($course_tva / $course_ht) * 100, 2) : 0,
	        'statut'                => 'payee',
	        'stripePaymentIntentID' => $payment_intent_id
	    ]);

    	// ---------------------------------------------------------------------------------
	    // Génération physique du PDF si l'insertion BDD a réussi
    	// ---------------------------------------------------------------------------------
	    if ($factureCourseId > 0)
	     {
	        $oFactureCourse = new cFacture(['ID' => $factureCourseId]);
	        $lien_pdf_course = $oFactureCourse->createPDF(true); // true = stocker le lien en BDD
	        
	        // On attache l'ID de cette facture à la mission pour la retrouver facilement
	        update_post_meta($mission_id, '_facture_course_id', $factureCourseId);
	    }
	// ---------------------------------------------------------------------------------
    // FACTURE B : La Commission (Plateforme JFA -> Client)
    // ---------------------------------------------------------------------------------
	    $com_ttc_variable = (float)($paymentDetail['TTC']['plateforme_variable'] ?? 0.0);
	    $com_ttc_fixe     = (float)($paymentDetail['TTC']['plateforme_fixe'] ?? 0.0);
	    $com_ht_variable  = (float)($paymentDetail['HT']['plateforme_variable'] ?? $com_ttc_variable);
	    $com_ht_fixe      = (float)($paymentDetail['HT']['plateforme_fixe'] ?? $com_ttc_fixe);

	    $commission_ttc = $com_ttc_variable + $com_ttc_fixe;
	    $commission_ht  = $com_ht_variable + $com_ht_fixe;
	    $commission_tva = $commission_ttc - $commission_ht;

	    // ---------------------------------------------------------------------------------
	    // Création de l'enregistrement (CPT)
	    // ---------------------------------------------------------------------------------
	    $factureCommissionId = cFacture::createFacture([
	        'mission_id'            => $mission_id,
	        'type'                  => 'commission',
	        'client_id'             => $client_id, // C'est le Client qui est facturé et qui paie
	        'emissaire_id'          => $emissaire_uid, // Conservé uniquement pour les statistiques internes JFA
	        'ttc'                   => $commission_ttc,
	        'ht'                    => $commission_ht,
	        'tva'                   => $commission_tva,
	        'taux_tva'              => ($commission_ht > 0) ? round(($commission_tva / $commission_ht) * 100, 2) : 0,
	        'statut'                => 'payee',
	        'stripePaymentIntentID' => $payment_intent_id // Même intent source
	    ]);

	    // ---------------------------------------------------------------------------------
	    // Génération physique du PDF
	    // ---------------------------------------------------------------------------------
	    if ($factureCommissionId > 0) 
	    {
	        $oFactureCommission = new cFacture(['ID' => $factureCommissionId]);
	        $lien_pdf_com = $oFactureCommission->createPDF(true);
	        
	        // On attache l'ID de cette facture à la mission
	        update_post_meta($mission_id, '_facture_commission_id', $factureCommissionId);
	    }

    // ---------------------------------------------------------------------------------
    // FIN : Les documents sont générés.
    // ---------------------------------------------------------------------------------


	return;
}





// ---------------------------------------------------------------------------------
/**
 * HANDLER : Téléchargement sécurisé des factures
 */
// ---------------------------------------------------------------------------------
add_action('admin_post_jfa_download_invoice', 'jfa_handle_secure_invoice_download');
function jfa_handle_secure_invoice_download() 
{
    // ---------------------------------------------------------------------------------
    // 1. Vérification de sécurité (Nonce)
    // ---------------------------------------------------------------------------------
    $facture_id = isset($_GET['facture_id']) ? (int)$_GET['facture_id'] : 0;
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'download_invoice_' . $facture_id)) {
        wp_die("Lien de téléchargement invalide ou expiré.");
    }

    // ---------------------------------------------------------------------------------
    // 2. Vérification des droits d'accès
    // ---------------------------------------------------------------------------------
    $current_user_id = get_current_user_id();
    if ($current_user_id === 0) {
        wp_die("Vous devez être connecté pour voir cette facture.");
    }

    // ---------------------------------------------------------------------------------
    // Instanciation de la facture pour récupérer les infos
    // ---------------------------------------------------------------------------------
    $oFacture = new cFacture(['ID' => $facture_id]);
    if ($oFacture->ID() === 0) {
        wp_die("Facture introuvable.");
    }

    // ---------------------------------------------------------------------------------
    // RÈGLES DE SÉCURITÉ JFA : Qui a le droit de voir cette facture ?
    // - L'administrateur de la plateforme (toi)
    // - L'émissaire concerné
    // - Le client concerné (si c'est une facture de course)
    // ---------------------------------------------------------------------------------
	    $admin = new cAdministrateur($current_user_id);
	    $estAdmin = $admin->estAdmin();
	    $estClient = ($current_user_id === $oFacture->getClientID());
	    $estEmissaire = ($current_user_id === $oFacture->getEmissaireID());

	    $accesAutorise = false;

    	// ---------------------------------------------------------------------------------
	    // 1. L'Admin a un accès total
    	// ---------------------------------------------------------------------------------
	    if ($estAdmin) {
	        $accesAutorise = true;
	    } 
    	// ---------------------------------------------------------------------------------
	    // 2. Facture de COURSE (Émissaire -> Client)
    	// ---------------------------------------------------------------------------------
	    elseif ($oFacture->getTypeFacture() === 'course') {
	        // Le client et l'émissaire sont tous les deux concernés
	        if ($estClient || $estEmissaire) {
	            $accesAutorise = true;
	        }
	    } 
    	// ---------------------------------------------------------------------------------
	    // 3. Facture de COMMISSION (JFA -> Client)
    	// ---------------------------------------------------------------------------------
	    elseif ($oFacture->getTypeFacture() === 'commission') {
	        // Seul le client paye JFA, l'émissaire n'est pas concerné
	        if ($estClient) {
	            $accesAutorise = true;
	        }
	    }

    	// ---------------------------------------------------------------------------------
	    // Sanction si non autorisé
    	// ---------------------------------------------------------------------------------
	    if (!$accesAutorise) {
	        wp_die("Accès refusé. Vous n'avez pas l'autorisation de consulter ce document protégé.");
	    }

    // ---------------------------------------------------------------------------------
    // 3. Récupération du fichier physique
    // ---------------------------------------------------------------------------------
    $chemin_fichier = get_post_meta($facture_id, '_chemin_pdf', true);

    if (empty($chemin_fichier) || !file_exists($chemin_fichier)) {
        wp_die("Le fichier PDF n'existe plus sur le serveur.");
    }

    // ---------------------------------------------------------------------------------
    // 4. On force le téléchargement/affichage du PDF via PHP
    // ---------------------------------------------------------------------------------
    $nom_fichier_telechargement = basename($chemin_fichier);

    // ---------------------------------------------------------------------------------
    // Vider le buffer pour éviter que du HTML parasite ne corrompe le PDF
    // ---------------------------------------------------------------------------------
    if (ob_get_length()) {
        ob_end_clean();
    }

    header('Content-Type: application/pdf');
    // Mettre "inline" pour l'afficher dans le navigateur, ou "attachment" pour forcer le téléchargement
    header('Content-Disposition: inline; filename="' . $nom_fichier_telechargement . '"');
    header('Content-Length: ' . filesize($chemin_fichier));
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');

    // ---------------------------------------------------------------------------------
    // On lit le fichier protégé et on l'envoie au navigateur
    // ---------------------------------------------------------------------------------
    readfile($chemin_fichier);
    exit;
}






// ---------------------------------------------------------------------------------
// 
/**
 * SCRIPT TEMPORAIRE : Régénération en masse des factures JFA
 * Se déclenche uniquement via l'URL : https://tonsite.com/wp-admin/?jfa_action=regenerate_all_invoices
 */
//Connecte-toi sur ton tableau de bord WordPress en tant qu'administrateur.
//Dans la barre d'adresse de ton navigateur, ajoute simplement ?jfa_action=regenerate_all_invoices au bout de ton URL admin (Exemple : https://www.jaifailliattendre.com/wp-admin/?jfa_action=regenerate_all_invoices).
// 
// ---------------------------------------------------------------------------------
add_action('admin_init', 'jfa_maintenance_regenerate_invoices');

function jfa_maintenance_regenerate_invoices() 
{
	//protection à enlever si on veut faire tourner
	return;


    // 1. Sécurité : On vérifie que l'utilisateur est admin et qu'il demande explicitement l'action
    if (!current_user_can('manage_options') || !isset($_GET['jfa_action']) || $_GET['jfa_action'] !== 'regenerate_all_invoices') {
        return;
    }

    // 2. Requête pour récupérer TOUTES les missions clôturées ou annulées
    $args = [
        'post_type'      => CPT_Mission::fGetSlug(),
        'posts_per_page' => -1, // On prend tout
        'fields'         => 'ids',
        'tax_query'      => [
            [
                'taxonomy' => 'statut-mission',
                'field'    => 'slug',
                'terms'    => ['mission-cloturee', 'mission-annulee'],
                'compare'  => 'IN',
            ]
        ]
    ];

    $mission_ids = get_posts($args);

    if (empty($mission_ids)) {
        wp_die("Aucune mission clôturée ou annulée trouvée pour la régénération.");
    }

    $count = 0;

    // Réinitialisation optionnelle des compteurs de factures pour repartir à 1 si tu le souhaites
    // update_option('numFactureComptable_course', 1);
    // update_option('numFactureComptable_commission', 1);

    foreach ($mission_ids as $mission_id) {
        
        // 3. NETTOYAGE : Récupération et suppression des anciennes factures liées à cette mission
        $old_course_id = get_post_meta($mission_id, '_facture_course_id', true);
        $old_comm_id   = get_post_meta($mission_id, '_facture_commission_id', true);

        // Suppression physique des CPT facture (true = force la suppression sans passer par la corbeille)
        if (!empty($old_course_id)) {
            wp_delete_post((int)$old_course_id, true);
        }
        if (!empty($old_comm_id)) {
            wp_delete_post((int)$old_comm_id, true);
        }

        // Nettoyage des anciennes métadonnées sur la mission
        delete_post_meta($mission_id, '_facture_course_id');
        delete_post_meta($mission_id, '_facture_commission_id');

        // 4. RÉGÉNÉRATION : On appelle notre nouvelle fonction d'aiguillage globale
        // Elle va recréer les CPT avec la nouvelle numérotation, les nouveaux rôles et les nouveaux PDF sécurisés
        if (function_exists('jfa_generate_billing_documents')) {
            jfa_generate_billing_documents($mission_id);
            $count++;
        }
    }

    // 5. Message de fin pour confirmer le succès du traitement
    wp_die("Maintenance JFA terminée avec succès ! " . $count . " missions ont été re-facturées selon le nouveau modèle comptable.");
}



?>