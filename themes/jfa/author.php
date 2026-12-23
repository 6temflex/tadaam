<?php 
// VU MODELE
get_header(); 
?>
<script>
	$(document).ready(function(){
		fActionFavorite();
	});
</script>
<?php

$pluginPublic = new PCN6tem9_Public();
$favorite = new favoriteManager('author');
$report = new reportManager();

$currentAuthor = (isset($_GET['author_name'])) ? get_user_by('slug', $author_name) : get_userdata(intval($author));

?>
	<div class="container-flex">
<?php
		# --------------------------------------------
		# Get the post metas

		$firstname = get_user_meta( $currentAuthor->ID, 'first_name', true );
		$postalCode = get_user_meta( $currentAuthor->ID, 'billing_postcode', true );
		$city = get_user_meta( $currentAuthor->ID, 'billing_city', true );
		$country = get_user_meta( $currentAuthor->ID, 'billing_country', true );
		$description = get_user_meta( $currentAuthor->ID, 'description', true );
		$experience = get_user_meta( $currentAuthor->ID, 'experienceJardin', true );
		$vegetables = get_user_meta( $currentAuthor->ID, 'legumesApprecies', true );
		$gardenActivities = get_user_meta( $currentAuthor->ID, 'aimeJardin', true );

		# Fix for WooCommerce countries
		$country = fCountryIsoToText($country);

		$lieu = '';
		if ( $postalCode != '' )
			$lieu .= $postalCode . ' ';
		if ( $city != '' )
			$lieu .= $city . ' ';
		if ( $country != '' )
			$lieu .=  '(' . $country . ')';

		// $showCodePostal = $custom['codePostal'][0] != '';
?>        
		<div class="main-back pt-6 pb-3 bb-1">

        	<div class="container">

				<div class="row">

					<div id="cardAuthor" class="col-lg-3">					
<?php
						# Sidebar author
						get_sidebar( 'author' );
?>																										
					</div>	

					<div class="col-lg-9">					
