<?php

# ==================================================================================================================
# Scripts et styles

if ( is_admin() )
{
	add_action( 'admin_enqueue_scripts', 'fScriptAdminTheme' );
	add_action( 'admin_head', 'fHeaderOptionsAdminTheme' );
	add_action( 'in_admin_header', 'fAdminPreHeader' );
	add_action( 'admin_init', 'fEnregistrerOptionAdminTheme' );
	add_action( 'admin_menu', 'fDefinitionPageOptionsAdminTheme', 99 );
}

# ------------------------------------------------------------------------------------------------------------------
# Ajout des scripts Wordpress
function fScriptAdminTheme() 
{
	if ( isset($_GET['page']) && $_GET['page'] == "optionsAdminTheme" )
	{
		wp_enqueue_media();
		wp_enqueue_script( 'thickbox' );
		wp_enqueue_script( 'media-upload' );
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker');

		wp_register_script( 'optionAdminTheme', plugin_dir_url( dirname(__FILE__) ) . '/js/pageOptionAdminTheme.js', '', '', true );
		wp_enqueue_script( 'optionAdminTheme' );
	}
	
	wp_register_style('fontawesome', plugin_dir_url( dirname(__FILE__) ) . '/css/font-awesome/css/font-awesome.min.css');
    wp_enqueue_style('fontawesome');
}


# ------------------------------------------------------------------------------------------------------------------
# Header de la page Options de 6tem9AdminTheme côté back office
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

/*			#optionFavicon .uploadButton { padding-left: 0; }
			#optionFavicon .uploadButton .mediaImage, #optionFavicon .uploadButton .postTypeIcon {
				height: 26px;
				padding-right: 5px;
				border-top-left-radius: 2px;
				border-bottom-left-radius: 2px;
			}*/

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

# ==================================================================================================================
# Options du plugin dans le back office

# ------------------------------------------------------------------------------------------------------------------
# Création de la page d'option pour un site accessible pour l'administrateur
function fDefinitionPageOptionsAdminTheme()
{	
	$currentUser = wp_get_current_user();
	$tabRole = $currentUser->roles;

	if ( current_user_can('6tem9_custom_admin_header') )
	    $pageOptionAdminTheme = add_options_page(__('Administration', '6tem9AdminTheme'), __('Administration', '6tem9AdminTheme'), '6tem9_custom_admin_header', 'optionsAdminTheme', 'fContenuOptionsAdminTheme');
}


# ------------------------------------------------------------------------------------------------------------------
function fEnregistrerOptionAdminTheme()
{
	// Récupération et enregistrement des options
	if ( isset($_POST['action']) && $_POST['action'] == 'enregistrerOptionAdminTheme' )
	{	
		$tabOptionAdminTheme = $_POST['tabOptionAdminTheme'];

        // On enregistre le tableau des options générales
        update_option('tabOptionAdminTheme', $tabOptionAdminTheme );

        // Si le mode multisite est activé, on vérifie si le site courant sert de base paramétrable pour le plugin
        // Si oui, on met à jour les paramètres par défaut du réseau
        if ( is_multisite() )
        {
            $idSiteDefaut = get_site_option("defautSiteIdAdminTheme");
            if($idSiteDefaut == get_current_blog_id())
                update_site_option("defautTabOptionAdminTheme", $tabOptionAdminTheme);
        }
        
        if ( $_POST['retablirDefaut'] )
            delete_option('tabOptionAdminTheme');
	}
}

