<?php
/**
 * Write a comment for a 'fiche-pro' and affect a rating if needed
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    pcn
 * @subpackage pcn/inc/commentRating
 */

require_once( '../../../../../wp-load.php' );
//if ( is_plugin_active( 'cleantalk-spam-protect/cleantalk.php' ) ) require_once('../../../../plugins/cleantalk-spam-protect/inc/cleantalk.class.php');

# -------------------------------------------------
# Get the informations (if logged or not)
# -------------------------------------------------
if ( is_user_logged_in() )
{
	$userID    = get_current_user_id();
	$prenom    = get_user_meta( $userID, 'first_name', true );
	$nom       = get_user_meta( $userID, 'last_name', true );
	$email     = get_userdata( $userID )->user_email;
}
else
{
	$prenom    = isset($_POST['prenom']) ? $_POST['prenom'] : '';
	$nom       = isset($_POST['nom']) ? $_POST['nom'] : '';
	$email     = isset($_POST['email']) ? $_POST['email'] : '';
}

// ----------------------------------------------
// 1 => approuve sans modération
// 0 => nécessite une modération
// ----------------------------------------------
$autoApproveComment = 0;

# -------------------------------------------------
# Check avec cleantalk
# -------------------------------------------------
//$isBlacklisted = fIsEmailBlacklisted($email);

$isBlacklisted = '';

if ( $isBlacklisted == '' )
{
    # -------------------------------------------------
    # Get datas
    # -------------------------------------------------
    $message    = isset($_POST['message'])      ? $_POST['message']     : '';
    $rateValue  = isset($_POST['rateValue'])    ? $_POST['rateValue']   : '';
    $postID     = isset($_POST['postID'])       ? $_POST['postID']      : '';
    $replyto    = isset($_POST['replyto'])      ? $_POST['replyto']     : '';
    $city       = isset($_POST['city'])         ? $_POST['city']        : '';
    # -------------------------------------------------
    # Insert the comment
    # -------------------------------------------------
    $data = array(
        'comment_post_ID'       => $postID,
        'comment_author'        => $prenom . ' ' . $nom,
        'comment_author_email'  => $email,
        'comment_content'       => $message,
        // 'user_id' => 1,
        'comment_agent'         => 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.9.0.10) Gecko/2009042316 Firefox/3.0.10 (.NET CLR 3.5.30729)',
        'comment_date'          => current_time('mysql'),
        'comment_approved'      => $autoApproveComment,//0,
    );

    if ( is_user_logged_in() )    	  $data['user_id'] = $userID;
    if ( $replyto != '' )    	      $data['comment_parent'] = $replyto;

    $commentID = wp_insert_comment($data); // Return the commentID if succeed, else return false


    $post = get_post($postID);
    // --------------------------------------------------
    // Get the post metas
    // --------------------------------------------------
    $custom             = get_post_custom( $post->ID );
    # -------------------------------------------------
    # Send email to the admin
    # -------------------------------------------------
    if ( $commentID && $rateValue != '' )
    {
        //$post = get_post($postID);

        //if ( $post->post_type == CPT_Professionnel::fGetSlug() /*'professionnel-jardin'*/ )
        //{
            $mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q') . ' <'._EMAIL_NO_REPLY_.'>';
            $mailObject = '[LCD - Nouveau commentaire sur une fiche]';

            add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail

            ob_start();
            include get_template_directory() . '/emails/email-admin-avis-revendeur.php';
            $content = ob_get_contents();
            ob_end_clean();
            update_option('admin_email','l.maignot@lecomptoirdietetique.fr');
            $destinataire = array(get_option( 'admin_email' ) , 'dev@6tem9.com');

            @wp_mail( $destinataire, $mailObject, $content, $mailHeaders );

            remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail
        //}
    }
    # -------------------------------------------------
    # Send email to the PRO
    // si : il y a un avis / qu'il est évalué / que la fiche possède un email / et que les commentaires sont autopubliés
    # -------------------------------------------------
    if (false)// $commentID && $rateValue != '' && $custom['email'][0] != '' && $autoApproveComment == 1 )
    {
        if ( $post->post_type == CPT_Revendeur::fGetSlug() )
        {
            $mailHeaders[] = 'From: ' . mb_encode_mimeheader(wp_specialchars_decode(get_bloginfo( 'name' ), ENT_QUOTES), 'UTF-8', 'Q') . ' <'._EMAIL_NO_REPLY_.'>';
            $mailObject = '[LCD - Nouveau commentaire sur une fiche]';

            add_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Activate html in the e-mail

            ob_start();
            include get_template_directory() . '/emails/email-pro-avis-sur-fiche.php';
            $content = ob_get_contents();
            ob_end_clean();

            @wp_mail( $custom['email'][0], $mailObject, $content, $mailHeaders );

            remove_filter( 'wp_mail_content_type', function(){ return 'text/html'; } ); // Deactivate html in the e-mail
        }
    }
    # -------------------------------------------------
    # If there is a rate, we save it
    # -------------------------------------------------
    if ( $commentID && $rateValue != '' )    	add_comment_meta( $commentID, 'rate', $rateValue );
    # -------------------------------------------------
    # Save the city
    # -------------------------------------------------
    if ( $city != '' )        add_comment_meta( $commentID, 'city', $city );

}

echo json_encode( $isBlacklisted ? false : $commentID );        
?>