<?php

// ==========================================================
// =
// =
// =	CLASSE QUI VA GERER LES Clients
// =
// =
// ==========================================================

class cClient
{
    // ===========================================================================================
    // 1. ATTRIBUTS PRINCIPAUX (Privés pour l'encapsulation)
    // ===========================================================================================
    private $_ID;            // (int) ID du Custom Post Type "Client"
    private $_userID;        // (int) ID du compte WordPress lié (wp_users)
    private $_post;          // (WP_Post) L'objet post complet
    private $_custom;        // (array) Tableau contenant toutes les post_metas

    private $_commentaires;  // (string) Contenu principal du post (post_content)
    private $_permalink;     // (string) URL du profil client
    private $_logo;          // (string) Thumbnail HTML du profil

    // ===========================================================================================
    // 2. DATAs d'Identité et d'Entreprise
    // ===========================================================================================
    private $_prenom;        // (string)
    private $_nom;           // (string)
    private $_societe;       // (string)
    private $_tvaIntracom;   // (string)
    private $_siret;         // (string)
    private $_email;         // (string)
    private $_tel;           // (string)
    
    // Harmonisation avec cMission : Adresse sous forme de tableau
    private $_address;       // (array) [STREET, CP, CITY, COUNTRY]

    // Géolocalisation
    private $_lat;           // (float) Latitude
    private $_lng;           // (float) Longitude

    // ===========================================================================================
    // 3. DATAs Personnelles & Préférences
    // ===========================================================================================
    private $_ddn;               // (timestamp) Date de naissance
    private $_date_admission;    // (timestamp) Date d'inscription / admission
    private $_sexe;              // (string)
    private $_langue;            // (string)
    
    // Autorisations de contact (Typées en booléen)
    private $_smsAutorise;       // (bool)
    private $_appelAutorise;     // (bool)
    private $_whatsappAutorise;  // (bool)
    private $_emailAutorise;     // (bool)
    private $_appAutorise;       // (bool) Notifications Push App
    private $_rayonRecherche;    // (int) Distance max en km

    private $_doNotDisturb;  // (bool) Mode Ne pas déranger
    private $_maxParcelSize; // (string) light, medium, heavy, extra

    private $_typeClient;        // (string) Slug de la taxonomie ou meta

    /**
     * Statut de l'émissaire (ex: "en_attente", "valide", "refuse" ou vide)
     * @var string
     */
    private $_emissaire_status = "";
    // Nouveaux attributs Émissaire    
    private $_bio = '';
    private $_vehicleType = '';
    private $_missionsCompleted = 0;
    private $_punctualityScore = 100; // 100% par défaut

    private $_audit_validation = [];
    private $_emissaire_remarques_validation = "";

    // ===========================================================================================
    // 4. DATAs Techniques & Traçabilité
    // ===========================================================================================
    private $_dateCreation;
    private $_tabDocuments;      // (array) Tableau sérialisé des documents (identite, assurance, etc.)
    private $_last_update;       // (timestamp) Date de dernière modification
    private $_last_update_by;    // (int) User ID ayant fait la modif

    private WP_User $_o_User;    // Objet utilisateur WP natif
    private $_user_meta;         // Metas WP natives de l'utilisateur




    protected $_isSuspendu;

    // -------------------------------------------------
    // constructeur
    // -------------------------------------------------
    function __construct($args = "" , int $pUserID = 0) 
    {
        $this->_ID = 0;
        if (empty($args)) return;

        if ( isset($args['post']) && !empty($args['post']) )
        {
            $this->_post = $args['post'];
        }
        else
        {
            if ( isset($args['ID']) && !empty($args['ID']) )
            {
                $this->_post = get_post($args['ID']);
            }
            else
            {
                if ( isset($args['wpUserID']) && !empty($args['wpUserID']) )
                {
                    $args = array( 
                      'post_type' => CPT_Client::fGetSlug(), 
                      'ignore_sticky_posts' => 1, 
                      'posts_per_page'      => 1, 
                      'meta_key' => 'userID', 
                      'meta_value' => $args['wpUserID'], 
                      'meta_compare' => '=' 
                    );

                    $postlist = get_posts( $args );
                    if (!empty($postlist)) {
                        $this->_post = $postlist[0];
                    }
                }
                else return;
            }
        }

        if (isset($this->_post) && isset($this->_post->ID)) 
        {
            $this->_ID = $this->_post->ID;
            $this->initDatas();
        }
        else $this->_ID = 0;
    }

    // -------------------------------------------------------------------------------------------
    // METHODE PRIVEE : Helper pour lire les metas en toute sécurité
    // -------------------------------------------------------------------------------------------
    private function getMetaValue(string $key, $default = "") 
    {
        if (isset($this->_custom[$key]) && isset($this->_custom[$key][0])) 
        {
            return $this->_custom[$key][0];
        }
        return $default;
    }

