<?php 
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

// // --------------------------------------------------------------------------
// //
// // DROITS DU MENU
// //
// // --------------------------------------------------------------------------
// global $menu_superintendant
//      , $menu_intendant
//      , $menu_client;

// $menu_superintendant = $menu_intendant = $menu_client = false;

// if (in_array( 'administrator'   , $userRole) )  $menu_superintendant = $menu_intendant = $menu_client  = true;
// if (in_array( 'superintendant'  , $userRole) )  $menu_superintendant = $menu_intendant = $menu_client = true;
// if (in_array( 'intendant'       , $userRole) )  $menu_intendant = true;
// if (in_array( 'clientprincipal' , $userRole) )  $menu_client    = true;
// if (in_array( 'clientsecondaire', $userRole) )  $menu_client    = true;

// $isUnAdmin  = $menu_intendant;
// $isunClient = ($menu_client && !$menu_intendant );

// --------------------------------------------------------------------------
//
// MES RESIDENCES
// ...
// à faire
// ...
//
// --------------------------------------------------------------------------

// global  $tabMesResidences , $tabMesResidencesOBJ;
// global $tabMesAppartements;
// global $tabMesAppartementsOBJ;
// $tabMesResidences = [];
// $tabMesResidencesOBJ = [];
// $tabMesAppartements = [];
// $tabMesAppartementsOBJ = [];

// // --------------------------------------------------------------------------
// //
// // SI ON EST ADMIN OU GERANT ALORS RECUPERATION DES FICHES QUE L'ON GERE
// //
// // --------------------------------------------------------------------------
// // si on est un admin
// if ($isUnAdmin)
// {
//   // --------------------------------------------------------------------------
//   // LES RESIDENECS
//   // --------------------------------------------------------------------------
//   $hasResidencesEnMeta = get_user_meta( $userId, 'residencesOfUser', true );
//   if (isset($hasResidencesEnMeta) && ($hasResidencesEnMeta !='') )
//   {
//       $tabMesResidences = $hasResidencesEnMeta ;
//       foreach ($tabMesResidences as $key => $value) 
//       {
//           $tabMesResidencesOBJ[] = new cResidence($value);
//       }
//   }
//   // --------------------------------------------------------------------------
//   // ET AUSSI DIRECTEMENT LES APPARTEMENTS
//   // --------------------------------------------------------------------------
//   # All the parameters for the request
//   $args_appt = [];
//   $args_appt['post_type'] = CPT_Appartement::fGetSlug();
//   $args_appt['posts_per_page'] = -1;
//   $args_appt['order'] = 'DESC';
//   //$args_appt['fields'] =  'ids';
//   $args_appt['meta_query'] = array(
//     array(
//       'key' => 'residencePostID',
//       'value' => $tabMesResidences,
//       'compare' => 'IN'
//     ));

//   $tabMesAppartementstmp = get_posts($args_appt);
//   foreach ($tabMesAppartementstmp as $key => $value) 
//   {
//     $tabMesAppartements[] = $value->ID;
//     $tabMesAppartementsOBJ[] = new cAppartement(['post' => $value]);
//   }

// }
// // --------------------------------------------------------------------------
// // si on est un client
// // --------------------------------------------------------------------------
// if ($isunClient )
// {
//     $moiClient = new cClient(["wpUserID" => $userId  ]);
//     $tabMesResidences[] =  $moiClient->getResidenceID(); 
//     $tabMesResidencesOBJ[] = $moiClient->o_Appartement->o_Residence;
// //echo '<pre>';print_r( $moiClient);echo "</pre>";
//     $tabMesAppartements[] = $moiClient->getAppartementID();
//     $tabMesAppartementsOBJ[] = $moiClient->getAppartementObject();
// }



