<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/js/i18n/fr.js"></script>

<?php
    global $post, $wpdb,$tabMesCentres;

    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author                 = get_user_meta($author_id );

    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    //$timestamp  = time() + 3600*(1+date("I"));
    $now_date   = date("Y-m-d");
    $now_time   = date("H:i:s");
    //$tablePays = $wpdb->prefix.'pays';


$customMaFiche = get_post_meta($tabMesCentres[0]);
$parametresCentre['dureeRDV'] = ( !isset($customMaFiche['dureeRDV'][0]) || ($customMaFiche['dureeRDV'][0] == '' ) ) ? 20 : $customMaFiche['dureeRDV'][0];

    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
    <div class="modal fade modal-ext" id="modal-add-rdv" tabindex="-1" role="dialog" aria-labelledby="modal-add-rdv" aria-hidden="true">
        <div class="modal-fluid modal-dialog  modal-notify" role="document">
           <div class="modal-content b-0 ">
                <div class="row">
                    <div class="col-3 white mr-0" style="background-image: url(<?php echo get_template_directory_uri(); ?>/img/fonds/addrdv.jpg)">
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
                                        <h2 class="h1 bold pt-1">NOUVEAU RDV</h2>
                                        <p>formulaire</p>
                                    </div>
                    </div>
                    <div class="col-9 ml-0 pl-0 b-0">   
                        <form id="formAddRdv" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/addRdvValidate.php"; ?>"  autocomplete="off">
                            <div class="modal-body">
                                <input type="hidden" id="rdvDatePrise"  name="rdvDatePrise"     value="<?php echo $now_date; ?>">
                                <input type="hidden" id="rdvTimePrise"  name="rdvTimePrise"     value="<?php echo $now_time; ?>">
                                <input type="hidden" id="rdvPrisPar"    name="rdvPrisPar"       value="<?php echo $author_id; ?>">
                                <input type="hidden" id="centreOfUser"  name="centreOfUser"     value="<?php echo $tabMesCentres[0]; //$custom_author['centreOfUser'][0]; ?>">
                                <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_post_type_archive_link(CPT_RDV::fGetSlug())  ?>">
                                                
<?php 
                                    // -------------------------------------------------
                                    // RECUPERATION DES PATIENTS
                                    // -------------------------------------------------
                                    // $args = array();
                                    // $args['post_status']         = array('publish');
                                    // $args['post_type']      = CPT_Client::fGetSlug();
                                    // //$args['paged']          = $paged;
                                    // $args['orderby']        = 'modified';//;'date';
                                    // $args['posts_per_page'] = 7000;
                                    // $args['order']          = 'DESC';

                                    // $args['meta_query'] = array(
                                    //                              array(
                                    //                                  'key' => 'centreOfUser',
                                    //                                  'value' => $tabMesCentres , //$custom['centreOfUser']
                                    //                                 'compare'   => 'IN'
                                    //                              ),
                                    //                          );
                                    // # Do the request
                                    // $queryPostClients = new WP_Query( $args );
                                    
                                    // ------------------------------------------------------
                                    // RENDEZ-vOUS INTERNE ?
                                    // ------------------------------------------------------
?>                            
                                    <div class="custom-control custom-checkbox m-0 p-0" id="divAddRdvInterne">
                                        <input type="checkbox" class="m-0 p-0 custom-control-input" id="modalAddRdvInterne" name="modalAddRdvInterne" value="rdvInterne">
                                        <label class="m-0  pl-2 custom-control-label" for="modalAddRdvInterne">RDV Interne ?</label>
                                    </div> 
<?php

                                    // ------------------------------------------------------
                                    // RENDEZ-vOUS EN VISIO ?
                                    // ------------------------------------------------------
