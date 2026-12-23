<?php
require_once('../../../../../../wp-load.php'); 
global $wpdb;

# ---------
add_filter( 'wp_mail_content_type', 'wpmail_content_type' );

# ---------
$alertSearchEngine = new alertSearchEngine();
$tabAlerte = $alertSearchEngine->activeAlerts( 'annonce-jardinier' );

$tabEnvoie = array();
foreach( $tabAlerte as $alerte ) 
{
	$tabEnvoie[$alerte->signature]['destinataire'][] = array( 'email'=>$alerte->email, 'id'=>$alerte->id, 'nomAlerte'=>$alerte->nomAlerte, 'dateFin' => $alerte->dateFin );
	$tabEnvoie[$alerte->signature]['critere'] = $alerte->critere;
	$tabEnvoie[$alerte->signature]['url'] = $alerte->url;
	$tabEnvoie[$alerte->signature]['typeAlerte'] = $alerte->typeAlerte;
	$tabEnvoie[$alerte->signature]['dateFin'] = $alerte->dateFin;
	$tabEnvoie[$alerte->signature]['localisation'] = explode(',', $alerte->localisation);
	$tabEnvoie[$alerte->signature]['bounds'] = explode(',', $alerte->bounds);
}
unset( $tabAlerte );

# ---------
# Moteur de recherche
$searchEngine = new searchEngine();
$activationFiltreAlerte = true; // Active dans le moteur de recherche le filtre sur la date de creation de l'element

# ---------
# Construction des mails
foreach ( $tabEnvoie as $signature => $value )
{

	$tabArgsNewRequete['lng'] = array(
			'key'     => 'lat',
			'value'   => array( $value['bounds'][2], $value['bounds'][0] ),
			'type'    => 'DECIMAL(10,3)',
			'compare' => 'BETWEEN',
		);

	$tabArgsNewRequete['lat'] = array(
			'key'     => 'lng',
			'value'   => array( $value['bounds'][3], $value['bounds'][1] ),
			'type'    => 'DECIMAL(10,3)',
			'compare' => 'BETWEEN',
		);

	$searchEngine->fInitFilterMetaQuerySearchEngine( $tabArgsNewRequete );
	$args['critere'] = $value['critere']; // Envoie les criteres au moteur de recherche
	$args['activationFiltreAlerte'] = true;
	$queryPost = $searchEngine->fRequestGenerator( $args );

	if ( $queryPost->found_posts!=0 )
	{
		foreach ( $value['destinataire'] as $key => $tabDestinataire ) 
		{
			$mailHeaders[] = 'From: ' . get_bloginfo( 'name' ) . ' <'._EMAIL_NO_REPLY_.'>';
			$mailObject = '['._SITENAME_.'] Votre alerte e-mail ' . stripslashes($tabDestinataire['nomAlerte']);
			$dateFin = new DateTimeFrench( $tabDestinataire['dateFin'] );
			
            $nouvelElementTexte = $queryPost->found_posts>1 ? $queryPost->found_posts . ' nouveaux jardiniers en recherche de jardin' : '  nouveau jardinier en recherche de jardin';
			$typeTexte = 'les jardiniers en recherche';

	        ob_start();
	        include get_template_directory() . '/emails/header.php';
	        include get_template_directory() . '/inc/searchEngine/alerte/email/email-notification-alerte.php';
	        include get_template_directory() . '/emails/footer.php';
	        $message = ob_get_contents();
	        ob_end_clean();
			@wp_mail( $tabDestinataire['email'], $mailObject, $message, $mailHeaders );
		}
	}
}
remove_filter ( 'wp_mail_content_type', 'wpmail_content_type' );

?>