<?php
if ( ! is_user_logged_in() )
{
    $redirect_to = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ;
    wp_redirect( '/espace-personnel-connexion?redirect_to=' . $redirect_to );
}
?>