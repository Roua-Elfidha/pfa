@extends('layouts.pageprin2')

@section('content3')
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
        background: linear-gradient(rgba(245, 247, 250, 0.9), rgba(228, 232, 240, 0.9)), 
                    url("https://images.seeklogo.com/logo-png/34/2/draxlmaier-logo-png_seeklogo-345050.png");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        color: var(--text);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
        width: 280px;
        background: var(--gradient-primary);
        padding: 25px 15px;
        display: flex;
        flex-direction: column;
        gap: 15px;
        box-shadow: var(--shadow-lg);
        z-index: 10;
    }

    .logo-sidebar {
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .logo-sidebar img {
        height: 150px;
        filter: brightness(0) invert(1);
        position: center ;
        margin-left: 50px;
    }

    .card {
        border-radius: var(--radius);
        padding: 20px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        cursor: pointer;
        transition: var(--transition);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: var(--transition);
    }

    .card:hover {
        transform: translateX(8px);
        background: rgba(255, 255, 255, 0.15);
        box-shadow: var(--shadow-md);
    }

    .card:hover::before {
        left: 100%;
    }

    .card h3 {
        margin-bottom: 12px;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card h3 i {
        font-size: 20px;
    }

    .card p {
        font-size: 14px;
        line-height: 1.5;
        opacity: 0.9;
    }

    /* Main content */
    .main-content {
        flex: 1;
        padding: 30px;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
    }

    .welcome-section {
        background: white;
        border-radius: var(--radius);
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: var(--shadow-md);
        animation: fadeIn 0.8s ease;
        border-left: 4px solid var(--primary);
    }

    .welcome-section h1 {
        color: var(--primary-dark);
        margin-bottom: 15px;
        font-size: 28px;
        font-weight: 700;
    }

    .welcome-section p {
        font-size: 16px;
        color: var(--text);
        line-height: 1.6;
        margin-bottom: 20px;
    }

    /* Stat cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: var(--radius);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        text-align: center;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }

    .stat-card i {
        font-size: 2rem;
        color: var(--primary);
        margin-bottom: 15px;
    }

    .stat-card h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: var(--primary-dark);
        font-weight: 700;
    }

    .stat-card p {
        color: var(--gray);
        font-size: 0.9rem;
    }

    /* Recent activity */
    .recent-activity {
        background: white;
        border-radius: var(--radius);
        padding: 25px;
        box-shadow: var(--shadow-sm);
    }

    .recent-activity h2 {
        color: var(--primary-dark);
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--gray-light);
    }

    .activity-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid var(--gray-light);
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--gray-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: var(--primary);
    }

    .activity-content {
        flex: 1;
    }

    .activity-content p {
        margin-bottom: 5px;
    }

    .activity-time {
        font-size: 0.8rem;
        color: var(--gray);
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes countUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 900px) {
        .container { flex-direction: column; }
        .sidebar { width: 100%; flex-direction: row; overflow-x: auto; padding: 15px; }
        .card { min-width: 250px; }
        .logo-sidebar { display: none; }
    }

    @media (max-width: 600px) {
        .main-content { padding: 20px; }
        .stats-container { grid-template-columns: 1fr; }
        .sidebar { flex-direction: column; }
    }
    .language-switcher-container {
          position: static;
          justify-content: center;
          padding: 0.5rem;
          flex-direction: column;
          align-items: center;
          gap: 0.5rem;
      }
      
      .language-select,
      .theme-toggle {
          min-width: 110px;
          font-size: 0.85rem;
          width: 150px;
      }
    
</style>

@if(Auth::check())
    <div class="welcome-banner" style="background:linear-gradient(45deg, rgba(0, 100, 102, 0.9) 0%, rgba(255, 107, 107, 0.7) 100%); color: white; padding: 1rem; text-align: center; font-size: 1.3rem; font-weight: 600;">
        👋<h6 data-i18n="admin.welcome1"> Welcome,</h6> <span style="color: #006466;"> {{ Auth::user()->Prenom }}</span>
    </div>
@endif

