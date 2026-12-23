<?php
/*
Template Name: Espace Admin / Box / Ajouter Box
*/

# ---------
# Protection 
# ---------
include( 'redirection.php' );

add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
//get_header(); 
include( 'header-admin.php' ); 
global $monClientID;
$leClient = new cClient(["ID" => $monClientID ]);


// _---------------------------------------_
// - PROTECTION
// _---------------------------------------_
if (!$menu_gerant) 
{
    die("Page indisponible");
}



// Cas d'un duplicate ?
$duplication = false;
if (isset($_GET['mydup']) && $_GET['mydup'] == "129Dfsd1")
{
    if (isset($_GET['hashid']) && $_GET['hashid'] != "")
    {
        $objCopie = new cBox( ["ID" => $_GET['hashid']]);
        $duplication = true;
    }
}


// GESTION DE L'AJOUT
if (isset($_POST["boxAddLetsGo"]) && $_POST["boxAddLetsGo"]== 1)
{
    // ------------------------------------------------
    // VALEURS OBLIGATOIRES
    // ------------------------------------------------
    $leCurrentID            = isset($_POST['idUser']) ? $_POST['idUser'] : "";
    $dateCreation   = date("Y-m-d h:i:s");

    $goToTraitement = ($leCurrentID != '')  ;
    // ------------------------------------------------
    // SI PAS DE POST (ce qui ne devrait pas arriver, on vient depuis le post)
    // ------------------------------------------------
    if ( !$goToTraitement )
    {
        $tabRetour['success'] = false;
        $tabRetour['reason'] = 'ERR01 => goToTraitement : leCurrentID';
    }
    if ($leCurrentID != $current_user->ID) $goToTraitement = false;
    // ------------------------------------------------
    // SI PAS DE POST (ce qui ne devrait pas arriver, on vient depuis le post)
    // ------------------------------------------------
    if ( !$goToTraitement )
    {
        $tabRetour['success'] = false;
        $tabRetour['reason'] = 'ERR02 => goToTraitement : current_user';
    }
    // ------------------------------------------------
    // SINON TRAITEMENT
    // ------------------------------------------------
    else
    {

        $args["boxNom"]                 = isset($_POST['boxNom'])                   ? $_POST['boxNom']              : "-";
        $args["boxNumeroUnique"]        = $args["boxNom"]; //isset($_POST['boxNumeroUnique'])          ? $_POST['boxNumeroUnique']     : "-" ;

        $args["centre"]                 = isset($_POST['boxCentre'])                ? $_POST['boxCentre']           : 0 ;

        $args["boxEtat"]                = (isset($_POST["boxEtat"]))                ? $_POST["boxEtat"]             : 0;
        $args["boxRangee"]              = (isset($_POST["boxRangee"]))              ? $_POST["boxRangee"]           : "-1";
        $args["boxPositionRangee"]      = (isset($_POST["boxPositionRangee"]))      ? $_POST["boxPositionRangee"]   : 0;

        $args["boxEtage"]               = (isset($_POST["boxEtage"]))               ? $_POST["boxEtage"]            : 0;
        $args["boxSystemeFermeture"]    = (isset($_POST["boxSystemeFermeture"]))    ? $_POST["boxSystemeFermeture"] : "0";
        $args["boxTypeTaille"]          = (isset($_POST["boxTypeTaille"]))          ? $_POST["boxTypeTaille"]       : 0 ;
        $args["boxLargeur"]             = (isset($_POST["boxLargeur"]))             ? $_POST["boxLargeur"]          : 0 ;
        $args["boxProfondeur"]          = (isset($_POST["boxProfondeur"]))          ? $_POST["boxProfondeur"]       : 0 ;
        $args["boxHauteur"]             = (isset($_POST["boxHauteur"]))             ? $_POST["boxHauteur"]          : 0 ;
        $args["boxPorteLargeur"]        = (isset($_POST["boxPorteLargeur"]))        ? $_POST["boxPorteLargeur"]     : 0 ;
        $args["boxPorteHauteur"]        = (isset($_POST["boxPorteHauteur"]))        ? $_POST["boxPorteHauteur"]     : 0 ;
        $args["boxm3"]                  = (isset($_POST["boxm3"]))                  ? $_POST["boxm3"]               : 0 ;
        $args[""]               = (isset($_POST["boxPlan"]))                    ? $_POST["boxPlan"]                 : 0 ;

        $args["boxLibre"]               = (isset($_POST["boxLibre"]))               ? $_POST["boxLibre"]            : "on" ;
        $args["boxReservationAvance"]   = (isset($_POST["boxReservationAvance"]))   ? $_POST["boxReservationAvance"] : "on" ;
        //1 ou 0 selon le cas
        $args["boxLibre"]               = ($args["boxLibre"] == "on");
        $args["boxReservationAvance"]   = ($args["boxReservationAvance"] == "on");

        $args["boxOccupationDate"]      = (isset($_POST["boxOccupationDate"]))      ? $_POST["boxOccupationDate"]   : "";
        $args["boxLiberationDate"]      = (isset($_POST["boxLiberationDate"]))      ? $_POST["boxLiberationDate"]   : "";
        
        $args["boxTTC"]                     = (isset($_POST["boxTTC"]))                     ? $_POST["boxTTC"]      : 0 ;
        $args["boxTVA"]                     = (isset($_POST["boxTVA"]))                     ? $_POST["boxTVA"]      : "20";
        $args["boxPresentationPublique"]    = (isset($_POST["boxPresentationPublique"]))    ? $_POST["boxPresentationPublique"] : "";
        $args["boxRemarquesInternes"]       = (isset($_POST["boxRemarquesInternes"]))       ? $_POST["boxRemarquesInternes"]    : "";
        




        // ------------------------------------------------
        // CREER LE BOX
        // ------------------------------------------------

         $tmpBox = new cBox();
         $retourInsert = $tmpBox->create($args,$leCurrentID);
        

        // $tabRetour['tabFiche']   = $tabFiche;
         $tabRetour['args'] = $args;

        
        if ( is_wp_error($retourInsert) || $retourInsert == -1 )
        {
            $tabRetour['success'] = false;
            $tabRetour['code'] = 'error';
            $tabRetour['erreur'] = 'postNoCreate'. $retourInsert;
            $tabRetour['message'] = '
                <blockquote class="blockquote bq-danger">
                    <p class="bq-title">Erreur</p>
                    <p>
                    Une erreur est survenue,  Essayez à nouveau de valider le formulaire.
                    <br/>Si l\'erreur persiste veuillez contacter le responsable du site.
                    </p>
                </blockquote>
            ';
        }
        else
        {
            $tmpBox = new cBox(["ID" => $retourInsert]);
            if ( 
                isset( $_POST['boxPlan_nonce'], $retourInsert ) 
                && wp_verify_nonce( $_POST['boxPlan_nonce'], 'boxPlan' )
                && current_user_can( 'edit_post', $retourInsert )
            ) 
            {
                // The nonce was valid and the user has the capabilities, it is safe to continue.

                // These files need to be included as dependencies when on the front end.
                require_once( ABSPATH . 'wp-admin/includes/image.php' );
                require_once( ABSPATH . 'wp-admin/includes/file.php' );
                require_once( ABSPATH . 'wp-admin/includes/media.php' );

                // Let WordPress handle the upload.
                // Remember, 'my_image_upload' is the name of our file input in our form above.

                $uploadedfile = $_FILES['boxPlan'];
                $attachment_id = media_handle_upload( 'boxPlan', $retourInsert );
                

                $tabRetour['uploadedfile'] = $uploadedfile;
                
                $tabRetour['attachment_id'] = $attachment_id;
                
                if ( is_wp_error( $attachment_id ) ) 
                {
                    // There was an error uploading the image.
                    $tabRetour['uploadPlan'] = false;
                } else {
                    // The image was uploaded successfully!
                    $tabRetour['uploadPlan'] = true;
                    $tabRetour['wp_get_attachment_url'] = wp_get_attachment_url($attachment_id);

                    $tmpBox->setPlan(wp_get_attachment_url($attachment_id));
                }

            }
            else
            {
                $tabRetour['nonce'] = "error";

            }

            $tabRetour['message'] = '<div class="alert alert-success mt-1 p-2">'.__('Votre demande vient de nous parvenir',"6tem9pcn").'</div>';
        }

    }

    //print_r($tabRetour);

}
?>





