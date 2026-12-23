(function( $ ){

$(document).ready(function(){
    
    // $('#inscription-evenement').unbind();

    /**
     * Add the event id in the modal to add a participant
     *
     * @since    1.1.0
     */ 
    $(document).on('click', '.btn-participationEvent', function(event) { 
    	console.dir( $('#modal-annulation-participation-evenement, #modal-participation-evenement').find('.btnSubmit'))
    	console.dir( $(this).data('idevent') )
        // Initialise les attributs du bouton de la modale pour le futur traitement
        $('#modal-annulation-participation-evenement, #modal-participation-evenement').find('.btnSubmit').attr('data-idevent', $(this).data('idevent') ).attr('data-action_participation', $(this).data('action_participation') );
        $('#modal-annulation-participation-evenement, #modal-participation-evenement').find('.nameEvent').empty().append( $(this).data('nameevent') );
    });

    /**
     * Listener pour gérer l'envoi d'un e-mail à l'organisteur pour le prévenir de la mise en ligne de son événement
     *
     * @since    1.1.0
     */     
    $(document).on('click', '.btn-inscription-evenement', function() { 
        event.preventDefault();
        var btnValider = $(this);
        var btnValiderLoader = $(this).find('.fa');
        var btnAnnuler = $(this).parent().find('.btn-outline-secondary-modal');
        var messageAlert = $(this).parent('.modal-content').find('.messageModalParticiaption');
        messageAlert.empty();

        $.ajax({
            url : eventFrontObject.admin_ajax, 
            method : 'POST', 
            dataType: 'json',
            data : {
                action : eventFrontObject.action_particpation,
                idEvent : btnValider.attr('data-idevent'),
                idFichePro : btnValider.attr('data-idfichepro'),
                action_participation : btnValider.attr('data-action_participation'),
                nonce : eventFrontObject.nonce,
            },
            beforeSend : function ( jqXHR, settings) {
                btnValiderLoader.toggleClass('hidden');
                btnValider.attr('disabled', 'disabled');
                btnAnnuler.attr('disabled', 'disabled');
            },
            success : function( data, textStatus, jqXHR ) { 
                // console.dir( data)
                btnValiderLoader.toggleClass('hidden');
                btnValider.removeAttr('disabled');
                btnAnnuler.removeAttr('disabled');
                if ( data['codeRetour'] )
                {
                    // console.log( 'test retour' )
                    // console.dir( btnValider.data('idevent') )
                    // console.dir($('.btn-participationEvent[data-idevent="' + btnValiderLoader.attr('data-idevent') + '"]'))
                    $('.btn-participationEvent[data-idevent="' + btnValider.attr('data-idevent') + '"]').toggleClass('hidden');
                    if ( btnValider.attr('data-action_participation') == 'inscription' )
                    {
                    	$('#modal-participation-evenement').modal('hide');
                        $(data['html']).prependTo( $('#listeChouxChouxEvent') );
                    }
                    else
                    {
                    	$('#modal-annulation-participation-evenement').modal('hide');
                        $('#item_chouxchoux_' + btnValider.attr('data-idfichepro')). fadeOut('400', function() {
                            $(this).remove();
                        });
                    }
                }
                else
                {
                    messageAlert.append(data['message']);
                }
            },
            error : function(  jqXHR, textStatus, errorThrown ) { 
                console.log( 'AJAX ', jqXHR.getAllResponseHeaders(), textStatus, errorThrown );
            }
        });
    }); 

});

})(jQuery);