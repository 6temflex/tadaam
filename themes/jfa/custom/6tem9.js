var centerFormSearch;
var varGetGeoLocalisationFormSearch;



(function( $ )
{

$(document).ready(function(){

    $('.mdb-select').materialSelect();

    $('.variations select').materialSelect();
    $('#calc_shipping_country').materialSelect();
    $('.mdb-select').click(function( event ) {
        event.stopPropagation();
    });  // fixes first click

    $('[data-toggle="tooltip"]').tooltip();
    $(".mask").removeClass('waves-effect waves-light');
    $(".navbar-brand").removeClass('waves-effect waves-light');


    /**
     * Control for contact page
     *
     * @since    1.0.0
     */


    if ( $('#formContact').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formContact').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                email: {
                    email: true,
                    required: true
                },
                message: {
                    required: true
                },
                destinataire: {
                    required: true
                }
            },
            messages: {
                nom: {
                    required: "Le nom est obligatoire."
                },
                email: {
                    required: "L'adresse e-mail est obligatoire."
                },
                message: {
                    required: "Le message est obligatoire."
                },
                destinataire: {
                    required: "Le destinataire est obligatoire."
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                if ( $('#notificationErrorContact').hasClass('hidden') )
                    $('#notificationErrorContact').removeClass('hidden');

                if ( !$('#notificationErrorContact').hasClass('hidden') )
                {
                    if ( $('#notificationErrorContact').find('#' + error[0].id).length == 0)
                        $('#notificationErrorContact').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');

                if ( !$('#notificationErrorContact').hasClass('hidden') )
                {
                    if ( $('#notificationErrorContact').find('#' + element[0].id).length )
                        $('#notificationErrorContact').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorContact').find('li').length == 0 )
                    $('#notificationErrorContact').addClass('hidden'); 
                
                $(element).parent().find('label').removeClass('active');
            },
            invalidHandler: function(form, validator) {

                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
                $('html, body').animate({
                    scrollTop: $('#notificationErrorContact').offset().top-100
                }, 500);                  
            },
            submitHandler: function(form,e) {
                alert("oui2");
                //e.preventDefault();
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#btnValidation').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                        $('#btnValidation').attr('disabled', 'disabled');
                        $('#formContact').find('.alert').remove();
                    },
                    success: function(data) {
                        $('#btnValidation').html('Envoyer');
                        $('#btnValidation').removeAttr('disabled');
                        var retour = JSON.parse(data);
                        console.log(retour);
                        //console.log(retour.success);
                        

                        //if ( data == 'true' )
                        //if (retour.score > 0.4 )
                        if (retour.success )
                        {
                            var alert = $('#formContact').prepend('<div class="alert alert-info mb-2">Votre message a &eacute;t&eacute; envoy&eacute;.</div>');
                            $('#message').val('');
                        }
                        else
                            var alert = $('#formContact').prepend('<div class="alert alert-danger mb-2">Votre adresse e-mail est bloqu&eacute;e par notre service anti-spam.</div>');
                        
                        $('html, body').animate({
                            scrollTop: alert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
        $("#formContact").submit(function(e){
                console.log("contact");alert();
             e.preventDefault();
          });
    }


    //if ( document.getElementById("for-main-where") !== null )
    if ( document.getElementById("formainwhere") !== null )    
    {
        var addressPredictions;
        var autocompleteService = new google.maps.places.AutocompleteService();
        //var inputMain = document.getElementById('for-main-where');
        var inputMain = document.getElementById('formainwhere');

        var optionsAutocomplete = {
            // types: ['(cities)'],
            componentRestrictions: {country: ['fr', 'be', 'ch', 'it',  'es', 'lu', 'mc', 'nl', 'de', 'ad', 'sc', 'wf', 'pm', 'pf', 'gf', 'yt','re', "gp", "mq", "re", "pm", "yt", "nc", "mf", "tf"]}
        };        
        var autocomplete = new google.maps.places.Autocomplete( inputMain, optionsAutocomplete );
        var varGetGeoLocalisation,
            place;

        // Permet d'exploiter les prédictions de l'autocomplete
        function predictionsCallback(predictions, status) {
            if (status != google.maps.places.PlacesServiceStatus.OK) {
                toastr.options = {
                    'closeButton': true, // true/false
                    'debug': false, // true/false
                    'newestOnTop': false, // true/false
                    'progressBar': true, // true/false
                    'positionClass': 'toast-bottom-right', // toast-top-right / toast-top-left / toast-bottom-right / toast-bottom-left
                    'preventDuplicates': false, //true/false
                    'onclick': null,
                    'showDuration': '300', // in milliseconds
                    'hideDuration': '1000', // in milliseconds
                    'timeOut': '5000', // in milliseconds
                    'extendedTimeOut': '1000', // in milliseconds
                    'showEasing': 'swing',
                    'hideEasing': 'linear',
                    'showMethod': 'fadeIn',
                    'hideMethod': 'fadeOut'
                }            
                toastr.error('Nous ne pouvons pas localiser ce lieu !');
                return;
            }
            addressPredictions = predictions;
            //$('#for-main-where').val(predictions[0].description); // On copie la description du place
            $('#formainwhere').val(predictions[0].description); // On copie la description du place
            
            // Récupération des informations de la premiÃ¨re prediction et on execute le moteur de recherche
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode({"address":predictions[0].description }, function(results, status) {
                if ( status == google.maps.GeocoderStatus.OK )
                { 
                    place = results[0];

                    varGetGeoLocalisationFormSearch = '&b=' + String( String( eval( place.geometry.viewport.getNorthEast().lat() - 0.002 ) )+  ',' + eval( place.geometry.viewport.getNorthEast().lng() - 0.002 ) ) + ',' + String( eval( place.geometry.viewport.getSouthWest().lat() + 0.002 ) ) + ',' + String( eval( place.geometry.viewport.getSouthWest().lng() + 0.002 ) );
                    // varGetGeoLocalisationFormSearch = '&l='+predictions[0].description+'&b=' + String( String( eval( place.geometry.viewport.getNorthEast().lat() - 0.002 ) ) +  ',' + eval( place.geometry.viewport.getNorthEast().lng() - 0.002 ) ) + ',' + place.geometry.location.lng() + ',' + String( eval( place.geometry.viewport.getSouthWest().lat() + 0.002 ) ) + ',' + String( eval( place.geometry.viewport.getSouthWest().lng() + 0.002 ) );
                    centerFormSearch = '(' + place.geometry.location.lat() + ',%20' + place.geometry.location.lng() + ')';                    
                }
            });
            return predictions;
        }

        autocomplete.addListener('place_changed', function() {
            place = autocomplete.getPlace();
            if (!place.geometry) 
            {
                return;
               
            }
            varGetGeoLocalisationFormSearch = '&b=' + String( String( eval( place.geometry.viewport.getNorthEast().lat() - 0.002 ) )+  ',' + eval( place.geometry.viewport.getNorthEast().lng() - 0.002 ) ) + ',' + String( eval( place.geometry.viewport.getSouthWest().lat() + 0.002 ) ) + ',' + String( eval( place.geometry.viewport.getSouthWest().lng() + 0.002 ) );
            
            centerFormSearch = '(' + place.geometry.location.lat() + ',%20' + place.geometry.location.lng() + ')';
        });   

        $('#formSearchHome').on('submit', function(event) {
            event.preventDefault();

            // TEST
                    function success(pos) {
                          var crd = pos.coords;

                          console.log('Votre position actuelle est :');
                          console.log(`Latitude : ${crd.latitude}`);
                          console.log(`Longitude: ${crd.longitude}`);
                          console.log(`Plus ou moins ${crd.accuracy} mètres.`);


                            var geocoder = new google.maps.Geocoder;
                            var latlng = {lat: pos.coords.latitude, lng: pos.coords.longitude};

                              geocoder.geocode({'location': latlng}, function(results, status)
                              {
                                if (status === 'OK') 
                                {
                                    place = results[0];
                                    varGetGeoLocalisationFormSearch = '&b=' + String( String( eval( place.geometry.viewport.getNorthEast().lat() - 0.002 ) )+  ',' + eval( place.geometry.viewport.getNorthEast().lng() - 0.002 ) ) + ',' + String( eval( place.geometry.viewport.getSouthWest().lat() + 0.002 ) ) + ',' + String( eval( place.geometry.viewport.getSouthWest().lng() + 0.002 ) );
                                    // varGetGeoLocalisationFormSearch = '&l='+predictions[0].description+'&b=' + String( String( eval( place.geometry.viewport.getNorthEast().lat() - 0.002 ) ) +  ',' + eval( place.geometry.viewport.getNorthEast().lng() - 0.002 ) ) + ',' + place.geometry.location.lng() + ',' + String( eval( place.geometry.viewport.getSouthWest().lat() + 0.002 ) ) + ',' + String( eval( place.geometry.viewport.getSouthWest().lng() + 0.002 ) );
                                    centerFormSearch = '(' + place.geometry.location.lat() + ',%20' + place.geometry.location.lng() + ')';  
                                    //alert("oui plo");

                                    document.location.replace( $('#form-main-what').val() + varGetGeoLocalisationFormSearch + '&z=10&c=' + centerFormSearch + '&extendSearch=yes&pg=1'  )

                                }
                                else
                                {
                                  // on traite l'erreur OVER_QUERY_LIMIT
                                  if ( status == google.maps.GeocoderStatus.OVER_QUERY_LIMIT)
                                  {
                                    // relance la requete
                                    setTimeout( function(){
                                      geocodeLatLng( position); // rappel fonction avec meme param
                                    }, 200);
                                  }
                                }      
                              });
                            //alert("oui");

                          return crd;
                        };

                        
            // /TEST

            if (!place)//.geometry) 
            {
                // Si la geolocalisation du navigateur est activée
                if(navigator.geolocation)     
                {
                    navigator.geolocation.getCurrentPosition(success);
                }
                else
                {
                    // Si l'utilsiateur n'a pas choisi de prédiction mais qu'il a appuyer sur le touche entrée
                    autocompleteService.getPlacePredictions(
                        {
                            input: place.name,
                            componentRestrictions: {country: ['fr', 'be', 'ch', 'it',  'es', 'lu', 'mc', 'nl', 'de', 'ad', 'sc', 'wf', 'pm', 'pf', 'gf', 'yt','re']}
                        }, 
                        predictionsCallback
                    );   
                }
               

                            
                return;
            }
            //console.log ( $('#form-main-what').val() + varGetGeoLocalisationFormSearch + '&z=10&c=' + centerFormSearch + '&extendSearch=yes' );
            //alert()
            document.location.replace( $('#form-main-what').val() + varGetGeoLocalisationFormSearch + '&z=10&c=' + centerFormSearch + '&extendSearch=yes&pg=1' + '&geoL=1'   )
            //document.location.replace( $('#form-main-what').val() + varGetGeoLocalisationFormSearch + '&z=10&c=' + centerFormSearch + '&pg=1'  + '&extendSearch=no' )
        });      
    }

    /**
     * Gestion des modales
     *
     * @since    1.0.0
     */ 
    $('#btn-modal-connexion').click(function() {
        $('#modal-inscription').modal('hide');
        setTimeout(function(){
            $('#modal-connexion').modal('show');
        }, 500);        
    });

    $('#btn-modal-inscription').click(function() {
        $('#modal-connexion').modal('hide');
        setTimeout(function(){
            $('#modal-inscription').modal('show');
        }, 500);         
    });

    $('#btn-modal-inscription-mail').click(function() {
        $('#modal-inscription').modal('hide');
        setTimeout(function(){
            $('#modal-inscription-mail').modal('show');
        }, 500);  
    });

    $('#modal-connexion').on('shown.bs.modal', function (e) {
      // console.log ( History.getState() )
      $('input[name="redirectTo"]').val(History.getState().hashedUrl);
      $('.js-googlel').attr('href', History.getState().hashedUrl);
    })

    $(document).on("click", "[data-target='#modal-connexion']", function(event) { 
        // If this is a link
        if ( $(this).closest('a').length )
        {
            $('#creationCompteModale, #connexionCompteModale').find('[name="redirect_to"]').val($(this).attr('href'));
            $('#facebookLog').find('[name="redirect_to"]').val($(this).attr('href'));
            $('#facebookRegister').find('[name="redirect_to"]').val($(this).attr('href'));
            $('#facebookLog').attr('data-redirect', $(this).attr('href'));
            $('#facebookRegister').attr('data-redirect', $(this).attr('href'));
        }
        else if ( $(this).hasClass('card-heart') )
        {
            $('#creationCompteModale, #connexionCompteModale').find('[name="favoriteID"]').val($(this).attr('data-id'));
            $('#creationCompteModale, #connexionCompteModale').find('[name="favoritemetakey"]').val($(this).attr('data-metakey'));

            $('#facebookLog').find('[name="favoriteID"]').val($(this).attr('data-id'));
            $('#facebookLog').find('[name="favoritemetakey"]').val($(this).attr('data-metakey'));

            $('#facebookRegister').find('[name="favoriteID"]').val($(this).attr('data-id'));
            $('#facebookRegister').find('[name="favoritemetakey"]').val($(this).attr('data-metakey'));
        }
    });

    /**
     * Infinite scroll
     *
     * @since    1.0.0
     */ 
    $('.moreContent').on('click', function() {

        var current = $(this);
        var postType = current.attr('data-posttype');
        var paged = current.attr('data-paged');
        var author = current.attr('data-author');
        var postperpage = current.attr('data-postperpage');
        var meta = current.attr('data-meta');

        if ( author == undefined )
            author = '';
        if ( postperpage == undefined )
            postperpage = '';
        if ( meta == undefined )
            meta = '';

        $.ajax({
            url: ajaxObject.urlTheme + '/inc/ajaxForm/moreContent.php',
            type: 'post',
            dataType: 'json',
            data: 'posttype=' + postType + '&paged=' + paged + '&author=' + author + '&postperpage=' + postperpage + '&meta=' + meta,
            beforeSend: function() {
                current.attr('disabled', 'disabled');
            },
            success: function(data) {

                $('#panel-' + postType).find('.content').append(data['display']);
                current.attr('data-paged', parseFloat(paged)+1);
                current.removeAttr('disabled');

                //  If all the messages are shown
                if ( data['end'] )
                    current.addClass('hidden');
            }            
        });
    });

    // Load more messages
    $('#moreComments').click( function() {
        var paged = parseFloat($('#moreComments').attr('data-page'));

        $.ajax({
            url: ajaxObject.urlTheme + '/inc/ajaxForm/moreComments.php',
            type: 'post',
            dataType: 'json',
            data: 'postid=' + $(this).data('postid') + '&paged=' + paged + '&postperpage=' + $(this).data('postperpage'),
            beforeSend: function() {
                $('#containerComments').addClass('blockLoading');
                $('#moreComments').attr('disabled', 'disabled');
            },
            success: function(data) {
                $('#containerComments').append(data['display']);

                $('#moreComments').attr('data-page', paged+1);

                $('#containerComments').removeClass('blockLoading');                  
                $('#moreComments').removeAttr('disabled');

                // If all the messages are shown
                if ( data['end'] )
                    $('#containerMoreComments').addClass('hidden');
            }            
        });
    });

    /**
     * Signalement
     *
     * @since    1.0.0
     */ 
    if ( $('#reportButton').length )
    {
        // Signal one post
        //fActionReport();
    }

    /**
     * Gestion du carousel
     *
     * @since    1.0.0
     */ 
    $('.container-liste .carousel').carousel({
        interval: false
    })   

    /**
     * Archives fiches pratiques
     *
     * @since    1.0.0
     */ 

    $('#monthSelectorFichesPratiques').change(function(event) {

        var month = $(this).val();

        $.ajax({
            url: ajaxObject.urlTheme + '/inc/ajaxForm/loadConseilMois.php',
            type: 'post',
            dataType: 'json',
            data: 'month=' + month,
            beforeSend: function() {
                $('.list-potagerMois').fadeTo( "fast", 0.4 );
            },
            success: function(data) {
                $('.list-potagerMois').fadeTo( "fast", 1 );
                $('.list-potagerMois').html(data['display']);
            }            
        });

    });

    /**
     * Gestion dates évÃ©nements
     *
     * @since    1.0.0
     */

     $('select[name="dayStart"]').change(function(event) {

        var dayStart = $(this).val();
        var dayEnd = $('select[name="dayEnd"]').val();

        if ( dayEnd == '' )
            $('select[name="dayEnd"]').val(dayStart);

    });

     $('select[name="monthStart"]').change(function(event) {

        var monthStart = $(this).val();
        var monthEnd = $('select[name="monthEnd"]').val();

        if ( monthEnd == '' )
        {
            $('select[name="monthEnd"]').val(monthStart);
        }

    });

     $('select[name="yearStart"]').change(function(event) {

        var yearStart = $(this).val();
        var yearEnd = $('select[name="yearEnd"]').val();

        if ( yearEnd == '' )
        {
            $('select[name="yearEnd"]').val(yearStart);
        }

    });

    /**
     * Archives annonces et fiche-pro
     *
     * @since    1.0.0
     */ 
        
    // Gestion des collapse des archives
    $('#collapseAlerte').on('show.bs.collapse', function () {
        $('#collapseSearch').collapse('hide');
    });

    $('#collapseSearch').on('show.bs.collapse', function () {
        $('#collapseAlerte').collapse('hide');
    });

    // Surcharge des liens du sous-menu des archives annonces et pro
    if ( $('.lienSousMenuAnnonce').length )
    {
        $('.lienSousMenuAnnonce').on('click', function(event) {
            event.preventDefault();
            /* Act on the event */
            $(location).attr( 'href',  $(this).attr('href') + '?' + $('#urlLocalisation').val() );
        });
    }

    // Call favorite script if needed
    if ( $('.btnFavoris.btn-block').length )
        fActionFavorite();

    /**
     * Comment rating script 
     *
     * @since    1.0.0
     */   
    if ( $('#sendComment').length )
    {
        $(this).find('.star').on('click', function() {

            // Write the rate
            var indexStar = $(this).index();
            $('#rateValue').val(5-indexStar);

            // If woocommerce
            if ( $(this).parent().hasClass('woocommerce-rating') && $('#ratingWooCommerce').length )
                $('#ratingWooCommerce option[value="' + (5-indexStar) +'"]').prop('selected', true);

            // Rate the inferior stars of the current clicked star
            $(this).parent().find('.star').each(function () {
                if ( $(this).index() >= indexStar )
                    $(this).addClass('active');
                else
                    $(this).removeClass('active');
            });
        });
    }

    /**
     * Control for new comment form (with rating) 
     *
     * @since    1.0.0
     */  
    if ( $('#sendComment').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#sendComment').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                email: {
                    email: true
                }
            },
            messages: {
                nom: {
                    required: "Le nom est obligatoire."
                },
                prenom: {
                    required: "Le prénom est obligatoire."
                },
                author: {
                    required: "Le prénom est obligatoire."
                },
                city: {
                    required: "La ville est obligatoire."
                },
                email: {
                    required: "L'adresse e-mail est obligatoire."
                },
                message: {
                    required: "Le message est obligatoire."
                },
                comment: {
                    required: "Le message est obligatoire."
                },
                rateValue: {
                    required: "La note est obligatoire."
                },
                rating: {
                    required: "La note est obligatoire."
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                // $(element).parent().find('label').attr('data-error', errorMessage);
                $(element).parent().find('label').addClass('active');
                $('#' + idField).addClass('invalid');                        
                $('#' + idField).removeClass('valid');

                 if ( $('#notificationErrorComment').hasClass('hidden') )
                    $('#notificationErrorComment').removeClass('hidden');

                if ( !$('#notificationErrorComment').hasClass('hidden') )
                {
                    if ( $('#notificationErrorComment').find('#' + error[0].id).length == 0)
                        $('#notificationErrorComment').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                }
            },
            highlight: function(element){
                if( $(element).prev('.input-group').length )
                    $(element).prev('.input-group').addClass('has-error');
                else
                    $(element).closest('.form-group').addClass('has-error');
            },
            success: function(element){
                var idField = element[0].htmlFor;

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');
                $(element).parent().find('label').removeClass('active');

                if ( !$('#notificationErrorComment').hasClass('hidden') )
                {
                    if ( $('#notificationErrorComment').find('#' + element[0].id).length )
                        $('#notificationErrorComment').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorComment').find('li').length == 0 )
                    $('#notificationErrorComment').addClass('hidden');    

            },
            invalidHandler: function(form, validator) {

                if (!validator.numberOfInvalids())
                    return;                
            },
            submitHandler: function(form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitComment').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitComment').attr('disabled', 'disabled');
                        $('#sendComment').find('.alert').remove();
                    },
                    error: function(resultError) {
                        $('#submitComment').html('Envoyer');
                        $('#submitComment').removeAttr('disabled');

                        if ( resultError.statusText == 'Conflict' )
                        {
                            var alert = $('#sendComment').prepend('<div class="alert alert-danger">Vous avez déjà  écrit cet avis. Votre avis n\'a pas été envoyé</div>');                            
                        
                            $('html, body').animate({
                                scrollTop: alert.offset().top-100
                            }, 500);
                        }

                    },
                    success: function(data) {
                        $('#submitComment').html('Envoyer');
                        $('#submitComment').removeAttr('disabled');

                        if ( $('#message').length )
                            $('#message').val('');

                        if ( $('#prenom').length )
                            $('#prenom').val('');

                        if ( $('#email').length )
                            $('#email').val('');

                        if ( $('#city').length )
                            $('#city').val('');

                        if ( $('#sendRating').length )
                        {
                            $('#sendRating .star').each(function() {
                                $(this).removeClass('active');
                            });
                        }
                        
                        if ( data != 'false' )
                            var alert = $('#sendComment').prepend('<div class="alert alert-info">Merci pour votre avis. Celui-ci a été envoyé. Il sera publié après validation par nos équipes.</div>');
                        else
                            var alert = $('#sendComment').prepend('<div class="alert alert-danger">Votre adresse e-mail est bloquée par notre service anti-spam.</div>');

                        $('html, body').animate({
                            scrollTop: alert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
    }

    /**
     * Datepickers initialisation
     *
     * @since    1.0.0
     */

    if ( $('#startDate').length )
    {
        $('#startDate').pickadate({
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
            min: new Date(1920,1,1),
            max: new Date(2030,1,1),
            // onStart: function() {
            //     console.log('Hello there :)')
            // },
            // onRender: function() {
            //     console.log('Whoa.. rendered anew')
            // },
            // onOpen: function() {
            //     console.log('Opened up')
            // },
            // onClose: function() {
            //     console.log('Closed now')
            // },
            // onStop: function() {
            //     console.log('See ya.')
            // },
            onSet: function(context) {
                // console.log('Just set stuff:', context)
                // console.dir($('#startDate').val());
                // $('#startDateValidate').val($('#startDate').val());
                // $('#startDate').val($('#startDate').val());
                // console.dir(context.val());
                // $('#startDateValidate').val(context.val());
            }
        });        
    }

    if ( $('#endDate').length )
    {
        $('#endDate').pickadate({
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
            min: new Date(1920,1,1),
            max: new Date(2030,1,1)  
        });        
    }


    if ( $('.datepickerMDB').length )
    {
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
            min: new Date(1920,1,1),
            max: new Date(/*new Date().getFullYear()*/2030,12,31)
        });
    }

    /**
     * Timepickers initialisation
     *
     * @since    1.0.0
     */

    $('.timepickerMDB').pickatime({
        // 12 or 24 hour 
        twelvehour: false,
        // Light or Dark theme
        darktheme: false,
        donetext: 'Valider'
    });

    /**
     * Behaviors for date/time fields
     *
     * @since    1.0.0
     */

    // Show / hide time
    $('#checkboxStartTime').on('change', function(e) {
        if ( $(this).is(':checked') )
            $('#startTimeContainer').show();
        else
            $('#startTimeContainer').hide();
    }).change();

    $('#checkboxEndTime').on('change', function(e) {
        if ( $(this).is(':checked') )
            $('#endTimeContainer').show();
        else
            $('#endTimeContainer').hide();
    }).change();

    // Start date can't be after end date
    $('#startDate').change(function() {
        var picker = $('#endDate').pickadate('picker');
        picker.set('min', $('#startDate').val());

        var startDateParts = $('#startDate').val().split("/");
        var startDateObject = new Date(startDateParts[2], startDateParts[1] - 1, startDateParts[0]); // month is 0-based
        var endDateParts = $('#endDate').val().split("/");
        var endDateObject = new Date(endDateParts[2], endDateParts[1] - 1, endDateParts[0]); // month is 0-based

        if ( startDateObject.getTime() > endDateObject.getTime() )
            $("#endDate").val($("#startDate").val());
    }).change();

    $('#endDate').change(function() {
        var picker = $('#startDate').pickadate('picker');
        picker.set('max', $('#endDate').val());
    });

    // Start time can't be after end time
    $("#startTime, #startDate, #endDate").change(function() {
        var startDateParts = $('#startDate').val().split("/");
        var startDateObject = new Date(startDateParts[2], startDateParts[1] - 1, startDateParts[0]); // month is 0-based
        var startTimeParts = $("#startTime").val().split(":");

        var endDateParts = $('#endDate').val().split("/");
        var endDateObject = new Date(endDateParts[2], endDateParts[1] - 1, endDateParts[0]); // month is 0-based
        var endTimeParts = $("#endTime").val().split(":");

        if ( startDateObject.getTime() === endDateObject.getTime() )
        {
            startDateObject.setHours(startTimeParts[0]);
            startDateObject.setMinutes(startTimeParts[1]);
            endDateObject.setHours(endTimeParts[0]);
            endDateObject.setMinutes(endTimeParts[1]);

            if ( startDateObject.getTime() > endDateObject.getTime() )
                $("#endTime").val($("#startTime").val());
        }
    });

    $("#endTime, #startDate, #endDate").change(function() {
        var startDateParts = $('#startDate').val().split("/");
        var startDateObject = new Date(startDateParts[2], startDateParts[1] - 1, startDateParts[0]); // month is 0-based
        var startTimeParts = $("#startTime").val().split(":");

        var endDateParts = $('#endDate').val().split("/");
        var endDateObject = new Date(endDateParts[2], endDateParts[1] - 1, endDateParts[0]); // month is 0-based
        var endTimeParts = $("#endTime").val().split(":");

        if ( startDateObject.getTime() === endDateObject.getTime() )
        {
            startDateObject.setHours(startTimeParts[0]);
            startDateObject.setMinutes(startTimeParts[1]);
            endDateObject.setHours(endTimeParts[0]);
            endDateObject.setMinutes(endTimeParts[1]);

            if ( startDateObject.getTime() > endDateObject.getTime() )
                $("#startTime").val($("#endTime").val());
        }
    });

    /**
     * Enable / Disable department list depending on selected country
     *
     * @since    1.0.0
     */

    $('.countrySelectDepartment').on('change', function(e){
        var value = $(this).parent().find('select').val();
        
        if ( value == 'France' )
        {
            $('.departmentSelectedByCountry').find('.select-dropdown').removeAttr('disabled');
            $('.departmentSelectedByCountry').find('label').html('Département <span class="red-text">*</span>');
            $('.departmentSelectedByCountry').find('.select-wrapper').addClass('wpufSelectRequired');
            $('.departmentSelectedByCountry').find('select.mdb-select').addClass('wpufSelectRequired');
            $('.departmentSelectedByCountry').find('select.mdb-select').attr('required', 'required');
        }
        else
        {
            $('.departmentSelectedByCountry').find('.select-dropdown').attr('disabled', 'disabled');
            $('.departmentSelectedByCountry').find('label span.red-text').remove();
            $('.departmentSelectedByCountry').find('label').html('Département');
            $('.departmentSelectedByCountry').find('.select-wrapper').removeClass('wpufSelectRequired');
            $('.departmentSelectedByCountry').find('select.mdb-select').removeClass('wpufSelectRequired');
            $('.departmentSelectedByCountry').find('.select-dropdown').removeClass('invalid');
            $('.departmentSelectedByCountry').find('select.mdb-select').removeAttr('required');

            var notificationError = $(this).parents('form').parent().find($('.notification-error'));
            $(notificationError).find("li[id^='department']").remove();
        }
    }).change();

    /**
     * Send AJAX e-mail
     *
     * @since    1.0.0
     */
    if ( $('#sendEmail').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#sendEmail').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                emailContact: {
                    email: true
                },
                email: {
                    email: true
                }
            },
            messages: {
                nomContact: {
                    required: "Le nom est obligatoire."
                },
                nom: {
                    required: "Le nom est obligatoire."
                },
                emailContact: {
                    required: "L'adresse e-mail est obligatoire.",
                    email: "Veuillez fournir une adresse e-mail valide."
                },
                email: {
                    required: "L'adresse e-mail est obligatoire.",
                    email: "Veuillez fournir une adresse e-mail valide."
                },
                prenom: {
                    required: "Le prénom est obligatoire."
                },
                messageContact: {
                    required: "Le message est obligatoire."
                },
                message: {
                    required: "Le message est obligatoire."
                }
            },
            errorPlacement: function(error, element){

                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                if ( $('#notificationErrorMessage').hasClass('hidden') )
                    $('#notificationErrorMessage').removeClass('hidden');

                if ( !$('#notificationErrorMessage').hasClass('hidden') )
                {
                    if ( $('#notificationErrorMessage').find('#' + error[0].id).length == 0)
                        $('#notificationErrorMessage').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                if ( !$('#notificationErrorMessage').hasClass('hidden') )
                {
                    if ( $('#notificationErrorMessage').find('#' + element[0].id).length )
                        $('#notificationErrorMessage').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorMessage').find('li').length == 0 )
                    $('#notificationErrorMessage').addClass('hidden'); 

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
            submitHandler: function(form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitMessage').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitMessage').attr('disabled', 'disabled');
                        $('#sendEmail').find('.alert').remove();
                    },
                    success: function(data) {
                        $('#submitMessage').html('Envoyer');
                        $('#submitMessage').removeAttr('disabled');
                        $('#message').val('');

                        if ( data == 'true' )
                            var alert = $('#sendEmail').prepend('<div class="alert alert-info">Votre message a &eacute;t&eacute; envoy&eacute;.</div>');
                        else
                            var alert = $('#sendEmail').prepend('<div class="alert alert-danger">Votre adresse e-mail est bloqu&eacute;e par notre service anti-spam.</div>');
                        
                        $('html, body').animate({
                            scrollTop: alert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
    }



    






    /**
    * Control WooCommerce ratings
    */

    if ( $('#commentform').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#commentform').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                rating: {
                    required: true
                },
                comment: {
                    required: true
                }
            },
            messages: {
                rating: {
                    required: "La note est obligatoire."
                },
                comment: {
                    required: "Le message est obligatoire."
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                if ( $('#notificationErrorRating').hasClass('hidden') )
                    $('#notificationErrorRating').removeClass('hidden');

                if ( !$('#notificationErrorRating').hasClass('hidden') )
                {
                    if ( $('#notificationErrorRating').find('#' + error[0].id).length == 0)
                        $('#notificationErrorRating').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');

                if ( !$('#notificationErrorRating').hasClass('hidden') )
                {
                    if ( $('#notificationErrorRating').find('#' + element[0].id).length )
                        $('#notificationErrorRating').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorRating').find('li').length == 0 )
                    $('#notificationErrorRating').addClass('hidden'); 
                
                $(element).parent().find('label').removeClass('active');
            },
            invalidHandler: function(form, validator) {

                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
                $('html, body').animate({
                    scrollTop: $('#notificationErrorRating').offset().top-100
                }, 500);                  
            },
            submitHandler: function(form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#btnValidation').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                        $('#btnValidation').attr('disabled', 'disabled');
                        $('#formContact').find('.alert').remove();
                    },
                    success: function(data) {
                        $('#btnValidation').html('Envoyer');
                        $('#btnValidation').removeAttr('disabled');
                        $('#message').val('');

                        if ( data )
                            var alert = $('#formContact').prepend('<div class="alert alert-info mb-2">Votre message a &eacute;t&eacute; envoy&eacute;.</div>');
                        else
                            var alert = $('#formContact').prepend('<div class="alert alert-warning mb-2">Une erreur s\'est produite, votre message n\'a pas &eacute;t&eacute; envoy&eacute;.</div>');
                        
                        $('html, body').animate({
                            scrollTop: alert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
    }

    /**
     * Control for newsletter form add
     *
     * @since    1.0.0
     */
    if ( $('#newsletterForm').length )
    {
        $.validator.addMethod(
            "checkUserAlreadyRegistered", 
            function(value, element) {
                $.ajax({
                    type: "POST",
                    url:  $('#newsletterForm').attr('data-checkmail').val(),
                    data: "email=" + value + "&tabList=" + $('.newsletterForm input[name=tabList]').val(),
                    dataType: 'json',
                    async: false,
                    beforeSend: function(jqXHR, settings){
                        $('.newsletterForm .buttonNewsletterWidget' ).attr('disabled', 'disabled').empty().append('<i class="fa fa-refresh fa-spin"></i>')
                        $(".newsletterForm .formAlert").hide();
                    },
                    success: function(data, textStatus, jqXHR){
                        $('.newsletterForm .buttonNewsletterWidget').removeAttr('disabled').empty().append('<i class="fa fa-check"></i>')
                        valeurRetour = data;
                    },
                    error: function(jqXHR, textStatus, errorThrown){
                        $('.newsletterForm .buttonNewsletterWidget').removeAttr('disabled').empty().append('<i class="fa fa-check"></i>')
                        valeurRetour = false;
                    }
                });

                return valeurRetour;
            }
        );

        // Application de $.validate sur les formulaires
        form = $('#newsletterForm').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            onkeyup: false,
            rules: {
                email: {
                    required: true,
                    email: true,
                    checkUserAlreadyRegistered: true
                },
            },
            messages: {
                email: {
                    required: "L'adresse e-mail est obligatoire.",
                    checkUserAlreadyRegistered: "Vous êtes déjà inscrit(e) à cette newsletter."
                },
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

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
            submitHandler: function(form) {

                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $('#btnValidationNewsletter').html('<i class="fa fa-refresh fa-spin"></i>');
                        $('#btnValidationNewsletter').attr('disabled', 'disabled');
                    },
                    success: function(data) {
                        $('#btnValidationNewsletter').html('<i class="fa fa-check"></i>');
                        $('#btnValidationNewsletter').removeAttr('disabled');
                        $('#newsletterForm').find('.alert').remove();
                        if ( data )
                        {
                            if ( data.returnCode == 'sent' )
                                var alert = $('#newsletterForm').prepend('<div class="alert alert-info mb-2">' + data.message + '</div>');
                            else
                                var alert = $('#newsletterForm').prepend('<div class="alert alert-danger mb-2">' + data.message + '</div>');

                            $('html, body').animate({
                                scrollTop: alert.offset().top-100
                            }, 500); 
                        }
                    }      
                });
            }
        });
    }
    

    // ------------------------------------------------------------------------------------------------
    // Home carousel videos behaviour

/*    var previousSlide;
    var currentSlide;*/

/*    $('#carousel-home').on('slide.bs.carousel', function(e) {

        // Get the previous slide
        previousSlide = $(this).find('.carousel-item.active');

    }).on('slid.bs.carousel', function(e) {

        // Get the current slide
        currentSlide = $(this).find('.carousel-item.active');

        // Start the video of the current slide (if it contains a video)
        if ( currentSlide.find('video').length )
            currentSlide.find(".video-fullscreen").get(0).play();

        // Stop the video of the previous slide (if it contains a video)
        if ( previousSlide.find('video').length )
            previousSlide.find(".video-fullscreen").get(0).pause();

    });*/

if ( $('#formModifierStatutCpt').length )
        {
            // Application de $.validate sur les formulaires
            form = $('#formModifierStatutCpt').validate({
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

                    var errorMessage = error[0].textContent;
                    var idField = element[0].id;

                    if ( $('#notificationErrorMessage').hasClass('hidden') )
                        $('#notificationErrorMessage').removeClass('hidden');

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + error[0].id).length == 0)
                            $('#notificationErrorMessage').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + element[0].id).length )
                            $('#notificationErrorMessage').find('#' + element[0].id).remove();
                    }

                    if ( $('#notificationErrorMessage').find('li').length == 0 )
                        $('#notificationErrorMessage').addClass('hidden'); 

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
                submitHandler: function(form) {
                    $.ajax({
                        url: form.action,
                        type: form.method,
                        data: $(form).serialize(),
                        //dataType: 'json',
                        beforeSend: function() {
                            $('#submitDemande').html('Changer <i class="fa fa-refresh fa-spin"></i>');
                            $('#submitDemande').attr('disabled', 'disabled');
                            $('#formModifierStatutCpt').find('.alert').remove();
                        },
                        success: function(data) {
                            $('#submitDemande').html('Changer');
                            $('#submitDemande').removeAttr('disabled');

                            //obj = JSON.parse(data);


                            if (data)
                            {
                                var returnedData = JSON.parse(data);                                
                                var alert = $('#formModifierStatutCpt').prepend('<div class="alert alert-info">La modification vient de se réaliser ! </div>');
                                $('#statut').html(returnedData.statut);
                                //window.location.replace(returnedData.redirect);
                            }
                            else
                                var alert = $('#formModifierStatutCpt').prepend('<div class="alert alert-danger">Erreur de traitement.</div>');
                            
                            $('html, body').animate({
                                scrollTop: alert.offset().top-100
                            }, 500);
                        }      
                    });
                }
            });
        }
    
if ( $('#formModifierCpt').length )
        {
            // Application de $.validate sur les formulaires
            form = $('#formModifierCpt').validate({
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

                    var errorMessage = error[0].textContent;
                    var idField = element[0].id;

                    if ( $('#notificationErrorMessage').hasClass('hidden') )
                        $('#notificationErrorMessage').removeClass('hidden');

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + error[0].id).length == 0)
                            $('#notificationErrorMessage').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + element[0].id).length )
                            $('#notificationErrorMessage').find('#' + element[0].id).remove();
                    }

                    if ( $('#notificationErrorMessage').find('li').length == 0 )
                        $('#notificationErrorMessage').addClass('hidden'); 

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
                submitHandler: function(form) {
                    $.ajax({
                        url: form.action,
                        type: form.method,
                        data: $(form).serialize(),
                        //dataType: 'json',
                        beforeSend: function() {
                            $('#btnSendMailRecupererFiche').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                            $('#btnSendMailRecupererFiche').attr('disabled', 'disabled');
                            $('#formSendMailRecupererFiche').find('.alert').remove();
                        },
                        success: function(data) {
                            $('#btnSendMailRecupererFiche').html('Envoyer à nouveau');
                            $('#btnSendMailRecupererFiche').removeAttr('disabled');

                            //obj = JSON.parse(data);


                            if (data)
                            {
                                //console.log(data);
                                var returnedData = JSON.parse(data);                                
                                var alert = $('#formModifierCpt').prepend('<div class="alert alert-info">La modification vient de se réaliser </div>');
                               window.location.replace(returnedData.redirect);
                            }
                            else
                                var alert = $('#formModifierCpt').prepend('<div class="alert alert-danger">Erreur de traitement.</div>');
                            
                            $('html, body').animate({
                                scrollTop: alert.offset().top-100
                            }, 500);
                        }      
                    });
                }
            });
        }

    



    
    if ( $('#formIndexConnexion').length )
    {
        // Application de $.validate sur les formulaires
        $('#formIndexConnexion').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                indexlogin: {
                    email: true,
                    required : true,
                },
                indexpassword: {
                    required : true,
                }
            },
            messages: {
                indexlogin: {
                    required: "L'adresse e-mail est obligatoire."
                },
                indexpassword: {
                    required: "Le mot de passe est obligatoire."
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                if ( $('#indexnotificationErrorLogin').hasClass('hidden') )
                    $('#indexnotificationErrorLogin').removeClass('hidden');

                if ( !$('#indexnotificationErrorLogin').hasClass('hidden') )
                {
                    if ( $('#indexnotificationErrorLogin').find('#' + error[0].id).length == 0)
                        $('#indexnotificationErrorLogin').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                if ( !$('#indexnotificationErrorLogin').hasClass('hidden') )
                {
                    if ( $('#indexnotificationErrorLogin').find('#' + element[0].id).length )
                        $('#indexnotificationErrorLogin').find('#' + element[0].id).remove();
                }

                if ( $('#indexnotificationErrorLogin').find('li').length == 0 )
                    $('#indexnotificationErrorLogin').addClass('hidden');    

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
            submitHandler: function(form) {
                $(form).ajaxSubmit({
                    url: $(this).attr('action'),
                    type: $(this).attr('method'),
                    dataType: 'json',
                    resetForm: true,
                    error: function(){
                        $(this).find('.message').append('<blockquote class="blockquote bq-error"><p class="bq-title">Une erreur est survenue !</p></blockquote>')
                        $(this).find('.submitLoading').toggleClass('hidden');
                        $(this).find('.submitButton').removeAttr('disabled');
                    },
                    beforeSubmit:function(formData, jqForm, options){           
                        $('.indexmessage', jqForm).empty();
                        $('.submitLoading', jqForm).toggleClass('hidden');
                        $('.submitButton', jqForm).attr('disabled', 'disabled');
                    },
                    success: function(data, statusText, xhr, $form){                                    
                        $('.submitLoading', $form).toggleClass('hidden');
                        $('.submitButton', $form).removeAttr('disabled');
                        console.log(data);
                        if ( data['codeRetour'] == 'error' )
                        {

                            $('.indexmessage').html(data['message']);
                        }
                        else if ( data['codeRetour'] == 'success' )
                        {
                            $('.indexmessage').html(data['message']);
                            window.location.replace( data['redirect'] );
                        }
                        
                    }
                });
                return false;                
            }
        });
    }


 if ( $('#formSendMailRecupererFiche').length )
        {
            // Application de $.validate sur les formulaires
            form = $('#formSendMailRecupererFiche').validate({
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

                    var errorMessage = error[0].textContent;
                    var idField = element[0].id;

                    if ( $('#notificationErrorMessage').hasClass('hidden') )
                        $('#notificationErrorMessage').removeClass('hidden');

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + error[0].id).length == 0)
                            $('#notificationErrorMessage').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + element[0].id).length )
                            $('#notificationErrorMessage').find('#' + element[0].id).remove();
                    }

                    if ( $('#notificationErrorMessage').find('li').length == 0 )
                        $('#notificationErrorMessage').addClass('hidden'); 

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
                submitHandler: function(form) {
                    $.ajax({
                        url: form.action,
                        type: form.method,
                        data: $(form).serialize(),
                        //dataType: 'json',
                        beforeSend: function() {
                            $('#btnSendMailRecupererFiche').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                            $('#btnSendMailRecupererFiche').attr('disabled', 'disabled');
                            $('#formSendMailRecupererFiche').find('.alert').remove();
                        },
                        success: function(data) {
                            $('#btnSendMailRecupererFiche').html('Envoyer à nouveau');
                            $('#btnSendMailRecupererFiche').removeAttr('disabled');

                            //obj = JSON.parse(data);


                            if (data)
                            {
                                var alert = $('#formSendMailRecupererFiche').prepend('<div class="alert alert-info">Le mail vient de vous être envoyé.</div>');
                               // window.location.replace('https://' + $(location).attr('hostname') +'/presentation-espace-choux-choux');
                            }
                            else
                                var alert = $('#formSendMailRecupererFiche').prepend('<div class="alert alert-danger">Erreur de traitement.</div>');
                            
                            $('html, body').animate({
                                scrollTop: alert.offset().top-100
                            }, 500);
                        }      
                    });
                }
            });
        }


 
        if ( $('#formRecupererFiche').length )
        {
            // Application de $.validate sur les formulaires
            form = $('#formRecupererFiche').validate({
                ignore: '', // For hidden fields to be controlled                
                onfocusout:
                    function(element){
                        if ( !this.checkable(element) ) 
                        {
                            this.element(element);
                        }
                    },
                rules: {
                    typeStructureFacturation: {
                        required: true
                    },
                    nomStructureFacturation: {
                        required: true
                    },
                    adresseFacturation: {
                        required: true
                    },
                    codePostalFacturation: {
                        required: true
                    },
                    villeFacturation: {
                        required: true
                    },
                    numTvaIntracom: {
                        remote: {
                            url: ajaxObject.urlTheme + "/inc/ajaxForm/checkNumTvaIntracom.php",
                            onkeyup: false,
                            type: "post"
                        }
                    },
                    emailFacturation: {
                        email: true,
                        required: true
                    },
                    emailConfirmationFacturation: {
                        email: true,
                        required: true
                    },
                    descriptionCourteChouxchoux: {
                        required: true
                    },
                    typeActivite: {
                        required: true
                    },
                    siret: {
                        required: false
                    }
                },
                messages: {
                    typeStructureFacturation: {
                        required: "Le type de structure est obligatoire."
                    },
                    nomStructureFacturation: {
                        required: "Le nom de la structure est obligatoire."
                    },
                    adresseFacturation: {
                        required: "L'adresse est obligatoire."
                    },
                    codePostalFacturation: {
                        required: "Le code postal est obligatoire."
                    },
                    villeFacturation: {
                        required: "La ville est obligatoire."
                    },
                    numTvaIntracom: {
                        remote: "Le numéro de TVA n'est pas valide."
                    },
                    emailFacturation: {
                        email: "L'adresse e-mail n'est pas valide",
                        required: "L'adresse e-mail est obligatoire."
                    },
                    emailConfirmationFacturation: {
                        required: "La confirmation de l'adresse e-mail est incorrecte."
                    },
                    descriptionCourteChouxchoux: {
                        required: "La description de votre activité est obligatoire."
                    },
                    typeActivite: {
                        required: "Le choix de votre activité est obligatoire."
                    },
                    siret: {
                        required: "Le SIRET est obligatoire."
                    }
                },
                errorPlacement: function(error, element){

                    var errorMessage = error[0].textContent;
                    var idField = element[0].id;

                    if ( $('#notificationErrorMessage').hasClass('hidden') )
                        $('#notificationErrorMessage').removeClass('hidden');

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + error[0].id).length == 0)
                            $('#notificationErrorMessage').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + element[0].id).length )
                            $('#notificationErrorMessage').find('#' + element[0].id).remove();
                    }

                    if ( $('#notificationErrorMessage').find('li').length == 0 )
                        $('#notificationErrorMessage').addClass('hidden'); 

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
                submitHandler: function(form) {
                    $.ajax({
                        url: form.action,
                        type: form.method,
                        data: $(form).serialize(),
                        beforeSend: function() {
                            $('#submitDemande').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                            $('#submitDemande').attr('disabled', 'disabled');
                            $('#formRecupererFiche').find('.alert').remove();
                        },
                        success: function(data) {
                            $('#submitDemande').html('Envoyer');
                            $('#submitDemande').removeAttr('disabled');

                            if (data)
                            {
                                var alert = $('#formRecupererFiche').prepend('<div class="alert alert-info">Votre demande a été envoyée.</div>');
                               window.location.replace('https://' + $(location).attr('hostname') +'/espace-personnel-tableau-de-bord');
                            }
                            else
                                var alert = $('#formRecupererFiche').prepend('<div class="alert alert-danger">Erreur de traitement.</div>');
                            
                            $('html, body').animate({
                                scrollTop: alert.offset().top-100
                            }, 500);
                        }      
                    });
                }
            });
        }



