<?php

# ==================================================================================================================
# Scripts et styles

if ( is_admin() )
{
	add_action( 'admin_enqueue_scripts', 'fScriptGestionDoublons' );
	//add_action( 'admin_head', 'fHeaderOptionsAdminTheme' );
	//add_action( 'in_admin_header', 'fAdminPreHeader' );
	add_action( 'admin_init', 'fEnregistrerGestionDoublons' );
	add_action( 'admin_menu', 'fDefinitionPageGestionDoublons', 99 );
}

# ------------------------------------------------------------------------------------------------------------------
# Ajout des scripts Wordpress
function fScriptGestionDoublons() 
{
	if ( isset($_GET['page']) && $_GET['page'] == "optionsGestionDoublons" )
	{
		//wp_enqueue_media();
		//wp_enqueue_script( 'thickbox' );
		//wp_enqueue_script( 'media-upload' );
		//wp_enqueue_style( 'wp-color-picker' );
		//wp_enqueue_script( 'wp-color-picker');

		//wp_register_script( 'optionAdminTheme', plugin_dir_url( dirname(__FILE__) ) . '/js/pageOptionAdminTheme.js', '', '', true );
		//wp_enqueue_script( 'optionAdminTheme' );

	
	        // Script and style for Client manager
	        wp_register_style( 'bootstrap', plugins_url( '../assets/bootstrap/css/bootstrap.min.css', __FILE__ ), '', null );
	        wp_enqueue_style( 'bootstrap' );    
	        
	        wp_register_script( 'bootstrap', plugins_url( '../assets/bootstrap/js/bootstrap.min.js', __FILE__ ), '', null, true );
	        wp_enqueue_script( 'bootstrap' );
	        
	        wp_register_script( 'bootstrap-typeahead', plugins_url( '../assets/bootstrap-ajax-typeahead-master/js/bootstrap-typeahead.min.js', __FILE__ ), '', null, true );
	        wp_enqueue_script( 'bootstrap-typeahead' );

	        wp_register_script( 'jquery-impromptu', plugins_url( '../assets/jquery-impromptu/jquery-impromptu.js', __FILE__ ), array( 'jquery' ), '1.0', true );
	        wp_enqueue_script( 'jquery-impromptu' );
	        wp_register_style( 'jquery-impromptu', plugins_url( '../assets/jquery-impromptu/jquery-impromptu.css', __FILE__ ) );
	        wp_enqueue_style( 'jquery-impromptu' );

	        wp_register_script( 'jquery-6tem9-pcn', plugins_url( '../assets/jquery-6tem9-pcn.js', __FILE__ ), array( 'jquery', 'jquery-impromptu' ), '1.0', true );
	        wp_enqueue_script( 'jquery-6tem9-pcn' );

		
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
function fDefinitionPageGestionDoublons()
{	
	$currentUser = wp_get_current_user();
	$tabRole = $currentUser->roles;

	if ( current_user_can('6tem9_custom_admin_header') )
	{
	    //$pageOptionAdminTheme = add_options_page(__('Libellés du Site', '6tem9AdminTheme'), __('Libéllés du Site', '6tem9AdminTheme'), '6tem9_custom_admin_header', 'optionsAdminAnnuaire', 'fContenuOptionsAnnuaire');
		$pageOptionAdminTheme = add_options_page('Gestion des doublons', 'Gestion des doublons', '6tem9_custom_admin_header', 'optionsGestionDoublons', 'fContenuGestionDoublons');
	}
	return;
}




# ------------------------------------------------------------------------------------------------------------------
# ENREGISTRER
# ------------------------------------------------------------------------------------------------------------------
function fEnregistrerGestionDoublons()
{
	// Récupération et enregistrement des options
	if ( isset($_POST['action']) && $_POST['action'] == 'enregistrerGestionDoublons' )
	{	
		//print_r($_POST); 
		//$tabOptionsAnnuaire = $_POST['tabOptionsAnnuaire'];
		//print_r($tabOptionsAnnuaire);
        // On enregistre le tableau des options générales
        //update_option('tabOptionsAnnuaire', $tabOptionsAnnuaire );

        // Si le mode multisite est activé, on vérifie si le site courant sert de base paramétrable pour le plugin
        // Si oui, on met à jour les paramètres par défaut du réseau
        /*if ( is_multisite() )
        {
            $idSiteDefaut = get_site_option("defautSiteIdAdminTheme");
            if($idSiteDefaut == get_current_blog_id())
                update_site_option("defautTabOptionAdminTheme", $tabOptionAdminTheme);
        }
        */
        
        #if ( $_POST['retablirDefaut'] ) delete_option('tabOptionAdminTheme');
	}
}

# ------------------------------------------------------------------------------------------------------------------
# Affichage du contenu de la page d'options pour un site
# ------------------------------------------------------------------------------------------------------------------
function fContenuGestionDoublons()
{
	global $wpdb;
	
	$tablePosts       = $wpdb->prefix.'posts';
    
	$choix 	= 'vitrine';    
	$pas 	= 200;
	$debut 	= 0;

	if (isset($_GET['debut'])) 	$debut = $_GET['debut'];
	if (isset($_POST['choix'])) $choix = $_POST['choix'];
	if (isset($_GET['choix'])) 	$choix = $_GET['choix'];

	$allposts = $wpdb->get_results( "SELECT * FROM pcnposts where post_type='$choix'
								   GROUP BY post_title
								   HAVING COUNT(*)>1
								   LIMIT $debut,$pas"

						);

?>

<div>
	<form action="<?php echo $_SERVER['PHP_SELF']; ?>?page=optionsGestionDoublons" id="formDoublon" method="post" >
		<label for="choix">Lister les doublons pour </label>
		<select name="choix">
			<option value="vitrine" 		<?php selected( $choix, 'vitrine' ); ?>>Vitrine</option>
			<option value="lieu-visite" 	<?php selected( $choix, 'lieu-visite' ); ?>>Lieux</option>
			<option value="professionnel" 	<?php selected( $choix, 'professionnel' ); ?>>Professionnels</option>
			<option value="annonce" 		<?php selected( $choix, 'annonce' ); ?>>Annonces</option>
			<option value="mairie" 			<?php selected( $choix, 'mairie' ); ?>">Mairies</option>
		</select>

		<input type="submit" name="validation" value="Voir les doublons"></button>

	</form>
</div>
<h2>Voici les doublons de la famille : <?php echo $choix; ?></h2>

<table id="tableauClient" class="wp-list-table widefat fixed striped pages">
			<thead>
				<tr>
					<th width="5%">ID</th>
					<th width="30%">Nom fiche</th>
					<th width="10%">Email</th>
					<th width="5%">CP</th>
					<th width="15%">image</th>
					<th width="30%">Lien fiche</th>
					<th width="5%"></th>
				</tr>
			</thead>

<?php					

	foreach ($allposts as $singlepost) 
	{ 
		$allposts2 = $wpdb->get_results( "SELECT * FROM pcnposts where post_type='$choix' and post_title = '".$singlepost->post_title."'"
								   

						);
		foreach ($allposts2 as $singlepost2) 
		{
			//$tmpPost = get_post($singlepost2->ID);
			$custom = get_post_custom($singlepost2->ID);			
         	print( '<tr>');
         	printf('<td>%s</td>',$singlepost2->ID);
         	printf('<td>%s</td>',$singlepost2->post_title);
         	printf('<td>%s</td>',$custom['mail'][0]);
         	printf('<td>%s</td>',$custom['codepostal'][0]);
         	printf('<td>%s</td>',$custom['image1'][0]);
         	printf('<td><a href="%s" target="_blank"  aria-hidden="true" data-toggle="popover" data-placement="right" data-html="true" data-trigger="hover" data-content="<strong>Urls du site</strong>">%s</a></td>',$singlepost2->guid,$singlepost2->guid);
			echo '<td>       	
         	<span data-nonce="' . wp_create_nonce( 'deletepost_'.$singlepost2->ID ) . '" data-idpost="' . $singlepost2->ID . '" data-txtprompt="Suppression définitive du post ' . $singlepost2->ID . ' : ' . $singlepost2->post_title . '" class="deletePost btn btn-xs btn-danger" ><i class="fa fa-trash"></i></span></td>';
         	print( '</tr>');

         }			

	}
?>
</table>

<?php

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