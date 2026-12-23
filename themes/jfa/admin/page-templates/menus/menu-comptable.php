<?php
// ----------------------------------
// MENU COMPTABLE (en ADMIN)
// ----------------------------------
global $wp_query;
extract( $wp_query->query_vars );
$pagename = get_query_var('pagename'); 
global $userId;

// ================================================================
 // =   
 // = CLIENTS
 // =   
 // ================================================================
$active2 = ( $pagename == CPT_Client::fGetSlug());

$active2CLASS = ($active2) ? ' active selected ' : '' ;
?>

<?php
    // ================================================================
    // =   
    // = FACTURES
    // =   
    // ================================================================
    $active4 = ( $pagename ==   'toutes-les-factures' );
    $active4CLASS = ($active4) ? ' active selected ' : '' ;
?>
    <li class="list-group-item <?php echo $active4CLASS; ?>"
    >
        <a  href="<?php echo get_home_url().'/toutes-les-factures/' ;?>" 
        class="waves-effect" 
        title="Les factures"
        >
            <i class="fa-sharp fa-file-invoice-dollar mr-1"></i><?php echo __("Factures","6tem9pcn");?>
        </a>
    </li>
    
<?php

// get_template_part( 'admin/modals/modal', 'add-client' );
?>