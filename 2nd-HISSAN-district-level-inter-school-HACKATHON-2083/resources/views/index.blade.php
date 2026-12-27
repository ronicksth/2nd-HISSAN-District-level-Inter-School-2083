<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#071a30">
  <meta name="description" content="SmartSewa — a citizen-first digital Nepal platform concept for connected communities, public information and civic participation.">
  <title>SmartSewa | Digital Nepal. Smart Future.</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

  <style>
    :root {
      color-scheme: dark;
      --bg:#071522; --bg-soft:#0a2033; --surface:#0e2940; --surface-2:#123650;
      --text:#f4f8fc; --muted:#a7bacb; --line:rgba(159,197,225,.16);
      --cyan:#43e3d0; --blue:#63a9ff; --red:#ed5263; --gold:#ffd27a;
      --success:#5be0a0; --shadow:0 24px 70px rgba(0,0,0,.25);
      --radius:22px; --max:1200px;
    }
    body.light {
      color-scheme:light;
      --bg:#f3f7fb; --bg-soft:#eaf1f7; --surface:#fff; --surface-2:#edf5fa;
      --text:#10263a; --muted:#587087; --line:rgba(29,72,105,.15);
      --cyan:#087f78; --blue:#176fc1; --red:#c92f46; --gold:#a96b00;
      --success:#087d50; --shadow:0 20px 55px rgba(28,62,90,.10);
    }
    *{box-sizing:border-box}
    html{scroll-behavior:smooth;scroll-padding-top:92px}
    body{margin:0;background:var(--bg);color:var(--text);font-family:"DM Sans",sans-serif;line-height:1.6;transition:background .25s,color .25s}
    a{color:inherit;text-decoration:none}
    button,input,select,textarea{font:inherit}
    button{cursor:pointer}
    img{max-width:100%;display:block}
    .container{width:min(var(--max),92%);margin-inline:auto}
    .muted{color:var(--muted)}
    .eyebrow{font-size:.73rem;letter-spacing:.18em;text-transform:uppercase;color:var(--cyan);font-weight:800}
    .section{padding:76px 0}
    .section-head{display:flex;justify-content:space-between;align-items:end;gap:24px;margin-bottom:26px}
    .section-head h2{font:800 clamp(1.7rem,3vw,2.4rem)/1.15 Manrope,sans-serif;margin:8px 0}
    .section-head p{margin:0;color:var(--muted);max-width:620px}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:12px 18px;border:1px solid transparent;border-radius:999px;background:var(--cyan);color:#04252b;font-weight:800;transition:transform .2s,box-shadow .2s,background .2s}
    .btn:hover{transform:translateY(-2px);box-shadow:0 10px 28px color-mix(in srgb,var(--cyan) 25%,transparent)}
    .btn.secondary{background:transparent;color:var(--text);border-color:var(--line)}
    .btn.secondary:hover{border-color:var(--cyan);color:var(--cyan);box-shadow:none}
    .btn.small{padding:9px 13px;font-size:.85rem}
    .icon-btn{width:42px;height:42px;border:1px solid var(--line);border-radius:13px;background:var(--surface);color:var(--text);font-size:1.05rem}
    .icon-btn:hover{border-color:var(--cyan)}
    .card{background:linear-gradient(145deg,var(--surface),var(--bg-soft));border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow)}
    :focus-visible{outline:3px solid var(--gold);outline-offset:3px}
    .skip-link{position:absolute;left:-999px;top:8px;background:var(--cyan);color:#04252b;padding:10px 14px;border-radius:8px;z-index:5000}
    .skip-link:focus{left:8px}

    /* Header */
    .site-header{position:sticky;top:0;z-index:1100;background:color-mix(in srgb,var(--bg) 88%,transparent);backdrop-filter:blur(18px);border-bottom:1px solid var(--line)}
    .nav{height:76px;display:flex;align-items:center;justify-content:space-between;gap:22px}
    .brand{display:flex;align-items:center;gap:11px;font:800 1.15rem Manrope,sans-serif;letter-spacing:-.04em}
    .brand-mark{width:42px;height:42px;border-radius:14px;display:grid;place-items:center;background:linear-gradient(145deg,var(--cyan),var(--blue));color:#052334;font-size:1.2rem;box-shadow:0 8px 25px rgba(67,227,208,.18)}
    .brand small{display:block;font:600 .62rem "DM Sans",sans-serif;letter-spacing:.08em;color:var(--muted);text-transform:uppercase}
    .nav-links{display:flex;align-items:center;gap:23px;font-size:.88rem;font-weight:700;color:var(--muted)}
    .nav-links a:hover,.nav-links a.active{color:var(--cyan)}
    .nav-actions{display:flex;align-items:center;gap:10px}
    .menu-toggle{display:none}

    /* Hero */
    .hero{position:relative;min-height:660px;display:flex;align-items:center;overflow:hidden;background:
      linear-gradient(90deg,rgba(3,17,30,.96) 0%,rgba(3,17,30,.78) 48%,rgba(3,17,30,.24) 100%),
      url("https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=2000&q=85") center/cover}
    .hero:after{content:"";position:absolute;inset:auto -10% -65% 35%;height:90%;background:radial-gradient(ellipse,rgba(67,227,208,.16),transparent 65%);pointer-events:none}
    .hero-content{position:relative;z-index:1;max-width:720px;padding:100px 0 150px}
    .hero h1{font:800 clamp(3.6rem,8vw,6.8rem)/.98 Manrope,sans-serif;letter-spacing:-.075em;margin:20px 0 14px}
    .hero h1 span{color:var(--cyan)}
    .hero h2{font:700 clamp(1.3rem,2.8vw,2rem) Manrope,sans-serif;margin:0}
    .hero h2 span{color:var(--gold)}
    .hero p{max-width:580px;color:#d3e1ed;font-size:1.04rem;line-height:1.85;margin:18px 0 28px}
    .hero-actions{display:flex;flex-wrap:wrap;gap:12px}
    .hero .secondary{color:#fff;border-color:rgba(255,255,255,.35)}
    .hero-aside{position:absolute;z-index:2;right:max(4%,calc((100vw - var(--max))/2));bottom:36px;width:min(370px,38%);padding:22px;background:rgba(5,28,48,.82);border:1px solid rgba(145,211,236,.28);border-radius:20px;backdrop-filter:blur(16px)}
    .hero-aside strong{font:800 1rem Manrope,sans-serif}
    .stat-row{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:17px}
    .stat strong{display:block;color:var(--cyan);font:800 1.6rem Manrope,sans-serif}
    .stat span{font-size:.72rem;color:#c1d1df}

    /* Map */
    .map-card{overflow:hidden}
    .map-top{padding:22px;display:flex;justify-content:space-between;align-items:center;gap:18px;flex-wrap:wrap}
    .map-top h3{font:800 1.2rem Manrope,sans-serif;margin:0}
    .live-label{display:inline-flex;align-items:center;gap:8px;color:var(--success);font-size:.75rem;font-weight:800}
    .live-dot{width:8px;height:8px;border-radius:50%;background:var(--success);box-shadow:0 0 0 5px color-mix(in srgb,var(--success) 14%,transparent)}
    .map-controls{display:flex;gap:8px;flex-wrap:wrap}
    .map-control{border:1px solid var(--line);border-radius:11px;padding:9px 12px;background:var(--surface-2);color:var(--text);font-size:.8rem;font-weight:700}
    .map-control:hover{border-color:var(--cyan);color:var(--cyan)}
    #nepalMap{height:500px;width:100%;background:#dce8ed}
    .map-legend{padding:14px 20px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;border-top:1px solid var(--line);font-size:.75rem;color:var(--muted)}
    .map-legend strong{color:var(--cyan)}
    .map-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;padding:16px 20px}
    .map-stat{padding:14px;border-radius:14px;background:var(--surface-2)}
    .map-stat strong{display:block;font:800 1.3rem Manrope,sans-serif;color:var(--cyan)}
    .map-stat span{font-size:.74rem;color:var(--muted)}
    .map-note{font-size:.76rem;color:var(--muted);padding:0 20px 18px}

    /* Services */
    .service-tools{display:flex;gap:10px;margin-bottom:18px}
    .field{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:var(--bg-soft);color:var(--text)}
    .field::placeholder{color:var(--muted)}
    .service-tools input{flex:1;min-width:0}
    .service-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
    .service{min-height:174px;padding:20px 15px;border-radius:17px;background:var(--surface-2);border:1px solid var(--line);transition:.22s;display:flex;flex-direction:column;align-items:flex-start}
    .service:hover{transform:translateY(-5px);border-color:var(--cyan);box-shadow:0 15px 32px rgba(0,0,0,.13)}
    .service-icon{width:46px;height:46px;display:grid;place-items:center;border-radius:14px;background:color-mix(in srgb,var(--cyan) 12%,transparent);font-size:1.4rem;margin-bottom:14px}
    .service h3{font:800 .94rem Manrope,sans-serif;margin:0 0 6px}
    .service p{font-size:.78rem;color:var(--muted);margin:0;line-height:1.5}
    .service[hidden]{display:none}
    .service-count{font-size:.76rem;color:var(--muted);margin:15px 0 0}

    /* Innovation */
    .innovation-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
    .innovation{min-height:230px;position:relative;overflow:hidden;border-radius:18px;border:1px solid var(--line);background:#102c42}
    .innovation img{width:100%;height:230px;object-fit:cover;opacity:.75;transition:transform .5s}
    .innovation:hover img{transform:scale(1.07)}
    .innovation:after{content:"";position:absolute;inset:25% 0 0;background:linear-gradient(transparent,rgba(2,16,29,.95))}
    .innovation span{position:absolute;z-index:1;bottom:17px;left:17px;right:12px;font:800 1rem Manrope,sans-serif;color:#fff}

    /* Citizen / impact */
    .citizen-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:16px}
    .citizen-panel{padding:28px}
    .citizen-panel h3{font:800 1.35rem Manrope,sans-serif;margin:0 0 10px}
    .check-list{list-style:none;padding:0;margin:22px 0;display:grid;gap:13px}
    .check-list li{display:flex;align-items:center;gap:11px;color:var(--muted);font-size:.9rem}
    .check{width:23px;height:23px;display:grid;place-items:center;flex:none;border-radius:50%;background:color-mix(in srgb,var(--cyan) 18%,transparent);color:var(--cyan);font-weight:900}
    .impact-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:22px}
    .impact{padding:18px;border:1px solid var(--line);border-radius:15px;background:var(--surface-2)}
    .impact strong{display:block;font:800 1.55rem Manrope,sans-serif;color:var(--cyan)}
    .impact span{font-size:.75rem;color:var(--muted)}

    /* CTA / footer */
    .cta{padding:38px;border-radius:24px;background:linear-gradient(115deg,#0b4960,#103b63 65%,#17375b);display:flex;align-items:center;justify-content:space-between;gap:24px;overflow:hidden}
    .cta h2{font:800 clamp(1.5rem,3vw,2.2rem) Manrope,sans-serif;margin:0 0 8px;color:#fff}
    .cta p{color:#d3e5f0;margin:0}
    .cta .btn{background:#fff;color:#083149}
    footer{margin-top:75px;border-top:1px solid var(--line);background:var(--bg-soft);padding:34px 0}
    .footer-row{display:flex;justify-content:space-between;align-items:center;gap:22px;flex-wrap:wrap}
    .footer-links{display:flex;gap:17px;flex-wrap:wrap;color:var(--muted);font-size:.8rem}
    .footer-links a:hover{color:var(--cyan)}
    .footer-copy{font-size:.75rem;color:var(--muted)}

    /* Modal, toast */
    .modal{display:none;position:fixed;inset:0;z-index:3000;background:rgba(0,0,0,.72);padding:18px;align-items:center;justify-content:center}
    .modal.open{display:flex}
    .modal-box{width:min(540px,100%);max-height:90vh;overflow:auto;background:var(--surface);border:1px solid var(--line);border-radius:22px;padding:25px;box-shadow:var(--shadow)}
    .modal-head{display:flex;justify-content:space-between;align-items:start;gap:12px}
    .modal-head h2{font:800 1.35rem Manrope,sans-serif;margin:0}
    .modal-box label{display:block;font-size:.82rem;font-weight:700;margin:13px 0 6px}
    .modal-box textarea{min-height:110px;resize:vertical}
    .modal-box .btn{margin-top:17px}
    .close-btn{border:0;background:transparent;color:var(--muted);font-size:1.7rem;line-height:1}
    .privacy-note{font-size:.72rem;color:var(--muted);margin:12px 0 0}
    .report-item{padding:14px 0;border-bottom:1px solid var(--line);font-size:.82rem;overflow-wrap:anywhere}
    .report-item:last-child{border:0}
    .report-meta{color:var(--muted);font-size:.72rem}
    .status-pill{display:inline-block;padding:3px 8px;border-radius:999px;background:color-mix(in srgb,var(--gold) 15%,transparent);color:var(--gold);font-size:.68rem;font-weight:800}
    .toast{position:fixed;z-index:5000;bottom:22px;left:50%;transform:translate(-50%,20px);opacity:0;pointer-events:none;background:#087f78;color:#fff;padding:12px 18px;border-radius:12px;box-shadow:var(--shadow);transition:.25s;max-width:min(92vw,520px);font-size:.85rem}
    .toast.show{opacity:1;transform:translate(-50%,0)}
    .empty-state{padding:22px;text-align:center;color:var(--muted);font-size:.85rem}

    @media(max-width:1000px){
      .nav-links{display:none;position:absolute;top:76px;left:0;right:0;padding:20px 4%;background:var(--bg);border-bottom:1px solid var(--line);flex-direction:column;align-items:flex-start;gap:17px}
      .nav-links.open{display:flex}
      .menu-toggle{display:inline-grid;place-items:center}
      .service-grid{grid-template-columns:repeat(3,1fr)}
      .hero-aside{width:320px}
    }
    @media(max-width:700px){
      .section{padding:55px 0}
      .hero{min-height:700px;background-position:58% center}
      .hero-content{padding:75px 0 250px}
      .hero-aside{left:4%;right:4%;bottom:20px;width:auto}
      .section-head{display:block}
      .section-head .btn{margin-top:15px}
      #nepalMap{height:420px}
      .map-stats{grid-template-columns:repeat(2,1fr)}
      .service-grid{grid-template-columns:repeat(2,1fr)}
      .innovation-grid{grid-template-columns:repeat(2,1fr)}
      .innovation,.innovation img{height:175px;min-height:175px}
      .citizen-grid{grid-template-columns:1fr}
      .cta{padding:27px;display:block}
      .cta .btn{margin-top:20px}
      .nav-actions>.btn{display:none}
    }
    @media(max-width:430px){
      .brand{font-size:1rem}
      .brand-mark{width:38px;height:38px}
      .hero h1{font-size:3.55rem}
      .service-tools{flex-direction:column}
      .map-top{padding:17px}
      .map-controls{width:100%}
      .map-control{flex:1}
      .innovation-grid{gap:9px}
      .citizen-panel{padding:21px}
      .footer-row{align-items:flex-start;flex-direction:column}
    }
    @media(prefers-reduced-motion:reduce){
      *,*::before,*::after{scroll-behavior:auto!important;transition:none!important;animation:none!important}
    }
  </style>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <nav class="container nav" aria-label="Main navigation">
      <a class="brand" href="#home" aria-label="SmartSewa home">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span>SmartSewa<small>Digital Nepal · Smart Future</small></span>
      </a>
      <div class="nav-links" id="navLinks">
        <a href="#home">Home</a><a href="#mapSection">Live Map</a><a href="#services">Services</a>
        <a href="#innovation">Innovation</a><a href="#citizen">Citizen Portal</a><a href="#about">About</a>
      </div>
      <div class="nav-actions">
        <button class="icon-btn" id="themeBtn" type="button" aria-label="Switch colour theme" title="Switch theme">☀</button>
        <button class="btn small" type="button" data-open-report>Get involved <span aria-hidden="true">↗</span></button>
        <button class="icon-btn menu-toggle" id="menuToggle" type="button" aria-label="Open navigation" aria-expanded="false">☰</button>
      </div>
    </nav>
  </header>

  <main id="main">
    <section class="hero" id="home">
      <div class="container">
        <div class="hero-content">
          <div class="eyebrow">A connected Nepal starts here</div>
          <h1>Smart<span>Sewa</span></h1>
          <h2>Digital Nepal. <span>Smart Future.</span></h2>
          <p>Discover a smarter Nepal with connected communities, accessible public information and citizens who help shape better local services. Technology for people. Progress for everyone.</p>
          <div class="hero-actions">
            <a class="btn" href="#mapSection">Explore Nepal map <span aria-hidden="true">→</span></a>
            <a class="btn secondary" href="#services">Explore services</a>
          </div>
        </div>
      </div>
      <aside class="hero-aside" aria-label="Nepal administrative overview">
        <strong>🇳🇵 Nepal at a glance</strong>
        <div class="stat-row">
          <div class="stat"><strong>7</strong><span>Provinces</span></div>
          <div class="stat"><strong>77</strong><span>Districts</span></div>
          <div class="stat"><strong>753</strong><span>Local levels</span></div>
        </div>
      </aside>
    </section>

    <section class="section container" id="mapSection">
      <div class="section-head">
        <div><div class="eyebrow">Explore places</div><h2>🇳🇵 Nepal, on the map</h2><p>Explore selected cities, switch map layers and optionally view your current location. Location access is only requested when you choose it.</p></div>
        <span class="live-label"><span class="live-dot"></span> MAP TILES CONNECTED</span>
      </div>
      <div class="card map-card">
        <div class="map-top">
          <div><h3>Interactive Nepal map</h3><div class="muted" style="font-size:.78rem">Select a marker to explore a city.</div></div>
          <div class="map-controls">
            <button class="map-control" id="locateBtn" type="button">📍 My location</button>
            <button class="map-control" id="nepalBtn" type="button">🇳🇵 Full Nepal</button>
            <button class="map-control" id="layerBtn" type="button">🛰 Satellite</button>
          </div>
        </div>
        <div id="nepalMap" role="application" aria-label="Interactive map of Nepal"></div>
        <div class="map-legend">
          <span><strong>●</strong> Selected city locations</span>
          <span><strong>●</strong> Your location (only if permitted)</span>
          <span>Map data © OpenStreetMap contributors</span>
        </div>
        <div class="map-stats">
          <div class="map-stat"><strong>7</strong><span>Provinces</span></div>
          <div class="map-stat"><strong>77</strong><span>Districts</span></div>
          <div class="map-stat"><strong>753</strong><span>Local levels</span></div>
          <div class="map-stat"><strong id="locationStatus">Ready</strong><span>Location status</span></div>
        </div>
        <div class="map-note">This map displays selected city markers, not official administrative boundaries or a live government data feed.</div>
      </div>
    </section>

    <section class="section container" id="services">
      <div class="section-head"><div><div class="eyebrow">One place to start</div><h2>Public service directory</h2><p>Browse common public-service topics. This demonstration provides information categories; it does not submit official government applications.</p></div></div>
      <div class="card" style="padding:22px">
        <div class="service-tools">
          <input class="field" id="serviceSearch" type="search" placeholder="Search services..." aria-label="Search services">
          <select class="field" id="serviceCategory" aria-label="Filter services by category" style="max-width:210px">
            <option value="all">All categories</option><option value="identity">Identity</option><option value="finance">Finance</option><option value="citizen">Citizen</option><option value="support">Support</option>
          </select>
        </div>
        <div class="service-grid" id="serviceGrid">
          <a class="service" data-category="identity" href="#citizen"><span class="service-icon">🪪</span><h3>Digital identity</h3><p>Identity and registration information.</p></a>
          <a class="service" data-category="finance" href="#citizen"><span class="service-icon">💰</span><h3>Public finance</h3><p>Public budgeting and finance information.</p></a>
          <a class="service" data-category="citizen" href="#citizen"><span class="service-icon">🌐</span><h3>Citizen portal</h3><p>Find starting points for public services.</p></a>
          <a class="service" data-category="support" href="#citizen"><span class="service-icon">🤝</span><h3>Digital support</h3><p>Help and guidance for using services.</p></a>
          <a class="service" data-category="citizen" href="#citizen"><span class="service-icon">📄</span><h3>Online applications</h3><p>Application guidance and information.</p></a>
          <a class="service" data-category="finance" href="#citizen"><span class="service-icon">🧾</span><h3>Tax information</h3><p>Tax-related information and resources.</p></a>
          <a class="service" data-category="citizen" href="#citizen"><span class="service-icon">🏥</span><h3>Health services</h3><p>Public health information and access.</p></a>
          <a class="service" data-category="citizen" href="#citizen"><span class="service-icon">🎓</span><h3>Education services</h3><p>Education resources and information.</p></a>
          <a class="service" data-category="support" href="#citizen"><span class="service-icon">📢</span><h3>Public feedback</h3><p>Share ideas to improve your community.</p></a>
          <a class="service" data-category="support" href="#citizen"><span class="service-icon">🚧</span><h3>Issue reporting</h3><p>Record a local concern in this demo.</p></a>
        </div>
        <p class="service-count" id="serviceCount" aria-live="polite">10 services shown</p>
      </div>
    </section>

    <section class="section container" id="innovation">
      <div class="section-head"><div><div class="eyebrow">Ideas for tomorrow</div><h2>Smart city innovation</h2><p>Practical technology themes for cleaner, safer and more connected communities.</p></div></div>
      <div class="innovation-grid">
        <article class="innovation"><img loading="lazy" src="https://images.unsplash.com/photo-1519608487953-e999c86e7455?auto=format&fit=crop&w=700&q=80" alt="Urban transport at night"><span>Smart transportation</span></article>
        <article class="innovation"><img loading="lazy" src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15a?auto=format&fit=crop&w=700&q=80" alt="Recycling and waste management"><span>Smart waste management</span></article>
        <article class="innovation"><img loading="lazy" src="https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=700&q=80" alt="Solar panels for renewable energy"><span>Renewable energy</span></article>
        <article class="innovation"><img loading="lazy" src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80" alt="Digital electronic infrastructure"><span>Digital infrastructure</span></article>
      </div>
    </section>

    <section class="section container" id="citizen">
      <div class="section-head"><div><div class="eyebrow">Your voice matters</div><h2>Citizen participation</h2><p>Share local suggestions and keep a record of reports submitted from this browser.</p></div></div>
      <div class="citizen-grid">
        <article class="card citizen-panel">
          <h3>Make your community better</h3>
          <p class="muted">Use the demo report form to record a community issue or suggestion locally.</p>
          <ul class="check-list">
            <li><span class="check">✓</span> Report community issues</li>
            <li><span class="check">✓</span> Share ideas and suggestions</li>
            <li><span class="check">✓</span> Review reports saved on this device</li>
            <li><span class="check">✓</span> Explore digital governance concepts</li>
          </ul>
          <button class="btn" type="button" data-open-report>Submit a report <span aria-hidden="true">→</span></button>
          <button class="btn secondary" style="margin-left:7px" type="button" id="myReportsBtn">My reports</button>
        </article>
        <article class="card citizen-panel">
          <h3>SmartSewa vision</h3>
          <p class="muted">A long-term vision for a digitally empowered Nepal — these are aspirations, not measured performance figures.</p>
          <div class="impact-grid">
            <div class="impact"><strong>24/7</strong><span>Digital access goal</span></div>
            <div class="impact"><strong>100%</strong><span>Transparency vision</span></div>
            <div class="impact"><strong>7</strong><span>Provinces</span></div>
            <div class="impact"><strong>1</strong><span>Connected Nepal</span></div>
          </div>
        </article>
      </div>
    </section>

    <section class="container" id="about">
      <div class="cta">
        <div><div class="eyebrow" style="color:#8af4e8">Together, we move forward</div><h2>Let's build a smarter Nepal.</h2><p>Digital services. Connected communities. A brighter future.</p></div>
        <button class="btn" type="button" data-open-report>Get involved <span aria-hidden="true">↗</span></button>
      </div>
    </section>
  </main>

  <footer>
    <div class="container footer-row">
      <a class="brand" href="#home"><span class="brand-mark">S</span><span>SmartSewa<small>Digital Nepal · Smart Future</small></span></a>
      <div class="footer-links"><a href="#home">Home</a><a href="#mapSection">Map</a><a href="#services">Services</a><a href="#innovation">Innovation</a><a href="#citizen">Citizen portal</a></div>
      <div class="footer-copy">© <span id="year"></span> SmartSewa · Demonstration platform</div>
    </div>
  </footer>

  <!-- Report form -->
  <div class="modal" id="reportModal" role="dialog" aria-modal="true" aria-labelledby="reportTitle">
    <div class="modal-box">
      <div class="modal-head"><div><h2 id="reportTitle">Submit a community report</h2><p class="muted" style="margin:5px 0 0;font-size:.8rem">Share an issue or suggestion.</p></div><button class="close-btn" type="button" data-close-modal="reportModal" aria-label="Close dialog">×</button></div>
      <form id="reportForm">
        <label for="reportName">Your name</label><input class="field" id="reportName" name="name" maxlength="80" autocomplete="name" required placeholder="Enter your name">
        <label for="reportLocation">Location</label><input class="field" id="reportLocation" name="location" maxlength="120" required placeholder="City, district or local level">
        <label for="reportCategory">Category</label>
        <select class="field" id="reportCategory" name="category" required>
          <option value="">Choose a category</option><option>Road and transport</option><option>Waste management</option><option>Water and sanitation</option><option>Electricity</option><option>Public services</option><option>Other</option>
        </select>
        <label for="reportDetails">Description</label><textarea class="field" id="reportDetails" name="details" maxlength="1000" required placeholder="Describe the issue or suggestion..."></textarea>
        <button class="btn" type="submit">Save report <span aria-hidden="true">→</span></button>
        <p class="privacy-note">Demo only: reports are stored in this browser's local storage. They are not sent to a government office or server.</p>
      </form>
    </div>
  </div>

  <!-- Reports list -->
  <div class="modal" id="reportsModal" role="dialog" aria-modal="true" aria-labelledby="reportsTitle">
    <div class="modal-box">
      <div class="modal-head"><div><h2 id="reportsTitle">My submitted reports</h2><p class="muted" style="margin:5px 0 0;font-size:.8rem">Saved on this device only.</p></div><button class="close-btn" type="button" data-close-modal="reportsModal" aria-label="Close dialog">×</button></div>
      <div id="reportList"></div>
      <button class="btn secondary small" id="clearReportsBtn" type="button" style="margin-top:12px">Clear all local reports</button>
    </div>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    "use strict";

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
    const STORAGE_KEY = "smartsewa.reports.v2";
    let toastTimer;
    let lastFocusedElement = null;

    function showToast(message) {
      const toast = $("#toast");
      toast.textContent = message;
      toast.classList.add("show");
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.remove("show"), 3200);
    }

    // Mobile navigation
    const navLinks = $("#navLinks");
    const menuToggle = $("#menuToggle");
    menuToggle.addEventListener("click", () => {
      const open = navLinks.classList.toggle("open");
      menuToggle.setAttribute("aria-expanded", String(open));
      menuToggle.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
      menuToggle.textContent = open ? "×" : "☰";
    });
    $$("#navLinks a").forEach(link => link.addEventListener("click", () => {
      navLinks.classList.remove("open");
      menuToggle.setAttribute("aria-expanded", "false");
      menuToggle.textContent = "☰";
    }));

    // Theme preference
    const themeBtn = $("#themeBtn");
    function setTheme(theme) {
      document.body.classList.toggle("light", theme === "light");
      themeBtn.textContent = theme === "light" ? "☾" : "☀";
      themeBtn.setAttribute("aria-label", theme === "light" ? "Switch to dark theme" : "Switch to light theme");
      try { localStorage.setItem("smartsewa.theme", theme); } catch (_) {}
    }
    let savedTheme = null;
    try { savedTheme = localStorage.getItem("smartsewa.theme"); } catch (_) {}
    setTheme(savedTheme === "light" ? "light" : "dark");
    themeBtn.addEventListener("click", () => setTheme(document.body.classList.contains("light") ? "dark" : "light"));

    // Service search and category filter
    function filterServices() {
      const query = $("#serviceSearch").value.trim().toLocaleLowerCase();
      const category = $("#serviceCategory").value;
      let visible = 0;
      $$(".service").forEach(card => {
        const matchesQuery = card.textContent.toLocaleLowerCase().includes(query);
        const matchesCategory = category === "all" || card.dataset.category === category;
        card.hidden = !(matchesQuery && matchesCategory);
        if (!card.hidden) visible++;
      });
      $("#serviceCount").textContent = `${visible} ${visible === 1 ? "service" : "services"} shown`;
    }
    $("#serviceSearch").addEventListener("input", filterServices);
    $("#serviceCategory").addEventListener("change", filterServices);
    filterServices();

    // Map setup and selected city markers
    const nepalBounds = [[26.3, 80.0], [30.5, 88.3]];
    const cities = [
      {name:"Kathmandu",province:"Bagmati",lat:27.7172,lng:85.3240},
      {name:"Pokhara",province:"Gandaki",lat:28.2096,lng:83.9856},
      {name:"Butwal",province:"Lumbini",lat:27.7000,lng:83.4480},
      {name:"Biratnagar",province:"Koshi",lat:26.4525,lng:87.2718},
      {name:"Dharan",province:"Koshi",lat:26.8125,lng:87.2836},
      {name:"Janakpur",province:"Madhesh",lat:26.7288,lng:85.9263},
      {name:"Nepalgunj",province:"Lumbini",lat:28.0500,lng:81.6167},
      {name:"Dhangadhi",province:"Sudurpashchim",lat:28.6950,lng:80.5930},
      {name:"Hetauda",province:"Bagmati",lat:27.4280,lng:85.0322},
      {name:"Ghorahi",province:"Lumbini",lat:28.0340,lng:82.4870},
      {name:"Tulsipur",province:"Lumbini",lat:28.1300,lng:82.3000},
      {name:"Birgunj",province:"Madhesh",lat:27.0104,lng:84.8774},
      {name:"Ilam",province:"Koshi",lat:26.9094,lng:87.9282},
      {name:"Lalitpur",province:"Bagmati",lat:27.6588,lng:85.3247},
      {name:"Bhaktapur",province:"Bagmati",lat:27.6710,lng:85.4298}
    ];

    let map = null;
    let userMarker = null;
    let accuracyCircle = null;
    let satelliteEnabled = false;
    let streetLayer = null;
    let satelliteLayer = null;

    function initMap() {
      const status = $("#locationStatus");
      if (!window.L) {
        status.textContent = "Map unavailable";
        $("#nepalMap").innerHTML = '<div class="empty-state">The map library could not load. Check your internet connection and refresh.</div>';
        return;
      }
      map = L.map("nepalMap", {zoomControl:true, scrollWheelZoom:false}).fitBounds(nepalBounds);
      streetLayer = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom:19,
        attribution:'&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
      }).addTo(map);
      satelliteLayer = L.tileLayer("https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}", {
        maxZoom:18, attribution:"Tiles &copy; Esri"
      });

      const markers = L.featureGroup();
      cities.forEach(city => {
        const marker = L.marker([city.lat, city.lng]);
        marker.bindPopup(`<strong>${escapeHTML(city.name)}</strong><br><span>${escapeHTML(city.province)} Province</span>`);
        marker.addTo(markers);
      });
      markers.addTo(map);
      $("#nepalBtn").addEventListener("click", () => map.flyToBounds(nepalBounds, {duration:1.1}));
      $("#layerBtn").addEventListener("click", () => {
        if (satelliteEnabled) {
          map.removeLayer(satelliteLayer); streetLayer.addTo(map);
          $("#layerBtn").textContent = "🛰 Satellite";
        } else {
          map.removeLayer(streetLayer); satelliteLayer.addTo(map);
          $("#layerBtn").textContent = "🗺 Street map";
        }
        satelliteEnabled = !satelliteEnabled;
      });
      $("#locateBtn").addEventListener("click", locateUser);
      setTimeout(() => map.invalidateSize(), 150);
    }

    function locateUser() {
      const status = $("#locationStatus");
      if (!navigator.geolocation) {
        status.textContent = "Unavailable";
        showToast("Location is not supported by this browser.");
        return;
      }
      status.textContent = "Locating…";
      $("#locateBtn").disabled = true;
      navigator.geolocation.getCurrentPosition(position => {
        const {latitude, longitude, accuracy} = position.coords;
        if (userMarker) map.removeLayer(userMarker);
        if (accuracyCircle) map.removeLayer(accuracyCircle);
        userMarker = L.marker([latitude, longitude]).addTo(map).bindPopup("Your device location").openPopup();
        accuracyCircle = L.circle([latitude, longitude], {
          radius:accuracy, color:"#168bff", fillColor:"#168bff", fillOpacity:.12
        }).addTo(map);
        map.flyTo([latitude, longitude], 14);
        status.textContent = "Located";
        $("#locateBtn").disabled = false;
        showToast("Your location is shown on the map.");
      }, error => {
        status.textContent = "Unavailable";
        $("#locateBtn").disabled = false;
        const messages = {
          1:"Location permission was denied.",
          2:"Your location could not be determined.",
          3:"The location request timed out."
        };
        showToast(messages[error.code] || "Unable to access your location.");
      }, {enableHighAccuracy:true, timeout:15000, maximumAge:30000});
    }
    initMap();

    // Dialog handling
    function openModal(id) {
      lastFocusedElement = document.activeElement;
      const modal = document.getElementById(id);
      modal.classList.add("open");
      const focusTarget = $("input,select,textarea,button", modal);
      if (focusTarget) focusTarget.focus();
    }
    function closeModal(id) {
      document.getElementById(id).classList.remove("open");
      if (lastFocusedElement && typeof lastFocusedElement.focus === "function") lastFocusedElement.focus();
    }
    $$("[data-open-report]").forEach(button => button.addEventListener("click", () => openModal("reportModal")));
    $$("[data-close-modal]").forEach(button => button.addEventListener("click", () => closeModal(button.dataset.closeModal)));
    $$(".modal").forEach(modal => modal.addEventListener("click", event => {
      if (event.target === modal) closeModal(modal.id);
    }));
    document.addEventListener("keydown", event => {
      if (event.key === "Escape") $$(".modal.open").forEach(modal => closeModal(modal.id));
    });

    // Local-only report storage. Treat browser storage as untrusted input.
    function readReports() {
      try {
        const parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || "[]");
        return Array.isArray(parsed) ? parsed.filter(item => item && typeof item === "object") : [];
      } catch (_) { return []; }
    }
    function escapeHTML(value) {
      return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#39;"
      })[char]);
    }
    $("#reportForm").addEventListener("submit", event => {
      event.preventDefault();
      const report = {
        id: (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : `SS-${Date.now()}-${Math.random().toString(16).slice(2,8)}`,
        name: $("#reportName").value.trim(),
        location: $("#reportLocation").value.trim(),
        category: $("#reportCategory").value,
        details: $("#reportDetails").value.trim(),
        date: new Date().toLocaleString(),
        status: "Saved on this device"
      };
      if (!report.name || !report.location || !report.category || !report.details) {
        showToast("Please complete all fields.");
        return;
      }
      const reports = readReports();
      reports.unshift(report);
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(reports));
      } catch (_) {
        showToast("Could not save. Browser storage may be full or disabled.");
        return;
      }
      event.target.reset();
      closeModal("reportModal");
      showToast(`Report ${report.id.slice(0,8)} saved on this device.`);
    });

    function renderReports() {
      const reports = readReports();
      const list = $("#reportList");
      if (!reports.length) {
        list.innerHTML = '<div class="empty-state">No reports saved on this device yet.</div>';
      } else {
        list.innerHTML = reports.map(report => `
          <article class="report-item">
            <div style="display:flex;justify-content:space-between;gap:10px;align-items:center">
              <strong>${escapeHTML(report.category || "Report")}</strong>
              <span class="status-pill">${escapeHTML(report.status || "Saved locally")}</span>
            </div>
            <div><b>Reference:</b> ${escapeHTML(report.id || "—")}</div>
            <div><b>Name:</b> ${escapeHTML(report.name || "—")}</div>
            <div><b>Location:</b> ${escapeHTML(report.location || "—")}</div>
            <div><b>Description:</b> ${escapeHTML(report.details || "—")}</div>
            <div class="report-meta">${escapeHTML(report.date || "")}</div>
          </article>`).join("");
      }
      $("#clearReportsBtn").hidden = reports.length === 0;
    }
    $("#myReportsBtn").addEventListener("click", () => {
      renderReports();
      openModal("reportsModal");
    });
    $("#clearReportsBtn").addEventListener("click", () => {
      if (!window.confirm("Delete all reports saved in this browser? This cannot be undone.")) return;
      try {
        localStorage.removeItem(STORAGE_KEY);
        renderReports();
        showToast("Local reports cleared.");
      } catch (_) { showToast("Unable to clear browser storage."); }
    });

    $("#year").textContent = new Date().getFullYear();

    // Highlight the current navigation section
    if ("IntersectionObserver" in window) {
      const sections = $$("main section[id]");
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            $$("#navLinks a").forEach(link => link.classList.toggle("active", link.getAttribute("href") === `#${entry.target.id}`));
          }
        });
      }, {rootMargin:"-35% 0px -55% 0px"});
      sections.forEach(section => observer.observe(section));
    }
  </script>
</body>
</html>
