<?php
    global $post,$tabMesCentres;//, $tabMesCentres;
    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author          = get_user_meta($author_id);
?>
    <div class="modal fade modal-ext" id="modal-mailing-SMS" tabindex="-1" role="dialog" aria-labelledby="modal-mailing-SMS" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content">
                <div class="row">
                    <div class="col-4 white mr-0" style="background-image: url(<?php echo get_template_directory_uri(); ?>/img/fonds/manualSMS.jpg)">
                        <div class="white black-text py-1" style="position: absolute;
                                      top: 50%;
                                      left: 50%;
                                      transform: translate(-50%, -50%);
                                      -moz-transform: translate(-50%, -50%);
                                      -webkit-transform: translate(-50%, -50%);
                                      -o-transform: translate(-50%, -50%);
                                      -ms-transform: translate(-50%, -50%);
                                      text-align: center;
                                      width: 100%; ">
                                        <h2 class="h2 ">ENVOI DE SMS EN MASSE</h2>  
                                        <h4>
                                            <span class="bold defaultcolortext">
<?php   
                                                    $classSMS   = new Class_SMS_Centre( [ "idCentre" => $tabMesCentres[0] ] );//$custom_author['centreOfUser'][0] ] );
                                                   //jsLogs("eee");                                                    
                                                   //jsLogs($custom_author['centreOfUser'][0]);                                                    
                                                    echo $classSMS->getCredits();
                                                    //print_r($classSMS);
?>
                                            </span> crédits restants</h4>                                     
                                    </div>
                    </div>
                    <div class="col-8 ml-0 pl-0 b-0"> 
                        <div class="modal-header blue-grey lighten-4 p-1 black-text noshadow" id="modal-mailing--header-principal" >
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <p><i class="fas fa-sms fa-2x mr-1"></i></i>Envoyer un SMS sur plusieurs numéros de téléphones</p>
                        </div>
                        
                        <div class="modal-body">
                            <div class="mt-0">
                                 <label for="fichiercsv"><b><?php _e('Les numéros de téléphone (format csv)','6tem9pcn'); ?></b> <span class="deep-orange-text">*</span><br><span class="text-muted ts-09em">Veuillez charger fichier CSV uniquement dont la 1ère colonne est constituée des numéros d'identifiant clients (issus d'un export).</span></label>
                                <input type="file" id="fichiercsv" name="fichiercsv" accept=".csv" multiple="false" class="btn btn-pink"><span id="nbContactsChoisis" class="btn btn-light ml-2">Aucun contact choisi</span>
                            </div>

                            <form id="formMailingSMS" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/sms/sendMailingSMS.php"; ?>"  autocomplete="off"  enctype="multipart/form-data">
                                <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_post_type_archive_link(CPT_CLIENT::fGetSlug());  ?>">
                                <input type="hidden" id="quiEnvoiSMS"   name="quiEnvoiMailingSMS"       value="<?php echo $author_id ;  ?>">
                                <input type="hidden" id="smsCentreOfUser"   name="smsCentreOfUser"       value="<?php echo $tabMesCentres[0] ;  ?>">
                                
                                <div class="mt-0 invisible" style="display: none;" >
                                    <label data-error="Ce champ est obligatoire" data-success="" for="listeDestinataireSMS"><?php _e('Les numéros de téléphone','6tem9pcn'); ?>  <span class="deep-orange-text">*</span><br><span class="text-muted ts-09em">Veuillez séparer chaque numéro de téléphone par une virgule.</span></label>
                                    <textarea type="text" id="listeDestinataireSMS" name="listeDestinataireSMS" class="md-textarea form-control my-0 calculateSMScredits" rows="4"></textarea>
                                </div>       
                          
<?php
                                // ------------------------------------------------------
                                // Envoyer un mail automatique ?
                                // ------------------------------------------------------
?>                            
                                <div class="mt-1">
    								<label for="modalMailingSMSAuto" ><b>Choix d'un SMS par défaut ?</b></label>
                                    <select class="browser-default custom-select" name="modalMailingSMSAuto" id="modalMailingSMSAuto" >
<?php
    									$tabMailsAuto = Class_SMS_Centre::getSMSAuto();
                                        if ( count($tabMailsAuto) )
                                        {
                                         	foreach ($tabMailsAuto as $key => $unMailAuto) 
                                         	{
?>                            
                                            	<option value="<?php echo $key; ?>"><?php echo $unMailAuto["title"]; ?></option>                                            
<?php
                                            }
                                        }
?>   
                                    </select>    
                                </div>
<?php
                                // ------------------------------------------------------
                                // Envoyer un mail automatique ?
                                // ------------------------------------------------------
?>  
                                <div class="mt-1">
                                    <label data-error="Ce champ est obligatoire" data-success="" for="contentMailingSMS"><b><?php _e('Le message','6tem9pcn'); ?> </b> <span class="deep-orange-text">*</span><br><span class="text-muted ts-09em">Attention, <b>1 sms = <?php echo 144;// Class_SMS_Centre::_SMS_TAILLE_MAX_; ?> caractères</b>, si votre message est plus long plus de crédits seront utilisés</span></label>
                                    <textarea type="text" id="contentMailingSMS" name="contentMailingSMS" class="md-textarea form-control my-0 calculateSMScredits" rows="4"></textarea>

                                    <div id="the-count" class="float-right ts-08em mt-0">
                                        Comptage : <span id="current">0</span>
                                        <span id="maximum"> / <?php echo 144;//Class_SMS_Centre::_SMS_TAILLE_MAX_; ?></span>
                                        
                                        -- Estimation en crédits : <span id="estimationCreditsNecessaires"></span>
                                      </div>                                    

                                </div>                            
                            </div>

                            <div class="modal-footer text-xs-center">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button id="submitManualSMS" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Envoyer immédiatement le SMS</button>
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

