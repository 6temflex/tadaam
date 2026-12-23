<?php

require_once('../../../../../wp-load.php');

$messageReason = '';
$reason = isset($_POST['reason']) && $_POST['reason'] != '' ? $_POST['reason'] : '';
$extraInfo = isset($_POST['extraInfo']) && $_POST['extraInfo'] != '' ? $_POST['extraInfo'] : '';
$removeLink = isset($_POST['removeLink']) && $_POST['removeLink'] != '' ? $_POST['removeLink'] : '';

$incrementDynamicCountTradeDone = false;

if ( $reason == 'jardinierTrouve' )
{
	$messageReason = 'Un jardinier a été trouvé.';
	$incrementDynamicCountTradeDone = true;
}
else if ( $reason == 'jardinTrouve' )
{
	$messageReason = 'Un jardin a été trouvé.';
	$incrementDynamicCountTradeDone = true;
}
else if ( $reason == 'grainesTrouve' )
{
	$messageReason = 'Des graines ont été trouvées / données / échangées.';
	$incrementDynamicCountTradeDone = true;
}
else if ( $reason == 'vieilleAnnonce' )
	$messageReason = 'L\'annonce n\'est plus d\'actualité.';
else if ( $reason == 'autreRaison' )
	$messageReason = 'Autre raison.';

if ( $incrementDynamicCountTradeDone )
{
	$dynamicCountTradeDone = get_option( 'dynamicCountTradeDone', 0 );
	update_option( 'dynamicCountTradeDone', $dynamicCountTradeDone + 1 );
}

global $wpdb;
$user = get_user_by( 'id', get_current_user_id() );
$headers[] = 'From: '. mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q')  .' <' . get_bloginfo( 'admin_email' ) . '>';

# Email
$subject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . 'Une annonce a été supprimée';		
$message = 'Bonjour, un internaute a supprimé une de ses annonces<br /><br />';
$message .= '<strong>Utilisateur : </strong><a href="' . get_author_posts_url( get_current_user_id() )  . '">' . $user->first_name . ' ' . $user->last_name . '</a><br />';
$message .= '<strong>E-mail : </strong>' . $user->user_email . '<br />';
$message .= '<strong>Motif : </strong>' . $messageReason . '<br />';
$message .= $extraInfo != '' ? '<strong>Informations complémentaires : </strong>' . $extraInfo . '<br />' : '';

add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail
wp_mail( get_bloginfo( 'admin_email' ), $subject, stripslashes($message), $headers );
remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail

echo json_encode($removeLink, JSON_UNESCAPED_SLASHES);
        
?>