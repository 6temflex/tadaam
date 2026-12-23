<?php
global $wp_query;
extract( $wp_query->query_vars );
//$customDemande	= get_query_var('custom');
//$lePatient		= get_query_var('lePatient');
$l_Objet       = new cPrestation( ['post' => $lobj] );

$tabSousType  = $l_Objet->getTypePrestation();
//print_r($l_Objet);
?>
<div class="card testimonial-card pb-1 mb-2">
    <h4 class="card-title elegant-color white-text mb-0 p-1 ">Détail de la demande
<?php 
    $tmpSlug = $l_Objet->getStatutPrestation();
    $tmpNames = $l_Objet->getStatutPrestationName();
    foreach ($tmpSlug as $key => $value) 
    {

        printf('<span class="float-right badge badge-%s">%s</span>'
                    , $tmpSlug[$key]
                    , $tmpNames[$key]
                );
    }  

?>    	
    </h4>
   

<input type="hidden" name="demandeSousTypePrestationHidden" 	id="demandeSousTypePrestationHidden" 	value="<?php echo $l_Objet->getTypePrestationID(); ?>">

   	<ul class="nav nav-tabs grey lighten-4" id="ciTab" role="tablist">
		<li class="nav-item">
			<a 	class="nav-link active ts-09em" id="ciDetailDemandePrestation-tab" data-toggle="tab" href="#ciDetailDemandePrestationBody" role="tab" aria-controls="ciDetailDemandePrestationBody"
				aria-selected="true">Demande initiale</a>
		</li>
		<li class="nav-item">
				<a 	class="nav-link ts-09em" id="doHRemarqueTab-tab" data-toggle="tab" href="#doHRemarqueTabBody" role="tab" aria-controls="doHRemarqueTabBody"
					aria-selected="false">
					Commentaires
					<?php
						if ($l_Objet->getRemarqueInterne() !="") echo '<i class="fa-thin fa-circle-info " style="color: #e83043;"></i>';
						else echo '<i class=" fa-thin fa-empty-set"></i>';
					?>
				</a>
		</li>
		<li class="nav-item">
			<a 	class="nav-link  ts-09em" 
				id="doStatusTabBody-tab" 
				data-toggle="tab" 
				href="#doStatusTabBody" 
				role="tab" 
				aria-controls="doStatusTabBody"
				aria-selected="true">Statut</a>
		</li>
	</ul>

    <div class="card-body white text-left ts-08em mt-0 p-0 pb-2" >    

			<div class="tab-content p-0" id="ciMyDetailDemandePrestationTabContent">
		  		<div class="tab-pane fade show active px-1" id="ciDetailDemandePrestationBody" role="tabpanel" aria-labelledby="ciDetailDemandePrestation-tab">
<?php
						// ----------------------------------------------------
						// NUMERO DEMANDE
						// ----------------------------------------------------
?>
<br><span class="demandeLabel"><i class="fa fa-calendar mr-1" style="--fa-secondary-color: #e83043;"></i>ID Demande</span>D-<?php echo $l_Objet->ID(); ?>
<?php
						// ----------------------------------------------------
						// getDateCreation
						// ----------------------------------------------------
?>
						<br><span class="demandeLabel"><i class="fa-duotone fa-hashtag mr-1" style="--fa-secondary-color: #e83043;"></i>Date demande</span><?php echo $l_Objet->getDateCreation(); ?>
<?php
						// ----------------------------------------------------
						// saisie Par
						// ----------------------------------------------------
?>
						<br><span class="demandeLabel"><i class="fa-duotone fa-hashtag mr-1" style="--fa-secondary-color: #e83043;"></i>Saisie par : </span><?php echo $l_Objet->getSaisiePar(); ?>
<?php
						// ----------------------------------------------------
						// TYPE
						// ----------------------------------------------------
?>
						<br><span class="demandeLabel"><i class="fa-duotone fa-folder-open mr-1" style="--fa-secondary-color: #e83043";></i>Types demande</span>
						<?php
                            if (is_array($l_Objet->getTypePrestationNAme()))
                            { 
                                echo implode(',', $l_Objet->getTypePrestationNAme() ); 
                            }
							// echo implode(',', $l_Objet->getTypePrestation() ); 
						?> 
						
