<?php

global $post;

$tabCorpsMetier = get_the_terms( $post->ID, 'corps-metier' ); 
$tabCorpsMetier = is_array($tabCorpsMetier) ? $tabCorpsMetier : array();

if ( !empty( $tabCorpsMetier ) )
{
    $tabCorpsMetierOrdered = taxonomy_ranks( $tabCorpsMetier );
    $firstElement = reset($tabCorpsMetierOrdered);  

    if ( $firstElement['child'][0] )
    {
      $url = get_term_link( $firstElement['child'][0]->term_id, 'corps-metier' );
      $name = $firstElement['child'][0]->name;
    }
    else
    {
      $url = get_term_link( $firstElement['term']->term_id, 'corps-metier' );
      $name = $firstElement['term']->name;
    }
}
else
{
    $url = '';
    $name = '';
}

$title = $post->post_title;
$subtitle = get_post_meta( $post->ID, 'sousTitre', true);
$fullTitle = $subitle != '' ? $title . ', ' . $subtitle : $title;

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
      "name": "<?php echo $fullTitle; ?>"
    }
  }]
}
</script>