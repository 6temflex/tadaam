<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : LISTE DES PROCHES (Vue 04 / 04b Stitch)
// =    (Shortcode [liste_mes_proches])
// =
// ==========================================================

class cViewListeProches
{
    public function __construct()
    {
        add_shortcode( 'liste_mes_proches', [ $this, 'renderTable' ] );
    }

    /**
     * Normalise la clé de filtre pour un lien de parenté donné.
     */
    private function normalizeLienKey( string $lien ) : string
    {
        $clean = mb_strtolower( trim( $lien ), 'UTF-8' );
        $clean = str_replace( [ 'é', 'è', 'ê', 'à' ], [ 'e', 'e', 'e', 'a' ], $clean );

        if ( str_contains( $clean, 'conjoint' ) || str_contains( $clean, 'mari' ) || str_contains( $clean, 'femme' ) || str_contains( $clean, 'compagnon' ) ) {
            return 'conjoint';
        }
        if ( str_contains( $clean, 'famill' ) || str_contains( $clean, 'mere' ) || str_contains( $clean, 'pere' ) || str_contains( $clean, 'maman' ) || str_contains( $clean, 'papa' ) || str_contains( $clean, 'soeur' ) || str_contains( $clean, 'frere' ) || str_contains( $clean, 'enfant' ) || str_contains( $clean, 'fils' ) || str_contains( $clean, 'fille' ) ) {
            return 'famille';
        }
        if ( str_contains( $clean, 'ami' ) ) {
            return 'ami';
        }
        if ( str_contains( $clean, 'collegu' ) || str_contains( $clean, 'pro' ) ) {
            return 'collegue';
        }
        return 'autre';
    }

