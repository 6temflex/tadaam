<?php
/**
 * Liens latéraux spécifiques au Membre B2C (fidèle à TableauDeBordMembre.html).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_active = $args['is_active'] ?? fn() => '';
?>

<li>
    <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="td-sidebar-link<?php echo esc_attr( $is_active( '/mes-proches' ) ); ?>"<?php echo $is_active( '/mes-proches' ) ? ' aria-current="page"' : ''; ?>>
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">group</span>
        <span>Mes proches</span>
    </a>
</li>
<li>
    <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="td-sidebar-link is-cta<?php echo esc_attr( $is_active( '/ajouter-un-proche' ) ); ?>"<?php echo $is_active( '/ajouter-un-proche' ) ? ' aria-current="page"' : ''; ?>>
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">person_add</span>
        <span>+ Ajouter un proche</span>
    </a>
</li>
<li>
    <a href="<?php echo esc_url( home_url( '/mes-commandes/' ) ); ?>" class="td-sidebar-link<?php echo esc_attr( $is_active( '/mes-commandes' ) ); ?>"<?php echo $is_active( '/mes-commandes' ) ? ' aria-current="page"' : ''; ?>>
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">shopping_bag</span>
        <span>Mes commandes</span>
    </a>
</li>
<li>
    <a href="<?php echo esc_url( home_url( '/mon-profil-membre/' ) ); ?>" class="td-sidebar-link<?php echo esc_attr( $is_active( '/mon-profil-membre' ) ); ?>"<?php echo $is_active( '/mon-profil-membre' ) ? ' aria-current="page"' : ''; ?>>
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">tune</span>
        <span>Mon profil &amp; Budget</span>
    </a>
</li>
