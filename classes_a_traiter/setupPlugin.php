<?php
/*
Plugin Name: Configuration du Moteur de Cadeaux
Description: Déclaration des Custom Post Types, Taxonomies et Rôles pour la plateforme.
Version: 1.0
*/

// ==========================================================
// =
// =    CLASSE DE CONFIGURATION (cSetupPlugin)
// =
// ==========================================================

class cSetupPlugin
{
    // -------------------------------------------------------------------------------------------
    // Constructeur
    // -------------------------------------------------------------------------------------------
    public function __construct()
    {
        // On accroche nos méthodes au hook 'init' de WordPress
        add_action('init', [$this, 'registerTaxonomies']);
        add_action('init', [$this, 'registerCPTs']);
    }

    // =========================================================================
    // 1. DÉCLARATION DE LA TAXONOMIE (Le lien entre Proches et Produits)
    // =========================================================================
    public function registerTaxonomies()
    {
        // --- Paramètres de la taxonomie 'interet' ---
        $labels = [
            'name'              => 'Centres d\'intérêt',
            'singular_name'     => 'Centre d\'intérêt',
            'search_items'      => 'Rechercher un intérêt',
            'all_items'         => 'Tous les intérêts',
            'parent_item'       => 'Catégorie parente',
            'parent_item_colon' => 'Catégorie parente :',
            'edit_item'         => 'Modifier l\'intérêt',
            'update_item'       => 'Mettre à jour l\'intérêt',
            'add_new_item'      => 'Ajouter un nouveau centre d\'intérêt',
            'new_item_name'     => 'Nom du nouvel intérêt',
            'menu_name'         => 'Intérêts (Tags)',
        ];

        $args = [
            'hierarchical'      => true, // True = Fonctionne comme des catégories (Macro/Micro), False = comme des tags
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => ['slug' => 'interet'],
            'show_in_rest'      => true, // Indispensable pour l'éditeur Gutenberg et les requêtes API/AJAX
        ];

        // On attache cette taxonomie AUX DEUX Custom Post Types simultanément
        register_taxonomy('interet', ['proche', 'produit'], $args);
    }

    // =========================================================================
    // 2. DÉCLARATION DES CUSTOM POST TYPES (CPT)
    // =========================================================================
    public function registerCPTs()
    {
        // -------------------------------------------------
        // A. CPT "Proche" (B2C)
        // -------------------------------------------------
        $labelsProche = [
            'name'          => 'Proches',
            'singular_name' => 'Proche',
            'menu_name'     => 'Proches',
            'add_new_item'  => 'Ajouter un proche',
            'edit_item'     => 'Modifier le proche',
            'all_items'     => 'Tous les proches'
        ];

        $argsProche = [
            'labels'              => $labelsProche,
            'public'              => false, // Pas d'URL publique directe pour un proche
            'show_ui'             => true,  // Visible dans le back-office admin
            'show_in_menu'        => true,
            'supports'            => ['title', 'author'], // Le titre et l'auteur (ID du membre) suffisent
            'menu_icon'           => 'dashicons-groups',
            'show_in_rest'        => true,
            'has_archive'         => false,
        ];

        register_post_type('proche', $argsProche);

        // -------------------------------------------------
        // B. CPT "Produit" (B2B)
        // -------------------------------------------------
        $labelsProduit = [
            'name'          => 'Produits',
            'singular_name' => 'Produit',
            'menu_name'     => 'Produits',
            'add_new_item'  => 'Ajouter un produit',
            'edit_item'     => 'Modifier le produit',
            'all_items'     => 'Tous les produits'
        ];

        $argsProduit = [
            'labels'              => $labelsProduit,
            'public'              => true,  // Les produits doivent être requêtables et affichables
            'show_ui'             => true,
            'show_in_menu'        => true,
            'supports'            => ['title', 'editor', 'thumbnail', 'author'],
            'menu_icon'           => 'dashicons-cart',
            'show_in_rest'        => true,
            'has_archive'         => true,
            'rewrite'             => ['slug' => 'idee-cadeau'], // URL plus "SEO friendly"
            
            // On active la gestion fine des droits pour ce CPT
            'capability_type'     => 'produit',
            'map_meta_cap'        => true, 
        ];

        register_post_type('produit', $argsProduit);
    }

    // =========================================================================
    // 3. CRÉATION DES RÔLES UTILISATEURS (Lancé à l'activation)
    // =========================================================================
    /**
     * Méthode statique déclenchée uniquement lors de l'activation du plugin.
     * Les rôles sont sauvegardés en BDD, il ne faut PAS les recréer à chaque 'init'.
     */
    public static function addRoles()
    {
        // -------------------------------------------------
        // A. Le Membre (B2C)
        // -------------------------------------------------
        // Droits très basiques (équivalent abonné), il n'accède pas à l'admin WP.
        add_role(
            'membre_b2c',
            'Membre (B2C)',
            [
                'read' => true,
            ]
        );

        // -------------------------------------------------
        // B. Le Partenaire Pro (B2B)
        // -------------------------------------------------
        // Il peut lire, uploader des images et gérer ses PROPRES produits.
        add_role(
            'partenaire_pro',
            'Partenaire Pro (B2B)',
            [
                'read'                   => true,
                'upload_files'           => true, // Pour uploader le logo et les photos produits
                
                // Capacités spécifiques mappées sur le CPT 'produit'
                'edit_produits'          => true,  // Peut créer des produits
                'edit_published_produits'=> true,  // Peut modifier ses produits publiés
                'publish_produits'       => false, // (Optionnel) False = passe en relecture admin ('pending')
                'delete_produits'        => true,  // Peut supprimer ses brouillons
            ]
        );
        
        // C. On donne aussi tous les droits sur les 'produits' à l'Administrateur
        $admin_role = get_role('administrator');
        if ($admin_role) {
            $admin_role->add_cap('edit_produits');
            $admin_role->add_cap('edit_others_produits');
            $admin_role->add_cap('publish_produits');
            $admin_role->add_cap('read_private_produits');
            $admin_role->add_cap('delete_produits');
            $admin_role->add_cap('delete_private_produits');
            $admin_role->add_cap('delete_published_produits');
            $admin_role->add_cap('delete_others_produits');
            $admin_role->add_cap('edit_private_produits');
            $admin_role->add_cap('edit_published_produits');
        }
    }
} // End cSetupPlugin

// =========================================================================
// INSTANCIATION ET HOOKS D'ACTIVATION
// =========================================================================

// On instancie la classe pour que les hooks 'init' soient pris en compte
$oSetupConfig = new cSetupPlugin();

// On déclare le hook d'activation pour enregistrer les rôles une seule fois
register_activation_hook(__FILE__, ['cSetupPlugin', 'addRoles']);

// Note : Si c'est un mu-plugin (qui n'a pas de bouton 'Activer'), 
// décommentez la ligne suivante temporairement, chargez une page, puis recommentez-la :
// cSetupPlugin::addRoles();

