<?php
// VU MODELE
?>
	<div class="modal fade modal-ext" id="modal-connexion-reservation" tabindex="-1" role="dialog" aria-labelledby="modal-connexion-reservation" aria-hidden="true">
	    <div class="modal-dialog modal-sm" role="document">

	        <div id="reservationconnexionCompteModale" class="modal-content">
	            <div class="modal-header bg-vert-clair text-white">
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	                <p class="modal-title"><?php esc_attr_e( 'Se connecter', 'pcn' ); ?></p>
	            </div>
	            <div class="modal-body">
	            	<div id="notificationErrorLoginReservation" class=""></div>

	                    <?php //do_action( 'login_form' ); ?>
	            	
                  	<form id="formModalConnexionReservation" name="formModalConnexionReservation" action="<?php echo get_template_directory_uri() . '/inc/gestionCompte/connexionCompteReservation.php'; ?>" method="post">
	                    <input type="hidden" name="redirectTo" value="#">
						<div data-mdb-input-init class="form-outline">
		                    <input type="text" id="reservationlogin" name="reservationlogin" class="form-control" required="required">
		                    <label class="form-label"  for="reservationlogin"><?php esc_attr_e( 'E-mail address', 'pcn' ); ?></label>
		                </div>

		                <div data-mdb-input-init class="form-outline mt-2">
		                    <input type="password" id="reservationpassword" name="reservationpassword" class="form-control mb-0" required="required">
		                    <label class="form-label" for="reservationpassword"><?php _e('Password'); ?></label>
		                </div>

		                <div class="row mt-1 mb-2">
							<div class="col-md-12">
			                    <div class="form-check">
	    		                    <input type="checkbox" id="reservationrememberMe" name="reservationrememberMe" class="form-check-input">
	            		            <label for="reservationrememberMe" class="form-check-label"><?php esc_attr_e( 'Remember Me' ); ?></label>
	                    		</div>
	                    	</div>
	                    </div>

	                    <fieldset class="md-form mt-1">
	                        <button type="submit" name="reservationsubmit" id="reservationsubmit" class="submitButton btn btn-yellow waves-effect m-0"><?php esc_attr_e( 'Log In' ); ?><i class="submitLoading fa fa-circle-o-notch fa-spin fa-fw ml-1 hidden"></i></button>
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
		                <p class="small"><a href="<?php echo wp_lostpassword_url(); ?>" title="<?php _e('Lost Password'); ?> ?"><?php _e('Lost Password' ); ?> ?</a></p>

						<div class="message"></div>
                    </form>                  
	            </div>
	        </div>

	    </div>
	</div>