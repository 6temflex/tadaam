<?php 
extract( $wp_query->query_vars, EXTR_SKIP );


function buildBaseString($baseURI, $method, $params) 
{
    $r = array();
    ksort($params);
    foreach($params as $key => $value) {
        $r[] = "$key=" . rawurlencode($value);
    }
    return $method . "&" . rawurlencode($baseURI) . '&' . rawurlencode(implode('&', $r));
}
function buildAuthorizationHeader($oauth) 
{
    $r = 'Authorization: OAuth ';
    $values = array();
    foreach($oauth as $key=>$value) {
        $values[] = "$key=\"" . rawurlencode($value) . "\"";
    }
    $r .= implode(', ', $values);
    return $r;
}

 		function showWeather( /*$args,*/ $instance )
		{
			# --------------------------------------------
			# Initialisation
						wp_register_style( 'weather' , WP_PLUGIN_URL.'/6tem9Widget/widgets/weather/css/weather.css', '', null );
			wp_enqueue_style( 'weather');

			# Widget values initialisation
			//$beforeWidget = $args['before_widget'];
			//$afterWidget = $args['after_widget'];

			# Yahoo Weather API query
	// 		$BASE_URL = "https://query.yahooapis.com/v1/public/yql";
	// 	    $yql_query  = ' SELECT location, item ';
	// 	    $yql_query .= ' FROM weather.forecast ';
	// 	    $yql_query .= ' WHERE woeid in (select woeid from geo.places(1) ';
	// 	    $yql_query .= ' where text="';
	// 	    if ($instance['codepostal'] != '') $yql_query .= $instance['codepostal'];
	// 	    if ($instance['city'] 		!= '') $yql_query .= ' '.$instance['city'];
	// 	    if ($instance['country'] 	!= '') $yql_query .= ','.$instance['country'];
	// 	    $yql_query .= '") and u="c"';
	// 	    $yql_query_url = $BASE_URL . "?q=" . urlencode($yql_query) . "&format=json";
 // //echo $yql_query;
	// 	    // Make call with cURL
	// 	    $session = curl_init($yql_query_url);
	// 	    curl_setopt($session, CURLOPT_RETURNTRANSFER,true);
	// 	    $json = curl_exec($session);
	// 	    // Convert JSON to PHP object
	// 	    $phpObj =  json_decode($json);
	// 	    $result = $phpObj->query->results->channel;



		    // ---------------------------------------------------------
			// parametres
		    // ---------------------------------------------------------			
			$url 				= 'https://weather-ydn-yql.media.yahoo.com/forecastrss';
			$app_id 			= 'Yt3rdK34';
			$consumer_key 		= 'dj0yJmk9NXRxSVZMdHpsekVFJnM9Y29uc3VtZXJzZWNyZXQmc3Y9MCZ4PWFk';
			$consumer_secret 	= '2d33a51859c801224ee9d78b525a197e1a96470b';
		    // ---------------------------------------------------------
			// données à traiter
		    // ---------------------------------------------------------			
			$query = array(
			    	'location' => $instance['city'],
			    	'format' => 'json',
			    	'u' => 'c'
				);
		    // ---------------------------------------------------------
			// données identification
		    // ---------------------------------------------------------			
			$oauth = array(
				    'oauth_consumer_key' => $consumer_key,
				    'oauth_nonce' => uniqid(mt_rand(1, 1000)),
				    'oauth_signature_method' => 'HMAC-SHA1',
				    'oauth_timestamp' => time(),
				    'oauth_version' => '1.0'
				);
			$base_info 					= buildBaseString($url, 'GET', array_merge($query, $oauth));
			$composite_key 				= rawurlencode($consumer_secret) . '&';
			$oauth_signature 			= base64_encode(hash_hmac('sha1', $base_info, $composite_key, true));
			$oauth['oauth_signature'] 	= $oauth_signature;
			$header 					= array(
											    buildAuthorizationHeader($oauth),
											    'Yahoo-App-Id: ' . $app_id
											);
			$options 					= array(
										    CURLOPT_HTTPHEADER => $header,
										    CURLOPT_HEADER => false,
										    CURLOPT_URL => $url . '?' . http_build_query($query),
										    CURLOPT_RETURNTRANSFER => true,
										    CURLOPT_SSL_VERIFYPEER => false
										);
			// ---------------------------------------------------------
			// appel de l'api
		    // ---------------------------------------------------------
			$ch 			= curl_init();
			curl_setopt_array($ch, $options);
			$response 		= curl_exec($ch);
			curl_close($ch);
			//print_r($response);
			$result = json_decode($response);

			# --------------------------------------------
			# Output widget html

			# Html output
			$output = '';

			# If there is at least a city name
			if ( $instance['city'] != '' && $result != '' )
			{
				$output .= $beforeWidget;

				// We add the class to hide smartphone to the main container if activated
				$widgetClass = '';

				if($instance['hideSmartphone']) $widgetClass .= ' hideSmartphone';
				if($instance['hideTablet']) 	$widgetClass .= ' hideTablet';


				//$output .= '<div class="block-content widget widget-6tem9-weather '.$widgetClass.'">';
				$output .= '<div class=" '.$widgetClass.' ">';
				$output .= 	'    <div class="grey lighten-5 ">';
				//$output .= 		'<div class="content">';
				$output .= 			fGetWeatherTransient($post->id,/*$this->id,$*/ $result);			    
				$output .= 		'</div>';
				$output .= '</div>';

				$output .= $afterWidget;

			}
			else
			{
				// finalement on n'affiche rien
				$output = "";
				/*$output .= $beforeWidget;
				$output .= '<div class="block-content widget- widget-6tem9-weather'.$widgetClass.'">';
	        	$output .=		'<div class="alert alert-danger" style="margin: 0;">';
	            $output .=           '<i class="fa fa-times fa-lg"></i>&nbsp;&nbsp;<span class="message">'.__( 'The city entered was not found.', '6tem9Widget' ).'</span>';
	            $output .=      '</div>'; 
	            $output .= '</div>';
	        	$output .= $afterWidget;*/
			}

			// Write the widget output
			echo $output;
		}

		# ---------------------------------------------------------------------
		# Get transient for the yahoo weather

		function fGetWeatherTransient($id, $result)
		{

			# Transient name
			$transientName = $id;

			if ( false === ( $transient = get_transient( $transientName ) ) )
			{
				$city_a_aff = $result->location->city;

				$output = 			'<i class="weatherIcon today icon-' . $result->current_observation->condition->code . '"></i>';
				//OLD VERSION : $output = 			'<i class="weatherIcon today icon-' . $result->item->forecast[0]->code . '"></i>';
				$output .=			'<h2>' . $city_a_aff . ' ' . $result->current_observation->condition->temperature . '°</h2>';

				$output .= 			'<div class="table-responsive">';
				$output .= 				'<table class="table">';
	
				# Show the next 4 days forecast

				for ( $i=0; $i<4; $i++ )
				{		
					$forecastDay = $result->forecasts[$i];
					//OLD VERSION : $forecastDay = $result->item->forecast[$i];

					$output .= 			'<tr>';

					if ( $i == 0 )
						$output .= 			'<td><span>' . __( 'Today', '6tem9Widget' ) . '</span></td>';
					else if ( $i == 1 )
						$output .=			'<td><span>' . __( 'Tomorrow', '6tem9Widget' ) . '</span></td>';
					else
						$output .= 			'<td><span>' . ucfirst(date_i18n('l', strtotime($forecastDay->day))) . '</span></td>';

				    $output .= 				'<td><i class="weatherIcon icon-' . $forecastDay->code . '"></i></td>';
					$output .=				'<td><span>' . $forecastDay->low . '°</span></td>';
					$output .=				'<td><span>' . $forecastDay->high . '°</span></td>';					
					$output .= 			'</tr>';

				}

				$output .=				'</table>';
				$output .= 			'</div>';


				# Define transient
				set_transient($transientName, $output, 10800); // expire au bout de 3h
				$transient = get_transient( $transientName );
			}

			return $transient;
		}


showWeather($instance);


?>		