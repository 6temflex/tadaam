<?php
    global $post, $wpdb,$tabMesCentres;
    global $tabMesResidences , $tabMesResidencesOBJ , $tabMesAppartementsOBJ;
    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author          = get_user_meta($author_id );

    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    //$timestamp  = time() + 3600*(1+date("I"));
    $now_date   = date("Y-m-d");
    $now_time   = date("H:i:s");

?>

    <div class="modal  fade modal-ext" id="modal-add-client" tabindex="-1" role="dialog" aria-labelledby="modal-add-client" aria-hidden="true">
        <div class="modal-fluid modal-dialog" role="document">
            <div class="modal-content b-0 ">
                <div class="row">
                    <div class="col-3 white mr-0" style="background-image: url(<?php echo get_template_directory_uri(); ?>/img/fonds/form-img.jpg)">
                        <div style="position: absolute;
                                      top: 50%;
                                      left: 50%;
                                      transform: translate(-50%, -50%);
                                      -moz-transform: translate(-50%, -50%);
                                      -webkit-transform: translate(-50%, -50%);
                                      -o-transform: translate(-50%, -50%);
                                      -ms-transform: translate(-50%, -50%);
                                      text-align: center;
                                      width: 100%; ">
                                        <h2 class="h1"><?php _e("Fiche résident","6tem9pcn"); ?></h2>
                                        <p><?php _e("Ses informations","6tem9pcn"); ?></p>
                                    </div>
                    </div>
                    <div class="col-9 ml-0 pl-0 b-0">      
                        <form id="formAddResident" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/clients/addClientValidate.php"; ?>"  autocomplete="off">
                            <div class="modal-body pt-0 pb-0">
<?php 
                                // ------------------------------------
                                // VALEURS HIDDEN
                                // ------------------------------------
?>                     
                                <input type="hidden" id="clientDateCreation"  name="clientDateCreation"     value="<?php echo $now_date; ?>">
                                <input type="hidden" id="clientCreePar"    name="clientCreePar"       value="<?php echo $author_id; ?>">
                                <!-- <input type="hidden" id="centreOfUser"  name="centreOfUser"     value="<?php //echo $custom_author['centreOfUser'][0]; ?>"> --> 
 
                                <div class="row ts-09em">
<?php 
                                    // ------------------------------------
                                    // CONTACT INFOS
                                    // ------------------------------------
?>   
                                    <div class="col-6  pt-2">
                                        <h4 class="bold">Informations de contact</h4><hr>
<?php 
                                        // ------------------------------------
                                        // SON NOM
                                        // ------------------------------------
?>                                                                                
                                        <div class="row"> 
                                            <div class="form-group mt-0 col-6">
                                                <label for="clientSonNom">NOM<span class="deep-orange-text">*</span></label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientSonNom" id="clientSonNom" required="required" placeholder="NOM" style="text-transform: uppercase;"  >
                                            </div>
                                            <div class="form-group mt-0 col-6">
                                                <label for="clientSonPrenom">Prénom</label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientSonPrenom" id="clientSonPrenom"  placeholder="" >
                                            </div>  
                                        </div>  
<?php 
                                        // ------------------------------------
                                        // DATES
                                        // ------------------------------------
?>  
                                        <div class="row">                                         
<?php 
                                            // ------------------------------------
                                            // ADMISSION
                                            // ------------------------------------
?>  
                                            <div class="form-group col-6 ">
                                                <label for="clientDateAdmission" class="">Date admission <span class="deep-orange-text">*</span></label>
                                                <input type="date" name="clientDateAdmission" id="clientDateAdmission" class="m-0 form-control form-control-sm datepickerMDB" value="<?php echo date('Y-m-d'); ?>">
                                            </div>    
<?php 
                                            // ------------------------------------
                                            // SON DDN
                                            // ------------------------------------
?>            
                                            <div class="form-group col-6">
                                                <label for="clientDDN">Date de naissance</label>
                                                <input type="date" placeholder="Choisir la date" type="text" name="clientDDN" id="clientDDN" class="m-0 form-control form-control-sm datepickerMDB">
                                            </div> 
                                        </div>

