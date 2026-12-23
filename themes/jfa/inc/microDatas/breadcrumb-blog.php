<?php

global $post;

$tabTerms = get_the_terms( $post->ID, 'categorie-blog' ); 
$tabTerms = is_array($tabTerms) ? $tabTerms : array();

if ( !empty( $tabTerms ) )
{
  $tabTermsOrdered = taxonomy_ranks( $tabTerms );
  $firstElement = reset($tabTermsOrdered);  

  if ( $firstElement['child'][0] )
  {
    $url = get_term_link( $firstElement['child'][0]->term_id, 'categorie-blog' );
    $name = $firstElement['child'][0]->name;
  }
  else
  {
    $url = get_term_link( $firstElement['term']->term_id, 'categorie-blog' );
    $name = $firstElement['term']->name;
  }
}
else
{
  $url = '';
  $name = '';
}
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
      "name": "<?php the_title(); ?>"
    }
  }]
}
</script>