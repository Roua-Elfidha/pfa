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
        background: #f5f5f5;
        margin: 0;
        padding: 0;
        min-height: 100vh;
        color: var(--text);
    }

    .app-header {
        background: var(--gradient-primary);
        color: white;
        padding: 2rem 1.5rem;
        text-align: center;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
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

    .app-header p {
        margin: 1rem 0 0;
        opacity: 0.9;
        font-size: 1.1rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .container {
        max-width: 600px;
        margin: 0 auto 3rem;
        padding: 0 1.5rem;
    }

    .card {
        background: white;
        padding: 2.5rem;
        border-radius: var(--radius);
        box-shadow: var(--shadow-lg);
        animation: fadeIn 0.5s ease;
        border-left: 4px solid var(--accent);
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

    .card h2 {
        font-size: 1.5rem;
        color: var(--primary-dark);
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--gray-light);
        text-align: center;
    }

    .detail {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        padding: 0.8rem;
        background: #fafafa;
        border-radius: var(--radius);
        transition: var(--transition);
    }

    .detail:hover {
        background: #f0f0f0;
        transform: translateX(5px);
    }

    .detail span:first-child {
        font-weight: 600;
        color: var(--primary-dark);
        flex: 1;
    }

    .detail span:last-child {
        flex: 2;
        text-align: right;
        color: var(--text);
    }

    .warning-message {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
        padding: 1rem;
        border-radius: var(--radius);
        margin: 1.5rem 0;
        text-align: center;
        font-weight: 500;
    }

    .warning-message i {
        margin-right: 0.5rem;
        color: #f59e0b;
    }

    .buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        justify-content: center;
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

    .btn.danger {
        background: var(--accent);
        color: white;
    }

    .btn.danger:hover {
        background: #d00000;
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
            margin: 0 auto 2rem;
            padding: 0 1rem;
        }
        
        .card {
            padding: 2rem 1.5rem;
        }
        
        .buttons {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
        
        .detail {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .detail span:last-child {
            text-align: left;
        }
    }

    @media (max-width: 480px) {
        .app-header h1 {
            font-size: 1.3rem;
        }
        
        .app-header p {
            font-size: 1rem;
        }
        
        .card {
            padding: 1.5rem 1rem;
        }
        
        .card h2 {
            font-size: 1.3rem;
        }
        
        .detail {
            padding: 0.6rem;
        }
    }
</style>
<body>
    <header class="app-header">
        <h1 data-i18n="supprimer_personnel">Supprimer un employé</h1>
        <p data-i18n="confirmation_suppression_personnel">Êtes-vous sûr de vouloir supprimer cet employé ? Cette action est irréversible.</p>
    </header>

    <main class="container">
        <div class="card">
            <h2 data-i18n="details_personnel">Détails du personnel</h2>
            
            <div class="warning-message">
                <i class="bi bi-exclamation-triangle"></i> <span data-i18n="warning_irreversible">Attention : Cette action ne peut pas être annulée</span>
            </div>

            <div class="detail">
                <span data-i18n="id">ID:</span>
                <span>{{ $personnel->id_personnel }}</span>
            </div>
            
            <div class="detail">
                <span data-i18n="matricule">Matricule:</span>
                <span>{{ $personnel->Matricule }}</span>
            </div>
            
            <div class="detail">
                <span data-i18n="nom">Nom:</span>
                <span>{{ $personnel->Nom }}</span>
            </div>
            
            <div class="detail">
                <span data-i18n="prenom">Prénom:</span>
                <span>{{ $personnel->Prenom }}</span>
            </div>
            
            <div class="detail">
                <span data-i18n="email">Email:</span>
                <span>{{ $personnel->email }}</span>
            </div>
            
            <div class="detail">
                <span data-i18n="telephone">Téléphone:</span>
                <span>{{ $personnel->Telephone }}</span>
            </div>
            
            <div class="detail">
                <span data-i18n="position">Position:</span>
                <span>{{ $personnel->Position }}</span>
            </div>

            <div class="buttons">
                <form action="{{ url('/accueil/login/dashboard/consultpers/'.$personnel->id_personnel.'/deletepers') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" type="submit">
                        <i class="bi bi-trash"></i> <span data-i18n="supprimer_definitivement">Supprimer définitivement</span>
                    </button>
                </form>
                
                <button class="btn neutral" type="button" onclick="window.location.href='{{ url('/accueil/login/dashboard/consultpers') }}'">
                    <i class="bi bi-x-circle"></i> <span data-i18n="annuler">Annuler</span>
                </button>
            </div>
        </div>
    </main>

<script>
// 🌍 Traductions FR / DE
const translations = {
    fr: {
        supprimer_personnel: "Supprimer un employé",
        confirmation_suppression_personnel: "Êtes-vous sûr de vouloir supprimer cet employé ? Cette action est irréversible.",
        details_personnel: "Détails du personnel",
        warning_irreversible: "Attention : Cette action ne peut pas être annulée",
        id: "ID:",
        matricule: "Matricule:",
        nom: "Nom:",
        prenom: "Prénom:",
        email: "Email:",
        telephone: "Téléphone:",
        position: "Position:",
        supprimer_definitivement: "Supprimer définitivement",
        annuler: "Annuler"
    },
    de: {
        supprimer_personnel: "Mitarbeiter löschen",
        confirmation_suppression_personnel: "Sind Sie sicher, dass Sie diesen Mitarbeiter löschen möchten? Diese Aktion kann nicht rückgängig gemacht werden.",
        details_personnel: "Personaldetails",
        warning_irreversible: "Achtung: Diese Aktion kann nicht rückgängig gemacht werden",
        id: "ID:",
        matricule: "Matrikel:",
        nom: "Name:",
        prenom: "Vorname:",
        email: "E-Mail:",
        telephone: "Telefon:",
        position: "Position:",
        supprimer_definitivement: "Endgültig löschen",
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
    const card = document.querySelector('.card');
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    setTimeout(() => {
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
    }, 100);
});
</script>
</body>
@endsection
