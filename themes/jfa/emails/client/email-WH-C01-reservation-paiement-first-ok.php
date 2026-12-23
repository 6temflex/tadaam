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
            		Votre paiement en ligne est confirmé par Stripe, votre réservation vient d'être validée.
                    <br>
                    Voici le détail de votre commande.
            	</td>
          	</tr>
        </table>
    </td>
</tr>
<tr>
    <td valign="top" style="border-collapse:collapse;padding-bottom:20px;padding-left:20px;padding-right:20px">
        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse,font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
            <tr>
                <td style="text-align:left;border-collapse:collapse">
                   Numéro de réservation                   
                </td>
                <td style="text-align:left;border-collapse:collapse">
<?php                   
                    if (isset($this->_args["laReservation"])) echo $this->_args["laReservation"]->ID();
?>               
                </td>
            </tr>
            <tr>
                <td style="text-align:left;border-collapse:collapse">
                   Numéro du box                    
                </td>
                <td style="text-align:left;border-collapse:collapse">
<?php                   
                    if (isset($this->_args["leBox"])) echo $this->_args["leBox"]->getName();
?>               
                </td>
            </tr>

            <tr>
                <td style="text-align:left;border-collapse:collapse">
                   Dimension                   
                </td>
                <td style="text-align:left;border-collapse:collapse">
<?php                   
                    if (isset($this->_args["leBox"])) echo $this->_args["leBox"]->getDimensionName().' (' .$this->_args["leBox"]->getM3().'m<sup>3</sup>)';
?>               
                </td>
            </tr>

            <tr>
                <td style="text-align:left;border-collapse:collapse">
                   Date de début                    
                </td>
                <td style="text-align:left;border-collapse:collapse">
<?php                   
                    if (isset($this->_args["laReservation"])) echo $this->_args["laReservation"]->getDateDebut("d/m/Y");
?>     
                </td>
            </tr>

            <tr>
                <td style="text-align:left;border-collapse:collapse">
                   Durée de réservation initiale                   
                </td>
                <td style="text-align:left;border-collapse:collapse">1 mois</td>
            </tr>
            <tr>
                <td style="text-align:left;border-collapse:collapse">
                   Prochain règlement (automatique)                   
                </td>
                <td style="text-align:left;border-collapse:collapse">
<?php                   
                    if (isset($this->_args["laReservation"])) echo $this->_args["laReservation"]->getDateProchaineEcheance("d/m/Y");
?>     
                </td>
            </tr>


            <tr>
                <td style="text-align:left;border-collapse:collapse">
                   Votre contrat signé                    
                </td>
                <td style="text-align:left;border-collapse:collapse">
                    <a href="<?php echo $this->_args["laReservation"]->getContrat() ; ?>"> le télécharger en cliquant ici</a>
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
                       Pour accéder à votre Box vous pouvez consulter <a href="<?php echo $this->_args["leBox"]->getPlan() ;?>">le plan en cliquant ici (ou sur l'image ci-dessous)<br>
                       <img src="<?php echo $this->_args["leBox"]->getPlan() ;?>" width="200" title="plan d'accès au box" alt="plan d'accès au box"></a>
                       <br /><br />
                </td>
            </tr>
            <tr>
                <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                       Votre facture sera disponible d'ici quelques minutes <a href="<?php echo get_home_url().'/espace-personnel-tableau-de-bord/'; ?>">dans votre espace personnel</a>.<br><br>Nous vous remercions et vous souhaitons une excellente journ&eacute;e !<br /><br />
                </td>
            </tr>
            
           <tr>
                <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                        <?php echo get_bloginfo('name'); ?>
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
