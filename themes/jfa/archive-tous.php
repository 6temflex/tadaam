<?php 
include( 'header-listeSearchMap.php' ); 
$la_class = 'CPT_AnnonceEmploi';

# -----
# Variables pour le moteur de recherche
$tabTaxonomieTypeContratRecherche = isset($_GET['ttc']) ? explode( $tabArgs['separateurValeurGet'], $_GET['ttc'] ) : array();
$tabTaxonomieDureeContratRecherche = isset($_GET['tdc']) ? explode( $tabArgs['separateurValeurGet'], $_GET['tdc'] ) : array();
$tabTaxonomieSecteurActiviteRecherche = isset($_GET['tsa']) ? explode( $tabArgs['separateurValeurGet'], $_GET['tsa'] ) : array();

//$tabTaxonomieTypeEquipementRecherche = isset($_GET['tte']) ? explode( $tabArgs['separateurValeurGet'], $_GET['tte'] ) : array();
//$tabTaxonomieEtatEquipementRecherche = isset($_GET['tee']) ? explode( $tabArgs['separateurValeurGet'], $_GET['tee'] ) : array();


//$tabTaxonomieSurfacePartageeRecherche = isset($_GET['tsp']) ? explode( $tabArgs['separateurValeurGet'], $_GET['tsp'] ) : array();
//$tabTaxonomieConditionPartageRecherche = isset($_GET['tcp']) ? explode( $tabArgs['separateurValeurGet'], $_GET['tcp'] ) : array();
$page = isset($_GET['pg']) ? $_GET['pg'] : 1;
$term = isset($term) ? $term : ''; // $term => Si terme est definie alors on se trouve dans la page archive d'une taxonomie

//$tagParking = isset($_GET['adp']) ? $_GET['adp'] : 'no';
//$tagAbriJardin = isset($_GET['adaj']) ? $_GET['adaj'] : 'no';
//$tagOutils = isset($_GET['ado']) ? $_GET['ado'] : 'no';
//$tagPointEau = isset($_GET['adpe']) ? $_GET['adpe'] : 'no';
//$tagLocalisation = isset($_GET['l']) ? $_GET['l'] : '';

$tabMotsClesRecherche  = isset($_GET['rechercheMotClef']) ? explode( $tabArgs['separateurValeurGet'], $_GET['rechercheMotClef'] ) : array();

?>

    <?php get_template_part( 'page-templates/menu-annonce' ); ?>

    <div class="container-listemap">

<?php
    if ( !$_GET['noscript'] && !fListBotSearchEngine() )
    {
?>      
        <div class="listemap-preloader"></div>
<?php
    }
