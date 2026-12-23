<div class="pt-2 pb-2  bb-1 graystar-back">
	<div class=" widget-list pt-1 pb-1">
	  	<div class="row m-0 p-0 px-1">
		  	<div class="col-lg-8 col-md-8 col-sm-12 col-12 pb-1 pt-1 rgba-white-light ">
		  		<div class="row">	
		  			<div class="col-12 px-2 pt-3">
		  				<h2 class="display-4 text-center mb-2 wow fadeIn frp2icolor-text">Notre <b>méthode</b></h2>
								<?php

								$postRejoindre = get_posts(array(
								            'name' => 'notre-methode',
								            'posts_per_page' => 1,
								            
								    ));

								?>		  				
			  			<p><?php echo fDebutTexte(150,get_post_field('post_content', 349789) ,1); ?></p>
			  			
		  			</div>
		  		</div>



<div class="row">
	<div class="col-12 px-2 pt-3">
		<h2 class="display-4 text-center mb-2 wow fadeIn frp2icolor-text">Nos <b>formules</b></h2>
	</div>

	<!-- Card deck -->
<div class="card-deck  px-4">

  <!-- Card -->
  <div class="card mb-4">

    <!--Card image-->
    <div class="view overlay">
      <img class="card-img-top" src="https://www.lecomptoirdietetique.fr/wp-content/uploads/2020/01/formule-liberté-1.jpg" alt="Formule liberté">
      <a href="#!">
        <div class="mask rgba-white-slight"></div>
      </a>
    </div>

    <!--Card content-->
    <div class="card-body">

      <!--Title-->
      <h4 class="card-title">Offre liberté</h4><hr>
      <!--Text-->
      <p class="card-text">
          <ul>
              <li>Sans abonnement</li>
              <li>Consultation : 33€</li>
              <li>Prix public</li>
          </ul>
      </p>
      <!-- Provides extra visual weight and identifies the primary action in a set of buttons -->
      <!-- <button type="button" class="btn btn-yellow btn-md">Nous contacter</button> -->

    </div>

  </div>
  <!-- Card -->

  <!-- Card -->
  <div class="card mb-4">

    <!--Card image-->
    <div class="view overlay">
      <img class="card-img-top" src="https://www.lecomptoirdietetique.fr/wp-content/uploads/2020/01/formule-privilege-1.jpg" alt="Formule privilège">
      <a href="#!">
        <div class="mask rgba-white-slight"></div>
      </a>
    </div>

    <!--Card content-->
    <div class="card-body">

      <!--Title-->
      <h4 class="card-title">Offre privilège</h4><hr>
      <!--Text-->
      <p class="card-text">
          <ul>
              
                            <li>9,90€ pour 30 jours</li>
              <li>Consultation : 22€</li>
              <li>Tarif abonné jusqu'à -30%</li>
          </ul>
      </p>
      <!-- Provides extra visual weight and identifies the primary action in a set of buttons -->
      <!-- <button type="button" class="btn btn-yellow btn-md">Nous contacter</button> -->

    </div>

  </div>
  <!-- Card -->

  

</div>
<!-- Card deck -->
</div>		  			


		  	</div>

		  	<div class="col-lg-4 col-md-4 col-sm-12 col-12  pb-1 pt-0">
		  			

                <section class="form-dark">

                    <div class="card card-image" style="background-image: url('https://mdbootstrap.com/img/Photos/Others/pricing-table%20(7).jpg');">
                        <div class="text-white rgba-stylish-strong py-5 px-5 z-depth-2">

                              <form id="home-contact-form" method="post" action="<?php echo get_template_directory_uri() ;?>/inc/ajaxForm/homeContact.php">

                              <div class="text-center white-text">
                                  <h2 class="white-text mb-4 mt-4 font-weight-bold"><strong><?php _e('Nous contacter','6tem9pcn'); ?></strong></a></h2>
                              </div>


                              <div class="md-form">
                                  <input type="text" id="homename"  name="homename" class="form-control white-text transparent" required>
                                  <label class="white-text" for="homename">Votre nom *</label>
                              </div>

                              <div class="md-form">
                                  <input type="text" id="homemail" name="homemail"  class="form-control white-text" required>
                                  <label class="white-text" for="homemail">Votre mail *</label>
                              </div>


                              <div class="md-form">
                                  <input type="text" id="hometel" name="hometel" class="form-control white-text">
                                  <label class="white-text" for="hometel">Votre téléphone</label>
                              </div>
                              <div class="md-form mb-3">
                                  <textarea type="text" id="homemessage" name="homemessage" rows="2" class="form-control md-textarea white-text" required></textarea>
                                  <label class="white-text"  for="homemessage">Votre message *</label>
                                  
                              </div>
                              <div class="md-form mb-3">
                                  <div class="form-check">
                                      <input type="checkbox" class="form-check-input"  name="checkbox7" id="checkbox7" required>
                                      <label for="checkbox7" class="form-check-label white-text">J'accepte que ces données soient utilisées <a href="#" class="defaultcolorclairtexte font-weight-bold"> pour me recontacter</a> *</label>
                                  </div>
                              </div>
<input type="hidden" name="recaptcha2" id="recaptcha2">

