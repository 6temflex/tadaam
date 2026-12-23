<?php 
?>
 <tr>
	 <td valign="top" style="word-break:break-word;word-wrap:break-word;border-collapse:collapse;padding-bottom:20px;padding-left:20px;padding-right:20px">
    	<table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
	    	<tr>
	        	<td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                    Bonjour ,<br /><br />
	        	</td>
          	</tr>
        </table>
        <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
          	<tr>
            	<td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
            		Le client <?php echo $this->_nomClient; ?> vient d'effectuer une demande de résiliation de son box <span style="color:orange"><?php echo $this->_args["leBox"]->getNom(); ?></span>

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
                  La location du Box est prévue jusqu'au <span style="color:orange"><?php echo $this->_args["laReservation"]->getDateProchaineEcheance("d.m.Y");?></span>. 
                </td>
            </tr>
        </table>
    </td>
</tr>
<tr>
    <td valign="top" style="word-break:break-word;word-wrap:break-word;border-collapse:collapse;padding-bottom:20px;padding-left:20px;padding-right:20px">
        
        <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">    <tr>
                <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
<?php
                        $tmpPreuve = $this->_args["laReservation"]->getImagePreuveBoxVide();
                        if ($tmpPreuve == "" || !is_array($tmpPreuve))
                        {
?>
                            Le client n'a pas encore chargé d'image preuve que le Box est vide.
<?php                                    
                        }
                        else
                        {
?>                            
                            Le client a plublié une image pour prover qu'il a vidé le box, 
                            elle est disponible <a href="<?php echo $tmpPreuve["url"]; ?>"> à cette adresse</a> ou ci-dessous.<br>
                            <img src="<?php echo $tmpPreuve["url"]; ?>" width="300">
<?php
                        }
?>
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
