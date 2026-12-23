<?php

# Fonction utiles pour les gestions des capabilities
include( dirname(__FILE__) . '/customUserRoles/functions.php' );

# ===========================================================================================================================================
# SEO && Admin e-mail

# --------------------------------------------------------------------------------------------------------
# Capabilities

function fWebsiteManagerCapabilities()
{
    $role = 'administrator';

    # Can edit website manager email
    fAjouterCap( $role, '6tem9_website_manager' );

    # Can edit keywords and description for SEO
    fAjouterCap( $role, '6tem9_desc_keywords_seo' );

    # Can affect an existing user
    fAjouterCap( $role, '6tem9_add_existing_user' ); 

    # Can add and order footer links
    fAjouterCap( $role, '6tem9_manage_footer_links' ); 

}
//add_action('init', 'fWebsiteManagerCapabilities');


# --------------------------------------------------------------------------------------------------------
# Création d'une page d'option pour définir la méta-description et les méta-tags
# Création d'une page d'option pour définir l'e-mail de l'administrateur

function fAddCustomOptionPage()
{
    if ( current_user_can('6tem9_website_manager') )
        add_options_page(__('Website manager', '6tem9Fonction'), __('Website manager', '6tem9Fonction'), '6tem9_website_manager', 'optionsAdminEmail', 'fPageAdminEmail6tem9Fonction');
        
    if ( is_plugin_active( 'wordpress-seo/wp-seo.php' ) && current_user_can('6tem9_desc_keywords_seo') )
        add_options_page(__('Referencing', '6tem9Fonction'), __('Referencing', '6tem9Fonction'), '6tem9_desc_keywords_seo', 'optionsSEO', 'fPageReferencement6tem9Fonction');

    # inc/footerLinks for the page content
    if ( current_user_can('6tem9_manage_footer_links') )
    {
    	include( dirname(__FILE__) . '/footerLinks.php' );
        add_options_page(__('Footer links', '6tem9Fonction'), __('Footer links', '6tem9Fonction'), '6tem9_manage_footer_links', 'footerLinks', 'fPageFooterLinks6tem9Fonction');
    }

    // if ( current_user_can('6tem9_manage_custom_roles') )
    // {
    //     include( dirname(__FILE__) . '/customUserRoles/customUserRoles.php' );
    //     add_submenu_page( 'users.php', __('Users roles', '6tem9Fonction'), __('Users roles', '6tem9Fonction'), '6tem9_manage_custom_roles', 'customUserRoles', 'fPageCustomUserRoles6tem9Fonction' );
    // }

}
add_action( 'admin_menu', 'fAddCustomOptionPage' );

# ------------------------------------------------------------------------------------------------------------------
# Affichage du contenu de la page d'options de l'e-mail du responsable du site

function fPageAdminEmail6tem9Fonction()
{
    $adminEmail = get_option('admin_email');

    # ----------------------------------------------------------------------------------------
    # Affichage des options
?>
    <div class="wrap">
        <h2><?php _e('Website manager', '6tem9Fonction'); ?></h2>
<?php
        if ( $_POST['action'] )
        {
?>
            <div id="message" class="updated below-h2">
                <p>Les options ont bien &eacute;t&eacute; enregistr&eacute;es</p>
            </div>
<?php
        }
?>
        <p>
            <?php _e("You can specify the e-mail address of the website manager below.", "6tem9Fonction"); ?> 
        </p>
        <p>
            <?php _e("You will receive notifications such as comments notifications.", "6tem9Fonction"); ?> 
        </p>

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>?page=optionsAdminEmail" method="post">
            <table class="form-table">
                <tbody>
                    <tr valign="top">
                        <th scope="row"><label for="admin_email"><?php _e('E-mail address', '6tem9Fonction'); ?></label></th>
                        <td>
                            <input name="admin_email" type="email" id="admin_email" aria-describedby="admin-email-description" value="<?php echo $adminEmail; ?>" class="regular-text ltr">
                        </td>
                    </tr>
                </tbody>
            </table>

            <input type="hidden" name="action" value="enregistrerOptionAdminEmail" />
            <p class="submit clear">
                <input type="submit" class="button-primary" value="Enregistrer" name="submit" />
            </p>
         </form>

    </div>
<?php
}    

# ------------------------------------------------------------------------------------------------------------------
# Affichage du contenu de la page d'options de référencement

