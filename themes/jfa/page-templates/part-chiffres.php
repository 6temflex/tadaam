
	<div class="pt-4 pb-4 main-container bb-1 main-chiffres">
		<div class="container">
			<h2 class="display-4 text-center mb-2 wow fadeIn">En quelques <b>chiffres</b></h2>
		  	<div class="row">
		    	<!-- <div class="hidden-md-down col-md-2 offset-md-1">	
					<img class="img-fluid wow fadeIn" src="<?php echo _IMG_LOGO_PERSONNAGE_SITE_; ?>" alt="<?php echo get_option('custom_alt_seo'); ?>" data-wow-delay="0.6s"> 
				</div> -->
				<div class="col-xs-6 col-md-3 col-lg-3">	
					<div class="text-center wow fadeIn" data-wow-delay="0.8s">
						<a href="<?php echo get_post_type_archive_link(CPT_Revendeur::fGetSlug()); ?>" title="<?=CPT_Revendeur::fGetLibelle()?>">
							<img class="picto-counter" src="<?php echo CPT_Revendeur::fGetPictoRond();?>" alt="<?=CPT_Revendeur::fGetATitle()?>">  
						</a>
						<p class="lead-count mt-1 mb-1 anim-count <?php echo CPT_Revendeur::fGetCouleurBootstrap();?>-text"><?php echo wp_count_posts(CPT_Revendeur::fGetSlug())->publish; ?></p>
						<p class="lead">Idées de balade</p>
					</div>
				</div>
				<div class="col-xs-6 col-md-3 col-lg-3">	
					<div class="text-center wow fadeIn" data-wow-delay="1.0s">
						<a href="<?php echo get_post_type_archive_link(CPT_Revendeur::fGetSlug()); ?>" title="<?=CPT_Revendeur::fGetLibelle()?>">
							<img class="picto-counter" src="<?php echo CPT_Revendeur::fGetPictoRond(); ?>" alt="<?=CPT_Revendeur::fGetLibelle()?>">   
						</a>
						<p class="lead-count mt-1 mb-1 anim-count <?php echo CPT_Revendeur::fGetCouleurBootstrap();?>-text"><?php echo wp_count_posts(CPT_Revendeur::fGetSlug())->publish; ?></p>
						<p class="lead">Professionnels accueillants</p>
					</div>
				</div>
		    	<div class="col-xs-6 col-md-3 col-lg-3">	
					<div class="text-center wow fadeIn" data-wow-delay="1.4s">
						<a href="<?php echo CPT_Revendeur::fGetURLSearch(); ?>" title="Boutiques locales">
							<img class="picto-counter" src="<?php echo CPT_Revendeur::fGetPictoRond(); ?>" alt="Vitrines">
						</a>   
						<p class="lead-count mt-1 mb-1 anim-count <?php echo CPT_Revendeur::fGetCouleurBootstrap();?>-text"><?php echo wp_count_posts(CPT_Revendeur::fGetSlug())->publish; ?></p>
						<p class="lead">Boutiques</p>
					</div>
				</div>
				<div class="col-xs-6 col-md-3 col-lg-3">
		    	<!--<div class="col-sm-6 col-md-3 col-lg-2">	-->
<?php
					$fixedCountTradeDone = get_option( 'fixedCountTradeDone', 0 );
					$dynamicCountTradeDone = get_option( 'dynamicCountTradeDone', 0 );
?>	    	
					<div class="text-center wow fadeIn" data-wow-delay="1.2s">
						<a href="<?php echo CPT_Revendeur::fGetURLSearch(); ?>" title="Boutiques locales">
							<img class="picto-counter" src="<?php echo CPT_Revendeur::fGetPictoRond(); ?>" alt="Annonces à proximité"> 
						</a>
						<p class="lead-count mt-1 mb anim-count <?php echo CPT_Revendeur::fGetCouleurBootstrap();?>-text"><?php echo wp_count_posts(CPT_Revendeur::fGetSlug())->publish; ?></p>
						<p class="lead">Annonces à proximité</p>
					</div>
				</div>

			</div>
		</div>
		
	</div>