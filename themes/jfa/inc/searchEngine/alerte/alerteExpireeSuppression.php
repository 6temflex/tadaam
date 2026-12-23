<?php
require_once('../../../../../../wp-load.php'); 
global $wpdb;

# ---------
add_filter( 'wp_mail_content_type', 'wpmail_content_type' );

$alertSearchEngine = new alertSearchEngine();

# ---------
# Requete listant les aletes 
$dateFin = new DateTime();
$dateFin->modify( '-1 days' );
$tabAlerte = $alertSearchEngine->removeExpiredAlerts( $dateFin );

if ( $tabAlerte!==false && sizeof($tabAlerte)>0 )
{
	foreach( $tabAlerte as $alerte ) 
	{
		switch ( $alerte->typeAlerte )
		{
			case 'pret-jardin':
				$typeTexte = 'les jardins disponibles';
				break;
			case 'annonce-jardinier':
				$typeTexte = 'les jardiniers en recherche';
				break;
			case 'echange-graines':
				$typeTexte = 'les échanges de graines';
				break;
		}

		$mailHeaders[] = 'From: ' . get_bloginfo( 'name' ) . ' <'._EMAIL_NO_REPLY_.'>';
		$mailObject = '['._SITENAME_.'] Votre alerte e-mail ' . stripslashes($alerte->nomAlerte);

        ob_start();
        include get_template_directory() . '/emails/header.php';
        include get_template_directory() . '/inc/searchEngine/alerte/email/email-notification-suppression.php';
		include get_template_directory() . '/emails/footer.php';
        $message = ob_get_contents();
        ob_end_clean();

		@wp_mail( $alerte->email, $mailObject, $message, $mailHeaders );
	}
}
remove_filter ( 'wp_mail_content_type', 'wpmail_content_type' );
?>