<?php
							// ----------------------------------------------------
							// Changement possible uniquement si statut = nouveau ou en-etude
							// ----------------------------------------------------
							if ($tmpSlug[0] == "nouveau" || $tmpSlug[0] == "en-etude" || $tmpSlug[0] == "en-cours")
							{
?>
								<a href="#" 
								    title="<?php _e("Changer le type de prestation"  , '6tem9pcn'); ?>"
								    data-toggle = "modal"                                                                             
								        data-target = "#modal-prestation-type-modify" 
								        data-id         = "<?php echo $l_Objet->ID(); ?>"        
								        id          = "pen-prestation-type-modify"
								    ><i class="fa-light fa-pen"></i></a>						
<?php
							}
						// ----------------------------------------------------
						// NB Personnes
						// ----------------------------------------------------
?>
						<hr>
<?php
						// ----------------------------------------------------
						// Changement possible uniquement si statut = nouveau ou en-etude
						// ----------------------------------------------------
						if (true)//($tmpSlug[0] == "nouveau" || $tmpSlug[0] == "en-etude" || $tmpSlug[0] == "en-cours")
						{
?>
							<span class=" float-right ">
								<a 	href="<?php echo get_home_url()."/modifier-une-demande-de-prestation/?cID=".$l_Objet->ID();?>" 
									title="Modifier ces données" 
									class="float-right black-text"><i class="fa-solid fa-pen " style="--fa-secondary-color: #e83043;"></i></a>
<?php
						}
?>							
						<span class="demandeLabel"><i class="fa-duotone fa-people mr-1" style="--fa-secondary-color: #e83043;"></i>Nb personnes</span><?php echo $l_Objet->getNbPersonnes(); ?>

<?php
						// ----------------------------------------------------
						// LIEU
						// ----------------------------------------------------
?>
						<br><span class="demandeLabel"><i class="fa-duotone  fa-location-dot mr-1" style="--fa-secondary-color: #e83043;"></i>Prise en charge</span><?php echo $l_Objet->getLieu(); ?>

<?php
						// ----------------------------------------------------
						// Date désirée / Heure désirée
						// ----------------------------------------------------
?>
						<br><span class="demandeLabel"><i class="fa-duotone  fa-alarm-clock mr-1" style="--fa-secondary-color: #e83043;"></i>Date désirée</span><?php echo $l_Objet->getDateDesiree(); ?> - Heure :  <?php echo $l_Objet->getHeureDesiree(); ?>

<?php
						// ----------------------------------------------------
						// OPTIONS
						// ----------------------------------------------------
?>
						<br><span class="demandeLabel"><i class="fa-duotone  fa-option mr-1" style="--fa-secondary-color: #e83043;"></i>Options</span><?php echo $l_Objet->getOptions(); ?>
<?php
						// ----------------------------------------------------
						// getDestination
						// ----------------------------------------------------
?>
						<br><span class="demandeLabel"><i class="fa-duotone  fa-option mr-1" style="--fa-secondary-color: #e83043;"></i>Destination</span><?php echo $l_Objet->getDestination(); ?>
<?php
						// ----------------------------------------------------
						// Commentaires
						// ----------------------------------------------------
?>
						<br><span class="demandeLabel"><i class="fa-duotone  fa-comment mr-1" style="--fa-secondary-color: #e83043;"></i>Commentaires</span><?php echo $l_Objet->getCommentaires(); ?>

						<hr>
<?php
					// -------------------------------- 
					// COMMISSIONABLE ?
					// -------------------------------- 
?>			
					<div class="row m-0 p-0 ">
						<div class="col-md-4 p-0 m-0 demandeLabel"><i class="fa-duotone  fa-money-bill-1-wave mr-1" style="--fa-secondary-color: #e83043;"></i><?php _e("Commissionnable","6tem9pcn"); ?></div>
						<div class="col-md-6 m-0 p-0">
			        		<select class="custom-select custom-select-sm p-0 pl-1 m-0 ts-08em" 
			        				name="demandeCommissionnable" 
			        				id="demandeCommissionnable"
			        				style="height: calc(1em + 0.5rem + 2px);"
			        				>
			        			<option value="-"><?php _e("Choisir une option","6tem9pcn");  ?></option>
			        			<option value="1" <?php selected($l_Objet->getCommissionnable() , 1); ?> ><?php _e("Oui","6tem9pcn"); ?></option>
			        			<option value="0" <?php selected($l_Objet->getCommissionnable() , 0); ?> ><?php _e("Non","6tem9pcn"); ?></option>
			        		</select>
			        	</div>
			        </div>
