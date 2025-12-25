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
      height: 60vh;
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
      background: linear-gradient(45deg, rgba(0, 100, 102, 0.8) 0%, rgba(255, 107, 107, 0.6) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem;
      flex-direction: column;
      width: 100% !important;
    }

    .image-overlay h2 {
      font-size: 3rem;
      margin-bottom: 1rem;
      font-weight: 700;
    }

    .image-overlay p {
      font-size: 1.5rem;
      opacity: 0.9;
      max-width: 600px;
      line-height: 1.6;
    }

    /* Contenu texte en dessous de l'image - MODIFIÉ POUR PLEINE LARGEUR */
    .hero-content {
      padding: 4rem 2rem;
      width: 100% !important;
      max-width: 100% !important;
      text-align: center;
      background: linear-gradient(45deg, rgba(0, 100, 102, 0.8) 0%, rgba(255, 107, 107, 0.6) 100%);
      margin: 0 !important;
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
      max-width: 800px;
      margin: 0 auto;
    }

    /* Styles pour le bouton En savoir plus */
     .cta-button {
        display: inline-block;
        padding: 1rem 2.5rem;
        background: var(--gradient-primary);
        color: var(--text-light);
        text-decoration: none;
        border: none;
        border-radius: var(--radius);
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-md);
        margin-top: 2rem;
    }

    .cta-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: var(--gradient-accent);
        transition: var(--transition);
        z-index: 1;
    }

    .cta-button:hover::before {
        left: 0;
    }

    .cta-button span {
        position: relative;
        z-index: 2;
    }

    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        color: var(--text-light);
    }

    .cta-button:active {
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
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

    .fade-in {
      animation: fadeIn 1s ease-out;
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
  </style>

  <!-- Ajouter Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

  <section class="hero-section">
    <!-- Image en haut -->
    <div class="hero-image">
      <img src="https://ik.imagekit.io/v2bbhazxb/01_RELAUNCH_2022/03_Produkte/Produkte___L%C3%B6sungen/01_DRX_Key_Visual_Final__High_.jpg" alt="DRÄXLMAIER Technologie">
      <div class="image-overlay">
        <h2>Bienvenue chez DRÄXLMAIER</h2>
        <p>Solution complète pour votre parc informatique</p>
      </div>
    </div>

    <!-- Contenu texte en dessous - MAINTENANT EN PLEINE LARGEUR -->
    <div class="hero-content fade-in">
      <h1 class="hero-title">{{messages.hero_title}}</h1>
      <p class="hero-subtitle">Gérez facilement les équipements informatiques et réseaux, suivez les affectations, 
          et collaborez efficacement avec les services internes.</p>
      <button class="cta-button">
        <span>En savoir plus</span>
      </button>
    </div>
  </section>

  <!-- Section contact en bas -->
  <section class="contact-section fade-in">
    <h2>Contactez-nous</h2>
    <div class="contact-grid">
      <div class="contact-card">
        <i class="bi bi-telephone-fill"></i>
        <h3>Téléphone</h3>
        <p>+216 31 260-401</p>
      </div>
      <div class="contact-card">
        <i class="bi bi-envelope-fill"></i>
        <h3>Email</h3>
        <p>ammar.ahmed@draexlmaier.com</p>
      </div>
      <div class="contact-card">
        <i class="bi bi-geo-alt-fill"></i>
        <h3>Adresse</h3>
        <p>Zone Industrielle, Route de Gâafour<br>TN-6100 Siliana</p>
      </div>
      <div class="contact-card">
        <i class="bi bi-clock-fill"></i>
        <h3>Horaires</h3>
        <p>Lun - Sam: 8h00 - 16h00</p>
      </div>
    </div>
  </section>
@endsection