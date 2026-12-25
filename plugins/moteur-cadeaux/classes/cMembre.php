<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    CLASSE MEMBRE B2C (Hérite de cUser)
// =
// ==========================================================

class cMembre extends cUser
{
    // ------------------------------------------------------
    // DATAs Spécifiques au Membre (issues de wp_usermeta)
    // ------------------------------------------------------
    private bool $_onboardingCompleted = false; // L'utilisateur a-t-il fini son 1er paramétrage ?
    private array $_budgetPreference = ['min' => 0, 'max' => 150]; // Fourchette de budget globale préférée [min, max]
    private array $_rappelsPreferences = ['j15' => true, 'j7' => true]; // Préférences de rappels email

    // ------------------------------------------------------
    // Données Mémoires (Cache d'instances)
    // ------------------------------------------------------
    private ?array $_proches = null; // Stockera un tableau d'objets 'cProche' une fois chargé

    // -------------------------------------------------------------------------------------------
    // Initialisation Surchargée
    // -------------------------------------------------------------------------------------------
    protected function getDatas() : void
    {
        // 1. On appelle l'initialisation de la classe Mère (Nom, Prénom, etc.)
        parent::getDatas();

        // 2. On charge les données spécifiques au Membre
        $this->_onboardingCompleted = filter_var($this->getUserMetaValue('_onboardingCompleted', false), FILTER_VALIDATE_BOOLEAN);

        // 3. Chargement du budget avec valeurs par défaut de 0 à 150€ et cast strict en int
        $defaultBudget = ['min' => 0, 'max' => 150];
        $budget = $this->getUserMetaValue('_budgetPreference', $defaultBudget);
        if (is_array($budget)) {
            $merged = array_merge($defaultBudget, $budget);
            $this->_budgetPreference = [
                'min' => max(0, (int) $merged['min']),
                'max' => max(0, (int) $merged['max']),
            ];
            if ($this->_budgetPreference['max'] < $this->_budgetPreference['min']) {
                $this->_budgetPreference['max'] = $this->_budgetPreference['min'];
            }
        } else {
            $this->_budgetPreference = $defaultBudget;
        }

        // 4. Chargement des préférences de rappels email
        $defaultRappels = ['j15' => true, 'j7' => true];
        $rappels = $this->getUserMetaValue('_rappelsPreferences', $defaultRappels);
        if (is_array($rappels)) {
            $mergedRappels = array_merge($defaultRappels, $rappels);
            $this->_rappelsPreferences = [
                'j15' => filter_var($mergedRappels['j15'], FILTER_VALIDATE_BOOLEAN),
                'j7'  => filter_var($mergedRappels['j7'], FILTER_VALIDATE_BOOLEAN),
            ];
        } else {
            $this->_rappelsPreferences = $defaultRappels;
        }
    }


    // =========================================================================
    // GETTERS & SETTERS (Spécifiques Membre)
    // =========================================================================

    // --- onboardingCompleted ---
    public function getOnboardingCompleted() : bool 
    { 
        return $this->_onboardingCompleted; 
    }
    
    public function setOnboardingCompleted(bool $p = false) : void 
    {
        if ($this->getOnboardingCompleted() !== $p) {
            $this->_onboardingCompleted = $p;
            $this->updateUserMeta('_onboardingCompleted', $this->_onboardingCompleted);
        }
    }

    // --- budgetPreference ---
    
    /**
     * Récupère la fourchette de budget du membre
     * @return array Tableau associatif ['min' => X, 'max' => Y]
     */
    public function getBudgetPreference() : array 
    { 
        return $this->_budgetPreference; 
    }

    /**
     * Met à jour le budget de référence du membre.
     * Modifié pour accepter deux entiers (min et max) afin de s'aligner 
     * parfaitement avec le formulaire AJAX du composant cViewProfilMembre.
     * 
     * @param int $min Le budget minimum
     * @param int $max Le budget maximum
     */
    public function setBudgetPreference(int $min, int $max) : void
    {
        // Garde-fous sur la cohérence de la fourchette de budget
        $min = max(0, $min);
        $max = max($min, $max);

        $clean = [
            'min' => $min,
            'max' => $max
        ];

        if ($this->getBudgetPreference() !== $clean) {
            $this->_budgetPreference = $clean;
            // On enregistre le tableau sérialisé dans une seule meta
            $this->updateUserMeta('_budgetPreference', $this->_budgetPreference);
        }
    }

