<?php

require_once('../../../../../wp-load.php');
// require_once('../../../../../wp-includes/pluggable.php');
// require_once('../../../../../wp-includes/theme.php');
// require_once  get_template_directory() . '/inc/messagerie/messagerie.class.php';
// 
// $messagerie = new messagerie();
// 
$idCommunicant = isset($_POST['idCommunicant']) && $_POST['idCommunicant'] != '' ? $_POST['idCommunicant'] : '';
$motif = isset($_POST['motif']) && $_POST['motif'] != '' ? $_POST['motif'] : '';

# ----------------------------------------------------------------------
# Increment the report count

# Get meta key, returns false if it doesn't exist
$reportCount = get_user_meta( $idCommunicant, 'reportCount', true );

# Test for false and set to default
if ( false === $reportCount )
    $reportCount = 0;

# Increment and update
update_user_meta( $idCommunicant, 'reportCount', ++$reportCount );

# ----------------------------------------------------------------------
# Add current user in the array of user which have reported this user
# Avoid mass reporting by the same user

$tabUserReport = get_user_meta( $idCommunicant, 'tabUserReport', true );

if ( false === $tabUserReport )
    $tabUserReport = array();

$tabUserReport[] = get_current_user_id();

update_user_meta( $idCommunicant, 'tabUserReport', $tabUserReport );

# ----------------------------------------------------------------------
# Send an e-mail to the administrator

$communicant = get_user_by( 'id', get_current_user_id() );
$emailUser = communicant->user_email;
$firstname = communicant->first_name;
$lastname = communicant->last_name;
$headers[] = 'From: '. mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q')  .' <' . get_bloginfo( 'admin_email' ) . '>';

# Email
$subject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . 'Une annonce a été supprimée';		
$message = 'Bonjour, un jardinaute vient d\'être signalé.<br /><br />';
$message .= '<strong>Motif : </strong>' . $motif . '<br />';
$message .= '<strong>Nombre de signalements : </strong>' . $reportCount . '<br />';

add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail
wp_mail( $emailUser, $subject, $message, $headers );
remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail

echo json_encode(true);

?>