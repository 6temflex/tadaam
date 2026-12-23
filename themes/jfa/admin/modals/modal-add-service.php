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
    <div class="modal fade modal-ext myBackdrop" id="modal-add-service" tabindex="-1" role="dialog" aria-labelledby="modal-add-service" aria-hidden="true">
        <div class="modal-fluid modal-dialog" role="document">
            <div class="modal-content b-0 ">
                <div class="row">
                    <div class="col-3 black text-white mr-0" style="background-image: url(<?php //echo get_template_directory_uri(); ?>/img/fonds/form-img.jpg)">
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
                                        <h2 class="h1"><?php _e("Ajouter un service","6tem9pcn"); ?></h2>
                                        <p><?php _e("","6tem9pcn"); ?></p>
                                    </div>
                    </div>
                    <div class="col-9 ml-0 pl-0 b-0">                        
                        <form id="formAddService" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/service/addServiceValidate.php"; ?>"  autocomplete="off">
                            <div class="modal-body pt-0 pb-1">
<?php 
                                // ------------------------------------
                                // VALEURS HIDDEN
                                // ------------------------------------
?>                     
                                <input type="hidden" id="clientDateCreation"  name="clientDateCreation" value="<?php echo $now_date; ?>">
                                <input type="hidden" id="clientCreePar"    name="clientCreePar"         value="<?php echo $author_id; ?>">
                                <input type="hidden" id="lePrestataireID"    name="lePrestataireID"       value="<?php echo $l_Objet->ID(); ?>">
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
                                        <div class="row">                                          
                                            <div class="form-group m-0 col-6">
                                                <label for="serviceNom">Nom du service</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "serviceNom" 
                                                        id      = "serviceNom" 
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
?>                                         
                                        <div class="row">   
                                            <div class="form-group mt-0 col-md-6 col-12">   
                                            <label for="serviceTypePrestation" class=""><?php _e("Type de prestation","6tem9conciergerie");?></label>             
                                                <select name="demandeTypePrestation" id="demandeTypePrestation" class="custom-select custom-select-sm">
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
                                                                    <option value="<?php echo $category->term_id; ?>">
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

                                             <div id="formServiceTypeSecondaire" class="form-group mt-0 col-md-6 col-12 "> 
                                                <div id="formDemandeTypeSecondaireValue">Choisissez un type de prestation pour afficher le sous-type</div>
                                             </div>
                                         </div>

 <?php
                                        // ------------------------------------
                                        // Prise En Charge
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="servicePriseEnCharge">Prise En Charge </label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "servicePriseEnCharge" 
                                                        id      = "servicePriseEnCharge" 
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
                                                <label for="serviceTarifsNegocies">Tarifs Négociés </label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "serviceTarifsNegocies" 
                                                        id      = "serviceTarifsNegocies" 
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
                                                <label for="serviceAvantages">Avantages</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "serviceAvantages" 
                                                        id      = "serviceAvantages" 
                                                        >
                                                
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
                                                <label for="serviceKdo">Cadeau Résident</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "serviceKdo" 
                                                        id      = "serviceKdo" 
                                                        >
                                                
                                            </div>
                                        </div>  
<?php
                                        // ------------------------------------
                                        // tarifsPreferentielsStaffCIP
                                        // ------------------------------------       
/*
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="serviceTarifsPreferentielsStaffCIP">Tarifs préférentiels Staff CIP</label>
                                                <input  type    = "text" 
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "serviceTarifsPreferentielsStaffCIP" 
                                                        id      = "serviceTarifsPreferentielsStaffCIP" 
                                                        >
                                                
                                            </div>
                                        </div> 
<?php
*/
?>
 
<?php
                                        // ------------------------------------
                                        // commissionnable
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="serviceCommissionnable">Commissionnable ?</label>
                                                <select  
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "serviceCommissionnable" 
                                                        id      = "serviceCommissionnable" 
                                                        >
                                                        <option value="1">Oui</option>
                                                        <option value="0">Non</option>
                                                </select>
                                                
                                            </div>
                                        </div>  

<?php
                                        // ------------------------------------
                                        // commissions
                                        // ------------------------------------       
?>
                                        <div class="row mt-1">                                               
                                            <div class="form-group m-0 col-9">
                                                <label for="serviceBaseCommission">Base de calcul des commissions</label>
                                                <select  
                                                        class   = "form-control form-control-sm m-0 <?php echo $classModify; ?>" 
                                                        name    = "serviceBaseCommission" 
                                                        id      = "serviceBaseCommission" 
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
                                                <label for="serviceMontantCommission">Montant de la commission</label>
                                                <input  type    = "number"
                                                        min     = "0"
                                                        max       ="100" 
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "serviceMontantCommission" 
                                                        id      = "serviceMontantCommission" 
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
                                                <label for="servicePourcentageCommission">Pourcentage de commission</label>
                                                <input  type    = "number"
                                                        min     = "0"
                                                        max       ="100" 
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "servicePourcentageCommission" 
                                                        id      = "servicePourcentageCommission" 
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
                                                <label for="serviceTauxTva">Taux de TVA du service (en %)</label>
                                                <input  type    = "number"
                                                        min     = "0"
                                                        max       ="100" 
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "serviceTauxTva" 
                                                        id      = "serviceTauxTva" 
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
                                                <label for="serviceCommissionCommentaire">Commentaires Commission</label>
                                                <textarea  
                                                        class   = "form-control form-control-sm m-0 " 
                                                        name    = "serviceCommissionCommentaire" 
                                                        id      = "serviceCommissionCommentaire"                         
                                                        ></textarea>
                                            </div>
                                        </div>                                          





                                        
                                    </div>

                                </div>

                           
                            

                            
                            </div>
                       
                       

                            <div class="modal-footer text-xs-center elegant-color ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitAddService" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Valider le Service</button>
                                <button class="btn btn-white m-0 noshadow" id="dismissAddService" data-dismiss="modal">Annuler</button>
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
