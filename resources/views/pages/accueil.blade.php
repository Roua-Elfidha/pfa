@extends('layouts.pageprin1')
@section('content1')
<style>
    /* CORRECTION POUR PRENDRE TOUTE LA LARGEUR */
    .main-content {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Variables CSS pour une cohérence améliorée */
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

    /* Reset et styles de base */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background: #ffffff;
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      line-height: 1.6;
    }

    /* Section hero principale - MODIFIÉ */
    .hero-section {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      width: 100% !important;
      max-width: 100% !important;
    }

    /* Image en haut */
    .hero-image {
      height: 90vh;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      width: 100% !important;
    }

    .hero-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.9;
    }

    .image-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, rgba(0, 100, 102, 0.85) 0%, rgba(255, 107, 107, 0.7) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 3rem 2rem;
      flex-direction: column;
      width: 100% !important;
      backdrop-filter: blur(1px);
      box-shadow: inset 0 0 100px rgba(0, 0, 0, 0.1);
    }

    .image-overlay h2 {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      font-weight: 800;
      text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.4);
      letter-spacing: 1px;
      background: linear-gradient(45deg, #ffffff, #f0f8ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: fadeInDown 1s ease-out 0.3s both;
      position: relative;
    }

    .image-overlay h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(45deg, var(--accent), var(--primary));
      border-radius: 2px;
      animation: expandLine 1.5s ease-out 1.3s both;
    }

    .image-overlay p {
      font-size: 1.7rem;
      opacity: 0.98;
      max-width: 750px;
      line-height: 1.8;
      font-weight: 400;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4);
      letter-spacing: 0.8px;
      margin-bottom: 2rem;
      background: linear-gradient(45deg, #ffffff, #f8f9fa, #e3f2fd);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: fadeInUp 1.4s ease-out 0.8s both;
      position: relative;
      font-style: italic;
    }

    .image-overlay p::before {
      content: '"';
      position: absolute;
      left: -20px;
      top: -10px;
      font-size: 3rem;
      color: rgba(255, 255, 255, 0.3);
      font-family: serif;
    }

    .image-overlay p::after {
      content: '"';
      position: absolute;
      right: -20px;
      bottom: -10px;
      font-size: 3rem;
      color: rgba(255, 255, 255, 0.3);
      font-family: serif;
    }

    /* Contenu texte en dessous de l'image - HERO AJUSTÉ */
    .hero-content {
      display: flex; /* Texte à gauche, image à droite */
      justify-content: space-between;
      align-items: flex-start; /* Tout en haut */
      padding: 4rem 2rem;
      width: 100% !important;
      max-width: 100% !important;
      margin: 0 !important;
      box-shadow: var(--shadow-md);
      background: linear-gradient(45deg, rgba(0, 100, 102, 0.8) 0%, rgba(255, 107, 107, 0.6) 100%);
      gap: 2rem;
    }

    .hero-text {
      display: flex;
      flex-direction: column; /* Titre, paragraphe, bouton en colonne */
      align-items: flex-start; /* Tout à gauche */
      text-align: left;
      flex: 1;
    }

    .hero-title {
      font-size: 2.5rem;
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 1.5rem;
      color: var(--text-light);
    }

    .hero-subtitle {
      font-size: 1.3rem;
      color: var(--text-light);
      line-height: 1.6;
      opacity: 0.9;
      max-width: 600px;
      margin-bottom: 1.5rem;
    }

    .cta-button {
      display: inline-block;
      padding: 1rem 2rem;
      background: var(--gradient-primary);
      color: var(--text-light);
      border-radius: var(--radius);
      font-weight: 600;
      text-decoration: none;
      box-shadow: var(--shadow-md);
      transition: var(--transition);
    }

    /* Section contact en bas */
    .contact-section {
      background: var(--gradient-primary);
      color: var(--text-light);
      padding: 5rem 2rem;
      text-align: center;
      width: 100% !important;
    }

    .contact-section h2 {
      font-size: 2.5rem;
      margin-bottom: 3rem;
      background: var(--gradient-accent);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      max-width: 1000px;
      margin: 0 auto;
    }

    .contact-card {
      background: rgba(88, 86, 86, 1);
      padding: 2rem;
      border-radius: var(--radius);
      text-align: center;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: var(--transition);
    }

    .contact-card:hover {
      transform: translateY(-5px);
      background: rgba(255, 255, 255, 0.15);
    }

    .contact-card i {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color: var(--accent);
    }

    .contact-card h3 {
      font-size: 1.3rem;
      margin-bottom: 0.5rem;
    }

    .contact-card p {
      opacity: 0.9;
      line-height: 1.5;
    }

    /* Animations */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes expandLine {
      from {
        width: 0;
        opacity: 0;
      }
      to {
        width: 80px;
        opacity: 1;
      }
    }

    .fade-in {
      animation: fadeIn 1s ease-out;
    }

    /* ===== SÉLECTEUR DE LANGUE ET THÈME CORRIGÉ ===== */
    .language-switcher-container {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding: 1rem;
        position: absolute;
        top: 0;
        right: 0;
        z-index: 1001;
        width: auto;
    }

    .language-select {
        padding: 0.6rem 1rem;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 25px;
        background: rgba(255, 255, 255, 0.15);
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        backdrop-filter: blur(10px);
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.7rem center;
        background-size: 1rem;
        padding-right: 2.5rem;
        min-width: 120px;
    }

    .language-select:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .language-select:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.7);
        background: rgba(255, 255, 255, 0.3);
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.2);
    }

    .language-select option {
        background: var(--primary-dark);
        color: var(--text-light);
        padding: 0.5rem;
    }

    /* Bouton thème */
    .theme-toggle {
        padding: 0.6rem 1rem;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 25px;
        background: rgba(255, 255, 255, 0.15);
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        backdrop-filter: blur(10px);
        min-width: 100px;
    }

    .theme-toggle:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Pour le header existant */
    .header {
        position: relative; /* Important pour le positionnement absolu du sélecteur */
    }

    /* Mode sombre */
    .dark-theme {
        --text: #f8f9fa;
        --text-light: #212529;
        background: #1a1a1a;
    }

    .dark-theme .hero-content {
        background: linear-gradient(45deg, rgba(0, 100, 102, 0.9) 0%, rgba(255, 107, 107, 0.7) 100%);
    }

    .dark-theme .contact-section {
        background: var(--gradient-primary);
    }

    /* Responsive design */
    @media (max-width: 768px) {
      .hero-image {
        height: 50vh;
      }
      
      .image-overlay h2 {
        font-size: 2.2rem;
      }
      
      .image-overlay p {
        font-size: 1.2rem;
      }
      
      .hero-content {
        padding: 3rem 1.5rem;
      }
      
      .hero-title {
        font-size: 2rem;
      }

      .hero-subtitle {
        font-size: 1.1rem;
      }
      
      .contact-section {
        padding: 4rem 1.5rem;
      }
      
      .contact-section h2 {
        font-size: 2rem;
      }
    }
      /* Responsive pour le sélecteur de langue */

    @media (max-width: 480px) {
      .hero-content {
        padding: 2rem 1rem;
      }
      
      .hero-image {
        height: 40vh;
        
      }
      
      .image-overlay h2 {
        font-size: 1.8rem;
      }
      
      .image-overlay p {
        font-size: 1rem;
      }
      
      .contact-grid {
        grid-template-columns: 1fr;
      }
      
      .contact-card {
        padding: 1.5rem;
      }
    }
    .hero-image-box {
      flex: 1; /* Image à droite */
      max-width: 500px;
    }

    .hero-image-box img {
      width: 100%;
      height: auto;
      border-radius: 12px;
      box-shadow: var(--shadow-md);
      transition: transform 0.3s ease;
    }

    .hero-image-box img:hover {
      transform: scale(1.05);
    }
    /* Responsive */
    @media(max-width:768px){
      .hero-content {
        flex-direction: column; /* Texte au-dessus, image en dessous */
        align-items: center;
      }
      .hero-text { 
        align-items: center;
        text-align: center;
      }
    }
  </style>

