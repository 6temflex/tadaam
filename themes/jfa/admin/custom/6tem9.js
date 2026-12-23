//new WOW().init();

(function( $ )
{

$(document).ready(function(){


$(document).on('show.bs.modal', '.modal', function () {
  $(this).appendTo('body');
});




    //$(".button-collapse").sideNav();

        /* ================================================================================
         * Control on modal "Image minimal size"
         */

        // $('#alertImageSize').on('click', function(){
        //     var minWidth = $(this).attr('data-width');
        //     var minHeight = $(this).attr('data-height');
        //     $('#modal-uploadError').find('.errorContent').html('La taille minimale des photos doit être de ' + minWidth  + 'x' + minHeight + ' pixels.');
        // });

        /* ================================================================================
         * Avatar upload
         */


        // Launch uploader on click
        // $("#imageUploadAvatar img, #buttonUploadAvatar, #alertPhotoProfil").on('click', function(e){
        //     $("#user_avatar:hidden").trigger('click');            
        // });

        // Upload the avatar
        $(document).on("change", "#user_avatar", function(e) {

            //on change event  
            formdata = new FormData();
            if($(this).prop('files').length > 0)
            {
                file = $(this).prop('files')[0];
                formdata.append("user_avatar", file);

                // Authorize only the files with a weight less than 2Mo
                if ( file.size < 2000000 ) 
                {           
                    jQuery.ajax({
                        url: '/wp-content/themes/mysecure/admin/ajax/uploadAvatar.php',
                        type: "POST",
                        data: formdata,
                        dataType: 'json',
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $("#user_avatar:hidden").val('');
                            $('#buttonUploadAvatar').addClass('disabled');                    
                            $('#imageUploadError').remove();
                            $('#buttonUploadAvatar').parent().append('<div id="imageUploadProgress" class="progress progress-striped active"><div class="bar indeterminate"></div></div>');
                        },
                        success: function (data) {

                            if ( data['success'] && data['url'] != null )
                            {
                                $('#imageUploadAvatar img').attr('src', data['url']);
                                $('#dropdownEspacePersonnel > img').attr('src', data['url']);
                                $('#alertPhotoProfil').removeClass('warning');
                                $('#alertPhotoProfil').addClass('completed');
                                $('#alertPhotoProfil a').html('<i class="fa fa-check-circle fa-fw"></i> <span class="label">Photo de profil</span>');
                                $('#removeAvatar').removeClass('hidden');
                            }
                            else
                            {
                                $('#cardProfile').prepend('<ul id="imageUploadError" class="notification-error"><li id="nomAlerte-error">Une erreur s\'est produite lors de l\'ajout de votre image. Veuillez réessayer.</li></ul>');
                                $('#alertPhotoProfil').addClass('warning');                        
                                $('#alertPhotoProfil').removeClass('completed');
                                $('#alertPhotoProfil a').html('<i class="fa fa-exclamation-triangle fa-fw"></i> <span class="label">Photo de profil</span>');
                            }

                            $('#imageUploadProgress').remove();
                            $('#buttonUploadAvatar').removeClass('disabled');    
                        }
                    });
                }
                else
                {
                    $('#cardProfile').prepend('<ul id="imageUploadError" class="notification-error"><li id="nomAlerte-error">Le poids de votre avatar ne doit pas excéder 2Mo. Veuillez importer un fichier moins volumineux.</li></ul>');               
                }
            }
        });

        // Remove the avatar
        $('#removeAvatar').on('click', function() {
            jQuery.ajax({
                url: '/wp-content/themes/mysecure/admin/ajax/removeAvatar.php',
                type: "POST",
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#imageUploadError').remove();
                    $('#buttonUploadAvatar').parent().append('<div id="imageUploadProgress" class="progress progress-striped active"><div class="bar indeterminate"></div></div>');
                },
                success: function (data) {

                    $('#imageUploadProgress').remove();

                    if ( data['success'] )
                    {
                        $('#imageUploadAvatar').html(data['avatar']);
                        $('#dropdownEspacePersonnel').html(data['avatarSmall']);
                        $('#removeAvatar').addClass('hidden');

                        if ( data['avatarSet'] )
                        {
                            $('#alertPhotoProfil').removeClass('warning');
                            $('#alertPhotoProfil').addClass('completed');
                            $('#alertPhotoProfil a').html('<i class="fa fa-check-circle fa-fw"></i> <span class="label">Photo de profil</span>');
                        }
                        else
                        {
                            $('#alertPhotoProfil').addClass('warning');                        
                            $('#alertPhotoProfil').removeClass('completed');
                            $('#alertPhotoProfil a').html('<i class="fa fa-exclamation-triangle fa-fw"></i> <span class="label">Photo de profil</span>');
                        }
                    }
                    else
                    {
                        $('#cardProfile').prepend('<ul id="imageUploadError" class="notification-error"><li id="nomAlerte-error">Une erreur s\'est produite lors de la suppression de votre image. Veuillez réessayer.</li></ul>');
                    }
                }
            });
        });


        /* Messagerie */
        $(".unreadmessage").on('click',function()
        {    
            var lid = $(this).data("id");

            $.ajax({
                    url: '/wp-content/plugins/6tem9pcn/ajax/messagerie/markAsRead.php', //form.action,
                    type: "post",//form.method,
                    data: {leMessageID:lid},
                    beforeSend: function() {

                    },
                    error: function(resultError) {

                    },
                    success: function(data) 
                    {
                        //console.log(data);
                        if (data.success )
                        {
                            $('#unread-'+lid).html('<i class="fa-solid fa-envelope mr-1"></i>');
                            $('#unread-'+lid).removeClass('text-yellow');
                            $('#unread-'+lid).addClass('text-white');
                        }
                        
                        return false;
                    }    
                });    
        });



        /* ================================================================================
         * Initialisation des tooltips
         */

        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        /* ================================================================================
         * Suppression d'un contenu - Transmission dans la modale du lien permettant la suppression
         */

        $('.modalRemove').on('shown.bs.modal', function (e) {

            var postType = $(e.currentTarget).data('posttype');
            var removalLink = e.relatedTarget.href;
            $(e.currentTarget).find('input[name="removeLink"]').attr('value', removalLink + '&type=' + postType);
        });

        $('.formRemovePost').each(function() {
            $(this).validate({
                submitHandler: function(form) {
                    // We send a confirmation e-mail before the post deletion
                    if ( form.method == 'post' )
                    { 
                        //console.log('ok'+objectCustomJsAdmin.ajaxDir + 'sendEmailAfterPostRemoved.php');
                        $.ajax({
                            url: objectCustomJsAdmin.ajaxDir + 'sendEmailAfterPostRemoved.php',
                            
                            type: form.method,
                            data: $(form).serialize(),
                            beforeSend: function( jqXHR, settings) {
                                $('.formRemovePost .btnRemove').html('Suppression en cours  <i class="fa fa-circle-o-notch fa-spin"></i>');
                                $('.formRemovePost .btnRemove').attr('disabled', 'disabled');
                                $('.formRemovePost .btnCancel').remove();
                                $('.formRemovePost .modal-body').css('opacity', '0.3');
                            },
                            success: function(data, textStatus, jqXHR) {
                                window.location.replace(data.replace(/\"/g, ""));
                            }            
                        });
                    }
                    // Directly delete the post
                    else
                        window.location.replace(jQuery(form).find('input[name="removeLink"]').val());
                }
            });
        });
        /* ================================================================================
         * Controle des formulaires WPUF de renouvellement du mot de passe
         */
        if ( $('#resetpasswordform').length )
        {
            $('#resetpasswordform').validate({
                errorElement: "span",
                errorClass: "text-danger",
                onfocusout:
                    function(element){
                        if ( !this.checkable(element) ) 
                            this.element(element);
                    },
                rules: {
                    pass1: {
                        required: true,
                        minlength: 7
                    },
                    pass2: {
                        required: true,
                        equalTo: '#wpuf-pass1'
                    }
                },
                messages: {
                    
                },
                errorPlacement: function(error, element){
                    if ( element.parent('.input-group').length ) 
                        error.insertAfter(element.parent());
                    else 
                        error.insertAfter(element);
                },
                highlight: function(element){
                    $(element).closest('.form-group').addClass('has-error');
                },
                success: function(element){
                    $(element).closest('.form-group').removeClass('has-error');
                },
                invalidHandler: function(form, validator) {

                }   
            });
        }
        

});

$(window).scroll(function(){
    if ($(this).scrollTop() > 200) {
        $('#scrollToTop').css('display','inline-block').fadeIn();
    } else {
        $('#scrollToTop').fadeOut();
    }
});
/**
     * Control for contact page
     *
     * @since    1.0.0
     */

    if ( $('#formModalCancelCustomer').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formModalCancelCustomer').validate({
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
                //form.preventDefault();
                

                $.ajax({
                    url: '/wp-content/themes/mysecure/admin/ajax/cancelCustomer.php',//orm.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        
                    },
                    success: function(data) { 
                        var retour = data;//JSON.parse(data);
                        //console.log(retour);
                                            
                        if (retour.success )
                        {
                            $('#modalCancelCustomerConfirm').show();
                            $("#formModalCancelCustomer").hide();

                            $('#modalCancelCustomer').delay(500).fadeOut(850);

                              setTimeout(function(){
                                $('#modalCancelCustomer').modal("hide");
                              }, 500);                            

                        }
                        else
                            var theAlert = $('#formModalCancelCustomer').prepend('<div class="alert alert-danger mb-1">Votre adresse e-mail est bloqu&eacute;e par notre service anti-spam.</div>');
                        
                        // $('html, body').animate({
                        //     scrollTop: alert.offset().top-100
                        // }, 500); 
                    }      
                });
            }
        });
    }

   /*********************************************************
     * AJOUTER UN CLIENT
     *
     * @since    1.0.0
     **********************************************************/  
      if ( $('#formAddResident').length )
    {
         
        // Application de $.validate sur les formulaires
        form = $('#formAddResident').validate({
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
                    beforeSend: function() {
                       
                    },
                    error: function(resultError) {
                       

                    },
                    success: function(data) {
                        $('#submitAddResident').html('En cours de traitement, veuillez patienter');
                        //$('#submitAddResident').removeAttr('disabled');

                        if (data.success )
                        {
                            //console.log(data);
                            //var theAlert = $('#modal-modify-client-header-principal').prepend('<div class="alert alert-info mb-2">Le client a bien été modifié. Redirection dans 2 secondes</div>');
                            setTimeout(function(){ window.location.href = data.redirectTo; }, 300);                            
                        }
                        //else
                            //var theAlert = $('#modal-modify-client-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>'); 
                    }      
                });
            }
        });
    }
    /*********************************************************
     * MODIFIER UN CLIENT
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formModifyClient').length )
    {
         
        // Application de $.validate sur les formulaires
        form = $('#formModifyClient').validate({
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
                    beforeSend: function() {
                       
                    },
                    error: function(resultError) {
                       

                    },
                    success: function(data) {
                        $('#submitModifyClient').html('En cours de traitement, veuillez patienter');
                        $('#submitModifyClient').removeAttr('disabled');
                        //console.log(data);
                        if (data.success )
                        {
                            //var theAlert = $('#modal-modify-client-header-principal').prepend('<div class="alert alert-info mb-2">Le client a bien été modifié. Redirection dans 2 secondes</div>');
                            window.location.href = data.redirectTo;                            
                        }
                        else
                            var theAlert = $('#modal-modify-client-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>'); 
                    }      
                });
            }
        });
    }

    $('.formRemovePostManual').each(function() {
            $(this).validate({
                submitHandler: function(form) {
                    // We send a confirmation e-mail before the post deletion
                    if ( form.method == 'post' )
                    { 
                        
                        $.ajax({
                            url: form.action,
                            type: form.method,
                            data: $(form).serialize(),
                            beforeSend: function( jqXHR, settings) {
                               // $('.formRemovePost .btnRemove').html('Suppression en cours  <i class="fa fa-circle-o-notch fa-spin"></i>');
                                // $('.formRemovePost .btnRemove').attr('disabled', 'disabled');
                                // $('.formRemovePost .btnCancel').remove();
                                // $('.formRemovePost .modal-body').css('opacity', '0.3');

                                $('.formRemovePostManual .btnRemove').html('Suppression en cours  <i class="fa fa-circle-o-notch fa-spin"></i>');
                                $('.formRemovePostManual .btnRemove').attr('disabled', 'disabled');
                                $('.formRemovePostManual .btnCancel').remove();
                                $('.formRemovePostManual .modal-body').css('opacity', '0.3');
                            },
                            success: function(data) {                                
                                    //console.log(data);
                                    
                                    if (data.success )
                                    {
                                        var theAlert = $('#modalRemoveHeader').prepend('<div class="alert alert-info mb-2">Suppression réussie. Redirection dans 2 secondes</div>');
                                                                             
                                        setTimeout(function(){ window.location.href = data.redirectTo; }, 500);                            
                                    }
                                    else
                                        var theAlert = $('#modalRemoveHeader').prepend('<div class="alert alert-danger mb-2">Action impossible.</div>');
                                    
                                    // $('html, body').animate({
                                    //     scrollTop: theAlert.offset().top-100
                                    // }, 500); 

                            }            
                        });
                    }
                    // Directly delete the post
                    else
                        window.location.replace(jQuery(form).find('input[name="removeLink"]').val());
                }
            });
        });


// --------------------------------------------
// AUTOSAVE LA CONSULTATION
// --------------------------------------------
$('.autoSaveForm').focusout(function(){ 
    form = $('#chronoForm');
    console.log(this);
    var donnee = $(this).attr("name");
    var valeur = $(this).val().trim();
    var action = form.attr("action");
    var method = form.attr("method");
    //console.log(action);

// console.log("donnee " +donnee);
// console.log("valeur " +valeur);

    if (donnee != '' && valeur != '')
    {
        //console.log('on y est');
        // AJAX request
        $.ajax(
        {
            url: action,
            type: method,
            data: $(form).serialize(),
            success: function(data)
            {
                //console.log(data);
                if (data.success )
                {
                    //  console.log('donnees sauvees');
                    // console.log(data.posologie);
                }
            } 
        });
    } 
});


// --------------------------------------------
// AUTOSAVE LE PRESTATAIRE
// --------------------------------------------
$(document).on('focusout', '.ajaxSavePrestataire', function(){
    form = $('#modifyPrestataire');
    //console.log(this);
    var donnee = $(this).attr("name");
    var valeur = $(this).val().trim();
    var action = form.attr("action");
    var method = form.attr("method");
    //console.log(action);

    var prestaID = $("#prestataireID").val().trim();
    var idUser = $("#idUser").val().trim();

// console.log("donnee " +donnee);
//  console.log("valeur " +valeur);
//  console.log("prestaID " +prestaID);

    if (donnee != '' )//&& valeur != '')
    {
        //console.log('on y est');
        // AJAX request
        $.ajax(
        {
            url: action,
            type: method,
            //data: $(form).serialize(),
            data: {  laDonnee : donnee ,laValeur : valeur , idUser : idUser , prestataireID : prestaID },
            success: function(data)
            {
                console.log(data);
                if (data.success )
                {
                    console.log('donnees sauvees');
                    if (donnee == "prestataireSociete" )
                    {
                        $('#mainTitle').html(valeur);
                    }
                }
            } 
        });
    } 
});



// ------------------------------------------------------------------
// CAS PARTICULIER DES ELEMENTS AJOUTES APRES CHARGEMENT
// ------------------------------------------------------------------
$(document).on('focusout', '.autoSaveFormTextareaAdded', function(){
    form = $('#chronoForm');
    //console.log(this);
    var donnee = $(this).attr("name");
    var valeur = $(this).val().trim();
    var action = form.attr("action");
    var method = form.attr("method");
    //console.log(action);

    if (donnee != '' && valeur != '')
    {
        // AJAX request
        $.ajax(
        {
            url: action,
            type: method,
            data: $(form).serialize(),
            success: function(data)
            {
                if (data.success )
                {
                    //console.log('donnees sauvees');
                    //console.log(data);
                }
            } 
        });
    } 
});
// cas spécifique des selects
$('.autoSaveFormSelect').on('change',function(){ 
    form = $('#chronoForm');
    //console.log(this);
    var donnee = $(this).attr("name");
    var valeur = $(this).val().trim();
    var action = form.attr("action");
    var method = form.attr("method");
    //console.log(action);
    // console.log(valeur);
    // console.log(donnee);

    if ( (donnee != '' && valeur != '') || (donnee == 'plandiet') )
    {
        // AJAX request
        $.ajax(
        {
            url: action,
            type: method,
            data: $(form).serialize(),
            success: function(data)
            {
                if (data.success )
                {
                    //console.log('donnees sauvees');
                    //console.log(data);
                }
            } 
        });
    } 
});


// --------------------------------------------
// AUTOSAVE LES PARAMETRES
// --------------------------------------------
//$('.autoSaveFormParametres').blur(function(){ 
    $(document).on('change', '.autoSaveFormParametres',function(){ 
    form = $('#parametresCentre');
    console.log(this);
    var donnee = $(this).attr("name");
    var valeur = $(this).val().trim();
    var action = form.attr("action");
    var method = form.attr("method");
    console.log(action);
    console.log(donnee);
    console.log(valeur);

    if (donnee != '' && valeur != '')
    {
        // AJAX request
        $.ajax(
        {
            url: action,
            type: method,
            data: $(form).serialize(),
            success: function(data)
            {
                console.log(data);
                if (data.success )
                {
                   console.log('donnees sauvees');
                   console.log(data);
                }
            } 
        });
    } 
});

$('#chronoForm input').keydown(function (e) {
if (e.keyCode == 13) {
    //console.log('blocage');
    e.preventDefault();
    return false;
}
});

$('#startstop').click(function(e){ 
    e.preventDefault();
    form = $('#chronoForm');

    //console.log(this);
    var action = form.attr("action");
    var method = form.attr("method");
    //console.log(action);



    $('input[type=hidden]#flagEndSession').val('goEndSession');

    $.ajax(
    {
        url: action,
        type: method,
        data: $(form).serialize(),
        success: function(data)
        {
             //console.log('Go Johnny go');

            if (data.success )
            {
                //console.log('donnees sauvees');
                //console.log(data);
                //alert("enregistrement ok");
                if (data.redirectTo != '') 
                {
                    setTimeout(function(){ window.location.href = data.redirectTo; }, 500);
                }
            }
        } 
    });
 
});


    // -----------------------------------------------------
    // Pour les graphiques que l'on voudrait aggrandir
    // -----------------------------------------------------
    $(".possibleAggrandir").click(function(){
        
        var whobig     = $(this).data('whobig');
        var whosmall     = $(this).data('whosmall');
        // console.log(whosmall);
        // console.log(whobig);
        $("#"+whosmall).toggle();
        $("#"+whobig).toggleClass("col-12");
    });

    // -----------------------------------------------------
    // Pour envoyer un mail au client
    // -----------------------------------------------------
    $(document).on("click", ".sendHimMail", function () {
         var myCLientId     = $(this).data('id');
         var myCLientName   = $(this).data('name');
         $(".modal-body #leClientID").val( myCLientId );
        // console.log('eee ' + myCLientName);
         $(".modal-header #emplacementNom").text( myCLientName );
         // As pointed out in comments, 
         // it is unnecessary to have to manually call the modal.
         // $('#addBookDialog').modal('show');
    });
    /*********************************************************
     * Control for contact on Initiative
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formClientManualMail').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formClientManualMail').validate({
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
                                $('#formClientManualMail #submitManualMail').html('Message en cours d\'envoi  <i class="fa fa-circle-o-notch fa-spin"></i>');
                                $('#formClientManualMail #submitManualMail').attr('disabled', 'disabled');
                                $('#formClientManualMail .btnCancel').remove();
                                $('#formClientManualMail .modal-body').css('opacity', '0.3');
                    },
                    error: function(resultError) {                        

                    },
                    success: function(data) {
                        // $('#submitAddRdv').html('Envoyer');
                        // $('#submitAddRdv').removeAttr('disabled');
                        //console.log(data);
                        if (data.success )
                        {
                            var theAlert = $('#modal-client-manualMail-header-principal').prepend('<div class="alert alert-info mb-2">Message envoyé. Redirection dans 2 secondes</div>');                           
                            setTimeout(function(){ window.location.href = data.redirectTo; }, 500);                            
                        }
                        else
                        {
                            var theAlert = $('#modal-client-manualMail-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                        }
                        
                        $('html, body').animate({
                            scrollTop: theAlert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
    }

    // -----------------------------------------------------
    // popovers initialization - on hover
    // -----------------------------------------------------
    $('[data-toggle="popover-hover"]').popover({
      html: true,
      trigger: 'hover',
      placement: 'right',
      content: function () { return $(this).data('content'); }    
    });
    // -----------------------------------------------------
    // popovers initialization - on click
    // -----------------------------------------------------
    $('[data-toggle="popover-click"]').popover({
      html: true,
      trigger: 'click',
      placement: 'bottom',
      content: function () { return $(this).data('img'); }
    });

    /*********************************************************
     * ADD SOM UTILISATEUR (WORDPRESS)
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formAddUtilisateur').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formAddUtilisateur').validate({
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
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {                        
                    },
                    error: function(resultError) {                        

                    },
                    success: function(data) {
                        //console.log(data);
                        if (data.success )
                        {
                            var theAlert = $('#modal-add-utilisateur-header-principal').prepend('<div class="alert alert-info mb-2">Utilisateur créé. Redirection dans 2 secondes</div>');                           
                            setTimeout(function(){ window.location.href = data.redirectTo; }, 500);                            
                        }
                        else
                        {
                            var theAlert = $('#modal-add-utilisateur-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, tous les champs doivent être correctement saisis, veuillez recommencer.</div>');
                        }
                        
                        $('html, body').animate({
                            scrollTop: theAlert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
    }

    // -----------------------------------------------------
    // POUR LA MODALE DE MODIFY USER
    // -----------------------------------------------------
    $(document).on("click", ".removeUser", function () {
         var myCLientId         = $(this).data('id');
         var myCLientPrenom     = $(this).data('prenom');
         var myCLientNom        = $(this).data('nom');
         var myCLientEmail      = $(this).data('email');
         var myCLientRole       = $(this).data('role');
         var myCLientActive     = $(this).data('active');
         var tmp    = $(this).data('centres') + ""; 
         var myCLientCentres    = tmp.split(','); 
         var myCLientAdeli     = $(this).data('adeli');



         $(".modal-body #userID").val( myCLientId );
         $(".modal-body #userName").val( myCLientPrenom );
         $(".modal-body #userLastname").val( myCLientNom );
         $(".modal-body #userEmail").val( myCLientEmail );

         $(".modal-body #userRoleModify").val( myCLientRole );
         $(".modal-body #userActiveModify").val( myCLientActive );
         $(".modal-body #userAdeliModify").val( myCLientAdeli );

         
         $(".possibleUncheck").each(function(){
         $(this).prop("checked",false);
       });

         myCLientCentres.forEach(function(item) {
            //console.log(item.trim());
            $( "#centre-modify-"+item.trim() ).prop( "checked", true );
        });


    });
    /*********************************************************
     * MODIFIER UTILISATEUR 
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formModifyUtilisateur').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formModifyUtilisateur').validate({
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
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {                        
                    },
                    error: function(resultError) {                        

                    },
                    success: function(data) {
                        //console.log(data);
                        if (data.success )
                        {
                            var theAlert = $('#modal-modify-utilisateur-header-principal').prepend('<div class="alert alert-info mb-2">Utilisateur modifié. Redirection dans 2 secondes</div>');                           
                            setTimeout(function(){ window.location.href = data.redirectTo; }, 500);                            
                        }
                        else
                        {
                            var theAlert = $('#modal-modify-utilisateur-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, tous les champs doivent être correctement saisis, veuillez recommencer.</div>');
                        }
                        
                        $('html, body').animate({
                            scrollTop: theAlert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
    }
    // -----------------------------------------------------
    // POUR LA MODALE DE SUPPRIMER USER
    // -----------------------------------------------------
    $(document).on("click", ".deleteUser", function () {
         var myCLientId         = $(this).data('id');
         var myCLientPrenom     = $(this).data('prenom');
         var myCLientNom        = $(this).data('nom');

         $("#userIDaSupprimer").val( myCLientId );
         $("#labelUserToDelete").html( myCLientPrenom + ' ' + myCLientNom);

    });
    // -----------------------------------------------------
    // POUR LA MODALE DE SUPPRIMER SERVICE
    // -----------------------------------------------------
    $(document).on("click", "#btnDeleteService", function () {
         var id         = $(this).data('id');
         var name     = $(this).data('name');

         $("#serviceIDaSupprimer").val( id );
         $("#labelServiceToDelete").html( name);

    });
    // -----------------------------------------------------
    // POUR LA MODALE DE MODIFIER SERVICE
    // -----------------------------------------------------
    $(document).on("click", ".modifyService", function () 
    {
         var id                 = $(this).data('id');
         var name               = $(this).data('name');
         var type               = $(this).data('type');
         var soustype           = $(this).data('soustype');
         var soustypeslug       = $(this).data('soustypeslug');
         var soustypeid          = $(this).data('soustypeid');
         var priseEnCharge      = $(this).data('priseencharge');
         var tarifsNegocies     = $(this).data('tarifsnegocies');
         var avantages          = $(this).data('avantages');
         var kdo                = $(this).data('kdo');

         var baseCommission         = $(this).data('basecommission');
         var montantCommission      = $(this).data('montantcommission');
         var commissionCommentaire  = $(this).data('commissioncommentaire');
         var commissionnable        = $(this).data('commissionnable');
         var pourcentageCommission  = $(this).data('pourcentagecommission');
         var tauxTva                = $(this).data('tauxtva');

         
         $("#leServiceID").val( id );
         $("#modifyServiceNom").val( name );
         
         if (type != "") 
        {
            $("."+type).attr("selected", "");
            //$("modifyServiceTypePrestation").val(type);
        }
         $("#modifyServiceSousTypePrestation").val(type);
         $("#zoneSousType").html(soustype);
         $("#demandeSousTypePrestation").val(soustypeid);

         //
         //
         $("#modifyServicePriseEnCharge").val( priseEnCharge );
         $("#modifyServiceTarifsNegocies").val( tarifsNegocies );
         $("#modifyServiceAvantages").val( avantages );
         $("#modifyServiceKdo").val( kdo );
         $("#modifyServiceBaseCommission").val( baseCommission );
         
         $("#modifyServiceMontantCommission").val( montantCommission );
         $("#modifyServiceCommissionCommentaire").val( commissionCommentaire );
         $("#modifyServiceCommissionnable").val( commissionnable );
         $("#modifyServicePourcentageCommission").val( pourcentageCommission );
         $("#modifyServiceTauxTva").val( tauxTva );

    });
    /*********************************************************
     * DELETE UTILISATEUR 
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formDeleteUtilisateur').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDeleteUtilisateur').validate({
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
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {                        
                    },
                    error: function(resultError) {                        

                    },
                    success: function(data) {
                        //console.log(data);
                        if (data.success )
                        {
                            var theAlert = $('#modal-delete-utilisateur-header-principal').prepend('<div class="alert alert-info mb-2">Utilisateur supprimé.<br>Redirection dans 2 secondes</div>');                           
                            setTimeout(function(){ window.location.href = data.redirectTo; }, 500);                            
                        }
                        else
                        {
                            var theAlert = $('#modal-delete-utilisateur-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, tous les champs doivent être correctement saisis, veuillez recommencer.</div>');
                        }
                        
                        $('html, body').animate({
                            scrollTop: theAlert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
    }


    
    // -----------------------------------------
    // REDUIRE AGRANDIR MENU
    // -----------------------------------------
    $(document).on('click', '#reduceMenu', function() 
    {
        $('#espaceprive_un').toggle();
        if ($("#espaceprive_un").hasClass( "col-md-3" )) 
        {
            $("#espaceprive_un").removeClass( "col-12 col-sm-4 col-md-3 col-lg-2");
            $("#espaceprive_deux").removeClass( "col-sm-8 col-md-9 col-lg-10");
             $('#reduceMenu').html('<i class="fa-duotone fa-arrow-circle-right fa-2x elegant-color"></i>')
            $('#espaceprive_un').removeClass('d-none');
            $('#espaceprive_un').removeClass('d-md-block'); 
        }
        else
        {
            $("#espaceprive_un").addClass( "col-12 col-sm-4 col-md-3 col-lg-2" );            
            $("#espaceprive_deux").addClass( "col-sm-8 col-md-9 col-lg-10");
             $('#reduceMenu').html('<i class="fa-duotone fa-arrow-circle-left fa-2x elegant-color"></i>')
            $('#espaceprive_un').addClass('d-none');
            $('#espaceprive_un').addClass('d-md-block'); 
        }
    });
    
    // -----------------------------------------
    // AJOUt D'UN PRESTA
    // DIRECT DEPUIS LISTING CLIENT
    // ON MET LES BONNES VALEURS A LA MODALE
    // -----------------------------------------
    $(document).on('click', '#addPrestationFromList', function() 
    {
        var clientID          =  $(this).data("id");        
        var clientName        =  $(this).data("name");   
        var clientAppt        =  $(this).data("appartement");   
        var clientRes       =  $(this).data("residence");   
        // var centreOfUser      =  $(this).data("centreofuser");   
        // var arisque           =  $(this).data("arisque");   
             
        //$("#modifyRdvPatient-fromList").val(clientID);
        $("#clientMajID").val(clientID);

        $("#modal-add-prestation-fromList-name").html(clientName+" - "+clientAppt+" ("+clientRes+")");
        //$("#centreOfUser-fromList").val(centreOfUser);
        //console.log(clientName);
        // if (arisque == 1) $( "#aRisque-fromList" ).prop( "checked", true );
        // else $( "#aRisque-fromList" ).prop( "checked", false );

    });
    $(document).on('click', '#removeAppartementFromList', function() 
    {
        var clientID          =  $(this).data("id");        
        var clientName        =  $(this).data("name");   
        var clientAppt        =  $(this).data("appartement");   
        var clientApptID      =  $(this).data("numero");   
        var clientRes           =  $(this).data("residence");   


        $("#removeAppartementClientClientID").val(clientID);
        $("#removeAppartementClientAppartID").val(clientApptID);

        $("#modal-removeAppartement-fromList-name").html(clientName);
        $("#modal-removeAppartement-fromList-appt").html(clientAppt);
        $("#modal-removeAppartement-fromList-resi").html(clientRes);

    }); 

    /*********************************************************
     * DEMANDE PRESTATION CONCIERGE
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formDemandePrestationParConcierge').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDemandePrestationParConcierge').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitAddDemandePRestation').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitAddDemandePRestation').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitAddDemandePRestation').html('Envoyer');
                        $('#submitAddDemandePRestation').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitAddDemandePRestation').html('Envoyer');
                        $('#submitAddDemandePRestation').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
    }
    /*********************************************************
     * DEMANDE PRESTATION RAPIDECONCIERGE
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formDemandePrestationRapideParConcierge').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDemandePrestationRapideParConcierge').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitAddDemandePRestation').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitAddDemandePRestation').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitAddDemandePRestation').html('Envoyer');
                        $('#submitAddDemandePRestation').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitAddDemandePRestation').html('Envoyer');
                        $('#submitAddDemandePRestation').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
    }

        if ( $('#formDemandePrestationRapideParConciergePrestataireConnu').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDemandePrestationRapideParConciergePrestataireConnu').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitAddDemandePRestation').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitAddDemandePRestation').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitAddDemandePRestation').html('Envoyer');
                        $('#submitAddDemandePRestation').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitAddDemandePRestation').html('Envoyer');
                        $('#submitAddDemandePRestation').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
    }

    /*********************************************************
     * MODIFICATION PRESTATION RAPIDECONCIERGE
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formDemandePrestationRapideParConciergeModify').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDemandePrestationRapideParConciergeModify').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitModifyDemandePRestation').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitModifyDemandePRestation').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitModifyDemandePRestation').html('Envoyer');
                        $('#submitModifyDemandePRestation').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitModifyDemandePRestation').html('Envoyer');
                        $('#submitModifyDemandePRestation').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                           window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
    }

    /*********************************************************
     * DEMANDE PRESTATION CLIENT
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formDemandePrestation').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDemandePrestation').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitAddDemandePRestation').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitAddDemandePRestation').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitAddDemandePRestation').html('Envoyer');
                        $('#submitAddDemandePRestation').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitAddDemandePRestation').html('Envoyer');
                        $('#submitAddDemandePRestation').removeAttr('disabled');
                        console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;

                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
        // $('form#formDemandePrestation').submit(function(e){
        //    e.preventDefault();
        //    alert('prevent submit');             
        // });
    }
    /*********************************************************
     * DEMANDE PRESTATION RAPIDE
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formDemandeRapideClient').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDemandeRapideClient').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitDemandeRapideClient').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitDemandeRapideClient').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitDemandeRapideClient').html('Envoyer');
                        $('#submitDemandeRapideClient').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitDemandeRapideClient').html('Envoyer');
                        $('#submitDemandeRapideClient').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            
                            setTimeout(function(){ //window.location.href = data.redirectTo; 
                                window.location.href = data.redirectTo;
                            }, 1500);  
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
        // $('form#formDemandePrestation').submit(function(e){
        //    e.preventDefault();
        //    alert('prevent submit');             
        // });
    }

    /*********************************************************
     * AJOUT D'UN PRESTATAIRE
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formAddPrestataire').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formAddPrestataire').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitAddPrestataire').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitAddPrestataire').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitAddPrestataire').html('Envoyer');
                        $('#submitAddPrestataire').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitAddPrestataire').html('Prestation enregistré');
                        $('#submitAddPrestataire').removeAttr('disabled');
                        console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                        //    window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
        // $('form#formDemandePrestation').submit(function(e){
        //    e.preventDefault();
        //    alert('prevent submit');             
        // });
    }
    /*********************************************************
     * AJOUT D'UN SERVICE D'UN PRESTATAIRE
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formAddService').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formAddService').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitAddService').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitAddService').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitAddService').html('Envoyer');
                        $('#submitAddService').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitAddService').html('Service enregistré');
                        //$('#submitAddService').removeAttr('disabled');
                        
                        //var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            //console.log(data);
                            window.location.href = data.redirectTo;
                        }
                        return false;  // Stop form submit  
                    }    

                });
            }
        });
    }
    /*********************************************************
     * MODIFY D'UN SERVICE D'UN PRESTATAIRE
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formModifyService').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formModifyService').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitModifyService').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitModifyService').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitModifyService').html('Envoyer');
                        $('#submitModifyService').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitModifyService').html('Modification enregistrée');
                        $('#submitModifyService').removeAttr('disabled');
                        //console.log(data);
                        //var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                           window.location.href = data.redirectTo;
                        }
                        return false;  // Stop form submit  
                    }    

                });
            }
        });
    }


    /*********************************************************
     * Delete D'UN formDeletePrestataire
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formDeletePrestataire').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDeletePrestataire').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitDeletePrestataire').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitDeletePrestataire').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitDeletePrestataire').html('Envoyer');
                        $('#submitDeletePrestataire').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitDeletePrestataire').html('Suppression effectuée');
                        $('#submitDeletePrestataire').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
    }
    /*********************************************************
     * Delete D'UN formDeletePrestataire
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formDeleteService').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formDeleteService').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitDeleteService').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitDeleteService').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitDeleteService').html('Envoyer');
                        $('#submitDeleteService').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitDeleteService').html('Valider');
                        $('#submitDeleteService').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success)
                        {
                            //window.location.href = data.redirectTo;
                            $('#service'+data.IDaSupprimer).hide();
                            
                           // window.setTimeout( $("#modal-delete-service").modal('hide'), 500 );
                            $("#modal-delete-service").modal('hide');
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
    }

    /*********************************************************
     * TRAITEMENT DEMANDE PRESTATION CLIENT
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#prestationTraitementForm').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#prestationTraitementForm').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                   
                    beforeSend: function() {
                        $('#submitPrestationTraitementForm').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitPrestationTraitementForm').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitPrestationTraitementForm').html('Envoyer');
                        $('#submitPrestationTraitementForm').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">Erreur</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitPrestationTraitementForm').html('Envoyer');
                        $('#submitPrestationTraitementForm').removeAttr('disabled');
                        console.log(data);
                        //var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                       //     window.location.href = data.redirectTo; 
                        }
                        else
                        {
                            $('#formResult').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                        }
                        return false;  // Stop form submit  
                    }    

                });
            }
        });
        // $('form#formDemandePrestation').submit(function(e){
        //    e.preventDefault();
        //    alert('prevent submit');             
        // });
    }

  $(".histoHover").click(function()
  {
        $("#histoHide-" + $(this).data("which") ).toggle();
        if ( $("#histoHide-" + $(this).data("which") ).is(":visible") )
        {
            $("#histoVoir-" + $(this).data("which") ).html('<i class="far fa-times-circle"></i> Fermer le détail');
        }
        else
        {
            $("#histoVoir-" + $(this).data("which") ).html('<i class="fa-duotone fa-arrow-down-triangle-square"></i> Voir le détail de la saisie');
        }
  });


    /*********************************************************
     * PASS RESIDENT
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formSendPass').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formSendPass').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitSendPassw').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitSendPassw').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitSendPassw').html('Envoyer');
                        $('#submitSendPassw').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">Erreur</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitSendPassw').html('Envoyer');
                        $('#submitSendPassw').removeAttr('disabled');
                        
                        if (data.success )
                        {
                            var theAlert = $('#sendPassformResult').prepend('<div class="alert alert-success mb-2">Message envoyé. Redirection dans 2 secondes</div>');                           
                            setTimeout(function(){ //window.location.href = data.redirectTo; 
                                $('#modal-send-passw.modal').toggle();
                            }, 2500);      

                        }
                        return false;  // Stop form submit  
                    }    

                });
            }
        });
    }
    // -----------------------------------------
    // sous type
    // -----------------------------------------
    $(document).on('change', '#demandeTypePrestation', function() 
    {
        var demandeTypePrestation            =  $('#demandeTypePrestation').val();
       
        // on enleve la 1ere virgule
        //console.log( laMasseGraisseuse + " " +lePoids+ " " +lePoidsObjectif);

        $.ajax(
                {
                    url: '/wp-content/plugins/6tem9pcn/ajax/prestations/getSousType.php',
                    type: 'POST',//method,
                    data: { demandeTypePrestation : demandeTypePrestation   },//$(form).serialize(),
                    success: function(data)
                    {
                        if (data.success)
                        {
                            //console.log(data);                            
                            $('#formDemandeTypeSecondaireValue').html(data['html']);
                            
                        }
                    } 
                }); 

    });   
    // -----------------------------------------
    // sous type
    // -----------------------------------------
    $(document).on('change', '#modifyServiceTypePrestation', function() 
    {
        var demandeTypePrestation            =  $('#modifyServiceTypePrestation').val();
       
        // on enleve la 1ere virgule
        //console.log( laMasseGraisseuse + " " +lePoids+ " " +lePoidsObjectif);

        $.ajax(
                {
                    url: '/wp-content/plugins/6tem9pcn/ajax/prestations/getSousType.php',
                    type: 'POST',//method,
                    data: { demandeTypePrestation : demandeTypePrestation   },//$(form).serialize(),
                    success: function(data)
                    {
                        if (data.success)
                        {
                            //console.log(data);                            
                            $('#formModifyServiceTypeSecondaire').html(data['html']);
                            
                        }
                    } 
                }); 

    }); 

    $(document).on('click', '.demandeSousTypePrestation', function() 
    //$(document).on('change', '#demandeSousTypePrestation', function() 
    {
        var demandeSousTypePrestation            =  $('#demandeSousTypePrestation').val();
       
        $.ajax(
                {
                    url: '/wp-content/plugins/6tem9pcn/ajax/prestations/getAllChamps.php',
                    type: 'POST',//method,
                    data: $("form").serialize(),//demandeTypePrestation : demandeTypePrestation , demandeSousTypePrestation : demandeSousTypePrestation  },//
                    //data: $("form#formDemandePrestation").serialize(),//demandeTypePrestation : demandeTypePrestation , demandeSousTypePrestation : demandeSousTypePrestation  },//
                    success: function(data)
                    {
                        if (data.success)
                        {
                            //console.log(data);                            
                            $('#zone_demandeNbPersonnes').html(data['zone_demandeNbPersonnes']);
                            $('#zone_demandeLieu').html(data['zone_demandeLieu']);
                            $('#zone_demandeDestination').html(data['zone_demandeDestination']);
                            $('#zone_demandeDatePrestation').html(data['zone_demandeDatePrestation']);
                            $('#zone_demandeHeurePrestation').html(data['zone_demandeHeurePrestation']);
                            $('#zone_demandeDateRestitution').html(data['zone_demandeDateRestitution']);
                            $('#zone_demandeOptions').html(data['zone_demandeOptions']);
                            $('#zone_demandeCommentaires').html(data['zone_demandeCommentaires']);
                            $('#zone_submitAddDemandePRestation').html(data['zone_submitAddDemandePRestation']);
                            // rajout du choix de time
                            $("#demandeHeurePrestation").removeClass("timepickerMDB");
                            $("#demandeHeurePrestation").addClass("timepickerMDB");

                            $('.timepickerMDB').pickatime({
                                    // 12 or 24 hour 
                                    timeFormat: 'HH:mm:ss',
                                    interval:30,
                                    twelvehour: false,
                                    // Light or Dark theme
                                    darktheme: false,
                                    language:'fr',
                                    clear: 'effacer',
                                    donetext: 'Valider'
                                    
                                }); 

                            $("#demandeDatePrestation").removeClass("datepickerMDB");
                            $("#demandeDatePrestation").addClass("datepickerMDB");
                            $("#demandeDateRestitution").removeClass("datepickerMDB");
                            $("#demandeDateRestitution").addClass("datepickerMDB");

                            $('.datepickerMDB').pickadate({
                                monthsFull: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
                                monthsShort: ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc'],
                                weekdaysShort: ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'],
                                weekdaysFull: ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                                firstDay: 1,
                                today: 'aujourd\'hui',
                                clear: 'effacer',
                                close: 'fermer',
                                formatSubmit: 'yyyy-mm-dd',
                                format: 'dd/mm/yyyy',
                                selectYears: 100,
                                //editable: true,

                                min: new Date(2023,1,1/*1920,1,1*/),
                                max: new Date(/*new Date().getFullYear()*/2030,12,31)
                            });

                            // cas particulier des rapides on choisi le prestataire
                            if ( $("#demandeRapide").length )
                            {
                                $('#zone_demandePrestataire').html(data['zone_demandePrestataire']);
                               // $('#zone_demandeMontantHT').html(data['zone_demandeMontantHT']);
                                $('#zone_demandeMontantTTC').html(data['zone_demandeMontantTTC']);
                                $('#zone_demandeQuantite').html(data['zone_demandeQuantite']);
                                $('#zone_demandeCommissionable').html(data['zone_demandeCommissionable']);
                                $('#zone_demandeFuturStatut').html(data['zone_demandeFuturStatut']);                            
                            }
                        }
                    } 
                }); 

    }); 
