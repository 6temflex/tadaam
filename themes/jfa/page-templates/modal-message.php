<?php
// VU MODELE
	global $post;

	$currentAuthor = (isset($_GET['author_name'])) ? get_user_by('slug', $author_name) : get_userdata(intval($author));
?>
	<div class="modal fade modal-ext" id="modal-message" tabindex="-1" role="dialog" aria-labelledby="Message" aria-hidden="true">
	    <div class="modal-dialog" role="document">
	        <div class="modal-content">
	            <div class="modal-header">
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	                <p class="modal-title">Envoyer un e-mail</p>
	            </div>
	            <form id="sendEmail" method="post" action="<?php echo get_template_directory_uri() . '/inc/ajaxForm/sendMail.php'; ?>">
		            <div class="modal-body">
		            	<ul id="notificationErrorMessage" class="notification-error hidden mb-1"></ul>	            		

	            		<p>Pour toute question ou besoin d&rsquo;information, n&rsquo;h&eacute;sitez pas &agrave; envoyer un message via le formulaire ci-dessous.</p>
<?php
						if ( !is_user_logged_in() )
						{
?>		                
			                <div class="md-form mb-2">
			                    <input type="text" required="required" id="prenom" name="prenom" class="form-control">
			                    <label for="prenom">Votre pr&eacute;nom <span class="red-text">*</span></label>
			                </div>

			                <div class="md-form mb-2">
			                    <input type="text" required="required" id="nom" name="nom" class="form-control">
			                    <label for="nom">Votre nom <span class="red-text">*</span></label>
			                </div>

			                <div class="md-form mb-2">
			                    <input type="text" required="required" id="email" name="email" class="form-control">
			                    <label for="email">Votre adresse e-mail <span class="red-text">*</span></label>
			                </div>
<?php
						}
?>			               
						<div class="md-form mb-2">
		                    <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo is_user_logged_in() ? get_user_meta( get_current_user_id(), 'telephone', true ) : ''; ?>">
		                    <label for="phone">Votre num&eacute;ro de t&eacute;l&eacute;phone</label>
		                </div>

		                <div class="md-form">
		                    <textarea id="message" name="message" required="required" class="md-textarea form-control"></textarea>
                            <label for="message">Votre message <span class="red-text">*</span></label>
		                </div>
		            </div>

		            <div class="modal-footer text-xs-center">
<?php
						if ( is_author() )
						{
?>
		            		<input type="hidden" name="idDestinataire" value="<?php echo $currentAuthor->ID; ?>" />	
		            		<input type="hidden" name="typePage" value="profile" />	
<?php
						}
						else
						{
?>		            
		            		<input type="hidden" name="idDestinataire" value="<?php echo $post->ID; ?>" />
<?php
						}
?>		            		
	                    <button id="submitMessage" type="submit" class="btn btn-default ml-0 mr-1">Envoyer</button>
	                    <button class="btn btn-white m-0 noshadow" data-dismiss="modal"">Annuler</button>
		            </div>	
		        </form>
	        </div>

	    </div>
	</div>
