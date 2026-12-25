<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : ASSISTANT AJOUT PROCHE (Vue 05 / 05b Stitch)
// =    (Shortcode [wizard_ajout_proche] + AJAX mc_ajout_proche)
// =
// ==========================================================

class cViewAjoutProche
{
    public function __construct()
    {
        add_shortcode( 'wizard_ajout_proche', [ $this, 'renderForm' ] );
        add_action( 'wp_ajax_mc_ajout_proche', [ $this, 'handleAjaxRequest' ] );
    }

    /**
     * Retourne le nom d'icône Material Symbols associé à un univers de la taxonomie 'interet'.
     */
    public static function getUniverseIcon( string $name ) : string
    {
        $n = mb_strtolower( $name, 'UTF-8' );
        if ( str_contains( $n, 'gastro' ) || str_contains( $n, 'boisson' ) || str_contains( $n, 'cuisine' ) ) {
            return 'restaurant';
        }
        if ( str_contains( $n, 'sport' ) || str_contains( $n, 'aventure' ) || str_contains( $n, 'plein air' ) ) {
            return 'hiking';
        }
        if ( str_contains( $n, 'bien' ) || str_contains( $n, 'beauté' ) || str_contains( $n, 'beaute' ) ) {
            return 'spa';
        }
        if ( str_contains( $n, 'culture' ) || str_contains( $n, 'divert' ) || str_contains( $n, 'lectur' ) ) {
            return 'menu_book';
        }
        if ( str_contains( $n, 'maison' ) || str_contains( $n, 'déco' ) || str_contains( $n, 'deco' ) ) {
            return 'chair';
        }
        if ( str_contains( $n, 'mode' ) || str_contains( $n, 'accessoir' ) ) {
            return 'checkroom';
        }
        if ( str_contains( $n, 'tech' ) || str_contains( $n, 'geek' ) ) {
            return 'devices';
        }
        return 'interests';
    }

    /**
     * Construit l'arborescence hiérarchique (Univers => Enfants) de la taxonomie 'interet'.
     *
     * @return array<int, array{parent: WP_Term, children: array<int, WP_Term>}>
     */
    public static function getInteretsTree() : array
    {
        $allTerms = get_terms( [
            'taxonomy'   => 'interet',
            'hide_empty' => false,
        ] );

        if ( is_wp_error( $allTerms ) || ! is_array( $allTerms ) ) {
            return [];
        }

        $parents  = [];
        $byParent = [];

        foreach ( $allTerms as $term ) {
            if ( (int) $term->parent === 0 ) {
                $parents[] = $term;
            } else {
                $byParent[ (int) $term->parent ][] = $term;
            }
        }

        usort( $parents, fn( $a, $b ) => strcasecmp( $a->name, $b->name ) );

        $tree = [];
        foreach ( $parents as $parent ) {
            $children = $byParent[ (int) $parent->term_id ] ?? [];
            usort( $children, fn( $a, $b ) => strcasecmp( $a->name, $b->name ) );
            $tree[] = [
                'parent'   => $parent,
                'children' => $children,
            ];
        }

        return $tree;
    }

