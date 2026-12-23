<?php

require_once('../../../../../wp-load.php');
require_once('../../../../../wp-includes/pluggable.php');
require_once('../../../../../wp-includes/theme.php');
require_once  get_template_directory() . '/inc/messagerie/messagerie.class.php';

$messagerie = new messagerie();

$idConversation = isset($_POST['idConversation']) && $_POST['idConversation'] != '' ? $_POST['idConversation'] : '';
$removable = isset($_POST['removable']) && $_POST['removable'] != '' ? $_POST['removable'] : '';

$listConversationsToUnlink = $removable ? '' : $idConversation;
$listConversationsToRemove = $removable ? $idConversation : '';

# Remove the conversations if needed
$messagerie->fRemoveConversations($listConversationsToUnlink, $listConversationsToRemove, get_current_user_id());

echo json_encode(true);

?>