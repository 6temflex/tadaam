<?php

require_once('../../../../../wp-load.php');
require_once  get_template_directory() . '/inc/messagerie/messagerie.class.php';

$messagerie = new messagerie();

$conversation = isset($_POST['conversation']) && $_POST['conversation'] != '' ? $_POST['conversation'] : '';
$communicant = isset($_POST['communicant']) && $_POST['communicant'] != '' ? $_POST['communicant'] : '';
$paged = isset($_POST['paged']) && $_POST['paged'] != '' ? $_POST['paged'] : '';

$totalMessages = $messagerie->fGetCountMessages($conversation);
$pagedMax = ceil($totalMessages / NUMBER_OF_MESSAGE);

# Update the list of messages
$tabMessages = $messagerie->fGetMessages( $conversation, NUMBER_OF_MESSAGE, $paged );

$tabReturn = array(
	'display' => $messagerie->fDisplayListMessages($tabMessages, $communicant),
	'end' => $pagedMax == $paged
);

echo json_encode($tabReturn);
?>