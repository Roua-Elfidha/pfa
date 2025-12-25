<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DRÄXLMAIER</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    /* Variables CSS pour une cohérence */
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
      --success: #38b000;
      --warning: #faa307;
      --danger: #d00000;
      --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      --gradient-accent: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
      --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.1);
      --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
      --shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      --transition: all 0.3s ease;
      --radius: 12px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      line-height: 1.6;
    }

    /* En-tête avec design moderne */
    .header {
      color: var(--text-light);
      padding: 1.2rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--gradient-primary);
      box-shadow: var(--shadow);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
     
    .logo {
      font-size: 2.2rem;
      font-weight: 800;
      letter-spacing: 1px;
      display: flex;
      align-items: center;
      position: relative;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .logo::before {
      content: "⚡";
      margin-right: 12px;
      font-size: 1.8rem;
      animation: pulse 2s infinite;
    }

    .nav {
      display: flex;
      align-items: center;
      gap: 1.5rem;
    }

    .nav button {
      color: var(--text-light);
      padding: 0.8rem 1.5rem;
      font-size: 1.1rem;
      font-weight: 600;
      background: rgba(255, 255, 255, 0.15);
      border: 2px solid rgba(255, 255, 255, 0.25);
      border-radius: 50px;
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 0.7rem;
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .nav button:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }

    .nav button i {
      font-size: 1.3rem;
    }

    /* Dropdown des notifications */
    .dropdown {
      position: relative;
    }

    .dropdown-btn {
      background: var(--gradient-accent) !important;
      position: relative;
      overflow: hidden;
    }

    .dropdown-btn::after {
      content: "";
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
      transition: var(--transition);
    }

    .dropdown-btn:hover::after {
      left: 100%;
    }

    .dropdown-menu {
      display: none;
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      background: white;
      border-radius: var(--radius);
      box-shadow: var(--shadow-lg);
      min-width: 350px;
      max-height: 400px;
      overflow-y: auto;
      z-index: 1000;
      transform-origin: top right;
      opacity: 0;
      transform: scale(0.9) translateY(-10px);
      transition: all 0.3s ease;
    }

    .dropdown-menu.show {
      display: block;
      opacity: 1;
      transform: scale(1) translateY(0);
    }

    .notification-header {
      padding: 1rem;
      border-bottom: 1px solid var(--gray-light);
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--gradient-primary);
      color: white;
      border-radius: var(--radius) var(--radius) 0 0;
    }

    .notification-item {
      padding: 1rem;
      border-bottom: 1px solid var(--gray-light);
      transition: var(--transition);
    }

    .notification-item:hover {
      background-color: #f8f9fa;
      transform: translateX(5px);
    }

    .notification-item:last-child {
      border-bottom: none;
    }

    .notification-item p {
      margin-bottom: 0.5rem;
      color: var(--text);
    }

    .notification-item small {
      color: var(--gray);
      font-size: 0.8rem;
    }

    .notification-actions {
      margin-top: 0.75rem;
      display: flex;
      justify-content: flex-end;
    }

    .btn {
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      font-weight: 600;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-sm {
      padding: 0.4rem 0.8rem;
      font-size: 0.875rem;
    }

    .btn-primary {
      background: var(--gradient-primary);
      color: white;
    }

    .btn-primary:hover {
      opacity: 0.9;
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .btn-success {
      background: var(--success);
      color: white;
    }

    .btn-success:hover {
      opacity: 0.9;
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }


    /* Dropdown de thème */
    .theme-dropdown {
      position: relative;
    }

    .theme-dropdown select {
      background: rgba(255, 255, 255, 0.1);
      border: 2px solid rgba(255, 255, 255, 0.2);
      border-radius: 50px;
      color: var(--text-light);
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      backdrop-filter: blur(10px);
      appearance: none;
      padding-right: 3rem;
    }

    .theme-dropdown select:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .theme-dropdown::after {
      content: "▼";
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-light);
      pointer-events: none;
      font-size: 0.8rem;
    }

    /* Contenu principal */
    .main-content {
      flex: 1;
  display: flex;
  flex-direction: column;  /* ← Important */
  align-items: stretch;    /* ← Au lieu de center */
  justify-content: flex-start; /* ← Au lieu de center */
  padding: 0;
  width: 100%;
    }

    /* Pied de page */
    .footer {
      background: var(--gradient-primary);
      color: var(--text-light);
      text-align: center;
      padding: 2.5rem;
      position: relative;
      overflow: hidden;
    }

    .footer::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
    }

    /* Animations */
    @keyframes pulse {
      0% {
        transform: scale(1);
        opacity: 1;
      }
      50% {
        transform: scale(1.1);
        opacity: 0.8;
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .header {
        padding: 1rem;
        flex-direction: column;
        gap: 1.2rem;
      }

      .logo {
        font-size: 1.8rem;
      }

      .nav {
    display: flex;
    justify-content: space-between; /* sépare gauche et droite */
    align-items: center;
    width: 100%;
}

.nav-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}
/* Optionnel : réduire les marges pour le mobile */
@media (max-width: 768px) {
    .nav-right {
        flex-direction: column;
        align-items: flex-end;
    }
}

      }

      .nav button {
        padding: 0.6rem 1.2rem;
        font-size: 1rem;
      }

      .main-content {
        padding: 1rem;
      }
      .nav-right {
    display: flex;
    align-items: center;
    gap: 1rem; /* espace entre les éléments à l'intérieur */
}

    
    /* La nav va séparer les 2 parties */
.nav {
  display: flex;
  align-items: center;
  justify-content: space-between; /* sépare à gauche et à droite */
  gap: 1rem;
  width: 100%;
}

