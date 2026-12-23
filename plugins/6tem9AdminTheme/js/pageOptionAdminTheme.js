jQuery(document).ready(function() {

	// Ajout d'une image
	jQuery('.uploadButton').click(function() {

	    var send_attachment_bkp = wp.media.editor.send.attachment;
	    var id = jQuery(this).parent('.containerOption').attr('id');

	    wp.media.editor.send.attachment = function(props, attachment) {

	    	// Retour de l'url dans les champs du formulaire
	    	jQuery('#'+id).find('.mediaImage').attr('src', attachment.url);
            jQuery('#'+id).find('.mediaImage').show();
	    	jQuery('#'+id).find('.mediaUrl').val(attachment.url);
            jQuery('#'+id).find('.removeLink').show();

	    	// Previsualisation immediate du logo dans le preheader
	    	if(id == 'optionLogo')
            {
		    	jQuery('#preHeader img').attr('src', attachment.url);
                jQuery('#preHeader img').show();
            }
		    else if (id == 'optionFavicon')
            {
                jQuery('#favicon').attr('href', attachment.url);
                jQuery('#'+id).find('.uploadButton').css('padding-left','0');
                jQuery('#'+id).find('.mediaImage').attr('src', attachment.url);
                jQuery('#'+id).find('.mediaImage').show();
            }

	        wp.media.editor.send.attachment = send_attachment_bkp;
	    }

	    wp.media.editor.open();

	    return false;       
	});

	// Ajout de la couleur de fond
	var optionColorPickerBackground = {
    	change: function(event, ui){
    		// Previsualisation immediate du fond du preheader
    		jQuery('#preHeader').css("background",ui.color);
    	}
	};

	jQuery('#optionHeaderColor .colorButton').wpColorPicker(optionColorPickerBackground);

	// Ajout de la couleur de texte du slogan
	var optionColorPickerSloganTextColor = {
    	change: function(event, ui){
    		// Previsualisation immediate du fond du preheader
    		jQuery('#slogan').css("color",ui.color);
    	}
	};

	jQuery('#optionSloganColor .colorButton').wpColorPicker(optionColorPickerSloganTextColor);

	// Choisir de cacher le header cache l'option du slogan
	jQuery('#optionAdminThemeHeader').change(function(){
        if(jQuery(this).prop('checked'))
        {
        	jQuery('#optionSloganShow').parent().parent().show();
        	jQuery('#optionSloganColor').parent().parent().show();
        	jQuery('body.wp-admin').css('padding-top','60px');
        	jQuery('#slogan').css("color",jQuery('#optionSloganColor .colorButton').val());
            jQuery("#preHeader").prependTo("#wpadminbar");
            jQuery('#preHeader').css("background",jQuery('#optionHeaderColor .colorButton').val());
            jQuery("#wpadminbar").css('padding-top','0');
            jQuery("#wpadminbar").css('height','auto');
            jQuery("#preHeader").show();
        }
        else
        {
        	jQuery('#optionSloganShow').parent().parent().hide();
        	jQuery('#optionSloganColor').parent().parent().hide();
        	jQuery('#preHeader').hide();
        	jQuery('body.wp-admin').css('padding-top','0');
            jQuery('#wpadminbar').css('padding-top','0');
        	jQuery('#wpadminbar').css('top','0');
        }
    });

	// Choisir de cacher le slogan cache aussi l'option de couleur
	jQuery('#optionAdminThemeSlogan').change(function(){
        if(jQuery(this).prop('checked'))
        {
        	jQuery('#optionSloganColor').parent().parent().show();
        	jQuery('#slogan').show();
        }
        else
        {
        	jQuery('#optionSloganColor').parent().parent().hide();
        	jQuery('#slogan').hide();
        }
    }).change();

    // Identifie le post type selectionne pour lui attribuer un icone
    jQuery('.buttonChoseIconPostType').click(function() {
    	var postTypeSelectionne = jQuery(this).attr('data-posttype');
    	jQuery("#idIconsDialog").attr('data-posttype',postTypeSelectionne) ;
    });

    // Supprimer l'image ou le logo
    jQuery('.removeLink').click(function() {
        var optionParent = jQuery(this).parents('.containerOption');
        optionParent.find('.mediaImage').hide();
        optionParent.find('.mediaImage').attr('src', '');
        optionParent.find('.mediaUrl').attr('value','');
        jQuery(this).hide();

        if ( optionParent.attr('id') == 'optionLogo' )
        {
            jQuery('#preHeader img').attr('src', '');
            jQuery('#preHeader img').hide();
        }
        else if ( optionParent.attr('id') == 'optionFavicon' )
        {
            jQuery('#favicon').attr('href', '#');
            optionParent.find('.uploadButton').css('padding-left','10px');
        }
    });
    

});  