# ------------------------------------------------------------------------------------------------------------------
# Affichage du contenu de la page d'options pour un site
function fContenuOptionsAdminTheme()
{
	# ------
    # Enregistrement des options validées par le formulaire

	// Récupération des options par défaut du mode multisite
	$tabOptionAdminTheme = fGetTabOptionAdminTheme();

	# ------
    # Préparation des variables correspondant aux options
    
    // Récupération des options générales afin d'afficher les input précédemment sélectionnées
    // $optionAdminThemeFavicon = $tabOptionAdminTheme['favicon'];
    $optionAdminThemeLogo = isset($tabOptionAdminTheme['logo']) ? $tabOptionAdminTheme['logo'] : '';
    $optionAdminThemeBackground = isset($tabOptionAdminTheme['background']) ? $tabOptionAdminTheme['background'] : '#b5b5b5';
    $optionAdminThemeHeader = isset($tabOptionAdminTheme['header']) ? $tabOptionAdminTheme['header'] : 0;
    $optionAdminThemeSlogan = isset($tabOptionAdminTheme['slogan']) ? $tabOptionAdminTheme['slogan'] : 0;
    $optionAdminThemeSloganTextColor = isset($tabOptionAdminTheme['sloganTextColor']) ? $tabOptionAdminTheme['sloganTextColor'] : '#ffffff';
    $optionAdminThemeTabIconePostType = isset($tabOptionAdminTheme['iconePostType']) ? $tabOptionAdminTheme['iconePostType'] : '';
    $optionAdminTinymceType = isset($tabOptionAdminTheme['tinymceType']) ? $tabOptionAdminTheme['tinymceType'] : 'simple';
    $optionAdminThemeFooterText = isset($tabOptionAdminTheme['footerText']) ? stripslashes( $tabOptionAdminTheme['footerText'] ) : '';
    // $optionAdminThemeUpdate = isset($tabOptionAdminTheme['update']) ?  : '';
    $optionAdminThemeWPVersion = isset($tabOptionAdminTheme['wpVersion']) ? $tabOptionAdminTheme['wpVersion'] : 0;
    $optionAdminThemeSiteVersion = isset($tabOptionAdminTheme['siteVersion']) ? $tabOptionAdminTheme['siteVersion'] : '';
    
    # ------
    # Affichage des options
?>
	<div class="wrap">
		<?php screen_icon(); ?>
		<h2><?php echo _e('Administration', '6tem9AdminTheme'); ?></h2>

		<p>
			<?php _e("This option page allow you to customize the header, footer admin page and the login page.", '6tem9AdminTheme'); ?>
		</p>
<?php
        if ( isset($_POST['action']) && $_POST['action'] )
        {
?>
            <div id="message" class="updated below-h2">
                <p><?php echo _e("Settings has been updated.", '6tem9AdminTheme'); ?></p>
            </div>
<?php
        }

?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>?page=optionsAdminTheme" method="post" id="formOption">		

           <!--  Administration -->              
            <table class="form-table">
                <tbody>
                    <tr valign="top">
	                    <th scope="row"><?php _e("Logo", '6tem9AdminTheme'); ?></th>
	                    <td>
	                        <div id="optionLogo" class="containerOption">
	                        	
								<a href="#" class="uploadButton button">
									<img class="mediaImage <?php echo $optionAdminThemeLogo!=''?'logoPresent':''; ?>" src="<?php echo $optionAdminThemeLogo; ?>" />							
									<?php _e("Choose a logo", '6tem9AdminTheme'); ?>
								</a>
								<input class="mediaUrl" type="hidden" name="tabOptionAdminTheme[logo]" value="<?php echo $optionAdminThemeLogo; ?>">
	                        	<p class="description"><?php _e("This logo will appear in the <strong>admin header</strong> and in your <strong>login page</strong>.", '6tem9AdminTheme'); ?></p>
								<span class="removeLink" <?php echo $optionAdminThemeLogo!=''?'':'style=display:none;'; ?>><?php _e("Delete logo", '6tem9AdminTheme'); ?></span>									
		

	                        </div>
	                    </td>
	                </tr>

	                <tr valign="top">
	                	<th scope="row"><?php _e("Background color", '6tem9AdminTheme'); ?></th>
	                    <td>
	                        <div id="optionHeaderColor" class="containerOption">
								<input type='text' name="tabOptionAdminTheme[background]" class='color-field colorButton' value="<?php echo $optionAdminThemeBackground; ?>">
	                        	<p class="description"><?php _e("Background color of the <strong>admin header</strong> and of the <strong>login page</strong>.", '6tem9AdminTheme'); ?></p>	                        	
	                        </div>
	                    </td>
	                </tr>

					<tr valign="top">
	                	<th scope="row"><?php _e("Header", '6tem9AdminTheme'); ?></th>
	                    <td>
							<input id="optionAdminThemeHeader" name="tabOptionAdminTheme[header]" type="checkbox" value="1" <?php echo $optionAdminThemeHeader==1?"checked='checked'":""; ?>/>
                            <label for="optionAdminThemeHeader"><?php echo _e("Show a header in back office", '6tem9AdminTheme'); ?></label>
	                        <p class="description"><?php _e("Choose to show or hide the header in your <strong>admin</strong>.", '6tem9AdminTheme'); ?></p>	                        	
	                    </td>
	                </tr>

					<tr valign="top">
	                	<th scope="row"><?php _e("Title"); ?></th>
	                    <td>
	                    	<div id="optionSloganShow">
								<input id="optionAdminThemeSlogan" name="tabOptionAdminTheme[slogan]" type="checkbox" value="1" <?php checked($optionAdminThemeSlogan, true, true); ?>/>
	                            <label for="optionAdminThemeSlogan"><?php echo _e("Show title in header", '6tem9AdminTheme'); ?></label>
	                        	<p class="description"><?php _e("Choose to show or hide the website title in your <strong>admin</strong>.", '6tem9AdminTheme'); ?></p>	                        	
                        	</div>
                        </td>
	                </tr>

	                <tr valign="top">
	                	<th scope="row"></th>
	                    <td>
							<div id="optionSloganColor" class="containerOption">
								<input type='text' name="tabOptionAdminTheme[sloganTextColor]" class='color-field colorButton' value="<?php echo $optionAdminThemeSloganTextColor; ?>">
	                        	<p class="description"><?php _e("Title color in the <strong>admin header</strong>.", '6tem9AdminTheme'); ?></p>	                        		                        
	                        </div>
                        </td>
	                </tr>

<?php			

				if ( current_user_can('6tem9_advanced_admin_options') )
				{
?>				
					<!--  Options avancées -->

	            	<tr valign="top">
	                	<th scope="row"><?php echo _e("TinyMce Editor", '6tem9AdminTheme'); ?></th>
	                    <td>
							<div id="optionTinyMceType" class="containerOption">
								<input id="tinymceTypeRich" type='radio' name="tabOptionAdminTheme[tinymceType]" value="rich" <?php echo $optionAdminTinymceType=="rich"?"checked='checked'":""; ?> >
								<label for="tinymceTypeRich"><?php _e("Rich", '6tem9AdminTheme'); ?></label>
								<input id="tinymceTypeSimple" type='radio' name="tabOptionAdminTheme[tinymceType]" value="simple" <?php echo $optionAdminTinymceType=="simple"?"checked='checked'":""; ?>>
								<label for="tinymceTypeSimple"><?php _e("Simple", '6tem9AdminTheme'); ?></label>
								<input id="tinymceTypeEssential" type='radio' name="tabOptionAdminTheme[tinymceType]" value="essential" <?php echo $optionAdminTinymceType=="essential"?"checked='checked'":""; ?>>
								<label for="tinymceTypeEssential"><?php _e("Essential", '6tem9AdminTheme'); ?></label>
	                        </div>
	                    </td>
	                </tr>

	                <tr valign="top">
	                	<th scope="row"><?php echo _e("Footer text", '6tem9AdminTheme'); ?></th>
	                    <td>
							<div id="optionFooterText" class="containerOption">
								<input type='text' name="tabOptionAdminTheme[footerText]" size="50" value="<?php echo stripslashes(htmlentities($optionAdminThemeFooterText)); ?>">
	                        </div>
	                    </td>
	                </tr>

	                <tr valign="top">
	                	<th scope="row"><?php echo _e("Site version", '6tem9AdminTheme'); ?></th>
	                    <td>
							<div id="optionSiteVersion" class="containerOption">
								<input type='text' size="3" name="tabOptionAdminTheme[siteVersion]" value="<?php echo stripslashes(htmlentities($optionAdminThemeSiteVersion)); ?>">
	                        </div>
	                    </td>
	                </tr>

	                <tr valign="top">
	                	<th scope="row"><?php echo _e("Wordpress version", '6tem9AdminTheme'); ?></th>
	                    <td>
							<input id="optionAdminThemeWPVersion" name="tabOptionAdminTheme[wpVersion]" type="checkbox" value="1" <?php echo $optionAdminThemeWPVersion==1?"checked='checked'":""; ?>/>
	                        <label for="optionAdminThemeWPVersion"><?php echo _e("Show Wordpress version in footer", '6tem9AdminTheme'); ?></label>
	                    </td>
	                </tr>
<?php
				}

					# Roles which can see the options below
					$tabAuthorizedRoles = array('reseller', 'editor', 'administrator', 'support6temflex');


					if( is_plugin_active("wordpress-seo/wp-seo.php"))
					{
						global $wp_roles, $current_user;

						# Array contaiting all the roles that the current user can manage
						$tabAllRole = $wp_roles->roles;
						$tabRoleCanBeManaged = apply_filters('editable_roles', $tabAllRole);
						$tabRoleCantBeManaged = array();
						$tabPostType = get_post_types( array('public' => true, 'show_ui' => true ) );

						unset($tabPostType['post']);
						unset($tabPostType['attachment']);

						if ( $current_user->roles[0] == 'support6temflex' )
						{
							unset($tabRoleCanBeManaged['administrator']);
							unset($tabRoleCanBeManaged['support6temflex']);
							$tabRoleCantBeManaged = array('administrator', 'support6temflex');
						}
						else if ( $current_user->roles[0] == 'reseller' )
						{
							unset($tabRoleCanBeManaged['administrator']);
							unset($tabRoleCanBeManaged['support6temflex']);
							unset($tabRoleCanBeManaged['reseller']);
							$tabRoleCantBeManaged = array('administrator', 'support6temflex', 'reseller');
						}
						else if ( $current_user->roles[0] == 'editor' )
						{
							unset($tabRoleCanBeManaged['administrator']);
							unset($tabRoleCanBeManaged['support6temflex']);
							unset($tabRoleCanBeManaged['reseller']);
							unset($tabRoleCanBeManaged['editor']);
							$tabRoleCantBeManaged = array('administrator', 'support6temflex', 'reseller', 'editor');
						}
					}
?>
	            </tbody>
	        </table>

	        <input type="hidden" name="action" value="enregistrerOptionAdminTheme" />
            <p class="submit"><input type="submit" class="button-primary" value="<?php echo _e("Save all options", '6tem9AdminTheme'); ?>" name="submit" />
<?php
                if ( is_multisite() )
                {
?>
                    <input type="submit" name="retablirDefaut" class="button-primary" value="<?php echo _e("Restore default options", '6tem9AdminTheme'); ?>" />
<?php
                }
?>
            </p>
	    </form>
	</div>
<?php
}

# ========================================================================================================================
# Link to plugin option page

function fPluginOptionLink6tem9AdminTheme( $tabLink )
{ 
    $tabLink[] = '<a href="'. get_admin_url(null, 'options-general.php?page=optionsAdminTheme') . '">' . __('Settings') . '</a>';

    return $tabLink;
}
 
add_filter( 'plugin_action_links_6tem9AdminTheme/6tem9AdminTheme.php', 'fPluginOptionLink6tem9AdminTheme' );
?>