@extends('layouts.pageprin1')
@section('contentreset')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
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

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        color: var(--text);
        min-height: 100vh;
    }

    /* ✅ Centrage uniquement du formulaire */
    .reset-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 100px); /* enlève la hauteur du header */
        padding: 2rem;
    }

    .reset-card {
        background: #fff;
        padding: 3rem;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        width: 100%;
        max-width: 500px;
        animation: fadeIn 0.6s ease-out;
    }

    .reset-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-dark);
        text-align: center;
        margin-bottom: 2rem;
    }

    .form-group { margin-bottom: 1.5rem; }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--primary-dark);
    }

    .form-input {
        width: 100%;
        padding: 1rem;
        border: 2px solid var(--gray-light);
        border-radius: var(--radius);
        font-size: 1rem;
        transition: var(--transition);
    }

    .form-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(0, 100, 102, 0.1);
        outline: none;
    }

    .password-strength {
        margin-top: 0.5rem;
        height: 6px;
        border-radius: 3px;
        background: var(--gray-light);
        overflow: hidden;
    }

    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: var(--transition);
        border-radius: 3px;
    }

    .strength-weak { background: var(--accent); width: 25%; }
    .strength-fair { background: #ffa500; width: 50%; }
    .strength-good { background: #ffd700; width: 75%; }
    .strength-strong { background: var(--primary); width: 100%; }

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
        margin-top: 1rem;
    }

    .submit-button:hover {
        background: var(--gradient-accent);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .back-link {
        text-align: center;
        margin-top: 2rem;
    }

    .back-link a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
    }

    .back-link a:hover {
        color: var(--primary-dark);
        transform: translateX(-5px);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="reset-container">
    <div class="reset-card">
        <h2 class="reset-title" data-i18n="reset_password">Nouveau mot de passe</h2>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email" class="form-label" data-i18n="email">Email</label>
                <input id="email" type="email" name="email" class="form-input"
                    placeholder="Email" data-i18n-placeholder="email"
                    required autocomplete="username" value="{{ old('email', $email) }}">
            </div>

            <div class="form-group">
                <label for="password" class="form-label" data-i18n="password">Nouveau mot de passe</label>
                <input id="password" type="password" name="password" class="form-input"
                    placeholder="Nouveau mot de passe" data-i18n-placeholder="password"
                    required autocomplete="new-password">

                <!-- 🔥 Indicateur de force -->
                <div class="password-strength">
                    <div class="password-strength-bar" id="password-strength-bar"></div>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label" data-i18n="confirm_password">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-input"
                    placeholder="Confirmer le mot de passe" data-i18n-placeholder="confirm_password"
                    required autocomplete="new-password">
            </div>

            <button type="submit" class="submit-button" data-i18n="reset_btn">
                <i class="bi bi-key-fill"></i> Réinitialiser
            </button>
        </form>

        <div class="back-link">
            <a href="{{ url('/accueil/login') }}" data-i18n="back_login">
                <i class="bi bi-arrow-left"></i> Retour à la connexion
            </a>
        </div>
    </div>
</div>


<script>
const translations = {
    fr: {
        reset_password: "Nouveau mot de passe",
        email: "Email",
        password: "Nouveau mot de passe",
        confirm_password: "Confirmer le mot de passe",
        reset_btn: "Réinitialiser",
        back_login: "Retour à la connexion"
    },
    de: {
        reset_password: "Neues Passwort",
        email: "E-Mail",
        password: "Neues Passwort",
        confirm_password: "Passwort bestätigen",
        reset_btn: "Zurücksetzen",
        back_login: "Zurück zur Anmeldung"
    }
};

// === Fonction de traduction ===
function switchLanguage(lang) {
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (translations[lang] && translations[lang][key]) {
            el.textContent = translations[lang][key];
        }
    });

    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        if (translations[lang] && translations[lang][key]) {
            el.placeholder = translations[lang][key];
        }
    });
}

// === Liaison avec le sélecteur du layout ===
document.addEventListener('DOMContentLoaded', function() {
    const switcher = document.getElementById('language-switcher');
    const lang = localStorage.getItem('lang') || 'fr';
    
    // Appliquer la langue au chargement
    switchLanguage(lang);
    if (switcher) switcher.value = lang;

    // Réagir aux changements de langue dans le header
    if (switcher) {
        switcher.addEventListener('change', function() {
            const selectedLang = this.value;
            localStorage.setItem('lang', selectedLang);
            switchLanguage(selectedLang);
        });
    }

    // === Indicateur de force du mot de passe ===
    const input = document.getElementById('password');
    const bar = document.getElementById('password-strength-bar');

    if (input && bar) {
        input.addEventListener('input', e => {
            const pass = e.target.value;
            let strength = 0;
            if (pass.length >= 8) strength += 25;
            if (/[a-z]/.test(pass) && /[A-Z]/.test(pass)) strength += 25;
            if (/\d/.test(pass)) strength += 25;
            if (/[^a-zA-Z\d]/.test(pass)) strength += 25;

            bar.className = 'password-strength-bar';
            if (strength <= 25) bar.classList.add('strength-weak');
            else if (strength <= 50) bar.classList.add('strength-fair');
            else if (strength <= 75) bar.classList.add('strength-good');
            else bar.classList.add('strength-strong');
        });
    }
});
</script>

@endsection
