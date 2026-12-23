<?php 
// AU-C02 : manque au moins un document dans l'espace client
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
                    <p>Suite à votre inscription il manque un ou plusieurs documents obligatoire à votre espace client. Voici la liste des documents manquants : </p>
                    <ul>
                        <?php
                            if ( in_array("assurance",  $this->_args["tabManquant"] ) )
                            {
                                echo "<li>Votre document attestant d'une assurance à jour</li>";
                            }
                            if ( in_array("identite",  $this->_args["tabManquant"] ) )
                            {
                                echo "<li>Votre pièce d'identité</li>";
                            }
                            if ( in_array("responsabilité",  $this->_args["tabManquant"] ) )
                            {
                                echo "<li>Votre document attestant d'une responsabilité civile à jour</li>";
                            }


                        ?>
                    </ul>
                    <p> Vous pouvez régulariser la situation en chargeant le(s) document(s) manquant(s) <                    <a href="<?php echo get_home_url(); ?>/espace-client-mes-informations-personnelles/">en vous rendant sur la modification de vos informations personnelles</a>.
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