$(document).on('change', '.demandeSousTypePrestationIcones', function() 
//    $('input:radio[name="demandeSousTypePrestationIcones"]').change(function()    
    {
        var demandeSousTypePrestation            =  $('.demandeSousTypePrestationIcones:checked').val();
       console.log("oui "+demandeSousTypePrestation);
        $.ajax(
                {
                    url: '/wp-content/plugins/6tem9pcn/ajax/prestations/getAllChamps.php',
                    type: 'POST',//method,
                    data: $("form").serialize(),//demandeTypePrestation : demandeTypePrestation , demandeSousTypePrestation : demandeSousTypePrestation  },//
                    //data: $("form#formDemandePrestation").serialize(),//demandeTypePrestation : demandeTypePrestation , demandeSousTypePrestation : demandeSousTypePrestation  },//
                    success: function(data)
                    {
                        console.log(data);
                        if (data.success)
                        {
                            //console.log(data);                            
                            $('#zone_demandeNbPersonnes').html(data['zone_demandeNbPersonnes']);
                            $('#zone_demandeLieu').html(data['zone_demandeLieu']);
                            $('#zone_demandeDestination').html(data['zone_demandeDestination']);
                            $('#zone_demandeDatePrestation').html(data['zone_demandeDatePrestation']);
                            $('#zone_demandeHeurePrestation').html(data['zone_demandeHeurePrestation']);
                            $('#zone_demandeDateRestitution').html(data['zone_demandeDateRestitution']);
                            $('#zone_demandeOptions').html(data['zone_demandeOptions']);
                            $('#zone_demandeCommentaires').html(data['zone_demandeCommentaires']);
                            $('#zone_submitAddDemandePRestation').html(data['zone_submitAddDemandePRestation']);
                            // rajout du choix de time
                            $("#demandeHeurePrestation").removeClass("timepickerMDB");
                            $("#demandeHeurePrestation").addClass("timepickerMDB");

                            $('.timepickerMDB').pickatime({
                                    // 12 or 24 hour 
                                    timeFormat: 'HH:mm:ss',
                                    interval:30,
                                    twelvehour: false,
                                    // Light or Dark theme
                                    darktheme: false,
                                    language:'fr',
                                    clear: 'effacer',
                                    donetext: 'Valider'
                                    
                                }); 

                            $("#demandeDatePrestation").removeClass("datepickerMDB");
                            $("#demandeDatePrestation").addClass("datepickerMDB");
                            $("#demandeDateRestitution").removeClass("datepickerMDB");
                            $("#demandeDateRestitution").addClass("datepickerMDB");

                            $('.datepickerMDB').pickadate({
                                monthsFull: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
                                monthsShort: ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc'],
                                weekdaysShort: ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'],
                                weekdaysFull: ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                                firstDay: 1,
                                today: 'aujourd\'hui',
                                clear: 'effacer',
                                close: 'fermer',
                                formatSubmit: 'yyyy-mm-dd',
                                format: 'dd/mm/yyyy',
                                selectYears: 100,
                                //editable: true,

                                min: new Date(2023,1,1/*1920,1,1*/),
                                max: new Date(/*new Date().getFullYear()*/2030,12,31)
                            });

                            // cas particulier des rapides on choisi le prestataire
                            if ( $("#demandeRapide").length )
                            {
                                $('#zone_demandePrestataire').html(data['zone_demandePrestataire']);
                               // $('#zone_demandeMontantHT').html(data['zone_demandeMontantHT']);
                                $('#zone_demandeMontantTTC').html(data['zone_demandeMontantTTC']);
                                $('#zone_demandeQuantite').html(data['zone_demandeQuantite']);
                                $('#zone_demandeCommissionable').html(data['zone_demandeCommissionable']);
                                $('#zone_demandeFuturStatut').html(data['zone_demandeFuturStatut']);                            
                            }
                        }
                    } 
                }); 

    }); 
