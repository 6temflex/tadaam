<?php
// VU MODELE
?>
	<div class="modal fade modal-ext" id="modal-connexion" tabindex="-1" role="dialog" aria-labelledby="modal-connexion" aria-hidden="true">
	    <div class="modal-dialog modal-sm" role="document">

	        <div id="connexionCompteModale" class="modal-content">
	            <div class="modal-header bg-vert-fonce">
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	                <p class="modal-title text-white"><?php esc_attr_e( 'Connexion à votre espace privé', 'pcn' ); ?></p>
	            </div>
	            <div class="modal-body">
	            	<div id="notificationErrorLogin" class="notification-error hidden"></div>

	                    <?php //do_action( 'login_form' ); ?>
	            	
                  	<form 	id="formModalConnexion" 
                  			name="formModalConnexion" 
                  			action="<?php echo get_template_directory_uri() . '/inc/gestionCompte/connexionCompte.php'; ?>" 
                  			method="post">
	                    <input type="hidden" name="redirectTo" value="<?php echo ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">

						<div class="messageSuiteConnexion"></div>

						<div data-mdb-input-init class="form-outline my-1">
						    <input type="email" id="login" name="login" class="form-control" required="required"/>
						    <label class="form-label" for="login"><?php esc_attr_e( 'Adresse Email', 'pcn' ); ?></label>
						</div>

						<div data-mdb-input-init class="form-outline my-1">
						    <input type="password" id="password" name="password" class="form-control"  required="required"/>
						    <label class="form-label" for="password"><?php _e('Password'); ?></label>
						</div>



						<!-- 2 column grid layout for inline styling -->
						<div class="row my-1">
						    <div class="col d-flex justify-content-center">
						      	<div class="form-check">
							        <input class="form-check-input" type="checkbox" value="" id="rememberMe" name="rememberMe" checked />
							        <label class="form-check-label" for="rememberMe"> <?php esc_attr_e( 'Remember Me' ); ?> </label>
						      	</div>
							</div>

						    <div class="col">
						      	<a href="<?php echo wp_lostpassword_url(); ?>" title="<?php _e('Lost Password'); ?> ?"><?php _e('Lost Password' ); ?> ?</a>						      	
						    </div>
						 </div>						

	                    <fieldset class="md-form mt-1">
	                        <button  data-mdb-ripple-init type="submit" name="submit" id="submit" class="submitButton btn btn-amber  btn-block waves-effect m-0"><?php esc_attr_e( 'Log In' ); ?><i class="submitLoading fa fa-circle-o-notch fa-spin fa-fw ml-1 hidden"></i></button>
<?php
							if ( !is_user_logged_in() )
							{
?>
								<input type="hidden" name="redirect_to" value="">
				                <input type="hidden" name="favoriteID" value="">
				                <input type="hidden" name="favoritemetakey" value="">
<?php								
							}
?>	                        
	                    </fieldset>

                    </form>                  
	            </div>
	            <!-- <div class="modal-footer">
	                <p class="text-center m-0"><?php _e( 'You do not have an account ?', 'pcn' ); ?> <button type="button" id="btn-modal-inscription" class="btn btn-white noshadow waves-effect my-0 ml-1"><?php _e( 'Subscribe', 'pcn' ); ?></button></p>
	            </div> -->
	        </div>

	    </div>
	</div>


<script>
	$(document).ready(function()
	{

	/**
	     * Controle du formulaire de connection modale
	     *
	     * @since    1.0.0
	     */
	    $('form#formModalConnexion').on("submit",function(e)
	    {
	       e.preventDefault();
	       e.stopPropagation();
	       //alert("prevent");
	       return false;          
	    });
	    if ( $('#formModalConnexion').length )
	    {
	        // Application de $.validate sur les formulaires
	        $('#formModalConnexion').validate({
	            ignore: '', // For hidden fields to be controlled                
	            onfocusout:
	                function(element){
	                    if ( !this.checkable(element) ) 
	                    {
	                        this.element(element);
	                    }
	                },
	            rules: {
	                login: {
	                    email: true,
	                    required : true,
	                },
	                password: {
	                    required : true,
	                }
	            },
	            messages: {
	                login: {
	                    required: "L'adresse e-mail est obligatoire."
	                },
	                password: {
	                    required: "Le mot de passe est obligatoire."
	                }
	            },
	            errorPlacement: function(error, element)
	            {
	                var errorMessage = error[0].textContent;
	                var idField = element[0].id;

	                if ( $('#notificationErrorLogin').hasClass('hidden') )
	                    $('#notificationErrorLogin').removeClass('hidden');

	                if ( !$('#notificationErrorLogin').hasClass('hidden') )
	                {
	                    if ( $('#notificationErrorLogin').find('#' + error[0].id).length == 0)
	                        $('#notificationErrorLogin').append('<li id="' + error[0].id + '">' + error[0].textContent + '</li>');
	                }

	                // $(element).parent().find('label').attr('data-error', errorMessage);
	                $(element).parent().find('label').addClass('active');
	                $('#' + idField).addClass('invalid');                        
	                $('#' + idField).removeClass('valid');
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

	                if ( !$('#notificationErrorLogin').hasClass('hidden') )
	                {
	                    if ( $('#notificationErrorLogin').find('#' + element[0].id).length )
	                        $('#notificationErrorLogin').find('#' + element[0].id).remove();
	                }

	                if ( $('#notificationErrorLogin').find('li').length == 0 )
	                    $('#notificationErrorLogin').addClass('hidden');    

	                $('#' + idField).removeClass('invalid');                        
	                $('#' + idField).addClass('valid');
	                $(element).parent().find('label').removeClass('active');
	            },
	            invalidHandler: function(form, validator) 
	            {
	                if (!validator.numberOfInvalids())
	                    return;
	                
	                var elementErreur = $(validator.errorList[0].element);
	                var elementErreur = elementErreur.parent().parent();
	                $('html, body').animate({
	                    scrollTop: elementErreur.offset().top-50
	                }, 500);                    
	            },
	            submitHandler: function(form, e) 
	            {
	                e.preventDefault();

	                $(form).ajaxSubmit({
	                    url: $(this).attr('action'),
	                    type: $(this).attr('method'),
	                    dataType: 'json',
	                    resetForm: true,
	                    error: function(){
	                        $(this).find('.messageSuiteConnexion').append('<blockquote class="blockquote bq-error"><p class="bq-title">Une erreur est survenue !</p></blockquote>')
	                        $(this).find('.submitLoading').toggleClass('hidden');
	                        $(this).find('.submitButton').removeAttr('disabled');
	                    },
	                    beforeSubmit:function(formData, jqForm, options)
	                    {           
	                        $('.messageSuiteConnexion', jqForm).empty();
	                        $('.submitLoading', jqForm).toggleClass('hidden');
	                        $('.submitButton', jqForm).attr('disabled', 'disabled');
	                    },
	                    success: function(data, statusText, xhr, $form)
	                    {  
	                        console.log(data);                                 
	                        $('.submitLoading', $form).toggleClass('hidden');
	                        $('.submitButton', $form).removeAttr('disabled');
	                        
	                        if ( data['codeRetour'] == 'error' )
	                        {
	                            $('.messageSuiteConnexion').append(data['message']);
	                        }
	                        else if ( data['codeRetour'] == 'success' )
	                        {
	                            $('.messageSuiteConnexion', $form).append(data['message']);
	                            window.location.replace( data['redirect'] );
	                        }
	                        
	                    }
	                });
	                return false;                
	            }
	        });
	        
	    }
	});

</script>

