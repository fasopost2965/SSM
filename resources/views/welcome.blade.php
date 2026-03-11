<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ __('site.meta_title') }}</title>
  <meta name="description" content="{{ __('site.meta_description') }}" />
  <meta name="keywords" content="{{ __('site.meta_keywords') }}" />
  <meta property="og:title" content="Sore Sports Management" />
  <meta property="og:description" content="{{ __('site.og_description') }}" />
  <meta property="og:image" content="{{ asset('images/logo-new-SSM.png') }}" />
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('images/logo-new-SSM.png') }}" />
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@300;400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet" />
  
  <!-- Scripts & Styles -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  <!-- Custom Styles -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>

  <!-- ============================================================
       NAVBAR
       ============================================================ -->
  <nav id="navbar" aria-label="Navigation principale">
    <div class="nav-inner">

      <a href="#accueil" class="nav-logo" aria-label="Sore Sports Management — Accueil">
        <img
          src="{{ asset('images/logo-new-SSM.png') }}"
          alt="Logo Sore Sports Management"
          width="160"
          height="auto"
        />
      </a>

      <ul class="nav-links" role="list">
        <li><a href="#a-propos">{{ __('site.nav_about') }}</a></li>
        <li><a href="#services">{{ __('site.nav_services') }}</a></li>
        <li><a href="#methode">{{ __('site.nav_method') }}</a></li>
        <li><a href="#equipe">{{ __('site.nav_team') }}</a></li>
        <li><a href="#realisations">{{ __('site.nav_portfolio') }}</a></li>
        <li><a href="#faq">{{ __('site.nav_faq') }}</a></li>
        
        @if (Route::has('login'))
            @auth
                <li><a href="{{ url('/dashboard') }}" class="nav-cta">{{ __('site.nav_dashboard') }}</a></li>
            @else
                <li><a href="{{ route('login') }}">{{ __('site.nav_login') }}</a></li>
                @if (Route::has('register'))
                    <li><a href="#contact" class="nav-cta">{{ __('site.nav_cta') }}</a></li>
                @endif
            @endauth
        @endif

        <!-- Language Switcher -->
        <li>
          <a href="{{ route('lang.switch', app()->getLocale() === 'fr' ? 'en' : 'fr') }}" 
             class="lang-switch" 
             title="{{ __('site.lang_switch_full') }}"
             style="display:flex;align-items:center;gap:6px;font-size:0.78rem;letter-spacing:1.5px;font-weight:700;color:var(--orange);border:1px solid var(--border-orange);padding:4px 10px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            {{ __('site.lang_switch') }}
          </a>
        </li>
      </ul>

      <button class="nav-burger" id="burgerBtn" aria-label="{{ __('site.nav_about') }}" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
      </button>

    </div>

    <!-- Mobile dropdown -->
    <nav class="nav-mobile" id="mobileMenu" aria-label="Menu mobile">
      <a href="#a-propos">{{ __('site.nav_about') }}</a>
      <a href="#services">{{ __('site.nav_mobile_services') }}</a>
      <a href="#methode">{{ __('site.nav_mobile_method') }}</a>
      <a href="#equipe">{{ __('site.nav_mobile_team') }}</a>
      <a href="#realisations">{{ __('site.nav_portfolio') }}</a>
      <a href="#faq">{{ __('site.nav_faq') }}</a>
      @auth
          <a href="{{ url('/dashboard') }}">{{ __('site.nav_dashboard') }}</a>
      @else
          <a href="{{ route('login') }}">{{ __('site.nav_login') }}</a>
          <a href="#contact">{{ __('site.nav_cta') }}</a>
      @endauth
      <a href="{{ route('lang.switch', app()->getLocale() === 'fr' ? 'en' : 'fr') }}" style="color:var(--orange);">🌐 {{ __('site.lang_switch_full') }}</a>
    </nav>
  </nav>


  <!-- ============================================================
       HERO
       ============================================================ -->
  <section id="accueil" aria-label="Accueil — Sore Sports Management">

    <div class="hero-bg" role="img" aria-label="Terrain de football canadien" style="background-image: linear-gradient(110deg, rgba(13, 27, 46, 0.96) 0%, rgba(13, 27, 46, 0.78) 55%, rgba(13, 27, 46, 0.65) 100%), url('{{ asset('images/hero-bg.png') }}');"></div>
    <div class="hero-overlay-lines" aria-hidden="true"></div>
    <div class="hero-band" aria-hidden="true"></div>

    <div class="hero-content">

      <div class="hero-eyebrow" aria-label="{{ __('site.hero_eyebrow') }}">
        <div class="hero-eyebrow-dot" aria-hidden="true"></div>
        <span class="hero-eyebrow-text">{{ __('site.hero_eyebrow') }}</span>
      </div>

      <h1 class="hero-title">
        <span>Sore Sports</span>
        <span class="line-accent">Management</span>
        <span class="line-outline">SSM</span>
      </h1>

      <p class="hero-description">{{ __('site.hero_description') }}</p>

      <div class="hero-actions">
        <a href="#contact" class="btn btn-primary" aria-label="{{ __('site.hero_cta_primary') }}">
          {{ __('site.hero_cta_primary') }}
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="#services" class="btn btn-outline">{{ __('site.hero_cta_secondary') }}</a>
      </div>

      <div class="hero-stats" role="list" aria-label="{{ __('site.hero_eyebrow') }}">
        <div role="listitem">
          <span class="hero-stat-num">50+</span>
          <span class="hero-stat-label">{{ __('site.hero_stat_1') }}</span>
        </div>
        <div role="listitem">
          <span class="hero-stat-num">100+</span>
          <span class="hero-stat-label">{{ __('site.hero_stat_2') }}</span>
        </div>
        <div role="listitem">
          <span class="hero-stat-num">2019</span>
          <span class="hero-stat-label">{{ __('site.hero_stat_3') }}</span>
        </div>
        <div role="listitem">
          <span class="hero-stat-num">FIFA</span>
          <span class="hero-stat-label">{{ __('site.hero_stat_4') }}</span>
        </div>
      </div>

    </div>

    <div class="hero-scroll-hint" aria-hidden="true">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 5v14M5 12l7 7 7-7"/>
      </svg>
      {{ __('site.hero_scroll') }}
    </div>

  </section>


  <!-- ============================================================
       À PROPOS
       ============================================================ -->
  <section id="a-propos" class="section" aria-labelledby="about-title">
    <div class="container">
      <div class="about-grid">

        <!-- Image -->
        <div class="about-image-wrapper reveal">
          <img
            src="{{ asset('images/about-real.png') }}"
            alt="Abdoul Sore, CEO de Sore Sports Management"
            class="about-image-main"
            loading="lazy"
            width="480"
            height="520"
          />
          <div class="about-badge" aria-label="Enregistrée au Québec NEQ 2278700119">
            <div class="about-badge-num">NEQ</div>
            <div class="about-badge-label">2278700119</div>
            <div class="about-badge-label" style="font-size:0.58rem; margin-top:2px;">Registre Québec</div>
          </div>
        </div>

        <!-- Texte -->
        <div class="about-text reveal reveal-delay-2">
          <span class="section-tag">{{ __('site.about_tag') }}</span>
          <h2 class="section-title" id="about-title">
            {!! __('site.about_title') !!}
          </h2>

          <p class="body-text">{!! __('site.about_p1') !!}</p>
          <p class="body-text">{!! __('site.about_p2') !!}</p>

          <div class="about-pillars" role="list">
            <div class="pillar" role="listitem">
              <div class="pillar-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pillar-icon"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                {{ __('site.about_pillar1_title') }}
              </div>
              <div class="pillar-desc">{{ __('site.about_pillar1_desc') }}</div>
            </div>
            <div class="pillar" role="listitem">
              <div class="pillar-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pillar-icon"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                {{ __('site.about_pillar2_title') }}
              </div>
              <div class="pillar-desc">{{ __('site.about_pillar2_desc') }}</div>
            </div>
            <div class="pillar" role="listitem">
              <div class="pillar-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pillar-icon"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                {{ __('site.about_pillar3_title') }}
              </div>
              <div class="pillar-desc">{{ __('site.about_pillar3_desc') }}</div>
            </div>
            <div class="pillar" role="listitem">
              <div class="pillar-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pillar-icon"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                {{ __('site.about_pillar4_title') }}
              </div>
              <div class="pillar-desc">{{ __('site.about_pillar4_desc') }}</div>
            </div>
          </div>

          <a href="#contact" class="btn btn-primary">
            {{ __('site.about_cta') }}
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>

      </div>
    </div>
  </section>


  <!-- ============================================================
       SERVICES
       ============================================================ -->
  <section id="services" class="section dot-pattern" aria-labelledby="services-title">
    <div class="container">

      <div class="services-header reveal">
        <div>
          <span class="section-tag">{{ __('site.services_tag') }}</span>
          <h2 class="section-title" id="services-title">
            {!! __('site.services_title') !!}
          </h2>
        </div>
        <p class="services-header-desc">{{ __('site.services_desc') }}</p>
      </div>

      <div class="services-grid reveal">

        <!-- 01 — Featured -->
        <article class="service-card service-card--featured" aria-label="Service : Matchs amicaux internationaux">
          <div class="service-number" aria-hidden="true">01</div>
          <div class="service-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m6.7 6.7 10.6 10.6"/><path d="m6.7 17.3 10.6-10.6"/><path d="M12 2v20"/><path d="M2 12h20"/><circle cx="12" cy="12" r="4"/></svg>
          </div>
          <h3 class="service-title">{{ __('site.service_1_title') }}</h3>
          <p class="service-desc">{{ __('site.service_1_desc') }}</p>
          <a href="#contact" class="btn btn-outline btn-sm" style="margin-top: auto; z-index: 20;">{{ __('site.service_1_cta') }}</a>
          <span class="service-arrow" aria-hidden="true">→</span>
        </article>

        <!-- 02 -->
        <article class="service-card" aria-label="Service : Journées FIFA">
          <div class="service-number" aria-hidden="true">02</div>
          <div class="service-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 13V8l10-5 10 5v5"/><path d="M12 22V13"/><path d="m2 13 10 5 10-5"/><circle cx="12" cy="13" r="3"/></svg>
          </div>
          <h3 class="service-title">{{ __('site.service_2_title') }}</h3>
          <p class="service-desc">{{ __('site.service_2_desc') }}</p>
          <a href="#contact" class="btn btn-outline btn-sm" style="margin-top: auto; z-index: 20;">{{ __('site.service_2_cta') }}</a>
          <span class="service-arrow" aria-hidden="true">→</span>
        </article>

        <!-- 03 -->
        <article class="service-card" aria-label="Service : Camps d'entraînement">
          <div class="service-number" aria-hidden="true">03</div>
          <div class="service-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 11 4-7 4 7Z"/><path d="M4 21h16"/><path d="m7 21 5-7 5 7"/><path d="M12 7v14"/></svg>
          </div>
          <h3 class="service-title">{{ __('site.service_3_title') }}</h3>
          <p class="service-desc">{{ __('site.service_3_desc') }}</p>
          <a href="#contact" class="btn btn-outline btn-sm" style="margin-top: auto; z-index: 20;">{{ __('site.service_3_cta') }}</a>
          <span class="service-arrow" aria-hidden="true">→</span>
        </article>

        <!-- 04 -->
        <article class="service-card" aria-label="Service : Logistique">
          <div class="service-number" aria-hidden="true">04</div>
          <div class="service-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
          </div>
          <h3 class="service-title">{{ __('site.service_4_title') }}</h3>
          <p class="service-desc">{{ __('site.service_4_desc') }}</p>
          <a href="#contact" class="btn btn-outline btn-sm" style="margin-top: auto; z-index: 20;">{{ __('site.service_4_cta') }}</a>
          <span class="service-arrow" aria-hidden="true">→</span>
        </article>

        <!-- 05 -->
        <article class="service-card" aria-label="Service : Négociation contractuelle">
          <div class="service-number" aria-hidden="true">05</div>
          <div class="service-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          </div>
          <h3 class="service-title">{{ __('site.service_5_title') }}</h3>
          <p class="service-desc">{{ __('site.service_5_desc') }}</p>
          <a href="#contact" class="btn btn-outline btn-sm" style="margin-top: auto; z-index: 20;">{{ __('site.service_5_cta') }}</a>
          <span class="service-arrow" aria-hidden="true">→</span>
        </article>

        <!-- 06 -->
        <article class="service-card" aria-label="Service : Organisation d'événements">
          <div class="service-number" aria-hidden="true">06</div>
          <div class="service-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
          </div>
          <h3 class="service-title">{{ __('site.service_6_title') }}</h3>
          <p class="service-desc">{{ __('site.service_6_desc') }}</p>
          <a href="#contact" class="btn btn-outline btn-sm" style="margin-top: auto; z-index: 20;">{{ __('site.service_6_cta') }}</a>
          <span class="service-arrow" aria-hidden="true">→</span>
        </article>

        <!-- 07 — Wide -->
        <article class="service-card service-card--wide" aria-label="Service : Marketing sportif">
          <div class="service-number" aria-hidden="true">07</div>
          <div class="service-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
          </div>
          <div class="service-body">
            <h3 class="service-title">{{ __('site.service_7_title') }}</h3>
            <p class="service-desc">{{ __('site.service_7_desc') }}</p>
          </div>
          <a href="#contact" class="btn btn-outline btn-sm" style="flex-shrink:0; z-index: 20;">{{ __('site.service_7_cta') }}</a>
        </article>

      </div>
    </div>
  </section>


  <!-- ============================================================
       MÉTHODE DE TRAVAIL
       ============================================================ -->
  <section id="methode" class="section" aria-labelledby="method-title">
    <div class="container" style="position: relative;">

      <div class="method-bg-text" aria-hidden="true">MÉTHODE</div>

      <div class="method-intro reveal">
      <span class="section-tag">{{ __('site.method_tag') }}</span>
        <h2 class="section-title" id="method-title">
          {!! __('site.method_title') !!}
        </h2>
        <p class="body-text" style="margin-top: 1rem;">{{ __('site.method_desc') }}</p>
      </div>

      <div class="method-grid reveal" role="list" aria-label="Les 4 étapes de notre méthode">

        <!-- Étape 1 -->
        <div class="method-step" role="listitem">
          <div class="step-hexagon-wrap" aria-hidden="true">
            <div class="step-hexagon-ring"></div>
            <div class="step-hexagon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
          </div>
          <h3 class="step-title">{{ __('site.step_1_title') }}</h3>
          <p class="step-text">{{ __('site.step_1_text') }}</p>
        </div>

        <!-- Étape 2 -->
        <div class="method-step" role="listitem">
          <div class="step-hexagon-wrap" aria-hidden="true">
            <div class="step-hexagon-ring"></div>
            <div class="step-hexagon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            </div>
          </div>
          <h3 class="step-title">{{ __('site.step_2_title') }}</h3>
          <p class="step-text">{{ __('site.step_2_text') }}</p>
        </div>

        <!-- Étape 3 -->
        <div class="method-step" role="listitem">
          <div class="step-hexagon-wrap" aria-hidden="true">
            <div class="step-hexagon-ring"></div>
            <div class="step-hexagon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 10-6 6-4-4-6 6"/><path d="M17 10h5v5"/></svg>
            </div>
          </div>
          <h3 class="step-title">{{ __('site.step_3_title') }}</h3>
          <p class="step-text">{{ __('site.step_3_text') }}</p>
        </div>

        <!-- Étape 4 -->
        <div class="method-step" role="listitem">
          <div class="step-hexagon-wrap" aria-hidden="true">
            <div class="step-hexagon-ring"></div>
            <div class="step-hexagon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
          </div>
          <h3 class="step-title">{{ __('site.step_4_title') }}</h3>
          <p class="step-text">{{ __('site.step_4_text') }}</p>
        </div>

      </div>
    </div>
  </section>


  <!-- ============================================================
       ÉQUIPE
       ============================================================ -->
  <section id="equipe" class="section" aria-labelledby="team-title">
    <div class="container">

      <div class="team-header reveal">
        <div>
          <span class="section-tag">{{ __('site.team_tag') }}</span>
          <h2 class="section-title" id="team-title">{!! __('site.team_title') !!}</h2>
        </div>
        <p class="team-header-desc">{{ __('site.team_desc') }}</p>
      </div>

      <div class="team-grid reveal">

        <!-- Abdoul Sore -->
        <article class="team-card" aria-label="{{ __('site.team_1_aria_label') }}">
          <img
            src="{{ asset('images/Sore Abdoul.png') }}"
            alt="{{ __('site.team_1_alt') }}"
            class="team-card-photo"
            loading="lazy"
          />
          <div class="team-card-overlay">
            <div class="team-card-name">{{ __('site.team_1_name') }}</div>
            <div class="team-card-role">{{ __('site.role_ceo') }}</div>
          </div>
        </article>

        <!-- Olena Sore -->
        <article class="team-card" aria-label="{{ __('site.team_2_aria_label') }}">
          <img
            src="{{ asset('images/Sore Olena.jpg') }}"
            alt="{{ __('site.team_2_alt') }}"
            class="team-card-photo"
            loading="lazy"
          />
          <div class="team-card-overlay">
            <div class="team-card-name">{{ __('site.team_2_name') }}</div>
            <div class="team-card-role">{{ __('site.role_comms') }}</div>
          </div>
        </article>

        <!-- Ahmed Zalila -->
        <article class="team-card" aria-label="{{ __('site.team_3_aria_label') }}">
          <img
            src="{{ asset('images/Zalila Hamed.png') }}"
            alt="{{ __('site.team_3_alt') }}"
            class="team-card-photo"
            loading="lazy"
          />
          <div class="team-card-overlay">
            <div class="team-card-name">{{ __('site.team_3_name') }}</div>
            <div class="team-card-role">{{ __('site.role_advisor') }}</div>
          </div>
        </article>

        <!-- Amadou Sow -->
        <article class="team-card" aria-label="{{ __('site.team_4_aria_label') }}">
          <img
            src="{{ asset('images/Sow Amadou.png') }}"
            alt="{{ __('site.team_4_alt') }}"
            class="team-card-photo"
            loading="lazy"
          />
          <div class="team-card-overlay">
            <div class="team-card-name">{{ __('site.team_4_name') }}</div>
            <div class="team-card-role">{{ __('site.role_coo') }}</div>
          </div>
        </article>

        <!-- Nassa Poko -->
        <article class="team-card" aria-label="{{ __('site.team_5_aria_label') }}">
          <img
            src="{{ asset('images/Nassa Poko.jpeg') }}"
            alt="{{ __('site.team_5_alt') }}"
            class="team-card-photo"
            loading="lazy"
          />
          <div class="team-card-overlay">
            <div class="team-card-name">{{ __('site.team_5_name') }}</div>
            <div class="team-card-role">{{ __('site.role_africa') }}</div>
          </div>
        </article>

        <!-- Laroslav -->
        <article class="team-card" aria-label="{{ __('site.team_6_aria_label') }}">
          <div class="team-card-photo--placeholder" aria-hidden="true">
            <img src="{{ asset('images/logo-ssm.svg') }}" alt="SSM Logo Placeholder" style="width: 40%; height: auto; opacity: 0.6; filter: grayscale(1);">
          </div>
          <div class="team-card-overlay">
            <div class="team-card-name">{{ __('site.team_6_name') }}</div>
            <div class="team-card-role">{{ __('site.role_europe') }}</div>
          </div>
        </article>

        <!-- Bruno Gomez -->
        <article class="team-card" aria-label="{{ __('site.team_7_aria_label') }}">
          <div class="team-card-photo--placeholder" aria-hidden="true">
            <img src="{{ asset('images/logo-ssm.svg') }}" alt="SSM Logo Placeholder" style="width: 40%; height: auto; opacity: 0.6; filter: grayscale(1);">
          </div>
          <div class="team-card-overlay">
            <div class="team-card-name">{{ __('site.team_7_name') }}</div>
            <div class="team-card-role">{{ __('site.role_fifa_agent') }}</div>
          </div>
        </article>

        <!-- Francoise Lamartiniere -->
        <article class="team-card" aria-label="{{ __('site.team_8_aria_label') }}">
          <div class="team-card-photo--placeholder" aria-hidden="true">
            <img src="{{ asset('images/logo-ssm.svg') }}" alt="SSM Logo Placeholder" style="width: 40%; height: auto; opacity: 0.6; filter: grayscale(1);">
          </div>
          <div class="team-card-overlay">
            <div class="team-card-name">{{ __('site.team_8_name') }}</div>
            <div class="team-card-role">{{ __('site.role_logistics') }}</div>
          </div>
        </article>

      </div>
    </div>
  </section>


  <!-- ============================================================
       DESTINATIONS PARTENAIRES
       ============================================================ -->
  <section id="destinations" class="section" aria-labelledby="dest-title">
    <div class="container">
      <div class="dest-layout">

        <!-- Left text -->
        <div class="reveal">
          <span class="section-tag">{{ __('site.dest_tag') }}</span>
          <h2 class="section-title" id="dest-title">{!! __('site.dest_title') !!}</h2>
          <div class="dest-count" aria-label="{{ __('site.dest_label') }}">50+</div>
          <p class="dest-subtitle">{{ __('site.dest_subtitle') }}</p>
          <div class="dest-zones" role="list" aria-label="{{ __('site.dest_zones_aria_label') }}">
            <span class="dest-zone-tag" role="listitem">{{ __('site.dest_zone_africa') }}</span>
            <span class="dest-zone-tag" role="listitem">{{ __('site.dest_zone_europe') }}</span>
            <span class="dest-zone-tag" role="listitem">{{ __('site.dest_zone_americas') }}</span>
            <span class="dest-zone-tag" role="listitem">{{ __('site.dest_zone_asia') }}</span>
          </div>
        </div>

        <!-- Flags grid -->
        <div class="flags-grid reveal reveal-delay-2" aria-label="{{ __('site.dest_flags_aria_label') }}">
          <div class="flag-item"><img src="https://flagcdn.com/w80/ca.png" alt="{{ __('site.flag_canada') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/fr.png" alt="{{ __('site.flag_france') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/es.png" alt="{{ __('site.flag_spain') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/de.png" alt="{{ __('site.flag_germany') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/pt.png" alt="{{ __('site.flag_portugal') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/it.png" alt="{{ __('site.flag_italy') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/gb.png" alt="{{ __('site.flag_england') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/tr.png" alt="{{ __('site.flag_turkey') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/ma.png" alt="{{ __('site.flag_morocco') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/sn.png" alt="{{ __('site.flag_senegal') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/ng.png" alt="{{ __('site.flag_nigeria') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/gh.png" alt="{{ __('site.flag_ghana') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/ci.png" alt="{{ __('site.flag_ivory_coast') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/cm.png" alt="{{ __('site.flag_cameroon') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/bf.png" alt="{{ __('site.flag_burkina_faso') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/dz.png" alt="{{ __('site.flag_algeria') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/tn.png" alt="{{ __('site.flag_tunisia') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/eg.png" alt="{{ __('site.flag_egypt') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/cd.png" alt="{{ __('site.flag_dr_congo') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/ao.png" alt="{{ __('site.flag_angola') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/zm.png" alt="{{ __('site.flag_zambia') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/zw.png" alt="{{ __('site.flag_zimbabwe') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/us.png" alt="{{ __('site.flag_usa') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/qa.png" alt="{{ __('site.flag_qatar') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/ae.png" alt="{{ __('site.flag_uae') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/jp.png" alt="{{ __('site.flag_japan') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/pl.png" alt="{{ __('site.flag_poland') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/gr.png" alt="{{ __('site.flag_greece') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/rs.png" alt="{{ __('site.flag_serbia') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/ro.png" alt="{{ __('site.flag_romania') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/ua.png" alt="{{ __('site.flag_ukraine') }}" loading="lazy"/></div>
          <div class="flag-item"><img src="https://flagcdn.com/w80/se.png" alt="{{ __('site.flag_sweden') }}" loading="lazy"/></div>
        </div>

      </div>
    </div>
  </section>


  <!-- ============================================================
       PORTFOLIO / RÉALISATIONS
       ============================================================ -->
  <section id="realisations" class="section" aria-labelledby="portfolio-title">
    <div class="container">

      <div class="reveal">
        <span class="section-tag">{{ __('site.portfolio_tag') }}</span>
        <h2 class="section-title" id="portfolio-title">
          {!! __('site.portfolio_title') !!}
        </h2>
      </div>

      <div class="portfolio-tabs reveal" role="tablist" aria-label="{{ __('site.portfolio_tabs_aria_label') }}">
        <button class="tab-btn active" data-filter="all" role="tab" aria-selected="true">{{ __('site.tab_all') }}</button>
        <button class="tab-btn" data-filter="football" role="tab" aria-selected="false">{{ __('site.tab_football') }}</button>
        <button class="tab-btn" data-filter="camps" role="tab" aria-selected="false">{{ __('site.tab_camps') }}</button>
        <button class="tab-btn" data-filter="events" role="tab" aria-selected="false">{{ __('site.tab_events') }}</button>
        <button class="tab-btn" data-filter="formations" role="tab" aria-selected="false">{{ __('site.tab_formations') }}</button>
      </div>

      <div class="portfolio-grid reveal" id="portfolioGrid">

        <article class="portfolio-item" data-cat="football" aria-label="{{ __('site.portfolio_1_aria_label') }}">
          <img src="{{ asset('images/F1.png') }}" alt="{{ __('site.portfolio_1_alt') }}" loading="lazy"/>
          <div class="portfolio-info">
            <div class="portfolio-cat">{{ __('site.portfolio_1_cat') }}</div>
            <div class="portfolio-title">{{ __('site.portfolio_1_title') }}</div>
          </div>
        </article>

        <article class="portfolio-item" data-cat="camps" aria-label="{{ __('site.portfolio_2_aria_label') }}">
          <img src="{{ asset('images/CS1.png') }}" alt="{{ __('site.portfolio_2_alt') }}" loading="lazy"/>
          <div class="portfolio-info">
            <div class="portfolio-cat">{{ __('site.portfolio_2_cat') }}</div>
            <div class="portfolio-title">{{ __('site.portfolio_2_title') }}</div>
          </div>
        </article>

        <article class="portfolio-item" data-cat="events" aria-label="{{ __('site.portfolio_3_aria_label') }}">
          <img src="{{ asset('images/A1.png') }}" alt="{{ __('site.portfolio_3_alt') }}" loading="lazy"/>
          <div class="portfolio-info">
            <div class="portfolio-cat">{{ __('site.portfolio_3_cat') }}</div>
            <div class="portfolio-title">{{ __('site.portfolio_3_title') }}</div>
          </div>
        </article>

        <article class="portfolio-item" data-cat="formations" aria-label="{{ __('site.portfolio_4_aria_label') }}">
          <img src="{{ asset('images/FR1.png') }}" alt="{{ __('site.portfolio_4_alt') }}" loading="lazy"/>
          <div class="portfolio-info">
            <div class="portfolio-cat">{{ __('site.portfolio_4_cat') }}</div>
            <div class="portfolio-title">{{ __('site.portfolio_4_title') }}</div>
          </div>
        </article>

        <article class="portfolio-item" data-cat="events" aria-label="{{ __('site.portfolio_5_aria_label') }}">
          <img src="{{ asset('images/S1.png') }}" alt="{{ __('site.portfolio_5_alt') }}" loading="lazy"/>
          <div class="portfolio-info">
            <div class="portfolio-cat">{{ __('site.portfolio_5_cat') }}</div>
            <div class="portfolio-title">{{ __('site.portfolio_5_title') }}</div>
          </div>
        </article>

        <article class="portfolio-item" data-cat="camps" aria-label="{{ __('site.portfolio_6_aria_label') }}">
          <img src="{{ asset('images/ES1.png') }}" alt="{{ __('site.portfolio_6_alt') }}" loading="lazy"/>
          <div class="portfolio-info">
            <div class="portfolio-cat">{{ __('site.portfolio_6_cat') }}</div>
            <div class="portfolio-title">{{ __('site.portfolio_6_title') }}</div>
          </div>
        </article>

      </div>
    </div>

    <!-- Lightbox for Moments Forts -->
    <div id="portfolioLightbox" class="portfolio-lightbox" aria-hidden="true" role="dialog">
      <div class="lightbox-overlay" style="position: fixed; inset: 0; background: rgba(0,0,0,0.85); z-index: 2000;"></div>
      <button class="lightbox-close" aria-label="Fermer la vue" style="position: fixed; top: 20px; right: 20px; z-index: 2002; background: var(--orange); border: none; padding: 10px; cursor: pointer; border-radius: 4px; color: white;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
      </button>
      <div class="lightbox-content" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2001; max-width: 90vw; max-height: 80vh;">
        <img src="" alt="Vue agrandie" id="lightboxImg" style="max-width: 100%; max-height: 80vh; border-radius: 8px; box-shadow: 0 0 50px rgba(0,0,0,0.5);">
        <div class="lightbox-info" style="margin-top: 15px; color: white; text-align: center;">
          <div id="lightboxCat" class="portfolio-cat" style="color: var(--orange); font-size: 0.8rem; letter-spacing: 2px;"></div>
          <h3 id="lightboxTitle" class="portfolio-title" style="font-size: 1.5rem; margin-top: 5px;"></h3>
        </div>
      </div>
    </div>
  </section>


  <!-- ============================================================
       FAQ
       ============================================================ -->
  <section id="faq" class="section" aria-labelledby="faq-title">
    <div class="container">

      <div style="text-align: center; margin-bottom: 56px;" class="reveal">
        <span class="section-tag">{{ __('site.faq_tag') }}</span>
        <h2 class="section-title" id="faq-title">{!! __('site.faq_title') !!}</h2>
      </div>

      <div class="faq-layout">

        <!-- Accordion -->
        <div class="faq-accordion reveal" role="list">

          <div class="faq-item open" role="listitem">
            <button class="faq-question" aria-expanded="true" aria-controls="faq-1">
              {{ __('site.faq_1_q') }}
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-answer" id="faq-1" role="region">
              <p>{{ __('site.faq_1_a') }}</p>
            </div>
          </div>

          <div class="faq-item" role="listitem">
            <button class="faq-question" aria-expanded="false" aria-controls="faq-2">
              {{ __('site.faq_2_q') }}
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-answer" id="faq-2" role="region">
              <p>{{ __('site.faq_2_a') }}</p>
            </div>
          </div>

          <div class="faq-item" role="listitem">
            <button class="faq-question" aria-expanded="false" aria-controls="faq-3">
              {{ __('site.faq_3_q') }}
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-answer" id="faq-3" role="region">
              <p>{{ __('site.faq_3_a') }}</p>
            </div>
          </div>

          <div class="faq-item" role="listitem">
            <button class="faq-question" aria-expanded="false" aria-controls="faq-4">
              {{ __('site.faq_4_q') }}
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-answer" id="faq-4" role="region">
              <p>{{ __('site.faq_4_a') }}</p>
            </div>
          </div>

          <div class="faq-item" role="listitem">
            <button class="faq-question" aria-expanded="false" aria-controls="faq-5">
                            {{ __('site.faq_5_q') }}
              <span class="faq-icon" aria-hidden="true">+</span>
            </button>
            <div class="faq-answer" id="faq-5" role="region">
              <p>{{ __('site.faq_5_a') }}</p>
            </div>
          </div>

        </div>

        <!-- Sidebar card -->
        <aside class="faq-card reveal reveal-delay-2" aria-label="Informations de contact rapide">
          <div class="faq-card-title">{{ __('site.faq_sidebar_title') }}</div>
          <p class="faq-card-sub">{{ __('site.faq_sidebar_sub') }}</p>

          <div class="faq-contact-row">
            <div class="faq-contact-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l2.27-2.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <div>
              <div class="faq-contact-label">{{ __('site.faq_label_phone') }}</div>
              <div class="faq-contact-value">+1 (438) 399-6772</div>
            </div>
          </div>

          <div class="faq-contact-row">
            <div class="faq-contact-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div>
              <div class="faq-contact-label">{{ __('site.faq_label_email') }}</div>
              <div class="faq-contact-value">contact@sore-sports.com</div>
            </div>
          </div>

          <div class="faq-contact-row">
            <div class="faq-contact-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div>
              <div class="faq-contact-label">{{ __('site.faq_label_address') }}</div>
              <div class="faq-contact-value">Rue Laval, Chicoutimi<br />QC G7J 1Y2, Canada</div>
            </div>
          </div>

          <div style="margin-top: 24px;">
            <a href="#contact" class="btn btn-primary" style="width: 100%; justify-content: center;">
              {{ __('site.faq_cta') }}
            </a>
          </div>
        </aside>

      </div>
    </div>
  </section>


  <!-- ============================================================
       CONTACT
       ============================================================ -->
  <section id="contact" class="section dot-pattern" aria-labelledby="contact-title">
    <div class="container">

      <div style="text-align: center; margin-bottom: 56px;" class="reveal">
        <span class="section-tag">{{ __('site.contact_tag') }}</span>
        <h2 class="section-title" id="contact-title">{!! __('site.contact_title') !!}</h2>
        <p class="body-text" style="max-width: 480px; margin: 1rem auto 0;">{{ __('site.contact_subtitle') }}</p>
      </div>

      <div class="contact-layout">

        <!-- Formulaire -->
        <div class="reveal">

          {{-- Message de succès --}}
          @if(session('contact_success'))
          <div class="form-alert form-alert--success" role="alert" id="contact-alert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            <div>
              <strong>{{ app()->getLocale() === 'fr' ? 'Message envoyé !' : 'Message sent!' }}</strong><br>
              <span>{{ app()->getLocale() === 'fr' ? 'Nous vous répondrons sous 24h. Merci pour votre confiance !' : 'We will get back to you within 24h. Thank you!' }}</span>
            </div>
          </div>
          @endif

          {{-- Message d'erreur --}}
          @if(session('contact_error'))
          <div class="form-alert form-alert--error" role="alert" id="contact-alert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>
              <strong>{{ app()->getLocale() === 'fr' ? 'Erreur d\'envoi' : 'Sending Error' }}</strong><br>
              <span>{{ app()->getLocale() === 'fr' ? 'Veuillez réessayer ou nous écrire directement à contact@sore-sports.com' : 'Please try again or email us at contact@sore-sports.com' }}</span>
            </div>
          </div>
          @endif

          @if($errors->any())
          <div class="form-alert form-alert--error" role="alert">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <ul style="margin: 0; padding-left: 16px;">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          <form action="{{ route('contact.send') }}" method="POST" id="contactForm">
            @csrf
            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="firstName">{{ __('site.form_firstname') }}</label>
                <input class="form-input {{ $errors->has('first_name') ? 'input-error' : '' }}" type="text" id="firstName" name="first_name" value="{{ old('first_name') }}" placeholder="{{ __('site.form_firstname_ph') }}" autocomplete="given-name" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="lastName">{{ __('site.form_lastname') }}</label>
                <input class="form-input {{ $errors->has('last_name') ? 'input-error' : '' }}" type="text" id="lastName" name="last_name" value="{{ old('last_name') }}" placeholder="{{ __('site.form_lastname_ph') }}" autocomplete="family-name" required />
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-input {{ $errors->has('email') ? 'input-error' : '' }}" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="{{ __('site.form_email_ph') }}" autocomplete="email" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="phone">{{ __('site.form_phone') }}</label>
                <input class="form-input" type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+1 000 000 0000" autocomplete="tel" />
              </div>
            </div>

            <div class="form-row form-row--full">
              <div class="form-group">
                <label class="form-label" for="subject">{{ __('site.form_subject') }}</label>
                <select class="form-select {{ $errors->has('subject') ? 'input-error' : '' }}" id="subject" name="subject" required>
                  <option value="" disabled {{ old('subject') ? '' : 'selected' }}>{{ __('site.form_subject_ph') }}</option>
                  <option value="matchs-amicaux" {{ old('subject') == 'matchs-amicaux' ? 'selected' : '' }}>{{ __('site.form_opt_friendly') }}</option>
                  <option value="journees-fifa" {{ old('subject') == 'journees-fifa' ? 'selected' : '' }}>{{ __('site.form_opt_fifa') }}</option>
                  <option value="camp-entrainement" {{ old('subject') == 'camp-entrainement' ? 'selected' : '' }}>{{ __('site.form_opt_camp') }}</option>
                  <option value="logistique" {{ old('subject') == 'logistique' ? 'selected' : '' }}>{{ __('site.form_opt_logistics') }}</option>
                  <option value="negociation" {{ old('subject') == 'negociation' ? 'selected' : '' }}>{{ __('site.form_opt_contract') }}</option>
                  <option value="evenement" {{ old('subject') == 'evenement' ? 'selected' : '' }}>{{ __('site.form_opt_event') }}</option>
                  <option value="marketing" {{ old('subject') == 'marketing' ? 'selected' : '' }}>{{ __('site.form_opt_marketing') }}</option>
                  <option value="autre" {{ old('subject') == 'autre' ? 'selected' : '' }}>{{ __('site.form_opt_other') }}</option>
                </select>
              </div>
            </div>

            <div class="form-row form-row--full">
              <div class="form-group">
                <label class="form-label" for="message">{{ __('site.form_message') }}</label>
                <textarea class="form-textarea {{ $errors->has('message') ? 'input-error' : '' }}" id="message" name="message" placeholder="{{ __('site.form_message_ph') }}" required>{{ old('message') }}</textarea>
              </div>
            </div>

            <div class="form-submit">
              <button type="submit" class="btn btn-primary" id="contactSubmitBtn" aria-label="Envoyer le formulaire de contact">
                {{ __('site.form_submit') }}
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
                </svg>
              </button>
            </div>
          </form>
        </div>

        <!-- Informations -->
        <aside class="reveal reveal-delay-2" aria-label="Coordonnées Sore Sports Management">
          <h3 class="contact-info-heading">
            {!! __('site.contact_heading') !!}
          </h3>

          <div class="contact-info-row">
            <div class="contact-info-icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div>
              <div class="contact-info-label">{{ __('site.contact_label_address') }}</div>
              <div class="contact-info-value">Rue Laval, Chicoutimi<br />Québec G7J 1Y2, Canada</div>
            </div>
          </div>

          <div class="contact-info-row">
            <div class="contact-info-icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l2.27-2.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <div>
              <div class="contact-info-label">{{ __('site.contact_label_phone') }}</div>
              <a href="tel:+14383996772" class="contact-info-value">+1 (438) 399-6772</a>
            </div>
          </div>

          <div class="contact-info-row">
            <div class="contact-info-icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div>
              <div class="contact-info-label">{{ __('site.contact_label_email') }}</div>
              <a href="mailto:contact@sore-sports.com" class="contact-info-value">contact@sore-sports.com</a>
            </div>
          </div>

          <div class="contact-info-row">
            <div class="contact-info-icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <div>
              <div class="contact-info-label">{{ __('site.contact_label_web') }}</div>
              <div class="contact-info-value">www.sore-sports.com</div>
            </div>
          </div>

          <div class="contact-hours">
            <div class="contact-hours-title">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              {{ __('site.contact_hours_title') }}
            </div>
            <div class="contact-hours-text">{!! __('site.contact_hours_text') !!}</div>
          </div>

          <div class="social-links" aria-label="Réseaux sociaux SSM">
            <a href="https://www.facebook.com/soresports.management/" target="_blank" rel="noopener" class="social-link" aria-label="Facebook Sore Sports Management">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
            </a>
            <a href="https://www.instagram.com/soresports.management/" target="_blank" rel="noopener" class="social-link" aria-label="Instagram Sore Sports Management">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/></svg>
            </a>
            <a href="https://www.linkedin.com/in/abdoul-sore-966815226/" target="_blank" rel="noopener" class="social-link" aria-label="LinkedIn Abdoul Sore">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
            <a href="https://www.youtube.com/channel/UCgHKXKtzmY6SPphScMbwKug" target="_blank" rel="noopener" class="social-link" aria-label="YouTube Sore Sports Management">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/></svg>
            </a>
          </div>
        </aside>

      </div>
    </div>
  </section>


  <!-- ============================================================
       FOOTER
       ============================================================ -->
  <footer role="contentinfo">
    <div class="container">

      <div class="footer-grid">

        <!-- Brand -->
        <div>
          <img
            src="{{ asset('images/logo-new-SSM.png') }}"
            alt="Sore Sports Management"
            class="footer-logo"
            loading="lazy"
            style="width: 160px; height: auto;"
          />
          <p class="footer-about">{{ __('site.footer_about') }}</p>
          <div class="chevrons" aria-hidden="true">
            <div class="chevron-item"></div>
            <div class="chevron-item"></div>
            <div class="chevron-item"></div>
          </div>
        </div>

        <!-- Navigation -->
        <nav aria-label="Navigation footer">
          <div class="footer-col-heading">{{ __('site.footer_nav_heading') }}</div>
          <ul class="footer-links">
            <li><a href="#a-propos">{{ __('site.footer_link_about') }}</a></li>
            <li><a href="#services">{{ __('site.footer_link_services') }}</a></li>
            <li><a href="#methode">{{ __('site.footer_link_method') }}</a></li>
            <li><a href="#equipe">{{ __('site.footer_link_team') }}</a></li>
            <li><a href="#realisations">{{ __('site.footer_link_portfolio') }}</a></li>
            <li><a href="#faq">{{ __('site.footer_link_faq') }}</a></li>
          </ul>
        </nav>

        <!-- Services -->
        <nav aria-label="Services footer">
          <div class="footer-col-heading">{{ __('site.footer_services_heading') }}</div>
          <ul class="footer-links">
            <li><a href="#services">{{ __('site.footer_s_friendly') }}</a></li>
            <li><a href="#services">{{ __('site.footer_s_fifa') }}</a></li>
            <li><a href="#services">{{ __('site.footer_s_camp') }}</a></li>
            <li><a href="#services">{{ __('site.footer_s_logistics') }}</a></li>
            <li><a href="#services">{{ __('site.footer_s_contract') }}</a></li>
            <li><a href="#services">{{ __('site.footer_s_marketing') }}</a></li>
          </ul>
        </nav>

        <!-- Contact -->
        <address style="font-style: normal;">
          <div class="footer-col-heading">{{ __('site.footer_contact_heading') }}</div>
          <div class="footer-contact-item">
            <span class="icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <p>Rue Laval, Chicoutimi<br />QC G7J 1Y2, Canada</p>
          </div>
          <div class="footer-contact-item">
            <span class="icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l2.27-2.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <a href="tel:+14383996772">+1 (438) 399-6772</a>
          </div>
          <div class="footer-contact-item">
            <span class="icon" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </span>
            <a href="mailto:contact@sore-sports.com">contact@sore-sports.com</a>
          </div>
        </address>

      </div>

      <div class="footer-bottom">
        <p class="footer-copy">
          © 2025 <span>Sore Sports Management</span> — NEQ 2278700119 — {!! __('site.footer_copy_rights') !!}
        </p>
        <p class="footer-copy">
          {!! __('site.footer_built') !!} (<a href="tel:+212777346787" style="color: var(--orange); text-decoration: none;">+212 7 77 34 67 87</a>)
        </p>
      </div>

    </div>
  </footer>

  <!-- Scroll to Top Button -->
  <button id="scrollToTop" class="scroll-top-btn" aria-label="{{ __('site.scroll_top') }}">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
  </button>


  <!-- ============================================================
       JAVASCRIPT
       ============================================================ -->
  <script>
    // ---- Navbar : sticky + active link ----
    const navbar   = document.getElementById('navbar');
    const navLinks = document.querySelectorAll('.nav-links a');
    const sections = document.querySelectorAll('section[id]');

    window.addEventListener('scroll', () => {
      // Scrolled class
      if (navbar) {
        navbar.classList.toggle('scrolled', window.scrollY > 60);
      }

      // Active link
      let current = '';
      sections.forEach(section => {
        if (window.scrollY >= section.offsetTop - 130) {
          current = section.id;
        }
      });
      navLinks.forEach(link => {
        link.classList.toggle('active', link.getAttribute('href') === '#' + current);
      });

      // Show/Hide Scroll to Top
      const scrollTopBtn = document.getElementById('scrollToTop');
      if (scrollTopBtn) {
        if (window.scrollY > 500) {
          scrollTopBtn.classList.add('visible');
        } else {
          scrollTopBtn.classList.remove('visible');
        }
      }
    }, { passive: true });

    // Scroll to Top Click
    const scrollTopBtn = document.getElementById('scrollToTop');
    if (scrollTopBtn) {
      scrollTopBtn.addEventListener('click', () => {
        window.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
      });
    }


    // ---- Burger menu ----
    const burger     = document.getElementById('burgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if (burger && mobileMenu) {
      burger.addEventListener('click', () => {
        const isOpen = mobileMenu.classList.toggle('open');
        burger.classList.toggle('open', isOpen);
        burger.setAttribute('aria-expanded', isOpen);
      });

      mobileMenu.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => {
          mobileMenu.classList.remove('open');
          burger.classList.remove('open');
          burger.setAttribute('aria-expanded', false);
        });
      });
    }


    // ---- FAQ accordion ----
    document.querySelectorAll('.faq-question').forEach(btn => {
      btn.addEventListener('click', () => {
        const item   = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');

        // Fermer tous
        document.querySelectorAll('.faq-item').forEach(i => {
          i.classList.remove('open');
          i.querySelector('.faq-question').setAttribute('aria-expanded', false);
        });

        // Ouvrir si fermé
        if (!isOpen) {
          item.classList.add('open');
          btn.setAttribute('aria-expanded', true);
        }
      });
    });


    // ---- Portfolio tabs ----
    const tabBtns       = document.querySelectorAll('.tab-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    tabBtns.forEach(tab => {
      tab.addEventListener('click', () => {
        // Mise à jour tabs
        tabBtns.forEach(t => {
          t.classList.remove('active');
          t.setAttribute('aria-selected', false);
        });
        tab.classList.add('active');
        tab.setAttribute('aria-selected', true);

        // Filtrage
        const filter = tab.dataset.filter;
        portfolioItems.forEach(item => {
          const show = filter === 'all' || item.dataset.cat === filter;
          item.style.display = show ? 'block' : 'none';
        });
      });
    });


    // ---- Portfolio Lightbox ----
    const lightbox       = document.getElementById('portfolioLightbox');
    const lightboxImg    = document.getElementById('lightboxImg');
    const lightboxCat    = document.getElementById('lightboxCat');
    const lightboxTitle  = document.getElementById('lightboxTitle');
    const lightboxClose  = lightbox.querySelector('.lightbox-close');
    const lightboxOverlay = lightbox.querySelector('.lightbox-overlay');

    portfolioItems.forEach(item => {
      item.addEventListener('click', () => {
        const img = item.querySelector('img');
        const cat = item.querySelector('.portfolio-cat').textContent;
        const title = item.querySelector('.portfolio-title').textContent;

        lightboxImg.src = img.src;
        lightboxCat.textContent = cat;
        lightboxTitle.textContent = title;
        
        lightbox.classList.add('open');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden'; // Bloquer scroll
      });
    });

    const closeLightbox = () => {
      lightbox.classList.remove('open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = ''; // Restaurer scroll
    };

    lightboxClose.addEventListener('click', closeLightbox);
    lightboxOverlay.addEventListener('click', closeLightbox);
    
    // Fermer avec Echap
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && lightbox.classList.contains('open')) {
        closeLightbox();
      }
    });


    // ---- Scroll reveal (IntersectionObserver) ----
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });

    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));


    // ---- Contact form: scroll to success/error + button feedback ----
    @if(session('contact_success') || session('contact_error') || $errors->any())
    setTimeout(() => {
      const alert = document.getElementById('contact-alert') || document.querySelector('.form-alert');
      if (alert) {
        alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
      } else {
        const section = document.getElementById('contact');
        if (section) section.scrollIntoView({ behavior: 'smooth' });
      }
    }, 200);
    @endif

    // Submit button loading state
    const contactForm = document.getElementById('contactForm');
    const submitBtn   = document.getElementById('contactSubmitBtn');
    if (contactForm && submitBtn) {
      contactForm.addEventListener('submit', () => {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.7';
        submitBtn.innerHTML = `
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation:spin 1s linear infinite">
            <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
          </svg>
          {{ app()->getLocale() === 'fr' ? 'Envoi en cours...' : 'Sending...' }}
        `;
      });
    }

  </script>

  <!-- Floating Language Switcher -->
  <div class="lang-float" id="langFloat" role="navigation" aria-label="{{ app()->getLocale() === 'fr' ? 'Changer de langue' : 'Change language' }}">
    <a href="{{ route('lang.switch', app()->getLocale() === 'fr' ? 'en' : 'fr') }}"
       class="lang-float-btn"
       title="{{ app()->getLocale() === 'fr' ? 'Switch to English' : 'Passer en Français' }}">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10"/><path d="M2 12h20"/>
        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
      </svg>
      <span>{{ __('site.lang_switch') }}</span>
    </a>
  </div>

  <style>
    /* ---- Floating Language Button ---- */
    .lang-float {
      position: fixed;
      bottom: 90px;
      right: 24px;
      z-index: 999;
    }
    .lang-float-btn {
      display: flex;
      align-items: center;
      gap: 6px;
      background: rgba(13,27,46,0.92);
      border: 1px solid var(--orange, #F58220);
      color: var(--orange, #F58220);
      padding: 8px 14px;
      border-radius: 30px;
      font-size: 0.73rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-decoration: none;
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      transition: all 0.25s ease;
    }
    .lang-float-btn:hover {
      background: var(--orange, #F58220);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(245,130,32,0.35);
    }

    /* ---- Form alerts ---- */
    .form-alert {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 16px 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 0.9rem;
      line-height: 1.6;
      animation: slideDown 0.4s ease;
    }
    .form-alert--success {
      background: rgba(34, 197, 94, 0.12);
      border: 1px solid rgba(34, 197, 94, 0.35);
      color: #22c55e;
    }
    .form-alert--error {
      background: rgba(239, 68, 68, 0.12);
      border: 1px solid rgba(239, 68, 68, 0.35);
      color: #ef4444;
    }
    .form-alert strong { display: block; margin-bottom: 2px; }
    .form-alert svg { flex-shrink: 0; margin-top: 2px; }

    /* ---- Input error state ---- */
    .input-error {
      border-color: #ef4444 !important;
      box-shadow: 0 0 0 2px rgba(239,68,68,0.15) !important;
    }

    @keyframes slideDown {
      from { opacity:0; transform:translateY(-10px); }
      to   { opacity:1; transform:translateY(0); }
    }
    @keyframes spin {
      from { transform: rotate(0deg); }
      to   { transform: rotate(360deg); }
    }

    /* ---- Mobile responsive fixes ---- */
    @media (max-width: 480px) {
      .lang-float { bottom: 80px; right: 16px; }
      .lang-float-btn { padding: 7px 12px; font-size: 0.68rem; }
      .scroll-top-btn { bottom: 16px; right: 16px; width: 42px; height: 42px; }
      .hero-title { font-size: clamp(2rem, 8vw, 3.5rem); }
      .hero-stat-num { font-size: 1.5rem; }
      .form-row { flex-direction: column; }
      .services-grid { grid-template-columns: 1fr; }
      .faq-layout { flex-direction: column; }
      .contact-layout { flex-direction: column; }
      .footer-grid { grid-template-columns: 1fr; gap: 32px; }
      .nav-links .lang-switch { display: none; }
    }
  </style>

</body>
</html>
