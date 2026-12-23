<script>
		$(document).ready(function(){
		// set up hover panels
		// although this can be done without JavaScript, we've attached these events
		// because it causes the hover to be triggered when the element is tapped on a touch device
		$('.hover').hover(function(){
			$(this).addClass('flip');
		},function(){
			$(this).removeClass('flip');
		});
	});
</script>
<style type="text/css">


.col_fourth { width: 23%; }
.col_fourth{
	position: relative;
	display:inline;
	display: inline-block;
	float: left;
	margin-right: 1%;
	margin-bottom: 10px;
}
.end { margin-right: 0 !important; }


@media (max-width: 543px) {



}


/*-=-=-=-=-=-=-=-=-=-=- */
/* Flip Panel */
/*-=-=-=-=-=-=-=-=-=-=- */

.wrapper{ width: 100%; margin: 0 auto;  background-color: transparent; overflow: hidden;}

.panel {
	margin: 0 auto;
	height: 300px;  
	position: relative;
	-webkit-perspective: 900px;
	-moz-perspective: 900px;
}
@media (max-width: 992px) {.panel {	height: 230px;  } }
@media (max-width: 767px) {.panel {	height: 220px;  } }
@media (max-width: 576px) { .panel {	height: 270px;  } }
@media (max-width: 435px) { .panel {	height: 230px;  } }


.panel .front,
.panel .back {
	text-align: center;
}
	
.panel .front {
	height: inherit;
	position: absolute;
	top: 0;
	z-index: 900;
	text-align: center;
	-webkit-transform: rotateX(0deg) rotateY(0deg);
	   -moz-transform: rotateX(0deg) rotateY(0deg);
	-webkit-transform-style: preserve-3d;
	   -moz-transform-style: preserve-3d;
	-webkit-backface-visibility: hidden;
	   -moz-backface-visibility: hidden;
	-webkit-transition: all .6s ease-in-out;
	   -moz-transition: all .6s ease-in-out;
		-ms-transition: all .6s ease-in-out;
		 -o-transition: all .6s ease-in-out;
			transition: all .6s ease-in-out;
}

.panel .back {
	height: inherit;
	position: absolute;
	top: 0;
	z-index: 1000;
	-webkit-transform: rotateY(-180deg);
	   -moz-transform: rotateY(-180deg);
	-webkit-transform-style: preserve-3d;
	   -moz-transform-style: preserve-3d;
	-webkit-backface-visibility: hidden;
	   -moz-backface-visibility: hidden;
	-webkit-transition: all .6s ease-in-out;
	   -moz-transition: all .6s ease-in-out;
		-ms-transition: all .6s ease-in-out;
		 -o-transition: all .6s ease-in-out;
			transition: all .6s ease-in-out;
}
.panel.flip .front {
	z-index: 900;
	-webkit-transform: rotateY(180deg);
	-moz-transform: rotateY(180deg);
}
.panel.flip .back {
	z-index: 1000;
	-webkit-transform: rotateX(0deg) rotateY(0deg);
	-moz-transform: rotateX(0deg) rotateY(0deg);
}
.box1{
	background-color: transparent;
	width: 100%;
	height: 100%;
	margin: 0 auto;
	padding: 0px;
	border-radius: 10px;
	-moz-border-radius: 10px;
	-webkit-border-radius: 10px;
}
.box2{
	background-color: transparent;
	width: 100%;
	height: 100%;
	margin: 0 auto;
	padding: 0px;
	border-radius: 10px;
	-moz-border-radius: 10px;
	-webkit-border-radius: 10px;
}

</style>