$menu = array
            (
                // ---------------------------------------
                // ACCUEIL ESPACE PRIVE
                // ---------------------------------------
                  'home'    => array(
                                  'href'  => get_page_link( get_page_by_path('espace-personnel-tableau-de-bord', OBJECT, 'page')->ID )
                                , 'icon'  => 'fas fa-home'
                                , 'class' => 'defaultcolorclairtexte'
                                , 'title' => __('Accueil privé','6tem9pcn')
                            )
                // ---------------------------------------
                // MON COMPTE
                // ---------------------------------------
                , 'account' => array(
                                  'href'  => get_page_link( get_page_by_path('espace-personnel-mes-informations', OBJECT, 'page')->ID )
                                , 'icon'  => 'fas fa-address-card'
                                , 'class' => 'defaultcolorclairtexte'
                                , 'title' => __('Mon compte','6tem9pcn')
                            )
                // ---------------------------------------
                // MA FICHE => CONSULTER
                // ---------------------------------------
                // , 'my' => array(
                //                   'href'  => get_permalink($maFiche)
                //                 , 'icon'  => 'far fa-eye'
                //                 , 'class' => 'defaultcolorclairtexte'
                //                 , 'title' => __('Voir ma fiche centre sur le site','6tem9pcn')
                //             )
                // ---------------------------------------
                // MA FICHE => MODIFIER
                // ---------------------------------------
                , 'modify-my' => array(
                                  'href'  => get_home_url(). '/modifier/?pid='.$maFiche->ID
                                , 'icon'  => 'fas fa-pen'
                                , 'class' => 'defaultcolorclairtexte'
                                , 'title' => __('Modifier la fiche','6tem9pcn')
                            )                            
                // ---------------------------------------
                // MA FICHE => MODIFIER
                // ---------------------------------------
                , 'customers' => array(
                                  'href'  => get_post_type_archive_link(CPT_Client::fGetSlug())
                                , 'icon'  => 'far fa-address-book'
                                , 'class' => 'yellow-text'
                                , 'title' => __('Tous les clients','6tem9pcn')
                            )
                // ---------------------------------------
                // MA FICHE => MODIFIER
                // ---------------------------------------
                , 'view-customer' => array(
                                  'href'  => '#'
                                , 'icon'  => 'fas fa-eye'
                                , 'class' => 'yellow-text'
                                , 'title' => __('Voir le client','6tem9pcn')
                            )
                // ---------------------------------------
                // MA FICHE => MODIFIER
                // ---------------------------------------
                , 'add-customer' => array(
                                  'href'  => get_home_url(). '/espace-personnel-creation-dun-client/'
                                , 'icon'  => 'fas fa-user-plus'
                                , 'class' => 'yellow-text'
                                , 'title' => __('Ajouter un client','6tem9pcn')
                            )
                ,'add-customer-modal' => array(
                                  'href'  => '#'
                                , 'icon'  => 'fas fa-user-plus'
                                , 'class' => 'yellow-text'
                                , 'title' => __('Ajouter un Client','6tem9pcn')
                                , 'extra' => ' data-toggle="modal" data-target="#modal-add-client"  ' //data-destinataire="'.$post->ID.'"
                            )  
                ,'modify-customer-modal' => array(
                                  'href'  => '#'
                                , 'icon'  => 'fas fa-user-plus'
                                , 'class' => 'white-text'
                                , 'title' => __('Modifier le Client','6tem9pcn')
                                , 'extra' => ' data-toggle="modal" data-target="#modal-modify-client"  ' //data-destinataire="'.$post->ID.'"
                            )  
                // ---------------------------------------
                // PARAMETRES DU CENTRE
                // ---------------------------------------
                , 'parametres' => array(
                                  'href'  =>  get_home_url(). '/parametrages-et-options-du-centre/'
                                , 'icon'  => 'fas fa-sliders-h'
                                , 'class' => 'red-text'
                                , 'title' => __('Paramètres centre','6tem9pcn')
                            )
                // ---------------------------------------
                // UTILISATEURS DU CENTRE
                // ---------------------------------------
                , 'utilisateurs' => array(
                                  'href'  =>  get_home_url(). '/liste-des-utilisateurs-du-centre/'
                                , 'icon'  => 'fas fa-user-lock'
                                , 'class' => 'white-text'
                                , 'title' => __('Les utilisateurs','6tem9pcn')
                            )
                // ---------------------------------------
                // UTILISATEURS DU CENTRE
                // ---------------------------------------
                , 'add-utilisateur' => array(
                                  'href'  =>  '#'
                                , 'icon'  => 'fas fa-chalkboard-teacher'
                                , 'class' => 'white-text'
                                , 'title' => __('Ajouter un utilisateur','6tem9pcn')
                                , 'extra' => ' data-toggle="modal" data-target="#modal-add-utilisateur" '
                            )
                // ---------------------------------------
                // UTILISATEURS DU CENTRE
                // ---------------------------------------
                , 'modify-utilisateur' => array(
                                  'href'  =>  '#'
                                , 'icon'  => 'fas fa-pen'
                                , 'class' => 'white-text'
                                , 'title' => __('Modifier un utilisateur','6tem9pcn')
                                , 'extra' => ' data-toggle="modal" data-target="#modal-modify-utilisateur" '
                            )
                // ---------------------------------------
                // UTILISATEURS DU CENTRE
                // ---------------------------------------
                , 'delete-utilisateur' => array(
                                  'href'  =>  '#'
                                , 'icon'  => 'fas fa-user-slash'
                                , 'class' => 'white-text'
                                , 'title' => __('Supprimer un utilisateur','6tem9pcn')
                                , 'extra' => ' data-toggle="modal" data-target="#modal-delete-utilisateur" '
                            )
                // ---------------------------------------
                // EXPORTATIONS
                // ---------------------------------------
                , 'exportations' => array(
                                  'href'  =>  get_home_url(). '/exports/'
                                , 'icon'  => 'fas fa-download'
                                , 'class' => 'white-text'
                                , 'title' => __('Exports de données','6tem9pcn')
                                //, 'extra' => ' data-toggle="modal" data-target="#modal-add-abo" '
                            )
                // ---------------------------------------
                // MAILING SMS
                // ---------------------------------------
                ,'mailing-sms' => array(
                                  'href'  => '#'
                                , 'icon'  => 'fas fa-sms'
                                , 'class' => 'yellow-text'
                                , 'title' => __('Mailing SMS','6tem9pcn')
                                , 'extra' => ' data-toggle="modal" data-target="#modal-mailing-SMS"  ' //data-destinataire="'.$post->ID.'"
                            )  
                // ---------------------------------------
                // EXPORTATIONS
                // ---------------------------------------
                , 'sms-gestion' => array(
                                  'href'  =>  get_home_url(). '/page-gestion-des-sms/'
                                , 'icon'  => 'fas fa-money-check-alt'
                                , 'class' => 'white-text'
                                , 'title' => __('Crédits sms','6tem9pcn')
                                //, 'extra' => ' data-toggle="modal" data-target="#modal-add-abo" '
                            )
                // ---------------------------------------
                // ARTICLES A ECRIRE
                // ---------------------------------------
                , 'mes-articles' => array(
                                  'href'  =>  get_home_url(). '/mes-articles-a-ecrire/'
                                , 'icon'  => 'fa fa-pencil-square-o'
                                , 'class' => 'white-text'
                                , 'title' => __('Articles à rédiger','6tem9pcn')
                                //, 'extra' => ' data-toggle="modal" data-target="#modal-add-abo" '
                            )

                
            );



