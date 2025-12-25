@extends('layouts.pageprin1')
@section('content2')

<style>
:root {
    --primary: #006466;
    --primary-light: #0e7c7b;
    --primary-dark: #065a60;
    --accent: #ff6b6b;
    --text: #212529;
    --text-light: #f8f9fa;
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    --radius: 12px;
}

body[data-theme="dark"] {
    background: #121212;
    color: var(--text-light);
}

.login-container {
    display: flex;
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.logo-panel {
    width: 55%;
    min-width: 250px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 2rem;
    color: white;
}

.logo-content {
    text-align: center;
}

.company-logo {
    width: 120px;
    margin-bottom: 1.5rem;
    filter: brightness(0) invert(1);
}

.login-panel {
    width: 65%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f8f9fa;
    padding: 2rem;
}

.login-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: white;
    padding: 2.5rem;
    border-radius: var(--radius);
    width: 100%;
    max-width: 450px;
    box-shadow: var(--shadow);
    min-height: 450px;
}

.login-image {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin-bottom: 1.5rem;
}

.login-image img {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    
    border: 3px solid var(--primary);
    padding: 5px;
    background: white;
   
    align-self: center;
}

.login-box h2 {
    margin-bottom: 1.5rem;
    font-size: 1.8rem;
    color: var(--primary-dark);
    font-weight: 700;
    position: relative;
}

.login-box h2::after {
    content: "";
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 3px;
    background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
    border-radius: 2px;
}

.input-group {
    display: flex;
    align-items: center;
    border: 1px solid #e0e0e0;
    margin-bottom: 1.25rem;
    padding: 0.75rem 1rem;
    border-radius: 30px;
    background: #f9f9f9;
}

.input-group i {
    margin-right: 10px;
    color: var(--primary);
}

.input-group input {
    border: none;
    outline: none;
    flex: 1;
    background: transparent;
}

.login-btn {
    width:100%;
    padding:0.9rem;
    background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
    border:none;
    border-radius:30px;
    color:#fff;
    font-weight:600;
    margin:1.5rem 0 1rem;
    cursor:pointer;
}

.links a {
    font-size:0.9rem;
    color:#666;
    text-decoration:none;
}
.links a:hover { color: var(--primary); text-decoration: underline; }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@vite(['resources/css/app.css', 'resources/js/app.js'])

@if (session('status'))
<div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 10px;">
    {{ session('status') }}
</div>
@endif

<div class="login-container">
    <div class="logo-panel">
        <div class="logo-content" >
            <img src="https://images.seeklogo.com/logo-png/34/2/draxlmaier-logo-png_seeklogo-345050.png" alt="DRÄXLMAIER Logo" class="company-logo">
            <h1>DRÄXLMAIER</h1>
            <p>Innovation automobile</p>
        </div>
    </div>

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
                    <input type="email" name="email" placeholder="" data-i18n="email" required autocomplete="email" value="{{ old('email') }}"/>
                </div>

                <div class="input-group">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" placeholder="" data-i18n="password" required autocomplete="current-password"/>
                </div>

                <button type="submit" class="login-btn" data-i18n="connexion">
                    <i class="bi bi-box-arrow-in-right"></i> 
                </button>
            </form>

            <div class="links">
                <a href="{{ route('password.request') }}" class="forgot" data-i18n="forgot_password">Mot de passe oublié ?</a>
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
        forgot_password: "Mot de passe oublié ?"
    },
    de: {
        member_it: "IT-Mitglied",
        email: "E-Mail",
        password: "Passwort",
        connexion: "ANMELDEN",
        forgot_password: "Passwort vergessen?"
    }
};

// Détection automatique de la langue
let lang = localStorage.getItem('lang') || '{{ session("locale", "fr") }}';
document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if(translations[lang][key]) el.textContent = translations[lang][key];
});

// Optionnel : changer langue via select
function switchLanguage(lang){
    document.querySelectorAll('[data-i18n]').forEach(el=>{
        const key = el.getAttribute('data-i18n');
        if(translations[lang][key]) el.textContent = translations[lang][key];
    });
    localStorage.setItem('lang', lang);
}
</script>

@endsection