    // -------------------------------------------------
    // INIT DATAs
    // -------------------------------------------------
    public function initDatas()
    {
        $this->_custom = get_post_custom($this->_ID);

        $this->_commentaires = $this->_post->post_content;
        $this->_permalink    = get_permalink($this->_ID);
        $this->_logo         = get_the_post_thumbnail($this->_ID, 'thumbnail');

        $this->_userID       = (int)$this->getMetaValue("userID", 0);
        if ($this->_userID > 0) {
            $this->_o_User   = new WP_User($this->_userID);
            $this->_user_meta = get_user_meta($this->_userID);
        }

        $this->_nom          = $this->getMetaValue("nom");
        $this->_prenom       = $this->getMetaValue("prenom");        
        $this->_societe      = $this->getMetaValue("societe"); 
        $this->_siret        = $this->getMetaValue("siret"); 
        $this->_tvaIntracom  = $this->getMetaValue("tvaIntracom"); 
        $this->_email        = $this->getMetaValue("email");         
        $this->_tel          = $this->getMetaValue("tel");     

        $this->_address = [
            'STREET'  => $this->getMetaValue("rue"),
            'CP'      => $this->getMetaValue("cp"),
            'CITY'    => $this->getMetaValue("ville"),
            'COUNTRY' => $this->getMetaValue("pays", "France") 
        ];

        $this->_lat = (float)$this->getMetaValue("lat", 0.0);
        $this->_lng = (float)$this->getMetaValue("lng", 0.0);

        $this->_ddn              = (int)$this->getMetaValue("ddn", 0);     
        $this->_date_admission   = (int)$this->getMetaValue("date_admission", 0);     
        $this->_sexe             = $this->getMetaValue("sexe"); 
        $this->_typeClient       = $this->getMetaValue("typeClient"); 
        $this->_langue           = $this->getMetaValue("langue"); 

        $this->_smsAutorise      = filter_var($this->getMetaValue("smsAutorise", false), FILTER_VALIDATE_BOOLEAN);     
        $this->_appelAutorise    = filter_var($this->getMetaValue("appelAutorise", false), FILTER_VALIDATE_BOOLEAN);     
        $this->_whatsappAutorise = filter_var($this->getMetaValue("whatsappAutorise", false), FILTER_VALIDATE_BOOLEAN);     
        $this->_emailAutorise    = filter_var($this->getMetaValue("emailAutorise", false), FILTER_VALIDATE_BOOLEAN);  
        $this->_appAutorise      = filter_var($this->getMetaValue("appAutorise", true), FILTER_VALIDATE_BOOLEAN); 
        $this->_rayonRecherche   = (int)$this->getMetaValue("rayonRecherche", 20);  

        $this->_doNotDisturb  = filter_var($this->getMetaValue("doNotDisturb", false), FILTER_VALIDATE_BOOLEAN); 
        $this->_maxParcelSize = $this->getMetaValue("maxParcelSize", "extra"); 

        $docsRaw = $this->getMetaValue("tabDocuments");
        $this->_tabDocuments = !empty($docsRaw) ? unserialize($docsRaw) : [];
        if (empty($this->_tabDocuments) || !is_array($this->_tabDocuments)) {
            $this->_tabDocuments = ["identite" => "", "assurance" => "", "responsabilite" => "", "kbis" => ""];  
        }

        // Récupération du statut émissaire (retourne une chaîne vide si non défini)
        $this->_emissaire_status = $this->getMetaValue("emissaire_status", "");

        $this->_bio               = sanitize_textarea_field($this->getMetaValue("emissaire_bio", ""));
        $this->_vehicleType       = sanitize_text_field($this->getMetaValue("emissaire_vehicle", ""));
        $this->_missionsCompleted = (int) $this->getMetaValue("emissaire_missions_count", 0);
        $this->_punctualityScore  = (int) $this->getMetaValue("emissaire_punctuality", 100);

        $this->_audit_validation = $this->getMetaValue("audit_validation", []);
        $this->_emissaire_remarques_validation = $this->getMetaValue("emissaire_remarques_validation", "");
        
        $this->_dateCreation     = (int)$this->getMetaValue("dateCreation", 0);
        $this->_last_update      = (int)$this->getMetaValue("last_update", 0);
        $this->_last_update_by   = (int)$this->getMetaValue("last_update_by", 0);

        $this->_isSuspendu = ($this->getMetaValue("isSuspendu", "non") === "oui");

    } 

    /**
     * Met à jour une méta-donnée si la valeur est différente de la valeur actuelle
     */
    private function updateMeta(string $key, $newValue) : bool
    {
        // On récupère la valeur brute sans que WordPress ne tente de déserialiser automatiquement
        // (en passant 'false' en 3ème argument)
        $oldValueBrute = get_post_meta($this->_ID, $key, false);
        $oldValue = !empty($oldValueBrute) ? $oldValueBrute[0] : '';

        // Si on compare des chaînes (cas des données sérialisées), on utilise une comparaison simple
        if ($oldValue !== $newValue) {
            return (bool)update_post_meta($this->_ID, $key, $newValue);
        }
        
        return false;
    }

    // -------------------------------------------------------------------------------------------
    // GET PROPERTIES
    // -------------------------------------------------------------------------------------------
    public function ID()  : int                      { return $this->_ID;         }
    public function custom()  : array                { return $this->_custom;     }
    public function getCustom() : array 
    { 
        return is_array($this->_custom) ? $this->_custom : []; 
    }
    public function getPermalink() : string 
    { 
        return (string)$this->_permalink; 
    }

    public function getUserID() : int 
    { 
        return (int)$this->_userID; 
    }

    public function getLat() : float 
    { 
        return (float)$this->_lat; 
    }

    public function getLng() : float 
    { 
        return (float)$this->_lng; 
    }

    public function setLat(float $lat) : void 
    {
        $this->_lat = $lat;
        $this->updateMeta("lat", $this->_lat);
    }

    public function setLng(float $lng) : void 
    {
        $this->_lng = $lng;
        $this->updateMeta("lng", $this->_lng);
    }

    public function getPrenom() : string 
    { 
        return (string)$this->_prenom; 
    }

    public function getNom() : string 
    { 
        return (string)$this->_nom; 
    }

    public function getPrenomNom() : string 
    { 
        return trim($this->getPrenom() . ' ' . $this->getNom());
    }

    public function getSociete() : string 
    { 
        return (string)$this->_societe; 
    }

    public function getTvaIntracom() : string 
    { 
        return (string)$this->_tvaIntracom; 
    }

    public function getSiret() : string 
    { 
        return (string)$this->_siret; 
    }

    public function getEmail() : string 
    { 
        return (string)$this->_email; 
    }

    public function getTelephone() : string 
    { 
        return (string)$this->_tel; 
    }

    public function getAddress() : array 
    {
        return is_array($this->_address) ? $this->_address : ['STREET' => '', 'CP' => '', 'CITY' => '', 'COUNTRY' => 'France'];    
    }

    public function getRue() : string 
    { 
        $addr = $this->getAddress();
        return (string)$addr['STREET']; 
    }

