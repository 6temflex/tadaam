<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MON CATALOGUE (Vue 11 / 11b Stitch)
// =    (Shortcode [mon_catalogue])
// =
// ==========================================================

class cViewListeProduits
{
    public function __construct()
    {
        add_shortcode( 'mon_catalogue', [ $this, 'renderTable' ] );
    }

    public function renderTable() : string
    {
        if ( ! is_user_logged_in() || ! current_user_can( 'edit_produits' ) ) {
            return '<div class="td-notice is-error">Accès réservé aux partenaires professionnels.</div>';
        }

        $user_id = get_current_user_id();
        $oPro    = new cPartenairePro( [ 'ID' => $user_id ] );
        $stats   = $oPro->getCatalogueStats();
        $shortlistsMap = $stats['shortlists_by_product'] ?? [];

        $query = new WP_Query( [
            'post_type'      => 'produit',
            'posts_per_page' => -1,
            'author'         => $user_id,
            'post_status'    => [ 'pending', 'publish', 'draft' ],
            'orderby'        => 'modified',
            'order'          => 'DESC',
        ] );
        $produits = $query->posts;

        $countAll     = count( $produits );
        $countPublish = (int) $stats['published'];
        $countPending = (int) $stats['pending'];
        $countDraft   = (int) $stats['draft'];

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4" id="td-catalogue-app">
            <input type="hidden" id="mc_produit_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_produit_action' ) ); ?>">

            <!-- Bannière d'en-tête pastel -->
            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <h1 class="td-headline-lg mb-1">Mon Catalogue</h1>
                    <p class="td-body-md td-text-muted mb-0">Gérez vos créations, leur mode de vente et leur ciblage Giftoom.</p>
                </div>
                <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="td-btn td-btn-mint flex-shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">add</span>
                    <span>+ Proposer un produit</span>
                </a>
            </header>

            <!-- Barre d'onglets filtrants + Recherche -->
            <div class="td-filter-bar">
                <div class="td-filter-pills" role="tablist" aria-label="Filtrer par statut">
                    <button type="button" role="tab" aria-selected="true" class="td-filter-pill is-active js-cat-tab" data-status="all">Tous (<span id="cat-count-all"><?php echo esc_html( $countAll ); ?></span>)</button>
                    <button type="button" role="tab" aria-selected="false" class="td-filter-pill js-cat-tab" data-status="publish">En ligne (<span id="cat-count-publish"><?php echo esc_html( $countPublish ); ?></span>)</button>
                    <button type="button" role="tab" aria-selected="false" class="td-filter-pill js-cat-tab" data-status="pending">En attente (<span id="cat-count-pending"><?php echo esc_html( $countPending ); ?></span>)</button>
                    <button type="button" role="tab" aria-selected="false" class="td-filter-pill js-cat-tab" data-status="draft">Brouillons (<span id="cat-count-draft"><?php echo esc_html( $countDraft ); ?></span>)</button>
                </div>

                <div class="td-filter-search" style="max-width: 300px;">
                    <span class="material-symbols-outlined" aria-hidden="true">search</span>
                    <input type="search" id="td-cat-search" class="td-input" placeholder="Rechercher un produit..." aria-label="Rechercher un produit">
                </div>
            </div>

            <div id="td-cat-notice" class="td-notice mb-0" role="status" aria-live="polite"></div>

            <?php if ( empty( $produits ) ) : ?>
                <div class="td-empty-card">
                    <span class="material-symbols-outlined td-text-muted" style="font-size: 44px;" aria-hidden="true">inventory_2</span>
                    <h2 class="td-title-lg mb-0">Vous n'avez pas encore proposé de produit</h2>
                    <p class="td-body-md td-text-muted mb-2">Ajoutez votre première idée cadeau pour commencer à être recommandé par Giftoom.</p>
                    <a href="<?php echo esc_url( home_url( '/ajouter-un-produit/' ) ); ?>" class="td-btn td-btn-mint">
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add</span>
                        <span>Proposer un produit</span>
                    </a>
                </div>
            <?php else : ?>
                <!-- Vue Desktop : Tableau moderne -->
                <div class="td-card td-card-top-mint overflow-hidden d-none d-md-block">
                    <div class="table-responsive">
                        <table class="td-table-pro">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix TTC</th>
                                    <th>Statistiques</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ( $produits as $post ) :
                                    $oProduit      = new cProduit( [ 'ID' => $post->ID ] );
                                    $pid           = $oProduit->getID();
                                    $thumbnail_url = get_the_post_thumbnail_url( $pid, 'thumbnail' );
                                    $status        = $post->post_status;
                                    $typeVente     = $oProduit->getTypeVente();
                                    $ageText       = $oProduit->getAgeMin() . ' – ' . ( $oProduit->getAgeMax() >= 99 ? '99+' : $oProduit->getAgeMax() ) . ' ans';
                                    $vues          = max( 0, (int) get_post_meta( $pid, '_td_vues', true ) );
                                    $shortlists    = (int) ( $shortlistsMap[ $pid ] ?? 0 );
                                    $previewUrl    = ( $typeVente === 'affiliation' && $oProduit->getUrlAffiliation() !== '' )
                                        ? $oProduit->getUrlAffiliation()
                                        : get_permalink( $pid );
                                    $searchStr     = mb_strtolower( $oProduit->getTitre() . ' ' . $typeVente, 'UTF-8' );

                                    if ( $status === 'publish' ) {
                                        $badgeLabel = 'En ligne';
                                        $badgeCls   = 'td-badge-mint';
                                    } elseif ( $status === 'pending' ) {
                                        $badgeLabel = 'En attente';
                                        $badgeCls   = 'td-badge-gold-solid';
                                    } else {
                                        $badgeLabel = 'Brouillon';
                                        $badgeCls   = 'td-badge-neutral';
                                    }
                                ?>
                                    <tr class="js-cat-item" data-pid="<?php echo esc_attr( $pid ); ?>" data-status="<?php echo esc_attr( $status ); ?>" data-search="<?php echo esc_attr( $searchStr ); ?>">
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if ( $thumbnail_url ) : ?>
                                                    <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $oProduit->getTitre() ); ?>" class="td-thumb-pro">
                                                <?php else : ?>
                                                    <div class="td-thumb-pro d-flex align-items-center justify-content-center td-text-muted">
                                                        <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">image</span>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="min-w-0">
                                                    <p class="td-title-md mb-1 text-truncate" style="max-width: 300px;"><?php echo esc_html( $oProduit->getTitre() ); ?></p>
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <span class="td-badge <?php echo $typeVente === 'direct' ? 'td-badge-mint' : 'td-badge-primary'; ?>" style="padding: 2px 8px; font-size: 11px;">
                                                            <?php echo $typeVente === 'direct' ? 'Vente directe' : 'Affiliation'; ?>
                                                        </span>
                                                        <span class="td-body-sm td-text-muted td-tabular"><?php echo esc_html( $ageText ); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="td-title-md td-text-secondary td-tabular"><?php echo esc_html( number_format( $oProduit->getPrix(), 2, ',', ' ' ) ); ?> €</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3 td-body-sm td-text-muted td-tabular">
                                                <span class="d-inline-flex align-items-center gap-1" title="Vues fiches">
                                                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">visibility</span>
                                                    <?php echo esc_html( number_format( $vues, 0, ',', ' ' ) ); ?>
                                                </span>
                                                <span class="d-inline-flex align-items-center gap-1" title="Ajouts Boîte à idées">
                                                    <span class="material-symbols-outlined" style="font-size: 16px; color: <?php echo $shortlists > 0 ? 'var(--td-corail)' : 'var(--td-outline)'; ?>;" aria-hidden="true">favorite</span>
                                                    <?php echo esc_html( $shortlists ); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="td-badge <?php echo esc_attr( $badgeCls ); ?>"><?php echo esc_html( $badgeLabel ); ?></span>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <a href="<?php echo esc_url( home_url( '/modifier-produit/?id=' . $pid ) ); ?>" class="td-icon-btn" title="Modifier" aria-label="Modifier <?php echo esc_attr( $oProduit->getTitre() ); ?>">
                                                    <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                                                </a>
                                                <?php if ( $previewUrl ) : ?>
                                                    <a href="<?php echo esc_url( $previewUrl ); ?>" target="_blank" rel="noopener noreferrer" class="td-icon-btn" title="Aperçu" aria-label="Voir <?php echo esc_attr( $oProduit->getTitre() ); ?>">
                                                        <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                                                    </a>
                                                <?php endif; ?>
                                                <button type="button" class="td-icon-btn td-icon-btn-danger js-delete-produit" data-id="<?php echo esc_attr( $pid ); ?>" title="Supprimer" aria-label="Supprimer <?php echo esc_attr( $oProduit->getTitre() ); ?>">
                                                    <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Vue Mobile : Cartes empilées (MonCatalogueMobile.html) -->
                <div class="d-flex flex-column gap-3 d-md-none">
                    <?php foreach ( $produits as $post ) :
                        $oProduit      = new cProduit( [ 'ID' => $post->ID ] );
                        $pid           = $oProduit->getID();
                        $thumbnail_url = get_the_post_thumbnail_url( $pid, 'thumbnail' );
                        $status        = $post->post_status;
                        $typeVente     = $oProduit->getTypeVente();
                        $vues          = max( 0, (int) get_post_meta( $pid, '_td_vues', true ) );
                        $shortlists    = (int) ( $shortlistsMap[ $pid ] ?? 0 );
                        $searchStr     = mb_strtolower( $oProduit->getTitre() . ' ' . $typeVente, 'UTF-8' );

