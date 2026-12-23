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
    <meta name="google-site-verification" content="<?php echo _GOOGLE_SITE_VERIFICATION_; ?>"/>

    <link rel="stylesheet" type="text/css" media="print" href="<?php bloginfo('template_url'); ?>/custom/print.css"/>

    <title><?php wp_title(''); ?></title>    

<!-- Google Tag Manager -->

<!-- End Google Tag Manager -->

<?php 
	add_action( 'wp_enqueue_scripts', 'fRegisterFront' );
    add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
	wp_head(); 
?>
</head>

<body <?php body_class(); ?>>
    <?php  //include_once("inc/analyticstracking.php") ?>

<?php  

    $userId             = get_current_user_id();
    global $monClientID,$userRole,$admin;
    $monClientID = get_user_meta($userId, 'clientID', true);

    // jsLogs("userID = ".$userId);
    // jsLogs("monClientID = ".$monClientID);

    // --------------------------------------------------------------------------
    //
    // DROITS DU MENU
    //
    // --------------------------------------------------------------------------
        global $menu_superadmin
             , $menu_gerant
             , $menu_comptable
             , $menu_client;

        $menu_superadmin = $menu_gerant = $menu_comptable = $menu_client = false;

        if (in_array( 'administrator'   , $userRole) )  $menu_superadmin = $menu_gerant = $menu_comptable  = $menu_client    = true;
        if (in_array( 'gerant'  , $userRole) )          $menu_gerant = $menu_comptable  = true;
        if (in_array( 'comptable'       , $userRole) )  $menu_comptable = true;
        if (in_array( 'customer' , $userRole) )         $menu_client    = true;
        if (in_array( 'superadmin', $userRole) )        $menu_superadmin    = true;

        global $isunClient , $isUnAdmin ,  $moiClient;
        $isUnAdmin  = $menu_superadmin;
        $isunClient = ($menu_client && !$menu_comptable );
        $isComptable= ($menu_comptable && !$menu_gerant );
    // --------------------------------------------------------------------------
    //
    // SI ON EST ADMIN OU GERANT ALORS RECUPERATION DES FICHES QUE L'ON GERE
    //
    // --------------------------------------------------------------------------
        // si on est un admin
        if ($isUnAdmin)
        {
            $admin = new cAdministrateur( $userId );
        }
        // --------------------------------------------------------------------------
        //
        // si on est un client
        //
        // --------------------------------------------------------------------------
        else if ($isunClient )
        {
            $moiClient = new cClient( ["ID" => $monClientID  ]);
        }
    // --------------------------------------------------------------------------
    //
    // Inclusion de la bonne page
    //
    // --------------------------------------------------------------------------
    ?>
    <a class="btn noshadow no-waves d-none d-md-block " id="reduceMenu" >
        <i class="fa-duotone fa-arrow-circle-left fa-2x elegant-color"></i>
    </a>

    <div    class="row m-0" 
            id="espaceprive<?php 
                            if ($isunClient) 
                            {
                                echo "_client";
                            }
                        ?>">
        <div    class="d-none d-md-block col-12 col-sm-4 col-md-3 col-lg-2"
                id="espaceprive_un<?php 
                                        if ($isunClient) 
                                        {
                                            echo "_client";
                                        }
                                    ?>"
                >
            <div class="  pb-3" style="position: -webkit-sticky;   position: sticky;  top: 0;">
                <?php  
                    include( 'menu.php' );             
                ?>
            </div> 
        </div>
        <div    class="col-12 col-sm-12 col-md-9 col-lg-10 pt-0 pb-3 px-md-2 " 
                data-wow-delay="0.2s"  
                id="espaceprive_deux<?php 
                                        if ($isunClient) 
                                        {
                                            echo "_client";
                                        }
                                    ?>">

               
	
