<?php
require_once('../../../../../wp-load.php'); 

$numTvaIntracom = isset( $_POST['numTvaIntracom'] ) ? $_POST['numTvaIntracom'] : false;

//$numTvaIntracom = "FR45522164979";

if ($numTvaIntracom)
{
	$reponse = wp_remote_get( 'https://euvat.ga/api/validate/'.$numTvaIntracom );
	$obj = json_decode($reponse['body']);
	$return = $obj->{'valid'}; 
}
else
	$return = false;


echo json_encode( $return );

?>