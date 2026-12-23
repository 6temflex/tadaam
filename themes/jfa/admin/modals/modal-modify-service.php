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

$l_Objet       = new cPrestataire( ['post' => $post] );
    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
    <div class="modal fade modal-ext myBackdrop" id="modal-modify-service" tabindex="-1" role="dialog" aria-labelledby="modal-modify-service" aria-hidden="true">
        <div class="modal-fluid modal-dialog" role="document">
            <div class="modal-content b-0 ">
                <div class="row">
                    <div class="col-3 black text-white mr-0" style="background-image: url()">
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
                                        <h2 class="h1"><?php _e("Modifier un service","6tem9pcn"); ?></h2>
                                        <p id="modifyName"><?php _e("","6tem9pcn"); ?></p>
                                    </div>
                    </div>
                    <div class="col-9 ml-0 pl-0 b-0">                        
                        <form id="formModifyService" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/service/modifyServiceValidate.php"; ?>"  autocomplete="off">
                            <div class="modal-body pt-0 pb-0">
<?php 
                                // ------------------------------------
                                // VALEURS HIDDEN
                                // ------------------------------------
?>                     
                                <input type="hidden" id="clientDateCreation"  name="clientDateCreation" value="<?php echo $now_date; ?>">
                                <input type="hidden" id="clientCreePar"    name="clientCreePar"         value="<?php echo $author_id; ?>">
                                <input type="hidden" id="leServiceID"    name="leServiceID"       value="">
                                <input type="hidden" id="redirectTo"    name="redirectTo"               value="<?php echo $l_Objet->getPermalink()."?i=service"; ?>">
 
                                <div class="row ts-09em">
<?php 
                                    // ------------------------------------
                                    // CONTACT INFOS
                                    // ------------------------------------
?>   
                                    <div class="col-6  pt-2">
                                        <h4 class="bold">Informations générales</h4><hr>
<?php 
                                        // ------------------------------------
                                        // SON NOM
                                        // ------------------------------------

?>                                                                                
                                        <div class="row mb-1">                                          
                                            <div class="form-group m-0 col-6">
                                                <label for="modifyServiceNom">Nom du service</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "modifyServiceNom" 
                                                        id      = "modifyServiceNom" 
                                                        <?php echo $isReadonly; ?>
                                                        >

                                            </div>                                            
                                        </div> 
<?php 
                                        // ------------------------------------
                                        // type presta
                                        // ------------------------------------       
                                        $taxCategories = 'type-prestataire';
                                        $tabAllTerms = get_terms(array('taxonomy' => $taxCategories, 'hide_empty' => false , "parent" => 0));
?>                                          <div class="row">   
                                            <div class="form-group mt-0 col-md-6 col-12">   
                                            <label for="modifyServiceTypePrestation" class=""><?php _e("Type de prestation","6tem9conciergerie");?></label>             
                                                <select name="modifyServiceTypePrestation" id="modifyServiceTypePrestation" class="custom-select custom-select-sm">
                                                    <option value="0"><?php _e("Choisir un type de prestation","6tem9conciergerie"); ?></option>
<?php

                                                    # --------------------------------------------------------------------
                                                    if ( !empty($tabAllTerms) && ! is_wp_error( $tabAllTerms ) ) 
                                                    {
                                                        $tabIdTerms = array();
                                                        if ( sizeof($tabAllTerms) > 0 )
                                                        {

                                                            foreach( $tabAllTerms as $category )
                                                            {
                                                                if (!$category->isOccupe)
                                                                {
?> 
                                                                    <option  class="<?php echo $category->term_id; ?>" value="<?php echo $category->term_id; ?>">
                                                                        <?php 
                                                                            echo ucfirst(strtolower( $category->name) ); 
                                                                        ?>
                                                                    </option>
<?php                                                    
                                                                }    
                                                            }
                                                        }
                                                    }
?> 
                                                    <option value="0"><?php _e("Autre","6tem9conciergerie"); ?></option>
                                                </select>
                                            </div>

                                             <div id="formModifyServiceTypeSecondaire" class="form-group mt-0 col-md-6 col-12 ">   
                                                <label for="demandeSousTypePrestation" class=""><?php _e("Sous type de prestation","6tem9conciergerie");?></label>
                                                <input type="hidden" id="demandeSousTypePrestation" name="demandeSousTypePrestation"  value=""><span id="zoneSousType"></span>
                                             </div>
                                         </div>
 <?php
                                        // ------------------------------------
                                        // Prise En Charge
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="modifyServicePriseEnCharge">Prise En Charge </label>
                                                <textarea  
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "modifyServicePriseEnCharge" 
                                                        id      = "modifyServicePriseEnCharge"                         
                                                        ></textarea>
                                                
                                            </div>
                                        </div>   
 <?php
                                        // ------------------------------------
                                        //Tarifs
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="modifyServiceTarifsNegocies">Tarifs Négociés </label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0" 
                                                        name    = "modifyServiceTarifsNegocies" 
                                                        id      = "modifyServiceTarifsNegocies" 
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
                                                <label for="modifyServiceAvantages">Avantages</label>
                                                <textarea  
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "modifyServiceAvantages" 
                                                        id      = "modifyServiceAvantages"                         
                                                        ></textarea>
                                                
                                            </div>
                                        </div>                                               
                                    </div>                                    
                                    <div class="col-6 grey lighten-4 pt-2 pb-1">
