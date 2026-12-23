<?php
/*
Template Name: Espace Client / Mes informations
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
global $monClientID ,  $moiClient;
global $post;

// _---------------------------------------_
// - PROTECTION
// _---------------------------------------_
if (!$menu_client|| $monClientID == "" || $monClientID <1 ) 
{
    die("Page indisponible");
}

# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

?>

<?php

$titlePage = $post->post_title;

/*
    <div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">
        <div class="container  container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'admin/menu.php' ); ?> 
                    </div>
                    <div class="col-12 col-lg-9">
*/
?>                    
                        <div class="row zoneTitreClient ">
                            <div class="col-12">                              
                                <h3 class="float-center bold"><?php echo "Gérer mes informations";//$titlePage; ?>
                                </h3>
                            </div>
                        </div>
<?php
                        // ----------------------------
                        // CONTENU
                        // ----------------------------
?>
                    <form  id="formClientMesDonneesPersonnelles" 
                        name="formClientMesDonneesPersonnelles" 
                        class="needs-validation" 

                        method="post" 
                        action="<?php echo plugins_url()."/6tem9pcn/ajax/clients/formClientMesDonneesPersonnelles.php"; ?>"  autocomplete="off"
                        enctype="multipart/form-data"
                        >

                        <div class="row ">
                            <?php
                            // ----------------------------
                            // COLONNE DE GAUCHE
                            // ----------------------------
?>
                            <div class="col-md-7 col-12 bg-white rounded ">
                                <div class="content bg-white rounded p-2">                                    
                                    <div class="card-body">
                                        <h5 class="card-title mb-1">Mes données personnelles</h5>
                                                                                                   
                                            <input  type="hidden" 
                                                    id="clientMajID"           
                                                    name="clientMajID"              
                                                    value="<?php echo $monClientID; ?>">
                                            <input type="hidden" id="idUser" name="idUser" value="<?php echo $current_user->ID; ?>" />
                                            <input  type="hidden" 
                                                    id="clientMajModifiePar"           
                                                    name="clientMajModifiePar"              
                                                    value="<?php echo $current_user->ID; ?>">
                                             

                                                
                                        <div class="row mb-1">
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type  = "text" 
                                                            id    = "reservationClientNom"
                                                            name  = "reservationClientNom"
                                                            class = "form-control" 
                                                            value = "<?php if (isset($moiClient)) echo $moiClient->getNom();?>"
                                                            required
                                                            />
                                                    <label class="form-label" for="reservationClientNom">Nom *</label>                            
                                                </div>        
                                            </div>
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type="text" 
                                                            id="reservationClientPrenom" 
                                                            name="reservationClientPrenom" 
                                                            class="form-control"  
                                                            value="<?php if (isset($moiClient)) echo $moiClient->getPrenom();?>"
                                                            required
                                                        />
                                                    <label class="form-label" for="reservationClientPrenom">Prénom *</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div data-mdb-input-init class="form-outline ">
                                            <input  type="text" 
                                                    name="reservationClientSociete" 
                                                    id="reservationClientSociete" 
                                                    class="form-control"
                                                            class="form-control "  
                                                            value="<?php if (isset($moiClient)) echo $moiClient->getSociete();?>"
                                                    />
                                            <label class="form-label" for="reservationClientSociete">Société</label>
                                        </div>
<?php
                                        if ($moiClient->getSociete() != "")
                                        {
?>
                                        <div class="row mt-0">
                                            <div class="col-md-6">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type    = "text" 
                                                            id      = "reservationClientTvaIntracom" 
                                                            name    = "reservationClientTvaIntracom" 
                                                            class   = "form-control my-0"  
                                                            value   = "<?php if (isset($moiClient)) echo $moiClient->getTvaIntracom();?>"
                                                            />
                                                    <label class="form-label" for="reservationClientTvaIntracom">N°TVA *</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type    = "text" 
                                                            id      = "reservationClientSiret" 
                                                            name    = "reservationClientSiret" 
                                                            class   = "form-control my-0"  
                                                            value   = "<?php if (isset($moiClient)) echo $moiClient->getSiret();?>"
                                                            />
                                                    <label class="form-label" for="reservationClientSiret">SIRET *</label>
                                                </div>
                                            </div>
                                        </div>



<?php                                            
                                        }
    
