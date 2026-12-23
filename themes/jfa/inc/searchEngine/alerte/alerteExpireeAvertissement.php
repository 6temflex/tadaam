<?php
require_once('../../../../../../wp-load.php'); 
global $wpdb;

# ---------
add_filter( 'wp_mail_content_type', 'wpmail_content_type' );

$alertSearchEngine = new alertSearchEngine();

$dateNouvellefin = new DateTimeFrench();
$dateNouvellefin->modify( '+3 month' );

# ---------
# ALERTE EXPIRANT DANS 15 JOUR
$dateFin = new DateTimeFrench();
$dateFin->modify( '+15 days' );
$tabAlerte = $alertSearchEngine->expiredAlerts( $dateFin );

if ( sizeof($tabAlerte)>0 )
{
	foreach( $tabAlerte as $alerte ) 
	{
		$mailHeaders[] = 'From: ' . get_bloginfo( 'name' ) . ' <'._EMAIL_NO_REPLY_.'>';
		$mailObject = '['._SITENAME_.'] Expiration de mon alerte e-mail ' . stripslashes($alerte->nomAlerte);

        ob_start();
        include get_template_directory() . '/inc/searchEngine/alerte/email-notification-avertissement.php';
        $message = ob_get_contents();
        ob_end_clean();

		@wp_mail( $alerte->email, $mailObject, $message, $mailHeaders );
	}
}

# ---------
# ALERTE EXPIRANT DANS 1 JOUR
$dateFin = new DateTimeFrench();
$dateFin->modify( '+1 days' );
$tabAlerte = $alertSearchEngine->expiredAlerts( $dateFin );

if ( sizeof($tabAlerte)>0 )
{
	foreach( $tabAlerte as $alerte ) 
	{
		$mailHeaders[] = 'From: ' . get_bloginfo( 'name' ) . ' <'._EMAIL_NO_REPLY_.'>';
		$mailObject = '['._SITENAME_.'] Expiration de mon alerte e-mail ' . stripslashes($alerte->nomAlerte);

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

        ob_start();
        include get_template_directory() . '/inc/searchEngine/alerte/email/email-notification-avertissement.php';
        $message = ob_get_contents();
        ob_end_clean();

		@wp_mail( $alerte->email, $mailObject, $message, $mailHeaders );
	}
}
remove_filter ( 'wp_mail_content_type', 'wpmail_content_type' );

?>