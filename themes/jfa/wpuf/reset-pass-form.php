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

    <?php WPUF_Login::init()->show_errors(); ?>
    <?php WPUF_Login::init()->show_messages(); ?>

    <div class="card-b p-1 mb-2">

		<form name="resetpasswordform" id="resetpasswordform" class="form-fields" action="" method="post">

            <ul id="notificationErrorResetPassword" class="notification-error hidden mb-2"></ul>  

            <div class="row">

                <?php do_action( 'resetpassword_form' ); ?>
                
                <div class="col-12 col-md-6">
                    <div class="md-form">
                        <i class="fa fa-lock prefix"></i>
                        <input type="password" name="pass1" id="wpuf-pass1" class="form-control" value="" />
                        <label for="wpuf-pass1" data-error=""><?php _e( 'New password' ); ?></label>                
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="md-form">
                        <i class="fa fa-lock prefix"></i>
                        <input type="password" name="pass2" id="wpuf-pass2" class="form-control" value="" />
                        <label for="wpuf-pass2"><?php _e( 'Confirm new password' ); ?></label>                
                    </div>          
                </div>          
                
    			<?php do_action( 'resetpassword_form' ); ?>

                <div class="col-12 col-md-6">
        			<fieldset class="md-form">
        				<button type="submit" name="wp-submit" id="wp-submit" class="btn btn-outline-primary waves-effect m-0"><?php esc_attr_e( 'Reset Password' ); ?><i class="fa fa-circle-o-notch fa-spin fa-fw ml-1 hidden"></i></button>
        				<input type="hidden" name="key" value="<?php echo WPUF_Login::get_posted_value( 'key' ); ?>" />
        				<input type="hidden" name="login" id="user_login" value="<?php echo WPUF_Login::get_posted_value( 'login' ); ?>" />
        				<input type="hidden" name="wpuf_reset_password" value="true" />
        			</fieldset>
                </div>
    			<?php wp_nonce_field( 'wpuf_reset_pass' ); ?>
            </div>          
		</form>

	</div>

</div>
<?php /**/ ?>
