<?php
global $wp_query;
extract( $wp_query->query_vars );
$isSmall       = get_query_var('isSmall');
if (!isset($isSmall) || ($isSmall == '') ) $isSmall = false;

$additionnalClasses = '';
if (!isset($isBlack) || ($isBlack == true) ) $additionnalClasses = ' elegant-color white-text ';


    // -------------------------------------------
    // RECHERCHE PAR MOTS CLES
    // -------------------------------------------
?>                                
        <form id="dashboardSearchClient" role="search" method="post" class="search-form" action="<?php echo get_post_type_archive_link(CPT_CLIENT::fGetSlug()) ;?>">
            <div class="card-b elegant-color my-05 b-0"  >
                <div class="card-block card-search  p-0">
                    <div class="md-form input-group my-0  white-text <?php if (!$isSmall) echo ' p-05 '; ?>">
                        <span class="input-group-addon align-middle <?php echo $additionnalClasses; ?>" style="margin:auto;background: transparent;" >
                            <i  class="align-middle fa fa-search <?php if (!$isSmall) echo ' fa-2x '; ?>" 
                                aria-hidden="true"></i>
                        </span>
                        <input placeholder=" Chercher un client..." name="sss" type="search" id="searchBlog" class="<?php echo $additionnalClasses; ?> form-control b-0 <?php if ($isSmall) echo ' form-control-sm '; ?>">
                    </div>  
                </div>
            </div>
        </form>