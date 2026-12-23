<?php

require_once('../../../../../wp-load.php');
require_once  get_template_directory() . '/inc/messagerie/messagerie.class.php';

$messagerie = new messagerie();
$message = isset($_POST['message']) && $_POST['message'] != '' ? $_POST['message'] : '';
$conversation = isset($_POST['conversation']) && $_POST['conversation'] != '' ? $_POST['conversation'] : '';
$author = isset($_POST['author']) && $_POST['author'] != '' ? $_POST['author'] : '';
$communicant = isset($_POST['communicant']) && $_POST['communicant'] != '' ? $_POST['communicant'] : '';
$paged = isset($_POST['paged']) && $_POST['paged'] != '' ? $_POST['paged'] : '';
$typeLinkedPost = isset($_POST['typeLinkedPost']) && $_POST['typeLinkedPost'] != '' ? $_POST['typeLinkedPost'] : '';

$idLinkedPost = isset($_POST['idLinkedPost']) && $_POST['idLinkedPost'] != '' ? $_POST['idLinkedPost'] : '';

$tabReturn = array();

# ---------------------
# If there is no conversation ID, this is a new conversation to create

if ( $conversation == '' )
{
	$conversation = $messagerie->fAddConversation( $author, $communicant, $idLinkedPost, $typeLinkedPost );
	$tabReturn['conversation'] = $conversation;
}

$sentMessage = $message;

# ---------------------
# Create the new message
# Return true if added, false if not
$statusAdd = $messagerie->fAddMessage( $conversation, strip_tags(stripslashes($message), '<br />'), $author );

# Messages count for pagination
$totalMessages = $messagerie->fGetCountMessages($conversation);
$pagedMax = ceil($totalMessages / NUMBER_OF_MESSAGE);

if ( $statusAdd )
{

	# Set to the other user that he got a new message
	$messagerie->fMarkConversationsAsRead( $communicant, $conversation, 'no' );

	# Notify by e-mail the communicant that he have a new message 
	$communicantData = get_userdata($communicant);
	$authorUserData = get_userdata($author);

	$mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q') . ' <'._EMAIL_NO_REPLY_.'>';
	$mailObject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . get_user_meta( $authorUserData->ID, 'first_name', true ) . ' vous a envoyé un message.';

	add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail

	ob_start();
	include get_template_directory() . '/emails/header.php';
	include get_template_directory() . '/inc/messagerie/email-conversation-nouveau-message.php';
	include get_template_directory() . '/emails/footer.php';
	$message = ob_get_contents();
	ob_end_clean();

	@wp_mail( $communicantData->user_email, $mailObject, $message, $mailHeaders );

	remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail
}
# If there is an error, we write it into the log file
else
{
	$ligneLog = current_time("d/m/y-H:i") . "/ " . "Erreur envoi message - " ;
	$ligneLog .= "Conversation : " . $conversation . " - ";
	$ligneLog .= "Auteur : " . $author . " - ";  
	$ligneLog .= "Destinataire : " . $communicant . " - ";  
	$ligneLog .= "Elément lié : " . $idLinkedPost . " - ";  
	$ligneLog .= "Type d'élément lié : " . $typeLinkedPost . " - "; 
	$ligneLog .= "Message envoyé : " . $sentMessage;  

	$ligneLog .= "\n";

	file_put_contents('../../inc/messagerie/log.txt', $ligneLog, FILE_APPEND);
}

# Update the list of messages
$tabMessages = $messagerie->fGetMessages( $conversation, NUMBER_OF_MESSAGE, 1 );

$tabReturn['display'] = $messagerie->fDisplayListMessages($tabMessages, $communicant);
$tabReturn['status'] = $statusAdd;
$tabReturn['end'] = $pagedMax == 1;

echo json_encode($tabReturn);
?>