<?php
// global $wp_query;
// extract( $wp_query->query_vars );
// $tabCalendar = get_query_var('tabCalendar');

    $billet = get_post(383401);
    // ------------------------------------------------------------
    // S'il y a un message GLOBAL
    // ------------------------------------------------------------
    //if (isset($tabOptionsAnnuaire['messageGlobal']) && $tabOptionsAnnuaire['messageGlobal'] !='' )
    if ($billet->post_content != '')
    {
?>                    
        <div class="card mb-2">
                <div class="card-header info-color-dark white-text pt-2"><h4><a><i class="fas fa-2x fa-exclamation-circle align-middle"></i> Notre d'information</a></h4></div>
            <div class="card-body">
                <?php //echo  apply_filters( 'the_content', html_entity_decode($tabOptionsAnnuaire['messageGlobal'])); ?>
                <?php
                    echo  apply_filters( 'the_content', $billet->post_content );
                ?>                                           
          </div>
        </div>
<?php                                        
    }

    // ------------------------------------------------------------
    // S'il y a un message spécifique
    // ------------------------------------------------------------
    if (isset($customUser['messageSpecifque'][0]) && $customUser['messageSpecifque'][0] !='' )
    {
?>                    
        <div class="card light-blue lighten-5 mb-2">
            <div class="card-body">
                <h4 class="card-title"><a>Vous avez un message personnel de la part de la FRP2i</a></h4>
                <p class="card-text"><?php echo  apply_filters( 'the_content', $customUser['messageSpecifque'][0]); ?></p>
          </div>
        </div>
<?php                                        
    }

    // ------------------------------------------------------------
    // UN MESSAGE
    // ------------------------------------------------------------
?>
    <div class="card mb-2  wow fadeIn" data-wow-delay="0.2s">
<?php
        global $maFiche,$customMaFiche;
        $billet = get_post(349455); // en test
        //$billet = get_post(174349); // en prod
        
?>
        <div class="card-body">
            <p class="card-title"><?php echo $billet->post_title;?></p><hr>
            <div class="wow fadeIn ts-09em" data-wow-delay="0.2s">
                <?php //echo  $billet->post_content; ?>   
                <?php echo  apply_filters( 'the_content', fDebutTexte(500,get_post_field('post_content', 349455) ,1) ); ?>                                         
            </div>
        </div>
    </div> 

                                                                                                            
 