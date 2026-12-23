(function() {
  var $;

  $ = jQuery;

// =================================================================================
// Modification de l'url et mise a jour de l'historique du navigateur 
var History = window.History; // Note: We are using a capital H instead of a lower h
var State = History.getState();

// Construction de l'historique
History.Adapter.bind(window, 'statechange', function(){ // Note: We are using statechange instead of popstate
    // Log the State
    var State = History.getState(); // Note: We are using History.getState() instead of event.state
    History.log('statechange:', State.data, State.title, State.url);
});

// =================================================================================

/**
 * Ajout des fonctionnalités "moteur de recherche" à jQuery
 * 
 * @since    1.0.0
 */
$.fn.extend({
    search: function(options) {      

        var init, onSubmit, initMap, autocompleteLocalisation, rechercheLibre, daterange, slider, select, checkbox, text, radio, recherche, historique, majParametre, paramRequete, settings = this;

        // Definition des settings par defaut
        var settings = {
            option: 'init', // init,deleteTagListener
            request_uri: '',
            beforeSendCallback: function(){ 
                $(settings.containerResult).css({'opacity':'0.5'});
                $(settings.containerAfterResult).css({'opacity':'0.5'});
                $(settings.containerFilter).css({'opacity':'0.5'});
            }, // Fonction executee avant le traitement de la recherche

            successCallback: function(data){ 
                $(this).empty().css({'opacity':'1'});
                $(settings.containerFilter).css({'opacity':'1'});
                $(settings.containerResult).css({'opacity':'1'});
                $(settings.containerAfterResult).css({'opacity':'1'});
            }, // Fonction executee en retour de taitement AJAX

            resultCallback: function(data){ 
                $(settings.containerResult).empty().append(data['result']);
                $(settings.containerAfterResult).empty().append(data['afterResult']); 
            }, // fonction executée si la recherche retourne un résultat

            noResultCallback: function(data){ 
                $(settings.containerResult).show(); 
            }, // fonction executee si la recherche retourne aucun resultat

            noResultsTemplate: function(){ return ''; },
            completeCallback:  function( settings ){ return ''; }, // Fonction executee quand la recherche est terminee
            afterProcessCallback:  function(){ return ''; }, // Fonction executee quand a la suite de la partie AJAX
            // classTag: 'btn-success btn-xs', // Style des tags
            // critereMultiple: false, // true=>Une seule valeur selectionnable pour le champ du formulaire
            // typeRetourParametreRequete: 'serialize', // serialize/array permet de renvoyer sous forme de Array ou de chaine de caractere le tableau des settings de la requete
            dataSuccess: new Array(),
            parametreRequete: '',
            typeRecherche: 'postType', // 'postType' => Recherche dans un custum post type | 'user' => Recherche parmis les ustilisateurs WordPress
            separateurValeurGet: ',', // Caractere(s) de separation entre les differentes valeur d'un critere
            returnUrlValue: false, // true: retourne l'url de la page avec les criteres de recherche | false: met a jour l'historique et l'url du navigateur
            typeRetourUrlNumPage: true, // true: ajout le numero de la page courante dans l'url | false: n'ajoute pas le numero de la page courante dans l'url
            plugin: '', // Non du plugin permettant d'appliquer un comportement au champ 
            paramsMap: new Array(), // Tableau qui contient les settings de recherche pour la map
            mapElement: '.birdseye-map',
            mapObjet: '',
            locationElement: '',
            zoomElement: '',
            centerElement: '',            
            methodUpdate: 'onChange', // onChange or onSubmit - default onChange
            submitElement: '',
            formElement: '',
            resetElement: '',
            executeSubmit: false,
            conteneurOnSubmit: '',
            titrePageHtml: '',
            urlPage: '',
            elementSaveUrl: '',
            elementOnSubmit: new Array(),
            place: '',
        };  

        // Extend our settings with the options passed in the intial birdseye() call.
        settings = $.extend(settings, options);

		exports = {};
        addOnSubmitElement = function( element ) {
            settings.elementOnSubmit.push( element );
        }

        exports.onSubmit = arguments.callee.onSubmit = function( param ) {
            $(param.submitElement).on('click', function(event) {
                event.preventDefault();
                settings.executeSubmit = true;

                // On vide le conteneur de tags des filtres validés onSubmit
                if ( settings.elementOnSubmit.length!=0 )
                    for (i=0; i < settings.elementOnSubmit.length; i++) 
                        $('#'+settings.elementOnSubmit[i]).find('.chip').remove();

                // On lance les triger pour actualiser les tags
                $(param.formElement + ' input').each(function() {
                    $(this).trigger('change');
                });
                $(param.formElement + ' select').each(function() {
                    $(this).trigger('change');
                });
                $(param.formElement + ' .picker__input').each(function() {
                    $(this).trigger('onSet');
                });

                settings.executeSubmit = false;

                exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
            });

            $(param.resetElement).on('click', function(event) {
                event.preventDefault();
                $(param.formElement).trigger("reset");
            });                
        };

        exports.initMap = arguments.callee.initMap = function( param ) {                /* Ici, on ajoute l'écouteur d'événement suite à un glisser / déposer  */ 
            google.maps.event.addListener(window['mapGoogle'], 'dragend', function() {
                /* On récupère les coordonnées des coins de la map */ 
                exports.historique(); // Generation du tableau des parametre
            }); 

            /* Ici, on ajoute l'écouteur d'événement suite à zoom  */ 
            google.maps.event.addListener(window['mapGoogle'], 'zoom_changed', function() {
                /* On récupère les coordonnées des coins de la map */ 
                exports.historique(); // Generation du tableau des parametre
            });                
        };

        exports.autocompleteLocalisation = arguments.callee.autocompleteLocalisation = function( param ) {
            switch ( param.option )
            {                  
                case 'init':
                    var addressPredictions;
                    var autocompleteService = new google.maps.places.AutocompleteService();
                    var input = document.getElementById(param.elementID);
                    $('#' + param.elementID).val(param.value);
                    var optionsAutocomplete = {
                        componentRestrictions: {country: ['fr', 'be', 'ch', 'lu', 'ad','re','pm']}
                        //componentRestrictions: {country: ['fr', 'be', 'ch', 'it', 'ca', 'es', 'lu', 'mc', 'nl', 'de', 'ad', 'sc', 'wf', 'pm', 'pf', 'gf', 'yt']}
                    };
                    var autocomplete = new google.maps.places.Autocomplete( input, optionsAutocomplete );

                    // Permet d'exploiter les prédictions de l'autocomplete
                    function predictionsCallback(predictions, status) {
                        if ( status != google.maps.places.PlacesServiceStatus.OK ) {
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
                        $('#searchPlace').val(predictions[0].description); // On copie la description du place
                        settings.name_place = predictions[0].description;

                        // Récupération des informations de la première prediction et on execute le moteur de recherche
                        var geocoder = new google.maps.Geocoder();
                        geocoder.geocode({ "address":predictions[0].description }, function(results, status) {
                            if ( status == google.maps.GeocoderStatus.OK ) 
                            {
                                $(settings.mapElement).birdseye.set_view( results[0], 'yes', true );
								param.name_place = predictions[0].description;
								fAjoutTagAutocompleteLocalisation( param ); 
                            }
                        });

                        return predictions;
                    }
                    

                    autocomplete.addListener('place_changed', function() {
                        // Sur la sélection d'une prédiction à la souris ou en défilant sur la liste à l'aide du clavier
                        settings.place = autocomplete.getPlace();
                        
                        if ( !settings.place.geometry ) 
                            return;

                        $(settings.mapElement).birdseye.set_view( settings.place, 'yes', true );
                        param.place = settings.place;
						param.name_place = settings.place.formatted_address;

                        fAjoutTagAutocompleteLocalisation( param ); 
                    });   

                    $('#formSearchAutocomplete').on('submit', function(event) {
                        event.preventDefault();
                        settings.place = autocomplete.getPlace();
                        if ( !settings.place.geometry ) 
                        {
                            // Si l'utilsiateur n'a pas choisi de prédiction mais qu'il a appuyer sur le touche entrée
                            autocompleteService.getPlacePredictions(
                                {
                                    input: settings.place.name,
                                    componentRestrictions: {country: ['fr', 'be', 'ch', 'lu', 'ad','re']}
                                    //componentRestrictions: {country: ['fr', 'be', 'ch', 'it', 'ca', 'es', 'lu', 'mc', 'nl', 'de', 'ad', 'sc', 'wf', 'pm', 'pf', 'gf', 'yt']}
                                }, 
                                predictionsCallback
                            );
                            return;
                        }

                        $(settings.mapElement).birdseye.set_view( settings.place, 'yes', true );
                    });

                    break;
            }
        };

        exports.taxonomyLink = arguments.callee.taxonomyLink = function( param ) {
            switch ( param.option )
            {   
                case 'init':
                    // Ecouteur sur la checkbox
                    $('a[data-type="' + param.dataType + '"]').on('click', function(event){
                        event.preventDefault();
                        fAjoutTagTaxonomyLink( $(this), param.dataType, param.conteneurTag, param.critereMultiple, param.classTag, param.methodUpdate );   
                        if ( param.methodUpdate=='onChange' ) 
                            exports.recherche({ extendSearch:'no' }); // Lancement de la recherche    
                    });              
                    break;

                case 'deleteTagListener':
                    $('.chip[data-type="' + param.dataType + '"] i.close').unbind();
                    $('.chip[data-type="' + param.dataType + '"] i.close').click(function(event){
                        event.preventDefault();
                        $(this).parent().remove(); // Suppression du tag
                        page = '1'; // Initialise le numero de page
                        exports.majParametre({ dataType:param.dataType }); // Generation du tableau des parametre
                        if ( param.methodUpdate=='onChange' ) 
                            exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                    });
                    break;
            }
        }

        exports.rechercheLibre = arguments.callee.rechercheLibre = function( param ) {
            switch ( param.option )
            {
                case 'init':
                    // Controle du champ de recherche
                    $("#searchLibre").validate({
                        errorElement: "span",
                        errorClass: "text-danger",
                        onkeyup: function(element){
                        },
                        rules: {
                            champRechercheLibre: {
                                required: false
                            }
                        },
                        messages: {
                            champRechercheLibre: {
                                required: "Saisissez des mots clef"
                            }
                        },
                        highlight: function(element) {
                            $(element).closest('.col-lg-6').addClass('has-error');
                            $(element).closest('.col-lg-6').find('p.help-block').hide();
                        },
                        success: function(element) {
                            $(element).closest('.col-lg-6').removeClass('has-error');
                            $(element).closest('.col-lg-6').find('.form-control').removeClass('requis');
                            $(element).closest('.col-lg-6').find('p.help-block').show();
                        },
                        submitHandler: function(form) {
                            var elementRechercheLibre = $("input[data-type='" + param.dataType  + "']");
                            if( elementRechercheLibre.val() != '' )
                            {  
                                // Si le champ de recherche contient du texte
                                fAjoutTagRechercheLibre( elementRechercheLibre, param.conteneurTag, param.classTag, param.methodUpdate ); 
                            }
                            else
                            {
                                // Recherche vide on supprime le tag
                                $(param.conteneurTag).empty();
                            }
                            return false;
                        }
                    });
                    break;
            
                case 'deleteTagListener':
                    $('.chip[data-type="' + param.dataType + '"] i.close').unbind();
                    $('.chip[data-type="' + param.dataType + '"] i.close').on('chip.delete', function(e, chip){
                        e.preventDefault();
                        // $(this).remove();
                        $('input[data-type="' + param.dataType + '"]').val('');
                        exports.majParametre({typeTag:param.dataType }); // Generation du tableau des settings
                        page = '1'; // Initialise le numero de page
                        exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                        // return false;    
                        // you have the deleted chip here
                    });

                    // $('.chip[data-type="' + param.dataType + '"] i.close').click(function(event){
                        event.preventDefault();
                        $(this).remove();
                    //     $('input[data-type="' + param.dataType + '"]').val('');
                    //     exports.majParametre({typeTag:param.dataType }); // Generation du tableau des param
                    //     page = '1'; // Initialise le numero de page
                    //     exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                    //     return false;
                    // });          
                    break; 
            };
        };

        exports.daterange = arguments.callee.daterange = function( param ) {
            // Fonctionne avec http://www.daterangepicker.com/
            switch ( param.option )
            {
                case 'init':


                    var cb = function(start, end, label) {
                        // console.log( 'cb = ' + start.format('DD-MM-YYYY'), end.format('DD-MM-YYYY'), label);
                        // fAjoutTagDateRange( $(this).find('option:selected'), param.dataType, param.conteneurTag, param.critereMultiple, param.classTag );
                        // $('#reportrange span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
                    }; 
                    var optionDateRange = {
                        startDate: moment().subtract(29, 'days'),
                        endDate: moment(),
                        // minDate: '01/01/2012',
                        // maxDate: '31/12/2015',
                        // dateLimit: { days: 60 },
                        showDropdowns: true,
                        showWeekNumbers: true,
                        timePicker: false,
                        timePickerIncrement: 1,
                        timePicker12Hour: true,
                        // ranges: {
                           // 'Today': [moment(), moment()],
                           // 'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                           // 'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                           // 'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                           // 'This Month': [moment().startOf('month'), moment().endOf('month')],
                           // 'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                        // },
                        opens: 'left',
                        buttonClasses: ['btn btn-default'],
                        applyClass: 'btn-sm btn-success',
                        cancelClass: 'btn-sm',
                        format: settings.locales.format, //DD-MM-YYYY',
                        separator: settings.locales.separator, //' to ',
                        locale: {
                            applyLabel: settings.locales.applyLabel, //'Apply',
                            cancelLabel: settings.locales.cancelLabel, //'Clear',
                            fromLabel: settings.locales.fromLabel, //'From',
                            toLabel: settings.locales.toLabel, //'To',
                            customRangeLabel: settings.locales.customRangeLabel, //'Custom',
                            daysOfWeek: moment.weekdaysMin(),
                            monthNames: moment.months(),
                            firstDay: settings.locales.firstDay
                        }
                    };

                    $('input[data-type="' + param.dataType + '"]').daterangepicker(optionDateRange, cb);

                    // Ecouteur sur l'application des dates
                    $('input[data-type="' + param.dataType + '"]').on('apply.daterangepicker', function(ev, picker) {
                        $(this).data( 'range', picker.startDate.format('DD-MM-YYYY') + '_' + picker.endDate.format('DD-MM-YYYY') );
                        fAjoutTagDateRange( $(this), param.conteneurTag, param.classTag, param.methodUpdate );
                        //change the selected date range of that picker
                        // $(this).html(picker.startDate.format('DD-MM-YYYY') + ' to ' + picker.endDate.format('DD-MM-YYYY'));
                    });
                    break;
            
                case 'deleteTagListener':
                    $('.chip[data-type="' + param.dataType + '"] i.close').unbind();
                    $('.chip[data-type="' + param.dataType + '"] i.close').click(function(event){
                        // event.preventDefault();
                        // $(this).remove();
                        exports.majParametre({typeTag:param.dataType }); // Generation du tableau des settings
                        page = '1'; // Initialise le numero de page
                        exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                        // return false;
                    });          
                    break; 
            };
        };

        exports.date = arguments.callee.date = function( param ) {
            // console.dir( param )
            switch ( param.option )
            {
                case 'init':
                    var optionDateDefault = { 
                            monthsFull: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
                            monthsShort: ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc'],
                            weekdaysShort: ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'],
                            weekdaysFull: ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
                            firstDay: 1,
                            today: 'aujourd\'hui',
                            clear: '',
                            close: 'fermer',
                            formatSubmit: 'yyyy-mm-d',
                            format: 'dddd d mmmm yyyy',
                            selectYears: 100,
                            min: new Date(1920,1,1),
                            max: new Date(2040,1,1),
                            onSet: function(context) {
                                // console.group('onset')
                                // console.log('Just set stuff:', context)
                                // console.log('context.select = ' + context.select)
                                if ( context.select!==undefined )
                                {
                                    var date = new Date(context.select);
                                    var contextSelect = context.select;
                                    // console.log( 'context.select!==undefined ' + date );
                                    // console.dir( $('input[data-type="' + param.dataType + '"]'))
                                    // $('input[data-type="' + param.dataType + '"]').data('value', date.getFullYear() + '-' + date.getMonth() + '-' + date.getDate());
                                    $('input[data-type="' + param.dataType + '"]').removeAttr('data-value')
                                    $('input[data-type="' + param.dataType + '"]').attr('data-value', date.getFullYear() + '-' + eval(date.getMonth()+1) + '-' + date.getDate());
                                    $('input[data-type="' + param.dataType + '"]').attr('data-valeur', eval(context.select/1000));
                                }
                                else
                                {
                                    var contextSelect = $('input[data-type="' + param.dataType + '"]').attr('data-valeur');
                                    var date = new Date( context.highlight[0], context.highlight[1], context.highlight[2] );
                                    // console.dir ( contextSelect )
                                    // console.log( 'context.select!==undefined else ' + date );
                                    // console.log('context.highlight', context.highlight)
                                    // console.log('context.highlight[0]', context.highlight[0])
                                    // console.log('context.highlight[1]', context.highlight[1])
                                    // console.log('context.highlight[2]', context.highlight[2])
                                }
                                // console.dir ( $(this))
                                // console.dir ( Math.round( date.getTime()/1000 ))
                                // console.log ( 'dateWP = ' + date.getDate() + '-' + eval(date.getMonth()) + '-' + date.getFullYear() )
                                // console.log ( 'dateFr = ' + date.getDate() + ' ' + optionDate.monthsFull[eval(date.getMonth())] + ' ' + date.getFullYear() )
                                if ( param.methodUpdate=='onChange' || settings.executeSubmit==true && $('input[data-type="' + param.dataType + '"]').data('valeur')!='' ) 
                                    fAjoutTagDate({ 
                                        element: $(this), 
                                        conteneurTag: param.conteneurTag,
                                        dataType: param.dataType, 
                                        classTag: param.classTag, 
                                        text: param.text, 
                                        methodUpdate: param.methodUpdate,
                                        dateWP: Math.round( date.getTime()/1000 ),
                                        // dateWP: date.getDate() + '-' + eval(date.getMonth()+1) + '-' + date.getFullYear(),
                                        dateFr: date.getDate() + ' ' + optionDate.monthsFull[eval(date.getMonth())] + ' ' + date.getFullYear()
                                    });
                                
                                if ( param.methodUpdate=='onChange' ) 
                                    exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                                    
                                // console.groupEnd();
                            }
                        };
                    optionDate = $.extend(param.optionDate, optionDateDefault);
                    $('input[data-type="' + param.dataType + '"]').pickadate( optionDate ); 
                    break;
            
                case 'deleteTagListener':
                    $('.chip[data-type="' + param.dataType + '"] i.close').unbind();
                    $('.chip[data-type="' + param.dataType + '"] i.close').click(function(event){
                        // event.preventDefault();
                        // $(this).remove();
                        exports.majParametre({dataType:param.dataType }); // Generation du tableau des settings
                        page = '1'; // Initialise le numero de page
                        exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                        // return false;
                    });          
                    break; 
            };
        };

        exports.slider = arguments.callee.slider = function( param ) {
            switch ( param.option )
            {
                case 'init':
                    $('input[data-type="' + param.dataType + '"]')
                        .slider({})
                        .on('slideStop', function(ev){
                            element = $('input[data-type="' + param.dataType + '"]');
                            var intitule = element.data('slider-name') + element.data('slider-debut') + ev.value.join(element.data('slider-separateur')) + element.data('slider-fin');
                            var html = '<div class="chip mb-1 text-uppercase ' + param.classTag + '" data-type="' + element.data('type') + '" data-intitule="' + intitule + '" data-valeur="' + ev.value.join('|') + '"><i class="close fa fa-times"></i>&nbsp;' + intitule + '</div>';
                            $(param.conteneurTag).empty().append(html); // Suppression et ajout du tag
                            page = '1'; // Initialise le numero de page
                            exports.slider({ option:'deleteTagListener', dataType:dataType, conteneurTag: param.conteneurTag });
                            exports.majParametre({ dataType: element.data('type') }); // Generation du tableau des param
                            exports.recherche({ extendSearch:'no' });
                        }); 
                    break;
            
                case 'deleteTagListener':
                    $('.chip[data-type="' + param.dataType + '"] i.close').unbind();
                    $('.chip[data-type="' + param.dataType + '"] i.close').click(function(event){
                        // event.preventDefault();
                        // $(this).remove();
                        exports.majParametre({typeTag:param.dataType }); // Generation du tableau des settings
                        page = '1'; // Initialise le numero de page
                        exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                        // return false;
                    });          
                    break; 
            };
        };
        
        exports.select = arguments.callee.select = function( param ) {
            switch ( param.option )
            {
                case 'init':
                    if ( param.methodUpdate!='onChange' )
                        addOnSubmitElement( param.dataType );

                    // Ecouteur sur le select
                    $('select[data-type="' + param.dataType + '"]').change(function(){
                            // console.log('select change 1 : ' + param.methodUpdate + ' -- ' + settings.executeSubmit)
                        if ( $(this).val() != '' )
                        {
                            // console.log('select change 2 : ' + param.methodUpdate + ' -- ' + settings.executeSubmit + ' -- ' + $(this).val() )
                            if ( param.methodUpdate=='onChange' || settings.executeSubmit==true ) 
                                fAjoutTagSelect({
                                    element: $(this).find('option:selected'),
                                    dataType: param.dataType,
                                    conteneurTag: param.conteneurTag, 
                                    critereMultiple: param.critereMultiple,
                                    classTag: param.classTag, 
                                    methodUpdate: param.methodUpdate
                                });
                            if ( param.methodUpdate=='onChange' ) 
                                exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                        }
                        if ( settings.executeSubmit==true ) 
                            exports.majParametre({ dataType:param.dataType }); // Generation du tableau des settings                   
                    });   

                    $('select[data-type="' + param.dataType + '"] option').removeAttr('selected'); // Positionne le select sur la premiere option
                    break;

                case 'deleteTagListener':
                    $('.chip[data-type="' + param.dataType + '"] i.close').unbind();
                    $('.chip[data-type="' + param.dataType + '"] i.close').click(function(event){
                        // event.preventDefault();
                        $('select[data-type="' + param.dataType + '"] option[value="' + $(this).parent().data('valeur') + '"]').removeAttr('disabled').removeAttr('selected').prop('selected', false).prop('disabled', false);
                        $('select[data-type="' + param.dataType + '"]').material_select('destroy');
                        $('select[data-type="' + param.dataType + '"]').material_select();
                        $('select[data-type="' + param.dataType + '"]').trigger('change');
                        $(this).parent().remove(); // Suppression du tag
                        page = '1'; // Initialise le numero de page
                        exports.majParametre({ dataType:param.dataType }); // Generation du tableau des settings
                        exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                    });                        
                    break;
            }
        };

        exports.checkbox = arguments.callee.checkbox = function( param ) {
            switch ( param.option )
            {
                case 'init':
                    if ( param.methodUpdate!='onChange' )
                        addOnSubmitElement( param.dataType );

                    // Ecouteur sur la checkbox
                    $('input[data-type="' + param.dataType + '"]').change(function(){
                        if ( $(this).is(':checked') )
                        {
                            if ( param.methodUpdate=='onChange' || settings.executeSubmit==true ) 
                                fAjoutTagCheckbox({ 
                                    element: $(this),
                                    dataType: param.dataType,
                                    conteneurTag: param.conteneurTag,
                                    critereMultiple: param.critereMultiple,
                                    classTag: param.classTag,
                                    methodUpdate: param.methodUpdate
                                });
                        }
                        else
                        {
                            // Decochee
                            // console.log('select change Decochee : ' + param.methodUpdate + ' -- ' + settings.executeSubmit )
                            if ( param.methodUpdate=='onChange' || settings.executeSubmit==true ) 
                            {
                                $('.chip[data-type="' + param.dataType + '"][data-valeur="' + $(this).data('valeur') + '"]').remove(); // Suppression du tag
                                page = '1'; // Initialise le numero de page
                                exports.majParametre({ dataType:param.dataType }); // Generation du tableau des parametre
                            }
                        }
                        if ( param.methodUpdate=='onChange' ) 
                            exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                    });                    
                    break;

                case 'deleteTagListener':
                    $('.chip[data-type="' + param.dataType + '"] i.close').unbind();
                    $('.chip[data-type="' + param.dataType + '"] i.close').click(function(event){
                        event.preventDefault();
                        $('input[data-type="' + param.dataType + '"][value="' + $(this).parent().data('valeur') + '"]' ).removeAttr('checked').prop('checked', false); // decoche l'input

                        $(this).parent().remove(); // Suppression du tag
                        page = '1'; // Initialise le numero de page
                        exports.majParametre({ dataType:param.dataType }); // Generation du tableau des parametre
                        exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                    });
                    break;
            }
        };
        
        exports.text = arguments.callee.text = function( param ) {
            switch ( param.option )
            {
                case 'init':
                    // Ecouteur sur le bouton de validation du champ texte
                    $('button[data-type="' + param.dataType + '"]').on('click', function(event) {
                        // event.preventDefault();
                        var inputText = $('input[data-type="' + param.dataType + '"]');
                        if ( inputText.val()!='' )
                        {
                            // Il y a une valeur renseignee dans le champ texte
                            fAjoutTagTexte( inputText, param.conteneurTag, param.classTag, param.methodUpdate ); // Ajout du tag
                            exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                        }
                    });
                    break;
            
                case 'deleteTagListener':
                    $('.chip[data-type="' + param.dataType + '"] i.close').unbind();
                    $('.chip[data-type="' + param.dataType + '"] i.close').click(function(event){
                        // event.preventDefault();
                        // $(this).remove();
                        $('input[data-type="' + param.dataType + '"]').val('');
                        exports.majParametre({typeTag:param.dataType }); // Generation du tableau des settings
                        page = '1'; // Initialise le numero de page
                        exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                        // return false;
                    });          
                    break; 
            };
        };
        
        exports.radio = arguments.callee.radio = function( param ) {
            switch ( param.option )
            {
                case 'init':
                    if ( param.methodUpdate!='onChange' )
                        addOnSubmitElement( param.dataType );

                    // Ecouteur sur les boutons radio
                    $('input[data-type="' + param.dataType + '"]').change(function(){
                        if ( $(this).is(':checked') )
                        {
                            // Cochee
                            if ( param.methodUpdate=='onChange' || settings.executeSubmit==true ) 
                                fAjoutTagRadio( $(this), param.dataType, param.conteneurTag, param.classTag, param.methodUpdate ); 
                        }
                        else
                        {
                            // Decochee                            
                            if ( param.methodUpdate=='onChange' || settings.executeSubmit==true ) 
                            {
                                $('.chip[data-type="' + param.dataType + '"][data-valeur="'+$(this).data('valeur')+'"]').remove(); // Suppression du tag
                                page = '1'; // Initialise le numero de page
                                exports.majParametre({ dataType:param.dataType }); // Generation du tableau des parametre
                            }
                        }
                        if ( param.methodUpdate=='onChange' ) 
                            exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                    });                    
                    break;

                case 'deleteTagListener':
                    $(".chip[data-type='" + param.dataType + "']").unbind();
                    $(".chip[data-type='" + param.dataType + "']").click(function(event){
                        if ( $(this).data('defaut')!='defaut' )
                        {
                            $('input[data-type="' + param.dataType + '"][data-valeur="' + $(this).data('valeur') + '"]').prop('checked', false);; // decoche l'input
                            $(this).remove(); // Suppression du tag
                            
                            // Selectionne le choix par defaut et ajoute le tag
                            var champDefaut = $('input[data-type="' + param.dataType + '"][data-defaut="defaut"]');
                            $(champDefaut).attr('checked', 'checked').prop('checked', true);
                            fAjoutTagRadio( champDefaut, champDefaut.data('type'), '#'+champDefaut.data('type'), '', '' );

                            page = '1'; // Initialise le numero de page
                            exports.majParametre({ dataType:param.dataType }); // Generation du tableau des parametre
                            exports.recherche({ extendSearch:'no' }); // Lancement de la recherche
                        }
                        return false;
                    });
                    break;
            }
        };

        exports.recherche = arguments.callee.recherche = function( param ) {
            if ( settings.searchEngineType == 'map' )
            { 
                settings.paramsMap['critere'] = exports.paramRequete({ typeRetourParametreRequete:'serialize' }); // Ajout le parametre critere aux paramètres de birdeyes              
                settings.paramsMap['extendSearch'] = param.extendSearch;
                settings.paramsMap['page'] = param.page;
                $(settings.mapElement).birdseye.update(settings.paramsMap);
            }
            else if ( settings.searchEngineType == 'list' )
            {
                idRequeteRechercheAjax = $.ajax({
                    type: "POST",
                    url: settings.request_uri,
                    data: "url=" + settings.urlPage +"&critere=" + exports.paramRequete({ typeRetourParametreRequete:'serialize' })+ "&page=" + page,
                    dataType: 'json',
                    async: true,
                    beforeSend: function(){
                        settings.beforeSendCallback();
                        $(settings.containerAfterResult).empty();
                    },
                    success: function(data){ 
                        if ( data['codeRetour'] == 'aucunResultat' )
                        {
                            settings.noResultCallback( data );
                            $(settings.containerResult).empty().append( settings.noResultsTemplate() );
                        }
                        else
                        {
                            // Affichage de chaque element
                            $.each( data['valeurRetour'], function(i){
                                $(settings.containerResult).append(data['valeurRetour'][i]);   
                            }); 

                            // Affichage du footer contenant la pagination
                            $(settings.containerAfterResult).html(data['footer']);
                            settings.resultCallback( data );
                        }
                        settings.successCallback( data );
                        settings.dataSuccess = data;
                    },
                    complete: function( xhr,status ){
                        exports.historique(); // Mise a jour de l'historique, de l'url et du title
                        settings.completeCallback( settings );
                    },
                    error: function(){              
                    }
                });
                settings.afterProcessCallback();
            }
            else
            {
                alert('Hey le développeur, il faut définir le type de moteur de recherche à utilser !')
            }
            exports.historique(); // Mise a jour de l'historique, de l'url et du title

            // Mise a jour des champs 'critereRecherche' pour l'enregistrement de l'alerte
            $('#alerteForm input[name="critere"]').val( exports.paramRequete({ typeRetourParametreRequete:'serialize' }) );  // Criteres de rechercheLibre
            // $('#alerteForm input[name="urlAlerte"]').val( exports.historique(true) ); // Url de la page contenant les resultats de la recherche
        };

        exports.historique = arguments.callee.historique = function( returnUrlValue, typeRetourUrlNumPage ) {
            var returnUrlValue = returnUrlValue || false;
            var typeRetourUrlNumPage = typeRetourUrlNumPage || true;

            var tabParametre = exports.paramRequete({ typeRetourParametreRequete:'array' });
            var titleRechercheLibre = '';  
            var titleAuteur = '';  
            var titleRole = '';  
            var titlePostmeta = '';  
            var titleTaxonomie = ''; 
            var titlePostType = ''; 
            var titleNumeroPage = 1;
            var tabParametreUrl = new Array();
            var tabValeurCritere = new Array();

            var tabParametreUrlLocalisation = new Array(); // Parametre pour propager l'url de localisation dans la navigation

            console.dir ( tabParametre );
            for ( i=0; i<tabParametre['critere'].length; i++ ) 
            { 
                var tabCritereCourant = tabParametre['critere'][i];
                switch( tabCritereCourant['type'] ) 
                {
                    case 'postType' :
                        if ( tabCritereCourant['valeurRecherche'].length!=0 )
                        {
                            titlePostType = tabCritereCourant['intituleRecherche'] + tabCritereCourant['valeurRecherche'][0][1]; // Construction du title
                            tabParametreUrl.push( tabCritereCourant['nomVariableGet'] + '=' + tabCritereCourant['valeurRecherche'][0][0] ); // Construction des variables GET
                        }
                        break;

                    case 'rechercheLibre':
                        if ( tabCritereCourant['valeurRecherche'].length!=0 )
                        {
                            tabValeurCritereRechercheLibre = new Array();
                            for ( j=0; j<tabCritereCourant['valeurRecherche'].length; j++ )
                            {
                                tabValeurCritereRechercheLibre.push( tabCritereCourant['valeurRecherche'][j][0] ); // Construction des variables GET
                                titleRechercheLibre = titleRechercheLibre + tabCritereCourant['valeurRecherche'][j][1]; // Construction du title
                                if ( j+1 != tabCritereCourant['valeurRecherche'].length )
                                    titleTaxonomie = titleTaxonomie + ',';
                            }
                            titleRechercheLibre = tabCritereCourant['intituleRecherche'] + titleRechercheLibre; // Construction du title
                            tabParametreUrl.push( tabCritereCourant['nomVariableGet'] + '=' + tabValeurCritereRechercheLibre.join(settings.separateurValeurGet) ); // Construction des variables GET
                        }
                        break;

                    case 'taxonomie':                            
                    
                    case 'taxonomieUserGroupe':                            
                        if ( tabCritereCourant['valeurRecherche'].length!=0 )
                        {
                            tabValeurCritereTaxonomie = new Array();
                            for ( j=0; j<tabCritereCourant['valeurRecherche'].length; j++ )
                            {
                                tabValeurCritereTaxonomie.push( tabCritereCourant['valeurRecherche'][j][0] ); // Construction des variables GET
                                titleTaxonomie = titleTaxonomie + tabCritereCourant['valeurRecherche'][j][1]; // Construction du title
                                if ( j+1 != tabCritereCourant['valeurRecherche'].length )
                                    titleTaxonomie = titleTaxonomie + ',';
                            }
                            titleTaxonomie = tabCritereCourant['intituleRecherche'] + titleTaxonomie; // Construction du title
                            tabParametreUrl.push( tabCritereCourant['nomVariableGet'] + '=' + tabValeurCritereTaxonomie.join(settings.separateurValeurGet) ); // Construction des variables GET
                        }
                        break;

                    case 'auteur':
                        if ( tabCritereCourant['valeurRecherche'].length!=0 )
                        {
                            tabValeurCritereAuteur = new Array();
                            for ( j=0; j<tabCritereCourant['valeurRecherche'].length; j++ )
                            {
                                tabValeurCritereAuteur.push( tabCritereCourant['valeurRecherche'][j][0] ); // Construction des variables GET
                                titleAuteur = titleAuteur + tabCritereCourant['valeurRecherche'][j][1]; // Construction du title
                                if ( j+1 != tabCritereCourant['valeurRecherche'].length )
                                    titleAuteur = titleAuteur + ',';
                            }
                            titleAuteur = tabCritereCourant['intituleRecherche'] + titleAuteur; // Construction du title
                            tabParametreUrl.push( tabCritereCourant['nomVariableGet'] + '=' + tabValeurCritereAuteur.join(settings.separateurValeurGet) ); // Construction des variables GET
                        }                            
                        break;

                    case 'role':
                        if ( tabCritereCourant['valeurRecherche'].length!=0 )
                        {
                            tabValeurCritereRole = new Array();
                            for ( j=0; j<tabCritereCourant['valeurRecherche'].length; j++ )
                            {
                                tabValeurCritereRole.push( tabCritereCourant['valeurRecherche'][j][0] ); // Construction des variables GET
                                titleRole = titleRole + tabCritereCourant['valeurRecherche'][j][1]; // Construction du title
                                if ( j+1 != tabCritereCourant['valeurRecherche'].length )
                                    titleRole = titleRole + ',';
                            }
                            titleRole = tabCritereCourant['intituleRecherche'] + titleRole; // Construction du title
                            tabParametreUrl.push( tabCritereCourant['nomVariableGet'] + '=' + tabValeurCritereRole.join(settings.separateurValeurGet) ); // Construction des variables GET
                        }
                        
                        break;

                    case 'postmeta':
                        if ( tabCritereCourant['valeurRecherche'].length!=0 )
                        {
                            tabValeurCriterePostmeta = new Array();
                            titlePostmetaCourante = '';
                            for ( j=0; j<tabCritereCourant['valeurRecherche'].length; j++ )
                            {
                                tabValeurCriterePostmeta.push( tabCritereCourant['valeurRecherche'][j][0] ); // Construction des variables GET
                                titlePostmetaCourante += tabCritereCourant['valeurRecherche'][j][1]; // Construction du title
                                if ( j+1 != tabCritereCourant['valeurRecherche'].length )
                                    titlePostmetaCourante += ',';
                            }
                            titlePostmeta += tabCritereCourant['intituleRecherche'] + titlePostmetaCourante; // Construction du title
                            tabParametreUrl.push( tabCritereCourant['nomVariableGet'] + '=' + tabValeurCriterePostmeta.join(settings.separateurValeurGet) ); // Construction des variables GET
                        }                            
                        break;

                    case 'localisation':
                        if ( tabCritereCourant['valeurRecherche'].length!=0 )
                        {
                            titlePostmeta += tabCritereCourant['intituleRecherche'] + tabCritereCourant['valeurRecherche'][0][0]; // Construction du title
                            tabParametreUrl.push( tabCritereCourant['nomVariableGet'] + '=' + tabCritereCourant['valeurRecherche'][0][0] ); // Construction des variables GET
				            if ( settings.searchEngineType == 'map' )
                				tabParametreUrlLocalisation.push( 'l=' + tabCritereCourant['valeurRecherche'][0][0] );
                        }
                    	break;
                    default:
                }
            }

            // Gestion des informations de localisation de la map
            if ( settings.searchEngineType == 'map' )
            {
                console.log(tabParametreUrl)
                tabParametreUrl.push( 'b=' + $('#tagBoundsMap').val() );
                tabParametreUrl.push( 'z=' + $('#tagZoomMap').val() );
                tabParametreUrl.push( 'c=' + $('#tagCenterMap').val() );
                tabParametreUrl.push( 'pg=' + $('#page').val() );

                tabParametreUrlLocalisation.push( 'b=' + $('#tagBoundsMap').val() );
                tabParametreUrlLocalisation.push( 'z=' + $('#tagZoomMap').val() );
                tabParametreUrlLocalisation.push( 'c=' + $('#tagCenterMap').val() );
                // tabParametreUrlLocalisation.push( 'pg=' + $('#page').val() );
            }

            // Gestion de la page
            page = $('#page').val();
            if ( page != '' && typeRetourUrlNumPage && settings.searchEngineType != 'map' ) 
            {
                page = page || 1;
                titleNumeroPage = " - Page " + page; // Construction du title
                tabParametreUrl.push( 'pg=' + page ); // Construction des variables GET
            }
            else
                titleNumeroPage = '';

            // Creation de la nouvelle URL
            if ( tabParametreUrl.length != 0  )
                urlNouvellePage = settings.urlPage + '?' + tabParametreUrl.join('&');
            else
                urlNouvellePage = settings.urlPage;

            // Creation du nouveau title de la page
            titreNouvellePage = settings.parametreRequete['debutTitrePage'] + titlePostType + titleAuteur + titleRole + titleTaxonomie + titlePostmeta + titleRechercheLibre + titleNumeroPage + settings.titrePageHtml;
            
            var urlGet = tabParametreUrlLocalisation.join('&');
            $('#alerteForm input[name="urlLocalisation"]').val( urlGet ); // Url de la page contenant les resultats de la recherche

            $('#alerteForm input[name="urlAlerte"]').val( urlNouvellePage ); // Url de la page contenant les resultats de la recherche
            
            
            // Modification de l'historique, URL, Title
            if ( returnUrlValue  )
                return urlNouvellePage;
            else
                History.pushState({ url: urlNouvellePage, }, settings.titrePageHtml, urlNouvellePage ); 
            
            // $.ajax({
            //     url: ajaxSearchMap.url,
            //     type: 'POST',
            //     dataType: 'json',
            //     data: {queryString: tabParametreUrl.join('&')},
            // })
            // .done(function() {
            //     console.log("success");
            // })
            // .fail(function() {
            //     console.log("error");
            // })
            // .always(function() {
            //     console.log("complete");
            // });           
        }; 

		exports.majParametre = arguments.callee.majParametre = function( param ) {
            // console.dir ( param )
            window[param.dataType].length = 0;
		    $(".chip[data-type='" + param.dataType + "']").each(function(){
                intitule = $(this).data('intitule');
                intitule = intitule.toString().replace('&', 'et');
                window[param.dataType].push( new Array( $(this).data('valeur'), intitule ) );
		    });
            // console.dir (param.dataType + ' ' +  window[param.dataType] )
        };

        exports.paramRequete = arguments.callee.paramRequete = function( param ) {
        	// Retourne par defaut le tableau de parametre
        	// option "serialize" => Retourne le tableau serialise (obligatoire pour envoyer les settings de recherche au moteur de recherche)
            // console.log( ' paramRequete ')
            // console.log ( serialize( settings.parametreRequete ) )
            if ( param.typeRetourParametreRequete=='serialize' )
                return serialize( settings.parametreRequete );
            else
            	return settings.parametreRequete;
        };          
    }
});
    
    /**
     * Ajout d'un tag checkbox
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagCheckbox( param )
    {  
        var html = '<div class="chip mb-1 text-uppercase ' + param.classTag + '" data-type="' + param.dataType + '" data-intitule="' + param.element.data('intitule') + '" data-valeur="' + param.element.val() + '"><i class="close fa fa-times"></i>&nbsp;' + param.element.data('intitule') + '</div>';
        
        if ( param.critereMultiple == false )
            $(param.conteneurTag).empty().append(html);
        else
            $(param.conteneurTag).append(html);
        
        page = '1'; // Initialise le numero de page
        exports.majParametre({ dataType:param.dataType }); // Generation du tableau des settings
        exports.checkbox({ option:'deleteTagListener', dataType:param.dataType, methodUpdate:param.methodUpdate });
    }

    /**
     * Ajout d'un tag INPUT TEXT
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagRechercheLibre( element, conteneurTag, classTag, methodUpdate )
    {  
        var html = '<div id="rechercheMotClef" class="chip mb-1 text-uppercase ' + classTag + '" data-type="' + element.data('type') + '" data-intitule="' + intitule + '" data-valeur="' + ev.value.join('|') + '"><i class="close fa fa-times"></i>&nbsp;' + element.val() + '</div>';
        
        $(conteneurTag).empty().append(html); // Suppression et ajout du tag
        page = '1'; // Initialise le numero de page
        exports.rechercheLibre({ option:'deleteTagListener', conteneurTag:conteneurTag, dataType:dataType, methodUpdate:methodUpdate });
        exports.majParametre({ dataType: element.data('type') }); // Generation du tableau des settings
        exports.recherche({ extendSearch:'no' });
    }

    /**
     * Ajout d'un tag DATERANGE
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagDateRange( element, conteneurTag, classTag, methodUpdate )
    {  
        var html = '<div class="chip mb-1 text-uppercase ' + classTag + '" data-type="' + element.data('type') + '" data-intitule="' + settings.locales.from + ' ' + element.val() + '" data-valeur="' + element.data('range') + '"><i class="close fa fa-times"></i>&nbsp;' + settings.locales.from + ' ' + element.val() + '</div>';
        
        $(conteneurTag).empty().append(html); // Suppression et ajout du tag
        page = '1'; // Initialise le numero de page
        exports.daterange({ option:'deleteTagListener', conteneurTag: conteneurTag, dataType:dataType, methodUpdate:methodUpdate });
        exports.majParametre({ dataType: element.data('type') }); // Generation du tableau des settings
        exports.recherche({ extendSearch:'no' });
    }

    /**
     * Ajout d'un tag DATE
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagDate( param )
    {  
        // console.group('fAjoutTagDate')
        // console.dir ( param )
        var html = '<div class="chip mb-1 text-uppercase ' + param.classTag + '" data-type="' + param.dataType + '" data-intitule="' + param.text + param.dateFr + '" data-valeur="' + param.dateWP + '">' + param.text + param.dateFr + '</div>';
        
        $(param.conteneurTag).empty().append(html); // Suppression et ajout du tag
        page = '1'; // Initialise le numero de page
        // exports.daterange({ option:'deleteTagListener', conteneurTag: conteneurTag, tagEcoute:param.conteneurTag, methodUpdate:methodUpdate });
        exports.majParametre({ dataType: param.dataType }); // Generation du tableau des settings
        // exports.recherche({ extendSearch:'no' });
        // console.groupEnd()
    }

    /**
     * Ajout d'un tag SELECT
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagSelect( param )
    {  
        var html = '<div class="chip mb-1 text-uppercase ' + param.classTag + '" data-type="' + param.dataType + '" data-intitule="' + param.element.data('intitule') + '" data-valeur="' + param.element.val() + '"><i class="close fa fa-times"></i>&nbsp;' + param.element.text() + '</div>';
        
        if ( param.element.val() != '' )
        {
            $('select[data-type="' + param.dataType + '"] option').removeAttr('selected'); // Positionne le select sur la premiere option
            if ( param.critereMultiple==false )
            {
                // Si un seul tag possible : Selectionne la premiere option du select et l'element choisi ne peut pas etre selectionne
                $('select[data-type="' + param.dataType + '"] option').removeAttr('disabled').prop('disabled', false); 
                $('select[data-type="' + param.dataType + '"] option[value="' + param.element.val() + '"]').attr('disabled', 'disabled').prop('disabled', true);   
                $(param.conteneurTag).empty().append(html);
            }
            else
            {
                $(param.conteneurTag).append(html);
                param.element.attr('disabled', 'disabled').prop('disabled', true);
            } 

            exports.select({ option:'deleteTagListener', dataType:param.dataType, methodUpdate:param.methodUpdate });
            page = '1'; // Initialise le numero de page
            exports.majParametre({ dataType:param.dataType }); // Generation du tableau des settings                   
        }
    }                           

    /**
     * Ajout d'un tag TEXTE
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagTexte( element, conteneurTag, classTag, methodUpdate )
    {  
        var html = '<div class="chip mb-1 text-uppercase ' + classTag + '" data-type="' + element.val() + '" data-intitule="' + element.val() + '" data-valeur="' + element.val() + '"><i class="close fa fa-times"></i>&nbsp;' + element.data('name') + element.val() + '</div>';
        $(conteneurTag).empty().append(html); // Suppression et ajout du tag
        page = '1'; // Initialise le numero de page
        exports.text({ option:'deleteTagListener', dataType:dataType, conteneurTag: conteneurTag, methodUpdate:methodUpdate });
        exports.majParametre({ dataType: element.data('type') }); // Generation du tableau des settings
    }  

    /**
     * Ajout d'un tag BOUTON RADIO
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagRadio( element, dataType, conteneurTag, classTag, methodUpdate )
    {  
        if ( element.data('hiddentag') )
            var classHidden = ' ' + element.data('hiddentag') + ' ';
        else
            var classHidden = '';

        var html = '<div class="chip mb-1 text-uppercase ' + classHidden + classTag + '" data-type="' + dataType + '" data-defaut="' + element.data('defaut') + '" data-intitule="' + element.data('intitule') + '" data-valeur="' + element.data('valeur') + '" data-order="' + element.data('order') + '" ><i class="close fa fa-times"></i>&nbsp;' + element.data('intitule') + '</div>';
        $(conteneurTag).empty().append(html);
        page = '1'; // Initialise le numero de page
        exports.majParametre({ dataType:dataType }); // Generation du tableau des settings
        exports.radio({ option:'deleteTagListener', dataType:dataType, conteneurTag:conteneurTag, methodUpdate:methodUpdate });
        exports.recherche({ extendSearch:'no' });
    }

    /**
     * Ajout d'un tag GEOLOCALISATION
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagAutocompleteLocalisation( param )
    {  

        var html = '<div class="chip mb-1 text-uppercase ' + param.classTag + '" data-type="' + param.dataType + '" data-intitule="' + param.name_place + '" data-valeur="' + param.name_place + '">' + param.name_place + '</div>';

        if ( param.critereMultiple==false )
            $(param.conteneurTag).empty().append(html);
        else
            $(param.conteneurTag).append(html);
        
        page = '1'; // Initialise le numero de page
        exports.majParametre({ dataType:param.dataType }); // Generation du tableau des settings
    }      


    /**
     * Ajout d'un tag TAXONOMY
     * 
     * @since    1.0.0
     * @param array param = {
     *                    object element
     *                    string dataType
     *                    string conteneurTag
     *                    string critereMultiple
     *                    string classTag
     *                    string methodUpdate
     *                    }
     */
    function fAjoutTagTaxonomyLink( element, dataType, conteneurTag, critereMultiple, classTag, methodUpdate )
    {  
        var html = '<div class="chip mb-1 text-uppercase ' + classTag + '" data-type="' + element.data('type') + '" data-intitule="' + element.data('intitule') + '" data-valeur="' + element.data('valeur') + '"><i class="close fa fa-times"></i>&nbsp;' + element.data('intitule') + '</div>';
        if ( critereMultiple==false )
            $(conteneurTag).empty().append(html);
        else
            $(conteneurTag).append(html);
        
        page = '1'; // Initialise le numero de page
        exports.taxonomyLink({ option:'deleteTagListener', dataType:dataType, methodUpdate:methodUpdate });
        exports.majParametre({ dataType:element.data('type') }); // Generation du tableau des settings
    }    


    /**
     * Retourne la value d'un variable GET présente dans l'url de la page courante
     * 
     * @since    1.0.0
     * @param string name
     */
    function getURLParameter( name ) 
    {
        return decodeURIComponent((RegExp(name + '=' + '(.+?)(&|$)').exec(location.search) || [, null])[1]);
    }

// ================================================================================================================================================
// Le reste du fichier peux varier en fonction des projet
// ================================================================================================================================================
$( document ).ready(function(){

    // ------------------------
    //  Inscription aux alertes
    if ( $("#alerteForm").length )
    {
        $("#alerteForm").validate({
            rules: {
                nomAlerte: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true
                }
            },
            messages: {
                email: {
                    required: "Saisissez votre adresse e-mail.",
                    email: "Veuillez saisir une adresse e-mail valide."
                },
                nomAlerte: {
                    required: "Le nom de l'alerte est obligatoire."
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;
                console.dir(errorMessage);
                if ( $('.notification-error').hasClass('hidden') )
                    $('.notification-error').removeClass('hidden');

                if ( !$('.notification-error').hasClass('hidden') )
                {
                    if ( $('.notification-error').find('#' + error[0].id).length == 0)
                        $('.notification-error').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
                }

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

                if ( !$('.notification-error').hasClass('hidden') )
                {
                    if ( $('.notification-error').find('#' + element[0].id).length )
                        $('.notification-error').find('#' + element[0].id).remove();
                }

                if ( $('.notification-error').find('li').length == 0 )
                    $('.notification-error').addClass('hidden');    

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
            submitHandler: function(form){
                $(form).ajaxSubmit({
                    url: $(this).attr('action'),
                    type: $(this).attr('method'),
                    dataType: 'json',
                    error: function(){
                        $('#alerteForm button[type="submit"]').empty().append('<i class="fa fa-check"></i>');
                        $('.messageAlerte').empty().append('<blockquote class="blockquote bq-danger"><p class="bq-title">Une erreur est survenue.</p><p>L\'enregistrement de votre alerte ne s\'est pas déroulé correctement si l\'erreur persiste, signaler ce disfonctionnement au responsable du site.</p></blockquote>');
                    },
                    beforeSubmit:function(formData, jqForm, options) {
                        $('.messageAlerte').empty();
                        $('button[type="submit"]', jqForm).empty().append('<i class="fa fa-refresh fa-spin"></i>');
                    },
                    success: function(data, statusText, xhr, $form) { 
                        $('button[type="submit"]', $form).empty().append('<i class="fa fa-check"></i>');
                        
                        if ( data['codeRetour'] )
                        {
                            // L'alerte a ete enregistree
                            $('.messageAlerte').empty().append(data['message']);
                            $('#nomAlerte').val('');
                            $('#email').val('');
                        }
                        else
                        {   
                            // L'alerte n'a pas etre enregistree pour deux raisons possibles
                            // -> Une erreur sur l'enregistrement
                            // -> L'alerte existe deja
                            $('.messageAlerte').empty().append(data['message']);
                        }
                    }
                });
                return false;
            }
        });
    }     
});

}).call(this);