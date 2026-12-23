<?php
require_once('../../../../../wp-load.php');
if ( is_plugin_active( 'cleantalk-spam-protect/cleantalk.php' ) )
  require_once('../../../../plugins/cleantalk-spam-protect/inc/cleantalk.class.php');

// namespace MailPoet\Subscription;
use MailPoet\API\Endpoints\Subscribers;
use MailPoet\API\Response as APIResponse;
use MailPoet\Util\Url;


# ========================================================================================================
# Ajout d'un utilisteur à la liste des abonnés à la newsletter

$reserved_keywords = array(
  'token',
  'endpoint',
  'method',
  'mailpoet_redirect'
);


$email = isset($_POST['newsletteremail']) && $_POST['newsletteremail'] != '' ? $_POST['newsletteremail'] : '';
// $data = array_diff_key($_POST, array_flip($reserved_keywords));
// $data['segments'] = isset($_POST['tabList']) && $_POST['tabList'] != '' ? $_POST['tabList'] : '3';
// $data['email'] = $email;
// $data['method'] = 'subscribe';
// $data['endpoint'] = 'subscribers';

$list = isset($_POST['tabList']) && $_POST['tabList'] != '' ? $_POST['tabList'] : '3';
$subscriber_data = array(
  'email' => $email,
);

$list = array( 3 );

$form_id = isset($data['form_id']) ? $data['form_id'] : 0;

$isBlacklisted = fIsEmailBlacklisted($email);

if ( $isBlacklisted == '' )
{
    $options = array(
      'send_confirmation_email' => false, // default: true
      'schedule_welcome_email' => false // default: true
    );

    try 
    {
        $response = \MailPoet\API\API::MP('v1')->addSubscriber($subscriber_data, $list, $options);

        $return['returnCode'] = 'sent';
        $return['message'] = 'Votre inscription à la newsletter a bien été effectuée.';
    }
    catch (Exception $exception)
    {
        $return['returnCode'] = 'error';
        $return['message'] = $exception->getMessage();
    }

}
else 
{
    $return['returnCode'] = 'error';
    $return['message'] = 'Votre adresse e-mail est bloquée par notre service anti-spam.';
}

echo json_encode($return);
    
?>