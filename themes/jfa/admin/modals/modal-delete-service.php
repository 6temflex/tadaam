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
    <div class="modal fade modal-ext myBackdrop " id="modal-delete-service" tabindex="-1" role="dialog" aria-labelledby="modal-delete-service" aria-hidden="true" data-backdrop="true">
        <div class="modal-dialog modal-dialog-centered modal-notify" role="document">
            <div class="modal-content">
                <div class="modal-header elegant-color pb-0" id="modal-delete-service-header-principal" >
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <p class="white-text ts-12em"><i class="fas fa-calendar-plus mr-1"></i>SUPPRIMER UN SERVICE</p>
                </div>
                <form id="formDeleteService" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/service/deleteValidate.php"; ?>"  autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" id="serviceIDaSupprimer"  name="serviceIDaSupprimer"     value="">
                        <input type="hidden" id="author_id"  name="author_id"     value="<?php echo $author_id; ?>">
                        <!-- <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_page_link( get_page_by_path('liste-des-utilisateurs-du-centre', OBJECT, 'page')->ID ); ?>"> -->
                        
                        <p>Etes-vous certain(e) de vouloir supprimer le service <span id="labelServiceToDelete" class="ts-12em bold"></span> du prestataire ?</p>

                    </div>

                    <div class="modal-footer text-xs-center">
                        <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                        <button id="submitDeleteService" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Valider</button>
                        <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
                    </div>  
                </form>
            </div>

        </div>
    </div>


<?php
$post = $initialPost;
?>    