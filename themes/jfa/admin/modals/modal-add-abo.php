<?php
    global $post, $wpdb,$tabMesCentres;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author          = get_user_meta($author_id );

    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    //$timestamp  = time() + 3600*(1+date("I"));
    $now_date   = date("d/m/Y");
    //$now_time   = date("H:i:s");
    //$tablePays = $wpdb->prefix.'pays';


    //$customMaFiche = get_post_meta($tabMesCentres[0]);


    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
     <div class="modal fade modal-ext" id="modal-add-abo" tabindex="-1" role="dialog" aria-labelledby="modal-add-abo" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content">
                <div class="row">
                    <div class="col-4  mr-0" style="background-image: url(<?php echo get_template_directory_uri(); ?>/img/fonds/addabo.jpg)">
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
                                        <h2 class="h2"><?php echo get_the_title($post->ID) ; ?></h2>
                                        <p>AJOUTER UN ABONNEMENT</p>
                                    </div>
                    </div>
                    <div class="col-8 ml-0 pl-0 b-0">
                        <!-- <div class="modal-header defaultcolorbg pb-0" id="modal-add-abo-header-principal" >
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <p><i class="fas fa-star-plus fa-3x mr-1"></i>AJOUTER UN ABONNEMENT à <?php echo get_the_title($post->ID) ; ?></p>
                        </div> -->
                        <form id="formAddAbo" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/abonnements/addAboValidate.php"; ?>"  autocomplete="off">
                            <div class="modal-body  py-3 px-1">
                                <input type="hidden" id="clientID"      name="clientID"       value="<?php echo $post->ID; ?>">
                                <input type="hidden" id="aboPrisPar"    name="aboPrisPar"       value="<?php echo $author_id; ?>">
                                <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_permalink($post->ID);  ?>">
                                    <h2 class="pt-2">Choisir la période d'abonnement</h2><hr>

                                    <div class="md-form row p-0 m-0 my-3">
                                        <div class="col-6 p-0 pr-1 m-0">
                                            <label for="aboDateDebut">Date de début <span class="deep-orange-text">*</span></label>
                                            <input placeholder="Choisir la date" type="text" name="aboDateDebut" id="aboDateDebut" class="form-control datepickerMDB " value="<?php echo date('d/m/Y', get_post_meta( $post->ID, 'aboTimestampDebut', true) ); //$now_date; ?>" >
                                        </div>
                                        <div class="col-6 p-0 pr-1 m-0">
                                            <label for="aboDateFin">Date de fin <span class="deep-orange-text">*</span></label>
                                            <input placeholder="Choisir la date" type="text" name="aboDateFin" id="aboDateFin" class="form-control datepickerMDB " value="<?php echo date('d/m/Y', get_post_meta( $post->ID, 'aboTimestampFin', true) ); //$now_date; ?>" >
                                        </div>
        <?php                           
                                        // OLD
                                        // <div class="col-6 p-0 m-0">
                                        //     <label for="aboDuree">Durée de l'abonnement (en mois) <span class="deep-orange-text">*</span></label>
                                        //     <input type="text" name="aboDuree" id="aboDuree" class="text-center form-control" value="12">
                                        // </div>
        ?>                                
                                    
                                    </div>
                                   

                            </div>

                            <div class="modal-footer text-xs-center py-2 ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
                                <button id="submitAddAbo" type="submit" class="btn btn-yellow ml-1  toggle-disabled" >Valider l'abonnement</button>
                            </div>  
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