?>  

        <div class="container-liste">
            
            <div class="content-liste container-fluid">

                <div class="float-none float-sm-left float-lg-none float-xl-left mb-1">                      
                    <h1 class="main-title"><?= $la_class::fGetTitleArchive()?></h1>
                    <span class="paginationLight"></span>
                </div>
                <div class="float-none float-sm-right float-lg-none float-xl-right mb-1">
                    <a id="collapseBtnFiltres" class="btn btn-light-green noshadow waves-effect m-0" data-toggle="collapse" href="#collapseSearch" aria-expanded="false" aria-controls="collapseListe">
                        <i class="fa fa-search"></i><span class="ml-1">Filtres</span>
                    </a>
                    <a id="collapseBtnAlerte" class="btn btn-white noshadow waves-effect ml-1" data-toggle="collapse" href="#collapseAlerte" aria-expanded="false" aria-controls="collapseListe">
                        <i class="fa fa-envelope-o"></i><span class="ml-1">Alerte</span>
                    </a>
                </div>      

                <div class="collapse clear" id="collapseSearch">
                    <form id="filtres" method="POST" action="#">
                    <div class="card card-block noshadow b-1 grey lighten-5 mb-1">
                        <a class="btn-close m-0 noshadow" data-toggle="collapse" href="#collapseSearch" aria-expanded="false" aria-controls="collapseSearch"><i class="close fa fa-times"></i></a>                                      
                        <?php /*
                        <div class="row mb-1">
                            <div class="col-md-4">
                                <p class="form-title mb-1">Surface pr&ecirc;t&eacute;e</p>
                            </div>
                            <div class="col-md-6">                      
                                <select data-type='tagTaxonomieSurfacePartagee' class="mdb-select mt-0">
                                    <option data-type="tagTaxonomieSurfacePartagee" value="" selected>Choisir une surface</option>
    <?php
                                    $tabArgsTaxonomy = array( 
                                        'taxonomy' => 'surface-partagee',
                                        'orderby' => 'term_id'
                                        );
                                    $tabTaxonomieSurfacePartagee = get_terms( $tabArgsTaxonomy );
                                    if ( $tabTaxonomieSurfacePartagee ) 
                                    {
                                        $cpt = 0;
                                        foreach ( $tabTaxonomieSurfacePartagee as $item ) 
                                        {
                                            $disabled = $term==$item->term_id || in_array($item->term_id, $tabTaxonomieSurfacePartageeRecherche) ? ' disabled="disabled" ' : '';
                                            echo '<option data-type="tagTaxonomieSurfacePartagee" data-intitule="' . str_replace('"', "", $item->name) . '"  value="' . $item->term_id . '"' . $disabled . '>' . $item->name . '</option>';
                                        }
                                    }
    ?>  
                                </select>
                            </div>                      
                        </div>
                        */ ?>

                        <div class="row mb-1">
                            <div class="col-md-4">
                                <p class="form-title mb-1">Type Contrat</p>
                            </div>
                            <div class="col-md-6">                      
                                <select data-type='tagTaxonomieTypeContrat' class="mdb-select mt-0">
                                    <option data-type="tagTaxonomieTypeContrat" value="" selected>Type de contrat</option>
    <?php
                                    $tabArgsTaxonomy = array( 
                                        'taxonomy' => 'type_contrat',
                                        'orderby' => 'term_id'
                                        );
                                    $tabTaxonomieTypeContrat = get_terms( $tabArgsTaxonomy );
                                    if ( $tabTaxonomieTypeContrat ) 
                                    {
                                        $cpt = 0;
                                        foreach ( $tabTaxonomieTypeContrat as $item ) 
                                        {
                                            $disabled = $term==$item->term_id || in_array($item->term_id, $tabTaxonomieTypeContratRecherche) ? ' disabled="disabled" ' : '';
                                            echo '<option data-type="tagTaxonomieTypeContrat" data-intitule="' . str_replace('"', "", $item->name) . '"  value="' . $item->term_id . '"' . $disabled . '>' . $item->name . '</option>';
                                        }
                                    }
    ?>  
                                </select>
                            </div>                      
                        </div>

                        <div class="row mb-1">
                            <div class="col-md-4">
                                <p class="form-title mb-1">Durée Contrat</p>
                            </div>
                            <div class="col-md-6">                      
                                <select data-type='tagTaxonomieDureeContrat' class="mdb-select mt-0">
                                    <option data-type="tagTaxonomieDureeContrat" value="" selected>Durée Contrat</option>
    <?php
                                    $tabArgsTaxonomy = array( 
                                        'taxonomy' => 'duree_contrat',
                                        'orderby' => 'term_id'
                                        );
                                    $tabTaxonomieDureeContrat = get_terms( $tabArgsTaxonomy );
                                    if ( $tabTaxonomieDureeContrat ) 
                                    {
                                        $cpt = 0;
                                        foreach ( $tabTaxonomieDureeContrat as $item ) 
                                        {
                                            $disabled = $term==$item->term_id || in_array($item->term_id, $tabTaxonomieDureeContratRecherche) ? ' disabled="disabled" ' : '';
                                            echo '<option data-type="tagTaxonomieDureeContrat" data-intitule="' . str_replace('"', "", $item->name) . '"  value="' . $item->term_id . '"' . $disabled . '>' . $item->name . '</option>';
                                        }
                                    }
    ?>  
                                </select>
                            </div>                      
                        </div>                       


                        <div class="row mb-1">
                            <div class="col-md-4">
                                <p class="form-title mb-1">Secteur d'activité</p>
                            </div>
                            <div class="col-md-6">                      
                                <select data-type='tagTaxonomieSecteurActivite' class="mdb-select mt-0">
                                    <option data-type="tagTaxonomieSecteurActivite" value="" selected>Secteur d'Activité</option>
    <?php
                                    $tabArgsTaxonomy = array( 
                                        'taxonomy' => 'corps-metier',
                                        'orderby' => 'term_id'
                                        );
                                    $tabTaxonomieSecteurActivite = get_terms( $tabArgsTaxonomy );
                                    if ( $tabTaxonomieSecteurActivite ) 
                                    {
                                        $cpt = 0;
                                        foreach ( $tabTaxonomieSecteurActivite as $item ) 
                                        {
                                            $disabled = $term==$item->term_id || in_array($item->term_id, $tabTaxonomieSecteurActiviteRecherche) ? ' disabled="disabled" ' : '';
                                            echo '<option data-type="tagTaxonomieSecteurActivite" data-intitule="' . str_replace('"', "", $item->name) . '"  value="' . $item->term_id . '"' . $disabled . '>' . $item->name . '</option>';
                                        }
                                    }
    ?>  
                                </select>
                            </div>                      
                        </div>                          


