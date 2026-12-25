<?php
/*
Template Name: Page Mot de passe oublié
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$action     = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '';
$reset_key  = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : '';
$reset_user = isset( $_GET['login'] ) ? sanitize_user( wp_unslash( $_GET['login'] ), true ) : '';

$is_reset_mode = ( $action === 'rp' && $reset_key !== '' && $reset_user !== '' );
$key_valid     = false;

if ( $is_reset_mode ) {
    $checked   = check_password_reset_key( $reset_key, $reset_user );
    $key_valid = ! is_wp_error( $checked );
}

get_header();
?>

<main class="td-gradient-pastel td-auth-wrap flex-grow-1">
    <div class="td-blob td-blob-gold" aria-hidden="true"></div>
    <div class="td-blob td-blob-mint" aria-hidden="true"></div>

    <div class="td-auth-card td-relative-z d-flex flex-column gap-4">
        <?php if ( $is_reset_mode ) : ?>
            <div class="d-flex flex-column gap-1 text-center">
                <div class="td-badge td-badge-mint align-self-center mb-1">
                    <span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">key</span>
                    <span>Sécurité du compte</span>
                </div>
                <h1 class="td-headline-lg mb-0 td-text-balance">Nouveau mot de passe</h1>
                <p class="td-body-md td-text-muted mb-0 td-text-pretty">
                    Choisissez un nouveau mot de passe d'au moins 8 caractères pour sécuriser votre compte.
                </p>
            </div>

            <?php if ( ! $key_valid ) : ?>
                <div class="td-notice is-error mb-0 text-center" role="alert">
                    Ce lien de réinitialisation est invalide ou a expiré. Veuillez effectuer une nouvelle demande.
                </div>
                <a href="<?php echo esc_url( home_url( '/mot-de-passe-oublie/' ) ); ?>" class="td-btn td-btn-primary td-btn-lg td-btn-block">
                    Demander un nouveau lien
                </a>
            <?php else : ?>
                <form id="form-reset-password" class="d-flex flex-column gap-3" novalidate>
                    <input type="hidden" name="key" value="<?php echo esc_attr( $reset_key ); ?>">
                    <input type="hidden" name="login" value="<?php echo esc_attr( $reset_user ); ?>">

                    <div id="reset-pwd-message" class="td-notice mb-0" role="status" aria-live="polite"></div>

                    <div class="d-flex flex-column gap-1">
                        <label for="reset-password-new" class="td-label-md td-text-navy">Nouveau mot de passe (8 caractères min.)</label>
                        <div class="td-input-group-icon">
                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">lock</span>
                            <input
                                id="reset-password-new"
                                name="password"
                                type="password"
                                class="td-input has-icon-left has-icon-right"
                                placeholder="8 caractères minimum"
                                minlength="8"
                                autocomplete="new-password"
                                enterkeyhint="next"
                                required
                                aria-invalid="false"
                            >
                            <button
                                type="button"
                                class="td-password-toggle js-toggle-password"
                                data-target="reset-password-new"
                                aria-label="Afficher le mot de passe"
                                aria-pressed="false"
                            >
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-1">
                        <label for="reset-password-confirm" class="td-label-md td-text-navy">Confirmer le mot de passe</label>
                        <div class="td-input-group-icon">
                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">lock_reset</span>
                            <input
                                id="reset-password-confirm"
                                name="password_confirm"
                                type="password"
                                class="td-input has-icon-left has-icon-right"
                                placeholder="Répétez le mot de passe"
                                minlength="8"
                                autocomplete="new-password"
                                enterkeyhint="done"
                                required
                                aria-invalid="false"
                            >
                            <button
                                type="button"
                                class="td-password-toggle js-toggle-password"
                                data-target="reset-password-confirm"
                                aria-label="Afficher le mot de passe"
                                aria-pressed="false"
                            >
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" id="btn-reset-pwd" class="td-btn td-btn-primary td-btn-lg td-btn-block mt-1">
                        Enregistrer mon nouveau mot de passe
                    </button>
                </form>
            <?php endif; ?>
        <?php else : ?>
            <div class="d-flex flex-column gap-1 text-center">
                <div class="td-badge td-badge-gold align-self-center mb-1">
                    <span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">lock_reset</span>
                    <span>Récupération de compte</span>
                </div>
                <h1 class="td-headline-lg mb-0 td-text-balance">Mot de passe oublié ?</h1>
                <p class="td-body-md td-text-muted mb-0 td-text-pretty">
                    Indiquez votre adresse e-mail ou votre identifiant. Nous vous enverrons un lien pour réinitialiser votre mot de passe.
                </p>
            </div>

            <?php if ( is_user_logged_in() ) : ?>
                <div class="td-notice is-success mb-0 text-center">
                    Vous êtes déjà connecté à votre compte Giftoom.
                </div>
                <a href="<?php echo esc_url( home_url( '/espace-personnel-tableau-de-bord/' ) ); ?>" class="td-btn td-btn-primary td-btn-lg td-btn-block">
                    Accéder à mon espace
                </a>
            <?php else : ?>
                <form id="form-lost-password" class="d-flex flex-column gap-3" novalidate>
                    <div id="lost-pwd-message" class="td-notice mb-0" role="status" aria-live="polite"></div>

                    <div class="d-flex flex-column gap-1">
                        <label for="lost-pwd-login" class="td-label-md td-text-navy">Adresse e-mail ou identifiant</label>
                        <div class="td-input-group-icon">
                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">mail</span>
                            <input
                                id="lost-pwd-login"
                                name="user_login"
                                type="text"
                                class="td-input has-icon-left"
                                placeholder="sophie@exemple.fr"
                                autocomplete="username"
                                autocorrect="off"
                                autocapitalize="none"
                                spellcheck="false"
                                enterkeyhint="send"
                                required
                                aria-invalid="false"
                            >
                        </div>
                    </div>

                    <button type="submit" id="btn-lost-pwd" class="td-btn td-btn-primary td-btn-lg td-btn-block mt-1">
                        Envoyer le lien de réinitialisation
                    </button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <div class="border-top pt-3 text-center" style="border-color: var(--td-outline-variant) !important;">
            <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-label-md td-text-secondary text-decoration-none d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
                <span>Retour à la connexion</span>
            </a>
        </div>
    </div>
</main>

<?php
get_footer();
