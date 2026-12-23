<?php
    global $post, $wpdb;

	$currentAuthor = (isset($_GET['author_name'])) ? get_user_by('slug', $author_name) : get_userdata(intval($author));


    $tablePays = $wpdb->prefix.'pays';

    $pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
	<div class="modal fade modal-ext" id="modal-demande-compte-pro" tabindex="-1" role="dialog" aria-labelledby="Message" aria-hidden="true">
	    <div class="modal-dialog  " role="document">
	        <div class="modal-content">
	            <div class="modal-header background-marron">
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	                <h3>Créer votre fiche professionnelle</h3>
	            </div>
	            <form id="formDemandeComptePro" method="post" action="<?php echo plugins_url(); ?>/6tem9abo/ajax/creationFicheProfessionnelle.php">
		            <div class="modal-body">
		            	<ul id="notificationErrorMessage" class="notification-error hidden mb-1"></ul>	            		

                            <div id="typeStructureFacturation" class="form-group">                
                                <label class="simpleLabel">Type structure <span class="red-text">*</span></label>
                                <input name="typeStructureFacturation" id="typeStructureFacturation_societe_modale" type="radio" value="entreprise"><label for="typeStructureFacturation_societe_modale">Entreprise</label>
                                <input name="typeStructureFacturation" id="typeStructureFacturation_association_modale" type="radio" value="association"><label for="typeStructureFacturation_association_modale">Association</label>
                                <input name="typeStructureFacturation" id="typeStructureFacturation_collectivite_modale" type="radio" value="collectivite"><label for="typeStructureFacturation_collectivite_modale">Collectivité</label>
                            </div>
                            <!-- <input type="hidden" name="typeStructureFacturation" id="typeStructureFacturation" value="societe"> -->


                            <div id="typeActivite" class="form-group">                
                                <label class="simpleLabel">Votre activité principale est ? <span class="red-text">*</span></label>

                                <input name="typeActivite" id="typeActivite_poi"    type="radio" value="<?php echo CPT_POI::fGetSlug(); ?>"><label for="typeActivite_poi">Visites et loisirs (musées, loueurs, ...)</label>

                                 <input name="typeActivite" id="typeActivite_professionnel"    type="radio" value="<?php echo CPT_Professionnel::fGetSlug(); ?>"><label for="typeActivite_professionnel">Restauration et hébergement</label>

                                <input name="typeActivite" id="typeActivite_vitrine" type="radio" value="<?php echo CPT_Vitrine::fGetSlug(); ?>"><label for="typeActivite_vitrine">Commerce local (produits locaux, créations artisanales, ...)</label>

                            </div>

<!-- 	                		<div class="md-form mb-2">
			                    <input type="text" required="required" id="typeStructureFacturation" name="typeStructureFacturation" class="form-control">
			                    <label for="typeStructureFacturation">Type structure <span class="red-text">*</span></label>
			                </div> -->

                            <div class="md-form mb">
                                <input type="text" id="nomStructureFacturation" name="nomStructureFacturation" class="form-control">
                                <label for="nomStructureFacturation">Nom de votre établissement <span class="deep-orange-text">*</span></label>
                            </div>

                            

                            <div class="md-form  m-0 p-0">
                                <input type="text" id="adresseFacturation" name="adresseFacturation" class="form-control">
                                <label for="adresseFacturation">Adresse de l'établissement <span class="deep-orange-text">*</span></label>
                            </div>

<!--                             <div class="md-form">
                                <input type="text" id="complementAdresseFacturation" name="complementAdresseFacturation" class="form-control">
                                <label for="complementAdresseFacturation">Compl&eacute;ment d'adresse</label>
                            </div> -->

                            <div class="row m-0 p-0">
                                <div class="col-md-6 m-0 p-0"> 
                                    <div class="md-form  m-0 p-0">
                                        <input type="text" id="codePostalFacturation" name="codePostalFacturation" class="form-control">
                                        <label for="codePostalFacturation">Code postal <span class="deep-orange-text">*</span></label>
                                    </div>  
                                </div>
                                <div class="col-md-6 m-0 p-0"> 
                                    <div class="md-form  m-0 p-0">
                                        <input type="text" id="villeFacturation" name="villeFacturation" class="form-control">
                                        <label for="villeFacturation">Ville <span class="deep-orange-text">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <div class="row m-0 p-0">
                                <div class="col-md-12 m-0 p-0"> 
                                    <div class="md-form m-0 p-0">
                                        <select id="paysFacturation" name="paysFacturation" class="mdb-select">
<?php
                                            foreach ( $pays as $pays ) 
                                            {
?>
                                                <option value=<?php echo $pays->idPays; ?> <?php echo ($pays->nomPays=='France') ? 'selected' : ''; ?> ><?php echo $pays->nomPays; ?></option>
<?php
                                            }
?>
                                        </select>
                                        <label for="paysFacturation">Pays</label>
                                    </div>  
                                </div>
                            </div>


                         <!--   <div class="row m-0 p-0">
                                <div class="col-md-6 m-0 p-0">  
                                    <div class="md-form m-0 p-0">
                                        <input type="text" id="numTvaIntracom" name="numTvaIntracom" class="form-control">
                                        <label for="numTvaIntracom">Numéro de TVA intra-communautaire</label>
                                    </div>
                                </div>
                                <div class="col-md-6 m-0 p-0"> 
                                    <div class="md-form  m-0 p-0">
                                        <input type="text" id="siret" name="siret" class="form-control">
                                        <label for="siret">Numéro Siret <span class="deep-orange-text"></span></label>
                                    </div>
                                </div>
                            </div> -->

                            <div class="row">
                                <div class="col-md-12"> 
                                    <div class="md-form">
                                        <input type="text" id="telephoneFacturation" name="telephoneFacturation" class="form-control">
                                        <label for="telephoneFacturation">Num&eacute;ro de t&eacute;l&eacute;phone</label>
                                    </div>  
                                </div>
                            </div>

<!--                             <div class="row">
                                <div class="col-md-6">                                    
                                    <div class="md-form">
                                        <input type="text" id="emailFacturation" name="emailFacturation" class="form-control" value="<?php echo $user->user_email; ?>">
                                        <label for="emailFacturation">Adresse e-mail <span class="deep-orange-text">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-6">                                    
                                    <div class="md-form">
                                        <input type="text" id="emailConfirmationFacturation" name="emailConfirmationFacturation" class="form-control" value="<?php echo $user->user_email; ?>">
                                        <label for="emailConfirmationFacturation">Confirmation <span class="deep-orange-text">*</span></label>
                                    </div>
                                </div>
                            </div> -->

                            <div class="md-form">
                                <textarea id="descriptionCourtePro" name="descriptionCourtePro" required="required" class="md-textarea form-control" maxlength="140"></textarea>
                                <label for="descriptionCourtePro">Description courte de votre activité, 140 caractères (vous pourrez la compléter par la suite) <span class="red-text">*</span></label>
                            </div>
		            </div>

		            <div class="modal-footer text-xs-center">
                        <input type="hidden" name="idUser" value="<?php echo $currentAuthor->ID; ?>" /> 
	                    <button id="submitDemande" type="submit" class="btn btn-marron ml-0 mr-1">Envoyer</button>
	                    <button class="btn btn-marron m-0 noshadow" data-dismiss="modal"">Annuler</button>
		            </div>	
		        </form>
	        </div>

	    </div>
	</div>