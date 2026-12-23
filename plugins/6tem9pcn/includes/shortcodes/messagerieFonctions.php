<?php
// --------------------------------------------------------------------------------
//
//		actions possibles pour la MESSAGERUE
//		entre client et emissaire
// --------------------------------------------------------------------------------
//
//
//
//
//
//
//
// --------------------------------------------------------------------------------




// --------------------------------------------------------------------------------
/**
 * HANDLER AJAX : Envoi d'un message dans la timeline d'une mission
 */
// --------------------------------------------------------------------------------
add_action('wp_ajax_jfa_send_message_messagerie', 'jfa_ajax_send_message_messagerie');

function jfa_ajax_send_message_messagerie() 
{
	// --------------------------------------------------------------------------------
    // 1. Vérification de sécurité
	// --------------------------------------------------------------------------------
    check_ajax_referer('jfa_chat_nonce', 'security');

    $mission_id = isset($_POST['mission_id']) ? (int)$_POST['mission_id'] : 0;
    $content    = isset($_POST['content']) ? sanitize_textarea_field($_POST['content']) : '';
    $user_id    = get_current_user_id();

    if ($mission_id <= 0 || empty($content)) {
        wp_send_json_error("Données manquantes.");
    }

    $oMission = new cMission(['ID' => $mission_id]);
    
	// --------------------------------------------------------------------------------
    // 2. Vérification : L'utilisateur est-il bien le client ou l'émissaire de cette mission ?
	// --------------------------------------------------------------------------------
    $client_cpt = new cClient(['wpUserID' => $user_id]);
    $is_client = ($oMission->getClientID() === $client_cpt->ID());
    $is_emissaire = ($oMission->getEmmissaireID() === $user_id);

    if (!$is_client && !$is_emissaire) {
        wp_send_json_error("Accès refusé.");
    }

	// --------------------------------------------------------------------------------
    // 3. Détermination du type d'expéditeur
	// --------------------------------------------------------------------------------
    $sender_type = $is_client ? 'client' : 'emissaire';

	// --------------------------------------------------------------------------------
    // 4. Insertion via notre nouvelle classe
	// --------------------------------------------------------------------------------
    $success = cMessagerie::envoyerMessage($mission_id, $user_id, $sender_type, $content);

    if ($success) {
        // On renvoie les infos pour mettre à jour la timeline côté client sans recharger
        wp_send_json_success([
            'sender_name' => get_userdata($user_id)->display_name,
            'content'     => esc_html($content),
            'time'        => date('d/m H:i')
        ]);
    } else {
        wp_send_json_error("Erreur lors de l'enregistrement du message.");
    }
}



