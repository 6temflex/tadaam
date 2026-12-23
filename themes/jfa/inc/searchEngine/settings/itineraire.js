function getURLParameter( name, defautValue )
{
    var anURIComponent = decodeURIComponent((RegExp(name + '=' + '(.+?)(&|$)').exec(location.search) || [, defautValue])[1]);
    return ((anURIComponent[0] == "&") ? defautValue : anURIComponent);
}

var tagCenterMap = getURLParameter('c', searchEngineParams.center_map).replace('(', '').replace(')', '').replace('+', ' ');
var tagBoundsMap = getURLParameter('b', searchEngineParams.ne_lat+','+searchEngineParams.ne_lng+','+searchEngineParams.sw_lat+','+searchEngineParams.sw_lng+',');
var tagZoomMap = eval( getURLParameter('z', searchEngineParams.zoom_map) );
var extendSearch = getURLParameter('extendSearch', 'no');
var textInputLocalisation = getURLParameter('l', '');
searchEngineParams.page = getURLParameter('pg', 1);

// On recupere les coordonnees de la zone de la map envoyé par $_GET 
// afin de fournir dès que possible la zone de recherche au moteur de recherche dans le cas où la map ne serait pas encore initialisée
var tabTagBoundsMap = tagBoundsMap.split(','); 
var ne_lat = tabTagBoundsMap[0];
var ne_lng = tabTagBoundsMap[1];
var sw_lat = tabTagBoundsMap[2];
var sw_lng = tabTagBoundsMap[3];


// Variable js pour le moteur de recherche  
var tagPostType = new Array( new Array(searchEngineParams.post_type, searchEngineParams.intitule) );    
var typeRecherche = 'postType'; 

//var tagTaxonomieSurfacePartagee = new Array();
var tagTaxonomieEtatEquipement = new Array();
var tagTaxonomieDomaine = new Array();


//var tagTaxonomieConditionPartage = new Array();
//var tagParking = new Array();
//var tagAbriJardin = new Array();
//var tagOutils = new Array();
//var tagPointEau = new Array();
var tagLocalisation     = new Array();
var tagOuvertDimanche   = new Array();
var tagLangueEN         = new Array();
var tagLangueES         = new Array();




var urlTemplateWordpress = searchEngineParams.template_directory_uri;

// Gestion de la map
var mapGoogle;

// Nom des variables déclarées précédement et des ID des inputs
var locationElement = 'tagBoundsMap';
var zoomElement = 'tagZoomMap';
var centerElement = 'tagCenterMap';  

