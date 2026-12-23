<?php
    global $post, $wpdb,$tabMesCentres;
    global $tabMesResidences , $tabMesResidencesOBJ , $tabMesAppartements , $tabMesAppartementsOBJ;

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

    $LeCLIENT       = new cClient( ['post' => $post] );
    $customPatient   = $LeCLIENT->getCustom();//get_post_custom($LeCLIENT->ID());   


    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
    <div class="modal fade modal-ext" data-mdb-backdrop="true"  id="modal-modify-client" tabindex="-1" role="dialog" aria-labelledby="modal-modify-client" aria-hidden="true">
        <div class="modal-fluid modal-dialog" role="document">
            <div class="modal-content b-0 ">
                <div class="row">
                    <div class="col-3 white mr-0" 
                            style="background-image: url(<?php echo get_template_directory_uri(); ?>/img/fonds/modifyclient.jpg);  ">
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
                                        <h2 class="h1">Fiche CLIENT</h2>
                                        <p>Modification des données</p>
                                    </div>
                    </div>
                    <div class="col-9 ml-0 pl-0 b-0">                        
                        <form id="formModifyClient" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/clients/modifyClientValidate.php"; ?>"  autocomplete="off">
                            <div class="modal-body pt-0 pb-0">
<?php 
//print_r($post);

                                // ------------------------------------
                                // VALEURS HIDDEN
                                // ------------------------------------
?>                     
                                <input type="hidden" id="clientMajModifiePar"    name="clientMajModifiePar"       value="<?php echo $author_id; ?>">
                                <input type="hidden" id="clientMajID"    name="clientMajID"       value="<?php echo $LeCLIENT->ID(); ?>">
 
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
                                               <label for="clientMajSonNom">NOM <span class="deep-orange-text">*</span></label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientMajSonNom" id="clientMajSonNom" required="required" value="<?php echo $LeCLIENT->getNom(); ?>" style="text-transform: uppercase;" >
                                            </div>  
                                            <div class="form-group mt-0 col-6">   
                                               <label for="clientMajSonPrenom">Prénom </label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientMajSonPrenom" id="clientMajSonPrenom" value="<?php echo $LeCLIENT->getPrenom(); ?>">
                                            </div>  
                                        </div>                                      
<?php 
                                            // ------------------------------------
                                            // ADMISSION
                                            // ------------------------------------
?>  
                                        <div class="row"> 
                                            <div class="form-group mt-0 col-6">
                                                <label for="clientMajDateAdmission" class="">Date admission <span class="deep-orange-text">*</span></label>
                                                <input type="date" name="clientMajDateAdmission" id="clientMajDateAdmission" class="m-0 form-control form-control-sm datepickerMDB" value="<?php echo $LeCLIENT->getMembreDepuis('Y-m-d'); ?>">
                                            </div>
<?php 
                                            // ------------------------------------
                                            // SON DDN
                                            // ------------------------------------
?>            
                                            <div class="form-group mt-0 col-6">
                                                <label for="clientMajDDN">Date de naissance</label>
                                                <input placeholder="Choisir la date" type="text" name="clientMajDDN" id="clientMajDDN" class="m-0 form-control form-control-sm datepickerMDB" value="<?php echo $LeCLIENT->getDDN(); ?>">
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
                                                    <input name="clientMajSexe" 
                                                            id="clientMajSexe_Femme" 
                                                            class="form-check-input " 
                                                            type="radio" 
                                                            value="Femme" 
                                                            <?php checked("Femme",$LeCLIENT->getSexe()); ?> >
                                                    <label for="clientMajSexe_Femme">Femme</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input name="clientMajSexe" 
                                                            id="clientMajSexe_Homme" 
                                                            class="form-check-input " 
                                                            type="radio" 
                                                            value="Homme"
                                                            <?php checked("Homme",$LeCLIENT->getSexe()); ?>>
                                                    <label for="clientMajSexe_Homme">Homme</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input name="clientMajSexe" id="clientSexe_Inconnu" class="form-check-input " type="radio" value="Inconnu"  
                                                        <?php 
                                                            if ($LeCLIENT->getSexe() != "Femme" && $LeCLIENT->getSexe() != "Homme")
                                                            {
                                                                echo ' checked="checked" ';
                                                            } 
                                                        ?>
                                                    >
                                                    <label for="clientSexe_Inconnu">Inconnu</label>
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
                                                <label for="clientMajEmail">Son email </label>
                                                <input type="text" class="form-control form-control-sm m-0" name="clientMajEmail" id="clientMajEmail" placeholder="nom@gmail.com" value="<?php echo $LeCLIENT->getEmail(); ?>">
                                                <div class="custom-control custom-checkbox  pl-0 ml-0">
                                                    <input  type  = "checkbox" 
                                                            class = "custom-control-input" 
                                                            name  = "clientMajEmailAutorise" 
                                                            id="clientMajEmailAutorise"  
                                                            <?php checked("1",$customPatient['emailAutorise'][0] , true); ?> 
                                                            >
                                                    <label class="custom-control-label pl-2 ts-08em" for="clientMajEmailAutorise">Email autorisé ?</label>
                                                </div>
                                            </div>
<?php 
                                        // ------------------------------------
                                        // SMS
                                        // ------------------------------------
