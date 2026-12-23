// {



$(document).ready(function(){






    $('form#formModalConnexionReservation').on("submit",function(e)
    {
       e.preventDefault();
       e.stopPropagation();
       //alert("prevent");
       return false;          
    });
    if ( $('#formModalConnexionReservation').length )
    {

        // Application de $.validate sur les formulaires
        $('#formModalConnexionReservation').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                reservationlogin: {
                    email: true,
                    required : true,
                },
                reservationpassword: {
                    required : true,
                }
            },
            messages: {
                reservationlogin: {
                    required: "L'adresse e-mail est obligatoire."
                },
                reservationpassword: {
                    required: "Le mot de passe est obligatoire."
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                if ( $('#notificationErrorLoginReservation').hasClass('d-none') )
                    $('#notificationErrorLoginReservation').removeClass('d-none');

                if ( !$('#notificationErrorLoginReservation').hasClass('d-none') )
                {
                    if ( $('#notificationErrorLoginReservation').find('#' + error[0].id).length == 0)
                        $('#notificationErrorLoginReservation').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                }

                // $(element).parent().find('label').attr('data-error', errorMessage);
                $(element).parent().find('label').addClass('active');
                $('#' + idField).addClass('invalid');                        
                $('#' + idField).removeClass('valid');
            },
            highlight: function(element){
                if( $(element).prev('.input-group').length )
                    $(element).prev('.input-group').addClass('has-error');
                else
                    $(element).closest('.form-group').addClass('has-error');
            },
            success: function(element){
                var idField = element[0].htmlFor;

                if ( !$('#notificationErrorLoginReservation').hasClass('d-none') )
                {
                    if ( $('#notificationErrorLoginReservation').find('#' + element[0].id).length )
                        $('#notificationErrorLoginReservation').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorLoginReservation').find('li').length == 0 )
                    $('#notificationErrorLoginReservation').addClass('d-none');    

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');
                $(element).parent().find('label').removeClass('active');
            },
            invalidHandler: function(form, validator) {
                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
                $('html, body').animate({
                    scrollTop: elementErreur.offset().top-50
                }, 500);                    
            },
            submitHandler: function(form, e) {
                
                e.preventDefault();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#notificationErrorLogin').empty();
                        // $('.submitLoading').toggleClass('hidden');
                        // $('.submitButton').attr('disabled', 'disabled');
                    },
                    success: function(data) {
                        $('#btnValidation').html('Envoyer');
                        $('#btnValidation').removeAttr('disabled');
                        var retour = JSON.parse(data);
                        console.log(retour);
                        
                        if (retour.success)
                        {
                            $('#notificationErrorLoginReservation').html(retour.message);
                            //window.location.replace( data['redirect'] );
                            $('#notificationErrorLoginReservation').addClass('d-none'); 
                            $('#notificationErrorLoginReservation').removeClass('d-block'); 


                            // ZONE LOGIN ON CHANGE LE BOUTON PAR LE LIEN ESPACE CLIENT
                            $('#menuLoginZone').html('<a  href="/espace-personnel-tableau-de-bord/" class="pt-1" title="Votre espace personnel">'+retour.avatar+'</a>');


                            // $("#reservationClientNom").val(retour.nom);
                            // $("#reservationClientPrenom").val(retour.prenom);
                            // $("#reservationClientAdresse").val(retour.adresse);
                            // $("#reservationClientCP").val(retour.cp);
                            // $("#reservationClientVille").val(retour.ville);
                            // $("#reservationClientEmail").val(retour.email);
                            // $("#reservationClientTel").val(retour.tel);

                            $.each( retour.moiclient, function( i, val ) {
                              $( "#" + i ).val( val );
                              $( "#" + i ).trigger( "focus" );
                            });

                            $("#idUser").val(retour.iduser);
                            $("#demandeClientID").val(retour.moiclientid);

                            // Vu que l'utilisateur se connecte on enleve la zone des mots de passes
                            $("#zonePassword").remove();


                            $('#zoneMoiClient').html('<span class="ts-08em text-orange float-end">'+retour.moiclient.reservationClientPrenom+ ' '+retour.moiclient.reservationClientNom+'</span>');
                           

                            // Cloture de la modal
                             setTimeout(function(){
                                $('#modal-connexion-reservation').modal("hide");
                              }, 800); 

                        }
                        else
                        {
                            $('#notificationErrorLoginReservation').html(retour.message);
                            $('#notificationErrorLoginReservation').removeClass('d-none'); 
                            $('#notificationErrorLoginReservation').addClass('d-block'); 
                        }
                        
                    },      
                 });
                return false;                
            }
        });
    }


    /**
     * RESERVATION D'un BOX
     *
     * @since    1.0.0
     */
    //$('form#formReservationChoix').submit(function(e){
        $('form#formReservationChoix').on("submit",function(e)
        {
           e.preventDefault();
           e.stopPropagation();
           //alert("prevent");
           return false;          
        });

    if ( $('#formReservationChoix').length )
    {
        var form = $('#formReservationChoix').validate({
            ignore: '',              
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: 
            {
                reservationChoixDimension: {
                    required: true
                },
                reservationClientEmail: {
                    email: true,
                    required: true
                },
                reservationClientTel: {
                    required: true
                },
                reservationClientNom: {
                    required: true
                },
                reservationClientPrenom: {
                    required: true
                },
                reservationClientAdresse: {
                    required: true
                },
                reservationClientCP: {
                    required: true
                },
                reservationClientPassword1: {
                    required: true
                },
                reservationClientPassword2: {
                    required: true
                },
            },
            messages: 
            {
                reservationChoixDimension: 
                {
                    required: "Choisissez une dimension."
                },
                reservationClientNom: 
                {
                    required: "Le nom est obligatoire."
                },
                reservationClientPrenom: 
                {
                    required: "Le prenom est obligatoire."
                },
                reservationClientEmail: 
                {
                    required: "L'adresse e-mail est obligatoire."
                },
                reservationClientTel: 
                {
                    required: "Le téléphone est obligatoire."
                },
                reservationClientAdresse: 
                {
                    required: "L'adresse est obligatoire."
                },
                reservationClientCP: 
                {
                    required: "Le code postal est obligatoire."
                },
                reservationClientVille: 
                {
                    required: "La ville est obligatoire."
                },
                reservationClientPassword1: 
                {
                    required: "Le mot de passe est obligatoire."
                },
                reservationClientPassword2: 
                {
                    required: "La confirmation du mot de passe est obligatoire."
                },
            },
            errorPlacement: function(error, element)
            {
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                if ( $('#notificationErrorReservation').hasClass('d-none') )
                {
                    $('#notificationErrorReservation').removeClass('d-none');
                }

                if ( !$('#notificationErrorReservation').hasClass('d-none') )
                {
                    if ( $('#notificationErrorReservation').find('#' + error[0].id).length == 0)
                    {
                        $('#notificationErrorReservation').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                    }
                }  

                // $('label[for='+idField+']').removeClass('valid');
                $('label[for='+idField+']').addClass('active invalid');
                $('label[for='+idField+']').attr('data-error', errorMessage);
                $('#' + idField).addClass('invalid');                        
                $('#' + idField).removeClass('valid');
                return false;
            },
            highlight: function(element)
            {
                if( $(element).prev('.input-group').length )
                    $(element).prev('.input-group').addClass('has-error');
                else
                    $(element).closest('.form-group').addClass('has-error');
            },
            success: function(element)
            {
                var idField = element[0].htmlFor;

                $('label[for="' + idField + '"]').removeClass('invalid');
                $('label[for="' + idField + '"]').removeClass('active');

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');

                if ( !$('#notificationErrorReservation').hasClass('d-none') )
                {
                    if ( $('#notificationErrorReservation').find('#' + element[0].id).length )
                        $('#notificationErrorReservation').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorReservation').find('li').length == 0 )
                    $('#notificationErrorReservation').addClass('d-none'); 
                
                $(element).parent().find('label').removeClass('active');
            },
            invalidHandler: function(form, validator) 
            {
                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
    
                $('html, body').animate({
                    scrollTop: $('#notificationErrorReservation').offset().top-100
                }, 500);       
            },
            submitHandler: function(form, e) 
            { 
                var formData = new FormData(form);
                e.preventDefault();
                //console.log(data);
                //alert("stop");
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: formData,//$(form).serialize(),
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btnValidation').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                        $('#btnValidation').attr('disabled', 'disabled');
                        $('#formContact').find('.alert').remove();
                    },
                    success: function(data) {
                        $('#btnValidation').html('Envoyer');
                        $('#btnValidation').removeAttr('disabled');
                        //var retour = JSON.parse(data);
                        // console.log("On y est");
                        //console.log(data);
                         //alert("oui");
                        
                        
                        if (data.success )
                        {
                            //alert("redirect : "+data.redirectTo);
                            //setTimeout(function(){
                                window.location.replace(data.redirectTo);
                            //}, 200); 
                        }
                       // else
                            // var alert = $('#formContact').prepend('<div class="alert alert-danger mb-2">Votre adresse e-mail est bloqu&eacute;e par notre service anti-spam.</div>');
                        
                        // $('html, body').animate({
                        //     scrollTop: alert.offset().top-100
                        // }, 500); 
                    },      
                 });
                return false;
            
            }
        });
 

        
    }


    $('#reservationClientEmail').on("change",function(e)
    {
        var emailRenseigne = $('#reservationClientEmail').val();
        console.log("on va tester l'email " + emailRenseigne);
        $.ajax({
            url: '/wp-content/plugins/6tem9pcn/ajax/reservations/mailExists.php',
            type: "post",
            data: { email: emailRenseigne },
            beforeSend: function() {
                // $('#btnValidation').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                // $('#btnValidation').attr('disabled', 'disabled');
                // $('#formContact').find('.alert').remove();
            },
            success: function(data) 
            {
                console.log(data);   
                if (data.mail_deja_utilise)
                {
                    var alert = $('#mailNonLibre').html('<div class="alert alert-info mb-2">Mail déja utilisé, si c\'est le votre veuillez vous connecter</div>');
                    activateSubmitButton();
                    //$("#reservation-choixBox-submit").prop("disabled", true);
                }
                else
                {
                    var alert = $('#mailNonLibre').html('');
                    activateSubmitButton();
                    //$("#reservation-choixBox-submit").removeAttr('disabled');
                }
            },      
         });

    });





    $('.modifyPassword').on("blur",function()
    {
        p1 = $('#reservationClientPassword1').val().trim(); 
        p2 = $('#reservationClientPassword2').val().trim(); 
        // console.log(p1);
        // console.log(p2);
        if (p1 != p2)
        {
            $('#zonePasswordSame').html('<div data-mdb-alert-init class="alert alert-warning" role="alert" data-mdb-color="warning">Les mots de passe sont différents</div>');
            $('#reservation-choixBox-submit').enable(false);
        }
        else
        {
            if (p1.length < 8)
            {
                $('#zonePasswordSame').html('<div data-mdb-alert-init class="alert alert-warning" role="alert" data-mdb-color="warning">Le mot de passe saisi est trop court (minimum 8 caractères)</div>');
                $('#reservation-choixBox-submit').enable(false);
            }
            else
            {
                var number = /([0-9])/;
                var alphabets = /([a-zA-Z])/;
                var special_characters = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;
                if (p1.match(number) && p1.match(alphabets) && p1.match(special_characters)) 
                {
                    $('#zonePasswordSame').html('<div data-mdb-alert-init class="alert alert-success" role="alert" data-mdb-color="success">Votre mot de passe est assez fort</div>');
                    $('#reservation-choixBox-submit').enable(true);
                }
                else 
                {
                    $('#zonePasswordSame').html('<div data-mdb-alert-init class="alert alert-warning" role="alert" data-mdb-color="warning">Attention, le mot de passe doit contenir des lettres, des chiffres et au moins un caratère spécial</div>');
                    $('#reservation-choixBox-submit').enable(false);
                }
            }
        }
    });




    function isFileImage(file) 
    {
        const acceptedImageTypes = ['image/gif', 'image/jpeg', 'image/png','application/pdf'];
        return file && $.inArray(file['type'], acceptedImageTypes)
    }




    const el = document.getElementById('pdfUpload');
    if (el) 
    {
        document.getElementById('pdfUpload').addEventListener('change', function(event) 
        {
            const file = event.target.files[0];
            //if (file.type === "application/pdf") 
            if (isFileImage(file))
            {
                const fileURL = URL.createObjectURL(file);
                document.getElementById('pdfPreview').src = fileURL;
                $('#pdfPreview').removeClass("d-none")            
            } 
            else 
            {
                alert("Veuillez charger un document valide.");
            }
        });
    }
    
    const el2 = document.getElementById('rciUpload');
    if (el2) 
    {
        document.getElementById('rciUpload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            //if (file.type === "application/pdf") 
            if (isFileImage(file))
            {
                const fileURL = URL.createObjectURL(file);
                document.getElementById('rciUploadPreview').src = fileURL;
                $('#rciUploadPreview').removeClass("d-none")
            } 
            else 
            {
                alert("Veuillez charger un document valide.");
            }
        });
    }

   

    const el3 = document.getElementById('rciUpload');
    if (el3) 
    {
        document.getElementById('assurance').addEventListener('change', function(event) {
            const file = event.target.files[0];
            //if (file.type === "application/pdf") 
            if (isFileImage(file))
            {
                const fileURL = URL.createObjectURL(file);
                document.getElementById('pdfPreview2').src = fileURL;
                $('#pdfPreview2').removeClass("d-none")
            } 
            else 
            {
                alert("Veuillez charger un document valide.");
            }
        });
    }




// fin dociument ready
})



