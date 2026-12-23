<?php
global $wp_query;
extract( $wp_query->query_vars );
$LeCLIENT 		= get_query_var('LeCLIENT');

$customPatient 	= $LeCLIENT->getCustom();//get_query_var('customPatient');
$leClientID 	= $LeCLIENT->ID();//get_query_var('leClientID');
?>

<?php
		// ------------------------------------------------------------------------------
		// D'ABORD LA LISTE DS PRECEDENT RDV (ça s'enregistre a chaque fois que l'on termine un rdv)
		// ON INVERSE LE TABLEAU POUR AVOIR LE DERNIER EN 1ER
		// ------------------------------------------------------------------------------
		$tabHistoryRDV 	= $LeCLIENT->getTabHistoryRDVReverse();
		//jsLogs($tabHistoryRDV);
		// ------------------------------------------------------------------------------
		// pour chaque RDV passé
		// ------------------------------------------------------------------------------
		$history = [];
		$history = $LeCLIENT->getTabHistoryProductsReverse();
		$contentPopHover = '';
		if (is_array($history))
		{
			foreach ($history as $timeStamp => $value) 
			{
				// un seul est un tableau avec aussi qtt et prix
				if (is_array($value))
				{
					$contentPopHover .= '<b>'.date( 'd/m/Y H:i' , $timeStamp).'</b> : ';	
					foreach ($value as $key => $unseul) 
					{
						if ($key != "totalTTC")
						{
							$contentPopHover .= get_the_title($key).' ('.$unseul['qtt'].') • ' ;
						}
					}
					$contentPopHover .= '<br>';
				}
				
			}
		}
?>
      

<div class="card ">
	<div class="card-header grey lighten-3  ">
		<h4 class="card-title font-weight-bold"><i class="fas fa-shopping-basket mr-1"></i>Ses produits<a  class="float-right defaultcolortext"  
            data-title="Précédentes valeurs" 
            data-html="true" 
            data-toggle="popover-hover" 
            data-content="<?php echo  $contentPopHover; ?>"
            ><i class="mr-1 fas fa-history"></i></a></h4>
	</div>
 	<div class="card-body ">	
 		<table  class="table table-striped table-hover table-sm">  
 			<thead>
			    <tr>
			      <th>Produit</th>
			      <th>Qtt</th>
			      <th>PxU TTC</th>
			    </tr>
			  </thead>  
<?php
		$tabDerniersProd = $LeCLIENT->getTabProduit();//maybe_unserialize(get_post_meta($customPatient['lastRDV'][0] , 'produits', true));		
		//jsLogs($tabDerniersProd);
		$total = 0;
		foreach ($tabDerniersProd as $key => $unProd) 
		{	
			$leProd = get_post($key);
			$total += $unProd['qtt']*$unProd['prixUTTC'];
?>
			<tr>
				<td><?php echo $leProd->post_title; ?></td>
				<td><?php echo $unProd['qtt']; ?></td>
				<td class="text-right"><?php echo $unProd['prixUTTC']; ?> €</td>
			</tr>

<?php				
		}
?>		
			<tr><td class="text-right" colspan="2">Total</td><td class="text-right"><?php echo $total; ?> €</td></tr>
		</table>

<?php
	// POUR LES ANCIENS PRODUITS
	if ( isset($customPatient['produitsNH'][0]) && ($customPatient['produitsNH'][0] != '') )
	{
?>		
		<a  class="float-right defaultcolortext"  
            data-title="Précédentes valeurs" 
            data-html="true" 
            data-toggle="popover-hover" 
            data-content="<?php echo  $customPatient['produitsNH'][0]; ?>"
            ><i class="mr-1 fas fa-history"> Antérieurement</i></a></h4>
<?php
	}
?>		

	</div>
</div>