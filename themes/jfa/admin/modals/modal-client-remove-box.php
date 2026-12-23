<?php
    global $post, $wpdb,$tabMesCentres;
    global $tabMesResidences , $tabMesResidencesOBJ , $tabMesAppartementsOBJ;
    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author          = get_user_meta($author_id );

    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    $now_date   = date("Y-m-d");
    $now_time   = date("H:i:s");

    $classModify = "";
    $isReadonly = "";


?>
    <div class="modal top fade " id="modal-client-remove-box" tabindex="-1" role="dialog" aria-labelledby="modal-client-remove-box" aria-hidden="true">
        <div class="modal-dialog" role="document">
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
                                        <h2 class="h1"><?php _e("Retirer un client d'un Box","6tem9pcn"); ?></h2>
                                        <p><?php _e("","6tem9pcn"); ?></p>
                                    </div>
                    </div>
                    <div class="col-9 ml-0 pl-0 b-0">                        
                        <form id="formRemoveBoxToClient" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/clients/removeBoxToClient.php"; ?>"  autocomplete="off">
                            <div class="modal-body pt-0 pb-1">
<?php 
                                // ------------------------------------
                                // VALEURS HIDDEN
                                // ------------------------------------
?>                     
                                <input type="hidden" id="clientDateCreation"    name="clientDateCreation"   value="<?php echo $now_date; ?>">
                                <input type="hidden" id="clientCreePar"         name="clientCreePar"         value="<?php echo $author_id; ?>">
                                <input type="hidden" id="lePrestataireID"       name="leClientID"       value="<?php echo $LeCLIENT->ID(); ?>">
                                <input type="hidden" id="redirectTo"            name="redirectTo"            value="<?php echo $LeCLIENT->getPermalink(); ?>">
 
                                <div class="row ts-09em">
<?php 
                                    // ------------------------------------
                                    // CONTACT INFOS
                                    // ------------------------------------
?>   
                                    <div class="col-12  pt-2">
                                        <h4 class="bold">
                                            Vous allez retirer le box N°<span id="nameOfBoxToRetire"></span>
                                        </h4>
                                        <p>
                                            <br>Cela correspond à la réservation <b>#<span id="rIDtoRetire"></span></b> qui sera résiliée.
                                        </p>
                                        <p class="alert alert-danger">
                                            Attention cette action entraine la suppression des paiements automatique et libèrera le Box à la date d'échéance du contrat <b>le <span id="dateecheancetoRetire"></span></b>
                                        </p>
<?php 
                                        // ------------------------------------
                                        // SON NOM
                                        // ------------------------------------

?>                                                                                
                                        <div class="row">                                          
                                            <div class="form-group m-0 col-12">

                                                Provisoire : ecrire oui pour dissocier client / box (phase de tests), ne rien mettre pour une resiliation classique (le client reste associé au box jusqu'à date de fin)<br>
                                                <input type="text" name ="formRemoveBoxToClient-provisoire" 
                                                        id   ="formRemoveBoxToClient-phasetest" 
                                                        value = ""
                                                        >   
                                                
                                                <input type="hidden" name ="formRemoveBoxToClient-BoxID" 
                                                        id   ="formRemoveBoxToClient-BoxID" 
                                                        value = ""
                                                        >       
                                                <input type="hidden" name ="formRemoveBoxToClient-rID" 
                                                        id   ="formRemoveBoxToClient-rID" 
                                                        value = ""
                                                        >                                                    

                                            </div>                                            
                                        </div> 
                                        
                                    </div>

                                </div>

                           
                            

                            
                            </div>
                       
                       

                            <div class="modal-footer text-xs-center elegant-color ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitRemoveBoxToClient" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Dissocier le Box et le Client</button>
                                <button class="btn btn-white m-0 noshadow" id="submitRemoveBoxToClient" data-dismiss="modal">Annuler</button>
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
