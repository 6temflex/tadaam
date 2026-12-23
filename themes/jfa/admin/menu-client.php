<?php 

die('2');

// ----------------------------------
// MENU ADMIN
// ----------------------------------
global $current_user;
$pagename = get_query_var('pagename'); 
if (is_archive()) $pagename = get_post_type();


// ----------------------------------
// USER INFO
// ----------------------------------
$postEdit = isset( $_GET['pid'] ) && $_GET['pid'] != '' ? get_post($_GET['pid']) : '';
$userId             = get_current_user_id();
$userData           = get_userdata( $userId );
$userEmail          = $current_user->user_email;
$userRole           = $current_user->roles;
$firstname          = get_user_meta( $userId, 'first_name', true );
$lastname          = get_user_meta( $userId, 'last_name', true );
$avatarUrl          = get_user_meta($userId, 'user_avatar', true);
// $fbId               = get_user_meta( $userId, '_fb_user_id', true );
// $googleSrc          = get_user_meta($userId, 'google_profile_picture', true);
$validGravatar      = fValidateGravatar($userEmail);
$avatarSet          = $avatarUrl != '' || $fbId || $googleSrc || $validGravatar;
$description        = get_user_meta( $userId, 'description', true );

$last_login         = get_user_meta( $userId, 'last_login', true );

$tabOptionsAnnuaire = get_option( 'tabOptionsAnnuaire', '' );

// Si c'est un client il nous faut le client ID de l'user
// global $monClientID;
// $monClientID = get_user_meta($userId, 'clientID', true);

        die("oui un client");


// --------------------------------------------------------------------------
//
// ZONE DU PROFIL
//
// --------------------------------------------------------------------------
?>
<div class="row container-fluid m-0"
     style="">
     <div class="col-3 col-xs-2 col-sm-2 col-lg-12 p-0 m-0">
      <a href="<?php echo get_page_link( get_page_by_path('espace-personnel-tableau-de-bord', OBJECT, 'page')->ID) ; ?>" class="" title="<?php _e("Dashboard","conciergerie");?>">
        <?php 
            if ($isunClient)
            {
               echo '<img src="'._IMG_LOGO_ADMIN_.'" width="100%">';
              
            }
            else
            {
              echo fGetUserAvatar( get_current_user_id(), ' img-thumbnail', '', $userEmail ); 
            }
        ?>
      </a>
    </div>
    <div class="col-7 col-xs-6 col-sm-6 col-lg-12 pt-05 text-black ">

<?php 
    // ----------------------------------------------------------------
    // = TABLEAU DE BORD
    // ----------------------------------------------------------------
?>  
      <a    href="<?php echo get_page_link( get_page_by_path('espace-personnel-tableau-de-bord', OBJECT, 'page')->ID ) ; ?>" 
            class="text-black ml-05 mr-1 " 
            title="<?php _e('Dashboard','conciergerie'); ?>"
            ><i class="fa-sharp fa-light fa-box "></i></a>

      <a  href="<?php echo get_page_link( get_page_by_path('espace-client-mes-factures/', OBJECT, 'page')->ID ) ; ?>" 
          class="mr-1 text-black" 
          title="<?php _e('Factures','conciergerie'); ?>"><i class="fa-light fa-file-invoice "></i></a> 

      <a  href="<?php echo get_home_url().'/espace-client-mes-informations-personnelles' ;?>"
          class="mr-1 text-black" 
          title="<?php _e("Mes informations","conciergerie");?>"><i class="fa-light fa-user-vneck "></i></a> 
        
        <a  href="<?php echo get_home_url().'/client-ajouter-une-carte' ;?>"
          class="mr-1 text-black" 
          title="<?php _e("Moyen de paiement","conciergerie");?>"><i class="fa-light fa-credit-card "></i></a> 

        <a  href="<?php echo get_home_url().'/espace-client-nous-contacter' ;?>" 
          class="mr-1 text-black" 
          title="<?php _e("Contact","conciergerie");?>"><i class="fa-light fa-message-middle"></i></a>

        <a  href="<?php echo get_home_url() ;?>" 
          class="text-black" 
          title="<?php _e("Retour site public","conciergerie");?>"><i class="fa-light fa-person-walking-arrow-loop-left"></i></a>


<?php
    set_query_var( 'pagename' , $pagename ); 

    // -----------------------------------------------------------
    // CLIENTS only
    // -----------------------------------------------------------
    if ($menu_client)
    { 
      //  get_template_part( 'admin/page-templates/menus/menu','client' ); 
    } 
    // ----------------------------------------------------------------
    // = MES INFOS DE COMPTE
    // ----------------------------------------------------------------
?>  
    </div>
    <div class="col-2 col-xs-4 col-sm-4 col-lg-12 right-text text-right  pt-05">   
<?php

  $rightMenuItem = "";

  echo $rightMenuItem;
?>
       
         
<?php 
    // ----------------------------------------------------------------
    // = DECONNEXION
    // ----------------------------------------------------------------
?>
      <?php echo '<a title="deconnexion" href="'.wp_logout_url( home_url() ).'" class=" black-text" title="'.__("Log out","conciergerie").'">'; ?><i class=" mr-05 fa-light fa-right-from-bracket"></i></a>
    </div>
</div>
<?php
    // INSERTION DE MODALES ?


?>