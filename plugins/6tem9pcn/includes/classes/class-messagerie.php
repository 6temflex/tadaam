<?php
# ==================================================================================================
# =
# =
# =
# =    CLASSE QUI VA GERER LES CONCTACTS CLIENTS/GERANTS
# =
# =
# =
// -------------------------------
// Depuis la réservation
// -------------------------------
# =
# =
# =
# ==================================================================================================      


class cMessagerie
{
    protected $ID;
    protected $_missionID;
    protected $_senderID;
    protected $_senderType; // 'client' ou 'emissaire'
    protected $_content;
    protected $_createdAt;
    protected $_isRead;

    public function __construct($args = []) 
    {
        $this->ID = isset($args['ID']) ? (int)$args['ID'] : 0;
        if ($this->ID > 0) {
            $this->hydrate();
        }
    }

    // Hydratation depuis la base de données
    protected function hydrate()
    {
        global $wpdb;
        $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}jfa_messagerie WHERE id = %d", $this->ID()));
        if ($row) {
            $this->_missionID = (int)$row->mission_id;
            $this->_senderID  = (int)$row->sender_id;
            $this->_senderType = $row->sender_type;
            $this->_content    = $row->content;
            $this->_createdAt  = $row->created_at;
            $this->_isRead     = (int)$row->is_read;
        }
    }

    // ------------------------------------------------------------------------
    // MÉTHODES STATIQUES (Utilitaires)
    // ------------------------------------------------------------------------

    // Envoyer un message
    public static function envoyerMessage(int $mission_id, int $sender_id, string $type, string $content)
    {
        global $wpdb;
        return $wpdb->insert(
            $wpdb->prefix . 'jfa_messagerie',
            [
                'mission_id'  => $mission_id,
                'sender_id'   => $sender_id,
                'sender_type' => $type,
                'content'     => sanitize_textarea_field($content),
                'is_read'     => 0
            ],
            ['%d', '%d', '%s', '%s', '%d']
        );
    }

    // Récupérer la timeline d'une mission
    public static function getTimeline(int $mission_id)
    {
        global $wpdb;
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}jfa_messagerie WHERE mission_id = %d ORDER BY created_at ASC",
            $mission_id
        ));
        
        $timeline = [];
        foreach ($results as $res) {
            $timeline[] = new cMessagerie(['ID' => $res->id]);
        }
        return $timeline;
    }

    // ------------------------------------------------------------------------
    // GETTERS & SETTERS
    // ------------------------------------------------------------------------
    public function ID()          { return $this->ID; }
    public function getID()          { return $this->ID; }
    public function getMissionID()   { return $this->_missionID; }
    public function getSenderID()    { return $this->_senderID; }
    public function getSenderType()  { return $this->_senderType; }
    public function getContent()     { return $this->_content; }
    public function getCreatedAt()   { return $this->_createdAt; }
    public function isRead()         { return (bool)$this->_isRead; }

    public function markAsRead()
    {
        global $wpdb;
        $wpdb->update($wpdb->prefix . 'jfa_messagerie', ['is_read' => 1], ['id' => $this->ID]);
        $this->_isRead = 1;
    }

// -------------------------------------------------------------------------------------------
}// end of class cMessagerie



?>