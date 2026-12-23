<div class="container-fluid tab-liste">                                     
    <div class="row">
        <div class="col-12 col-lg-6 p-0">
            <form id="formSearchAutocomplete" name="formSearchAutocomplete" >
                <div class="md-form input-group mb-0 bb-1">
                    <span class="input-group-addon"><i class="fa fa-map-marker fa-2x" aria-hidden="true"></i></span>
                    <input placeholder="Chercher une ville, un code postal..." type="search" id="searchPlace" class="form-control">
                    <input type="submit" name="submitFilter" class="hidden">                               
                </div>
            </form>
        </div>
        <div class="col-md-4 hidden-md-down">
            <div class="float-none float-sm-left float-lg-none left-xl-right mb-1">
                    <a id="collapseBtnFiltres" class="btn grey lighten-1 noshadow waves-effect m-0" data-toggle="collapse" href="#collapseSearch" aria-expanded="false" aria-controls="collapseListe">
                        <i class="fa fa-search"></i><span class="ml-1">Filtres</span>
                    </a>                  
                </div> 







<?php
            $activePOI  = $activeAnnonce = $activeBoutique = $activePro = '';
            // if ( is_post_type_archive('pret-jardin') || is_singular('pret-jardin') )
            //     $activeJardin = 'active';

            // if ( is_post_type_archive('annonce-jardinier') || is_singular('annonce-jardinier') )
            //     $activeJardinier = 'active';

            // if ( is_post_type_archive('echange-graines') || is_singular('echange-graines') )
            //     $activeGraines = 'active';

            // if ( is_post_type_archive('accessoire-velo') || is_singular('accessoire-velo') )
            //     $activeAccessoire = 'active';

            // if ( is_post_type_archive(CPT_SortieVelo::fGetSlug()) || is_singular(CPT_SortieVelo::fGetSlug()) )
            //     $activeAccessoire = 'active';

            // if ( is_post_type_archive(CPT_AnnonceEquipement::fGetSlug()) || is_singular(CPT_AnnonceEquipement::fGetSlug()) )
            //     $activeEquipement = 'active';
            
            // if ( is_post_type_archive('professionnel-jardin') || is_singular('professionnel-jardin') || is_tax('corps-metier') )
            //     $activeChouxChoux = 'active';
   
            // if ( is_post_type_archive(CPT_Professionnel::fGetSlug() /*'professionnel-jardin'*/) || is_singular(CPT_Professionnel::fGetSlug() /*'professionnel-jardin'*/) || is_tax('corps-metier') )
            //     $activePro = 'active';

            // if ( is_post_type_archive(CPT_POI::fGetSlug()) || is_singular(CPT_POI::fGetSlug()) )
            //     $activePOI= 'active';   

            // if ( is_post_type_archive(CPT_Annonce::fGetSlug()) || is_singular(CPT_Annonce::fGetSlug()) )
            //     $activeAnnonces= 'active';   

            // if ( is_post_type_archive(CPT_Vitrine::fGetSlug()) || is_singular(CPT_Vitrine::fGetSlug()) )
            //     $activeVitrine= 'active'; 

            //if ( is_post_type_archive(CPT_Revendeur::fGetSlug()) || is_singular(CPT_Revendeur::fGetSlug()) )
            //     $activeVitrine= 'active';   


   
                
?>        
<?php
/*          <div class="row">
                <div class="col-md-3 p-0">
                    <div class="btn-nav btn-jardin <?php echo $activeJardin; ?>">
                        <a id="menuAnnonceJardin" href="<?php echo get_post_type_archive_link('pret-jardin'); ?>" title="Prêt de jardin" class="lienSousMenuAnnonce btn btn-light-green">Les jardins</a>
                    </div>
                </div>
                <div class="col-md-3 p-0">
                    <div class="btn-nav btn-jardinier <?php echo $activeJardinier; ?>">
                       <a id="menuAnnonceJardinier" href="<?php echo get_post_type_archive_link('annonce-jardinier'); ?>" title="Annonce de jardinier" class="lienSousMenuAnnonce btn btn-brown">Les jardiniers</a>
                    </div>
                </div>
                <div class="col-md-3 p-0">
                    <div class="btn-nav btn-graine <?php echo $activeGraines; ?>">
                       <a id="menuAnnonceGraine" href="<?php echo get_post_type_archive_link('echange-graines'); ?>" title="Annonce d'échange de graines et de plantes" class="lienSousMenuAnnonce btn btn-amber">Graines et plantes</a>
                    </div>
                </div>
               <div class="col-md-3 p-0">
                    <div class="btn-nav btn-chouxchoux <?php echo $activeChouxChoux; ?>">
                       <a id="menuFichePro" href="<?php echo get_post_type_archive_link(CPT_Professionnel::fGetSlug() ); ?>" title="Nos Choux-Choux" class="lienSousMenuAnnonce btn btn-cyan">Nos Choux-Choux</a>
                    </div>
                </div>
            </div>
*/?>           


<?php /*            
            <div class="row">
                <div class="col-md-3 p-0">
                    <div class="btn-nav btn-jardin <?php echo $activePOI; ?>">
                        <a id="menuAnnonceJardin" href="<?php echo get_post_type_archive_link('lieu-visite'); ?>" title="Point d'interet" class="lienSousMenuAnnonce btn btn-cyan <?php //light-green?>">IDEES DE BALADE</a>
                    </div>
                </div>

                <div class="col-md-3 p-0">
                    <div class="btn-nav btn-jardinier overlay <?php echo $activePro; ?>">
                       <a id="menuAnnonceJardinier" href="<?php echo get_post_type_archive_link(CPT_Professionnel::fGetSlug()); ?>" title="Professionnels" class="lienSousMenuAnnonce btn btn-deep-orange  ">UNE TABLE, UN LIT</a>
                    </div>
                </div>

               <div class="col-md-3 p-0">
                    <div class="btn-nav btn-chouxchoux <?php echo $activeVitrine; ?>">
                       <a id="menuFichePro" href="<?php echo get_post_type_archive_link(CPT_Vitrine::fGetSlug()); ?>" title="Nos Vitrines" class="lienSousMenuAnnonce btn btn-amber">PRODUITS LOCAUX</a>
                    </div>
                </div>

                <div class="col-md-3 p-0">
                    <div class="btn-nav btn-graine <?php echo $activeAnnonces; ?>">
                       <a id="menuAnnonceGraine" href="<?php echo get_post_type_archive_link(CPT_Annonce::fGetSlug()); ?>" title="Annonces" class="lienSousMenuAnnonce btn btn-yellow">ACTUALITES</a>
                    </div>
                </div>

            </div>            
            
            
*/ ?>  
            <!-- <div class="row">
                <div class="col-md-12 p-0" >
                    <div class="text-right m-1">                        
                        <a href="<?php echo _URL_CONTACT_; ?>" class="lienSousMenuAnnonce brown-text" target="_blank" >+ Suggérer un lieu</a>  
                    </div>
                </div> 
            </div>    --> 
               
        </div>                  
    </div>
</div>