// --------------------------------------------------------------------------
//
// ZONE DU PROFIL
//
// --------------------------------------------------------------------------
?>
<div class="row ">
     <div class="col-2 col-xs-2 col-sm-2 col-lg-12 ">
      <a href="<?php echo get_page_link( pll_get_post(get_page_by_path('espace-personnel-tableau-de-bord', OBJECT, 'page')->ID) ); ?>" class="" title="<?php _e("Dashboard","conciergerie");?>">
        <?php 
            if ($isunClient)
            {
              if ($moiClient->o_Appartement != NULL)
              {
                 if ($moiClient->o_Appartement->o_Residence != NULL)
                 {
                    echo $moiClient->o_Appartement->o_Residence->getLogo( 'img-thumbnail w-64');
                 }
                 else echo '<img src="'._IMG_LOGO_.'" width="100%">';
              }
              else echo '<img src="'._IMG_LOGO_.'" width="100%">';
              
            }
            else
            {
              echo fGetUserAvatar( get_current_user_id(), ' img-thumbnail', '', $userEmail ); 
            }
        ?>
      </a>
    </div>
    <div class="col-6 col-xs-6 col-sm-6 col-lg-12 pt-1 ">

<?php 
    // ----------------------------------------------------------------
    // = TABLEAU DE BORD
    // ----------------------------------------------------------------