?>                                         
                                        <div class="row ">
                                            <div class="col-md-6">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type    = "text" 
                                                            id      = "reservationClientRue" 
                                                            name    = "reservationClientRue" 
                                                            class   = "form-control"  
                                                            value   = "<?php if (isset($moiClient)) echo $moiClient->getRue();?>"
                                                            required
                                                            />
                                                    <label class="form-label" for="reservationClientRue">Addresse *</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type    = "text" 
                                                            id      = "reservationClientCP" 
                                                            name    = "reservationClientCP" 
                                                            class   = "form-control"  
                                                            value   = "<?php if (isset($moiClient)) echo $moiClient->getCP();?>"
                                                            required
                                                            />
                                                    <label class="form-label" for="reservationClientCP">CP *</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type    = "text" 
                                                            id      = "reservationClientVille" 
                                                            name    = "reservationClientVille" 
                                                            class   = "form-control"  
                                                            value   = "<?php if (isset($moiClient)) echo $moiClient->getVille();?>"
                                                            required
                                                            />
                                                    <label class="form-label" for="reservationClientVille">Ville *</label>
                                                </div>
                                            </div>

                                            
                                        </div>
                                          
                                        <div data-mdb-input-init class="form-outline mb-1">
                                            <input  type="email" 
                                                    id="reservationClientEmail"     
                                                    name="reservationClientEmail" 
                                                    class="form-control my-0"  
                                                    value="<?php if (isset($moiClient)) echo $moiClient->getEmail();?>"
                                                    required
                                                        />
                                            <label class="form-label" for="reservationClientEmail">Email *</label>
                                        </div>
                                        <div id="mailNonLibre"></div>
                                        <div data-mdb-input-init class="form-outline mb-1">
                                            <input  type="number" 
                                                    id="reservationClientTel" 
                                                    name="reservationClientTel" 
                                                    class="form-control"  
                                                    value="<?php if (isset($moiClient)) echo $moiClient->getTelephone();?>"
                                                    required
                                                        />
                                            <label class="form-label" for="reservationClientTel">Téléphone *</label>
                                        </div>
                                        <div data-mdb-input-init class="form-outline mb-1">
                                            <textarea   class="form-control" 
                                                        name="reservationClientCommentaires" 
                                                        id="reservationClientCommentaires" 
                                                        rows="4"><?php if (isset($moiClient)) echo $moiClient->getCommentaires();?></textarea>
                                            <label class="form-label" for="reservationClientCommentaires">Informations additionnelles</label>
                                        </div>
                                    </div>

                                </div>   
                            </div>

<?php
                            // ----------------------------
                            // COLONNE DE DROITE
                            // ----------------------------
?>
                            <div class="col-md-5 col-12  ">
                                <div class="content rounded p-2">

                                    <h5 class="card-title mb-1">Mes documents</h5>
<?php
                                    // ----------------------------
                                    // CI
                                    // ----------------------------
?>
                                    <div class="card mb-1">
                                        <div class="card-body pb-0">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <i class="fas fa-address-card text-vert-fonce fa-3x me-4"></i>
                                                </div>
                                                <div class="col-md-6">
                                                    <h4>Carte d'Identité</h4>
                                                    <?php
                                                        if (is_array($moiClient->getDocumentOne("identite")))
                                                        {
                                                    ?>                                                    
                                                            <a href="<?php echo $moiClient->getDocumentOne("identite")["url"] ; ?>" target="_blank" class="mb-0">Voir votre document actuel</a>

                                                    <?php
                                                        }
                                                    ?>   
                                                </div>
                                                <div class="col-md-4 ts-07em">
                                                    <div id="dnd-accept-formats" class="file-upload-wrapper">
                                                      <input
                                                        type="file"
                                                        class="file-upload-input"
                                                        id      = "formClientMesDonneesPersonnelles-ci"
                                                        name    = "formClientMesDonneesPersonnelles-ci"
                                                        accept="application/pdf,image/*,.pdf"
                                                        data-mdb-default-msg="Changer"                                                       
                                                        data-mdb-file-upload-init
                                                        data-mdb-height="80"
                                                      />
                                                       <?php wp_nonce_field( 'formClientMesDonneesPersonnelles-ci', 'formClientMesDonneesPersonnelles-ci_nonce' ); ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   
<?php
                                    // ----------------------------
                                    // RESPONSABILITE
                                    // ----------------------------
?>
                                    <div class="card mb-1">
                                        <div class="card-body pb-0">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <i class="fas fa-file text-vert-fonce fa-3x me-4"></i>
                                                </div>
                                                <div class="col-md-6">
                                                    <h4>Responsabilité civile</h4>
                                                    <?php
                                                        if (is_array($moiClient->getDocumentOne("responsabilite")))
                                                        {
                                                    ?>                                                    
                                                            <a href="<?php echo $moiClient->getDocumentOne("responsabilite")["url"] ; ?>" target="_blank" class="mb-0">Voir votre document actuel</a>

                                                    <?php
                                                        }
                                                    ?>   
                                                </div>
                                                <div class="col-md-4 ts-07em">
                                                    <div id="dnd-accept-formats" class="file-upload-wrapper">
                                                      <input
                                                        type="file"
                                                        class="file-upload-input"
                                                        id      = "formClientMesDonneesPersonnelles-responsabilite"
                                                        name    = "formClientMesDonneesPersonnelles-responsabilite"
                                                        accept="application/pdf,image/*,.pdf"
                                                        data-mdb-default-msg="Changer"
                                                        
                                                        data-mdb-file-upload-init
                                                        data-mdb-height="80"
                                                      />
                                                        <?php wp_nonce_field( 'formClientMesDonneesPersonnelles-responsabilite', 'formClientMesDonneesPersonnelles-responsabilite_nonce' ); ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
<?php
                                    // ----------------------------
                                    // ASSURANCE
                                    // ----------------------------
