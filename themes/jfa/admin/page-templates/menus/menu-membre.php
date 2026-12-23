<?php
// On récupère les outils passés par le fichier parent
$is_active = $args['is_active'] ?? function() { return ''; };
$user      = $args['user'] ?? null;
?>

<li class="list-group-item <?php echo $is_active('/ajouter-un-proche'); ?>">
    <a href="<?php echo home_url('/ajouter-un-proche'); ?>" class="text-dark d-block">
        <i class="fa-light fa-user-plus mr-2"></i> Ajouter un proche
    </a>
</li>
<li class="list-group-item <?php echo $is_active('/mes-proches'); ?>">
    <a href="<?php echo home_url('/mes-proches'); ?>" class="text-dark d-block">
        <i class="fa-light fa-users mr-2"></i> Mes proches
    </a>
</li>


<li class="list-group-item mt-0 <?php echo $is_active('/mon-profil'); ?>">
    <a href="<?php echo home_url('/mon-profil-membre'); ?>" class="waves-effect text-dark text-decoration-none d-block" title="Modifier mon profil">
        <i class="fa-light fa-user-cog mr-2"></i> Mon profil & Sécurité
    </a>
    </li>

