<?php
global $wp_query;
extract( $wp_query->query_vars );
$customPatient 	= get_query_var('customPatient');
//$lePatient		= get_query_var('lePatient');
$LeCLIENT       = new cClient( ['post' => $lePatient] );


?>
<div class="card grey lighten-2 testimonial-card mt-2">

  </li>

    <div class="avatar mx-auto white">
<?php
		// ----------------------------------------------------
		// IMAGE DE LA PERSONNE
		// ----------------------------------------------------
		$image_a_aff = _IMG_NO_IMG_;
		if ($LeCLIENT->o_Appartement != NULL)
		{
			 if ($LeCLIENT->o_Appartement->o_Residence != NULL)
			 {
			    $image_a_aff =  $LeCLIENT->o_Appartement->o_Residence->getLogo( ' br-50 img-thumbnail');
			 }
		}
// 		if ( has_post_thumbnail($lePatient->ID) ) 
// 		{
// 			$image_a_aff = get_the_post_thumbnail_url($lePatient->ID, array(50,50));
// 		}
// 		else 
// 		{
			
// 		}
// 
		echo $image_a_aff;
?>												
  		<!-- <img src="<?php echo $image_a_aff; ?>" class="rounded-circle  img-responsive" alt="avatar"> -->
  		
  	
      	
    </div>
    <h4 class="card-title grey lighten-2 mb-0 p-05">
<?php
		// ----------------------------------------------------
		// NOM
		// ----------------------------------------------------
?>		      	
      	<input type="text" id="consultationPrenomNom" name="consultationPrenomNom" value="<?php echo $LeCLIENT->getPrenomNom(); ?>" class="b-0 autoSaveForm transparent font-weight-bold w100"><br>
<?php
		// ----------------------------------------------------
		// SEXE
		// ----------------------------------------------------
?>  	
		<span class="badge badge-light badge-pill "><?php echo $LeCLIENT->getIconSexe(''); ?></span>

<?php
		echo $LeCLIENT->getMyAppartementNom()." - ";
		echo $LeCLIENT->getMyResidenceNom();
		// ----------------------------------------------------
		// A RISQUE
		// ----------------------------------------------------
?>  		
		<?php //echo $LeCLIENT->getIconARisque('text-danger'); ?>                                                
<?php
		// ----------------------------------------------------
		// ABO ?
		// ----------------------------------------------------
/*
?>
		<a type="button" id="CI-isAbonne" href="#" data-toggle="modal" data-target="#modal-add-abo" title="<?php echo $menu['add-abo']['title']; ?>" ><?php echo $LeCLIENT->getIconAbonne(); ?> </a>
<?php
*/
		// ----------------------------------------------------
		// TAILLE/POIDS/AGE
		// ----------------------------------------------------
?>	   
    </h4>
   
   	<ul class="nav nav-tabs grey lighten-4" id="ciTab" role="tablist">
		<li class="nav-item">
			<a 	class="nav-link active ts-09em" id="ciClient-tab" data-toggle="tab" href="#ciClientBody" role="tab" aria-controls="ciClientBody"
				aria-selected="true">Données client</a>
		</li>
		<!-- <li class="nav-item">
			<a 	class="nav-link ts-09em" id="ciPatho-tab" data-toggle="tab" href="#ciPathoBody" role="tab" aria-controls="ciPathoBody"
				aria-selected="false">Divers</a>
		</li> -->
	</ul>

   
    <div class="card-body white text-left ts-08em mt-0 p-0" >    

		<div class="tab-content p-0" id="ciMMyTabContent">
	  		<div class="tab-pane fade show active px-1" id="ciClientBody" role="tabpanel" aria-labelledby="ciClient-tab">

<?php
		// ----------------------------------------------------
		// DDN
		// ----------------------------------------------------
/*
?>
      	<i class="fas fa-birthday-cake mr-1"></i><input type="text" id="consultationDDN" name="consultationDDN" value="<?php echo $LeCLIENT->getDDN(); ?>" class="b-0 autoSaveForm transparent" style="width:80%">
<?php
*/
		// ----------------------------------------------------
		// TEL
		// ----------------------------------------------------
?>
		<br><i class="fas fa-phone mr-1"></i><input readonly disabled type="text" id="consultationTel" name="consultationTel" value="<?php echo $LeCLIENT->getTelephone(); ?>" class="b-0 autoSaveForm transparent" style="width:80%">
<?php
		// ----------------------------------------------------
		// EMAIL
		// ----------------------------------------------------
?>
		<br><i class="fas fa-envelope mr-1"></i><input readonly disabled type="email" id="consultationEmail" name="consultationEmail" value="<?php echo $LeCLIENT->getEmail(); ?>" class="b-0 autoSaveForm transparent" style="width:80%">
