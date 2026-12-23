<?php
// On récupère les outils passés par le fichier parent
$is_active      = $args['is_active'] ?? function() { return ''; };
$oUserContext   = $args['oUserContext'] ?? null;
?>

<li class="list-group-item <?php echo $is_active('/ajouter-un-produit'); ?>">
    <a href="<?php echo home_url('/ajouter-un-produit'); ?>" class="waves-effect text-dark text-decoration-none d-block">
        <i class="fa-light fa-box-open mr-2"></i> Ajouter un produit
    </a>
</li>
<li class="list-group-item <?php echo $is_active('/mon-catalogue'); ?>">
    <a href="<?php echo home_url('/mon-catalogue'); ?>" class="waves-effect text-dark text-decoration-none d-block">
        <i class="fa-light fa-list mr-2"></i> Mon catalogue
    </a>
</li>
<li class="list-group-item <?php echo $is_active('/mes-ventes'); ?>">
    <a href="<?php echo home_url('/mes-ventes'); ?>" class="waves-effect text-dark text-decoration-none d-block">
        <i class="fa-brands fa-stripe mr-2"></i> Mes ventes
    </a>
</li>