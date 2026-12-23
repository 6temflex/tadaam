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
    //$tablePays = $wpdb->prefix.'pays';

$classModify = "";
$isReadonly = "";

    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
    <div class="modal fade modal-ext" id="modal-add-prestataire" tabindex="-1" role="dialog" aria-labelledby="modal-add-prestataire" aria-hidden="true">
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
                                        <h2 class="h1"><?php _e("Fiche prestaire","6tem9pcn"); ?></h2>
                                        <p><?php _e("Ses informations","6tem9pcn"); ?></p>
                                    </div>
                    </div>
                    <div class="col-9 ml-0 pl-0 b-0">                        
                        <form id="formAddPrestataire" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/prestataire/addPrestataireValidate.php"; ?>"  autocomplete="off">
                            <div class="modal-body pt-0 pb-0">
<?php 
                                // ------------------------------------
                                // VALEURS HIDDEN
                                // ------------------------------------
?>                     
                                <input type="hidden" id="clientDateCreation"  name="clientDateCreation"     value="<?php echo $now_date; ?>">
                                <input type="hidden" id="clientCreePar"    name="clientCreePar"       value="<?php echo $author_id; ?>">
                                <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo CPT_Prestataire::fGetSlug(); ?>">
 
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
                                            <div class="form-group m-0 col-6">
                                                <label for="prestataireSociete">Nom/Société</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireSociete" 
                                                        id      = "prestataireSociete" 
                                                        <?php echo $isReadonly; ?>
                                                        >

                                            </div>                                            
                                        </div> 
<?php
                                        // ------------------------------------
                                        // adresse
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="prestataireAdresse">Adresse</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireAdresse" 
                                                        id      = "prestataireAdresse" 
                                                        >
                                                
                                            </div>
                                        </div> 
<?php
                                        // ------------------------------------
                                        // url
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                          
                                            <div class="form-group m-0 col-9">
                                                <label for="prestataireUrl">URL</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireUrl" 
                                                        id      = "prestataireUrl" 
                                                        value   = "https://">

                                            </div>                                            
                                        </div>
<?php
                                        // ------------------------------------
                                        // Langues
                                        // ------------------------------------   
                                        $tabLang = [ 
                                                        "FR" => "Français" ,
                                                        "ANG" => "Anglais" ,
                                                        "IT" => "Italien" ,
                                                        "RU" => "Russe" ,
                                                        "DE" => "Allemand" ,
                                                        "ES" => "Espagnol" ,
                                                        "PT" => "Portugais" ,
                                                        "RO" => "Roumain" ,
                                                        "AR" => "Arabe" ,
                                                        "CI" => "Chinois" ,
                                                        "JP" => "Japonais" ,
                                                    ];    
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-12">
                                                <label for="prestataireLangues">Langues</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireLangues" 
                                                        id      = "prestataireLangues" 
                                                        >
<?php
foreach ($tabLang as $key => $value) 
{
?>
<div class="form-check form-check-inline">
  <input    class="form-check-input ajaxSavePrestataireLang" 
            name="prestataireLanguesCheckbox" 
            type="checkbox" 
            id="prestataireLangues<?php echo $key;?>" 
            value="<?php echo $key;?>" 
            />
  <label class="form-check-label" for="prestataireLangues<?php echo $key;?>"><?php echo $value;?></label>
</div>

<?php
}
?>                                                                                               
                                            </div>
                                        </div>                                               
<?php
                                        // ------------------------------------
                                        // Contact 1 nom
                                        // ------------------------------------       
?>
                                        <div class="row mt-1" style="border-color: #ccc; border-radius: 10px;">  
                                            <h4 class="col-12 text-muted grey-text">Contact n°1</h4>                                        
                                                <div class="form-group m-0 col-4">
                                                    <label for="prestataireContact1Nom">Nom</label>
                                                    <input  type    = "text" 
                                                            class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                            name    = "prestataireContact1Nom" 
                                                            id      = "prestataireContact1Nom" 
                                                            <?php echo $isReadonly; ?>
                                                            >

                                                </div>   
                                                <div class="form-group m-0 col-4">
                                                    <label for="prestataireContact1Tel">Tel</label>
                                                    <input  type    = "text" 
                                                            class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                            name    = "prestataireContact1Tel" 
                                                            id      = "prestataireContact1Tel" 
                                                            <?php echo $isReadonly; ?>
                                                            >

                                                </div>    
                                                <div class="form-group m-0 col-4">
                                                    <label for="prestataireContact1Mail">Mail</label>
                                                    <input  type    = "text" 
                                                            class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                            name    = "prestataireContact1Mail" 
                                                            id      = "prestataireContact1Mail" 
                                                            >

                                                </div>   
                                                                              
                                        </div>   
