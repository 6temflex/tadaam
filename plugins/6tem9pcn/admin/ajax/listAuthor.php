<?php

/**
 * Return list aurhor
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/admin
 */

$parse_uri = explode( 'wp-content', $_SERVER['SCRIPT_FILENAME'] );
require_once( $parse_uri[0] . 'wp-load.php' );

$page = isset( $_REQUEST['page'] ) ? $_REQUEST['page'] : 1;

$args = array(
    'number' => 30,
    'paged' => $page,
	'search'         => '*' . $_REQUEST['q'] . '*',
	'search_columns' => array( 'user_login', 'user_email', 'display_name' )
);
$wp_user_query = new WP_User_Query( $args );

$authors = $wp_user_query->get_results();
$tabRetour = array();
$cpt = 0;
// Liste des roles WordPress
$wpRoles = new WP_Roles();
$tabRoles = $wpRoles->get_names();
$tabRoles = array_map( 'translate_user_role', $tabRoles );

if (!empty($authors)) 
{
    foreach ( $authors as $author )
    {
        $tabItem = array();
        $author_info = get_userdata($author->ID);
        


        $tabItem['id'] = $author->ID;
        $tabItem['author_id'] = $author->ID;
        $tabItem['text'] = $author_info->first_name . ' ' . $author_info->last_name;
        
        $tabRoleAuthor = array();
        $tabItem['html'] = '<strong>' . $author_info->first_name . ' ' . $author_info->last_name . '</strong><br /><small class="howto">';
        if ( ! empty($author_info->roles) )
        {
            foreach ( $author_info->roles as $key => $value ) 
            {
                $tabRoleAuthor[] = $tabRoles[$value];
            }
        }
        $tabItem['html'] .= '<i class="fa fa-user"></i>&nbsp;' . implode( ', ', $tabRoleAuthor );
        // $tabItem['html'] .= '&nbsp;&nbsp;<i class="fa fa-at"></i>&nbsp;' . $author_info->user_email;
        $tabItem['html'] .= '</small>';


        // $tabItem['author_info'] = $author_info;
        $tabRetour['items'][] = $tabItem;
        
        $cpt++;
    }
	$tabRetour['total_count'] = $wp_user_query->get_total();
	$tabRetour['incomplete_results'] = false;    
} 
else 
{
	$tabRetour['total_count'] = 0;
	$tabRetour['incomplete_results'] = false;
}

echo json_encode( $tabRetour );

?>