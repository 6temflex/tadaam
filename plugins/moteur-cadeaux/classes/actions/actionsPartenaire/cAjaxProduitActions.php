<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class cAjaxProduitActions
{
    private const MAX_IMAGE_BYTES = 2097152; // 2 Mo max
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function __construct()
    {
        // Action réservée aux utilisateurs connectés (les partenaires pros)
        add_action('wp_ajax_mc_add_produit', [$this, 'handleAddProduit']);
        add_action('wp_ajax_mc_delete_produit', [$this, 'handleDeleteProduit']);
        add_action('wp_ajax_mc_edit_produit', [$this, 'handleEditProduit']);
    }

    /**
     * Valide et téléverse l'image produit (poids max 2 Mo, JPEG/PNG/WEBP uniquement).
     * Retourne null si aucun fichier envoyé, l'ID d'attachement si succès, ou un message d'erreur string.
     */
    private function validateAndUploadImage(int $produit_id) : int|string|null
    {
        if (empty($_FILES['image_produit']['name'])) {
            return null;
        }

        $file = $_FILES['image_produit'];
        if (!empty($file['error']) && (int) $file['error'] !== UPLOAD_ERR_OK) {
            return 'Erreur lors du transfert de l\'image.';
        }

        if ((int) ($file['size'] ?? 0) > self::MAX_IMAGE_BYTES) {
            return 'L\'image ne doit pas dépasser 2 Mo.';
        }

        $checked = wp_check_filetype_and_ext($file['tmp_name'], $file['name']);
        if (empty($checked['type']) || !in_array($checked['type'], self::ALLOWED_MIME_TYPES, true)) {
            return 'Format d\'image non autorisé (JPG, PNG ou WEBP uniquement).';
        }

        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';

        $attachment_id = media_handle_upload('image_produit', $produit_id);
        if (is_wp_error($attachment_id)) {
            return $attachment_id->get_error_message();
        }

        set_post_thumbnail($produit_id, (int) $attachment_id);
        return (int) $attachment_id;
    }

    /**
     * Vérifie qu'un produit existe, est du bon CPT, et appartient au partenaire courant.
     */
    private function verifyProduitOwnership(int $produit_id) : ?WP_Post
    {
        if (!is_user_logged_in() || !current_user_can('edit_produits') || $produit_id <= 0) {
            return null;
        }

        $post = get_post($produit_id);
        if (!$post instanceof WP_Post || $post->post_type !== 'produit') {
            return null;
        }

        if ((int) $post->post_author !== get_current_user_id()) {
            return null;
        }

        return $post;
    }

    /**
     * Traite la soumission du formulaire d'ajout de produit (Texte + Image)
     */
    public function handleAddProduit()
    {
        // 1. Vérification de la sécurité (Nonce)
        check_ajax_referer('mc_produit_action', 'nonce');

        // 2. Vérification des droits
        if (!is_user_logged_in() || !current_user_can('edit_produits')) {
            wp_send_json_error(['message' => 'Vous n\'avez pas les droits pour proposer un produit.']);
            exit;
        }

        // 3. Récupération des données textuelles
        $titre       = isset($_POST['titre']) ? sanitize_text_field(wp_unslash($_POST['titre'])) : '';
        $description = isset($_POST['description']) ? wp_kses_post(wp_unslash($_POST['description'])) : '';
        $prix        = isset($_POST['prix']) ? (float) $_POST['prix'] : 0.0;
        $typeVente   = isset($_POST['typeVente']) ? sanitize_text_field(wp_unslash($_POST['typeVente'])) : 'affiliation';
        $urlAffil    = isset($_POST['urlAffiliation']) ? esc_url_raw(wp_unslash($_POST['urlAffiliation'])) : '';
        $ageMin      = isset($_POST['ageMin']) ? max(0, (int) $_POST['ageMin']) : 0;
        $ageMax      = isset($_POST['ageMax']) ? max(0, (int) $_POST['ageMax']) : 99;

        // 4. Récupération des tags
        $tagsRaw     = isset($_POST['tags_interet']) ? json_decode(wp_unslash($_POST['tags_interet']), true) : [];
        $tagsInteret = is_array($tagsRaw) ? array_map('intval', $tagsRaw) : [];

        if (empty($titre) || $prix <= 0) {
            wp_send_json_error(['message' => 'Le titre et un prix valide sont obligatoires.']);
            exit;
        }

        if ($ageMin > $ageMax) {
            wp_send_json_error(['message' => 'L\'âge minimum ne peut pas être supérieur à l\'âge maximum.']);
            exit;
        }

        // 5. Création du produit
        $requestedStatus = isset($_POST['post_status']) ? sanitize_key(wp_unslash($_POST['post_status'])) : 'pending';
        $targetStatus    = ($requestedStatus === 'draft') ? 'draft' : 'pending';
        if ($requestedStatus === 'publish' && current_user_can('publish_produits')) {
            $targetStatus = 'publish';
        }

        $args = [
            'titre'          => $titre,
            'description'    => $description,
            'prix'           => $prix,
            'typeVente'      => $typeVente,
            'urlAffiliation' => $urlAffil,
            'ageMin'         => $ageMin,
            'ageMax'         => $ageMax,
            'tags_interet'   => $tagsInteret
        ];
        $produit_id = cProduit::create($args, get_current_user_id());

        // 6. Ajustement du statut demandé ('draft' autorisé ; jamais 'publish' sans capacité) + image
        if ($produit_id > 0) {
            if ($targetStatus !== 'pending') {
                wp_update_post([
                    'ID'          => $produit_id,
                    'post_status' => $targetStatus,
                ]);
            }

            $upload_result = $this->validateAndUploadImage($produit_id);
            if (is_string($upload_result)) {
                wp_send_json_error(['message' => 'Produit créé, mais erreur image : ' . $upload_result]);
                exit;
            }

            wp_send_json_success([
                'message'    => ($targetStatus === 'draft') ? 'Produit enregistré en brouillon.' : 'Votre produit a été soumis pour validation !',
                'produit_id' => $produit_id,
                'status'     => $targetStatus,
            ]);
        } else {
            wp_send_json_error(['message' => 'Erreur lors de l\'enregistrement du produit.']);
        }
        exit;
    }

    public function handleDeleteProduit()
    {
        check_ajax_referer('mc_produit_action', 'nonce');

        $produit_id = isset($_POST['produit_id']) ? intval($_POST['produit_id']) : 0;
        if (!$this->verifyProduitOwnership($produit_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        if (wp_trash_post($produit_id)) {
            wp_send_json_success(['message' => 'Produit retiré du catalogue.']);
        } else {
            wp_send_json_error(['message' => 'Erreur lors de la suppression.']);
        }
        exit;
    }

    public function handleEditProduit()
    {
        check_ajax_referer('mc_produit_action', 'nonce');

        $produit_id = isset($_POST['produit_id']) ? intval($_POST['produit_id']) : 0;
        if (!$this->verifyProduitOwnership($produit_id)) {
            wp_send_json_error(['message' => 'Action non autorisée.']);
            exit;
        }

        $titre       = isset($_POST['titre']) ? sanitize_text_field(wp_unslash($_POST['titre'])) : '';
        $description = isset($_POST['description']) ? wp_kses_post(wp_unslash($_POST['description'])) : '';
        $prix        = isset($_POST['prix']) ? (float) $_POST['prix'] : 0.0;
        $ageMin      = isset($_POST['ageMin']) ? max(0, (int) $_POST['ageMin']) : 0;
        $ageMax      = isset($_POST['ageMax']) ? max(0, (int) $_POST['ageMax']) : 99;

        if (empty($titre) || $prix <= 0) {
            wp_send_json_error(['message' => 'Le titre et un prix valide sont obligatoires.']);
            exit;
        }

        if ($ageMin > $ageMax) {
            wp_send_json_error(['message' => 'L\'âge minimum ne peut pas être supérieur à l\'âge maximum.']);
            exit;
        }

        // Mise à jour du post natif (Titre, contenu et transition éventuelle draft <-> pending)
        $currentStatus   = get_post_status($produit_id);
        $requestedStatus = isset($_POST['post_status']) ? sanitize_key(wp_unslash($_POST['post_status'])) : '';
        $updatePost      = [
            'ID'           => $produit_id,
            'post_title'   => $titre,
            'post_content' => $description
        ];
        if ($requestedStatus === 'draft') {
            $updatePost['post_status'] = 'draft';
        } elseif ($requestedStatus === 'pending' && $currentStatus === 'draft') {
            $updatePost['post_status'] = 'pending';
        }
        wp_update_post($updatePost);

        // Mise à jour des métadonnées via l'objet
        $oProduit = new cProduit(['ID' => $produit_id]);
        $oProduit->setPrix($prix);
        $oProduit->setTypeVente(isset($_POST['typeVente']) ? sanitize_text_field(wp_unslash($_POST['typeVente'])) : 'affiliation');
        $oProduit->setUrlAffiliation(isset($_POST['urlAffiliation']) ? esc_url_raw(wp_unslash($_POST['urlAffiliation'])) : '');
        $oProduit->setAgeMin($ageMin);
        $oProduit->setAgeMax($ageMax);

        // Mise à jour des tags
        $tagsRaw = isset($_POST['tags_interet']) ? json_decode(wp_unslash($_POST['tags_interet']), true) : [];
        $oProduit->setTagsInteret(is_array($tagsRaw) ? array_map('intval', $tagsRaw) : []);

        // Mise à jour de l'image (si une nouvelle est envoyée)
        $upload_result = $this->validateAndUploadImage($produit_id);
        if (is_string($upload_result)) {
            wp_send_json_error(['message' => 'Informations mises à jour, mais erreur image : ' . $upload_result]);
            exit;
        }

        wp_send_json_success(['message' => 'Produit mis à jour avec succès.']);
        exit;
    }

}

// Instanciation automatique
new cAjaxProduitActions();