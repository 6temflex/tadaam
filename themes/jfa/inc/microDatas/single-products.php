<?php
global $post;
$custom = get_post_custom( $post->ID );
$produit = wc_get_product( $post->ID );
// n_print ( $produit );

# Image à la une
if ( has_post_thumbnail() )
    $imageALaUne = get_the_post_thumbnail_url( $post->ID, 'medium_landscape' );
else
    $imageALaUne = '';

# Rating
$tabComments = get_comments( array('status' => 'approve', 'post_id' => $post->ID ) );
                
if ( sizeof( $tabComments ) > 0 )
{
  # Get the average note
  $indexNbComment = 0;
  $sumrating = 0;

  foreach ( $tabComments as $comment )
  {
    $rating = get_comment_meta( $comment->comment_ID, 'rating', true );
    if ( $rating != '' )
    {
      $sumrating += $rating;
      $indexNbComment++;
    }
  }

  $average = $sumrating / $indexNbComment;

  $aggregateRating = ',"aggregateRating": {
     "@type": "AggregateRating",
     "ratingValue": "' . $average . '",
     "ratingCount": "' . $indexNbComment . '"
  }';
}

if ( $indexNbComment < 1 )
  $aggregateRating = '';


# Statut du stock
if ( $produit->get_stock_status() == 'instock' )
  $availability = "http://schema.org/InStock";
else
  $availability = "http://schema.org/OutOfStock";

?>

<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Product",
  "description": "<?php echo $produit->get_description(); ?>",
  "name": "<?php echo get_the_title( $post->ID ); ?>",
  "image": "<?php echo $imageALaUne; ?>",
  "offers": {
    "@type": "Offer",
    "availability": "<?php echo $availability; ?>",
    "price": "<?php echo $produit->get_price(); ?>",
    "priceCurrency": "<?php echo get_woocommerce_currency(); ?>"
  }<?php echo $aggregateRating; ?>
}
</script>