?>
                                    <div class="card mb-1">
                                        <div class="card-body pb-0">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <i class="fas fa-pen-to-square text-vert-fonce fa-3x me-4"></i>
                                                </div>
                                                <div class="col-md-6">
                                                    <h4>Assurance</h4>
                                                    <?php
                                                        if (is_array($moiClient->getDocumentOne("assurance")))
                                                        {
                                                    ?>                                                    
                                                            <a href="<?php echo $moiClient->getDocumentOne("assurance")["url"] ; ?>" target="_blank" class="mb-0">Voir votre document actuel</a>

                                                    <?php
                                                        }
                                                    ?>                                                    
                                                </div>
                                                <div class="col-md-4 ts-07em">
                                                    <div id="dnd-accept-formats" class="file-upload-wrapper">
                                                      <input
                                                        type="file"
                                                        id      = "formClientMesDonneesPersonnelles-assurance"
                                                        name    = "formClientMesDonneesPersonnelles-assurance"
                                                        accept="application/pdf,image/*,.pdf"
                                                        class="file-upload-input"
                                                        data-mdb-default-msg="Changer"
                                                        
                                                        data-mdb-file-upload-init
                                                        data-mdb-height="80"
                                                      />
                                                      <?php wp_nonce_field( 'formClientMesDonneesPersonnelles-assurance', 'formClientMesDonneesPersonnelles-assurance_nonce' ); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
<?php
                                    // ----------------------------
                                    // KBIS (si société)
                                    // ----------------------------
                                    if ($moiClient->getSociete() != "")
                                    {
?>
                                    <div class="card">
                                        <div class="card-body pb-0">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <i class="fas fa-pen-to-square text-vert-fonce fa-3x me-4"></i>
                                                </div>
                                                <div class="col-md-6">
                                                    <h4>Kbis</h4>
                                                    <?php
                                                        if (is_array($moiClient->getDocumentOne("kbis")))
                                                        {
                                                    ?>                                                    
                                                            <a href="<?php echo $moiClient->getDocumentOne("kbis")["url"] ; ?>" target="_blank" class="mb-0">Voir votre document actuel</a>

                                                    <?php
                                                        }
                                                    ?>   
                                                </div>
                                                <div class="col-md-4 ts-07em">
                                                    <div id="dnd-accept-formats" class="file-upload-wrapper">
                                                      <input
                                                        type="file"
                                                        id      = "formClientMesDonneesPersonnelles-kbis"
                                                        name    = "formClientMesDonneesPersonnelles-kbis"
                                                        class="file-upload-input"
                                                        data-mdb-default-msg="Changer"
                                                        data-mdb-accepted-extensions="image/*, .pdf"
                                                        data-mdb-file-upload-init
                                                        data-mdb-height="80"
                                                      />
                                                      <?php wp_nonce_field( 'formClientMesDonneesPersonnelles-kbis', 'formClientMesDonneesPersonnelles-kbis_nonce' ); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
<?php

                                    }
?>
                                     


                                </div>

<?php
                                // ----------------------------
                                // VALIDER
                                // ----------------------------
?>
                                <div class=" text-xs-center text-end py-1"  id="reservation-choixBox-zoneSubmit">
                                    <button id      ="formClientMesDonneesPersonnelles-submit" 
                                            name    ="formClientMesDonneesPersonnelles-submit" 
                                            class   ="btn btn-amber ml-0 mr-1 toggle-disabled" 
                                            data-mdb-ripple-init
                                            ><?php _e("Valider ces informations","conciergerie"); ?></button>

                                </div>  
                                    
                            </div>
                        </div>
                    </form>
  
                    </div> 
                </div>

            </div>
            
        </div>       




                            
    <?php get_footer(); ?>
</div>

<script>
/*********************************************************
     * MODIFIER UN CLIENT
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formClientMesDonneesPersonnelles').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formClientMesDonneesPersonnelles').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                
            },
            messages: {
                
            },
            errorPlacement: function(error, element){
                
            },
            highlight: function(element){
               
            },
            success: function(element){
                
            },
            invalidHandler: function(form, validator) {

                               
            },
            submitHandler: function(form, e) {
               //alert('oui');
                var formData = new FormData(form);
                //e.preventDefault();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: formData,//$(form).serialize(),
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                       
                    },
                    error: function(resultError) {
                       

                    },
                    success: function(data) {
                        $('#formClientMesDonneesPersonnelles-submit').html('En cours de traitement, veuillez patienter');
                        //$('#formClientMesDonneesPersonnelles-submit').addClass('disabled');
                       
                        console.log(data);
                        if (data.success )
                        {
                            $('#formClientMesDonneesPersonnelles-submit').html('Vos informations sont sauvegardées');
                            $('#formClientMesDonneesPersonnelles-submit').removeClass('btn-amber');
                            $('#formClientMesDonneesPersonnelles-submit').addClass('btn-success');
                        }
                        else
                            var theAlert = $('#modal-modify-client-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>'); 
                    }      
                });
            }
        });
    }

</script>