<style type="text/css">
    .select-wrapper .form-control 
    { 
        margin-top:0 !important ;padding-top: .22rem;
        padding-bottom: .22rem;
        font-size: .775rem;
        line-height: 1.5;
    }
    .form-control,.form-control,.form-outline .form-control[readonly] , .select-wrapper ,.select-wrapper * 
    {background: white!important;}
    .select-input.form-control[readonly] {
      background: white;
    }
    .form-outline .form-control~.form-label {
        top:1px;
    }
</style>

<?php /*    
    <div class="container-flex">

        <div class="main-back pt-6 pb-3 bb-1">

            <div class="container container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'menu.php' ); ?
                    </div>
                    <div class="col-12 col-lg-9">
*/ ?>                         
                        <div class="row">
                            <div class="col-12 zoneTitreAdmin">
                              <h2 class="h2 "><?php echo $post->post_title; ?></h2>  
                           </div>
                        </div>

                        <div class="row">
<?php
                            // ---------------------------------------------------------------
                            // COLONNE DE GAUCHE
                            // ---------------------------------------------------------------
?>                            
                            <div class="col-md-12 bg-light">

                <div class="row">
                    <div class="col-md-9 ml-0 px-0 b-0">                        
                        
                        <form   id="formBoxAdd" 
                                name="formBoxAdd" 
                                method="post" 
                                action="<?php 
                                    echo get_home_url()."/ajouter-un-box/";
                                    //echo plugins_url()."/6tem9pcn/ajax/box/addBoxValidate.php"; 
                                ?>"  
                                autocomplete="off"
                                enctype="multipart/form-data"
                                 >
                            <div class="modal-body pt-0 pb-0">
                                <div class="row"><div class="col-12" id="formResult"></div></div>
