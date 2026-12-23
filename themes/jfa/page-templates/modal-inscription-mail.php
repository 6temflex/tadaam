<?php
// VU MODELE
    $page = get_page_by_path('inscription-modale');
?>  

<div class="modal fade modal-ext" id="modal-inscription-mail" tabindex="-1" role="dialog" aria-labelledby="modal-inscription-mail" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div id="creationCompteModale" class="modal-content">
            <div class="modal-header background-marron">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <p class="modal-title">S'inscrire avec une adresse e-mail</p>
            </div>
            <div class="modal-body">
                <p>Bonjour et bienvenue sur <?=_SITENAME_?> ! Inscrivez-vous pour acc&eacute;der &agrave; nos diff&eacute;rents services.</p>
                <ul id="notificationErrorSubscription" class="notification-error hidden"></ul>
                <?php echo do_shortcode($page->post_content); ?>
            </div>
        </div>

    </div>
</div>