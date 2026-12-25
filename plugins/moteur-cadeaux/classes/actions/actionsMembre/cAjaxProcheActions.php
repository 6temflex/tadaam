<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class cAjaxProcheActions
{
    public function __construct()
    {
        // On attache les actions AJAX pour les membres connectés
        add_action('wp_ajax_mc_delete_proche', [$this, 'handleDelete']);
        add_action('wp_ajax_mc_add_event_proche', [$this, 'handleAddEvent']);
        add_action('wp_ajax_mc_update_proche_field', [$this, 'handleUpdateField']);
        add_action('wp_ajax_mc_toggle_tag_proche', [$this, 'handleToggleTag']);
        add_action('wp_ajax_mc_remove_event_proche', [$this, 'handleRemoveEvent']);
        add_action('wp_ajax_mc_update_antitags_proche', [$this, 'handleUpdateAntiTags']);
        add_action('wp_ajax_mc_toggle_offert_proche', [$this, 'handleToggleOffert']);
    }

    /**
     * Vérifie que l'utilisateur est connecté, que le post existe, qu'il est
     * de type 'proche' et qu'il appartient bien au membre courant.
     */
    private function verifyProcheOwnership(int $proche_id) : ?WP_Post
    {
        if (!is_user_logged_in() || $proche_id <= 0) {
            return null;
        }

        $post = get_post($proche_id);
        if (!$post instanceof WP_Post || $post->post_type !== 'proche') {
            return null;
        }

        if ((int) $post->post_author !== get_current_user_id()) {
            return null;
        }

        return $post;
    }

    /**
     * Traite la requête de mise à la corbeille
     */
    public function handleDelete()
    {
        check_ajax_referer('mc_proche_action', 'nonce');
        $proche_id = isset($_POST['proche_id']) ? intval($_POST['proche_id']) : 0;

        if (!$this->verifyProcheOwnership($proche_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        $oProche = new cProche(['ID' => $proche_id]);
        if ($oProche->trash()) {
            wp_send_json_success(['message' => 'Profil supprimé.']);
        } else {
            wp_send_json_error(['message' => 'Erreur lors de la suppression.']);
        }
        exit;
    }

    /**
     * Traite la requête d'ajout d'une nouvelle date secondaire
     */
    public function handleAddEvent()
    {
        check_ajax_referer('mc_proche_action', 'nonce');

        $proche_id = isset($_POST['proche_id']) ? intval($_POST['proche_id']) : 0;
        $label     = isset($_POST['label']) ? sanitize_text_field(wp_unslash($_POST['label'])) : '';
        $raw_date  = isset($_POST['date']) ? sanitize_text_field(wp_unslash($_POST['date'])) : '';
        $date      = !empty($raw_date) ? strtotime($raw_date) : false;

        if (empty($label) || $date === false || $date <= 0) {
            wp_send_json_error(['message' => 'Les champs libellé et date valide sont obligatoires.']);
            exit;
        }

        if (!$this->verifyProcheOwnership($proche_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        $oProche = new cProche(['ID' => $proche_id]);
        if ($oProche->addEvenement($label, (int) $date)) {
            wp_send_json_success(['message' => 'Événement ajouté avec succès.']);
        } else {
            wp_send_json_error(['message' => 'Erreur lors de l\'enregistrement de la date.']);
        }
        exit;
    }

    /**
     * Met à jour un champ autorisé du proche en AJAX (liste blanche stricte).
     */
    public function handleUpdateField()
    {
        check_ajax_referer('mc_proche_action', 'nonce');

        $proche_id  = isset($_POST['proche_id']) ? intval($_POST['proche_id']) : 0;
        $field_name = isset($_POST['field']) ? sanitize_text_field(wp_unslash($_POST['field'])) : '';
        $value      = isset($_POST['value']) ? wp_unslash($_POST['value']) : '';

        if (!$this->verifyProcheOwnership($proche_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        $oProche = new cProche(['ID' => $proche_id]);

        // Liste blanche stricte des champs éditables inline
        switch ($field_name) {
            case 'prenom':
                $oProche->setPrenom(sanitize_text_field((string) $value));
                break;

            case 'nom':
                $oProche->setNom(sanitize_text_field((string) $value));
                break;

            case 'lienParente':
                $oProche->setLienParente(sanitize_text_field((string) $value));
                break;

            case 'dateAnniversaire':
                $raw = trim((string) $value);
                if ($raw === '') {
                    $oProche->setDateAnniversaire(0);
                } else {
                    $timestamp = strtotime($raw);
                    if ($timestamp === false) {
                        wp_send_json_error(['message' => 'Format de date invalide.']);
                        exit;
                    }
                    $oProche->setDateAnniversaire((int) $timestamp);
                }
                break;

            case 'budgetDedie':
                $decoded = json_decode((string) $value, true);
                if (!is_array($decoded)) {
                    wp_send_json_error(['message' => 'Format de budget invalide.']);
                    exit;
                }
                $rawMin = $decoded['min'] ?? '';
                $rawMax = $decoded['max'] ?? '';
                if ($rawMin === '' && $rawMax === '') {
                    $oProche->setBudgetDedie(null, null);
                } else {
                    $bMin = max(0, (int) $rawMin);
                    $bMax = ($rawMax === '' || $rawMax === null) ? max($bMin, 150) : max(0, (int) $rawMax);
                    if ($bMin > $bMax) {
                        wp_send_json_error(['message' => 'Le budget minimum ne peut pas dépasser le budget maximum.']);
                        exit;
                    }
                    $oProche->setBudgetDedie($bMin, $bMax);
                }
                break;

            default:
                wp_send_json_error(['message' => 'Champ non autorisé.']);
                exit;
        }

        wp_send_json_success(['message' => 'Enregistré avec succès']);
        exit;
    }

    /**
     * Ajoute ou retire un tag d'intérêt en AJAX (limite serveur : 10 tags max).
     */
    public function handleToggleTag()
    {
        check_ajax_referer('mc_proche_action', 'nonce');

        $proche_id = isset($_POST['proche_id']) ? intval($_POST['proche_id']) : 0;
        $term_id   = isset($_POST['term_id']) ? intval($_POST['term_id']) : 0;
        $action    = isset($_POST['sub_action']) ? sanitize_text_field(wp_unslash($_POST['sub_action'])) : ''; // 'add' ou 'remove'

        if (!$this->verifyProcheOwnership($proche_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        // Vérification que le terme appartient bien à la taxonomie 'interet'
        if ($term_id <= 0 || !term_exists($term_id, 'interet')) {
            wp_send_json_error(['message' => 'Centre d\'intérêt invalide.']);
            exit;
        }

        $oProche = new cProche(['ID' => $proche_id]);

        if ($action === 'add') {
            $current_ids = wp_get_object_terms($proche_id, 'interet', ['fields' => 'ids']);
            $current_ids = is_array($current_ids) ? array_map('intval', $current_ids) : [];

            // Enforce la limite de 10 tags côté serveur
            if (!in_array($term_id, $current_ids, true) && count($current_ids) >= 10) {
                wp_send_json_error(['message' => 'Maximum 10 centres d\'intérêt par proche.']);
                exit;
            }
            $oProche->addTagInteret($term_id);
        } elseif ($action === 'remove') {
            $oProche->removeTagInteret($term_id);
        } else {
            wp_send_json_error(['message' => 'Action invalide.']);
            exit;
        }

        wp_send_json_success(['message' => 'Tags mis à jour']);
        exit;
    }

    /**
     * Supprime un événement secondaire via son index
     */
    public function handleRemoveEvent()
    {
        check_ajax_referer('mc_proche_action', 'nonce');

        $proche_id = isset($_POST['proche_id']) ? intval($_POST['proche_id']) : 0;
        $index     = isset($_POST['event_index']) ? intval($_POST['event_index']) : -1;

        if ($index < 0) {
            wp_send_json_error(['message' => 'Index invalide.']);
            exit;
        }

        if (!$this->verifyProcheOwnership($proche_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        $oProche = new cProche(['ID' => $proche_id]);
        $oProche->removeEvenement($index);

        wp_send_json_success(['message' => 'Date supprimée']);
        exit;
    }

    /**
     * Met à jour la liste complète des anti-tags d'un proche en AJAX.
     */
    public function handleUpdateAntiTags()
    {
        check_ajax_referer('mc_proche_action', 'nonce');

        $proche_id = isset($_POST['proche_id']) ? intval($_POST['proche_id']) : 0;
        if (!$this->verifyProcheOwnership($proche_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        $raw_json = isset($_POST['antitags']) ? wp_unslash($_POST['antitags']) : '[]';
        $decoded  = json_decode($raw_json, true);
        if (!is_array($decoded)) {
            wp_send_json_error(['message' => 'Format des anti-tags invalide.']);
            exit;
        }

        $oProche = new cProche(['ID' => $proche_id]);
        $oProche->setAntiTags($decoded);

        wp_send_json_success([
            'message'  => 'Anti-tags mis à jour.',
            'antitags' => $oProche->getAntiTags(),
        ]);
        exit;
    }

    /**
     * Bascule l'état "déjà offert" d'un produit pour un proche donné.
     */
    public function handleToggleOffert()
    {
        check_ajax_referer('mc_proche_action', 'nonce');

        $proche_id  = isset($_POST['proche_id']) ? intval($_POST['proche_id']) : 0;
        $produit_id = isset($_POST['produit_id']) ? intval($_POST['produit_id']) : 0;

        if ($produit_id <= 0 || !$this->verifyProcheOwnership($proche_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        $oProche  = new cProche(['ID' => $proche_id]);
        $isOffert = $oProche->toggleCadeauOffert($produit_id);

        wp_send_json_success([
            'is_offert' => $isOffert,
            'message'   => $isOffert ? 'Cadeau marqué comme offert.' : 'Marquage offert retiré.',
        ]);
        exit;
    }
}
// Instanciation automatique du contrôleur
new cAjaxProcheActions();