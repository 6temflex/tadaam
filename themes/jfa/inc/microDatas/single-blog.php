<?php

global $post;

$custom = get_post_custom( $post->id );

# Logo
if ( has_post_thumbnail() )
    $imageALaUne = get_the_post_thumbnail_url($post->id, 'medium_landscape');
else
    $imageALaUne = '';

$comments_count = wp_count_comments();
?>

<script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "BlogPosting",
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?php echo get_permalink( $post->id ); ?>" /*url du post*/
    },
    "headline": "<?php echo $post->post_title; ?>",
    "datePublished": "<?php echo get_the_date( 'Y-m-d\TH:i:sO', $post->id ); ?>", /*ISO 8601 format*/
    "dateModified": "<?php echo get_the_modified_date( 'Y-m-d\TH:i:sO', $post->id ); ?>", /*ISO 8601 format*/
    "commentCount": "<?php echo $comments_count->approved; ?> commentaires",
    "author": {
        "@type": "Person",
        "name": "<?php echo get_the_author(); ?>"
    }, 
    "description": "<?php echo get_the_excerpt(  $post->id  ); ?>",
    "image": {
        "@type": "ImageObject",
        "url": "<?php echo $imageALaUne; ?>", /*image au format 700x350*/
		"width": 700,
		"height": 350
    },
    "publisher": {
        "@type": "Organization",
        "name": "<?php echo _SITENAME_; ?>",
        "logo": {
            "@type": "ImageObject",
            "url": "https://www.plantezcheznous.com/wp-content/themes/pcn/img/logoPCNMD.png", /*nom du fichier dans le dossier img : logoPCNMD.png*/
			"width": 150,
			"height": 60
        }
    }
}
</script>