<?php
						# ----------------------------------------------------------------------------------
						# Title

						if ( $firstname != '' )
						{
?>
							<h1 class="main-title mb-1 wow fadeIn" data-wow-delay="0.2s">Bonjour, je m'appelle <?php echo $firstname; ?> !</h1>
<?php
						}
						else
						{
?>
							<h1 class="main-title mb-1 wow fadeIn" data-wow-delay="0.2s">Bonjour !</h1>
<?php									
						}
						# ----------------------------------------------------------------------------------
						# Location

						if ( $lieu != '' )
						{
?>								
							<p class="text-muted text-uppercase wow fadeIn" data-wow-delay="0.2s">
								<i class="fa fa-map-marker"></i> <?php echo $lieu; ?>

							</p>	
<?php
						}

						# ----------------------------------------------------------------------------------
						# Description

						if ( $description != '' )
						{
?>
							<div class="editor-content wow fadeIn" data-wow-delay="0.3s">
								<p>
									<?php echo $description; ?>
								</p>	
							</div>
<?php
						}
						else
						{
?>
							<p class="wow fadeIn" data-wow-delay="0.3s">Je n'ai pas encore r&eacute;dig&eacute; ma pr&eacute;sentation.</p>
<?php							
						}

						# ----------------------------------------------------------------------------------
						# Experience

					 	if ( $experience != '' )
					 	{
?>
							<div class="row mb-1 wow fadeIn" data-wow-delay="0.3s">
								<div class="col-lg-4">
									<h2 class="detail-list">Exp&eacute;rience au jardin</h2>
								</div>
								<div class="col-lg-8">						
									<p>
										<?php echo $experience; ?>
									</p>
								</div>													
							</div>

							<hr class="wow fadeIn" data-wow-delay="0.3s">
<?php
						}

						# ----------------------------------------------------------------------------------
						# Vegetables liked

						if ( $vegetables != '' )
						{
?>

							<div class="row mb-1 wow fadeIn" data-wow-delay="0.3s">
								<div class="col-lg-4">
									<h2 class="detail-list">L&eacute;gumes appr&eacute;ci&eacute;s</h2>
								</div>
								<div class="col-lg-8">						
									<p>
										<?php echo $vegetables; ?>
									</p>
								</div>													
							</div>

							<hr class="wow fadeIn" data-wow-delay="0.3s">
<?php
						}

						# ----------------------------------------------------------------------------------
						# Garden activities

						if ( $gardenActivities != '' )
						{
?>
							<div class="row mb-1 wow fadeIn" data-wow-delay="0.3s">
								<div class="col-lg-4">
									<h2 class="detail-list">Ce que j'aime au jardin</h2>
								</div>
								<div class="col-lg-8">						
									<p>
										<?php echo $gardenActivities; ?>
									</p>
								</div>													
							</div>
<?php
						}

						# ----------------------------------------------------------------------------------
						# Requests

						# Annonces

						$args['orderby'] = 'date';
						$args['order'] = 'DESC';
						$args['posts_per_page'] = -1;
						$args['author'] = $currentAuthor->ID;

						$args['post_type'] = 'pret-jardin';
						$queryPretJardin = new WP_Query($args);

						$args['post_type'] = 'annonce-jardinier';
						$queryAnnonceJardinier = new WP_Query($args);

						$args['post_type'] = 'echange-graines';
						$queryEchangeGraines = new WP_Query($args);

						$showAnnoncesTab = $queryPretJardin->found_posts > 0 || $queryEchangeGraines->found_posts > 0 || $queryAnnonceJardinier->found_posts > 0;

						if ( $showAnnoncesTab )
						{

						    # ----------------------------------------------------------------------------------
							# Annonces

							# Prêt jardin
							if ( $queryPretJardin->found_posts > 0 )
							{									
								$htmlContentAnnonces .= '<div class="row">';
								$htmlContentAnnonces .= 	'<div class="col-12">';
								$htmlContentAnnonces .=  		'<div class="card b-1 mb-2 noshadow wow fadeIn" data-wow-delay="0.4s">';
                            	$htmlContentAnnonces .=  			'<div class="card-header btn-light-green">';
                                $htmlContentAnnonces .=  				'<h2 class="text-white table-header">Prêt de jardin</h2>';
                           	 	$htmlContentAnnonces .=  			'</div>';
                        		$htmlContentAnnonces .=  				'<div class="table-responsive">';
			        			$htmlContentAnnonces .=  					'<table class="table table-admin table-author mb-0 pret-jardin">';
				        		$htmlContentAnnonces .=  						'<tbody>';
								$htmlContentAnnonces .= 							$pluginPublic->fInfiniteScrollContent($queryPretJardin, 'pret-jardin', 'table');
				        		$htmlContentAnnonces .=  						'</tbody>';
				        		$htmlContentAnnonces .=  					'</table>';
				        		$htmlContentAnnonces .=  				'</div>';
				        		$htmlContentAnnonces .=  		'</div>';
				        		$htmlContentAnnonces .=  	'</div>';
				        		$htmlContentAnnonces .=  '</div>';

							}

							# Annonce jardinier
							if ( $queryAnnonceJardinier->found_posts > 0 )
							{		
								$htmlContentAnnonces .= '<div class="row">';
								$htmlContentAnnonces .= 	'<div class="col-12">';
								$htmlContentAnnonces .=  		'<div class="card b-1 mb-2 noshadow wow fadeIn" data-wow-delay="0.4s">';
                            	$htmlContentAnnonces .=  			'<div class="card-header btn-brown">';
                                $htmlContentAnnonces .=  				'<h2 class="text-white table-header">Recherche de jardin</h2>';
                           	 	$htmlContentAnnonces .=  			'</div>';
                        		$htmlContentAnnonces .=  				'<div class="table-responsive">';
			        			$htmlContentAnnonces .=  					'<table class="table table-admin table-author mb-0 pret-jardin">';
				        		$htmlContentAnnonces .=  						'<tbody>';
								$htmlContentAnnonces .= 							$pluginPublic->fInfiniteScrollContent($queryAnnonceJardinier, 'annonce-jardinier', 'table');
								$htmlContentAnnonces .= 						'</tbody>';
				        		$htmlContentAnnonces .=  					'</table>';
				        		$htmlContentAnnonces .=  				'</div>';
				        		$htmlContentAnnonces .=  		'</div>';
				        		$htmlContentAnnonces .=  	'</div>';
				        		$htmlContentAnnonces .=  '</div>';

							}

							# Graines / Plantes
							if ( $queryEchangeGraines->found_posts > 0 )
							{
								$htmlContentAnnonces .= '<div class="row">';											
								$htmlContentAnnonces .= 	'<div class="col-12">';
								$htmlContentAnnonces .=  		'<div class="card b-1 mb-2 noshadow wow fadeIn" data-wow-delay="0.4s">';
                            	$htmlContentAnnonces .=  			'<div class="card-header btn-amber">';
                                $htmlContentAnnonces .=  				'<h2 class="text-white table-header">&Eacute;change de graines / plantes</h2>';
                           	 	$htmlContentAnnonces .=  			'</div>';
                        		$htmlContentAnnonces .=  				'<div class="table-responsive">';
			        			$htmlContentAnnonces .=  					'<table class="table table-admin table-author mb-0 pret-jardin">';
				        		$htmlContentAnnonces .=  						'<tbody>';
								$htmlContentAnnonces .= 	$pluginPublic->fInfiniteScrollContent($queryEchangeGraines, 'echange-graines', 'table');
								'</tbody>';
				        		$htmlContentAnnonces .=  					'</table>';
				        		$htmlContentAnnonces .=  				'</div>';
				        		$htmlContentAnnonces .=  		'</div>';
				        		$htmlContentAnnonces .=  	'</div>';
				        		$htmlContentAnnonces .=  '</div>';
							}

							if ( $queryPretJardin->found_posts == 0 && $queryEchangeGraines->found_posts == 0 && $queryAnnonceJardinier->found_posts == 0 )
							{
								$htmlContentAnnonces .= '<div class="row">';																			
								$htmlContentAnnonces .= 	'<div class="col-12">';
								$htmlContentAnnonces .=			'<p>Je n\'ai pas encore publi&eacute; d\'annonce.</p>';
								$htmlContentAnnonces .= 	'</div>';												
								$htmlContentAnnonces .= '</div>';												
							}

							echo $htmlContentAnnonces;	

						}
