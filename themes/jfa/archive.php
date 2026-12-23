<?php

/*
Template Name: Espace personnel / Liste des actualités privées
*/

# ---------
# Protection 
include( 'redirection.php' );

add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
?>

<?php 
//get_header(); 
include( 'header.php' ); 


global $post;
$slugPage   = $post->post_name;
$titlePage  = "Retrait Colis";

$la_classe = "CPT_RetraitColis";


# -----------------------------------------------------------------------------------------------
# Request 

global $objTerm;

$args = array();

# Filter by search
if ( isset($_POST['sss']) && $_POST['sss'] != '' )
{
    $search = $_POST['sss'];
    $args['s'] = $search;
}
if ( isset($_GET['s']) && $_GET['s'] != '' )
{
    $search = $_GET['s'];
    $args['s'] = $search;
}
# Filter by term
else if ( $term )
{
    $objTerm = get_term_by( 'slug', $term, get_query_var('taxonomy') );

    if ( isset($objTerm->slug) )
        $args[get_query_var('taxonomy')] = $objTerm->slug;

    $search = '';
}

$current = ( $paged<1 ) ? 1 : $paged;

$offset = ( $current - 1 ) * 24;
// jsLogs($paged);
// jsLogs($offset);
# All the parameters for the request
$args['post_type']      = $la_classe::fGetSlug();
$args['paged']          = $paged;
$args['orderby']        = 'date';
$args['posts_per_page'] = 24;
$args['order']          = 'DESC';
$args['offset']         = $offset;

# Do the request
$queryPost = new WP_Query( $args );

# Pagination parameters
$countp = $queryPost->max_num_pages;

# Taxonomies
$taxCategories = 'categorie-retrait-colis';
//$taxKeywords = 'mot-cle-blog';

?>
<?php /* 
    <div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">
        <div class="container  container-page">
      
                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'menu.php' ); ?> 
                    </div>
                    <div class="col-12 col-lg-9">
*/ ?>
                <div class="row pt-4 mt-4">   
                    <div class="col-12">  
                        <h3 class="h3-responsive text-center"><?php echo $titlePage; ?></h3>
                    </div>
<?php
                        # -----------------------------
                        # List of contents
?>
                        <div class="container content px-2 py-2">