<?php
					// -------------------------------- 
					// PRESTATAIRE CHOISI
					// -------------------------------- 
					$canModify = ($tmpSlug[0] == "nouveau" || $tmpSlug[0] == "en-etude" || $tmpSlug[0] == "en-cours" || $tmpSlug[0] == "devis-envoye");
?>			
					<div class="row m-0 p-0  pt-05"> 
						<div class="col-md-4 p-0 m-0 demandeLabel"><i class="fa-duotone  fa-circle-dollar mr-1" style="--fa-secondary-color: #e83043;"></i><?php _e("Prestataire","6tem9pcn"); ?></div>
						<div class="col-md-6 m-0 p-0">
		                <select
		                		class 	="form-control form-control-sm m-0 p-0 pl-1 ts-08em" 
		                		name 	="demandePrestataireChoisi" 
		                		id 		="demandePrestataireChoisi-specialCI" 		                		
		                		style="height: calc(1em + 0.5rem + 2px);"
		                		<?php 
		                			if (!$canModify) echo " disabled readonly ";
		                		?>
		                		>
		                		<option value="0" <?php if ($l_Objet->getPrestataireChoisi() == 0 || $l_Objet->getPrestataireChoisi() == "") echo "selected" ; ?> >Choisir un prestataire<?php echo $l_Objet->getPrestataireChoisi(); ?></option>
<?php
								// ------------------------------------
						        // SEULEMENT CEUX QUI ONT UNE PRESTA DU SOUSTYPE
						        // ------------------------------------
								
						        // d'abord on récupere les services du sous type
						        $the_services_id = new WP_Query( 
						                                    array(
						                                        'post_type' => array(CPT_Service::fGetSlug()),
						                                        'tax_query' => array(
						                                            array(
						                                                'taxonomy' => 'type-prestataire',
						                                                'field' => 'slug',
						                                                'terms' => $tabSousType[0],
						                                                'fields' => 'ids',
						                                            ),
						                                        ),  
						                                        ) 
						                                );
						        $post_ids = wp_list_pluck( $the_services_id->posts, 'ID' );

						        $args = array();
						        # All the parameters for the request
						        $args['post_type'] = CPT_Prestataire::fGetSlug();
						        $args['paged'] = $paged;
						        $args['orderby'] = 'title';
						        $args['posts_per_page'] = 300;
						        $args['order'] = 'ASC';

						        # Do the request
						        $queryPost = new WP_Query( $args );
						        if ( $queryPost->have_posts() )
						        {
						            while ($queryPost->have_posts()) : $queryPost->the_post();
						                $tmpPresta = new cPrestataire(["post"=>$post]);
						                $sesServices = $tmpPresta->getTabServices();

						                $commonValues = array_intersect($sesServices, $post_ids);
						                if (!empty($commonValues)) 
						                {
?>                	
                   							<option value="<?php echo $post->ID; ?>" <?php selected($l_Objet->getPrestataireChoisi(),$post->ID , true); ; ?> ><?php echo $post->post_title; ?></option>
<?php                    
						                }
						            endwhile;
        						}
?>        	                		
		                </select>
						</div>
					</div>
<?php
					// -------------------------------- 
					// Service CHOISI
					// -------------------------------- 
					$canModify = ($tmpSlug[0] == "nouveau" || $tmpSlug[0] == "en-etude" || $tmpSlug[0] == "en-cours" || $tmpSlug[0] == "devis-envoye");
?>			
					<div class="row m-0 p-0  pt-05">
						<div class="col-md-4 p-0 m-0 demandeLabel"><i class="fa-duotone  fa-circle-dollar mr-1" style="--fa-secondary-color: #e83043;"></i><?php _e("Service","6tem9pcn"); ?></div>
						<div class="col-md-6 m-0 p-0" id="ciDemandeService">
