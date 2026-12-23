<?php

require_once('../../../../../wp-load.php');
require_once('../../../../../wp-includes/pluggable.php');
require_once('../../../../../wp-includes/theme.php');
require_once  get_template_directory() . '/inc/messagerie/messagerie.class.php';

$messagerie = new messagerie();

$type = isset($_POST['type']) && $_POST['type'] != '' ? $_POST['type'] : '';
$action = isset($_POST['action']) && $_POST['action'] != '' ? $_POST['action'] : '';
$markRead = isset($_POST['markRead']) && $_POST['markRead'] != '' ? $_POST['markRead'] : '';
$listConversations = isset($_POST['listConversations']) && $_POST['listConversations'] != '' ? rtrim($_POST['listConversations'],',') : '';
$listConversationsToUnlink = isset($_POST['listConversationsToUnlink']) && $_POST['listConversationsToUnlink'] != '' ? rtrim($_POST['listConversationsToUnlink'],',') : '';
$listConversationsToRemove = isset($_POST['listConversationsToRemove']) && $_POST['listConversationsToRemove'] != '' ? rtrim($_POST['listConversationsToRemove'],',') : '';
$currentUserID = get_current_user_id();

# Remove the conversations if needed
if ( $action == 'remove' && ($listConversationsToUnlink != '' || $listConversationsToRemove != '' ) )
	$messagerie->fRemoveConversations($listConversationsToUnlink, $listConversationsToRemove, $currentUserID);
else if ( $action == 'markRead' && $listConversations != '' && $markRead != '' )
	$messagerie->fMarkConversationsAsRead($currentUserID, $listConversations, $markRead);

# Update the list of conversations
$tabConversations = $messagerie->fGetConversationsByUserID( $currentUserID, $type );

$tabReturn = array(
	'display' => $messagerie->fDisplayListConversations($tabConversations),
	'countAll' => $messagerie->fGetCountConversations($currentUserID, 'all'),
	'countNotRead' => $messagerie->fGetCountConversations($currentUserID, 'notRead')
);

echo json_encode($tabReturn);

?>