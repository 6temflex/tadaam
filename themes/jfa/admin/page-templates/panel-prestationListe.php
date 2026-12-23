<?php
$initialpost = $post;

/*
global $wp_query,$menu;
extract( $wp_query->query_vars );
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');


$LeCLIENT = get_query_var('LeCLIENT');
$customPatient = $LeCLIENT->getCustom();//get_query_var('customPatient');
// ------------------------------------------------------------
// Recupération de ses prestations
// ------------------------------------------------------------
$tabRdv["nouveau"] = $LeCLIENT->getTabMyPrestations(["nouveau"]);//getTabHistoryRDVReverse();
$tabRdv["en-cours"] = $LeCLIENT->getTabMyPrestations(["en-cours"]);//getTabHistoryRDVReverse();
$tabRdv["devis-envoye"] = $LeCLIENT->getTabMyPrestations(['devis-envoye']);//getTabHistoryRDVReverse();
$tabRdv["devis-accepte"] = $LeCLIENT->getTabMyPrestations(['devis-accepte']);//getTabHistoryRDVReverse();
$tabRdv["devis-refuse"] = $LeCLIENT->getTabMyPrestations(['devis-refuse']);//getTabHistoryRDVReverse();
$tabRdv["en-cours-de-prestation"] = $LeCLIENT->getTabMyPrestations(['en-cours-de-prestation']);//getTabHistoryRDVReverse();

$tabRdv["termine"] = $LeCLIENT->getTabMyPrestations(["termine","refuse"]);//getTabHistoryRDVReverse();
// ------------------------------------------------------------
// NB de ses prestations
// ------------------------------------------------------------
$nNouveau = $tabRdv["nouveau"]->found_posts;
$nEnCours = $tabRdv["en-cours"]->found_posts;
$nDevisEnvoyes = $tabRdv["devis-envoye"]->found_posts;
$nDevisAcceptes = $tabRdv["devis-accepte"]->found_posts;
$nDevisRefuses = $tabRdv["devis-refuse"]->found_posts;
$nDevisEnCoursPrestation = $tabRdv["en-cours-de-prestation"]->found_posts;
$nTermine = $tabRdv["termine"]->found_posts;
$titleonglet = [];
// ------------------------------------------------------------
// Titre des onglets
// ------------------------------------------------------------
$titleonglet["nouveau"] = __('Nouvelles demandes de prestations','6tem9pcn');
$titleonglet["en-cours"] = __('Prestations en cours d\'étude','6tem9pcn');
$titleonglet["devis-envoye"] = __('Devis envoyés','6tem9pcn');
$titleonglet["devis-refuse"] = __('Devis refusés','6tem9pcn');
$titleonglet["devis-accepte"] = __('Devis acceptés','6tem9pcn');
$titleonglet["en-cours-de-prestation"] = __('En prestation','6tem9pcn');
$titleonglet["termine"] = __('Prestations traitées','6tem9pcn');

// 	En attente Prestataires	Devis en Préparation	Devis envoyé	Devis accepté	"Prestation
// en cours / a suivre"	Prestation terminée	Prestation refusée

?>
<div class="card pb-0 ">
	<div class="card-header rgba-black-strong white-text b-0 ">
		<h4 class="card-title font-weight-bold">
			<i class="fas fa-file-medical-alt mr-1"></i><?php _e("Liste de ses prestations","6tem9pcn"); ?></h4>
	</div>
 	<div class="card-body rgba-black-strong  p-0">	  
    	<ul class="nav nav-tabs" id="myTabRdv" role="tablist">
			<li class="nav-item" role="presentation">
				<a 	class 			= "tab-nouveau  ts-08em active nav-link" 
							id 				= "tab-nouveau" 
							data-toggle		= "tab" 
							href 			= "#contentPresta-nouveau" 
							role 			= "tab" 
							aria-controls	= "contentPresta-nouveau"
							aria-selected 	="true"
						>Nouvelles <span class="badge badge-pill badge-light"><?php echo $nNouveau; ?></span>
						</a>
			</li>
			<li class="nav-item" role="presentation">
				<a 	class 			= "tab-en-cours  ts-08em nav-link" 
							id 				= "tab-en-cours" 
							data-toggle		= "tab" 
							href 			= "#contentPresta-en-cours" 
							role 			= "tab" 
							aria-controls	= "contentPresta-en-cours"
							aria-selected 	="true"
						>En étude <span class="badge badge-pill badge-light"><?php echo $nEnCours; ?></span>
						</a>
			</li>

			<li class="nav-item" role="presentation">
				<a 	class 			= "tab-devis-envoye ts-08em nav-link" 
							id 				= "tab-devis-envoye" 
							data-toggle		= "tab" 
							href 			= "#contentPresta-devis-envoye" 
							role 			= "tab" 
							aria-controls	= "contentPresta-devis-envoye"
							aria-selected 	="true"
						>Devis Envoyés <span class="badge badge-pill badge-light"><?php echo $nDevisEnvoyes; ?></span>
						</a>
			</li>

			<li class="nav-item" role="presentation">
				<a 	class 			= "tab-devis-accepte ts-08em nav-link" 
							id 				= "tab-devis-accepte" 
							data-toggle		= "tab" 
							href 			= "#contentPresta-devis-accepte" 
							role 			= "tab" 
							aria-controls	= "contentPresta-devis-accepte"
							aria-selected 	="true"
						>Devis acceptés <span class="badge badge-pill badge-light"><?php echo $nDevisAcceptes; ?></span>
						</a>
			</li>
			<li class="nav-item" role="presentation">
				<a 	class 			= "tab-devis-refuse ts-08em nav-link" 
							id 				= "tab-devis-refuse" 
							data-toggle		= "tab" 
							href 			= "#contentPresta-devis-refuse" 
							role 			= "tab" 
							aria-controls	= "contentPresta-devis-refuse"
							aria-selected 	="true"
						>Devis Refusés <span class="badge badge-pill badge-light"><?php echo $nDevisRefuses; ?></span>
						</a>
			</li>
			<li class="nav-item" role="presentation">
				<a 	class 			= "tab-en-cours-de-prestation ts-08em nav-link" 
							id 				= "tab-en-cours-de-prestation" 
							data-toggle		= "tab" 
							href 			= "#contentPresta-en-cours-de-prestation" 
							role 			= "tab" 
							aria-controls	= "contentPresta-en-cours-de-prestation"
							aria-selected 	="true"
						>En prestation <span class="badge badge-pill badge-light"><?php echo $nDevisEnCoursPrestation; ?></span>
						</a>
			</li>
			<li class="nav-item" role="presentation">
				<a 	class 			= "tab-refuse ts-08em nav-link" 
							id 				= "tab-termine" 
							data-toggle		= "tab" 
							href 			= "#contentPresta-termine" 
							role 			= "tab" 
							aria-controls	= "contentPresta-termine"
							aria-selected 	="true"
						>Anciennes <span class="badge badge-pill badge-light"><?php echo $nTermine; ?></span>
						</a>
			</li>
    	</ul>
<?php
		# -----------------------------------------------
		# - LES DIFFERENTS ONGLETS
		# -----------------------------------------------
?>
    	<div class="tab-content b-1 mb-0 z-depth-2 white" id="myRdvContent">
<?php
			# -----------------------------------------------
			# - EN COURS
			# -----------------------------------------------
			foreach ($tabRdv as $key => $leTab) 
			{
						
?>    		
			<div class="tab-pane fade show <?php if ($key=="nouveau") echo "active" ;?>"
			    id="contentPresta-<?php echo $key; ?>"
			    role="tabpanel"
			    aria-labelledby="contentPresta-<?php echo $key; ?>"
			  >
			    <h2><?php echo $titleonglet[$key]; ?></h2>
				<table  class="table table-striped  table-sm  table-hover">
                    <thead>
                        <tr>
                            <th class="align-middle text-center bold">Date demande</th>
                            <th class="align-middle text-center bold">Date Exécution</th>
                            <th class="align-middle text-center bold">Type</th>
                            <th class="align-middle text-center bold">Montant TTC</th>
                            <th class="align-middle text-center bold">Statut</th>                                            
                            <th class="align-middle text-center bold"></th>                                            
                        </tr>
                    </thead>
                    <tbody> 
<?php			    

				if ($leTab != false)
				{
					$cpt_rdv = 0;
					//print_r($tabRdv);
		            while ($leTab->have_posts()) : $leTab->the_post();		            	
		        	//foreach ($tabRdv as $key => $rdvID) 
		            	$l_Objet = new cPrestation(['post' => $post]);
		            	$tmpStatut= $l_Objet->getStatutPrestation();
?>
                    	<tr>
                    		<td class="align-middle text-center"><?php echo $l_Objet->getDateCreation(); ?></td>

<?php
                                                        // -----------------------------------------------------------------
                                                        // DATE DESIREE
                                                        // -----------------------------------------------------------------
?>                                                        
                                                        <td class="align-middle text-center ts-08em ">
                                                                <?php 
                                                                    if ($l_Objet->getDateDesiree())
                                                                    {
                                                                        $tmpdate = DateTime::createFromFormat('d/m/Y', $l_Objet->getDateDesiree());
                                                                        
                                                                        echo utf8_encode( strftime("%A %d %B %Y", strtotime($tmpdate->format('Y-m-d'))) );
                                                                        
                                                                        if ($l_Objet->getHeureDesiree()) echo "<br>à ".$l_Objet->getHeureDesiree();
                                                                    }
                                                                ?> 
                                                        </td> 
                    		<td class="align-middle text-center"><?php echo implode(',', $l_Objet->getTypePrestation() ); ?></td>
                    		<td class="align-middle text-center"><?php echo $l_Objet->getMontantTTC()." €" ; ?></td>
                    		<td class="align-middle text-center">
                                <?php 
                                    
                                    $tmpSlug = $l_Objet->getStatutPrestation();
                                    $tmpNames = $l_Objet->getStatutPrestationName();
                                    foreach ($tmpSlug as $key => $value) 
                                    {

                                        printf('<span class="badge badge-%s">%s</span>'
                                                    , $tmpSlug[$key]
                                                    , $tmpNames[$key]
                                                );
                                    }
                                ?>
                            </td>
                            <td class="align-middle text-center">
                            	<a href="<?php echo $l_Objet->getPermalink(); ?>"><i class="fa-sharp fa-solid fa-pen"></i></a>
                            </td>
                    	</tr>
<?php		            	
		        	
	        		endwhile;
            		$cpt_rdv++;
            	}
?>	   			    
                    </tbody>
                </table>
			</div>

<?php
			}
			# -----------------------------------------------
			# - PASSEES
			# -----------------------------------------------
?>    		
			<div class="tab-pane fade"
			    id="contentPresta-old"
			    role="tabpanel"
			    aria-labelledby="contentPresta-old"
			  >
			    Tab 2 content
			</div>


    	</div>


	</div>
</div>

<?php
*/
	$post = $initialpost;
?>