    // =========================================================================
    // PARTIE 1 : L'AFFICHAGE (La Vue Stitch 05 / 05b)
    // =========================================================================
    public function renderForm() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Veuillez vous connecter pour ajouter un proche.</div>';
        }

        $tree = self::getInteretsTree();

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4 mx-auto" style="max-width: 820px;" id="mc-wizard">

            <!-- En-tête léger -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="d-inline-flex align-items-center gap-1 td-label-md td-text-muted text-decoration-none">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
                    <span>Retour à Mes proches</span>
                </a>
                <h1 class="td-headline-sm mb-0">Ajouter un proche</h1>
            </div>

            <!-- Stepper 3 étapes Stitch -->
            <nav aria-label="Progression" class="td-stepper">
                <ol class="td-stepper-list">
                    <li class="td-stepper-item is-active" data-progress="1">
                        <span class="td-stepper-badge is-active" data-badge="1">1</span>
                        <span class="d-none d-sm-inline">1. Identité</span>
                        <span class="d-sm-none">Identité</span>
                    </li>
                    <li class="td-stepper-item" data-progress="2">
                        <span class="td-stepper-badge" data-badge="2">2</span>
                        <span class="d-none d-sm-inline">2. Passions</span>
                        <span class="d-sm-none">Passions</span>
                    </li>
                    <li class="td-stepper-item" data-progress="3">
                        <span class="td-stepper-badge" data-badge="3">3</span>
                        <span class="d-none d-sm-inline">3. Anti-tags &amp; Budget</span>
                        <span class="d-sm-none">Détails</span>
                    </li>
                </ol>
            </nav>

            <!-- Carte principale du Wizard -->
            <section class="td-card p-3 p-md-4 p-lg-5 d-flex flex-column gap-4">
                <div id="mc-form-message" class="td-notice mb-0" role="alert" aria-live="polite"></div>

                <form id="form-ajout-proche" novalidate>
                    <input type="hidden" id="mc_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_ajax_nonce' ) ); ?>">

                    <!-- ÉTAPE 1 : IDENTITÉ -->
                    <div class="td-wizard-step is-active" data-step="1">
                        <div class="border-bottom pb-3 mb-4" style="border-color: var(--td-outline-variant) !important;">
                            <h2 class="td-headline-md mb-1">Pour qui cherchez-vous un cadeau ?</h2>
                            <p class="td-body-md td-text-muted mb-0">Renseignez son identité et son anniversaire pour activer les rappels automatiques.</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="w_prenom" class="td-label-md d-block mb-1">Prénom *</label>
                                <input type="text" id="w_prenom" class="td-input" placeholder="Ex : Camille" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="w_nom" class="td-label-md d-block mb-1">Nom *</label>
                                <input type="text" id="w_nom" class="td-input" placeholder="Ex : Dupont" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="w_lien" class="td-label-md d-block mb-1">Lien de parenté</label>
                                <select id="w_lien" class="td-select">
                                    <option value="conjoint">Conjoint(e)</option>
                                    <option value="famille">Famille (Enfant, Parent...)</option>
                                    <option value="ami">Ami(e)</option>
                                    <option value="collegue">Collègue</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="w_date" class="td-label-md d-block mb-1">Date de naissance (anniversaire)</label>
                                <input type="date" id="w_date" class="td-input">
                                <small class="td-body-sm td-text-muted d-block mt-1">Utilisée pour adapter les idées à son âge et programmer le rappel.</small>
                            </div>
                        </div>
                    </div>

                    <!-- ÉTAPE 2 : PASSIONS (Accordéons hiérarchiques) -->
                    <div class="td-wizard-step" data-step="2">
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 border-bottom pb-3 mb-4" style="border-color: var(--td-outline-variant) !important;">
                            <div>
                                <h2 class="td-headline-md mb-1" id="w_passions_title">Quelles sont ses passions ?</h2>
                                <p class="td-body-md td-text-muted mb-0">Sélectionnez jusqu'à 10 centres d'intérêt dans les univers ci-dessous.</p>
                            </div>
                            <span id="passion-counter" class="td-badge td-badge-gold-solid td-tabular flex-shrink-0">0 / 10 sélectionnés</span>
                        </div>

                        <div class="d-flex flex-column gap-2" id="td-univers-accordion">
                            <?php if ( ! empty( $tree ) ) : ?>
                                <?php foreach ( $tree as $uIdx => $branch ) :
                                    /** @var WP_Term $parent */
                                    $parent   = $branch['parent'];
                                    $children = $branch['children'];
                                    $icon     = self::getUniverseIcon( $parent->name );
                                    $isOpen   = ( $uIdx === 0 );
                                ?>
                                    <div class="td-universe-card <?php echo $isOpen ? 'is-open' : ''; ?>">
                                        <button type="button" class="td-universe-toggle" aria-expanded="<?php echo $isOpen ? 'true' : 'false'; ?>">
                                            <span class="d-flex align-items-center gap-2">
                                                <span class="material-symbols-outlined" style="font-size: 22px; color: <?php echo $isOpen ? 'var(--td-secondary)' : 'var(--td-primary)'; ?>;" aria-hidden="true"><?php echo esc_html( $icon ); ?></span>
                                                <span class="td-title-md"><?php echo esc_html( $parent->name ); ?></span>
                                            </span>
                                            <span class="material-symbols-outlined js-chevron" style="font-size: 22px; color: var(--td-outline);" aria-hidden="true"><?php echo $isOpen ? 'expand_less' : 'expand_more'; ?></span>
                                        </button>
                                        <div class="td-universe-body">
                                            <?php if ( ! empty( $children ) ) : ?>
                                                <?php foreach ( $children as $child ) : ?>
                                                    <button type="button" class="td-passion-pill" data-val="<?php echo esc_attr( $child->term_id ); ?>" data-selected="false">
                                                        <span><?php echo esc_html( $child->name ); ?></span>
                                                    </button>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <button type="button" class="td-passion-pill" data-val="<?php echo esc_attr( $parent->term_id ); ?>" data-selected="false">
                                                    <span><?php echo esc_html( $parent->name ); ?></span>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <p class="td-body-md td-text-muted mb-0">Aucun centre d'intérêt configuré pour le moment.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- ÉTAPE 3 : ANTI-TAGS & BUDGET DÉDIÉ -->
                    <div class="td-wizard-step" data-step="3">
                        <div class="border-bottom pb-3 mb-4" style="border-color: var(--td-outline-variant) !important;">
                            <h2 class="td-headline-md mb-1">Anti-tags &amp; budget dédié</h2>
                            <p class="td-body-md td-text-muted mb-0">Évitez les faux pas et ajustez optionnellement le budget pour ce proche.</p>
                        </div>

                        <div class="d-flex flex-column gap-4">
                            <!-- Anti-tags interactifs -->
                            <div>
                                <label for="w_antitag_input" class="td-title-md d-block mb-1" style="color: var(--td-error);">À éviter absolument (Anti-tags)</label>
                                <p class="td-body-sm td-text-muted mb-2">Tout cadeau contenant ces mots dans son titre ou sa description sera automatiquement exclu.</p>

                                <div class="d-flex flex-wrap gap-2 mb-2" id="w_antitags_list"></div>

                                <div class="d-flex gap-2 mb-2">
                                    <input type="text" id="w_antitag_input" class="td-input" placeholder="Ex : Alcool, parfum, bibelots...">
                                    <button type="button" id="w_antitag_add" class="td-btn td-btn-outline flex-shrink-0">Ajouter</button>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-1">
                                    <span class="td-body-sm td-text-muted me-1">Suggestions :</span>
                                    <?php foreach ( [ 'Alcool', 'Parfums', 'Bibelots', 'Vêtements' ] as $sug ) : ?>
                                        <button type="button" class="td-filter-pill js-antitag-suggest" data-val="<?php echo esc_attr( $sug ); ?>">+ <?php echo esc_html( $sug ); ?></button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Budget dédié optionnel -->
                            <div class="pt-3 border-top" style="border-color: var(--td-outline-variant) !important;">
                                <h3 class="td-title-md mb-1">Budget dédié <span class="td-body-sm td-text-muted fw-normal">(optionnel)</span></h3>
                                <p class="td-body-sm td-text-muted mb-3">Si ces champs restent vides, votre budget global défini dans <strong>Mon profil &amp; Budget</strong> sera utilisé.</p>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label for="w_budget_min" class="td-label-md d-block mb-1">Minimum (€)</label>
                                        <input type="number" id="w_budget_min" class="td-input td-tabular" min="0" placeholder="Ex : 30">
                                    </div>
                                    <div class="col-6">
                                        <label for="w_budget_max" class="td-label-md d-block mb-1">Maximum (€)</label>
                                        <input type="number" id="w_budget_max" class="td-input td-tabular" min="1" placeholder="Ex : 90">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation du Wizard -->
                    <footer class="d-flex align-items-center justify-content-between gap-2 pt-4 mt-4 border-top" style="border-color: var(--td-outline-variant) !important;">
                        <button type="button" class="td-btn td-btn-outline" id="btn-prev" style="visibility: hidden;">
                            ← Précédent
                        </button>
                        <button type="button" class="td-btn td-btn-primary" id="btn-next">
                            Suivant : Passions →
                        </button>
                    </footer>
                </form>
            </section>
        </div>

        <script>
            class cWizardApp {
                constructor() {
                    this.currentStep   = 1;
                    this.totalSteps    = 3;
                    this.selectedTags  = [];
                    this.antiTags      = [];
                    this.ajaxUrl       = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";

                    this.btnNext       = document.getElementById('btn-next');
                    this.btnPrev       = document.getElementById('btn-prev');
                    this.steps         = document.querySelectorAll('.td-wizard-step');
                    this.progressItems = document.querySelectorAll('[data-progress]');
                    this.counterEl     = document.getElementById('passion-counter');
                    this.msgBox        = document.getElementById('mc-form-message');
                    this.passionsTitle = document.getElementById('w_passions_title');

                    this.antiTagInput  = document.getElementById('w_antitag_input');
                    this.antiTagAddBtn = document.getElementById('w_antitag_add');
                    this.antiTagList   = document.getElementById('w_antitags_list');

                    this.initEvents();
                }

                initEvents() {
                    if (this.btnNext) this.btnNext.addEventListener('click', () => this.goNext());
                    if (this.btnPrev) this.btnPrev.addEventListener('click', () => this.goPrev());

                    // Accordéons d'univers
                    document.querySelectorAll('.td-universe-toggle').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const card = btn.closest('.td-universe-card');
                            const open = card.classList.toggle('is-open');
                            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                            const chev = btn.querySelector('.js-chevron');
                            if (chev) chev.textContent = open ? 'expand_less' : 'expand_more';
                        });
                    });

                    // Pilules passions
                    document.querySelectorAll('.td-passion-pill').forEach(pill => {
                        pill.addEventListener('click', () => this.toggleTag(pill));
                    });

                    // Anti-tags
                    if (this.antiTagAddBtn && this.antiTagInput) {
                        this.antiTagAddBtn.addEventListener('click', () => this.addAntiTag(this.antiTagInput.value));
                        this.antiTagInput.addEventListener('keydown', (e) => {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                this.addAntiTag(this.antiTagInput.value);
                            }
                        });
                    }
                    document.querySelectorAll('.js-antitag-suggest').forEach(btn => {
                        btn.addEventListener('click', () => this.addAntiTag(btn.getAttribute('data-val') || ''));
                    });
                    if (this.antiTagList) {
                        this.antiTagList.addEventListener('click', (e) => {
                            const btn = e.target.closest('.js-remove-antitag');
                            if (btn) {
                                this.removeAntiTag(btn.getAttribute('data-tag') || '');
                            }
                        });
                    }
                }

                showMessage(text, type = 'error') {
                    if (!this.msgBox) return;
                    this.msgBox.className = 'td-notice mb-0 is-' + type;
                    this.msgBox.textContent = text;
                }

                clearMessage() {
                    if (!this.msgBox) return;
                    this.msgBox.className = 'td-notice mb-0';
                    this.msgBox.textContent = '';
                }

                toggleTag(pill) {
                    const val = pill.getAttribute('data-val');
                    const isSelected = this.selectedTags.includes(val);

                    if (isSelected) {
                        this.selectedTags = this.selectedTags.filter(t => t !== val);
                        pill.classList.remove('is-selected');
                        pill.setAttribute('data-selected', 'false');
                        const checkIcon = pill.querySelector('.js-check');
                        if (checkIcon) checkIcon.remove();
                    } else {
                        if (this.selectedTags.length >= 10) {
                            this.showMessage("Maximum 10 centres d'intérêt par proche.", 'warning');
                            return;
                        }
                        this.clearMessage();
                        this.selectedTags.push(val);
                        pill.classList.add('is-selected');
                        pill.setAttribute('data-selected', 'true');
                        const icon = document.createElement('span');
                        icon.className = 'material-symbols-outlined js-check';
                        icon.setAttribute('aria-hidden', 'true');
                        icon.textContent = 'check';
                        pill.prepend(icon);
                    }

                    if (this.counterEl) {
                        this.counterEl.textContent = this.selectedTags.length + ' / 10 sélectionnés';
                    }
                }

                addAntiTag(raw) {
                    const clean = raw.trim();
                    if (!clean) return;
                    if (!this.antiTags.some(t => t.toLowerCase() === clean.toLowerCase())) {
                        this.antiTags.push(clean);
                        this.renderAntiTags();
                    }
                    if (this.antiTagInput) this.antiTagInput.value = '';
                }

                removeAntiTag(tag) {
                    this.antiTags = this.antiTags.filter(t => t !== tag);
                    this.renderAntiTags();
                }

                renderAntiTags() {
                    if (!this.antiTagList) return;
                    this.antiTagList.innerHTML = '';
                    this.antiTags.forEach(tag => {
                        const chip = document.createElement('span');
                        chip.className = 'td-chip-error';
                        const txt = document.createElement('span');
                        txt.textContent = tag;
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'js-remove-antitag';
                        btn.setAttribute('data-tag', tag);
                        btn.setAttribute('aria-label', 'Retirer ' + tag);
                        const ic = document.createElement('span');
                        ic.className = 'material-symbols-outlined';
                        ic.setAttribute('aria-hidden', 'true');
                        ic.textContent = 'close';
                        btn.appendChild(ic);
                        chip.appendChild(txt);
                        chip.appendChild(btn);
                        this.antiTagList.appendChild(chip);
                    });
                }

                goNext() {
                    this.clearMessage();

                    if (this.currentStep === 1) {
                        const prenom = document.getElementById('w_prenom').value.trim();
                        const nom    = document.getElementById('w_nom').value.trim();
                        if (!prenom || !nom) {
                            this.showMessage('Le prénom et le nom sont obligatoires.', 'error');
                            return;
                        }
                        if (this.passionsTitle) {
                            this.passionsTitle.textContent = 'Quelles sont les passions de ' + prenom + ' ?';
                        }
                    }

                    if (this.currentStep < this.totalSteps) {
                        this.currentStep++;
                        this.updateUI();
                    } else {
                        this.submitForm();
                    }
                }

                goPrev() {
                    this.clearMessage();
                    if (this.currentStep > 1) {
                        this.currentStep--;
                        this.updateUI();
                    }
                }

                updateUI() {
                    this.steps.forEach(step => {
                        step.classList.toggle('is-active', parseInt(step.getAttribute('data-step'), 10) === this.currentStep);
                    });

                    this.progressItems.forEach(item => {
                        const num   = parseInt(item.getAttribute('data-progress'), 10);
                        const badge = item.querySelector('[data-badge]');
                        item.classList.remove('is-active', 'is-done');
                        if (badge) badge.classList.remove('is-active', 'is-done');

                        if (num < this.currentStep) {
                            item.classList.add('is-done');
                            if (badge) {
                                badge.classList.add('is-done');
                                badge.innerHTML = '<span class="material-symbols-outlined" style="font-size:16px;" aria-hidden="true">check</span>';
                            }
                        } else if (num === this.currentStep) {
                            item.classList.add('is-active');
                            if (badge) {
                                badge.classList.add('is-active');
                                badge.textContent = String(num);
                            }
                        } else if (badge) {
                            badge.textContent = String(num);
                        }
                    });

                    this.btnPrev.style.visibility = (this.currentStep === 1) ? 'hidden' : 'visible';
                    if (this.currentStep === 1) {
                        this.btnNext.textContent = 'Suivant : Passions →';
                        this.btnNext.className   = 'td-btn td-btn-primary';
                    } else if (this.currentStep === 2) {
                        this.btnNext.textContent = 'Suivant : Anti-tags & Budget →';
                        this.btnNext.className   = 'td-btn td-btn-primary';
                    } else {
                        this.btnNext.textContent = 'Créer la fiche & Sauvegarder';
                        this.btnNext.className   = 'td-btn td-btn-tadaam';
                    }
                }

                async submitForm() {
                    const bMin = document.getElementById('w_budget_min').value.trim();
                    const bMax = document.getElementById('w_budget_max').value.trim();
                    if (bMin !== '' && bMax !== '' && parseInt(bMin, 10) > parseInt(bMax, 10)) {
                        this.showMessage('Le budget minimum ne peut pas dépasser le budget maximum.', 'error');
                        return;
                    }

                    // Récupère aussi un anti-tag saisi mais pas encore ajouté
                    if (this.antiTagInput && this.antiTagInput.value.trim() !== '') {
                        this.addAntiTag(this.antiTagInput.value);
                    }

                    this.btnNext.textContent = 'Enregistrement...';
                    this.btnNext.disabled    = true;

                    const formData = new FormData();
                    formData.append('action', 'mc_ajout_proche');
                    formData.append('nonce', document.getElementById('mc_nonce').value);
                    formData.append('prenom', document.getElementById('w_prenom').value.trim());
                    formData.append('nom', document.getElementById('w_nom').value.trim());
                    formData.append('lien', document.getElementById('w_lien').value);
                    formData.append('date', document.getElementById('w_date').value);
                    formData.append('tags', JSON.stringify(this.selectedTags));
                    formData.append('antitags', this.antiTags.join(','));
                    formData.append('budget_min', bMin);
                    formData.append('budget_max', bMax);

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();

                        if (result.success) {
                            this.showMessage('Profil enregistré avec succès ! Redirection...', 'success');
                            if (result.data && result.data.proche_id) {
                                setTimeout(() => {
                                    window.location.href = '/fiche-proche/?id=' + encodeURIComponent(result.data.proche_id);
                                }, 700);
                            }
                        } else {
                            this.showMessage((result.data && result.data.message) || 'Une erreur est survenue.', 'error');
                        }
                    } catch (error) {
                        this.showMessage('Erreur de connexion au serveur.', 'error');
                    } finally {
                        this.btnNext.textContent = 'Créer la fiche & Sauvegarder';
                        this.btnNext.disabled    = false;
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                new cWizardApp();
            });
        </script>
        <?php
        return (string) ob_get_clean();
    }

    // =========================================================================
    // PARTIE 2 : LE TRAITEMENT (Le Contrôleur AJAX)
    // =========================================================================
    public function handleAjaxRequest() : void
    {
        if ( ! is_user_logged_in() ) {
            wp_send_json_error( [ 'message' => 'Veuillez vous connecter pour ajouter un proche.' ] );
            exit;
        }
        check_ajax_referer( 'mc_ajax_nonce', 'nonce' );

        $prenom  = sanitize_text_field( wp_unslash( $_POST['prenom'] ?? '' ) );
        $nom     = sanitize_text_field( wp_unslash( $_POST['nom'] ?? '' ) );
        $lien    = sanitize_text_field( wp_unslash( $_POST['lien'] ?? '' ) );
        $dateEvt = sanitize_text_field( wp_unslash( $_POST['date'] ?? '' ) );

        $antitags_str = sanitize_text_field( wp_unslash( $_POST['antitags'] ?? '' ) );
        $antitags_arr = array_values( array_filter( array_map( 'trim', explode( ',', $antitags_str ) ) ) );

        $tags_json = wp_unslash( $_POST['tags'] ?? '[]' );
        $tags_arr  = json_decode( $tags_json, true );
        if ( ! is_array( $tags_arr ) ) {
            $tags_arr = [];
        }
        $tags_arr = array_slice( array_values( array_unique( array_filter( array_map( 'intval', $tags_arr ) ) ) ), 0, 10 );

        if ( empty( $prenom ) || empty( $nom ) ) {
            wp_send_json_error( [ 'message' => 'Le nom et le prénom sont obligatoires.' ] );
            exit;
        }

        $ts = ! empty( $dateEvt ) ? strtotime( $dateEvt ) : 0;
        $ts = ( $ts !== false ) ? (int) $ts : 0;

        // Budget dédié optionnel
        $rawMin      = trim( sanitize_text_field( wp_unslash( $_POST['budget_min'] ?? '' ) ) );
        $rawMax      = trim( sanitize_text_field( wp_unslash( $_POST['budget_max'] ?? '' ) ) );
        $budgetDedie = null;
        if ( $rawMin !== '' || $rawMax !== '' ) {
            $bMin = ( $rawMin !== '' ) ? max( 0, (int) $rawMin ) : 0;
            $bMax = ( $rawMax !== '' ) ? max( 0, (int) $rawMax ) : max( $bMin, 150 );
            if ( $bMin > $bMax ) {
                wp_send_json_error( [ 'message' => 'Le budget minimum ne peut pas dépasser le budget maximum.' ] );
                exit;
            }
            $budgetDedie = [ 'min' => $bMin, 'max' => $bMax ];
        }

        $args = [
            'prenom'           => $prenom,
            'nom'              => $nom,
            'lienParente'      => $lien,
            'dateAnniversaire' => $ts,
            'antiTags'         => $antitags_arr,
            'tags_interet'     => $tags_arr,
        ];
        if ( $budgetDedie !== null ) {
            $args['budgetDedie'] = $budgetDedie;
        }

        $result = cProche::create( $args, get_current_user_id() );

        if ( $result > 0 ) {
            wp_send_json_success( [
                'message'   => 'Proche créé avec succès.',
                'proche_id' => $result,
            ] );
        } else {
            wp_send_json_error( [ 'message' => 'Erreur lors de la création en base de données.' ] );
        }
        exit;
    }
}

new cViewAjoutProche();
