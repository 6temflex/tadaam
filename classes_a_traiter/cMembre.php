<?php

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
    private $_onboardingCompleted; // (bool) L'utilisateur a-t-il fini son 1er paramétrage ?
    private $_budgetPreference;    // (array) Fourchette de budget globale préférée [min, max]
    
    // ------------------------------------------------------
    // Données Mémoires (Cache d'instances)
    // ------------------------------------------------------
    private $_proches = null; // Stockera un tableau d'objets 'cProche' une fois chargé

    // -------------------------------------------------------------------------------------------
    // Initialisation Surchargée
    // -------------------------------------------------------------------------------------------
    protected function getDatas()
    {
        // 1. On appelle l'initialisation de la classe Mère (Nom, Prénom, etc.)
        parent::getDatas();

        // 2. On charge les données spécifiques au Membre
        $this->_onboardingCompleted = filter_var($this->getUserMetaValue('_onboardingCompleted', false), FILTER_VALIDATE_BOOLEAN);
        
        $defaultBudget = ['min' => 0, 'max' => 100];
        $budget = $this->getUserMetaValue('_budgetPreference', $defaultBudget);
        $this->_budgetPreference = is_array($budget) ? array_merge($defaultBudget, $budget) : $defaultBudget;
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
    public function getBudgetPreference() : array 
    { 
        return $this->_budgetPreference; 
    }
    public function setBudgetPreference(array $p = []) : void 
    {
        $clean = [
            'min' => isset($p['min']) ? (int)$p['min'] : 0,
            'max' => isset($p['max']) ? (int)$p['max'] : 100
        ];
        
        if ($this->getBudgetPreference() !== $clean) {
            $this->_budgetPreference = $clean;
            $this->updateUserMeta('_budgetPreference', $this->_budgetPreference);
        }
    }

    // =========================================================================
    // MÉTHODES MÉTIER (À coder plus tard)
    // =========================================================================

    /**
     * Récupère tous les CPT "Proches" liés à ce membre.
     * @return array Tableau d'objets cProche
     */
    public function getMesProches() : array
    {
        // Si le cache est vide, on fait la WP_Query pour chercher les CPT 'proche' 
        // dont l'author est $this->getID()
        if ($this->_proches === null) {
            $this->_proches = []; 
            // TODO: Logique WP_Query ici
            // $query = new WP_Query(['author' => $this->getID(), 'post_type' => 'proche']);
            // foreach($query->posts as $p) { $this->_proches[] = new cProche(['ID' => $p->ID]); }
        }
        
        return $this->_proches;
    }

    /**
     * Crée l'utilisateur en base de données.
     * C'est une méthode statique équivalente au "create()" de ton modèle cMission.
     */
    public static function createMembre(array $args)
    {
        // TODO: Vérifier les données
        // TODO: wp_insert_user()
        // TODO: Assigner le rôle "membre_b2c" via $user->add_role()
        // TODO: Mettre à jour les métas (Prénom, etc.)
        // return nouvel ID;
    }

} // End cMembre