<!-- Language and Theme Switcher -->

<!-- Ajouter Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<!-- Hero Section -->
<section class="hero-section" id="main-content">
  <!-- Image en haut -->
  <div class="hero-image">
    <img src="https://ik.imagekit.io/v2bbhazxb/01_RELAUNCH_2022/03_Produkte/Produkte___L%C3%B6sungen/01_DRX_Key_Visual_Final__High_.jpg" alt="DRÄXLMAIER Technologie">
    <div class="image-overlay">
      <h2 data-fr="Bienvenue chez DRÄXLMAIER" data-de="Willkommen bei DRÄXLMAIER">Bienvenue chez DRÄXLMAIER</h2>
      <p data-fr="Solution complète pour votre parc informatique"
         data-de="Komplettlösung für Ihre IT-Infrastruktur">
        Solution complète pour votre parc informatique
      </p>
    </div>
  </div>

  <!-- Contenu texte en dessous -->
  <div class="hero-content fade-in">
  <div class="hero-text">
    <h1 class="hero-title"
        data-fr="Gestion simplifiée de vos équipements"
        data-de="Vereinfachte Verwaltung Ihrer Geräte">
        Gestion simplifiée de vos équipements
    </h1>
    <p class="hero-subtitle"
       data-fr="Gérez facilement les équipements informatiques et réseaux, suivez les affectations, 
          et collaborez efficacement avec les services internes."
       data-de="Verwalten Sie Ihre IT- und Netzwerkausrüstung einfach, verfolgen Sie Zuweisungen 
          und arbeiten Sie effizient mit internen Abteilungen zusammen.">
        Gérez facilement les équipements informatiques et réseaux, suivez les affectations, 
        et collaborez efficacement avec les services internes.
    </p>
    <a class="cta-button" href="https://www.draexlmaier.com/tn/draexlmaier-en-tunisie/siliana">En savoir plus</a>
  </div>

  <div class="hero-image-box">
    <img src="https://media.licdn.com/dms/image/v2/D4D10AQFt7kWmdJCTzA/image-shrink_800/image-shrink_800/0/1734440910203?e=2147483647&v=beta&t=_-sWlNT8XmvVl7eD8qFap0r4q4p3V75tURJswBVdwm8"
         alt="Équipements IT" />
  </div>
