<?php
$initialpost = $post;

global $wp_query,$menu;
extract( $wp_query->query_vars );
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');


$LeCLIENT = get_query_var('LeCLIENT');
$laMessagerie = get_query_var('laMessagerie');
$messageSaisie = get_query_var('messageSaisie');
//$customPatient = $LeCLIENT->getCustom();//get_query_var('customPatient');
// ------------------------------------------------------------
// Recupération de ses Factures
// ------------------------------------------------------------

// ------------------------------------------------------------
// NB de ses prestations
// ------------------------------------------------------------

// 	En attente Prestataires	Devis en Préparation	Devis envoyé	Devis accepté	"Prestation
// en cours / a suivre"	Prestation terminée	Prestation refusée


	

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

                                          <small class="float-right mt-3 ts-07em">
<?php
                                            // pouvoir mettre non lu (seulement les messages des clients)
                                            if ($unMessage["expediteurType"] == "client")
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
                                                                                echo " text-white ";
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

                                        <button type="submit" class="btn btn-amber px-3 py-2" data-mdb-ripple-init>
                                          <i class="fas fa-send fa-xl"></i>
                                        </button>
                                      </form>
                                    </div>
                                  </section>
                                  <!--Section: Message input-->                                    

                                </div>   


<script>


</script>                                