<?php
/*
Plugin Name: 6tem9Page Annuaire
Plugin URI: http://www.6tem9.com
Description: Gestion des pages spéciales et des pages libres Version Annuaire
Version: 2.1.1
Author: 6tem9
Author URI: http://www.6tem9.com
*/

# ========================================================================================
# INITIALISATION DU PLUGIN
function fInitialisation6tem9Page()
{
	// Capabilities : 
    $role = 'administrator';
    fAjouterCap( $role, '6tem9_can_hide_admin_page' );

	// Gestion de la sidebar 
    if ( fPluginIsActivate('6tem9PostType/6tem9PostType.php') )
	{
    	$tabItem = array( 
    		'page' => array(	
				'name' => __('Pages', '6tem9Page'),
				'slug' => 'page',
				'public' => true,
				'order' => 1
			)
		);
		add_filter( 'filterAddSidebarItemOptions', function( $tabSidebarItemOption ) use ( $tabItem ) {
	        return fFilterAddSidebarItemOptions( $tabSidebarItemOption, $tabItem );
	    } );

   		$tabCpt = array( 'page', 'yes', 1 );
        add_filter( 'filterAjoutSharingBar', function( $tabSharingBar ) use ( $tabCpt ) {
            return fFilterAjoutSharingBar( $tabSharingBar, $tabCpt );
        } );
   	} 
}

add_action( 'init', 'fInitialisation6tem9Page', 0 );

# ========================================================================================
# CHARGEMENT DES FILTRES ET ACTIONS SUR LES PAGES LISTE ET EDITION
if ( is_admin() )
{
	add_action( 'load-edit.php', 'fAppelActionListe6tem9Page' );
	add_action( 'load-post.php', 'fAppelActionPost6tem9Page' );
	add_action( 'load-post-new.php', 'fAppelActionPost6tem9Page' );
	add_action( 'admin_init', 'fAdminInit6tem9Page' );
	add_action( 'admin_head', 'fHideQuickEditOption', 1 );
	add_action( 'admin_head-nav-menus.php', 'fCustomMenuMetaboxPage' );
}

# ----------------------------------------------------------------------------------------
# Actions et filtres pour la page archive dans l'administration
function fAppelActionListe6tem9Page() 
{
	$screen = get_current_screen();
	if ( $screen->id == 'edit-page' )
	{
		add_action( 'admin_head', 'fHeaderListe6tem9Page' );
		add_action( 'manage_pages_custom_column', 'fRemplissageColonne6tem9Page' );
		add_filter( 'views_edit-page', 'fGestionViewsPage' );
	}
}

# ----------------------------------------------------------------------------------------
# Cache des options qui ne sont utiles aux utilisateurs autre que les super-admin
function fHideQuickEditOption()
{
	if ( !is_super_admin() )
	{
?>
		<script type="text/javascript">
			(function($) {
				$(document).ready(function() {
					$('.inline-edit-menu-order-input').closest('label').remove();
					$('#post_parent').closest('label').remove();
					$('select[name="page_template"]').closest('label').remove();
					// $('input[name="comment_status"]').closest('label').remove();
				});
			})(jQuery);
		</script>
<?php
	}
}

# ----------------------------------------------------------------------------------------
# Actions et filtres pour la page d'edition dans l'administration
function fAppelActionPost6tem9Page() 
{
    $screen = get_current_screen();

    if ( $screen->id == 'page' )
    {
		add_action( 'admin_head', 'fHeaderPost6tem9Page' );
		add_action( 'admin_enqueue_scripts', 'fAjoutScriptsAdminPost6tem9Page' );	
		add_action( 'add_meta_boxes', 'fDefinitionBox6tem9Page' ); // Metaboxes dediees aux pages
        add_action( 'save_post', 'fUpdateChamp6tem9Page', 10, 3 );

		$slug = 'page';

		add_filter( 'htmlGlobalOptions', 'fAddOptionMetaboxTypePage', 10, 1 );
		add_filter( 'htmlGlobalOptions', 'fAddOptionComment', 11, 1 );

		if ( current_user_can( '6tem9_can_hide_admin_page' ) )
			add_filter( 'htmlGlobalOptions', 'fAddOptionMetaboxOnlyAdminPage', 100, 1 );			

		// Gestion des metaboxes de WordPress 
		// add_filter( 'filterMetaboxesPostType', function( $tabMetaboxesPostType ) use ( $slug ) {
	 //        return fAddFilterMetaboxesPostType( $tabMetaboxesPostType, $slug );
	 //    } );
		    
    }
}

