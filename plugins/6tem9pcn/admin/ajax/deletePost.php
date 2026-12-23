<?php
require_once( '../../../../../wp-load.php' );
$tabRetour = array();
$tabRetour['code'] = 'error';


$idPost = isset($_REQUEST['idpost']) && $_REQUEST['idpost']!='' ? $_REQUEST['idpost'] : false;
$nonce = isset($_REQUEST['nonce']) && $_REQUEST['nonce']!='' ? $_REQUEST['nonce'] : false;


if ( $idPost  && wp_verify_nonce( $nonce, 'deletepost_'.$_REQUEST['idpost'] ) )
{
	wp_delete_post( $idPost, true );
	//wp_mail('dev@6tem9.com','test',$idPost)
	$tabRetour['code'] = 'success';
}
//else wp_mail('dev@6tem9.com','erreur',$idPost)

echo json_encode( $tabRetour );
?>