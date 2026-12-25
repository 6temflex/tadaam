<?php
/*
Plugin Name: Giftoom — Moteur de Cadeaux (Core)
Description: Plateforme de recommandation de cadeaux B2C / B2B. Gère les entités (Proches, Produits) et le moteur de matching.
Version: 1.0
Author: 6tem9
*/

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if (!defined('ABSPATH')) {
    exit;
}

// =========================================================================
// 1. INCLUSION DES CLASSES MÉTIERS
// =========================================================================
// On définit le chemin absolu vers le dossier "classes" de notre plugin
$classes_dir = plugin_dir_path(__FILE__) . 'classes/';

// L'ordre d'inclusion est crucial, surtout avec l'héritage (cUser avant les autres)
require_once $classes_dir . 'cUser.php';
require_once $classes_dir . 'cMembre.php';
require_once $classes_dir . 'cPartenairePro.php';
require_once $classes_dir . 'cProche.php';
require_once $classes_dir . 'cProduit.php';
require_once $classes_dir . 'cCommande.php';
require_once $classes_dir . 'cMatchingEngine.php';
require_once $classes_dir . 'cAffiliationTracker.php';
require_once $classes_dir . 'cStripeService.php';
require_once $classes_dir . 'cRappelsService.php';
require_once $classes_dir . 'setupPlugin.php';

// ACTIONS POTENTIELLES POUR UN MEMBRE
require_once $classes_dir . 'actions/actionsMembre/cAjaxProcheActions.php';
require_once $classes_dir . 'actions/actionsMembre/cViewDashboardMembre.php';
require_once $classes_dir . 'actions/actionsMembre/cViewInscriptionMembre.php';
require_once $classes_dir . 'actions/actionsMembre/cViewAjoutProche.php';
require_once $classes_dir . 'actions/actionsMembre/cViewListeProches.php';
require_once $classes_dir . 'actions/actionsMembre/cViewFicheProche.php';
require_once $classes_dir . 'actions/actionsMembre/cViewProfilMembre.php'; // mon profil de membre
require_once $classes_dir . 'actions/actionsMembre/cViewFicheCadeau.php';
require_once $classes_dir . 'actions/actionsMembre/cViewPaiement.php';
require_once $classes_dir . 'actions/actionsMembre/cViewCommandesMembre.php';





// LES ADMINS
require_once $classes_dir . 'cModerateur.php';
require_once $classes_dir . 'actions/actionsAdmin/cViewModeration.php';



// ACTIONS POTENTIELLES POUR UN PARTENAIRE
require_once $classes_dir . 'actions/actionsPartenaire/cViewDashboardPartenaire.php';
require_once $classes_dir . 'actions/actionsPartenaire/cViewInscriptionPartenaire.php';
require_once $classes_dir . 'actions/actionsPartenaire/cViewAjoutProduit.php';
require_once $classes_dir . 'actions/actionsPartenaire/cAjaxProduitActions.php';
require_once $classes_dir . 'actions/actionsPartenaire/cViewListeProduits.php';
require_once $classes_dir . 'actions/actionsPartenaire/cViewModifProduit.php';
require_once $classes_dir . 'actions/actionsPartenaire/cViewVentesPartenaire.php';
require_once $classes_dir . 'actions/actionsPartenaire/cViewBoutiquePartenaire.php';


// TADDAM ENGINE
require_once $classes_dir . 'actions/tadaamEngine/cViewTadaamResults.php';



// =========================================================================
// 2. INSTANCIATION DE L'ENVIRONNEMENT WORDPRESS
// =========================================================================
// Dès que le plugin est lu par WP, on lance la configuration (CPT, Taxonomies)
// Cela permet d'attacher nos méthodes aux hooks 'init' déclarés dans le constructeur
if (class_exists('cSetupPlugin')) {
    $oSetupConfig = new cSetupPlugin();
}

// =========================================================================
// 3. ROUTINE D'ACTIVATION DU PLUGIN
// =========================================================================
/**
 * Fonction déclenchée UNE SEULE FOIS lorsque tu cliques sur "Activer".
 */
function tadaam_activer_moteur_cadeaux() {
    if (class_exists('cSetupPlugin')) {
        // 1. Création / mise à jour des rôles en base de données
        cSetupPlugin::addRoles();

        // 2. FORCER la déclaration de la taxonomie immédiatement.
        // On instancie la classe et on appelle la méthode pour que la taxonomie
        // existe au moment où wp_insert_term va être exécuté juste en dessous.
        $setup = new cSetupPlugin();
        $setup->registerTaxonomies();

        // 3. Création de l'arborescence des catégories (Niveau 1 et 2)
        if (method_exists('cSetupPlugin', 'populateTaxonomies')) {
            cSetupPlugin::populateTaxonomies();
        }

        // 4. Actualisation des permaliens (Essentiel pour que les URL des CPT fonctionnent)
        flush_rewrite_rules();
    }
}

// Déclaration du hook officiel d'activation WordPress
register_activation_hook(__FILE__, 'tadaam_activer_moteur_cadeaux');