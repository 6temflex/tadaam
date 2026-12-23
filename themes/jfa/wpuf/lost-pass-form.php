<?php
/*
If you would like to edit this file, copy it to your current theme's directory and edit it there.
WPUF will always look in your theme's directory first, before using this default template.
*/
/**/
?>
<h1 class="main-title mb-2 wow fadeIn">
	Mot de passe oubli&eacute; ?
</h1>

<div class="login" id="wpuf-login-form">

	<div class="wow fadeIn" data-wow-delay="0.2s">
	    <?php WPUF_Login::init()->show_errors(); ?>
	    <?php WPUF_Login::init()->show_messages(); /**/ ?>
	</div>

	<form name="lostpasswordform" id="lostpasswordform" class="" action="" method="post" >
    	
    	<ul id="notificationErrorLostPassword" class="notification-error hidden mb-2"></ul>	 

		<div class="row">

        	<?php do_action( 'lostpassword_form' ); ?>
        	<div class="col-6">
        	    <div class="card-b p-2 mb-2 wow fadeIn" data-wow-delay="0.4s">
        	    	<p class="lead">Vous avez d&eacute;j&agrave; un compte ?</p>
					<div class="md-form mt-0 mb-2">
					    <input type="text" name="user_login" id="wpuf-user_login" class="form-control" required="required">
					    <label for="wpuf-user_login" data-error=""><?php _e( 'Your e-mail address', 'wpuf' ); ?></label>
					</div>
			        <div class="md-form mb-0">
						<button class="btn btn-info waves-effect m-0" id="wp-submit" type="submit"><?php esc_attr_e( 'Renew my password', 'wpuf' ); ?><i class="fa fa-circle-o-notch fa-spin fa-fw ml-1 hidden"></i></button>
						<input type="hidden" name="redirect_to" value="<?php echo WPUF_Login::get_posted_value( 'redirect_to' ); ?>" />
						<input type="hidden" name="wpuf_reset_password" value="true" />
						<input type="hidden" name="action" value="lostpassword" />
			            <?php wp_nonce_field( 'wpuf_lost_pass' ); ?>
			        </div>					
				</div>
			</div>

<?php
/*
        	<div class="col-6">
        		<div class="card-b p-2 mb-2 wow fadeIn" data-wow-delay="0.4s">
		            <p class="lead"><?php _e( 'You do not have an account ?', 'wpuf' ); ?></p>
		            <p>Inscrivez-vous pour profiter de l'ensemble des services du site !</p>
	            	<a href="#" data-toggle="modal" data-target="#modal-inscription" title="Je créé un compte sur <?php bloginfo('name' ); ?>" class="btn btn-light-green my-0 waves-effect">
	            		<i class="fa fa-user-plus left"></i><?php esc_attr_e( 'Subscribe', 'wpuf' ); ?>
	            	</a>
		            <?php // echo WPUF_Login::init()->get_action_links( array( 'lostpassword' => false ) ); ?>
		        </div>
			</div>
*/
?>
		</div>
	</form>

</div>

<?php /**/ ?>