<?php 
                                        // ------------------------------------
                                        // SON SEXE
                                        // ------------------------------------
?>                                            
                                        <div class="row">
                                            <div class="form-group mt-0 col-9">               

                                                <label class="simpleLabel">Genre</label>
                                                <div class="form-check  form-check-inline" data-type="radio">
                                                    <input name="clientSexe" id="clientSexe_Femme" class="form-check-input " type="radio" value="Femme" >
                                                    <label for="clientSexe_Femme">Femme</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input name="clientSexe" id="clientSexe_Homme" class="form-check-input " type="radio" value="Homme">
                                                    <label for="clientSexe_Homme">Homme</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    
                                                    <input name="clientSexe" id="clientSexe_Inconnu" class="form-check-input " type="radio" value="Inconnu" checked="checked">
                                                    <label for="clientSexe_Homme">Inconnu</label>
                                                </div>                          
                                            </div>   
                                        </div>                                          
<?php 
                                        // ------------------------------------
                                        // EMAIL
                                        // ------------------------------------
?>                                      
                                        <div class="row">                                          
                                            <div class="form-group m-0 col-6">
                                                <label for="clientEmail">Son email </label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientEmail" id="clientEmail" placeholder="nom@gmail.com">
                                                <div class="custom-control custom-checkbox  pl-0 ml-0">
                                                    <input type="checkbox" class="custom-control-input" name="clientEmailAutorise" id="clientEmailAutorise" checked="checked">
                                                    <label class="custom-control-label pl-2 ts-08em" for="clientEmailAutorise"> Email autorisé ?</label>
                                                </div>
                                            </div>
<?php 
                                        // ------------------------------------
                                        // SMS
                                        // ------------------------------------
?>                                      
                                                                                 
                                            <div class="form-group m-0 p-0 col-6">
                                                <label for="clientTel">Tél. mobile <span class="deep-orange-text">*</span></label>
                                                <input type="text" class="form-control form-control-sm m-0"  name="clientTel" id="clientTel" placeholder="06..." required="required">
                                                <div class="custom-control custom-checkbox m-0 pl-0 ml-0">

                                                    <input type="checkbox" class="custom-control-input " name="clientAppelAutorise" id="clientAppelAutorise" checked="checked">
                                                    <label class="custom-control-label pl-2 ts-08em" for="clientAppelAutorise"> Appels autorisés ?</label>
                                                </div>    
                                                <div class="custom-control custom-checkbox m-0 pl-0 ml-0">
                                                    <input type="checkbox" class="custom-control-input" name="clientSMSAutorise" id="clientSMSAutorise" checked="checked">
                                                    <label class="custom-control-label pl-2 ts-08em" for="clientSMSAutorise"> SMS autorisés ?</label>
                                                </div>    
<?php
/*                                                
                                                <div class="custom-control custom-checkbox m-0 pl-0 ml-0">
                                                    <input type="checkbox" class="custom-control-input" name="clientWhatsappAutorise" id="clientWhatsappAutorise" checked="checked">
                                                    <label class="custom-control-label pl-2 ts-08em" for="clientWhatsappAutorise"> Whatsapp autorisés ?</label>
                                                    
                                                </div>
<?php
*/
?>  
                                            </div>                                            

                                        </div>        
 <?php 
                                        // ------------------------------------
                                        // Adresse
                                        // ------------------------------------
?>                                      
                                        <div class="row my-1">                                          
                                            <div class="form-group m-0 col-5">
                                                <label for="clientRue">Rue </label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientRue" id="clientRue" placeholder="rue">
                                            </div>

                                            <div class="custom-control custom-checkbox col-3 m-0 p-0">
                                                <label for="clientCP ">CodeP</label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientCP" id="clientCP" placeholder="31000">
                                            </div>
                                            <div class="custom-control custom-checkbox col-3 m-0 p-0">
                                                 <label for="clientVille">Ville</label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientVille" id="clientVille" placeholder="ville">
                                            </div>
                                        </div>   
