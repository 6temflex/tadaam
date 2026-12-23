<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/select2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/i18n/fr.js"></script>
 -->
<?php
    global $post, $wpdb,$tabMesCentres;

    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author                 = get_user_meta($author_id );

    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    //$timestamp  = time() + 3600*(1+date("I"));
    $now_date   = date("Y-m-d");
    $now_time   = date("H:i:s");
    //$tablePays = $wpdb->prefix.'pays';


$customMaFiche = get_post_meta($tabMesCentres[0]);
$parametresCentre['dureeRDV'] = ( !isset($customMaFiche['dureeRDV'][0]) || ($customMaFiche['dureeRDV'][0] == '' ) ) ? 20 : $customMaFiche['dureeRDV'][0];

    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
<style type="text/css">
    .modal-open .select2-container--default { z-index: 999999 !important; width:100% !important; }



</style>

    <div class="modal fade modal-ext" id="modal-add-produit-du-centre"  role="dialog" aria-labelledby="modal-add-produit-du-centre" aria-hidden="true"  tabindex="-1" >
        <div class="modal-fluid modal-dialog  modal-notify" role="document">
           <div class="modal-content b-0 ">
                <div class="row">
                    <div class="col-3 white mr-0" style="background-image: url(<?php echo get_template_directory_uri(); ?>/img/fonds/addproduct.jpg)">
                        <div class="yellow black-text" style="position: absolute;
                                      top: 50%;
                                      left: 50%;
                                      transform: translate(-50%, -50%);
                                      -moz-transform: translate(-50%, -50%);
                                      -webkit-transform: translate(-50%, -50%);
                                      -o-transform: translate(-50%, -50%);
                                      -ms-transform: translate(-50%, -50%);
                                      text-align: center;
                                      width: 100%; ">
                                        <h2 class="h1 bold pt-1">NOUVEAU PRODUIT</h2>
                                        <p>Spécifique à mon centre</p>
                                    </div>
                    </div>
                    <div class="col-9 ml-0 pl-0 b-0">   
                        <form id="formAddProduitDuCentre" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/produits/addProduitDuCentre.php"; ?>"  autocomplete="off">
                            <div class="modal-body">
                                <input type="hidden" id="rdvPrisPar"    name="rdvPrisPar"       value="<?php echo $author_id; ?>">
                                <input type="hidden" id="centreOfUser"  name="centreOfUser"     value="<?php echo $custom_author['centreOfUser'][0]; ?>">
<?php
global $wp;  
$current_url = home_url().'/parametrages-et-options-du-centre/';
?>                                
                                <input type="hidden" id="redirectToParam"    name="redirectToParam"       value="<?php echo $current_url;  ?>"> 

                                <h2>Créer un produit spécifique au Centre</h2><hr>
                                                
<?php                             
                                    // ------------------------------------------------------
                                    // NOM DU PRODUIT
                                    // ------------------------------------------------------
?>                            
                                    <div class="row">
                                        <div class="col-md-6 input-group m-0 p-0" id="divAddProduitNom">
                                            <label class="input-group-text border-0"  >Nom du produit *</label><br>
                                            <input type="text" class="m-0 p-0 form-control" id="modalAddProduitNom" name="modalAddProduitNom" value="" required>
                                        </div> 

<?php                             
                                        // ------------------------------------------------------
                                        // FAMILLES
                                        // ------------------------------------------------------
?>                            
                                        <div class="col-md-6 input-group m-0  p-0" id="divAddProduitFamille">
                                            <label class="input-group-text border-0"  >Famille du produit *</label><br>
                                            <select class="browser-default custom-select" name="modalAddProduitFamille" id="modalAddProduitFamille" required  >
 <?php 
                                            $wcatTerms = get_terms('famille', array('hide_empty' => 0, 'parent' =>0)); 
                                            foreach($wcatTerms as $wcatTerm) : 
 ?>
                                                <option value="<?php echo $wcatTerm->slug; ?>"><?php echo $wcatTerm->name; ?></option>
<?php
                                            endforeach;
?>  
                                            </select>

                                        </div> 
                                    </div> 



<?php                             
                                    // ------------------------------------------------------
                                    // PxUttc
                                    // ------------------------------------------------------
?>                            
                                     <div class="row">
                                        <div class="col-md-3 input-group my-1 p-0" id="divAddProduitPrixUTTC">
                                            <label class="input-group-text border-0" >Prix TTC *</label><br>
                                            <input type="text" class="m-0 p-0 form-control" id="modalAddProduitPrixUTTC" name="modalAddProduitPrixUTTC" value="" required>
                                        </div> 
<?php                             
                                        // ------------------------------------------------------
                                        // PxUttcAbo
                                        // ------------------------------------------------------
?>                            
                                        <div class="col-md-3 input-group custom-checkbox my-1 p-0" id="divAddProduitPrixUTTCAbo">
                                            <label class="input-group-text border-0"  >Prix TTC (Abo) *</label><br>
                                            <input type="text" class="m-0 p-0 form-control" id="modalAddProduitPrixUTTCAbo" name="modalAddProduitPrixUTTCAbo" value="" required>
                                        </div> 
                                    
<?php                             
                                    // ------------------------------------------------------
                                    // Tva
                                    // ------------------------------------------------------
?>                            
                                    <div class="col-md-3 input-group custom-checkbox my-1 p-0" id="divAddProduitTauxTVA">
                                        <label class="input-group-text border-0" >% TVA *</label><br>
                                        <input type="text" class="m-0 p-0 form-control" id="modalAddProduitTauxTVA" name="modalAddProduitTauxTVA" value="20" required>
                                    </div> 

<?php                             
                                    // ------------------------------------------------------
                                    // PxUttcAbo
                                    // ------------------------------------------------------
?>                            
                                    <div class="col-md-3 input-group custom-checkbox my-1 p-0" id="divAddProduitPrixAchat">
                                        <label class="input-group-text border-0"  >Prix d'achat (HT)</label><br>
                                        <input type="text" class="m-0 p-0 form-control" id="modalAddProduitPrixAchat" name="modalAddProduitPrixAchat" value="" >
                                    </div> 
                                    </div>
<?php                             
                                    // ------------------------------------------------------
                                    // Posologie
                                    // ------------------------------------------------------
?>   
                                    <div class="input-group shadow-textarea  p-0 my-1">
                                        <label class="input-group-text border-0" >Posologie</label><br>
                                        <textarea class="form-control  z-depth-1 rounded-0 my-0" name="modalAddProduitPosologie" id="modalAddProduitPosologie" rows="3"></textarea>
                                    </div>

                                </div>

                            <div class="modal-footer text-xs-center elegant-color">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitAddProduitDuCentre" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Valider le PRODUIT</button>
                                <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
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