<?php
/*
Template Name: Espace Client / Mes Boxs
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
global $monClientID ,  $moiClient;
global $post;

// _---------------------------------------_
// - PROTECTION
// _---------------------------------------_
if (!$menu_client|| $monClientID == "" || $monClientID <1 ) 
{
    die("Page indisponible");
}

# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

?>

<?php


$leClientID     = $moiClient->ID();
$leIDPourModale = $moiClient->ID() ;

// Récupérer toutes mes réservations

$allReservationsID = $moiClient->getAllMyReservations();


$titlePage = $post->post_title;

// DE BASE ON VEUT SEULEMENT LES EN COURS
    $boxEnCoursVoulus = true;

    if (isset($_GET["oldonly"]) && $_GET["oldonly"]==1)
    {
        $boxEnCoursVoulus = false;
        $titlePage  = "Mes anciens Boxs";
    }
    else $titlePage = "Mes Boxs actuels";

/*
    <div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">
        <div class="container  container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'admin/menu.php' ); ?> 
                    </div>
                    <div class="col-12 col-lg-9">
*/
?>                    
                        <div class="row zoneTitreClient mx-0">
                            <div class="col-12">                              
                                <h3 class="float-center bold"><?php echo $titlePage; ?>
                                    <a href="<?php echo get_home_url().'/reserver-un-box/' ;?>" class="btn btn-amber float-right  "><i class="fa-sharp fa-solid fa-plus-circle"></i> Réserver un autre Box</a>

<?php
                                    // BOUTON VOIR ANCIENS/ACTIFS
                                    if ($boxEnCoursVoulus)
                                    {
?>                                        
                                        <a href="<?php echo get_home_url().'/espace-client-mes-boxs/' ;?>?oldonly=1" class="btn btn-vert float-right mr-1 d-none-sm">Mes anciens Boxs</a>
<?php
                                    }
                                    else
                                    {
?>                                        
                                        <a href="<?php echo get_home_url().'/espace-client-mes-boxs/'; ?>" class="btn btn-vert float-right mr-1">Mes Boxs actuels</a>
<?php
                                     
                                    }
?>                                
                                </h3>
                            </div>
                        </div>
<?php
                        // ----------------------------
                        // CONTENU
                        // ----------------------------
?>
                        <div class="row ">
                            <?php
                            // ----------------------------
                            // COLONNE DE GAUCHE
                            // ----------------------------
?>
                            <div class="col-md-12 col-12 bg-white rounded ">
