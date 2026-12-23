Bonjour,<br />
<p>
<?php 
	$name = $prenom.' '.$nom;
?>

Un internaute nommé <?php echo $name.' ('.$email.')'; ?> vous a envoyé un message via le formulaire de contact.<br /><br />
<?php
if ( $typePage == 'contact' && $objet != '' )
{
?>
	Objet : <?php echo $objet; ?><br /><br />
<?php	
}
?>
<?php
if ( $typePage == 'contact' && $phone != '' )
{
?>
	Téléphone : <?php echo $phone; ?><br /><br />
<?php	
}
?>
"<?php echo stripslashes($message); ?>"<br /><br />




A très bientôt !
</p>