// echo "<br>emails : ".$LeCLIENT->isEmailAutorise()."<br>";
// echo "appels : ".$LeCLIENT->isAppelAutorise()."<br>";
// echo "sms :".$LeCLIENT->isSMSAutorise()."<br>";
// echo "wa : ".$LeCLIENT->isWhatsappAutorise()."<br>";
// print_r($customPatient);
?>                                      
                                                                                 
                                            <div class="form-group m-0 p-0 col-6">
                                                <label for="clientMajTel">Tél. mobile <span class="deep-orange-text">*</span></label>
                                                <input type="text" class="form-control form-control-sm m-0"  name="clientMajTel" id="clientMajTel" placeholder="06..." required="required" value="<?php echo $LeCLIENT->getTelephone(); ?>">

                                                <div class="custom-control custom-checkbox m-0 pl-0 ml-0">
                                                    <input type="checkbox" class="custom-control-input " name="clientMajAppelAutorise" id="clientMajAppelAutorise" 
                                                    <?php checked("1",$LeCLIENT->isAppelAutorise() , true ); ?> >
                                                    <label class="custom-control-label pl-2 ts-08em" for="clientMajAppelAutorise"> Appels autorisés ?</label>
                                                </div>

                                                <div class="custom-control custom-checkbox m-0 pl-0 ml-0">
                                                    <input type="checkbox" class="custom-control-input" name="clientMajSMSAutorise" id="clientMajSMSAutorise"
                                                    <?php checked("1",$LeCLIENT->isSMSAutorise() , true); ?> >
                                                    <label class="custom-control-label pl-2 ts-08em" for="clientMajSMSAutorise"> SMS autorisés ?</label>
                                                </div>
<?php
/* 
                                                <div class="custom-control custom-checkbox m-0 pl-0 ml-0">
                                                    <input type="checkbox" class="custom-control-input" name="clientMajWhatsappAutorise" id="clientMajWhatsappAutorise"
                                                    <?php checked("1",$LeCLIENT->isWhatsappAutorise() , true); ?> >
                                                    <label class="custom-control-label pl-2 ts-08em" for="clientMajWhatsappAutorise"> Whatsapp autorisés ?</label>
                                                </div>
<?php
*/
?>                                                 
                                            </div>                                            

 <?php 
                                            // ------------------------------------
                                            // Adresse
                                            // ------------------------------------
    ?>                                      
                                            <div class="row my-1">                                          
                                                <div class="form-group m-0 col-5">
                                                    <label for="clientRue">Rue </label>
                                                    <input type="text" class="form-control form-control-sm m-0" name="clientRue" id="clientRue" placeholder="rue"
                                                             value="<?php echo $LeCLIENT->getRue(); ?>"
                                                             >
                                                </div>

                                                <div class="custom-control custom-checkbox col-3 m-0 p-0">
                                                    <label for="clientCP ">CodeP</label>
                                                    <input type="text" class="form-control form-control-sm m-0" name="clientCP" id="clientCP" placeholder="31000"
                                                             value="<?php echo $LeCLIENT->getCP(); ?>"
                                                             >
                                                </div>
                                                <div class="custom-control custom-checkbox col-3 m-0 p-0">
                                                     <label for="clientVille">Ville</label>
                                                    <input type="text" class="form-control form-control-sm m-0" name="clientVille" id="clientVille" placeholder="ville"
                                                             value="<?php echo $LeCLIENT->getVille(); ?>"
                                                             >
                                                </div>
                                            </div> 
                                        </div> 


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
                                                <select name="clientCentreIDMaj" id="clientCentreIDMaj" class="custom-select custom-select-sm">
                                                    <option value="0">Aucun</option>
<?php
                                                    // provisoire ? 
                                                    $tabMesCentresOBJ = [];
                                                    if (!is_array($tabMesCentresOBJ)) $tabMesCentresOBJ = [];
                                                    foreach ($tabMesCentresOBJ /*0$tabMesAppartements*/ as $key => $unAppart) 
                                                    {
                                                        // On n'afficge pas les occupé (sauf celui du client)
                                                        if (true)// (!$unAppart->isOccupe() || $LeCLIENT->getMyAppartementID() == $unAppart->ID() )
                                                        {
?> 
                                                        <option 
                                                                value="<?php echo /*$unAppart;*/ $unAppart->ID(); ?>"
                                                                <?php if ( $LeCLIENT->getMyCentreID() == /*$unAppart*/ $unAppart->ID() ) echo ' selected="selected" '; ?>
                                                                >
                                                            <?php 

                                                                echo $unAppart->getName()
                                                                    ." ("
                                                                    .$unAppart->getCentre()
                                                                    .")"
                                                                    //.$unAppart->occupantID
                                                                    ; 

                                                            // $laResID = get_post_meta($unAppart , 'residencePostID');
                                                            // echo get_the_title($unAppart). "(".get_the_title( $laResID[0]).")";
                                                            ?>
                                                        </option>
<?php                                                        
                                                        }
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
                                                <label for="clientMajLangue">Langue préférée</label>
                                                <select name="clientMajLangue" id="clientMajLangue" class="custom-select custom-select-sm">
                                                    <option value="FR" <?php selected("FR",$LeCLIENT->getLanguePreferee()); ?>>Français</option>  
                                                    <option value="EN" <?php selected("EN",$LeCLIENT->getLanguePreferee()); ?>>Anglais</option>  
                                                </select>
                                        
                                            </div> 
                                        </div> 
<?php 
                                        // ------------------------------------
                                        // Commentaires
                                        // ------------------------------------
?>                                      
                                        <div class="form-group shadow-textarea mt-0">
                                          <label for="clientMajCommentaires">Commentaires</label>
                                          <textarea class=" mt-0 form-control z-depth-1" id="clientMajCommentaires"  name="clientMajCommentaires" rows="3" ><?php echo $LeCLIENT->getCommentaires(); ?></textarea>
                                        </div>
         

                                    </div>

                           
                                </div>

                            
                            </div>
                       
                       

                            <div class="modal-footer text-xs-center elegant-color ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitModifyClient" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Modifier le Client</button>
                                <button class="btn btn-white m-0 noshadow" id="dismissModifyClient" data-dismiss="modal">Annuler</button>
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
