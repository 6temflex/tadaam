<?php
// VU MODELE

# --------------------------------------------
# Get the post metas and taxonomies
# --------------------------------------------
// $custom = get_post_custom( $post->ID );


//     $tablePays = $wpdb->prefix.'pays';

//     $pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" ); 

?>
<div class="modal fade right" id="modal-admin-modifier-cpt" tabindex="-1" role="dialog" aria-labelledby="modal-admin-modifier-cpt" aria-hidden="true">
<!-- 	    <div class="modal-dialog modal-sm" role="document">
 -->         <div class="modal-dialog   modal-right modal-notify modal-warning   " role="document">
	        <div class="modal-content ">
	             <div class="modal-header background-marron">
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	                <!-- <p class="modal-title"> </p> -->
	                <p class="heading lead">Modifier le type de cette page</p>
	                <?php //print_r($custom); ?>
	            </div>

	            <form id="formModifierCpt" method="post" action="<?php echo plugins_url(); ?>/6tem9pcn/ajax/modifierCPT.php"  autocomplete="off">
	            	<input type="hidden" name="ficheIDOrigine" id="ficheIDOrigine" value="<?php echo $post->ID; ?>">
	            	
		            <div class="modal-body">
		            	<ul id="notificationErrorMessage" class="notification-error hidden mb-1"></ul>	
                                                
                          
                            <div class="row">
                                <div class="col-md-12"> 
                                    <div class="md-form">
                                        <select id="destinationCPT" name="destinationCPT" class="mdb-select">
                                                <option value=<?php echo CPT_POI::fGetSlug(); ?>
                                                    <?php selected($post->post_type , CPT_POI::fGetSlug()); ?>
                                                            ><?php echo CPT_POI::fGetLibelle(); ?></option>
                                                <option value=<?php echo CPT_Professionnel::fGetSlug(); ?>  
                                                <?php selected($post->post_type , CPT_Professionnel::fGetSlug()); ?>

                                                ><?php echo CPT_Professionnel::fGetLibelle(); ?></option>
                                                <option value=<?php echo CPT_Vitrine::fGetSlug(); ?>
                                                <?php selected($post->post_type , CPT_Vitrine::fGetSlug()); ?>

                                                        ><?php echo CPT_Vitrine::fGetLibelle(); ?></option>
                                                <option value=<?php echo CPT_Annonce::fGetSlug(); ?>
                                                <?php selected($post->post_type , CPT_Annonce::fGetSlug()); ?>
                                                        ><?php echo CPT_Annonce::fGetLibelle(); ?></option>
                                        </select>
                                        <label for="destinationCPT">Nouveau type de page</label>
                                    </div>  
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12"> 
                                    <div class="md-form">
                                        <input type="checkbox" id="recupAuteur" name="recupAuteur" class="" value="oui">                                            
                                        
                                        <label for="recupAuteur">Déposséder l'auteur de sa fiche</label>
                                    </div>  
                                </div>
                            </div>



		            </div>

		            <div class="modal-footer justify-content-center">
                        <input type="hidden" name="idUser" value="<?php echo $currentAuthor->ID; ?>" /> 
	                    <button id="submitDemande" type="submit" class="btn btn-marron ml-0 mr-1">Valider <i class="fa fa-paper-plane ml-1"></i></button>
	                    <button class="btn btn-marron m-0 noshadow" data-dismiss="modal"">Annuler</button>
		            </div>	
		        </form>
	        </div>

	    </div>
	</div>
<?php
# --------------------------------------------
# Mettre en brouillon un post
# --------------------------------------------
?>
<div class="modal fade right" id="modal-admin-post_brouillon" tabindex="-1" role="dialog" aria-labelledby="modal-admin-post_brouillon" aria-hidden="true">
<!-- 	    <div class="modal-dialog modal-sm" role="document">
 -->         <div class="modal-dialog   modal-right modal-notify modal-warning   " role="document">
	        <div class="modal-content">
	             <div class="modal-header background-marron">
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	                <!-- <p class="modal-title"> </p> -->
	                <p class="heading lead">Mettre cette page en brouillon ou la réactiver</p>
	                <?php //print_r($custom); ?>
	            </div>

	            <form id="formModifierStatutCpt" method="post" action="<?php echo plugins_url(); ?>/6tem9pcn/ajax/modifierStatutCPT.php"  autocomplete="off">
	            	<input type="hidden" name="ficheIDOrigine" id="ficheIDOrigine" value="<?php echo $post->ID; ?>">
	            	
		            <div class="modal-body">
		            	<ul id="notificationErrorMessage" class="notification-error hidden mb-1"></ul>	
                                                
                             <p>Cette page est actuellement <span class="text-uppercase font-weight-bold" id="statut">
                             	<?php 
                             		switch (get_post_status ( $post->ID ))
                             		{
                             			case 'publish' 	: echo 'en ligne';		break ;
                             			case 'pending' 	: echo 'en révision';	break ;
                             			case 'draft' 	: echo 'en brouillon';	break ;
                             			case 'future' 	: echo 'planifié';		break ;
                             			case 'private' 	: echo 'privé';			break ;
                             			case 'trash' 	: echo 'à la poubelle';	break ;
                             			default 		: echo 'en statut inconnu';
                             		} 
                             	?></b>

                            <div class="row">
                                <div class="col-md-12"> 
                                    <div class="md-form">
                                        <select id="statutCPT" name="statutCPT" class="mdb-select">
                                                <option value="trash"   ><?php echo 'à la poubelle' ?></option>
                                                <option value="publish" ><?php echo 'en ligne'; 	?></option>
                                                <option value="draft"   ><?php echo 'en brouillon'; ?></option>
                                                <option value="pending"	><?php echo 'en révision'; 	?></option>
                                        </select>
                                        <label for="destinationCPT">Nouveau statut</label>
                                    </div>  
                                </div>
                            </div>



		            </div>

		            <div class="modal-footer justify-content-center">
                        <input type="hidden" name="idUser" value="<?php echo $currentAuthor->ID; ?>" /> 
	                    <button id="submitDemande" type="submit" class="btn btn-marron ml-0 mr-1">Valider <i class="fa fa-paper-plane ml-1"></i></button>
	                    <button class="btn btn-marron m-0 noshadow" data-dismiss="modal"">Annuler</button>
		            </div>	
		        </form>
        </div>

    </div>
</div>