<?php 
                                // ------------------------------------
                                // VALEURS HIDDEN
                                // ------------------------------------
?>                     
                                <input type="hidden" id="boxAddLetsGo"       name="boxAddLetsGo"          value="1">
                                <input type="hidden" id="boxCentre"       name="boxCentre"          value="1">
                                <input type="hidden" id="demandeDateCreation"       name="demandeDateCreation"          value="<?php echo $now_date; ?>">
                                <input type="hidden" id="demandeClientID"           name="demandeClientID"              value="<?php echo $monClientID; ?>">
                                <input type="hidden" id="demandeClientIDRedirectTo" name="demandeClientIDRedirectTo"    value="<?php echo get_home_url(); ?>/mes-boxs/">
                                <input type="hidden" id="demandeClientCentreID"    name="demandeClientCentreID"     value="<?php //echo $leClient->getCentreID(); ?>">
                                
 
                                <div class="row ts-09em  gx-0">
<?php 
                                    // ------------------------------------
                                    // CONTACT INFOS
                                    // ------------------------------------
?>   
                                    <div class="col-12 p-1">
<?php 
                                        // ------------------------------------
                                        // ZONE Nom
                                        // ------------------------------------
?>                                                        
                                        <div class="row g-3"> 
                                            <h3 class="col-12 titleFormulaireAdmin">Informations Générales du Box</h3>

                                            <div class="col-sm-4">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type="text" id="boxNom" name="boxNom" 
                                                            class="form-control mt-0 form-control-sm"  
                                                            value ="<?php if ($duplication) echo $objCopie->getNom()." (copie)" ?>"
                                                    />
                                                    <label class="form-label ts-09em" for="boxNom">Nom du box *</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div data-mdb-input-init class="form-outline mt-0">
                                                    <select data-mdb-select-init  
                                                            id      = "boxCentre" 
                                                            name    = "boxCentre" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                            required 
                                                            >
                                                        <option value="0" disabled  >Localisation (centre) *</option>
