<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Shrigoda Healthcare - Precision. Care. Trust.')</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet" />
  <style>
    /* ============================================================
       CSS VARIABLES & RESET
    ============================================================ */
    :root {
      --navy:       #0b1f3a;
      --navy-deep:  #07152a;
      --navy-mid:   #112d4e;
      --gold:       #c9a84c;
      --gold-light: #e2c47a;
      --gold-pale:  #f5edd8;
      --white:      #ffffff;
      --off-white:  #f8f6f1;
      --smoke:      #eef1f5;
      --text-body:  #2c3e50;
      --text-muted: #6c7a8d;
      --border:     rgba(201,168,76,.18);
      --light-primary:#4cb0c9;
      --light-blue-primary:#7ac6e2;

      --font-display: serif;
      --font-body:    'DM Sans', sans-serif;

      --transition: .35s cubic-bezier(.4,0,.2,1);
      --shadow-card: 0 8px 40px rgba(11,31,58,.10);
      --shadow-hover: 0 20px 60px rgba(11,31,58,.18);
      --radius: 16px;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
      font-family: var(--font-body);
      color: var(--text-body);
      background: var(--white);
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* ============================================================
       UTILITY CLASSES
    ============================================================ */
    .text-gold    { color: var(--light-primary) !important; }
    .bg-navy      { background: var(--navy) !important; }
    .bg-navy-deep { background: var(--navy-deep) !important; }
    .bg-off-white { background: var(--off-white) !important; }
    .font-display { font-family: var(--font-display); }
    .fw-300       { font-weight: 300; }

    .section-label {
      font-family: var(--font-body);
      font-size: .72rem;
      font-weight: 600;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: var(--light-primary);
    }

    .section-title {
      font-family: var(--font-display);
      font-size: clamp(2.2rem, 4vw, 3.4rem);
      font-weight: 500;
      color: var(--navy);
      line-height: 1.18;
    }

    .section-title.light { color: var(--white); }

    .btn-primary-bs {
      background: var(--light-primary);
      color: var(--navy-deep);
      border: none;
      font-family: var(--font-body);
      font-weight: 600;
      font-size: .85rem;
      letter-spacing: .06em;
      padding: .85rem 2.2rem;
      border-radius: 50px;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      text-decoration: none;
    }
    .btn-primary-bs:hover {
      background: var(--light-blue-primary);
      color: var(--navy-deep);
      transform: translateY(-2px);
      box-shadow: 0 8px 28px rgba(201,168,76,.40);
    }

    .btn-outline-bs {
      background: transparent;
      color: var(--white);
      border: 1.5px solid rgba(255,255,255,.45);
      font-family: var(--font-body);
      font-weight: 500;
      font-size: .85rem;
      letter-spacing: .06em;
      padding: .83rem 2.2rem;
      border-radius: 50px;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      text-decoration: none;
    }
    .btn-outline-bs:hover {
      background: rgba(255,255,255,.12);
      border-color: var(--white);
      color: var(--white);
    }

    .btn-navy-bs {
      background: var(--navy);
      color: var(--white);
      border: none;
      font-family: var(--font-body);
      font-weight: 600;
      font-size: .85rem;
      letter-spacing: .06em;
      padding: .85rem 2.2rem;
      border-radius: 50px;
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      text-decoration: none;
    }
    .btn-navy-bs:hover {
      background: var(--navy-mid);
      color: var(--white);
      transform: translateY(-2px);
      box-shadow: 0 8px 28px rgba(11,31,58,.30);
    }

    /* ============================================================
       SCROLL ANIMATIONS
    ============================================================ */
    .reveal {
      opacity: 0;
      transform: translateY(32px);
      transition: opacity .7s ease, transform .7s ease;
    }
    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }
    .reveal-delay-1 { transition-delay: .1s; }
    .reveal-delay-2 { transition-delay: .2s; }
    .reveal-delay-3 { transition-delay: .3s; }
    .reveal-delay-4 { transition-delay: .4s; }

    /* ============================================================
       NAVBAR
    ============================================================ */
    #mainNav {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 1000;
      padding: 1.1rem 0;
      transition: background var(--transition), padding var(--transition), box-shadow var(--transition);
    }
    #mainNav.scrolled {
      background: rgba(7,21,42,.96);
      backdrop-filter: blur(20px);
      padding: .75rem 0;
      box-shadow: 0 4px 30px rgba(0,0,0,.25);
    }

    .navbar-brand {
      font-family: var(--font-display);
      font-size: 1.55rem;
      font-weight: 600;
      color: var(--white) !important;
      letter-spacing: .02em;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: .55rem;
      padding: 0;
    }
    .brand-icon {
      width: 36px; height: 36px;
      background: var(--light-primary);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
    }
    .brand-icon svg { width: 18px; height: 18px; fill: var(--navy-deep); }
    .brand-dot { color: var(--light-primary); }

    .nav-link-custom {
      font-family: var(--font-body);
      font-size: 1rem;
      font-weight: 500;
      color: rgba(255,255,255,.82) !important;
      text-decoration: none;
      letter-spacing: .04em;
      transition: color var(--transition);
      position: relative;
      padding: .3rem 0 !important;
    }
    .nav-link-custom::after {
      content: '';
      position: absolute;
      bottom: -2px; left: 0;
      width: 0; height: 1.5px;
      background: var(--light-primary);
      transition: width var(--transition);
    }
    .nav-link-custom:hover { color: var(--white) !important; }
    .nav-link-custom:hover::after { width: 100%; }

    .navbar-toggler {
      border: 1.5px solid rgba(255,255,255,.35);
      border-radius: 8px;
      padding: .4rem .6rem;
    }
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255%2c255%2c255%2c.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* ============================================================
       HERO
    ============================================================ */
    #hero {
      min-height: 100vh;
      background: #0b4778;
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      padding-top: 90px;
    }

    /* Geometric background pattern */
    .hero-pattern {
      position: absolute;
      inset: 0;
      pointer-events: none;
    }
    .hero-pattern::before {
      content: '';
      position: absolute;
      top: -10%; right: -5%;
      width: 680px; height: 680px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(201,168,76,.12) 0%, transparent 70%);
    }
    .hero-pattern::after {
      content: '';
      position: absolute;
      bottom: -15%; left: -8%;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(17,45,78,.8) 0%, transparent 70%);
    }

    /* Animated grid lines */
    .hero-grid {
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(201,168,76,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(201,168,76,.04) 1px, transparent 1px);
      background-size: 60px 60px;
    }

    .hero-image-wrap {
      position: relative;
      height: 580px;
    }
    .hero-image-main {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 24px 24px 100px 24px;
      filter: brightness(.88) saturate(1.05);
    }
    .hero-card-float {
      position: absolute;
      background: rgba(255,255,255,.96);
      backdrop-filter: blur(12px);
      border-radius: 16px;
      padding: 1.1rem 1.4rem;
      box-shadow: 0 16px 50px rgba(0,0,0,.18);
    }
    .hero-card-float.card-1 {
      bottom: 60px; left: -30px;
      width: 200px;
    }
    .hero-card-float.card-2 {
      top: 60px; right: -20px;
      width: 190px;
    }
    .float-stat {
      font-family: var(--font-display);
      font-size: 2.2rem;
      font-weight: 600;
      color: var(--navy);
      line-height: 1;
    }
    .float-label {
      font-size: .74rem;
      font-weight: 500;
      color: var(--text-muted);
      margin-top: .2rem;
    }
    .float-icon {
      width: 36px; height: 36px;
      background: var(--gold-pale);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: .65rem;
    }
    .float-icon i { color: var(--light-primary); font-size: .9rem; }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      background: rgba(201,168,76,.15);
      border: 1px solid rgba(201,168,76,.3);
      border-radius: 50px;
      padding: .45rem 1rem .45rem .7rem;
      margin-bottom: 1.5rem;
    }
    .badge-dot {
      width: 8px; height: 8px;
      background: var(--light-primary);
      border-radius: 50%;
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0%,100% { opacity: 1; transform: scale(1); }
      50%      { opacity: .5; transform: scale(1.4); }
    }
    .badge-text {
      font-size: .75rem;
      font-weight: 500;
      color: var(--light-blue-primary);
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    .hero-title {
      font-family: var(--font-display);
      font-size: clamp(3rem, 5.5vw, 4rem);
      font-weight: 400;
      color: var(--white);
      line-height: 1.12;
      margin-bottom: 1.6rem;
    }
    .hero-title em {
      font-style: italic;
      color: var(--light-blue-primary);
    }

    .hero-subtitle {
      font-size: 1.02rem;
      font-weight: 300;
      color: rgba(255,255,255,.68);
      line-height: 1.75;
      max-width: 480px;
      margin-bottom: 2.4rem;
    }

    .hero-cta-group {
      display: flex;
      flex-wrap: wrap;
      gap: .9rem;
      align-items: center;
      margin-bottom: 3rem;
    }

    .trust-strip {
      display: flex;
      align-items: center;
      gap: 1.8rem;
      flex-wrap: wrap;
    }
    .trust-item {
      display: flex;
      align-items: center;
      gap: .5rem;
      font-size: .8rem;
      color: rgba(255,255,255,.55);
      font-weight: 400;
    }
    .trust-item i { color: var(--light-primary); font-size: .85rem; }
    .trust-divider {
      width: 1px;
      height: 18px;
      background: rgba(255,255,255,.15);
    }

    /* ============================================================
       STATS BAR
    ============================================================ */
    #statsBar {
      background: linear-gradient(45deg, #1f6e94, #09669300);
      padding: 2rem 0;
    }
    .stat-item {
      text-align: center;
      padding: .5rem 1rem;
    }
    .stat-num {
      font-family: math;
      font-size: 2.4rem;
      font-weight: 600;
      color: var(--navy-deep);
      line-height: 1;
    }
    .stat-desc {
      font-size: .8rem;
      font-weight: 500;
      color: rgba(11,31,58,1);
      margin-top: .25rem;
      letter-spacing: .04em;
    }
    .stat-divider {
      width: 1px;
      height: 48px;
      background: rgb(0 0 0 / 30%);
      margin: auto;
    }

    /* ============================================================
       SERVICES
    ============================================================ */
    #services {
      padding: 7rem 0;
      background: var(--white);
    }

    .service-card {
      background: var(--white);
      border: 1px solid rgba(11,31,58,.08);
      border-radius: var(--radius);
      padding: 2.2rem 1.8rem;
      height: 100%;
      transition: var(--transition);
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }
    .service-card::before {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 3px;
      background: var(--light-primary);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform var(--transition);
    }
    .service-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-hover);
      border-color: transparent;
    }
    .service-card:hover::before { transform: scaleX(1); }

    .service-icon {
      width: 60px; height: 60px;
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 1.4rem;
      font-size: 1.4rem;
      transition: var(--transition);
    }
    .service-card:hover .service-icon {
      transform: scale(1.08);
    }

    .service-name {
      font-family: var(--font-display);
      font-size: 1.25rem;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: .65rem;
      line-height: 1.3;
    }
    .service-desc {
      font-size: .88rem;
      color: var(--text-muted);
      line-height: 1.7;
      margin-bottom: 1.4rem;
    }
    .service-link {
      font-size: .82rem;
      font-weight: 600;
      color: var(--light-primary);
      text-decoration: none;
      letter-spacing: .05em;
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      transition: gap var(--transition);
    }
    .service-card:hover .service-link { gap: .6rem; }

    /* ============================================================
       WHY US / FEATURES
    ============================================================ */
    #whyUs {
      padding: 7rem 0;
      background: var(--off-white);
    }

    .feature-item {
      display: flex;
      gap: 1.2rem;
      align-items: flex-start;
      padding: 1.8rem;
      border-radius: var(--radius);
      transition: var(--transition);
    }
    .feature-item:hover {
      background: var(--white);
      box-shadow: var(--shadow-card);
    }
    .feature-num {
      font-family: var(--font-display);
      font-size: 3rem;
      font-weight: 700;
      color: rgb(0 0 0 / 0.5);
      line-height: 1;
      min-width: 56px;
      transition: color var(--transition);
    }
    .feature-item:hover .feature-num { color: var(--light-primary); }
    .feature-content h5 {
      font-family: var(--font-display);
      font-size: 1.15rem;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: .5rem;
    }
    .feature-content p {
      font-size: .875rem;
      color: var(--text-muted);
      line-height: 1.72;
      margin: 0;
    }

    .why-image-block {
      position: relative;
      height: 100%;
    }
    .why-img-main {
      width: 100%;
      height: 520px;
      object-fit: cover;
      border-radius: 24px;
      filter: brightness(.92);
    }
    .why-img-overlay {
      position: absolute;
      bottom: -5px; 
      right: -5px;
      width: 200px; height: 200px;
      background: #479ade;
      border-radius: 20px;
      z-index: -1;
    }
    .why-award-badge {
      position: absolute;
      top: 24px; left: -20px;
      background: var(--navy);
      color: var(--white);
      border-radius: 16px;
      padding: 1rem 1.4rem;
      display: flex;
      flex-direction: column;
      align-items: center;
      box-shadow: 0 12px 40px rgba(0,0,0,.22);
    }
    .award-year {
      font-family: var(--font-display);
      font-size: 2rem;
      font-weight: 600;
      color: var(--light-primary);
      line-height: 1;
    }
    .award-text {
      font-size: .7rem;
      color: rgba(255,255,255,.65);
      text-align: center;
      margin-top: .2rem;
      line-height: 1.4;
    }

    /* ============================================================
       DOCTORS
    ============================================================ */
    #doctors {
      padding: 7rem 0;
      background: var(--white);
    }

    .doctor-card {
      border-radius: var(--radius);
      overflow: hidden;
      background: var(--white);
      box-shadow: var(--shadow-card);
      transition: var(--transition);
      height: 100%;
    }
    .doctor-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow-hover);
    }
    .doctor-img-wrap {
      position: relative;
      overflow: hidden;
      height: 280px;
    }
    .doctor-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: top center;
      transition: transform .5s ease;
    }
    .doctor-card:hover .doctor-img { transform: scale(1.05); }
    .doctor-specialty-tag {
      position: absolute;
      top: 14px; left: 14px;
      background: var(--light-primary);
      color: var(--navy-deep);
      font-size: .7rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      padding: .3rem .8rem;
      border-radius: 50px;
    }
    .doctor-body {
      padding: 1.5rem 1.6rem;
    }
    .doctor-name {
      font-family: var(--font-display);
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: .15rem;
    }
    .doctor-title {
      font-size: .8rem;
      color: var(--light-primary);
      font-weight: 500;
      letter-spacing: .04em;
      margin-bottom: 1rem;
    }
    .doctor-meta {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .doctor-meta-item {
      display: flex;
      align-items: center;
      gap: .35rem;
      font-size: .78rem;
      color: var(--text-muted);
    }
    .doctor-meta-item i { color: var(--light-primary); font-size: .75rem; }
    .doctor-social {
      display: flex;
      gap: .6rem;
      margin-top: 1.2rem;
      padding-top: 1.2rem;
      border-top: 1px solid rgba(11,31,58,.07);
    }
    .doc-social-btn {
      width: 32px; height: 32px;
      border-radius: 8px;
      background: var(--smoke);
      display: flex; align-items: center; justify-content: center;
      transition: var(--transition);
      text-decoration: none;
      color: var(--text-muted);
      font-size: .78rem;
    }
    .doc-social-btn:hover {
      background: var(--light-primary);
      color: var(--navy-deep);
    }

    /* ============================================================
       APPOINTMENT / CTA SECTION
    ============================================================ */
    #appointment {
      padding: 7rem 0;
      background: var(--navy-deep);
      position: relative;
      overflow: hidden;
    }
    #appointment::before {
      content: '';
      position: absolute;
      top: -40%; right: -5%;
      width: 600px; height: 600px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(201,168,76,.08) 0%, transparent 70%);
      pointer-events: none;
    }

    .appt-form-wrap {
      background: rgba(255,255,255,.04);
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 20px;
      padding: 2.5rem 2.2rem;
      backdrop-filter: blur(12px);
    }

    .form-label-custom {
      font-size: .78rem;
      font-weight: 600;
      color: rgba(255,255,255,.7);
      letter-spacing: .05em;
      margin-bottom: .5rem;
      display: block;
    }
    .form-control-custom {
      width: 100%;
      background: rgba(255,255,255,.08);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 10px;
      padding: .85rem 1.1rem;
      font-family: var(--font-body);
      font-size: .88rem;
      color: var(--white);
      transition: border-color var(--transition), background var(--transition);
      outline: none;
    }
    .form-control-custom::placeholder { color: rgba(255,255,255,.3); }
    .form-control-custom:focus {
      border-color: var(--light-primary);
      background: rgba(255,255,255,.12);
    }
    .form-select-custom {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,.5)' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 1rem center;
      padding-right: 2.5rem;
    }
    .form-select-custom option { background: var(--navy); }

    /* ============================================================
       TESTIMONIALS
    ============================================================ */
    #testimonials {
      padding: 7rem 0;
      background: var(--off-white);
    }

    .testimonial-card {
      background: var(--white);
      border-radius: var(--radius);
      padding: 2rem 2rem 1.8rem;
      height: 100%;
      box-shadow: var(--shadow-card);
      transition: var(--transition);
      position: relative;
    }
    .testimonial-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
    }
    .quote-icon {
      font-family: var(--font-display);
      font-size: 5rem;
      font-weight: 700;
      color: var(--light-primary);
      line-height: .6;
      margin-bottom: 1rem;
      display: block;
    }
    .testimonial-text {
      font-size: .92rem;
      color: var(--text-body);
      line-height: 1.78;
      margin-bottom: 1.6rem;
      font-style: italic;
      font-family: var(--font-display);
      font-weight: 400;
    }
    .testi-author {
      display: flex;
      align-items: center;
      gap: .9rem;
      padding-top: 1.3rem;
      border-top: 1px solid rgba(11,31,58,.07);
    }
    .testi-avatar {
      width: 46px; height: 46px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--light-primary);
    }
    .testi-name {
      font-weight: 600;
      font-size: .88rem;
      color: var(--navy);
    }
    .testi-role {
      font-size: .75rem;
      color: var(--text-muted);
    }
    .star-row { color: var(--light-primary); font-size: .78rem; margin-bottom: .5rem; }

    /* ============================================================
       INSURANCE / PARTNERS
    ============================================================ */
    #partners {
      padding: 4rem 0;
      background: var(--white);
      border-top: 1px solid var(--smoke);
    }
    .partner-label {
      font-size: .72rem;
      font-weight: 600;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--text-muted);
      margin-bottom: 1.8rem;
    }
    .partner-logo {
      height: 36px;
      filter: grayscale(1) opacity(.45);
      transition: filter var(--transition);
      object-fit: contain;
    }
    .partner-logo:hover { filter: grayscale(0) opacity(1); }

    /* ============================================================
       BLOG / HEALTH NEWS
    ============================================================ */
    #blog {
      padding: 7rem 0;
      background: var(--off-white);
    }

    .blog-card {
      background: var(--white);
      border-radius: var(--radius);
      overflow: hidden;
      transition: var(--transition);
      height: 100%;
    }
    .blog-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-hover);
    }
    .blog-img-wrap {
      height: 220px;
      overflow: hidden;
    }
    .blog-img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform .5s ease;
    }
    .blog-card:hover .blog-img { transform: scale(1.06); }
    .blog-body {
      padding: 1.6rem 1.8rem 1.8rem;
    }
    .blog-category {
      font-size: .7rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--light-primary);
      margin-bottom: .7rem;
    }
    .blog-title {
      font-family: var(--font-display);
      font-size: 1.15rem;
      font-weight: 600;
      color: var(--navy);
      line-height: 1.35;
      margin-bottom: .75rem;
      text-decoration: none;
      display: block;
    }
    .blog-title:hover { color: var(--light-primary); }
    .blog-excerpt {
      font-size: .84rem;
      color: var(--text-muted);
      line-height: 1.7;
      margin-bottom: 1.2rem;
    }
    .blog-meta {
      display: flex;
      align-items: center;
      gap: .9rem;
      font-size: .76rem;
      color: var(--text-muted);
    }
    .blog-meta i { color: var(--light-primary); font-size: .7rem; }
    .blog-meta-sep { color: rgba(11,31,58,.2); }

    /* ============================================================
       CONTACT / LOCATIONS
    ============================================================ */
    #contact {
      padding: 7rem 0;
      background: var(--white);
    }
    .contact-info-card {
      background: var(--navy);
      color: var(--white);
      border-radius: var(--radius);
      padding: 2.8rem 2.2rem;
      height: 100%;
    }
    .contact-info-item {
      display: flex;
      gap: 1rem;
      align-items: flex-start;
      margin-bottom: 1.8rem;
    }
    .contact-icon {
      width: 44px; height: 44px;
      background: rgb(255 255 255 / 0%);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .contact-icon i { color: var(--light-primary); font-size: .95rem; }
    .contact-info-item h6 {
      font-size: .78rem;
      font-weight: 600;
      color: rgba(255,255,255,.55);
      letter-spacing: .08em;
      text-transform: uppercase;
      margin-bottom: .25rem;
    }
    .contact-info-item p {
      font-size: .9rem;
      color: rgba(255,255,255,.88);
      line-height: 1.55;
      margin: 0;
    }

    .contact-form-wrap {
      background: var(--smoke);
      border-radius: var(--radius);
      padding: 2.5rem 2.2rem;
    }
    .form-label-dark {
      font-size: .78rem;
      font-weight: 600;
      color: var(--navy);
      letter-spacing: .05em;
      margin-bottom: .5rem;
      display: block;
    }
    .form-control-light {
      width: 100%;
      background: var(--white);
      border: 1.5px solid rgba(11,31,58,.1);
      border-radius: 10px;
      padding: .85rem 1.1rem;
      font-family: var(--font-body);
      font-size: .88rem;
      color: var(--text-body);
      transition: border-color var(--transition);
      outline: none;
    }
    .form-control-light:focus { border-color: var(--light-primary); }
    .form-control-light::placeholder { color: rgba(44,62,80,.35); }
    textarea.form-control-light { resize: vertical; min-height: 110px; }

    /* ============================================================
       FOOTER
    ============================================================ */
    #footer {
      background: var(--navy-deep);
      padding: 5rem 0 0;
      color: rgba(255,255,255,.72);
    }
    .footer-brand-name {
      font-family: var(--font-display);
      font-size: 1.6rem;
      font-weight: 600;
      color: var(--white);
    }
    .footer-tagline {
      font-size: .84rem;
      color: rgba(255,255,255,1);
      margin-top: .3rem;
      line-height: 1.6;
    }
    .footer-heading {
      font-size: .7rem;
      font-weight: 700;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--light-primary);
      margin-bottom: 1.3rem;
    }
    .footer-links { list-style: none; padding: 0; }
    .footer-links li { margin-bottom: .6rem; }
    .footer-links a {
      font-size: .86rem;
      color: rgba(255,255,255,1);
      text-decoration: none;
      transition: color var(--transition);
      display: inline-flex;
      align-items: center;
      gap: .35rem;
    }
    .footer-links a:hover { color: var(--light-blue-primary); }
    #footer a[href^="mailto:"] {
      overflow-wrap: anywhere;
      word-break: break-word;
    }
    .footer-links a::before {
      content: '→';
      font-size: .7rem;
      opacity: 0;
      transform: translateX(-6px);
      transition: all var(--transition);
    }
    .footer-links a:hover::before {
      opacity: 1;
      transform: translateX(0);
    }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,.08);
      padding: 1.8rem 0;
      margin-top: 4rem;
    }
    .footer-bottom-text {
      font-size: .78rem;
      color: rgba(255,255,255,.35);
    }
    .social-btn {
      width: 38px; height: 38px;
      border-radius: 10px;
      background: rgba(255,255,255,.08);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: rgba(255,255,255,.6);
      text-decoration: none;
      font-size: .88rem;
      transition: var(--transition);
    }
    .social-btn:hover {
      background: var(--light-primary);
      color: var(--navy-deep);
    }

    /* ============================================================
       FLOATING EMERGENCY BUTTON
    ============================================================ */
    .emergency-fab {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      z-index: 999;
    }
    .emergency-fab a {
      display: flex;
      align-items: center;
      gap: .55rem;
      background: #e74c3c;
      color: var(--white);
      text-decoration: none;
      border-radius: 50px;
      padding: .75rem 1.4rem .75rem 1rem;
      font-size: .82rem;
      font-weight: 700;
      letter-spacing: .05em;
      box-shadow: 0 8px 28px rgba(231,76,60,.45);
      transition: var(--transition);
    }
    .emergency-fab a:hover {
      background: #c0392b;
      transform: scale(1.05);
    }
    .emergency-fab .pulse-ring {
      position: absolute;
      inset: -4px;
      border-radius: 50px;
      border: 2px solid rgba(231,76,60,.5);
      animation: ring 2.5s infinite;
      pointer-events: none;
    }
    #mainNav .container {
      align-items: center;
    }
    #mainNav .navbar-brand {
      flex-shrink: 0;
      margin-right: 2rem;
    }
    .brand-logo {
      display: block;
      width: auto;
      height: 46px;
      max-width: 190px;
      object-fit: contain;
      filter: brightness(20);
    }
    .logo-ticker-wrapper {
  overflow: hidden;
  width: 100%;
  padding: 20px 0;
  position: relative;
  mask-image: linear-gradient(to right, transparent, #000 10%, #000 90%, transparent);
  -webkit-mask-image: linear-gradient(to right, transparent, #000 10%, #000 90%, transparent);
}

.logo-ticker-track {
  display: flex;
  width: max-content;
  align-items: center;
  animation: scrollInfinite 25s linear infinite;
}

.logo-item {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 35px 30px;
  border: 0.1px dotted #e4e4e4;
}

.logo-item img {
  height: 30px; 
  width: auto;
  object-fit: contain;
  filter: grayscale(100%);
  opacity: 0.7;
  transition: all 0.3s ease;
}

.logo-item img:hover {
  filter: grayscale(0%);
  opacity: 1;
}

.logo-ticker-wrapper:hover .logo-ticker-track {
  animation-play-state: paused;
}
/* ── Particle canvas fix ── */
#hero { z-index: 0; }
#hero .container { position: relative; z-index: 2; }

/* ── Floating pills animation ── */
@keyframes floatPill {
  0%,100% { transform: translateY(0); opacity:.75; }
  50%      { transform: translateY(-10px); opacity:1; }
}

/* ── Heartbeat canvas glow ── */
#heroHB { border-radius: 6px; }

@keyframes scrollInfinite {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-50%); /* Moves exactly halfway (the original set width) then instantly snaps back */
  }
}

    @keyframes ring {
      0%   { transform: scale(1); opacity: .8; }
      80%  { transform: scale(1.15); opacity: 0; }
      100% { transform: scale(1.15); opacity: 0; }
    }

    /* ============================================================
       RESPONSIVE TWEAKS
    ============================================================ */
    @media (max-width: 991.98px) {
      .hero-image-wrap { height: 380px; margin-top: 3rem; }
      .hero-card-float.card-1 { left: 0; bottom: 20px; }
      .hero-card-float.card-2 { right: 0; top: 20px; }
      .why-award-badge { left: 10px; }
      .why-img-overlay { right: -10px; }
    }
    @media (max-width: 767.98px) {
      #mainNav {
        right: auto;
        width: 100vw;
        max-width: 100vw;
        width: 100dvw;
        max-width: 100dvw;
      }
      .hero-image-wrap { height: 300px; }
      .hero-card-float { display: none; }
      .stat-divider { display: none; }
      .contact-info-card { margin-bottom: 1.5rem; }
      .emergency-fab a span { display: none; }
      .emergency-fab a { border-radius: 50%; padding: .88rem; }
    }
    @media (max-width: 575.98px) {
      .hero-badge { 
        display: none; 
      }
      .navbar_mob .navbar_mob {
        display: flex;
        flex-wrap: nowrap;
      }
    }
    .bs-monitor {
    font-family: 'DM Sans', sans-serif;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 24px;
    padding: 28px 24px 22px;
    width: 100%;
    max-width: 440px;
    margin: 0 auto;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
  }

  /* Ambient glow top-right */
  .bs-monitor::before {
    content: '';
    position: absolute;
    top: -80px;
    right: -60px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(56, 217, 192, 0.14) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
  }

  .bs-monitor > * { position: relative; z-index: 1; }

  /* ── Live badge ── */
  .bs-live-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #38d9c0;
    margin-bottom: 20px;
  }
  .bs-live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #38d9c0;
    animation: bs-pulse 1.6s ease-in-out infinite;
  }
  @keyframes bs-pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: 0.35; transform: scale(0.65); }
  }

  /* ── Vitals Grid ── */
  .bs-vitals {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 14px;
  }
  .bs-vital {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 14px 8px 12px;
    text-align: center;
    transition: border-color 0.35s ease;
  }
  .bs-vital.bs-active {
    border-color: rgba(56, 217, 192, 0.55);
    background: rgba(56, 217, 192, 0.05);
  }
  .bs-vital-icon {
    font-size: 18px;
    display: block;
    margin-bottom: 7px;
  }
  .bs-vital-icon.heart { color: #e97070; animation: bs-heartbeat 1.1s ease-in-out infinite; }
  .bs-vital-icon.bp    { color: #38d9c0; }
  .bs-vital-icon.o2    { color: #7eb8f7; }
  @keyframes bs-heartbeat {
    0%, 100% { transform: scale(1); }
    20%      { transform: scale(1.2); }
    40%      { transform: scale(0.95); }
    60%      { transform: scale(1.14); }
    80%      { transform: scale(0.98); }
  }
  .bs-vital-val {
    display: block;
    font-size: 22px;
    font-weight: 600;
    color: rgba(255,255,255,0.92);
    line-height: 1;
    font-variant-numeric: tabular-nums;
    margin-bottom: 2px;
  }
  .bs-vital-val sub {
    font-size: 11px;
    font-weight: 400;
    color: rgba(255,255,255,0.5);
    vertical-align: baseline;
  }
  .bs-vital-unit {
    display: block;
    font-size: 10px;
    color: #38d9c0;
    margin-bottom: 4px;
  }
  .bs-vital-name {
    display: block;
    font-size: 11px;
    color: rgba(255,255,255,0.45);
    margin-bottom: 6px;
  }
  .bs-badge {
    display: inline-block;
    font-size: 10px;
    padding: 2px 9px;
    border-radius: 20px;
  }
  .bs-badge-ok   { background: rgba(56,217,192,0.14); color: #38d9c0; }
  .bs-badge-warn { background: rgba(251,184,60,0.14); color: #fbb83c; }

  /* ── ECG Card ── */
  .bs-ecg-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 16px;
    padding: 14px 16px 12px;
    margin-bottom: 14px;
  }
  .bs-ecg-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
  }
  .bs-ecg-label {
    font-size: 12px;
    color: rgba(255,255,255,0.45);
  }
  .bs-ecg-label i { margin-right: 4px; vertical-align: -1px; }
  .bs-ecg-bpm {
    font-size: 13px;
    font-weight: 600;
    color: #38d9c0;
    font-variant-numeric: tabular-nums;
  }
  .bs-ecg-svg {
    width: 100%;
    height: 52px;
    display: block;
    overflow: visible;
  }

  /* ── Buttons ── */
  .bs-btns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 14px;
  }
  .bs-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 0;
    border-radius: 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    border: 1px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.05);
    color: rgba(255,255,255,0.85);
    transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    text-decoration: none;
  }
  .bs-btn:hover {
    background: rgba(56,217,192,0.1);
    border-color: rgba(56,217,192,0.5);
    color: #38d9c0;
  }
  .bs-btn.bs-primary {
    background: #38d9c0;
    border-color: #38d9c0;
    color: #0a1628;
    font-weight: 600;
  }
  .bs-btn.bs-primary:hover {
    background: #2ec4ae;
    border-color: #2ec4ae;
    color: #0a1628;
  }

  /* ── Ticker ── */
  .bs-ticker {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 12px;
    padding: 10px 14px;
    overflow: hidden;
  }
  .bs-ticker-icon {
    font-size: 14px;
    color: #38d9c0;
    flex-shrink: 0;
  }
  .bs-ticker-track {
    position: relative;
    flex: 1;
    height: 18px;
    overflow: hidden;
    text-align: center;
  }
  .bs-ticker-item {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    font-size: 12px;
    color: rgba(255,255,255,0.7);
    white-space: nowrap;
    opacity: 0;
    transform: translateY(8px);
    transition: opacity 0.45s ease, transform 0.45s ease;
    pointer-events: none;
  }
  .bs-ticker-item.bs-show {
    opacity: 1;
    transform: translateY(0);
  }
  #mainNav .navbar-collapse {
    flex-grow: 1;
    justify-content: flex-end;
  }

  #mainNav .navbar-nav {
    align-items: center;
    margin-left: auto !important;
    margin-right: 0 !important;
  }

  #careExperience {
    background: var(--white);
  }

  .care-section { 
    background: #f0f6fa; 
    border-radius: 20px;
    padding: 2rem 1.5rem;
    font-family: var(--font-sans, sans-serif);
  }
