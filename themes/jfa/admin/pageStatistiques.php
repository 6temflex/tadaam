<?php
/*
Template Name: Espace personnel / Statistiques / Général
*/
# ---------------------------------------------------------------
# Protection 
# ---------------------------------------------------------------
include( 'redirection.php' );
# ---------------------------------------------------------------
# DROITS SELON LES USERS
# ---------------------------------------------------------------
if ( 
           !in_array( 'administrator'   , $userRole) 
        && !in_array( 'editor'          , $userRole) 
        && !in_array( 'superintendant'  , $userRole) 
        && !in_array( 'intendant'       , $userRole) 
    ) 
{
    die(__("Nothing here"));
}
# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );

wp_enqueue_style( 'kanban', get_template_directory_uri() . '/admin/custom/kanban.css', false, '1.1', 'all');
wp_enqueue_script( 'kanban', get_template_directory_uri() . '/admin/custom/kanban.js', array( 'jquery' ), 1.1, true);

setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

?>

<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<link href="<?php echo get_template_directory_uri(); ?>/css/mdb/css/addons/datatables.min.css" rel="stylesheet">
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/css/mdb/js/addons/datatables.min.js"></script>
 -->

<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/2.0.2/js/dataTables.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/dataTables.buttons.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.dataTables.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" src=""></script>

<!-- 
 -->

<link href="https://cdn.datatables.net/2.0.2/css/dataTables.dataTables.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/3.0.1/css/buttons.dataTables.css" rel="stylesheet">

<style type="text/css">
    div.dt-buttons > .dt-button {border:0px solid !important;}
    div.dt-buttons > .dt-button:hover {border:1px solid #ccc !important;}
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
//get_header(); 
include( 'header-admin.php' );  


update_user_meta($userId,"vuePrestations","kanban");

global $post;
// global $tabMesCentres;
// global $menu_membre,$menu_partenaire;

$titlePage = $post->post_title;
// ---------------------------------------------------------------
// ---------------------------------------------------------------
//
// CAS 1 : on est concierge ou admin
//
// ---------------------------------------------------------------
// ---------------------------------------------------------------

if ($menu_superintendant || $menu_intendant) 
{


$whichStat = 0; // CA TOTAL ANNUEL
if (isset($_REQUEST['whichS']) && $_REQUEST['whichS'] >= 0) $whichStat = trim($_REQUEST['whichS']);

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
                                
                                <h3 class="h3-responsive float-center bold"><?php echo $titlePage; ?>
                                </h3>
                            </div>
                        </div>


<?php
// ------------------------------------------------------------
// Recupération de la classe statistiques
// ------------------------------------------------------------

require_once(ABSPATH . '/wp-content/plugins/6tem9pcn/includes/classes/class-statistiques.php');
$laStat = new Class_Statistiques();



?>

                        <div class="row ">
                            <div class="col-md-9 col-12 elegant-color  py-1">
                                <div class="content">
                                    <h3 class="p-1" style="border-radius: 1em 0 1em 0;
background-image: linear-gradient(to right, #EF0503, #2E2E2E, #2E2E2E);
                                              border-radius: 6px;
                                              padding: 3px 6px;color:white"><?php echo $laStat->getTitle($whichStat); ?>
                                                
                                    </h3>
                                    
<?php
                                    set_query_var( 'whichStat'      , $whichStat );   
                                    get_template_part( 'admin/page-templates/statistiques/showStat',$whichStat ); 
?>

                                </div>   
                            </div>


                            <div class="col-md-3 col-12 elegant-color white-text py-1 pl-1">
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
$(document).ready(function () {
    $.noConflict();
  $('#montab').DataTable({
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
                                echo $laStat->getTitle($whichStat);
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
                                echo $laStat->getTitle($whichStat);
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


<?php
}
?>