<?php
/*
                        <div class="row mb-1">
                            <div class="col-md-4">
                                <p class="form-title mb-1">A disposition</p>
                            </div>
                            <div class="col-md-4">                      
                                <fieldset class="form-group">
                                    <input type="checkbox" class="filled-in" id="checkboxOutils" data-type="tagOutils" data-intitule="Outils de jardinage" data-valeur="yes" value="yes" <?php checked( 'yes', $tagOutils ); ?>>
                                    <label for="checkboxOutils">Outils de jardinage</label>
                                </fieldset>

                                <fieldset class="form-group">
                                    <input type="checkbox" class="filled-in" id="checkboxAbri" data-type="tagAbriJardin" data-intitule="Abri de jardin" data-valeur="yes" value="yes" <?php checked( 'yes', $tagAbriJardin ); ?>>
                                    <label for="checkboxAbri">Abri de jardin</label>
                                </fieldset>
                            </div>
                            <div class="col-md-4">                      
                                <fieldset class="form-group">
                                    <input type="checkbox" class="filled-in" id="checkboxEau" data-type="tagPointEau" data-intitule="Point d'eau" data-valeur="yes" value="yes" <?php checked( 'yes', $tagPointEau ); ?>>
                                    <label for="checkboxEau">Point d'eau</label>
                                </fieldset>

                                <fieldset class="form-group">
                                    <input type="checkbox" class="filled-in" id="checkboxParking" data-type="tagParking" data-intitule="Possibilité de se garer" data-valeur="yes" value="yes" <?php checked( 'yes', $tagParking ); ?>>
                                    <label for="checkboxParking">Possibilité de se garer</label>
                                </fieldset>
                            </div>                      
                        </div>
*/
?>                        
<?php
/*
                        <div class="row mb-1">
                            <div class="col-md-4">
                                <p class="form-title mb-1">Pr&ecirc;t de jardin contre</p>
                            </div>
                            <div class="col-md-8">
    <?php
                                $tabArgsTaxonomy = array( 
                                    'taxonomy' => 'condition-partage',
                                    'orderby' => 'term_id'
                                    );
                                $tabTaxonomieConditionPartage = get_terms( $tabArgsTaxonomy );
                                if ( $tabTaxonomieConditionPartage ) 
                                {
                                    $cpt = 0;
                                    foreach ( $tabTaxonomieConditionPartage as $item ) 
                                    {
                                        $checked = $term==$item->term_id || in_array($item->term_id, $tabTaxonomieConditionPartageRecherche) ? ' checked="checked" ' : '';
                                        if ( $cpt%2==0 && $cpt!=0 )
                                            echo '</div>'; // end .row
                                        if ( $cpt%2==0 )
                                            echo '<div class="row">';
    ?>
                                        <div class="col-md-6">
                                            <fieldset class="form-group">
                                                <input type="checkbox" class="filled-in" id="<?php echo $item->term_id; ?>" data-type="tagTaxonomieConditionPartage" data-intitule="<?php echo str_replace('"', "", $item->name); ?>" data-valeur="<?php echo $item->term_id; ?>" value="<?php echo $item->term_id; ?>" <?php echo $checked; ?>>
                                                <label for="<?php echo $item->term_id; ?>"><?php echo $item->name; ?></label>
                                            </fieldset>
                                        </div>
    <?php
                                        $cpt++;
                                    }
                                }
    ?>                              
                                </div>              
                            </div>                  
                        </div>
*/
?>                        
                        
                        <div class="row">
                            <div class="col-md-8 offset-md-4">
                                <input type="submit" name="submitFilter" class="hidden">                               
                                <a href="#collapseSearch" id="filtresValidation" data-toggle="collapse" class="btn btn-primary ml-0">Appliquer la recherche</a>
                            </div>
                        </div>
                        </form>
                    </div>  
                </div>      

                <div class="collapse clear" id="collapseAlerte">        
                    <?php include( locate_template( 'page-templates/form-alerte.php' ) ); ?>
                </div>

                <div class="clear">
                    <span id="tagLocalisation" class="hidden">
