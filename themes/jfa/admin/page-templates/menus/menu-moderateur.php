<?php
// On récupère les outils passés par le fichier parent
$is_active = $args['is_active'] ?? function() { return ''; };
$oUserContext      = $args['oUserContext'] ?? null;
?>

<li class="list-group-item <?php echo $is_active('/moderation'); ?>">
            <a href="<?php echo home_url('/moderation'); ?>" class="waves-effect text-dark text-decoration-none d-block">
                <i class="fa-light fa-shield-check mr-2"></i> Modération du catalogue
                <?php 
                $nb_attente = $oUserContext->getNombreProduitsEnAttente();
                if ($nb_attente > 0) {
                    echo '<span class="badge bg-warning float-right mt-1">' . $nb_attente . '</span>';
                }
                ?>
            </a>
        </li>