/* Les boutons de gauche */
.nav-left {
  display: flex;
  gap: 1rem;
  align-items: center;
}

/* Les éléments de droite (langue + thème) */
.nav-right {
  display: flex;
  gap: 1rem;
  align-items: center;
}
 /* Sélecteur de langue */
    .language-select {
      padding: 0.5rem 1rem;
      border-radius: 50px;
      border: 2px solid rgba(255, 255, 255, 0.2);
      background: rgba(255, 255, 255, 0.1);
      color: white;
      font-weight: 600;
      cursor: pointer;
      backdrop-filter: blur(10px);
    }

    .language-select option {
      background: var(--primary);
      color: white;
    }

    /* Bouton de thème */
    .theme-toggle {
      color: var(--text-light);
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      font-weight: 600;
      background: rgba(255, 255, 255, 0.1);
      border: 2px solid rgba(255, 255, 255, 0.2);
      border-radius: 50px;
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      backdrop-filter: blur(10px);
    }

    .theme-toggle:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    /* Styles pour le thème sombre */
    [data-theme="dark"] {
      --text: #f8f9fa;
      --text-light: #212529;
      --gray-light: #343a40;
      --gray: #6c757d;
    }

    [data-theme="dark"] body {
      background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    }

    [data-theme="dark"] .dropdown-menu {
      background: #2d2d2d;
      color: var(--text);
    }

    [data-theme="dark"] .notification-item:hover {
      background-color: #343a40;
    }

    [data-theme="dark"] .hero-content {
      background: linear-gradient(45deg, rgba(0, 100, 102, 0.9) 0%, rgba(255, 107, 107, 0.7) 100%);
    }

    [data-theme="dark"] .contact-section {
      background: var(--gradient-primary);
    }

  </style>
</head>

<body>
  <header class="header">
    <div class="logo">DRÄXLMAIER</div>
  <!-- Boutons de gauche -->
  <nav class="nav">
    <div class="nav-left">
        <!-- vide ou logo si besoin -->
    </div>

    <div class="nav-right">
        <button onclick="window.location='{{ url('/accueil') }}'">
            <i class="bi bi-house-fill"></i> Accueil
        </button>
        <button onclick="window.location='{{ url('/accueil/login') }}'">
            <i class="bi bi-door-open-fill"></i> Connexion
        </button>

        <!-- 1. Dropdown de thème -->
        <div class="theme-dropdown">
          <label for="themeSwitcher" class="sr-only" data-i18n="theme.select">Thème</label>
          <select id="themeSwitcher" onchange="changeTheme(this.value)">
            <option value="light" data-i18n="theme.light">Thème clair</option>
            <option value="dark" data-i18n="theme.dark">Thème sombre</option>
          </select>
        </div>

        <!-- 2. Sélecteur de langue -->
        <select id="language-switcher" class="language-select">
            <option value="fr">Français</option>
            <option value="de">Deutsch</option>
        </select>

        <!-- 3. Dropdown des notifications -->
       
</nav>
  

  </header>

  <main class="main-content">
    @yield('content1')
    @yield('content2')
    @yield('contentforgot')
    @yield('contentreset')
    @yield('email-sent')
  </main>

  <footer class="footer">
    © 2025 DRÄXLMAIER. Tous droits réservés.
  </footer>

  <script>
    // Variable pour gérer l'état du dropdown
    let dropdownOpen = false;
    let dropdownClickListener = null;

    // Fonction pour fermer tous les dropdowns
    function closeAllDropdowns() {
      const allDropdowns = document.querySelectorAll('.dropdown-menu');
      allDropdowns.forEach(dropdown => {
        dropdown.classList.remove('show');
      });
      dropdownOpen = false;
      
      if (dropdownClickListener) {
        document.removeEventListener('click', dropdownClickListener);
        dropdownClickListener = null;
      }
    }

    // Fonction pour basculer le dropdown des notifications
    function toggleDropdown(event) {
      // Empêcher la propagation de l'événement
      if (event) {
        event.stopPropagation();
      }
      
      const menu = document.getElementById("notifDropdown");
      const isOpen = menu.classList.contains("show");
      
      // Fermer tous les autres dropdowns d'abord
      closeAllDropdowns();
      
      if (!isOpen) {
        // Ouvrir le dropdown
        menu.classList.add("show");
        dropdownOpen = true;
        
        // Ajouter l'event listener pour fermer en cliquant à l'extérieur
        dropdownClickListener = function(e) {
          if (!menu.contains(e.target) && !e.target.matches('.dropdown button')) {
            closeAllDropdowns();
          }
        };
        
        // Attendre un peu avant d'ajouter l'event listener pour éviter la fermeture immédiate
        setTimeout(() => {
          if (dropdownOpen) {
            document.addEventListener('click', dropdownClickListener);
          }
        }, 100);
      }
    }

    // Fonction pour changer le thème
    function changeTheme(theme) {
      const body = document.body;
      
      if (theme === 'dark') {
        body.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
      } else {
        body.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
      }
    }


    // Initialiser le thème au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
      const savedTheme = localStorage.getItem('theme');
      
      // Appliquer le thème sauvegardé
      if (savedTheme === 'dark') {
        document.body.setAttribute('data-theme', 'dark');
      }
      
      // Appliquer le thème sauvegardé au select
      if (savedTheme) {
        const themeSelect = document.getElementById('themeSwitcher');
        if (themeSelect) {
          themeSelect.value = savedTheme;
        }
      }
    });

    // Fermer les dropdowns avec la touche Échap
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeAllDropdowns();
      }
    });
  </script>
</body>

</html>
