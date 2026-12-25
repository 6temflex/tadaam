<?php
/**
 * Modale de connexion Bootstrap 5 (soumission AJAX gérée par assets/js/tadaam.js).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="modal fade" id="modal-connexion" tabindex="-1" aria-labelledby="modalConnexionLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header tadaam-bg-navy text-white border-0 px-4 py-3">
                <h5 class="modal-title fw-bold mb-0" id="modalConnexionLabel">Connexion à Tadaam</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body p-4">
                <div id="tadaam-login-message" class="alert d-none py-2 px-3 small" role="alert"></div>

                <form id="form-tadaam-login" novalidate>
                    <div class="mb-3">
                        <label for="tadaam_login_email" class="form-label small fw-semibold">Adresse email</label>
                        <input type="email" class="form-control" id="tadaam_login_email" name="login" placeholder="sophie@exemple.fr" required autocomplete="username">
                    </div>

                    <div class="mb-3">
                        <label for="tadaam_login_password" class="form-label small fw-semibold">Mot de passe</label>
                        <input type="password" class="form-control" id="tadaam_login_password" name="password" placeholder="••••••••" required autocomplete="current-password">
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 small">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="tadaam_login_remember" name="remember" value="1" checked>
                            <label class="form-check-label text-muted" for="tadaam_login_remember">Se souvenir de moi</label>
                        </div>
                        <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="text-decoration-none tadaam-text-mint fw-medium">
                            Mot de passe oublié ?
                        </a>
                    </div>

                    <button type="submit" id="btn-tadaam-login" class="btn tadaam-btn-coral w-100 py-2 fw-bold">
                        Se connecter
                    </button>
                </form>

                <hr class="my-4 opacity-25">
                <div class="text-center small text-muted">
                    Pas encore de compte ?
                    <a href="<?php echo esc_url( home_url( '/inscription-membre/' ) ); ?>" class="tadaam-text-navy fw-semibold text-decoration-none">Inscription Membre</a>
                    &bull;
                    <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="tadaam-text-navy fw-semibold text-decoration-none">Partenaire Pro</a>
                </div>
            </div>
        </div>
    </div>
</div>
