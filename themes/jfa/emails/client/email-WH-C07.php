<?php 

// POUR CLIENT : LE BOX EST CENSE ETRE LIBERé MAIS lA PHOTO N'A PAS ETE ENVOYER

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
            		Votre Box <b><?php echo $this->_args["boxName"]; ?></b> est censé être libéré le <b><?php echo $this->_args["laReservation"]->getDateLiberation("d.m.Y"); ?> cependant vous n'avez pas fourni de photo preuve que le box a été vidé.</b>.
                    <br>
                     Veuillez utiliser <a href="<?php echo get_home_url().'/espace-client-resiliation-dun-box/?rID=' . $this->_args["laReservation"]->ID() ; ?>">la page de résiliation ici pour nous envoyer l'image du box vidé.
                </td>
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
        </table>
        <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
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