<script>
    
(function( $ )
{
$(document).ready(function()
{
    $('.calculateSMScredits').keyup(function() 
    {
        var smsTailleMax = 144;//<?php echo Class_SMS_Centre::_SMS_TAILLE_MAX_; ?>;
        var characterCount = $(this).val().length,
            current = $('#current'),
            maximum = $('#maximum'),
            theCount = $('#the-count');
        
        current.text(characterCount);
     
        if (characterCount >= smsTailleMax) 
        {
        //maximum.css('color', '#8f0001');
            current.css('color', '#8f0001');
            theCount.css('font-weight','bold');
        } else 
        {
            current.css('color','#648F3B');
            theCount.css('font-weight','normal');
        }
      
        var ncreditparsms = Math.ceil(characterCount / smsTailleMax);
        var nbre_de_fois_trouve = $("#listeDestinataireSMS").val().split(',').length;
        $('#estimationCreditsNecessaires').text(ncreditparsms *  nbre_de_fois_trouve);
        
    });

    // -----------------------------------------
    // MAIL AU CLIENT, MODIFICATION DU TITRE ET MESSAGE
    // SELON LE CHOIX DU MODELE
    // -----------------------------------------
    $(document).on('change', '#modalMailingSMSAuto', function() 
    {
        var mailChoisi          = $('#modalMailingSMSAuto').val();
        var leclientID          =  $('#listeDestinataireSMS').val();
        var leenvoyerPar        =  $('#quiEnvoiMailingSMS').val();

        $.ajax(
        {
            url: '/wp-content/plugins/6tem9pcn/ajax/sms/getSMSAuto.php',
            type: 'POST',
            data: { clientID : leclientID , modalManualMaiAuto : mailChoisi, envoyerPar : leenvoyerPar , dontModifyVariables: 1   },
            success: function(data)
            {               
                //console.log(data);
                 //$("#subject").val(data.sujetMail);
                 $("#contentMailingSMS").val(data.corpsMail);
                 $('#contentMailingSMS').keyup();
            } 
        }); 
    });

    /*********************************************************
     * Control for contact on Initiative
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formMailingSMS').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formMailingSMS').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: { },
            messages: { },
            errorPlacement: function(error, element){ },
            highlight: function(element){ },
            success: function(element){  },
            invalidHandler: function(form, validator) { },
            submitHandler: function(form) {
                //alert('oui');
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function( jqXHR, settings) {
                                 $('#modal-mailing-SMS #submitManualSMS').html('Message en cours d\'envoi  <i class="fa fa-2x fa-circle-o-notch fa-spin ml-1"></i><br>');
                                 $('#modal-mailing-SMS #submitManualSMS').attr('disabled', 'disabled');
                                 $('#modal-mailing-SMS .btnCancel').remove();
                                 console.log($('#modal-mailing-SMS .btnCancel'));
                                // $('#formClientManualSMS .modal-body').css('opacity', '0.3');
                                 var content = '<div class="alert alert-warning mb-2"><i class="fa fa-spinner fa-spin mr-1 " aria-hidden="true"></i>';
                                content = content + "Envoi en cours, veuillez patienter ";                            
                                content = content + '</div>';
                                var theAlert = $('#modal-mailing--header-principal').prepend(content);
                    },
                    error: function(resultError) {                        

                    },
                    success: function(data) {
                        console.log(data);
                        if (data.success )
                        {
                             var content = '<div class="alert alert-success mb-2">';
                            content = content + '<p><i class="fas fa-2x fa-check-circle mr-1"></i>' + " L'envoi s'est déroulé avec succes : </p>";
                            content = content + "<ul><li>" + data.nbenvois + " SMS correctement envoyés</li>";
                            content = content + "<li>" + data.nbechecs + " SMS non envoyés</li></ul>";
                            content = content + "<p>La fenêtre va se fermer automatiquement dans quelques secondes, veuillez patienter";
                            content = content + '</div>';
                            //var theAlert = $('#modal-mailing--header-principal').prepend('<div class="alert alert-success mb-2">SMS envoyés. Redirection dans 2 secondes</div>');
                            var theAlert = $('#modal-mailing--header-principal').prepend(content);

                            $('#modal-mailing-SMS #submitManualSMS').html('Message envoyé, merci  <i class="fas fa-2x fa-check-circle"></i><br>');

                            //setTimeout(function(){ window.location.href = data.redirectTo; }, 500);       
                            setTimeout(function(){  $('#modal-mailing-SMS').modal('hide') ; }, 6000);  
                        }
                        else
                        {
                            var theAlert = $('#modal-mailing--header-principal').prepend('<div class="alert alert-danger mb-2">'+data.compterendu+'.</div>');
                        } 
                    }      
                });
            }
        });
    }


$("#fichiercsv").on('change', function() {
    //alert("oui")
    var fd = new FormData();
        var files = $('#fichiercsv')[0].files[0];
        fd.append('file',files);

        $.ajax({
            url: '/wp-content/plugins/6tem9pcn/ajax/sms/doCSVimport.php',
            type: 'post',
            data: fd,
            contentType: false,
            processData: false,
            success: function(data)
            {
                console.log(data);
                $("#listeDestinataireSMS").val(data.touslesID);
                $("#nbContactsChoisis").text(data.nb_contacts +" contacts choisis");
                
            },
        });
});


});
})(jQuery);


</script>