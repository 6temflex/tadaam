<li id="item_<?php echo $idFichePro; ?>" data-idfichepro="<?php echo $idFichePro; ?>">
	<span><input type="checkbox" name="itemParticipant[]" id="particpant_<?php echo $idFichePro; ?>" value="<?php echo $idFichePro; ?>" <?php echo $checkboxDesactived; ?>/></span>
	<span class="ficheProIntitule"><?php echo $titleFichePro; ?></span>
	<span class="infoElement"><?php echo $inscriptionVolontaire; ?></span> 
	<span class="infoElement dateEnvoiEmailParticipant mx-1"><?php if ( isset($envoiEmail) ) echo $envoiEmail; ?></span>
	<i class="fa fa-trash-o suppressionIcon" data-idfichepro="<?php echo $idFichePro; ?>" data-idpost="<?php echo $idPost; ?>" data-txtprompt="<?php printf( 'Le choux-choux <strong><i>%s</i></strong> ne participe plus à l\'événement.', $titleFichePro ); ?>" data-txtpromptstate1="<?php printf( __('Voulez-vous envoyer un e-mail indiquant à <strong><i>%s</i></strong> qu\'il a été supprimé de la liste ?', ''), $titleFichePro ); ?>" data-prompttitle="Retirer un choux-choux ?"></i>
</li>