function fPageReferencement6tem9Fonction()
{
    # Récupération des options
    $tabSEOOption = get_option( 'wpseo_titles' );
    $etatAbo = get_option( 'abo_etatsite' );
    $userCanOpenSiteForSearchEngines = ($etatAbo == 'abonnementEnCours' || $etatAbo == 'offert');
    $blogDetails = get_blog_details(get_current_blog_id());

    # ----------------------------------------------------------------------------------------
    # Affichage des options
?>
    <div class="wrap">
        <h2><?php _e('Referencing', '6tem9Fonction'); ?></h2>
<?php
        if ( $_POST['action'] )
        {
?>
            <div id="message" class="updated below-h2">
                <p>Les options ont bien &eacute;t&eacute; enregistr&eacute;es</p>
            </div>
<?php
        }

        # If the user is not subscribing to 6temflex, we tell him that he can't open his site to search engines
        if ( !$userCanOpenSiteForSearchEngines && !$blogDetails->public )
        {
?>
            <div class="update-nag below-h2">
<?php
                echo sprintf( __('You must register to a 6temFlex subscription to open your website for search engines. %sSubscribe to 6temFlex%s', '6tem9Fonction'), '<a href="' .get_admin_url() . 'admin.php?page=abo_abonnement">', '</a>' );
?>                
            </div>
<?php            
        }
?>
        <p>
            <?php _e( 'To improve your natural referencing, enter the main description of your website and all keywords that define it. These informations will be readed by the search engines.', '6tem9Fonction'); ?>
        </p>

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>?page=optionsSEO" method="post" id="formOption">
            <table class="form-table">
                <tbody>
                    <tr valign="top">
                        <th scope="row"><?php _e( 'Search Engine Visibility' ); ?></th>
                        <td>
                            <label for="blog_public">
                                <input name="blog_public" type="checkbox" id="blog_public" value="0" <?php checked( 0, $blogDetails->public ); ?> <?php disabled( '', $userCanOpenSiteForSearchEngines, 1); ?> />
                                <?php _e( 'Discourage search engines from indexing this site' ); ?>
                            </label>
                            <p class="description"><?php _e( 'It is up to search engines to honor this request.' ); ?></p>

                        </td>
                    </td>

                    <tr valign="top">
                        <th scope="row"><label class="textinput" for="optionDescription"><?php _e('Site description', '6tem9Fonction'); ?></label></th>
                        <td>
                            <p class="description"><?php _e('Between 140 and 300 characters', '6tem9Fonction'); ?></p>
                            <textarea class="textinput metadesc" id="optionDescription" name="optionReferencement[description]" maxlength="300"><?php echo stripslashes($tabSEOOption['metadesc-home-wpseo']); ?></textarea>
                            <p id="descriptionLeft" class="description"><?php _e('It remains', '6tem9Fonction'); ?>&nbsp;<span id="nbDescriptionLeft">300</span>&nbsp;<?php _e('characters', '6tem9Fonction'); ?></p>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row"><label class="textinput" for="optionKeywords"><?php _e('Keywords (Separated by a coma)', '6tem9Fonction'); ?></label></th>
                        <td>
                            <p class="description"><?php _e('Example : swimming pool, Toulouse, water, swim, Maintenance', '6tem9Fonction'); ?></p>
                            <textarea class="textinput" type="text" id="optionKeywords" name="optionReferencement[keywords]" maxlength="1000"><?php echo stripslashes($tabSEOOption['metakey-home-wpseo']); ?></textarea>
                            <p id="keywordsLeft" class="description"><?php _e('It remains', '6tem9Fonction'); ?>&nbsp;<span id="nbKeywordsLeft">1000</span>&nbsp;<?php _e('characters', '6tem9Fonction'); ?></p>
                        </td>
                    </tr>
                </tbody>
            </table>

            <input type="hidden" name="action" value="enregistrerOptionSEO" />
            <p class="submit clear">
                <input type="submit" class="button-primary" value="Enregistrer" name="submit" />
            </p>
        </form>
    </div>
<?php
}    

# ------------------------------------------------------------------------------------------------------------------
function fEnregistrerOptionSEO()
{
    // Récupération et enregistrement des options
    ( isset($_POST['action']) ) ? $action=$_POST['action'] : $action='';
    if( $action=='enregistrerOptionSEO' )
    {   
        $tabSEOOption = get_option( 'wpseo_titles' );
        $tabReferencement = $_POST['optionReferencement'];

        $tabSEOOption['metadesc-home-wpseo'] = $tabReferencement['description'];
        $tabSEOOption['metakey-home-wpseo'] = $tabReferencement['keywords'];

        update_option( 'wpseo_titles', $tabSEOOption );
        update_option( 'blog_public', isset( $_POST['blog_public'] ) && !$_POST['blog_public'] ? false : true);
    }
    else if ( $action == 'enregistrerOptionAdminEmail' )
    {
        if ( is_email( $_POST['admin_email'] ) )
        {
            update_option( 'admin_email', $_POST['admin_email'] );

            if ( is_plugin_active( 'wysija-newsletters/index.php' ) && class_exists('WYSIJA') )
            {
                # Update MailPoet e-mails references
                $modelConfig = WYSIJA::get('config', 'model');

                $tabMailpoetConfig = array(
                                'from_email' => $_POST['admin_email'],
                                'replyto_email' => $_POST['admin_email'],
                                'bounce_email' => $_POST['admin_email'],
                                'emails_notified' => $_POST['admin_email']
                                );

                $modelConfig->save($tabMailpoetConfig);
            }
        }
    }
}
add_action( 'admin_init', 'fEnregistrerOptionSEO' );

# ==============================================================================================================
# Scripts et styles

function fScriptStyleOptionSEO() 
{
    if ( isset( $_REQUEST['page'] ) && 'optionsSEO' == $_REQUEST['page'] )
    {
        wp_enqueue_style( 'optionSEO', WP_PLUGIN_URL . '/6tem9Fonction/css/optionSEO.css' );
        wp_enqueue_script( 'optionSEO', WP_PLUGIN_URL . '/6tem9Fonction/js/optionSEO.js', '', '', true );
    }
}
add_action( 'admin_enqueue_scripts', 'fScriptStyleOptionSEO' );
?>