<?php

require_once('../../../../../wp-load.php');

$pluginPublic = new PCN6tem9_Public();
$tabReturn = array();
$postType = isset($_POST['posttype']) && $_POST['posttype'] != '' ? $_POST['posttype'] : '';
$paged = isset($_POST['paged']) && $_POST['paged'] != '' ? $_POST['paged'] : '';
$author = isset($_POST['author']) && $_POST['author'] != '' ? $_POST['author'] : '';
$idFichePro = isset($_POST['meta']) && $_POST['meta'] != '' ? $_POST['meta'] : '';
$postperpage = isset($_POST['postperpage']) && $_POST['postperpage'] != '' ? $_POST['postperpage'] : '3';

$args['post_type'] = $postType;

if ( $author != '' )
	$args['author'] = $author;
$args['paged'] = $paged+1;

if ( $postType == 'evenements-jardin' )
{
	$args['orderby'] = 'meta_value';
	$args['meta_key'] = 'startEventTimestamp';
	$args['order'] = 'ASC';
}
else
{
	$args['orderby'] = 'date';
	$args['order'] = 'DESC';
}
$args['posts_per_page'] = $postperpage;

if ( $postType == 'evenements-jardin' )
{
	$args['meta_query'] = array(
        'relation' => 'AND',
    	array(
			'key'     => 'event_participant',
			'value' => $idFichePro,
            'compare' => '='
		),
		array(
            'relation' => 'OR',
	            array(
				'key'     => 'startEventTimestamp',
				'value' => date("U"),
	            'compare' => '>=',
	            'type' => 'NUMERIC'
			),
	    	array(
				'key'     => 'endEventTimestamp',
				'value' => date("U"),
	            'compare' => '>=',
	            'type' => 'NUMERIC'
			)
        )
    );
}
else if ( $idFichePro != '' )
{
	$args['meta_query'] = array(
		array(
			'key'     => 'idFichePro',
			'value' => $idFichePro,
	        'compare' => '='
		)	
	);
}

$totalItems = ($paged+1) * $postperpage;

# Do the request
$query = new WP_Query($args);
$html = $pluginPublic->fInfiniteScrollContent($query, $postType);

$tabReturn = array(
	'display' => $html,
	'end' => $totalItems >= $query->found_posts
);

echo json_encode($tabReturn);
?>