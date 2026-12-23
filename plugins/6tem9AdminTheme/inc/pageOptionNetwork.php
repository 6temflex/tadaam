<?php
# ==============================================================================================================================================
# Options du plugin pour un réseau multi-sites

# ------------------------------------------------------------------------------------------------------------------
# Création de la page d'option pour un réseau multi-sites
function fDefinitionPageOptionsAdminThemeReseau()
{
    add_submenu_page( 'settings.php', __("Administration","6tem9AdminTheme"), __("Administration","6tem9AdminTheme"), 'manage_network', 'optionsAdminThemeReseau', 'fContenuOptionsAdminThemeReseau' );
}

add_action( 'network_admin_menu', 'fDefinitionPageOptionsAdminThemeReseau' );

# ------------------------------------------------------------------------------------------------------------------
# Affichage du contenu de la page d'options du réseau multisite
function fContenuOptionsAdminThemeReseau()
{
    if (is_multisite() && current_user_can('manage_network'))
    {
?>
        <div class="wrap">
            <div id="icon-options-general" class="icon32"></div>
            <h2><?php echo _e("Administration", "6tem9AdminTheme"); ?></h2>
            
<?php
            if ($_POST['action'])
            {
                // On récupère toutes les options du site défini par défaut
                $idSiteDefaut = $_POST["siteCibleAdminTheme"];
                $mainTabOptionAdminTheme = fGetMainTabOptionAdminTheme();

                $tabOptionAdminTheme = get_blog_option($idSiteDefaut, 'tabOptionAdminTheme', $mainTabOptionAdminTheme);
                      
                update_site_option("defautTabOptionAdminTheme", $tabOptionAdminTheme);
                update_site_option("defautSiteIdAdminTheme", $idSiteDefaut);
?>
                <div id="message" class="updated fade">
                    <p><?php echo _e("Settings has been updated.", "6tem9AdminTheme"); ?></p>
                </div>
<?php
            }
            
            // On récupère la liste de tous les sites du réseau
            global $wp_version;

            if ( $wp_version < 3.7 )
                $tabSite = get_blog_list( 0, 'all' );
            else
                $tabSite = wp_get_sites();
                
            if(!empty($tabSite))
            {
?>
                <!-- Formulaire des options de l'administration -->
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>?page=optionsAdminThemeReseau" method="post" id="formOption">		

                    <div class="spacer"></div>
        
                   <!--  Option du réseau multisite -->              
                    <table class="form-table">
                        <tbody>
                            <tr valign="top">
                                <th scope="row"><?php echo _e("New sites will have this site configuration :","6tem9AdminTheme"); ?></th>
                                <td>
                                    <div class="containerOptionGenerale">
                                        <select name="siteCibleAdminTheme">
    <?php
                                            for( $i=0; $i<sizeof($tabSite); $i++ )
                                            {
                                                switch_to_blog($tabSite[$i]["blog_id"]);
                                                $optionSelectionnee = get_site_option("defautSiteIdAdminTheme")==$tabSite[$i]["blog_id"]?'selected':'';
                                                echo "<option " . $optionSelectionnee . " value='" . $tabSite[$i]["blog_id"] . "'>" . get_bloginfo('name') . "</option>";
                                            }
    ?>
                                        </select>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <input type="hidden" name="action" value="1" />
                    <p class="submit"><input type="submit" class="button-primary" value="Enregistrer" name="submit" /></p>
                </form>
<?php
            }
            else
            {
?>
                <p>
                <?php echo _e("Your network doesn't have sites, create one to use network functionnalities for administration options.", "6tem9AdminTheme"); ?>
                </p>
<?php
            }
?>
        </div>
<?php
    }
}

# ========================================================================================================================
# Link to plugin network option page

function fPluginOptionLinkNetwork6tem9AdminTheme($tabLink)
{ 

    $tabLink[] = '<a href="'. get_admin_url(null, 'network/settings.php?page=optionsAdminThemeReseau') .'">'.__('Settings').'</a>';

    return $tabLink;
}
 
add_filter( 'network_admin_plugin_action_links_6tem9AdminTheme/6tem9AdminTheme.php', 'fPluginOptionLinkNetwork6tem9AdminTheme' );
?>