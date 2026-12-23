<?php
require_once('../../../../../wp-load.php'); 
require_once('../../../../../wp-includes/class-wp-user-query.php');
global $wpdb;

# ---------
add_filter( 'wp_mail_content_type', 'wpmail_content_type' );

$mailHeaders[] = 'From: ' . get_bloginfo( 'name' ) . ' <'._EMAIL_NO_REPLY_.'>';

# Mail for users created 5 days ago
$args5Days =  array(
	'date_query' => array(
		array(
			'after'     => '6 days ago',
			'before'    => '5 days ago',
			'inclusive' => true
		),
	),
);

$userQuery5Days = new WP_User_Query( $args5Days );

if ( sizeof($userQuery5Days->get_results()) > 0 )
{
	foreach ( $userQuery5Days->get_results() as $user )
	{
		$imgURL = get_user_meta($user->ID, 'user_avatar', true);
		$fbId = get_user_meta( $user->ID, '_fb_user_id', true );
		$googleSrc = get_user_meta($userId, 'google_profile_picture', true);
		$gravatar = fValidateGravatar($userEmail);

		# No avatar
		if ( $imgURL == '' && !$fbId && !$googleSrc && !$gravatar )
		{
			 echo $user->ID . '<br />';
			 echo 'No avatar<br />';
		}

		# No description
		if ( get_user_meta( $user->ID, 'description', true ) == '' )
		{
			 echo 'No description<br />';

		}

		n_print($user);

		@wp_mail( $user->user_email, $subject, $message, $mailHeaders );

	}
}

# Mail for users created 15 days ago
$args15Days =  array(
	'date_query' => array(
		array(
			'after'     => '16 days ago',
			'before'    => '15 days ago',
			'inclusive' => true
		),
	),
);

$userQuery15Days = new WP_User_Query( $args15Days );

if ( sizeof($userQuery15Days->get_results()) > 0 )
{
	foreach ( $userQuery15Days->get_results() as $user )
	{
		$imgURL = get_user_meta($user->ID, 'user_avatar', true);
		$fbId = get_user_meta( $user->ID, '_fb_user_id', true );
		$googleSrc = get_user_meta($userId, 'google_profile_picture', true);
		$gravatar = fValidateGravatar($userEmail);

		# No avatar
		if ( $imgURL == '' && !$fbId && !$googleSrc && !$gravatar )
		{
			 echo $user->ID . '<br />';
			 echo 'No avatar<br />';
		}

		# No description
		if ( get_user_meta( $user->ID, 'description', true ) == '' )
		{
			 echo 'No description<br />';

		}
	}
}



  //       ob_start();
  //       include get_template_directory() . '/inc/searchEngine/alerte/email-notification-avertissement.php';
  //       $message = ob_get_contents();
  //       ob_end_clean();


remove_filter ( 'wp_mail_content_type', 'wpmail_content_type' );

?>