<?php
		// ----------------------------------------------------
		// ADRESSE
		// ----------------------------------------------------
/*
?>
		<br><i class="fas fa-map-marker-alt mr-1"></i>
		<input type="text" id="consultationRue" name="consultationRue" value="<?php echo $LeCLIENT->getRue(); ?>" class="b-0 autoSaveForm transparent" style="width:80%"><br>
		<input type="text" id="consultationCP" name="consultationCP" value="<?php echo $LeCLIENT->getCodePostal(); ?>" class="b-0 autoSaveForm transparent ml-2 " style="width:20%"> 
		<input type="text" id="consultationVille" name="consultationVille" value="<?php echo $LeCLIENT->getVille(); ?>" class="b-0 autoSaveForm transparent" style="width:60%">
<?php
*/
		// ----------------------------------------------------
		// PROFESSION
		// ----------------------------------------------------
/*
?>
		<br><i class="fas fa-briefcase mr-1" data-toggle="popover-hover"  data-content="Profession"></i><input type="text" id="consultationProfession" name="consultationProfession" value="<?php echo $LeCLIENT->getProfession(); ?>" class="b-0 autoSaveForm transparent" style="width:80%">
<?php
*/
		
?>
		</p>
<?php
		// ----------------------------------------------------
		// EMAILS OUI/NON
		// ----------------------------------------------------
?>
		<hr><p class="m-0">Accepte de recevoir : 
		<div class="custom-control custom-switch">
			<div class="row">
				<div class="col-md-6">
				  	<input 	type="checkbox" 
				  			class=" autoSaveForm custom-control-input" 
				  			id="consultationEmailAutorise" 
				  			name="consultationEmailAutorise"
				  			value='1' 
				  			readonly
						  	disabled="disabled" 
				  			<?php if ($LeCLIENT->isEmailAutorise()) echo ' checked '; ?>
				  			>
				  	<label class="ts-08em custom-control-label" for="consultationEmailAutorise">Email</label>
				</div>
		 		<div class="col-md-6">
				  	<input 	type="checkbox" 
						  	class="autoSaveForm custom-control-input" 
						  	id="consultationSMSAutorise" 
						  	name="consultationSMSAutorise"
						  	value='1' 
				  			readonly
						  	disabled="disabled" 
				  			<?php if ($LeCLIENT->isSMSAutorise()) echo ' checked '; ?>
				  			>
				  	<label class="ts-08em custom-control-label" for="consultationSMSAutorise">SMS</label>
				</div>

		 		<div class="col-md-6">
				  	<input 	type="checkbox" 
						  	class="autoSaveForm custom-control-input" 
						  	id="consultationAppelsAutorise" 
						  	name="consultationAppelsAutorise"
						  	value='1' 
						  	readonly
						  	disabled="disabled" 
				  			
				  			<?php if ($LeCLIENT->isAppelAutorise()) echo ' checked '; ?>
				  			>
				  	<label class="ts-08em custom-control-label" for="consultationAppelsAutorise">Appels</label>
				</div>

		 		<div class="col-md-6">
				  	<input 	type="checkbox" 
						  	class="autoSaveForm custom-control-input" 
						  	id="consultationWhatsappAutorise" 
						  	name="consultationWhatsappAutorise"
						  	value='1' 
						  	readonly
						  	disabled="disabled" 
				  			<?php if ($LeCLIENT->isWhatsappAutorise()) echo ' checked '; ?>
				  			>
				  	<label class="ts-08em custom-control-label" for="consultationWhatsappAutorise">Whatsapp</label>
				</div>

			</div>
		</div>
		</p>
    		</div>

  			<div class="tab-pane fade show p-0" id="ciPathoBody" role="tabpanel" aria-labelledby="ciPatho-tab">
			    <table id="tablePreview" class="table table-striped table-sm ">
			    	<tbody>
<?php
/*
						// ----------------------------------------------------
						// 
						// ----------------------------------------------------
						$actuelPathologies 			= $LeCLIENT->getTabPathologies();
						$actuelPathologiesContent 	= $LeCLIENT->getTabPathologiesContent();
						

						foreach ($actuelPathologies as $key => $une_patho) 
						{
							echo '<tr>';
							echo '<td class="ts-08em py-0" width="50%" >'. $LeCLIENT->getOnePathologieName($une_patho).'<br><span class="em ts-7em text-muted">('. $LeCLIENT->getOnePathologieFamilyName($une_patho).')</span></td>';
							echo '<td class="ts-08em py-0">'. $actuelPathologiesContent[$une_patho].'</td>';
							echo '</tr>';
						}
*/
?>
					</tbody>
				</table>
    		</div>
    	</div>
    </div>

</div>
