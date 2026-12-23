<?php
	// VU MODELE
	global $restrictionLogged;
   //$messagerie = new messagerie();

   $activeContact = $activeRevendeur = $activePOI =  $activeChouxchoux = $activeAnnonce = $activeEvenements = $activeBlog = $activeWoocommerce = $activePage ='';
    
?>	        


<div class="container-fluid sticky ">
		<a class="navbar-brand ml-1" 
			href="<?php echo _URL_HP_;?>">
<img src="<?php echo  get_home_url()."/wp-content/themes/jfa/img/logo.webp";?>">


		    </a>
	    <button
	      data-mdb-collapse-init
	      class="navbar-toggler"
	      type="button"
	      data-mdb-target="#navbarTogglerDemo02"
	      aria-controls="navbarTogglerDemo02"
	      aria-expanded="false"
	      aria-label="Toggle navigation"
	    >
	      <i class="fas fa-bars"></i>
	    </button>

		<div class="collapse navbar-collapse" id="navbarTogglerDemo02">
<?php								
		# -----------------------------------------------
		# RIGHT LINK
		# -----------------------------------------------
?>	    
		      <div class="navbar-nav ms-auto" id="menuright">
		      		<a type="button" class="btn-lg  my-0 no-shadow me-3 ts-09em " 
		      			 href="<?php echo get_home_url();?>">
		      			<i class="fa-light fa-box-open"></i>
		      		</a>
		      		<!-- <a type="button" class="btn-lg  my-0 no-shadow  me-3 ts-09em " 
		      			 href="<?php echo  get_home_url()."#nosbox";?>">
		      			BOXS ET TARIFS
		      		</a>
		      		<a type="button" class="btn-lg  my-0 no-shadow me-3 ts-09em " 
		      			 href="<?php echo get_home_url()."#homeZoneServices";?>">
		      			NOTRE SERVICE
		      		</a>

		      		<a type="button" class="btn-lg  my-0 no-shadow me-3 ts-09em " 
		      			 href="<?php echo get_home_url()."/reserver-un-box/";?>">
		      			RÉSERVATION
		      		</a>  -->     		

		      		<a type="button" class="btn-lg  my-0 no-shadow me-3 ts-09em " 
		      			 href="<?php echo get_home_url()."/";?>">
		      			LIVREZ
		      		</a>

		      		<a type="button" class="btn-lg  my-0 no-shadow me-3 ts-09em " 
		      			 href="<?php echo get_home_url()."/contact/";?>">
		      			CONTACT
		      		</a>
			    </div>
<?php	
					# -----------------------------------------------
					# ESPACE PERSO
					# -----------------------------------------------
					if ( is_user_logged_in() )
					{				
					  update_user_meta( get_current_user_id(), 'last_activity', time() );
						# -----------------------------------------------
		        			# Personnal area menu
						# -----------------------------------------------
						$userAvatar = fGetUserAvatar(get_current_user_id(), 'avatar-small index');
?>
						<li id="menuLoginZone" class="nav-item list-inline-item me-lg-0  me-1 mr-1" >
							<a  href="<?php echo  get_home_url()."/espace-personnel-tableau-de-bord/" ; ?>" 
									class="pt-1" 
									title="Votre espace personnel <?php echo get_bloginfo('name' ); ?>">
								<?php echo $userAvatar; ?>
							</a>
						</li>
<?php						
					}
					else
					{
?>						
						<li id="menuLoginZone" class="nav-item list-inline-item me-lg-0  me-1 mr-1">
							<button type="button" class="btn btn-lg btn-amber my-0 waves-effect"  <?php echo $restrictionLogged; ?>>
								<i class="fas fa-sign-in-alt"></i><span class="hidden-lg hidden-sm-down"> Se connecter</span>
							</button>
						</li>
<?php						
					}
			
?>						
      	</div>
	  </div>



 </div>
	        