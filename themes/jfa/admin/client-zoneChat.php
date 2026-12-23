<?php
/*
Template Name: Espace Client / ZoneChat
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
global $monClientID ,  $moiClient;
global $post;

// _---------------------------------------_
// - PROTECTION
// _---------------------------------------_
if (!$menu_client|| $monClientID == "" || $monClientID <1 ) 
{
    die("Page indisponible");
}

# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');


$laMessagerie = new cMessagerie( ["clientID" => $monClientID] );

$messageSaisie = "";
# ---------------------------------------------------------------
// Si le formulaire a été saisi
# ---------------------------------------------------------------
if (isset($_POST))
{
  if (isset($_POST['messageSend']) && isset($_POST['leMessage']))
  {
      if ($_POST['messageSend'] == 1 && $_POST['leMessage'] != "")
      {
          //echo "saisie";
          $laMessagerie->addMessage( $monClientID, $_POST['leMessage'], "client");
          $messageSaisie = "Votre message a bien été envoyé au gestionnaire de votre centre";

          $moiClient->addInfoHistorique(
                    "Contact via le formulaire interne de l'espace client"
                    // type
                    ,  "contact"
                    // source
                    ,  "client"
                );

          // MAIL AU GERANT
          $argsEmail =    [
                      "from_email"      => get_bloginfo( 'admin_email' )
                    , "from_name"       => get_bloginfo( 'name' )
                    , "email_client"    => $moiClient->getEmail()
                    , "nom_client"      => $moiClient->getPrenomNom()
                    , "debug_echo"      => false
                    , "boxName"         => "" //$leBox->getName()
                    , "leBox"           => "" //$leBox
                    , "laReservation"   => ""// $laReservation
                    , "leClient"        => $moiClient
                ];
          $leMail = new cEmails($argsEmail);                  
          $leMail->sendMail("EC-G01");

          $laMessagerie->getMessagesOfClient();
      }
  }
}



?>
<style type="text/css">
    
@media (min-width: 992px) 
{
  #message-input {
    padding-left: 240px;
    padding-right: 100px;
  }
  #submitcontact { padding:0 20px  }
}
@media (maw-width: 600px) 
{
  #message-input {
    width:100%;
  }

}

#sidenav-inner {
  border-top-left-radius: .5rem;
  border-bottom-left-radius: .5rem;
}



.card .sidenav-backdrop {
  z-index: 10;
}
</style>
<?php

$titlePage = $post->post_title;

/*
    <div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">
        <div class="container  container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'admin/menu.php' ); ?> 
                    </div>
                    <div class="col-12 col-lg-9">
*/
?>                    
                        <div class="row zoneTitreClient ">
                            <div class="col-12">                              
                                <h3 class="float-center bold"><?php echo "Nous contacter";//$titlePage; ?>
                                </h3>
                            </div>
                        </div>
<?php
                        // ----------------------------
                        // CONTENU
                        // ----------------------------
?>
                        <div class="row ">
                            <?php
                            // ----------------------------
                            // COLONNE DE GAUCHE
                            // ----------------------------
?>
                            <div class="col-md-7 col-12 bg-white rounded ">
                                <div class="content bg-white rounded p-2 mb-4">                                    
                                  <!--Section: Messages-->
                                  <section class="inner-content">
<?php
                                    if ($messageSaisie !="")
                                    {
?>                                      
                                      <div data-mdb-alert-init class="alert alert-success" role="alert" data-mdb-color="success">
                                        <?php echo $messageSaisie; ?>
                                      </div>
<?php
                                    }
?>                                    
                                    <div class="d-flex">
                                        <h5 class="card-title ">Historique des échanges</h5>
                                    </div>
     
                                    <hr class="hr"/>

