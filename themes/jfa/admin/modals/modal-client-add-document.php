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

    // $LeCLIENT       = new cClient( ['post' => $post] );
    // $customPatient   = $LeCLIENT->getCustom();//get_post_custom($LeCLIENT->ID());   




    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>


    <div class="modal fade top modal-ext" data-mdb-backdrop="true" data-mdb-keyboard="true" id="modal-client-add-document" tabindex="-1" role="dialog" aria-labelledby="modal-modify-client" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content p-1 ">
                <div class="row">
                    <div class="col-12 ml-0 pl-0 b-0">                        
                        <form   id      ="formClientAddDocument" 
                                method  ="post" 
                                action=""  
                                 
                                autocomplete="off"
                                enctype="multipart/form-data"
                                >
                            <div class="modal-body p-1">
<?php 
                                // ------------------------------------
                                // VALEURS HIDDEN
                                // ------------------------------------
?>                     
                                <input type="hidden" id="clientAddDocumentLetsGo"    name="clientAddDocumentLetsGo"       value="1">
                                <input type="hidden" id="clientMajModifiePar"    name="clientMajModifiePar"       value="<?php echo $author_id; ?>">
                                <input type="hidden" id="clientMajID"    name="clientMajID"       value="">
                                <input type="hidden" id="redirectTo"            name="redirectTo"            value="<?php echo $LeCLIENT->getPermalink(); ?>"> 

                                    <h4 class="">
                                            Vous allez changer les documents du Client <b><?php echo $LeCLIENT->getPrenomNom(); ?>
                                    </h4><hr>
                                    <p class="alert alert-warning">
                                        Attention cette action est immédiate pour tous les documents modifiés, et sera visible dans l'espace personnel du client</b>
                                    </p>
<?php
                                    // ----------------------------------------
                                    // CI
                                    // ----------------------------------------
?>                                      
                                    <div class="row">                                          
                                        <div class="form-group m-0 col-4">
                                            Document d'identité<br>
                                            <span class="text-muted ts-07em">Laissez vide pour aucun changement</span>
                                        </div>                                            
                                        <div class="form-group m-0 col-8">
                                            <input  type    = "file" 
                                                    class   = "  " 
                                                    name    = "newCI" 
                                                    id      = "newCI" 
                                                    accept="image/*, .pdf"
                                                    data-mdb-accepted-extensions="image/*, .pdf"
                                                />
                                            <?php wp_nonce_field( 'newCI', 'newCI_nonce' ); ?>
                                        </div>                                            
                                    </div> 
<?php
                                    // ----------------------------------------
                                    // ASSURANCE
                                    // ----------------------------------------
?>                                      
                                    <hr><div class="row">                                          
                                        <div class="form-group m-0 col-4">
                                            Assurance<br>
                                            <span class="text-muted ts-07em">Laissez vide pour aucun changement</span>
                                        </div>                                            
                                        <div class="form-group m-0 col-8">
                                            <input  type    = "file" 
                                                    class   = "  " 
                                                    name    = "newAssurance" 
                                                    id      = "newAssurance" 
                                                    accept="image/*, .pdf"
                                                    data-mdb-accepted-extensions="image/*, .pdf"
                                                />
                                            <?php wp_nonce_field( 'newAssurance', 'newAssurance_nonce' ); ?>
                                        </div>                                            
                                    </div>
<?php
                                    // ----------------------------------------
                                    // RESPONSABILITE
                                    // ----------------------------------------
?>                                      
                                    <hr><div class="row">                                          
                                        <div class="form-group m-0 col-4">
                                           Responsabilité civile<br>
                                            <span class="text-muted ts-07em">Laissez vide pour aucun changement</span>
                                        </div>                                            
                                        <div class="form-group m-0 col-8">
                                            <input  type    = "file" 
                                                    class   = "  " 
                                                    name    = "newResponsabilite" 
                                                    id      = "newResponsabilite" 
                                                    accept="image/*, .pdf"
                                                    data-mdb-accepted-extensions="image/*, .pdf"
                                                />
                                            <?php wp_nonce_field( 'newResponsabilite', 'newResponsabilite_nonce' ); ?>
                                        </div>                                            
                                    </div>
                    
                            </div>
                       
                       

                            <div class="modal-footer text-xs-center elegant-color ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitClientAddDocument" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Modifier les documents</button>
                                <button class="btn btn-white m-0 noshadow" id="dismissClientAddDocument" data-dismiss="modal">Annuler</button>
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