    public function getCP() : string 
    { 
        $addr = $this->getAddress();
        return (string)$addr['CP']; 
    }

    public function getVille() : string 
    { 
        $addr = $this->getAddress();
        return (string)$addr['CITY']; 
    }

    public function getPays() : string 
    { 
        $addr = $this->getAddress();
        return (string)$addr['COUNTRY']; 
    }

    public function getAdresseFormatee() : string 
    { 
        return trim($this->getRue() . ' ' . $this->getCP() . ' ' . $this->getVille() . ' ' . $this->getPays()); 
    }

    public function getDDN() : int 
    { 
        return (int)$this->_ddn; 
    }

    public function getAge(string $unit = '') : string 
    { 
        if ($this->getDDN() <= 0) return "";
        return function_exists('age') ? age($this->getDDN()) . $unit : ""; 
    }

    public function getSexe() : string 
    { 
        return (string)$this->_sexe; 
    }

    public function getMadameMonsieur() : string 
    { 
        return ($this->getSexe() === 'Femme') ? "Madame" : "Monsieur"; 
    }

    public function getLanguePreferee() : string 
    { 
        return (string)$this->_langue; 
    }

    public function getTypeClient() : string 
    { 
        return (string)$this->_typeClient; 
    }

    public function getCommentaires() : string 
    { 
        return (string)$this->_commentaires; 
    }

    public function getTabDocuments() : array 
    {
        return is_array($this->_tabDocuments) ? $this->_tabDocuments : [];
    }

    public function getMembreDepuis(string $format = 'd-m-Y H:i:s') : string 
    {
        if ((int)$this->_dateCreation <= 0) {
            return "Non défini";
        }
        
        $date = new DateTime();
        $date->setTimestamp((int)$this->_dateCreation);
        if (isset($this->_timezone)) {
            $date->setTimezone($this->_timezone);
        }
        return $date->format($format);
    }

    public function isEmailAutorise() : bool 
    { 
        return (bool)$this->_emailAutorise; 
    }

    public function isSMSAutorise() : bool 
    { 
        return (bool)$this->_smsAutorise; 
    }

    public function isAppelAutorise() : bool 
    { 
        return (bool)$this->_appelAutorise; 
    }

    public function isWhatsappAutorise() : bool 
    { 
        return (bool)$this->_whatsappAutorise; 
    }

    public function isAppAutorise() : bool 
    { 
        return (bool)$this->_appAutorise; 
    }

    public function setAppAutorise(bool $status) : void 
    {
        $this->_appAutorise = $status;
        $this->updateMeta("appAutorise", $this->_appAutorise ? 'true' : 'false');
    }

    public function getRayonRecherche() : int 
    { 
        return (int)$this->_rayonRecherche; 
    }

    public function setRayonRecherche(int $radius) : void 
    {
        $this->_rayonRecherche = $radius;
        $this->updateMeta("rayonRecherche", $this->_rayonRecherche);
    }

    /**
     * Retourne la présentation / biographie de l'émissaire
     */
    public function getBio() {
        return $this->_bio;
    }

    /**
     * Met à jour la présentation de l'émissaire
     * CORRECTION : Utilisation de updateMeta pour stocker dans le CPT
     */
    public function setBio($val) {
        $this->_bio = sanitize_textarea_field($val);
        $this->updateMeta("emissaire_bio", $this->_bio);
    }

    /**
     * Retourne le type de véhicule utilisé
     */
    public function getVehicleType() {
        return $this->_vehicleType;
    }

    /**
     * Met à jour le type de véhicule
     * CORRECTION : Utilisation de updateMeta pour stocker dans le CPT
     */
    public function setVehicleType($val) {
        $this->_vehicleType = sanitize_text_field($val);
        $this->updateMeta("emissaire_vehicle", $this->_vehicleType);
    }

    public function getMissionsCompleted() {
        return $this->_missionsCompleted;
    }

    public function getPunctualityScore() {
        return $this->_punctualityScore;
    }

    /**
     * Récupère le statut actuel de l'émissaire
     * @return string
     */
    public function getEmissaireStatus(): string 
    {
        return $this->_emissaire_status;
    }

    /**
     * Met à jour le statut de l'émissaire en mémoire et en base de données
     * @param string $status Le nouveau statut ("en_attente", "valide", "refuse")
     * @return void
     */
    public function setEmissaireStatus(string $status): void 
    {
        // Mise à jour de l'attribut de l'instance
        $this->_emissaire_status = $status;
        
        // Sauvegarde sécurisée en base de données via la méthode de la classe
        $this->updateMeta("emissaire_status", $status);
    }

    /**
     * Getter pour l'audit
     */
    public function getAuditValidation(): array {
        if (!is_array($this->_audit_validation)) $this->_audit_validation = [];
        return $this->_audit_validation;
    }
    /**
     * Setter qui ajoute une entrée à l'audit et sauvegarde en base
     */
    public function addAuditValidation(int $adminID, string $action): void {
        $entry = [
            'date'     => current_time('mysql'), // Timestamp WordPress
            'admin_id' => $adminID,
            'action'   => $action
        ];
        
        $this->_audit_validation[] = $entry;
        $this->updateMeta("audit_validation", $this->_audit_validation);
    }

    /**
     * Retourne les remarques de validation de l'administrateur
     * @return string
     */
    public function getEmissaireRemarquesValidation(): string 
    {
        return $this->_emissaire_remarques_validation;
    }

    /**
     * Met à jour les remarques de validation en mémoire et en base
     * @param string $remarques
     * @return void
     */
    public function setEmissaireRemarquesValidation(string $remarques): void 
    {
        $this->_emissaire_remarques_validation = sanitize_textarea_field($remarques);
        $this->updateMeta("emissaire_remarques_validation", $this->_emissaire_remarques_validation);
    }




    // ===========================================================================================
    // SETTERS (Écriture des données avec assainissement et optimisation SQL)
    // ===========================================================================================

    public function setUserID(int $userID) : void 
    {
        $this->_userID = $userID;
        $this->updateMeta("userID", $this->_userID);
    }