<?php 
							// -------------------------------- ------------------ 
							// SEULEMENT SI ON A DEJA UN PRESTATAIRE CHOISI
							// --------------------------------------------------  
							if ($l_Objet->getPrestataireChoisi() != 0 && $l_Objet->getPrestataireChoisi() != "")
							{
?>								 
				                <select
				                		class 	="form-control form-control-sm m-0 p-0 pl-1 ts-08em" 
				                		name 	="demandeServiceChoisi" 
				                		id 		="demandeServiceChoisi" 		                		
				                		style="height: calc(1em + 0.5rem + 2px);"
				                		<?php 
				                			if (!$canModify) echo " disabled readonly ";
				                		?>
				                		>
				                		<option value="0" <?php if ($l_Objet->getServiceChoisi() == 0 || $l_Objet->getServiceChoisi() == "") echo "selected" ; ?> >Choisir un service</option>
<?php
										
										$tmpPresta = new cPrestataire(["ID" => $l_Objet->getPrestataireChoisi()]);
										$tmpServices = $tmpPresta->getTabServices();
									    $tabIdTerms = array();
									    foreach( $tmpServices as $key => $unservice )
									    {
									        $tmpService = new cService(["ID" => $unservice]);
									        // ----------------------------------------------------------------------------
									        // si le service est inactif on passe au suivant
									        // ----------------------------------------------------------------------------
									        if ($tmpService->getPostStatus() != "publish") continue;
									        // ----------------------------------------------------------------------------
									        // si on souhaite un type de presta particulier
									        // ----------------------------------------------------------------------------
									        if (isset($tabSousType[0]) && $tabSousType[0] > 0)
									        {
									           // if ($tmpService->getTypePrestationID() != $tabSousType[0]) continue;
									            if ($tmpService->getTypePrestation() != $tabSousType[0]) continue;

									        }
?>									        									        
									        <option value="<?php echo $unservice; ?>"
									        		<?php selected($unservice , $l_Objet->getServiceChoisi() , true ); ?>
									        		><?php echo ucfirst(strtolower( get_the_title($unservice) ) ); ?></option>
<?php									        
									    }                   
?>        	                		
				                </select>
<?php
							}
?>				                
						</div>
					</div>

<?php
					// -------------------------------- 
					// MONTANT HT
					// -------------------------------- 
					$canModify = ($tmpSlug[0] == "nouveau" || $tmpSlug[0] == "en-etude" || $tmpSlug[0] == "en-cours" || $tmpSlug[0] == "devis-envoye" || $tmpSlug[0] == "devis-accepte");

?>			
					<!-- <div class="row m-0 p-0  pt-05">
						<div class="col-md-4 p-0 m-0 demandeLabel"><i class="fa-duotone  fa-circle-dollar mr-1" style="--fa-secondary-color: #e83043;"></i><?php _e("Tarif HT","6tem9pcn"); ?></div>
						<div class="col-md-6 m-0 p-0"> -->
		                <input 	type 	="hidden" 
		                		class 	="form-control form-control-sm m-0 p-0 pl-1 ts-08em b-0" 
		                		name 	="demandeMontantHT" 
		                		id 		="demandeMontantHT" 
		                		readonly disabled
		                		value 	="<?php echo $l_Objet->getMontantHT(); ?>"
		                		style="height: calc(1em + 0.5rem + 2px); "
		                		 onkeyup="if(this.value<0){this.value= this.value * -1}"

		                		<?php 
		                			if (!$canModify) echo " disabled readonly ";
		                		?>
		                		>
					<!-- 	</div>
					</div> -->
<?php
					// -------------------------------- 
					// MNTANT TTC
					// -------------------------------- 
					$canModify = ($tmpSlug[0] == "nouveau" || $tmpSlug[0] == "en-etude" || $tmpSlug[0] == "en-cours" || $tmpSlug[0] == "devis-envoye" || $tmpSlug[0] == "devis-accepte");
