@extends('layouts.pageprin2')

@section('content9')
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

    .btn.primary {
        background: var(--primary);
        color: white;
    }

    .btn.primary:hover {
        background: var(--primary-dark);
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
        <h1 data-i18n="personnel.title">Ajouter un personnel dans le service Information Technology</h1>
    </header>

    <main class="container">
        <form class="form-card" method="POST" action="{{ url('/accueil/login/dashboard/consultpers/storepers') }}">
            @csrf
            
            <label>
                <span data-i18n="personnel.matricule">Matricule</span>
                <input type="text" name="matricule" required>
                <span class="field-info" data-i18n="personnel.matricule_hint">Identifiant unique du personnel</span>
            </label>
            
            <label>
                <span data-i18n="personnel.nom">Nom</span>
                <input type="text" name="nom" required>
            </label>
            
            <label>
                <span data-i18n="personnel.prenom">Prénom</span>
                <input type="text" name="prenom" required>
            </label>
            
            <label>
                <span data-i18n="personnel.email">Email</span>
                <input type="email" name="email" required>
                <span class="field-info" data-i18n="personnel.email_hint">Adresse email professionnelle</span>
            </label>
            
            <label>
                <span data-i18n="personnel.password">Mot de passe</span>
                <input type="password" name="password" maxlength="25" required>
                <span class="field-info" data-i18n="personnel.password_hint">Son nom et son prénom avec début de lettre majuscule</span>
            </label>
            
            <label>
                <span data-i18n="personnel.telephone">Numéro de Téléphone</span>
                <input type="text" name="telephone" maxlength="8" required>
                <span class="field-info" data-i18n="personnel.telephone_hint">8 chiffres maximum</span>
            </label>
            
            <label>
                <span data-i18n="personnel.position">Position</span>
                <input type="text" name="position" required>
                <span class="field-info" data-i18n="personnel.position_hint">Ex: Développeur, Administrateur, Technicien</span>
            </label>

            <div class="form-actions">
                <button type="submit" class="btn primary">
                    <i class="bi bi-person-plus"></i> <span data-i18n="personnel.add">Ajouter</span>
                </button>
                <button type="button" class="btn neutral" onclick="window.location='{{ url('/accueil/login/dashboard/consultpers') }}'">
                    <i class="bi bi-x-circle"></i> <span data-i18n="personnel.cancel">Annuler</span>
                </button>
            </div>
        </form>
    </main>

    <script>
        // Language Translations
        const translations = {
            fr: {
                'personnel.title': 'Ajouter un personnel dans le service Information Technology',
                'personnel.matricule': 'Matricule',
                'personnel.matricule_hint': 'Identifiant unique du personnel',
                'personnel.nom': 'Nom',
                'personnel.prenom': 'Prénom',
                'personnel.email': 'Email',
                'personnel.email_hint': 'Adresse email professionnelle',
                'personnel.password': 'Mot de passe',
                'personnel.password_hint': 'Son nom et son prénom avec début de lettre majuscule',
                'personnel.telephone': 'Numéro de Téléphone',
                'personnel.telephone_hint': '8 chiffres maximum',
                'personnel.position': 'Position',
                'personnel.position_hint': 'Ex: Développeur, Administrateur, Technicien',
                'personnel.add': 'Ajouter',
                'personnel.cancel': 'Annuler'
            },
            de: {
                'personnel.title': 'Personal im Bereich Informationstechnologie hinzufügen',
                'personnel.matricule': 'Mitarbeiter-ID',
                'personnel.matricule_hint': 'Eindeutige Kennung des Mitarbeiters',
                'personnel.nom': 'Nachname',
                'personnel.prenom': 'Vorname',
                'personnel.email': 'E-Mail',
                'personnel.email_hint': 'Dienstliche E-Mail-Adresse',
                'personnel.password': 'Passwort',
                'personnel.password_hint': 'Vor- und Nachname mit Großbuchstaben am Anfang',
                'personnel.telephone': 'Telefonnummer',
                'personnel.telephone_hint': 'Maximal 8 Ziffern',
                'personnel.position': 'Position',
                'personnel.position_hint': 'z. B.: Entwickler, Administrator, Techniker',
                'personnel.add': 'Hinzufügen',
                'personnel.cancel': 'Abbrechen'
            }
        };

        // Language Switching
        const switchLanguage = (lang) => {
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang] && translations[lang][key]) {
                    el.textContent = translations[lang][key];
                }
            });
        };

        document.getElementById('language-switcher').addEventListener('change', function () {
            switchLanguage(this.value);
        });

        // Default Language on Load
        window.addEventListener('DOMContentLoaded', function () {
            const defaultLang = 'fr';
            document.getElementById('language-switcher').value = defaultLang;
            switchLanguage(defaultLang);
        });

        // Animate Form
        document.addEventListener('DOMContentLoaded', function () {
            const formCard = document.querySelector('.form-card');
            formCard.style.opacity = '0';
            formCard.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                formCard.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                formCard.style.opacity = '1';
                formCard.style.transform = 'translateY(0)';
            }, 100);
        });

        // Validate Phone Number
        document.querySelector('input[name="telephone"]').addEventListener('input', function (e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>

@endsection
