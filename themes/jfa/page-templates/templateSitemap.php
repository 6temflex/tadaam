<?php
// VU MODELE
?>
<p style="text-align: center;">Vous recherchez...</p>

<section id="sitemap" class="wow fadeIn" data-wow-delay="0.2s">
    <div class="row">
<?php /*        <div class="col-12 col-sm-6 col-md-4">

            <div class="mb-2">
                <h2><?=_SITENAME_?></h2>
                <ul class="m-0">
                    <li><a href="<?php echo get_home_url(); ?>/a-propos/">A propos</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/contactez-nous/">Nous contacter</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/mentions-legales/">Mentions l&eacute;gales</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/donnees-personnelles/">Donn&eacute;es personnelles</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/conditions-generales-utilisation/">Conditions G&eacute;n&eacute;rales d'Utilisation</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/conditions-generales-de-vente/">Conditions G&eacute;n&eacute;rales de Vente de la boutique</a></li>
                    <!-- <li><a href="<?php echo get_home_url(); ?>/conditions-de-livraison/">Conditions de livraison de la boutique</a></li> -->
                </ul>                   
            </div>  


        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <div class="mb-2">
                <h2><?php echo CPT_POI::fGetLibelle(); ?></h2>
                <ul class="m-0">
                    <li><a href="<?php echo get_post_type_archive_link(CPT_Professionnel::fGetSlug() ); ?>">D&eacute;couvrez une balade</a></li>
                    <!-- <li><a href="<?php echo get_post_type_archive_link('product'); ?>">La boutique du <?php echo _DOMAINE_ACTIVITE_; ?></a></li> -->
                   <!--  <li><a href="<?php echo get_home_url(); ?>/qui-sont-les-choux-choux/">Qu&rsquo;est-ce qu&rsquo;un <?php echo PCN6tem9_CPT_ProfessionnelJardin::fGetLibelle(); ?> ?</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/devenir-choux-choux-2/">Devenir <?php echo CPT_POI::fGetLibelle(); ?></a></li>
                </ul>
            </div> -->


            <div class="mb-2">
                <h2>Le partage de jardin</h2>
                <ul class="m-0">
                    <li><a href="<?php echo get_home_url(); ?>/preter-son-jardin/">Pr&ecirc;ter son jardin et partager les r&eacute;coltes</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/conseils-partage-jardin-reussi/">Bien r&eacute;ussir l'&eacute;change</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/temoignages/">Lire les t&eacute;moignages</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/livre-dor/">Le livre d&rsquo;or <?=_SITENAME_?></a></li>
                    <li><a href="<?php echo get_home_url(); ?>/dossier-presse/reportages/">Le dossier Presse</a></li>
                </ul>
            </div>                          

            <div class="mb-2">
                <h2>Blog et articles</h2>
                <ul class="m-0">
                    <li><a href="<?php echo get_post_type_archive_link('blog'); ?>">Tous les articles du blog</a></li>
                    <li><a href="<?php echo get_term_link('conseils-potager-jardin', 'categorie-blog'); ?>">Conseils sur le potager et le jardin</a></li>
                    <li><a href="<?php echo get_term_link('autour-potager', 'categorie-blog'); ?>">Autour du potager</a></li>
                    <li><a href="<?php echo get_term_link('agir-environnement', 'categorie-blog'); ?>">Agir pour la nature et l&rsquo;environnement</a></li>
                    <li><a href="<?php echo get_term_link('divers', 'categorie-blog'); ?>">Sujets divers</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/fiches-pratiques/">Fiches pratiques jardin</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/dictionnaire-du-jardin/">Dico du jardin</a></li>
                </ul>
            </div>

        </div>
 <?php /*
        <div class="col-12 col-sm-6 col-md-4">

            <div class="mb-2">
                <h2>Consulter les annonces</h2>
                <ul class="m-0 mb-1">
                    <li><a href="<?php echo get_post_type_archive_link('pret-jardin'); ?>">Les jardins disponibles</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('annonce-jardinier'); ?>">Les jardiniers en recherche de jardin</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('echange-graines'); ?>">Les &eacute;changes de graines et de plantes</a></li>                

                </ul>
            </div>
            
            <div class="mb-2">
                <h2>D&eacute;poser une annonce</h2>
                <ul class="m-0">
                    <li><a href="<?php echo get_home_url(); ?>/inscription/">Inscription</a> / <a href="<?php echo get_home_url(); ?>/espace-personnel-connexion/">Connexion</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/ajout-annonce-proposition-jardin/">Proposer son jardin</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/ajout-annonce-recherche-jardin/">Rechercher un jardin</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/ajout-annonce-echange-graines/">Echanger des graines et des plantes</a></li>
                </ul>
            </div>

            <div class="mb-2">
                <h2>Les &eacute;v&eacute;nements jardin</h2>
                <ul class="m-0">
                    <li><a href="<?php echo get_post_type_archive_link('evenements-jardin'); ?>">Voir les &eacute;v&eacute;nements pr&egrave;s de chez vous</a></li>
                    <li><a href="<?php echo get_home_url(); ?>/proposer-un-evenement/">Proposer un &eacute;v&eacute;nement</a></li>
                </ul>                   
            </div>          

        </div>
*/?>
    </div>

</section>