<?php
    global $post, $wpdb,$tabMesCentres;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author          = get_user_meta($author_id );

    // setlocale(LC_TIME, "fr_FR");
    // date_default_timezone_set('Europe/Paris');

    //$timestamp  = time() + 3600*(1+date("I"));
    $now_date   = date("d/m/Y");
    //$now_time   = date("H:i:s");
    //$tablePays = $wpdb->prefix.'pays';

    $LeCLIENT       = new cClient( ['post' => $post] );
    $customPatient   = $LeCLIENT->getCustom();//get_post_custom($LeCLIENT->ID());  
 
?>
     <div class="modal fade modal-ext" id="modal-send-passw" tabindex="-1" role="dialog" aria-labelledby="modal-send-passw" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content">
                <div class="row">
                    <div class="col-4  mr-0" style="background-image: url(<?php echo get_home_url()."/wp-content/uploads/2023/07/La-Conciergerie_blanc_fond_noir-1.jpg"; ?>)">;
                        <div class="elegant-color white-text pt-1 text-center" style="position: absolute;
                                      top: 50%;
                                      left: 50%;
                                      transform: translate(-50%, -50%);
                                      -moz-transform: translate(-50%, -50%);
                                      -webkit-transform: translate(-50%, -50%);
                                      -o-transform: translate(-50%, -50%);
                                      -ms-transform: translate(-50%, -50%);
                                      text-align: center;
                                      width: 100%; ">
                                        <h2 class="h2"><?php echo $LeCLIENT->getPrenomNom() ;  ?></h2>
                                        <p><?php _e("Envoi de mot de passe","6tem9pcn"); ?></p>
                                    </div>
                    </div>
                    <div class="col-8 ml-0 pl-0 b-0">
                        <div id="sendPassformResult"></div>
                        <form id="formSendPass" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/clients/sendPassw.php"; ?>"  autocomplete="off">
                            <div class="modal-body  py-3 px-1">
                                <input type="hidden" id="sendPassUserID"     name="sendPassUserID"       value="<?php echo $LeCLIENT->userID; ?>">
                                <input type="hidden" id="sendPassEnvoyePar"    name="sendPassEnvoyePar"       value="<?php echo $author_id; ?>">
                                <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_permalink($post->ID);  ?>">
                                    <h2 class="pt-2"><?php _e("Êtes vous certain de vouloir envoyer le mot de passe au résident ?","6tem9pcn"); ?></h2><hr>

                                    <div class="md-form row p-0 m-0 my-3">
                                        <div class="col-6 p-0 pr-1 m-0">
<?php
                                            // --------------------------------------
                                            // S'IL A UN APPARTEMENT
                                            // --------------------------------------
                                             if ($LeCLIENT->getMyBoxID() > 0)
                                             {
?>                                            
                                                Box du résident : <br>
                                                Email d'envoi : <?php echo $LeCLIENT->getEmail(); ?>
<?php
                                            }
                                            else _e("Cette personne n'occupe pas d'appartement à l'heure actuelle","6tem9pcn");

?>
                                        </div>                                    
                                    </div>
                                   

                            </div>

                            <div class="modal-footer text-xs-center elegant-color">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
                                <button id="submitSendPassw" type="submit" class="btn btn-yellow ml-1  toggle-disabled" >Valider l'envoi</button>
                            </div>  
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