<?php
/*
                                        <div class="form-group">
                                            <label for="clientMedecinTraitant">Médecin Traitant<span class="deep-orange-text">*</span></label>
                                            <input type="text" class="form-control form-control-sm m-0" name="clientMedecinTraitant" id="clientMedecinTraitant" placeholder="Nom du médecin">
                                        </div> 
<?php
*/
?>                                          
                                    </div>                                    
                                    <div class="col-6 grey lighten-4 pt-2">
<?php 
                                    // ------------------------------------
                                    // GENERAL INFOS
                                    // ------------------------------------
?>   
                                        <h4 class="bold">Informations générales</h4><hr>
                                                              
                                           
                                        <div class="row">
<?php 
                                            // ------------------------------------
                                            // Appartement
                                            // ------------------------------------                                            
?>                                             
                                            <div class="form-group mt-0 col-12">   
                                            <label class="">Centre</label>             
                                                <select name="clientCentreID" 
                                                        id="clientCentreID" 
                                                        <?php /* class=" custom-select custom-select-sm"  */ ?>
                                                        >
                                                    <option value="0">Inconnu</option>
<?php
                                                    //$tabMesAppartementsOBJ = asort($tabMesAppartementsOBJ);
                                                    
                                                    // provisoire ? 
                                                    $tabMesCentresOBJ = [];
                                                    if (!is_array($tabMesCentresOBJ)) $tabMesCentresOBJ = [];
                                                    foreach ($tabMesCentresOBJ as $key => $unAppart) 
                                                    {
?> 
                                                            <option value="<?php echo $unAppart->ID(); ?>">
                                                                <?php 

                                                                    echo $unAppart->getName()
                                                                        ." ("
                                                                        .$unAppart->getResidenceName()
                                                                        .")"; 
                                                                ?>
                                                            </option>
<?php                                                    
                                                    }
?> 
                                                </select>
                                            </div>
                                   
                                        </div>                                       
                                           
                                        <div class="row">
<?php 
                                            // ------------------------------------
                                            // LANGUE
                                            // ------------------------------------
?>     
                                            <div class="form-group mt-0 col-6"> 
                                                <label for="clientLangue">Langue préférée</label>
                                                <select name="clientLangue" id="clientLangue" class="custom-select custom-select-sm">
                                                    <option value="FR">Français</option>  
                                                    <option value="EN">Anglais</option>  
                                                </select>
                                        
                                            </div> 
                                        </div> 
<?php 
                                        // ------------------------------------
                                        // Commentaires
                                        // ------------------------------------
?>                                      
                                        <div class="form-group shadow-textarea mt-0">
                                          <label for="clientCommentaires">Commentaires</label>
                                          <textarea class=" mt-0 form-control z-depth-1" id="clientCommentaires" name="clientCommentaires" rows="3" ></textarea>
                                        </div>
                                    </div>

                                </div>

                           
                            

                            
                            </div>
                       
                       

                            <div class="modal-footer text-xs-center elegant-color ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitAddResident" 
                                        type="" 
                                        class="btn btn-yellow ml-0 mr-1 toggle-disabled" 
                                        >Valider le Client</button>
                                <button class="btn btn-white m-0 noshadow" id="dismissAddClient" data-dismiss="modal">Annuler</button>
                            </div>  
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>


<?php
$post = $initialPost;
?>    
<!-- <script
  src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/js/selectize.min.js"
  integrity="sha512-IOebNkvA/HZjMM7MxL0NYeLYEalloZ8ckak+NDtOViP7oiYzG5vn6WVXyrJDiJPhl4yRdmNAG49iuLmhkUdVsQ=="
  crossorigin="anonymous"
  referrerpolicy="no-referrer"
></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 -->
<script>
 // $( document ).ready(function() {
 //  $("#clientAppartementID").selectize();
 // }); 

//  $(document).ready(function() {
//   $('#clientAppartementID').materialSelect();
// });

</script>
