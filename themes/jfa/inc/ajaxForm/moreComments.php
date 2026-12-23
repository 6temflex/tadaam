<?php

require_once('../../../../../wp-load.php');

$tabReturn = array();
$postID = isset($_POST['postid']) && $_POST['postid'] != '' ? $_POST['postid'] : '';
$paged = isset($_POST['paged']) && $_POST['paged'] != '' ? $_POST['paged'] + 1 : '';
$postperpage = isset($_POST['postperpage']) && $_POST['postperpage'] != '' ? $_POST['postperpage'] : '10';

$tabComments = get_comments(array('post_id' => $postID, 'status' => 'approve', 'orderby' => 'comment_date_gmt'));

// n_print($_POST);
// n_print($tabComments);

ob_start();
wp_list_comments( 'type=comment&callback=fCommentList&max_depth=3&per_page=' . $postperpage . '&page=' . $paged, $tabComments );
$display = ob_get_clean();

$totalItems = ($paged+1) * $postperpage;
// n_print($totalItems);


$commentsCount = wp_count_comments($postID);
// n_print($commentsCount->approved);
// n_print($display);

$tabReturn = array(
	'display' => $display,
	'end' => $totalItems > $commentsCount->approved
);

echo json_encode($tabReturn);
?>