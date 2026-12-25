/**
 * Script front-end principal du thème Giftoom (Vanilla ES6).
 * Gère :
 * - L'ombre au scroll du header public
 * - Le mini-widget interactif "Testez Giftoom en direct" (Desktop & Mobile)
 * - Les boutons afficher/masquer mot de passe (Connexion & Inscription)
 * - La connexion AJAX (modale et page dédiée /connexion/)
 * - Le formulaire rapide de demande partenaire B2B (Landing Vue 2)
 */
class cTadaamTheme {
    constructor() {
        this.config = window.tadaamConfig || {
            ajaxUrl: '/wp-admin/admin-ajax.php',
            loginNonce: '',
            partnerLeadNonce: '',
            isLoggedIn: false,
            urls: {
                register: '/inscription-membre/',
                dashboard: '/espace-personnel-tableau-de-bord/',
                proches: '/mes-proches/',
            },
        };

        this.navbar       = document.getElementById('menuPublic');
        this.loginForms   = document.querySelectorAll('.js-tadaam-login-form');
        this.partnerForm  = document.getElementById('form-demande-partenaire');
        this.contactForm  = document.getElementById('form-contact-tadaam');
        this.lostPwdForm  = document.getElementById('form-lost-password');
        this.resetPwdForm = document.getElementById('form-reset-password');
        this.tagPills     = document.querySelectorAll('.td-tag-pill[data-widget-tag]');
        this.widgetCtas   = document.querySelectorAll('.js-widget-tadaam-cta');
        this.pwdToggles   = document.querySelectorAll('.js-toggle-password');

        this.initEvents();
    }

    initEvents() {
        // 1. Scroll header public
        if (this.navbar) {
            window.addEventListener('scroll', () => this.handleScroll(), { passive: true });
        }

        // 2. Toggle pills dans le mini-widget "Testez Giftoom"
        this.tagPills.forEach((btn) => {
            btn.addEventListener('click', () => this.toggleTagPill(btn));
        });

        // 3. CTA du mini-widget "Testez Giftoom ! Voir les idées"
        this.widgetCtas.forEach((btn) => {
            btn.addEventListener('click', () => this.handleWidgetCta());
        });

        // 4. Afficher / masquer mot de passe (accessible aria-pressed)
        this.pwdToggles.forEach((btn) => {
            btn.addEventListener('click', () => this.togglePasswordVisibility(btn));
        });

        // 5. Formulaires de connexion AJAX (modale + page dédiée)
        this.loginForms.forEach((form) => {
            form.addEventListener('submit', (e) => this.handleLoginSubmit(e, form));
        });

        // 6. Formulaire rapide demande partenaire B2B
        if (this.partnerForm) {
            this.partnerForm.addEventListener('submit', (e) => this.handlePartnerLeadSubmit(e));
        }

        // 7. Formulaire public Contact (/contact/) + validation accessible après interaction
        if (this.contactForm) {
            this.initContactForm();
        }

        // 8. Mot de passe oublié & réinitialisation (/mot-de-passe-oublie/)
        if (this.lostPwdForm) {
            this.lostPwdForm.addEventListener('submit', (e) => this.handleLostPasswordSubmit(e));
        }
        if (this.resetPwdForm) {
            this.resetPwdForm.addEventListener('submit', (e) => this.handleResetPasswordSubmit(e));
        }
    }

    handleScroll() {
        if (window.scrollY > 8) {
            this.navbar.classList.add('is-scrolled');
        } else {
            this.navbar.classList.remove('is-scrolled');
        }
    }

    toggleTagPill(btn) {
        const isActive = btn.getAttribute('aria-pressed') === 'true';
        const nextState = !isActive;
        btn.setAttribute('aria-pressed', nextState ? 'true' : 'false');
        btn.classList.toggle('is-active', nextState);

        // Ajoute ou retire l'icône check fidèlement à la maquette Stitch
        let icon = btn.querySelector('.js-tag-check');
        if (nextState && !icon) {
            icon = document.createElement('span');
            icon.className = 'material-symbols-outlined js-tag-check';
            icon.setAttribute('aria-hidden', 'true');
            icon.textContent = 'check';
            btn.insertBefore(icon, btn.firstChild);
        } else if (!nextState && icon) {
            icon.remove();
        }
    }

    handleWidgetCta() {
        // Si connecté : on redirige vers ses proches pour lancer un vrai matching ; sinon inscription gratuite
        if (this.config.isLoggedIn && this.config.urls && this.config.urls.proches) {
            window.location.href = this.config.urls.proches;
        } else if (this.config.urls && this.config.urls.register) {
            window.location.href = this.config.urls.register;
        }
    }

