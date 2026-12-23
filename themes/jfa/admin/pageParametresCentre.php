<?php

/*
Template Name: Espace personnel / Centres / Paramètres
*/

# ---------
# Protection 
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
// _---------------------------------------_
// - PROTECTION
// _---------------------------------------_
if (!$menu_gerant) 
{
    die("Page indisponible");
}

setlocale(LC_TIME, "fr_FR", "fr_FR@euro", "fr", "FR", "fra_fra", "fra");
date_default_timezone_set('Europe/Paris');

global $parametresCentre;
// ---------------------------------
// BRIVE = 29
// ---------------------------------

// //jsLogs($tabMesCentres);
# ----------------------------------------------
# - RECUPERER LE MOMENT DE DEBUT
# ----------------------------------------------
$d2 = new Datetime("now");
#------------------------------------------------------------------
#- ON Met le timestamp de debut de consultation (juste la 1ere fois pour avoir le vrai début)
#------------------------------------------------------------------
?>
<link href="<?php echo get_template_directory_uri(); ?>/css/mdb/css/addons/datatables.min.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/css/mdb/js/addons/datatables.min.js"></script>

<?php /* 	<div class="container-flex">

        <div class="main-back pt-3 pb-3 bb-1">

            <div class="container container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'menu.php' ); ?> 
                    </div>
                    <div class="col-12 col-lg-9"> 

*/ ?>   
<?php
                        # ----------------------------------------------
                        # - EN TETE
                        # ----------------------------------------------
?>
                        <div class="row zoneTitreAdmin">
<?php
                            # ----------------------------------------------
                            # - TITRE
                            # ----------------------------------------------
?>
                            <div class="col-12">
                               <h2 class="h2-responsive float-center"><?php echo $post->post_title; ?></h2>                                               
                            </div>
                        </div>
<?php
                        # ----------------------------------------------
                        # - DEBUT DU FORMULAIRE
                        # ----------------------------------------------
?>                 
                        <div class="row content bg-light rounded">
<?php
                            // ---------------------------------------------------------------
                            // COLONNE DE GAUCHE
                            // ---------------------------------------------------------------
?>                            
                            <div class="col-md-12 bg-light">
                                <form   id="parametresCentre" 
                                        name="parametresCentre"  
                                        method="post" 
                                        action="<?php echo plugins_url()."/6tem9pcn/ajax/saveParametresCentre.php"; ?>"  
                                        autocomplete="off">

<?php
                                    # ----------------------------------------------
                                    # - LE RDV EN QUESTION
                                    # ----------------------------------------------
?>   
                                    

                                    <input type="hidden" name="timestampDebut"  id="timestampDebut"             value="<?php echo $d2->format('U'); ?>">
                                    <input type="hidden" name="conciergeEnCharge"    id="conciergeEnCharge"     value="<?php echo $current_user->ID; ?>">
                                    <input type="hidden" name="centreID"    id="centreID"     value="29">

                                    <div class="row">
                                        <div class="col-12 col-sm-12 col-md-12 white p-1"> 

<?php
                                        # ----------------------------------------------
                                        # - COLONNE DE GAUCHE
                                        # ----------------------------------------------
?>
                                            <ul class="nav nav-tabs" id="myTab" role="tablist">
<?php
                                            if ($menu_gerant)
                                            {
?>                                        
                                                <li class="nav-item">
                                                    <a  class       = "nav-link active" 
                                                        id          = "Intendants-tab"         
                                                        data-toggle = "tab" 
                                                        href        = "#IntendantsBody" 
                                                        role        = "tab" 
                                                        aria-controls = "IntendantsBody"
                                                        aria-selected = "true"
                                                        ><i class="fas fa-cogs fa-fw me-2"></i> Mon centre</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a  class       = "nav-link" 
                                                        id          = "boxSize-tab"         
                                                        data-toggle = "tab" 
                                                        href        = "#boxSizeBody" 
                                                        role        = "tab" 
                                                        aria-controls = "boxSizeBody"
                                                        aria-selected = "false"
                                                        ><i class="fas fa-box fa-fw me-2"></i> Dimensions Box</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a  class       = "nav-link" 
                                                        id          = "stripe-tab"         
                                                        data-toggle = "tab" 
                                                        href        = "#stripeBody" 
                                                        role        = "tab" 
                                                        aria-controls = "stripeBody"
                                                        aria-selected = "false"
                                                        ><i class="fas fa-dollar fa-fw me-2"></i> Stripe & Paiements</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a  class       = "nav-link" 
                                                        id          = "Emails-tab"         
                                                        data-toggle = "tab" 
                                                        href        = "#EmailsBody" 
                                                        role        = "tab" 
                                                        aria-controls = "EmailsBody"
                                                        aria-selected = "false"
                                                        ><i class="fas fa-envelope fa-fw me-2"></i> Emails</a>
                                                </li>
<?php
                                            }
                                            if ($menu_superintendant )
                                            {
?>                                                                               
<?php
                                            }