<?php
  $competences = [ 
                      ['Telephonie'			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Telephonie.jpg' , '#']
                    , ['Internet' 			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Internet.jpg' , '#']
                    , ['Depannage' 			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Depannage.jpg' , '#']
                    , ['Services' 			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Services.jpg' , '#']
                    , ['Serveurs' 			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Serveurs.jpg' , '#']
                    , ['Impression' 		, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Impression.jpg' , '#']
                    , ['Dematerialisation' 	, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Dematerialisation.jpg' , '#']
                    , ['Multimedia' 		, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Multimedia.jpg' , '#']
                    , ['Commerce' 			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Commerce.jpg' , '#']
                    , ['Reseaux' 			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Reseaux.jpg' , '#']
                    , ['Securite' 			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Securite.jpg' , '#']
                    , ['Logiciels' 			, 'https://frp2i2.6tem9-dev.com/wp-content/uploads/2019/03/Competence_Logiciels.jpg' , '#']
                ];







	$tabOptionsAnnuaire 		= fGetTabOptionsAnnuaire();
	$title1 					= isset($tabOptionsAnnuaire['title1']) ? stripslashes($tabOptionsAnnuaire['title1']) : "Nos <b>domaines d'intervention</b>";

	$titleH2 = $title1 ;

?>


<div class="pt-4 pb-4  bb-1 ">
		<div class="container">
			<h2 class="display-4 text-center mb-2 wow fadeIn frp2icolor-text"><?php echo $titleH2; ?></h2>
		  	<div class="row">
	            <div class="wrapper">
	            	<div class="row">

<?php
// -------------------------------------------------
                            // General pour récuperer tous les méties
                            // exclude : notamment le bon détour pour prendre soit les vitrines soit les pros
                            // -------------------------------------------------                            
                            $tabArgsTaxonomy = array( 
                                    'taxonomy' => 'competence',
                                    'orderby' => 'term_id',
                                    'hide_empty' => false,
                                    'parent' => 0,
                                    //'exclude'    => $tabIdExclure,//array('426','428','429'),
                                    );

                           $tabTaxonomieDomaine = get_terms( $tabArgsTaxonomy );
                           usort($tabTaxonomieDomaine, function($a, $b)
							{
							    return strcmp($a->name, $b->name);
							});


                                if ( $tabTaxonomieDomaine ) 
                                {
                                    $tabTaxonomieDomaineOptions = fOptionListeCategorie( $tabTaxonomieDomaine, 0, '' ); // Permet de hierarchiser les categories
                                    // n_print( $tabTaxonomieDomaine);
                                    $cpt = $parentCourant = 0;
                                    foreach ( $tabTaxonomieDomaineOptions as $key => $item ) 
                                    {
                                        if ( $item['parent']==0 )
                                        {
                                            

                                            $parentCourant 	= $item['parent'];
                                            $tabCpt      	= get_term_by( 'name', $item['name'], 'competence');
                                            $tabTermMeta    = get_option( 'taxonomy_'.$tabCpt->term_id );


                                            $clic = ($tabTermMeta['image'] != '') 
                                                            ?  '<img src="'.$tabTermMeta['image'].'" class="img-fluid">'
                                                            :  $item['name'] ;
                                                            //print_r($item);
                                                            //echo term_description( $item['termId']);

                                            // echo '<div class="col-md-2">';
                                            //     echo '<p class="lead m-0"><a href="' . $item['termLink'] . '" title="' . $item['name'] . '" data-type="tagTaxonomieDomaine" data-intitule="' . $item['name'] . '" data-valeur="' . $item['termId'] . '">' 
                                            //         //. $item['name'] 
                                            //         . $clic
                                            //         . '</a></p>';
                                            //     echo '<ul>';

                                                

                                            
                                            $cpt++;
                                        
                                      

?>

<div class=" col-lg-3 col-md-4 col-sm-6 col-6  animated <?php echo ($cpt%2 == 0)? 'bounceInLeft' : 'bounceInRight'; ?>  wow " data-wow-delay="0.1s" data-wow-offset="0" data-wow-duration="0.5s">
	                   
	                    <div class="hover panel">
	                      <div class="front">
	                        <div class="box1"> 
	                            <img src="<?php echo $tabTermMeta['image'] ; ?>" class="img-fluid z-depth-3">
	                        </div>
	                      </div>
	                      <div class="back">
	                        <div class="box2">
	                            <div class="view">                                           
	                                   <img src="<?php echo $tabTermMeta['image_arriere'] ; ?>" class="img-fluid z-depth-3">                              
	                              <div class="mask flex-center waves-effect waves-light rgba-stylish-strong">
	                                 <p class="w100 white-text px-1"><a href="<?php echo $item['termLink'] ; ?>" class="white-text"><?php echo fDebutTexte(15,term_description( $item['termId']) ); ?></a>
	                                 	<br><a class="mt-1 btn btn-yellow btn-sm" href="<?php echo $item['termLink'] ; ?>">en savoir plus</a></p>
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
    		</div>
		</div>
	</div>
</div>