<script src="https://www.google.com/recaptcha/api.js?render=<?php echo _RECAPTCHA_PUBLIC_KEY_; ?>"></script>
<script>
grecaptcha.ready(function () {
  grecaptcha.execute('<?php echo _RECAPTCHA_PUBLIC_KEY_; ?>', { action: 'contact' }).then(function (token) {
    var recaptcha = document.getElementById('recaptcha2');
    recaptcha.value = token;
  });
});
</script>
<input type="hidden" name="js_on2" id="js_on2" value="0" />
<script type="text/javascript">
  var date = new Date(); document.getElementById("js_on2").value = date.getFullYear();
</script>

                              <div class="row d-flex align-items-center">
                                  <div class="text-center mb-3 col-md-12">
                                      <button type="submit" id="homevalidation" name="homevalidation" class=" toggle-disabled btn defaultcolorclairbg btn-block btn-rounded z-depth-1 waves-effect waves-light">Envoyer le message</button>
                                  </div>
                              </div>

                            </form>
                        </div>
                    </div>

                </section>




		  	</div>
		</div>
		

	</div>
</div>


<script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

<script>

(function( $ )
{



  /**
     * Control for contact page
     *
     * @since    1.0.0
     */
     if ( $('#home-contact-form').length )
    {
        // Application de $.validate sur les formulaires
        form = $('#home-contact-form').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                "homemail": {
                    email: true,
                    required: true
                },
                "homename": {
                    required: true
                },
                "homemessage": {
                    required: true
                },
                "checkbox7": {
                    required: true,
                    minlength: 1
                }
            },
            messages: {
                 "homemail": {
                    required: "Le nom est obligatoire."
                },
                "homemail": {
                    required: "L'adresse e-mail est obligatoire."
                },
                "homemessage": {
                    required: "Le message est obligatoire."
                },
                "checkbox7": {
                    required: "Vous devez accepter les conditions."
                }
            },
            errorPlacement: function(error, element){
                var errorMessage = error[0].textContent;
                var idField = element[0].id;

                if ( $('#homenotificationErrorContact').hasClass('hidden') )
                    $('#homenotificationErrorContact').removeClass('hidden');

                if ( !$('#homenotificationErrorContact').hasClass('hidden') )
                {
                    if ( $('#homenotificationErrorContact').find('#' + error[0].id).length == 0)
                        $('#homenotificationErrorContact').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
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

                if ( !$('#homenotificationErrorContact').hasClass('hidden') )
                {
                    if ( $('#homenotificationErrorContact').find('#' + element[0].id).length )
                        $('#homenotificationErrorContact').find('#' + element[0].id).remove();
                }

                if ( $('#homenotificationErrorContact').find('li').length == 0 )
                    $('#homenotificationErrorContact').addClass('hidden'); 
                
                $(element).parent().find('label').removeClass('active');
            },
            invalidHandler: function(form, validator) {

                if (!validator.numberOfInvalids())
                    return;
                
                var elementErreur = $(validator.errorList[0].element);
                var elementErreur = elementErreur.parent().parent();
                $('html, body').animate({
                    scrollTop: $('#homenotificationErrorContact').offset().top-100
                }, 500);                  
            },
            submitHandler: function(form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                        $('#homevalidation').html('Envoyer <i class="fa fa-refresh fa-spin"></i>');
                        $('#homevalidation').attr('disabled', 'disabled');
                        $('#home-contact-form').find('.alert').remove();
                    },
                    success: function(data) {
                                    console.log("submit");

                        $('#homevalidation').html('Envoyer');
                        $('#homevalidation').removeAttr('disabled');
                        //console.log(data);
                        //var retour = JSON.parse(JSON.stringify(data)); 
                        var retour = JSON.parse(data);
                        console.log(retour);
                        // console.log(retour.success);
                        

                        //if ( data == 'true' )
                        //if (retour.score > 0.4 )
                        if (retour.success )
                        {
                            var alert = $('#home-contact-form').prepend('<div class="alert alert-light mt-2 mb-2 p-2">Votre message a &eacute;t&eacute; envoy&eacute;. Nous allons le traiter prochainement et vous recontacter.</div>');
                            $('#homemessage').val('');
                            $('#homename').val('');
                            $('#homemail').val('');
                            $('#hometel').val('');
                            validateForm('#home-contact-form');
                        }
                        else
                            var alert = $('#home-contact-form').prepend('<div class="alert alert-danger mb-2">Il y a une erreur dans votre formulaire, veuillez remplir les champs.</div>');
                        
                        $('html, body').animate({
                            scrollTop: alert.offset().top-100
                        }, 500); 
                    }      
                });
            }
        });
    }


$("#home-contact-form").submit(function(e){
     e.preventDefault();
  });

$('#home-contact-form').on('blur keyup change', 'input', function(event)     { validateForm('#home-contact-form'); });
$('#home-contact-form').on('blur keyup change', 'textarea', function(event)  { validateForm('#home-contact-form'); });
$('#home-contact-form').on('blur keyup change', 'select', function(event)    { validateForm('#home-contact-form'); });



function validateForm(id) {
  
      var valid = $(id).validate().checkForm();
      //console.log(id + ' ' + valid);
        if (valid) 
        {
            //$( "button.toggle-disabled" ).remove();
            $('.toggle-disabled').html('Valider ces informations <i class="fa fa-paper-plane ml-1"></i>');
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


})(jQuery);

</script>

