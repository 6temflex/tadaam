<?php
/**
 * The files update $_SERVER variable
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    searchEngine
 * @subpackage searchEngine/traitement
 * @author     6tem9 <contact@6tem9.com>
 */

require_once('../../../../../../wp-load.php');

$queryString = isset($_POST['queryString']) ? $_POST['queryString'] : '';
$_SERVER['QUERY_STRING'] = $queryString;

echo json_encode( true );
?>