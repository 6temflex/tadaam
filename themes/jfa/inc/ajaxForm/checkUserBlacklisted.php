<?php

session_start();
// Return true if the email is already in the list

require_once('../../../../../wp-load.php'); 
require_once('../../../cleantalk-spam-protect/inc/cleantalk.class.php');

$email = isset( $_POST['email'] ) ? $_POST['email'] : false;

if ( is_plugin_active('cleantalk-spam-protect/cleantalk.php') && $email )
{
    $data = Array();
    $data[] = '84.241.244.233'; // Fake authorized IP
    $data[] = sanitize_email($_POST['email']);

    $data = implode(',',$data);

    $request = Array();
    $request['data'] = $data; 

    $url = 'https://api.cleantalk.org/?method_name=spam_check_cms&auth_key=7ahuvy9ena2a';

    $result = sendRawRequest($url, $request, false, 5);
    $result = json_decode($result);

    $checkEmail = sanitize_email($email);

    foreach( $result->data as $key => $objAppears )
    {
        if ( $key == sanitize_email($email) )
          $resultSpamCheck = $objAppears->appears == 0;
    }

}
else
  $resultSpamCheck = true;

echo json_encode( $resultSpamCheck );

?>