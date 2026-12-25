<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : FICHE PROCHE CRM (Vue 06 / 06b Stitch)
// =    (Shortcode [fiche_proche] — édition inline AJAX + Boîte à idées)
// =
// ==========================================================

class cViewFicheProche
{
    public function __construct()
    {
        add_shortcode( 'fiche_proche', [ $this, 'renderFiche' ] );
    }

    public function renderFiche() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Veuillez vous connecter.</div>';
        }

        $proche_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;
        if ( $proche_id === 0 ) {
            return '<div class="td-notice is-error">Aucun profil sélectionné.</div>';
        }

        $post = get_post( $proche_id );
        if ( ! $post || $post->post_type !== 'proche' || (int) $post->post_author !== get_current_user_id() ) {
            return '<div class="td-notice is-error">Vous n\'avez pas accès à ce profil.</div>';
        }

        $oProche            = new cProche( [ 'ID' => $proche_id ] );
        $prenom             = $oProche->getPrenom();
        $nom                = $oProche->getNom();
        $lien               = $oProche->getLienParente();
        $age                = $oProche->getAge();
        $dateAnniv          = $oProche->getDateAnniversaire();
        $dateAnnivFormattee = ( $dateAnniv > 0 ) ? wp_date( 'Y-m-d', $dateAnniv ) : '';
        $daysUntilAnniv     = cProche::getDaysUntilNextOccurrence( $dateAnniv );
        $budgetDedie        = $oProche->getBudgetDedie();
        $budgetMinVal       = $budgetDedie !== null ? (string) $budgetDedie['min'] : '';
        $budgetMaxVal       = $budgetDedie !== null ? (string) $budgetDedie['max'] : '';

        $tagsActuelsIds = wp_get_object_terms( $proche_id, 'interet', [ 'fields' => 'ids' ] );
        $tagsActuelsIds = is_array( $tagsActuelsIds ) ? array_map( 'intval', $tagsActuelsIds ) : [];
        $tagsActuels    = $oProche->getTagsInteret();
        $tree           = class_exists( 'cViewAjoutProche' ) ? cViewAjoutProche::getInteretsTree() : [];

        $autresEvts     = $oProche->getAutresEvenements();
        $shortlistIds   = $oProche->getIdeesSauvegardees();
        $offertsIds     = $oProche->getCadeauxOfferts();

        $publishedShortlist = [];
        foreach ( $shortlistIds as $pid ) {
            if ( get_post_status( $pid ) === 'publish' ) {
                $publishedShortlist[] = new cProduit( [ 'ID' => $pid ] );
            }
        }

        $stdLiens = [
            'conjoint' => 'Conjoint(e)',
            'famille'  => 'Famille',
            'ami'      => 'Ami(e)',
            'collegue' => 'Collègue',
        ];
        $isCustomLien = ( $lien !== '' && ! array_key_exists( strtolower( $lien ), $stdLiens ) );

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4" id="td-fiche-proche-app">
            <input type="hidden" id="mc_proche_id" value="<?php echo esc_attr( $proche_id ); ?>">
            <input type="hidden" id="mc_proche_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_proche_action' ) ); ?>">
            <input type="hidden" id="mc_save_idea_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_save_idea_action' ) ); ?>">

            <!-- En-tête contextuel pastel -->
            <header class="td-page-banner td-page-banner-coral">
                <div class="d-flex flex-column gap-1">
                    <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="d-inline-flex align-items-center gap-1 td-label-md td-text-muted text-decoration-none">
                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_back</span>
                        <span>Retour à Mes proches</span>
                    </a>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h1 class="td-headline-lg mb-0">
                            <span id="header-prenom"><?php echo esc_html( $prenom ); ?></span>
                            <span id="header-nom"><?php echo esc_html( $nom ); ?></span>
                        </h1>
                        <?php if ( $age !== null && $age > 0 ) : ?>
                            <span class="td-badge td-badge-white td-tabular"><?php echo esc_html( $age ); ?> ans</span>
                        <?php endif; ?>
                    </div>
                </div>

                <a href="<?php echo esc_url( home_url( '/tadaam-resultats/?proche_id=' . $proche_id ) ); ?>" class="td-btn td-btn-tadaam td-btn-lg flex-shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">redeem</span>
                    <span>Lancer Giftoom !</span>
                </a>
            </header>

            <!-- Grille 3 colonnes harmonieuse -->
            <div class="row g-4">

                <!-- Col 1 : Identité & Budget -->
                <div class="col-12 col-lg-4">
                    <section class="td-card td-card-top-coral p-4 h-100 d-flex flex-column gap-3">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <h2 class="td-title-lg mb-0">Identité &amp; Budget</h2>
                            <span id="identity-save-status" class="td-inline-status" aria-live="polite"></span>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label for="fp_prenom" class="td-label-sm td-text-muted d-block mb-1">Prénom</label>
                                <input type="text" id="fp_prenom" class="td-input mc-updatable" data-field="prenom" value="<?php echo esc_attr( $prenom ); ?>">
                            </div>
                            <div class="col-6">
                                <label for="fp_nom" class="td-label-sm td-text-muted d-block mb-1">Nom</label>
                                <input type="text" id="fp_nom" class="td-input mc-updatable" data-field="nom" value="<?php echo esc_attr( $nom ); ?>">
                            </div>
                        </div>

                        <div>
                            <label for="fp_lien" class="td-label-sm td-text-muted d-block mb-1">Lien</label>
                            <select id="fp_lien" class="td-select mc-updatable" data-field="lienParente">
                                <?php foreach ( $stdLiens as $val => $lbl ) : ?>
                                    <option value="<?php echo esc_attr( $val ); ?>" <?php selected( strtolower( $lien ), $val ); ?>><?php echo esc_html( $lbl ); ?></option>
                                <?php endforeach; ?>
                                <?php if ( $isCustomLien ) : ?>
                                    <option value="<?php echo esc_attr( $lien ); ?>" selected><?php echo esc_html( ucfirst( $lien ) ); ?></option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div>
                            <label for="fp_date" class="td-label-sm td-text-muted d-block mb-1">Date de naissance</label>
                            <input type="date" id="fp_date" class="td-input td-tabular mc-updatable" data-field="dateAnniversaire" value="<?php echo esc_attr( $dateAnnivFormattee ); ?>">
                        </div>

                        <div class="pt-2 border-top" style="border-color: var(--td-outline-variant) !important;">
                            <span class="td-label-sm td-text-muted d-block mb-1">Budget dédié (optionnel)</span>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" id="fp_budget_min" class="td-input td-tabular js-budget-input" min="0" placeholder="Min €" value="<?php echo esc_attr( $budgetMinVal ); ?>" aria-label="Budget minimum dédié">
                                </div>
                                <div class="col-6">
                                    <input type="number" id="fp_budget_max" class="td-input td-tabular js-budget-input" min="0" placeholder="Max €" value="<?php echo esc_attr( $budgetMaxVal ); ?>" aria-label="Budget maximum dédié">
                                </div>
                            </div>
                            <small class="td-body-sm td-text-muted d-block mt-1">Vide = utilise le budget de votre profil.</small>
                        </div>
                    </section>
                </div>

                <!-- Col 2 : Centres d'intérêt & Anti-tags -->
                <div class="col-12 col-lg-4">
                    <section class="td-card td-card-top-mint p-4 h-100 d-flex flex-column justify-content-between gap-3">
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <h2 class="td-title-lg mb-0">Centres d'intérêt</h2>
                                <div class="d-flex align-items-center gap-2">
                                    <span id="tag-save-status" class="td-inline-status" aria-live="polite"></span>
                                    <span class="td-label-md td-text-secondary td-tabular" id="fp-tags-count"><?php echo esc_html( count( $tagsActuelsIds ) ); ?> / 10</span>
                                </div>
                            </div>

                            <!-- Tags actifs -->
                            <div class="d-flex flex-wrap gap-1" id="fp-active-tags">
                                <?php if ( ! empty( $tagsActuels ) ) : ?>
                                    <?php foreach ( $tagsActuels as $tag ) : ?>
                                        <span class="td-passion-pill is-selected" data-active-chip="<?php echo esc_attr( $tag->term_id ); ?>" style="cursor: default;">
                                            <?php echo esc_html( $tag->name ); ?>
                                        </span>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <span class="td-body-sm td-text-muted fst-italic" id="fp-no-tags-hint">Aucune passion sélectionnée.</span>
                                <?php endif; ?>
                            </div>

                            <!-- Sélecteur hiérarchique dépliable -->
                            <button type="button" class="td-btn td-btn-outline td-btn-sm align-self-start mt-1" id="btn-toggle-tag-picker" aria-expanded="false" aria-controls="fp-tag-picker">
                                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">tune</span>
                                <span>Modifier les passions</span>
                            </button>

                            <div id="fp-tag-picker" class="d-none mt-2 p-2 rounded border" style="max-height: 240px; overflow-y: auto; border-color: var(--td-outline-variant) !important; background: var(--td-surface);">
                                <?php foreach ( $tree as $branch ) :
                                    $parent   = $branch['parent'];
                                    $children = $branch['children'];
                                    $items    = ! empty( $children ) ? $children : [ $parent ];
                                ?>
                                    <div class="mb-2">
                                        <p class="td-label-sm td-text-muted mb-1"><?php echo esc_html( $parent->name ); ?></p>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php foreach ( $items as $term ) :
                                                $isActive = in_array( (int) $term->term_id, $tagsActuelsIds, true );
                                            ?>
                                                <button type="button"
                                                        class="td-passion-pill mc-tag-pill <?php echo $isActive ? 'is-selected' : ''; ?>"
                                                        style="padding: 4px 10px; font-size: 12px;"
                                                        data-term-id="<?php echo esc_attr( $term->term_id ); ?>"
                                                        data-term-name="<?php echo esc_attr( $term->name ); ?>">
                                                    <?php echo esc_html( $term->name ); ?>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Anti-tags -->
                        <div class="pt-3 border-top d-flex flex-column gap-2" style="border-color: var(--td-outline-variant) !important;">
                            <div class="d-flex align-items-center justify-content-between">
                                <h3 class="td-title-md mb-0" style="color: var(--td-error);">À éviter absolument (Anti-tags)</h3>
                                <span id="antitag-save-status" class="td-inline-status" aria-live="polite"></span>
                            </div>

                            <div id="container-antitags" class="d-flex flex-wrap gap-1">
                                <?php foreach ( $oProche->getAntiTags() as $antiTag ) : ?>
                                    <span class="td-chip-error" data-tag="<?php echo esc_attr( $antiTag ); ?>">
                                        <span><?php echo esc_html( $antiTag ); ?></span>
                                        <button type="button" class="btn-remove-antitag" aria-label="Retirer <?php echo esc_attr( $antiTag ); ?>">
                                            <span class="material-symbols-outlined" aria-hidden="true">close</span>
                                        </button>
                                    </span>
                                <?php endforeach; ?>
                            </div>

                            <div class="d-flex gap-2">
                                <input type="text" id="input-new-antitag" class="td-input" style="padding: 7px 12px;" placeholder="Ex : Alcool, bibelots...">
                                <button type="button" id="btn-add-antitag" class="td-btn td-btn-outline td-btn-sm flex-shrink-0">Ajouter</button>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Col 3 : Dates à me rappeler -->
                <div class="col-12 col-lg-4">
                    <section class="td-card td-card-top-gold p-4 h-100 d-flex flex-column justify-content-between gap-3">
                        <div class="d-flex flex-column gap-3">
                            <h2 class="td-title-lg mb-0">Dates à me rappeler</h2>

                            <div class="td-event-highlight">
                                <div>
                                    <p class="td-label-md mb-0">Anniversaire</p>
                                    <?php if ( $dateAnniv > 0 ) : ?>
                                        <p class="td-body-sm mb-0 td-tabular">
                                            <?php echo esc_html( wp_date( 'j F', $dateAnniv ) ); ?>
                                            &middot;
                                            <?php echo $daysUntilAnniv === 0 ? "Aujourd'hui !" : 'Dans ' . esc_html( $daysUntilAnniv ) . ' jour' . ( $daysUntilAnniv > 1 ? 's' : '' ); ?>
                                        </p>
                                    <?php else : ?>
                                        <p class="td-body-sm mb-0">Renseignez sa date de naissance à gauche.</p>
                                    <?php endif; ?>
                                </div>
                                <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">notifications_active</span>
                            </div>

                            <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                <?php if ( ! empty( $autresEvts ) ) : ?>
                                    <?php foreach ( $autresEvts as $index => $evt ) :
                                        $evtDate = wp_date( 'j F Y', (int) $evt['date'] );
                                    ?>
                                        <li class="td-event-row">
                                            <div class="min-w-0">
                                                <p class="td-label-md mb-0 text-truncate" style="color: var(--td-primary);"><?php echo esc_html( $evt['label'] ); ?></p>
                                                <p class="td-body-sm td-text-muted mb-0"><?php echo esc_html( $evtDate ); ?></p>
                                            </div>
                                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                <span class="td-badge td-badge-mint" style="padding: 2px 8px; font-size: 11px;">Rappel actif</span>
                                                <button type="button" class="td-icon-btn td-icon-btn-danger delete-evt" data-index="<?php echo esc_attr( $index ); ?>" title="Supprimer cette date" aria-label="Supprimer <?php echo esc_attr( $evt['label'] ); ?>">
                                                    <span class="material-symbols-outlined" style="font-size: 17px;" aria-hidden="true">delete</span>
                                                </button>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <li class="td-body-sm td-text-muted fst-italic text-center py-2">
                                        Aucune date secondaire enregistrée.
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>

                        <button type="button" id="btn-open-modal-date" class="td-btn w-100" style="background: var(--td-surface-variant); color: var(--td-primary);">
                            + Ajouter une date
                        </button>
                    </section>
                </div>

            </div>

            <!-- Pleine largeur : Boîte à idées -->
            <section class="d-flex flex-column gap-3 mt-2">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h2 class="td-headline-sm mb-0">
                        La Boîte à idées de <?php echo esc_html( $prenom ); ?> (<span id="fp-shortlist-count"><?php echo esc_html( count( $publishedShortlist ) ); ?></span>)
                    </h2>
                    <span class="td-body-sm td-text-muted">Sauvegardées pour ses prochains événements</span>
                </div>

                <?php if ( empty( $publishedShortlist ) ) : ?>
                    <div class="td-empty-card">
                        <span class="material-symbols-outlined td-text-muted" style="font-size: 40px;" aria-hidden="true">favorite</span>
                        <p class="td-body-md td-text-muted mb-1">Aucune idée cadeau sauvegardée pour le moment.</p>
                        <a href="<?php echo esc_url( home_url( '/tadaam-resultats/?proche_id=' . $proche_id ) ); ?>" class="td-btn td-btn-mint td-btn-sm">
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">auto_awesome</span>
                            <span>Lancer l'algorithme Giftoom</span>
                        </a>
                    </div>
                <?php else : ?>
                    <div class="row g-4" id="fp-shortlist-grid">
                        <?php foreach ( $publishedShortlist as $oProduit ) :
                            $p_id     = $oProduit->getID();
                            $thumb    = get_the_post_thumbnail_url( $p_id, 'medium' );
                            $isOffert = in_array( $p_id, $offertsIds, true );
                        ?>
                            <div class="col-12 col-md-4 js-shortlist-col" data-pid="<?php echo esc_attr( $p_id ); ?>">
                                <article class="td-card td-card-hover overflow-hidden d-flex flex-column h-100">
                                    <div class="position-relative" style="height: 176px; background: var(--td-surface-variant);">
                                        <?php if ( $thumb ) : ?>
                                            <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $oProduit->getTitre() ); ?>" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
                                        <?php else : ?>
                                            <div class="d-flex align-items-center justify-content-center h-100 td-text-muted">
                                                <span class="material-symbols-outlined" style="font-size: 40px;" aria-hidden="true">redeem</span>
                                            </div>
                                        <?php endif; ?>
                                        <button type="button"
                                                class="td-quick-save-btn is-saved js-remove-idea-btn"
                                                data-pid="<?php echo esc_attr( $p_id ); ?>"
                                                title="Retirer de la Boîte à idées"
                                                aria-label="Retirer <?php echo esc_attr( $oProduit->getTitre() ); ?> des favoris">
                                            <span class="material-symbols-outlined" style="font-size: 19px;" aria-hidden="true">favorite</span>
                                        </button>
                                    </div>
                                    <div class="p-3 d-flex flex-column justify-content-between flex-grow-1 gap-3">
                                        <div>
                                            <h3 class="td-title-md mb-1 text-truncate"><?php echo esc_html( $oProduit->getTitre() ); ?></h3>
                                            <span class="td-title-md td-text-secondary td-tabular"><?php echo esc_html( number_format( $oProduit->getPrix(), 0, ',', ' ' ) ); ?> €</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 pt-2 border-top" style="border-color: var(--td-outline-variant) !important;">
                                            <a href="<?php echo esc_url( home_url( '/fiche-cadeau/?produit_id=' . $p_id . '&proche_id=' . $proche_id ) ); ?>" class="td-btn td-btn-primary td-btn-sm flex-grow-1">Voir / Offrir</a>
                                            <button type="button"
                                                    class="td-btn-offert js-toggle-offert-btn <?php echo $isOffert ? 'is-offert' : ''; ?>"
                                                    data-pid="<?php echo esc_attr( $p_id ); ?>">
                                                <?php echo $isOffert ? 'Déjà offert ✓' : 'Offert ✓'; ?>
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <!-- Modale d'ajout d'événement -->
        <div id="modalAddDate" class="td-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modalFpTitle">
            <div class="td-modal-box">
                <button type="button" class="td-icon-btn td-modal-close" id="closeModal" aria-label="Fermer">
                    <span class="material-symbols-outlined" aria-hidden="true">close</span>
                </button>
                <h3 class="td-headline-sm mb-1" id="modalFpTitle">Nouvel événement</h3>
                <p class="td-body-sm td-text-muted mb-3">
                    Ajouter une date pour <strong><?php echo esc_html( $prenom ); ?></strong>.
                </p>

                <form id="form-add-date" class="d-flex flex-column gap-3">
                    <div>
                        <label for="modal_label" class="td-label-md d-block mb-1">Libellé de l'événement</label>
                        <input type="text" id="modal_label" class="td-input" placeholder="Ex : Anniversaire de mariage..." required>
                    </div>
                    <div>
                        <label for="modal_date" class="td-label-md d-block mb-1">Date</label>
                        <input type="date" id="modal_date" class="td-input" required>
                    </div>
                    <button type="submit" id="btn-submit-date" class="td-btn td-btn-tadaam w-100 mt-1">Enregistrer la date</button>
                </form>
            </div>
        </div>

        <script>
            class cFicheManager {
                constructor() {
                    this.procheId          = document.getElementById('mc_proche_id').value;
                    this.nonce             = document.getElementById('mc_proche_nonce').value;
                    this.saveIdeaNonce     = document.getElementById('mc_save_idea_nonce').value;
                    this.ajaxUrl           = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";

                    this.identityStatus    = document.getElementById('identity-save-status');
                    this.tagStatus         = document.getElementById('tag-save-status');
                    this.antiTagStatus     = document.getElementById('antitag-save-status');
                    this.tagsCountEl       = document.getElementById('fp-tags-count');
                    this.activeTagsBox     = document.getElementById('fp-active-tags');
                    this.tagPicker         = document.getElementById('fp-tag-picker');
                    this.togglePickerBtn   = document.getElementById('btn-toggle-tag-picker');

                    this.budgetMinInput    = document.getElementById('fp_budget_min');
                    this.budgetMaxInput    = document.getElementById('fp_budget_max');

                    this.modal             = document.getElementById('modalAddDate');
                    this.btnOpenModal      = document.getElementById('btn-open-modal-date');
                    this.btnCloseModal     = document.getElementById('closeModal');
                    this.formDate          = document.getElementById('form-add-date');

                    this.antiTagsContainer = document.getElementById('container-antitags');
                    this.antiTagInput      = document.getElementById('input-new-antitag');
                    this.antiTagAddBtn     = document.getElementById('btn-add-antitag');
                    this.antiTags          = [];

                    if (this.antiTagsContainer) {
                        this.antiTagsContainer.querySelectorAll('[data-tag]').forEach(chip => {
                            const val = chip.getAttribute('data-tag');
                            if (val) this.antiTags.push(val);
                        });
                    }

                    this.initEvents();
                }

                setStatus(el, text, mode = 'saved') {
                    if (!el) return;
                    el.textContent = text;
                    el.className = 'td-inline-status is-visible' + (mode !== 'saved' ? ' is-' + mode : '');
                    if (mode === 'saved') {
                        setTimeout(() => {
                            el.className = 'td-inline-status';
                        }, 2200);
                    }
                }

                initEvents() {
                    // Champs inline identité
                    document.querySelectorAll('.mc-updatable').forEach(input => {
                        const evtName = input.tagName === 'SELECT' ? 'change' : 'blur';
                        input.addEventListener(evtName, (e) => this.saveField(e.target));
                        if (input.tagName !== 'SELECT') {
                            input.addEventListener('keydown', (e) => {
                                if (e.key === 'Enter') {
                                    e.preventDefault();
                                    e.target.blur();
                                }
                            });
                        }
                    });

                    // Budget dédié (atomique min/max)
                    [this.budgetMinInput, this.budgetMaxInput].forEach(inp => {
                        if (!inp) return;
                        inp.addEventListener('blur', () => this.saveBudgetDedie());
                        inp.addEventListener('keydown', (e) => {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                inp.blur();
                            }
                        });
                    });

                    // Sélecteur dépliable des passions
                    if (this.togglePickerBtn && this.tagPicker) {
                        this.togglePickerBtn.addEventListener('click', () => {
                            const hidden = this.tagPicker.classList.toggle('d-none');
                            this.togglePickerBtn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                        });
                    }

                    document.querySelectorAll('.mc-tag-pill').forEach(pill => {
                        pill.addEventListener('click', (e) => this.toggleTag(e.currentTarget));
                    });

                    // Anti-tags
                    if (this.antiTagAddBtn && this.antiTagInput) {
                        this.antiTagAddBtn.addEventListener('click', () => this.addAntiTag());
                        this.antiTagInput.addEventListener('keydown', (e) => {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                this.addAntiTag();
                            }
                        });
                    }
                    if (this.antiTagsContainer) {
                        this.antiTagsContainer.addEventListener('click', (e) => {
                            const btn = e.target.closest('.btn-remove-antitag');
                            if (btn) {
                                const chip = btn.closest('[data-tag]');
                                if (chip) this.removeAntiTag(chip.getAttribute('data-tag'));
                            }
                        });
                    }

                    // Modale événements
                    if (this.btnOpenModal && this.modal) {
                        this.btnOpenModal.addEventListener('click', () => this.modal.classList.add('is-open'));
                    }
                    if (this.btnCloseModal && this.modal) {
                        this.btnCloseModal.addEventListener('click', () => this.modal.classList.remove('is-open'));
                    }
                    if (this.modal) {
                        this.modal.addEventListener('click', (e) => {
                            if (e.target === this.modal) this.modal.classList.remove('is-open');
                        });
                    }
                    if (this.formDate) {
                        this.formDate.addEventListener('submit', (e) => this.submitNewDate(e));
                    }

                    // Suppression date
                    document.querySelectorAll('.delete-evt').forEach(btn => {
                        btn.addEventListener('click', (e) => this.deleteEvent(e.currentTarget));
                    });

                    // Shortlist : retirer idée + toggle offert
                    document.querySelectorAll('.js-remove-idea-btn').forEach(btn => {
                        btn.addEventListener('click', (e) => this.removeIdea(e.currentTarget));
                    });
                    document.querySelectorAll('.js-toggle-offert-btn').forEach(btn => {
                        btn.addEventListener('click', (e) => this.toggleOffert(e.currentTarget));
                    });
                }

                async saveField(inputEl) {
                    const fieldName = inputEl.getAttribute('data-field');
                    const newValue  = inputEl.value;
                    this.setStatus(this.identityStatus, 'Enregistrement...', 'saving');

                    const formData = new FormData();
                    formData.append('action', 'mc_update_proche_field');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('field', fieldName);
                    formData.append('value', newValue);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            this.setStatus(this.identityStatus, '✓ Enregistré', 'saved');
                            if (fieldName === 'prenom') {
                                const el = document.getElementById('header-prenom');
                                if (el) el.textContent = newValue;
                            }
                            if (fieldName === 'nom') {
                                const el = document.getElementById('header-nom');
                                if (el) el.textContent = newValue;
                            }
                        } else {
                            this.setStatus(this.identityStatus, (result.data && result.data.message) || 'Erreur', 'error');
                        }
                    } catch (error) {
                        this.setStatus(this.identityStatus, 'Erreur réseau', 'error');
                    }
                }

                async saveBudgetDedie() {
                    const minVal = this.budgetMinInput ? this.budgetMinInput.value.trim() : '';
                    const maxVal = this.budgetMaxInput ? this.budgetMaxInput.value.trim() : '';

                    if (minVal !== '' && maxVal !== '' && parseInt(minVal, 10) > parseInt(maxVal, 10)) {
                        this.setStatus(this.identityStatus, 'Min > Max', 'error');
                        return;
                    }

                    this.setStatus(this.identityStatus, 'Enregistrement...', 'saving');

                    const formData = new FormData();
                    formData.append('action', 'mc_update_proche_field');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('field', 'budgetDedie');
                    formData.append('value', JSON.stringify({ min: minVal, max: maxVal }));

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            this.setStatus(this.identityStatus, '✓ Enregistré', 'saved');
                        } else {
                            this.setStatus(this.identityStatus, (result.data && result.data.message) || 'Erreur', 'error');
                        }
                    } catch (error) {
                        this.setStatus(this.identityStatus, 'Erreur réseau', 'error');
                    }
                }

                syncActiveTagsUI() {
                    const selected = Array.from(document.querySelectorAll('.mc-tag-pill.is-selected'));
                    if (this.tagsCountEl) {
                        this.tagsCountEl.textContent = selected.length + ' / 10';
                    }
                    if (!this.activeTagsBox) return;
                    this.activeTagsBox.innerHTML = '';
                    if (selected.length === 0) {
                        const hint = document.createElement('span');
                        hint.className = 'td-body-sm td-text-muted fst-italic';
                        hint.textContent = 'Aucune passion sélectionnée.';
                        this.activeTagsBox.appendChild(hint);
                        return;
                    }
                    selected.forEach(p => {
                        const chip = document.createElement('span');
                        chip.className = 'td-passion-pill is-selected';
                        chip.style.cursor = 'default';
                        chip.textContent = p.getAttribute('data-term-name') || p.textContent;
                        this.activeTagsBox.appendChild(chip);
                    });
                }

                async toggleTag(pillElement) {
                    const termId   = pillElement.getAttribute('data-term-id');
                    const isActive = pillElement.classList.contains('is-selected');

                    if (!isActive && document.querySelectorAll('.mc-tag-pill.is-selected').length >= 10) {
                        this.setStatus(this.tagStatus, 'Max 10 passions', 'error');
                        return;
                    }

                    this.setStatus(this.tagStatus, '...', 'saving');
                    pillElement.classList.toggle('is-selected', !isActive);
                    this.syncActiveTagsUI();

                    const formData = new FormData();
                    formData.append('action', 'mc_toggle_tag_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('term_id', termId);
                    formData.append('sub_action', isActive ? 'remove' : 'add');

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            this.setStatus(this.tagStatus, '✓', 'saved');
                        } else {
                            pillElement.classList.toggle('is-selected', isActive);
                            this.syncActiveTagsUI();
                            this.setStatus(this.tagStatus, (result.data && result.data.message) || 'Erreur', 'error');
                        }
                    } catch (error) {
                        pillElement.classList.toggle('is-selected', isActive);
                        this.syncActiveTagsUI();
                        this.setStatus(this.tagStatus, 'Erreur réseau', 'error');
                    }
                }

                renderAntiTags() {
                    if (!this.antiTagsContainer) return;
                    this.antiTagsContainer.innerHTML = '';
                    this.antiTags.forEach(tag => {
                        const chip = document.createElement('span');
                        chip.className = 'td-chip-error';
                        chip.setAttribute('data-tag', tag);
                        const txt = document.createElement('span');
                        txt.textContent = tag;
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'btn-remove-antitag';
                        btn.setAttribute('aria-label', 'Retirer ' + tag);
                        const ic = document.createElement('span');
                        ic.className = 'material-symbols-outlined';
                        ic.setAttribute('aria-hidden', 'true');
                        ic.textContent = 'close';
                        btn.appendChild(ic);
                        chip.appendChild(txt);
                        chip.appendChild(btn);
                        this.antiTagsContainer.appendChild(chip);
                    });
                }

                async addAntiTag() {
                    const raw = this.antiTagInput.value.trim();
                    if (!raw) return;
                    if (!this.antiTags.some(t => t.toLowerCase() === raw.toLowerCase())) {
                        this.antiTags.push(raw);
                        this.renderAntiTags();
                        await this.saveAntiTags();
                    }
                    this.antiTagInput.value = '';
                }

                async removeAntiTag(tag) {
                    this.antiTags = this.antiTags.filter(t => t !== tag);
                    this.renderAntiTags();
                    await this.saveAntiTags();
                }

                async saveAntiTags() {
                    this.setStatus(this.antiTagStatus, '...', 'saving');
                    const formData = new FormData();
                    formData.append('action', 'mc_update_antitags_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('antitags', JSON.stringify(this.antiTags));

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            this.antiTags = Array.isArray(result.data.antitags) ? result.data.antitags : this.antiTags;
                            this.renderAntiTags();
                            this.setStatus(this.antiTagStatus, '✓ Enregistré', 'saved');
                        } else {
                            this.setStatus(this.antiTagStatus, 'Erreur', 'error');
                        }
                    } catch (error) {
                        this.setStatus(this.antiTagStatus, 'Erreur réseau', 'error');
                    }
                }

                async submitNewDate(e) {
                    e.preventDefault();
                    const btn = document.getElementById('btn-submit-date');
                    btn.textContent = 'Enregistrement...';
                    btn.disabled = true;

                    const formData = new FormData();
                    formData.append('action', 'mc_add_event_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('label', document.getElementById('modal_label').value);
                    formData.append('date', document.getElementById('modal_date').value);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            window.location.reload();
                        } else {
                            alert((result.data && result.data.message) || "Erreur lors de l'enregistrement.");
                            btn.textContent = 'Enregistrer la date';
                            btn.disabled = false;
                        }
                    } catch (error) {
                        alert('Erreur de connexion.');
                        btn.textContent = 'Enregistrer la date';
                        btn.disabled = false;
                    }
                }

                async deleteEvent(btnEl) {
                    if (!confirm('Voulez-vous vraiment supprimer cet événement ?')) return;
                    const formData = new FormData();
                    formData.append('action', 'mc_remove_event_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('event_index', btnEl.getAttribute('data-index'));

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            window.location.reload();
                        } else {
                            alert((result.data && result.data.message) || 'Erreur.');
                        }
                    } catch (error) {
                        alert('Erreur réseau lors de la suppression.');
                    }
                }

                async removeIdea(btnEl) {
                    const pid = btnEl.getAttribute('data-pid');
                    const col = btnEl.closest('.js-shortlist-col');

                    const formData = new FormData();
                    formData.append('action', 'mc_sauvegarder_idee');
                    formData.append('nonce', this.saveIdeaNonce);
                    formData.append('produit_id', pid);
                    formData.append('proche_id', this.procheId);
                    formData.append('sub_action', 'remove');

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success && col) {
                            col.remove();
                            const countEl = document.getElementById('fp-shortlist-count');
                            if (countEl) {
                                countEl.textContent = String(document.querySelectorAll('.js-shortlist-col').length);
                            }
                        }
                    } catch (error) {
                        alert('Erreur réseau lors du retrait.');
                    }
                }

                async toggleOffert(btnEl) {
                    const pid = btnEl.getAttribute('data-pid');
                    btnEl.disabled = true;

                    const formData = new FormData();
                    formData.append('action', 'mc_toggle_offert_proche');
                    formData.append('nonce', this.nonce);
                    formData.append('proche_id', this.procheId);
                    formData.append('produit_id', pid);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            const isOffert = !!(result.data && result.data.is_offert);
                            btnEl.classList.toggle('is-offert', isOffert);
                            btnEl.textContent = isOffert ? 'Déjà offert ✓' : 'Offert ✓';
                        }
                    } catch (error) {
                        alert('Erreur réseau.');
                    } finally {
                        btnEl.disabled = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cFicheManager();
            });
        </script>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewFicheProche();
