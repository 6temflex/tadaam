<?php
    global $post, $wpdb;


if (isset($_POST['ficheDestID'])) 
{
        include(get_template_directory() .'/page-templates/forms/form-contact-initiative-validate.php');
        $ficheAValiderID = fValidateContactInitiative();       
       // die('ou');
        $objContact     = $_POST['objContact'];
    $nomprenom      = $_POST['nomprenom'];
    $codepostal     = $_POST['codepostal'];
    $ville          = $_POST['ville'];
    $telephone      = $_POST['telephone'];
    $emailContact   = $_POST['emailContact'];
    $messageContact = $_POST['messageContact'];
    $objContact     = $_POST['objContact'];
    //print_r($_POST);
}

    //$tablePays = $wpdb->prefix.'pays';

    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
    <div class="modal fade modal-ext" id="modal-contact-fiche" tabindex="-1" role="dialog" aria-labelledby="modal-contact-fiche" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content">
                <div class="modal-header frp2icolorbg">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <p>CONTACTER LE PRESTATAIRE</p>
                </div>
                <form id="formContactPorteur" method="post" action="#<?php  /*echo plugins_url(); ?>/6tem9pcn/ajax/contactPorteurInitiative.php*/?>"  autocomplete="off">
                    <div class="modal-body">
                        <div id="sendCommentInitiative" class="hidden"></div>                      
                        <ul id="notificationErrorContactForm" class="notification-error hidden mb-1"></ul>                      
                            
                            <input type="hidden" name="ficheDestID" id="ficheDestID" value=""/>
                            <input type="hidden" id="ficheID" name="ficheID" value="<?php echo $post->ID; ?>" >

                            <?php
                            /* <div id="objContact" class="row md-form  p-0 m-0"> 
                                <div class="col-4">
                                    <label for="objContact">Objet du contact<span class="deep-orange-text">*</span></label>
                                </div>
                                <div class="col-8">
                                <select class="mdb-select b-pointille" name="objContact" required>
                                      <option value="" disabled selected><?php _e('La demande de contact concerne','6tem9pcn'); ?></option>
                                      <option value="<?php _e("objet1",'6tem9pcn'); ?>"><?php _e("objet1",'6tem9pcn'); ?></option>
                                      <option value="<?php _e('objet2','6tem9pcn'); ?>"><?php _e('objet2','6tem9pcn'); ?></option>
                                      <option value="<?php _e('objet3','6tem9pcn'); ?>"><?php _e('objet3','6tem9pcn'); ?></option>                                    
                                </select>          
                                </div>
                            </div> 
                            */
                            ?>

                            <div class="md-form row p-0 mb-1">
                                <div class="col-4">
                                    <label for="objContact">Objet du contact <span class="deep-orange-text">*</span></label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="objContact" name="objContact" class="form-control b-pointille" required>
                                </div>
                            </div>



                            <div class="md-form row p-0">
                                <div class="col-4">
                                    <label for="nomprenom">Votre Nom <span class="deep-orange-text">*</span></label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="nomprenom" name="nomprenom" class="form-control b-pointille" required>
                                </div>
                            </div>

                            
                            <div class="md-form row p-0">
                                <div class="col-md-4"><label for="">Adresse </label></div>
                                <div class="col-md-3 pr-0"> 
                                        <input type="text" id="codepostal" name="codepostal" class="form-control b-pointille" placeholder="Code postal" >
                                </div>
                                <div class="col-md-5 pl-1"> 
                                        <input type="text" id="ville" name="ville" class="form-control b-pointille" placeholder="ville" >
                                </div>
                            </div>            

                            <div class="md-form row p-0">
                                <div class="col-4">
                                    <label for="telephone">T&eacute;l&eacute;phone</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="telephone" name="telephone" class="form-control b-pointille" >

                                </div>                                  
                            </div>

                            <div class="md-form row p-0 ">
                                <div class="col-4">                                        
                                        <label for="emailContact">Votre email <span class="deep-orange-text">*</span></label>
                                </div>
                                <div class="col-8">
                                        <input type="email" id="emailContact" name="emailContact" class="form-control b-pointille" required>                                    
                                </div>
                            </div>

                            <div class="md-form row p-0 ">
                                <div class="col-4">                                    
                                    <label for="messageContact">Votre message <span class="red-text">*</span></label>
                                </div>
                                <div class="col-8">                                    
                                    <textarea id="messageContact" name="messageContact" required="required" class=" b-pointille md-textarea form-control"></textarea>
                                </div>                            
                                <div class="form-check m-0">                                                        
                                    <input type="checkbox" id="rgpd" name="rgpd" required="required" class="form-check-input" value="rgpd-oui"><label for="rgpd" class="form-check-label">En postant ce message vous acceptez que vos données saisies ici puissent être utilisées par votre correspondant pour répondre à vos besoins <span class="red-text">*</span></label>
                                </div>

                            </div>
                    </div>

                    <div class="modal-footer text-xs-center">
                        <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                        <button id="submitDemandeInitiative " type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" disabled="">Envoyer la demande</button>
                        <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
                    </div>  
                </form>
            </div>

        </div>
    </div>