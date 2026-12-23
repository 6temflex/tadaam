<?php
/*
  If you would like to edit this file, copy it to your current theme's directory and edit it there.
  WPUF will always look in your theme's directory first, before using this default template.
 */

/**/
$redirect_to = isset($_GET['redirect_to']) ? $_GET['redirect_to'] : '';
?>

<div class="row">

    <div class="col-lg-6 offset-lg-3">

        <div class="card b-1 mt-1 mb-2 noshadow wow fadeIn">
            <div class="card-header white p-1">
                <h4 class="h4-responsive m-0">Connexion</h4>
            </div>
            <div class="card-block p-1">

                <div class="login" id="wpuf-login-form">
<?php
                    $message = apply_filters( 'login_message', '' );
                    if ( ! empty( $message ) ) 
                    {
?>
                    <div class="notification-info"><?php echo $message; ?></div>
<?php
                    }
?>
                    <?php WPUF_Login::init()->show_errors(); ?>
                    <?php WPUF_Login::init()->show_messages(); ?>

                    <form name="loginform" class="wpuf-login-form" id="loginform" action="<?php echo $action_url; ?>" method="post">
                        
                        <?php //do_action( 'login_form' ); ?>

                        <input type="hidden" name="redirectTo" value="<?php echo $redirect_to; ?>">

                      <!--   <p class="lead text-center mt-1 mb-0"><?php _e( 'or', 'wpuf' ); ?></p> -->

                        <div class="md-form">
                            <label for="wpuf-user_login"><?php _e( 'E-mail address', 'wpuf' ); ?></label>   
                            <input type="text" name="log" id="wpuf-user_login" class="form-control" value="" />
                                         
                        </div>

                        <div class="md-form mb-0">
                            <input type="password" name="pwd" id="wpuf-user_pass" class="form-control m-0" value=""/>
                            <label for="wpuf-user_pass"><?php _e( 'Password', 'wpuf' ); ?></label>
                        </div>

                        <p class="small">
                            <a href="<?php echo WPUF_Login::init()->get_action_url( 'lostpassword' ); ?>" title="<?php _e( 'Lost Password' ); ?> ?"><?php _e( 'Lost Password' ); ?> ?</a>
                        </p>

                       
                        <div class="custom-control custom-checkbox ml-0 pl-0">
                        <fieldset class="form-group">
                            <input type="checkbox" name="rememberme" id="wpuf-rememberme" value="forever" class="filled-in custom-control-input" />
                            <label class="custom-control-label pl-2" for="wpuf-rememberme"><?php esc_attr_e( 'Remember Me' ); ?></label>
                        </fieldset>
                        </div>

                        <fieldset class="md-form mb-0">
                            <button type="submit" name="wp-submit" id="wp-submit" class="btn btn-info waves-effect m-0"><?php esc_attr_e( 'Log In' ); ?><i class="fa fa-circle-o-notch fa-spin fa-fw ml-1 hidden"></i></button>
                            <input type="hidden" name="redirect_to" value="<?php echo WPUF_Login::get_posted_value( 'redirect_to' ); ?>" />
                            <input type="hidden" name="wpuf_login" value="true" />
                            <input type="hidden" name="action" value="login" />
                            <?php wp_nonce_field( 'wpuf_login_action' ); ?>
                        </fieldset>
                    </form>
                </div>
            </div>

<?php
/*
            <div class="card-footer text-right p-1">
                <p class="lead m-0">
                    <?php _e( 'You do not have an account ?', 'wpuf' ); ?>
                    <a href="#" data-toggle="modal" data-target="#modal-inscription" title="Je créé un compte sur <?php bloginfo('name' ); ?>" class="ml-1 btn btn-white noshadow waves-effect">
                        <?php _e( 'Subscribe', 'wpuf' ); ?>
                    </a>
                </p>
                <?php // echo WPUF_Login::init()->get_action_links( array( 'login' => false ) ); ?>
            </div>
*/
?>            
        </div>
    </div>

</div>

<script>
(function( $ ){
    $(document).ready(function(){
        var redirect_to =  "<?php echo $redirect_to; ?>";
        $('.js-fbl').find('[name="redirect_to"]').val(redirect_to);
        $('.js-fbl').attr('data-redirect', redirect_to);
    });
})(jQuery);
</script>

<?php /**/ ?>