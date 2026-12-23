<?php
/*
Template Name: Espace Client / Factures / Liste
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
global $monClientID ,  $moiClient;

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

<style type="text/css">
    div.dt-buttons > .dt-button {border:0px solid !important;}
    div.dt-buttons > .dt-button:hover {border:1px solid #ccc !important;}

    .dt-layout-row {background: white}
</style>

<style>
    tfoot tr th { font-weight: bold; }
    tfoot tr {
        background-image: linear-gradient(to left, #F2F2F2, #efefef, #efefef); border:2px solid #bbb;
        padding: 3px 6px;
        }                                    
</style>

<?php 



global $post;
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
                                <h3 class="float-center bold"><?php echo "Mes factures";//$titlePage; ?>
                                </h3>
                            </div>
                        </div>

                        <div class="row ">
                            <div class="col-md-9 col-12 bg-white rounded ">
                                <div class="content bg-white rounded p-2">
<?php
                                    global $wpdb;
                                    $sql = "SELECT id FROM ".cFacture::getTableFacture()." WHERE clientID=".$moiClient->ID()." ORDER BY numFacture  desc ";

                                    $tmpSQL = $wpdb->get_results( $wpdb->prepare($sql) );
?>                                    
                                    <div class="table-responsive ">
                                            <table id="mesBoxs" class="table table-striped  table-sm  table-hover">
                                        
                                            <thead>
                                                <tr>
                                                    <th class="align-middle text-center bold">N°Facture</th>
                                                    <th class="align-middle text-center bold">Date Facture</th>
                                                    <th class="align-middle text-center bold">Statut</th>                                            
                                                    <th class="align-middle text-center bold">Méthode</th>                                            
                                                    <th class="align-middle text-center bold">TTC</th>
                                                    <th class="align-middle text-center bold">Box</th>                                            
                                                    <!-- <th class="align-middle text-center bold">Client</th> -->
                                                    <th class="align-middle text-center bold"></th>                                            
                                                </tr>
                                            </thead>
                                            <tbody> 
<?php
                                        foreach ($tmpSQL as $key => $uneFacture) 
                                        {
                                            $tmpFact = new cFacture($uneFacture->id);
                                            $tmpFact->createPDF();
?>                      
                                            <tr>
                                                <td class="align-middle text-center"><?php echo $tmpFact->getNumFactureComptable(); ?></td>                                               
                                                <td class="align-middle text-center ts-08em "><?php echo $tmpFact->getDateFacture(); ?></td> 
                                                <td class="align-middle text-center"><?php echo $tmpFact->getStatusBadge(" ts-08em "); ?></td>
                                                <td class="align-middle text-center">
<?php 
                                                    echo $tmpFact->getMethodePaiementIcon(" fa-2xl "); 
?>    
                                                </td>
                                                <td class="align-middle text-center"><?php echo $tmpFact->getTTC(); ?>€</td>
                                                <td class="align-middle text-center"><?php echo $tmpFact->getBoxName(); ?></td>
                                                <!-- <td class="align-middle text-center"><?php echo $tmpFact->getClientLink(); ?></td> -->
                                                <td class="align-middle text-center">
<?php
                                                    if ($tmpFact->getLink() != "" && $tmpFact->getLink() != "#")
                                                    {
                                                        echo '<a href="'.$tmpFact->getLink().'" target="_blank"><i class="fa-sharp fa-regular fa-file-pdf"></i></a>';
                                                    }
                                                    else echo "-";
                                                    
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


                            <div class="col-md-3 col-12  ">
                                <div class="card mb-1">
                                      <div class="card-body">
                                        <div class="d-flex align-items-center">
                                          <div class="flex-shrink-0">
                                            <div class="p-1 bg-jaune rounded-4">
                                              <i class="fas fa-hand-point-up fa-lg fa-fw"></i>
                                            </div>
                                          </div>
                                          <div class="flex-grow-1 ms-4">
                                            <p class="text-muted mb-0">Prochaine échéance</p>
                                            <h2 class="mb-0">
<?php
                                                $allReservationsID = $moiClient->getAllMyReservations();
                                                $plusProcheEcheance = 0;
                                                foreach ($allReservationsID as $key => $uneResaID) 
                                                {
                                                    $laReservation = new cReservation(["ID" => $uneResaID]);
                                                    $prochaine = $laReservation->getDateProchaineEcheance("Y-m-d");

                                                    if ($plusProcheEcheance == 0)
                                                    {
                                                        $plusProcheEcheance = $prochaine;
                                                    }
                                                    else
                                                    {        
                                                        $d1 = new DateTime($prochaine);
                                                        $d2 = new DateTime($plusProcheEcheance);

                                                        if ($d1 < $d2) 
                                                        {
                                                            $plusProcheEcheance = $prochaine;
                                                        }
                                                    }
                                                }

?>                                                
                                                <span class="text-vert-clair ts-09em" ><?php 
                                                        //echo "ffdsfds".$plusProcheEcheance; die;
                                                        if ($plusProcheEcheance != "" && $plusProcheEcheance != 0)
                                                        {
                                                            $d1 = new DateTime($plusProcheEcheance);
                                                            echo "le ".$d1->format("d.m.Y");
                                                        }
                                                        else echo "-";
                                                        ?></span>
                                            </h2>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

               

                                <div class="card m-0 p-0">
                                  <div class="card-body">
                                    <blockquote class="blockquote blockquote-custom bg-white pt-1">
                                      <p class="mb-0 mt-1 font-italic ts-09em">
                                        Retrouver l'intégralité de vos factures mensuelles. En cas d'expiration de votre moyen de paiement pensez <a href="<?php echo get_home_url(); ?>/client-ajouter-une-carte/" class="text-info">à le mettre à jour ici</a>
                                       ."
                                      </p>
                                      <footer class="blockquote-footer pt-1 mt-2 border-top ts-08em">
                                         <cite title="Source Title">Votre centre MySecureBox</cite>
                                      </footer>
                                    </blockquote>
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
//$(document).ready(function () {
  $.noConflict();
jQuery( document ).ready(function( $ ) {
  $('#mesBoxs').DataTable({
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
    , "order": []//2, 'desc'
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


