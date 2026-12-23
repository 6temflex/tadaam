<?php

global $post;

$tabProductCat = get_the_terms( $post->ID, 'product_cat' ); 
$tabProductCat = is_array($tabProductCat) ? $tabProductCat : array();

if ( !empty( $tabProductCat ) )
{
    $tabProductsCatOrdered = taxonomy_ranks( $tabProductCat );
    $firstElement = reset($tabProductsCatOrdered);  

    if ( $firstElement['child'][0] )
    {
      $url = get_term_link( $firstElement['child'][0]->term_id, 'product_cat' );
      $name = $firstElement['child'][0]->name;
    }
    else
    {
      $url = get_term_link( $firstElement['term']->term_id, 'product_cat' );
      $name = $firstElement['term']->name;
    }
}
else
{
    $url = '';
    $name = '';
}

$title = $post->post_title;

?>

<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "item": {
      "@id": "<?php echo get_home_url(); ?>",
      "name": "<?php echo $_SERVER['SERVER_NAME']; ?>"
    }
  },
  {
    "@type": "ListItem",
    "position": 2,
    "item": {
      "@id": "<?php echo $url; ?>",
      "name": "<?php echo $name; ?>"
    }
  },
  {
    "@type": "ListItem",
    "position": 3,
    "item": {
      "@id": "<?php echo get_permalink( $post->ID ); ?>",
      "name": "<?php echo $title; ?>"
    }
  }]
}
</script>