?>			
					<div class="row m-0 p-0  pt-05">
						<div class="col-md-4 p-0 m-0 demandeLabel"><i class="fa-duotone  fa-circle-dollar mr-1" style="--fa-secondary-color: #e83043;"></i><?php _e("Tarif TTC","6tem9pcn"); ?></div>
						<div class="col-md-6 m-0 p-0">
		                <input 	type 	="text" 
		                		class 	="form-control form-control-sm m-0 p-0 pl-1 ts-08em" 
		                		name 	="demandeMontantTTC" 
		                		id 		="demandeMontantTTC" 
		                		value 	="<?php echo $l_Objet->getMontantTTC(); ?>"
		                		style="height: calc(1em + 0.5rem + 2px);"
		                		min="0" onkeyup="if(this.value<0){this.value= this.value * -1}"
		                		

		                		<?php 
		                			if (!$canModify) echo " disabled readonly ";
		                		?>
		                		>
						</div>
					</div>

<?php
					// -------------------------------- 
					// QTT
					// -------------------------------- 
					$canModify = ($tmpSlug[0] == "nouveau" || $tmpSlug[0] == "en-etude" || $tmpSlug[0] == "en-cours" || $tmpSlug[0] == "devis-envoye" || $tmpSlug[0] == "devis-accepte");
?>			
					<div class="row m-0 p-0  pt-05">
						<div class="col-md-4 p-0 m-0 demandeLabel"><i class="fa-duotone  fa-circle-dollar mr-1" style="--fa-secondary-color: #e83043;"></i><?php _e("Quantite","6tem9pcn"); ?></div>
						<div class="col-md-6 m-0 p-0">
		                <input 	type 	="text" 
		                		class 	="form-control form-control-sm m-0 p-0 pl-1 ts-08em" 
		                		name 	="demandeQuantite" 
		                		id 		="demandeQuantite" 
		                		value 	="<?php echo $l_Objet->getQuantite(); ?>"
		                		style="height: calc(1em + 0.5rem + 2px);"
		                		min="0.01" step="0.01" onkeyup="if(this.value<0){this.value= this.value * -1}"

		                		<?php 
		                			if (!$canModify) echo " disabled readonly ";
		                		?>
		                		>
						</div>
					</div>	
<?php
					// -------------------------------- 
					// Calculate commission
					// -------------------------------- 
?>			
					<div class="row m-0 p-0  pt-05">
						<div class="col-md-4 p-0 m-0 demandeLabel"><i class="fa-duotone  fa-circle-dollar mr-1" style="--fa-secondary-color: #e83043;"></i><?php _e("Calcul commission","6tem9pcn"); ?></div>
						<div class="col-md-6 m-0 p-0"><span id="zoneDemandeCommission" ><?php echo $l_Objet->calculateCommission(); ?></span> € 
							<span class="text-muted">(<?php 
								if ($l_Objet->getBaseCalculCommission() == "quantite")
								{
									echo $l_Objet->getMontantCommission().' par quantité'; 
								} 
								else
								{
									echo $l_Objet->getPourcentageCommission().'% sur '.$l_Objet->getBaseCalculCommission() ;
								}
								?>)</span>
						</div>
						<span class="text-muted italic ts-08em">Note : ce calcul rapide ne fonctionne pas si le service a été modifié</span>

					</div>	

								
    		</div>    		
<?php
			// -------------------------------- 
			// 2EME ONGLET
			// -------------------------------- 
?>	
	  		<div class="tab-pane fade show p-0" id="doHRemarqueTabBody" role="tabpanel" aria-labelledby="doHRemarqueTab-tab">
		  		<div class="row p-1">
	<?php
					// -------------------------------- 
					// REMARQUES INTERNE
					// -------------------------------- 
	?>			
					<div class="col-md-12">
						<label for="demandeRqueInterne"><?php _e("Commentaires Internes (non visibles par le résident)","6tem9pcn"); ?></label>
						<textarea 
				        	id 		= "demandeRqueInterne" 
				        	class 	= "form-control z-depth-1 demandeRqueInterne m-0 " 
				        	name 	= "demandeRqueInterne" 
				        	rows 	= "3"  
				        	><?php echo $l_Objet->getRemarqueInterne(); ?></textarea>
					</div>
				</div>
	  		</div>

<?php
			// -------------------------------- 
			// 3EME ONGLET
			// -------------------------------- 