<?php 
                    if ( $tagLocalisation!='' ) 
                    {   
?>  
                        <div class="chip light-green text-white mb-1 text-uppercase" data-type="tagLocalisation" data-intitule="<?php echo $tagLocalisation; ?>" data-valeur="<?php echo $tagLocalisation; ?>" ><?php echo $tagLocalisation; ?></a></div>
<?php
                    }
?>
                    </span>
<?php /*                    <span id="tagTaxonomieSurfacePartagee">
<?php
                        if ( $tabTaxonomieSurfacePartageeRecherche ) 
                        {
                            foreach ( $tabTaxonomieSurfacePartagee as $item ) 
                            {
                                if ( $term == $item->term_id OR in_array($item->term_id, $tabTaxonomieSurfacePartageeRecherche) ) 
                                {
?>
                                    <div class="chip light-green text-white mb-1 text-uppercase" data-type="tagTaxonomieSurfacePartagee" data-intitule="<?php echo $item->name; ?>" data-valeur="<?php echo $item->term_id; ?>" ><i class="close fa fa-times"></i>&nbsp;<?php echo $item->name; ?></a></div>
<?php
                                }
                            }
                        }
?>                          
                    </span>
*/ ?>                    
                     <span id="tagTaxonomieTypeContrat">
<?php
                        if ( $tabTaxonomieTypeContratRecherche ) 
                        {
                            foreach ( $tagTaxonomieTypeContrat as $item ) 
                            {
                                if ( $term == $item->term_id OR in_array($item->term_id, $tabTaxonomieTypeContratRecherche) ) 
                                {
?>
                                    <div class="chip light-green text-white mb-1 text-uppercase" data-type="$tabTaxonomieTypeContratRecherche" data-intitule="<?php echo $item->name; ?>" data-valeur="<?php echo $item->term_id; ?>" ><i class="close fa fa-times"></i>&nbsp;<?php echo $item->name; ?></a></div>
<?php
                                }
                            }
                        }
?>                          
                    </span>
                     <span id="tagTaxonomieDureeContrat">
<?php
                        if ( $tabTaxonomieTypeContratRecherche ) 
                        {
                            foreach ( $tagTaxonomieDureeContrat as $item ) 
                            {
                                if ( $term == $item->term_id OR in_array($item->term_id, $tabTaxonomieTypeContratRecherche) ) 
                                {
?>
                                    <div class="chip light-green text-white mb-1 text-uppercase" data-type="tagTaxonomieDureeContrat" data-intitule="<?php echo $item->name; ?>" data-valeur="<?php echo $item->term_id; ?>" ><i class="close fa fa-times"></i>&nbsp;<?php echo $item->name; ?></a></div>
<?php
                                }
                            }
                        }
?>                          
                    </span>

                     <span id="tagTaxonomieSecteurActivite">
