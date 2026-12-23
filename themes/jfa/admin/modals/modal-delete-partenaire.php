<?php
    global $post, $wpdb;

    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    //$custom_author                 = get_user_meta($author_id );

    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    //$timestamp  = time() + 3600*(1+date("I"));
    $now_date   = date("Y-m-d");
    $now_time   = date("H:i:s");


    //$tablePays = $wpdb->prefix.'pays';

    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
    <div class="modal fade modal-ext" id="modal-delete-Prestataire" tabindex="-1" role="dialog" aria-labelledby="modal-delete-Prestataire" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content">
                <div class="modal-header defaultcolorbg pb-0" id="modal-delete-Prestataire-header-principal" >
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <p><i class="fas fa-calendar-plus fa-3x mr-1"></i>SUPPRIMER UN PRESTATAIRE</p>
                </div>
                <form   id="formDeletePrestataire" 
                        name="formDeletePrestataire" 
                        method="post" 
                        action="<?php echo plugins_url()."/6tem9pcn/ajax/prestataires/deleteValidate.php"; ?>"  autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" id="IDaSupprimer"  name="IDaSupprimer"     value="">
                        <input type="hidden" id="author_id"  name="author_id"     value="<?php echo $author_id; ?>">
                        <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_home_url()."/".CPT_Prestataire::fGetSlug(); ?>">
                        
                        <p>Etes-vous certain(e) de vouloir supprimer <span id="labelUserToDelete" class="bold"></span> du logiciel ?</p>

                    </div>

                    <div class="modal-footer text-xs-center">
                        <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                        <button id="submitDeletePrestataire" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Valider</button>
                        <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
                    </div>  
                </form>
            </div>

        </div>
    </div>


<?php
$post = $initialPost;
?>    