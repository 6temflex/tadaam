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


	$tabHisto = $LeCLIENT->getInfoHistorique();
	krsort($tabHisto);
	//print_r($tabHisto);

?>
<style type="text/css">
	
@mixin tablet-and-up {
    @media screen and (min-width: 769px) { @content; }
}
@mixin mobile-and-up {
    @media screen and (min-width: 601px) { @content; }
}
@mixin tablet-and-down  {
    @media screen and (max-width: 768px) { @content; }
}
@mixin mobile-only {
    @media screen and (max-width: 600px) { @content; }
}


.container-timeline ul, li{
  list-style: none;
  padding: 0;
}

.container-timeline {
  display: flex;
  justify-content: center;
  align-items: center;
}
.wrapper-timeline{
  background: #f7f7f7;
  padding: 2rem;
  border-radius: 15px;
}
.container-timeline h1{
  font-size: 1rem;
  font-family: sans-serif;
}
.container-timeline .sessions{
  margin-top: 2rem;
  border-radius: 12px;
  position: relative;
}
.container-timeline li{
  padding-bottom: 1.5rem;
  border-left: 1px solid #699F9C;
  position: relative;
  padding-left: 20px;
  margin-left: 10px;
  &:last-child{
    border: 0px;
    padding-bottom: 0;
  }
  &:before{
    content: '';
    width: 20px;
    height: 20px;
    background: #F29E50;
    border: 1px solid #F29E50;
    box-shadow: 3px 3px 0px #fff;
    box-shadow: 3px 3px 0px #fff;
    border-radius: 50%;
    position: absolute;
    left: -10px;
    top: 0px;
  }
}
.container-timeline .time{
  color: #2a2839;
  font-family: 'Poppins', sans-serif;
  font-size: .95rem;
  font-weight: 500;
  @include mobile-and-up{
    font-size: .9rem;
  }
  @include mobile-only{
    margin-bottom: .3rem;
    font-size: 0.85rem;
  }

}
.container-timeline p{
  color: #686868;
    font-family: sans-serif;
  line-height: 1.5;
  margin-top:0.4rem;
  font-size: .8rem;
  @include mobile-only{
    font-size: .9rem;
  }
}
</style>
<div class="container-timeline">
  <div class="wrapper-timeline">
    <h1>Historique du client</h1>
    <ul class="sessions">
<?php
		foreach ($tabHisto as $key => $value) 
		{
      $date =DateTimeImmutable::createFromFormat('U', (string) $key);
            $date->setTimezone(new DateTimeZone('Europe/Paris'));   
			// $date = new DateTimeImmutable();
			// $newDate = $date->setTimestamp($key);

			$formatter = new IntlDateFormatter('fr_FR', IntlDateFormatter::SHORT, IntlDateFormatter::SHORT);
			$formatter->setPattern('d MMMM Y à HH:mm');
?>    	
			<li>
		        <div class="time">Le <?php echo $formatter->format($date) ;?>
		        	<span class="badge badge-historique-client badge-<?php echo $value["source"] ;?> ml-1 mr-05"><?php echo $value["source"] ;?></span>
		        	<span class="badge badge-historique-client badge-<?php echo $value["type"] ;?>"><?php echo $value["type"] ;?></span>
		        </div>
		        <p><?php echo $value["info"] ;?></p>
		     </li>
<?php
		}
?>    	      
    </ul>
  </div>
</div> 