// -----------------------------------------
    // sous type
    // -----------------------------------------
    //$(document).on('click', '.demandeTypePrestationIcones', function()         
    $('input:radio[name="demandeTypePrestation"]').change(function()     
    {
        var demandeTypePrestation  = $(this).val();          ;//=  $('#demandeTypePrestation').val();
       
        // on enleve la 1ere virgule
        //console.log( laMasseGraisseuse + " " +lePoids+ " " +lePoidsObjectif);

        $.ajax(
                {
                    url: '/wp-content/plugins/6tem9pcn/ajax/prestations/getSousTypeIcones.php',
                    type: 'POST',//method,
                    data: { demandeTypePrestation : demandeTypePrestation   },//$(form).serialize(),
                    success: function(data)
                    {
                        if (data.success)
                        {
                            //console.log(data);                            
                            $('#formDemandeTypeSecondaireValue').html(data['html']);
                            
                        }
                    } 
                }); 

    });   


    // -----------------------------------------
    // service d'un prestataire
    // -----------------------------------------
    $(document).on('change', '#demandePrestataireChoisi', function() 
    {
        var lePresta         =  $('#demandePrestataireChoisi').val();
        var leType            =  $('#demandeTypePrestation').val();
        var leSousType        =  $('#demandeSousTypePrestation').val();
       
        // on enleve la 1ere virgule
        //console.log( laMasseGraisseuse + " " +lePoids+ " " +lePoidsObjectif);
      //  console.log( leType + " " +leSousType);

        $.ajax(
                {
                    url: '/wp-content/plugins/6tem9pcn/ajax/prestataires/getServicesFromPrestataire.php',
                    type: 'POST',//method,
                    data: { lePresta : lePresta , demandeTypePrestation : leType , demandeSousTypePrestation : leSousType },//$(form).serialize(),
                    success: function(data)
                    {
                        if (data.success)
                        {
                            //console.log(data);                            
                            $('#zone_demandeService').html(data['html']);
                            
                        }
                    } 
                }); 

    }); 

    // -----------------------------------------
    // service d'un prestataire
    // MAIS special pour le traitement de la demande où seuls les services du sous type
    // sont choisis
    // -----------------------------------------
    $(document).on('change', '#demandePrestataireChoisi-specialCI', function() 
    {
        var lePresta         =  $('#demandePrestataireChoisi-specialCI').val();
        //var leType            =  $('#demandeTypePrestation').val();
        var leSousType        =  $('#demandeSousTypePrestation').val();
       
        // on enleve la 1ere virgule
        //console.log( laMasseGraisseuse + " " +lePoids+ " " +lePoidsObjectif);
      //  console.log( lePresta + " " +leSousType);

        $.ajax(
                {
                    url: '/wp-content/plugins/6tem9pcn/ajax/prestataires/getServicesFromPrestataire-specialCI.php',
                    type: 'POST',//method,
                    data: { lePresta : lePresta , /*demandeTypePrestation : leType ,*/ demandeSousTypePrestation : leSousType },//$(form).serialize(),
                    success: function(data)
                    {
                        if (data.success)
                        {
                            //console.log(data);                            
                            $('#ciDemandeService').html(data['html']);
                            
                        }
                    } 
                }); 

    }); 
    /*********************************************************
     * formRemoveAppartementFromList
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formRemoveAppartementFromList').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formRemoveAppartementFromList').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitRemoveAppartement').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitRemoveAppartement').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitRemoveAppartement').html('Envoyer');
                        $('#submitRemoveAppartement').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formRemoveAppartementFromListformResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitRemoveAppartement').html('Envoyer');
                        $('#submitRemoveAppartement').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formRemoveAppartementFromListformResult').prepend(data.message);
                        if (data.success )
                        {
                            setTimeout(function(){ 
                                window.location.href = data.redirectTo; 
                                //$('#modal-removeAppartement-fromList').toggle();
                            }, 2000);
                            

                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                             return false;  // Stop form submit  
                    }    

                });
            }
        });
        // $('form#formDemandePrestation').submit(function(e){
        //    e.preventDefault();
        //    alert('prevent submit');             
        // });
    }    


    $(document).on('click', '#pen-prestation-type-modify', function() 
    {
        var prestaID          =  $(this).data("id");        
        
        $("#prestationID").val(prestaID);
    }); 

    $(document).on('click', '#submitFormPrestationTypeModify', function() 
    {
        var prestationID      =  $('#prestationID').val();
        var leType            =  $('#demandeTypePrestation').val();
        //var leSousType        =  $('#demandeSousTypePrestation').val();
        var leSousType = $("input[name='demandeSousTypePrestation']:checked").val();
        var demandeNomConcierge        =  $('#demandeNomConcierge').val();

        if ($('#demandeNomConcierge').length == 0) demandeNomConcierge = "N/A";
       
        // on enleve la 1ere virgule
        // //console.log( laMasseGraisseuse + " " +lePoids+ " " +lePoidsObjectif);
        // console.log( "prestationID  " +prestationID);
        // console.log( "leType  " +leType);
        // console.log( "leSousType  " +leSousType);
        // console.log( "demandeNomConcierge  " +demandeNomConcierge);

        $.ajax(
                {
                    url: '/wp-content/plugins/6tem9pcn/ajax/prestations/formPrestationTypeModify.php',
                    type: 'POST',//method,
                    data: { prestationID : prestationID , demandeTypePrestation : leType
                             , demandeSousTypePrestation : leSousType
                             , demandeNomConcierge : demandeNomConcierge
                        },//$(form).serialize(),
                    success: function(data)
                    {
                        //console.log(data);                            
                        if (data.success)
                        {
                            setTimeout(function(){ 
                                window.location.href = data.redirectTo; 
                            }, 100);
                        }
                    } 
                }); 

    }); 

    /*********************************************************
     * clientPrestationDetailFormAjax
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#clientPrestationDetailFormAjax').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#clientPrestationDetailFormAjax').validate({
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
                //tinyMCE.triggerSave();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#clientPrestationDetailSubmit').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#clientPrestationDetailSubmit').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#clientPrestationDetailSubmit').html('Envoyer');
                        $('#clientPrestationDetailSubmit').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#clientPrestationDetailformResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#clientPrestationDetailSubmit').html('Message envoyé');
                        $('#clientPrestationDetailSubmit').removeAttr('disabled');
                        console.log(data);
                        var theAlert = $('#clientPrestationDetailformResult').prepend(data.message);
                        if (data.success )
                        {
                            setTimeout(function(){ 
                                window.location.href = data.redirectTo; 
                                //$('#modal-removeAppartement-fromList').toggle();
                            }, 200);
                            

                        }
                        // else var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                        
                        return false;  // Stop form submit  
                    }    

                });
            }
        });
        // $('form#formDemandePrestation').submit(function(e){
        //    e.preventDefault();
        //    alert('prevent submit');             
        // });
    }    
    



    /*********************************************************
     *
     * AJOUT D'UN BOX
     *
     * @since    1.0.0
     **********************************************************/  

