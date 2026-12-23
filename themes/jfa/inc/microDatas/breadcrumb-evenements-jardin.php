<?php

global $post;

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
      "@id": "<?php echo get_permalink( $post->ID ); ?>",
      "name": "<?php echo $title; ?>"
    }
  }]
}
</script>