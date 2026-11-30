/* Consent for analytics (GDPR). Loaded only when an analytics ID is set in config.php / .env.
   Nothing from Google or Microsoft is requested before the visitor presses "Accept";
   "Reject" (equally easy) keeps everything off and removes cookies set earlier. */
(function () {
  "use strict";
  var cfgEl = document.getElementById("dk-consent-cfg"), box = document.getElementById("consent");
  if (!cfgEl || !box) return;
  var C = {};
  try { C = JSON.parse(cfgEl.textContent) || {}; } catch (e) { return; }
  var KEY = "dk-consent", MAX_AGE = 365 * 864e5, loaded = false;

  function read() {
    try {
      var v = JSON.parse(localStorage.getItem(KEY) || "null");
      if (v && v.v === 1 && Date.now() - v.t < MAX_AGE) return v;
    } catch (e) {}
    return null;
  }
  function save(yes) {
    try { localStorage.setItem(KEY, JSON.stringify({ v: 1, a: !!yes, t: Date.now() })); } catch (e) {}
  }
  function addScript(src) {
    var s = document.createElement("script");
    s.async = true;
    s.src = src;
    document.head.appendChild(s);
  }
  function load() {
    if (loaded) return;
    loaded = true;
    window.dataLayer = window.dataLayer || [];
    if (C.ga4) {
      window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
      window.gtag("js", new Date());
      window.gtag("config", C.ga4);
      addScript("https://www.googletagmanager.com/gtag/js?id=" + encodeURIComponent(C.ga4));
    }
    if (C.gtm) {
      window.dataLayer.push({ "gtm.start": Date.now(), event: "gtm.js" });
      addScript("https://www.googletagmanager.com/gtm.js?id=" + encodeURIComponent(C.gtm));
    }
    if (C.clarity) {
      window.clarity = window.clarity || function () { (window.clarity.q = window.clarity.q || []).push(arguments); };
      addScript("https://www.clarity.ms/tag/" + encodeURIComponent(C.clarity));
      window.clarity("consent");
    }
  }
  /* Removes analytics cookies on this site's domain after consent is withdrawn. */
  function wipe() {
    var names = document.cookie.split(";").map(function (c) { return c.split("=")[0].trim(); })
      .filter(function (n) { return /^(_ga|_gid|_gat|_gcl|_clck|_clsk)/.test(n); });
    var parts = location.hostname.split("."), domains = [""];
    for (var i = 0; i < parts.length - 1; i++) domains.push("." + parts.slice(i).join("."));
    names.forEach(function (n) {
      domains.forEach(function (d) { document.cookie = n + "=; Max-Age=0; path=/" + (d ? "; domain=" + d : ""); });
    });
  }
  function choose(yes) {
    var before = read();
    save(yes);
    box.hidden = true;
    if (yes) { load(); return; }
    wipe();
    if (loaded || (before && before.a)) location.reload();
  }

  /* Conversion events from main.js (form sent, e-mail / phone clicked), only after consent. */
  window.dkTrack = function (name) {
    var c = read();
    if (!c || !c.a || !loaded) return;
    if (C.ga4 && window.gtag) window.gtag("event", name === "contact_form_sent" ? "generate_lead" : name, { event_label: name });
    if (C.gtm) window.dataLayer.push({ event: name });
    if (C.clarity && window.clarity) window.clarity("event", name);
  };

  box.addEventListener("click", function (e) {
    var b = e.target.closest ? e.target.closest("[data-consent]") : null;
    if (b) choose(b.getAttribute("data-consent") === "yes");
  });
  var settings = document.getElementById("cookieBtn");
  if (settings) settings.addEventListener("click", function () {
    box.hidden = false;
    var b = box.querySelector(".c-yes");
    if (b) b.focus();
  });

  var choice = read();
  if (choice === null) box.hidden = false;
  else if (choice.a) load();
})();