<div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo-sidebar">
            <img src="https://images.seeklogo.com/logo-png/34/2/draxlmaier-logo-png_seeklogo-345050.png" alt="DRÄXLMAIER Logo">
        </div>
        <div class="card" onclick="window.location='{{ url('/accueil/login/dashboard/consultequip') }}'">
            <h3><i class="bi bi-pc"></i> <span data-i18n="admin.equipements">Équipements IT</span></h3>
            <p data-i18n="admin.equipements_desc">Traiter les équipements IT disponibles en analysant toutes leurs descriptions.</p>
        </div>
    
        <div class="card" onclick="window.location='{{ url('/accueil/login/dashboard/consultmouv') }}'">
            <h3><i class="bi bi-arrow-left-right"></i> <span data-i18n="admin.mouvements">Mouvements</span></h3>
            <p data-i18n="admin.mouvements_desc">Posséder une vue d'ensemble des mouvements des équipements IT dans l'équipementier.</p>
        </div>
    </aside>

    <!-- Main content -->
    <main class="main-content">
        <section class="welcome-section">
            <h1 data-i18n="admin.welcome">Bienvenue sur l'application DRÄXLMAIER</h1>
            <p data-i18n="admin.welcome_desc">Vous pouvez voir ici les données affichées de votre tableau de bord. Utilisez les filtres pour affiner votre recherche ou consultez les différentes métriques ci-dessous.</p>
        </section>

        <!-- Stat cards -->
        <div class="stats-container">
            <div class="stat-card">
                <i class="bi bi-pc"></i>
                <h3 id="equipements-count">{{ $equipementsCount }}</h3>
                <p data-i18n="admin.equipements_actifs">Équipements actifs</p>
            </div>
            <div class="stat-card">
                <i class="bi bi-arrow-left-right"></i>
                <h3 id="mouvements-count">{{ $mouvementsCount }}</h3>
                <p data-i18n="admin.mouvements_mois">Mouvements ce mois</p>
            </div>
        </div>

        <!-- Recent activity -->
        <section class="recent-activity">
            <h2 data-i18n="admin.activite_recente">Activité récente</h2>

            @forelse($notifications as $notification)
                <div class="activity-item">
                    <div class="activity-icon">
                        @if(str_contains($notification->data['message'], 'équipement'))
                            <i class="bi bi-pc"></i>
                        @elseif(str_contains($notification->data['message'], 'Mouvement'))
                            <i class="bi bi-arrow-left-right"></i>
                        @else
                            <i class="bi bi-bell"></i>
                        @endif
                    </div>
                    <div class="activity-content">
                        <p>{{ $notification->data['message'] }}</p>
                        <span class="activity-time">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @empty
                <p data-i18n="admin.aucune_activite">Aucune activité récente</p>
            @endforelse
        </section>

    </main>
</div>

<script>
// 🌍 Traductions FR / DE
const translations = {
    fr: {
        "admin.welcome1": "Welcome",
        "admin.equipements": "Équipements IT",
        "admin.equipements_desc": "Traiter les équipements IT disponibles en analysant toutes leurs descriptions.",
        "admin.mouvements": "Mouvements",
        "admin.mouvements_desc": "Posséder une vue d'ensemble des mouvements des équipements IT dans l'équipementier.",
        "admin.welcome": "Bienvenue sur l'application DRÄXLMAIER",
        "admin.welcome_desc": "Vous pouvez voir ici les données affichées de votre tableau de bord. Utilisez les filtres pour affiner votre recherche ou consultez les différentes métriques ci-dessous.",
        "admin.equipements_actifs": "Équipements actifs",
        "admin.mouvements_mois": "Mouvements ce mois",
        "admin.activite_recente": "Activité récente",
        "admin.aucune_activite": "Aucune activité récente"
    },
    de: {
        "admin.welcome1": "Willkommen",
        "admin.equipements": "IT-Geräte",
        "admin.equipements_desc": "Bearbeiten Sie die verfügbaren IT-Geräte, indem Sie alle ihre Beschreibungen analysieren.",
        "admin.mouvements": "Bewegungen",
        "admin.mouvements_desc": "Verschaffen Sie sich einen Überblick über die Bewegungen der IT-Geräte im Unternehmen.",
        "admin.welcome": "Willkommen bei der DRÄXLMAIER-Anwendung",
        "admin.welcome_desc": "Hier können Sie die auf Ihrem Dashboard angezeigten Daten sehen. Verwenden Sie Filter, um Ihre Suche zu verfeinern oder sehen Sie sich die verschiedenen Metriken unten an.",
        "admin.equipements_actifs": "Aktive Geräte",
        "admin.mouvements_mois": "Bewegungen diesen Monat",
        "admin.activite_recente": "Letzte Aktivität",
        "admin.aucune_activite": "Keine aktuelle Aktivität"
    }
};

// 🔄 Fonction de switch de langue
function switchLanguage(lang) {
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if(translations[lang][key]) el.textContent = translations[lang][key];
    });
    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        if(translations[lang][key]) el.placeholder = translations[lang][key];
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

    // Compteurs animés
    function animateCounter(elementId, targetValue, duration = 2000) {
        const element = document.getElementById(elementId);
        let currentValue = 0;
        const increment = Math.ceil(targetValue / (duration / 16));
        const timer = setInterval(() => {
            currentValue += increment;
            if(currentValue >= targetValue) { currentValue = targetValue; clearInterval(timer); }
            element.textContent = currentValue.toLocaleString();
        }, 16);
    }
    animateCounter('equipements-count', {{ $equipementsCount }});
    animateCounter('mouvements-count', {{ $mouvementsCount }});
});
</script>
@endsection