<?php
                                        // ------------------------------------
                                        // Contact 2
                                        // ------------------------------------       
?>
                                        <div class="row">  
                                            <h4 class="col-12 text-muted grey-text">Contact n°2</h4>                                             
                                            <div class="form-group m-0 col-4">
                                                <label for="prestataireContact2Nom">Nom</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireContact2Nom" 
                                                        id      = "prestataireContact2Nom"  
                                                            >

                                            </div>   
                                            <div class="form-group m-0 col-4">
                                                <label for="prestataireContact2Tel">Tel</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireContact2Tel" 
                                                        id      = "prestataireContact2Tel"  
                                                            >

                                            </div>    
                                            <div class="form-group m-0 col-4">
                                                <label for="prestataireContact2Mail">Mail</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireContact2Mail" 
                                                        id      = "prestataireContact2Mail"  
                                                            >

                                            </div>                                           
                                        </div> 

                                             
                                    </div>                                    
                                    <div class="col-6 grey lighten-4 pt-2">
<?php 
                                    // ------------------------------------
                                    // GENERAL INFOS
                                    // ------------------------------------
?>   
                                        <h4 class="bold">Informations commerciales</h4><hr>
                                                              
 <?php
                                        // ------------------------------------
                                        // Horaires
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="prestataireHoraires">Horaires </label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireHoraires" 
                                                        id      = "prestataireHoraires" 
                                                        >
                                                
                                            </div>
                                        </div>
<?php
                                        // ------------------------------------
                                        // Disponibilités
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-6">
                                                <label for="prestataireJoursSemaineDisponibles">Jours Semaine Disponible</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireJoursSemaineDisponibles" 
                                                        id      = "prestataireJoursSemaineDisponibles" 
                                                        >
                                                
                                            </div>
                                            <div class="form-group m-0 col-6">
                                                <label for="prestataireDatesIndisponible">Dates Disponibles</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireDatesIndisponible" 
                                                        id      = "prestataireDatesIndisponible" 
                                                        >
                                                
                                            </div>
                                        </div>  
  
 <?php
                                        // ------------------------------------
                                        // Prise En Charge
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="prestatairePriseEnCharge">Prise En Charge </label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestatairePriseEnCharge" 
                                                        id      = "prestatairePriseEnCharge" 
                                                        >
                                                
                                            </div>
                                        </div>   
 <?php
                                        // ------------------------------------
                                        //Tarifs
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="prestataireTarifsNegocies">Tarifs Négociés </label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireTarifsNegocies" 
                                                        id      = "prestataireTarifsNegocies" 
                                                        >
                                                
                                            </div>
                                        </div>   
<?php
                                        // ------------------------------------
                                        //avantages
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="prestataireAvantages">Avantages</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireAvantages" 
                                                        id      = "prestataireAvantages" 
                                                        >
                                                
                                            </div>
                                        </div>   

  
<?php
                                        // ------------------------------------
                                        // kdo resident
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="prestataireKdo">Cadeau Résident</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireKdo" 
                                                        id      = "prestataireKdo" 
                                                        >
                                                
                                            </div>
                                        </div>  
<?php
                                        // ------------------------------------
                                        // tarifsPreferentielsStaffCIP
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="prestataireTarifsPreferentielsStaffCIP">Tarifs préférentiels Staff CIP</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireTarifsPreferentielsStaffCIP" 
                                                        id      = "prestataireTarifsPreferentielsStaffCIP" 
                                                        >
                                                
                                            </div>
                                        </div> 
<?php
                                        // ------------------------------------
                                        // commissions
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="prestataireBaseCommission">Base de calcul des commissions</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "prestataireBaseCommission" 
                                                        id      = "prestataireBaseCommission" 
                                                        >
                                                
                                            </div>
                                        </div> 




                                        
                                    </div>

                                </div>

                           
                            

                            
                            </div>
                       
                       

                            <div class="modal-footer text-xs-center elegant-color ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitAddPrestataire" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Valider le prestataire</button>
                                <button class="btn btn-white m-0 noshadow" id="dismissAddPrestataire" data-dismiss="modal">Annuler</button>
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
