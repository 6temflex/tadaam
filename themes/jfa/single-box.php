<?php 
# ---------------------------------------------------------------
# Protection 
# ---------------------------------------------------------------
include( 'admin/redirection.php' );

include( 'admin/header-admin.php' );


# ---------------------------------------------------------------
# DROITS SELON LES USERS
# ---------------------------------------------------------------
if (!$menu_gerant) 
{
    die("Page indisponible");
}
# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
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
//get_header(); 
  

















setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');


$la_classe = 'CPT_BOX';

$tabOptionsAnnuaire = fGetTabOptionsAnnuaire();

$featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full');
$lObjet = new cBox(["post"=>$post]);

//jsLogs($lObjet);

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

		if ( have_posts() ) : 
            while (have_posts()) : the_post(); 
            	// --------------------------------------------------
				// Keep the initialPost
            	// --------------------------------------------------
            	$initialPost = $post;                   	
?>
				
				<h1></h1>
<?php		
            	//echo '<pre>';print_r($lObjet); echo '</pre>';
?>

<div class="container my-2 bg-light">
  <section class="mb-10 mx-1">
    <div class="row">
<?php
    	// --------------------------------------------------
		// COL DE GAUCHE
    	// --------------------------------------------------        
?>    	
      	<div class="col-xl-4 col-lg-3 col-md-2 pe-lg-4 mb-5 mb-lg-0">

<?php
	    	// --------------------------------------------------
			// GALERIE
	    	// --------------------------------------------------        
?>    	      		
	        <div class="ecommerce-gallery" data-mdb-activation="mouseenter" data-mdb-zoom-effect="true" data-mdb-ecommerce-gallery-init>
	          <div class="row">
	            <div class="col-12 my-3">
	              <div class="lightbox shadow-4-soft rounded-5" data-mdb-lightbox-init>
	                <img
	                  src="<?php echo $lObjet->getDimensionIllustration(); ?>"
	                  alt="Main perfume picture"
	                  class="ecommerce-gallery-main-img active w-100 h-auto"
	                />
	              </div>
	            </div>
	            <div class="col-4">
	              <img
	                src="<?php echo $lObjet->getDimensionIllustration(); ?>"
	                data-mdb-img="<?php echo $lObjet->getDimensionIllustration(); ?>"
	                alt="First perfume picture"
	                class="active w-100 shadow-4-soft rounded-5"
	              />
	            </div>
	            <div class="col-4">
	              <img
	                src="<?php echo $lObjet->getPlan(); ?>"
	                data-mdb-img="<?php echo $lObjet->getPlan(); ?>"
	                alt="Plan"
	                class="w-100 shadow-4-soft rounded-5"
	              />
	            </div>
	            <div class="col-4">
	              <img
	                src="https://mdbootstrap.com/img/Photos/Horizontal/Architecture/4-col/img%20%281%29.jpg"
	                data-mdb-img="https://mdbootstrap.com/img/Photos/Horizontal/Architecture/4-col/img%20%281%29.jpg"
	                alt="Third perfume picture"
	                class="w-100 shadow-4-soft rounded-5"
	              />
	            </div>
	          </div>
	        </div>
	      </div>
<?php
    	// --------------------------------------------------
		// COL DE DROITE
    	// --------------------------------------------------        
?> 	      
      	<div class="col-xl-8 col-lg-9 col-md-10  ps-lg-4">
<?php
	    	// --------------------------------------------------
			// TITRE + ACTIONS
	    	// --------------------------------------------------        