<?php
                        if ( $tabTaxonomieSecteurActiviteRecherche ) 
                        {
                            foreach ( $tagTaxonomieSecteurActivite as $item ) 
                            {
                                if ( $term == $item->term_id OR in_array($item->term_id, $tabTaxonomieSecteurActiviteRecherche) ) 
                                {
?>
                                    <div class="chip light-green text-white mb-1 text-uppercase" data-type="tagTaxonomieSecteurActivite" data-intitule="<?php echo $item->name; ?>" data-valeur="<?php echo $item->term_id; ?>" ><i class="close fa fa-times"></i>&nbsp;<?php echo $item->name; ?></a></div>
<?php
                                }
                            }
                        }
?>                          
                    </span>                    
                    
                    
                    

                    
                    <span id="tagAbriJardin">
<?php 
                        if ( $tagAbriJardin=='yes' ) 
                            echo '<div class="chip light-green text-white mb-1 text-uppercase" data-type="tagAbriJardin" data-intitule="Abri de jardin" data-valeur="yes" ><i class="close fa fa-times"></i>&nbsp;Abri de jardin</a></div>'; 
?>
                    </span>
                    <span id="tagOutils">
<?php
                        if ( $tagOutils=='yes' ) 
                            echo '<div class="chip light-green text-white mb-1 text-uppercase" data-type="tagOutils" data-intitule="Outils de jardinage" data-valeur="yes" ><i class="close fa fa-times"></i>&nbsp;Outils de jardinage</a></div>'; 
?>
                    </span>
                    <span id="tagPointEau">
<?php 
                        if ( $tagPointEau=='yes' ) 
                            echo '<div class="chip light-green text-white mb-1 text-uppercase" data-type="tagPointEau" data-intitule="Point d\'eau" data-valeur="yes" ><i class="close fa fa-times"></i>&nbsp;Point d\'eau</a></div>'; 
?>
                    </span>
                    <span id="tagParking">
<?php 
                        if ( $tagParking=='yes' ) 
                            echo '<div class="chip light-green text-white mb-1 text-uppercase" data-type="tagParking" data-intitule="Possibilité de se garer" data-valeur="yes" ><i class="close fa fa-times"></i>&nbsp;Possibilité de se garer</a></div>'; 
?>
                    </span>
                    <span id="tagTaxonomieConditionPartage">
<?php
                        if ( $tabTaxonomieConditionPartageRecherche ) 
                        {
                            foreach ( $tabTaxonomieConditionPartage as $item ) 
                            {
                                if ( $term == $item->term_id OR in_array($item->term_id, $tabTaxonomieConditionPartageRecherche) ) 
                                {
?>
                                    <div class="chip light-green text-white mb-1 text-uppercase" data-type="tagTaxonomieConditionPartage" data-intitule="<?php echo $item->name; ?>" data-valeur="<?php echo $item->term_id; ?>" ><i class="close fa fa-times"></i>&nbsp;<?php echo $item->name; ?></a></div>
<?php
                                }
                            }
                        }
?>                              
                    </span>
                </div>  

                <div id="listeAnnonce" class="row">
<?php
                    if ( $_GET['noscript'] || fListBotSearchEngine() )
                    {
        // echo '<br>----------- -------- -- archive-pret-jardin';
        // echo '<br>----------- -------- -------- -------- tsts posts_per_page: ' . $tabArgs['posts_per_page'];
        // echo '<br>----------- -------- -------- -------- tsts post_type: ' . $tabArgs['post_type'];
        // echo '<br>----------- -------- -------- -------- tsts : ' . $post_type;
        // echo '<br>----------- -------- -------- -------- tsts paged: ' . $paged;

                        # Get template
                        ob_start();
                        include( locate_template( 'page-templates/content-archive-searchmap-noscript.php' ) );
                        $html = ob_get_contents();
                        ob_end_clean();

                        echo $html;
                    }
?>                    
                </div>

                <div class="paginationAnnonce"></div>
                
            </div>  

            <?php get_template_part( 'page-templates/deposer-annonce' ); ?>

        </div>

        <div class="container-map">
            <div id="map" class="birdseye-map"></div>
        </div>
    </div>
</div>

<?php get_footer('liste'); ?>


</body>

</html>