function getURLParameter( name, defautValue )
{
    var anURIComponent = decodeURIComponent((RegExp(name + '=' + '(.+?)(&|$)').exec(location.search) || [, defautValue])[1]);
    return ((anURIComponent[0] == "&") ? defautValue : anURIComponent);
}

// Variable js pour le moteur de recherche  
var tagPostType = new Array( new Array(searchEngineParams.post_type, searchEngineParams.intitule) );    
var typeRecherche = 'postType';

var tagStartEventTimestamp = new Array();
var tagDepartment = new Array();
var tagCountry = new Array();

var page = searchEngineParams.page;
var urlTemplateWordpress = searchEngineParams.template_directory_uri;
var posts_per_page = searchEngineParams.posts_per_page;

(function($)
{
	$(document).ready(function(){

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
	            {
	                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
	                nomPostmeta : 'country', // Nom de la postmeta 
	                valeurRecherche : tagCountry, // Tableau contenant la ou les valeurs recherchees
	                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
	                operateur : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
	                intituleRecherche : ' - Pays : ', // Texte utilise pour le title de la page
	                nomVariableGet : 'ctry' // Nom de la variable passee en GET pour l'url de la page
	            },
	            {
	                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
	                nomPostmeta : 'department', // Nom de la postmeta 
	                valeurRecherche : tagDepartment, // Tableau contenant la ou les valeurs recherchees
	                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
	                operateur : '=', // Defini le type de recherche SQL a appliquer. REGEX ou LIKE (LIKE est la reccherche par defaut)
	                intituleRecherche : ' - ', // Texte utilise pour le title de la page
	                nomVariableGet : 'dpm' // Nom de la variable passee en GET pour l'url de la page
	            },
	            {
	                type : 'postmeta', // taxonomie, rechercheLibre, postmeta, auteur, role, postType
	                nomPostmeta : 'startEventTimestamp', // Nom de la postmeta 
	                valeurRecherche : tagStartEventTimestamp, // Tableau contenant la ou les valeurs recherchees
	                typeRecherche : 'startEvent',
	                valeurUnique : true, // Si le contenu possede une seule valeur possible : true. Sinon renseigner la valeur false 
	                intituleRecherche : ' - ', // Texte utilise pour le title de la page
	                nomVariableGet : 'start' // Nom de la variable passee en GET pour l'url de la page
	            },
	        ],
	        relationTaxonomie : 'AND', // AND ou OR
	        relationPostmeta : 'AND', // AND ou OR
	        posts_per_page : searchEngineParams.posts_per_page,
	        order : 'ASC',
	        orderby : 'meta_value',
	        orderby_meta_key : 'startEventTimestamp', 
	    };

	    // Initialisation du moteur de recherche
	    $('#listeEvenement').search({
	        searchEngineType : 'list',
			request_uri: searchEngineParams.template_directory_uri + '/inc/searchEngine/traitement/' + searchEngineParams.post_type + '.php',
	        titrePageHtml : searchEngineParams.wp_title_clean,
	        urlPage : searchEngineParams.url_page,
	        separateurValeurGet : searchEngineParams.separateurValeurGet,
	        parametreRequete : parametreRequete,
	        containerResult : '#listeEvenement',
    		containerAfterResult : '#pagination',
    		containerTag : '#listTagSearch',
    		completeCallback: function( settings ){
    			// Ecouteur sur la pagination
	            // var documentBody = (($.browser.chrome)||($.browser.safari)) ? document.body : document.documentElement;    
	            $('#pagination').unbind(); // Suppression des ecouteurs presents sur la pagination
	            $('#pagination').on('click', 'a', function(event){
	                event.preventDefault();
	                page = $(this).attr('href');
	                if ( page=='' ) 
	                    page = '1';

	                if ( page != '#' )
	                {
	                    // $(document).animate({scrollTop: $('body').offset().top});
	                    $('#listeEvenement').search.recherche({ typeRetourParametreRequete:'serialize', page:page} );
	                }
					$('html, body').animate({
						scrollTop: $('body').offset().top
					}, 500); 
	            });
	            $('#resultTotal').empty().append(settings.dataSuccess['resultTotal'])
    		},
			noResultsTemplate: function() {
	            html = '';
	              html += '<div class="col-12">';
	               html += '<div class="editor-content">';
	                  html += '<h3 class="display-4">Aucun r&eacute;sultat</h3>';
	                  html += 'Essayez de modifier votre recherche. Voici quelques conseils :';
	                  html += '<ul>';
	                    html += '<li>Changez les filtres</li>';
	                    html += '<li>Elargisser la période de recherche</li>';
	                  html += '</ul>';
	                html += '</div>';
	              html += '</div>';
	            return html;
	    	},
	    });
        

	    // Parametre pour la requete de recherche
	    $('#listeEvenement').search.majParametre({ dataType:'tagStartEventTimestamp' });                 
		$('#listeEvenement').search.majParametre({ dataType:'tagDepartment' });
		$('#listeEvenement').search.majParametre({ dataType:'tagCountry' });

		$('#listeEvenement').search.date({ option:'init', classTag:'blue-grey text-white', critereMultiple:false, dataType:'tagStartEventTimestamp', conteneurTag:'#tagStartEventTimestamp', text:'&Agrave; partir du ', methodUpdate:'onSubmit' })
		$('#listeEvenement').search.select({ option:'init', classTag:'blue-grey text-white', critereMultiple:false, dataType:'tagDepartment', conteneurTag:'#tagDepartment', methodUpdate:'onSubmit' });
		$('#listeEvenement').search.select({ option:'init', classTag:'blue-grey text-white', critereMultiple:false, dataType:'tagCountry', conteneurTag:'#tagCountry', methodUpdate:'onSubmit' });

		$('#listeEvenement').search.select({ option:'deleteTagListener', dataType:'tagDepartment' });
		$('#listeEvenement').search.select({ option:'deleteTagListener', dataType:'tagCountry' });
		
		$('#listeEvenement').search.onSubmit({ option:'init', submitElement:'#filtresValidation', formElement:'#filtres', resetElement:'#filtresReset' });

	    // On lance la recherche
	    $('#listeEvenement').search.recherche();     

	});


	// Comportement spécial du moteur de recherche
	// Gestion de l'affichage des départements en fonction du choix du pays
	$('#country').change(function(event) {
		/* Act on the event */
		if ( $(this).val()=='france' )
		{
			$('#department').removeAttr('disabled').prop('disabled', false);
		}
		else if ( ($('#country').val()!='france' && $('#country').val()!=null) )
		{
			$('#department').attr('disabled', 'disabled');
			$('#department option').removeAttr('disabled').removeAttr('selected').prop('selected', false).prop('disabled', false);
			$('#tagDepartment').find('.chip').remove();
			$('#listeEvenement').search.majParametre({ dataType:'tagDepartment' });
		}

		// Réinitialise le select MDB
        $('#department').material_select('destroy');
        $('#department').material_select();
	});

})(jQuery);