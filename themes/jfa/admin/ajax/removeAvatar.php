<?php

require_once('../../../../../wp-load.php');

$tabRetour = array();
global $current_user;
$userEmail = $current_user->user_email;
$userId = get_current_user_id();

$fbId = get_user_meta( $userId, '_fb_user_id', true );
$googleSrc = get_user_meta($userId, 'google_profile_picture', true);
$validGravatar = fValidateGravatar($userEmail);
$avatarSet = $fbId || $googleSrc || $validGravatar;

update_user_meta( get_current_user_id(), 'user_avatar', '' );
$tabRetour['success'] = true;
$tabRetour['avatarSet'] = $avatarSet;
$tabRetour['avatar'] = fGetUserAvatar( $userId, 'avatar-fluid img-thumbnail mb-lg-1', '', $userEmail );
$tabRetour['avatarSmall'] = fGetUserAvatar( $userId, 'avatar-small', '', $userEmail );

echo json_encode($tabRetour);
?>