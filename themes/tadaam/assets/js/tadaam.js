/**
 * Script front-end principal du thème Tadaam (Vanilla ES6).
 * Gère le comportement sticky de la navbar et la connexion AJAX modale.
 */
class cTadaamTheme {
    constructor() {
        this.navbar    = document.getElementById('menuPublic');
        this.loginForm = document.getElementById('form-tadaam-login');
        this.loginBtn  = document.getElementById('btn-tadaam-login');
        this.loginMsg  = document.getElementById('tadaam-login-message');
        this.config    = window.tadaamConfig || { ajaxUrl: '/wp-admin/admin-ajax.php', loginNonce: '' };

        this.initEvents();
    }

    initEvents() {
        if (this.navbar) {
            window.addEventListener('scroll', () => this.handleScroll(), { passive: true });
        }

        if (this.loginForm) {
            this.loginForm.addEventListener('submit', (e) => this.handleLoginSubmit(e));
        }
    }

    handleScroll() {
        if (window.scrollY > 12) {
            this.navbar.classList.add('scrolled');
        } else {
            this.navbar.classList.remove('scrolled');
        }
    }

    showLoginMessage(type, text) {
        if (!this.loginMsg) return;
        this.loginMsg.className = 'alert py-2 px-3 small alert-' + type;
        this.loginMsg.textContent = text;
    }

    async handleLoginSubmit(event) {
        event.preventDefault();

        const emailInput = document.getElementById('tadaam_login_email');
        const passInput  = document.getElementById('tadaam_login_password');
        const remInput   = document.getElementById('tadaam_login_remember');

        const login = emailInput ? emailInput.value.trim() : '';
        const password = passInput ? passInput.value : '';

        if (!login || !password) {
            this.showLoginMessage('warning', 'Veuillez renseigner votre email et votre mot de passe.');
            return;
        }

        this.loginBtn.disabled = true;
        this.loginBtn.textContent = 'Connexion...';
        if (this.loginMsg) {
            this.loginMsg.className = 'alert d-none';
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
                this.showLoginMessage('success', result.data.message || 'Connexion réussie.');
                const redirectUrl = (result.data && result.data.redirect) ? result.data.redirect : '/espace-personnel-tableau-de-bord/';
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 400);
            } else {
                this.showLoginMessage('danger', (result.data && result.data.message) ? result.data.message : 'Identifiant ou mot de passe incorrect.');
                this.loginBtn.disabled = false;
                this.loginBtn.textContent = 'Se connecter';
            }
        } catch (error) {
            this.showLoginMessage('danger', 'Erreur réseau. Veuillez réessayer.');
            this.loginBtn.disabled = false;
            this.loginBtn.textContent = 'Se connecter';
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new cTadaamTheme();
});