<?php  
                                foreach ($allReservationsID as $key => $uneResaID) 
                                {
                                    $laReservation = new cReservation(["ID" => $uneResaID]);
                                    $leSlug = $laReservation->getEtatSlug();
                                    // echo '<br>'.$laReservation->ID()." : ".$leSlug;
                                    // si on veut que les boxs passés
                                    // et que c'est un box en cours
                                    // on saute
                                    $isBoxActuel = ( $leSlug == "en-cours" || $leSlug == "paiement-accepte" || $leSlug == "paiement-en-echec" || $leSlug == "resiliation-en-cours");
                                    if (    ! $boxEnCoursVoulus
                                            && 
                                            $isBoxActuel
                                        )
                                    {
                                        // si le slug est dans les en cours
                                        continue;
                                    }
                                    if (    $boxEnCoursVoulus
                                            && 
                                            !$isBoxActuel
                                        )
                                    {
                                        // si le slug est dans les en cours
                                        continue;
                                    }
                                    $unBox = new cBox(["ID" => $laReservation->getBoxID() ]);
                                    $lastFactID = $moiClient->getLastFacture( ["boxID" => $laReservation->getBoxID()] );
                                    if ($lastFactID != "")
                                    {
                                        $lastFact = new cFacture($lastFactID);
                                    }
?>                                
                                <div class="content bg-white rounded p-2">   
                                    <span class="badge badge-reservation rounded-pill badge-reservation-<?php echo $laReservation->getEtatSlug() ;?>">
<?php                                                                                               
                                        // $leSlug = $laReservation->getEtatSlug();
                                        // echo '<br>'.$laReservation->ID()." : ".$leSlug;
                                         printf("%s", $laReservation->getEtatName() ); 
?>                                
                                    </span> 
<?php
                                    # ----------------------------------------------------------
                                    # INTRO
                                    # ----------------------------------------------------------
?>
                                    <div class="row gx-xl-5 mx-0" style="border-bottom: 5px solid #efefef;">
<?php
                                        # ----------------------------------------------------------
                                        # BOX OCCUPé
                                        # ----------------------------------------------------------
?>                                        
                                        <div class="col-lg-4 col-sm-12 mb-1">
                                          <div class="card shadow-0">
                                            <div class="card-body">
                                              <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                  <div class="p-0  rounded-4">
                                                    <!-- <i class="fas fa-box fa-lg fa-fw"></i> -->
                                                    <img class="img-fluid " style="max-width: 120px" src="<?php echo $unBox->getDimensionIllustration(); ?>">
                                                  </div>
                                                </div>
                                                <div class="flex-grow-1 ms-4">
                                                  <p class="text-muted mb">Box concerné</p>
                                                  <h2 class="mb-0 text-orange"><?php echo $unBox->getNom(); ?></h2>
                                                  <span class="ts-08em"><?php echo $unBox->getM3(); ?> m<sup>3</sup></span>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
<?php
                                        # ----------------------------------------------------------
                                        # DERNIERE FACTURE
                                        # ----------------------------------------------------------
?>           
                                        <div class="col-lg-4 col-sm-12 mb-1">
                                            <div class="card shadow-0">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <div class="p-2 badge-vert-clair text-white rounded-4">
                                                                <i class="fas fa-file-invoice-dollar fa-lg fa-fw"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 ms-4">
                                                            <p class="text-muted ">Dernière facture</p>
<?php                                                         
                                                            if ($lastFactID == "") echo "-";
                                                            else
                                                            {                                                            
?>
                                                                <h2 class="mb-0 ts-09em">le <?php echo $lastFact->getDateFacture(); ?></h2>
                                                                <span class="ts-08em"><?php echo $lastFact->getTTC(); ?> €</span>
                                                                <span class="text-success ts-08em"><i class="fas fa-arrow-up fa-sm"></i>
                                                                  <span> ok</span></span>
<?php
                                                                if ($isBoxActuel)
                                                                {
?>
                                                                <br><span class="ts-08em">Prochaine le <?php echo $laReservation->getDateProchaineEcheance("d.m.Y"); ?></span>
<?php                                                           
                                                                }
                                                            }
?>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
<?php
                                        # ----------------------------------------------------------
                                        # CONTRAT
                                        # ----------------------------------------------------------
?>           
                                        <div class="col-lg-4 col-sm-12 mb-1">
                                            <div class="card mt-1">
                                                <div class="card-body ">
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <i class="fas fa-file-signature text-vert-fonce fa-3x me-4"></i>
                                                        </div>
                                                        <div class="col-md-10 pl-1">
                                                            <h4>Contrat associé</h4>
                                                            <p class="mb-0"><a target="_blank" href="<?php echo $laReservation->getContrat();?>" download>Télécharger votre contrat</a></p>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <div class="col-md-12 text-end text-vert-fonce">
                                                            <!-- <a href="" class="btn btn-light text-vert-fonce"><i class="mr-05 fa-sharp fa-regular fa-file-invoice"></i>Factures</a> -->
<?php

                                                            // RESILIATION (ou info)
                                                            if ($laReservation->getEtatSlug() == "resiliation-en-cours")
                                                            {
                                                                $tmpPreuve = $laReservation->getImagePreuveBoxVide();
                                                                $doisMettrePreuve =  (is_null($tmpPreuve) || $tmpPreuve == "" || !is_array($tmpPreuve) );

                                                                if (is_array($tmpPreuve))
                                                                    if  (sizeof($tmpPreuve) == 0) $doisMettrePreuve = true;

                                                                if ($doisMettrePreuve )
                                                                {

?>                                                                
                                                                <a href="<?php echo get_home_url()."/espace-client-resiliation-dun-box/?rID=".$laReservation->ID() ;?>" 
                                                                    class="btn btn-light text-vert-fonce">
                                                                    <i class="mr-05 fa-sharp fa-regular fa-rectangle-xmark"></i>Envoyer une photo du Box vide
                                                                </a>
<?php
                                                                }
                                                            }
                                                            else
                                                            {
                                                                if ($isBoxActuel)
                                                                {
                                                                    $resiliationPossible = $laReservation->getdateResiliationPossibleObject();
                                                                    $now    = new DateTime();

                                                                    // ---------------------------------
                                                                    // ON NE PEUT RESILIER QUE SI DATE ACTUELLE < DATE RESILIATION POSSIBLE
                                                                    // ---------------------------------
                                                                    jsLogs($now);
                                                                    jsLogs("<=");
                                                                    jsLogs($resiliationPossible);
                                                                    if ($now <= $resiliationPossible)
                                                                    {
?>
                                                                        <a  href="<?php echo get_home_url()."/espace-client-resiliation-dun-box/?rID=".$laReservation->ID() ;?>" 
                                                                            class="btn btn-light text-vert-fonce">
                                                                            <i class="mr-05 fa-sharp fa-regular fa-rectangle-xmark"></i>Résilier
                                                                        </a>
<?php
                                                                    }
                                                                    else
                                                                    {
?>
                                                                        <button class="btn btn-light text-vert-fonce ts-07em">Résiliation possible à partir du <?php echo $laReservation->getDateProchaineEcheance("d/m/Y"); ?></button>
<?php                                                                        
                                                                    }
                                                                }
                                                            }
?>                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
<?php                                                               
                                }
                                // FIN DE UNE RESERvATION
?>      
                            </div>

                        </div>
                    
  
                    </div> 
                </div>

            </div>
            
        </div>       




                            
    <?php get_footer(); ?>
</div>

<script>
/*********************************************************
     * MODIFIER UN CLIENT
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formClientMesDonneesPersonnelles').length )
    {
         
        // Application de $.validate sur les formulaires
        form = $('#formClientMesDonneesPersonnelles').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                
            },
            messages: {
                
            },
            errorPlacement: function(error, element){
                
            },
            highlight: function(element){
               
            },
            success: function(element){
                
            },
            invalidHandler: function(form, validator) {

                               
            },
            submitHandler: function(form) {
               // alert('oui');
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                       
                    },
                    error: function(resultError) {
                       

                    },
                    success: function(data) {
                        $('#formClientMesDonneesPersonnelles-submit').html('En cours de traitement, veuillez patienter');
                        $('#formClientMesDonneesPersonnelles-submit').removeAttr('disabled');
                        console.log(data);
                        if (data.success )
                        {
                            //var theAlert = $('#modal-modify-client-header-principal').prepend('<div class="alert alert-info mb-2">Le client a bien été modifié. Redirection dans 2 secondes</div>');
                        //    window.location.href = data.redirectTo;                            
                        }
                        else
                            var theAlert = $('#modal-modify-client-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>'); 
                    }      
                });
            }
        });
    }

</script>


