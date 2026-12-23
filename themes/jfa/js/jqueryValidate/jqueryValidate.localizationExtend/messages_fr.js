(function( factory ) {
	if ( typeof define === "function" && define.amd ) {
		define( ["jquery", "../jquery.validate"], factory );
	} else {
		factory( jQuery );
	}
}(function( $ ) {
		/* ================================================================================
		* Translated default messages for the jQuery validation plugin.
		* Locale: FR (French; français)
		*/
		$.extend($.validator.messages, {
		    emailExist: "Cette adresse e-mail est déjà utilisée",
		    emailDontExist: "Il n'existe pas de compte avec cette adresse e-mail",
		    email: "Veuillez fournir un e-mail valide",
		    email2: "Veuillez fournir un e-mail valide"
		});

}));