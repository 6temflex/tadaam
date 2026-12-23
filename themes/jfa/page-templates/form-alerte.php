<?php 
// VU MODELE
?>
<form id="alerteForm" role="form" method="post" action="<?php echo get_template_directory_uri(); ?>/inc/searchEngine/alerte/enregistrement.php">
	<div class="card card-block noshadow b-1 grey lighten-5 mb-1">
		<a class="btn-close m-0 noshadow" data-toggle="collapse" href="#collapseAlerte" aria-expanded="false" aria-controls="collapseAlerte"><i class="close fa fa-times"></i></a>

		<div class="row mb-1">
			<div class="col-md-12 mb-0">
				<p class="mb-0">
								<?php echo _MSG_CREATE_MAIL_ALERT_; ?>

				<span class="messageAlerte"></span>
				</p>
				<ul class="notification-error hidden mt-1"></ul>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6">
				<div class="md-form mb-1">
				    <input type="text" id="nomAlerte" name="nomAlerte" class="form-control m-0">
				    <label for="nomAlerte">Nom de l'alerte</label>
				</div>
			</div>
			<div class="col-md-6">
				<div class="md-form input-group mb-1">
				    <input type="email" id="email" name="email" class="form-control validate">
				    <label for="email">Adresse e-mail</label>
				    <span class="input-group-btn">
				        <button type="submit" class="btn btn-primary btn-lg m-0"><i class="fa fa-check" aria-hidden="true"></i></button>
				    </span>								    
				</div>
			</div>
		</div>	

        <input type="hidden" name="critere" id="critere" value="">
		<input type="hidden" name="urlLocalisation" id="urlLocalisation" value="">	
        <input type="hidden" name="urlAlerte" id="urlAlerte" value="">
        <input type="hidden" name="typeAlerte" id="typeAlerte" value="<?php echo $post_type; ?>">									
        <input type="hidden" name="bounds" id="tagBoundsMap" value="">                               
        <input type="hidden" name="center" id="tagCenterMap" value="">    
		<input type="hidden" name="zoom" id="tagZoomMap" value="">	
		<input type="hidden" name="page" id="page" value="">	
						
	</div>
</form>