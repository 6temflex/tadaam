<?php
/*
Template Name: Espace Admin / Factures / Liste
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
//global $monClientID;
//$leClient = new cClient(["ID" => $monClientID ]);

// _---------------------------------------_
// - PROTECTION
// _---------------------------------------_
if (!$menu_gerant && !$menu_comptable) 
{
    die("Page indisponible");
}

# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

?>

<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.js"></script> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<link href="<?php echo get_template_directory_uri(); ?>/css/mdb/css/addons/datatables.min.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/css/mdb/js/addons/datatables.min.js"></script>



<script type="text/javascript" src="https://cdn.datatables.net/2.0.2/js/dataTables.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/dataTables.buttons.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.dataTables.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.html5.min.js"></script> 


<link href="https://cdn.datatables.net/2.0.2/css/dataTables.dataTables.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/3.0.1/css/buttons.dataTables.css" rel="stylesheet"> 





<!-- 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<link href="<?php echo get_template_directory_uri(); ?>/css/mdb/css/addons/datatables.min.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/css/mdb/js/addons/datatables.min.js"></script>
 -->
<style type="text/css">
    div.dt-buttons > .dt-button {border:0px solid !important;}
    div.dt-buttons > .dt-button:hover {border:1px solid #ccc !important;}

    .dt-layout-row {background: white}
</style>








<style>
    tfoot tr th {
  font-weight: bold;
  
}
tfoot tr {

background-image: linear-gradient(to left, #F2F2F2, #efefef, #efefef); border:2px solid #bbb;
  padding: 3px 6px;
}                                    
</style>

<?php 



global $post;
$titlePage = $post->post_title;
// ---------------------------------------------------------------
// ---------------------------------------------------------------
//
// CAS 1 : on est concierge ou admin
//
// ---------------------------------------------------------------
// ---------------------------------------------------------------

if ($menu_gerant || $menu_comptable) 
{


if (get_current_user_id() == 1 && isset($_GET["fID"]) )
{
                // // ------------------------------------------------
                // // GENERER MANUELLEMENT UNE FACTURE
                // // ------------------------------------------------
                // $args = [   "methodePaiement"           => "stripe",//$stripe_payment_method,
                //             "stripePaymentIntentID"     => "pi_3R4RAxGML7w1BSmt0vJgFp9R",
                //             "stripeInvoiceID"           => "in_1R4QDyGML7w1BSmtrdis205A",
                //             "statut"                    => "ok",
                //             "boxID"                     => 470,
                //             "clientID"                  => 694,
                //             "reservationID"             => 695,
                //             "ttc"                       => 168,
                //             "tva"                       => 20,
                //             "dateFacture"                   => "2025-03-19", // date("Y-m-d H:i:s"),
                //             "dateDerniereTentativePaiement" => "2025-03-19", // date("Y-m-d H:i:s"),
                //             "datePaiement"                  => "2025-03-19", // date("Y-m-d H:i:s")
                //         ];

                // // wp_mail("dev@6tem9.com" , "ARGS FACTURE" , implode(" , ",$args) );
                // $tmpFactureID = cFacture::createFacture($args);
                

                // if ($tmpFactureID != false)
                // {
                    if ($_GET["fID"] > 1)
                    {
                        echo "ok";
                        $objFacture = new cFacture($_GET["fID"]);//$tmpFactureID);
                        $objFacture->createPDF();
                    }
                // }

    
}

  

?>
<?php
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
                        <div class="row zoneTitreAdmin ">
                            <div class="col-12">                              
                                
                                <h3 class="float-center bold"><?php echo $titlePage; ?>
                                </h3>
                            </div>
                        </div>


                        <div class="row ">
                            <div class="col-md-12 col-12 elegant-color  py-1">
                                <div class="content bg-light rounded">
<?php
                                    global $wpdb;
                                    $where = "";
                                    $addAnd = false;
                                    if (isset($_POST["monthStart"]) && $_POST["monthStart"] !="" )
                                    {
                                        $where .= " dateFacture >= '".$_POST["monthStart"]."-01'";
                                        $addAnd = true;
                                    }
                                    if (isset($_POST["monthEnd"]) && $_POST["monthEnd"] !="" )
                                    {
                                        if ($addAnd) $where .= " AND ";
                                        $where .= " dateFacture <= '".$_POST["monthEnd"]."-31'";
                                    }

                                    $sql  = "SELECT id FROM ".cFacture::getTableFacture();
                                    if ($where != "")
                                    {
                                        $sql .= "WHERE ".$where;
                                    }
                                    $sql .= " ORDER BY numFacture desc ";
                                    $tmpSQL = $wpdb->get_results( $wpdb->prepare($sql) );

                                    // ----------------------------------------
                                    // FILTRE DE RECHERCHE AVANCE
                                    // ----------------------------------------
?>
                                    <div class="row">
                                        <div class="col-md-6 p-2">
                                            <h3>
                                                Recherche avancée
                                            </h3>
                                            <form   id="advancedSearch"
                                                    name="advancedSearch"
                                                    action="" 
                                                    method="post" >
                                                <div class="row">
                                                    <div class="col">
                                                        <div data-mdb-input-init class="form-outline">    
                                                            <input type="month" name="monthStart" class="form-control m-0" />
                                                        </div>
                                                        <span class="text-muted fst-italic ts-08em">Début</span>

                                                    </div>
                                                    <div class="col">
                                                        <div data-mdb-input-init class="form-outline">
                                                            <input type="month" name="monthEnd" class="form-control m-0" >
                                                        </div>
                                                        <span class="text-muted fst-italic ts-08em">Fin</span>
                                                    </div>
                                                    <div class="col">
                                                        <button id="advancedSearchSubmit" 
                                                            type="" 
                                                            class="btn btn-light" 
                                                            data-mdb-ripple-init
                                                            ><i class="fa-sharp fa-solid fa-magnifying-glass"></i></button>
                                                    </div>
                                                </div> 
                                            </form>
                                        </div>
                                    </div>                                   
<?php
                                    // ----------------------------------------
                                    // TABLEAU RESULTAT
                                    // ----------------------------------------
?>
                                    <div class="table-responsive">
                                            <table id="mesBoxs" class="table table-striped  table-sm  table-hover">
                                        
                                            <thead>
                                                <tr>
                                                    <th class="align-middle text-center bold"></th>
                                                    <th class="align-middle text-center bold">N°Facture</th>
                                                    <th class="align-middle text-center bold">Date Facture</th>
                                                    <th class="align-middle text-center bold">Statut</th>                                            
                                                    <!-- <th class="align-middle text-center bold">Méthode</th>                                             -->
                                                    <th class="align-middle text-center bold">HT</th>
                                                    <th class="align-middle text-center bold">TVA</th>
                                                    <th class="align-middle text-center bold">TTC</th>
                                                    <th class="align-middle text-center bold">Box</th>                                            
                                                    <th class="align-middle text-center bold">Client</th>
                                                    <th class="align-middle text-center bold">Debut</th>
                                                    <th class="align-middle text-center bold">Fin</th>
                                                    <th class="align-middle text-center bold"></th>                                            
                                                    <th class="align-middle text-center bold">Carte</th>                                            
                                                </tr>
                                            </thead>
                                            <tbody> 
<?php
                                        foreach ($tmpSQL as $key => $uneFacture) 
                                        {
                                            $tmpFact = new cFacture($uneFacture->id);


                                            $tmpDateDebutPeriode = $tmpFact->getDateDebutPeriode('d/m/Y');
                                            $tmpDateFinPeriode = $tmpFact->getDateFinPeriode('d/m/Y');
jsLogs($tmpFact);
                                            // if ( $tmpDateDebutPeriode == "" ) $tmpDateDebutPeriode = $laReservation->getDateDebutPeriode("d/m/Y");
                                            // if ( $tmpDateFinPeriode == "" ) $tmpDateDebutPeriode = $laReservation->getDateProchaineEcheance("d/m/Y");
                                           // if ($uneFacture->id == 23) $tmpFact->createPDF();
?>                      
                                            <tr>
                                                <td class="align-middle text-center"><?php echo $tmpFact->ID(); ?></td>
                                                <td class="align-middle text-center" 
                                                            <?php 

                                                                if (get_current_user_id()==1) 
                                                                    { 
                                                                        echo ' data-mdb-tooltip-init title="'.$tmpFact->ID().'"';
                                                                    }
                                                            ?> ><?php echo $tmpFact->getNumFactureComptable(); ?></td>                                               
                                                <td class="align-middle text-center ts-08em "><?php echo $tmpFact->getDateFacture("d.m.Y H:i"); ?></td> 
                                                <td class="align-middle text-center"><?php echo $tmpFact->getStatusBadge(" ts-08em "); ?></td>
                                                
                                                <td class="align-middle text-center"><?php echo $tmpFact->getHT(); ?>€</td>
                                                <td class="align-middle text-center"><?php echo $tmpFact->getTVAMontant(); ?>€</td>
                                                <td class="align-middle text-center"><?php echo $tmpFact->getTTC(); ?>€</td>
                                                <td class="align-middle text-center"><?php echo $tmpFact->getBoxLink(); ?></td>
                                                <td class="align-middle text-center"><?php echo $tmpFact->getClientLink(); ?></td>
                                                <td class="align-middle text-center"><?php echo $tmpDateDebutPeriode; ?></td>
                                                <td class="align-middle text-center"><?php echo $tmpDateFinPeriode; ?></td>
                                                <td class="align-middle text-center">
<?php
                                                    if ($tmpFact->getLink() != "" && $tmpFact->getLink() != "#")
                                                    {
                                                        echo '<a href="'.$tmpFact->getLink().'" target="_blank"><i class="fa-sharp fa-regular fa-file-pdf"></i></a>';
                                                    }
                                                    else echo "-";

                                                    if (get_current_user_id()==1)
                                                    {
?>
                                                        <a href="<?php echo get_home_url()."/toutes-les-factures/?fID=".$tmpFact->ID(); ?>">
                                                            <i class="fa-sharp fa-regular fa-hexagon-plus"></i>
                                                        </a>
<?php                                                        
                                                    }
?>
                                                </td>
                                                <td>
<?php
                                                    echo $tmpFact->getMethodePaiementIcon(" fa-xl mr-1 "); 
                                                    /*
                                                // --------------------------------------------
                                                // RECUPERATION DES INFOS DE LA CB
                                                // --------------------------------------------
                                                require_once $_SERVER['DOCUMENT_ROOT'] . 'wp-content/themes/mysecure/stripe-php/init.php';
                                                $stripe = new \Stripe\StripeClient('STRIPE_SECRET_KEY');

                                                // --------------------------------------------
                                                // PAIEMENT INTENT LIE A LA FACTURE
                                                // --------------------------------------------
                                                try 
                                                {
                                                    $pi = $stripe->paymentIntents->retrieve($tmpFact->getStripePaymentIntentID(), []);
                                                } 
                                                catch (\Stripe\Error\Base $e) 
                                                {
                                                  echo($e->getMessage());
                                                }  

                                                // --------------------------------------------
                                                // INVOICE DE CE PAIEMENT
                                                // --------------------------------------------
                                                if ($pi->invoice != "")
                                                {
                                                    try 
                                                    {
                                                        $inv = $stripe->invoices->retrieve($pi->invoice, []);
                                                    } 
                                                    catch (\Stripe\Error\Base $e) 
                                                    {
                                                        //echo($e->getMessage());
                                                    } 
                                                    // --------------------------------------------
                                                    // CHARGE DE CETTE FACTURE (contient la methode de paiement)
                                                    // --------------------------------------------
                                                    if ($inv->id != "")
                                                    {
                                                        try 
                                                        {
                                                            $charge = $stripe->charges->retrieve($inv->charge, []);
                                                            // --------------------------------------------
                                                            // SI PAIEMENT PAR CARTE - affiche le detail
                                                            // --------------------------------------------
                                                            if ($charge->payment_method_details->type == "card")
                                                            {
                                                                echo '<i class="fa-brands mr-1 fa-xl fa-cc-'.$charge->payment_method_details->card->brand.'"></i>';
                                                                echo '****-'.$charge->payment_method_details->card->last4;
                                                            }
                                                            // --------------------------------------------
                                                            // SINON Juste la methode
                                                            // --------------------------------------------
                                                            else 
                                                            {
                                                                echo $charge->payment_method_details->type;
                                                            }
                                                        } 
                                                        catch (\Stripe\Error\Base $e) 
                                                        {
                                                            echo($e->getMessage());
                                                        } 
                                                    }
                                                }
                                                */

