<?php

global $post;

	$custom = get_post_custom( $post->ID );
    $address = $custom['address'][0];
    $city = $custom['city'][0];
    $postalCode = $custom['postalCode'][0];
    $country = $custom['country'][0];
	$startEventTimestamp = DateTime::createFromFormat('U',  $custom['startEventTimestamp'][0]);
	$endEventTimestamp = DateTime::createFromFormat('U', $custom['endEventTimestamp'][0]);

	$startDate = date_i18n ( 'Y-m-d', $startEventTimestamp->format('U') ) . 'T' . date_i18n ( 'H:i', $startEventTimestamp->format('U') );
	$endDate = date_i18n ( 'Y-m-d', $endEventTimestamp->format('U') ) . 'T' . date_i18n ( 'H:i', $endEventTimestamp->format('U') );

	if ( has_post_thumbnail() )
	    $imageALaUne = get_the_post_thumbnail_url($post->id, 'medium_landscape');
	else
	    $imageALaUne = '';

	$codeCountry = '';

	switch ($country) {
		case 'France':
			$codeCountry = 'FR';
			break;
		case 'Suisse':
			$codeCountry = 'CH';
			break;
		case 'Luxembourg':
			$codeCountry = 'LU';
			break;
		case 'Belgique':
			$codeCountry = 'BE';
			break;
		default:
			$codeCountry = '';
			break;
	}
?>

<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Event",
  "mainEntityOfPage": {
      "@type": "WebPage",
      "@id": "<?php echo get_permalink( $post->id ); ?>"
  },
  "name": "<?php echo $post->post_title; ?>",
  "startDate": "<?php echo $startDate; ?>",
  "location": {
    "@type": "Place",
    "name": "<?php echo $address; ?>",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "<?php echo $address; ?>",
      "addressLocality": "<?php echo $city; ?>",
      "postalCode": "<?php echo $postalCode; ?>",
      "addressCountry": "<?php echo $codeCountry; ?>"
    }
  },
  "image": {
        "@type": "ImageObject",
        "url": "<?php echo $imageALaUne; ?>",
		"width": 700,
		"height": 350
    },
  "description": "<?php echo get_the_excerpt(  $post->id  ); ?>",
  "endDate": "<?php echo $endDate; ?>"
}
</script>