?>                            
                                    <div class="custom-control custom-checkbox m-0 p-0" id="divAddRdvVisio">
                                        <input type="checkbox" class="m-0 p-0 custom-control-input" id="modalAddRdvVisio" name="modalAddRdvVisio" value="rdvVisio">
                                        <label class="m-0  pl-2 custom-control-label" for="modalAddRdvVisio">RDV en visio-conférence ?</label>
                                    </div> 
<?php

                                    // ------------------------------------------------------
                                    // DOIT ON CREER UN CLIENT
                                    // ------------------------------------------------------
?>                            
                                    <div class="custom-control custom-checkbox m-0 p-0 rdvNonInterne">
                                        <input type="checkbox" class="m-0 p-0 custom-control-input" id="modalAddRdvAddNewClient" name="modalAddRdvAddNewClient" value="addNewClient">
                                        <label class="m-0  pl-2 custom-control-label" for="modalAddRdvAddNewClient">C'est un nouveau client ?</label>
                                    </div> 
<?php
                                    // ------------------------------------------------------
                                    // C'EST UN NOUVEAU CLIENT
                                    // ------------------------------------------------------
?>                            
                                    <div id="divNewClient" class="md-form row p-0 pb-1 mb-1 " style="display: none" >
                                        <div class="col-3 p-0 pl-1">

                                            <div class="custom-control custom-radio ">
                                                <input type="radio" class="custom-control-input" id="modalAddRdvFemme" name="modalAddRdvSexe" checked="checked">
                                                <label class="custom-control-label" for="modalAddRdvFemme">Femme</label>
                                            </div>

                                            <div class="custom-control custom-radio ">
                                                <input type="radio" class="custom-control-input" id="modalAddRdvHomme" name="modalAddRdvSexe">
                                                <label class="custom-control-label" for="modalAddRdvHomme">Homme</label>
                                            </div>

                                        </div>
                                        <div class="col-4 p-0 pr-1">
                                            <label for="modalAddRdvName">Prénom NOM</label>
                                            <input type="text" id="modalAddRdvName" name="modalAddRdvName" class="form-control">
                                        </div>
                                        <div class="col-4 p-0">
                                            <label for="modalAddRdvTel">Tel mobile</label>
                                            <input type="text" id="modalAddRdvTel" name="modalAddRdvTel" class="form-control">
                                        </div>

                                   
<?php 
                                        if ( count($tabMesCentres) == 1  )
                                        {
?>
                                            <input type="hidden" name="modalAddRdvCentreOfUser" id="modalAddRdvCentreOfUser" value="<?php echo $tabMesCentres[0]; ?>" >
<?php            
                                        }
                                        else
                                        {      
?>
                                            <div class="col-md-6 col-md-2">
                                                <div class="form-group">
                                                    <div class="md-form">   
                                                        <select id="modalAddRdvCentreOfUser" data-required="yes" name="modalAddRdvCentreOfUser" data-type="tagCentre" class="mdb-select " data-error="" required="required">
<?php
                                                            foreach ( $tabMesCentres as $key => $unCentre )
                                                            {
?>                                          
                                                                <option     data-type="tagCentre" 
                                                                    data-intitule="<?php echo $unCentre ; ?>" 
                                                                    value="<?php echo $unCentre; ?>"                                             
                                                                    ><?php echo get_the_title($unCentre); ?></option>
<?php
                                                            }
?>
                                                        </select>
                                                        <label>Centre du client <span class="red-text">*</span></label>
                                                    </div>
                                                </div>
                                            </div>
<?php
                                        }
?>
                                    </div>
<?php
                                    // ------------------------------------------------------
                                    // C'EST UN ANCIEN CLIENT
                                    // ------------------------------------------------------
