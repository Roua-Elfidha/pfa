@extends('layouts.pageprin2')

@section('content12')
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

    .form-card input[readonly],
    .form-card select[readonly] {
        background-color: var(--gray-light);
        color: var(--gray);
        cursor: not-allowed;
    }

    .form-card select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1em;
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

    /* Style spécifique pour les états */
    .state-option {
        padding: 0.5rem;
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

<header class="app-header">
    <h1 data-i18n="title">Changer l'état de cet Équipement</h1>
</header>

<main class="container">
    <form class="form-card" method="POST" 
        action="{{ $isNew 
            ? url('/accueil/login/dashboard/consultequip/'.$equipement->id_equipement.'/storemouv') 
            : url('/accueil/login/dashboard/consultmouv/updatemouv/'.$equipement->id_equipement.'/'.$mouvement->id_mouvement) }}"
    >
        @csrf

        @if(!$isNew)
            @method('PUT')
        @endif

        <label>
            <span data-i18n="reference">Référence</span>
            <input type="text" name="reference" value="{{ $equipement->Reference }}" readonly>
        </label>

        <label>
            <span data-i18n="marque">Marque</span>
            <input type="text" name="marque" value="{{ $equipement->Marque }}" readonly>
        </label>

        <label>
            <span data-i18n="type">Type</span>
            <input type="text" name="type" value="{{ $equipement->Type }}" readonly>
        </label>

        <label>
            <span data-i18n="movement_type">Type de mouvement</span>
            <select name="type_mouvement" id="type_mouvement" required>
                <option value="">--Sélectionnez une option--</option>
                <option value="En stock">En stock</option>
                <option value="Affecté">Affecté</option>
                <option value="En panne">En panne</option>
                <option value="En réparation">En réparation</option>
                <option value="Hors service">Hors service</option>
            </select>
        </label>

        <label>
            <span data-i18n="movement_desc">Description de mouvement</span>
            <textarea name="description_mouvement" rows="3" placeholder="Décrivez le mouvement ou la raison du changement d'état...">{{ old("description_mouvement", $mouvement->Description_mouvement ?? "") }}</textarea>
        </label>

        <label>
            <span data-i18n="movement_date">Date de mouvement</span>
            <input type="date" name="date_mouvement" required value="{{ old('date_mouvement', date('Y-m-d')) }}">
        </label>

        <label>
            <span data-i18n="department">Département</span>
            <select name="id_departement" id="departement" required>
                <option value="">-- Sélectionnez un département --</option>
                @foreach($departements as $dep)
                    <option value="{{ $dep->id_departement }}" {{ old('id_departement', $mouvement->id_departement ?? '') == $dep->id_departement ? 'selected' : '' }}>
                        {{ $dep->Nom_departement }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            <span data-i18n="poste_number">Numéro de poste</span>
            <select name="id_poste" id="id_poste" required>
                <option value="">-- Sélectionnez d'abord un département --</option>
                @if(!$isNew && $mouvement->id_poste)
                    <option value="{{ $mouvement->id_poste }}" selected>
                        {{ $mouvement->poste->num_poste ?? 'Poste #' . $mouvement->id_poste }}
                    </option>
                @endif
            </select>
            <div class="field-info" data-i18n="select_dep_first">Veuillez d'abord sélectionner un département</div>
        </label>

        <div class="form-actions">
            <button type="submit" class="btn primary"><span data-i18n="save">Enregistrer le mouvement</span></button>
            <button type="button" class="btn neutral" onclick="window.location='{{ url('/accueil/login/dashboard/consultmouv') }}'">
                <span data-i18n="cancel">Annuler</span>
            </button>
        </div>
    </form>
</main>

<script>
    const translations = {
        fr: {
            title: "Changer l'état de cet Équipement",
            reference: "Référence",
            marque: "Marque",
            type: "Type",
            movement_type: "Type de mouvement",
            movement_desc: "Description de mouvement",
            movement_date: "Date de mouvement",
            department: "Département",
            poste_number: "Numéro de poste",
            select_dep_first: "Veuillez d'abord sélectionner un département",
            save: "Enregistrer le mouvement",
            cancel: "Annuler"
        },
        de: {
            title: "Status dieses Geräts ändern",
            reference: "Referenz",
            marque: "Marke",
            type: "Typ",
            movement_type: "Bewegungsart",
            movement_desc: "Bewegungsbeschreibung",
            movement_date: "Bewegungsdatum",
            department: "Abteilung",
            poste_number: "Postennummer",
            select_dep_first: "Bitte zuerst eine Abteilung auswählen",
            save: "Bewegung speichern",
            cancel: "Abbrechen"
        }
    };

    function switchLanguage(lang) {
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (translations[lang][key]) {
                el.textContent = translations[lang][key];
            }
        });
    }

    document.getElementById('language-switcher').addEventListener('change', function () {
        switchLanguage(this.value);
    });

    document.addEventListener('DOMContentLoaded', function () {
        const defaultLang = 'fr';
        document.getElementById('language-switcher').value = defaultLang;
        switchLanguage(defaultLang);
    });
</script>

<script>
    // Poste loading logic
    const postesParDep = @json($postesParDep);
    const depSelect = document.getElementById('departement');
    const posteSelect = document.getElementById('id_poste');

    const oldDepartementId = "{{ old('id_departement', $mouvement->id_departement ?? '') }}";
    const oldPosteId = "{{ old('id_poste', $mouvement->id_poste ?? '') }}";

    document.addEventListener('DOMContentLoaded', function () {
        if (oldDepartementId) {
            depSelect.value = oldDepartementId;
            loadPostes(oldDepartementId);
            setTimeout(() => {
                if (oldPosteId) {
                    posteSelect.value = oldPosteId;
                }
            }, 100);
        }
    });

    depSelect.addEventListener('change', function () {
        loadPostes(this.value);
    });

    function loadPostes(departementId) {
        posteSelect.innerHTML = '<option value="">-- Sélectionnez un poste --</option>';
        if (departementId && postesParDep[departementId]) {
            postesParDep[departementId].forEach(poste => {
                const option = document.createElement('option');
                option.value = poste.id_poste;
                option.textContent = poste.num_poste;
                posteSelect.appendChild(option);
            });
            if (oldPosteId && departementId === oldDepartementId) {
                posteSelect.value = oldPosteId;
            }
        } else {
            posteSelect.innerHTML = '<option value="">-- Aucun poste disponible --</option>';
        }
    }
</script>

@endsection
s