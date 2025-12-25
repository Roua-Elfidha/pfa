
@extends('layouts.pageprin2')

@section('content4')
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
        color: var(--text);
        background: #f7fafc;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    /* ===== En-tête amélioré ===== */
    .app-header {
        padding: 2.5rem 1.5rem 1.5rem;
        background: var(--gradient-primary);
        color: white;
        text-align: center;
        margin-bottom: 2rem;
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
        margin: 0 0 0.5rem;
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

    .subtitle {
        margin: 0;
        opacity: 0.9;
        font-size: 1.1rem;
        font-weight: 400;
    }

    /* ===== Conteneur principal ===== */
    .container {
        max-width: 1400px;
        margin: -3rem auto 2rem;
        padding: 0 1.5rem;
    }

    /* ===== Barre d'actions améliorée ===== */
    .toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        background: white;
        padding: 1.5rem;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
        margin-bottom: 2rem;
        align-items: center;
        justify-content: space-between;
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
        width: 250px;
    }

    /* Boutons améliorés */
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

    .btn:active {
        transform: translateY(1px);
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

    .btn.warning {
        background: #f59e0b;
        color: #111827;
        box-shadow: var(--shadow-sm);
    }

    .btn.danger {
        background: var(--accent);
        color: white;
        box-shadow: var(--shadow-sm);
    }

    .btn.neutral {
        background: var(--secondary);
        color: white;
        box-shadow: var(--shadow-sm);
    }

    .btn.sm {
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
    }

    /* ===== Tableau amélioré ===== */
    .table-wrapper {
        background: white;
        padding: 1.5rem;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
        overflow: auto;
        margin-bottom: 2rem;
    }

    .equip-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }

    .equip-table thead th {
        text-align: left;
        padding: 1rem;
        font-size: 0.95rem;
        background: var(--gray-light);
        color: var(--primary-dark);
        font-weight: 600;
        position: sticky;
        top: 0;
        z-index: 1;
        border-bottom: 2px solid var(--primary);
    }

    .equip-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--gray-light);
    }

    /* Rayures et effets de survol */
    .equip-table tbody tr {
        transition: var(--transition);
    }

    .equip-table tbody tr:nth-child(even) {
        background: #fafafa;
    }

    .equip-table tbody tr:hover {
        background: rgba(0, 100, 102, 0.03);
        transform: translateX(2px);
    }

    /* Actions groupées */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    /* Badge pour les états */
    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-active {
        background: rgba(56, 176, 0, 0.1);
        color: #38b000;
    }

    .status-inactive {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        gap: 0.5rem;
    }

    .pagination .btn {
        padding: 0.5rem 1rem;
    }

    /* Pied de page amélioré */
    .app-footer {
        text-align: center;
        color: var(--gray);
        padding: 2rem 1rem;
        margin-top: 2rem;
        font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .container {
            padding: 0 1rem;
        }
        
        .toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        
        .search-box {
            width: 100%;
        }
        
        .search-box input {
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .app-header {
            padding: 2rem 1rem 1rem;
        }
        
        .app-header h1 {
            font-size: 1.5rem;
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
        }
    }

    @media (max-width: 480px) {
        .app-header h1 {
            font-size: 1.3rem;
        }
        
        .subtitle {
            font-size: 0.9rem;
        }
        
        .table-wrapper {
            padding: 1rem;
        }
        
        .equip-table thead th,
        .equip-table tbody td {
            padding: 0.75rem 0.5rem;
        }
    }

    /* Animation d'entrée */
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

    .table-wrapper, .toolbar {
        animation: fadeIn 0.6s ease;
    }
</style>
<body>

    <div class="app-header">
        <h1 data-i18n="title">Liste des équipements et états de mouvement</h1>
        <p class="subtitle" data-i18n="subtitle">Gestion complète du parc informatique DRÄXLMAIER</p>
    </div>

    <main class="container">
        <section class="toolbar" aria-label="Actions sur les équipements">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Rechercher un équipement..." id="searchInput" data-i18n-placeholder="search_placeholder">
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

    <button class="btn primary" onclick="window.location='{{ url('/accueil/login/dashboard/consultequip/ajoutequip') }}'">
        <i class="bi bi-plus-circle"></i> <span data-i18n="add_equipment">Ajouter équipement</span>
    </button>
</div>

        </section>

        <section class="table-wrapper">
            <table class="equip-table">
                <thead>
                    <tr>
                        <th data-i18n="id">ID Equipement</th>
                        <th data-i18n="ref">Référence</th>
                        <th data-i18n="brand">Marque</th>
                        <th data-i18n="type">Type</th>
                        <th data-i18n="desc">Description</th>
                        <th data-i18n="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($equipements as $equipement)
                    <tr>
                        <td><strong>#{{ $equipement->id_equipement }}</strong></td>
                        <td>{{ $equipement->Reference }}</td>
                        <td>{{ $equipement->Marque }}</td>
                        <td>{{ $equipement->Type }}</td>
                        <td>{{ $equipement->Description }}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn warning sm" onclick="window.location='{{ url('/accueil/login/dashboard/consultequip/'.$equipement->id_equipement.'/modifequip') }}'">
                                    <i class="bi bi-pencil"></i> <span data-i18n="edit">Modifier</span>
                                </button>
                                <button class="btn neutral sm" onclick="window.location='{{ url('/accueil/login/dashboard/consultequip/'.$equipement->id_equipement.'/changeretat') }}'">
                                    <i class="bi bi-arrow-repeat"></i> <span data-i18n="change_status">Changer État</span>
                                </button>
                                <button class="btn danger sm" onclick="window.location='{{ url('/accueil/login/dashboard/consultequip/'.$equipement->id_equipement.'/supprimequip') }}'">
                                    <i class="bi bi-trash"></i> <span data-i18n="delete">Supprimer</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>

    <footer class="app-footer">
        <p data-i18n="footer">© 2025 DRÄXLMAIER. Système de gestion des équipements IT.</p>
    </footer>

    <script>
        // Translation dictionary
        const translations = {
            fr: {
                title: "Liste des équipements et états de mouvement",
                subtitle: "Gestion complète du parc informatique DRÄXLMAIER",
                dashboard: "Retour au Dashboard",
                add_equipment: "Ajouter équipement",
                id: "ID Equipement",
                ref: "Référence",
                brand: "Marque",
                type: "Type",
                desc: "Description",
                actions: "Actions",
                edit: "Modifier",
                change_status: "Changer État",
                delete: "Supprimer",
                footer: "© 2025 DRÄXLMAIER. Système de gestion des équipements IT.",
                search_placeholder: "Rechercher un équipement..."
            },
            de: {
                title: "Liste der Geräte und Bewegungsstatus",
                subtitle: "Umfassendes IT-Asset-Management DRÄXLMAIER",
                dashboard: "Zurück zum Dashboard",
                add_equipment: "Gerät hinzufügen",
                id: "Geräte-ID",
                ref: "Referenz",
                brand: "Marke",
                type: "Typ",
                desc: "Beschreibung",
                actions: "Aktionen",
                edit: "Bearbeiten",
                change_status: "Status ändern",
                delete: "Löschen",
                footer: "© 2025 DRÄXLMAIER. IT-Geräteverwaltungssystem.",
                search_placeholder: "Gerät suchen..."
            }
        };

        function switchLanguage(lang) {
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang][key]) {
                    el.textContent = translations[lang][key];
                }
            });

            // Handle placeholders (like for input fields)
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
            localStorage.setItem('lang', selectedLang); // Optional: Persist selection
        });

        document.addEventListener('DOMContentLoaded', function () {
            const defaultLang = localStorage.getItem('lang') || 'fr';
            document.getElementById('language-switcher').value = defaultLang;
            switchLanguage(defaultLang);
        });
    </script>

    <script>
        // 🔍 Search function
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const searchText = this.value.toLowerCase();
            const rows = document.querySelectorAll('.equip-table tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchText) ? '' : 'none';
            });
        });

        // ✨ Row animation
        document.addEventListener('DOMContentLoaded', function () {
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
</body>

@endsection