// ---------------
// PROVISOIRE - contacter pour recuperer fiche
// --------------
        if ( $('#formEtablissementLeVotre').length )
        {
            // Application de $.validate sur les formulaires
            form = $('#formEtablissementLeVotre').validate({
                ignore: '', // For hidden fields to be controlled                
                onfocusout:
                    function(element){
                        if ( !this.checkable(element) ) 
                        {
                            this.element(element);
                        }
                    },
                rules: {
                    prenom: {
                        required: true
                    },
                    nom: {
                        required: true
                    },
                    nomStructureFacturation: {
                        required: true
                    },
                    adresseFacturation: {
                        required: true
                    },
                    codePostalFacturation: {
                        required: true
                    },
                    villeFacturation: {
                        required: true
                    },
                    numTvaIntracom: {
                        remote: {
                            url: ajaxObject.urlTheme + "/inc/ajaxForm/checkNumTvaIntracom.php",
                            onkeyup: false,
                            type: "post"
                        }
                    },
                    emailFacturation: {
                        email: true,
                        required: true
                    }
                    // emailConfirmationFacturation: {
                    //     email: true,
                    //     required: true
                    // },
                   
                    
                },
                messages: {
                    prenom: {
                        required: "Le prénom est requis."
                    },
                    nom: {
                        required: "Le nom est requis."
                    },
                    nomStructureFacturation: {
                        required: "Le nom de la structure est obligatoire."
                    },
                    adresseFacturation: {
                        required: "L'adresse est obligatoire."
                    },
                    codePostalFacturation: {
                        required: "Le code postal est obligatoire."
                    },
                    villeFacturation: {
                        required: "La ville est obligatoire."
                    },
                    numTvaIntracom: {
                        remote: "Le numéro de TVA n'est pas valide."
                    },
                    emailFacturation: {
                        email: "L'adresse e-mail n'est pas valide",
                        required: "L'adresse e-mail est obligatoire."
                    },
                    emailConfirmationFacturation: {
                        required: "La confirmation de l'adresse e-mail est incorrecte."
                    },
                    descriptionCourteChouxchoux: {
                        required: "La description de votre activité est obligatoire."
                    },
                    typeActivite: {
                        required: "Le choix de votre activité est obligatoire."
                    },
                    siret: {
                        required: "Le SIRET est obligatoire."
                    }
                },
                errorPlacement: function(error, element){

                    var errorMessage = error[0].textContent;
                    var idField = element[0].id;

                    if ( $('#notificationErrorMessage').hasClass('hidden') )
                        $('#notificationErrorMessage').removeClass('hidden');

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + error[0].id).length == 0)
                            $('#notificationErrorMessage').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                    if ( !$('#notificationErrorMessage').hasClass('hidden') )
                    {
                        if ( $('#notificationErrorMessage').find('#' + element[0].id).length )
                            $('#notificationErrorMessage').find('#' + element[0].id).remove();
                    }

                    if ( $('#notificationErrorMessage').find('li').length == 0 )
                        $('#notificationErrorMessage').addClass('hidden'); 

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
                submitHandler: function(form) {
                    $.ajax({
                        url: form.action,
                        type: form.method,
                        data: $(form).serialize(),
                        beforeSend: function() {
                            $('#submitDemande').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                            $('#submitDemande').attr('disabled', 'disabled');
                            $('#formEtablissementLeVotre').find('.alert').remove();
                        },
                        success: function(data) {
                            $('#submitDemande').html('Envoyer');
                            $('#submitDemande').removeAttr('disabled');

                            if (data)
                            {
                                var alert = $('#formEtablissementLeVotre').prepend('<div class="alert alert-info">Votre demande a été envoyée, nous reprendrons contact avec vous rapidement.<br>En vous remerciant.<br>Le Bon Détour.</div>');
                               // window.location.replace('https://' + $(location).attr('hostname') +'/presentation-espace-choux-choux');
                            }
                            else
                                var alert = $('#formEtablissementLeVotre').prepend('<div class="alert alert-danger">Erreur de traitement.</div>');
                            
                            $('html, body').animate({
                                scrollTop: alert.offset().top-100
                            }, 500);
                        }      
                    });
                }
            });
        }

    /**
     * Controle du formulaire "Mot de passe perdu" 
     *
     * @since    1.0.0
     */        
    if ( $('#lostpasswordform').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#lostpasswordform').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                user_login: {
                    required: true,
                    email: true,
                    remote: {
                        url: ajaxObject.urlTheme + "/inc/gestionCompte/mailExist.php",
                        onkeyup: false,
                        type: 'post',
                        beforeSend: function () {
                            $(this).parent().find('.iconAt').toggleClass('fa-at fa-circle-o-notch fa-spin');
                        },
                        complete: function () {
                            $(this).parent().find('.iconAt').toggleClass('fa-at fa-circle-o-notch fa-spin');
                        }
                    }
                }
            },
            messages: {
                user_login: {
                    remote: $.validator.messages['emailDontExist'],
                    required: 'L\'adresse e-mail est obligatoire.'
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                $(element).parent().find('label').addClass('active');
                $('#' + idField).addClass('invalid');                        
                $('#' + idField).removeClass('valid');


                if ( $('#notificationErrorLostPassword').hasClass('hidden') )
                    $('#notificationErrorLostPassword').removeClass('hidden');

                if ( !$('#notificationErrorLostPassword').hasClass('hidden') )
                {
                    if ( $('#notificationErrorLostPassword').find('#' + error[0].id).length == 0)
                        $('#notificationErrorLostPassword').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                }                

                // Special case for google maps
                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').addClass('invalid');
            },
            highlight: function(element){
                if( $(element).prev('.input-group').length )
                    $(element).prev('.input-group').addClass('has-error');
                else
                    $(element).closest('.form-group').addClass('has-error');
            },
            success: function(element){
                var idField = element[0].htmlFor;

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');
                $(element).parent().find('label').removeClass('active');

                if ( !$('#notificationErrorLostPassword').hasClass('hidden') )
                {
                    if ( $('#notificationErrorLostPassword').find('#' + element[0].id).length )
                        $('#notificationErrorLostPassword').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorLostPassword').find('li').length == 0 )
                    $('#notificationErrorLostPassword').addClass('hidden');   

                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').removeClass('invalid');
            },
            invalidHandler: function(form, validator) {
                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
                $('html, body').animate({
                    scrollTop: $('#notificationErrorLostPassword').offset().top-100
                }, 500);                     
            }   
        });

    }

    /**
     * Controle du formulaire "Connexion" 
     *
     * @since    1.0.0
     */        
    if ( $('#loginform').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#loginform').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                log: {
                    required: true,
                    email: true,
                },
                pwd: {
                    required: true,
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                // $(element).parent().find('label').attr('data-error', errorMessage);
                $(element).parent().find('label').addClass('active');
                $('#' + idField).addClass('invalid');                        
                $('#' + idField).removeClass('valid');

                // Special case for google maps
                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').addClass('invalid');
            },
            highlight: function(element){
                if( $(element).prev('.input-group').length )
                    $(element).prev('.input-group').addClass('has-error');
                else
                    $(element).closest('.form-group').addClass('has-error');
            },
            success: function(element){
                var idField = element[0].htmlFor;

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');
                $(element).parent().find('label').removeClass('active');

                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').removeClass('invalid');
            },
            invalidHandler: function(form, validator) {
                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
                $('html, body').animate({
                    scrollTop: elementErreur.offset().top-50
                }, 500);                    
            }   
        });

    }

    /**
     * Controle des formulaires WPUF d'insription, de mise a jour du compte et d'ajout de contenu 
     *
     * @since    1.0.0
     */   
    if ( $('#creationCompteModale').find('.wpuf-form-add').length)
    {
        // Validation des formulaires
        // Si le formulaire n'est pas valide on stope tous les evenements presents sur ce formulaire
        $('.wpuf-form-add :submit').on('click', function(event) { 
            if ( !$('.wpuf-form-add').valid() )
            {
                return false;
            }
        });

        // Application de $.validate sur les formulaires
        form = $('.wpuf-form-add').validate({
            errorElement: "span",
            errorClass: "text-danger",
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                user_email: {
                    required: true,
                    remote: {
                        url: ajaxObject.urlTheme + "/inc/gestionCompte/freeEmail.php",
                        onkeyup: false,
                        type: 'post',
                        beforeSend: function () {
                            $(this).find('.iconEmail').removeClass('fa-user');
                            $(this).find('.iconEmail').addClass('fa-refresh fa-spin');
                        },
                        complete: function () {
                            $(this).find('.iconEmail').removeClass('fa-refresh fa-spin');
                            $(this).find('.iconEmail').addClass('fa-user');
                        }
                    }
                },
                pass1: {
                    // required: true,
                    minlength: 7
                },
                pass2: {
                    // required: true,
                    equalTo: '#pass1'
                }                    
            },
            messages: {
                pass1: {
                    required: 'Le mot de passe est obligatoire.',
                    minlength: 'La taille minimale du mot de passe est de 7 caractères.'
                },
                first_name: {
                    required: 'Le prénom est obligatoire.'
                },
                last_name: {
                    required: 'Le nom est obligatoire.'
                },
                user_email: {
                    required: 'L\'adresse e-mail est obligatoire.',
                    remote: $.validator.messages['emailExist']
                },
                pass2: {
                    required: 'La confirmation du mot de passe est obligatoire.',
                    equalTo: 'Les deux mots de passe entrés doivent être identiques.'
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                if ( $('#notificationErrorSubscription').hasClass('hidden') )
                    $('#notificationErrorSubscription').removeClass('hidden');

                if ( !$('#notificationErrorSubscription').hasClass('hidden') )
                {
                    if ( $('#notificationErrorSubscription').find('#' + error[0].id).length == 0)
                        $('#notificationErrorSubscription').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                }
                
                $(element).parent().find('label').addClass('active');
                $('#' + idField).addClass('invalid');                        
                $('#' + idField).removeClass('valid');

                // Special case for google maps
                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').addClass('invalid');
            },
            highlight: function(element){
                if( $(element).prev('.input-group').length )
                    $(element).prev('.input-group').addClass('has-error');
                else
                    $(element).closest('.form-group').addClass('has-error');
            },
            success: function(element){
                var idField = element[0].htmlFor;

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');
                $(element).parent().find('label').removeClass('active');

                if ( !$('#notificationErrorSubscription').hasClass('hidden') )
                {
                    if ( $('#notificationErrorSubscription').find('#' + element[0].id).length )
                        $('#notificationErrorSubscription').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorSubscription').find('li').length == 0 )
                    $('#notificationErrorSubscription').addClass('hidden');    

                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').removeClass('invalid');
            },
            invalidHandler: function(form, validator) {
                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
                $('html, body').animate({
                    scrollTop: elementErreur.offset().top-50
                }, 500);                    
            }   
        });

    
        // Ajout de regles sur les select
        // $.validator.addClassRules( "wpufSelectRequired", {
        //     valueNotEquals: '-1'
        // });
    }

    /* ================================================================================
     * Controle des formulaires WPUF d'insription, de mise a jour du compte et d'ajout de contenu
     */

    $.validator.addMethod(
        "dateValidation", 
        function(value, element) {
            // console.group ('dateValidation')
            // console.dir ('value = ' + value)
            // console.dir (element)
            // console.groupEnd();
            // return false;
            $('#startDateValidate').val(value);
            $('input[name="startDate_submit"]').attr('id', 'startDate_submit');
            if ( $('#startDate_submit').val() != '' )
                return true;

            // return false;
           
        }
    );

    // On cherche les formulaires qui ne sont pas le formulaire de connexion en version modale
    // car on exclue ce formualire qui possÃ¨de son propre validate 
    var formToControl = '';
    $('.wpuf-form-add').each(function(index, el) {
        if ( !$(this).parent().hasClass('modal-body') )
            formToControl = $(this);
    });

    if ( formToControl != '' && $(formToControl).length )
    {
        // Application de jQuery.validate sur les formulaires
        form = $(formToControl).validate({
            ignore: [],
            // onfocusout:
            //     function(element){
            //         if ( !this.checkable(element) ) 
            //         {
            //             this.element(element);
            //         }
            //     },   
            rules: {
                user_email: {
                    required: true,
                    remote: {
                        url: ajaxObject.urlTheme + "/inc/gestionCompte/freeEmail.php",
                        onkeyup: false,
                        type: 'post',
                        beforeSend: function () {
                            $(this).find('.iconEmail').removeClass('fa-user');
                            $(this).find('.iconEmail').addClass('fa-refresh fa-spin');
                        },
                        complete: function () {
                            $(this).find('.iconEmail').removeClass('fa-refresh fa-spin');
                            $(this).find('.iconEmail').addClass('fa-user');
                        }
                    }
                },
                startDate: {
                    required: true,
                    dateValidation: true,
                },
                startDate_submit: {
                    required: true,
                },
                pass1: {
                    minlength: 7
                },
                pass2: {
                    equalTo: '#pass1'
                },
                "surface-partagee[]": {
                    required: true
                },
                post_content: {
                    required: false
                },
            },              
            messages: {
                first_name: {
                    required: 'Le pr&eacute;nom est obligatoire.'
                },
                last_name: {
                    required: 'Le nom est obligatoire.'
                },
                user_email: {
                    required: 'L\'adresse e-mail est obligatoire.',
                    remote: $.validator.messages['emailExist']
                },
                pass2: {
                    equalTo: 'Les deux mots de passe entr&eacute;s doivent &ecirc;tre identiques.'
                },
                adresse: {
                    required: 'L\'adresse est obligatoire.'
                },
                ville: {
                    required: 'La ville est obligatoire.'
                },
                city: {
                    required: 'La ville est obligatoire.'
                },
                billing_city: {
                    required: 'La ville est obligatoire.'
                },
                codePostal: {
                    required: 'Le code postal est obligatoire.',
                    maxlength: 'Le code postal ne doit pas dépasser 5 caract&egrave;res.'                    
                },
                postalCode: {
                    required: 'Le code postal est obligatoire.',
                    maxlength: 'Le code postal ne doit pas dépasser 5 caract&egrave;res.'   
                },
                billing_postcode: {
                    maxlength: 'Le code postal ne doit pas dépasser 5 caract&egrave;res.',                       
                    required: 'Le code postal est obligatoire.'
                },
                billing_country: {
                    required: 'Le pays est obligatoire.'
                },
                civilite: {
                    required: 'La civilité est obligatoire.'
                },
                telephone: {
                    // maxlength: 'Le numéro de téléphone ne doit pas dépasser 10 caractÃ¨res.',                         
                    required: 'Le numéro de t&eacute;l&eacute;phone est obligatoire.'
                },
                post_title: {
                    required: 'Le titre est obligatoire.',
                },
                post_content: {
                    required: 'Le texte est obligatoire.'
                },
                geolocalisation: {
                    required: 'La g&eacute;olocalisation est obligatoire.'
                },
                startDate: {
                    required: 'La date de d&eacute;but est obligatoire.',
                    dateValidation: 'Saisissez une date de début.'
                },
                startDate_submit: {
                    required: 'La date de d&eacute;but est obligatoire.',
                },
                "surface-partagee[]":{
                    required: 'La surface partag&eacute;e est obligatoire.'
                },
                "condition-partage[]":{
                    required: 'La condition de partage est obligatoire.'
                },
                "type_graines_recherche[]":{
                    required: 'Le type de graines recherch&eacute; est obligatoire.'
                },
                "type_graines_donne[]":{
                    required: 'Le type de graines a proposer est obligatoire.'
                },
                "country[]":{
                    required: 'Le pays est obligatoire.'
                },
                "department[]":{
                    required: 'Le d&eacute;partement est obligatoire.'
                },
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;

                if ( element[0].id != '' )
                {
                    var idField = element[0].id;
                    idField = idField.replace('[]','');

                    // if ( idField == 'pass1' || idField == 'pass2' )
                    // {
                    //     $(element).parent().find('label').attr('data-error', errorMessage);
                    // }

                    $('#' + idField).addClass('invalid');                        
                    $('#' + idField).removeClass('valid');

                    var notificationError = $('#' + idField).parents('form').parent().find('.notification-error');

                    if ( $(notificationError).hasClass('hidden') )
                        $(notificationError).removeClass('hidden');

                    if ( !$(notificationError).hasClass('hidden') )
                    {
                        if ( $(notificationError).find('#' + error[0].id).length == 0)
                        {
                            $(notificationError).append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                        }
                    }

                    $(element).parent().find('label').addClass('active');
                    
                    if ( idField == 'surface-partagee' )
                        $('#' + idField).parent().addClass('invalid'); 

                    if ( idField == 'startDateValidate' )
                    {
                        $('#' + idField).val('');
                    }

                    // Special case for google maps
                    if ( $('#' + idField).hasClass('latLng') )
                    {
                        $('#' + idField).parent().find('.google-map').addClass('invalid');
                        $(element).parent().find('label').attr('data-error', errorMessage);
                    }
                }
            },
            highlight: function(element){
                if( jQuery(element).prev('.input-group').length )
                    jQuery(element).prev('.input-group').addClass('has-error');
                else
                    jQuery(element).closest('.form-group').addClass('has-error');
            },
            success: function(element, item){
                var idField = element[0].htmlFor;
                idField = idField.replace('[]','');
                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');
                $(element).parent().find('label').removeClass('active');

                var notificationError = $(item).parents('form').parent().find('.notification-error');
                if ( !$(notificationError).hasClass('hidden') )
                {
                    if ( $(notificationError).find('#' + element[0].id).length )
                        $(notificationError).find('#' + element[0].id).remove();
                }

                if ( $(notificationError).find('li').length == 0 )
                    $(notificationError).addClass('hidden');        

                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').removeClass('invalid');

                if ( idField == 'startDateValidate' )
                {
                    $('#' + idField).val(true);
                }

                if ( idField == 'surface-partagee' )
                    $('#' + idField).parent().addClass('valid'); 
            },
            invalidHandler: function(form, validator){     
                $('html, body').animate({
                    scrollTop: $('.notification-error').offset().top-100
                }, 500);                    
            },
            submitHandler: function(form) { // blocks submission for demo
                return false;
            }   
        });

        // $.validator.setDefaults({ ignore: [] });

        // $.validator.addMethod("dateValidation", 
        //     function (value, element){
        //         console.dir($(element).val());
        //         return $(element).val() != '';
        //     },
        //     "Please specify the correct domain for your documents"
        // );

    }

    // FIX for mdb select fields 

    $(document).find('.mdb-select.wpufSelectRequired').on('change', function(e){

        var value = $(this).parent().find('select').val();
        var id = $(this).parent().find('select')[0].id + '-error';
        var errorMessage = '';

        // if ( !id.indexOf('type_graines_recherche') && !id.indexOf('type_graines_donne') )
        // {             
            if ( value == -1 || value == '' )
            {
                if ( id.indexOf('surface-partagee') >= 0 )
                    errorMessage = 'La surface partagée est obligatoire.';
                else if ( id.indexOf('civilite') >= 0 )
                    errorMessage = 'La civilité est obligatoire.';
                else if ( id.indexOf('billing_country') >= 0 )
                    errorMessage = 'Le pays est obligatoire.';
                else if ( id.indexOf('country') >= 0 )
                    errorMessage = 'Le pays est obligatoire.';
                else if ( id.indexOf('department') >= 0 )
                    errorMessage = 'Le département est obligatoire.';
                else if ( id.indexOf('dayStart') >= 0 )
                    errorMessage = 'Le jour de début est obligatoire.';
                else if ( id.indexOf('monthStart') >= 0 )
                    errorMessage = 'Le mois de début est obligatoire.';
                else if ( id.indexOf('yearStart') >= 0 )
                    errorMessage = 'L\'année de début est obligatoire.';

                $(this).parent().find('.select-dropdown').addClass('invalid');
                $(this).parent().find('.select-dropdown').removeClass('valid');

                var notificationError = $(this).parents('form').parent().find($('.notification-error'));

                if ( $(notificationError).hasClass('hidden') )
                    $(notificationError).removeClass('hidden');

                if ( !$(notificationError).hasClass('hidden') && errorMessage != '' )
                {
                    if ( $(notificationError).find('#' + id).length == 0 )
                    {                        
                        $(notificationError).append('<li id="' + id + '">' + errorMessage + '</li>');
                    }
                }
            }
            else
            {
                var id = $(this).parent().find('select')[0].id + '-error';

                $(this).parent().find('.select-dropdown').addClass('valid');
                $(this).parent().find('.select-dropdown').removeClass('invalid');

                var notificationError = $(this).parents('form').parent().find($('.notification-error'));

                if ( !$(notificationError).hasClass('hidden') )
                {
                    if ( $(notificationError).find('#' + id).length )
                    {
                        $(notificationError).find('#' + id).remove();
                    }
                }

                if ( $(notificationError).find('li').length == 0 )
                    $(notificationError).addClass('hidden');     
            }
        // }
        
        // $('html, body').animate({
        //     scrollTop: $(this).parent().find('.select-dropdown').offset().top-50
        // }, 500);

    });

    $('.wpuf-form-add').find('button[name="submit"]').click(function(event) {
        $(document).find('.mdb-select.wpufSelectRequired').change();
    });

    /**
     * Controle des formulaires WPUF de renouvellement du mot de passe 
     *
     * @since    1.0.0
     */   
    if ( $('#resetpasswordform').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#resetpasswordform').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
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
                pass1: {
                    required: 'Le mot de passe est obligatoire.',
                    minlength: 'La taille minimale du mot de passe est de 7 caractÃ¨res.'
                },
                pass2: {
                    required: 'La confirmation du mot de passe est obligatoire.',
                    equalTo: 'Les deux mots de passe entrés doivent être identiques.'
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                $(element).parent().find('label').addClass('active');
                $('#' + idField).addClass('invalid');                        
                $('#' + idField).removeClass('valid');

                if ( $('#notificationErrorResetPassword').hasClass('hidden') )
                    $('#notificationErrorResetPassword').removeClass('hidden');

                if ( !$('#notificationErrorResetPassword').hasClass('hidden') )
                {
                    if ( $('#notificationErrorResetPassword').find('#' + error[0].id).length == 0)
                        $('#notificationErrorResetPassword').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                }                

                // Special case for google maps
                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').addClass('invalid');
            },
            highlight: function(element){
                if( $(element).prev('.input-group').length )
                    $(element).prev('.input-group').addClass('has-error');
                else
                    $(element).closest('.form-group').addClass('has-error');
            },
            success: function(element){
                var idField = element[0].htmlFor;

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');
                $(element).parent().find('label').removeClass('active');

                if ( !$('#notificationErrorResetPassword').hasClass('hidden') )
                {
                    if ( $('#notificationErrorResetPassword').find('#' + element[0].id).length )
                        $('#notificationErrorResetPassword').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorResetPassword').find('li').length == 0 )
                    $('#notificationErrorResetPassword').addClass('hidden');

                if ( $('#' + idField).hasClass('latLng') )
                    $('#' + idField).parent().find('.google-map').removeClass('invalid');
            },
            invalidHandler: function(form, validator) {
                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
                $('html, body').animate({
                    scrollTop: elementErreur.offset().top-50
                }, 500);                    
            }   
        });

    }
        
});

