<?php

global $post;

$custom = get_post_custom( $post->id );

# Logo
if ( has_post_thumbnail() )
	$logo =	get_the_post_thumbnail_url($post->id, 'medium_landscape');
else
	$logo = '';

# External links
$tabSameAs = array();

if ( isset($custom['siteWeb']) && $custom['siteWeb'][0] != '' )
	$tabSameAs[] = '"' . $custom['siteWeb'][0] . '"';
if ( isset($custom['facebook']) && $custom['facebook'][0] != '' )
	$tabSameAs[] = '"' . $custom['facebook'][0] . '"';
if ( isset($custom['twitter']) && $custom['twitter'][0] != '' )
	$tabSameAs[] = '"' . $custom['twitter'][0] . '"';
if ( isset($custom['youtube']) && $custom['youtube'][0] != '' )
	$tabSameAs[] = '"' . $custom['youtube'][0] . '"';
if ( isset($custom['instagram']) && $custom['instagram'][0] != '' )
	$tabSameAs[] = '"' . $custom['instagram'][0] . '"';
if ( isset($custom['googleplus']) && $custom['googleplus'][0] != '' )
	$tabSameAs[] = '"' . $custom['googleplus'][0] . '"';

$listSameAs = implode(',', $tabSameAs);

# Geolocalisation
$tabLatLng = explode(',', $custom['geolocalisation'][0]);
$latitude = $tabLatLng[0];
$longitude = $tabLatLng[1];

# Rating
$tabComments = get_comments( array('status' => 'approve', 'post_id' => $post->ID ) );
if ( sizeof( $tabComments ) > 0 )
{
	# Get the average note
	$indexNbComment = 0;
	$sumRate = 0;

	foreach ( $tabComments as $comment )
	{
		$rate = get_comment_meta( $comment->comment_ID, 'rate', true );
		if ( $rate != '' )
		{
			$sumRate += $rate;
			$indexNbComment++;
		}
	}

	$average = $sumRate / $indexNbComment;

	$aggregateRating = ',"aggregateRating": {
	   "@type": "AggregateRating",
	   "ratingValue": "' . $average . '",
	   "ratingCount": "' . $indexNbComment . '"
	}';
}
else
{
	$aggregateRating = '';
}

?>

<script type="application/ld+json">
{
	"@context": "http://schema.org",
	"@type": "GardenStore",
	"name": "<?php echo $post->post_title; ?>",
	"address": {
	   "@type": "PostalAddress",
	   "streetAddress": "<?php echo $custom['adresse'][0]; ?>",
	   "addressLocality": "<?php echo $custom['ville'][0]; ?>",
	   "postalCode": "<?php echo $custom['codePostal'][0]; ?>",
	   "addressCountry": "<?php echo $custom['pays'][0]; ?>"
	},	
	"url": "<?php echo get_permalink( $post->id ); ?>",
	"image": "<?php echo $logo; ?>",
	"description": "<?php echo $custom['sousTitre'][0]; ?>",
	"email": "<?php echo $custom['email'][0]; ?>",
	"telephone": "<?php echo $custom['telephone1'][0]; ?>",
	"sameAs": [
		<?php echo $listSameAs; ?>
	],
	"logo": {
	      "@type": "ImageObject",
	      "url": "<?php echo $logo; ?>",
	      "width": 600,
	      "height": 380
	},
	"geo": {
	    "@type": "GeoCoordinates",
	    "latitude": "<?php echo $latitude; ?>",
	    "longitude": "<?php echo $longitude; ?>"
	}<?php echo $aggregateRating; ?>
}
</script>