.care-title { text-align: center; font-size: 22px; font-weight: 500; color: #1a2e1a; margin-bottom: 2rem; }
.care-title span { color: #1d7c9e; }
.care-body { display: grid; grid-template-columns: 1fr 220px 1fr; gap: 1.5rem; align-items: center; }
.menu-list { display: flex; flex-direction: column; gap: 10px; }
.menu-item { display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-radius: 14px; background: #fff; border: 1px solid transparent; cursor: pointer; transition: all 0.3s; }
.menu-item.active { 
  background: #f3f3f3; 
  border-color: #000000; 
}
.menu-item .m-icon { width: 38px; height: 38px; border-radius: 10px; background: #e6faf3; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.menu-item.active .m-icon { background: #1D9E75; }
.menu-item .m-icon i { font-size: 20px; color: #1D9E75; }
.menu-item.active .m-icon i { color: #fff; }
.menu-item .m-label { font-size: 14px; font-weight: 500; color: #2c2c2c; }
.menu-item .m-progress { height: 3px; background: #c8f0e0; border-radius: 2px; margin-top: 4px; width: 100%; overflow: hidden; }
.menu-item.active .m-progress { display: block; }
.menu-item:not(.active) .m-progress { display: none; }
.m-progress-bar { height: 100%; background: #1D9E75; border-radius: 2px; width: 0%; transition: width 0.1s linear; }

.phone-frame { display: flex; justify-content: center; align-items: center; }
.phone { width: 200px; height: 380px; background: #111; border-radius: 36px; border: 6px solid #222; overflow: hidden; position: relative; }
.phone-screen { width: 100%; height: 100%; overflow: hidden; position: relative; }
.phone-slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; transition: opacity 0.5s ease; pointer-events: none; }
.phone-slide.active { opacity: 1; pointer-events: auto; }

.info-panel { display: flex; flex-direction: column; justify-content: center; }
.info-slide { display: none; }
.info-slide.active { display: flex; flex-direction: column; gap: 10px; }
.info-icon-big { width: 56px; height: 56px; border-radius: 16px; background: #e6faf3; display: flex; align-items: center; justify-content: center; margin-bottom: 4px; }
.info-icon-big i { font-size: 28px; color: #1D9E75; }
.info-title { font-size: 20px; font-weight: 500; color: #1a2e1a; }
.info-desc { font-size: 13px; color: #555; line-height: 1.7; }
.info-badge { display: inline-flex; align-items: center; gap: 6px; background: #e6faf3; color: #0F6E56; font-size: 11px; font-weight: 500; padding: 5px 12px; border-radius: 20px; width: fit-content; }

.dots { display: flex; justify-content: center; gap: 6px; margin-top: 1.5rem; }
.dot { width: 8px; height: 8px; border-radius: 50%; background: #c8f0e0; cursor: pointer; transition: background 0.3s, width 0.3s; }
.dot.active { background: #1D9E75; width: 22px; border-radius: 4px; }

  /* ── Responsive ── */
  @media (max-width: 768px) {
    .brand-logo { height: 38px; max-width: 160px; }
    #mainNav .navbar-brand { margin-right: 1rem; }
    .bs-monitor { max-width: 100%; padding: 20px 16px 16px; }
    .bs-vital-val { font-size: 19px; }
    .care-body  {
      grid-template-columns:1fr;
    }
  }
  </style>
  @stack('styles')
</head>
<body>
  @include('partials.header')

  @yield('content')

  @include('partials.footer')
  @include('partials.scripts')
</body>
</html>
