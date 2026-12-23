<?php 
?>
 <tr>
	 <td valign="top" style="word-break:break-word;word-wrap:break-word;border-collapse:collapse;padding-bottom:20px;padding-left:20px;padding-right:20px">
    	<table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
	    	<tr>
	        	<td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                    Bonjour <?php echo $this->_nomClient; ?>,<br /><br />
	        	</td>
          	</tr>
        </table>
        <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
          	<tr>
            	<td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
            		Votre demande de résiliation du BOX <span style="color:orange"><?php echo $this->_args["leBox"]->getNom(); ?></span> a bien été prise en compte.<br>
                    La location du Box est prévue jusqu'au <span style="color:orange"><?php echo $this->_args["laReservation"]->getDateProchaineEcheance("d.m.Y");?></span>, n'oubliez pas qu'avant de quitter <span style="color:orange">vous devez vider le Box</span> et nous <span style="color:orange">envoyer une photo du Box vide</span> qui vous servira de preuve que le box est vide.<br>
                    Votre résilisation sera validée après réception de cette preuve.
                    <p>Notez qu'à défaut de cette envoi de photo, <span style="color:orange">votre résiliation ne sera pas validée</span> et votre abonnement sera renouvelé automatiquement. Si vous avez la moindre difficulté n'hésitez pas à nous contacter.</p>
            	</td>
          	</tr>
        </table>
    </td>
</tr>
<tr>
    <td valign="top" style="word-break:break-word;word-wrap:break-word;border-collapse:collapse;padding-bottom:20px;padding-left:20px;padding-right:20px">
        
        <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
            
            <tr>
                <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                       Nous vous remercions et vous souhaitons une excellente journ&eacute;e !<br /><br />
                </td>
            </tr>
           <tr>
                <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                        <?php echo get_bloginfo( 'name' ); ?>
                </td>
            </tr>
        </table>
    </td>
</tr>
<tr>
    <td valign="top" style="padding:14.5px 20px 14.5px 20px;border-collapse:collapse">
        <table width="100%" border="0" cellpadding="0" cellspacing="0" style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse">
        	<tr>
          		<td style="border-top-width:1px;border-top-style:solid;border-top-color:#eeeeee;border-collapse:collapse">
          		</td>
        	</tr>
      	</table>
    </td>
</tr>