    togglePasswordVisibility(btn) {
        const targetId = btn.getAttribute('data-target');
        const input = targetId ? document.getElementById(targetId) : btn.parentElement.querySelector('input');
        if (!input) return;

        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');

        const icon = btn.querySelector('.material-symbols-outlined');
        if (icon) {
            icon.textContent = show ? 'visibility_off' : 'visibility';
        }
    }

    showNotice(el, type, text) {
        if (!el) return;
        el.className = 'td-notice is-' + type;
        el.textContent = text;
    }

    async handleLoginSubmit(event, form) {
        event.preventDefault();

        const loginInput = form.querySelector('input[name="login"]');
        const passInput  = form.querySelector('input[name="password"]');
        const remInput   = form.querySelector('input[name="remember"]');
        const submitBtn  = form.querySelector('button[type="submit"]');
        const msgBox     = form.querySelector('.js-login-message');

        const login    = loginInput ? loginInput.value.trim() : '';
        const password = passInput ? passInput.value : '';

        if (!login || !password) {
            this.showNotice(msgBox, 'warning', 'Veuillez renseigner votre email et votre mot de passe.');
            return;
        }

        const originalLabel = submitBtn ? submitBtn.textContent : 'Se connecter';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Connexion...';
        }
        if (msgBox) {
            msgBox.className = 'td-notice';
        }

        const formData = new FormData();
        formData.append('action', 'tadaam_login');
        formData.append('nonce', this.config.loginNonce);
        formData.append('login', login);
        formData.append('password', password);
        if (remInput && remInput.checked) {
            formData.append('remember', '1');
        }

        try {
            const response = await fetch(this.config.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
            });
            const result = await response.json();

