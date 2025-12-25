@extends('layouts.pageprin2')

@section('content5')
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

    .btn.primary {
        background: var(--primary);
        color: white;
    }

    .btn.primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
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
        <h1 data-i18n="equip.add_title">Ajouter un Équipement</h1>
    </header>

    <main class="container">
        <form class="form-card" method="POST" action="{{ url('/accueil/login/dashboard/ajoutequip/storeequip') }}">
            @csrf
            <label>
                <span data-i18n="equip.reference">Référence</span>
                <input type="text" name="reference" required>
            </label>
            
            <label>
                <span data-i18n="equip.brand">Marque</span>
                <input type="text" name="marque" required>
            </label>
            
            <label>
                <span data-i18n="equip.description">Description</span>
                <textarea name="description" rows="3"></textarea>
            </label>
            
            <label>
                <span data-i18n="equip.type">Type</span>
                <input type="text" name="type" required>
            </label>
            
            <div class="form-actions">
                <button type="submit" class="btn primary">
                    <i class="bi bi-plus-circle"></i> 
                    <span data-i18n="equip.add">Ajouter</span>
                </button>
                <button type="button" class="btn neutral" onclick="window.location='{{ url('/accueil/login/dashboard/consultequip') }}'">
                    <i class="bi bi-x-circle"></i> 
                    <span data-i18n="equip.cancel">Annuler</span>
                </button>
            </div>
        </form>
    </main>

    <script>
        const translations = {
            fr: {
                'equip.add_title': 'Ajouter un Équipement',
                'equip.reference': 'Référence',
                'equip.brand': 'Marque',
                'equip.description': 'Description',
                'equip.type': 'Type',
                'equip.add': 'Ajouter',
                'equip.cancel': 'Annuler'
            },
            de: {
                'equip.add_title': 'Gerät hinzufügen',
                'equip.reference': 'Referenz',
                'equip.brand': 'Marke',
                'equip.description': 'Beschreibung',
                'equip.type': 'Typ',
                'equip.add': 'Hinzufügen',
                'equip.cancel': 'Abbrechen'
            }
        };

        const switchLanguage = (lang) => {
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang] && translations[lang][key]) {
                    el.textContent = translations[lang][key];
                }
            });
        };

        document.getElementById('language-switcher').addEventListener('change', (e) => {
            const selectedLang = e.target.value;
            switchLanguage(selectedLang);
        });

        // Optional: Auto-detect browser language (default to fr)
        window.addEventListener('DOMContentLoaded', () => {
            const defaultLang = 'fr';
            document.getElementById('language-switcher').value = defaultLang;
            switchLanguage(defaultLang);
        });
    </script>
</body>

@endsection