<?php
                            # ------------------------------------------------------------------
                            # Display the posts
                            $current = 1;
                            $firstItem = $current == 1; // Special case for the first item of the list

                            if ( $queryPost->have_posts() )
                            {
                                while ($queryPost->have_posts()) : $queryPost->the_post();

                                    # Get post categories
                                    $tabCategoriesNews = get_the_terms( $post->id, $taxCategories ); 
                                    $tabCategoriesNews = is_wp_error($tabCategoriesNews) ? array() : $tabCategoriesNews;

                                    # Get post tags
                                    // $tabKeywordsNews = get_the_terms( $post->id, $taxKeywords );  
                                    // $tabKeywordsNews = is_wp_error($tabKeywordsNews) ? array() : $tabKeywordsNews;
?>
                                    <?php
                                                if ( $current % 2 == 1) echo '<div class="row">';
                                    ?>
                                    <div class="col-sm-6">
                                        <div class="row white mb-1 ml-1 py-1" style="border-radius: 9px;">
                                            
                                            <?php
                                                # -------------------------------------
                                                # Featured image
                                                # -------------------------------------
                                            ?>                                      
                                                <div class="col-md-3 mb-r ">
                                                    <div class="view overlay hm-white-slight noshadow">
                                                        <?php
                                                        if ( has_post_thumbnail( $post->ID ) )
                                                            echo  get_the_post_thumbnail($post->ID, 'medium_landscape', array('class' => 'img-fluid img-thumbnail noshadow', 'title'=> trim(strip_tags($post->post_title)), 'alt'=> trim(strip_tags($post->post_title)))); 
                                                        else
                                                            echo '<img class="img-fluid img-thumbnail noshadow" src="' . get_template_directory_uri().'/img/noImage.png' . '" alt="' . get_the_title() . '">';
                                                        ?>                                                  
                                                        
                                                        <a href="<?php the_permalink(); ?>" class="linkSimpleColor bold" title="<?php the_title(); ?>">
                                                            <div class="mask waves-effect waves-light"></div>
                                                        </a>
                                                    </div>
                                                </div>
                                            <?php
                                                # -------------------------------------
                                                # Content
                                                # -------------------------------------
                                            ?>                                          
                                                <div class="col-md-9">
                                                    <h2 class="card-title mt-0">
                                                        <a href="<?php the_permalink(); ?>" class="linkSimpleColor bold" title="<?php the_title(); ?>"><?php the_title(); ?></a>
                                                    </h2>
                                                    <p class="small text-muted text-uppercase">
                                                        <?php 
                                                        echo fAfficherInfosPost(
                                                            array(
                                                                'date' => true, 
                                                                'dateFormat' => 'd/m/Y', 
                                                                'idPost' => $post->id,
                                                                //'commentaires' => get_comments_number($post->ID) > 0 || comments_open(), 
                                                                'categories' => true, 
                                                                'iconeCategories' => false, 
                                                                'tabCategoryPost' => $tabCategoriesNews, 
                                                                'tags' => true,
                                                                'tabKeywordsPost' => $tabKeywordsNews,
                                                                'before' => '', 
                                                                'after' => ''
                                                            )
                                                        ); 
                                                    ?>                                              
                                                    </p>
                                                    <p class="card-text">
                                                        <?php
                                                        if ( $post->post_excerpt != '' )
                                                            echo $post->post_excerpt;
                                                        else
                                                            echo fDebutTexte( 35, get_the_content() );
                                                        ?>
                                                    </p>

                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                        if ($current %2 == 0) echo '</div>';
                                    ?>
<?php   

                                    if ( $firstItem ) $firstItem = false;
                                    $current++;

                                endwhile;
                            }

?>

<?php
                        # --------------------------------------------------------------------
                        # Pagination

                        if ( function_exists( 'fPaginationMDB' ) )
                        {       
?>                              
                            <div class="row wow fadeIn" data-wow-delay="0.4s">
                                <div class="col-md-12">
<?php
                                    $totalPost = $queryPost->found_posts;

                                    if ( $totalPost > 1 )
                                    {
                                        $maxShownPost = ( ($current-1) * $args['posts_per_page'] ) + $queryPost->post_count;
                                        $minShowPost = $maxShownPost - $queryPost->post_count + 1;
?>                              
                                        <p class="small text-muted"><?php echo $minShowPost . '-' . $maxShownPost . ' sur ' . $totalPost . ' article(s)'; ?></p>
<?php 
                                        $paginationUrl = clean_url(get_pagenum_link(0));
                                        $searchParam = '';
                                        $tabPaginationWithParameters = explode('?s=', $paginationUrl);

                                        // If there is a search parameter
                                        if ( sizeof($tabPaginationWithParameters) > 1 )
                                        {
                                            $paginationUrl = $tabPaginationWithParameters[0] . '/';
                                            $searchParam = '?s=' . $tabPaginationWithParameters[1];
                                        } 

                                        $tabArgsPagination = array(
                                            'url' => $paginationUrl,
                                            'param' => 'page/',
                                            'total' => $countp,
                                            'current' => $current,
                                            'paramPers' => $searchParam,
                                            'mode' => 'classic',
                                            'listClass' => 'mt-0 mb-2'
                                        );      

                                        echo fPaginationMDB($tabArgsPagination);
                                    }
?>
                                </div>
                            </div>  
<?php
                        }
?>

 
                        </div> 

                    </div>
                        </div>   
                    </div> 

                </div>
                  
            </div>
           
        </div>       





                            
    <?php get_footer(); ?>
</div>