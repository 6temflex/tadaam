<tr>
   <td valign="top" style="word-break:break-word;word-wrap:break-word;border-collapse:collapse;padding-bottom:20px;padding-left:20px;padding-right:20px">
      <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
        <tr>
            <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
              Bonjour <?php echo UnClientCentre::_static_getNomFromTitle($lePatient->post_title); ?>,<br /><br />
            </td>
            </tr>
        </table>
        <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
            <tr>
              <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                Nous vous rappelons votre rendez-vous avec votre diététicienne le <?php echo date('d/m/Y à H:i', $customRdv['rdvTimestamp'][0]); ?>.<br />
                En cas d'annulation, merci de bien vouloir nous contacter au <?php echo $customCentre['tel'][0]; ?>.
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
                  Tr&egrave;s bonne journ&eacute;e.<br /><br />
                </td>
            </tr>
        </table>
        <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
            <tr>
                <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                  A bientôt<br /><br />
                </td>
            </tr>
        </table>
        <table style="border-spacing:0;mso-table-lspace:0;mso-table-rspace:0;border-collapse:collapse" width="100%" cellpadding="0">
            <tr>
                <td style="word-break:break-word;word-wrap:break-word;text-align:left;border-collapse:collapse;color:#000000;font-family:'Trebuchet MS','Lucida Grande','Lucida Sans Unicode','Lucida Sans',Tahoma,sans-serif;font-size:14px;line-height:22.4px">
                        <?=$nomCentre?><br>
                        <?php echo $customCentre['rue'][0].' '.$customCentre['codepostal'][0].' '.$customCentre['ville'][0]; ?><br>
                        <?php echo $customCentre['tel'][0]; ?>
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
<?php
                $tabTest = [ "email" , $customRdv['rdvPatient'][0] , $customPatient['email'][0] ];
                $encrypted = fSimpleCrypt( implode(' - ',$tabTest) , 'e' );

?>                
                <span style="font-size:9px">Si vous ne souhaitez plus recevoir nos emails vous pouvez <a href="<?php echo get_home_url(); ?>/desinscription-aux-envois-de-mail-sms?cleanID=<?php echo $encrypted; ?>" >retirer votre email de la liste</a></span>
              </td>
          </tr>
        </table>
    </td>
</tr>