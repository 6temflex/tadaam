 <?php
/**
 * The file that defines the main custom post type functionnalities
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    searchEngine
 * @subpackage searchEngine/traitement
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    searchEngine
 * @subpackage searchEngine/traitement
 * @author     6tem9 <contact@6tem9.com>
 */

require_once('../../../../../../wp-load.php'); 
$searchEngine = new searchEngine();
$postType= 'evenement';

$queryPost = $searchEngine->fRequestGenerator();
// n_print( $queryPost );
$foundPosts = $queryPost->found_posts;
$tabItems = array();
$eventObj = new PCN6tem9_CPT_Evenements_Jardin();
$ficheProObj = new PCN6tem9_CPT_ProfessionnelJardin();

# Get the "Fiche pro" if current user is pro and if a "Fiche professionnelle" is linked
$fichePro = $ficheProObj->fGetFicheProByUser(get_current_user_id());

if ( $queryPost->have_posts() )
{
	while ($queryPost->have_posts()) : $queryPost->the_post();

        ob_start();
        include( locate_template( 'page-templates/content-evenements-jardin.php' ) );
        $item = ob_get_contents();
        ob_end_clean();

        array_push( $tabItems, $item );

	endwhile;

    # ---------
    # Pagination
    if ( $queryPost->found_posts > 1 )
    {	
        if ( function_exists( 'fPaginationMDB' ) )
    	{
    		$paged = $queryPost->query_vars['paged']==0 ? 1 : $queryPost->query_vars['paged'];
            $tabArgsPagination = array(
    			'total' => $queryPost->max_num_pages,
    			'current' => $paged,
    			'adj' => 1,
    			'fullMobile' => false,
    			'mode' => 'classic',
    			'listClass' => 'mt-0 mb-3'
    		);

            $maxShownPost = ( ($paged-1) * $queryPost->query_vars['posts_per_page'] ) + $queryPost->post_count;
            $minShowPost = $maxShownPost - $queryPost->post_count + 1;
            $tabRetour['resultTotal'] = '<p class="small text-muted">' . $minShowPost . '-' . $maxShownPost . ' sur ' . $queryPost->found_posts . ' &eacute;v&eacute;nements</p>';
            $pagination = $tabRetour['resultTotal'];
            $pagination .= fPaginationMDB( $tabArgsPagination );
        }
    }

    $tabRetour['codeRetour'] = 'resultat';
    $tabRetour['result'] = $tabItems;   
    $tabRetour['afterResult'] = $pagination;   
    $tabRetour['query'] = $queryPost;   
}
else
{
    $tabRetour['codeRetour'] = 'aucunResultat';
    $tabRetour['result'] = null;   
    $tabRetour['resultTotal'] = '';   
    $tabRetour['afterResult'] = '';   
    $tabRetour['message'] = __( 'No event.', 'pcn' );   
    $tabRetour['query'] = $queryPost;   
}

$tabRetour['jsonCritere'] = json_encode(unserialize(stripslashes($_REQUEST['critere'])));

echo json_encode( $tabRetour );