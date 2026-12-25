<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : FICHE CADEAU CONTEXTUELLE (Vue 08 / 08b Stitch)
// =    (Shortcode [fiche_cadeau] + AJAX mc_sauvegarder_idee)
// =
// ==========================================================

class cViewFicheCadeau
{
    public function __construct()
    {
        add_shortcode( 'fiche_cadeau', [ $this, 'renderPage' ] );
        add_action( 'wp_ajax_mc_sauvegarder_idee', [ $this, 'handleSauvegarderIdee' ] );
    }

    public function renderPage() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Veuillez vous connecter.</div>';
        }

        $produit_id = isset( $_GET['produit_id'] ) ? intval( $_GET['produit_id'] ) : 0;
        $proche_id  = isset( $_GET['proche_id'] ) ? intval( $_GET['proche_id'] ) : 0;

        $post_produit = get_post( $produit_id );
        $post_proche  = get_post( $proche_id );

        if ( ! $post_produit || $post_produit->post_type !== 'produit' || $post_produit->post_status !== 'publish' ) {
            return '<div class="td-notice is-error">Ce produit n\'est plus disponible.</div>';
        }

        if ( ! $post_proche || $post_proche->post_type !== 'proche' || (int) $post_proche->post_author !== get_current_user_id() ) {
            return '<div class="td-notice is-error">Accès au profil refusé.</div>';
        }

        $oProduit      = new cProduit( [ 'ID' => $produit_id ] );
        $oProche       = new cProche( [ 'ID' => $proche_id ] );

        // Compteur de vues ciblées (excluant l'auteur du produit)
        if ( (int) $post_produit->post_author !== get_current_user_id() ) {
            $currentVues = max( 0, (int) get_post_meta( $produit_id, '_td_vues', true ) );
            update_post_meta( $produit_id, '_td_vues', $currentVues + 1 );
        }
        $prenom        = $oProche->getPrenom();
        $shortlist     = $oProche->getIdeesSauvegardees();
        $is_saved      = in_array( $produit_id, $shortlist, true );
        $thumbnail_url = get_the_post_thumbnail_url( $produit_id, 'large' );

        // Boutique partenaire
        $proId    = $oProduit->getProID() > 0 ? $oProduit->getProID() : (int) $post_produit->post_author;
        $shopName = 'Boutique partenaire';
        if ( $proId > 0 && class_exists( 'cPartenairePro' ) ) {
            $oPro = new cPartenairePro( [ 'ID' => $proId ] );
            if ( $oPro->getCompanyName() !== '' ) {
                $shopName = $oPro->getCompanyName();
            } else {
                $ud = get_userdata( $proId );
                if ( $ud && $ud->display_name !== '' ) {
                    $shopName = $ud->display_name;
                }
            }
        }

        // Correspondance réelle
        $matchingTags = cMatchingEngine::getMatchingTags( $oProche, $oProduit );
        $matchCount   = count( $matchingTags );
        $budget       = cMatchingEngine::getEffectiveBudget( $oProche );
        $ageMin       = $oProduit->getAgeMin();
        $ageMax       = $oProduit->getAgeMax();
        $ageRangeText = $ageMin . ' – ' . ( $ageMax >= 99 ? '99+' : $ageMax ) . ' ans';
        $tags         = $oProduit->getTagsInteret();
        $type_vente   = $oProduit->getTypeVente();
        $url_sortie   = $oProduit->getUrlAffiliation();

        // Construction texte dynamique "Pourquoi ce cadeau est fait pour [Prénom] ?"
        $whyParts = [];
        if ( $matchCount > 0 ) {
            $tagNames   = array_map( fn( $t ) => '<strong>' . esc_html( $t->name ) . '</strong>', array_slice( $matchingTags, 0, 3 ) );
            $whyParts[] = 'Correspond à ' . ( count( $tagNames ) > 1 ? 'ses passions ' : 'sa passion ' ) . implode( ', ', $tagNames );
        } else {
            $whyParts[] = 'Une inspiration découverte sélectionnée hors de ses tags habituels';
        }
        $whyParts[] = 'respecte le budget (' . (int) $budget['min'] . ' € – ' . (int) $budget['max'] . ' €)';
        $whyParts[] = "s'adapte à la tranche d'âge (" . esc_html( $ageRangeText ) . ')';
        $whySentence = implode( ', ', $whyParts ) . '. Aucun anti-tag détecté.';

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4" style="padding-bottom: 56px;">
            <input type="hidden" id="pd_produit_id" value="<?php echo esc_attr( $produit_id ); ?>">
            <input type="hidden" id="pd_proche_id" value="<?php echo esc_attr( $proche_id ); ?>">
            <input type="hidden" id="pd_proche_prenom" value="<?php echo esc_attr( $prenom ); ?>">
            <input type="hidden" id="pd_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_save_idea_action' ) ); ?>">

            <!-- Fil d'Ariane contextuel -->
            <nav aria-label="Fil d'Ariane" class="td-page-banner td-page-banner-mint py-2 px-3">
                <a href="<?php echo esc_url( home_url( '/tadaam-resultats/?proche_id=' . $proche_id ) ); ?>" class="d-inline-flex align-items-center gap-2 td-label-lg td-text-primary text-decoration-none">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">arrow_back</span>
                    <span>Retour aux recommandations pour <?php echo esc_html( $prenom ); ?></span>
                </a>
            </nav>

            <!-- Layout 2 colonnes e-commerce premium -->
            <div class="td-pdp-card td-card-top-coral">
                <div class="row g-4 align-items-start">

                    <!-- Gauche : Photo produit -->
                    <div class="col-12 col-lg-6">
                        <div class="td-pdp-media">
                            <?php if ( $thumbnail_url ) : ?>
                                <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $oProduit->getTitre() ); ?>">
                            <?php else : ?>
                                <div class="d-flex align-items-center justify-content-center h-100 td-text-muted">
                                    <span class="material-symbols-outlined" style="font-size: 64px;" aria-hidden="true">redeem</span>
                                </div>
                            <?php endif; ?>

                            <?php if ( $matchCount > 0 ) : ?>
                                <span class="td-match-pill td-match-pill-strong" style="padding: 6px 14px; font-size: 13px;">
                                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">local_fire_department</span>
                                    <span><?php echo esc_html( $matchCount ); ?> Match<?php echo $matchCount > 1 ? 's' : ''; ?> pour <?php echo esc_html( $prenom ); ?></span>
                                </span>
                            <?php else : ?>
                                <span class="td-match-pill td-match-pill-discovery" style="padding: 6px 14px; font-size: 13px;">
                                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">explore</span>
                                    <span>Découverte pour <?php echo esc_html( $prenom ); ?></span>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Droite : Détails & Actions -->
                    <div class="col-12 col-lg-6 d-flex flex-column gap-3">
                        <div class="d-flex flex-column gap-2">
                            <div class="td-badge td-badge-primary align-self-start d-inline-flex align-items-center gap-1">
                                <span class="material-symbols-outlined td-text-secondary" style="font-size: 16px;" aria-hidden="true">verified</span>
                                <span><?php echo esc_html( $shopName ); ?> · Artisan vérifié</span>
                            </div>

                            <h1 class="td-headline-lg mb-0"><?php echo esc_html( $oProduit->getTitre() ); ?></h1>

                            <div class="d-flex flex-wrap align-items-baseline gap-3">
                                <span class="td-headline-md td-text-secondary td-tabular"><?php echo esc_html( number_format( $oProduit->getPrix(), 2, ',', ' ' ) ); ?> €</span>
                                <span class="td-body-sm td-text-muted">TTC &middot; <?php echo $type_vente === 'direct' ? 'Vente directe sur Giftoom' : 'Vendu chez notre partenaire'; ?></span>
                            </div>
                        </div>

                        <!-- Encadré : Pourquoi ce cadeau est fait pour [Prénom] ? -->
                        <div class="td-why-box">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">auto_awesome</span>
                                <h2 class="td-title-md mb-0">Pourquoi ce cadeau est fait pour <?php echo esc_html( $prenom ); ?> ?</h2>
                            </div>
                            <p class="td-body-md mb-0"><?php echo wp_kses( $whySentence, [ 'strong' => [] ] ); ?></p>
                        </div>

                        <!-- Description -->
                        <div class="td-body-lg td-text-muted">
                            <?php echo nl2br( esc_html( wp_strip_all_tags( $oProduit->getDescription() ) ) ); ?>
                        </div>

                        <!-- Badges âge & tags -->
                        <div class="d-flex flex-wrap gap-2">
                            <span class="td-badge td-badge-neutral td-tabular"><?php echo esc_html( $ageRangeText ); ?></span>
                            <?php foreach ( array_slice( $tags, 0, 4 ) as $tag ) : ?>
                                <span class="td-badge td-badge-mint"><?php echo esc_html( $tag->name ); ?></span>
                            <?php endforeach; ?>
                        </div>

                        <!-- Zone d'action -->
                        <div class="d-flex flex-column gap-2 pt-3 border-top" style="border-color: var(--td-outline-variant) !important;">
                            <?php if ( $type_vente === 'direct' ) : ?>
                                <a href="<?php echo esc_url( home_url( '/paiement/?produit_id=' . $produit_id . '&proche_id=' . $proche_id ) ); ?>" class="td-btn td-btn-mint td-btn-lg w-100">
                                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">lock</span>
                                    <span>Acheter ce cadeau — Paiement sécurisé</span>
                                </a>
                            <?php elseif ( $type_vente === 'affiliation' && ! empty( $url_sortie ) ) :
                                $tracked_url = class_exists( 'cAffiliationTracker' ) ? cAffiliationTracker::getTrackedUrl( $produit_id ) : $url_sortie;
                            ?>
                                <a href="<?php echo esc_url( $tracked_url ); ?>" target="_blank" rel="noopener noreferrer" class="td-btn td-btn-primary td-btn-lg w-100">
                                    <span>Voir sur le site marchand</span>
                                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">open_in_new</span>
                                </a>
                            <?php else : ?>
                                <button type="button" class="td-btn td-btn-lg w-100" disabled style="background: var(--td-surface-variant); color: var(--td-outline);">
                                    Lien d'achat indisponible
                                </button>
                            <?php endif; ?>

                            <button type="button" id="btn-save-idea" class="td-btn-save-pdp w-100 js-pdp-save <?php echo $is_saved ? 'is-saved' : ''; ?>">
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">favorite</span>
                                <span class="js-save-label">
                                    <?php echo $is_saved ? 'Idée gardée pour ' . esc_html( $prenom ) : 'Garder l\'idée pour ' . esc_html( $prenom ); ?>
                                </span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Barre d'action fixe mobile (< 992px) -->
        <div class="td-mobile-sticky-cta">
            <button type="button" class="td-btn-save-pdp js-pdp-save flex-shrink-0 <?php echo $is_saved ? 'is-saved' : ''; ?>" style="padding: 10px 14px;" aria-label="Garder l'idée">
                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">favorite</span>
            </button>
            <?php if ( $type_vente === 'direct' ) : ?>
                <a href="<?php echo esc_url( home_url( '/paiement/?produit_id=' . $produit_id . '&proche_id=' . $proche_id ) ); ?>" class="td-btn td-btn-mint flex-grow-1">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">lock</span>
                    <span>Acheter — <?php echo esc_html( number_format( $oProduit->getPrix(), 0, ',', ' ' ) ); ?> €</span>
                </a>
            <?php elseif ( $type_vente === 'affiliation' && ! empty( $url_sortie ) ) :
                $tracked_url = class_exists( 'cAffiliationTracker' ) ? cAffiliationTracker::getTrackedUrl( $produit_id ) : $url_sortie;
            ?>
                <a href="<?php echo esc_url( $tracked_url ); ?>" target="_blank" rel="noopener noreferrer" class="td-btn td-btn-primary flex-grow-1">
                    <span>Site marchand</span>
                    <span class="material-symbols-outlined" style="font-size: 17px;" aria-hidden="true">open_in_new</span>
                </a>
            <?php else : ?>
                <button type="button" class="td-btn flex-grow-1" disabled style="background: var(--td-surface-variant); color: var(--td-outline);">Indisponible</button>
            <?php endif; ?>
        </div>

        <script>
            class cFicheProduitApp {
                constructor() {
                    this.saveBtns  = document.querySelectorAll('.js-pdp-save');
                    this.produitId = document.getElementById('pd_produit_id').value;
                    this.procheId  = document.getElementById('pd_proche_id').value;
                    this.prenom    = document.getElementById('pd_proche_prenom').value;
                    this.nonce     = document.getElementById('pd_nonce').value;
                    this.ajaxUrl   = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";

                    if (this.saveBtns.length > 0) this.initEvents();
                }

                initEvents() {
                    this.saveBtns.forEach(btn => {
                        btn.addEventListener('click', () => this.toggleSaveIdea());
                    });
                }

                syncUI(saved) {
                    this.saveBtns.forEach(btn => {
                        btn.classList.toggle('is-saved', saved);
                        const lbl = btn.querySelector('.js-save-label');
                        if (lbl) {
                            lbl.textContent = saved
                                ? 'Idée gardée pour ' + this.prenom
                                : "Garder l'idée pour " + this.prenom;
                        }
                    });
                }

                async toggleSaveIdea() {
                    const isCurrentlySaved = this.saveBtns[0].classList.contains('is-saved');
                    this.syncUI(!isCurrentlySaved);

                    const formData = new FormData();
                    formData.append('action', 'mc_sauvegarder_idee');
                    formData.append('nonce', this.nonce);
                    formData.append('produit_id', this.produitId);
                    formData.append('proche_id', this.procheId);
                    formData.append('sub_action', isCurrentlySaved ? 'remove' : 'add');

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (!result.success) {
                            this.syncUI(isCurrentlySaved);
                            alert((result.data && result.data.message) || 'Erreur.');
                        }
                    } catch (error) {
                        this.syncUI(isCurrentlySaved);
                        alert('Erreur réseau lors de la sauvegarde.');
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cFicheProduitApp());
        </script>
        <?php
        return (string) ob_get_clean();
    }

    /**
     * Contrôleur AJAX pour enregistrer ou retirer un ID produit dans la meta du proche.
     */
    public function handleSauvegarderIdee() : void
    {
        check_ajax_referer( 'mc_save_idea_action', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( [ 'message' => 'Veuillez vous connecter.' ] );
            exit;
        }

        $produit_id = isset( $_POST['produit_id'] ) ? intval( $_POST['produit_id'] ) : 0;
        $proche_id  = isset( $_POST['proche_id'] ) ? intval( $_POST['proche_id'] ) : 0;
        $sub_action = isset( $_POST['sub_action'] ) ? sanitize_text_field( wp_unslash( $_POST['sub_action'] ) ) : 'add';

        $post_proche = get_post( $proche_id );
        if ( ! $post_proche || $post_proche->post_type !== 'proche' || (int) $post_proche->post_author !== get_current_user_id() ) {
            wp_send_json_error( [ 'message' => 'Action non autorisée.' ] );
            exit;
        }

        $post_produit = get_post( $produit_id );
        if ( $sub_action === 'add' && ( ! $post_produit || $post_produit->post_type !== 'produit' || $post_produit->post_status !== 'publish' ) ) {
            wp_send_json_error( [ 'message' => 'Ce produit n\'est plus disponible.' ] );
            exit;
        }

        $oProche = new cProche( [ 'ID' => $proche_id ] );
        if ( $sub_action === 'add' ) {
            $oProche->addIdeeSauvegardee( $produit_id );
        } else {
            $oProche->removeIdeeSauvegardee( $produit_id );
        }

        wp_send_json_success();
        exit;
    }
}

new cViewFicheCadeau();
