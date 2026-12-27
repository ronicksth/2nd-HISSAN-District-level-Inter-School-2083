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

  @vite(['resources/css/style.css', 'resources/js/script.js'])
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
        <a href="#innovation">Innovation</a><a href="#citizen">Citizen Portal</a><a href="#about">About</a><a href="#adminPortal" data-open-admin>Admin Portal</a>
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

  <!-- Admin portal: front-end demonstration only -->
  <div class="modal admin-modal" id="adminModal" role="dialog" aria-modal="true" aria-labelledby="adminModalTitle">
    <div class="modal-box admin-box">
      <div class="modal-head"><div><div class="eyebrow">SmartSewa control centre</div><h2 id="adminModalTitle">Administrator portal</h2><p class="muted admin-subtitle" id="adminSubtitle">Sign in to manage citizen reports.</p></div><button class="close-btn" type="button" data-close-modal="adminModal" aria-label="Close dialog">×</button></div>
      <form id="adminLoginForm" class="admin-login">
        <label for="adminUsername">Username</label><input class="field" id="adminUsername" autocomplete="username" required placeholder="Admin username">
        <label for="adminPassword">Password</label><input class="field" id="adminPassword" type="password" autocomplete="current-password" required placeholder="Admin password">
        <button class="btn" type="submit">Sign in <span aria-hidden="true">→</span></button>
        <p class="privacy-note"><strong>Demo login:</strong> Admin / Admin. After signing in, the dashboard automatically displays submitted reports saved in this browser. This front-end demonstration is not secure authentication.</p>
      </form>
      <section id="adminDashboard" class="admin-dashboard" hidden>
        <div class="admin-toolbar"><span class="admin-session"><span class="live-dot"></span> Administrator session active</span><button class="btn secondary small" id="adminLogoutBtn" type="button">Log out</button></div>
        <div class="admin-stats">
          <article class="admin-stat"><span>Total reports</span><strong id="adminTotal">0</strong><small>All submissions</small></article>
          <article class="admin-stat"><span>Received</span><strong id="adminReceived">0</strong><small>Awaiting review</small></article>
          <article class="admin-stat"><span>In review</span><strong id="adminReview">0</strong><small>Being handled</small></article>
          <article class="admin-stat"><span>Resolved</span><strong id="adminResolved">0</strong><small>Completed</small></article>
        </div>
        <div class="admin-insights">
          <div class="admin-insight-card"><div class="admin-insight-title"><h3>Resolution progress</h3><strong id="adminResolutionRate">0%</strong></div><div class="progress-track"><span id="adminProgressBar"></span></div><p id="adminProgressText" class="muted">No reports submitted yet.</p></div>
          <div class="admin-insight-card"><div class="admin-insight-title"><h3>Report categories</h3><span class="muted">Overview</span></div><div id="adminCategoryBreakdown" class="category-breakdown"><span class="muted">No category data yet.</span></div></div>
        </div>
        <div class="admin-report-head"><div><h3>Citizen reports</h3><p class="muted" id="adminResultCount">All citizen submissions saved in this browser appear here after sign-in.</p></div><div class="admin-report-tools"><input class="field" id="adminSearch" type="search" placeholder="Search name, location, ID..." aria-label="Search citizen reports"><select class="field admin-filter" id="adminStatusFilter" aria-label="Filter reports by status"><option value="all">All statuses</option><option value="Received">Received</option><option value="In review">In review</option><option value="Resolved">Resolved</option></select><select class="field admin-filter" id="adminSort" aria-label="Sort reports"><option value="newest">Newest first</option><option value="oldest">Oldest first</option><option value="name">Citizen name A–Z</option><option value="status">Status</option></select><button class="btn secondary small" id="adminRefreshBtn" type="button">↻ Refresh</button><button class="btn secondary small" id="adminExportBtn" type="button">↓ Export CSV</button></div></div>
        <div id="adminReportList" class="admin-report-list"></div>
        <p class="privacy-note">Demo limitation: admin actions and reports are stored only in this browser. A real portal needs a secure server, database, role permissions and audit logs.</p>
      </section>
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
</body>
</html>