?> 	       		
	        <div class="d-flex justify-content-between align-items-center mt-3 mb-0 pb-0">
		        <h2 class="fw-bold mb-0">
		        	Box <?php echo $lObjet->getNom();  ?>
		        	<?php 
	            		if ($lObjet->getIsLibre()) 
	            		{
	            			echo '<span class="ts-09em ml-2 badge rounded-pill px-2 py-05 badge-success">Est Libre</span>';
	            		}
	            		else
	            		{
	            			echo '<span class="ts-09em ml-2 badge rounded-pill px-2 py-05  badge-warning">Est Occupé</span>';
	            		}
	            	?>
	            	<?php 
	            		if ($lObjet->getIsReservableEnAvance()) 
	            		{
	            			echo '<span class="ts-09em ml-1 badge rounded-pill px-1 py-05 badge-success">Réservable en avance</span>';
	            		}
	            		else
	            		{
	            			echo '<span class="ts-09em ml-1 badge rounded-pill px-1 py-05  badge-warning">Non réservable en avance</span>';
	            		}
	            	?>
		        </h2>
		        <div class="d-flex text-primary ts-12em">

		        	<button class="me-1  btn btn-lg px-05 px-05 py-05 edit-button" 
		          			id = "btnPromoBox"
		          			data-mdb-ripple-init="" 
		          			data-mdb-popconfirm-initialized="true"
		          			data-mdb-tooltip-init title = "Gérer une promotion"

		          			data-id="<?php echo $lObjet->ID(); ?>"
		          			data-name="<?php echo $lObjet->getName(); ?>"		          			
		          			data-promopourcent="<?php echo $lObjet->getPromoPourcent(); ?>"
		          			data-promomontant="<?php echo $lObjet->getPromoMontant(); ?>"
		          			data-ttc="<?php echo $lObjet->getTTC(); ?>"
		          			
		          			data-toggle ="modal" 
							data-target ="#modal-box-promo"
		          			>
		          			<i class="fa-solid fa-dollar-sign"></i>
		          	</button>

		          	<button class="me-1  btn btn-lg px-05 px-05 py-05 edit-button" 
		          			data-mdb-ripple-init="" 
		          			style=""
		          			data-mdb-tooltip-init title = "Modifier le Box"
		          			>
		          			<a href="<?php echo $lObjet->getModifyLink(); ?>"><i class="far fa-edit"></i></a>
		          	</button>
		          	<button class="me-1  btn btn-lg px-05 py-05 px-05  edit-button" 
		          			data-mdb-ripple-init="" 
		          			style=""
		          			data-mdb-tooltip-init title = "Créer une copie du Box"
		          			>
		          			<a href="<?php echo  get_home_url().'/ajouter-un-box?mydup=129Dfsd1&hashid='.$lObjet->ID(); ?>"><i class="fa-light fa-clone"></i></a>
		          	</button>
		          	
		          	<button class="btn btn-lg px-05 py-05 popconfirm-toggle btnRemoveBoxFromClient" 
		          			id = "btnRemoveBoxFromClient-<?php echo $lObjet->ID(); ?>"
		          			data-mdb-ripple-init="" 
		          			data-mdb-popconfirm-initialized="true"
		          			data-mdb-tooltip-init title = "Supprimer ce Box"
		          			data-id="<?php echo $lObjet->ID(); ?>"
		          			data-name="<?php echo $lObjet->getName(); ?>"
		          			>
		          			<i class="far fa-trash-alt"></i>
		          	</button>
		        </div>
	        </div>
<?php
	    	// --------------------------------------------------
			// infos (nom / centre / taille)
	    	// --------------------------------------------------        
?> 	       		
	        <div class="row gx-md-0 text-uppercase mb-1 mt-05">
	          <div class="col-sm-12">
	            <p class="text-muted" href="#!">
	            	<i class="fa-light fa-input-text"
	            		 data-mdb-tooltip-init title="ID Unique"></i> <?php echo $lObjet->getIDUnique(); ?>
	            	<i class="ml-1 fa-light fa-location-dot"
	            		 data-mdb-tooltip-init title="Centre"></i> <?php echo $lObjet->getCentre(); ?>
	            	<i class="ml-1 fa-light fa-box"
	            		 data-mdb-tooltip-init title="Type de Taille"></i> <?php echo $lObjet->getDimensionName(); ?> 
	            	<i class="ml-1 fa-light fa-arrows-maximize text-lowercase"
	            		 data-mdb-tooltip-init title="m3"></i> <?php echo $lObjet->getM3(); 
	            ?> m<exp>3</exp>
	            	<i class="ml-1 fa-light fa-lock"
	            		 data-mdb-tooltip-init title="Fermeture"></i> <?php echo $lObjet->getSystemeFermeture(); ?>
	            	<i class="ml-1 fa-light fa-temperature-half"
	            		 data-mdb-tooltip-init title="Etat"></i> <?php echo $lObjet->getEtat(); ?>

	            </p>
<?php
		    	// --------------------------------------------------
				// TARIF
		    	// --------------------------------------------------        
?> 	       		
	            <hr><h5 class="mt-2 mb-0">
	            	<span class="fw-bold text-warning">€ <?php $classpromo = ($lObjet->getPromo() > 0 ) ?  " text-decoration-line-through text-black-50 " : "";
                                                                printf('<span class="%s">%.2f €</span>'
                                                                            , $classpromo
                                                                            , $lObjet->getTTC() 
                                                                        ); 
                                                                if ($lObjet->getPromo() > 0 ) 
                                                                {
                                                                    echo " ".$lObjet->getPriceWithPromo().' € <span class="ml-05 badge rounded-pill  bg-warning">PROMO</span>';
                                                                } ?> </span>
	            	 
	            	<span class="ts-09em text-lowercase fw-normal text-muted">Tva  <?php echo $lObjet->getTVA(); ?>%</span>
	            </h5>
	          </div>
	        </div>
