@extends('layouts.pageprin1')

@section('content2')
<style>
    /* Variables CSS pour une cohérence */
    :root {
        --primary: #006466;
        --primary-light: #0e7c7b;
        --primary-dark: #065a60;
        --accent: #ff6b6b;
        --text: #212529;
        --text-light: #f8f9fa;
        --success: #38b000;
        --error: #d00000;
        --gradient-bg: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        --gradient-accent: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
        --shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        --transition: all 0.3s ease;
        --radius: 12px;
    }

    /* Conteneur principal */
    .login-container {
        display: flex;
        min-height: 85vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Panneau de logo à gauche - TAILLE RÉDUITE */
    .logo-panel {
        width: 35%; /* Réduit de 50% à 35% */
        background: var(--gradient-bg);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 1.5rem; /* Padding réduit */
        color: white;
        position: relative;
        overflow: hidden;
    }

    .logo-panel::before {
        content: "";
        position: absolute;
        width: 150%;
        height: 200%;
        background: radial-gradient(circle at center, transparent 10%, rgba(0, 0, 0, 0.1) 40%);
        animation: rotate 30s linear infinite;
        z-index: 0;
    }

    .logo-content {
        position: relative;
        z-index: 1;
        text-align: center;
        max-width: 300px; /* Largeur maximale réduite */
    }

    .company-logo {
        width: 120px; /* Logo plus petit */
        height: auto;
        margin-bottom: 1.5rem; /* Marge réduite */
        filter: brightness(0) invert(1);
    }

    .logo-panel h1 {
        font-size: 1.5rem; /* Taille de police réduite */
        margin-bottom: 0.8rem;
        font-weight: 700;
    }

    .logo-panel p {
        font-size: 0.9rem; /* Taille de police réduite */
        opacity: 0.9;
        line-height: 1.5;
    }

    /* Panneau de connexion à droite - PLUS LARGE */
    .login-panel {
        width: 65%; /* Augmenté de 50% à 65% */
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2rem;
        background: #f8f9fa;
    }

    /* Bloc de connexion amélioré */
    .login-box {
        background: white;
        padding: 2.5rem;
        border-radius: var(--radius);
        width: 100%;
        max-width: 450px; /* Légèrement plus large */
        text-align: center;
        box-shadow: var(--shadow);
        transform: translateY(0);
        transition: transform 0.5s ease, box-shadow 0.5s ease;
    }

    .login-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    /* Image utilisateur */
    .login-image {
        margin-bottom: 1.5rem;
        position: relative;

    }

    .login-image img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--primary);
        padding: 5px;
        background: white;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: var(--transition);margin: auto;
    }

    .login-image img:hover {
        transform: scale(1.05);
    }

    /* Titre */
    .login-box h2 {
        margin-bottom: 1.5rem;
        font-size: 1.8rem;
        color: var(--primary-dark);
        font-weight: 700;
        position: relative;
        display: inline-block;
    }

    .login-box h2::after {
        content: "";
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 3px;
        background: var(--gradient-accent);
        border-radius: 2px;
    }

    /* Messages d'erreur */
    .error-message {
        background-color: #ffebee;
        color: var(--error);
        padding: 0.75rem;
        border-radius: 6px;
        margin-bottom: 1rem;
        font-size: 0.9rem;
        border-left: 4px solid var(--error);
        text-align: left;
        animation: shake 0.5s ease;
    }

    /* Groupes de champs */
    .input-group {
        display: flex;
        align-items: center;
        border: 1px solid #e0e0e0;
        margin-bottom: 1.25rem;
        padding: 0.75rem 1rem;
        border-radius: 30px;
        background: #f9f9f9;
        transition: var(--transition);
        position: relative;
    }

    .input-group:focus-within {
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(0, 100, 102, 0.1);
        transform: translateY(-2px);
    }

    .input-group i {
        margin-right: 10px;
        color: var(--primary);
        font-size: 1.1rem;
    }

    .input-group input {
        border: none;
        outline: none;
        flex: 1;
        background: transparent;
        font-size: 1rem;
        color: var(--text);
    }

    .input-group input::placeholder {
        color: #9e9e9e;
    }

    /* Bouton de connexion */
    .login-btn {
        width: 100%;
        padding: 0.9rem;
        background: var(--gradient-accent);
        border: none;
        border-radius: 30px;
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        margin: 1.5rem 0 1rem;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .login-btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: 0.5s;
    }

    .login-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(0, 0, 0, 0.2);
    }

    .login-btn:hover::before {
        left: 100%;
    }

    .login-btn:active {
        transform: translateY(0);
    }

    /* Liens */
    .links {
        margin-top: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .forgot, .create {
        font-size: 0.9rem;
        color: #666;
        text-decoration: none;
        transition: var(--transition);
    }

    .forgot:hover, .create:hover {
        color: var(--primary);
        text-decoration: underline;
    }

    /* Animation de rotation pour l'arrière-plan */
    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    /* Animation d'erreur */
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    /* Responsive */
    @media (max-width: 900px) {
        .login-container {
            flex-direction: column;
        }
        
        .logo-panel, .login-panel {
            width: 100%;
        }
        
        .logo-panel {
            padding: 1.5rem;
            min-height: 25vh; /* Hauteur réduite sur mobile */
        }
        
        .company-logo {
            width: 100px;
        }
        
        .logo-panel h1 {
            font-size: 1.5rem;
        }
        
        .logo-panel p {
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .login-panel {
            padding: 1rem;
        }
        
        .login-box {
            padding: 2rem 1.5rem;
        }
        
        .login-image img {
            width: 80px;
            height: 80px;
        }
        
        .login-box h2 {
            font-size: 1.5rem;
        }
        
        .logo-panel {
            min-height: 20vh;
            padding: 1rem;
        }
        
        .company-logo {
            width: 80px;
            margin-bottom: 1rem;
        }
        
        .logo-panel h1 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }
    }
</style>
<div class="login-container">
    <!-- Panneau de logo à gauche -->
    <div class="logo-panel">
        <div class="logo-content">
            <img src="https://images.seeklogo.com/logo-png/34/2/draxlmaier-logo-png_seeklogo-345050.png" alt="DRÄXLMAIER Logo" class="company-logo">
            <h1>DRÄXLMAIER</h1>
            <p data-i18n="innovation">Innovation automobile</p>
        </div>
    </div>

    <!-- Panneau de connexion à droite -->
    <div class="login-panel">
        <div class="login-box">
            <div class="login-image">
                <img src="https://messa.com.tn/static/img/user.png" alt="user" />
            </div>

            <h2 data-i18n="member_it">Member IT</h2>

            @if($errors->any())
                <div class="error-message">
                    <i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="input-group">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" placeholder="" data-i18n-placeholder="email" required autocomplete="email" value="{{ old('email') }}"/>
                </div>

                <div class="input-group">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" placeholder="" data-i18n-placeholder="password" required autocomplete="current-password"/>
                </div>

                <button type="submit" class="login-btn" data-i18n="connexion">
                    connexion
                </button>
            </form>

            <div class="links">
                <a href="#" class="forgot" data-i18n="forgot_password">Mot de passe oublié ?</a>
            </div>
        </div>
    </div>
</div>

<script>
const translations = {
    fr: {
        member_it: "Member IT",
        email: "Email",
        password: "Mot de passe",
        connexion: "CONNEXION",
        forgot_password: "Mot de passe oublié ?",
        innovation: "Innovation automobile"
    },
    de: {
        member_it: "IT-Mitglied",
        email: "E-Mail",
        password: "Passwort",
        connexion: "ANMELDEN",
        forgot_password: "Passwort vergessen?",
        innovation: "Automobilinnovation"
    }
};

// Détection automatique de la langue
let lang = localStorage.getItem('lang') || '{{ session("locale", "fr") }}';

function applyTranslations(lang) {
    // Texte des éléments
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if(translations[lang][key]) el.textContent = translations[lang][key];
    });

    
@endsection