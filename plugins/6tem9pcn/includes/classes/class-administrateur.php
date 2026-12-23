<?php

// ==========================================================
// =
// =
// =	CLASSE QUI VA GERER LES MISSIONS
// =
// =
// ==========================================================
// fonctions
// ----------------
// 
//
// ----------------
// 
// 


class cAdministrateur 
{
    private $_wpUserID;
    private $_user;

    public function __construct(int $wpUserID) 
    {
        $this->_wpUserID = $wpUserID;
        $this->_user = get_userdata($wpUserID);
    }

   
    // --- Accès aux infos de base ---

    public function getNomComplet(): string 
    {
        return ($this->_user->first_name . ' ' . $this->_user->last_name) ?: 'Administrateur';
    }

    public function getEmail(): string 
    {
        return $this->_user->user_email;
    }

    public function estAdmin(): bool 
    {
        return user_can($this->_wpUserID, 'manage_options');
    }
    // --------------------------------------------------------------------------------
    // 
    // --- Fonctions métier utiles pour l'admin ---
    // 
    // --------------------------------------------------------------------------------
    /**
     * Retourne le nombre d'émissaires en attente (pratique pour ton menu admin)
     */
    public function getNombreEmissairesEnAttente(): int 
    {
        $args = [
            'post_type'  => CPT_Client::fGetSlug(),
            'meta_query' => [['key' => 'emissaire_status', 'value' => 'en_attente']],
            'fields'     => 'ids' // On ne veut que les IDs pour aller plus vite
        ];
        $query = new WP_Query($args);
        return $query->found_posts;
    }

    // --------------------------------------------------------------------------------
    /**
     * Log une action effectuée par l'admin (très utile pour la sécurité/audit)
     */
    // --------------------------------------------------------------------------------
    public function logAction(string $message): void 
    {
        error_log('[MARKET-ADMIN] ' . $this->getNomComplet() . ' : ' . $message);
    }
    
    // --------------------------------------------------------------------------------
    /**
     * Valide le profil d'un émissaire
     * @param int $clientID L'ID du post CPT Client
     * @return bool
     */
    // --------------------------------------------------------------------------------
    public function validerEmissaire(int $clientID): bool 
    {
        // Sécurité : on s'assure que l'instance courante a les droits
        if (!$this->estAdmin()) return false;
        
        $client = new cClient(['ID' => $clientID]);
        // Mise à jour du statut en base de données
        $client->setEmissaireStatus('valide');
        // 2. Ajout de la trace d'audit (proprement via la classe cClient)
        $client->addAuditValidation($this->_wpUserID, 'validation_emissaire');

        // Ajout d'une trace dans l'historique du client
        $client = new cClient(['postID' => $clientID]);
        $client->addInfoHistorique('Profil validé par admin ID: ' . $this->_wpUserID, 'system', 'admin');

        return true;
    }

    // --------------------------------------------------------------------------------
    /**
     * Refuse le profil d'un émissaire
     * @param int $clientID L'ID du post CPT Client
     * @return bool
     */
    // --------------------------------------------------------------------------------
    public function refuserEmissaire(int $clientID): bool 
    {
        if (!$this->estAdmin()) return false;

        update_post_meta($clientID, 'emissaire_status', 'refuse');
        
        $client = new cClient(['postID' => $clientID]);
        $client->addInfoHistorique('Profil émissaire refusé par l\'administrateur. Documents non conformes.', 'system', 'admin');

        return true;
    }


    // --------------------------------------------------------------------------------
    /**
     * Suspend ou réactive un utilisateur (Client ou Émissaire)
     * @param int $user_id
     * @param bool $suspendre True pour suspendre, False pour réactiver
     * @return bool
     */
    // --------------------------------------------------------------------------------
    public function toggleUserSuspension(int $user_id, bool $suspendre): bool
    {
        // Vérification des droits
        if (!$this->estAdmin()) return false;

        // On instancie le client à partir de son ID utilisateur WP
        $client = new cClient(['wpUserID' => $user_id]);
        
        if ($client->ID() <= 0) return false;

        // Utilisation du setter propre
        $client->setSuspendu($suspendre);

        return true;
    }






}