(function($)
{
    jQuery(document).ready(function(){

    // ================================================================================================================================================
    // Moteur de recherche
    
    // Definir le type de contenu s'il n'est pas gere dans le formulaire de recherche, sinon commente la ligne suivante, 
    // Le second parametre est utilise dans le title de la page

    // Parametres pour la recherche
    var parametreRequete = {
        typeRecherche : 'postType', // postType | user
        debutTitrePage : '', // Debut du titre de la page
        critere : [
            { 
                type : 'postType', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                valeurRecherche : tagPostType,
                intituleRecherche : '', // Texte utilise pour le title de la page
                nomVariableGet : 'pt' // Nom de la variable passee en GET pour l'url de la page
            },
           /* {
                type : 'taxonomie', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                valeurRecherche : tagTaxonomieSurfacePartagee,
                typeRecherche : 'term_id', // Sur quel champ de la taxonomie la recherche doit se faire
                nomTaxonomie : 'surface-partagee', // slugId de la taxonomie concernee
                intituleRecherche : ' - Surface partagée : ', // Texte utilise pour le title de la page
                nomVariableGet : 'tsp' // Nom de la variable passee en GET pour l'url de la page
            },*/
            // {
            //     type : 'taxonomie', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
            //     valeurRecherche : tagTaxonomieDomaine,
            //     typeRecherche : 'term_id', // Sur quel champ de la taxonomie la recherche doit se faire
            //     nomTaxonomie : 'competence', // slugId de la taxonomie concernee
            //     intituleRecherche : ' - Competence : ', // Texte utilise pour le title de la page
            //     nomVariableGet : 'ttd' // Nom de la variable passee en GET pour l'url de la page
            // },  
            /*{
                type : 'taxonomie', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                valeurRecherche : tagTaxonomieEtatEquipement,
                typeRecherche : 'term_id', // Sur quel champ de la taxonomie la recherche doit se faire
                nomTaxonomie : 'etat-equipement', // slugId de la taxonomie concernee
                intituleRecherche : ' - etat equipement : ', // Texte utilise pour le title de la page
                nomVariableGet : 'tee' // Nom de la variable passee en GET pour l'url de la page
            },*/
          
            /*{
                type : 'taxonomie', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                valeurRecherche : tagTaxonomieConditionPartage,
                typeRecherche : 'term_id', // Sur quel champ de la taxonomie la recherche doit se faire
                nomTaxonomie : 'condition-partage', // slugId de la taxonomie concernee
                intituleRecherche : ' - Condition de partage : ', // Texte utilise pour le title de la page
                nomVariableGet : 'tcp' // Nom de la variable passee en GET pour l'url de la page
            },*/
            /*{
                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                nomPostmeta : 'parking', // Nom de la postmeta 
                valeurRecherche : tagParking, // Tableau contenant la ou les valeurs recherchees
                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
                typeRecherche : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
                intituleRecherche : ' - ', // Texte utilise pour le title de la page
                nomVariableGet : 'adp' // Nom de la variable passee en GET pour l'url de la page
            },*/
            /*{
                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                nomPostmeta : 'abriJardin', // Nom de la postmeta 
                valeurRecherche : tagAbriJardin, // Tableau contenant la ou les valeurs recherchees
                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
                typeRecherche : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
                intituleRecherche : ' - ', // Texte utilise pour le title de la page
                nomVariableGet : 'adaj' // Nom de la variable passee en GET pour l'url de la page
            },*/
            /*{
                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                nomPostmeta : 'outils', // Nom de la postmeta 
                valeurRecherche : tagOutils, // Tableau contenant la ou les valeurs recherchees
                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
                typeRecherche : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
                intituleRecherche : ' - ', // Texte utilise pour le title de la page
                nomVariableGet : 'ado' // Nom de la variable passee en GET pour l'url de la page
            },
            {
                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                nomPostmeta : 'ouvertDimanche', // Nom de la postmeta 
                valeurRecherche : tagOuvertDimanche, // Tableau contenant la ou les valeurs recherchees
                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
                typeRecherche : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
                intituleRecherche : ' - ', // Texte utilise pour le title de la page
                nomVariableGet : 'tagOD' // Nom de la variable passee en GET pour l'url de la page
            },
            {
                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                nomPostmeta : 'langueEN', // Nom de la postmeta 
                valeurRecherche : tagLangueEN, // Tableau contenant la ou les valeurs recherchees
                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
                typeRecherche : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
                intituleRecherche : ' - ', // Texte utilise pour le title de la page
                nomVariableGet : 'tagLEN' // Nom de la variable passee en GET pour l'url de la page
            },
            {
                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                nomPostmeta : 'langueES', // Nom de la postmeta 
                valeurRecherche : tagLangueES, // Tableau contenant la ou les valeurs recherchees
                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
                typeRecherche : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
                intituleRecherche : ' - ', // Texte utilise pour le title de la page
                nomVariableGet : 'tagLES' // Nom de la variable passee en GET pour l'url de la page
            },*/            
            /*{
                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                nomPostmeta : 'pointEau', // Nom de la postmeta 
                valeurRecherche : tagPointEau, // Tableau contenant la ou les valeurs recherchees
                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
                typeRecherche : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
                intituleRecherche : ' - ', // Texte utilise pour le title de la page
                nomVariableGet : 'adpe' // Nom de la variable passee en GET pour l'url de la page
            },*/
            {
                type : 'localisation', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
                valeurRecherche : tagLocalisation, // Tableau contenant la ou les valeurs recherchees
                intituleRecherche : ' - ', // Texte utilise pour le title de la page
                nomVariableGet : 'l' // Nom de la variable passee en GET pour l'url de la page
            }
        ],
        relationTaxonomie : 'OR', // AND ou OR
        relationPostmeta : 'AND', // AND ou OR
        posts_per_page : searchEngineParams.posts_per_page,
        orderby : "rand",//'image1',//'rand',//'modified',
        order   : 'ASC',
        //orderby_meta_key : 'ville',
    };

    // Creation de la map
    $(".birdseye-map").birdseye({
        response_json_key: 'annonces',
        posts_per_page: searchEngineParams.posts_per_page,
        request_uri: searchEngineParams.template_directory_uri + "/inc/searchEngine/traitement/" + searchEngineParams.post_type + ".php",
        response_params_latlng: function( result ) {
            return [result.lat, result.lng];
        },
        /*icon: function( result ) {
            return result.icon;
        }, 
        iconOver: function( result ) {
            return result.iconOver;
        } ,*/        
        icon: searchEngineParams.template_directory_uri + "/img/marker/markerFRP2i.png",
        iconOver: searchEngineParams.template_directory_uri + "/img/marker/markerFRP2iRoll.png",        
        results_el: $('#listeAnnonce'),
        pagination_el: $('.paginationAnnonce'),
        pagination_light_el: $('.paginationLight'),
        location_el: $('#'+locationElement),
        zoom_el: $('#'+zoomElement),
        center_el: $('#'+centerElement),
        initial_zoom: tagZoomMap,
        initial_coordinates: tagCenterMap,
        ne_lat: ne_lat,
        ne_lng: ne_lng,
        sw_lat: sw_lat,
        sw_lng: sw_lng,
        results_template_before: function( key, result ) {
            if ( key%2==0 && key!=0 )
                return '<div class="clear"></div>';
            else 
                return '';
        },
        results_template: function( key, result ) {
            return result.html;
        },
        no_results_template: function() {
            html = '';
            html += '<div class="col-12">';
                html += '<div class="editor-content">';
                    html += '<h3 class="display-4">Aucun r&eacute;sultat</h3>';
                    html += 'Essayez de modifier votre recherche. Voici quelques conseils :';
                    html += '<ul>';
                        html += '<li>Changez les filtres</li>';
                        html += '<li>Effectuez un zoom arri&egrave;re sur la carte</li>';
                        html += '<li>Rechercher une ville, une adresse ou un point de rep&egrave;re sp&eacute;cifique</li>';
                    html += '</ul>';
                html += '</div>';
            html += '</div>';
            return html;
        },

        // A function that returns HTML for the pagination controls.
        pagination_template: function(pagination) {
          if ( pagination.total_pages > 1 )
          {
            var str;
            str = '<div class="row">';
                str += '<div class="col-md-12">';
                    str += '<p class="small text-muted">' + (pagination.count === 0 ? '0' : (pagination.page - 1) * pagination.per_page + 1) + '-' + ((pagination.page * pagination.per_page) > pagination.count ? pagination.count : pagination.page * pagination.per_page) + ' sur ' + pagination.count + searchEngineParams.texte_pagination + '</p>';
                    str += '<nav>';
                        str += pagination.html;
                    str += '</nav>';
                str += '</div>';
            str += '</div>';

            return str;
          }
          else
          {
            return '';
          }
        },
        pagination_template_light: function(pagination) {
            if ( pagination.total_pages > 1 )
            {
                var str;
                str = '<p class="small text-muted m-0">' + (pagination.count === 0 ? '0' : (pagination.page - 1) * pagination.per_page + 1) + '-' + ((pagination.page * pagination.per_page) > pagination.count ? pagination.count : pagination.page * pagination.per_page) + ' sur ' + pagination.count + searchEngineParams.texte_pagination + '</p>';
                return str;
            }
            else
            {
                return '';
            }           
        },
        processComplete : function(){         
            //fActionFavorite();
            $('[data-toggle="tooltip"]').tooltip();
                        $('#collapseSearch').collapse('hide');
            $('.container-liste').search.historique();
            $('.container-liste').animate({ scrollTop: $('.container-liste').offset().top - 150 }, 1000);
        }

    });

    // if (!!navigator.geolocation) 
    // {        
    //     navigator.geolocation.getCurrentPosition(function(position) {
    //         var geolocate = new google.maps.LatLng(position.coords.latitude, position.coords.longitude);
    //         map.setCenter(geolocate);
    //     });
    // } 

    var paramsBirdseye = new Array();

    // Initialisation du moteur de recherche
    $('.container-liste').search({
        searchEngineType : 'map',
        titrePageHtml : searchEngineParams.wp_title_clean,
        urlPage : searchEngineParams.url_page,
        separateurValeurGet : searchEngineParams.separateurValeurGet,
        locationElement: locationElement,
        zoomElement: zoomElement,
        centerElement: centerElement,        
        callSuccessResult : function(data){ return true; },
        callSuccessNoResult : function(data){ return true; },
        parametreRequete : parametreRequete,
        textInputLocalisation : textInputLocalisation
    });

    // --------------------------------------------------------------
    // Parametre pour la requete de recherche
    // --------------------------------------------------------------
   // $('.container-liste').search.majParametre({ dataType:'tagTaxonomieSurfacePartagee' }); // Generation du tableau des parametres                   
    //$('.container-liste').search.majParametre({ dataType:'tagTaxonomieEtatEquipement' }); // Generation du tableau des parametres                   
    //$('.container-liste').search.majParametre({ dataType:'tagTaxonomieDomaine' }); // Generation du tableau des parametres                   
    //$('.container-liste').search.majParametre({ dataType:'orderby' }); // Generation du tableau des parametres                   

    //$('.container-liste').search.majParametre({ dataType:'tagTaxonomieConditionPartage' }); // Generation du tableau des parametres 
    //$('.container-liste').search.majParametre({ dataType:'tagParking' });
    //$('.container-liste').search.majParametre({ dataType:'tagAbriJardin' });
    //$('.container-liste').search.majParametre({ dataType:'tagOutils' });
    //$('.container-liste').search.majParametre({ dataType:'tagOuvertDimanche' });
    //$('.container-liste').search.majParametre({ dataType:'tagLangueEN' });
    //$('.container-liste').search.majParametre({ dataType:'tagLangueES' });
    
    //$('.container-liste').search.majParametre({ dataType:'tagPointEau' });
    //$('.container-liste').search.majParametre({ dataType:'tagLocalisation' });

    // --------------------------------------------------------------
    // Initialisation du comportement des champs du formulaire de recherche
    // --------------------------------------------------------------
    //$('.container-liste').search.select({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagTaxonomieSurfacePartagee', conteneurTag:'#tagTaxonomieSurfacePartagee', methodUpdate:'onSubmit' }); // Champ Acteur
    //$('.container-liste').search.select({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagTaxonomieEtatEquipement', conteneurTag:'#tagTaxonomieEtatEquipement', methodUpdate:'onSubmit' }); // Champ Acteur
    //$('.container-liste').search.select({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagTaxonomieDomaine', conteneurTag:'#tagTaxonomieDomaine', methodUpdate:'onSubmit' }); // Champ Acteur
   // $('.container-liste').search.taxonomyLink({ option:'init', classTag:'frp2icolorbg text-white', critereMultiple:true, dataType:'tagTaxonomieDomaine', conteneurTag:'#tagTaxonomieDomaine', methodUpdate:'onChange' }); // Champ Acteur

    //$('.container-liste').search.checkbox({ option:'init', classTag:'light-green text-white', critereMultiple:true, dataType:'tagTaxonomieConditionPartage', conteneurTag:'#tagTaxonomieConditionPartage', methodUpdate:'onSubmit' }); // Champ Taxonomie
    //$('.container-liste').search.checkbox({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagParking', conteneurTag:'#tagParking', methodUpdate:'onSubmit' });
    //$('.container-liste').search.checkbox({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagAbriJardin', conteneurTag:'#tagAbriJardin', methodUpdate:'onSubmit' });
    //$('.container-liste').search.checkbox({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagOutils', conteneurTag:'#tagOutils', methodUpdate:'onSubmit' });
    //$('.container-liste').search.checkbox({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagOuvertDimanche', conteneurTag:'#tagOuvertDimanche', methodUpdate:'onSubmit' });
    //$('.container-liste').search.checkbox({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagPointEau', conteneurTag:'#tagPointEau', methodUpdate:'onSubmit' });
    //$('.container-liste').search.checkbox({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagLangueEN', conteneurTag:'#tagLangueEN', methodUpdate:'onSubmit' });
    //$('.container-liste').search.checkbox({ option:'init', classTag:'light-green text-white', critereMultiple:false, dataType:'tagLangueES', conteneurTag:'#tagLangueES', methodUpdate:'onSubmit' });
    
    // --------------------------------------------------------------
    // A ne pas toucher
    // --------------------------------------------------------------
    $('.container-liste').search.autocompleteLocalisation({ option:'init', classTag:' frp2icolorbg text-white', critereMultiple:false, dataType:'tagLocalisation', conteneurTag:'#tagLocalisation', value:textInputLocalisation, elementID:'searchPlace' });    
    $('.container-liste').search.onSubmit({ option:'init', submitElement:'#filtresValidation', formElement:'#filtres', resetElement:'#filtresReset' });
    $('.container-liste').search.initMap();

    // --------------------------------------------------------------
    // Ecouteur de suppression des tags
    // --------------------------------------------------------------
    //$('.container-liste').search.select({ option:'deleteTagListener', dataType:'tagTaxonomieSurfacePartagee' });
    //$('.container-liste').search.select({ option:'deleteTagListener', dataType:'tagTaxonomieEtatEquipement' });
    //$('.container-liste').search.select({ option:'deleteTagListener', dataType:'tagTaxonomieDomaine' });
   // $('.container-liste').search.taxonomyLink({ option:'deleteTagListener', dataType:'tagTaxonomieDomaine', methodUpdate:'onChange' });

    //$('.container-liste').search.checkbox({ option:'deleteTagListener', dataType:'tagTaxonomieConditionPartage' });
    //$('.container-liste').search.checkbox({ option:'deleteTagListener', dataType:'tagParking' });
    //$('.container-liste').search.checkbox({ option:'deleteTagListener', dataType:'tagAbriJardin' });
    //$('.container-liste').search.checkbox({ option:'deleteTagListener', dataType:'tagOutils' });
    // $('.container-liste').search.checkbox({ option:'deleteTagListener', dataType:'tagOuvertDimanche' });
    // $('.container-liste').search.checkbox({ option:'deleteTagListener', dataType:'tagLangueEN' });
    // $('.container-liste').search.checkbox({ option:'deleteTagListener', dataType:'tagLangueES' });
    
    //$('.container-liste').search.checkbox({ option:'deleteTagListener', dataType:'tagPointEau' });

    $('.container-liste').search.recherche({ typeRetourParametreRequete:'serialize', page:searchEngineParams.page, extendSearch:extendSearch });
    // FIN : Moteur de recherche
    // ================================================================================================================================================
    });   

})(jQuery);  