<?php 
                                    // ------------------------------------
                                    // GENERAL INFOS
                                    // ------------------------------------
?>   
                                        <h4 class="bold">Informations commerciales</h4><hr>
 

  
<?php
                                        // ------------------------------------
                                        // kdo resident
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="modifyServiceKdo">Cadeau Résident</label>
                                                <textarea  
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "modifyServiceKdo" 
                                                        id      = "modifyServiceKdo"                         
                                                        ></textarea>
                                                
                                            </div>
                                        </div>  
<?php
                                        // ------------------------------------
                                        // commissionnable
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="modifyServiceCommissionnable">Commissionnable ?</label>
                                                <select  
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "modifyServiceCommissionnable" 
                                                        id      = "modifyServiceCommissionnable" 
                                                        >
                                                        <option value="1">Oui</option>
                                                        <option value="0">Non</option>
                                                </select>
                                                
                                            </div>
                                        </div>  
<?php

                                        // ------------------------------------
                                        // base commissions
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="modifyServiceBaseCommission">Base de calcul des commissions</label>
                                                <select  
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "modifyServiceBaseCommission" 
                                                        id      = "modifyServiceBaseCommission" 
                                                        >
                                                        <option value="quantite">Quantite</option>
                                                        <option value="ht" >Sur le HT</option>
                                                        <option value="ttc">Sur le TTC</option>
                                                </select>
                                                
                                            </div>
                                        </div> 
<?php
        // ------------------------------------
        // montantCommission
        // ------------------------------------       
?>
        <div class="row mt-1">                                               
            <div class="form-group m-0 col-9">
                <label for="modifyServiceMontantCommission">Montant de la commission</label>
                <input  type    = "number"
                        min     = "0"
                        max       ="100" 
                        class   = "form-control form-control-sm m-0 " 
                        name    = "modifyServiceMontantCommission" 
                        id      = "modifyServiceMontantCommission" 
                        value   = ""
                        >
                
            </div>
        </div>  
<?php
        // ------------------------------------
        // cPourcentageommissions
        // ------------------------------------       
?>
        <div class="row mt-1">                                               
            <div class="form-group m-0 col-9">
                <label for="modifyServicePourcentageCommission">Pourcentage de commission</label>
                <input  type    = "number"
                        min     = "0"
                        max       ="100" 
                        class   = "form-control form-control-sm m-0 " 
                        name    = "modifyServicePourcentageCommission" 
                        id      = "modifyServicePourcentageCommission" 
                        value   = ""
                        >
                
            </div>
        </div>  
<?php
        // ------------------------------------
        // TAUX TVA DU SERVICE
        // ------------------------------------       
?>
        <div class="row mt-1">                                               
            <div class="form-group m-0 col-9">
                <label for="modifyServiceTauxTva">Taux de TVA du service (en %)</label>
                <input  type    = "number"
                        min     = "0"
                        max       ="100" 
                        class   = "form-control form-control-sm m-0 " 
                        name    = "modifyServiceTauxTva" 
                        id      = "modifyServiceTauxTva" 
                        value   = ""
                        >
                
            </div>
        </div>  

<?php
        // ------------------------------------
        // commissionCommentaire
        // ------------------------------------       
?>
        <div class="row mt-1">                                               
            <div class="form-group m-0 col-9">
                <label for="modifyServiceCommissionCommentaire">Commentaires Commission</label>
                <textarea  
                        class   = "form-control form-control-sm m-0 " 
                        name    = "modifyServiceCommissionCommentaire" 
                        id      = "modifyServiceCommissionCommentaire"                         
                        ></textarea>
            </div>
        </div>                                          




                                        
                                    </div>

                                </div>

                           
                            

                            
                            </div>
                       
                       

                            <div class="modal-footer text-xs-center elegant-color ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitModifyService" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Modifier le Service</button>
                                <button class="btn btn-white m-0 noshadow" id="dismissModifyService" data-dismiss="modal">Annuler</button>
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
