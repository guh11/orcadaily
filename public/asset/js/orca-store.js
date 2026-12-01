(function () {
  "use strict";

  /* Dropdown generik: akun customer dan menu Promo & Deals */
  function initDropdown(wrapSelector, buttonSelector) {
    var wrap = document.querySelector(wrapSelector);
    var btn = document.querySelector(buttonSelector);
    if (!wrap || !btn) return;

    btn.addEventListener("click", function (e) {
      e.stopPropagation();
      var open = wrap.classList.toggle("is-open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });

    document.addEventListener("click", function (e) {
      if (!wrap.contains(e.target)) {
        wrap.classList.remove("is-open");
        btn.setAttribute("aria-expanded", "false");
      }
    });
  }

  /* Countdown flash sale (JAM : MENIT : DETIK) */
  function initCountdowns() {
    var roots = document.querySelectorAll("[data-promo-countdown]");
    if (!roots.length) return;

    var pad = function (n) { return String(n).padStart(2, "0"); };

    function tick() {
      roots.forEach(function (root) {
        var offset = Number(root.getAttribute("data-now")) - root.loadedAt;
        var left = Math.max(0, Math.floor((Number(root.getAttribute("data-end")) - (Date.now() + offset)) / 1000));

        root.querySelector('[data-cd="hours"]').textContent = pad(Math.floor(left / 3600));
        root.querySelector('[data-cd="minutes"]').textContent = pad(Math.floor((left % 3600) / 60));
        root.querySelector('[data-cd="seconds"]').textContent = pad(left % 60);

        if (left === 0 && !root.classList.contains("is-ended")) {
          root.classList.add("is-ended");
          var scope = root.closest("[data-promo-scope]");
          if (scope) {
            scope.querySelectorAll("[data-add-to-cart]").forEach(function (btn) {
              btn.disabled = true;
              btn.textContent = "Promo berakhir";
            });
          }
        }
      });
    }

    roots.forEach(function (root) { root.loadedAt = Date.now(); });
    tick();
    setInterval(tick, 1000);
  }

  /* Salin kode voucher */
  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) {
      return navigator.clipboard.writeText(text);
    }

    return new Promise(function (resolve, reject) {
      var area = document.createElement("textarea");
      area.value = text;
      area.setAttribute("readonly", "");
      area.style.position = "fixed";
      area.style.opacity = "0";
      document.body.appendChild(area);
      area.select();
      var ok = document.execCommand("copy");
      document.body.removeChild(area);
      ok ? resolve() : reject();
    });
  }

  function initVoucherCopy() {
    document.querySelectorAll("[data-copy-voucher]").forEach(function (btn) {
      var label = btn.querySelector("[data-copy-label]");
      var icon = btn.querySelector("[data-copy-icon]");
      var timer;

      btn.addEventListener("click", function () {
        copyText(btn.getAttribute("data-copy-voucher")).then(function () {
          btn.classList.add("is-copied");
          label.textContent = "\u2713 Tersalin";
          if (icon) icon.className = "bi bi-check2";

          clearTimeout(timer);
          timer = setTimeout(function () {
            btn.classList.remove("is-copied");
            label.textContent = "Salin Kode";
            if (icon) icon.className = "bi bi-clipboard";
          }, 2200);
        });
      });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initDropdown("#orcaAccountWrap", "#orcaAccountBtn");
    initDropdown("#promoNavWrap", "#promoNavBtn");
    initCountdowns();
    initVoucherCopy();
  });
})();
