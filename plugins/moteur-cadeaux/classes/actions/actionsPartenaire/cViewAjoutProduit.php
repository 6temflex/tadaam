<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : FORMULAIRE PRODUIT B2B (Vue 12 / 12b Stitch)
// =    (Shortcode [ajouter_produit] + helper partagé pour [modifier_produit])
// =
// ==========================================================

class cViewAjoutProduit
{
    public function __construct()
    {
        add_shortcode( 'ajouter_produit', [ $this, 'renderForm' ] );
    }

    public function renderForm() : string
    {
        return self::renderEditor( null );
    }

    /**
     * Rend l'éditeur produit unifié Stitch (Création si $oProduit === null, Modification sinon).
     */
    public static function renderEditor( ?cProduit $oProduit = null ) : string
    {
        if ( ! is_user_logged_in() || ! current_user_can( 'edit_produits' ) ) {
            return '<div class="td-notice is-error">Accès réservé aux partenaires professionnels.</div>';
        }

        $isEdit       = ( $oProduit !== null && $oProduit->getID() > 0 );
        $user_id      = get_current_user_id();
        $oPro         = new cPartenairePro( [ 'ID' => $user_id ] );
        $shopName     = $oPro->getCompanyName() !== '' ? $oPro->getCompanyName() : wp_get_current_user()->display_name;

        $produitId    = $isEdit ? $oProduit->getID() : 0;
        $titre        = $isEdit ? $oProduit->getTitre() : '';
        $description  = $isEdit ? $oProduit->getDescription() : '';
        $prix         = $isEdit ? $oProduit->getPrix() : 0.0;
        $typeVente    = $isEdit ? $oProduit->getTypeVente() : $oPro->getPreferredSellMode();
        $urlAffil     = $isEdit ? $oProduit->getUrlAffiliation() : '';
        $ageMin       = $isEdit ? $oProduit->getAgeMin() : 0;
        $ageMax       = $isEdit ? $oProduit->getAgeMax() : 99;
        $curStatus    = $isEdit ? (string) get_post_status( $produitId ) : 'pending';
        $thumbUrl     = $isEdit ? (string) get_the_post_thumbnail_url( $produitId, 'large' ) : '';

        $tagsActuels  = [];
        if ( $isEdit ) {
            $rawIds = wp_get_object_terms( $produitId, 'interet', [ 'fields' => 'ids' ] );
            $tagsActuels = is_array( $rawIds ) ? array_map( 'intval', $rawIds ) : [];
        }

        $tree = class_exists( 'cViewAjoutProche' ) ? cViewAjoutProche::getInteretsTree() : [];
        $netInit = $prix > 0 ? number_format( $prix * 0.85, 2, ',', ' ' ) : '0,00';
        $ajaxAction = $isEdit ? 'mc_edit_produit' : 'mc_add_produit';
        $primaryLabel = $isEdit
            ? ( $curStatus === 'draft' ? 'Soumettre pour validation' : 'Mettre à jour le produit' )
            : 'Publier le produit';

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4" id="td-produit-editor">
            <!-- En-tête pastel -->
            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <a href="<?php echo esc_url( home_url( '/mon-catalogue/' ) ); ?>" class="d-inline-flex align-items-center gap-1 td-label-sm td-text-muted text-decoration-none mb-1">
                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_back</span>
                        <span>Retour au catalogue</span>
                    </a>
                    <h1 class="td-headline-lg mb-0"><?php echo $isEdit ? 'Modifier le produit' : 'Proposer un produit'; ?></h1>
                    <p class="td-body-md td-text-muted mb-0">Configurez votre fiche et son ciblage pour maximiser les matchs Giftoom.</p>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                    <button type="button" class="td-btn td-btn-outline js-submit-prod" data-status="draft">Brouillon</button>
                    <button type="button" class="td-btn td-btn-primary js-submit-prod" data-status="pending"><?php echo esc_html( $primaryLabel ); ?></button>
                </div>
            </header>

            <div id="produit-message" class="td-notice mb-0" role="alert" aria-live="polite"></div>

            <form id="form-produit-editor" enctype="multipart/form-data">
                <input type="hidden" id="mc_produit_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mc_produit_action' ) ); ?>">
                <input type="hidden" id="prod_id" value="<?php echo esc_attr( $produitId ); ?>">
                <input type="hidden" id="prod_action" value="<?php echo esc_attr( $ajaxAction ); ?>">
                <input type="hidden" id="prod_typeVente" value="<?php echo esc_attr( $typeVente ); ?>">
                <input type="hidden" id="prod_shop_name" value="<?php echo esc_attr( $shopName ); ?>">

                <div class="row g-4 align-items-start">

                    <!-- Colonne gauche : 3 cartes formulaire -->
                    <div class="col-12 col-lg-7 d-flex flex-column gap-4">

                        <!-- Carte 1 : Informations générales -->
                        <section class="td-card td-card-top-mint p-4 d-flex flex-column gap-3">
                            <h2 class="td-title-lg mb-0">1. Informations générales</h2>

                            <div>
                                <label for="prod_titre" class="td-label-md d-block mb-1">Titre du produit *</label>
                                <input type="text" id="prod_titre" class="td-input" value="<?php echo esc_attr( $titre ); ?>" placeholder="Ex : Duo Café Céramique Grès Moucheté" required>
                            </div>

                            <div>
                                <label for="prod_description" class="td-label-md d-block mb-1">Description courte et émotionnelle</label>
                                <textarea id="prod_description" rows="3" class="td-input" placeholder="Décrivez votre création, sa matière, son histoire..."><?php echo esc_textarea( wp_strip_all_tags( $description ) ); ?></textarea>
                            </div>

                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-sm-6">
                                    <label for="prod_prix" class="td-label-md d-block mb-1">Prix TTC (€) *</label>
                                    <input type="number" id="prod_prix" class="td-input td-tabular" step="0.01" min="0.50" value="<?php echo $prix > 0 ? esc_attr( $prix ) : ''; ?>" placeholder="48.00" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="p-2 px-3 rounded-3 td-label-md td-tabular" id="prod-net-vendeur" style="background: var(--td-secondary-container); color: var(--td-on-secondary-container);">
                                        Net vendeur (85 %) : <span id="prod-net-value"><?php echo esc_html( $netInit ); ?></span> €
                                    </div>
                                </div>
                            </div>

                            <!-- Sélecteur visuel Mode de vente -->
                            <div>
                                <span class="td-label-md d-block mb-2">Mode de vente</span>
                                <div class="row g-2">
                                    <div class="col-12 col-sm-6">
                                        <button type="button" class="td-sell-mode-option js-sell-mode w-100 <?php echo $typeVente === 'direct' ? 'is-active' : ''; ?>" data-mode="direct">
                                            <span class="td-label-lg td-text-primary d-block">Vente Directe</span>
                                            <span class="td-body-sm td-text-muted d-block">Paiement Stripe (commission 15 %)</span>
                                        </button>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <button type="button" class="td-sell-mode-option js-sell-mode w-100 <?php echo $typeVente === 'affiliation' ? 'is-active' : ''; ?>" data-mode="affiliation">
                                            <span class="td-label-lg td-text-primary d-block">Affiliation</span>
                                            <span class="td-body-sm td-text-muted d-block">Redirection vers votre URL</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div id="prod-url-group" class="<?php echo $typeVente === 'affiliation' ? '' : 'd-none'; ?>">
                                <label for="prod_url" class="td-label-md d-block mb-1">Lien produit sur votre boutique (URL)</label>
                                <input type="url" id="prod_url" class="td-input" value="<?php echo esc_url( $urlAffil ); ?>" placeholder="https://www.votre-boutique.com/produit">
                            </div>
                        </section>

                        <!-- Carte 2 : Ciblage Algorithme -->
                        <section class="td-card td-card-top-coral p-4 d-flex flex-column gap-3">
                            <h2 class="td-title-lg mb-0">2. Ciblage Algorithme Giftoom</h2>

                            <div class="row g-3">
                                <div class="col-6">
                                    <label for="prod_ageMin" class="td-label-md d-block mb-1">Âge minimum</label>
                                    <input type="number" id="prod_ageMin" class="td-input td-tabular" min="0" value="<?php echo esc_attr( $ageMin ); ?>">
                                </div>
                                <div class="col-6">
                                    <label for="prod_ageMax" class="td-label-md d-block mb-1">Âge maximum</label>
                                    <input type="number" id="prod_ageMax" class="td-input td-tabular" min="0" value="<?php echo esc_attr( $ageMax ); ?>">
                                </div>
                            </div>

                            <div class="d-flex flex-column gap-2">
                                <span class="td-label-md">Centres d'intérêt associés</span>
                                <div class="d-flex flex-column gap-2" id="prod-tags-tree">
                                    <?php foreach ( $tree as $idx => $branch ) :
                                        $parent = $branch['parent'];
                                        $items  = ! empty( $branch['children'] ) ? $branch['children'] : [ $parent ];
                                        $icon   = class_exists( 'cViewAjoutProche' ) ? cViewAjoutProche::getUniverseIcon( $parent->name ) : 'interests';
                                        $hasSel = false;
                                        foreach ( $items as $it ) {
                                            if ( in_array( (int) $it->term_id, $tagsActuels, true ) ) {
                                                $hasSel = true;
                                                break;
                                            }
                                        }
                                        $isOpen = ( $idx === 0 || $hasSel );
                                    ?>
                                        <div class="td-universe-card <?php echo $isOpen ? 'is-open' : ''; ?>">
                                            <button type="button" class="td-universe-toggle" aria-expanded="<?php echo $isOpen ? 'true' : 'false'; ?>">
                                                <span class="d-flex align-items-center gap-2">
                                                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true"><?php echo esc_html( $icon ); ?></span>
                                                    <span class="td-label-lg"><?php echo esc_html( $parent->name ); ?></span>
                                                </span>
                                                <span class="material-symbols-outlined js-chevron" style="font-size: 20px; color: var(--td-outline);" aria-hidden="true"><?php echo $isOpen ? 'expand_less' : 'expand_more'; ?></span>
                                            </button>
                                            <div class="td-universe-body">
                                                <?php foreach ( $items as $term ) :
                                                    $checked = in_array( (int) $term->term_id, $tagsActuels, true );
                                                ?>
                                                    <button type="button"
                                                            class="td-passion-pill js-prod-tag <?php echo $checked ? 'is-selected' : ''; ?>"
                                                            data-term-id="<?php echo esc_attr( $term->term_id ); ?>"
                                                            data-term-name="<?php echo esc_attr( $term->name ); ?>">
                                                        <?php if ( $checked ) : ?>
                                                            <span class="material-symbols-outlined js-check" aria-hidden="true">check</span>
                                                        <?php endif; ?>
                                                        <span><?php echo esc_html( $term->name ); ?></span>
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </section>

                        <!-- Carte 3 : Visuel produit -->
                        <section class="td-card td-card-top-gold p-4 d-flex flex-column gap-3">
                            <h2 class="td-title-lg mb-0">3. Visuel produit (ratio 4:3)</h2>
                            <label for="prod_image" class="td-dropzone" id="prod-dropzone">
                                <span class="material-symbols-outlined td-text-secondary" style="font-size: 40px;" aria-hidden="true">cloud_upload</span>
                                <span class="td-label-lg td-text-primary d-block mt-1">Glissez-déposez votre photo ici ou cliquez pour choisir</span>
                                <span class="td-body-sm td-text-muted d-block">JPG, PNG ou WEBP · max 2 Mo · 1200×900 px recommandé</span>
                                <span id="prod-file-name" class="td-badge td-badge-mint mt-2 <?php echo $thumbUrl !== '' ? '' : 'd-none'; ?>">
                                    <?php echo $thumbUrl !== '' ? 'Image actuelle conservée' : ''; ?>
                                </span>
                            </label>
                            <input type="file" id="prod_image" accept="image/jpeg,image/png,image/webp" class="d-none">
                        </section>
                    </div>

                    <!-- Colonne droite sticky : Aperçu en direct -->
                    <aside class="col-12 col-lg-5" style="position: sticky; top: 24px;">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <h2 class="td-title-md mb-0">Aperçu en direct dans Giftoom</h2>
                                <span class="td-label-sm td-text-secondary">Temps réel</span>
                            </div>

                            <article class="td-card td-card-top-coral overflow-hidden shadow-sm">
                                <div class="position-relative" style="aspect-ratio: 4 / 3; background: var(--td-surface-variant);">
                                    <img id="live-preview-img"
                                         src="<?php echo esc_url( $thumbUrl ); ?>"
                                         alt="Aperçu produit"
                                         class="<?php echo $thumbUrl !== '' ? '' : 'd-none'; ?>"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                    <div id="live-preview-placeholder" class="d-flex align-items-center justify-content-center h-100 td-text-muted <?php echo $thumbUrl !== '' ? 'd-none' : ''; ?>">
                                        <span class="material-symbols-outlined" style="font-size: 52px;" aria-hidden="true">redeem</span>
                                    </div>
                                    <span class="td-quick-save-btn is-saved" aria-hidden="true" style="cursor: default;">
                                        <span class="material-symbols-outlined" style="font-size: 19px;">favorite</span>
                                    </span>
                                    <span class="td-match-pill td-match-pill-strong">
                                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">local_fire_department</span>
                                        <span>3 Matchs</span>
                                    </span>
                                </div>
                                <div class="p-4 d-flex flex-column gap-3">
                                    <div>
                                        <span class="td-label-sm td-text-muted d-block"><?php echo esc_html( $shopName ); ?></span>
                                        <h3 class="td-title-lg mt-1 mb-2" id="live-preview-title"><?php echo $titre !== '' ? esc_html( $titre ) : 'Nom de votre produit'; ?></h3>
                                        <div class="d-flex flex-wrap gap-1" id="live-preview-tags"></div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-3 border-top" style="border-color: var(--td-outline-variant) !important;">
                                        <span class="td-headline-sm td-text-secondary td-tabular" id="live-preview-price"><?php echo $prix > 0 ? esc_html( number_format( $prix, 0, ',', ' ' ) ) : '—'; ?> €</span>
                                        <span class="td-label-lg td-text-primary">Découvrir →</span>
                                    </div>
                                </div>
                            </article>

                            <div class="p-3 rounded-3 d-flex align-items-start gap-2" style="background: var(--td-tertiary-container); color: var(--td-on-tertiary-container);">
                                <span class="material-symbols-outlined flex-shrink-0" style="font-size: 22px;" aria-hidden="true">lightbulb</span>
                                <div>
                                    <h3 class="td-title-md mb-0">Conseils pour maximiser vos matchs</h3>
                                    <p class="td-body-sm mb-0">Sélectionnez 3 à 5 tags précis et privilégiez une photo lumineuse sans texte incrusté.</p>
                                </div>
                            </div>
                        </div>
                    </aside>

                </div>
            </form>
        </div>

        <script>
            class cProduitEditorApp {
                constructor() {
                    this.ajaxUrl      = "<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>";
                    this.msgBox       = document.getElementById('produit-message');
                    this.titleInput   = document.getElementById('prod_titre');
                    this.priceInput   = document.getElementById('prod_prix');
                    this.modeInput    = document.getElementById('prod_typeVente');
                    this.urlGroup     = document.getElementById('prod-url-group');
                    this.netEl        = document.getElementById('prod-net-value');
                    this.imgInput     = document.getElementById('prod_image');
                    this.dropzone     = document.getElementById('prod-dropzone');
                    this.fileNameEl   = document.getElementById('prod-file-name');

                    this.previewImg   = document.getElementById('live-preview-img');
                    this.previewPh    = document.getElementById('live-preview-placeholder');
                    this.previewTitle = document.getElementById('live-preview-title');
                    this.previewPrice = document.getElementById('live-preview-price');
                    this.previewTags  = document.getElementById('live-preview-tags');

                    this.selectedFile = null;
                    this.initEvents();
                    this.syncPreviewTags();
                }

                initEvents() {
                    if (this.titleInput) {
                        this.titleInput.addEventListener('input', () => {
                            const v = this.titleInput.value.trim();
                            this.previewTitle.textContent = v || 'Nom de votre produit';
                        });
                    }

                    if (this.priceInput) {
                        this.priceInput.addEventListener('input', () => {
                            const p = parseFloat(this.priceInput.value) || 0;
                            if (this.netEl) {
                                this.netEl.textContent = (p * 0.85).toFixed(2).replace('.', ',');
                            }
                            if (this.previewPrice) {
                                this.previewPrice.textContent = (p > 0 ? p.toFixed(0) : '—') + ' €';
                            }
                        });
                    }

                    // Mode de vente visuel
                    document.querySelectorAll('.js-sell-mode').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const mode = btn.getAttribute('data-mode') || 'direct';
                            this.modeInput.value = mode;
                            document.querySelectorAll('.js-sell-mode').forEach(b => b.classList.remove('is-active'));
                            btn.classList.add('is-active');
                            if (this.urlGroup) {
                                this.urlGroup.classList.toggle('d-none', mode !== 'affiliation');
                            }
                        });
                    });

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

                    // Pilules tags
                    document.querySelectorAll('.js-prod-tag').forEach(pill => {
                        pill.addEventListener('click', () => {
                            const sel = pill.classList.toggle('is-selected');
                            const ic  = pill.querySelector('.js-check');
                            if (sel && !ic) {
                                const check = document.createElement('span');
                                check.className = 'material-symbols-outlined js-check';
                                check.setAttribute('aria-hidden', 'true');
                                check.textContent = 'check';
                                pill.prepend(check);
                            } else if (!sel && ic) {
                                ic.remove();
                            }
                            this.syncPreviewTags();
                        });
                    });

                    // Upload & Drag-and-drop
                    if (this.imgInput) {
                        this.imgInput.addEventListener('change', (e) => this.handleFile(e.target.files[0]));
                    }
                    if (this.dropzone) {
                        ['dragenter', 'dragover'].forEach(ev => {
                            this.dropzone.addEventListener(ev, (e) => {
                                e.preventDefault();
                                this.dropzone.classList.add('is-dragover');
                            });
                        });
                        ['dragleave', 'drop'].forEach(ev => {
                            this.dropzone.addEventListener(ev, (e) => {
                                e.preventDefault();
                                this.dropzone.classList.remove('is-dragover');
                            });
                        });
                        this.dropzone.addEventListener('drop', (e) => {
                            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
                                this.handleFile(e.dataTransfer.files[0]);
                            }
                        });
                    }

                    // Boutons soumission (Brouillon / Publier)
                    document.querySelectorAll('.js-submit-prod').forEach(btn => {
                        btn.addEventListener('click', () => this.submit(btn.getAttribute('data-status') || 'pending'));
                    });
                }

                handleFile(file) {
                    if (!file) return;
                    this.selectedFile = file;
                    if (this.fileNameEl) {
                        this.fileNameEl.textContent = file.name;
                        this.fileNameEl.classList.remove('d-none');
                    }
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        if (this.previewImg) {
                            this.previewImg.src = ev.target.result;
                            this.previewImg.classList.remove('d-none');
                        }
                        if (this.previewPh) this.previewPh.classList.add('d-none');
                    };
                    reader.readAsDataURL(file);
                }

                syncPreviewTags() {
                    if (!this.previewTags) return;
                    this.previewTags.innerHTML = '';
                    const selected = Array.from(document.querySelectorAll('.js-prod-tag.is-selected')).slice(0, 3);
                    selected.forEach(p => {
                        const badge = document.createElement('span');
                        badge.className = 'td-badge td-badge-mint';
                        badge.style.padding = '2px 10px';
                        badge.style.fontSize = '12px';
                        badge.textContent = p.getAttribute('data-term-name') || p.textContent.trim();
                        this.previewTags.appendChild(badge);
                    });
                }

                showNotice(msg, type) {
                    this.msgBox.className = 'td-notice mb-0 is-' + type;
                    this.msgBox.textContent = msg;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }

                async submit(status) {
                    const action = document.getElementById('prod_action').value;
                    const btns   = document.querySelectorAll('.js-submit-prod');
                    btns.forEach(b => b.disabled = true);

                    const tagIds = Array.from(document.querySelectorAll('.js-prod-tag.is-selected'))
                        .map(el => el.getAttribute('data-term-id'));

                    const formData = new FormData();
                    formData.append('action', action);
                    formData.append('nonce', document.getElementById('mc_produit_nonce').value);
                    formData.append('produit_id', document.getElementById('prod_id').value);
                    formData.append('titre', this.titleInput.value.trim());
                    formData.append('description', document.getElementById('prod_description').value.trim());
                    formData.append('prix', this.priceInput.value);
                    formData.append('typeVente', this.modeInput.value);
                    formData.append('urlAffiliation', document.getElementById('prod_url').value.trim());
                    formData.append('ageMin', document.getElementById('prod_ageMin').value);
                    formData.append('ageMax', document.getElementById('prod_ageMax').value);
                    formData.append('post_status', status);
                    formData.append('tags_interet', JSON.stringify(tagIds));

                    if (this.selectedFile) {
                        formData.append('image_produit', this.selectedFile);
                    }

                    try {
                        const response = await fetch(this.ajaxUrl, { method: 'POST', body: formData });
                        const result   = await response.json();
                        if (result.success) {
                            this.showNotice(result.data.message, 'success');
                            if (action === 'mc_add_produit') {
                                setTimeout(() => {
                                    window.location.href = '/mon-catalogue/';
                                }, 1400);
                            }
                        } else {
                            this.showNotice((result.data && result.data.message) || 'Une erreur est survenue.', 'error');
                        }
                    } catch (error) {
                        this.showNotice("Erreur réseau lors de l'enregistrement.", 'error');
                    } finally {
                        btns.forEach(b => b.disabled = false);
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', () => new cProduitEditorApp());
        </script>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewAjoutProduit();
