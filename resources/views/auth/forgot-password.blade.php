@extends('layouts.pageprin1')
@section('contentforgot')
<style>
    /* Variables CSS pour une cohérence */
    :root {
        --primary: #006466;
        --primary-light: #0e7c7b;
        --primary-dark: #065a60;
        --accent: #ff6b6b;
        --text: #212529;
        --text-light: #f8f9fa;
        --gray-light: #e9ecef;
        --gray: #adb5bd;
        --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        --gradient-accent: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
        --shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        --transition: all 0.3s ease;
        --radius: 12px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        color: var(--text);
        min-height: 100vh;
        line-height: 1.6;
    }

    /* Conteneur principal */
    .login-container {
        display: flex;
        min-height: 100vh;
    }

    /* Panneau logo */
    .logo-panel {
        flex: 1;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    .logo-panel::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.1"><polygon points="0,0 100,0 50,100" fill="white"/></svg>');
        background-size: 200px 200px;
        animation: float 20s infinite linear;
    }

    .logo-content {
        text-align: center;
        color: white;
        z-index: 1;
        position: relative;
    }

    .company-logo {
        width: 120px;
        height: auto;
        margin-bottom: 1.5rem;
        filter: brightness(0) invert(1);
    }

    .logo-content h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .logo-content p {
        font-size: 1.2rem;
        opacity: 0.9;
        font-weight: 300;
    }

    /* Panneau login */
    .login-panel {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: white;
    }

    .login-box {
        width: 100%;
        max-width: 450px;
        animation: fadeIn 0.6s ease-out;
    }

    .login-box h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--primary-dark);
        text-align: center;
    }

    /* Description */
    .reset-description {
        color: var(--text);
        margin-bottom: 2rem;
        text-align: center;
        line-height: 1.6;
        opacity: 0.8;
        font-size: 1rem;
    }

    /* Statut de session */
    .session-status {
        padding: 1rem;
        background: rgba(0, 100, 102, 0.1);
        border: 1px solid var(--primary);
        border-radius: var(--radius);
        margin-bottom: 1.5rem;
        color: var(--primary-dark);
        text-align: center;
        font-size: 0.9rem;
    }

    /* Styles des formulaires */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--primary-dark);
        font-size: 0.95rem;
    }

    .form-input {
        width: 100%;
        padding: 1rem;
        border: 2px solid var(--gray-light);
        border-radius: var(--radius);
        font-size: 1rem;
        transition: var(--transition);
        background: white;
        font-family: inherit;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(0, 100, 102, 0.1);
        transform: translateY(-1px);
    }

    .form-error {
        color: var(--accent);
        font-size: 0.875rem;
        margin-top: 0.5rem;
        min-height: 1.2rem;
    }

    /* Bouton */
    .submit-button {
        width: 100%;
        padding: 1rem 2rem;
        background: var(--gradient-primary);
        color: white;
        border: none;
        border-radius: var(--radius);
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-family: inherit;
        margin-top: 1rem;
    }

    .submit-button:hover {
        background: var(--gradient-accent);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .submit-button:active {
        transform: translateY(0);
    }

    /* Lien de retour */
    .back-link {
        text-align: center;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--gray-light);
    }

    .back-link a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
        font-size: 0.95rem;
    }

    .back-link a:hover {
        color: var(--primary-dark);
        transform: translateX(-5px);
    }

    /* Animations */
    @keyframes float {
        0% {
            transform: translateX(0) translateY(0);
        }
        100% {
            transform: translateX(-100px) translateY(-100px);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.05);
            opacity: 0.8;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .pulse {
        animation: pulse 2s infinite;
    }

    /* Responsive */
    @media (max-width: 968px) {
        .login-container {
            flex-direction: column;
        }

        .logo-panel {
            padding: 2rem 1rem;
            min-height: 30vh;
        }

        .logo-content h1 {
            font-size: 2rem;
        }

        .company-logo {
            width: 80px;
        }

        .login-panel {
            padding: 2rem 1rem;
        }
    }

    @media (max-width: 480px) {
        .login-box {
            padding: 0 1rem;
        }

        .login-box h2 {
            font-size: 1.75rem;
        }

        .reset-description {
            font-size: 0.9rem;
        }

        .form-input {
            padding: 0.875rem;
        }

        .submit-button {
            padding: 0.875rem 1.5rem;
            font-size: 1rem;
        }
    }

    /* États de validation */
    .form-input.valid {
        border-color: #28a745;
    }

    .form-input.invalid {
        border-color: var(--accent);
    }

    /* Loading state */
    .submit-button.loading {
        opacity: 0.7;
        pointer-events: none;
    }

    .submit-button.loading::after {
        content: '';
        width: 16px;
        height: 16px;
        border: 2px solid transparent;
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-left: 8px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="login-container">
    
    <div class="login-panel">
        <div class="login-box">
            <h2 data-i18n="forgot_title">Réinitialisation du mot de passe</h2>

            <div class="reset-description" data-i18n="forgot_desc">
                Mot de passe oublié ? Aucun problème. Indiquez-nous votre adresse email et nous vous enverrons un lien de réinitialisation qui vous permettra d'en choisir un nouveau.
            </div>

            <!-- Session Status -->
            <div class="session-status">
                Statut de la session apparaîtra ici
            </div>

            <form method="POST" action="{{ url('/forgot-password') }}" id="resetForm">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label" data-i18n="email">Email</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus />
                    <div class="form-error" id="email-error">
                        Les erreurs email apparaîtront ici
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="submit-button" data-i18n="send_link" id="submitBtn">
                        <i class="bi bi-envelope-fill"></i> Envoyer le lien de réinitialisation
                    </button>
                </div>
            </form>

            <div class="back-link">
                <a href="{{ url('/accueil/login') }}" data-i18n="back_login">
                    <i class="bi bi-arrow-left"></i> Retour à la connexion
                </a>
            </div>
        </div>
    </div>
</div>

<script>
const translations = {
    fr: {
        forgot_title: "Réinitialisation du mot de passe",
        forgot_desc: "Mot de passe oublié ? Aucun problème. Indiquez-nous votre adresse email et nous vous enverrons un lien de réinitialisation qui vous permettra d'en choisir un nouveau.",
        email: "Email",
        send_link: "Envoyer le lien de réinitialisation",
        back_login: "Retour à la connexion"
    },
    de: {
        forgot_title: "Passwort zurücksetzen",
        forgot_desc: "Passwort vergessen? Kein Problem. Geben Sie Ihre E-Mail-Adresse ein und wir senden Ihnen einen Link zum Zurücksetzen des Passworts.",
        email: "E-Mail",
        send_link: "Link zum Zurücksetzen senden",
        back_login: "Zurück zur Anmeldung"
    }
};

// Gestion de la soumission du formulaire
document.getElementById('resetForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('email-error');
    
    // Reset errors
    emailInput.classList.remove('invalid');
    emailError.textContent = '';
    
    // Validation basique
    if (!emailInput.value || !isValidEmail(emailInput.value)) {
        e.preventDefault();
        emailInput.classList.add('invalid');
        emailError.textContent = 'Veuillez entrer une adresse email valide';
        return;
    }
    
    // Show loading state
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;
});

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Gestion du changement de langue
function initLanguageSwitcher() {
    const langSwitcher = document.getElementById('language-switcher');
    if (langSwitcher) {
        langSwitcher.addEventListener('change', function() {
            const selectedLang = this.value;
            switchLanguage(selectedLang);
            localStorage.setItem('lang', selectedLang);
        });
    }
}

function switchLanguage(lang) {
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if(translations[lang] && translations[lang][key]) {
            el.textContent = translations[lang][key];
        }
    });
}

// Charger langue au démarrage
document.addEventListener('DOMContentLoaded', function() {
    const defaultLang = localStorage.getItem('lang') || 'fr';
    const langSwitcher = document.getElementById('language-switcher');
    if (langSwitcher) {
        langSwitcher.value = defaultLang;
    }
    switchLanguage(defaultLang);
    initLanguageSwitcher();
});
</script>
@endsection