                        if ( $status === 'publish' ) {
                            $badgeLabel = 'En ligne';
                            $badgeCls   = 'td-badge-mint';
                        } elseif ( $status === 'pending' ) {
                            $badgeLabel = 'En attente';
                            $badgeCls   = 'td-badge-gold-solid';
                        } else {
                            $badgeLabel = 'Brouillon';
                            $badgeCls   = 'td-badge-neutral';
                        }
                    ?>
                        <article class="td-card p-3 js-cat-item" data-pid="<?php echo esc_attr( $pid ); ?>" data-status="<?php echo esc_attr( $status ); ?>" data-search="<?php echo esc_attr( $searchStr ); ?>">
                            <div class="d-flex gap-3">
                                <?php if ( $thumbnail_url ) : ?>
                                    <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $oProduit->getTitre() ); ?>" class="td-thumb-pro" style="width: 64px; height: 64px;">
                                <?php else : ?>
                                    <div class="td-thumb-pro d-flex align-items-center justify-content-center td-text-muted" style="width: 64px; height: 64px;">
                                        <span class="material-symbols-outlined" aria-hidden="true">image</span>
                                    </div>
                                <?php endif; ?>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <h2 class="td-title-md mb-1 text-truncate"><?php echo esc_html( $oProduit->getTitre() ); ?></h2>
                                        <span class="td-badge <?php echo esc_attr( $badgeCls ); ?> flex-shrink-0" style="font-size: 10px; padding: 2px 8px;"><?php echo esc_html( $badgeLabel ); ?></span>
                                    </div>
                                    <p class="td-title-md td-text-secondary td-tabular mb-1"><?php echo esc_html( number_format( $oProduit->getPrix(), 2, ',', ' ' ) ); ?> €</p>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2 td-body-sm td-text-muted td-tabular">
                                            <span><?php echo esc_html( $vues ); ?> vues</span>
                                            <span>&middot;</span>
                                            <span><?php echo esc_html( $shortlists ); ?> favoris</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <a href="<?php echo esc_url( home_url( '/modifier-produit/?id=' . $pid ) ); ?>" class="td-icon-btn" aria-label="Modifier">
                                                <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                                            </a>
                                            <button type="button" class="td-icon-btn td-icon-btn-danger js-delete-produit" data-id="<?php echo esc_attr( $pid ); ?>" aria-label="Supprimer">
                                                <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="td-empty-card d-none" id="td-cat-no-match">
                    <span class="material-symbols-outlined td-text-muted" style="font-size: 36px;" aria-hidden="true">search_off</span>
                    <p class="td-body-md td-text-muted mb-0">Aucun produit ne correspond à votre filtre.</p>
                </div>
            <?php endif; ?>
        </div>

        <script>
            class cCatalogueManager {
                constructor() {
                    this.ajaxUrl      = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";
                    this.nonce        = document.getElementById('mc_produit_nonce') ? document.getElementById('mc_produit_nonce').value : '';
                    this.tabs         = document.querySelectorAll('.js-cat-tab');
                    this.searchInput  = document.getElementById('td-cat-search');
                    this.notice       = document.getElementById('td-cat-notice');
                    this.noMatch      = document.getElementById('td-cat-no-match');
                    this.activeStatus = 'all';

                    this.initEvents();
                }

                initEvents() {
                    this.tabs.forEach(tab => {
                        tab.addEventListener('click', () => {
                            this.tabs.forEach(t => {
                                t.classList.remove('is-active');
                                t.setAttribute('aria-selected', 'false');
                            });
                            tab.classList.add('is-active');
                            tab.setAttribute('aria-selected', 'true');
                            this.activeStatus = tab.getAttribute('data-status') || 'all';
                            this.applyFilters();
                        });
                    });

                    if (this.searchInput) {
                        this.searchInput.addEventListener('input', () => this.applyFilters());
                    }

                    document.querySelectorAll('.js-delete-produit').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.preventDefault();
                            this.deleteProduit(e.currentTarget.getAttribute('data-id'));
                        });
                    });
                }

                showNotice(msg, type = 'success') {
                    if (!this.notice) return;
                    this.notice.className = 'td-notice mb-0 is-' + type;
                    this.notice.textContent = msg;
                    setTimeout(() => {
                        this.notice.className = 'td-notice mb-0';
                    }, 3500);
                }

                applyFilters() {
                    const q = this.searchInput ? this.searchInput.value.trim().toLowerCase() : '';
                    const seenVisible = new Set();

                    document.querySelectorAll('.js-cat-item').forEach(el => {
                        const status = el.getAttribute('data-status') || '';
                        const search = el.getAttribute('data-search') || '';
                        const okS = (this.activeStatus === 'all' || status === this.activeStatus);
                        const okQ = (q === '' || search.includes(q));
                        if (okS && okQ) {
                            el.classList.remove('d-none');
                            seenVisible.add(el.getAttribute('data-pid'));
                        } else {
                            el.classList.add('d-none');
                        }
                    });

                    if (this.noMatch) {
                        this.noMatch.classList.toggle('d-none', seenVisible.size > 0);
                    }
                }

                updateCounters() {
                    const unique = new Map();
                    document.querySelectorAll('.js-cat-item').forEach(el => {
                        unique.set(el.getAttribute('data-pid'), el.getAttribute('data-status'));
                    });
                    let pub = 0, pend = 0, dr = 0;
                    unique.forEach(s => {
                        if (s === 'publish') pub++;
                        else if (s === 'pending') pend++;
                        else dr++;
                    });
                    const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = String(v); };
                    set('cat-count-all', unique.size);
                    set('cat-count-publish', pub);
                    set('cat-count-pending', pend);
                    set('cat-count-draft', dr);
                }

                async deleteProduit(produitId) {
                    if (!confirm('Voulez-vous vraiment retirer ce produit de votre catalogue ?')) return;

                    const formData = new FormData();
                    formData.append('action', 'mc_delete_produit');
                    formData.append('nonce', this.nonce);
                    formData.append('produit_id', produitId);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();

                        if (result.success) {
                            document.querySelectorAll('.js-cat-item[data-pid="' + produitId + '"]').forEach(el => el.remove());
                            this.updateCounters();
                            this.applyFilters();
                            this.showNotice('Produit retiré du catalogue.', 'success');
                        } else {
                            this.showNotice((result.data && result.data.message) || 'Erreur.', 'error');
                        }
                    } catch (error) {
                        this.showNotice('Erreur de réseau lors de la suppression.', 'error');
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cCatalogueManager());
        </script>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewListeProduits();
