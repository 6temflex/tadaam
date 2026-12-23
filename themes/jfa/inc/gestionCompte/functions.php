<?php 
// ====================================
// =
// =
// = Many functions useful for the pro/vitrine
// =
// =
// ====================================

// ------------------------------------------------------
// Bouton de récupération de la fiche par son proprio
// ------------------------------------------------------
function fBtnMyFiche()
{
	global $post;

	$letexte = 'Cet établissement est le vôtre ?';
	if ($post->post_type == 'mairie') $letexte = 'Vous êtes représentant de la mairie ?';

	// ------------------------------------------------------
	// si ca vient direct par email
	// ------------------------------------------------------
	if (isset($_GET['key']))
	{
		$key = substr( substr($_GET['key'], 0, -4) , 4 );
		//echo $key . " == ". $post->ID;

		if ($key == $post->ID )
		{
	?>
			<script>
					$(document).ready(function(){
					$("#modal-recupere-fiche").modal('show');
				});
			</script>
		    <!-- <button type="button" class="btn btn-block btn-lg btn-danger my-0 waves-effect mb-2" data-toggle="modal" data-target="#modal-test" data-whatever="<?php echo $post->ID  ;?>">
				<i class="fa fa-institution" aria-hidden="true"></i> <span class="hidden-lg hidden-sm-down">Cet établissement est le votre ? Gérez le</span>
			</button>	 -->
			<p class="ml-0 mt-1"><a class="linkSimpleColor" data-toggle="modal" data-target="#modal-recupere-fiche" data-whatever="<?php echo $post->ID  ;?>"><i class="fa fa-pencil mr-1" aria-hidden="true"></i><?php echo $letexte; ?></a></p>
	<?php
		}
	}
	// ------------------------------------------------------
	// SINON SI CETTE FICHE N'EST PAS DEJA REVENDIQUEE
	// ------------------------------------------------------
	// c'est a dire qu'elle n'a pas comme autheur un membre de l'admin
	// ------------------------------------------------------
	else
	{ 
		if( user_can( $post->post_author, 'manage_options' ) ) 
		{
	?>
			<!-- <button type="button" class="btn btn-block btn-lg btn-danger  my-0 waves-effect mb-2" data-toggle="modal" data-target="#modal-send-mail-to-owner" data-whatever="<?php echo $post->ID  ;?>">
				<i class="fa fa-institution" aria-hidden="true"></i> <span class="hidden-lg hidden-sm-down">Cet établissement est le votre ? Gérez le</span>
			</button>	 -->
			<p class="ml-0 mt-1"><a class="linkSimpleColor"  data-toggle="modal" data-target="<?php/*#modal-etablissement-le-votre*/?>#modal-send-mail-to-owner" data-whatever="<?php echo $post->ID  ;?>"><i class="fa fa-pencil mr-1" aria-hidden="true"></i><?php echo $letexte; ?></a></p>
	<?php
		}
	} 


}
// ------------------------------------------------------
// Bouton pour des raccourcis rapides pour l'admin du site
// ------------------------------------------------------
function fBtnAdminTools()
{
	global $post;
	if( current_user_can( /*$post->post_author,*/ 'manage_options' ) ) 
	{
		//echo $post->ID;
		 get_template_part( 'page-templates/modal/modal', 'admin' );
?>
		<p class="ml-1 mt-1"><i class="fa fa-wrench" aria-hidden="true"></i> <a type="button" class="blue-text"  data-toggle="modal" data-target="#modal-admin-modifier-cpt" data-whatever="<?php echo $post->ID  ;?>">Changer ce type de contenu</a> |  
		<i class="fa fa-cloud-upload" aria-hidden="true"></i> <a type="button" class="blue-text"  data-toggle="modal" data-target="#modal-admin-post_brouillon" data-whatever="<?php echo $post->ID  ;?>">Publier / Brouillon</a></p>
<?php
	}

}

?>