<?php

/**
 * Return list aurhor
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/ajax
 */

$parse_uri = explode( 'wp-content', $_SERVER['SCRIPT_FILENAME'] );
require_once( $parse_uri[0] . 'wp-load.php' );

$page = isset( $_REQUEST['page'] ) ? $_REQUEST['page'] : 1;

add_filter( 'posts_search', '__search_by_title_only', 500, 2 );
$args = array(
    'post_type' => CPT_Professionnel::fGetSlug(),//**'professionnel-jardin',
    'paged' => $page,
    'post_status' => array( 'publish' ),
	's' => $_REQUEST['q'],
);
remove_filter( 'posts_search', '__search_by_title_only', 500 );

$queryPost = new WP_Query( $args );
$tabRetour = array();
$cpt = 0;

if ( $queryPost->have_posts() )
{
    while ($queryPost->have_posts()) : $queryPost->the_post();
        $tabItem = array();

        $tabItem['id'] = get_the_id();
        $tabItem['text'] = get_the_title();
        
        $tabItem['html'] = '<strong>' . get_the_title() . '</strong><br /><small class="howto">';

        // $tabItem['html'] .= '<i class="fa fa-user"></i>&nbsp;' . implode( ', ', $tabRoleAuthor );
        // $tabItem['html'] .= '&nbsp;&nbsp;<i class="fa fa-at"></i>&nbsp;' . $professionnel_info->user_email;
        $tabItem['html'] .= '</small>';


        // $tabItem['author_info'] = $professionnel_info;
        $tabRetour['items'][] = $tabItem;
        
        $cpt++;
    endwhile;

	$tabRetour['total_count'] = $queryPost->found_posts;
	$tabRetour['incomplete_results'] = false;    
} 
else 
{
	$tabRetour['total_count'] = 0;
	$tabRetour['incomplete_results'] = false;
}

echo json_encode( $tabRetour );

?>