<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : RÉSULTATS TADAAM (Vue 07 / 07b Stitch)
// =    (Shortcode [tadaam_resultats])
// =
// ==========================================================

class cViewTadaamResults
{
    public function __construct()
    {
        add_shortcode( 'tadaam_resultats', [ $this, 'renderPage' ] );
    }

    /**
     * Retourne le nom de la boutique partenaire pour un produit donné.
     */
    private function getShopName( cProduit $oProduit ) : string
    {
        $proId = $oProduit->getProID();
        if ( $proId <= 0 ) {
            $proId = (int) get_post_field( 'post_author', $oProduit->getID() );
        }
        if ( $proId > 0 && class_exists( 'cPartenairePro' ) ) {
            $oPro = new cPartenairePro( [ 'ID' => $proId ] );
            if ( $oPro->getCompanyName() !== '' ) {
                return $oPro->getCompanyName();
            }
            $ud = get_userdata( $proId );
            if ( $ud && $ud->display_name !== '' ) {
                return $ud->display_name;
            }
        }
        return 'Boutique partenaire';
    }

    public function renderPage() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Veuillez vous connecter pour voir ces recommandations.</div>';
        }

        $membre_id = get_current_user_id();
        $proche_id = isset( $_GET['proche_id'] ) ? intval( $_GET['proche_id'] ) : 0;
        $post      = get_post( $proche_id );

        if ( ! $post || $post->post_type !== 'proche' || (int) $post->post_author !== $membre_id ) {
            return '<div class="td-notice is-error">Profil introuvable ou accès refusé.</div>';
        }

        $oProche = new cProche( [ 'ID' => $proche_id ] );
        $prenom  = $oProche->getPrenom();
        $budget  = cMatchingEngine::getEffectiveBudget( $oProche );

        $age_proche = $oProche->getAge();
        if ( $age_proche === null ) {
            $age_text = 'Âge non renseigné';
        } elseif ( $age_proche === 0 ) {
            $age_text = "Moins d'un an";
        } else {
            $age_text = $age_proche . ' an' . ( $age_proche > 1 ? 's' : '' );
        }

        $tags_proche = $oProche->getTagsInteret();
        $shortlist   = $oProche->getIdeesSauvegardees();

        // --- APPEL DU MOTEUR ---
        $resultats = cMatchingEngine::generer_recommandations( $oProche, 12 );

        $resultats_elargis = [];
        if ( count( $resultats ) < 5 ) {
            $ids_deja_trouves  = array_column( $resultats, 'produit_id' );
            $resultats_elargis = cMatchingEngine::generer_recommandations_elargies( $oProche, $ids_deja_trouves, 4 );
        }

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4">
            <input type="hidden" id="qs_proche_id" value="<?php echo esc_attr( $proche_id ); ?>">
            <input type="hidden" id="qs_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_save_idea_action' ) ); ?>">

            <!-- En-tête célébration pastel -->
            <header class="td-page-banner td-page-banner-celebrate td-page-banner-stack gap-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <span class="td-step-icon td-step-icon-coral" style="width: 44px; height: 44px;">
                            <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">redeem</span>
                        </span>
                        <h1 class="td-headline-lg mb-0">Giftoom ! Nos meilleures idées pour <?php echo esc_html( $prenom ); ?></h1>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="td-label-md td-text-muted text-decoration-none d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_back</span>
                        <span>Mes proches</span>
                    </a>
                </div>

                <!-- Barre de critères actifs -->
                <div class="td-criteria-bar">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="td-label-md td-text-muted">Critères actifs :</span>
                        <span class="td-badge td-badge-primary td-tabular">Budget : <?php echo esc_html( $budget['min'] ); ?> € – <?php echo esc_html( $budget['max'] ); ?> €</span>
                        <span class="td-badge td-badge-primary td-tabular"><?php echo esc_html( $age_text ); ?></span>
                        <?php if ( ! empty( $tags_proche ) ) : ?>
                            <?php foreach ( array_slice( $tags_proche, 0, 5 ) as $tag ) : ?>
                                <span class="td-badge td-badge-mint" style="border: 1px solid var(--td-turquoise);"><?php echo esc_html( $tag->name ); ?></span>
                            <?php endforeach; ?>
                            <?php if ( count( $tags_proche ) > 5 ) : ?>
                                <span class="td-badge td-badge-neutral">+<?php echo esc_html( count( $tags_proche ) - 5 ); ?></span>
                            <?php endif; ?>
                        <?php else : ?>
                            <span class="td-badge td-badge-neutral">Aucune passion définie</span>
                        <?php endif; ?>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/fiche-proche/?id=' . $proche_id ) ); ?>" class="td-label-md td-text-secondary text-decoration-none d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">tune</span>
                        <span>Affiner</span>
                    </a>
                </div>
            </header>

            <!-- Section 1 : Matchs Parfaits -->
            <section class="d-flex flex-column gap-3">
                <div class="d-flex align-items-center justify-content-between">
                    <h2 class="td-headline-sm mb-0">Matchs Parfaits</h2>
                    <span class="td-body-sm td-text-muted">Classés par pertinence</span>
                </div>

                <?php if ( empty( $resultats ) ) : ?>
                    <div class="td-empty-card">
                        <span class="material-symbols-outlined td-text-muted" style="font-size: 44px;" aria-hidden="true">inventory_2</span>
                        <h3 class="td-title-lg mb-0">Aucune idée parfaite pour le moment</h3>
                        <p class="td-body-md td-text-muted mb-2" style="max-width: 480px;">
                            L'algorithme n'a trouvé aucun cadeau correspondant exactement à l'âge, au budget et aux centres d'intérêt de <?php echo esc_html( $prenom ); ?>.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/fiche-proche/?id=' . $proche_id ) ); ?>" class="td-btn td-btn-outline td-btn-sm">
                            Ajuster ses critères
                        </a>
                    </div>
                <?php else : ?>
                    <div class="row g-4">
                        <?php foreach ( $resultats as $resultat ) :
                            $p_id          = (int) $resultat['produit_id'];
                            $score         = (int) $resultat['score'];
                            $oProduit      = new cProduit( [ 'ID' => $p_id ] );
                            $thumbnail_url = get_the_post_thumbnail_url( $p_id, 'medium' );
                            $is_saved      = in_array( $p_id, $shortlist, true );
                            $shop_name     = $this->getShopName( $oProduit );
                            $p_tags        = array_slice( $oProduit->getTagsInteret(), 0, 2 );
                            $badgeCls      = $score >= 3 ? 'td-match-pill-strong' : 'td-match-pill-soft';
                        ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <article class="td-card td-card-hover overflow-hidden d-flex flex-column h-100">
                                    <div class="position-relative" style="aspect-ratio: 4 / 3; background: var(--td-surface-variant);">
                                        <?php if ( $thumbnail_url ) : ?>
                                            <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $oProduit->getTitre() ); ?>" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
                                        <?php else : ?>
                                            <div class="d-flex align-items-center justify-content-center h-100 td-text-muted">
                                                <span class="material-symbols-outlined" style="font-size: 44px;" aria-hidden="true">redeem</span>
                                            </div>
                                        <?php endif; ?>

                                        <button type="button"
                                                class="td-quick-save-btn js-quick-save <?php echo $is_saved ? 'is-saved' : ''; ?>"
                                                data-pid="<?php echo esc_attr( $p_id ); ?>"
                                                title="Garder cette idée"
                                                aria-label="Sauvegarder <?php echo esc_attr( $oProduit->getTitre() ); ?> dans la Boîte à idées">
                                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">favorite</span>
                                        </button>

                                        <span class="td-match-pill <?php echo esc_attr( $badgeCls ); ?>">
                                            <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">local_fire_department</span>
                                            <span><?php echo esc_html( $score ); ?> Match<?php echo $score > 1 ? 's' : ''; ?></span>
                                        </span>
                                    </div>

                                    <div class="p-4 d-flex flex-column justify-content-between flex-grow-1 gap-3">
                                        <div>
                                            <span class="td-label-sm td-text-muted d-block"><?php echo esc_html( $shop_name ); ?></span>
                                            <h3 class="td-title-lg mt-1 mb-2"><?php echo esc_html( $oProduit->getTitre() ); ?></h3>
                                            <?php if ( ! empty( $p_tags ) ) : ?>
                                                <div class="d-flex flex-wrap gap-1">
                                                    <?php foreach ( $p_tags as $pt ) : ?>
                                                        <span class="td-badge td-badge-mint" style="padding: 2px 10px; font-size: 12px;"><?php echo esc_html( $pt->name ); ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between pt-3 border-top" style="border-color: var(--td-outline-variant) !important;">
                                            <span class="td-headline-sm td-text-secondary td-tabular"><?php echo esc_html( number_format( $oProduit->getPrix(), 0, ',', ' ' ) ); ?> €</span>
                                            <a href="<?php echo esc_url( home_url( '/fiche-cadeau/?produit_id=' . $p_id . '&proche_id=' . $proche_id ) ); ?>" class="td-label-lg td-text-primary text-decoration-none">
                                                Découvrir →
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Section 2 : Inspirations / Cold Start -->
            <?php if ( ! empty( $resultats_elargis ) ) : ?>
                <section class="d-flex flex-column gap-3 mt-2">
                    <div class="td-discovery-banner">
                        <span class="material-symbols-outlined flex-shrink-0" style="font-size: 28px;" aria-hidden="true">lightbulb</span>
                        <div>
                            <h2 class="td-title-lg mb-0">Inspirations : Laissez-vous surprendre</h2>
                            <p class="td-body-sm mb-0">Des pépites hors de ses tags habituels, adaptées à son âge et à votre budget.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <?php foreach ( $resultats_elargis as $resultat ) :
                            $p_id          = (int) $resultat['produit_id'];
                            $oProduit      = new cProduit( [ 'ID' => $p_id ] );
                            $thumbnail_url = get_the_post_thumbnail_url( $p_id, 'medium' );
                            $is_saved      = in_array( $p_id, $shortlist, true );
                            $shop_name     = $this->getShopName( $oProduit );
                            $excerpt       = wp_trim_words( wp_strip_all_tags( $oProduit->getDescription() ), 12, '…' );
                        ?>
                            <div class="col-12 col-lg-6">
                                <article class="td-discovery-card">
                                    <div class="td-discovery-media">
                                        <?php if ( $thumbnail_url ) : ?>
                                            <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $oProduit->getTitre() ); ?>" loading="lazy">
                                        <?php else : ?>
                                            <div class="d-flex align-items-center justify-content-center h-100 td-text-muted">
                                                <span class="material-symbols-outlined" style="font-size: 40px;" aria-hidden="true">explore</span>
                                            </div>
                                        <?php endif; ?>

                                        <button type="button"
                                                class="td-quick-save-btn js-quick-save <?php echo $is_saved ? 'is-saved' : ''; ?>"
                                                data-pid="<?php echo esc_attr( $p_id ); ?>"
                                                title="Garder cette idée"
                                                aria-label="Sauvegarder <?php echo esc_attr( $oProduit->getTitre() ); ?>">
                                            <span class="material-symbols-outlined" style="font-size: 19px;" aria-hidden="true">favorite</span>
                                        </button>

                                        <span class="td-match-pill td-match-pill-discovery">
                                            <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">explore</span>
                                            <span>Découverte</span>
                                        </span>
                                    </div>

                                    <div class="p-4 d-flex flex-column justify-content-between flex-grow-1 gap-2">
                                        <div>
                                            <span class="td-label-sm td-text-muted d-block"><?php echo esc_html( $shop_name ); ?></span>
                                            <h3 class="td-title-lg mt-1 mb-1"><?php echo esc_html( $oProduit->getTitre() ); ?></h3>
                                            <?php if ( $excerpt !== '' ) : ?>
                                                <p class="td-body-sm td-text-muted mb-0"><?php echo esc_html( $excerpt ); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--td-outline-variant) !important;">
                                            <span class="td-title-lg td-text-secondary td-tabular"><?php echo esc_html( number_format( $oProduit->getPrix(), 0, ',', ' ' ) ); ?> €</span>
                                            <a href="<?php echo esc_url( home_url( '/fiche-cadeau/?produit_id=' . $p_id . '&proche_id=' . $proche_id ) ); ?>" class="td-label-lg td-text-primary text-decoration-none">
                                                Découvrir →
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>

        <script>
            class cQuickSaveApp {
                constructor() {
                    this.btns     = document.querySelectorAll('.js-quick-save');
                    this.procheId = document.getElementById('qs_proche_id') ? document.getElementById('qs_proche_id').value : 0;
                    this.nonce    = document.getElementById('qs_nonce') ? document.getElementById('qs_nonce').value : '';
                    this.ajaxUrl  = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";

                    if (this.btns.length > 0) this.initEvents();
                }

                initEvents() {
                    this.btns.forEach(btn => {
                        btn.addEventListener('click', (e) => this.toggleSave(e.currentTarget));
                    });
                }

                async toggleSave(btnElement) {
                    const produitId = btnElement.getAttribute('data-pid');
                    const isSaved   = btnElement.classList.contains('is-saved');

                    btnElement.classList.toggle('is-saved', !isSaved);

                    const formData = new FormData();
                    formData.append('action', 'mc_sauvegarder_idee');
                    formData.append('nonce', this.nonce);
                    formData.append('produit_id', produitId);
                    formData.append('proche_id', this.procheId);
                    formData.append('sub_action', isSaved ? 'remove' : 'add');

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (!result.success) {
                            btnElement.classList.toggle('is-saved', isSaved);
                            alert((result.data && result.data.message) || 'Erreur de sauvegarde.');
                        }
                    } catch (error) {
                        btnElement.classList.toggle('is-saved', isSaved);
                        alert('Erreur réseau lors de la sauvegarde.');
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cQuickSaveApp());
        </script>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewTadaamResults();