# ----------------------------------------------------------------------------------------
function fInit6tem9Page()
{
	if ( fPluginIsActivate( '6tem9PostType/6tem9PostType.php' ) )
 		fInitFilterProtectedSlugPostType( 'page' ); // Add slug to protected list 
}
add_action( 'init', 'fInit6tem9Page', 15 );

# ----------------------------------------------------------------------------------------
function fAdminInit6tem9Page()
{
	// Traduction
	load_plugin_textdomain( '6tem9Page', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
	add_filter( 'manage_edit-page_columns', 'fDefinitionColonnePage' );
}

# ----------------------------------------------------------------------------------------
function fAjoutScriptsAdminPost6tem9Page()
{
	wp_register_script( 'jquery-form-repeater', plugins_url( 'scripts/jquery.form-repeater.js', __FILE__ ) );
	wp_enqueue_script( 'jquery-form-repeater' );
}

# ----------------------------------------------------------------------------------------
# Header de la page archive
function fHeaderListe6tem9Page()
{
?>
	<style type="text/css" media="screen">
		.widefat th.column-vignette, 
		.column-vignette{width: 100px;text-align:center;}
		.column-typePage { width: 15%; }
	</style>
<?php
}

# ----------------------------------------------------------------------------------------
# Header de la page d'edition
function fHeaderPost6tem9Page()
{
	global $post;
	
	$modeleAssocie = get_post_meta( $post->ID, '_wp_page_template', true );
	$chemin6tem9Plugin = get_settings('siteurl') . '/wp-content/plugins/' . plugin_basename(dirname(__FILE__)) ;

	echo '<style type="text/css" media="screen">
			.column-typePage { width: 15%; }
        	.itemCache { display: none; }
        	.form-page th { width: 160px; }
        	.form-info th { width: 260px; }
        	.form-info td input, .form-info-detail td input { width: 100%; }
        	.form-info-detail th { width: 260px; padding: 10px; text-align: right !important; }
        	.form-info-detail th label { font-weight: normal }
        	.form-info-detail td { padding: 5px 10px 5px 0; }';

	if ( in_array( $modeleAssocie, array('contact.php', 'testimonials.php', 'legalNotices.php') ) )
		echo 'label[for=comment_status]{ display:none;}';
	echo '</style>';

	?>
	<script type="text/javascript">
	jQuery(function() {
		
		jQuery('.appliquerTypePage').on('click', function(event) {
			event.preventDefault();
			/* Act on the event */
			jQuery(this).attr({disable: 'disabled'});
			jQuery(this).toggleClass('disabled');
			jQuery('input[name=save]').click();
			jQuery('input[name=save]').prev('.spinner').toggleClass('is-active');
			jQuery('.spinner.is-active').toggleClass('is-active');
		});
	});
	</script>
	<?php
}

# ----------------------------------------------------------------------------------------
# Suppression de la modification rapide
function fRemoveQuickEdit( $actions )
{
    unset( $actions['inline hide-if-no-js'] );
    return $actions;
}

# ----------------------------------------------------------------------------------------
# Gestion du nombre d'items sur les liens situés au dessus de la liste
function fGestionViewsPage($views) 
{
	$args['post_type'] = 'page';
	$queryPost = new WP_Query($args);
	$nbPageTotal = $queryPost->found_posts;
	$views['all'] = preg_replace("#\(.+\)#", "(".$nbPageTotal.")", $views['all']);

	$args['post_type'] = 'page';
	$args['post_status'] = 'publish';
	$queryPost = new WP_Query($args);
	$nbPagePublish = $queryPost->found_posts;
	if ($nbPagePublish)
		$views['publish'] = preg_replace("#\(.+\)#", "(".$nbPagePublish.")", $views['publish']);
	else
		unset ($views['publish'] );

	$args['post_type'] = 'page';
	$args['post_status'] = 'draft';
	$queryPost = new WP_Query($args);
	$nbPageDraft = $queryPost->found_posts;
	if ($nbPageDraft)
		$views['draft'] = preg_replace("#\(.+\)#", "(".$nbPageDraft.")", $views['draft']);
	else
		unset ($views['draft'] );

	$args['post_type'] = 'page';
	$args['post_status'] = 'trash';
	$queryPost = new WP_Query($args);
	$nbPageTrash = $queryPost->found_posts;
	if ($nbPageTrash)
		$views['trash'] = preg_replace("#\(.+\)#", "(".$nbPageTrash.")", $views['trash']);
	else
		unset ($views['trash'] );

	return $views;
}

# ----------------------------------------------------------------------------------------
# Personnalisation des colonnes de la liste 
function fDefinitionColonnePage( $tabColonne ) 
{
	$tabColonneInitial = $tabColonne;
	unset($tabColonne);

	$tabColonne['cb'] = "<input type=\"checkbox\" />";
	$tabColonne['vignette'] = '<i class="fa fa-picture-o"></i>';
	$tabColonne['title'] = $tabColonneInitial['title'];
	$tabColonne['typePage'] = "Type";
	$tabColonne['author'] = $tabColonneInitial['author'];
	$tabColonne['date'] = $tabColonneInitial['date'];

	# SEO score
	global $current_user;
	$tabOptionAdminTheme = fGetTabOptionAdminTheme();

	if ( fPluginIsActivate('wordpress-seo/wp-seo.php') && current_user_can( 'manage_box_seo' ) )
	{
		$tabColonne['wpseo-score'] = $tabColonneInitial['wpseo-score'];
		$tabColonne['wpseo-score-readability'] = $tabColonneInitial['wpseo-score-readability'];		
		$tabColonne['wpseo-title'] = $tabColonneInitial['wpseo-title'];
		$tabColonne['wpseo-metadesc'] = $tabColonneInitial['wpseo-metadesc'];
	}
	
	return $tabColonne;
}

# ----------------------------------------------------------------------------------------
function fRemplissageColonne6tem9Page( $colonne ) 
{
    global $post;
    switch( $colonne) 
    {
        case 'vignette' :
            if (has_post_thumbnail( $post->ID))
                echo '<a href="' . get_edit_post_link( $post->ID, true) . '" title="' . esc_attr(__( 'Edit this item' )) . '">' . get_the_post_thumbnail( $post->ID, array(100,100)). '</a>';
        	break;

        case 'typePage' :
			$typePage = get_post_meta( $post->ID, 'typePage', true );
			switch ( $typePage ) 
			{
				case "testimonials.php" :
					$typePageText = __("Testimonials", "6tem9Page");
					break;
				case "contact.php" :
					$typePageText = __("Contact", "6tem9Page");		
					break;
				case "legalNotices.php" :
					$typePageText = __("Legal notices", "6tem9Page");
					break;
				case "hidden" :
					$typePageText = __("Hidden", "6tem9Page");		
					break;
				default :
				case "default" :
					$typePageText = __("Free", "6tem9Page");
					break;
			}
            echo $typePageText;
        	break;
    }
}

# ----------------------------------------------------------------------------------------
# Permet de ne pas recuperer les pages visibles seulement pas les roles pouvant activer les plugins
function fFiltreListePage( $query ) 
{
	if ( !current_user_can('activate_plugins') && isset($query->query_vars['post_type']) && $query->query_vars['post_type']=='page' && is_admin() )
	{
		$query->set('meta_query', array(
			'relation' => 'OR',
            array(  'key' => 'hiddenPage',
                    'compare' => '!=',
                    'value' => 1
            	),
			array(  'key' => 'hiddenPage',
                    'compare' => 'NOT EXISTS'
            	)
            )
        );  
	}
}
add_action( 'pre_get_posts', 'fFiltreListePage' );

# ========================================================================================
# BOXES

# ----------------------------------------------------------------------------------------
# Definition des box 
function fDefinitionBox6tem9Page()
{
	global $post;
	if ( get_current_blog_id() != 1 || ( get_current_blog_id() == 1 && $post->post_type == 'page' && current_user_can( 'edit_other_posts' ) ) )
		remove_meta_box( 'pageparentdiv', 'page', 'side' );

	$modeleAssocie = get_post_meta( $post->ID, '_wp_page_template', true );

	if ( $modeleAssocie=='contact.php' )
		add_meta_box( "idBoxDestinataireContact", "Destinataires", "fContenuBoxOptionPage", "page", "normal", "high" );
	else if ( $modeleAssocie=='legalNotices.php' )
		add_meta_box( "idBoxInfoMentionsLegales", "Informations des mentions l&eacute;gales", "fContenuBoxInfoMentionsLegales", "page", "normal", "high" );

	add_meta_box( 'boxGlobalOptions', __('Options', '6tem9pcn'), 'fContentBoxGlobalOptions', 'page', 'side', 'low', $post );

	if ( $modeleAssocie!='contact.php' )
		remove_meta_box( 'idBoxGeo', 'page', 'normal' );

	if ( $post->comment_status=='closed' )
		remove_meta_box( 'commentsdiv', 'page', 'normal' );
}

# ----------------------------------------------------------------------------------------
# Ajout l'option "Type de page" dans la box d'options generales
function fAddOptionMetaboxTypePage( $htmlGlobalOptions )
{
	global $post;

	$custom = get_post_custom($post->ID);
	$typePage = $custom["typePage"][0];
	
	$modeleAssocie = get_post_meta( $post->ID, '_wp_page_template', true );
	if ( $typepage=='default' && !in_array( $modeleAssocie, array('contact.php', 'testimonials.php', 'legalNotices.php') ) )
		$selectDefaut = 'selected';
	else
		$selectDefaut = '';

	$pageTypeOption = '<p><label for="typePage" class="selectit">';
	$pageTypeOption .= __('Page type', '6tem9Page');
	$pageTypeOption .= '</br>';
	$pageTypeOption .= '<select name="typePage" id="typePage" class="">';
		$pageTypeOption .= '<option value="free" ' . $selectDefaut . '>' . __("Free", "6tem9Page") . '</option>';
		$pageTypeOption .= '<option value="contact" ' . selected($modeleAssocie, 'contact.php', false) . '>' . __("Contact", "6tem9Page") . '</option>';
		// $pageTypeOption .= '<option value="testimonials" ' . selected($modeleAssocie, 'testimonials.php', false) . '>' . __("Testimonials", "6tem9Page") . '</option>';
		// $pageTypeOption .= '<option value="legalNotices" ' . selected($modeleAssocie, 'legalNotices.php', false) . '>' . __("Legal notices", "6tem9Page") . '</option>';
	$pageTypeOption .= '</select>';
	$pageTypeOption .= '<a href="#" class="preview button appliquerTypePage" >' . __('Apply') . '</a>';
	$pageTypeOption .= '</label>';

	$pageTypeOption .= '</p>';

	$htmlGlobalOptions[] = $pageTypeOption;

	return $htmlGlobalOptions;
}

# ----------------------------------------------------------------------------------------
# Ajout l'option "Visible seulement par les adminsatraeur" dans la box d'options generales
function fAddOptionMetaboxOnlyAdminPage( $htmlGlobalOptions )
{
	global $post;

	$custom = get_post_custom($post->ID);
	$isPageHidden = $custom["hiddenPage"][0];

	# Hide if not super admin
	$hiddenPageOption = '<p><label for="hiddenPage">';
	$hiddenPageOption .= '<input type="checkbox" value="1" id="hiddenPage" name="hiddenPage" ' . checked($isPageHidden, true, false) . ' />&nbsp;';				
	$hiddenPageOption .= __("Hide this page for non-superadmins", "6tem9Page");
	$hiddenPageOption .= '</label></p>';

	$htmlGlobalOptions[] = $hiddenPageOption;

	return $htmlGlobalOptions;
}

# ----------------------------------------------------------------------------------------
# Ajout l'option activer ou non les commentaires
function fAddOptionComment( $htmlGlobalOptions )
{
	global $post;
    $option = '<p><label for="comment_status" class="selectit">';
    $option .= '<input name="comment_status" type="checkbox" id="comment_status" value="open" ' . checked($post->comment_status, 'open', false) . ' /> ' . __( 'Allow comments.' ) . '</label>';
    $option .= '</p>';

	$htmlGlobalOptions[] = $option;

	return $htmlGlobalOptions;
}
       

# ----------------------------------------------------------------------------------------
# Afficher les options des pages
function fContentBoxGlobalOptions()
{
    global $post;

    // Filtre d'ajout d'options générales
    $htmlGlobalOptions = apply_filters( 'htmlGlobalOptions', $htmlGlobalOptions ); 
    // Affichage de chaque option dans la box d'options générales
    foreach ( $htmlGlobalOptions as $option )
        echo $option;
}

# ----------------------------------------------------------------------------------------
# Contenu de la box : Informations des mentions légales
function fContenuBoxInfoMentionsLegales()
{
	global $post;

	$custom = get_post_custom($post->ID);

	$name = $custom["name"][0];
	$firstname = $custom["firstname"][0];
	$adresse = $custom["adresse"][0];
	$socialCapital = $custom["socialCapital"][0];
	$email = $custom["email"][0];
	$phoneNumber = $custom["phoneNumber"][0];
	$rcs = $custom["rcs"][0];
	$tvaIntra = $custom["tvaIntra"][0];
	// $refTitrePro = $custom["refTitrePro"][0];
	$responsable = $custom["responsable"][0];
	$realisation = $custom["realisation"][0];
	$cnil = $custom["cnil"][0];

?>
	<table class="form-table form-info">
		<tbody>
			<tr>
				<th>
					<label for="name"><?php _e('Name', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="name" value="<?php echo $name; ?>" />
					<span class="description"><?php _e('Name of your company / association / ...', '6tem9Page'); ?></span>
				</td>
			</tr>
			<tr>
				<th>
					<label for="firstname"><?php _e('Firstname', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="firstname" value="<?php echo $firstname; ?>" />
				</td>
			</tr>
			<tr>
				<th>
					<label for="adresse"><?php _e('Address', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="adresse" value="<?php echo $adresse; ?>" />
					<span class="description"><?php _e('Home address / head office address ...', '6tem9Page'); ?></span>
				</td>
			</tr>
			<tr>
				<th>
					<label for="socialCapital"><?php _e('Social capital', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="socialCapital" value="<?php echo $socialCapital; ?>" />
					<span class="description"><?php _e('Amount of the company social capital', '6tem9Page'); ?></span>
				</td>
			</tr>
			<tr>
				<th>
					<label for="email"><?php _e('E-mail', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="email" value="<?php echo $email; ?>" />
				</td>
			</tr>
			<tr>
				<th>
					<label for="phoneNumber"><?php _e('Phone number', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="phoneNumber" value="<?php echo $phoneNumber; ?>" />
				</td>
			</tr>
			<tr>
				<th>
					<label for="rcs"><?php _e('N&deg;RCS', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="rcs" value="<?php echo $rcs; ?>" />
					<span class="description"><?php _e('Directory of trades registration number for a handmade acitvity.', '6tem9Page'); ?></span>					
				</td>
			</tr>
			<tr>
				<th>
					<label for="tvaIntra"><?php _e('Intra-community TVA number', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="tvaIntra" value="<?php echo $tvaIntra; ?>" />
					<span class="description"><?php _e('For retail websites.', '6tem9Page'); ?></span>					
				</td>
			</tr>
<!-- 			<tr>
				<th>
					<label for="refTitrePro"><?php _e('Reference for professionnal title and professionnal applicable rules', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="refTitrePro" value="<?php echo $refTitrePro; ?>" />
					<span class="description"><?php _e('For a regulated activity.', '6tem9Page'); ?></span>					
				</td>
			</tr> -->	
			<tr>
				<th>
					<label for="responsable"><?php _e('Responsible of publication', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="responsable" value="<?php echo $responsable; ?>" />
				</td>
			</tr>		
<?php
			// if revendeur, admin ou support
			$user = wp_get_current_user();
			
			if ( in_array('administrator', $user->roles) || in_array('reseller', $user->roles) || in_array('support6temflex', $user->roles) )
			{ 
?>		
				<tr>
					<th>
						<label for="realisation"><?php _e('Website realisation', '6tem9Page'); ?></label>
					</th>
					<td>
						<input type="text" name="realisation" value="<?php echo $realisation; ?>" />
					</td>
				</tr>
<?php
			}
?>				
			<tr>
				<th>
					<label for="cnil"><?php _e('CNIL statement number', '6tem9Page'); ?></label>
				</th>
				<td>
					<input type="text" name="cnil" value="<?php echo $cnil; ?>" />
				</td>
			</tr>
		</tbody>
	</table>
<?php	
}

# ----------------------------------------------------------------------------------------
# Contenu de la box : Option

function fContenuBoxOptionPage()
{
	global $post;

	$custom = get_post_custom($post->ID);
	$utilisationMultiObjet = $custom["utilisationMultiObjet"][0];
	$destinataireContactMonoObjet = $custom["destinataireContactMonoObjet"][0];
	$tabMultiObjet = $custom["tabMultiObjet"][0];
	
	$tabMultiObjet = unserialize($tabMultiObjet);
	
	if (!isset($utilisationMultiObjet))
		$utilisationMultiObjet =false;
?>
	
	<table class="form-table form-info">
		<tbody>
			<tr>
				<th>
					<label for="destinataireContactMonoObjet">
						<input type="radio" name="utilisationMultiObjet" id="sansMultiObjet" value="false" <?php if (!$utilisationMultiObjet or $utilisationMultiObjet=="false") echo 'checked';?> /> 
						<label for="sansMultiObjet">Destinataire(s) sans objet</label>
					</label>
				</th>
				<td>
					<input type="text" name="destinataireContactMonoObjet" value="<?php echo $destinataireContactMonoObjet; ?>" />
					<span class="description">Les adresses e-mail doivent &ecirc;tre s&eacute;par&eacute;es par une virgule. L'adresse par défaut est celle du responsable du site (<?php echo get_option('admin_email'); ?>)</span>
				</td>
			</tr>
		</tbody>
	</table>

	<div class="containerObjetDestinataire">

		<table class="form-table form-info">
			<tbody>
				<tr>
					<th>
						<input type="radio" name="utilisationMultiObjet" id="avecMultiObjet" value="true" <?php if ($utilisationMultiObjet=="true") echo 'checked';?> />
						<label for="avecMultiObjet">Destinataire(s) multi-objets</label>
					</th>
					<td><button type="button" class="btnAdd button addElement">Ajouter un objet</button></td>
				</tr>
			</tbody>
		</table>

		<div class="itemObjetRepeater itemCache">
			<table class="form-table form-info-detail">
				<tbody>
					<tr>
						<th><label for="tabMultiObjet_0_objet">Objet</label></th>
						<td><input type="text" name="tabMultiObjet[0][objet]" id="tabMultiObjet_0_objet" data-pattern-name="tabMultiObjet[++][objet]" data-pattern-id="tabMultiObjet_++_objet" value="" /></td>
					</tr>
					<tr>
						<th><label for="tabMultiObjet_0_destinataire">Destinataires</label></th>
						<td>
							<input type="text" name="tabMultiObjet[0][destinataire]" id="tabMultiObjet_0_destinataire" data-pattern-name="tabMultiObjet[++][destinataire]" data-pattern-id="tabMultiObjet_++_destinataire" value="" />
							<span class="description">Les adresses e-mail doivent &ecirc;tre s&eacute;par&eacute;es par une virgule. L'adresse par défaut est celle du responsable du site (<?php echo get_option('admin_email'); ?>)</span>
						</td>
					</tr>
					<tr>
						<th></th>
						<td><button type="button submitdelete" class="btnRemove button">Supprimer</button></td>
					</tr>
				</tbody>
			</table>
		</div>

<?php
		for ($i=0; $i<sizeof($tabMultiObjet); $i++) 
		{
?>
			<div class="itemObjetRepeater">
				<table class="form-table form-info-detail itemObjetRepeater">
					<tbody>
						<tr>
							<th><label for="tabMultiObjet_<?php echo $i+1; ?>_objet">Objet</label></th>
							<td><input type="text" name="tabMultiObjet[<?php echo $i+1; ?>][objet]" id="tabMultiObjet_<?php echo $i+1; ?>_objet" data-pattern-name="tabMultiObjet[++][objet]" data-pattern-id="tabMultiObjet_++_objet" value="<?php echo $tabMultiObjet[$i]['objet']; ?>" /></td>
						</tr>
						<tr>
							<th><label for="tabMultiObjet_<?php echo $i+1; ?>_destinataire">Destinataires</label></th>
							<td>
								<input type="text" name="tabMultiObjet[<?php echo $i+1; ?>][destinataire]" id="tabMultiObjet_<?php echo $i+1; ?>_destinataire" data-pattern-name="tabMultiObjet[++][destinataire]" data-pattern-id="tabMultiObjet_++_destinataire" value="<?php echo  $tabMultiObjet[$i]['destinataire']; ?>" />
								<span class="description">Les adresses e-mail doivent &ecirc;tre s&eacute;par&eacute;es par une virgule. L'adresse par défaut est celle du responsable du site (<?php echo get_option('admin_email'); ?>)</span>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
<?php
		}
?>
	</div>

	<script type="text/javascript">
		jQuery('.containerObjetDestinataire').repeater({
			btnAddClass: 'btnAdd',
			btnRemoveClass: 'btnRemove',
			groupClass: 'itemObjetRepeater',
			minItems: 0,
			maxItems: 20,
			startingIndex: <?php echo sizeof($tabMultiObjet); ?>,
			reindexOnDelete: true,
			repeatMode: 'insertAfterLast',
			animation: null,
			animationSpeed: 400,
			animationEasing: 'swing',
			clearValues: true
		});	
	</script>
	
<?php
}

# ========================================================================================
# Gestion des menus 

# ----------------------------------------------------------------------------------------
function fCustomMenuMetaboxPage() 
{
	global $nav_menu_selected_id;
	$currentMenuSlug = wp_get_nav_menu_object($nav_menu_selected_id)->slug;

	if ( $currentMenuSlug != 'menu-espace-prive' )
	{
		add_meta_box( 'add-filter-pages' , __('Pages'), 'fNavMenuContentMetaboxFilterPage', 'nav-menus', 'side','default'); //, 'default', array('slug' => 'page') );
	}

	remove_meta_box('add-post-type-page', 'nav-menus', 'side');
}

# ----------------------------------------------------------------------------------------
function fNavMenuContentMetaboxFilterPage( $post, $metabox )
{
	# Exlude "Mentions légales"
	$pageMentionLegale = get_posts(
	    array(
	        'name'      => 'mentions-legales',
	        'post_type' => 'page'
	    )
	);

	$queryPage = new WP_Query( array( 'post__not_in' => array($pageMentionLegale[0]->ID), 'showposts' => -1, 'post_type' => 'page'  ) );

	$walker = new Walker_Nav_Menu_Checklist( array() );
?>

	<div id="cpt-single-pagespeciale" class="posttypediv">
	  	<div id="tabs-panel-cpt-single-pagespeciale" class="tabs-panel tabs-panel-active">
			<ul id="ctp-archive-checklist" class="categorychecklist form-no-clear">
<?php
				echo walk_nav_menu_tree( array_map('wp_setup_nav_menu_item', $queryPage->posts), 0, (object) array( 'walker' => $walker) );
?>
			</ul>
	  	</div><!-- .tabs-panel -->

		<p class="button-controls">
		  	<span class="add-to-menu">
				<input type="submit"<?php disabled( $nav_menu_selected_id, 0 ); ?> class="button-secondary submit-add-to-menu right" value="<?php esc_attr_e('Add to Menu'); ?>" name="add-ctp-archive-menu-item" id="submit-cpt-single-pagespeciale" />
		  		<span class="spinner"></span>
		  	</span>
		</p>
	</div>
<?php
}


# ========================================================================================
# SAVE POST 

# ----------------------------------------------------------------------------------------
function fUpdateChamp6tem9Page()
{
	global $post, $wpdb;

	// Option de page
	update_post_meta( $post->ID, "hiddenPage", isset($_POST['hiddenPage'])?$_POST['hiddenPage']:'' );
	update_post_meta( $post->ID, "showSharingBar", isset($_POST['showSharingBar'])?$_POST['showSharingBar']:'' );
	// update_post_meta( $post->ID, "showSidebar", $_POST['showSidebar'] );

	// Mise a jour du modele associe
	if ( $_POST['typePage']=='free' )
	{
		if ( in_array( get_post_meta( $post->ID, '_wp_page_template', true ), array('contact.php', 'testimonials.php', 'legalNotices.php') ) )
		{
			update_post_meta( $post->ID, '_wp_page_template', 'default' );
			// Commentaires desactives
			$wpdb->query( 
				$wpdb->prepare("UPDATE " . $wpdb->prefix . "posts SET comment_status = 'closed' where ID = %d", $post->ID )
			);
		}
	}

	if ( $_POST['typePage']=='contact' )
	{
		update_post_meta( $post->ID, '_wp_page_template', 'contact.php' );
		update_post_meta( $post->ID, 'typePage', 'contact.php' );
		// Commentaires desactives
		$wpdb->query( 
			$wpdb->prepare("UPDATE " . $wpdb->prefix . "posts SET comment_status = 'closed' where ID = %d", $post->ID )
		);		
	}
	else if ( $_POST['typePage']=='testimonials' )
	{
		update_post_meta( $post->ID, '_wp_page_template', 'testimonials.php' );
		update_post_meta( $post->ID, 'typePage', 'testimonials.php' );
		// Commentaires autorises
		$wpdb->query( 
			$wpdb->prepare("UPDATE " . $wpdb->prefix . "posts SET comment_status = 'open' where ID = %d", $post->ID )
		);		
	}
	else if ( $_POST['typePage']=='legalNotices' )
	{
		update_post_meta( $post->ID, '_wp_page_template', 'legalNotices.php' );
		update_post_meta( $post->ID, 'typePage', 'legalNotices.php' );
		// Commentaires desactives
		$wpdb->query( 
			$wpdb->prepare("UPDATE " . $wpdb->prefix . "posts SET comment_status = 'closed' where ID = %d", $post->ID )
		);		
	}

	if (isset($_POST["name"])) update_post_meta( $post->ID, "name", $_POST["name"] );
	if (isset($_POST["firstname"])) update_post_meta( $post->ID, "firstname", $_POST["firstname"] );
	if (isset($_POST["adresse"])) update_post_meta( $post->ID, "adresse", $_POST["adresse"]) ;	
	if (isset($_POST["socialCapital"])) update_post_meta( $post->ID, "socialCapital", $_POST["socialCapital"]) ;	
	if (isset($_POST["email"])) update_post_meta( $post->ID, "email", $_POST["email"] );
	if (isset($_POST["phoneNumber"])) update_post_meta( $post->ID, "phoneNumber", $_POST["phoneNumber"] );
	if (isset($_POST["rcs"])) update_post_meta( $post->ID, "rcs", $_POST["rcs"] );
	if (isset($_POST["tvaIntra"])) update_post_meta( $post->ID, "tvaIntra", $_POST["tvaIntra"] );
	// if (isset($_POST["refTitrePro"])) update_post_meta( $post->ID, "refTitrePro", $_POST["refTitrePro"] );
	if (isset($_POST["responsable"])) update_post_meta( $post->ID, "responsable", $_POST["responsable"] );
	if (isset($_POST["realisation"])) update_post_meta( $post->ID, "realisation", $_POST["realisation"] );
	if (isset($_POST["cnil"])) update_post_meta( $post->ID, "cnil", $_POST["cnil"] );

	if (isset($_POST["utilisationMultiObjet"])) update_post_meta( $post->ID, "utilisationMultiObjet", $_POST["utilisationMultiObjet"] );
	if (isset($_POST["destinataireContactMonoObjet"])) update_post_meta( $post->ID, "destinataireContactMonoObjet", $_POST["destinataireContactMonoObjet"] );

	if (isset($_POST["tabMultiObjet"])) 
	{
		$tabMultiObjet = @array_slice($_POST["tabMultiObjet"],1);
		update_post_meta( $post->ID, "tabMultiObjet", $tabMultiObjet );
	}
}
?>