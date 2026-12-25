<?php
/**
 * Composant Connexion (Desktop & Mobile) fidèle aux maquettes Stitch
 * `screens/15-connexion/Connexion.html` et `screens/15-connexion-mobile/ConnexionMobile.html`
 * + bonnes pratiques formulaires (autofill, spellcheck, toggle mot de passe).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<section class="td-gradient-pastel td-auth-wrap">
    <div class="td-blob td-blob-gold" aria-hidden="true"></div>
    <div class="td-blob td-blob-mint" aria-hidden="true"></div>

    <div class="td-auth-card td-relative-z d-flex flex-column gap-4">
        <div class="d-flex flex-column gap-1 text-center">
            <div class="td-badge td-badge-mint align-self-center mb-1">
                <span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">lock_open</span>
                <span>Espace Membre &amp; Partenaire</span>
            </div>
            <h1 class="td-headline-lg mb-0 td-text-balance">Bon retour sur Giftoom</h1>
            <p class="td-body-md td-text-muted mb-0 td-text-pretty">
                Retrouvez vos proches, vos rappels et vos idées cadeaux.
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
            <form class="d-flex flex-column gap-3 js-tadaam-login-form" novalidate>
                <div class="td-notice js-login-message mb-0" role="alert" aria-live="polite"></div>

                <div class="d-flex flex-column gap-1">
                    <label for="login-email-page" class="td-label-md td-text-navy">Adresse email</label>
                    <div class="td-input-group-icon">
                        <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">mail</span>
                        <input
                            id="login-email-page"
                            name="login"
                            type="email"
                            class="td-input has-icon-left"
                            placeholder="sophie@exemple.fr"
                            autocomplete="username"
                            spellcheck="false"
                            enterkeyhint="next"
                            required
                        >
                    </div>
                </div>

                <div class="d-flex flex-column gap-1">
                    <label for="login-password-page" class="td-label-md td-text-navy">Mot de passe</label>
                    <div class="td-input-group-icon">
                        <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">lock</span>
                        <input
                            id="login-password-page"
                            name="password"
                            type="password"
                            class="td-input has-icon-left has-icon-right"
                            placeholder="Votre mot de passe"
                            autocomplete="current-password"
                            enterkeyhint="done"
                            required
                        >
                        <button
                            type="button"
                            class="td-password-toggle js-toggle-password"
                            data-target="login-password-page"
                            aria-label="Afficher le mot de passe"
                            aria-pressed="false"
                        >
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                    <label class="d-inline-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" class="form-check-input mt-0" checked>
                        <span class="td-body-md">Se souvenir de moi</span>
                    </label>
                    <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="td-label-md td-text-secondary text-decoration-none">
                        Mot de passe oublié ?
                    </a>
                </div>

                <button type="submit" class="td-btn td-btn-primary td-btn-lg td-btn-block mt-1">
                    Se connecter
                </button>
            </form>

            <div class="border-top pt-3 d-flex flex-column gap-2 text-center" style="border-color: var(--td-outline-variant) !important;">
                <p class="td-body-md td-text-muted mb-0">
                    Pas encore de compte ?
                    <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="td-label-md td-text-navy text-decoration-none">Créer un compte gratuit</a>
                </p>
                <p class="td-body-sm td-text-muted mb-0">
                    Vous êtes marchand ?
                    <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>" class="td-label-sm td-text-secondary text-decoration-none">Devenir Partenaire Pro</a>
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>
