<?php
/*
Template Name: Page Connexion Partenaire
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( is_user_logged_in() ) {
    wp_safe_redirect( home_url( '/espace-personnel-tableau-de-bord/' ) );
    exit;
}

$atelierLogo = get_template_directory_uri() . '/assets/img/stitch/atelier_logo.jpg';

get_header();
?>
<main class="flex-grow-1 d-flex flex-column">
    <div class="td-pro-split flex-grow-1">

        <!-- Colonne gauche : Univers Bleu Nuit & Menthe Pro -->
        <section class="td-pro-split-left">
            <div class="td-blob td-blob-pro-mint" aria-hidden="true"></div>
            <div class="td-blob td-blob-pro-gold" aria-hidden="true"></div>

            <div class="td-relative-z d-flex flex-column gap-4" style="max-width: 440px;">
                <div class="td-badge align-self-start" style="background: rgba(255,255,255,0.1); color: var(--td-turquoise); border: 1px solid rgba(78,205,196,0.35);">
                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">storefront</span>
                    <span>Portail Marchands &amp; Artisans</span>
                </div>

                <h1 class="td-display-sm text-white td-text-balance mb-0">
                    Pilotez vos ventes cadeaux en toute sérénité.
                </h1>

                <p class="td-body-lg mb-0" style="color: var(--td-primary-container);">
                    Retrouvez votre catalogue ciblé par affinités, vos commandes en cours et vos versements automatiques Stripe Connect.
                </p>

                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li class="d-flex align-items-start gap-3">
                        <span class="td-pro-feature-icon">
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">auto_awesome</span>
                        </span>
                        <div>
                            <p class="td-label-lg text-white mb-0">Matching acheteurs ultra-qualifié</p>
                            <p class="td-body-sm mb-0" style="color: var(--td-primary-container);">Vos créations apparaissent uniquement face aux bons profils.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <span class="td-pro-feature-icon">
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">payments</span>
                        </span>
                        <div>
                            <p class="td-label-lg text-white mb-0">Encaissement direct Stripe Connect</p>
                            <p class="td-body-sm mb-0" style="color: var(--td-primary-container);">Virements automatisés et suivi des commissions en temps réel.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="td-relative-z td-pro-kpi-glass flex-row align-items-center gap-3 mt-4" style="max-width: 440px;">
                <img src="<?php echo esc_url( $atelierLogo ); ?>" alt="Atelier L'Écume" class="rounded-3 flex-shrink-0" style="width: 48px; height: 48px; object-fit: cover; border: 1px solid rgba(78,205,196,0.4);">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="td-label-lg text-white">Atelier L'Écume</span>
                        <span class="td-badge td-tabular" style="background: var(--td-turquoise); color: var(--td-primary); font-size: 11px; padding: 2px 8px;">+38 % CA</span>
                    </div>
                    <p class="td-body-sm mb-0" style="color: var(--td-primary-container);">&laquo; Des paniers cadeaux prêts à offrir chaque semaine. &raquo;</p>
                </div>
            </div>
        </section>

        <!-- Colonne droite : Formulaire de connexion Pro -->
        <section class="td-pro-split-right">
            <div class="td-card td-card-xl td-card-top-mint p-4 p-md-5 w-100" style="max-width: 460px;">
                <div class="mb-4">
                    <span class="td-badge td-badge-mint mb-2">
                        <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">verified_user</span>
                        <span>Accès Espace Partenaire</span>
                    </span>
                    <h2 class="td-headline-md mb-1">Connexion à votre boutique</h2>
                    <p class="td-body-md td-text-muted mb-0">Accédez à votre tableau de bord marchand Giftoom Pro.</p>
                </div>

                <form class="js-tadaam-login-form d-flex flex-column gap-3" novalidate>
                    <div class="td-notice js-login-message mb-0" role="alert" aria-live="polite"></div>

                    <div>
                        <label for="pro-login-email" class="td-label-lg td-text-primary d-block mb-1">Email professionnel</label>
                        <div class="td-input-group-icon">
                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">mail</span>
                            <input id="pro-login-email"
                                   name="login"
                                   type="email"
                                   class="td-input has-icon-left"
                                   placeholder="bonjour@atelier-ecume.fr"
                                   autocomplete="username"
                                   spellcheck="false"
                                   enterkeyhint="next"
                                   required>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label for="pro-login-password" class="td-label-lg td-text-primary mb-0">Mot de passe</label>
                            <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="td-label-sm td-text-secondary text-decoration-none">Mot de passe oublié ?</a>
                        </div>
                        <div class="td-input-group-icon">
                            <span class="material-symbols-outlined td-input-icon-left" aria-hidden="true">lock</span>
                            <input id="pro-login-password"
                                   name="password"
                                   type="password"
                                   class="td-input has-icon-left has-icon-right"
                                   placeholder="••••••••"
                                   autocomplete="current-password"
                                   enterkeyhint="done"
                                   required>
                            <button type="button" class="td-password-toggle js-toggle-password" data-target="pro-login-password" aria-label="Afficher le mot de passe" aria-pressed="false">
                                <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </div>

                    <label class="d-flex align-items-center gap-2 td-body-sm td-text-muted" style="cursor: pointer;">
                        <input type="checkbox" name="remember" value="1">
                        <span>Rester connecté sur cet appareil professionnel</span>
                    </label>

                    <button type="submit" class="td-btn td-btn-mint td-btn-lg w-100">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">login</span>
                        <span>Accéder à mon espace Pro</span>
                    </button>
                </form>

                <div class="border-top pt-3 mt-4 text-center d-flex flex-column gap-2" style="border-color: var(--td-outline-variant) !important;">
                    <p class="td-body-sm td-text-muted mb-0">
                        Pas encore de boutique partenaire ?
                        <a href="<?php echo esc_url( home_url( '/inscription-partenaire/' ) ); ?>" class="td-label-md td-text-secondary text-decoration-none">Ouvrir ma boutique gratuitement</a>
                    </p>
                    <a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>" class="td-label-sm td-text-muted text-decoration-none d-inline-flex align-items-center justify-content-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 16px; color: var(--td-corail);" aria-hidden="true">card_giftcard</span>
                        <span>Vous êtes acheteur ? Accéder à l'espace Membre</span>
                    </a>
                </div>
            </div>
        </section>

    </div>
</main>
<?php
get_footer();
