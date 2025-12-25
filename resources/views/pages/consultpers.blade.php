@extends('layouts.pageprin2')

@section('content8')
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

    .btn.secondary {
        background: var(--gray-light);
        color: var(--text);
        box-shadow: var(--shadow-sm);
    }

    .btn.secondary:hover {
        background: #d1d5db;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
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

    .pers-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1100px;
    }

    .pers-table thead th {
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

    .pers-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--gray-light);
    }

    /* Rayures et effets de survol */
    .pers-table tbody tr {
        transition: var(--transition);
    }

    .pers-table tbody tr:nth-child(even) {
        background: #fafafa;
    }

    .pers-table tbody tr:hover {
        background: rgba(0, 100, 102, 0.03);
        transform: translateX(2px);
    }

    /* Actions groupées */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    /* Badge pour les positions */
    .position-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .position-manager {
        background: rgba(79, 70, 229, 0.1);
        color: #4f46e5;
    }

    .position-technician {
        background: rgba(22, 163, 74, 0.1);
        color: #16a34a;
    }

    .position-admin {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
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
            gap: 1.5rem;
        }
        
        .search-box {
            width: 100%;
        }
        
        .search-box input {
            width: 100%;
        }
        
        .toolbar-actions {
            width: 100%;
            justify-content: center;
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
        
        .pers-table thead th,
        .pers-table tbody td {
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
<div class="app-header">
    <h1 data-i18n="title">Liste des personnels dans le service Information Technology</h1>
    <p class="subtitle" data-i18n="subtitle">Gestion des ressources humaines IT DRÄXLMAIER</p>
</div>

<main class="container">
    <section class="toolbar" aria-label="Actions sur le personnel">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Rechercher un personnel..." id="searchInput" data-i18n-placeholder="search_placeholder">
        </div>
        
        <div class="toolbar-actions">
            <button class="btn secondary" onclick="window.location='{{ url('/accueil/login/dashboardadmin') }}'">
                <i class="bi bi-house"></i> <span data-i18n="dashboard">Retour au Dashboard</span>
            </button>

            <button class="btn primary" onclick="window.location='{{ url('/accueil/login/dashboard/consultpers/ajoutpers') }}'">
                <i class="bi bi-person-plus"></i> <span data-i18n="add_personnel">Ajouter personnel</span>
            </button>
        </div>
    </section>

    <section class="table-wrapper">
        <table class="pers-table">
            <thead>
                <tr>
                    <th data-i18n="id">ID</th>
                    <th data-i18n="matricule">Matricule</th>
                    <th data-i18n="lastname">Nom</th>
                    <th data-i18n="firstname">Prénom</th>
                    <th data-i18n="email">Email</th>
                    <th data-i18n="phone">Téléphone</th>
                    <th data-i18n="position">Position</th>
                    <th data-i18n="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($personnels as $personnel)
                <tr>
                    <td><strong>#{{ $personnel->id_personnel }}</strong></td>
                    <td>{{ $personnel->Matricule }}</td>
                    <td>{{ $personnel->Nom }}</td>
                    <td>{{ $personnel->Prenom }}</td>
                    <td>{{ $personnel->email }}</td>
                    <td>{{ $personnel->Telephone }}</td>
                    <td>
                        <span class="position-badge position-{{ strtolower($personnel->Position) }}">
                            {{ $personnel->Position }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn warning sm" onclick="window.location='{{ url('/accueil/login/dashboard/consultpers/'.$personnel->id_personnel.'/modifpers') }}'">
                                <i class="bi bi-pencil"></i> <span data-i18n="edit">Modifier</span>
                            </button>
                            <button class="btn danger sm" onclick="window.location='{{ url('/accueil/login/dashboard/consultpers/'.$personnel->id_personnel.'/supprimpers') }}'">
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
    <p data-i18n="footer">© 2025 DRÄXLMAIER. Système de gestion du personnel IT.</p>
</footer>

<script>
    // 🌍 Traductions FR/DE
    const translations = {
        fr: {
            title: "Liste des personnels dans le service Information Technology",
            subtitle: "Gestion des ressources humaines IT DRÄXLMAIER",
            dashboard: "Retour au Dashboard",
            add_personnel: "Ajouter personnel",
            id: "ID",
            matricule: "Matricule",
            lastname: "Nom",
            firstname: "Prénom",
            email: "Email",
            phone: "Téléphone",
            position: "Position",
            actions: "Actions",
            edit: "Modifier",
            delete: "Supprimer",
            footer: "© 2025 DRÄXLMAIER. Système de gestion du personnel IT.",
            search_placeholder: "Rechercher un personnel..."
        },
        de: {
            title: "Liste des Mitarbeiter im Bereich Information Technology",
            subtitle: "Verwaltung der IT-Personalressourcen DRÄXLMAIER",
            dashboard: "Zurück zum Dashboard",
            add_personnel: "Mitarbeiter hinzufügen",
            id: "ID",
            matricule: "Matrikelnummer",
            lastname: "Nachname",
            firstname: "Vorname",
            email: "E-Mail",
            phone: "Telefon",
            position: "Position",
            actions: "Aktionen",
            edit: "Bearbeiten",
            delete: "Löschen",
            footer: "© 2025 DRÄXLMAIER. System zur Verwaltung des IT-Personals.",
            search_placeholder: "Mitarbeiter suchen..."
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
            const rows = document.querySelectorAll('.pers-table tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchText) ? '' : 'none';
            });
        });

        // ✨ Animation
        const rows = document.querySelectorAll('.pers-table tbody tr');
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
