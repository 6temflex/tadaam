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
    <div class="modal fade modal-ext" id="modal-add-utilisateur" tabindex="-1" role="dialog" aria-labelledby="modal-add-utilisateur" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content">
                <div class="modal-header defaultcolorbg pb-0" id="modal-add-utilisateur-header-principal" >
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <p><i class="fas fa-calendar-plus fa-3x mr-1"></i>AJOUTER UN UTILISATEUR</p>
                </div>
                <form id="formAddUtilisateur" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/utilisateurs/utilisateurAddValidate.php"; ?>"  autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" id="centreOfUser"  name="author_id"     value="<?php echo $author_id; ?>">
                        <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_post_type_archive_link(CPT_RDV::fGetSlug())  ?>">
                        
<?php                       
                            // -----------------------------------
                            // SON PRENOM
                            // -----------------------------------
?>
                            <div class="md-form row p-0">
                                <div class="col-4">
                                    <label for="userName">Prénom <span class="deep-orange-text">*</span></label>
                                </div>
                                <div class="col-8">
                                    <input placeholder="Nom" type="text" name="userName" id="userName" class="form-control" required>
                                </div>
                            </div>

<?php                       
                            // -----------------------------------
                            // SON NOM
                            // -----------------------------------
?>
                            <div class="md-form row p-0">
                                <div class="col-4">
                                    <label for="userLastname">Nom <span class="deep-orange-text">*</span></label>
                                </div>
                                <div class="col-8">
                                    <input placeholder="Prénom" type="text" name="userLastname" id="userLastname" class="form-control" required>
                                </div>
                            </div>
<?php                       
                            // -----------------------------------
                            // SON EMAIL
                            // -----------------------------------
?>
                            <div class="md-form row p-0">
                                <div class="col-4">
                                    <label for="userEmail">Email <span class="deep-orange-text">*</span></label>
                                </div>
                                <div class="col-8">
                                    <input placeholder="Email" type="email" name="userEmail" id="userEmail" class="form-control" required>
                                </div>
                            </div>

                            <div id="userExists" ></div>
<?php                       
                            // -----------------------------------
                            // SON PWD
                            // -----------------------------------
?>
                            <div class="md-form row p-0">
                                <div class="col-4">
                                    <label for="userPass">Mot de passe <span class="deep-orange-text">*</span></label>
                                </div>
                                <div class="col-8">
                                    <input placeholder="" type="password" name="userPass" id="userPass" class="form-control" autocomplete="new-password" required>
                                    <small id="passwordHelpBlock" class="form-text text-muted">
                                        Veuillez à mettre un mot de passe complexe (min 8 caractères)
                                    </small>
                                </div>
                            </div>
<?php                       
                            // -----------------------------------
                            // AMELIE
                            // -----------------------------------
?>
                            <div class="md-form row p-0 mt-0">
                                <div class="col-4">
                                    <label for="userAdeli">Numéro ADELI</label>
                                </div>
                                <div class="col-8">
                                    <input placeholder="Indiquer le numéro ADELI" type="text" name="userAdeli" id="userAdeli" class="form-control">
                                </div>
                            </div>
                            
<?php                       
                            // -----------------------------------
                            // SON ROLE
                            // -----------------------------------
                            $tabDesRoles =  [ 
                                                ['diet','Diététicien(ne)'] ,
                                                ['expert','Expert(e) technique'] 
                                            ];
?>
                            <div class="md-form row p-0 mb-1">
                                <div class="col-md-6 p-0">

                                    <div class="md-form row p-0 mb-1">
                                        <div class="col-12 p-0 ">
                                            <label for="userRole" >Son rôle <span class="deep-orange-text">*</span></label>
                                        </div>
                                        <div class="col-12 p-0 ">
                                            <select class="mdb-select md-form  md-selected b-pointille" name="userRole" id="userRole" required  >
<?php   
                                                foreach ($tabDesRoles as $key => $value) 
                                                {                                     
?>
                                                       <option value="<?php echo $value[0]; ?>"><?php echo $value[1]; ?></option>
<?php
                                                }
?>   
                                            </select>          
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 p-0">
                                    <div class="md-form row p-0 mb-1">
                                        <div class="col-12 pl-0 ">
                                            <label for="userActive" >Activer <span class="deep-orange-text">*</span></label>
                                        </div>
                                        <div class="col-12 pr-0 ">
                                            <select class="mdb-select md-form  md-selected b-pointille" name="userActive" id="userActive" required  >
                                                <option value="1">Oui</option>
                                                <option value="0">Non</option>
                                            </select>          
                                        </div>
                                    </div>
                                </div>
                            </div>

<?php
                            //global $mesFiches;
                            global $tabMesCentres;
                            //foreach ($tabMesCentres as $key => $lepost)
                            foreach ($tabMesCentres as $key => $value)
                            {
?>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" name="centres[]" id="centre-<?php echo $value; ?>" value="<?php echo $value; ?>">
                                    <label class="custom-control-label pl-2" for="centre-<?php echo $value; ?>"><?php echo get_the_title($value); ?></label>
                                </div>
<?php
                            }
?>


                            

                            
                           

                    </div>

                    <div class="modal-footer text-xs-center">
                        <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                        <button id="submitAddUtilisateur" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Valider le RDV</button>
                        <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
                    </div>  
                </form>
            </div>

        </div>
    </div>


<?php
$post = $initialPost;
?>    