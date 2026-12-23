<?php
/*
Template Name: Espace Client / Page résiliation
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
global $monClientID ,  $moiClient;
global $post;

// _---------------------------------------_
//  ---------------------------------------
// -        PROTECTION
// _---------------------------------------_
//  ---------------------------------------
if (!$menu_client|| $monClientID == "" || $monClientID <1 ) 
{
    die("Page indisponible");
}

# ---------------------------------------------------------------
# Si pas la bonne demande
# ---------------------------------------------------------------
$laReservation = "";
if (!isset($_GET['rID']) || $_GET['rID'] <1 )
{
    if (!isset($_POST['rID']) || $_POST['rID'] <1 )
    {
        die("Une erreur concernant la demande est intervenue");
    }
    else
    {
        $laReservation = new cReservation(["ID" => $_POST['rID'] ]);
    }
}
else
{
    $laReservation = new cReservation(["ID" => $_GET['rID'] ]);
}

# ---------------------------------------------------------------
// Si je ne suis pas le client de cette réservation
# ---------------------------------------------------------------
if ( $laReservation->getClientID() != $moiClient->ID() )
{
    die("Merci, vous n'êtes pas en situation de gérer cette demande, veuillez nous contacter");    
}

# ---------------------------------------------------------------
// Si la réservation est déjà terminée
# ---------------------------------------------------------------
if ( $laReservation->getEtatSlug() == "termine" )
{
    die("Cette réservation est déjà terminée.");    
}

# ---------------------------------------------------------------
// Si la réservation est en cours de résiliation
// => demander les photos ??
# ---------------------------------------------------------------
$resiliationEnCours = ( $laReservation->getEtatSlug() == "resiliation-en-cours" );


# ---------------------------------------------------------------
// Sinon c'est bon
# ---------------------------------------------------------------
$leBox = new cBox(["ID" => $laReservation->getBoxID()]);




# ---------------------------------------------------------------
// VALIDATION D'UNE DEMANDE DE RESILIATION
# ---------------------------------------------------------------
$resiliationEffectuee = ( $laReservation->getEtatSlug() == "resiliation-effectuee" );
if (isset($_POST['doResiliation']) || $_POST['doResiliation'] == "oui" )
{
    // Protection
    if ( $laReservation->ID() != $_POST['rID'] )
    {
        die("Erreur de propriétaire 1");
    }
    if ( $moiClient->ID() != $_POST['clientID'] )
    {
        die("Erreur de propriétaire 2 ");
    }

    // ---------------------------------------------------------------
    // On résilie que si ce n'était pas déja le cas
    // (c'est à dire 1er coup, mais on ne le refait pas si on a uniquement le
    //  chargment de la photo)
    // ---------------------------------------------------------------
    if (!$resiliationEnCours && !$resiliationEffectuee)
    {
        $laReservation->resilier();
        jsLogs("resiliation");
    }

    // ---------------------------------------------------------------
    // DOCUMENT PREUVE CHARGEE ?
    // These files need to be included as dependencies when on the front end.
    // ---------------------------------------------------------------
    require_once( ABSPATH . 'wp-admin/includes/image.php' );
    require_once( ABSPATH . 'wp-admin/includes/file.php' );
    require_once( ABSPATH . 'wp-admin/includes/media.php' );

    $retourInsert = $laReservation->ID();
    if (       isset( $_POST['resiliationImage_nonce'], $retourInsert ) 
            && wp_verify_nonce( $_POST['resiliationImage_nonce'], 'resiliationImage' )
            //&& current_user_can( 'edit_post', $laReservation->ID() )
        ) 
    {
        $uploadedfile = $_FILES['resiliationImage'];
        $attachment_id = media_handle_upload( 'resiliationImage', $laReservation->ID() );

        
        // There was an error uploading the image.
        if ( is_wp_error( $attachment_id ) ) 
        {
            $messageErreur = "Erreur dans le chargement du fichier";
        } 
        // The image was uploaded successfully!
        else 
        {
            $laReservation->addImagePreuveBoxVide(wp_get_attachment_url($attachment_id));
            $linfo =  '<br>Libération';
                
            // -------------------------------------------------------
            // Libération effective
            // -------------------------------------------------------
            $laReservation->liberer();
            $laReservation->get_taxonomies_slug('etat');

            // die;
        }
    }
    else
    {
        $tabRetour['nonce'] = "error";
    }


    // --------------------------------------------------------
    // MAILS
    // --------------------------------------------------------
    $argsEmail =    [
                      "from_email"      => get_bloginfo( 'admin_email' )
                    , "from_name"       => get_bloginfo( 'name' )
                    , "email_client"    => $moiClient->getEmail()
                    , "nom_client"      => $moiClient->getPrenomNom()
                    , "debug_echo"      => false
                    , "boxName"         => $leBox->getName()
                    , "leBox"           => $leBox
                    , "laReservation"   => $laReservation
                ];
    $leMail = new cEmails($argsEmail);                
    // --------------------------------------------------------
    // 1er cas UNIQMEENT ce n'est que la résiliation sans photho
    // --------------------------------------------------------
    if (!$resiliationEnCours)
    {  
        // --------------------------------------------------------
        // ENVOI MAIL DE CONFIRMATION AU CLIENT
        // --------------------------------------------------------
        $leMail->sendMail("EC-C02");
        // --------------------------------------------------------
        // ENVOI MAIL DE CONFIRMATION AU GERANT
        // --------------------------------------------------------
        $leMail->sendMail("EC-G02");
    }

    $resiliationEffectuee = true;
    $resiliationEnCours = true;
}



# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');


$titlePage = $post->post_title;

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
                        <div class="row zoneTitreClient ">
                            <div class="col-12">                              
                                <h3 class="float-center bold"><?php echo 'Résiliation de votre réservation pour <span class="text-orange">'.$leBox->getNom().'</span>'; ?>
                                </h3>
                            </div>
                        </div>


                        <div class="row ">
<?php
                            // ----------------------------
                            // COLONNE DE GAUCHE
                            // ----------------------------
?>
                            <div class="col-md-7 col-12 bg-white rounded p-2 mb-1 ">
<?php
                            // ----------------------------
                            // LE FORMULAIRE A ETE SOUMIS, ON AFFICHE JUSTE
                            // UN MESSAHE DE VALIDATION
                            // ----------------------------
                            if ($resiliationEffectuee)
                            {
                                $tmpPreuve = $laReservation->getImagePreuveBoxVide();
                                if ($tmpPreuve == "" || !is_array($tmpPreuve))
                                {
?>
                                    <p>Merci,<br>Votre demande de résiliation a bien été reçue.</p><p>Par contre vous n'avez pas encore chargé d'image du Box vide, pensez à revenir sur cette page dès que vous viderez le box, pour nous fournir la preuve en photo du départ pour que votre résiliation puisse être confirmée.</p>
<?php                                    
                                }
                                else
                                {
?>
                                    <div class="row ">
                                        <div class="col-12">
                                            <div class="alert alert-success mb-2  fade show " id="alertExample" role="alert" data-mdb-color="secondary">
                                                  <i class="fas fa-check me-2"></i>
                                                  Merci,<br>Votre demande de résiliation a bien été reçue.
                                                 
                                            </div>
                                        </div>
                                        <div class="lightbox col-12" data-mdb-lightbox-init>
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <img
                                                        src          = "<?php echo $tmpPreuve["url"]; ?>"
                                                        data-mdb-img = "<?php echo $tmpPreuve["url"]; ?>"
                                                        alt          = "Image"
                                                        class        = "w-100"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
<?php                                    
                                }
                            }
                            // ----------------------------
                            // LE FORMULAIRE A ETE SOUMIS, ON AFFICHE JUSTE
                            // UN MESSAHE DE VALIDATION
                            // ----------------------------
                            else
                            {
?>                                

                                <form   id    = "formClientResilisation" 
                                    name  = "formClientResilisation" 
                                    class = "needs-validation" 
                                    method="post" 
                                    action="<?php echo get_home_url()."/espace-client-resiliation-dun-box"; ?>"  
                                    autocomplete="off"
                                    enctype="multipart/form-data"
                                    >

                                <input  type    = "hidden" 
                                        id      = "clientID"    
                                        name    = "clientID"       
                                        value   = "<?php echo $moiClient->ID(); ?>">

                                <input  type    = "hidden" 
                                        id      = "rID"    
                                        name    = "rID"       
                                        value   = "<?php echo $laReservation->ID(); ?>">
                                <input  type    = "hidden" 
                                        id      = "doResiliation"    
                                        name    = "doResiliation"       
                                        value   = "oui">
                                <div class="row ">
<?php
                                // SI LA RESILIATION EST EN COURS IL FAUT LE DIRE
                                    if ($resiliationEnCours)
                                    {
?>
                                        <div class="alert" role="alert" data-mdb-color="primary" data-mdb-alert-init>
                                            <i class="fas fa-info-circle me-3"></i>Vous avez déjà effectué une demande de résiliation le 
                                            <span class="text-vert-fonce ">
                                                <?php echo $laReservation->getDateResiliation("d.m.Y");?>
                                            </span>
                                            , votre réservation a débuté le 
                                            <span class="text-vert-fonce ">
                                                <?php echo $laReservation->getDateDebut("d.m.Y");?>
                                            </span>
                                            , si vous décidez de continuer la location du Box celui-ci se renouvelera le
                                            <span class="text-vert-fonce ">
                                                <?php 
                                                    echo $laReservation->getdateResiliationPossible();
                                                ?>
                                            </span>
                                            
                                        </span>.
                                        </div>
<?php
                                    }
                                    else
                                    {
?>
                                        <h4 class="card-title">Information à connaitre avant de résilier</h4>
                                        <p>La résiliation est possible jusqu'à 15 jours avant le renouvellement mensuel.<br>
                                            Votre réservation a débuté le <span class="text-vert-fonce "><?php echo $laReservation->getDateDebut("d.m.Y");?></span>, si vous décidez de continuer la location du Box celui-ci se renouvelera le <span class="text-vert-fonce "><?php echo $laReservation->getDateProchaineEcheance("d.m.Y");?></span>, vous pouvez donc résilier jusqu'au <span class="text-orange  text-decoration-underline">
                                                <?php echo $laReservation->getdateResiliationPossible(); ; ?></span>.
                                        </p>
                                        <h4 class="card-title mt-2">Etat des lieux</h4>
                                        <p>Avant de quitter <span class="text-orange text-decoration-underline ">vous devez vider le Box</span> et nous <span class="text-orange text-decoration-underline ">envoyer une photo du Box vide</span> qui vous servira de preuve que le box est vide.</p>
                                        <p>Si vous avez déjà vidé le box vous pouvez charger votre image dès maintenant ici, sinon vous pourrez le faire à minima la veille de fin.</p>
                                    
<?php
                                    }
                                    // ----------------------------
                                    // CHARGER UNE PHOTO UNIQUEMENT SI NECESSAIRE
                                    // ----------------------------
                                    $tmpPreuve = $laReservation->getImagePreuveBoxVide();
                                    if ($resiliationEnCours && is_array($tmpPreuve))
                                    {
                                        echo "<p>Vous avez déjà chargé une image, mais pouvez nous en envoyer une nouvelle ci-nessaire</p>";
                                        
                                    }
                                    if ($resiliationEnCours && !is_array($tmpPreuve))
                                    {
                                        echo '<p class="bold">Attention, vous n\'avez pas encore envoyé de photo du Box vide, vous pouvez le faire ici</p>';
                                        
                                    }
?>                                

                                    <div class="form-group my-1 col-4">
                                        <div class="form-group m-0 col-8 ">
                                            <input  type    = "file" 
                                                    class   = "  " 
                                                    name    = "resiliationImage" 
                                                    id      = "resiliationImage" 
                                                    accept="image/*, .pdf"
                                                    data-mdb-accepted-extensions="image/*, .pdf"
                                                />
                                            <?php wp_nonce_field( 'resiliationImage', 'resiliationImage_nonce' ); ?>
                                        </div>
                                    </div>

                                    <p>Notez qu'à défaut de cette envoi de photo, <span class="text-vert-fonce text-decoration-underline bold">votre résiliation ne sera pas validée</span> et votre abonnement sera renouvelé automatiquement. Si vous avez la moindre difficulté n'hésitez pas <a href="#">à nous contacter</a>.</p>
<?php
                                    // -------------------------------------------------------------
                                    // J'ACCEPTE ....
                                    // uniquement au 1er coup, pas au moment de la photo
                                    //
                                    // -------------------------------------------------------------
                                    if (!$resiliationEnCours)
                                    {
?>
                                    <div class="col-md-12 float-start my-1">
                                        <hr>
                                        <div class="form-check form-switch">
                                          <input    class="form-check-input" 
                                                    type="checkbox" 
                                                    role="switch" 
                                                    id="resiliationAccept" 
                                                    name="resiliationAccept" 
                                                    />
                                          <label class="form-check-label ts-09em " for="resiliationAccept">J'ai bien compris les informations ci-dessus et m'engage à vider le Box avant la date du <span class="text-vert-fonce "><?php echo $laReservation->getDateProchaineEcheance("d.m.Y");?></span> et à envoyer une photo du Box libre.<br>J'ai bien compris également que la résiliation ne sera effective qu'à partir de ce moment-là.</label>
                                        </div>
                                       
                                    </div>

                                    <div class="col-md-12 text-xs-center  ">
                                        <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                        <button id="submitFormClientResilisation" 
                                        type="submit" 
                                        class="btn btn-yellow ml-0 mr-1 disabled float-end" >Valider la demande de résiliation</button>
                                        
                                    </div> 
<?php
                                    }
                                    // Sinon juste le bouton 'je charge la pohto et valide la résiliation'
                                    else
                                    {
?>       
                                    <div class="col-md-12 text-xs-center  ">
                                        <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                        <button id="submitFormClientResilisation" 
                                        type="submit" 
                                        class="btn btn-yellow ml-0 mr-1  float-end" >Envoyer la photo et valider définitivement la résiliation</button>
                                        
                                    </div>                              
<?php
                                    }
?>                                    
                               </div>
                               </form>
<?php
                            }
?>                                
                            </div>

<?php
                            // ----------------------------
                            // COLONNE DE DROITE
                            // ----------------------------
                            $laReservation->get_taxonomies_slug('etat');
 ?>
                            <div class="col-md-5 col-12  ">
                                <div class="card">
                                    <div class="bg-image p-2 hover-overlay" data-mdb-ripple-init data-mdb-ripple-color="light">
                                        <img src="<?php echo $leBox->getDimensionIllustration();?>" class="img-fluid"/>
                                        <a href="#!">
                                          <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo $leBox->getNom();?></h5>
                                        <p class="card-text">
<i class="fa-sharp fa-solid fa-maximize"></i> <?php echo $leBox->getDimensionName().' ('.$leBox->getM3().'m<sup>3</sup>)'; ?>
<i class="ml-1 fa-regular fa-circle-euro"></i> <?php echo $laReservation->getTTC(); ?>€ ttc/mois
<span class="ml-05badge badge-reservation rounded-pill badge-reservation-<?php echo $laReservation->getEtatSlug() ;?>">
<?php                                                            
                                         printf("%s", $laReservation->getEtatName() ); 


?>                                
                                    </span>
                                        </p>
                                       
                                    </div>
                                </div>
                                    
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
     * 
     *
     * @since    1.0.0
     **********************************************************/  
    $("#resiliationAccept").on("change", function() 
    { 
        if (this.checked) 
        {
            // console.log(signaturePad);
            $('#submitFormClientResilisation').removeClass('disabled');
        }
        else $('#submitFormClientResilisation').addClass('disabled');
    });

</script>
