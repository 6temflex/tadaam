<?php

# ==================================================================================================================
# Scripts et styles

if ( is_admin() )
{
	add_action( 'admin_enqueue_scripts', 'fScriptOptionsAnnuaire' );
	//add_action( 'admin_head', 'fHeaderOptionsAdminTheme' );
	//add_action( 'in_admin_header', 'fAdminPreHeader' );
	add_action( 'admin_init', 'fEnregistrerOptionsAnnuaire' );
	add_action( 'admin_menu', 'fDefinitionPageOptionsAnnuaire', 99 );
	add_action( 'admin_init', 'fEnregistrerTabRevendeurRegion' );
	add_action( 'admin_init', 'fSaveForumAnnounce' );

}

# ------------------------------------------------------------------------------------------------------------------
# Ajout des scripts Wordpress
function fScriptOptionsAnnuaire() 
{
	if ( isset($_GET['page']) && $_GET['page'] == "optionsAdminAnnuaire" )
	{
		wp_enqueue_media();
		wp_enqueue_script( 'thickbox' );
		wp_enqueue_script( 'media-upload' );
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker');

		//wp_register_script( 'optionAdminTheme', plugin_dir_url( dirname(__FILE__) ) . '/js/pageOptionAdminTheme.js', '', '', true );
		//wp_enqueue_script( 'optionAdminTheme' );
	}
	
	//wp_register_style('fontawesome', plugin_dir_url( dirname(__FILE__) ) . '/css/font-awesome/css/font-awesome.min.css');
    //wp_enqueue_style('fontawesome');
}


# ------------------------------------------------------------------------------------------------------------------
# Header de la page Options de 6tem9AdminTheme côté back office
/*
function fHeaderOptionsAdminTheme()
{
	if ( isset($_GET['page']) && $_GET['page'] == "optionsAdminTheme")
	{
?>
		<style>
			.containerOptionGenerale { 
			display: inline-block;
			margin-right: 15px;
			}

			#optionLogo img {
				display: block;
				max-height: 100px;
			}

			#optionLogo .logoPresent { margin: 8px 0 5px 0; }

			#optionLogo .uploadButton { 
				height: 100%; 
				text-align: center;
			}

			.removeLink { display: block; cursor: pointer; margin-top: 5px; color: red; }
		
		</style>
		
<?php
	}		
}
*/

# ==================================================================================================================
#
# Options du plugin dans le back office
#
# ==================================================================================================================

# ------------------------------------------------------------------------------------------------------------------
# Création de la page d'option pour un site accessible pour l'administrateur
function fDefinitionPageOptionsAnnuaire()
{	
	$currentUser = wp_get_current_user();
	$tabRole = $currentUser->roles;

	if ( current_user_can('6tem9_custom_admin_header') )
	{
	    //$pageOptionAdminTheme = add_options_page(__('Libellés du Site', '6tem9AdminTheme'), __('Libéllés du Site', '6tem9AdminTheme'), '6tem9_custom_admin_header', 'optionsAdminAnnuaire', 'fContenuOptionsAnnuaire');
		$pageOptionAdminTheme = add_options_page('Libéllés du Site', 'Libéllés du Site', '6tem9_custom_admin_header', 'optionsAdminAnnuaire', 'fContenuOptionsAnnuaire');
		$pageRegions = add_submenu_page('edit.php?post_type=revendeur', 'Gestion des régions', 'Gestion des régions', '6tem9_custom_admin_header', 'revendeursRegions', 'fContenuRevendeursRegions');
	}
	// -----------------------------------------
	// Annonce forum
	// -----------------------------------------
	if ( is_plugin_active( 'bbpress/bbpress.php' ) ) 
	{
		$pageAnnonceForum = add_submenu_page('edit.php?post_type=forum', 'Annonce Générale', 'Annonce Générale', '6tem9_custom_admin_header', 'forumAnnounce', 'fContenuForumAnnounce');

	} 
	return;
}


