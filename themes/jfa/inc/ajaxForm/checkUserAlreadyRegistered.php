<?php
// Return true if the email is already in the list
require_once('../../../../../wp-load.php'); 

use MailPoet\API\Endpoint as APIEndpoint;
use MailPoet\API\Error as APIError;

use MailPoet\Mailer\Mailer;
use MailPoet\Models\Newsletter;
use MailPoet\Models\Subscriber;
use MailPoet\Newsletter\Scheduler\Scheduler;
use MailPoet\Models\SendingQueue as SendingQueueModel;
use MailPoet\Util\Helpers;

$email = isset( $_POST['email'] ) ? $_POST['email'] : false;
$tabList = isset( $_POST['tabList'] ) ? explode( ',', $_POST['tabList'] ) : false;

if ( fPluginIsActivate('mailpoet/mailpoet.php') && $email )
{
	// Check if the user is already registered

	$tabSubscriber = Subscriber::getSubscribedInSegments($tabList)->findArray();

	$tabSubscriber = Helpers::flattenArray($tabSubscriber);

	$emailExist = false;

	for ( $i=0; !$emailExist && $i<sizeof($tabSubscriber); $i++ )
	{
		$subscriber = Subscriber::findOne($tabSubscriber[$i]);

		if ( $subscriber->get('email') == $email )
			$emailExist = true;
	}	

	$return = $emailExist;
}
else
{
	$return = true;
}

echo json_encode( $return );

?>