<tr>
  <td height="20" valign="top" style="border-collapse:collapse; padding: 5px 10px 5px 10px;">
<p>  	Bonjour,</p>

<p>
	Un internaute a demandé l'envoi d'un mail pour vous contacter via votre fiche sur le site frp2i.<br /><br />
	Les informations transmises sont les suivantes :<br /><br />

	<b>- Votre fiche : </b>  <?php 	echo $leliensimple; 		?> <br />
	<b>- Prénom Nom : </b>  <?php 		echo $_POST['nomprenom']; 	?> <br />
	<b>- Objet du contact :</b>  <?php 	echo $_POST['objContact']; 	?> <br />
	<b>- Code postal :</b>  <?php 		echo $_POST['codepostal']; 	?> <br />
	<b>- Ville :</b>  <?php 			echo $_POST['ville']; 	?> <br />
	<b>- Tel :</b>  <?php 				echo $_POST['telephone']; 	?> <br />
	<b>- Adresse e-mail :</b>  <?php 	echo $_POST['emailContact']; ?> <br />
<?php if ($_POST['messageContact'] != '') ?>	<b>- Message :</b>  <?php echo $_POST['messageContact']; ?> <br />


</p>

<p>A bientôt,
</p>
</td>
</tr>