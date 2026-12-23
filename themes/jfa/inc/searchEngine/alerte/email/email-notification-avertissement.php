Bonjour,<br />
<p>
	Vous recevez cet e-mail car votre alerte <strong><?php echo stripslashes($alerte->nomAlerte); ?></strong> est active. Pour visualiser <?php echo $typeTexte; ?> cliquez sur <a href="<?php echo $alerte->url; ?>">ce lien</a>.<br />

	L'alerte <strong><?php echo stripslashes($alerte->nomAlerte); ?></strong> est active mais elle <strong>expire le <?php echo $dateFin->format('j F Y'); ?></strong>. Pour prolonger votre alerte jusqu'au <?php echo $dateNouvellefin->format('j F Y'); ?> cliquez sur <a href="<?php echo trailingslashit( get_page_link( get_page_by_path('gestion-des-alertes', OBJECT, 'page')->ID ) ) . '?token=' . $alerte->id . '&action=prolonger'; ?>">ce lien</a>.<br />
	Pour la supprimer, cliquez sur <a href="<?php echo trailingslashit( get_page_link( get_page_by_path('gestion-des-alertes', OBJECT, 'page')->ID ) ) . '?token=' . $alerte->id . '&action=del'; ?>" target="_blank" >ce lien</a>.<br />

	A bientôt.<br />
</p>
<p>
	<?=_SITENAME_?><br /><br />
	<?=_SLOGAN_?><br />
	<?php if (_FACEBOOK_ != '') 	{ ?><a href="<?=_FACEBOOK_?>" target="_blank" class="icons-sm fb-ic mr-0" title="Facebook">Facebook</a>&nbsp;|&nbsp; <?php } ?>
	<?php if (_TWITTER_ != '') 		{ ?><a href="<?=_TWITTER_?>" target="_blank" class="icons-sm tw-ic mr-0" title="Twitter">Twitter</a>&nbsp;|&nbsp; <?php } ?>
	<?php if (_GOOGLEPLUS_ != '') 	{ ?><a href="<?=_GOOGLEPLUS_?>" target="_blank" class="icons-sm gplus-ic mr-0" title="Google Plus">Google +</a>&nbsp;|&nbsp; <?php } ?>
	<?php if (_INSTAGRAM_ != '') 	{ ?><a href="<?=_INSTAGRAM_?>" target="_blank" class="icons-sm ins-ic mr-0" title="Instagram">Instagram</a>&nbsp;|&nbsp; <?php } ?>
	<?php if (_YOUTUBE_ != '') 		{ ?><a href="<?=_YOUTUBE_?>" target="_blank" class="icons-sm yt-ic mr-0" title="Youtube">Youtube</a>  <?php } ?>
<	
</p>