<?php
	    	// --------------------------------------------------
			// EMPLACEMENT
	    	// --------------------------------------------------        
?> 	       		
	        <div class="d-flex flex-wrap justify-content-between align-items-center my-3 p-1" style="background-color:white">
	          <div class="d-flex justify-content-start align-items-center   mb-xl-0">
	            <div
	              class="
	                d-flex
	                justify-content-center
	                align-items-center
	                rounded-circle
	                bg-info
	                shadow-2-strong
	                me-2
	              "
	              style="width: 40px; height: 40px"
	            >
	              <i class="fa-light text-white fa-line-columns"></i>
	            </div>
	            <p class="mb-0">Rangée <?php echo $lObjet->getRangee(); ?></p>
	          </div>
	          <div class="d-flex justify-content-start align-items-center  mb-xl-0">
	            <div
	              class="
	                d-flex
	                justify-content-center
	                align-items-center
	                rounded-circle
	                bg-info shadow-2-strong
	                me-2
	              "
	              style="width: 40px; height: 40px"
	            >
	              <i class="fa-light text-white fa-crosshairs"></i>
	            </div>
	            <p class="mb-0">Position <?php echo $lObjet->getPositionRangee(); ?></p>
	          </div>
	          <div class="d-flex justify-content-start align-items-center mb-xl-0">
	            <div
	              class="
	                d-flex
	                justify-content-center
	                align-items-center
	                rounded-circle
	                bg-info shadow-2-strong
	                me-2
	              "
	              style="width: 40px; height: 40px"
	            >
	            <i class="fa-light fa-layer-group text-white"></i>
	            </div>
	            <p class="mb-0">Étage : <?php echo $lObjet->getEtage(); ?></p>
	          </div>
	        </div>

<?php
	    	// --------------------------------------------------
			// OCCUPATION
	    	// --------------------------------------------------        
?> 	
			<div class="row">
<?php
		    	// --------------------------------------------------
				// LE client
		    	// --------------------------------------------------        
?> 					
				<div class="col-lg-6 mb-2">
		            <div class="card text-center">
			            <div class="card-header bg-light border-0">
			                <strong>Occupé par</strong>
			            </div>
			            <div class="card-body">			                
			                <h5> 
<?php
			                	$nom = " - ";
			                	$link = "#";
			                	if ($lObjet->_occupantID > 0 )
			                	{
			                		$tmpClient = new cClient ( [ "ID" => $lObjet->_occupantID ] );
			                		$nom = $tmpClient->getPrenomNom();
			                		$link = $tmpClient->getPermalink();
			                	}
			                	echo $nom ; 
?>			                	
			                	<a href="<?php echo $link ; ?>"><i class="ml-1 ts-08em fa-light fa-user"></i></a>

			                </h5>
			                <hr />
			                <div class="d-flex justify-content-between">
			                  <div>
			                    <p class="mb-0"><small>Date d'entrée</small></p>
			                    <p class="mb-1 text-success" style="font-size: .875rem; font-weight: 500;">
			                      <?php echo $lObjet->getDateOccupation(); ?>
			                    </p>
			                  </div>
			                  <div>
			                    <p class="mb-0"><small>Date sortie</small></p>
			                    <p class="mb-1 text-success" style="font-size: .875rem; font-weight: 500;">
			                      <?php echo $lObjet->getDateLiberation(); ?>
			                    </p>
			                  </div>
			                </div>
			            </div>
		            </div>
		         </div>

<?php
		    	// --------------------------------------------------
				// DOCUMENTS
		    	// --------------------------------------------------        
?> 					
				<div class="col-lg-6 mb-2">
		            <div class="card text-center">
			            <div class="card-header bg-light border-0">
			                <strong>Documents</strong>
			            </div>
			            <div class="card-body">			                
			                -
			            </div>
		            </div>
		        </div>
			</div>
<?php
	    	// --------------------------------------------------
			// ACCORDEONS
	    	// --------------------------------------------------        
