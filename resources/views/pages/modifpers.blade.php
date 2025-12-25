@extends('layouts.pageprin2')

@section('content10')
<style>
    :root {
        --primary: #006466;
        --primary-light: #0e7c7b;
        --primary-dark: #065a60;
        --secondary: #4d194d;
        --accent: #ff6b6b;
        --text: #212529;
        --text-light: #f8f9fa;
        --gray-light: #e9ecef;
        --gray: #adb5bd;
        --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        --gradient-accent: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
        --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
        --radius: 12px;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        background: #f3f4f6;
        color: var(--text);
        min-height: 100vh;
    }

    .app-header {
        background: var(--gradient-primary);
        color: white;
        padding: 2rem 1.5rem;
        text-align: center;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
    }

    .app-header::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    }

    .app-header h1 {
        margin: 0;
        font-size: 2rem;
        font-weight: 700;
        position: relative;
        display: inline-block;
    }

    .app-header h1::after {
        content: "";
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: var(--gradient-accent);
        border-radius: 2px;
    }

    .container {
        max-width: 600px;
        margin: 2.5rem auto;
        padding: 0 1.5rem;
    }

    .form-card {
        background: white;
        padding: 2.5rem;
        border-radius: var(--radius);
        box-shadow: var(--shadow-lg);
        display: grid;
        gap: 1.5rem;
        animation: fadeIn 0.5s ease;
        border-left: 4px solid var(--primary);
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

    .form-card label {
        display: flex;
        flex-direction: column;
        font-weight: 600;
        color: var(--primary-dark);
        font-size: 1rem;
        gap: 0.5rem;
    }

    .form-card input,
    .form-card textarea,
    .form-card select {
        padding: 1rem;
        border: 2px solid var(--gray-light);
        border-radius: var(--radius);
        font-size: 1rem;
        transition: var(--transition);
        background: #fafafa;
    }

    .form-card input:focus,
    .form-card textarea:focus,
    .form-card select:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 100, 102, 0.1);
        background: white;
        transform: translateY(-2px);
    }

    .form-card input[readonly] {
        background-color: var(--gray-light);
        color: var(--gray);
        cursor: not-allowed;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .btn {
        padding: 0.9rem 1.8rem;
        border-radius: 30px;
        border: none;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: var(--shadow-sm);
    }

    .btn.warning {
        background: #f59e0b;
        color: #111827;
    }

    .btn.warning:hover {
        background: #e69008;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .btn.neutral {
        background: var(--gray-light);
        color: var(--text);
    }

    .btn.neutral:hover {
        background: #d1d5db;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* Indications pour les champs */
    .field-info {
        font-size: 0.8rem;
        color: var(--gray);
        margin-top: 0.25rem;
        font-style: italic;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .app-header {
            padding: 1.5rem 1rem;
        }
        
        .app-header h1 {
            font-size: 1.5rem;
        }
        
        .container {
            margin: 1.5rem auto;
            padding: 0 1rem;
        }
        
        .form-card {
            padding: 2rem 1.5rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .app-header h1 {
            font-size: 1.3rem;
        }
        
        .form-card {
            padding: 1.5rem 1rem;
            gap: 1rem;
        }
        
        .form-card input,
        .form-card textarea,
        .form-card select {
            padding: 0.8rem;
        }
    }
</style>
<body>
    <header class="app-header">
        <h1 data-i18n="edit_personnel">Modifier un Personnel dans le service Information Technology</h1>
    </header>

    <main class="container">
        <form class="form-card" method="POST" action="{{ route('editpers', $personnel->id_personnel) }}">
            @csrf
            @method('PUT')
            
            <label>
                <span data-i18n="id">ID</span>
                <input type="text" name="id_personnel" readonly value="{{ $personnel->id_personnel }}">
                <span class="field-info" data-i18n="id_info">Identifiant unique - Non modifiable</span>
            </label>

            <label>
                <span data-i18n="matricule">Matricule</span>
                <input type="text" name="matricule" required value="{{ $personnel->Matricule }}">
                <span class="field-info" data-i18n="matricule_info">Identifiant professionnel du personnel</span>
            </label>
            
            <label>
                <span data-i18n="nom">Nom</span>
                <input type="text" name="nom" required value="{{ $personnel->Nom }}">
            </label>

            <label>
                <span data-i18n="prenom">Prénom</span>
                <input type="text" name="prenom" required value="{{ $personnel->Prenom }}">
            </label>

            <label>
                <span data-i18n="email">Email</span>
                <input type="email" name="email" required value="{{ $personnel->email }}">
                <span class="field-info" data-i18n="email_info">Adresse email professionnelle</span>
            </label>

            <label>
                <span data-i18n="password">Mot de passe</span>
                <input type="password" name="password" maxlength="25" required >
                <span class="field-info" data-i18n="password_info">
                    Pour plus de sécurité :<br>
                    Utilisez un mot de passe unique.<br>
                    Incluant des majuscules, des minuscules, des chiffres et des caractères spéciaux.<br>
                    Eviter les informations personnelles évidentes.
                </span>
            </label>

            <label>
                <span data-i18n="telephone">Téléphone</span>
                <input type="text" name="telephone" maxlength="8" required value="{{ $personnel->Telephone }}">
                <span class="field-info" data-i18n="telephone_info">8 chiffres maximum</span>
            </label>

            <label>
                <span data-i18n="position">Position</span>
                <input type="text" name="position" required value="{{ $personnel->Position }}">
                <span class="field-info" data-i18n="position_info">Ex: Développeur, Administrateur, Technicien</span>
            </label>

            <div class="form-actions">
                <button type="submit" class="btn warning">
                    <i class="bi bi-pencil"></i> <span data-i18n="modifier">Modifier</span>
                </button>
                <button type="button" class="btn neutral" onclick="window.location.href='{{ url('/accueil/login/dashboard/consultpers') }}'">
                    <i class="bi bi-x-circle"></i> <span data-i18n="annuler">Annuler</span>
                </button>
            </div>
        </form>
    </main>

<script>
// 🌍 Traductions FR / DE
const translations = {
    fr: {
        edit_personnel: "Modifier un Personnel dans le service Information Technology",
        id: "ID",
        id_info: "Identifiant unique - Non modifiable",
        matricule: "Matricule",
        matricule_info: "Identifiant professionnel du personnel",
        nom: "Nom",
        prenom: "Prénom",
        email: "Email",
        email_info: "Adresse email professionnelle",
        password: "Mot de passe",
        password_info: "Pour plus de sécurité :\nUtilisez un mot de passe unique.\nIncluant des majuscules, des minuscules, des chiffres et des caractères spéciaux.\nEviter les informations personnelles évidentes.",
        telephone: "Téléphone",
        telephone_info: "8 chiffres maximum",
        position: "Position",
        position_info: "Ex: Développeur, Administrateur, Technicien",
        modifier: "Modifier",
        annuler: "Annuler"
    },
    de: {
        edit_personnel: "Mitarbeiter im Bereich Information Technology bearbeiten",
        id: "ID",
        id_info: "Eindeutige Kennung - nicht änderbar",
        matricule: "Matrikelnummer",
        matricule_info: "Berufliche Kennung des Mitarbeiters",
        nom: "Nachname",
        prenom: "Vorname",
        email: "E-Mail",
        email_info: "Berufliche E-Mail-Adresse",
        password: "Passwort",
        password_info: "Für mehr Sicherheit:\nVerwenden Sie ein eindeutiges Passwort.\nEnthält Groß- und Kleinbuchstaben, Zahlen und Sonderzeichen.\nVermeiden Sie offensichtliche persönliche Informationen.",
        telephone: "Telefon",
        telephone_info: "Maximal 8 Ziffern",
        position: "Position",
        position_info: "z.B.: Entwickler, Administrator, Techniker",
        modifier: "Bearbeiten",
        annuler: "Abbrechen"
    }
};

// 🔄 Fonction switch de langue
function switchLanguage(lang) {
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if(translations[lang][key]) el.textContent = translations[lang][key];
    });
}

document.getElementById('language-switcher').addEventListener('change', function() {
    const selectedLang = this.value;
    switchLanguage(selectedLang);
    localStorage.setItem('lang', selectedLang);
});

// 🌟 Au chargement
document.addEventListener('DOMContentLoaded', function() {
    const defaultLang = localStorage.getItem('lang') || 'fr';
    document.getElementById('language-switcher').value = defaultLang;
    switchLanguage(defaultLang);

    // Animation d'entrée
    const formCard = document.querySelector('.form-card');
    formCard.style.opacity = '0';
    formCard.style.transform = 'translateY(20px)';
    setTimeout(() => {
        formCard.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        formCard.style.opacity = '1';
        formCard.style.transform = 'translateY(0)';
    }, 100);

    // Validation du numéro de téléphone
    document.querySelector('input[name="telephone"]').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Gestion du champ mot de passe
    const passwordField = document.querySelector('input[name="password"]');
    const originalPassword = "{{ $personnel->password }}";
    
    passwordField.addEventListener('focus', function() {
        if (this.value === originalPassword) this.value = '';
    });
    
    passwordField.addEventListener('blur', function() {
        if (this.value === '') this.value = originalPassword;
    });
});
</script>

</body>
@endsection