function formulaireMessagerieDansMission($mission_id = 0)
{
    if ($mission_id <= 0) return;
    $current_user_id = get_current_user_id();
    ?>
    
    <style>
        /* --- STYLE MESSAGERIE JFA ULTRA-MODERNE --- */
        .jfa-chat-card {
            border: 1px solid #f0f0f0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
        }
        
        .jfa-chat-header {
            background-color: #fff;
            border-bottom: 1px solid #f0f0f0;
            padding: 15px 20px;
        }

        .jfa-chat-body {
            padding: 15px;
            background-color: #fdfdfd;
        }

        /* La zone de défilement stylisée */
        .jfa-chat-timeline {
            display: flex;
            flex-direction: column;
            height: 350px;
            overflow-y: auto;
            padding-right: 5px;
            scrollbar-width: thin;
            scrollbar-color: #e0e0e0 transparent;
        }
        .jfa-chat-timeline::-webkit-scrollbar { width: 5px; }
        .jfa-chat-timeline::-webkit-scrollbar-thumb { background-color: #e0e0e0; border-radius: 10px; }

        /* Structure d'un message */
        .jfa-msg-wrapper {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
            width: 100%;
        }
        .jfa-msg-me { align-items: flex-end; }
        .jfa-msg-other { align-items: flex-start; }

        /* Méta-données (Nom + Heure) */
        .jfa-msg-meta {
            font-size: 0.65rem;
            color: #9ca3af;
            margin-bottom: 4px;
            padding: 0 4px;
            font-weight: 500;
        }

        /* Les Bulles */
        .jfa-msg-bubble {
            max-width: 88%;
            padding: 10px 14px;
            font-size: 0.85rem;
            line-height: 1.4;
            word-wrap: break-word;
            border-radius: 18px;
            text-align: left;
        }
        
        /* Bulle de l'utilisateur courant (Bordeaux JFA) */
        .jfa-msg-me .jfa-msg-bubble {
            background-color: #8A1538; /* Couleur JFA */
            color: #ffffff;
            border-bottom-right-radius: 4px; /* Effet queue de bulle */
            box-shadow: 0 2px 5px rgba(138, 21, 56, 0.15);
        }

        /* Bulle de l'interlocuteur (Gris clair) */
        .jfa-msg-other .jfa-msg-bubble {
            background-color: #f3f4f6;
            color: #1f2937;
            border-bottom-left-radius: 4px; /* Effet queue de bulle */
            border: 1px solid #e5e7eb;
        }

        /* Zone de saisie façon "Pilule" */
        .jfa-chat-footer {
            padding: 12px 15px;
            background-color: #fff;
            border-top: 1px solid #f0f0f0;
        }
        .jfa-chat-input-wrapper {
            display: flex;
            align-items: center;
            background-color: #f3f4f6;
            border-radius: 24px;
            padding: 4px 4px 4px 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.2s;
        }
        .jfa-chat-input-wrapper:focus-within {
            background-color: #fff;
            border-color: #8A1538;
            box-shadow: 0 0 0 3px rgba(138, 21, 56, 0.1);
        }
        .jfa-chat-input-wrapper textarea {
            border: none;
            background: transparent;
            box-shadow: none !important;
            resize: none;
            padding: 8px 0;
            font-size: 0.85rem;
            line-height: 1.4;
            height: 38px; /* Hauteur d'une ligne */
            width: 100%;
        }
        .jfa-chat-input-wrapper textarea:focus { outline: none; }
        
        /* Bouton Envoyer Rond */
        .jfa-btn-send {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: #8A1538;
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.2s;
            margin-left: 8px;
        }
        .jfa-btn-send:hover { background-color: #6d102c; color: white; }
        .jfa-btn-send:disabled { background-color: #d1d5db; cursor: not-allowed; }
    </style>

    <div class="jfa-chat-card mt-4">
        <div class="jfa-chat-header">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fas fa-comments me-2" style="color: #8A1538;"></i>Historique des échanges
            </h6>
        </div>
        
        <div class="jfa-chat-body">
            <div id="jfa-chat-timeline" class="jfa-chat-timeline">
                <?php 
                $timeline = cMessagerie::getTimeline($mission_id);
                if (empty($timeline)) {
                    echo '<div id="jfa-chat-empty" class="text-center text-muted small mt-4 opacity-50"><i class="fas fa-comment-dots fs-3 mb-2"></i><br>Aucun message pour le moment.</div>';
                }

                foreach ($timeline as $msg) : 
                    $is_me = ($current_user_id == $msg->getSenderID());
                    $wrapper_class = $is_me ? 'jfa-msg-me' : 'jfa-msg-other';
                    $sender_name = $is_me ? 'Moi' : ucfirst($msg->getSenderType());
                    $time_display = date('d/m à H:i', strtotime($msg->getCreatedAt()));
                ?>
                    <div class="jfa-msg-wrapper <?php echo $wrapper_class; ?>">
                        <div class="jfa-msg-meta">
                            <?php echo esc_html($sender_name . ' • ' . $time_display); ?>
                        </div>
                        <div class="jfa-msg-bubble shadow-sm">
                            <?php echo nl2br(esc_html($msg->getContent())); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="jfa-chat-footer">
            <div class="jfa-chat-input-wrapper">
                <textarea id="jfa-chat-input" placeholder="Écrire un message..." rows="1" 
                          onkeydown="if(event.keyCode===13 && !event.shiftKey) { event.preventDefault(); document.getElementById('jfa-send-msg').click(); }"></textarea>
                <button id="jfa-send-msg" class="jfa-btn-send shadow-sm" 
                        data-mission-id="<?php echo $mission_id; ?>" 
                        data-nonce="<?php echo wp_create_nonce('jfa_chat_nonce'); ?>">
                    <i class="fas fa-paper-plane" style="font-size: 0.8rem; margin-left:-2px;"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const timeline = document.getElementById('jfa-chat-timeline');
        const btnSend = document.getElementById('jfa-send-msg');
        const inputMsg = document.getElementById('jfa-chat-input');
        
        // Scroller tout en bas par défaut pour voir le dernier message
        if(timeline) {
            timeline.scrollTop = timeline.scrollHeight;
        }

        btnSend.addEventListener('click', function() {
            const content = inputMsg.value.trim();
            const missionId = this.getAttribute('data-mission-id');
            const nonce = this.getAttribute('data-nonce');

            if (!content) return;

            // Mode chargement
            btnSend.disabled = true;
            btnSend.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'jfa_send_message_messagerie', // Le bon nom de l'action PHP !
                    mission_id: missionId,
                    content: content,
                    security: nonce
                })
            })
            .then(r => r.json())
            .then(data => {
                btnSend.disabled = false;
                btnSend.innerHTML = '<i class="fas fa-paper-plane" style="font-size: 0.8rem; margin-left:-2px;"></i>';
                
                if(data.success) {
                    // Supprimer le message "Aucun message" s'il existe
                    const emptyMsg = document.getElementById('jfa-chat-empty');
                    if(emptyMsg) emptyMsg.remove();

                    // Ajouter la nouvelle bulle de chat formatée exactement comme le PHP
                    timeline.innerHTML += `
                        <div class="jfa-msg-wrapper jfa-msg-me">
                            <div class="jfa-msg-meta">Moi • ${data.data.time}</div>
                            <div class="jfa-msg-bubble shadow-sm">${data.data.content.replace(/\n/g, '<br>')}</div>
                        </div>`;
                    
                    inputMsg.value = '';
                    timeline.scrollTop = timeline.scrollHeight; // Auto-scroll
                } else {
                    alert("Erreur: " + data.data);
                }
            })
            .catch(err => {
                btnSend.disabled = false;
                btnSend.innerHTML = '<i class="fas fa-paper-plane"></i>';
                console.error(err);
            });
        });
    });
    </script>
    <?php    
}


?>