# ------------------------------------------------------------------------------------------------------------------
# Permet de récupérer les options définies dans la page d'options
function fGetTabOptionsAnnuaire()
{
   

	$tabOptionsAnnuaire = get_option( 'tabOptionsAnnuaire', '' );

    return $tabOptionsAnnuaire;
}

# ------------------------------------------------------------------------------------------------------------------
# ENREGISTRER
# ------------------------------------------------------------------------------------------------------------------
function fEnregistrerOptionsAnnuaire()
{
	// Récupération et enregistrement des options
	if ( isset($_POST['action']) && $_POST['action'] == 'enregistrerOptionsAnnuaire' )
	{	
		//print_r($_POST); 
		$tabOptionsAnnuaire = $_POST['tabOptionsAnnuaire'];
		//$tabOptionsAnnuaire['messageGlobal'] = sanitize_text_field( htmlentities($_POST['unmessglobal']) ); 
		//print_r($tabOptionsAnnuaire);
        // On enregistre le tableau des options générales
        update_option('tabOptionsAnnuaire', $tabOptionsAnnuaire );

        
	}
}

# ------------------------------------------------------------------------------------------------------------------
# Affichage du contenu de la page d'options pour un site
# ------------------------------------------------------------------------------------------------------------------
function fContenuOptionsAnnuaire()
{
	# ------
    # Enregistrement des options validées par le formulaire

	// Récupération des options par défaut du mode multisite
	$tabOptionsAnnuaire = fGetTabOptionsAnnuaire();
	//print_r($tabOptionsAnnuaire);
	# ------
    # Préparation des variables correspondant aux options
    


       $title_nom 				= isset($tabOptionsAnnuaire['title_nom']) ? stripslashes($tabOptionsAnnuaire['title_nom']) : '';

       $title1 					= isset($tabOptionsAnnuaire['title1']) ? stripslashes($tabOptionsAnnuaire['title1']) : "Nos <b>domaines d'intervention</b>";
       $title2 					= isset($tabOptionsAnnuaire['title2']) ? stripslashes($tabOptionsAnnuaire['title2']) : 'Nos membres <b>prestataires informatiques</b>';
       	// zone fiche revendeur
		$revendeurBlocCompetence = isset($tabOptionsAnnuaire['revendeurBlocCompetence']) ? stripslashes($tabOptionsAnnuaire['revendeurBlocCompetence']) : 'Nos spécialités';
		$revendeurBlocContacts 	= isset($tabOptionsAnnuaire['revendeurBlocContacts']) ? stripslashes($tabOptionsAnnuaire['revendeurBlocContacts']) : 'Pour vous accueillir ou vous servir, nos contacts';
		$revendeurBlocSystemes 	= isset($tabOptionsAnnuaire['revendeurBlocSystemes']) ? stripslashes($tabOptionsAnnuaire['revendeurBlocSystemes']) : 'Spécialiste des systèmes suivants';

		// zone listing
		$listingTitre 			= isset($tabOptionsAnnuaire['listingTitre']) ? stripslashes($tabOptionsAnnuaire['listingTitre']) : 'Les revendeurs affiliés au réseau FRP2i';
		$listingDesc 			= isset($tabOptionsAnnuaire['listingDesc']) ? stripslashes($tabOptionsAnnuaire['listingDesc']) : '';
		
       $homepageTitleBlog 		= isset($tabOptionsAnnuaire['homepageTitleBlog']) ? stripslashes($tabOptionsAnnuaire['homepageTitleBlog']) : '';
		

       // $HpSloganL1 				= isset($tabOptionsAnnuaire['HpSloganL1']) ? stripslashes($tabOptionsAnnuaire['HpSloganL1']) : '';
       // $HpSloganL2 				= isset($tabOptionsAnnuaire['HpSloganL2']) ? stripslashes($tabOptionsAnnuaire['HpSloganL2']) : '';
       // $HpSloganL3 				= isset($tabOptionsAnnuaire['HpSloganL2']) ? stripslashes($tabOptionsAnnuaire['HpSloganL3']) : '';
       // $HpSloganL4 				= isset($tabOptionsAnnuaire['HpSloganL2']) ? stripslashes($tabOptionsAnnuaire['HpSloganL4']) : '';
       //for ($i = 0 ; $i< 10 ; $i++) $HpPhrase[$i] = isset($tabOptionsAnnuaire['HpPhrase'.$i]) ? stripslashes($tabOptionsAnnuaire['HpPhrase'.$i]) : '';

       //$messageGlobal 			= isset($tabOptionsAnnuaire['messageGlobal']) ? stripslashes($tabOptionsAnnuaire['messageGlobal']) : '';

       	
    
    # ------
    # Affichage des options
?>
	<div class="wrap">
		<?php screen_icon(); ?>
		<h2><?php echo _e('Various label on site', '6tem9pcn'); ?></h2>

<?php
        if ( isset($_POST['action']) && $_POST['action'] )
        {
?>
            <div id="message" class="updated below-h2">
                <p><?php echo _e("Settings has been updated.", '6tem9pcn'); ?></p>
            </div>
<?php
        }

?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>?page=optionsAdminAnnuaire" method="post" id="formOption">		
            <table class="form-table">
                <tbody>
<?php
					// ---------------------------------------------------------------------------------------------
					// NOUVELLE ZONE
					// ---------------------------------------------------------------------------------------------
/*	
?>                
					<tr><td colspan="2"><hr><h2><?php _e("Dans l'espace d'un membre"); ?></h2><hr></td></tr>
<?php 
/*					
					<tr>
	                    <th scope="row"><strong>Message global à tous les membres dans leur espace personnel</strong></th>
	                    <td>
	                        <?php wp_editor( html_entity_decode($messageGlobal), 'unmessglobal', array('media_buttons' => true, 'editor_height' => '180px') ); ?>
	                    </td>
	                </tr>
*/
?>	                
<?php
					// ---------------------------------------------------------------------------------------------
					// NOUVELLE ZONE
					// ---------------------------------------------------------------------------------------------
?>                
					<tr><td colspan="2"><hr><h2><?php _e("Sur la page d'accueil"); ?></h2><hr></td></tr>
	                <tr valign="top">
	                	<th scope="row"><?php _e("Titre principal en haut", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionHpSlogan1" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[title_nom]" class='color-field colorButton' value="<?php echo $title_nom; ?>">
	                        	<p class="description"><?php _e("<strong>First line</strong> for slogan.", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>
<?php
/*

	                 <tr valign="top">
	                	<th scope="row"><?php _e("Titre1", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionHpTitre1" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[title1]" class='color-field colorButton' value="<?php echo $title1; ?>">
	                        	<p class="description"><?php _e("<strong>Zone nos compétences</strong> de la page d'accueil.", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>
	                <tr valign="top">
	                	<th scope="row"><?php _e("Titre2", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionHpTitre2" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[title2]" class='color-field colorButton' value="<?php echo $title2; ?>">
	                        	<p class="description"><?php _e("<strong>Zone nos membres</strong> de la page d'accueil.", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>

*/
?>	                
	                 <tr valign="top">
	                	<th scope="row"><?php _e("Titre zone blog", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionHphomepageTitleBlog" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[homepageTitleBlog]" class='color-field colorButton' value="<?php echo $homepageTitleBlog; ?>">
	                        	<p class="description"><?php _e("<strong>Zone derniers articles du blog</strong> de la page d'accueil.", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>
<?php
/*
	                <tr valign="top">
	                	<th scope="row"><?php _e("Dans la recherche - ligne 1", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionHpSlogan1" class="containerOption">
								<input type='text' name="tabOptionsAnnuaire[HpSloganL1]" class='color-field colorButton' value="<?php echo $HpSloganL1; ?>">
	                        	<p class="description"><?php _e("<strong>First line</strong> for slogan.", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>

	                <tr valign="top">
	                	<th scope="row"><?php _e("Dans la recherche - ligne 2", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionHpSlogan2" class="containerOption">
								<input type='text' name="tabOptionsAnnuaire[HpSloganL2]" class='color-field colorButton' value="<?php echo $HpSloganL2; ?>">
	                        	<p class="description"><?php _e("<strong>Second line</strong> for slogan.", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>

	                <tr valign="top">
	                	<th scope="row"><?php _e("Dans la recherche - ligne 3", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionHpSlogan3" class="containerOption">
								<input type='text' name="tabOptionsAnnuaire[HpSloganL3]" class='color-field colorButton' value="<?php echo $HpSloganL3; ?>">
	                        	<p class="description"><?php _e("<strong>Second line</strong> for slogan.", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>

	                <tr valign="top">
	                	<th scope="row"><?php _e("Dans la recherche - ligne 4", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionHpSlogan4" class="containerOption">
								<input type='text' name="tabOptionsAnnuaire[HpSloganL4]" class='color-field colorButton' value="<?php echo $HpSloganL4; ?>">
	                        	<p class="description"><?php _e("<strong>Second line</strong> for slogan.", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>
*/
?>

 <?php
					// ---------------------------------------------------------------------------------------------
					// NOUVELLE ZONE : sur une fiche revendeur
					// ---------------------------------------------------------------------------------------------
/*
?>                
					<tr><td colspan="2"><hr><h2><?php _e("Sur une fiche membre"); ?></h2><hr></td></tr>
	                
	                <tr valign="top">
	                	<th scope="row"><?php _e("Titre bloc des compétences", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionrevendeurBlocCompetence" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[revendeurBlocCompetence]" class='color-field colorButton' value="<?php echo $revendeurBlocCompetence; ?>">
	                        </div>
	                    </td>
	                </tr>
	                 <tr valign="top">
	                	<th scope="row"><?php _e("Titre de la ligne des contacts", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionrevendeurBlocContacts" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[revendeurBlocContacts]" class='color-field colorButton' value="<?php echo $revendeurBlocContacts; ?>">
	                        </div>
	                    </td>
	                </tr>
	                <tr valign="top">
	                	<th scope="row"><?php _e("Titre de la zone systèmes d'exploitation", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionrevendeurBlocSystemes" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[revendeurBlocSystemes]" class='color-field colorButton' value="<?php echo $revendeurBlocSystemes; ?>">
	                        </div>
	                    </td>
	                </tr>

	                
<?php
*/
					// ---------------------------------------------------------------------------------------------
					// NOUVELLE ZONE : listing des revendeurs
					// ---------------------------------------------------------------------------------------------
/*
?>                
					<tr><td colspan="2"><hr><h2><?php _e("Sur le listing des membres"); ?></h2><hr></td></tr>
	                
	                <tr valign="top">
	                	<th scope="row"><?php _e("Titre du listing", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionlistingTitre" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[listingTitre]" class='color-field colorButton' value="<?php echo $listingTitre; ?>">
	                        </div>
	                    </td>
	                </tr>

	                 <tr valign="top">
	                	<th scope="row"><?php _e("Texte d'introduction de la page", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="optionlistingDesc" class="containerOption">
								<input style="width:80%" type='text' name="tabOptionsAnnuaire[listingDesc]" class='color-field colorButton' value="<?php echo $listingDesc; ?>">
	                        	<p class="description"><?php _e("Facultatif", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>
	                 
*/
?>	             


	            </tbody>
	        </table>

	        <input type="hidden" name="action" value="enregistrerOptionsAnnuaire" />
            <p class="submit"><input type="submit" class="button-primary" value="<?php echo _e("Save all options", '6tem9AdminTheme'); ?>" name="submit" />

            </p>
	    </form>
	</div>
<?php
}







# ------------------------------------------------------------------------------------------------------------------
# Permet de récupérer les options définies dans la page d'options
function fGetTabRevendeurRegion()
{ 
	$tabRevendeurRegion = get_option( 'tabRevendeurRegion', '' );
    return $tabRevendeurRegion;
}
function fGetTabRevendeurRegionResp()
{ 
	$tabRevendeurRegionResp = get_option( 'tabRevendeurRegionResp', '' );
    return $tabRevendeurRegionResp;
}

# ------------------------------------------------------------------------------------------------------------------
# ENREGISTRER
# ------------------------------------------------------------------------------------------------------------------
function fEnregistrerTabRevendeurRegion()
{
	// Récupération et enregistrement des options
	if ( isset($_POST['action']) && $_POST['action'] == 'enregistrerRevendeursRegions' )
	{	
		//print_r($_POST); 
		$tabRevendeurRegion = $_POST['tabRevendeurRegion'];
		if (isset($_POST['new']) && $_POST['new'] != '') $tabRevendeurRegion[] = $_POST['new'];
		//print_r($tabOptionsAnnuaire);
        // On enregistre le tableau des options générales
        update_option('tabRevendeurRegion', $tabRevendeurRegion );        

		$tabRevendeurRegionResp = $_POST['tabRevendeurRegionResp'];
		if (isset($_POST['newResp']) && $_POST['newResp'] != '') $tabRevendeurRegionResp[] = $_POST['newResp'];
        update_option('tabRevendeurRegionResp', $tabRevendeurRegionResp );        


	}
}

# ------------------------------------------------------------------------------------------------------------------
#
# Choix des responsables de régions
#
# ------------------------------------------------------------------------------------------------------------------
function fContenuRevendeursRegions()
{
	// echo '<br><br><br><br><br>';
	$tabRevendeurRegion = fGetTabRevendeurRegion();
	$tabRevendeurRegionResp = fGetTabRevendeurRegionResp();

	// print_r($tabRevendeurRegion);
	// print_r($tabRevendeurRegionResp);


	$args = array(
		'orderby'=> 'title', 
		'order' => 'ASC',
		'posts_per_page' => 5000,
		'post_type' => 'revendeur',
		'post_status' => 'publish'
		//,'meta_key' => 'ficheProPublique',
		//'meta_value' => 'yes'
		);
	$queryListeFichePro = new WP_Query($args);
	
	$tabRev = array();
	while ($queryListeFichePro->have_posts()) :  $queryListeFichePro->the_post();
		$tabRev[] = array('id' => get_the_ID() , 'name' => get_the_title() ); 


	endwhile;

	//print_r($tabRev);
	$nbTabRev = count($tabRev);

?>
	<div class="wrap">

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>?post_type=revendeur&page=revendeursRegions" method="post" id="formOption">		

           <!--  Administration -->              
            <table class="form-table">
                <tbody>

<?php
					for ($i = 0; $i < count($tabRevendeurRegion) ; $i++)
					{
?>
						<tr valign="top">
		                	<th scope="row"><?php _e("Region", '6tem9pcn'); ?></th>
		                    <td>
		                        <div id="addRegion<?php echo $i; ?>" class="containerOption">
									<input type='text' name="tabRevendeurRegion[<?php echo $i; ?>]" class='color-field colorButton' value="<?php echo $tabRevendeurRegion[$i]; ?>">
		                        	<select name="tabRevendeurRegionResp[<?php echo $i; ?>]">
		                        		<option value="" >Non affecté</option>
<?php
									for ($j=0 ; $j < $nbTabRev ; $j++)
									{
?>
										<option value="<?php echo $tabRev[$j]['id']; ?>" <?php selected($tabRev[$j]['id'],$tabRevendeurRegionResp[$i],true); ?>><?php echo $tabRev[$j]['name']; ?></option>
<?php
									}
?>
									</select>
		                        </div>
		                    </td>
		                </tr>
<?php
					}

?>                	

                	<tr valign="top">
	                	<th scope="row"><?php _e("Ajouter une région", '6tem9pcn'); ?></th>
	                    <td>
	                        <div id="addRegion" class="containerOption">
								<input type='text' name="new" class='color-field colorButton' value="">
		                        	<select name="newResp">
		                        		<option value="" >Non affecté</option>
<?php
									for ($j=0 ; $j < $nbTabRev ; $j++)
									{
?>
										<option value="<?php echo $tabRev[$j]['id']; ?>" ><?php echo $tabRev[$j]['name']; ?></option>
<?php
									}
?>
									</select>								
	                        	<p class="description"><?php _e("", '6tem9pcn'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>

                </tbody>
            </table>


		<input type="hidden" name="action" value="enregistrerRevendeursRegions" />
            <p class="submit"><input type="submit" class="button-primary" value="<?php echo _e("Save all options", '6tem9AdminTheme'); ?>" name="submit" />
            </p>
	    </form>
	</div>

<?php
	return;

}


# ------------------------------------------------------------------------------------------------------------------
#
# Gestion d'une annonce globale
#
# ------------------------------------------------------------------------------------------------------------------
function fGetForumAnnounce()
{ 
	$forumAnnounce = get_option( 'forumAnnounce', '' );
    return $forumAnnounce;
}
# ------------------------------------------------------------------------------------------------------------------
# ENREGISTRER
# ------------------------------------------------------------------------------------------------------------------
function fSaveForumAnnounce()
{
	// Récupération et enregistrement des options
	if ( isset($_POST['action']) && $_POST['action'] == 'saveForumAnnounce' )
	{	
		//print_r($_POST); 
		$forumAnnounce = $_POST['forumAnnounce'];		
        update_option('forumAnnounce', $forumAnnounce );        
	}
}
# ------------------------------------------------------------------------------------------------------------------
#
# Gestion d'une annonce globale
#
# ------------------------------------------------------------------------------------------------------------------
function fContenuForumAnnounce()
{
	$forumAnnounce = fGetForumAnnounce();
?>

	<div class="wrap">
		<?php screen_icon(); ?>
		<h2><?php echo _e('Mettre une annonce générale sur le forum', '6tem9pcn'); ?></h2>

		<p>
			<?php //_e("This option page allow you to customize the header, footer admin page and the login page.", '6tem9PCN'); ?>
		</p>
<?php
        if ( isset($_POST['action']) && $_POST['action'] )
        {
?>
            <div id="message" class="updated below-h2">
                <p><?php echo _e("Settings has been updated.", '6tem9pcn'); ?></p>
            </div>
<?php
        }

?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>?post_type=forum&page=forumAnnounce" method="post" id="formForumAnnounce">		

           <!--  Administration -->              
            <table class="form-table">
                <tbody>

<?php
					// ---------------------------------------------------------------------------------------------
					// NOUVELLE ZONE
					// ---------------------------------------------------------------------------------------------
?>                
					<tr><td colspan="2"><hr><h2><?php _e("Annonce générale en haut du forum"); ?></h2><hr></td></tr>
					<tr>
	                    <th scope="row"><strong>Laisser vide si aucune annonce</strong></th>
	                    <td>
	                        <?php wp_editor( $forumAnnounce, 'forumAnnounce', array('media_buttons' => true, 'editor_height' => '180px') ); ?>
	                    </td>
	                </tr>
	            </tbody>
	        </table>

	        <input type="hidden" name="action" value="saveForumAnnounce" />
            <p class="submit"><input type="submit" class="button-primary" value="<?php echo _e("Save all options", '6tem9AdminTheme'); ?>" name="submit" />
            </p>

	    </form>
	</div>
<?php

	return;
}


# ========================================================================================================================
# Link to plugin option page

/*function fPluginOptionLink6tem9AdminTheme( $tabLink )
{ 
    $tabLink[] = '<a href="'. get_admin_url(null, 'options-general.php?page=optionsAdminAnnuaire') . '">' . __('Settings') . '</a>';

    return $tabLink;
}
 
add_filter( 'plugin_action_links_6tem9AdminTheme/6tem9AdminTheme.php', 'fPluginOptionLink6tem9AdminTheme' );
*/
?>