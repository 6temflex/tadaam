<?php

require_once('../../../../../wp-load.php');
require_once('../../../../../wp-includes/pluggable.php');
require_once('../../../../../wp-includes/theme.php');
require_once  get_template_directory() . '/inc/messagerie/messagerie.class.php';

$messagerie = new messagerie();

$markRead = isset($_POST['markRead']) && $_POST['markRead'] != '' ? $_POST['markRead'] : 'yes';
$listConversations = isset($_POST['listConversations']) && $_POST['listConversations'] != '' ? rtrim($_POST['listConversations'],',') : '';
$currentUserID = get_current_user_id();

$messagerie->fMarkConversationsAsRead($currentUserID, $listConversations, $markRead);

echo json_encode(true);

?>