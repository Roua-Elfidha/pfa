@extends('layouts.pageprin2')

@section('content11')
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

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: var(--text);
        background: #f7fafc;
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .app-header {
        padding: 2rem 1.5rem;
        background: var(--gradient-primary);
        color: white;
        text-align: center;
        box-shadow: var(--shadow-md);
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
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
        margin: 0 0 0.5rem;
        font-size: 2.2rem;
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
        width: 80px;
        height: 4px;
        background: var(--gradient-accent);
        border-radius: 2px;
    }

    .subtitle {
        margin: 0;
        opacity: 0.9;
        font-size: 1.2rem;
        font-weight: 400;
    }

    .main-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: calc(100vh - 140px);
        width: 100%;
    }

    .container {
        width: 100%;
        margin: 0;
        padding: 0 0.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        background: white;
        padding: 1.5rem;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
        margin: 1rem 0;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .toolbar-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .search-box {
        display: flex;
        align-items: center;
        background: var(--gray-light);
        border-radius: 30px;
        padding: 0.5rem 1rem;
        transition: var(--transition);
        min-width: 300px;
    }

    .search-box:focus-within {
        box-shadow: 0 0 0 3px rgba(0, 100, 102, 0.1);
        background: white;
    }

    .search-box i {
        color: var(--primary);
        margin-right: 0.5rem;
    }

    .search-box input {
        border: none;
        outline: none;
        background: transparent;
        font-size: 1rem;
        color: var(--text);
        width: 100%;
    }

    .btn {
        appearance: none;
        border: 0;
        padding: 0.75rem 1.5rem;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .btn.primary {
        background: var(--primary);
        color: white;
        box-shadow: var(--shadow-sm);
    }

    .btn.secondary {
        background: var(--gray-light);
        color: var(--text);
        box-shadow: var(--shadow-sm);
    }

    .btn.secondary:hover {
        background: #d1d5db;
    }

    .btn.sm {
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
    }

    .btn.neutral {
        background: #e9ecef;
        color: var(--text);
    }

    .btn.neutral:hover {
        background: #dee2e6;
    }

    /* TABLEAU OPTIMISÉ POUR TOUTES LES COLONNES */
    .table-section {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 600px;
        margin-bottom: 2rem;
        width: 100%;
        padding: 0;
    }

    .table-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        min-height: 500px;
        max-height: calc(100vh - 300px);
        width: 100%;
    }

    .table-header {
        background: var(--primary);
        color: white;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
        width: 100%;
    }

    .table-title {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .table-stats {
        display: flex;
        gap: 2rem;
        font-size: 0.9rem;
    }

    .stat {
        text-align: center;
    }

    .stat-number {
        display: block;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .stat-label {
        opacity: 0.9;
        font-size: 0.8rem;
    }

    .table-wrapper {
        flex: 1;
        overflow: auto;
        padding: 0;
        width: 100%;
    }

    /* TABLEAU AVEC COLONNES OPTIMISÉES */
    .equip-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed; /* Fixe la largeur des colonnes */
        font-size: 0.9rem; /* Réduction de la taille de police */
        height: 100%;
    }

    /* Largeurs des colonnes optimisées pour tout afficher */
    .equip-table thead th:nth-child(1) { width: 7%; }   /* ID Mouvement */
    .equip-table thead th:nth-child(2) { width: 9%; }   /* Référence */
    .equip-table thead th:nth-child(3) { width: 7%; }   /* Marque */
    .equip-table thead th:nth-child(4) { width: 10%; }  /* Type équipement */
    .equip-table thead th:nth-child(5) { width: 10%; }  /* Type mouvement */
    .equip-table thead th:nth-child(6) { width: 18%; }  /* Description */
    .equip-table thead th:nth-child(7) { width: 9%; }   /* Date mouvement */
    .equip-table thead th:nth-child(8) { width: 10%; }  /* Département */
    .equip-table thead th:nth-child(9) { width: 7%; }   /* Poste */
    .equip-table thead th:nth-child(10) { width: 13%; } /* Actions */

    .equip-table thead th {
        text-align: left;
        padding: 1rem 0.5rem; /* Réduction du padding */
        font-size: 0.85rem; /* Taille de police réduite */
        background: var(--primary-dark);
        color: white;
        font-weight: 600;
        position: sticky;
        top: 0;
        z-index: 10;
        border-bottom: 2px solid var(--primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .equip-table tbody td {
        padding: 0.75rem 0.5rem; /* Réduction du padding */
        vertical-align: middle;
        border-bottom: 1px solid var(--gray-light);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 0.85rem; /* Taille de police réduite */
    }

    .equip-table tbody tr {
        transition: var(--transition);
    }

    .equip-table tbody tr:nth-child(even) {
        background: #fafafa;
    }

    .equip-table tbody tr:hover {
        background: rgba(0, 100, 102, 0.05);
        transform: translateX(2px);
    }

    .action-buttons {
        display: flex;
        gap: 0.3rem; /* Espacement réduit */
        flex-wrap: nowrap;
        justify-content: center;
    }

    .mouvement-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem; /* Padding réduit */
        border-radius: 20px;
        font-size: 0.75rem; /* Taille de police réduite */
        font-weight: 600;
        white-space: nowrap;
        text-align: center;
        letter-spacing: 0.2px;
    }

    .mouvement-stock {
        background: rgba(59, 130, 246, 0.15);
        color: #3b82f6;
    }

    .mouvement-entree {
        background: #0f913f2b;
        color: #0f913e;
    }

    .mouvement-panne {
        background: #e22f2f26;
        color: #e22f2f;
    }

    .mouvement-reparation {
        background: #efb90926;
        color: #efb909;
    }

    .mouvement-horsservice {
        background: #3a404b1f;
        color: #3a404b;
    }

    .date-cell {
        white-space: nowrap;
        font-size: 0.8rem;
    }

    .equip-table td strong {
        color: var(--primary);
        font-size: 0.85rem;
    }

    .app-footer {
        text-align: center;
        color: var(--gray);
        padding: 1.5rem 1rem;
        margin-top: auto;
        font-size: 0.9rem;
        background: white;
        border-top: 1px solid var(--gray-light);
        flex-shrink: 0;
        width: 100%;
    }

    /* Scroll bars */
    .table-wrapper::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .table-wrapper::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .table-wrapper::-webkit-scrollbar-thumb {
        background: var(--primary);
        border-radius: 10px;
    }

    .table-wrapper::-webkit-scrollbar-thumb:hover {
        background: var(--primary-dark);
    }

    /* Permet le scroll horizontal si nécessaire */
    .table-wrapper {
        overflow-x: auto;
        overflow-y: auto;
    }

    @media (max-width: 1024px) {
        .container {
            padding: 0 0.25rem;
        }
        
        .toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }
        
        .search-box {
            width: 100%;
            min-width: auto;
        }
        
        .toolbar-actions {
            width: 100%;
            justify-content: center;
        }

        .table-header {
            padding: 1rem 1.5rem;
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .table-stats {
            width: 100%;
            justify-content: space-around;
        }

        /* Ajustement des colonnes pour tablettes */
        .equip-table {
            font-size: 0.8rem;
        }
        
        .equip-table thead th:nth-child(1) { width: 6%; }
        .equip-table thead th:nth-child(2) { width: 8%; }
        .equip-table thead th:nth-child(3) { width: 6%; }
        .equip-table thead th:nth-child(4) { width: 9%; }
        .equip-table thead th:nth-child(5) { width: 9%; }
        .equip-table thead th:nth-child(6) { width: 16%; }
        .equip-table thead th:nth-child(7) { width: 8%; }
        .equip-table thead th:nth-child(8) { width: 9%; }
        .equip-table thead th:nth-child(9) { width: 6%; }
        .equip-table thead th:nth-child(10) { width: 12%; }

        .equip-table thead th,
        .equip-table tbody td {
            padding: 0.6rem 0.4rem;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 768px) {
        .app-header {
            padding: 1.5rem 1rem;
        }
        
        .app-header h1 {
            font-size: 1.8rem;
        }
        
        .subtitle {
            font-size: 1rem;
        }
        
        .toolbar-actions {
            flex-direction: column;
            width: 100%;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 0.2rem;
        }

        .table-container {
            max-height: calc(100vh - 250px);
        }

        /* Pour les petits écrans, on permet le scroll horizontal */
        .table-wrapper {
            overflow-x: auto;
        }

        .equip-table {
            table-layout: auto;
            min-width: 900px; /* Largeur minimale pour garder toutes les colonnes */
        }

        .equip-table thead th,
        .equip-table tbody td {
            padding: 0.5rem 0.3rem;
            font-size: 0.75rem;
        }

        .mouvement-badge {
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
        }
    }

    @media (max-width: 480px) {
        .app-header h1 {
            font-size: 1.5rem;
        }
        
        .table-header {
            padding: 1rem;
        }
        
        .table-title {
            font-size: 1.2rem;
        }
        
        .equip-table thead th,
        .equip-table tbody td {
            padding: 0.4rem 0.2rem;
            font-size: 0.7rem;
        }

        .stat-number {
            font-size: 1.2rem;
        }

        .mouvement-badge {
            font-size: 0.65rem;
            padding: 0.15rem 0.3rem;
        }

        .btn.sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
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

    .table-container, .toolbar {
        animation: fadeIn 0.6s ease;
    }
    </style>
<div class="app-header">
    <h1 data-i18n="title">Historique des mouvements d'équipements</h1>
    <p class="subtitle" data-i18n="subtitle">Suivi complet des déplacements du parc informatique DRÄXLMAIER</p>
</div>

<div class="main-container">
    <main class="container">
        <section class="toolbar" aria-label="Actions sur les mouvements">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Rechercher un mouvement..." id="searchInput" data-i18n-placeholder="search_placeholder">
            </div>
            
             @php
    $dashboardUrl = url('/'); // valeur par défaut
    $user = auth()->user();
    if ($user->role === 'admin') {
        $dashboardUrl = url('/accueil/login/dashboardadmin');
    } elseif ($user->role === 'personnel_it' || $user->role === 'membre') {
        $dashboardUrl = url('/accueil/login/dashboardpersonnel');
    }
@endphp

<div class="toolbar-actions">
    <button class="btn secondary" onclick="window.location='{{ $dashboardUrl }}'">
        <i class="bi bi-house"></i> <span data-i18n="dashboard">Retour au Dashboard</span>
    </button>
                <button class="btn primary" onclick="window.location='{{ url('/accueil/login/dashboard/consultequip') }}'">
                    <i class="bi bi-pc"></i> <span data-i18n="equipments">Équipements</span>
                </button>
            </div>
        </section>

        <section class="table-section">
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title" data-i18n="list">Liste des mouvements</h2>
                    <div class="table-stats">
                        <div class="stat">
                            <span class="stat-number">{{ $mouvements->count() }}</span>
                            <span class="stat-label" data-i18n="total">Total</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">{{ $mouvements->where('Type_mouvement', 'Affecté')->count() }}</span>
                            <span class="stat-label" data-i18n="assigned">Affectés</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">{{ $mouvements->where('Type_mouvement', 'En stock')->count() }}</span>
                            <span class="stat-label" data-i18n="in_stock">En stock</span>
                        </div>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table class="equip-table">
                        <thead>
                            <tr>
                                <th data-i18n="id_mvt">ID Mouvement</th>
                                <th data-i18n="ref">Référence</th>
                                <th data-i18n="brand">Marque</th>
                                <th data-i18n="type_equip">Type équipement</th>
                                <th data-i18n="type_mvt">Type mouvement</th>
                                <th data-i18n="desc">Description</th>
                                <th data-i18n="date_mvt">Date mouvement</th>
                                <th data-i18n="dep">Département</th>
                                <th data-i18n="poste">Poste</th>
                                <th data-i18n="actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mouvements as $mouvement)
                            <tr>
                                <td><strong>#{{ $mouvement->id_mouvement }}</strong></td>
                                <td>{{ $mouvement->equipement->Reference }}</td>
                                <td>{{ $mouvement->equipement->Marque }}</td>
                                <td>{{ $mouvement->equipement->Type }}</td>
                                <td>
                                    @php
                                        $badgeClass = 'mouvement-stock'; 
                                        $type = strtolower($mouvement->Type_mouvement);

                                        if (str_contains($type, 'stock')) $badgeClass = 'mouvement-stock'; 
                                        elseif (str_contains($type, 'affecté')) $badgeClass = 'mouvement-entree';
                                        elseif (str_contains($type, 'panne')) $badgeClass = 'mouvement-panne';
                                        elseif (str_contains($type, 'réparation')) $badgeClass = 'mouvement-reparation';
                                        elseif (str_contains($type, 'hors service')) $badgeClass = 'mouvement-horsservice';
                                    @endphp
                                    <span class="mouvement-badge {{ $badgeClass }}">
                                        {{ $mouvement->Type_mouvement }}                    
                                    </span>                     
                                </td>
                                <td title="{{ $mouvement->Description_mouvement }}">
                                    {{ Str::limit($mouvement->Description_mouvement, 40) }}
                                </td>
                                <td class="date-cell">{{ \Carbon\Carbon::parse($mouvement->Date_Mouvement)->format('d/m/Y H:i') }}</td>
                                <td>{{ $mouvement->departement?->Nom_departement ?? '-' }}</td>
                                <td>{{ $mouvement->poste?->num_poste ?? '-' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn neutral sm" onclick="window.location='{{ url('/accueil/login/dashboard/consultequip/'.$mouvement->equipement->id_equipement.'/changeretat') }}'">
                                            <i class="bi bi-arrow-repeat"></i> <span data-i18n="change_status">Changer État</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <footer class="app-footer">
        <p data-i18n="footer">© 2025 DRÄXLMAIER. Système de gestion des mouvements d'équipements.</p>
    </footer>
</div>

<script>
    // 🌍 Traductions FR/DE
    const translations = {
        fr: {
            title: "Historique des mouvements d'équipements",
            subtitle: "Suivi complet des déplacements du parc informatique DRÄXLMAIER",
            dashboard: "Dashboard",
            equipments: "Équipements",
            list: "Liste des mouvements",
            total: "Total",
            assigned: "Affectés",
            in_stock: "En stock",
            id_mvt: "ID Mouvement",
            ref: "Référence",
            brand: "Marque",
            type_equip: "Type équipement",
            type_mvt: "Type mouvement",
            desc: "Description",
            date_mvt: "Date mouvement",
            dep: "Département",
            poste: "Poste",
            actions: "Actions",
            change_status: "Changer État",
            footer: "© 2025 DRÄXLMAIER. Système de gestion des mouvements d'équipements.",
            search_placeholder: "Rechercher un mouvement..."
        },
        de: {
            title: "Verlauf der Gerätebewegungen",
            subtitle: "Umfassende Nachverfolgung der IT-Gerätebewegungen DRÄXLMAIER",
            dashboard: "Dashboard",
            equipments: "Geräte",
            list: "Liste der Bewegungen",
            total: "Gesamt",
            assigned: "Zugewiesen",
            in_stock: "Auf Lager",
            id_mvt: "Bewegungs-ID",
            ref: "Referenz",
            brand: "Marke",
            type_equip: "Gerätetyp",
            type_mvt: "Bewegungsart",
            desc: "Beschreibung",
            date_mvt: "Bewegungsdatum",
            dep: "Abteilung",
            poste: "Posten",
            actions: "Aktionen",
            change_status: "Status ändern",
            footer: "© 2025 DRÄXLMAIER. System zur Verwaltung von Gerätebewegungen.",
            search_placeholder: "Bewegung suchen..."
        }
    };

    function switchLanguage(lang) {
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (translations[lang][key]) {
                el.textContent = translations[lang][key];
            }
        });
        document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
            const key = el.getAttribute('data-i18n-placeholder');
            if (translations[lang][key]) {
                el.placeholder = translations[lang][key];
            }
        });
    }

    document.getElementById('language-switcher').addEventListener('change', function () {
        const selectedLang = this.value;
        switchLanguage(selectedLang);
        localStorage.setItem('lang', selectedLang);
    });

    document.addEventListener('DOMContentLoaded', function () {
        const defaultLang = localStorage.getItem('lang') || 'fr';
        document.getElementById('language-switcher').value = defaultLang;
        switchLanguage(defaultLang);

        // 🔍 Recherche
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const searchText = this.value.toLowerCase();
            const rows = document.querySelectorAll('.equip-table tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchText) ? '' : 'none';
            });
        });

        // ✨ Animation
        const rows = document.querySelectorAll('.equip-table tbody tr');
        rows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateX(-20px)';
            setTimeout(() => {
                row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateX(0)';
            }, 100 + (index * 50));
        });
    });
</script>
@endsection
