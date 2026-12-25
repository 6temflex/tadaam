<?php
/**
 * Vue 1 — Accueil Public (Landing B2C) fidèle aux maquettes Stitch :
 * - Desktop : screens/01-landing-b2c/AccueilB2C.html
 * - Mobile  : screens/01-landing-b2c-mobile/AccueilB2CMobile.html
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$img_dir = get_template_directory_uri() . '/assets/img/stitch/';
?>
<main class="flex-grow-1">

    <!-- ================================================================= -->
    <!-- HERO SECTION + MINI-WIDGET INTERACTIF "TESTEZ TADAAM EN DIRECT"   -->
    <!-- ================================================================= -->
    <section class="td-gradient-pastel border-bottom" style="border-color: var(--td-outline-variant) !important;">
        <div class="td-blob td-blob-gold" aria-hidden="true"></div>
        <div class="td-blob td-blob-mint" aria-hidden="true"></div>

        <div class="td-container td-section td-relative-z">
            <div class="td-hero-grid">

                <!-- Colonne Gauche : Promesse + Mini-widget -->
                <div class="td-col-6 d-flex flex-column gap-3 gap-md-4">
                    <div class="td-badge td-badge-gold align-self-start">
                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">auto_awesome</span>
                        <span class="d-none d-md-inline">Votre CRM affectif &amp; moteur d'idées cadeaux</span>
                        <span class="d-md-none">CRM affectif &amp; idées cadeaux</span>
                    </div>

                    <h1 class="td-display-lg td-text-balance mb-0">
                        Ne soyez plus jamais à court d'idées cadeaux
                    </h1>

                    <p class="td-body-lg td-text-muted td-text-pretty mb-0 d-none d-md-block" style="max-width: 60ch;">
                        Enregistrez les goûts de vos proches, recevez un rappel avant chaque date clé et trouvez le cadeau parfait en un clic grâce à la magie Giftoom.
                    </p>
                    <p class="td-body-md td-text-muted td-text-pretty mb-0 d-md-none">
                        Enregistrez vos proches, recevez un rappel avant chaque fête et trouvez le cadeau parfait en un tap.
                    </p>

                    <!-- Mini-widget interactif "Testez Giftoom en direct" -->
                    <div class="td-widget-card d-flex flex-column gap-3">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <h2 class="td-title-lg mb-0">Testez Giftoom en direct</h2>
                            <span class="td-label-md td-text-secondary d-none d-md-inline">Sans inscription</span>
                            <span class="td-badge td-badge-mint d-md-none">Gratuit</span>
                        </div>

                        <div class="row g-2 g-md-3">
                            <div class="col-6">
                                <label class="d-flex flex-column gap-1 mb-0">
                                    <span class="td-label-md td-text-navy">Pour qui ?</span>
                                    <select id="widget-relation" class="td-select td-select-soft">
                                        <option value="Conjoint">Mon conjoint (Thomas)</option>
                                        <option value="Maman">Ma maman</option>
                                        <option value="Ami">Un ami proche</option>
                                        <option value="Collègue">Un collègue</option>
                                    </select>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-flex flex-column gap-1 mb-0">
                                    <span class="td-label-md td-text-navy">
                                        <span class="d-none d-md-inline">Âge &amp; Budget</span>
                                        <span class="d-md-none">Budget</span>
                                    </span>
                                    <select id="widget-budget" class="td-select td-select-soft td-tabular">
                                        <option value="34 ans · 30 € – 80 €">34 ans · 30 € – 80 €</option>
                                        <option value="28 ans · 20 € – 50 €">28 ans · 20 € – 50 €</option>
                                        <option value="55 ans · 50 € – 120 €">55 ans · 50 € – 120 €</option>
                                    </select>
                                </label>
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-1">
                            <span class="td-label-md td-text-navy">3 centres d'intérêt</span>
                            <div class="d-flex flex-wrap gap-2" id="widget-tags">
                                <button type="button" class="td-tag-pill is-active" data-widget-tag="vins" aria-pressed="true">
                                    <span class="material-symbols-outlined js-tag-check" aria-hidden="true">check</span>
                                    <span>Vins &amp; Spiritueux</span>
                                </button>
                                <button type="button" class="td-tag-pill is-active" data-widget-tag="artisanat" aria-pressed="true">
                                    <span class="material-symbols-outlined js-tag-check" aria-hidden="true">check</span>
                                    <span>Artisanat</span>
                                </button>
                                <button type="button" class="td-tag-pill is-active" data-widget-tag="design" aria-pressed="true">
                                    <span class="material-symbols-outlined js-tag-check" aria-hidden="true">check</span>
                                    <span>Design &amp; Tech</span>
                                </button>
                                <button type="button" class="td-tag-pill" data-widget-tag="bien-etre" aria-pressed="false">
                                    <span>Bien-être</span>
                                </button>
                            </div>
                        </div>

                        <button id="widget-cta" type="button" class="td-btn td-btn-tadaam td-btn-block js-widget-tadaam-cta">
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">redeem</span>
                            <span>Giftoom ! Voir les idées</span>
                        </button>
                    </div>
                </div>

                <!-- Colonne Droite (Desktop) : Aperçu des 3 recommandations ciblées -->
                <div class="td-col-6 d-none d-md-flex flex-column gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="td-label-lg td-text-navy">Aperçu des recommandations ciblées</span>
                        <span class="td-body-sm td-text-muted">3 matchs instantanés</span>
                    </div>

                    <div class="row g-3">
                        <!-- Carte Cadeau 1 (mise en avant) -->
                        <div class="col-12">
                            <article class="td-card td-card-hover td-gift-featured">
                                <div class="td-gift-media">
                                    <img src="<?php echo esc_url( $img_dir . 'gift_wine_box.jpg' ); ?>" alt="Coffret Dégustation Vignobles de Loire" loading="eager">
                                    <span class="td-badge td-badge-coral td-gift-media-badge">
                                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">local_fire_department</span>
                                        <span>3 Matchs</span>
                                    </span>
                                </div>
                                <div class="p-4 d-flex flex-column justify-content-between gap-2">
                                    <div class="d-flex flex-column gap-1">
                                        <span class="td-label-md td-text-muted">Domaine de la Combe · Artisan</span>
                                        <h3 class="td-title-lg mb-0">Coffret Dégustation 3 Crus de Loire</h3>
                                        <p class="td-body-md td-text-muted mb-0">Sélection biologique en caisse bois gravée avec fiches de dégustation.</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--td-outline-variant) !important;">
                                        <span class="td-title-lg td-text-secondary td-tabular">64 €</span>
                                        <span class="td-badge td-badge-mint">Vins &amp; Artisanat</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- Carte Cadeau 2 -->
                        <div class="col-sm-6">
                            <article class="td-card td-card-hover h-100 d-flex flex-column overflow-hidden">
                                <div class="td-gift-media">
                                    <img src="<?php echo esc_url( $img_dir . 'gift_wireless_speaker.jpg' ); ?>" alt="Enceinte nomade bois de noyer" loading="lazy">
                                    <span class="td-badge td-badge-coral td-gift-media-badge">
                                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">local_fire_department</span>
                                        <span>2 Matchs</span>
                                    </span>
                                </div>
                                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1 gap-2">
                                    <div>
                                        <span class="td-body-sm td-text-muted">Atelier Sonore</span>
                                        <h3 class="td-title-md mb-0">Enceinte Nomade Noyer &amp; Aluminium</h3>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="td-title-md td-text-secondary td-tabular">79 €</span>
                                        <span class="td-badge td-badge-mint">Design &amp; Tech</span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- Carte Cadeau 3 -->
                        <div class="col-sm-6">
                            <article class="td-card td-card-hover h-100 d-flex flex-column overflow-hidden">
                                <div class="td-gift-media">
                                    <img src="<?php echo esc_url( $img_dir . 'gift_leather_journal.jpg' ); ?>" alt="Carnet de voyage cuir camel" loading="lazy">
                                    <span class="td-badge td-badge-gold td-gift-media-badge">
                                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">explore</span>
                                        <span>Découverte</span>
                                    </span>
                                </div>
                                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1 gap-2">
                                    <div>
                                        <span class="td-body-sm td-text-muted">Reliure Saint-Malo</span>
                                        <h3 class="td-title-md mb-0">Carnet de Voyage Cuir Camel &amp; Laiton</h3>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="td-title-md td-text-secondary td-tabular">45 €</span>
                                        <span class="td-badge td-badge-mint">Artisanat</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- CARROUSEL HORIZONTAL TACTILE (Mobile uniquement)                  -->
    <!-- ================================================================= -->
    <section class="d-md-none py-4" style="background-color: var(--td-surface);">
        <div class="px-3 d-flex align-items-center justify-content-between mb-3">
            <h2 class="td-title-lg mb-0">Matchs instantanés</h2>
            <span class="td-label-sm td-text-secondary">Glisser &rarr;</span>
        </div>

        <div class="td-snap-row">
            <article class="td-card td-snap-item overflow-hidden d-flex flex-column">
                <div class="td-gift-media">
                    <img src="<?php echo esc_url( $img_dir . 'gift_wine_box.jpg' ); ?>" alt="Coffret 3 Crus de Loire" loading="lazy">
                    <span class="td-badge td-badge-coral-solid td-gift-media-badge">
                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">local_fire_department</span>
                        <span>3 Matchs</span>
                    </span>
                </div>
                <div class="p-3 d-flex flex-column gap-1">
                    <span class="td-label-sm td-text-muted">Domaine de la Combe</span>
                    <h3 class="td-title-md mb-0">Coffret Dégustation 3 Crus de Loire</h3>
                    <div class="d-flex align-items-center justify-content-between pt-2 mt-1 border-top" style="border-color: var(--td-outline-variant) !important;">
                        <span class="td-title-lg td-text-secondary td-tabular">64 €</span>
                        <span class="td-badge td-badge-mint">Vins</span>
                    </div>
                </div>
            </article>

            <article class="td-card td-snap-item overflow-hidden d-flex flex-column">
                <div class="td-gift-media">
                    <img src="<?php echo esc_url( $img_dir . 'gift_wireless_speaker.jpg' ); ?>" alt="Enceinte Noyer & Aluminium" loading="lazy">
                    <span class="td-badge td-badge-coral td-gift-media-badge">
                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">local_fire_department</span>
                        <span>2 Matchs</span>
                    </span>
                </div>
                <div class="p-3 d-flex flex-column gap-1">
                    <span class="td-label-sm td-text-muted">Atelier Sonore</span>
                    <h3 class="td-title-md mb-0">Enceinte Nomade Noyer &amp; Aluminium</h3>
                    <div class="d-flex align-items-center justify-content-between pt-2 mt-1 border-top" style="border-color: var(--td-outline-variant) !important;">
                        <span class="td-title-lg td-text-secondary td-tabular">79 €</span>
                        <span class="td-badge td-badge-mint">Design</span>
                    </div>
                </div>
            </article>

            <article class="td-card td-snap-item overflow-hidden d-flex flex-column">
                <div class="td-gift-media">
                    <img src="<?php echo esc_url( $img_dir . 'gift_leather_journal.jpg' ); ?>" alt="Carnet de voyage cuir camel" loading="lazy">
                    <span class="td-badge td-badge-gold td-gift-media-badge">
                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">explore</span>
                        <span>Découverte</span>
                    </span>
                </div>
                <div class="p-3 d-flex flex-column gap-1">
                    <span class="td-label-sm td-text-muted">Reliure Saint-Malo</span>
                    <h3 class="td-title-md mb-0">Carnet de Voyage Cuir Camel</h3>
                    <div class="d-flex align-items-center justify-content-between pt-2 mt-1 border-top" style="border-color: var(--td-outline-variant) !important;">
                        <span class="td-title-lg td-text-secondary td-tabular">45 €</span>
                        <span class="td-badge td-badge-mint">Artisanat</span>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- COMMENT ÇA MARCHE EN 3 ÉTAPES                                     -->
    <!-- ================================================================= -->
    <section id="comment-ca-marche" class="bg-white border-top border-bottom td-section" style="border-color: var(--td-outline-variant) !important;">
        <div class="td-container">
            <div class="text-center mx-auto mb-4 mb-md-5" style="max-width: 680px;">
                <h2 class="td-headline-lg mb-2">
                    <span class="d-none d-md-inline">Comment ça marche en 3 étapes</span>
                    <span class="d-md-none">Comment ça marche</span>
                </h2>
                <p class="td-body-lg td-text-muted mb-0 d-none d-md-block">
                    Fini les achats de dernière minute : Giftoom transforme chaque attention en un souvenir mémorable.
                </p>
            </div>

            <!-- Desktop : 3 cartes colorées côte à côte -->
            <div class="row g-4 d-none d-md-flex">
                <div class="col-md-4">
                    <article class="td-step-card td-step-card-mint">
                        <div class="td-step-icon td-step-icon-mint">
                            <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">group_add</span>
                        </div>
                        <h3 class="td-headline-sm mb-0">1. Créez vos proches</h3>
                        <p class="td-body-md td-text-muted mb-0">
                            Notez leurs passions, leur budget idéal et même ce qu'ils n'aiment pas (les anti-tags) en moins d'une minute.
                        </p>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="td-step-card td-step-card-gold">
                        <div class="td-step-icon td-step-icon-gold">
                            <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">notifications_active</span>
                        </div>
                        <h3 class="td-headline-sm mb-0">2. Recevez un rappel avant la date</h3>
                        <p class="td-body-md td-text-muted mb-0">
                            Anniversaires, Noël ou fête des mères : Giftoom vous prévient à J-15 et J-7 avec des idées déjà prêtes.
                        </p>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="td-step-card td-step-card-coral">
                        <div class="td-step-icon td-step-icon-coral">
                            <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">redeem</span>
                        </div>
                        <h3 class="td-headline-sm mb-0">3. Cliquez sur Giftoom &amp; offrez</h3>
                        <p class="td-body-md td-text-muted mb-0">
                            Achetez en direct auprès d'artisans vérifiés ou gardez vos coups de cœur dans votre Boîte à idées.
                        </p>
                    </article>
                </div>
            </div>

            <!-- Mobile : 3 bandeaux compacts empilés -->
            <div class="d-flex d-md-none flex-column gap-2">
                <div class="td-step-compact td-step-card-mint">
                    <div class="td-step-icon td-step-icon-mint">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">group_add</span>
                    </div>
                    <div>
                        <h3 class="td-title-md mb-0">1. Créez vos proches</h3>
                        <p class="td-body-sm td-text-muted mb-0">Goûts, budget et anti-tags en 1 min.</p>
                    </div>
                </div>

                <div class="td-step-compact td-step-card-gold">
                    <div class="td-step-icon td-step-icon-gold">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">notifications_active</span>
                    </div>
                    <div>
                        <h3 class="td-title-md mb-0">2. Recevez un rappel</h3>
                        <p class="td-body-sm td-text-muted mb-0">Alerte à J-15 et J-7 avec idées prêtes.</p>
                    </div>
                </div>

                <div class="td-step-compact td-step-card-coral">
                    <div class="td-step-icon td-step-icon-coral">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">redeem</span>
                    </div>
                    <div>
                        <h3 class="td-title-md mb-0">3. Cliquez sur Giftoom</h3>
                        <p class="td-body-sm td-text-muted mb-0">Achetez en direct ou gardez en favori.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- PÉPITES D'ARTISANS & CRÉATEURS FRANÇAIS (Desktop / Tablette)      -->
    <!-- ================================================================= -->
    <section id="selection-createurs" class="d-none d-md-block border-bottom td-section" style="background-color: rgba(240, 251, 251, 0.72); border-color: var(--td-outline-variant) !important;">
        <div class="td-container">
            <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="td-headline-lg mb-1">Pépites d'artisans &amp; créateurs français</h2>
                    <p class="td-body-lg td-text-muted mb-0">Des pièces singulières sélectionnées pour leur qualité et leur histoire.</p>
                </div>
                <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="td-label-lg td-text-decoration-none d-inline-flex align-items-center gap-1" style="color: var(--td-on-secondary-container); text-decoration: none;">
                    <span>Explorer le catalogue</span>
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <article class="td-card td-card-hover h-100 d-flex flex-column overflow-hidden">
                        <div class="td-gift-media td-gift-media-lg">
                            <img src="<?php echo esc_url( $img_dir . 'gift_ceramic_mug.jpg' ); ?>" alt="Tasse en grès émaillé et porte-filtre" loading="lazy">
                        </div>
                        <div class="p-4 d-flex flex-column justify-content-between flex-grow-1 gap-3">
                            <div>
                                <span class="td-label-md td-text-muted">Atelier L'Écume · La Rochelle</span>
                                <h3 class="td-title-lg mt-1 mb-0">Duo Café Céramique Grès Moucheté</h3>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--td-outline-variant) !important;">
                                <span class="td-title-lg td-text-secondary td-tabular">48 €</span>
                                <span class="td-badge td-badge-mint">Maison &amp; Café</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="td-card td-card-hover h-100 d-flex flex-column overflow-hidden">
                        <div class="td-gift-media td-gift-media-lg">
                            <img src="<?php echo esc_url( $img_dir . 'gift_botanical_candle.jpg' ); ?>" alt="Bougie botanique ambre et eucalyptus" loading="lazy">
                        </div>
                        <div class="p-4 d-flex flex-column justify-content-between flex-grow-1 gap-3">
                            <div>
                                <span class="td-label-md td-text-muted">Maison Herbier · Provence</span>
                                <h3 class="td-title-lg mt-1 mb-0">Bougie Botanique Cèdre &amp; Eucalyptus</h3>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--td-outline-variant) !important;">
                                <span class="td-title-lg td-text-secondary td-tabular">34 €</span>
                                <span class="td-badge td-badge-mint">Bien-être</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="td-card td-card-hover h-100 d-flex flex-column overflow-hidden">
                        <div class="td-gift-media td-gift-media-lg">
                            <img src="<?php echo esc_url( $img_dir . 'gift_gourmet_tea.jpg' ); ?>" alt="Coffret thé matcha cérémonial" loading="lazy">
                        </div>
                        <div class="p-4 d-flex flex-column justify-content-between flex-grow-1 gap-3">
                            <div>
                                <span class="td-label-md td-text-muted">Comptoir Botanique · Lyon</span>
                                <h3 class="td-title-lg mt-1 mb-0">Rituel Matcha Cérémonial &amp; Fouet Bambou</h3>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--td-outline-variant) !important;">
                                <span class="td-title-lg td-text-secondary td-tabular">52 €</span>
                                <span class="td-badge td-badge-mint">Gastronomie</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- BANDEAU DE RÉASSURANCE B2B                                        -->
    <!-- ================================================================= -->
    <section id="devenir-partenaire" class="td-section" style="background-color: var(--td-surface);">
        <div class="td-container">
            <div class="td-b2b-banner">
                <div class="d-flex flex-column gap-2" style="max-width: 680px;">
                    <span class="td-label-md td-text-mint">Espace Partenaires &amp; Artisans</span>
                    <h2 class="td-headline-md text-white mb-0">Vous êtes créateur ou marchand ?</h2>
                    <p class="td-body-lg mb-0" style="color: var(--td-primary-container);">
                        Exposez vos créations uniquement devant des acheteurs dont les proches partagent vos centres d'intérêt, en vente directe ou en affiliation.
                    </p>
                </div>
                <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>" class="td-btn td-btn-gold flex-shrink-0">
                    Découvrir l'offre Partenaire
                </a>
            </div>
        </div>
    </section>

</main>