?> 	
	        <div class="accordion accordion-flush" id="accordionExample">
	          <div class="accordion-item">
	            <h2 class="accordion-header" id="headingOne">
	              <button
	                class="accordion-button"
	                type="button"
	                data-mdb-collapse-init
	                data-mdb-target="#collapseOne"
	                aria-expanded="true"
	                aria-controls="collapseOne"
	              >
	                Description (publique)
	              </button>
	            </h2>
	            <div
	              id="collapseOne"
	              class="accordion-collapse collapse "
	              aria-labelledby="headingOne"
	              data-mdb-parent="#accordionExample"
	            >
	              <div class="accordion-body">
	                <?php echo $lObjet->getContent(); ?>
	              </div>
	            </div>
	          </div>
	          <div class="accordion-item">
	            <h2 class="accordion-header" id="headingTwo">
	              <button
	                class="accordion-button collapsed"
	                type="button"
	                data-mdb-collapse-init
	                data-mdb-target="#collapseTwo"
	                aria-expanded="false"
	                aria-controls="collapseTwo"
	              >
	                Dimensions
	              </button>
	            </h2>
	            <div
	              id="collapseTwo"
	              class="accordion-collapse collapse show"
	              aria-labelledby="headingTwo"
	              data-mdb-parent="#accordionExample"
	            >
	              <div class="accordion-body">
	                <div class="table-responsive">
						<table class="table table-striped table-bordered table-sm ">
						    <thead>
						      <tr>
						        <th scope="col">#</th>
						        <th scope="col">Hauteur</th>
						        <th scope="col">Largeur</th>
						        <th scope="col">Profondeur</th>
						      </tr>
						    </thead>
						    <tbody>
						      <tr>
						        <th scope="row">Box</th>
						        <td><?php echo $lObjet->getHauteur(); ?></td>
						        <td><?php echo $lObjet->getLargeur(); ?></td>
						        <td><?php echo $lObjet->getProfondeur(); ?></td>
						      </tr>
						      <tr>
						        <th scope="row">Porte</th>
						        <td><?php echo $lObjet->getPorteHauteur(); ?></td>
						        <td><?php echo $lObjet->getPorteLargeur(); ?></td>
						        <td>-</td>
						      </tr>
						    </tbody>

						</table>
					</div>
	              </div>
	            </div>
	          </div>
	          <div class="accordion-item">
	            <h2 class="accordion-header" id="headingThree">
	              <button
	                class="accordion-button collapsed"
	                type="button"
	                data-mdb-collapse-init
	                data-mdb-target="#collapseThree"
	                aria-expanded="false"
	                aria-controls="collapseThree"
	              >
	                Remarques (Internes)
	              </button>
	            </h2>
	            <div
	              id="collapseThree"
	              class="accordion-collapse collapse"
	              aria-labelledby="headingThree"
	              data-mdb-parent="#accordionExample"
	            >
	              <div class="accordion-body">
	                <?php echo $lObjet->getRemarques(); ?>
	              </div>
	            </div>
	          </div>
	        </div>
	    </div>

		<div class="col-12">
			<h4>Historique des factures du box</h4>
<?php
			$lObjet->getMyFactures();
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
                        <!-- <th class="align-middle text-center bold">Box</th>                                             -->
                        <th class="align-middle text-center bold">Client</th>
                        <th class="align-middle text-center bold"></th>                                            
                    </tr>
                </thead>
                <tbody> 
<?php
	            foreach ($lObjet->_tabFactures as $key => $uneFactureID ) 
	            {
	                $tmpFact = new cFacture($uneFactureID);
?>                      
	                <tr>
	                    <td class="align-middle text-center"><?php echo $tmpFact->getNumFactureComptable(); ?></td>                                               
	                    <td class="align-middle text-center ts-08em "><?php echo $tmpFact->getDateFacture(); ?></td> 
	                    <td class="align-middle text-center"><?php echo $tmpFact->getStatusBadge(" ts-08em "); ?></td>
	                    <td class="align-middle text-center"><?php echo $tmpFact->getMethodePaiementIcon(" fa-2xl "); ?></td>
	                    <td class="align-middle text-center"><?php echo $tmpFact->getTTC(); ?>€</td>
	                    <!-- <td class="align-middle text-center"><?php echo $tmpFact->getBoxLink(); ?></td> -->
	                    <td class="align-middle text-center"><?php echo $tmpFact->getClientLink(); ?></td>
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

<?php
	    	// --------------------------------------------------
			// OCCUPATION
	    	// --------------------------------------------------        
?> 	



    	</div>
  	</section>
  <!--Section: Design Block-->


</div>


<?php
				

			endwhile;
		endif;





?>


 </div>
  
                    </div> 
                </div>

            </div>
            
        </div>       


<?php 
// echo "<pre>";
// echo $lObjet->custom["dateOccupation"][0];
// print_r($lObjet);
// echo "</pre>";
get_footer(); 

    get_template_part( 'admin/modals/modal', 'box-promo' );

?>	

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


	$("#btnPromoBox").on('click',function()
	{
		var leboxid = $(this).data("id");
		var ttc = $(this).data("ttc");
		var name = $(this).data("name");

		var promopourcent = $(this).data("promopourcent");
		var promomontant = $(this).data("promomontant");

		
		
		$("#leBoxID").val(leboxid);
		$("#lettc").html(ttc);
		$("#lename").html(name);
		$("#promoPourcent").val(promopourcent);
		$("#promoMontant").val(promomontant);

	});


</script>