    public function renderTable() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Vous devez être connecté pour voir cette page.</div>';
        }

        $user_id    = get_current_user_id();
        $oMembre    = new cMembre( [ 'ID' => $user_id ] );
        $mesProches = $oMembre->getMesProches();
        $total      = count( $mesProches );

        $topBorders   = [ 'td-card-top-coral', 'td-card-top-mint', 'td-card-top-gold' ];
        $avatarStyles = [ 'td-initials-coral', 'td-initials-mint', 'td-initials-primary' ];
        $lienLabels   = [
            'conjoint' => 'Conjoint',
            'famille'  => 'Famille',
            'ami'      => 'Ami',
            'collegue' => 'Collègue',
        ];

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4" id="td-mes-proches-app">
            <input type="hidden" id="mc_proche_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_proche_action' ) ); ?>">

            <!-- Bannière d'en-tête pastel -->
            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <h1 class="td-headline-lg mb-1">Mes Proches</h1>
                    <p class="td-body-md td-text-muted mb-0" id="td-proches-subtitle">
                        Votre annuaire affectif : <span id="td-proches-count"><?php echo esc_html( $total ); ?></span> proche<?php echo $total > 1 ? 's' : ''; ?> enregistré<?php echo $total > 1 ? 's' : ''; ?>.
                    </p>
                </div>
                <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="td-btn td-btn-mint flex-shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">person_add</span>
                    <span>+ Nouveau proche</span>
                </a>
            </header>

            <!-- Barre de recherche + Filtres rapides par lien -->
            <div class="td-filter-bar">
                <div class="td-filter-search">
                    <span class="material-symbols-outlined" aria-hidden="true">search</span>
                    <input type="search"
                           id="td-proches-search"
                           class="td-input"
                           placeholder="Rechercher un proche ou une passion..."
                           aria-label="Rechercher un proche ou une passion">
                </div>
                <div class="td-filter-pills" role="group" aria-label="Filtrer par lien">
                    <button type="button" class="td-filter-pill is-active" data-filter="all">Tous (<span id="td-filter-all-count"><?php echo esc_html( $total ); ?></span>)</button>
                    <button type="button" class="td-filter-pill" data-filter="conjoint">Conjoint</button>
                    <button type="button" class="td-filter-pill" data-filter="famille">Famille</button>
                    <button type="button" class="td-filter-pill" data-filter="ami">Amis</button>
                    <button type="button" class="td-filter-pill" data-filter="collegue">Collègues</button>
                </div>
            </div>

            <div id="td-proches-notice" class="td-notice" role="status" aria-live="polite"></div>

            <?php if ( empty( $mesProches ) ) : ?>
                <div class="td-empty-card">
                    <span class="material-symbols-outlined td-text-muted" style="font-size: 44px;" aria-hidden="true">group_add</span>
                    <h2 class="td-title-lg mb-0">Aucun proche enregistré pour le moment</h2>
                    <p class="td-body-md td-text-muted mb-2" style="max-width: 440px;">Ajoutez votre premier proche pour obtenir des rappels d'anniversaires et des idées cadeaux personnalisées.</p>
                    <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="td-btn td-btn-tadaam">
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">person_add</span>
                        <span>Ajouter mon premier proche</span>
                    </a>
                </div>
            <?php else : ?>
                <div class="row g-4" id="td-proches-grid">
                    <?php foreach ( $mesProches as $idx => $oProche ) :
                        $pid       = $oProche->getID();
                        $prenom    = $oProche->getPrenom();
                        $nom       = $oProche->getNom();
                        $fullName  = trim( $prenom . ' ' . $nom );
                        $initials  = mb_strtoupper( mb_substr( $prenom, 0, 1, 'UTF-8' ) . mb_substr( $nom, 0, 1, 'UTF-8' ), 'UTF-8' );
                        if ( $initials === '' ) {
                            $initials = 'P';
                        }

                        $rawLien   = $oProche->getLienParente();
                        $lienKey   = $this->normalizeLienKey( $rawLien );
                        $lienLabel = $lienLabels[ $lienKey ] ?? ( $rawLien !== '' ? ucfirst( $rawLien ) : 'Proche' );

                        $timestamp = $oProche->getDateAnniversaire();
                        $daysLeft  = cProche::getDaysUntilNextOccurrence( $timestamp );
                        $age       = $oProche->getAge();

                        if ( $timestamp > 0 ) {
                            $dateText = wp_date( 'j F', $timestamp );
                            if ( $age !== null && $age > 0 ) {
                                $dateText .= ' (' . $age . ' ans)';
                            }
                        } else {
                            $dateText = 'Date non renseignée';
                        }

                        $tags       = $oProche->getTagsInteret();
                        $tagNames   = array_map( fn( $t ) => mb_strtolower( $t->name, 'UTF-8' ), $tags );
                        $searchData = mb_strtolower( $fullName . ' ' . $lienLabel . ' ' . implode( ' ', $tagNames ), 'UTF-8' );
                        $nbIdees    = count( $oProche->getIdeesSauvegardees() );

                        $borderCls  = $topBorders[ $idx % count( $topBorders ) ];
                        $avatarCls  = $avatarStyles[ $idx % count( $avatarStyles ) ];
                        $badgeDaysCls = ( $daysLeft !== null && $daysLeft <= 30 ) ? 'td-badge-gold-solid' : 'td-badge-neutral';
                    ?>
                        <div class="col-12 col-md-6 col-xl-4 td-proche-col"
                             id="ligne-proche-<?php echo esc_attr( $pid ); ?>"
                             data-lien="<?php echo esc_attr( $lienKey ); ?>"
                             data-search="<?php echo esc_attr( $searchData ); ?>">
                            <article class="td-proche-card <?php echo esc_attr( $borderCls ); ?>">
                                <div class="d-flex flex-column gap-3">
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div class="d-flex align-items-center gap-3 min-w-0">
                                            <div class="td-initials-avatar <?php echo esc_attr( $avatarCls ); ?>"><?php echo esc_html( $initials ); ?></div>
                                            <div class="min-w-0">
                                                <h2 class="td-title-lg mb-1 text-truncate"><?php echo esc_html( $fullName ); ?></h2>
                                                <span class="td-badge td-badge-primary"><?php echo esc_html( $lienLabel ); ?></span>
                                            </div>
                                        </div>
                                        <?php if ( $daysLeft !== null ) : ?>
                                            <span class="td-badge <?php echo esc_attr( $badgeDaysCls ); ?> td-tabular flex-shrink-0">
                                                <?php echo $daysLeft === 0 ? 'Jour J' : 'J-' . esc_html( $daysLeft ); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-flex align-items-center gap-2 td-body-sm td-text-muted">
                                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">cake</span>
                                        <span><?php echo esc_html( $dateText ); ?></span>
                                    </div>

                                    <div class="d-flex flex-wrap gap-1">
                                        <?php if ( ! empty( $tags ) ) : ?>
                                            <?php foreach ( array_slice( $tags, 0, 4 ) as $tag ) : ?>
                                                <span class="td-badge td-badge-mint" style="padding: 3px 10px; font-size: 12px;"><?php echo esc_html( $tag->name ); ?></span>
                                            <?php endforeach; ?>
                                            <?php if ( count( $tags ) > 4 ) : ?>
                                                <span class="td-badge td-badge-neutral" style="padding: 3px 8px; font-size: 11px;">+<?php echo esc_html( count( $tags ) - 4 ); ?></span>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <span class="td-body-sm td-text-muted fst-italic">Aucune passion renseignée</span>
                                        <?php endif; ?>
                                    </div>

                                    <p class="td-body-sm td-text-muted mb-0">
                                        <?php echo esc_html( $nbIdees ); ?> idée<?php echo $nbIdees > 1 ? 's' : ''; ?> sauvegardée<?php echo $nbIdees > 1 ? 's' : ''; ?>
                                    </p>
                                </div>

                                <footer class="td-proche-card-footer">
                                    <a href="<?php echo esc_url( home_url( '/tadaam-resultats/?proche_id=' . $pid ) ); ?>" class="td-btn td-btn-tadaam td-btn-sm">
                                        <span class="material-symbols-outlined" style="font-size: 17px;" aria-hidden="true">redeem</span>
                                        <span>Giftoom !</span>
                                    </a>
                                    <div class="d-flex align-items-center gap-1">
                                        <a href="<?php echo esc_url( home_url( '/fiche-proche/?id=' . $pid ) ); ?>" class="td-icon-btn" title="Voir / Modifier la fiche" aria-label="Éditer <?php echo esc_attr( $fullName ); ?>">
                                            <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                                        </a>
                                        <button type="button" class="td-icon-btn js-add-date-btn" data-id="<?php echo esc_attr( $pid ); ?>" data-nom="<?php echo esc_attr( $prenom ); ?>" title="Ajouter un événement" aria-label="Ajouter un événement pour <?php echo esc_attr( $fullName ); ?>">
                                            <span class="material-symbols-outlined" aria-hidden="true">event</span>
                                        </button>
                                        <button type="button" class="td-icon-btn td-icon-btn-danger js-delete-proche-btn" data-id="<?php echo esc_attr( $pid ); ?>" title="Retirer ce proche" aria-label="Supprimer <?php echo esc_attr( $fullName ); ?>">
                                            <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                        </button>
                                    </div>
                                </footer>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="td-empty-card d-none" id="td-proches-no-match">
                    <span class="material-symbols-outlined td-text-muted" style="font-size: 36px;" aria-hidden="true">search_off</span>
                    <p class="td-body-md td-text-muted mb-0">Aucun proche ne correspond à votre recherche ou à ce filtre.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Modale d'ajout d'événement -->
        <div id="modalAddDate" class="td-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modalAddDateTitle">
            <div class="td-modal-box">
                <button type="button" class="td-icon-btn td-modal-close" id="closeModal" aria-label="Fermer">
                    <span class="material-symbols-outlined" aria-hidden="true">close</span>
                </button>
                <h3 class="td-headline-sm mb-1" id="modalAddDateTitle">Nouvel événement</h3>
                <p class="td-body-sm td-text-muted mb-3">
                    Ajouter une date importante pour <strong id="modalProcheNom"></strong>.
                </p>

                <form id="form-add-date" class="d-flex flex-column gap-3">
                    <input type="hidden" id="modal_proche_id">
                    <div>
                        <label for="modal_label" class="td-label-md d-block mb-1">Libellé de l'événement</label>
                        <input type="text" id="modal_label" class="td-input" placeholder="Ex : Anniversaire de mariage, Fête..." required>
                    </div>
                    <div>
                        <label for="modal_date" class="td-label-md d-block mb-1">Date</label>
                        <input type="date" id="modal_date" class="td-input" required>
                    </div>
                    <button type="submit" class="td-btn td-btn-tadaam w-100 mt-1" id="btn-submit-date">Enregistrer la date</button>
                </form>
            </div>
        </div>

        <script>
            class cProchesManager {
                constructor() {
                    this.ajaxUrl       = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";
                    this.nonceEl       = document.getElementById('mc_proche_nonce');
                    this.nonce         = this.nonceEl ? this.nonceEl.value : '';
                    this.searchInput   = document.getElementById('td-proches-search');
                    this.filterBtns    = document.querySelectorAll('.td-filter-pill');
                    this.cards         = document.querySelectorAll('.td-proche-col');
                    this.noMatch       = document.getElementById('td-proches-no-match');
                    this.notice        = document.getElementById('td-proches-notice');
                    this.countEl       = document.getElementById('td-proches-count');
                    this.allCountEl    = document.getElementById('td-filter-all-count');
                    this.activeFilter  = 'all';

                    this.modal         = document.getElementById('modalAddDate');
                    this.closeBtn      = document.getElementById('closeModal');
                    this.formDate      = document.getElementById('form-add-date');
                    this.inputID       = document.getElementById('modal_proche_id');
                    this.inputNom      = document.getElementById('modalProcheNom');
                    this.btnSubmit     = document.getElementById('btn-submit-date');

                    this.initEvents();
                }

                initEvents() {
                    if (this.searchInput) {
                        this.searchInput.addEventListener('input', () => this.applyFilters());
                    }

                    this.filterBtns.forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            this.filterBtns.forEach(b => b.classList.remove('is-active'));
                            e.currentTarget.classList.add('is-active');
                            this.activeFilter = e.currentTarget.getAttribute('data-filter') || 'all';
                            this.applyFilters();
                        });
                    });

                    document.querySelectorAll('.js-delete-proche-btn').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            const procheId = e.currentTarget.getAttribute('data-id');
                            const cardCol  = document.getElementById('ligne-proche-' + procheId);
                            this.deleteProche(procheId, cardCol);
                        });
                    });

                    document.querySelectorAll('.js-add-date-btn').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            this.openModal(
                                e.currentTarget.getAttribute('data-id'),
                                e.currentTarget.getAttribute('data-nom')
                            );
                        });
                    });

                    if (this.closeBtn) {
                        this.closeBtn.addEventListener('click', () => this.closeModal());
                    }
                    if (this.modal) {
                        this.modal.addEventListener('click', (e) => {
                            if (e.target === this.modal) this.closeModal();
                        });
                    }
                    if (this.formDate) {
                        this.formDate.addEventListener('submit', (e) => this.submitNewDate(e));
                    }
                }

                showNotice(message, type = 'success') {
                    if (!this.notice) return;
                    this.notice.className = 'td-notice is-' + type;
                    this.notice.textContent = message;
                    setTimeout(() => {
                        this.notice.className = 'td-notice';
                        this.notice.textContent = '';
                    }, 4000);
                }

                applyFilters() {
                    const query = this.searchInput ? this.searchInput.value.trim().toLowerCase() : '';
                    let visible = 0;

                    document.querySelectorAll('.td-proche-col').forEach(col => {
                        const lien   = col.getAttribute('data-lien') || '';
                        const search = col.getAttribute('data-search') || '';
                        const okLien = (this.activeFilter === 'all' || lien === this.activeFilter);
                        const okText = (query === '' || search.includes(query));

                        if (okLien && okText) {
                            col.classList.remove('d-none');
                            visible++;
                        } else {
                            col.classList.add('d-none');
                        }
                    });

                    if (this.noMatch) {
                        this.noMatch.classList.toggle('d-none', visible > 0 || document.querySelectorAll('.td-proche-col').length === 0);
                    }
                }

                updateCounters() {
                    const total = document.querySelectorAll('.td-proche-col').length;
                    if (this.countEl) this.countEl.textContent = total;
                    if (this.allCountEl) this.allCountEl.textContent = total;
                }

                openModal(procheId, procheNom) {
                    if (!this.modal) return;
                    this.inputID.value = procheId;
                    this.inputNom.textContent = procheNom;
                    this.formDate.reset();
                    this.modal.classList.add('is-open');
                }

                closeModal() {
                    if (this.modal) this.modal.classList.remove('is-open');
                }

                async submitNewDate(e) {
                    e.preventDefault();
                    this.btnSubmit.textContent = 'Enregistrement...';
                    this.btnSubmit.disabled = true;

                    const formData = new FormData();
                    formData.append('action', 'mc_add_event_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.inputID.value);
                    formData.append('label', document.getElementById('modal_label').value);
                    formData.append('date', document.getElementById('modal_date').value);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            this.closeModal();
                            this.showNotice('La date a bien été enregistrée !', 'success');
                        } else {
                            this.showNotice((result.data && result.data.message) || 'Une erreur est survenue.', 'error');
                        }
                    } catch (error) {
                        this.showNotice('Erreur de connexion au serveur.', 'error');
                    } finally {
                        this.btnSubmit.textContent = 'Enregistrer la date';
                        this.btnSubmit.disabled = false;
                    }
                }

                async deleteProche(procheId, cardCol) {
                    if (!confirm('Êtes-vous sûr de vouloir retirer ce proche de votre liste ?')) {
                        return;
                    }

                    const formData = new FormData();
                    formData.append('action', 'mc_delete_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', procheId);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();

                        if (result.success) {
                            if (cardCol) {
                                cardCol.style.transition = 'opacity 0.25s ease';
                                cardCol.style.opacity = '0';
                                setTimeout(() => {
                                    cardCol.remove();
                                    this.updateCounters();
                                    this.applyFilters();
                                }, 250);
                            }
                            this.showNotice('Proche retiré de votre liste.', 'success');
                        } else {
                            this.showNotice((result.data && result.data.message) || 'Suppression impossible.', 'error');
                        }
                    } catch (error) {
                        this.showNotice('Erreur de réseau lors de la suppression.', 'error');
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cProchesManager();
            });
        </script>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewListeProches();