?>                                          
                                            </ul>
                                            <div class="tab-content" id="myTabContentParam">
<?php
                                            // --------------------------------------------
                                            //  DIET ET GERANTS
                                            // --------------------------------------------
                                            if ($menu_gerant)
                                            {
?>                                          
                                                <div class="tab-pane fade show active" id="IntendantsBody" role="tabpanel" aria-labelledby="Intendants-tab">
<?php
                                                    # ----------------------------------------------
                                                    # - Adresse
                                                    # ----------------------------------------------
?>
                                                    <div class="row">
                                                        <h3 class="mt-1">Adresse<br><span class="ts-09em text-muted"></span></h3><hr>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name="rue"  
                                                                        id="rue"
                                                                        value="<?php echo $parametresCentre['rue']; ?>" 
                                                                        type="text"> 
                                                                <label class="form-label ts-09em" for="rue">Rue</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        min="0" 
                                                                        id="cp"
                                                                        name="cp" 
                                                                        value="<?php echo $parametresCentre['cp']; ?>" 
                                                                        type="number"> 
                                                                <label class="form-label ts-09em" for="cp">Code Postal</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        id="ville"
                                                                        name="ville" 
                                                                        value="<?php echo $parametresCentre['ville']; ?>" 
                                                                        type="text"> 
                                                                <label class="form-label ts-09em" for="ville">Ville</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class   = "form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        id      = "email"
                                                                        name    = "email" 
                                                                        value   = "<?php echo $parametresCentre['email']; ?>" 
                                                                        type    = "email"> 
                                                                <label class="form-label ts-09em" for="email">Email</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class   = "form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        id      = "tel"
                                                                        name    = "tel" 
                                                                        value   = "<?php echo $parametresCentre['tel']; ?>" 
                                                                        type    = "text"> 
                                                                <label class="form-label ts-09em" for="tel">Téléphone</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <h3 class="mt-1">Eléments facturation<br><span class="ts-09em text-muted"></span></h3><hr>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        min="0" 
                                                                        name="rcs"  
                                                                        id="rcs"
                                                                        value="<?php echo $parametresCentre['rcs']; ?>" 
                                                                        type="text"> 
                                                                <label class="form-label ts-09em" for="rcs">RCS</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        id="tvaintracom"
                                                                        name="tvaintracom" 
                                                                        value="<?php echo $parametresCentre['tvaintracom']; ?>" 
                                                                        type="text"> 
                                                                <label class="form-label ts-09em" for="tvaintracom">N°TVA</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        id      ="naf"
                                                                        name    ="naf" 
                                                                        value=  "<?php echo $parametresCentre['naf']; ?>" 
                                                                        type    ="text"> 
                                                                <label class="form-label ts-09em" for="naf">Code NAF</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        id      ="siret"
                                                                        name    ="siret" 
                                                                        value=  "<?php echo $parametresCentre['siret']; ?>" 
                                                                        type    ="text"> 
                                                                <label class="form-label ts-09em" for="siret">SIRET</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                                <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres"
                                                                        name="signatureGerant"  
                                                                        id="signatureGerant"
                                                                        value=  "<?php echo $parametresCentre['signatureGerant']; ?>"
                                                                        type    ="text"
                                                                        >
                                                                <label class="form-label ts-09em" for="signatureGerant">Lien image signature gérant</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        
                                                        <div class="col-sm-12">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <textarea   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name="basdefacture"  
                                                                        id="basdefacture"
                                                                        rows=10
                                                                        ><?php echo $parametresCentre['basdefacture']; ?></textarea>
                                                                <label class="form-label ts-09em" for="basdefacture">Mentions en bas de facture</label>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="row">                                                        
                                                        <div class="col-sm-6">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name  ="planGeneriqueCentre"  
                                                                        id    ="planGeneriqueCentre"
                                                                        value =  "<?php echo $parametresCentre['planGeneriqueCentre']; ?>">
                                                                <label class="form-label ts-09em" for="planGeneriqueCentre">Plan générique du centre</label>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>



                                                <div class="tab-pane fade show " id="boxSizeBody" role="tabpanel" aria-labelledby="boxSize-tab">Tailles
<?php
                                                 
                                                $taxCategories = 'dimension';
                                                $tabAllTerms = get_terms(array('taxonomy' => $taxCategories, 'hide_empty' => false , "parent" => 0));

                                                if ( !empty($tabAllTerms) && ! is_wp_error( $tabAllTerms ) ) 
                                                {
                                                    $tabIdTerms = array();
                                                    if ( sizeof($tabAllTerms) > 0 )
                                                    {
                                                        foreach( $tabAllTerms as $category )
                                                        {
                                                            $term = get_term_by('slug', $category->slug, 'dimension');
                                                            $tabTermMeta    = get_option( 'taxonomy_'.$term->term_id );
                                                            //print_r($tabTermMeta);
?>
                                                            <div class="card p-1 mb-1">
                                                                <div class="row g-0">
                                                                
                                                                    <h4 class="mt-1"><?php echo ucfirst(strtolower( $category->name) ); ?><br><span class="ts-09em text-muted"></span></h4><hr>
                                                                    <div class="col-sm-2"><img src="<?php echo $tabTermMeta["illustration"];?>" class="img-fluid"></div>
                                                                    <div class="col-sm-10">
                                                                        <div class="row">
                                                                            <div class="col-sm-8">
                                                                                <div data-mdb-input-init class="form-outline">
                                                                                   <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                                            name    ="termmeta[<?php echo $term->term_id; ?>][slogan]"  
                                                                                            id      ="slogan"
                                                                                            value   ="<?php echo stripcslashes( $tabTermMeta["slogan"] ); ?>" 
                                                                                            type    ="text"> 
                                                                                    <label class="form-label ts-09em" for="slogan">Texte présentation court</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4">
                                                                                <div data-mdb-input-init class="form-outline">
                                                                                   <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                                             name    ="termmeta[<?php echo $term->term_id; ?>][m3]"  
                                                                                            id      ="m3"
                                                                                            value   ="<?php echo $tabTermMeta["m3"]; ?>" 
                                                                                            type    ="number"> 
                                                                                    <label class="form-label ts-09em" for="rue">Volume (m3)</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4">
                                                                                <div data-mdb-input-init class="form-outline">
                                                                                   <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                                             name    ="termmeta[<?php echo $term->term_id; ?>][BoxHauteur]"  
                                                                                            id      ="BoxHauteur"
                                                                                            value   ="<?php echo $tabTermMeta["BoxHauteur"]; ?>" 
                                                                                            type    ="number"> 
                                                                                    <label class="form-label ts-09em" for="BoxHauteur">Hauteur Box (cm)</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4">
                                                                                <div data-mdb-input-init class="form-outline">
                                                                                   <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                                            name    ="termmeta[<?php echo $term->term_id; ?>][BoxLargeur]" 
                                                                                            id      ="BoxLargeur"
                                                                                            value   ="<?php echo $tabTermMeta["BoxLargeur"]; ?>" 
                                                                                            type    ="number"> 
                                                                                    <label class="form-label ts-09em" for="BoxLargeur">Largeur Box (cm)</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4">
                                                                                <div data-mdb-input-init class="form-outline">
                                                                                   <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                                           name    ="termmeta[<?php echo $term->term_id; ?>][BoxProfondeur]" 
                                                                                            id      ="BoxProfondeur"
                                                                                            value   ="<?php echo $tabTermMeta["BoxProfondeur"]; ?>" 
                                                                                            type    ="number"> 
                                                                                    <label class="form-label ts-09em" for="BoxProfondeur">Profondeur Box (cm)</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4">
                                                                                <div data-mdb-input-init class="form-outline">
                                                                                   <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                                            name    ="termmeta[<?php echo $term->term_id; ?>][PorteHauteur]" 
                                                                                            id      ="PorteHauteur"
                                                                                            value   ="<?php echo $tabTermMeta["PorteHauteur"]; ?>" 
                                                                                            type    ="number"> 
                                                                                    <label class="form-label ts-09em" for="PorteHauteur">Hauteur Porte (cm)</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4">
                                                                                <div data-mdb-input-init class="form-outline">
                                                                                   <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                                            name    ="termmeta[<?php echo $term->term_id; ?>][PorteLargeur]" 
                                                                                            id      ="PorteLargeur"
                                                                                            value   ="<?php echo $tabTermMeta["PorteLargeur"]; ?>" 
                                                                                            type    ="number"> 
                                                                                    <label class="form-label ts-09em" for="PorteLargeur">Largeur Porte (cm)</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4">
                                                                                <div data-mdb-input-init class="form-outline">
                                                                                   <input   class   ="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                                            name    ="termmeta[<?php echo $term->term_id; ?>][prixfacial]"  
                                                                                            id      ="prixfacial"
                                                                                            value   ="<?php echo $tabTermMeta["prixfacial"]; ?>" 
                                                                                            type    ="number"> 
                                                                                    <label class="form-label ts-09em" for="prixfacial">Tarif (ttc)</label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
<?php
                                                        }
                                                    }
                                                }
?>

                                                </div>
                                                <div class="tab-pane fade" id="stripeBody" role="tabpanel" aria-labelledby="stripe-tab">
                                                    <div class="row mb-1 mt-1">
                                                        <div class="col-sm-4">
                                                            <div class="form-check form-switch">
                                                              <input    class="form-check-input  autoSaveFormParametres" 
                                                                        type="checkbox" 
                                                                        role="switch" 
                                                                        name    ="stripeModeProduction"  
                                                                        id      ="stripeModeProduction"
                                                                        <?php if ($parametresCentre['stripeModeProduction'] == "on") echo ' checked="checked" '; ?> 
                                                                        />
                                                              <label class="form-check-label lh-sm" for="stripeModeProduction">Mode production<br><span class=" ts-07em text-muted">Activer pour les transactions réelles<br>Désactiver pour repasser en mode test (fausses transactions)</label>
                                                            </div>
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <h3 class="mt-1">Paramètres de Stripe Réels<br><span class="ts-09em text-muted"></span></h3><hr>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name    ="stripePublicKey"  
                                                                        id      ="stripePublicKey"
                                                                        value   ="<?php echo $parametresCentre['stripePublicKey']; ?>" 
                                                                        type    ="text"> 
                                                                <label class="form-label ts-09em" for="stripePublicKey">Public Key</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name    ="stripeSecretKey"  
                                                                        id      ="stripeSecretKey"
                                                                        value   ="<?php echo $parametresCentre['stripeSecretKey']; ?>" 
                                                                        type    ="text"> 
                                                                <label class="form-label ts-09em" for="stripeSecretKey">Secret Key</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name    ="stripeSecretWebhook"  
                                                                        id      ="stripeSecretWebhook"
                                                                        value   ="<?php echo $parametresCentre['stripeSecretWebhook']; ?>" 
                                                                        type    ="text"> 
                                                                <label class="form-label ts-09em" for="stripeSecretWebhook">Webhooks secret</label>
                                                            </div>
                                                        </div>
                                                    </div>
<?php
                                                    // -------------------------------------
                                                    // STRIPE EN MODE TEST
                                                    // -------------------------------------
?>                                                    
                                                    <div class="row mt-1">
                                                        <hr> 
                                                        <h3 class="mt-1">Paramètres de Stripe en Test<br><span class="ts-09em text-muted"></span></h3><hr>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name    ="stripePublicKeyTest"  
                                                                        id      ="stripePublicKeyTest"
                                                                        value   ="<?php echo $parametresCentre['stripePublicKeyTest']; ?>" 
                                                                        type    ="text"> 
                                                                <label class="form-label ts-09em" for="stripePublicKeyTest">Public Key Test</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name    ="stripeSecretKeyTest"  
                                                                        id      ="stripeSecretKeyTest"
                                                                        value   ="<?php echo $parametresCentre['stripeSecretKeyTest']; ?>" 
                                                                        type    ="text"> 
                                                                <label class="form-label ts-09em" for="stripeSecretKeyTest">Secret Key Test</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name    ="stripeSecretWebhookTest"  
                                                                        id      ="stripeSecretWebhookTest"
                                                                        value   ="<?php echo $parametresCentre['stripeSecretWebhookTest']; ?>" 
                                                                        type    ="text"> 
                                                                <label class="form-label ts-09em" for="stripeSecretWebhookTest">Webhooks secret Test</label>
                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="row">
                                                        <h3 class="mt-1">Paramètres de Réservation<br><span class="ts-09em text-muted"></span></h3><hr>
                                                        <div class="col-sm-4">
                                                            <div data-mdb-input-init class="form-outline">
                                                               <input   class="form-control mt-0 form-control-sm autoSaveFormParametres" 
                                                                        name    ="reservationXDaysBefore"  
                                                                        id      ="reservationXDaysBefore"
                                                                        value   ="<?php echo $parametresCentre['reservationXDaysBefore']; ?>" 
                                                                        type    ="number"> 
                                                                <label class="form-label ts-09em" for="reservationXDaysBefore">Réservation possible dans maximum X jours</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

<?php
                                                // -------------------------------------
                                                // MAILS
                                                // Depuis la réservation
                                                // ----RE-C01 : votre compte est bien créé
                                                // ----RE-C02 : Vos documents viennent d'être chargés dans votre espace personnel
                                                // ----RE-C03 : Pour le client, réservation validée, en attente de confirmation du paiement
                                                // ----RE-G03 : Pour le gérant, Nouvelle réservation validée, en attente de confirmation du paiement => Faire un whatsapp
                                                // Depuis l'espace gérant
                                                // ----EG-C01 : contact gérant vers client
                                                // ----EG-C02 : confirmation par gérant de la résiliation (avec photos) 
                                                // ----EG-G03 : rappel au gérant d'une résiliation à date d'aujourd'hui
                                                // Depuis l'espace client
                                                // ----EC-G01 : contact client vers gérant
                                                // ----EC-G02 : informe gérant d'une résiliation demandée
                                                // ---EC-C02 : informe client que sa résiliation va être traitée
                                                // ---EC-C03 : J-3 rappel de vider le box+photo (ou tout de suite si résiliation avant j-3)
                                                // Dans le process automatique webhook
                                                // WH-C01 : paiement ok, confirmation et envoi facture (dans l'espace client)
                                                // ----WH-G01 : mail pour avertir d'un paiement ok
                                                // WH-C02 : paiement ko, envoi mail au client pour l'informer
                                                // ----WH-G02 : paiement ko, informer gérant
                                                // WH-C03 : relance pour paiement ko
                                                // WH-C04 : dernière relance pour paiement ko
                                                // WH-C05 : paiement ko final, résiliation automatique, envoi mail au client
                                                // ----WH-G05 : paiement ko final, résiliation automatique, envoi mail au gérant
                                                // WH-C06 : résiliation confirmée par Stripe, informer client
                                                // ----WH-G06 : résiliation confirmée par Stripe, inform
                                                // ----WH-G07: résiliation impossible il manque la photo, informer gérant
                                                // WH-C07: résiliation impossible il manque la photo, informer le client

                                                // Mails automatiques
                                                // videz votre box pensez à la photo
                                                // AU-C02 : relance si documents non chargés par le client
                                                // AU-C01 : relance avant expiration de carte (++ info dans l'espace client)
                                                // -------------------------------------

$tabDesMails = [    
                    // -------------------------------------
                    // MAILS GERANT
                    // -------------------------------------
                    "gerant-reservation" =>
                    [
                        [   'label' => "RE-G03",
                            'desc'  => "Nouvelle réservation validée, en attente de confirmation du paiement"
                        ],
                        [   'label' => "WH-G01",
                            'desc'  => "Être averti d'un paiement réussi"
                        ],
                        [   'label' => "WH-G02",
                            'desc'  => "Etre informé d'un paiement en échec"
                        ],
                        [   'label' => "WH-G05",
                            'desc'  => "Etre informé du paiement ko final, résiliation automatique"
                        ],
                        [   'label' => "WH-G06",
                            'desc'  => "Résiliation confirmée par Stripe"
                        ],
                        [   'label' => "WH-G07",
                            'desc'  => "Résiliation proche mais impossible il manque la photo"
                        ],
                    ],
                    "gerant-actions-client" =>
                    [
                        [   'label' => "EC-G01",
                            'desc'  => "Demande contact client sepuis son espace"
                        ],
                        [   'label' => "EC-G02",
                            'desc'  => "Etre informé d'une résiliation demandée"
                        ],
                    ],

                    "gerant-mails-autos" =>
                    [
                        [   'label' => "EG-G03",
                            'desc'  => "Rappel au gérant d'une résiliation à date d'aujourd'hui"
                        ],
                        
                    ],

                    // -------------------------------------
                    // MAILS Clients
                    // -------------------------------------
                    "clients-reservation" =>
                    [
                        [   'label' => "RE-C01",
                            'desc'  => "Indique au client qu'il a bien créé son compte"
                        ],
                        [   'label' => "RE-C02",
                            'desc'  => "Vos documents viennent d'être chargés dans votre espace personnel"
                        ],

                        [   'label' => "RE-C03",
                            'desc'  => "Réservation validée, en attente de confirmation du paiement"
                        ],

                        [   'label' => "RE-C04",
                            'desc'  => "Réservation validée, instructions d'arrivée"
                        ],
                        
                        [   'label' => "WH-C01",
                            'desc'  => "Paiement réussi, confirmation et envoi facture"
                        ],
                        [   'label' => "WH-C02",
                            'desc'  => "Paiement échec, envoi mail au client pour l'informer"
                        ],
                        [   'label' => "WH-C03",
                            'desc'  => "Relance J+7 suite à un paiement en échec"
                        ],
                        [   'label' => "WH-C04",
                            'desc'  => "Rernière relance suite à un paiement en échec"
                        ],
                        [   'label' => "WH-C05",
                            'desc'  => "Paiement échec final, résiliation automatique, envoi mail au client"
                        ],
                        [   'label' => "WH-C06",
                            'desc'  => "Résiliation confirmée par Stripe, l'abonnement est annulé"
                        ],
                        [   'label' => "WH-C07",
                            'desc'  => "Résiliation impossible car il manque la photo, informer le client"
                        ],

                    ],

                    "clients-actions-gerant" =>
                    [
                        [   'label' => "EG-C01",
                            'desc'  => "Contact réponse, gérant vers client"
                        ],
                        [   'label' => "EG-C02",
                            'desc'  => "Confirmation par gérant de la résiliation (avec photos) - inutilisé actuellement"
                        ],
                    ],
                     
                    "clients-actions-client" =>
                    [
                        [   'label' => "EC-C02",
                            'desc'  => "Demande de résiliation par le client, on l'informe que sa demande va être traitée"
                        ],
                        [   'label' => "EC-C03",
                            'desc'  => "J-3 rappel de vider le box+photo (ou tout de suite si résiliation avant j-3)"
                        ],

                    ],
                    "clients-mails-autos" =>
                    [
                        [   'label' => "AU-C02",
                            'desc'  => "Relance car des documents sont manquants"
                        ],
                        [   'label' => "AU-C01",
                            'desc'  => "Relance avant expiration de carte (++ info dans l'espace client)"
                        ],
                        
                    ]

                ];
?>                                                                
                                                    
                                                <div class="tab-pane fade show " id="EmailsBody" role="tabpanel" aria-labelledby="Emails-tab"><em>Décider quels mails sont envoyés par le système</em>
<?php
                                                    // -------------------------------------
                                                    // MAILS GERANT
                                                    // -------------------------------------
?>                                                     
                                                    <h3 class="mt-1">Mails envoyés au gérant <br><span class="ts-09em text-muted"></span></h3>
                                                    <h6>Au cours du processus de réservation</h6>
                                                    <div class="row">
<?php

                                                    foreach ($tabDesMails["gerant-reservation"] as $key => $unmail) 
                                                    {
?>
                                                        <div class="col-sm-4">
                                                            <div class="form-check form-switch">
                                                              <input    class="form-check-input  autoSaveFormParametres" 
                                                                        type="checkbox" 
                                                                        role="switch" 
                                                                        name    ="mail-<?php echo $unmail["label"]; ?>"  
                                                                        id      ="mail-<?php echo $unmail["label"]; ?>"
                                                                        <?php if ($parametresCentre['mail-'.$unmail["label"]] == "on") echo ' checked="checked" '; ?> 
                                                                        />
                                                              <label class="form-check-label lh-sm" for="mail-<?php echo $unmail["label"]; ?>"><?php echo $unmail["label"]; ?><br><span class=" ts-07em text-muted"><?php echo $unmail["desc"]; ?></span></label>
                                                            </div>
                                                            
                                                        </div>
<?php                                                        
                                                    }
?>                                                                                            
                                                    </div>
                                                    <h6 class="pt-1">Depuis les actions client</h6>
                                                    <div class="row">
<?php
                                                    foreach ($tabDesMails["gerant-actions-client"] as $key => $unmail) 
                                                    {
?>
                                                        <div class="col-sm-4">
                                                            <div class="form-check form-switch">
                                                              <input    class="form-check-input  autoSaveFormParametres" 
                                                                        type="checkbox" 
                                                                        role="switch" 
                                                                        name    ="mail-<?php echo $unmail["label"]; ?>"  
                                                                        id      ="mail-<?php echo $unmail["label"]; ?>"
                                                                        <?php if ($parametresCentre['mail-'.$unmail["label"]] == "on") echo ' checked="checked" '; ?> 
                                                                        />
                                                              <label class="form-check-label lh-sm" for="mail-<?php echo $unmail["label"]; ?>"><?php echo $unmail["label"]; ?><br><span class=" ts-07em text-muted"><?php echo $unmail["desc"]; ?></span></label>
                                                            </div>
                                                            
                                                        </div>
<?php                                                        
                                                    }
?>   
                                                    </div>

                                                    <h6 class="pt-1">Au cours des relances et mails automatiques</h6>
                                                    <div class="row">
<?php
                                                    foreach ($tabDesMails["gerant-mails-autos"] as $key => $unmail) 
                                                    {
?>
                                                        <div class="col-sm-4">
                                                            <div class="form-check form-switch">
                                                              <input    class="form-check-input  autoSaveFormParametres" 
                                                                        type="checkbox" 
                                                                        role="switch" 
                                                                        name    ="mail-<?php echo $unmail["label"]; ?>"  
                                                                        id      ="mail-<?php echo $unmail["label"]; ?>"
                                                                        <?php if ($parametresCentre['mail-'.$unmail["label"]] == "on") echo ' checked="checked" '; ?> 
                                                                        />
                                                              <label class="form-check-label lh-sm" for="mail-<?php echo $unmail["label"]; ?>"><?php echo $unmail["label"]; ?><br><span class=" ts-07em text-muted"><?php echo $unmail["desc"]; ?></span></label>
                                                            </div>
                                                            
                                                        </div>
<?php                                                        
                                                    }
?>
                                                    </div>

<?php
                                                    // -------------------------------------
                                                    // MAILS AU CLIENT
                                                    // -------------------------------------
?>                                                     
                                                    <hr>
                                                    <h3 class="mt-1">Mails envoyés au client <br><span class="ts-09em text-muted"></span></h3>
                                                    <h6>Au cours du processus de réservation</h6>
                                                    <div class="row">

<?php
                                                    foreach ($tabDesMails["clients-reservation"] as $key => $unmail) 
                                                    {
?>
                                                        <div class="col-sm-4">
                                                            <div class="form-check form-switch">
                                                              <input    class="form-check-input  autoSaveFormParametres" 
                                                                        type="checkbox" 
                                                                        role="switch" 
                                                                        name    ="mail-<?php echo $unmail["label"]; ?>"  
                                                                        id      ="mail-<?php echo $unmail["label"]; ?>"
                                                                        <?php if ($parametresCentre['mail-'.$unmail["label"]] == "on") echo ' checked="checked" '; ?> 
                                                                        />
                                                              <label class="form-check-label lh-sm" for="mail-<?php echo $unmail["label"]; ?>"><?php echo $unmail["label"]; ?><br><span class=" ts-07em text-muted"><?php echo $unmail["desc"]; ?></span></label>
                                                            </div>
                                                            
                                                        </div>
<?php                                                        
                                                    }
?>
                                                    </div>

                                                    <h6>Suite à des actions du gérant</h6>
                                                    <div class="row">
<?php
                                                    foreach ($tabDesMails["clients-actions-gerant"] as $key => $unmail) 
                                                    {
?>
                                                        <div class="col-sm-4">
                                                            <div class="form-check form-switch">
                                                              <input    class="form-check-input  autoSaveFormParametres" 
                                                                        type="checkbox" 
                                                                        role="switch" 
                                                                        name    ="mail-<?php echo $unmail["label"]; ?>"  
                                                                        id      ="mail-<?php echo $unmail["label"]; ?>"
                                                                        <?php if ($parametresCentre['mail-'.$unmail["label"]] == "on") echo ' checked="checked" '; ?> 
                                                                        />
                                                              <label class="form-check-label lh-sm" for="mail-<?php echo $unmail["label"]; ?>"><?php echo $unmail["label"]; ?><br><span class=" ts-07em text-muted"><?php echo $unmail["desc"]; ?></span></label>
                                                            </div>
                                                            
                                                        </div>
<?php                                                        
                                                    }
?>
                                                    </div>





                                                    <h6>Suite à des actions du client (lui-même)</h6>
                                                    <div class="row">
<?php
                                                    foreach ($tabDesMails["clients-actions-client"] as $key => $unmail) 
                                                    {
?>
                                                        <div class="col-sm-4">
                                                            <div class="form-check form-switch">
                                                              <input    class="form-check-input  autoSaveFormParametres" 
                                                                        type="checkbox" 
                                                                        role="switch" 
                                                                        name    ="mail-<?php echo $unmail["label"]; ?>"  
                                                                        id      ="mail-<?php echo $unmail["label"]; ?>"
                                                                        <?php if ($parametresCentre['mail-'.$unmail["label"]] == "on") echo ' checked="checked" '; ?> 
                                                                        />
                                                              <label class="form-check-label lh-sm" for="mail-<?php echo $unmail["label"]; ?>"><?php echo $unmail["label"]; ?><br><span class=" ts-07em text-muted"><?php echo $unmail["desc"]; ?></span></label>
                                                            </div>
                                                            
                                                        </div>
<?php                                                        
                                                    }
?>
                                                    </div>

                                                    <h6>Au cours des relances et mails automatiques</h6>
                                                    <div class="row">
<?php
                                                    foreach ($tabDesMails["clients-mails-autos"] as $key => $unmail) 
                                                    {
?>
                                                        <div class="col-sm-4">
                                                            <div class="form-check form-switch">
                                                              <input    class="form-check-input  autoSaveFormParametres" 
                                                                        type="checkbox" 
                                                                        role="switch" 
                                                                        name    ="mail-<?php echo $unmail["label"]; ?>"  
                                                                        id      ="mail-<?php echo $unmail["label"]; ?>"
                                                                        <?php if ($parametresCentre['mail-'.$unmail["label"]] == "on") echo ' checked="checked" '; ?> 
                                                                        />
                                                              <label class="form-check-label lh-sm" for="mail-<?php echo $unmail["label"]; ?>"><?php echo $unmail["label"]; ?><br><span class=" ts-07em text-muted"><?php echo $unmail["desc"]; ?></span></label>
                                                            </div>
                                                            
                                                        </div>
<?php                                                        
                                                    }
?>
                                                    </div>



                                                </div>
<?php
                                            }
?>  

<?php
                                        # ----------------------------------------------
                                        # - / FIN COLONNE DE GAUCHE
                                        # ----------------------------------------------
?>                              
                                        </div>
<?php
                                        # ----------------------------------------------
                                        # - COLONNE DE DROITE
                                        # ----------------------------------------------
?>
                                        <div class="col-12 col-sm-2 col-md-3"> 
<?php
                                        # ----------------------------------------------
                                        # - / FIN COLONNE DE DROITE
                                        # ----------------------------------------------
?>                              
                                        </div>
<?php
                                    # ----------------------------------------------
                                    # - / FIN COLONNE DE LIGNE
                                    # ----------------------------------------------
?>
                                    </div>
<?php
                                # ----------------------------------------------
                                # - / FIN DU CORPS
                                # ----------------------------------------------
?>
                                </form>
                            </div>    
<?php
                    # ----------------------------------------------
                    # - / FIN DES BLOCS DECLARES DANS LE HEADER
                    # ----------------------------------------------
?>
                    </div> 
                </div>
            </div>
        </div>       

<?php 
    //get_template_part( 'admin/modals/modal', 'add-produit-du-centre' );
    get_footer("admindiet"); 
?>


    
</div>