?>	
	  		<div class="tab-pane fade show p-0" id="doStatusTabBody" role="tabpanel" aria-labelledby="doStatusTab-tab">
		  		<div class="row p-1">

<?php
					// -------------------------------- 
					// NOUVEAU STATUT ?
					// -------------------------------- 
	
?>			
					<div class="col-md-12">
<?php
						$taxCategories = 'statut-prestation';
				        $tabAllTermsCategoryNews = get_terms(array('taxonomy' => $taxCategories, 'hide_empty' => false , "parent" => 0 ,'orderby'           => 'name', 
                    'order'             => 'ASC',));
				        if ( !empty($tabAllTermsCategoryNews) && ! is_wp_error( $tabAllTermsCategoryNews ) ) 
				        {
				          	$tmpStatuts = $l_Objet->getStatutPrestation();
?>
							<label for="demandeStatut"><?php _e("Changer le statut","6tem9pcn"); ?><br>
								<span class="text-muted">Note : attention changer de statut peut avoir des impacts sur le processus (devis/mails/etc). Vérifiez que le changement est nécessaire.</span>
							</label>
		        			<select class="custom-select custom-select-sm" name="demandeStatut" id="demandeStatut">
<?php                        	
			              	$tabIdTerms = array();
			              	foreach( $tabAllTermsCategoryNews as $category )
			              	{
?>
								<option value="<?php echo $category->slug ; ?>"
										<?php 
			              					if ($category->slug == "termine") continue;
											if ($tmpStatuts[0] == $category->slug ) echo ' selected=selected" ';
										?>
									><?php echo $category->name ; ?></option>
<?php                        	 	
              	 			}
?>
							</select>
<?php                        	 
          				}

          				//$l_Objet->statistiquesCreate();
          				//$l_Objet->statistiquesRemove();
?>						
					</div>	
		  		</div>
	  		</div>




  			
    	</div>
    </div>

</div>


<?php 
     get_template_part( 'admin/modals/modal', 'prestation-type-modify' );
?>

<script>
	$(document).on('change', '#demandeMontantTTC', function() 
    {
        var ht         =  $('#demandeMontantHT').val();
        //var leType            =  $('#demandeTypePrestation').val();
        //var ttc        =  ht*1.2;
       	//$('#demandeMontantTTC').val(ttc);

    
        var laPrestationID         =  <?php echo $l_Objet->ID(); ?>;
        var ttc        =   $('#demandeMontantTTC').val();
        var qtt    =   $('#demandeQuantite').val();

       	$.ajax({
	              url: '/wp-content/plugins/6tem9pcn/ajax/prestations/calculateCommission.php',
	              type: 'POST',//form.method,
	              data: {    laPrestationID : laPrestationID 
	              				, ht : ht
	              				, ttc : ttc
	              				, qtt : qtt
	              			},
	             
	              beforeSend: function() {
	                  
	              },
	              error: function(resultError) {
	                  
	              },
	              success: function(data) {
	                  //console.log(data);
	                  if (data.success )
	                  {
	                  
	                      $('#zoneDemandeCommission').html(data.montantCommission);
	                  }
	                  return false;  // Stop form submit  
	              }    
		        });
    }); 

	$(document).on('change', '#demandeQuantite', function() 
    {
        var ht         =  $('#demandeMontantHT').val();
        //var leType            =  $('#demandeTypePrestation').val();
        var ttc        =  $('#demandeMontantTTC').val();

    
        var laPrestationID         =  <?php echo $l_Objet->ID(); ?>;
        var qtt    =   $('#demandeQuantite').val();

       	$.ajax({
	              url: '/wp-content/plugins/6tem9pcn/ajax/prestations/calculateCommission.php',
	              type: 'POST',//form.method,
	              data: {    laPrestationID : laPrestationID 
	              				, ht : ht
	              				, ttc : ttc
	              				, qtt : qtt
	              			},
	             
	              beforeSend: function() {
	                  
	              },
	              error: function(resultError) {
	                  
	              },
	              success: function(data) {
	                  //console.log(data);
	                  if (data.success )
	                  {
	                  
	                      $('#zoneDemandeCommission').html(data.montantCommission);
	                  }
	                  return false;  // Stop form submit  
	              }    
		        });
    }); 
</script>