$(window).scroll(startCounter);
function startCounter() {
    if ($(window).scrollTop() > 200) {
        $(window).off("scroll", startCounter);
        $('.anim-count').each(function () {
            var $this = $(this);
            $({ Counter: 0 }).animate({ Counter: $this.text() }, {
                duration: 2600,
                easing: 'swing',
                step: function () {
                    $this.text(Math.ceil(this.Counter));
                }
            });
        });
    }
}

$(window).scroll(function(){
    if ($(this).scrollTop() > 200) {
        $('#scrollToTop').css('display','inline-block').fadeIn();
    } else {
        $('#scrollToTop').fadeOut();
    }
});




/*********************************************************
 * FIN SUR LIEN RETOUR
 *
 * @since    1.0.0
 **********************************************************/  

   /*********************************************************
     * Control for contact on Initiative
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formContactPorteur').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#formContactPorteur').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                 nomprenom: {
                     required: true
                }
                ,codepostal: {
                    required: false
                }
                ,ville: {
                    required: false
                }
                ,emailContact: {
                    email: true,
                    required: true
                }
                ,messageContact: {
                     required: true
                }   
            },
            messages: {
                nomprenom: {
                    required: "Veuillez préciser votre nom."
                }
                ,codepostal: {
                    required: "Précisez votre code postal."
                }
                ,ville: {
                    required: "Précisez votre ville."
                }
                ,emailContact: {
                    email:"Saisissez un format d'email valide.",
                    required: "Précisez votre email."
                }
                ,messageContact: {
                    required: "Soyez précis(e) concernant votre message à envoyer au porteur de l'initiative."
                }             
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                //console.log('error' +idField );

                // $(element).parent().find('label').attr('data-error', errorMessage);
                $(element).parent().find('label').addClass('active');
                $('#' + idField).addClass('invalid');                        
                $('#' + idField).removeClass('valid');
                // $("label[for='" +idField + "']").addClass('invalid'); 
                // $("label[for='" +idField + "']").removeClass('valid');
                $(element).parent().find('label').addClass('invalid');
                $(element).parent().find('label').removeClass('valid');
 

                if ( $('#notificationErrorContactForm').hasClass('hidden') )
                    $('#notificationErrorContactForm').removeClass('hidden');

                if ( !$('#notificationErrorContactForm').hasClass('hidden') )
                {
                    if ( $('#notificationErrorContactForm').find('#' + error[0].id).length == 0)
                        $('#notificationErrorContactForm').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                }
            },
            highlight: function(element){
                if( $(element).prev('.input-group').length )
                    $(element).prev('.input-group').addClass('has-error');
                else
                    $(element).closest('.form-group').addClass('has-error');
            },
            success: function(element){
                var idField = element[0].htmlFor;
                //var idField = element[0].id;
                //console.log('success' +idField );

                $('#' + idField).removeClass('invalid');                        
                $('#' + idField).addClass('valid');

                 $("label[for='" +idField + "']").removeClass('invalid'); 
                 $("label[for='" +idField + "']").removeClass('active'); 


                if ( !$('#notificationErrorContactForm').hasClass('hidden') )
                {
                    if ( $('#notificationErrorContactForm').find('#' + element[0].id).length )
                        $('#notificationErrorContactForm').find('#' + element[0].id).remove();
                }

                if ( $('#notificationErrorContactForm').find('li').length == 0 )
                    $('#notificationErrorContactForm').addClass('hidden');    

            },
            invalidHandler: function(form, validator) {

                              
            },
            submitHandler: function(form) {
                $.ajax({
                    url: 'https://www.frp2i.fr/wp-content/plugins/6tem9pcn/ajax/contactPorteurInitiative.php',//form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#submitDemandeInitiative ').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                        $('#submitDemandeInitiative ').attr('disabled', 'disabled');
                        //$('#sendComment').find('.alert').remove();
                    },
                    error: function(resultError) {
                        alert(resultError);

                    },
                    success: function(data) {

                         var returnedData = JSON.parse(data);                                
                            
                           console.log(data);
                           console.log('validation');
                           //alert();
                           //  window.location.replace(action);
                           //window.location.replace('http://www.google.fr');

                           form.submit();

                    }      
                });
            }
        });
    }
  $("#formContactPorteur").submit(function(e){
     e.preventDefault();
  });

// $( "#formDepotInitiative1" ).ready(function(event)     { if ( $('#formDepotInitiative1').length ) validateForm('#formDepotInitiative1'); });
// $('#formDepotInitiative1').on('blur keyup change', 'input', function(event)     { validateForm('#formDepotInitiative1'); });
// $('#formDepotInitiative1').on('blur keyup change', 'textarea', function(event)  { validateForm('#formDepotInitiative1'); });
// $('#formDepotInitiative1').on('blur keyup change', 'select', function(event)  { validateForm('#formDepotInitiative1'); });
// $( "#formDepotInitiative2" ).ready(function(event)     { if ( $('#formDepotInitiative2').length ) validateForm('#formDepotInitiative2'); });
// $('#formDepotInitiative2').on('blur keyup change', 'input', function(event)     { validateForm('#formDepotInitiative2'); });
// $('#formDepotInitiative2').on('blur keyup change', 'textarea', function(event)  { validateForm('#formDepotInitiative2'); });
// $('#formDepotInitiative2').on('blur keyup change', 'select', function(event)    { validateForm('#formDepotInitiative2'); });
// $( "#formDepotInitiative3" ).ready(function(event)     { if ( $('#formDepotInitiative3').length ) validateForm('#formDepotInitiative3'); });
// $('#formDepotInitiative3').on('blur keyup change', 'input', function(event)     { validateForm('#formDepotInitiative3'); });
// $('#formDepotInitiative3').on('blur keyup change', 'textarea', function(event)  { validateForm('#formDepotInitiative3'); });
// $('#formDepotInitiative3').on('blur keyup change', 'select', function(event)    { validateForm('#formDepotInitiative3'); });
$('#formContactPorteur').on('blur keyup change', 'input', function(event)     { validateForm('#formContactPorteur'); });
$('#formContactPorteur').on('blur keyup change', 'textarea', function(event)  { validateForm('#formContactPorteur'); });
$('#formContactPorteur').on('blur keyup change', 'select', function(event)    { validateForm('#formContactPorteur'); });


function validateForm(id) {
  
      var valid = $(id).validate().checkForm();
      //console.log(id + ' ' + valid);
        if (valid) 
        {
            //$( "button.toggle-disabled" ).remove();
            $('.toggle-disabled').html('Valider  <i class="fa fa-paper-plane ml-1"></i>');
            $('.toggle-disabled').prop('disabled', false);
            $('.toggle-disabled').removeClass('isDisabled');
        } 
        else 
        {
            $('.toggle-disabled').html('Remplissez les champs obligatoires');
            $('.toggle-disabled').prop('disabled', 'disabled');
            $('.toggle-disabled').addClass('isDisabled');
        }

}





$('#modal-contact-fiche').on('show.bs.modal', function (event) {
  var myVal = $(event.relatedTarget).data('destinataire');
  $(this).find(".modal-body #ficheDestID").val(myVal);
});

// -------------------------------------------------------------------------
// A METTRE A LA FIN
// Run once, so subsequent input will be show error message upon validation
// -------------------------------------------------------------------------

// if ( $('#formDepotInitiative1').length )
// {
//     validateForm('#formDepotInitiative1');
// }
// if ( $('#formDepotInitiative2').length )
// {
//     validateForm('#formDepotInitiative2');
// }
// if ( $('#formDepotInitiative3').length )
// {
//     validateForm('#formDepotInitiative3');
// }
if ( $('#formContactPorteur').length )
{
    validateForm('#formContactPorteur');
}


if ( $('#formHomeLead2').length )
    {
        //console.log("len");
        // Application de $.validate sur les formulaires
        form = $('#formHomeLead2').validate({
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
                    url: '/wp-content/themes/mysecure/inc/ajaxForm/sendLead.php',
                    //url: /inc/ajaxForm/sendLead.php//form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#btnValidation').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                        $('#btnValidation').attr('disabled', 'disabled');
                        $('#formHomeLead').find('.alert').remove();
                    },
                    success: function(data) {
                        $('#btnValidation').html('Envoyer');
                        $('#btnValidation').removeAttr('disabled');
                        //$('#formHomeLead').find('.alert').remove();
                        $('#notificationErrorLead').addClass('hidden'); 
                        
                        var retour = JSON.parse(data);
                        //console.log(retour);
                        //console.log(retour.success);
                                            
                        if (retour.success )
                        {
                            var alert = $('#formHomeLead').prepend('<div class="alert alert-info">Votre message a &eacute;t&eacute; envoy&eacute;.</div>');
                            
                            $('#leFormLead').addClass('hidden'); 

                        }
                        else
                            var alert = $('#formHomeLead').prepend('<div class="alert alert-danger mb-1">Votre adresse e-mail est bloqu&eacute;e par notre service anti-spam.</div>');
                        
                        // $('html, body').animate({
                        //     scrollTop: alert.offset().top-100
                        // }, 500); 
                    }      
                });
            }
        });
    }





})(jQuery);