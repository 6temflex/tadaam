<?php
// ------------------------------------------------------------------------------
//
// 
//
// ------------------------------------------------------------------------------
global $wp_query;
extract( $wp_query->query_vars );
// $whichStat  = get_query_var('whichStat');
$argsResil = [];
$argsResil['post_type']   = CPT_Reservation::fGetSlug();
$argsResil['post_status'] = 'publish';
$argsResil['tax_query']  = array(
        array(
            'taxonomy'  => "etat",
            'field'     => 'slug',
            'terms'     => "resiliation-en-cours",
        ),
    );
$queryFichePro      = new WP_Query($argsResil);
?>

<div class=" row">
<div class="col-md-6 bg-light mt-1 rounded-4" id="dashboard">
    <div class="card mt-1 shadow-0">
        <div class="card-body">
            <h4 >Les Boxes en cours de résiliation
                <span class=" badge rounded-pill badge-orange" id="nbBoxsEnResiliation">
                <?php echo $queryFichePro->found_posts; ?>
                </span>
            </h4><hr>
            <ul>
<?php
            # -----------------------------------------------------------
            # - POUR CHAQUE RESERVATION
            # -----------------------------------------------------------
            if ( $queryFichePro->have_posts() )
            {
                while ($queryFichePro->have_posts()) : $queryFichePro->the_post();
                
                    $laReservation  = new cReservation( ["post" => $post] ) ;
                    $leClient       = new cClient( ["ID" => $laReservation->getClientID()] );
                    $leBox          = new cBox( ["ID" => $laReservation->getBoxID()] );
        
?>
                    <li>
                        <a href="<?php echo $leBox->getPermalink(); ?>"><?php echo $leBox->getNom(); ?></a> 
                        occupé par 
                        <a href="<?php echo $leClient->getPermalink(); ?>"><?php echo $leClient->getPrenomNom(); ?></a>
                    <?php 
                        // si la preuve manque
                        if (!$laReservation->hasPreuveBoxVide())
                        {
?>
                            <span class="badge badge-danger">Photo manquante</span>
<?php                            
                        } 
?>
                    </li>
<?php        
                endwhile;
            }
?>
            </ul>
        </div>
    </div>
</div>
</div>

<script>
    $( document ).ready(function() {
        
    });
</script>