    public function setPrenom(string $prenom) : void 
    {
        $this->_prenom = sanitize_text_field($prenom);
        $this->updateMeta("prenom", $this->_prenom);
    }

    public function setNom(string $nom) : void 
    {
        $this->_nom = sanitize_text_field($nom);
        $this->updateMeta("nom", $this->_nom);
    }

    public function setSociete(string $societe) : void 
    {
        $this->_societe = sanitize_text_field($societe);
        $this->updateMeta("societe", $this->_societe);
    }

    public function setTvaIntracom(string $tva) : void 
    {
        $this->_tvaIntracom = sanitize_text_field($tva);
        $this->updateMeta("tvaIntracom", $this->_tvaIntracom);
    }

    public function setSiret(string $siret) : void 
    {
        $this->_siret = sanitize_text_field($siret);
        $this->updateMeta("siret", $this->_siret);
    }

    public function setEmail(string $email) : void 
    {
        $this->_email = sanitize_email($email);
        $this->updateMeta("email", $this->_email);
    }

    public function setTelephone(string $tel) : void 
    {
        $this->_tel = sanitize_text_field($tel);
        $this->updateMeta("tel", $this->_tel);
    }

    public function setAddress(array $address) : void 
    {
        $default = ['STREET' => '', 'CP' => '', 'CITY' => '', 'COUNTRY' => 'France'];
        $cleanAddress = array_merge($default, $address);

        $cleanAddress['STREET']  = sanitize_text_field($cleanAddress['STREET']);
        $cleanAddress['CP']      = sanitize_text_field($cleanAddress['CP']);
        $cleanAddress['CITY']    = sanitize_text_field($cleanAddress['CITY']);
        $cleanAddress['COUNTRY'] = sanitize_text_field($cleanAddress['COUNTRY']);

        $this->_address = $cleanAddress;

        $this->updateMeta("rue", $this->_address['STREET']);
        $this->updateMeta("cp", $this->_address['CP']);
        $this->updateMeta("ville", $this->_address['CITY']);
        $this->updateMeta("pays", $this->_address['COUNTRY']);
    }

    public function setDDN(int $timestamp) : void 
    {
        $this->_ddn = $timestamp;
        $this->updateMeta("ddn", $this->_ddn);
    }

    public function setDateAdmission(int $timestamp) : void 
    {
        $this->_date_admission = $timestamp;
        $this->updateMeta("date_admission", $this->_date_admission);
    }

    public function setSexe(string $sexe) : void 
    {
        $this->_sexe = sanitize_text_field($sexe);
        $this->updateMeta("sexe", $this->_sexe);
    }

    public function setLanguePreferee(string $langue) : void 
    {
        $this->_langue = sanitize_text_field($langue);
        $this->updateMeta("langue", $this->_langue);
    }

    public function setTypeClient(string $type) : void 
    {
        $this->_typeClient = sanitize_text_field($type);
        $this->updateMeta("typeClient", $this->_typeClient);
    }

    public function setCommentaires(string $commentaires) : void 
    {
        $this->_commentaires = wp_kses_post($commentaires);
        
        if ($this->_post->post_content !== $this->_commentaires) {
            wp_update_post([
                'ID'           => $this->_ID,
                'post_content' => $this->_commentaires
            ]);
        }
    }

    public function setTabDocuments(array $documents) : void 
    {
        $this->_tabDocuments = $documents;
        $this->updateMeta("tabDocuments", serialize($this->_tabDocuments));
    }

    public function setEmailAutorise(bool $status) : void 
    {
        $this->_emailAutorise = $status;
        $this->updateMeta("emailAutorise", $this->_emailAutorise ? 'true' : 'false');
    }

    public function setSMSAutorise(bool $status) : void 
    {
        $this->_smsAutorise = $status;
        $this->updateMeta("smsAutorise", $this->_smsAutorise ? 'true' : 'false');
    }

    public function setAppelAutorise(bool $status) : void 
    {
        $this->_appelAutorise = $status;
        $this->updateMeta("appelAutorise", $this->_appelAutorise ? 'true' : 'false');
    }

    public function setWhatsappAutorise(bool $status) : void 
    {
        $this->_whatsappAutorise = $status;
        $this->updateMeta("whatsappAutorise", $this->_whatsappAutorise ? 'true' : 'false');
    }

    public function isDoNotDisturb() : bool 
    { 
        return (bool)$this->_doNotDisturb; 
    }

    public function setDoNotDisturb(bool $status) : void 
    {
        $this->_doNotDisturb = $status;
        $this->updateMeta("doNotDisturb", $this->_doNotDisturb ? 'true' : 'false');
    }

    public function getMaxParcelSize() : string 
    { 
        return (string)$this->_maxParcelSize; 
    }

    public function setMaxParcelSize(string $size) : void 
    {
        $allowed_sizes = ['light', 'medium', 'heavy', 'extra'];
        $this->_maxParcelSize = in_array($size, $allowed_sizes) ? $size : 'extra';
        $this->updateMeta("maxParcelSize", $this->_maxParcelSize);
    }