<?php
                                    foreach ($laMessagerie->_tabMessages as $key => $unMessage) 
                                    {
                                        // SI C'EST UN MESSAGE DU CLIENT
                                        $classDiv = "";
                                        $classP   = "";
                                        if ($unMessage["expediteurType"] == "client")
                                        {
                                            $classDiv = "d-flex justify-content-end ms-auto";
                                            $classP   = "p-2 bg-vert-fonce shadow-1-strong text-white rounded-4";
                                             $img = ' <img  src="https://mdbootstrap.com/img/Photos/Avatars/img%20(26).jpg" 
                                              class="rounded-circle ms-2"
                                              style="width: 30px; height: 30px" alt="" />';
                                        
                                        }
                                        if ($unMessage["expediteurType"] == "gerant")
                                        {
                                            $classDiv = "d-flex justify-content-start w-100";
                                            $classP   = "p-2 bg-light rounded-4 shadow-1";
                                            $img = ' <img  src="'._IMG_LOGO_.'" 
                                              class="rounded-circle ms-2"
                                              style="width: 30px; height: 30px" alt="" />'; 
                                        
                                        }
?>
                                      <div class="<?php echo $classDiv; ?>">
                                        
<?php
                                        if ($unMessage["expediteurType"] == "gerant")
                                        {
                                          echo $img;
                                        }
?>                                        
                                        <p class="<?php echo $classP; ?>" style="max-width: 533px">
                                          <?php echo $unMessage["message"]; ?>
                                          <small class="float-right mt-3 ts-08em">

<?php
                                            // pouvoir mettre non lu (seulement les messages des clients)
                                            if ($unMessage["expediteurType"] == "gerant")
                                            {                                            
?>                                        
                                              <a  id      ="unread-<?php echo $unMessage["id"];?>"
                                                  class   = "unreadmessage <?php 
                                                                              if (!$unMessage["readDestinataire"])  
                                                                              {
                                                                                echo " text-yellow ";
                                                                              }
                                                                              else
                                                                              {
                                                                                echo " text-dark ";
                                                                              }

                                                                            ?>"
                                                  data-id = "<?php echo $unMessage["id"];?>"
                                                ><i class="fa-solid fa-envelope<?php if (!$unMessage["readDestinataire"]) echo '-dot'; ?> mr-1"></i>
                                              </a>
  <?php
                                            }
?>                                                 
                                            <?php echo $unMessage["dateObject"]->format("d/m/Y H:i:s"); ?>
                                              
                                            </small>
                                        </p>
                                        
<?php
                                        if ($unMessage["expediteurType"] == "client")
                                        {
                                          echo $img;
                                        }
?>                                        
                                      </div>
<?php                                      
                                    }
?>                                    
                                  </section>
                                  <!--Section: Messages-->

                                  <!--Section: Message input-->
                                  <section id="message-input" class="fixed-bottom card bg-vert-clair">
                                    <div class="card-body">
                                      <form class   = "d-flex"
                                            action  = ""
                                            method  = "post"
                                            >
                                        <input type="hidden" name="messageSend" value="1">
                                        <!-- <button type="button" class="btn btn-secondary px-3" data-mdb-ripple-init>
                                          <i class="fas fa-plus-circle"></i>
                                        </button> -->

                                        <div class="w-100 mx-2">
                                          <textarea class       = "form-control" 
                                                    id          = "leMessage" 
                                                    name        = "leMessage" 
                                                    rows        = "1" 
                                                    placeholder = "Taper votre message"
                                                    onclick="this.rows = '2';"
                                                    onblur="this.rows = '1';"
                                                    ></textarea>
                                        </div>

                                        <button type="submit" id="submitcontact" class="btn btn-amber" data-mdb-ripple-init>
                                          <i class="fas fa-send fa-xl"></i>
                                        </button>
                                      </form>
                                    </div>
                                  </section>
                                  <!--Section: Message input-->                                    

                                </div>   
                            </div>

<?php
                            // ----------------------------
                            // COLONNE DE DROITE
                            // ----------------------------
?>
                            <div class="col-md-5 col-12  ">
                                <div class="content bg-white rounded p-2">

                                    <h5 class="card-title "></h5>

                                </div>

                                    
                            </div>
                        </div>
                    </form>
  
                    </div> 
                </div>

            </div>
            
        </div>       




                            
    <?php //get_footer(); ?>
</div>



<script>
  $(".unreadmessage").on('click',function()
        {    
            var lid = $(this).data("id");

            $.ajax({
                    url: '/wp-content/plugins/6tem9pcn/ajax/messagerie/markAsRead.php', //form.action,
                    type: "post",//form.method,
                    data: {leMessageID:lid},
                    beforeSend: function() {

                    },
                    error: function(resultError) {

                    },
                    success: function(data) 
                    {
                        //console.log(data);
                        if (data.success )
                        {
                            $('#unread-'+lid).html('<i class="fa-solid fa-envelope mr-1"></i>');
                            $('#unread-'+lid).removeClass('text-yellow');
                            $('#unread-'+lid).addClass('text-dark');
                        }
                        
                        return false;
                    }    
                });    
        });
</script>