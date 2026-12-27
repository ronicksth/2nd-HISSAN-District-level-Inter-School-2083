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
