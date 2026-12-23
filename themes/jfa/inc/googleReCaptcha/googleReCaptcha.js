var CaptchaCallback = function() {
    $('.g-recaptcha').each(function(index, el) {
        grecaptcha.render(el, {'sitekey' : '6LcBmEUUAAAAAIuwdbOranqhiZjLDPnWJXcnw8HR'}); //6LeN2hQUAAAAANijylzL_I1xDkdDxwoSu13
    });
};

jQuery(document).ready(function() { 

    // Gestion anti robot du formulaire 
    window.onload = function() {

        var recaptcha = '';
        if ( document.forms["sendMessageRating"] != undefined )
            recaptcha = document.forms["sendMessageRating"]["g-recaptcha-response"];
        if ( document.forms["formContact"] != undefined )
            recaptcha = document.forms["formContact"]["g-recaptcha-response"];
        if ( document.forms["sendComment"] != undefined )
            recaptcha = document.forms["sendComment"]["g-recaptcha-response"];

        if ( recaptcha != '' && recaptcha != undefined )
        {
            recaptcha.required = true;
            recaptcha.oninvalid = function(e) {
                jQuery('.g-recaptcha').addClass('invalid');
                alert("Veuillez compléter le captcha");
            }
        }
    }
});