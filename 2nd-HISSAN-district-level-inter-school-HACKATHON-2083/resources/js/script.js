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
    // Admin portal demo authentication and report management.
    // These credentials are visible in client-side code and are NOT secure for production.
    const DEMO_ADMIN = { username: "Admin", password: "Admin" };
    let adminAuthenticated = false;

    function updateReportStatus(reportId, status) {
      const reports = readReports();
      const report = reports.find(item => item.id === reportId);
      if (!report) return;
      report.status = status;
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(reports));
        renderAdminDashboard();
        showToast(`Report status updated to ${status}.`);
      } catch (_) { showToast("Unable to update this report in browser storage."); }
    }

    function renderAdminDashboard() {
      const reports = readReports();
      const count = status => reports.filter(report => (report.status || "Received") === status).length;
      const received = count("Received"), review = count("In review"), resolved = count("Resolved");
      $("#adminTotal").textContent = reports.length;
      $("#adminReceived").textContent = received;
      $("#adminReview").textContent = review;
      $("#adminResolved").textContent = resolved;
      const rate = reports.length ? Math.round(resolved / reports.length * 100) : 0;
      $("#adminResolutionRate").textContent = `${rate}%`;
      $("#adminProgressBar").style.width = `${rate}%`;
      $("#adminProgressText").textContent = reports.length ? `${resolved} of ${reports.length} reports resolved` : "No reports submitted yet.";

      const categories = reports.reduce((map, report) => {
        const key = report.category || "Other";
        map[key] = (map[key] || 0) + 1;
        return map;
      }, {});
      const categoryEntries = Object.entries(categories).sort((a,b) => b[1] - a[1]);
      const categoryBox = $("#adminCategoryBreakdown");
      categoryBox.innerHTML = categoryEntries.length ? categoryEntries.slice(0,5).map(([name,total]) =>
        `<div class="category-row"><span>${escapeHTML(name)}</span><div class="category-track"><span style="width:${Math.round(total / reports.length * 100)}%"></span></div><b>${total}</b></div>`
      ).join("") : '<span class="muted">No category data yet.</span>';

      const filter = $("#adminStatusFilter").value;
      const query = $("#adminSearch").value.trim().toLowerCase();
      const sort = $("#adminSort").value;
      let filtered = reports.filter(report => {
        const status = report.status || "Received";
        const matchesStatus = filter === "all" || status === filter;
        const haystack = [report.id, report.name, report.location, report.category, report.details, report.date].join(" ").toLowerCase();
        return matchesStatus && haystack.includes(query);
      });
      filtered.sort((a,b) => {
        if (sort === "oldest") return new Date(a.date || 0) - new Date(b.date || 0);
        if (sort === "name") return String(a.name || "").localeCompare(String(b.name || ""));
        if (sort === "status") return String(a.status || "Received").localeCompare(String(b.status || "Received"));
        return new Date(b.date || 0) - new Date(a.date || 0);
      });
      $("#adminResultCount").textContent = `Showing ${filtered.length} of ${reports.length} reports`;
      const list = $("#adminReportList");
      if (!filtered.length) {
        list.innerHTML = '<div class="admin-result-empty">No reports match your search or selected filter.</div>';
        return;
      }
      list.innerHTML = filtered.map(report => {
        const status = ["Received", "In review", "Resolved"].includes(report.status) ? report.status : "Received";
        return `<article class="admin-report-card">
          <div class="admin-report-card-top"><div><h4>${escapeHTML(report.category || "Community report")}</h4><span class="report-meta">Ref: ${escapeHTML(report.id || "—")} · ${escapeHTML(report.date || "")}</span></div><span class="status-pill">${escapeHTML(status)}</span></div>
          <div class="admin-report-details"><span><b>Citizen:</b> ${escapeHTML(report.name || "—")}</span><span><b>Location:</b> ${escapeHTML(report.location || "—")}</span><span class="full"><b>Description:</b> ${escapeHTML(report.details || "—")}</span></div>
          <div class="admin-report-actions"><label class="muted" for="status-${escapeHTML(report.id)}">Update status</label><select class="field" id="status-${escapeHTML(report.id)}" data-report-status="${escapeHTML(report.id)}"><option ${status === "Received" ? "selected" : ""}>Received</option><option ${status === "In review" ? "selected" : ""}>In review</option><option ${status === "Resolved" ? "selected" : ""}>Resolved</option></select><button class="admin-delete" type="button" data-delete-report="${escapeHTML(report.id)}">Delete report</button></div>
        </article>`;
      }).join("");
      $$('[data-report-status]', list).forEach(select => select.addEventListener("change", () => updateReportStatus(select.dataset.reportStatus, select.value)));
      $$('[data-delete-report]', list).forEach(button => button.addEventListener("click", () => {
        if (!window.confirm("Delete this report from this browser?")) return;
        const remaining = readReports().filter(report => report.id !== button.dataset.deleteReport);
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(remaining)); renderAdminDashboard(); showToast("Report deleted from this browser."); }
        catch (_) { showToast("Unable to delete this report."); }
      }));
    }

    function exportAdminReports() {
      const reports = readReports();
      if (!reports.length) { showToast("There are no reports to export yet."); return; }
      const columns = ["id", "date", "name", "location", "category", "status", "details"];
      const quote = value => `"${String(value ?? "").replace(/"/g, '""')}"`;
      const csv = [columns.join(","), ...reports.map(report => columns.map(key => quote(key === "status" ? (report.status || "Received") : report[key])).join(","))].join("\r\n");
      const blob = new Blob(["\uFEFF" + csv], {type:"text/csv;charset=utf-8;"});
      const url = URL.createObjectURL(blob);
      const anchor = document.createElement("a");
      anchor.href = url; anchor.download = `smartsewa-reports-${new Date().toISOString().slice(0,10)}.csv`;
      document.body.appendChild(anchor); anchor.click(); anchor.remove(); URL.revokeObjectURL(url);
      showToast("Report data exported as CSV.");
    }

    $$('[data-open-admin]').forEach(link => link.addEventListener("click", event => {
      event.preventDefault();
      navLinks.classList.remove("open");
      menuToggle.setAttribute("aria-expanded", "false");
      menuToggle.textContent = "☰";
      $("#adminLoginForm").hidden = adminAuthenticated;
      $("#adminDashboard").hidden = !adminAuthenticated;
      $("#adminSubtitle").textContent = adminAuthenticated ? "Manage citizen submissions and update their status." : "Sign in to manage citizen reports.";
      if (adminAuthenticated) renderAdminDashboard();
      openModal("adminModal");
    }));

    $("#adminLoginForm").addEventListener("submit", event => {
      event.preventDefault();
      const username = $("#adminUsername").value.trim();
      const password = $("#adminPassword").value;
      if (username !== DEMO_ADMIN.username || password !== DEMO_ADMIN.password) {
        showToast("Incorrect demo admin username or password.");
        return;
      }
      adminAuthenticated = true;
      event.target.reset();
      event.target.hidden = true;
      $("#adminDashboard").hidden = false;
      $("#adminSubtitle").textContent = "Manage citizen submissions and update their status.";
      renderAdminDashboard();
      showToast("Welcome to the SmartSewa admin demo.");
    });
    $("#adminStatusFilter").addEventListener("change", renderAdminDashboard);
    $("#adminSearch").addEventListener("input", renderAdminDashboard);
    $("#adminSort").addEventListener("change", renderAdminDashboard);
    $("#adminExportBtn").addEventListener("click", exportAdminReports);
    $("#adminRefreshBtn").addEventListener("click", () => { renderAdminDashboard(); showToast("Citizen reports refreshed."); });
    // Keep the admin list current if reports are changed in another tab of this browser.
    window.addEventListener("storage", event => {
      if (event.key === STORAGE_KEY && adminAuthenticated) renderAdminDashboard();
    });

    $("#adminLogoutBtn").addEventListener("click", () => {
      adminAuthenticated = false;
      $("#adminDashboard").hidden = true;
      $("#adminLoginForm").hidden = false;
      $("#adminPassword").value = "";
      $("#adminSubtitle").textContent = "Sign in to manage citizen reports.";
      closeModal("adminModal");
      showToast("You have logged out of the admin demo.");
    });

    $("#reportForm").addEventListener("submit", event => {
      event.preventDefault();
      const report = {
        id: (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : `SS-${Date.now()}-${Math.random().toString(16).slice(2,8)}`,
        name: $("#reportName").value.trim(),
        location: $("#reportLocation").value.trim(),
        category: $("#reportCategory").value,
        details: $("#reportDetails").value.trim(),
        date: new Date().toLocaleString(),
        status: "Received"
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
      if (adminAuthenticated) renderAdminDashboard();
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
