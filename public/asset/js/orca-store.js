(function () {
  "use strict";

  var STORAGE_KEY = "orca_daily_cart_v1";

  function formatRupiah(amount) {
    return "Rp " + Math.round(Number(amount) || 0).toLocaleString("id-ID");
  }

  function loadCart() {
    try {
      var raw = localStorage.getItem(STORAGE_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      return [];
    }
  }

  function saveCart(items) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
    } catch (e) {}
  }

  function clearCart() {
    saveCart([]);
    renderCart();
  }

  function syncCartToServer(items) {
    var urlMeta = document.querySelector('meta[name="cart-sync-url"]');
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var url = urlMeta ? urlMeta.getAttribute("content") : "/cart/sync";
    var token = csrfMeta ? csrfMeta.getAttribute("content") : "";

    var payload = (items || loadCart()).map(function (it) {
      return { id: it.id, qty: it.qty || 1 };
    });

    return fetch(url, {
      method: "POST",
      credentials: "same-origin",
      keepalive: true,
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": token
      },
      body: JSON.stringify({ items: payload })
    }).catch(function () {
      return null;
    });
  }

  function renderCart() {
    var items = loadCart();
    var countEl = document.getElementById("cart-count");
    var listEl = document.getElementById("cart-items-list");
    var emptyEl = document.getElementById("cart-empty-state");
    var subtotalEl = document.getElementById("cart-subtotal");

    var totalQty = items.reduce(function (sum, item) { return sum + (item.qty || 1); }, 0);
    var subtotal = items.reduce(function (sum, item) { return sum + (item.price || 0) * (item.qty || 1); }, 0);

    if (countEl) countEl.textContent = String(totalQty);
    if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);

    if (!listEl || !emptyEl) return;

    if (!items.length) {
      listEl.innerHTML = "";
      emptyEl.classList.remove("hidden");
      return;
    }

    emptyEl.classList.add("hidden");
    listEl.innerHTML = items.map(function (item) {
      return (
        '<div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-3">' +
          '<div class="flex items-center gap-3 min-w-0">' +
            (item.img ? '<img src="' + item.img + '" alt="" class="w-12 h-12 rounded-lg object-cover shrink-0 bg-surface-container-low">' : '') +
            '<div class="min-w-0">' +
              '<p class="font-title text-title-md text-on-surface truncate"></p>' +
              '<p class="font-body text-body-md text-on-surface-variant tabular-nums">' + item.qty + ' x ' + formatRupiah(item.price) + '</p>' +
            '</div>' +
          '</div>' +
          '<div class="flex items-center gap-2 shrink-0">' +
            '<span class="font-label text-label-lg text-primary tabular-nums">' + formatRupiah(item.price * item.qty) + '</span>' +
            '<button type="button" data-cart-remove="' + item.id + '" aria-label="Hapus item" class="text-on-surface-variant hover:text-error p-1">' +
              '<span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>' +
            '</button>' +
          '</div>' +
        '</div>'
      );
    }).join("");

    listEl.querySelectorAll("p.font-title").forEach(function (el, idx) {
      el.textContent = items[idx].name;
    });
  }

  function showToast(message) {
    var toast = document.getElementById("cart-toast");
    var text = document.getElementById("cart-toast-text");
    if (!toast || !text) return;
    text.textContent = message;
    toast.classList.remove("hidden");
    clearTimeout(toast._timer);
    toast._timer = setTimeout(function () {
      toast.classList.add("hidden");
    }, 2400);
  }

  function addItem(product, qty) {
    var items = loadCart();
    var existing = items.find(function (it) { return String(it.id) === String(product.id); });
    if (existing) {
      existing.qty += qty;
    } else {
      items.push({
        id: product.id,
        name: product.name,
        price: Number(product.price) || 0,
        img: product.img || "",
        qty: qty
      });
    }
    saveCart(items);
    renderCart();
    syncCartToServer(items);
    showToast(product.name + " ditambahkan ke keranjang");
  }

  function initCart() {
    renderCart();

    document.addEventListener("click", function (e) {
      var checkoutLink = e.target.closest("[data-checkout-link], a[href$='/checkout']");
      if (checkoutLink) {
        var items = loadCart();
        if (items.length) {
          e.preventDefault();
          var targetHref = checkoutLink.getAttribute("href");
          Promise.race([
            syncCartToServer(items),
            new Promise(function (resolve) { setTimeout(resolve, 600); })
          ]).then(function () {
            window.location.href = targetHref;
          });
        }
        return;
      }

      var addBtn = e.target.closest("[data-add-to-cart]");
      if (addBtn) {
        var qty = 1;
        if (addBtn.hasAttribute("data-qty-source")) {
          var qInput = document.querySelector("[data-qty]");
          if (qInput) qty = Math.max(1, parseInt(qInput.value, 10) || 1);
        }
        addItem({
          id: addBtn.getAttribute("data-id"),
          name: addBtn.getAttribute("data-name"),
          price: addBtn.getAttribute("data-price"),
          img: addBtn.getAttribute("data-img")
        }, qty);
        return;
      }

      var remBtn = e.target.closest("[data-cart-remove]");
      if (remBtn) {
        var id = remBtn.getAttribute("data-cart-remove");
        var next = loadCart().filter(function (it) { return String(it.id) !== String(id); });
        saveCart(next);
        renderCart();
        syncCartToServer(next);
      }
    });
  }

  window.OrcaCart = {
    load: loadCart,
    save: saveCart,
    render: renderCart,
    clear: clearCart,
    sync: syncCartToServer
  };

  function initDropdown(wrapId, btnId) {
    var wrap = document.getElementById(wrapId);
    var btn = document.getElementById(btnId);
    if (!wrap || !btn) return;

    btn.addEventListener("click", function (e) {
      e.stopPropagation();
      var menu = document.getElementById(btn.getAttribute("aria-controls"));
      if (!menu) return;
      var open = menu.classList.toggle("hidden") === false;
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });

    document.addEventListener("click", function (e) {
      if (!wrap.contains(e.target)) {
        var menu = document.getElementById(btn.getAttribute("aria-controls"));
        if (menu) menu.classList.add("hidden");
        btn.setAttribute("aria-expanded", "false");
      }
    });
  }

  function initCountdowns() {
    var roots = document.querySelectorAll("[data-promo-countdown]");
    if (!roots.length) return;
    var pad = function (n) { return String(n).padStart(2, "0"); };

    function tick() {
      roots.forEach(function (root) {
        var offset = Number(root.getAttribute("data-now")) - root.loadedAt;
        var left = Math.max(0, Math.floor((Number(root.getAttribute("data-end")) - (Date.now() + offset)) / 1000));

        var daysEl = root.querySelector('[data-cd="days"]');
        var hoursEl = root.querySelector('[data-cd="hours"]');
        var minsEl = root.querySelector('[data-cd="minutes"]');
        var secsEl = root.querySelector('[data-cd="seconds"]');

        if (daysEl) {
          daysEl.textContent = pad(Math.floor(left / 86400));
          hoursEl.textContent = pad(Math.floor((left % 86400) / 3600));
        } else if (hoursEl) {
          hoursEl.textContent = pad(Math.floor(left / 3600));
        }

        if (minsEl) minsEl.textContent = pad(Math.floor((left % 3600) / 60));
        if (secsEl) secsEl.textContent = pad(left % 60);

        if (left === 0 && !root.classList.contains("is-ended")) {
          root.classList.add("is-ended");
          var scope = root.closest("[data-promo-scope]");
          if (scope) {
            scope.querySelectorAll("[data-add-to-cart]").forEach(function (btn) {
              btn.disabled = true;
              btn.classList.add("opacity-60", "cursor-not-allowed");
              btn.textContent = "Promo Berakhir";
            });
          }
        }
      });
    }

    roots.forEach(function (root) { root.loadedAt = Date.now(); });
    tick();
    setInterval(tick, 1000);
  }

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
      var label = btn.querySelector("[data-copy-label]") || btn;
      var timer;

      btn.addEventListener("click", function () {
        var code = btn.getAttribute("data-copy-voucher");
        copyText(code).then(function () {
          label.textContent = "\u2713 Tersalin";
          btn.classList.remove("bg-primary", "text-on-primary", "hover:bg-primary-dark");
          btn.classList.add("bg-lime-fresh", "text-on-lime-fresh");

          clearTimeout(timer);
          timer = setTimeout(function () {
            label.textContent = "Salin Kode";
            btn.classList.remove("bg-lime-fresh", "text-on-lime-fresh");
            btn.classList.add("bg-primary", "text-on-primary", "hover:bg-primary-dark");
          }, 2200);
        });
      });
    });
  }

  function initStepper() {
    document.querySelectorAll("[data-stepper]").forEach(function (wrap) {
      var input = wrap.querySelector("[data-qty]");
      if (!input) return;

      wrap.addEventListener("click", function (e) {
        var btn = e.target.closest("[data-step]");
        if (!btn) return;
        var delta = parseInt(btn.getAttribute("data-step"), 10) || 0;
        var val = Math.max(1, (parseInt(input.value, 10) || 1) + delta);
        input.value = String(val);
      });
    });
  }

  function initCatalog() {
    var form = document.getElementById("catalog-search-form");
    var input = document.getElementById("catalog-q");
    var clearBtn = document.getElementById("catalog-q-clear");
    var spinner = document.getElementById("catalog-q-spinner");
    var results = document.getElementById("catalog-results-container");
    var totalEl = document.getElementById("catalog-total-count");
    var catButtons = document.querySelectorAll("[data-cat-filter]");
    if (!form || !input || !results) return;

    var activeCat = "all";
    var timer = null;
    var controller = null;

    function filterByCategory() {
      var cards = results.querySelectorAll("[data-cat-item]");
      var emptyBox = document.getElementById("catalog-cat-empty");
      var grid = document.getElementById("catalog-grid");
      var shown = 0;

      cards.forEach(function (card) {
        var visible = activeCat === "all" || card.getAttribute("data-cat-item") === activeCat;
        card.classList.toggle("hidden", !visible);
        if (visible) shown++;
      });

      if (emptyBox && grid) {
        var noMatch = cards.length > 0 && shown === 0;
        emptyBox.classList.toggle("hidden", !noMatch);
        grid.classList.toggle("hidden", noMatch);
      }
    }

    function searchCatalog(keyword) {
      var q = (keyword || "").trim();
      var url = new URL(form.getAttribute("action"), window.location.origin);
      if (q !== "") url.searchParams.set("q", q);

      if (clearBtn) clearBtn.classList.toggle("hidden", q === "");
      if (spinner) spinner.classList.remove("hidden");
      if (controller) controller.abort();
      controller = new AbortController();

      window.history.replaceState({}, "", url.toString());

      fetch(url.toString(), {
        method: "GET",
        signal: controller.signal,
        headers: { "X-Requested-With": "XMLHttpRequest" }
      })
        .then(function (res) { return res.text(); })
        .then(function (html) {
          var doc = new DOMParser().parseFromString(html, "text/html");
          var next = doc.getElementById("catalog-results-container");
          if (next) {
            results.innerHTML = next.innerHTML;
            if (totalEl) totalEl.textContent = next.getAttribute("data-total-count") || "0";
            filterByCategory();
          }
        })
        .catch(function (err) {
          if (err && err.name !== "AbortError") console.error(err);
        })
        .finally(function () {
          if (spinner) spinner.classList.add("hidden");
        });
    }

    catButtons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        activeCat = btn.getAttribute("data-cat-filter") || "all";
        catButtons.forEach(function (b) {
          b.classList.remove("bg-primary", "text-on-primary");
          b.classList.add("bg-surface-container-lowest", "border", "border-outline-variant", "text-on-surface");
        });
        btn.classList.add("bg-primary", "text-on-primary");
        btn.classList.remove("bg-surface-container-lowest", "border", "border-outline-variant", "text-on-surface");
        filterByCategory();
      });
    });

    input.addEventListener("input", function () {
      var val = input.value;
      if (clearBtn) clearBtn.classList.toggle("hidden", val.trim() === "");
      clearTimeout(timer);
      timer = setTimeout(function () { searchCatalog(val); }, 280);
    });

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      clearTimeout(timer);
      searchCatalog(input.value);
    });

    if (clearBtn) {
      clearBtn.addEventListener("click", function () {
        input.value = "";
        clearTimeout(timer);
        searchCatalog("");
        input.focus();
      });
    }

    results.addEventListener("click", function (e) {
      if (e.target.closest("[data-catalog-reset]")) {
        e.preventDefault();
        input.value = "";
        clearTimeout(timer);
        searchCatalog("");
      }
    });
  }

  // Tutup overlay (cari & keranjang) lewat klik latar atau tombol Esc
  function initOverlays() {
    var overlays = document.querySelectorAll("[data-overlay]");
    if (!overlays.length) return;

    overlays.forEach(function (el) {
      el.addEventListener("click", function (e) {
        if (e.target === el) el.classList.add("hidden");
      });

      new MutationObserver(function () {
        var open = !el.classList.contains("hidden");
        document.body.style.overflow = open ? "hidden" : "";
        if (open) {
          var field = el.querySelector("input[type='search']");
          if (field) setTimeout(function () { field.focus(); }, 50);
        }
      }).observe(el, { attributes: true, attributeFilter: ["class"] });
    });

    document.addEventListener("keydown", function (e) {
      if (e.key !== "Escape") return;
      overlays.forEach(function (el) { el.classList.add("hidden"); });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initCart();
    initOverlays();
    initDropdown("orcaAccountWrap", "orcaAccountBtn");
    initCountdowns();
    initVoucherCopy();
    initStepper();
    initCatalog();
  });
})();
