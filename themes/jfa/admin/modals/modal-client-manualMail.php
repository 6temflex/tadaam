<?php
    global $post, $tabMesCentres;

    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author          = get_user_meta($author_id );

    $leCentreID     = $tabMesCentres[0];
    $customCentre   = get_post_custom($leCentreID);

    // setlocale(LC_TIME, "fr_FR");
    // date_default_timezone_set('Europe/Paris');

    // //$timestamp  = time() + 3600*(1+date("I"));
    // $now_date   = date("Y-m-d");
    // $now_time   = date("H:i:s");
 
?>
    <div class="modal fade modal-ext" id="modal-client-manualMail" tabindex="-1" role="dialog" aria-labelledby="modal-client-manualMail" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content">
                <div class="row">
                    <div class="col-4 white mr-0" style="background-image: url(<?php echo get_template_directory_uri(); ?>/img/fonds/manualmail.jpg)">
                        <div class="white black-text" style="position: absolute;
                                      top: 50%;
                                      left: 50%;
                                      transform: translate(-50%, -50%);
                                      -moz-transform: translate(-50%, -50%);
                                      -webkit-transform: translate(-50%, -50%);
                                      -o-transform: translate(-50%, -50%);
                                      -ms-transform: translate(-50%, -50%);
                                      text-align: center;
                                      width: 100%; ">
                                        <h2 class="h2 py-1">ENVOI DE MESSAGE</h2>                                       
                                    </div>
                    </div>
                    <div class="col-8 ml-0 pl-0 b-0"> 
                        <div class="modal-header elegant-color p-1 white-text" id="modal-client-manualMail-header-principal" >
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <p><i class="fas fa-comment-dots fa-2x mr-1"></i></i>Vous écrivez à <span id="emplacementNom"></span></p>
                        </div>
                        <form id="formClientManualMail" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/sendClientManualMail.php"; ?>"  autocomplete="off">
                            <div class="modal-body">
                                <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_post_type_archive_link(CPT_CLIENT::fGetSlug());  ?>">
                                <input type="hidden" id="envoyerPar"    name="envoyerPar"       value="<?php echo $author_id ;  ?>">
                                
                                <input type="hidden" name="leClientID" id="leClientID" value="">

                                <div class="mb-3">
                                    <label data-error="Ce champ est obligatoire" data-success="" for="subject"><?php _e('Sujet du message','6tem9pcn'); ?></label>
                                    <input type="text" id="subject" name="subject" class="form-control validate my-0">
                                </div>
<?php
                                    $signature = "\n\n". $current_user->display_name;
                                    $signature .= "\n".get_the_title($leCentreID);
                                    $signature .= "\n".$customCentre['rue'][0].' '.$customCentre['codepostal'][0].' '.$customCentre['ville'][0];
                                    $signature .= "\n".$customCentre['tel'][0]; 

?>
                                <div class="">
                                     <label data-error="Ce champ est obligatoire" data-success="" for="message"><?php _e('Le message','6tem9pcn'); ?></label>
                                     <textarea type="text" id="message" name="message" class="md-textarea form-control my-0" rows="4"><?php echo $signature; ?></textarea>
                                </div>                            
                            </div>

                            <div class="modal-footer text-xs-center">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitManualMail" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Envoyer le message</button>
                                <button class="btn btn-white m-0 noshadow btnCancel" data-dismiss="modal">Annuler</button>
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