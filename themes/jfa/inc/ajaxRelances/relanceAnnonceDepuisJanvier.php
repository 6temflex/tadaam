<?php
require_once('../../../../../wp-load.php'); 
require_once('../../../../../wp-includes/class-wp-user-query.php');
global $wpdb;

add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail

# ---------
$mailHeaders[] = 'From: ' . get_bloginfo( 'name' ) . ' <'._EMAIL_NO_REPLY_.'>';

# Mail for users created 5 days ago
$argsSinceJanuary =  array(
	'post_type' => 'pret-jardin',
	'posts_per_page' => -1,
	'date_query' => array(
		array(
			'after'     => 'March 1st, 2017',
			'before'    => array(
				'year'  => 2017,
				'month' => 7,
				'day'   => 15,
			),
			'inclusive' => true,
		),
	)
);

$postQuerySinceJanuary = new WP_Query( $argsSinceJanuary );

if ( sizeof($postQuerySinceJanuary->posts) > 0 )
{
	foreach ( $postQuerySinceJanuary->posts as $post )
	{

		$custom = get_post_custom( $post->ID );
		$tabImageId = array();

        if ( $custom['image1'][0] != '' )
            $tabImageId[] = $custom['image1'][0];
        if ( $custom['image2'][0] != '' )
            $tabImageId[] = $custom['image2'][0];
        if ( $custom['image3'][0] != '' )
            $tabImageId[] = $custom['image3'][0];

        # If there is no image set
        if ( sizeof($tabImageId) == 0 )
        {

			$prenom = get_userdata( $post->post_author )->first_name;	

			$mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q') . ' <n'._EMAIL_NO_REPLY_.'>';
			$mailHeaders[] = 'Content-Type: text/html';
			$mailObject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] Augmentez vos chances d’être contacté(e) !';

			ob_start();
			include get_template_directory() . '/emails/header.php';
			include get_template_directory() . '/emails/email-relance-image-annonce-2.php';
			include get_template_directory() . '/emails/footer.php';
			$content = ob_get_contents();
			ob_end_clean();

		// @wp_mail( get_the_author_meta( 'user_email', $post->post_author ), $mailObject, $content, $mailHeaders );
		}
	}
}

remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail

?>