<?php
// =======================================================
// =
// =
// = AJAX pour CREER un nouveau client
// =
// =
// =======================================================
header('Content-Type: application/json');

require_once('../../../../../wp-load.php');

global $current_user;

$tabRetour 				= array();
$tabRetour['success'] 	= true;

// ------------------------------------------------
// VALEURS OBLIGATOIRES
// ------------------------------------------------
$centreOfUser               = isset($_GET['centreOfUser']) ? $_GET['centreOfUser'] : "";
$tabRetour['centreOfUser']  = $centreOfUser;

function cc_cli_title_filter($where, &$wp_query) 
{
    global $wpdb;
    if ( $search_term = $wp_query->get( 'cc_search_post_title' ) ) 
    {
        $where .= ' AND ' . $wpdb->posts . '.post_title LIKE \'' . $wpdb->esc_like( $search_term ) . '%'.$wp_query->get( 'sonnom' ).'%\'';
    }
    return $where;
}

$goToTraitement = ($centreOfUser != '')  ;
// ------------------------------------------------
// SI PAS DE POST (ce qui ne devrait pas arriver, on vient depuis le post)
// ------------------------------------------------
if ( !$goToTraitement )
{
    $tabRetour['success'] = false;
    $tabRetour['reason'] = 'ERR01 => goToTraitement';
}
// ------------------------------------------------
// SINON TRAITEMENT
// ------------------------------------------------
else
{
    // -------------------------------------------------
    // RECUPERATION DES PATIENTS
    // -------------------------------------------------
    $args = array();
    $args['post_status']    = 'publish';
    $args['post_type']      = CPT_Client::fGetSlug();
    $args['orderby']        = 'modified';//;'date';
    $args['posts_per_page'] = 70;
    $args['order']          = 'DESC';
    $args['sonnom']         = $_GET['search'];    
    $args['cc_search_post_title']      = $centreOfUser;

    add_filter( 'posts_where', 'cc_cli_title_filter', 10, 2 );
    $queryPostClients = new WP_Query($args);
    remove_filter( 'posts_where', 'cc_cli_title_filter', 10 );

    // $tabRetour['sql'] =  "Last SQL-Query: {$queryPostClients->request}";
    // wp_mail('dev@6tem9.com','eeee',$tabRetour['sql']);

    //wp_mail('dev@6tem9.com','test', $_POST['search']);

    $tabRetourJson = [];

    if ( $queryPostClients->have_posts() )
    {
        while ($queryPostClients->have_posts()) : $queryPostClients->the_post();
            $tabRetourJson[] = ["id" => $post->ID , "name" => UnClientCentre::_static_getNomFromTitle($post->post_title) ];
        endwhile;
    }
}

// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetourJson );        

?>