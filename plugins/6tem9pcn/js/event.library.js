(function( $ ){

$(document).ready(function(){

    /**
     * Listener pour gérer l'envoi d'un e-mail à l'organisteur pour le prévenir de la mise en ligne de son événement
     *
     * @since    1.1.0
     */     
    $(document).on("click", "#btnEnvoiMailOrganisateur", function() { 
        event.preventDefault();
        var elementCourant = $(this);
        var elementCourantLoader = $(this).find('.fa');
        var messageAlert = $('#messageAlertMailOrganisateur');
        var historiqueMailPublication = $('#historiqueEnvoiMailOrganisateur');
        $.ajax({
            url : eventObject.admin_ajax, 
            method : 'POST', 
            dataType: 'json',
            data : {
                action: eventObject.action_EnvoieMailOrganisateur,
                idPost : elementCourant.data('postid'),
                nonce : eventObject.nonce,
            },
            beforeSend : function ( jqXHR, settings) {
                messageAlert.empty();
                elementCourantLoader.toggleClass('hidden');
                elementCourant.attr('disabled', 'disabled');
            },
            success : function( data, textStatus, jqXHR ) { 
                elementCourantLoader.toggleClass('hidden');
                elementCourant.removeAttr('disabled');
                if ( data['codeRetour'] )
                {
                    messageAlert.append( data['message'] );
                    $(data['info_mail']).appendTo( historiqueMailPublication );
                }
                else
                {
                    messageAlert.append( data['message'] );
                }
            },
            error : function(  jqXHR, textStatus, errorThrown ) { 
                console.log( 'AJAX ', jqXHR.getAllResponseHeaders(), textStatus, errorThrown );
            }
        });
    }); 

    /**
     * Listener pour gérer l'envoi d'un e-mail aux participants inscrits via l'administration
     *
     * @since    1.1.0
     */     
    $(document).on("click", "#btnEnvoiMailParticipant", function() { 
        event.preventDefault();
        var elementCourant = $(this);
        var elementCourantLoader = $(this).find('.fa');
        var messageAlert = $('#messageAlertMailParticipant');
        // Récupération des valeurs des inputs 
	    var participant = $('input[name="itemParticipant[]"]:checked').map(function(_, el) {
	        return $(el).val();
	    }).get();
	    
	    console.dir(serialize(participant));

        $.ajax({
            url : eventObject.admin_ajax, 
            method : 'POST', 
            dataType: 'json',
            data : {
                action: eventObject.action_EnvoieMailParticipant,
                idPost : elementCourant.data('postid'),
                participant : serialize(participant),
                nonce : eventObject.nonce,
            },
            beforeSend : function ( jqXHR, settings) {
                messageAlert.empty();
                elementCourantLoader.toggleClass('hidden');
                elementCourant.attr('disabled', 'disabled');
            },
            success : function( data, textStatus, jqXHR ) { 
                elementCourantLoader.toggleClass('hidden');
                elementCourant.removeAttr('disabled');
                console.dir( data )
                if ( data['codeRetour'] )
                {
                    messageAlert.append( data['message'] );
                    for(var i= 0; i <  data['tabEnvoyeInterface'].length; i++)
                    {
                        // console.log( data['tabEnvoyeInterface'][i]['texte']);
                        // console.log( data['tabEnvoyeInterface'][i]['idFichePro']);
                        $('#item_' + data['tabEnvoyeInterface'][i]['idFichePro']).find('.dateEnvoiEmailParticipant').empty().append(data['tabEnvoyeInterface'][i]['texte']);

                    }
                }
                else
                {
                    messageAlert.append( data['message'] );
                }
            },
            error : function(  jqXHR, textStatus, errorThrown ) { 
                console.log( 'AJAX ', jqXHR.getAllResponseHeaders(), textStatus, errorThrown );
            }
        });
    }); 

    /**
     * Listener pour gérer l'envoi d'un e-mail à l'organisteur pour le prévenir de la mise à jour des participants
     *
     * @since    1.1.0
     */     
    $(document).on("click", "#btnEnvoiMailOrganisateurParticipant", function() { 
        event.preventDefault();
        var elementCourant = $(this);
        var elementCourantLoader = $(this).find('.fa');
        var messageAlert = $('#messageAlertMailParticipant');
        var historique = $('#historiqueEnvoiMailOrganisateurParticipant');
        $.ajax({
            url : eventObject.admin_ajax, 
            method : 'POST', 
            dataType: 'json',
            data : {
                action: eventObject.action_EnvoieMailOrganisateurParticipant,
                idPost : elementCourant.data('postid'),
                nonce : eventObject.nonce,
            },
            beforeSend : function ( jqXHR, settings) {
                messageAlert.empty();
                elementCourantLoader.toggleClass('hidden');
                elementCourant.attr('disabled', 'disabled');
            },
            success : function( data, textStatus, jqXHR ) { 
                elementCourantLoader.toggleClass('hidden');
                elementCourant.removeAttr('disabled');
                if ( data['codeRetour'] )
                {
                    messageAlert.append( data['message'] );
                    $(data['info_mail']).appendTo( historique );
                }
                else
                {
                    messageAlert.append( data['message'] );
                }
            },
            error : function(  jqXHR, textStatus, errorThrown ) { 
                console.log( 'AJAX ', jqXHR.getAllResponseHeaders(), textStatus, errorThrown );
            }
        });
    }); 

    /**
     * Listener pour gérer la suppression d'un professionnel participant
     *
     * @since    1.1.0
     */ 
    function fListenFlushFichePro()
    {
        $('.suppressionIcon').unbind();
        $('.suppressionIcon').on('click', function(event) {
            event.preventDefault();
            var txtprompttitle = $(this).data('prompttitle');
            var inputs = '<input type="hidden" id="idfichepro" name="idfichepro" value="' + $(this).data('idfichepro') + '" />'
            + '<input type="hidden" id="idpost" name="idpost" value="' + $(this).data('idpost') + '" />';
            
            var txtprompt = $(this).data('txtprompt') + inputs;
            var txtpromptstate1 = $(this).data('txtpromptstate1');

            var states = {
                state0: {
                    title : txtprompttitle,
                    html: txtprompt,
                    buttons:{Confirmer:true, Annuler:false},
                    submit: function(e,v,m,f){
                        if(v)
                        {
                            e.preventDefault();
                            // On retire le professionnel de la liste des participants
                            $.ajax({
                                url : eventObject.admin_ajax, 
                                type: "POST",
                                data: {
                                    action: eventObject.action_adminParticpation,
                                    actionParticipation : 'delete',
                                    idFichePro : f.idfichepro,
                                    idPost : f.idpost,
                                    nonce : eventObject.nonce,
                                },
                                dataType: "json",
                                beforeSend : function(jqXHR, settings){
                                },
                                success : function(data, textStatus, jqXHR){
                                }
                            }); 
                            $.prompt.goToState('state1');
                            return false;
                        }
                        $.prompt.close();                        
                    }
                },
                state1: {
                    title : txtprompttitle,
                    html: txtpromptstate1,
                    buttons: { Envoyer : true, Fin: false },
                    focus: 1,
                    submit:function(e,v,m,f){
                        e.preventDefault();
                        if(v)
                        {  
                            // Envoyer l'e-mail
                            $.ajax({
                                url : eventObject.admin_ajax, 
                                type : "POST",
                                data : {
                                    action: eventObject.action_adminParticpation,
                                    actionParticipation : 'delete-mail',
                                    idFichePro : f.idfichepro,
                                    idPost : f.idpost,
                                    nonce : eventObject.nonce
                                },
                                dataType : "json",
                                beforeSend : function(jqXHR, settings){
                                },
                                success : function(data, textStatus, jqXHR){
                                }
                            });                                                       
                        }
                        // Suppresssion de l'html de l'élément
                        $('#item_' + f.idfichepro).css({
                            background: '#fde5e5',
                            border: '1px solid #D32F2F',
                            color: '#D32F2F',
                        }).delay(300).fadeOut('slow', function() {
                            $(this).remove();
                        }); 
                        $.prompt.close();
                    }
                }
            };

            $.prompt(states);
         
        });
    }
    fListenFlushFichePro();

    /**
     * Listener sur la sélection d'un professionnel dans le select
     *
     * @since    1.1.0
     */     
    $(eventObject.nameInputId).on("select2:select", function (e) { 
        /* Act on the event */
        var messageAlert = $('#messageAlert-' + eventObject.nameInput);
        
        // Tableau contnant les id des auteurs deja present dans la liste
        var tabFicheProfessionnelleAttachee = new Array();
        $.each($('#sortableFicheProParticipant').find('li'), function(index, val) {
            tabFicheProfessionnelleAttachee.push( $(this).data('idfichepro').toString() );
        });
		
		messageAlert.empty();

        if ( $.inArray( $(eventObject.nameInputId).val(), tabFicheProfessionnelleAttachee ) == -1 )
        {    
            // On genere le code HTML necessaire pour l'ajout dans la liste
            $.ajax({
                url : eventObject.admin_ajax, 
                data: {
                    action: eventObject.action_adminParticpation,
                    actionParticipation : 'add',
                    idPost : $(eventObject.nameInputId).data('idpost'),
                    idFichePro : $(eventObject.nameInputId).val(),
                    nonce : eventObject.nonce
                },
                method: "POST",
                dataType: 'json',
                error: function(){
                },
                beforeSend: function(jqXHR, settings){
                },
                success: function(data, textStatus, jqXHR){ 
                    if ( data['retour'] == 'success' )
                    {
                        $('#sortableFicheProParticipant').append(data['html']); // Ajout d'un nouvel utilisateur
                        fListenFlushFichePro(); // Listener pour la suppression
                    }
                    else if ( data['retour'] == 'error' )
                    {
                        messageAlert.toggleClass('hidden');
                        messageAlert.html( data['message'] );
                    }
                }
            });                
        }
        else
        {
            // L'élément est déjà présent dans la liste 
            messageAlert.append('<div class="notification-success my-1"><strong>Ce professionnel est déjà présent dans la liste des participants.</strong></div>'); 
        }
                                  
    });

});

})(jQuery);