<?php
                                                        foreach (cBox::_TAB_CENTRES_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option selected value="<?php echo $key; ?>" 
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- <div class="col-sm-4"></div>
                                            
                                            <div class="col-sm-4">
                                                <div data-mdb-input-init class="form-outline mt-0">
                                                    <input type="text" id="boxNumeroUnique" name="boxNumeroUnique" class="form-control mt-0 form-control-sm"   
                                                            value="<?php //if ($duplication) echo $objCopie->getIDUnique() ; ?>"  />
                                                    <label class="form-label ts-09em" for="boxNumeroUnique">Numéro unique *</label>
                                                </div>
                                            </div> -->
                                            <div class="col-sm-4">
                                                 <select data-mdb-select-init  
                                                            id      = "boxEtat" 
                                                            name    = "boxEtat" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                            required 
                                                            >
                                                        <option value="0" disabled  >Etat du box *</option>
<?php
                                                        foreach (cBox::_TAB_BOX_ETAT_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"  
                                                                <?php if ($duplication)  if ( $objCopie->getEtat() == $key) echo " selected "; ?>
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                            </div>
                                        </div>
                                        <div id="boxIDalreadyExists"></div>
                                    
                                        <div class="row gx-1">
                                            <h3 class="col-12 mt-1 titleFormulaireAdmin">Positionnement du Box</h3>
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline mt-0">
                                                    <select data-mdb-select-init  
                                                            id      = "boxRangee" 
                                                            name    = "boxRangee" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                            required 
                                                            >
                                                        <option value="0" disabled  >Rangée *</option>
<?php
                                                        foreach (cBox::_TAB_RANGEE_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getRangee() == $key) echo " selected "; ?>
                                                                >Rangée <?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline mt-0">
                                                    <select data-mdb-select-init  
                                                            id      = "boxPositionRangee" 
                                                            name    = "boxPositionRangee" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                            required 
                                                            >
                                                        <option value="0" disabled >Position dans la Rangée *</option>
<?php
                                                        foreach (cBox::_TAB_RANGEE_POSITION_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getPositionRangee() == $key) echo " selected "; ?>
                                                                >Position <?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline mt-0">

                                                    <div data-mdb-input-init class="form-outline mt-0">
                                                    <select data-mdb-select-init  
                                                            id      = "boxEtage" 
                                                            name    = "boxEtage" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                            required 
                                                            >
                                                        <option value="0" disabled  >Etage *</option>
<?php
                                                        for ($i=0; $i <5 ; $i++) 
                                                        { 
?>                                                            
                                                             <option value="<?php echo $i; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getEtage() == $i) echo " selected "; ?>
                                                                >Etage <?php echo $i; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>


                                                   <!--  <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch" id="boxEtage" name="boxEtage"    
                                                            value="<?php if ($duplication) if ($objCopie->getEtage()  == "on" ) echo " checked "; ?>"   />
                                                        <label class="form-check-label ts-09em" for="boxEtage" style="width: 95%;">A l'étage ?</label>
                                                    </div> -->
                                                    
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="col">
                                                    <select data-mdb-select-init  id="boxSystemeFermeture" name="boxSystemeFermeture" class="form-outline mt-0 form-control-sm" >
                                                      <option value="-1" disabled  >Système de fermeture *</option>
                                                      <option value="cadenas" data-mdb-icon="https://mdbcdn.b-cdn.net/img/Photos/Avatars/avatar-1.webp" selected>Propre cadenas</option>
                                                      <option value="cle" data-mdb-icon="https://mdbcdn.b-cdn.net/img/Photos/Avatars/avatar-2.webp">Clé</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>  
<?php 
                                        // ------------------------------------
                                        // ZONE Taille
                                        // ------------------------------------

?>                                                                                
                                        <div class="row mt-1 gx-1">   
                                        <hr> 
                                            <h3 class="col-12 mt-1 titleFormulaireAdmin">Dimensions box</h3>
                                            <div class="col-sm-3">
<?php 
                                                // ------------------------------------
                                                // type taille
                                                // ------------------------------------       
                                                $taxCategories = 'dimension';
                                                $tabAllTerms = get_terms(array('taxonomy' => $taxCategories, 'hide_empty' => false , "parent" => 0));
?>                                            
                                                <div class="form-group mt-0 ">   
                                                    <select name="boxTypeTaille" id="boxTypeTaille" class="form-outline mt-0 form-control-sm">
                                                        <option value="0" disabled  data-mdb-icon="https://mdbcdn.b-cdn.net/img/Photos/Avatars/avatar-1.webp"><?php _e("Type de taille *","6tem9conciergerie"); ?></option>
<?php
                                                        if ( !empty($tabAllTerms) && ! is_wp_error( $tabAllTerms ) ) 
                                                        {
                                                            $tabIdTerms = array();
                                                            if ( sizeof($tabAllTerms) > 0 )
                                                            {
                                                                foreach( $tabAllTerms as $category )
                                                                {
                                                                    if (!$category->isOccupe)
                                                                    {
?> 
                                                                        <option value="<?php echo $category->slug; ?>"   
                                                                            <?php if ($duplication)  if ( $objCopie->getDimensionSlug() == $category->slug) echo " selected "; ?>
                                                                            >
                                                                            <?php echo ucfirst(strtolower( $category->name) ); ?>
                                                                        </option>
<?php                                                    
                                                                    }    
                                                                }
                                                            }
                                                        }
?> 
                                                    </select>
                                                </div>
                                            </div>
<?php
/*                                            
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <select data-mdb-select-init  
                                                            id      = "boxLargeur" 
                                                            name    = "boxLargeur" 
                                                            class   = "form-outline mt-0 form-control-sm"
                                                            required >
                                                        <option value="0" disabled selected >Largeur (cm) *</option>
<?php
                                                        foreach (cBox::_TAB_BOX_LARGEUR_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getLargeur() == $key) echo " selected "; ?>
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <select data-mdb-select-init  
                                                            id      = "boxProfondeur" 
                                                            name    = "boxProfondeur" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                            required >
                                                        <option value="0" disabled selected >Profondeur (cm) *</option>
<?php
                                                        foreach (cBox::_TAB_BOX_PROFONDEUR_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getProfondeur() == $key) echo " selected "; ?>
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>                                                    
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <select data-mdb-select-init  
                                                            id      = "boxHauteur" 
                                                            name    = "boxHauteur" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                            required >
                                                        <option value="0" disabled selected >Hauteur (cm) *</option>
<?php
                                                        foreach (cBox::_TAB_BOX_HAUTEUR_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getHauteur() == $key) echo " selected "; ?>
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <select data-mdb-select-init  
                                                            id      = "boxm3" 
                                                            name    = "boxm3" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                            required >
                                                        <option value="0" disabled selected >m<exp>3</exp> déclarés *</option>
<?php
                                                        foreach (cBox::_TAB_BOX_M3_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getM3() == $key) echo " selected "; ?>
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>
                                            </div>

                                            
                                        </div>                                       
<?php 
                                        // ------------------------------------
                                        // ZONE PORTE
                                        // ------------------------------------
?>                                                                                
                                        <div class="row gx-1">   
                                            <h3 class="col-12  mt-1 titleFormulaireAdmin">Dimensions porte</h3>
                                            
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <select data-mdb-select-init  
                                                            id      = "boxPorteLargeur" 
                                                            name    = "boxPorteLargeur" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                             >
                                                        <option value="0" disabled selected >Largeur (cm)</option>
<?php
                                                        foreach (cBox::_TAB_PORTE_LARGEUR_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getPorteLargeur() == $key) echo " selected "; ?>
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <select data-mdb-select-init  
                                                            id      = "boxPorteHauteur" 
                                                            name    = "boxPorteHauteur" 
                                                            class   = "form-outline mt-0 form-control-sm" 
                                                             >
                                                        <option value="0" disabled selected >Hauteur (cm)</option>
<?php
                                                        foreach (cBox::_TAB_PORTE_HAUTEUR_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getPorteHauteur() == $key) echo " selected "; ?>
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                                </div>
                                            </div>   


*/
?>

                                        </div>       
                                     
<?php 
                                        // ------------------------------------
                                        // Occupation
                                        // ------------------------------------
/*
?>                                                                                
                                        <div class="row gx-1">   
                                            <h3 class="col-12 mt-1 titleFormulaireAdmin">Disponibilités</h3>
                                            
                                            <div class="col">                                               
                                                <div class="form-check form-switch">
                                                  <input class="form-check-input" type="checkbox" role="switch" id="boxLibre" name="boxLibre"     
                                                            value="<?php if ($duplication) if ($objCopie->getIsLibre() ) echo " checked "; ?>"  />
                                                  <label class="form-check-label ts-09em" for="boxLibre" style="width: 95%;">Le box est il libre ?</label>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-check form-switch">
                                                  <input class="form-check-input" type="checkbox" role="switch" id="boxReservationAvance" name="boxReservationAvance"
                                                            value="<?php if ($duplication) if ($objCopie->getIsReservableEnAvance() ) echo " checked "; ?>" />
                                                  <label class="form-check-label ts-09em" for="boxReservationAvance" style="width: 95%;">Peut-on le réserver en avance ?</label>
                                                </div>
                                            </div> 
                                            <div class="col">
                                                <div class="form-outline confirm-date-on-select" data-mdb-input-init>
                                                  <input    type="date" 
                                                            id="boxOccupationDate" 
                                                            name="boxOccupationDate" 
                                                            min="2024-01-01"  
                                                            class="form-control  mt-0 form-control-sm form-control-sm" 
                                                            value="<?php if ($duplication) echo $objCopie->getDateOccupation(); ?>" 
                                                            />
                                                  <label for="boxOccupationDate" class="form-label">Date d'occupation</label>
                                                </div>



                                            </div> 
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input    type="date" 
                                                            id="boxLiberationDate" 
                                                            name="boxLiberationDate" 
                                                            min="2024-01-01"  
                                                            class="form-control  mt-0 form-control-sm form-control-sm" 
                                                            value="<?php if ($duplication) echo $objCopie->getDateLiberation(); ?>" 
                                                            />
                                                  <label class="form-label ts-09em" for="boxLiberationDate">Date libération</label>
                                                </div>
                                            </div>                                            

                                            
                                        </div>  
*/
?>
                                    </div>                                    
                                    <div class="col-12  p-1">
<?php 
                                        // ------------------------------------
                                        // TARIFICATION
                                        // ------------------------------------
?>   
                                        <div class="row gx-1">   
                                            <h3 class="col-12 titleFormulaireAdmin">Tarification</h3>
                                            <div class="col-md-3 col-6">
                                                <div data-mdb-input-init class="form-outline bg-light">
                                                    <input type="text" id="boxTTC" name="boxTTC" class="form-control mt-0 form-control-sm" 
                                                            value="<?php if ($duplication) echo $objCopie->getTTC(); ?>" />
                                                    <label class="form-label ts-09em" for="boxTTC">Tarif TTC *</label>

                                                </div>
                                            </div> 
                                            <div class="col-md-3 col-6 p-0 m-0 align-items-start">
                                                <select data-mdb-select-init  
                                                            id      = "boxTVA" 
                                                            name    = "boxTVA" 
                                                            class   = "form-outline bg-light mt-0 form-control-sm" 
                                                            required >
                                                        <option value="0" disabled  >Taux de TVA *</option>
<?php
                                                        foreach (cBox::_TAB_TVA_ as $key => $value) 
                                                        {
?>                                                            
                                                             <option value="<?php echo $key; ?>"   
                                                                <?php if ($duplication)  if ( $objCopie->getTVA() == $key) echo " selected "; ?>
                                                                ><?php echo $value; ?></option>
<?php                                                            
                                                        }
?>                                                        
                                                    </select>
                                            </div> 
                                        </div>  


<?php 
                                        // ------------------------------------
                                        // PLAN
                                        // ------------------------------------
?>
                                        <div class="row gx-1">  
                                        <hr> 
                                            <h3 class="col-12 titleFormulaireAdmin">Plan d'accès</h3>
                                            <div class="mb-1 d-flex justify-content-left">
                                                <img id="selectedImage" src="https://mdbootstrap.com/img/Photos/Others/placeholder.jpg"
                                                alt="example placeholder" style="width: 300px;" />
                                            </div>
                                            <div class="d-flex justify-content-left">
                                                <div data-mdb-ripple-init class="btn btn-amber btn-rounded">
                                                    <label class="form-label  text-white " for="boxPlan">Plan d'accès au box (image)</label>
                                                    <input  type="file" 
                                                            class="form-control  d-none" 
                                                            name="boxPlan" 
                                                            id="boxPlan" 
                                                            data-mdb-accepted-extensions="image/*, .pdf"
                                                            onchange="displaySelectedImage(event, 'selectedImage')"
                                                            />
                                                    <?php wp_nonce_field( 'boxPlan', 'boxPlan_nonce' ); ?>
                                                </div>
                                            </div>
                                        </div>  
<?php 
                                        // ------------------------------------
                                        // IMAGES
                                        // ------------------------------------
?>
                                        <div class="row gx-1 mt-1">   
                                        <hr> 
                                            <h3 class="col-12 titleFormulaireAdmin">Images</h3>
                                            ...A faire...
                                        </div>  
<?php 
                                        // ------------------------------------
                                        // PRESENTATIONS
                                        // ------------------------------------
?>   
                                        <div class="row gx-1">   
                                            <h3 class="col-12 titleFormulaireAdmin"></h3>
                                            <div class="col-md-6 col-12">
                                                <div data-mdb-input-init class="form-outline bg-light">
                                                    <textarea class="form-control  mt-0" id="boxPresentationPublique"  name="boxPresentationPublique" rows="4"
                                                    ><?php if ($duplication) echo $objCopie->getContent(); ?></textarea>
                                                    <label class="form-label ts-09em" for="boxPresentationPublique">Présentation (publique)</label>
                                                </div>
                                            </div> 
                                             <div class="col-md-6 col-12">
                                                <div data-mdb-input-init class="form-outline bg-light">
                                                    <textarea class="form-control mt-0"  id="boxRemarquesInternes" name="boxRemarquesInternes" rows="4" 
                                                    ><?php if ($duplication) echo $objCopie->getRemarques(); ?></textarea>
                                                    <label class="form-label ts-09em" for="boxRemarquesInternes">Remarques (internes)</label>
                                                </div>
                                            </div>

                                        </div>  

                                    </div>

                                </div>

                            </div>
                       
<?php 
                            // ------------------------------------
                            // VALIDATION
                            // ------------------------------------
?>                       
                            <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                            <div class="modal-footer text-xs-center elegant-color py-1"  id="zone_submitAddDemandePRestation">
                                <button id="boxSubmit" 
                                        type="" 
                                        class="btn btn-yellow ml-0 mr-1 toggle-disabled" 
                                        data-mdb-ripple-init
                                        ><?php _e("Valider","conciergerie"); ?></button>
  
                                <!-- <button class="btn btn-white m-0 noshadow" id="dismissAddClient" data-dismiss="modal"><?php _e("Cancel","conciergerie"); ?></button> -->
                            </div>  
                        </form>
                    </div>
                </div>


                            </div>

					            

                        

         
                        </div>
                    </div>
                </div>               

            </div>               
        </div>

    </div>

<script>

    // $("#boxOccupationDate").removeClass("datepickerMDB");
    // $("#boxOccupationDate").addClass("datepickerMDB");
    // $("#boxOccupationDate").removeClass("datepickerMDB");
    // $("#boxOccupationDate").addClass("datepickerMDB");

    // $('.datepickerMDB').pickadate({
    //     monthsFull: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
    //     monthsShort: ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc'],
    //     weekdaysShort: ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'],
    //     weekdaysFull: ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
    //     firstDay: 1,
    //     today: 'aujourd\'hui',
    //     clear: 'effacer',
    //     close: 'fermer',
    //     formatSubmit: 'yyyy-mm-dd',
    //     format: 'dd/mm/yyyy',
    //     selectYears: 100,
    //     //editable: true,

    //     min: new Date(2023,1,1/*1920,1,1*/),
    //     max: new Date(/*new Date().getFullYear()*/2030,12,31)
    // });


    function displaySelectedImage(event, elementId) 
    {
        const selectedImage = document.getElementById(elementId);
        const fileInput = event.target;

        if (fileInput.files && fileInput.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                selectedImage.src = e.target.result;
            };

            reader.readAsDataURL(fileInput.files[0]);
        }
    }

    $('#boxNom').on("change",function(e)
    {
        var titleRenseigneBefore = $('#boxNom').val();
        var titleRenseigne = $.trim(titleRenseigneBefore.replace( /[\s\n\r]+/g, '' ) ); 
        $('#boxNom').val(titleRenseigne); 
        console.log(titleRenseigne);

        //console.log("on va tester le titre " + titleRenseigne);
        $.ajax({
            url: '/wp-content/plugins/6tem9pcn/ajax/box/boxTestIfTitleAlreadyExists.php',
            type: "post",
            data: { titleATester: titleRenseigne },
            beforeSend: function() {
                
            },
            success: function(data) 
            {
                //console.log(data);   
                if (data.success)
                {
                    var alert = $('#boxIDalreadyExists').html('<div class="alert alert-danger mb-2"><h4>Attention !</h4><br>Le nom de Box est déja utilisé (il doit être unique), veuillez en utiliser un autre</div>');
                    $("#reservation-choixBox-submit").prop("disabled", true);
                }
                else
                {
                    var alert = $('#boxIDalreadyExists').html('<div class="alert alert-success mb-2">Ce nom de box est libre</div>');
                    $("#reservation-choixBox-submit").removeAttr('disabled');
                }
            },      
         });

    });



            $("boxNom").on("blur",function () { 
                
                
            }) 
        

</script>


<?php get_footer(); ?>
