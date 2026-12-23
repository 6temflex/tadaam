<?php
// =========================================================================
// =
// = MENU LATÉRAL DE L'ESPACE PRIVÉ (menu-prive.php)
// = Inclus automatiquement par le template page-privee.php
// =
// =========================================================================

// Récupération des variables de contexte définies dans page-privee.php
global $oUserContext, $is_membre, $is_pro, $is_moderateur;

// Sécurité supplémentaire au cas où le fichier est appelé directement
if (!isset($oUserContext) || empty($oUserContext)) 
{
    return;
}

// Outil pour mettre en surbrillance le menu actif basé sur l'URL courante
$current_uri = $_SERVER['REQUEST_URI'];
$is_active = function($path) use ($current_uri) {
    return (strpos($current_uri, $path) !== false) ? ' active selected font-weight-bold' : '';
};
?>


<!-- ----------------------------------------------------------------------- -->
<!-- CARTE PROFIL UTILISATEUR                                                -->
<!-- ----------------------------------------------------------------------- -->
<div id="cardProfile" class="card-b b-0 mb-4" data-wow-delay="0.2s">
    <div class="row align-items-center">
        
        <!-- Avatar -->
        <div class="col-4 col-sm-3 col-md-4 col-lg-12 col-xl-4 text-center">
            <div id="imageUploadAvatar" class="avatar pl-05 mb-lg-2 mb-xl-0">
                <?php 
                // Utilisation de la fonction native WP pour récupérer l'avatar (Gravatar ou upload local si supporté)
                echo get_avatar($oUserContext->getID(), 80, '', 'Avatar', ['class' => 'avatar-fluid img-thumbnail rounded-circle']); 
                ?>
            </div>
            <!-- Bouton masqué pour un éventuel script d'upload JS plus tard -->
            <input type="file" id="user_avatar" name="user_avatar" data-userid="<?php echo $oUserContext->getID(); ?>" class="d-none">
        </div>
        
        <!-- Nom & Prénom -->
        <div class="col-8 col-sm-9 col-md-8 col-lg-12 col-xl-8 pl-xl-0 text-md-left text-lg-center text-xl-left">
            <h5 class="my-auto bloc-title-private m-0 text-dark font-weight-bold">
                <?php echo esc_html($oUserContext->getFirstName() . ' ' . $oUserContext->getLastName()); ?>
            </h5>
            <small class="text-muted">
                <?php 
                if ($is_membre) echo 'Membre';
                if ($is_pro) echo 'Partenaire Pro';
                if ($is_moderateur) echo 'Équipe Modération';
                ?>
            </small>
        </div>
        
    </div>  
</div>  

<ul id="menu-account" class="list-group noshadow collapsible collapsible-accordion mb-2 bg-light">

    <li class="list-group-item <?php echo $is_active('/mon-tableau-de-bord'); ?>">
        <a href="<?php echo home_url('/espace-personnel-tableau-de-bord'); ?>" class="text-dark d-block">Tableau de bord</a>
    </li>

    <?php 
        // ROUTAGE MODULAIRE PROPRE : On passe la fonction $is_active et l'objet $oUserContext
        $args = ['is_active' => $is_active, 'oUserContext' => $oUserContext];

        if ($is_membre) 
        {
            get_template_part('admin/page-templates/menus/menu', 'membre', $args);
        } 
        elseif ($is_pro) 
        {
            get_template_part('admin/page-templates/menus/menu', 'pro', $args);
        } 
        elseif ($is_moderateur) 
        {
            get_template_part('admin/page-templates/menus/menu', 'moderateur', $args);
        }
        elseif ($is_admin) 
        {
            get_template_part('admin/page-templates/menus/menu', 'admin', $args);
        }
    ?>


    <!-- =================================================================== -->
    <!-- LIENS COMMUNS : PARAMÈTRES ET DÉCONNEXION                           -->
    <!-- =================================================================== -->
    <li class="list-group-item mt-0 <?php echo $is_active('/mon-profil'); ?>">
        <a href="<?php echo home_url('/mon-profil'); ?>" class="waves-effect text-dark text-decoration-none d-block" title="Modifier mon profil">
            <i class="fa-light fa-user-cog mr-2"></i> Mon profil & Sécurité
        </a>
    </li>

    <li class="list-group-item">
        <a href="<?php echo home_url(); ?>" class="waves-effect text-dark text-decoration-none d-block" title="Retour site public">
            <i class="fa-light fa-arrow-turn-down-left mr-2"></i> Retour site public
        </a>
    </li>

    <li class="list-group-item bg-light">
        <a href="<?php echo wp_logout_url(home_url()); ?>" class="waves-effect text-danger text-decoration-none d-block" title="Se déconnecter">
            <i class="fa-light fa-power-off mr-2"></i> Déconnexion
        </a>
    </li>
</ul>


