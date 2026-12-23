<?php 
/*
Template Name: Espace Privé / Page privée standard
*/ 

// =========================================================================
// 1. CONTRÔLE D'ACCÈS ET DE SÉCURITÉ
// =========================================================================
if ( ! is_user_logged_in() ) {
    auth_redirect(); 
    exit;
}

// =========================================================================
// 2. CONTEXTE UTILISATEUR (ROUTAGE POO)
// =========================================================================
$current_user_id = get_current_user_id();
$user_obj        = wp_get_current_user();
$roles           = (array) $user_obj->roles;

// Variables de contexte
$is_admin      = in_array('administrator', $roles);
$is_moderateur = in_array('moderateur_plateforme', $roles) || $is_admin;
$is_membre     = in_array('membre_b2c', $roles);
$is_pro        = in_array('partenaire_pro', $roles);

$oUserContext = null;
$suffixe_css  = ''; // Permet de dynamiser les ID (ex: espaceprive_membre)

if ($is_moderateur) {
    $oUserContext = new cModerateur(['ID' => $current_user_id]);
    $suffixe_css  = '_moderateur';
} elseif ($is_pro) {
    $oUserContext = new cPartenairePro(['ID' => $current_user_id]);
    $suffixe_css  = '_pro';
} elseif ($is_membre) {
    $oUserContext = new cMembre(['ID' => $current_user_id]);
    $suffixe_css  = '_membre';
} else {
    wp_die("Vous n'avez pas les droits nécessaires pour accéder à ce tableau de bord.");
}

// =========================================================================
// 3. AFFICHAGE DE LA PAGE (Structure Bootstrap)
// =========================================================================
// get_header() inclut le <head>, les CSS du thème et le menu principal public
get_header(); 
?>



<!-- Conteneur principal plein écran -->
<div class="row m-0" id="espaceprive<?php echo $suffixe_css; ?>">
    
    <!-- ===================================================== -->
    <!-- COLONNE GAUCHE : LE MENU LATÉRAL (Sticky)             -->
    <!-- ===================================================== -->
    <div class="d-none d-md-block col-12 col-sm-4 col-md-3 col-lg-2" id="espaceprive_un<?php echo $suffixe_css; ?>">
        <div class="pb-3" style="position: -webkit-sticky; position: sticky; top: 0; padding-top: 20px;">
            <?php  
                // Inclusion de ton fichier menu personnalisé.
                // Conseil : Nomme-le 'menu-prive.php' dans ton thème pour éviter 
                // tout conflit avec d'éventuels fichiers 'menu.php' du core WordPress.
                $menu_file = locate_template('admin/menu-prive.php');
                if ($menu_file) {
                    include( $menu_file );             
                } else {
                    echo '<p style="padding:15px; color:#999;"><em>Fichier menu-prive.php introuvable dans le thème.</em></p>';
                }
            ?>
        </div> 
    </div>

    <!-- ===================================================== -->
    <!-- COLONNE DROITE : LE CONTENU PRINCIPAL                 -->
    <!-- ===================================================== -->
    <div class="col-12 col-sm-12 col-md-9 col-lg-10 pt-0 pb-3 px-md-2" data-wow-delay="0.2s" id="espaceprive_deux<?php echo $suffixe_css; ?>">

        <!-- En-tête du contenu (Bandeau d'actions) -->
        <div class="row zoneTitreClient mx-0" style="margin-top: 20px; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 25px;">
            <div class="col-12 d-flex justify-content-between align-items-center">
                
                <h3 class="float-center bold" style="margin: 0;">
                    <?php echo get_the_title(); ?>
                    <small style="display:block; font-size: 0.5em; color: #666; font-weight: normal;">
                        Espace <?php echo esc_html(ucfirst(str_replace('_', ' ', ltrim($suffixe_css, '_')))); ?> 
                        - <?php echo esc_html($oUserContext->getFirstName()); ?>
                    </small>
                </h3>
                
                <!-- Boutons d'action conditionnels -->
                <div class="mc-header-actions">
                    <?php if ($is_membre) : ?>
                        <!-- Remplacer par l'URL de la page où sera ton shortcode wizard_ajout_proche -->
                        <a href="/ajouter-un-profil" class="btn btn-primary"><i class="fa-sharp fa-solid fa-plus-circle"></i> Ajouter un proche</a>
                    <?php elseif ($is_pro) : ?>
                        <a href="/ajouter-un-produit" class="btn btn-primary"><i class="fa-sharp fa-solid fa-plus-circle"></i> Proposer un cadeau</a>
                    <?php elseif ($is_moderateur) : ?>
                        <?php $nb_attente = $oUserContext->getNombreProduitsEnAttente(); ?>
                        <span class="badge bg-warning text-dark" style="padding: 10px; font-size: 1em;">
                            <?php echo $nb_attente; ?> cadeau(x) à modérer
                        </span>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <!-- Zone de contenu Gutenberg / Shortcodes -->
        <main class="mc-dashboard-content">
            <?php 
            // C'est ici que s'affichera ton tableau généré par [liste_mes_proches]
            if ( have_posts() ) : 
                while ( have_posts() ) : the_post();
                    the_content();
                endwhile;
            endif; 
            ?>
        </main>

    </div> 
</div>


<?php 
// Appelle le footer.php de ton thème pour fermer proprement les balises HTML
get_footer(); 
?>