    // --- rappelsPreferences ---

    /**
     * Récupère les préférences de rappels email (J-15 et J-7).
     * @return array{j15: bool, j7: bool}
     */
    public function getRappelsPreferences() : array
    {
        return $this->_rappelsPreferences;
    }

    /**
     * Met à jour les préférences de rappels email (J-15 et J-7).
     */
    public function setRappelsPreferences(bool $j15, bool $j7) : void
    {
        $clean = ['j15' => $j15, 'j7' => $j7];
        if ($this->_rappelsPreferences !== $clean) {
            $this->_rappelsPreferences = $clean;
            $this->updateUserMeta('_rappelsPreferences', $this->_rappelsPreferences);
        }
    }

    // =========================================================================
    // MÉTHODES MÉTIER
    // =========================================================================

    /**
     * Récupère tous les CPT "Proches" liés à ce membre.
     * @return array Tableau d'objets cProche
     */
    public function getMesProches() : array
    {
        // On évite de refaire la requête SQL si on a déjà chargé les proches en mémoire
        if ($this->_proches === null) {
            $this->_proches = []; 
            
            $args = [
                'post_type'      => 'proche',
                'author'         => $this->getID(),
                'posts_per_page' => -1,          // On récupère tout
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC'
            ];

            $query = new WP_Query($args);
            
            if ($query->have_posts()) {
                foreach($query->posts as $post) { 
                    // On instancie un objet cProche pour chaque résultat trouvé
                    $this->_proches[] = new cProche(['ID' => $post->ID]); 
                }
            }
        }
        
        return $this->_proches;
    }

    /**
     * Crée l'utilisateur en base de données, lui assigne le rôle B2C
     * et initialise ses métadonnées.
     * 
     * @param array $args Tableau contenant email, password, prenom, nom, etc.
     * @return int|WP_Error Retourne l'ID du nouvel utilisateur ou un objet d'erreur WP
     */
    public static function createMembre(array $args)
    {
        // 1. Nettoyage et vérification de l'email
        $email = sanitize_email($args['email'] ?? '');
        if (empty($email) || !is_email($email)) {
            return new WP_Error('invalid_email', 'L\'adresse email fournie est invalide.');
        }
        if (email_exists($email) || username_exists($email)) {
            return new WP_Error('email_exists', 'Un compte existe déjà avec cette adresse email.');
        }

        // 2. Sécurisation du mot de passe
        $password = $args['password'] ?? wp_generate_password(12, true);
        if (empty($password)) {
            return new WP_Error('empty_password', 'Le mot de passe est obligatoire.');
        }

        // 3. Création native de l'utilisateur WordPress (l'email sert d'identifiant)
        $user_id = wp_create_user($email, $password, $email);

        if (is_wp_error($user_id)) {
            return $user_id; // On retourne l'erreur native si wp_create_user échoue
        }

        // 4. Assignation du rôle de Membre (B2C)
        $user = new WP_User($user_id);
        $user->set_role('membre_b2c');

        // 5. Hydratation des métadonnées via l'instanciation de notre propre classe
        $oMembre = new self(['ID' => $user_id]);
        
        if (!empty($args['prenom'])) {
            $oMembre->setFirstName($args['prenom']);
        }
        if (!empty($args['nom'])) {
            $oMembre->setLastName($args['nom']);
        }
        if (!empty($args['telephone'])) {
            $oMembre->setPhone($args['telephone']);
        }
        
        // Adaptation pour utiliser la nouvelle signature de setBudgetPreference(int, int)
        if (isset($args['budget']) && is_array($args['budget'])) {
            $min = isset($args['budget']['min']) ? (int)$args['budget']['min'] : 0;
            $max = isset($args['budget']['max']) ? (int)$args['budget']['max'] : 150;
            $oMembre->setBudgetPreference($min, $max);
        }

        // On marque le premier paramétrage comme terminé
        $oMembre->setOnboardingCompleted(true);

        return $user_id;
    }

} // End cMembre