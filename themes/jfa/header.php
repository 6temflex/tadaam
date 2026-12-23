<?php
// VU MODELE 
if ( !session_id() )
    session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="google-site-verification" content="<?php //echo _GOOGLE_SITE_VERIFICATION_; ?>"/>




<?php
            global $monClientID,$userRole, $moiClient;
    
    // if ( is_user_logged_in() )
    // {
    //     $userId             = get_current_user_id();
    //     $monClientID = get_user_meta($userId, 'clientID', true);
    //     //$user_info = get_user_meta($userId);
    //     $moiClient = new cClient(['ID' => $monClientID]);
    // }
?>
    <link rel="stylesheet" type="text/css" media="print" href="<?php bloginfo('template_url'); ?>/custom/print.css"/>


    <title><?php wp_title(''); ?></title>    
<?php 
	add_action( 'wp_enqueue_scripts', 'fRegisterFront' );

	wp_head(); 
?>
    <?php  //include_once("inc/pixelfacebook.php") ?>
</head>

<body <?php body_class('elegant-color'); ?>>
    <?php  //include_once("inc/analyticstracking.php") ?>
	

	<header id="header">

		<?php get_template_part( 'page-templates/navbar' ); ?>

	</header>  
<?php 
	//get_template_part( 'page-templates/modal', 'register' );
    get_template_part( 'page-templates/modal', 'connexion' );
    //get_template_part( 'page-templates/modal', 'inscription-mail' );
    //get_template_part( 'page-templates/modal', 'recuperer-fiche' );
    //get_template_part( 'page-templates/modal/modal', 'contact-fiche' );


?>