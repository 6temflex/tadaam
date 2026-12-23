<?php
$initialpost = $post;

global $wp_query,$menu;
extract( $wp_query->query_vars );
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');


$LeCLIENT = get_query_var('LeCLIENT');
//$customPatient = $LeCLIENT->getCustom();//get_query_var('customPatient');
// ------------------------------------------------------------
// Recupération de ses Factures
// ------------------------------------------------------------

// ------------------------------------------------------------
// NB de ses prestations
// ------------------------------------------------------------

// 	En attente Prestataires	Devis en Préparation	Devis envoyé	Devis accepté	"Prestation
// en cours / a suivre"	Prestation terminée	Prestation refusée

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

    tfoot tr th { font-weight: bold; }
    tfoot tr {
        background-image: linear-gradient(to left, #F2F2F2, #efefef, #efefef); border:2px solid #bbb;
        padding: 3px 6px;
        }
</style>

<?php
			if ( $LeCLIENT->getNbFactures() == 0 )
			{
?>
				<div class="alert" role="alert" data-mdb-color="info" data-mdb-alert-init>
				  	<i class="fas fa-chevron-circle-right me-3"></i>Ce client n'a pas de facture
				</div>
<?php
			}
			else
			{
?>    		
				<table id="mesFactures"  class="table table-striped ts-08em table-sm  table-hover">
	                <thead>
	                    <tr>
	                        <th class="align-middle text-center bold">N°Facture</th>
	                        <th class="align-middle text-center bold">Date Facture</th>
	                        <th class="align-middle text-center bold">Date Paiement</th>
	                        <th class="align-middle text-center bold">Moyen Paiement</th>                                            
	                        <th class="align-middle text-center bold">Montant TTC</th>
                            <th class="align-middle text-center bold">rID</th>                                            
	                        <th class="align-middle text-center bold">Box</th>                                            
	                        <th class="align-middle text-center bold">Statut</th>                                            
	                        <th class="align-middle text-center bold"></th>                                            
	                    </tr>
	                </thead>
	                <tbody> 
<?php
					# -----------------------------------------------
					# - EN COURS
					# -----------------------------------------------
					foreach ($LeCLIENT->_tabFactures as $key => $uneFactID) 
					{   
						$tmpFact = new cFacture($uneFactID);
?>    					
		            	<tr>
		            		<td class="align-middle text-center"><?php echo $tmpFact->getNumFactureComptable(); ?></td>                                               
		                    <td class="align-middle text-center ts-08em "><?php echo $tmpFact->getDateFacture(); ?></td> 
		            		<td class="align-middle text-center"><?php echo $tmpFact->getDatePaiement(); ?></td>
		            		<td class="align-middle text-center"><?php echo $tmpFact->getMethodePaiementIcon(" fa-2xl "); ?></td>
		            		<td class="align-middle text-center"><?php echo $tmpFact->getTTC(); ?>€</td>
                            <td class="align-middle text-center"><?php echo $tmpFact->getReservationID(); ?></td>
		            		<td class="align-middle text-center"><?php echo $tmpFact->getBoxLink(); ?></td>
		            		<td class="align-middle text-center"><?php echo $tmpFact->getStatusBadge(" ts-08em "); ?></td>
		            			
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
<?php
			}
?>            
    	


<script>
//$(document).ready(function () {
  $.noConflict();
jQuery( document ).ready(function( $ ) {
  $('#mesFactures').DataTable({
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