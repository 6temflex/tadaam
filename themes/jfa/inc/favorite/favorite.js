function fActionFavorite()
{
    $('.btnFavoris').unbind();
		
	$(document).on("click", ".btnFavoris", function() { 
		// event.preventDefault();
		var elementCourant = $(this);
		$.ajax({
			url : ajaxObjectFavorite.url, 
			method : 'POST', 
			dataType: 'json',
			data : {
				action: ajaxObjectFavorite.action,
				idItem : $(this).data('id'),
				metaKey : $(this).data('metakey'),
				favoriteaction : $(this).attr('data-favoriteaction'),
				nonce : ajaxObjectFavorite.nonce,
			},
			beforeSend : function ( jqXHR, settings) {
				elementCourant.css('opacity', '0.5');

			},
			success : function( data, textStatus, jqXHR ) { 
				// console.log( 'AJAX : ', textStatus, jqXHR, jqXHR.getAllResponseHeaders() );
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

				if ( data['codeRetour'] )
				{
					elementCourant.toggleClass('favorite');
					elementCourant.attr('data-favoriteaction', data['status']);
					elementCourant.attr('data-original-title', data['data-original-title']); // Tooltip title
					elementCourant.css('opacity', '1');
					if ( elementCourant.hasClass('btn-block') )
					{
						if ( data['status'] == 'disable' )
							elementCourant.html('<i class="fa fa-heart"></i> Retirer de mes coups de c&oelig;ur');
						else if ( data['status'] == 'enable' )
							elementCourant.html('<i class="fa fa-heart"></i> Ajouter dans mes coups de c&oelig;ur');
					}

                    toastr.info(data['message']);
				}
				else
				{
                    toastr.error(data['message']);
				}
			},
			error : function(  jqXHR, textStatus, errorThrown ) { 
				console.log( 'AJAX ', jqXHR.getAllResponseHeaders(), textStatus, errorThrown );
			}
		});
	});		
}
$(document).ready(function(){

	/**
	 * Suppression d'un favori  Confirmation  / Annulation
	 *
	 * @since    1.0.0
	 */
	$('.remove-favorite').click( function() {

	    var idFavorite = $(this).attr('data-id');
	    var metakey = $(this).attr('data-metakey');
	    var title = $(this).attr('data-title');

	    $(this).parents('td.options span#actionFavoriteAdmin').addClass('hidden');
	    $(this).parents('td.options').append('<p class="confirm-remove-favorite">Confirmer<br><span data-id="' + idFavorite + '" data-metakey="' + metakey +'" data-favoriteaction="disable" class="remove-favorite-true btnFavoris text-danger">Oui</span> - <span class="cancel-remove-favorite text-muted">Non</span></p>');
	});

	$(document).on("click", ".remove-favorite-true", function() { 
	    var count = $(this).parents('table').attr('data-count');
	    var parentTable = $(this).parents('table');
	    parentTable.attr('data-count', parseInt(count)-1);
	    $(this).parents('tr').remove();

	    // Remove all the card if there is no favorites in it
	    if ( parseInt(count)-1 == 0 )
	    {
	        // If there is no favorite at all (we are deleting the last card), we show a message
	        if ( parentTable.parents('.content').find('.card').length == 1 )
	            $('.container .content').append('<p>Vous n’avez aucune annonce ajoutée dans vos coups de c&oelig;ur. Pour en ajouter, n’hésitez pas à consulter les annonces.</p>');

	        parentTable.parents('.card').remove();
	    }

	});

	$(document).on("click", ".cancel-remove-favorite", function() { 
	    $(this).parents('tr').find('td.options span#actionFavoriteAdmin').removeClass('hidden');
	    $(this).parents('tr').find('td.options .confirm-remove-favorite').remove();
	});

});