?>                                                    
                                                </td>
                                            </tr>
                    <?php                       
                                        }                   
?>                  

                                            </tbody>
                                        </table>
                                    </div>


                                </div>   
                            </div>


                            <div class="col-md-0 col-12 elegant-color white-text py-1 pl-1">
                                <h4>Requetes pré-enregistrées</h4>

<?php
                                foreach ($laStat->_tabAllStatsInfos as $key => $value) 
                                {
?>                                    
                                    <a  class = "btn btn-light btn-xs mb-1 btn-rounded "
                                        href  = "<?php echo get_home_url()."/les-statistiques/?whichS=".$key; ?>"
                                        >
                                        <?php echo $value["nom"]; ?>
                                    </a> 
<?php
                                }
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
//$(document).ready(function () {
  $.noConflict();

jQuery( document ).ready(function( $ ) {
  let table = $('#mesBoxs').DataTable({
    layout: {
        topEnd: {
            search: {
                placeholder: 'Recherche'
            },
        },
        topStart: {
            buttons: [ {
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-files-o"></i>',
                    titleAttr: 'Copy'
                },
                {
                    extend: 'excelHtml5',
                    title: '<?php 
                                //echo $laStat->getTitle($whichStat);
                                $year       = date("Y");
                                if (isset($_REQUEST['pMonth']) && $_REQUEST['pMonth'] != "" ) 
                                {
                                    $month = $_REQUEST['pMonth'];
                                    printf(" %02d/", $month); 
                                }
                                if (isset($_REQUEST['pYear']) && $_REQUEST['pYear'] != "" ) $year = $_REQUEST['pYear'];
                                echo " ".$year;                                                                
                            ?>' ,
                    text: '<i class="fa-solid fa-file-excel-o fa-lg" style="color: #389a0e;"></i>',
                    titleAttr: 'Excel'
                },
                {
                    extend: 'csvHtml5',
                    text: '<i class="fa-solid fa-file-csv fa-lg" style="color: #389a0e;"></i>',
                    titleAttr: 'CSV'
                },
                {
                    extend: 'pdfHtml5',
                    title: '<?php 
                                //echo $laStat->getTitle($whichStat);
                                $year       = date("Y");
                                if (isset($_REQUEST['pMonth']) && $_REQUEST['pMonth'] != "" ) 
                                {
                                    $month = $_REQUEST['pMonth'];
                                    printf(" %02d/", $month); 
                                }
                                if (isset($_REQUEST['pYear']) && $_REQUEST['pYear'] != "" ) $year = $_REQUEST['pYear'];
                                echo " ".$year;                                                                
                            ?>' ,
                    text: '<i class="fa-solid fa-file-pdf fa-lg" style="color: #cf0707;"></i>',
                    titleAttr: 'PDF',                
                    download: 'open'
                }  , 'colvis']
        }
    },
        
    "ordering": true // false to disable sorting (or any other option)
    , "order": [[1, 'desc']]//2, 'desc'
                    ,   "paging":false
                    ,   "oLanguage": {
                      //"sSearch": "<span>Trouver un produit :</span> _INPUT_" //search
                      "sSearch": "_INPUT_" //search
                    ,"sInfo":           "_START_ &agrave; _END_ sur _TOTAL_",
                        "sInfoEmpty":      "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
                        "sInfoFiltered":   "(filtrage parmis _MAX_ &eacute;l&eacute;ments au total)",       
                      }
        });
   $('.dataTables_length').addClass('bs-select');

            //$('.dataTables_filter').addClass('pull-left');
            $('.dataTables_filter').addClass('p-0 m-0');
            $('.dataTables_filter label,.dataTables_filter label input').addClass('float-right m-0');
  });






</script>


<?php
}
?>