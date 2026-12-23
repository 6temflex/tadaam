<?php
// =======================================================
// =
// =
// = AJAX pour CREER un nouveau client
// =
// =
// =======================================================
header('Content-Type: application/json');

require_once('../../../../../../wp-load.php');

global $current_user;
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

$tabRetour 				= array();
$tabRetour['success'] 	= true;
//$tabRetour['_POST'] 	= $_POST;
//$tabRetour['score'] 	= 1;
//$tabRetour['redirectTo'] = $_POST['redirectTo'];


$center_lat = $_GET['lat'];
$center_lng = $_GET['lng'];

$northeastlat = $_GET['northeastlat'];
$southwestlat = $_GET['southwestlat'];
$northeastlng = $_GET['northeastlng'];
$southwestlng = $_GET['southwestlng'];

$km = $_GET['km'];
$altitude = $_GET['altitude'];
$denivele = $_GET['denivele'];


$dpt = $_GET['dpt'];
if ($dpt == 9) $dpt = "09";

$taxoqueryselect = "";
$taxoqueryfrom = "";
$taxoqueryinnerjoin = "";
$taxoquerywhere = "";
if (!isset($_GET['dpt']) || $_GET['dpt'] == 0 || $_GET['dpt'] == "" ) 
{
    $taxoqueryselect = "";
    $taxoqueryfrom = "";
    $taxoqueryinnerjoin = "";
    $taxoquerywhere = "";
}
else
{
    
    $taxoqueryselect        = "";
    $taxoqueryfrom          = "";
    $taxoqueryinnerjoin     = "  INNER JOIN wp_term_relationships wtr ON  p.ID = wtr.object_id
 INNER JOIN wp_term_taxonomy wtt ON wtr.term_taxonomy_id = wtt.term_taxonomy_id 
  INNER JOIN wp_terms pt  on (wtt.term_id = pt.term_id)  ";
    $taxoquerywhere         = " AND wtt.taxonomy='departement' AND pt.slug = '%s' ";  
}


 global $wpdb;
	   
$escaped_sql = $wpdb->prepare( 
"SELECT
    p.ID,
    p.post_title,
    pm1.meta_value AS latitude,
    pm2.meta_value AS longitude,
    pm3.meta_value AS km,
    pm4.meta_value AS altitude,
    pm5.meta_value AS denivele,
    (6371 * acos(cos(radians(%s)) * cos(radians(pm1.meta_value)) * cos(radians(pm2.meta_value) - radians(%s)) + sin(radians(%s)) * sin(radians(pm1.meta_value)))) AS distance,
    (
        SELECT CONCAT(
                   '".get_home_url()."'
                    ,'/wp-content/uploads/'
                    ,wpm2.meta_value 
                )
        FROM wp_posts wp
        INNER JOIN wp_postmeta wpm
        ON (wp.ID = wpm.post_id AND wpm.meta_key = '_thumbnail_id')
        INNER JOIN wp_postmeta wpm2
        ON (wpm.meta_value = wpm2.post_id AND wpm2.meta_key = '_wp_attached_file')
        WHERE p.ID=wp.ID
        ) as image
    
    , CONCAT(   '".get_home_url()."'
                ,'/itineraire/'
                ,p.post_name ) AS permalink 
    
    


FROM
    wp_posts p ".$taxoqueryfrom."
INNER JOIN
    wp_postmeta pm1 ON p.ID = pm1.post_id
INNER JOIN
    wp_postmeta pm2 ON p.ID = pm2.post_id
INNER JOIN
    wp_postmeta pm3 ON p.ID = pm3.post_id
INNER JOIN
    wp_postmeta pm4 ON p.ID = pm4.post_id
INNER JOIN
    wp_postmeta pm5 ON p.ID = pm5.post_id
".$taxoqueryinnerjoin."

WHERE
    p.post_type = 'itineraire'
    AND pm1.meta_key = 'latitude_depart'
    AND pm2.meta_key = 'longitude_depart'
    AND pm1.meta_value BETWEEN %s AND %s
    AND pm2.meta_value BETWEEN %s AND %s
    AND pm3.meta_key = 'km'
    AND pm3.meta_value < %d
    AND pm4.meta_key = 'altitudeMaximum'
    AND pm4.meta_value < %d
    AND pm5.meta_key = 'denivelePositif'
    AND pm5.meta_value < %d
    ".$taxoquerywhere."

    
ORDER BY
    distance;	   
"
, (float)$center_lat
, (float)$center_lng
, (float)$center_lng
, $southwestlat
, $northeastlat
, $southwestlng
, $northeastlng

, $km
, $altitude
, $denivele
, $dpt 

);
//HAVING
//distance <= %s
$results = $wpdb->get_results($escaped_sql);

$tabRetour["escaped_sql"] = $escaped_sql;
$tabRetour["results"] = $results;


// --------------------------------------
// FIN, retour des codes
// --------------------------------------
echo json_encode( $tabRetour );        

?>