            if (result.success) {
                this.showNotice(msgBox, 'success', (result.data && result.data.message) ? result.data.message : 'Connexion réussie.');
                const redirectUrl = (result.data && result.data.redirect)
                    ? result.data.redirect
                    : ((this.config.urls && this.config.urls.dashboard) ? this.config.urls.dashboard : '/espace-personnel-tableau-de-bord/');
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 400);
            } else {
                this.showNotice(msgBox, 'error', (result.data && result.data.message) ? result.data.message : 'Identifiant ou mot de passe incorrect.');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalLabel;
                }
            }
        } catch (error) {
            this.showNotice(msgBox, 'error', 'Erreur réseau. Veuillez réessayer.');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        }
    }

    async handlePartnerLeadSubmit(event) {
        event.preventDefault();

        const companyInput = document.getElementById('partner_lead_company');
        const emailInput   = document.getElementById('partner_lead_email');
        const urlInput     = document.getElementById('partner_lead_url');
        const submitBtn    = document.getElementById('btn-partner-lead');
        const msgBox       = document.getElementById('partner-lead-message');

        const company = companyInput ? companyInput.value.trim() : '';
        const email   = emailInput ? emailInput.value.trim() : '';
        const url     = urlInput ? urlInput.value.trim() : '';

        if (!company || !email) {
            this.showNotice(msgBox, 'warning', 'Veuillez renseigner le nom de votre marque et votre email professionnel.');
            return;
        }

        const originalLabel = submitBtn ? submitBtn.textContent : 'Envoyer ma demande partenaire';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Envoi en cours...';
        }
        if (msgBox) {
            msgBox.className = 'td-notice';
        }

        const formData = new FormData();
        formData.append('action', 'tadaam_demande_partenaire');
        formData.append('nonce', this.config.partnerLeadNonce);
        formData.append('company', company);
        formData.append('email', email);
        formData.append('url', url);

        try {
            const response = await fetch(this.config.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
            });
            const result = await response.json();

            if (result.success) {
                this.showNotice(msgBox, 'success', result.data.message);
                this.partnerForm.reset();
            } else {
                this.showNotice(msgBox, 'error', (result.data && result.data.message) ? result.data.message : 'Une erreur est survenue.');
            }
        } catch (error) {
            this.showNotice(msgBox, 'error', 'Erreur réseau. Veuillez réessayer.');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        }
    }

    initContactForm() {
        const form = this.contactForm;
        const fields = form.querySelectorAll('input:not([type="hidden"]):not([name="website"]), textarea, select');
        const flagged = new WeakSet();
        const announced = new WeakSet();
        let announceTimer = null;
        let announcedField = null;

        // Région live polie unique pour annoncer les erreurs au blur/change
        const announcer = document.createElement('div');
        announcer.setAttribute('aria-live', 'polite');
        announcer.className = 'visually-hidden';
        document.body.appendChild(announcer);

        const linkError = (el, shown) => {
            const errorId = el.dataset.error;
            if (!errorId) return;
            const errorEl = document.getElementById(errorId);
            if (errorEl) {
                errorEl.classList.toggle('is-visible', shown);
            }
            const ids = (el.getAttribute('aria-describedby') || '')
                .split(/\s+/)
                .filter((id) => id && id !== errorId);
            if (shown) ids.push(errorId);
            if (ids.length) {
                el.setAttribute('aria-describedby', ids.join(' '));
            } else {
                el.removeAttribute('aria-describedby');
            }
        };

        const announceError = (el) => {
            const errorId = el.dataset.error;
            if (!errorId) return;
            const errorEl = document.getElementById(errorId);
            if (!errorEl) return;
            const labelText = el.labels && el.labels[0]
                ? el.labels[0].textContent.replace('*', '').trim() + ' : '
                : '';
            clearTimeout(announceTimer);
            announcer.textContent = '';
            announcedField = el;
            announceTimer = setTimeout(() => {
                announcer.textContent = labelText + errorEl.textContent.trim();
            }, 400);
        };

        const supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports && CSS.supports('selector(:user-invalid)');

        const syncAria = (el, announce = false, forceCheck = false) => {
            if (!el || !el.matches || !el.matches('input, select, textarea') || el.name === 'website' || el.type === 'radio') return;

            let invalid = false;
            if (forceCheck) {
                invalid = !el.validity.valid;
                el.classList.toggle('user-invalid-fallback', invalid);
            } else if (supportsUserInvalid) {
                invalid = el.matches(':user-invalid');
            } else {
                invalid = el.classList.contains('user-invalid-fallback');
            }

            if (invalid) {
                if (announce && !announced.has(el)) {
                    announceError(el);
                    announced.add(el);
                }
                el.setAttribute('aria-invalid', 'true');
                linkError(el, true);
                flagged.add(el);
            } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
                el.setAttribute('aria-invalid', 'false');
                linkError(el, false);
                flagged.delete(el);
                announced.delete(el);
                if (announcedField === el) {
                    clearTimeout(announceTimer);
                    announcer.textContent = '';
                }
            }
        };

        fields.forEach((el) => {
            if (el.type !== 'radio') {
                el.setAttribute('aria-invalid', 'false');
            }
        });

        form.addEventListener('blur', (e) => {
            if (supportsUserInvalid) {
                syncAria(e.target, true);
            } else if (e.target.value !== '' || e.target.type === 'checkbox') {
                syncAria(e.target, true, true);
            }
        }, true);

        form.addEventListener('input', (e) => {
            if (e.target.hasAttribute('aria-invalid')) {
                syncAria(e.target, false, !supportsUserInvalid && flagged.has(e.target));
            }
        });

        form.addEventListener('change', (e) => {
            if (e.target.type === 'checkbox') {
                syncAria(e.target, true, !supportsUserInvalid);
            }
        }, true);

        form.addEventListener('reset', () => {
            setTimeout(() => {
                fields.forEach((el) => {
                    el.classList.remove('user-invalid-fallback');
                    flagged.delete(el);
                    announced.delete(el);
                    if (el.type !== 'radio') {
                        el.setAttribute('aria-invalid', 'false');
                        linkError(el, false);
                    }
                });
            });
        });

        form.addEventListener('submit', (e) => this.handleContactSubmit(e, syncAria));
    }

    async handleContactSubmit(event, syncAria) {
        event.preventDefault();
        const form = this.contactForm;
        const msgBox = document.getElementById('contact-form-message');
        const submitBtn = document.getElementById('btn-contact-submit');
        const submitLabel = document.getElementById('btn-contact-submit-label');

        // Validation côté client avec focus sur le premier champ invalide
        const controls = Array.from(form.querySelectorAll('input:not([type="hidden"]):not([type="radio"]):not([name="website"]), textarea'));
        let firstInvalid = null;
        controls.forEach((ctrl) => {
            ctrl.classList.toggle('user-invalid-fallback', !ctrl.validity.valid);
            if (!ctrl.validity.valid && !firstInvalid) {
                firstInvalid = ctrl;
            }
            if (syncAria) {
                syncAria(ctrl, false, true);
            }
        });

        if (firstInvalid) {
            this.showNotice(msgBox, 'warning', 'Merci de vérifier les champs signalés en rouge avant d\'envoyer votre message.');
            firstInvalid.focus();
            return;
        }

        const originalLabel = submitLabel ? submitLabel.textContent : 'Envoyer mon message';
        if (submitBtn) submitBtn.disabled = true;
        if (submitLabel) submitLabel.textContent = 'Envoi en cours...';
        if (msgBox) msgBox.className = 'td-notice';

        const formData = new FormData(form);
        formData.append('action', 'tadaam_contact_submit');
        formData.append('nonce', this.config.contactNonce || '');

        try {
            const response = await fetch(this.config.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
            });
            const result = await response.json();

            if (result.success) {
                this.showNotice(msgBox, 'success', (result.data && result.data.message) ? result.data.message : 'Votre message a bien été envoyé.');
                form.reset();
            } else {
                this.showNotice(msgBox, 'error', (result.data && result.data.message) ? result.data.message : 'Une erreur est survenue lors de l\'envoi.');
            }
        } catch (error) {
            this.showNotice(msgBox, 'error', 'Erreur réseau. Vous pouvez nous écrire directement à dev@6tem9.com.');
        } finally {
            if (submitBtn) submitBtn.disabled = false;
            if (submitLabel) submitLabel.textContent = originalLabel;
        }
    }

    async handleLostPasswordSubmit(event) {
        event.preventDefault();
        const form = this.lostPwdForm;
        const input = document.getElementById('lost-pwd-login');
        const msgBox = document.getElementById('lost-pwd-message');
        const submitBtn = document.getElementById('btn-lost-pwd');

        const login = input ? input.value.trim() : '';
        if (!login) {
            this.showNotice(msgBox, 'warning', 'Veuillez saisir votre adresse e-mail ou votre identifiant.');
            if (input) {
                input.setAttribute('aria-invalid', 'true');
                input.focus();
            }
            return;
        }
        if (input) input.setAttribute('aria-invalid', 'false');

        const originalLabel = submitBtn ? submitBtn.textContent : 'Envoyer le lien de réinitialisation';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Envoi en cours...';
        }
        if (msgBox) msgBox.className = 'td-notice';

        const formData = new FormData();
        formData.append('action', 'tadaam_lost_password');
        formData.append('nonce', this.config.lostPwdNonce || '');
        formData.append('user_login', login);

        try {
            const response = await fetch(this.config.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
            });
            const result = await response.json();
            if (result.success) {
                this.showNotice(msgBox, 'success', (result.data && result.data.message) ? result.data.message : 'Un lien a été envoyé si le compte existe.');
                form.reset();
            } else {
                this.showNotice(msgBox, 'error', (result.data && result.data.message) ? result.data.message : 'Une erreur est survenue.');
            }
        } catch (error) {
            this.showNotice(msgBox, 'error', 'Erreur réseau. Veuillez réessayer.');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        }
    }

    async handleResetPasswordSubmit(event) {
        event.preventDefault();
        const form = this.resetPwdForm;
        const p1 = document.getElementById('reset-password-new');
        const p2 = document.getElementById('reset-password-confirm');
        const msgBox = document.getElementById('reset-pwd-message');
        const submitBtn = document.getElementById('btn-reset-pwd');

        const val1 = p1 ? p1.value : '';
        const val2 = p2 ? p2.value : '';
        if (val1.length < 8) {
            this.showNotice(msgBox, 'warning', 'Le mot de passe doit contenir au moins 8 caractères.');
            if (p1) {
                p1.setAttribute('aria-invalid', 'true');
                p1.focus();
            }
            return;
        }
        if (val1 !== val2) {
            this.showNotice(msgBox, 'warning', 'Les deux mots de passe ne correspondent pas.');
            if (p2) {
                p2.setAttribute('aria-invalid', 'true');
                p2.focus();
            }
            return;
        }
        if (p1) p1.setAttribute('aria-invalid', 'false');
        if (p2) p2.setAttribute('aria-invalid', 'false');

        const originalLabel = submitBtn ? submitBtn.textContent : 'Enregistrer mon nouveau mot de passe';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Enregistrement...';
        }
        if (msgBox) msgBox.className = 'td-notice';

        const formData = new FormData(form);
        formData.append('action', 'tadaam_reset_password');
        formData.append('nonce', this.config.resetPwdNonce || '');

        try {
            const response = await fetch(this.config.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
            });
            const result = await response.json();
            if (result.success) {
                this.showNotice(msgBox, 'success', (result.data && result.data.message) ? result.data.message : 'Mot de passe mis à jour !');
                const redirectUrl = (result.data && result.data.redirect) ? result.data.redirect : '/connexion/';
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 1000);
            } else {
                this.showNotice(msgBox, 'error', (result.data && result.data.message) ? result.data.message : 'Une erreur est survenue.');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalLabel;
                }
            }
        } catch (error) {
            this.showNotice(msgBox, 'error', 'Erreur réseau. Veuillez réessayer.');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalLabel;
            }
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new cTadaamTheme();
});
