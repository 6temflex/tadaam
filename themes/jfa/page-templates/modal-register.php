<?php
// VU MODELE
?>
<div class="modal fade modal-ext" id="modal-inscription" tabindex="-1" role="dialog" aria-labelledby="modal-inscription" aria-hidden="true">
	    <div class="modal-dialog modal-sm" role="document">
	        <div class="modal-content">
	            <div class="modal-header ">
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	                <p class="modal-title">Je cr&eacute;e un compte</p>
	            </div>
	            <div class="modal-body p-2">
					<?php do_action( 'register_form' ); ?>
					<p class="lead text-center my-1">ou</p>    
					<span class="btn btn-lg btn-block btn-marron noshadow waves-effect" id="btn-modal-inscription-mail"><i class="fa fa-envelope mr-1"></i> S'inscrire avec une adresse e-mail</span>    
	                <p class="small mt-2 mb-0">En cr&eacute;ant un compte, j'accepte les <a href="<?php echo esc_url( home_url( '/conditions-generales-utilisation/' ) ); ?>" title="Conditions G&eacute;n&eacute;rales d'Utilisation du site <?=_URL_DOMAIN_?>">Conditions G&eacute;n&eacute;rales d'Utilisation</a> du site <?=_URL_DOMAIN_?>.</p>  
	            </div>
	            <div class="modal-footer">
	                <p class="text-center m-0">Vous avez d&eacute;j&agrave; un compte ? <button type="button" id="btn-modal-connexion" class="btn btn-white noshadow waves-effect my-0 ml-1"><?php esc_attr_e( 'Log In' ); ?></button></p>
	            </div>
	        </div>

	    </div>
	</div>