?>  
      <a href="<?php echo get_page_link( pll_get_post(get_page_by_path('espace-personnel-tableau-de-bord', OBJECT, 'page')->ID ) ); ?>" class="black-text ml-05 mr-1 " title="<?php _e('Dashboard','conciergerie'); ?>"><i class="fa-sharp fa-light fa-house fa-xl"></i></a>

      <a  href="<?php echo get_page_link( pll_get_post(get_page_by_path('demander-une-prestation', OBJECT, 'page')->ID ) ); ?>" 
          class="mr-1 " 
          title="<?php _e('New Request','conciergerie'); ?>"><i class="fa-solid fa-circle-plus fa-xl"></i></a> 

      <a  href="<?php echo get_page_link( pll_get_post(get_page_by_path('mes-demandes-de-prestations', OBJECT, 'page')->ID ) ); ?>"
          class="black-text" 
          title="<?php _e("Current Requests","conciergerie");?>"><i class="fa-light fa-list-check fa-xl"></i></a> 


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
    <div class="col-4 col-xs-4 col-sm-4 col-lg-12 right-text  pt-1 ">   
<?php

  $tabLanguage = pll_the_languages( array( 'show_flags' => 1,'show_names' => 0 , 'dropdown' => 1 , 
'raw' => 1) ); 
  $rightMenuItem = "";
  if( sizeof($tabLanguage) > 1 )
  {
    $selectedLanguage = '';

    // First we get the active selected language
    foreach($tabLanguage as $language)
    {
      if($language['current_lang'])
        $selectedLanguage = $language;
    }

    $rightMenuItem = '<a href="'.$selectedLanguage['url'].'" class="dropdown-toggle" data-toggle="dropdown">'.$selectedLanguage['flag'].'</a>';      
  
    $rightMenuItem .= '<ul id="languageList" class="dropdown-menu">';

    // Then we show the language selector
    foreach($tabLanguage as $language)
    {

      if(!$language['current_lang'])
      {          
                $rightMenuItem .= '<li class="pl-1 '.implode(' ', $language['classes']).'" >';
                  $rightMenuItem .= '<a href="'.$language['url'].'">';
                    $rightMenuItem .= $language['flag'];
                   // $rightMenuItem .= '&nbsp;'.$language['name'];
                  $rightMenuItem .= '</a>';
                $rightMenuItem .= '</li>';                                          
      }
    }
    
    $rightMenuItem .= '</ul>';
  }
  echo $rightMenuItem;
?>

      <a  href="<?php echo get_page_link( pll_get_post(get_page_by_path('espace-personnel-mes-informations', OBJECT, 'page')->ID ) ); ?>" 
          class="mr-05 ml-05 black-text" 
          title="<?php _e("Change password","conciergerie");?>"><i class="fa-light fa-user-vneck"></i></a>    
<?php 
    // ----------------------------------------------------------------
    // = DECONNEXION
    // ----------------------------------------------------------------
?>
      <?php echo '<a title="deconnexion" href="'.wp_logout_url( home_url() ).'" class=" black-text" title="'.__("Log out","conciergerie").'">'; ?><i class="fa-light fa-right-from-bracket"></i></a>
    </div>
</div>
<?php
    // INSERTION DE MODALES ?


?>