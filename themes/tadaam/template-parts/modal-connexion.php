<?php
/**
 * Modale de connexion Bootstrap 5 alignée sur le Design System Stitch.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="modal fade" id="modal-connexion" tabindex="-1" aria-labelledby="modalConnexionLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow overflow-hidden" style="border-radius: var(--td-r-xl);">
            <div class="modal-header border-0 px-4 py-3 text-white" style="background-color: var(--td-primary);">
                <div class="d-flex align-items-center gap-2">
                    <?php echo tadaam_brand_svg( 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <h5 class="modal-title fw-bold mb-0 text-white" id="modalConnexionLabel">Bon retour sur Giftoom</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body p-4">
                <form class="d-flex flex-column gap-3 js-tadaam-login-form" novalidate>
                    <div class="td-notice js-login-message mb-0" role="alert" aria-live="polite"></div>

                    <div class="d-flex flex-column gap-1">
                        <label for="modal-login-email" class="td-label-md td-text-navy">Adresse email</label>
                        <div class="td-input-group-icon">
                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">mail</span>
                            <input
                                type="email"
                                class="td-input has-icon-left"
                                id="modal-login-email"
                                name="login"
                                placeholder="sophie@exemple.fr"
                                autocomplete="username"
                                spellcheck="false"
                                required
                            >
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-1">
                        <label for="modal-login-password" class="td-label-md td-text-navy">Mot de passe</label>
                        <div class="td-input-group-icon">
                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">lock</span>
                            <input
                                type="password"
                                class="td-input has-icon-left has-icon-right"
                                id="modal-login-password"
                                name="password"
                                placeholder="Votre mot de passe"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="td-password-toggle js-toggle-password"
                                data-target="modal-login-password"
                                aria-label="Afficher le mot de passe"
                                aria-pressed="false"
                            >
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-1">
                        <label class="d-inline-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0" type="checkbox" name="remember" value="1" checked>
                            <span class="td-body-sm">Se souvenir de moi</span>
                        </label>
                        <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="td-label-sm td-text-secondary text-decoration-none">
                            Mot de passe oublié ?
                        </a>
                    </div>

                    <button type="submit" class="td-btn td-btn-primary td-btn-lg td-btn-block">
                        Se connecter
                    </button>
                </form>

                <div class="border-top mt-4 pt-3 text-center d-flex flex-column gap-1" style="border-color: var(--td-outline-variant) !important;">
                    <p class="td-body-sm td-text-muted mb-0">
                        Pas encore de compte ?
                        <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="td-label-sm td-text-navy text-decoration-none">Créer un compte gratuit</a>
                    </p>
                    <p class="td-body-sm td-text-muted mb-0">
                        Vous êtes marchand ?
                        <a href="<?php echo esc_url( home_url( '/devenir-partenaire/' ) ); ?>" class="td-label-sm td-text-secondary text-decoration-none">Devenir Partenaire Pro</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