?>
					</div>
			
				</div>						                				     		        

			</div>
			<img class="img-bottom" src="<?php echo get_template_directory_uri(); ?>/img/pictoTouffes.png" alt="_SITENAME_">
		</div>
<?php
				
		# Report modal parameters
	    $tabActionProfil = array(
	        'alert' => array(
	            'title' => 'Signaler ce profil',
	            'titleModal' => 'Voulez-vous signaler anonymement ce profil ?',
	            'message' => 'Si c’est le cas, choisissez l’une des raisons suivantes et notre équipe effectuera les contrôles nécessaires.',
	            'messageButtonRemove' => 'Signaler le profil',
	            'alreadyReported' => in_array(getenv('HTTP_CLIENT_IP'), $report->getTabReportUsers( $currentAuthor->ID, 'profile') ),       
	            'motifs' => array(
	                'utilisateurInapproprie', 'spam', 'photoInapropriee', 'autre'
	            ),
	        ),
	    );

        # Modal remove or signal conversation
        $report->displayModalContent($tabActionProfil);
?>

		<!-- CHOUX-CHOUX -->
		<?php get_template_part( 'page-templates/panelChouxChoux' ); ?>	
		<!-- /.CHOUX-CHOUX -->		
<?php 
	if ( get_current_user_id() == $currentAuthor->ID )
		get_template_part( '/page-templates/modal-message-yourself'); 
?>
<?php get_footer(); ?>
</div>