</div>
</section>

<!-- Section Contact -->
<section class="contact-section fade-in">
  <h2 data-fr="Contactez-nous" data-de="Kontaktieren Sie uns">Contactez-nous</h2>
  <div class="contact-grid">
    <div class="contact-card">
      <i class="bi bi-telephone-fill"></i>
      <h3 data-fr="Téléphone" data-de="Telefon">Téléphone</h3>
      <p>+216 31 260-401</p>
    </div>
    <div class="contact-card">
      <i class="bi bi-envelope-fill"></i>
      <h3>Email</h3>
      <p>ammar.ahmed@draexlmaier.com</p>
    </div>
    <div class="contact-card">
      <i class="bi bi-geo-alt-fill"></i>
      <h3 data-fr="Adresse" data-de="Adresse">Adresse</h3>
      <p>Zone Industrielle, Route de Gâafour<br>TN-6100 Siliana</p>
    </div>
    <div class="contact-card">
      <i class="bi bi-clock-fill"></i>
      <h3 data-fr="Horaires" data-de="Öffnungszeiten">Horaires</h3>
      <p data-fr="Lun - Sam: 8h00 - 16h00" data-de="Mo - Sa: 8:00 - 16:00">Lun - Sam: 8h00 - 16h00</p>
    </div>
  </div>
</section>

<!-- JS for language and theme switching -->
<script>
  document.getElementById('language-switcher').addEventListener('change', function () {
    const lang = this.value;
    document.querySelectorAll('[data-fr]').forEach(el => {
      el.innerText = el.getAttribute(`data-${lang}`);
    });
  });

  document.getElementById('theme-toggle').addEventListener('click', function () {
    document.body.classList.toggle('dark-theme');
    // Changer le texte du bouton selon le thème
    this.textContent = document.body.classList.contains('dark-theme') ? '🌞 Clair' : '🌗 Sombre';
  });
</script>

@endsection