<?php

require_once('../../../../../wp-load.php');

$pluginPublic = new PCN6tem9_Public();
$fichesPratiques = new PCN6tem9_CPT_FichesPratiques();

$tabReturn = array();
$month = isset($_POST['month']) && $_POST['month'] != '' ? $_POST['month'] : '';

# Parameters
$args = array(
	'post_type' => 'fiches-pratiques',
	'tax_query' => array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'mois',
			'field'    => 'slug',
			'terms'    => $month,
		)
	),
);

# Do the request
$query = new WP_Query($args);
$query->posts = $fichesPratiques->fOrderQueryConseilsPotager($query);

$html = $pluginPublic->fInfiniteScrollContent($query, 'fiches-pratiques');

$tabReturn = array(
	'display' => $html
);

echo json_encode($tabReturn);
?>