?>                            
                                    <div id="divOldClient" class="md-form row p-0 mb-0 mt-0 rdvNonInterne">
                                        <div class="col-1 pl-0 m-0 pt-1" id="zoneDesClients">                                         
                                            Client <span class="deep-orange-text">*</span>
                                        </div>
                                         <div class="col-5" id="zonePourLeClient">
                                            <select class="mdb-select md-form  md-selected  idDuClientPourCheckARisque testCreneauFree select2" name="rdvPatient" id="rdvPatient"   searchable="Rechercher..">
                                                <option value="" disabled selected><?php _e('Patientez svp, la liste des clients se charge','6tem9pcn'); ?></option>   
                                            </select>                                                   
                                        </div>
                                        <div class="col-3">
                                            <div class="custom-control custom-checkbox mt-1">
                                                <input type="checkbox" class="checkClientARisque custom-control-input pr-1" name="aRisque" id="aRisque">
                                                <label class="custom-control-label pl-2" for="aRisque">A risque ?</label>
                                            </div>
                                        </div>
                                    </div>

                                <hr>                          



                                    <div class="md-form row p-0 m-0">
                                        <div class="col-4 p-0 pl-1 m-0">
                                            <label for="rdvDate">Date soufaitée<span class="deep-orange-text">*</span></label>
                                            <input placeholder="Choisir la date" type="text" name="rdvDate" id="rdvDate" class="form-control datepickerMDB testCreneauFree">
                                        </div>
                                    
                                        <div class="col-4 p-0 pl-1  m-0">
                                            <label for="rdvTime" >Heure souhaitée <span class="deep-orange-text">*</span></label>
                                            <input placeholder="Choisir l'heure" type="time" name="rdvTime" id="rdvTime" class="form-control timepickerMDB testCreneauFree">
                                        </div>
                                    
                                        <div class="col-4 px-1 m-0">
                                            <label for="rdvDuree">Durée du RDV <span class="deep-orange-text">*</span></label>
                                            <input type="text" name="rdvDuree" id="rdvDuree" class="text-center form-control testCreneauFree" value="<?php echo $parametresCentre['dureeRDV'] ; ?>">
                                        </div>
                                    
                                    </div>

                                    <div id="divRdvDateFree" ></div>

                                    <div class="md-form row p-0 mb-0 rdvNonInterne">
                                        <div class="col-md-6 p-0">

                                            <div class="md-form row p-0 mb-0">
                                                <div class="col-12 p-0 ">
                                                    <label for="typePrincipal" >Type principal de visite <span class="deep-orange-text">*</span></label>
                                                </div>
                                                <div class="col-12 p-0 ">
                                                    <select class="mdb-select md-form  md-selected b-pointille" name="typePrincipal" id="typePrincipal" required  >
<?php
                                                        foreach (CPT_RDV::_tabTypePrincipal_ as $key => $value) 
                                                        {                                     
?>
                                                             <option value="<?php echo $key; ?>"><?php echo $value; ?></option>                                            
<?php
                                                        }
?>   
                                                    </select>          
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6  p-0 m-0">
                                            <div class="md-form row p-0 mb-0">
                                                <div class="col-12 pl-0 ">
                                                    <label for="typeSecondaire" >Type secondaire <span class="deep-orange-text">*</span></label>
                                                </div>
                                                <div class="col-12 pr-0 ">
                                                    <select class="mdb-select md-form  md-selected b-pointille typesecondaire" name="typeSecondaire" id="typeSecondaire" required  >
<?php
                                                        foreach (CPT_RDV::_tabTypeSecondaire_ as $key => $value) 
                                                        {                                     
?>
                                                            <option value="<?php echo $key; ?>"><?php echo $value; ?></option>                                            
<?php
                                                        }
?>   
                                                    </select>          
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group shadow-textarea  p-0 m-0">
                                      <label for="commentaires" class="my-0">Commentaires</label>
                                      <textarea class="form-control  z-depth-1 rounded-0 my-0" name="commentaires" id="commentaires" rows="3"></textarea>
                                    </div>

                                </div>

                            <div class="modal-footer text-xs-center elegant-color">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitAddRdv" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Valider le RDV</button>
                                <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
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