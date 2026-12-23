<?php
    global $post,$tabMesCentres;//, $tabMesCentres;
    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author          = get_user_meta($author_id);

 
?>
    <div class="modal fade modal-ext" id="modal-client-manualSMS" tabindex="-1" role="dialog" aria-labelledby="modal-client-manualSMS" aria-hidden="true">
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
                                        <h2 class="h2 ">ENVOI DE SMS</h2>  
                                        <h4>
                                            <span class="bold defaultcolortext">
<?php   
                                                    $classSMS   = new Class_SMS_Centre( [ "idCentre" => $tabMesCentres[0] ] );//$custom_author['centreOfUser'][0] ] );                                                    
                                                    echo $classSMS->getCredits();
                                                    jsLogs($custom_author['centreOfUser'][0]);
?>
                                            </span> crédits restants</h4>                                     
                                    </div>
                    </div>
                    <div class="col-8 ml-0 pl-0 b-0"> 
                        <div class="modal-header blue-grey  lighten-5 p-1 black-text" id="modal-client-manualSMS-header-principal" >
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <p><i class="fas fa-sms fa-2x mr-1"></i></i>Vous écrivez un SMS à <span id="emplacementNom"></span></p>
                        </div>
                        <form id="formClientManualSMS" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/sms/sendSMS.php"; ?>"  autocomplete="off">
                            <div class="modal-body">
                                <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_post_type_archive_link(CPT_CLIENT::fGetSlug());  ?>">
                                <input type="hidden" id="quiEnvoiSMS"   name="quiEnvoiSMS"       value="<?php echo $author_id ;  ?>">
                                
                                <input type="hidden" name="destinataireSMS" id="destinataireSMS" value="">
<?php
                                // ------------------------------------------------------
                                // Envoyer un mail automatique ?
                                // ------------------------------------------------------
?>                            
								<label for="modalManualSMSAuto" >Choix du SMS </label>
                                <select class="browser-default custom-select" name="modalManualSMSAuto" id="modalManualSMSAuto" >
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
<?php
                                // ------------------------------------------------------
                                // Envoyer un mail automatique ?
                                // ------------------------------------------------------
?>  
                                <div class="mt-1">
                                    <label data-error="Ce champ est obligatoire" data-success="" for="contentSMS"><?php _e('Le message','6tem9pcn'); ?>  <span class="deep-orange-text">*</span><br><span class="text-muted ts-09em">Attention, <b>1 sms = 153 caractères</b>, si votre message est plus long plus de crédits seront utilisés</span></label>
                                    <textarea type="text" id="contentSMS" name="contentSMS" class="md-textarea form-control my-0" rows="4"></textarea>

                                    <div id="the-count" class="float-right ts-08em mt-0">
                                        Comptage : <span id="currentcount">0</span>
                                        <span id="maximum"> / 153</span>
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

    $('#contentSMS').keyup(function() 
    {
        var characterCount =    $(this).val().length,
            current = $('#currentcount'),
            maximum = $('#maximum'),
            theCount = $('#the-count');
        
        current.text(characterCount);
     
        if (characterCount >= 153) 
        {
            //maximum.css('color', '#8f0001');
            current.css('color', '#8f0001');
            theCount.css('font-weight','bold');
        } 
        else 
        {
            current.css('color','#648F3B');
            theCount.css('font-weight','normal');
        }
    });

    // -----------------------------------------
    // MAIL AU CLIENT, MODIFICATION DU TITRE ET MESSAGE
    // SELON LE CHOIX DU MODELE
    // -----------------------------------------
    $(document).on('change', '#modalManualSMSAuto', function() 
    {
        var mailChoisi          = $('#modalManualSMSAuto').val();
        var leclientID          =  $('#destinataireSMS').val();
        var leenvoyerPar        =  $('#quiEnvoiSMS').val();

        $.ajax(
        {
            url: '/wp-content/plugins/6tem9pcn/ajax/sms/getSMSAuto.php',
            type: 'POST',
            data: { clientID : leclientID , modalManualMaiAuto : mailChoisi, envoyerPar : leenvoyerPar   },
            success: function(data)
            {               
                //console.log(data);
                 //$("#subject").val(data.sujetMail);
                 $("#contentSMS").val(data.corpsMail);
                 $('#contentSMS').keyup();
            } 
        }); 
    });

    // -----------------------------------------------------
    // Pour envoyer un SMS au client
    // -----------------------------------------------------
    $(document).on("click", ".sendHimSMS", function () {
         var myCLientId     = $(this).data('id');
         var myCLientName   = $(this).data('name');
         var myCLientTel   = $(this).data('tel');
         $(".modal-body #destinataireSMS").val( myCLientId );
         $(".modal-header #emplacementNom").text( myCLientName + ' ('+ myCLientTel + ')');
    });
    /*********************************************************
     * Control for contact on Initiative
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formClientManualSMS').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formClientManualSMS').validate({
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
            submitHandler: function(form) {
               // alert('oui');
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function( jqXHR, settings) {
                                 $('#formClientManualSMS #submitManualSMS').html('Message en cours d\'envoi  <i class="fa fa-circle-o-notch fa-spin"></i>');
                                 $('#formClientManualSMS #submitManualSMS').attr('disabled', 'disabled');
                                 $('#formClientManualSMS .btnCancel').remove();
                                 $('#formClientManualSMS .modal-body').css('opacity', '0.3');
                    },
                    error: function(resultError) {                        

                    },
                    success: function(data) {
                        console.log(data);
                        if (data.success )
                        {
                            var theAlert = $('#modal-client-manualSMS-header-principal').prepend('<div class="alert alert-info mb-2">'+data.compterendu+'. Redirection dans 2 secondes</div>');

                            //setTimeout(function(){ window.location.href = data.redirectTo; }, 500);       
                            setTimeout(function(){  $('#modal-client-manualSMS').modal('hide') ; }, 1500); 

                        }
                        else
                        {
                            var theAlert = $('#modal-client-manualSMS-header-principal').prepend('<div class="alert alert-danger mb-2">'+data.compterendu+'.</div>');
                        } 
                    }      
                });
            }
        });
    }
});
})(jQuery);


</script>