    public  function get_taxonomies_slug( $tax_name = 'type-client' ) 
    {
        $terms = wp_get_post_terms( $this->ID, $tax_name, array( "fields" => "slugs" ) );
        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) 
        {
            $term_array = array();
            foreach ( $terms as $term ) 
            {
                $term_array[] = $term;
            }
            $this->typeClient = $term_array;
        }
        else $this->typeClient = '';
        return;
    }

    public function getAllDocuments()
    {
        if (!is_array($this->_tabDocuments)) 
        {
            return "";
        }    
        return $this->_tabDocuments;
    } 

    public function getDocumentOne($which = "identite")
    {
        // On retourne la structure complète si elle existe, ou null
        if (is_array($this->_tabDocuments) && array_key_exists($which, $this->_tabDocuments)) {
            return $this->_tabDocuments[$which];
        }
        return null; // Plus propre que de retourner ""
    }

    public function setDocumentOne($which = "identite", $pValue = "")
    {
        $date = new DateTimeImmutable();
        
        // Initialisation si nécessaire
        if (!is_array($this->_tabDocuments)) {
            $this->_tabDocuments = ["identite" => "", "assurance" => "", "responsabilite" => "", "kbis" => ""];
        }

        // Mise à jour de l'objet en mémoire
        $this->_tabDocuments[$which] = ["url" => $pValue, "timestamp" => $date->getTimestamp()];

        // Mise à jour en base via ta méthode de classe sécurisée
        // Note : serialize() est appelé automatiquement par WordPress si on passe un tableau, 
        // mais pour être cohérent avec ton historique, on garde la logique.
        //$this->updateMeta("tabDocuments", serialize($this->_tabDocuments));
        update_post_meta($this->ID(), "tabDocuments", $this->_tabDocuments);

        // --- NOUVEAU LOGIQUE DE STATUT ---
        // Si le client n'est pas déjà validé, le fait d'ajouter un document le passe en attente
        $current_status = get_post_meta($this->ID(), 'emissaire_status', true);
        if ($this->getEmissaireStatus() !== 'valide') 
        {
            $this->setEmissaireStatus('en_attente');
        }

        $this->addInfoHistorique(
            'Ajout d\'un document (' . $which . ') : <a href="' . $pValue . '" target="_blank">(voir le document)</a>',
            "document",
            "client"
        );

        return true; // Confirmation de succès
    }

    public function isOneDocumentManquant()
    {
        $manquant = [];
        if ( !is_array( $this->getDocumentOne('assurance') ))       $manquant[] = "assurance";
        if ( !is_array( $this->getDocumentOne('responsabilite') ))  $manquant[] = "responsabilite";
        if ( !is_array( $this->getDocumentOne('identite') ))        $manquant[] = "identite";
        return $manquant;
    }

    /**
     * Vérifie si le compte du client/émissaire est suspendu
     */
    public function isSuspendu() : bool 
    {
        return $this->_isSuspendu;
    }

    /**
     * Définit l'état de suspension du compte
     */
    public function setSuspendu(bool $etat) : void 
    {
        $this->_isSuspendu = $etat;
        $valeur_meta = $etat ? "oui" : "non";
        $this->updateMeta("isSuspendu", $valeur_meta);
    }
    /**
     * Vérifie si le client est suspendu et redirige/affiche un message si besoin.
     */
    public function checkSuspension() : void 
    {
        if ($this->isSuspendu()) {
            printf(
                '<div style="text-align:center; padding:50px; font-family:sans-serif;">
                    <h1>Compte restreint</h1>
                    <p>Votre compte a été temporairement suspendu par l\'administration JFA.</p>
                    <p>Si vous pensez qu\'il s\'agit d\'une erreur, veuillez <strong>nous contacter via le support</strong>.</p>
                    <a href="mailto:support@jaifailliattendre.com" style="background:#8A1538; color:#fff; padding:10px 20px; text-decoration:none; border-radius:5px;">Contacter le support</a>
                </div>'
            );
            die();
        }
    }
    
    // ================================================================
    //
    //
    //
    //
    // ================================================================    
    public static function create(array $args, int $pUserID = 0)
    {
        if (empty($args)) {
            return -1;
        }

        if ($pUserID <= 0) {
            $pUserID = get_current_user_id();
        }

        $now = time();

        $userID      = isset($args['user_id']) ? (int)$args['user_id'] : (isset($args['userID']) ? (int)$args['userID'] : 0);
        $nom         = isset($args['nom']) ? sanitize_text_field($args['nom']) : '';
        $prenom      = isset($args['prenom']) ? sanitize_text_field($args['prenom']) : '';
        $email       = isset($args['email']) ? sanitize_email($args['email']) : '';
        $tel         = isset($args['tel']) || isset($args['telephone']) ? sanitize_text_field($args['tel'] ?? $args['telephone']) : '';
        $societe     = isset($args['societe']) ? sanitize_text_field($args['societe']) : '';
        $tvaIntracom = isset($args['tvaIntracom']) ? sanitize_text_field($args['tvaIntracom']) : '';
        $siret       = isset($args['siret']) ? sanitize_text_field($args['siret']) : '';

        $ddn         = isset($args['ddn']) ? (int)$args['ddn'] : 0;
        $sexe        = isset($args['sexe']) ? sanitize_text_field($args['sexe']) : '';
        $langue      = isset($args['langue']) ? sanitize_text_field($args['langue']) : '';
        $commentaires= isset($args['clientCommentaires']) ? wp_kses_post($args['clientCommentaires']) : '';

        $rue         = isset($args['adressDelivery']['STREET']) ? sanitize_text_field($args['adressDelivery']['STREET']) : (isset($args['rue']) ? sanitize_text_field($args['rue']) : '');
        $cp          = isset($args['adressDelivery']['CP']) ? sanitize_text_field($args['adressDelivery']['CP']) : (isset($args['cp']) ? sanitize_text_field($args['cp']) : '');
        $ville       = isset($args['adressDelivery']['CITY']) ? sanitize_text_field($args['adressDelivery']['CITY']) : (isset($args['ville']) ? sanitize_text_field($args['ville']) : '');
        $pays        = isset($args['adressDelivery']['COUNTRY']) ? sanitize_text_field($args['adressDelivery']['COUNTRY']) : (isset($args['pays']) ? sanitize_text_field($args['pays']) : 'France');

        $lat         = isset($args['geolocationClient']['latitude']) ? (float)$args['geolocationClient']['latitude'] : 0.0;
        $lng         = isset($args['geolocationClient']['longitude']) ? (float)$args['geolocationClient']['longitude'] : 0.0;

        if ($userID > 0 && $lat != 0.0 && $lng != 0.0) 
        {
            update_user_meta($userID, '_lat', $lat);
            update_user_meta($userID, '_lng', $lng);
        }

        $emailAuto   = isset($args['emailAutorise']) ? filter_var($args['emailAutorise'], FILTER_VALIDATE_BOOLEAN) : false;
        $smsAuto     = isset($args['smsAutorise']) || isset($args['SMSAutorise']) ? filter_var($args['smsAutorise'] ?? $args['SMSAutorise'], FILTER_VALIDATE_BOOLEAN) : false;
        $appelAuto   = isset($args['appelAutorise']) ? filter_var($args['appelAutorise'], FILTER_VALIDATE_BOOLEAN) : false;
        $waAuto      = isset($args['whatsappAutorise']) ? filter_var($args['whatsappAutorise'], FILTER_VALIDATE_BOOLEAN) : false;

        $tmpHistoryBoxs = [];
        if (!empty($args['clientBoxID'])) {
            $tmpHistoryBoxs[] = sanitize_text_field($args['clientBoxID']);
        }

        if ($userID > 0) {
            $existing_client = get_posts([
                'post_type'      => CPT_Client::fGetSlug(),
                'meta_key'       => 'userID',
                'meta_value'     => $userID,
                'posts_per_page' => 1,
                'fields'         => 'ids'
            ]);
            
            if (!empty($existing_client)) {
                return $existing_client[0];
            }
        }

        if (!empty($nom) || !empty($prenom)) {
            $postTitle = strtoupper($nom) . '-' . ucfirst($prenom);
        } else {
            $postTitle = 'Client-' . $now;
        }

        $tabFiche = array(
            'post_type'    => CPT_Client::fGetSlug(),
            'post_title'   => wp_strip_all_tags(trim($postTitle)),
            'post_content' => $commentaires,
            'post_status'  => 'publish',
            'post_author'  => $pUserID,
            'meta_input'   => array(
                'userID'           => $userID,
                'createdBy'        => $pUserID,
                'dateCreation'     => $now,
                'last_update'      => $now,
                'last_update_by'   => $pUserID,
                
                'nom'              => $nom,
                'prenom'           => $prenom,
                'societe'          => $societe,
                'tvaIntracom'      => $tvaIntracom,
                'siret'            => $siret,
                
                'email'            => $email,
                'tel'              => $tel,
                'rue'              => $rue,
                'cp'               => $cp,
                'ville'            => $ville,
                'pays'             => $pays,

                'lat'              => $lat,
                'lng'              => $lng,
                
                'ddn'              => $ddn,
                'sexe'             => $sexe,
                'langue'           => $langue,
                'date_admission'   => $now,
                
                'emailAutorise'    => $emailAuto ? 'true' : 'false',
                'smsAutorise'      => $smsAuto ? 'true' : 'false',
                'appelAutorise'    => $appelAuto ? 'true' : 'false',
                'whatsappAutorise' => $waAuto ? 'true' : 'false',
                
                'historyBoxs'      => serialize($tmpHistoryBoxs),
            )
        );

        $retourInsert = wp_insert_post($tabFiche);
        return $retourInsert;
    }

    /**
     * Met à jour un ou plusieurs attributs du client depuis un tableau d'arguments
     */
    public function update(array $args, int $pUserID = 0) : void
    {
        if (empty($args)) return;
        if ($pUserID <= 0) $pUserID = get_current_user_id();

        if (array_key_exists("nom", $args)) $this->setNom($args["nom"]);
        if (array_key_exists("prenom", $args)) $this->setPrenom($args["prenom"]);
        if (array_key_exists("societe", $args)) $this->setSociete($args["societe"]);
        if (array_key_exists("tvaIntracom", $args)) $this->setTvaIntracom($args["tvaIntracom"]);
        if (array_key_exists("siret", $args)) $this->setSiret($args["siret"]);
        if (array_key_exists("tel", $args)) $this->setTelephone($args["tel"]);
        
        if (array_key_exists("email", $args)) {
            $new_email = sanitize_email($args["email"]);
            if (!is_email($new_email)) {
                throw new Exception("Le format de l'adresse email est invalide.");
            }
            
            $existing_user_id = email_exists($new_email);
            if ($existing_user_id && $existing_user_id != $this->getUserID()) {
                throw new Exception("Cette adresse email est déjà utilisée par un autre compte.");
            }
            
            $this->setEmail($new_email);
            if ($this->getUserID() > 0) {
                wp_update_user(['ID' => $this->getUserID(), 'user_email' => $new_email]);
            }
        }
        
        if (array_key_exists("adressDelivery", $args) && is_array($args["adressDelivery"])) {
            $this->setAddress($args["adressDelivery"]);
        }

        if (array_key_exists("geolocationClient", $args) && is_array($args["geolocationClient"])) {
            $lat = isset($args["geolocationClient"]["latitude"]) ? (float)$args["geolocationClient"]["latitude"] : null;
            $lng = isset($args["geolocationClient"]["longitude"]) ? (float)$args["geolocationClient"]["longitude"] : null;

            if ($lat !== null) $this->setLat($lat);
            if ($lng !== null) $this->setLng($lng);

            if ($this->getUserID() > 0 && $lat !== null && $lng !== null) {
                update_user_meta($this->getUserID(), '_lat', $lat);
                update_user_meta($this->getUserID(), '_lng', $lng);
            }
        }

        if (array_key_exists("ddn", $args)) $this->setDDN((int)$args["ddn"]);
        if (array_key_exists("sexe", $args)) $this->setSexe($args["sexe"]);
        if (array_key_exists("langue", $args)) $this->setLanguePreferee($args["langue"]);
        if (array_key_exists("typeClient", $args)) $this->setTypeClient($args["typeClient"]);
        if (array_key_exists("clientCommentaires", $args)) $this->setCommentaires($args["clientCommentaires"]);
        
        if (array_key_exists("emailAutorise", $args)) $this->setEmailAutorise(filter_var($args["emailAutorise"], FILTER_VALIDATE_BOOLEAN));
        if (array_key_exists("smsAutorise", $args)) $this->setSMSAutorise(filter_var($args["smsAutorise"], FILTER_VALIDATE_BOOLEAN));
        if (array_key_exists("appelAutorise", $args)) $this->setAppelAutorise(filter_var($args["appelAutorise"], FILTER_VALIDATE_BOOLEAN));
        if (array_key_exists("whatsappAutorise", $args)) $this->setWhatsappAutorise(filter_var($args["whatsappAutorise"], FILTER_VALIDATE_BOOLEAN));

        if (array_key_exists("appAutorise", $args)) $this->setAppAutorise(filter_var($args["appAutorise"], FILTER_VALIDATE_BOOLEAN));
        if (array_key_exists("rayonRecherche", $args)) $this->setRayonRecherche((int)$args["rayonRecherche"]);
        if (array_key_exists("doNotDisturb", $args)) $this->setDoNotDisturb(filter_var($args["doNotDisturb"], FILTER_VALIDATE_BOOLEAN));
        if (array_key_exists("maxParcelSize", $args)) $this->setMaxParcelSize(sanitize_text_field($args["maxParcelSize"]));

        // --- Sauvegarde des champs Émissaire via AJAX ---
        if (array_key_exists("bio", $args)) $this->setBio(sanitize_textarea_field($args["bio"]));
        if (array_key_exists("vehicleType", $args)) $this->setVehicleType(sanitize_text_field($args["vehicleType"]));

        if (array_key_exists("emissaire_remarques", $args))  $this->setEmissaireRemarquesValidation($args["emissaire_remarques"]);

        if (array_key_exists("isSuspendu", $args)) {
            $this->setSuspendu(filter_var($args["isSuspendu"], FILTER_VALIDATE_BOOLEAN));
        }
                

        $this->updateMeta("last_update", time());
        $this->updateMeta("last_update_by", $pUserID);
    }
    
    public function createWPUser($pPassword = "")
    {
        if ($this->userID > 0) return -1;

        $tmpUserName = $this->getPrenom()."-".$this->getNom().$this->ID;
        $tmp_user_id = username_exists( $tmpUserName );

        if ($tmp_user_id) return $tmpUserName;

        if ( !email_exists( $this->getEmail() ) ) 
        {
            if ($pPassword == "")
            {
                $random_password = wp_generate_password( $length = 12, $include_standard_special_chars = false );
            }
            else 
            {
                $random_password = $pPassword;
            }
            $userdata = array(
                    'user_pass'             => $random_password,   
                    'user_login'            => $tmpUserName,        
                    'user_nicename'         => $tmpUserName,  
                    'user_url'              => '',  
                    'user_email'            => $this->getEmail(),  
                    'display_name'          => $tmpUserName,  
                    'nickname'              => $tmpUserName,  
                    'first_name'            => $this->getPrenom(),  
                    'last_name'             => $this->getNom(),  
                    'user_registered'       => date('Y-m-d H:i:s'),  
                    'show_admin_bar_front'  => false,  
                    'role'                  => 'customer',
                    'locale'                => '',  

                );
            $leUserIDCree = wp_insert_user( $userdata ) ;
            
            if (!is_wp_error($leUserIDCree))
            {
                $this->userID = $leUserIDCree;
                update_user_meta($leUserIDCree , "clientID" , $this->ID() );
                update_post_meta($this->ID() , "userID" , $leUserIDCree );
                return ['uID' => $leUserIDCree , "pass" =>$random_password]  ;
            }
            else return -3;
        } 
        else 
        {
            return -4;
        }

        return -5;
    }
    
    public function getIconSexe($classes = '')
    {
        if ($this->_sexe == "Femme") return ' <i class="fas fa-female '.$classes.'"></i> ';
        else  return '<i class="fas fa-male '.$classes.'"></i> ';
    }

    public static function getStaticNomPrenom($pID = 0)
    {
        if ($pID == 0) return "";
        $tmpNom = get_post_meta($pID , "nom");
        $tmpNPrenom = get_post_meta($pID , "prenom");

        return $tmpNPrenom[0]." ".$tmpNom[0];
    }

    public function getMyFactures()
    {
        global $wpdb;
        $sql = "SELECT id FROM ".$this->_tableFacture." WHERE clientID = ".$this->ID()." ORDER BY numFacture desc ";

        $tmpSQL = $wpdb->get_results( $wpdb->prepare($sql) );
        
        $this->_nbFactures = $wpdb->num_rows;

        foreach ($tmpSQL as $key => $uneFacture) 
        {
            $this->_tabFactures[] = $uneFacture->id;
        }

        return $wpdb->num_rows;
    }

    public function getNbFactures()
    {
        return $this->_nbFactures;
    }

    public function getLastFacture($args="")
    {
        global $wpdb;

        $whereAutresConditions = "";
        if ( isset($args["boxID"]) && $args["boxID"] != "" )
        {
            $whereAutresConditions = " AND boxID=".$args["boxID"];
        }

        $sql =   " SELECT id FROM "
                . $this->_tableFacture
                . " WHERE clientID = ".$this->ID() 
                . $whereAutresConditions 
                . " ORDER BY numFacture desc  LIMIT 1";

        $tmpSQL = $wpdb->get_row( $wpdb->prepare($sql) );
        
        return $tmpSQL->id;
    }

    public function addInfoHistorique($p ,$type="" , $source="" )
    {
        if ($p == '') return;

        setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
        date_default_timezone_set('Europe/Paris');

        $today          = new DateTime("now");
        $tab =  [
                    "timestamp" => $today->format('U') 
                    , "info" => $p
                    , "type" => $type
                    , "source" => $source
                ];
        add_post_meta($this->ID() , "infoHistorique" , $tab );

        return;
    }

    public static function addInfoHistoriqueStatic($clientID, $p = "",$type="" , $source="")
    {
        if ($p == '') return;

        setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
        date_default_timezone_set('Europe/Paris');

        $today          = new DateTime("now");
        $tab =  [
                    "timestamp" => $today->format('U') 
                    , "info" => $p
                    , "type" => $type
                    , "source" => $source
                ];
        add_post_meta($clientID , "infoHistorique" , $tab );

        return;
    }

    public function getInfoHistorique()
    {
        return $this->_infoHistorique;
    }

    public function getMyLastPaiementStatus()
    {
         global $wpdb;

        $sql =   " SELECT id FROM "
                . $this->_tableFacture
                . " WHERE clientID = ".$this->ID() 
                . " ORDER BY numFacture desc  LIMIT 1";

        $tmpSQL = $wpdb->get_row( $wpdb->prepare($sql) );

        if ($tmpSQL != null)
        {
            $tmpFacture = new cFacture($tmpSQL->id);
            return $tmpFacture->getStatusBadge();
        }
        
        return "";
    }

    public function isMyProfileEmissaire() 
    {
        return true; 
    }


    /**
     * Vérifie si le client possède un compte Stripe Connect valide.
     * @return bool
     */
    public function hasStripeAccount() : bool
    {
        $stripe_id = get_user_meta($this->getUserID(), '_stripe_connect_id', true);
        return !empty($stripe_id);
    }

    /**
     * Récupère l'ID Stripe Connect (utile pour les affichages).
     * @return string|null
     */
    public function getStripeAccountID() : ?string
    {
        return get_user_meta($this->getUserID(), '_stripe_connect_id', true) ?: null;
    }


    // --------------------------------------------------------------------------------
    /**
     * Vérifie si le profil émissaire est totalement prêt (Stripe + Documents).
     * @return bool
     */
    // --------------------------------------------------------------------------------
    public function estProfilComplet() : bool
    {
        // --------------------------------------------------------------------------------
        // 1. A-t-il un compte Stripe ?
        // --------------------------------------------------------------------------------
        if (!$this->hasStripeAccount()) {
            return false;
        }

        // --------------------------------------------------------------------------------
        // 2. A-t-il les documents obligatoires ?
        // --------------------------------------------------------------------------------
        $docIdentite = $this->getDocumentOne('identite');
        $docAssurance = $this->getDocumentOne('assurance');
        
        return !empty($docIdentite['url']) && !empty($docAssurance['url']);
    }




    // ============================================================
    // = 
    // = 
    // = ZONE DES STATISTIQUES
    // = 
    // = 
    // = 
    // ============================================================
        /**
         * Nombre total de missions créées par ce client
         */
        public function countMissionsCrees() : int 
        {
            $transient_key = 'stats_missions_crees_' . $this->_ID;$count = get_transient($transient_key);

            if (false === $count) 
            {
                global $wpdb;
                $count = (int)$wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = '".CPT_Mission::fGetSlug()."' AND post_author = %d",
                    $this->_userID
                ));
                set_transient($transient_key, $count, DAY_IN_SECONDS);
            }
            return $count;
        }

        /**
         * Nombre total de missions délivrées par cet émissaire
         */
        public function countMissionsDelivrees() : int 
        {
            $transient_key = 'stats_missions_delivrees_' . $this->_ID;
            $count = get_transient($transient_key);

            if (false === $count) {
                // Le cache est vide ou expiré, on recalcule
                global $wpdb;
                $count = (int)$wpdb->get_var( $wpdb->prepare(
                    "SELECT COUNT(p.ID) 
                     FROM {$wpdb->posts} p
                     INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
                     WHERE p.post_type = '".CPT_Mission::fGetSlug()."' 
                     AND pm.meta_key = '_emissaireID' 
                     AND pm.meta_value = %d",
                    $this->_userID
                ));
                
                // On stocke pour 24 heures (86400 secondes)
                set_transient($transient_key, $count, DAY_IN_SECONDS);
            }
            
            return $count;               
        }
        /**
         * Purge les statistiques pour ce client précis
         */
        public function purgeStats() : void 
        {
            delete_transient('stats_missions_crees_' . $this->_ID);
            delete_transient('stats_missions_delivrees_' . $this->_ID);
        }

        // -------------------------------------------------
        // CALCUL DU CA GENERE PAR LE CLIENT
        // -------------------------------------------------
        /**
         * Calcule le CA HT généré par les missions de ce client (si c'est un client)
         * ou le CA de la plateforme généré par cet émissaire (si c'est un émissaire).
         */
        public function getCA_HT_Plateforme() : float 
        {
            global $wpdb;

            $transient_key = 'stats_CA_plateforme_by_' . $this->_ID;
            $ca_total = get_transient($transient_key);

            if (false === $count) 
            {
                $ca_total = 0;
                // FAIRE AVEC UNE TABLE DEDIEE
                global $wpdb;
                // ....
                // ....

                // On stocke pour 24 heures (86400 secondes)
                set_transient($transient_key, $ca_total, DAY_IN_SECONDS);

            }            
            return $ca_total;
        }


        public function isEmissaireValide() : bool
        {
            return ( $this->getEmissaireStatus() === 'valide' );
        }

        /**
         * Récupère la date de la dernière mission sous forme de texte relatif (ex: "il y a 2 jours")
         */
        public function getDerniereMissionRelative() : string 
        {
            global $wpdb;
            
            // Détermination de la clé meta à chercher selon le rôle
            $meta_key = ($this->isEmissaireValide()) ? '_emissaireID' : '_clientID';
            
            // Requête pour trouver la date de la mission la plus récente
            $last_date = $wpdb->get_var($wpdb->prepare(
                "SELECT p.post_date 
                 FROM {$wpdb->posts} p
                 INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
                 WHERE p.post_type = '".CPT_Mission::fGetSlug()."' 
                 AND pm.meta_key = %s 
                 AND pm.meta_value = %d
                 ORDER BY p.post_date DESC 
                 LIMIT 1",
                $meta_key,
                ($meta_key === '_emissaireID') ? $this->_userID : $this->_ID
            ));

            if (!$last_date) return "-";

            // Calcul du temps écoulé
            $d = new DateTime($last_date);
            $now = new DateTime();
            $diff = $now->diff($d);

            if ($diff->days == 0) return "Aujourd'hui";
            if ($diff->days == 1) return "Hier";
            return "Il y a " . $diff->days . " jours";
        }



} //end of class




?>