/*
    if ( $('#formBoxAdd').length )
    {       

        // Application de $.validate sur les formulaires
        form = $('#formBoxAdd').validate({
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
                    
                // console.log("oui");
                // console.log("On y est !");
                // alert();
                //tinyMCE.triggerSave();
                
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#boxSubmit').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#boxSubmit').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#boxSubmit').html('Envoyer');
                        $('#boxSubmit').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#boxSubmit').html('Box enregistré');
                        $('#boxSubmit').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                          //  window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                       
                        return false;
                    }    

                });                 
            }
        });

        $('form#formBoxAdd').submit(function(e){
           e.preventDefault();
           //alert('prevent submit');             
        });
    }
*/    
    /*********************************************************
     *
     * MODIFICATION D'UN BOX
     *
     * @since    1.0.0
     **********************************************************/  
/*  if ( $('#formBoxModify').length )
    {       

        // Application de $.validate sur les formulaires
        form = $('#formBoxModify').validate({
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
                    
                // console.log("oui");
                // console.log("On y est !");
                // alert();
                //tinyMCE.triggerSave();
                
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#boxSubmit').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#boxSubmit').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#boxSubmit').html('Envoyer');
                        $('#boxSubmit').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#boxSubmit').html('Box enregistré');
                        //$('#boxSubmit').removeAttr('disabled');
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                       
                        return false;
                    }    

                });                 
            }
        });

        $('form#formBoxModify').submit(function(e){
           e.preventDefault();
           //alert('prevent submit');             
        });
    }
*/    
     /*********************************************************
     *
     * ASSOCIER CLIENT ET BOX
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formAddBoxToClient').length )
    {       

        // Application de $.validate sur les formulaires
        form = $('#formAddBoxToClient').validate({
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
                  
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitRemoveBoxToClient').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitRemoveBoxToClient').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitRemoveBoxToClient').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitRemoveBoxToClient').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitRemoveBoxToClient').html('Votre demande est traitée');
                       // $('#submitRemoveBoxToClient').removeAttr('disabled');
                        console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                       
                        return false;
                    }    

                });                 
            }
        });

        $('form#formAddBoxToClient').submit(function(e){
           e.preventDefault();
           //alert('prevent submit');             
        });
    }
    /*********************************************************
     *
     * DISSOCIER CLIENT ET BOX
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formRemoveBoxToClient').length )
    {       

        // Application de $.validate sur les formulaires
        form = $('#formRemoveBoxToClient').validate({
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
                
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitRemoveBoxToClient').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitRemoveBoxToClient').attr('disabled', 'disabled');
                    },
                    error: function(resultError) {
                        $('#submitRemoveBoxToClient').html('En cours de traitement <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitRemoveBoxToClient').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var theAlert = $('#formResult').prepend('<div class="alert alert-danger">fdsfds</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: theAlert.offset().top-100
                            }, 500);
                        }
                    },
                    success: function(data) {
                        $('#submitRemoveBoxToClient').html('Votre demande est traitée <i class="fa fa-refresh fa-spin"></i>');
                        //$('#submitRemoveBoxToClient').removeAttr('disabled');
                        console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;
                        }
                        // else
                        //     var theAlert = $('#modal-add-rdv-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>');
                       
                        return false;
                    }    

                });                 
            }
        });

        $('form#formRemoveBoxToClient').submit(function(e){
           e.preventDefault();
           //alert('prevent submit');             
        });
    }

    
    $(document).on("click", ".btnRemoveBoxFromClient", function () 
    {
         var dataID         = $(this).data('id');
         var dataName     = $(this).data('name');
         var datarid     = $(this).data('rid');
         var datadateecheance     = $(this).data('dateecheance');

         

// console.log(datarid);
// console.log(datadateecheance);
         $("#formRemoveBoxToClient #formRemoveBoxToClient-BoxID").val( dataID );
         $("#formRemoveBoxToClient #formRemoveBoxToClient-rID").val( datarid );
         $("#formRemoveBoxToClient #nameOfBoxToRetire").html( dataName );                 
         $("#formRemoveBoxToClient #rIDtoRetire").html( datarid );                 
         $("#formRemoveBoxToClient #dateecheancetoRetire").html( datadateecheance );                 
    });




    // -----------------------------------------
    // -----------------------------------------
    // -----------------------------------------
    if ( $('#dtProduit').length )
    {
        $('#dtProduit').DataTable({
            "ordering": true // false to disable sorting (or any other option)
        ,   "paging":false
        ,   "oLanguage": {
          //"sSearch": "<span>Trouver un produit :</span> _INPUT_" //search
          "sSearch": "_INPUT_" //search
        ,"sInfo":           "_START_ &agrave; _END_ sur _TOTAL_",
            "sInfoEmpty":      "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
            "sInfoFiltered":   "(filtrage parmis _MAX_ &eacute;l&eacute;ments au total)",       
          }
        ,"columnDefs": [
            { "width": "5%", "targets": 0 },
            { "width": "50%", "targets": 1 },
            { "width": "25%", "targets": 2 },
            { "width": "20%", "targets": 3 }
             ]
        ,"autoWidth": false
        ,"order": [[ 0, "asc" ], [ 1, "asc" ]],
        });
    }
    if ( $('#dtPlanDiet').length )
    {
        $('#dtPlanDiet').DataTable({
            "ordering": true // false to disable sorting (or any other option)
        ,   "paging":false
        ,   "oLanguage": {
          //"sSearch": "<span>Trouver un produit :</span> _INPUT_" //search
          "sSearch": "_INPUT_" //search
        ,"sInfo":           "_START_ &agrave; _END_ sur _TOTAL_",
            "sInfoEmpty":      "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
            "sInfoFiltered":   "(filtrage parmis _MAX_ &eacute;l&eacute;ments au total)",       
          }
        ,"columnDefs": [
                    { "width": "5%", "targets": 0 },
                    { "width": "50%", "targets": 1 },
                    { "width": "25%", "targets": 2 },
                    { "width": "20%", "targets": 3 }
                     ]
        ,"autoWidth": false
        ,"order": [[ 0, "asc" ], [ 1, "asc" ]],
        });
    }

    $('.dataTables_length').addClass('bs-select');

    //$('.dataTables_filter').addClass('pull-left');
    $('.dataTables_filter').addClass('p-0 m-0');
    $('.dataTables_filter label,.dataTables_filter label input').addClass('m-0');

})(jQuery);