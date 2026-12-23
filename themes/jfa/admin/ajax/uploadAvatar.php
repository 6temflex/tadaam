<?php

require_once('../../../../../wp-load.php');
require_once('../../../../../wp-admin/includes/file.php');

$tabRetour = array();

if ($_FILES["user_avatar"]["error"] == UPLOAD_ERR_OK) 
{
	$handleUpload = wp_handle_upload( $_FILES["user_avatar"], array('test_form' => FALSE) );

	# Set up options array to add this file as an attachment
    $attachment = array(
        'post_mime_type' => $handleUpload['type'],
        'post_title' => 'Avatar -  ' . get_current_user_id(),
        'post_content' => '',
        'post_status' => 'inherit'
    );

    # Run the wp_insert_attachment function. This adds the file to the media library and generates the thumbnails. If you wanted to attch this image to a post, you could pass the post id as a third param and it'd magically happen.
    $attachID = wp_insert_attachment( $attachment, $handleUpload['file'] );
    require_once(ABSPATH . "wp-admin" . '/includes/image.php');
    $attachData = wp_generate_attachment_metadata( $attachID, $handleUpload['file'] );
    wp_update_attachment_metadata($attachID, $attachData);

    $urlAvatar = wp_get_attachment_image_src($attachID, 'thumbnail')[0];

	update_user_meta( get_current_user_id(), 'user_avatar', $urlAvatar );

	$tabRetour['success'] = true;
	$tabRetour['url'] = $urlAvatar;
}
else
{
	$tabRetour['success'] = false;
}


    echo json_encode($tabRetour);
?>