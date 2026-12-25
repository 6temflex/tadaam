<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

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
        add_action('init', [$this, 'cleanupBrokenResellerRole'], 20);
    }

    /**
     * Purge en mémoire tout rôle reseller orphelin injecté sans capabilities
     * par un plugin tiers partagé (évite le warning WP_Roles::init_roles).
     */
    public function cleanupBrokenResellerRole() : void
    {
        global $wp_roles;

        if ($wp_roles instanceof WP_Roles && isset($wp_roles->roles['reseller']) && !isset($wp_roles->roles['reseller']['capabilities'])) {
            unset(
                $wp_roles->roles['reseller'],
                $wp_roles->role_names['reseller'],
                $wp_roles->role_objects['reseller']
            );
        }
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

        // -------------------------------------------------
        // C. CPT "Commande" (Ventes directes B2C -> B2B)
        // -------------------------------------------------
        $labelsCommande = [
            'name'          => 'Commandes',
            'singular_name' => 'Commande',
            'menu_name'     => 'Commandes',
            'all_items'     => 'Toutes les commandes',
            'edit_item'     => 'Voir la commande',
        ];

        $argsCommande = [
            'labels'       => $labelsCommande,
            'public'       => false,
            'show_ui'      => true,
            'show_in_menu' => true,
            'supports'     => ['title', 'author'],
            'menu_icon'    => 'dashicons-money-alt',
            'has_archive'  => false,
        ];

        register_post_type('commande', $argsCommande);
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
        $pro_caps = [
            'read'                      => true,
            'upload_files'              => true, // Pour uploader le logo et les photos produits

            // Capacités spécifiques mappées sur le CPT 'produit'
            'edit_produits'             => true,  // Peut créer des produits
            'edit_published_produits'   => true,  // Peut modifier ses produits publiés
            'publish_produits'          => false, // False = passe en relecture admin ('pending')
            'delete_produits'           => true,  // Peut supprimer ses brouillons
            'delete_published_produits' => true,  // Peut mettre à la corbeille ses produits publiés
        ];
        add_role(
            'partenaire_pro',
            'Partenaire Pro (B2B)',
            $pro_caps
        );
        // Si le rôle existe déjà en BDD, on synchronise ses capacités
        $pro_role = get_role('partenaire_pro');
        if ($pro_role) {
            foreach ($pro_caps as $cap => $grant) {
                $pro_role->add_cap($cap, $grant);
            }
        }

        // -------------------------------------------------
        // C. L'Équipe Interne (Modérateur)
        // -------------------------------------------------
        $mod_caps = [
            'read'                      => true,
            'upload_files'              => true,
            // Pleins pouvoirs sur les produits B2B
            'edit_produits'             => true,
            'edit_others_produits'      => true, // Peut voir/modifier les produits des pros
            'edit_published_produits'   => true, // Peut modifier des produits publiés
            'edit_private_produits'     => true, // Peut modifier des produits privés
            'publish_produits'          => true, // Peut valider les produits "pending"
            'read_private_produits'     => true,
            'delete_produits'           => true,
            'delete_others_produits'    => true,
            'delete_published_produits' => true, // Peut retirer des produits publiés
            'delete_private_produits'   => true, // Peut retirer des produits privés
        ];
        add_role(
            'moderateur_plateforme',
            'Équipe Interne (Modérateur)',
            $mod_caps
        );
        // Si le rôle existe déjà en BDD, on synchronise ses capacités
        $mod_role = get_role('moderateur_plateforme');
        if ($mod_role) {
            foreach ($mod_caps as $cap => $grant) {
                $mod_role->add_cap($cap, $grant);
            }
        }

        // D. On donne aussi tous les droits sur les 'produits' à l'Administrateur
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



// =========================================================================
    // 4. PEUPLEMENT DES TAXONOMIES (Lancé à l'activation)
    // =========================================================================
    /**
     * Crée automatiquement l'arborescence de base (Niveau 1 et 2) 
     * pour la taxonomie 'interet' si les termes n'existent pas encore.
     */
    public static function populateTaxonomies()
    {
        $arborescence = [
            'Gastronomie & Boissons' => [
                'Vins & Spiritueux', 'Épicerie fine', 'Expériences culinaires', 'Régimes & Éthique'
            ],
            'Sport & Aventure' => [
                'Sports collectifs', 'Plein air & Nature', 'Sports nautiques', 'Sensations fortes', 'Forme & Bien-être'
            ],
            'Bien-être & Beauté' => [
                'Soins & Spa', 'Cosmétiques', 'Développement personnel'
            ],
            'Culture & Divertissement' => [
                'Lecture', 'Musique', 'Pop Culture & Jeux', 'Art & Création'
            ],
            'Maison & Décoration' => [
                'Plantes & Jardin', 'Décoration', 'Bricolage & DIY'
            ],
            'Mode & Accessoires' => [
                'Bijoux & Horlogerie', 'Maroquinerie', 'Vêtements'
            ],
            'Tech & Geek' => [
                'Gadgets & Objets connectés', 'Informatique & Son'
            ]
        ];

        $taxonomie = 'interet';

        foreach ($arborescence as $univers => $categories) {
            $parent_term = term_exists($univers, $taxonomie);
            
            if ($parent_term === 0 || $parent_term === null) {
                $parent_term = wp_insert_term($univers, $taxonomie);
            }

            if (is_wp_error($parent_term)) {
                continue; 
            }

            $parent_id = (int) $parent_term['term_id'];

            foreach ($categories as $categorie) {
                $child_term = term_exists($categorie, $taxonomie, $parent_id);
                
                if ($child_term === 0 || $child_term === null) {
                    wp_insert_term($categorie, $taxonomie, ['parent' => $parent_id]);
                }
            }
        }
    }

    // =========================================================================
    // 5. FONCTION D'INSTALLATION GLOBALE
    // =========================================================================
    public static function install()
    {
        self::addRoles();
        self::populateTaxonomies();
    }

} // End cSetupPlugin

// (Les lignes commentées en dessous restent commentées, car l'activation se fait 
// désormais dans ton fichier principal moteur-cadeaux.php)

// =========================================================================
// INSTANCIATION ET HOOKS D'ACTIVATION
// =========================================================================

// On instancie la classe pour que les hooks 'init' soient pris en compte
//$oSetupConfig = new cSetupPlugin();

// On déclare le hook d'activation pour enregistrer les rôles une seule fois
//register_activation_hook(__FILE__, ['cSetupPlugin', 'addRoles']);

// Note : Si c'est un mu-plugin (qui n'a pas de bouton 'Activer'), 
// décommentez la ligne suivante temporairement, chargez une page, puis recommentez-la :
// cSetupPlugin::addRoles();

