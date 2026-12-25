<?php
/*
Template Name: Page Contact
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$contact_email = function_exists( 'tadaam_get_contact_email' ) ? tadaam_get_contact_email() : 'dev@6tem9.com';
$prefill_name  = '';
$prefill_email = '';

if ( is_user_logged_in() ) {
    $current_user  = wp_get_current_user();
    $prefill_name  = trim( (string) $current_user->display_name );
    $prefill_email = trim( (string) $current_user->user_email );
}

$motif_options = [
    [
        'value' => 'membre',
        'label' => 'Membre / Question',
        'icon'  => 'card_giftcard',
    ],
    [
        'value' => 'partenaire',
        'label' => 'Partenaire / Créateur',
        'icon'  => 'storefront',
    ],
    [
        'value' => 'presse',
        'label' => 'Presse & Partenariat',
        'icon'  => 'campaign',
    ],
    [
        'value' => 'rgpd',
        'label' => 'Données personnelles (RGPD)',
        'icon'  => 'shield_person',
    ],
];

get_header();
?>

<main class="flex-grow-1">
    <!-- En-tête doux et accueillant (Stitch 20 / 20b) -->
    <section class="td-contact-hero position-relative overflow-hidden">
        <div class="td-blob td-blob-gold" aria-hidden="true"></div>
        <div class="td-blob td-blob-mint" aria-hidden="true"></div>

        <div class="td-container td-relative-z text-center d-flex flex-column align-items-center gap-3 py-5">
            <div class="td-badge td-badge-mint">
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">schedule</span>
                <span>Réponse sous 24 h ouvrées</span>
            </div>

            <h1 class="td-display-lg td-text-balance mb-0" style="max-width: 720px;">
                Contactez l'équipe Giftoom
            </h1>

            <p class="td-body-lg td-text-muted td-text-pretty mb-0" style="max-width: 640px;">
                Une question sur un proche, une commande, un partenariat créateur ou vos données ? Écrivez-nous.
            </p>
        </div>
    </section>

    <!-- Grille 2 colonnes desktop (formulaire en premier sur mobile comme 20b) -->
    <section class="td-container py-5">
        <div class="td-contact-grid">

            <!-- Colonne infos & raccourcis (ordre 2 mobile, ordre 1 desktop) -->
            <aside class="td-contact-aside">
                <div class="td-card p-4 p-md-4 d-flex flex-column gap-4">
                    <div class="d-flex flex-column gap-1">
                        <span class="td-label-md text-uppercase td-text-secondary" style="letter-spacing: 0.05em;">Nos coordonnées</span>
                        <h2 class="td-headline-sm mb-0">Une équipe humaine à votre écoute</h2>
                    </div>

                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        <li class="d-flex align-items-start gap-3">
                            <span class="td-contact-icon td-contact-icon-coral" aria-hidden="true">
                                <span class="material-symbols-outlined" style="font-size: 20px;">mail</span>
                            </span>
                            <div class="d-flex flex-column">
                                <span class="td-label-md td-text-muted">E-mail direct</span>
                                <a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>" class="td-title-sm td-text-navy text-decoration-none">
                                    <?php echo esc_html( $contact_email ); ?>
                                </a>
                            </div>
                        </li>

                        <li class="d-flex align-items-start gap-3">
                            <span class="td-contact-icon td-contact-icon-gold" aria-hidden="true">
                                <span class="material-symbols-outlined" style="font-size: 20px;">schedule</span>
                            </span>
                            <div class="d-flex flex-column">
                                <span class="td-label-md td-text-muted">Horaires</span>
                                <span class="td-title-sm td-text-navy">Lundi – Vendredi, 9h–18h</span>
                            </div>
                        </li>

                        <li class="d-flex align-items-start gap-3">
                            <span class="td-contact-icon td-contact-icon-mint" aria-hidden="true">
                                <span class="material-symbols-outlined" style="font-size: 20px;">bolt</span>
                            </span>
                            <div class="d-flex flex-column">
                                <span class="td-label-md td-text-muted">Délai moyen de réponse</span>
                                <span class="td-title-sm td-text-navy">Sous 24 h ouvrées</span>
                            </div>
                        </li>

                        <li class="d-flex align-items-start gap-3">
                            <span class="td-contact-icon td-contact-icon-navy" aria-hidden="true">
                                <span class="material-symbols-outlined" style="font-size: 20px;">location_on</span>
                            </span>
                            <div class="d-flex flex-column">
                                <span class="td-label-md td-text-muted">Localisation</span>
                                <span class="td-title-sm td-text-navy">Balma / Toulouse (6tem9)</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- 3 cartes raccourcis cliquables -->
                <div class="d-flex flex-column gap-2">
                    <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>" class="td-contact-shortcut">
                        <div class="d-flex align-items-center gap-3">
                            <span class="td-contact-icon td-contact-icon-mint" aria-hidden="true">
                                <span class="material-symbols-outlined" style="font-size: 20px;">storefront</span>
                            </span>
                            <div class="d-flex flex-column">
                                <span class="td-title-sm td-text-navy">Vous êtes créateur ou marchand ?</span>
                                <span class="td-body-sm td-text-muted">Découvrez l'espace Giftoom Pro</span>
                            </div>
                        </div>
                        <span class="material-symbols-outlined td-contact-shortcut-arrow" aria-hidden="true">arrow_forward</span>
                    </a>

                    <a href="<?php echo esc_url( home_url( '/politique-de-confidentialite/' ) ); ?>" class="td-contact-shortcut">
                        <div class="d-flex align-items-center gap-3">
                            <span class="td-contact-icon td-contact-icon-navy" aria-hidden="true">
                                <span class="material-symbols-outlined" style="font-size: 20px;">shield_person</span>
                            </span>
                            <div class="d-flex flex-column">
                                <span class="td-title-sm td-text-navy">Questions RGPD &amp; données</span>
                                <span class="td-body-sm td-text-muted">Consulter notre politique de confidentialité</span>
                            </div>
                        </div>
                        <span class="material-symbols-outlined td-contact-shortcut-arrow" aria-hidden="true">arrow_forward</span>
                    </a>

                    <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-contact-shortcut">
                        <div class="d-flex align-items-center gap-3">
                            <span class="td-contact-icon td-contact-icon-coral" aria-hidden="true">
                                <span class="material-symbols-outlined" style="font-size: 20px;">login</span>
                            </span>
                            <div class="d-flex flex-column">
                                <span class="td-title-sm td-text-navy">Déjà membre Giftoom ?</span>
                                <span class="td-body-sm td-text-muted">Accédez à vos proches et boîtes à idées</span>
                            </div>
                        </div>
                        <span class="material-symbols-outlined td-contact-shortcut-arrow" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </aside>

            <!-- Colonne formulaire (ordre 1 mobile, ordre 2 desktop) -->
            <div class="td-contact-form-col">
                <div class="td-card p-4 p-md-5 d-flex flex-column gap-4">
                    <div class="d-flex flex-column gap-1">
                        <h2 id="contact-form-title" class="td-headline-md mb-0">Envoyez-nous un message</h2>
                        <p class="td-body-md td-text-muted mb-0">
                            Sélectionnez le motif de votre demande pour que votre message arrive directement au bon interlocuteur.
                        </p>
                    </div>

                    <div id="contact-form-message" class="td-notice mb-0" role="status" aria-live="polite"></div>

                    <form id="form-contact-tadaam" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" aria-labelledby="contact-form-title" class="d-flex flex-column gap-4" novalidate>
                        <!-- Honeypot anti-spam invisible pour les utilisateurs et lecteurs d'écran -->
                        <div class="visually-hidden" aria-hidden="true">
                            <label for="contact_website">Ne pas remplir ce champ</label>
                            <input type="text" id="contact_website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Sélecteur visuel du motif (4 options radio) -->
                        <fieldset class="td-fieldset border-0 p-0 m-0">
                            <legend class="td-label-lg td-text-navy mb-2">Motif de votre message</legend>
                            <div class="td-radio-pill-grid">
                                <?php foreach ( $motif_options as $index => $opt ) : ?>
                                    <?php $radio_id = 'contact_motif_' . $opt['value']; ?>
                                    <div class="td-radio-pill-item">
                                        <input
                                            type="radio"
                                            id="<?php echo esc_attr( $radio_id ); ?>"
                                            name="motif"
                                            value="<?php echo esc_attr( $opt['value'] ); ?>"
                                            class="visually-hidden td-radio-pill-input"
                                            <?php checked( $index === 0 ); ?>
                                        >
                                        <label for="<?php echo esc_attr( $radio_id ); ?>" class="td-radio-pill">
                                            <span class="material-symbols-outlined td-radio-pill-icon" aria-hidden="true"><?php echo esc_html( $opt['icon'] ); ?></span>
                                            <span class="td-label-md td-text-navy"><?php echo esc_html( $opt['label'] ); ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>

                        <!-- Nom complet & Adresse e-mail -->
                        <div class="row g-3">
                            <div class="col-12 col-sm-6 d-flex flex-column gap-1">
                                <label for="contact_nom" class="td-label-lg td-text-navy">Nom complet <span aria-hidden="true">*</span></label>
                                <div class="td-input-group-icon">
                                    <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">person</span>
                                    <input
                                        type="text"
                                        id="contact_nom"
                                        name="nom"
                                        class="td-input has-icon-left"
                                        placeholder="Sophie Martin"
                                        value="<?php echo esc_attr( $prefill_name ); ?>"
                                        autocomplete="name"
                                        minlength="2"
                                        enterkeyhint="next"
                                        required
                                        aria-invalid="false"
                                        data-error="contact-nom-error"
                                    >
                                </div>
                                <p id="contact-nom-error" class="td-field-error">Veuillez indiquer votre nom complet (2 caractères minimum).</p>
                            </div>

                            <div class="col-12 col-sm-6 d-flex flex-column gap-1">
                                <label for="contact_email" class="td-label-lg td-text-navy">Adresse e-mail <span aria-hidden="true">*</span></label>
                                <div class="td-input-group-icon">
                                    <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">mail</span>
                                    <input
                                        type="email"
                                        id="contact_email"
                                        name="email"
                                        class="td-input has-icon-left"
                                        placeholder="sophie@exemple.fr"
                                        value="<?php echo esc_attr( $prefill_email ); ?>"
                                        autocomplete="email"
                                        autocorrect="off"
                                        autocapitalize="none"
                                        spellcheck="false"
                                        enterkeyhint="next"
                                        required
                                        aria-invalid="false"
                                        data-error="contact-email-error"
                                    >
                                </div>
                                <p id="contact-email-error" class="td-field-error">Veuillez saisir une adresse e-mail valide (ex. nom@domaine.fr).</p>
                            </div>
                        </div>

                        <!-- Sujet -->
                        <div class="d-flex flex-column gap-1">
                            <label for="contact_sujet" class="td-label-lg td-text-navy">Sujet <span aria-hidden="true">*</span></label>
                            <input
                                type="text"
                                id="contact_sujet"
                                name="sujet"
                                class="td-input"
                                placeholder="Ex : Question sur le suivi d'une commande cadeau"
                                minlength="3"
                                enterkeyhint="next"
                                required
                                aria-invalid="false"
                                data-error="contact-sujet-error"
                            >
                            <p id="contact-sujet-error" class="td-field-error">Veuillez préciser le sujet (3 caractères minimum).</p>
                        </div>

                        <!-- Message -->
                        <div class="d-flex flex-column gap-1">
                            <label for="contact_message" class="td-label-lg td-text-navy">Message <span aria-hidden="true">*</span></label>
                            <textarea
                                id="contact_message"
                                name="message"
                                rows="5"
                                class="td-input td-textarea"
                                placeholder="Décrivez votre demande avec le plus de précisions possible..."
                                minlength="10"
                                maxlength="5000"
                                required
                                aria-invalid="false"
                                data-error="contact-message-error"
                            ></textarea>
                            <p id="contact-message-error" class="td-field-error">Veuillez saisir un message d'au moins 10 caractères.</p>
                        </div>

                        <!-- Consentement RGPD -->
                        <div class="d-flex flex-column gap-1">
                            <div class="d-flex align-items-start gap-2">
                                <input
                                    type="checkbox"
                                    id="contact_rgpd"
                                    name="rgpd"
                                    value="1"
                                    class="td-checkbox mt-1 flex-shrink-0"
                                    required
                                    aria-invalid="false"
                                    data-error="contact-rgpd-error"
                                >
                                <label for="contact_rgpd" class="td-body-sm td-text-muted mb-0" style="cursor: pointer;">
                                    J'accepte que mes informations soient utilisées pour traiter ma demande conformément à la <a href="<?php echo esc_url( home_url( '/politique-de-confidentialite/' ) ); ?>" class="td-text-secondary text-decoration-underline">politique de confidentialité</a>.
                                </label>
                            </div>
                            <p id="contact-rgpd-error" class="td-field-error">Veuillez accepter la politique de confidentialité pour envoyer votre demande.</p>
                        </div>

                        <!-- Bouton d'envoi -->
                        <div class="d-flex flex-column gap-2">
                            <button type="submit" id="btn-contact-submit" class="td-btn td-btn-primary td-btn-lg td-btn-block">
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">send</span>
                                <span id="btn-contact-submit-label">Envoyer mon message</span>
                            </button>
                            <p class="td-body-sm td-text-muted text-center mb-0">
                                Vos données ne sont jamais revendues ni partagées à des tiers commerciaux.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section>
</main>

<?php
get_footer();
