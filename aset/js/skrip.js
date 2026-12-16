(function () {
  "use strict";

  const root = document.documentElement;
  const prefersReducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Clear lingering focus after clicking external links so cards do not stay highlighted
  document.addEventListener("click", function (e) {
    const extLink = e.target && e.target.closest ? e.target.closest('a[target="_blank"]') : null;
    if (extLink && typeof extLink.blur === "function") {
      setTimeout(function () { extLink.blur(); }, 0);
    }
  });

  // Mobile sidebar drawer
  const sidebar = document.getElementById("app-sidebar");
  const backdrop = document.getElementById("sidebar-backdrop");
  const menuToggle = document.getElementById("menu-toggle");
  const sidebarClose = document.getElementById("sidebar-close");

  function closeDrawer() {
    if (!sidebar || !backdrop || !menuToggle) return;
    sidebar.classList.remove("is-open");
    backdrop.classList.remove("is-open");
    menuToggle.setAttribute("aria-expanded", "false");
  }

  if (menuToggle && sidebar && backdrop && sidebarClose) {
    menuToggle.addEventListener("click", function () {
      sidebar.classList.add("is-open");
      backdrop.classList.add("is-open");
      menuToggle.setAttribute("aria-expanded", "true");
      sidebarClose.focus();
    });

    sidebarClose.addEventListener("click", closeDrawer);
    backdrop.addEventListener("click", closeDrawer);

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && sidebar.classList.contains("is-open")) {
        closeDrawer();
        menuToggle.focus();
      }
    });
  }

  // Form submit loading guard (POST forms)
  document.querySelectorAll('form[method="post"]').forEach(function (form) {
    form.addEventListener("submit", function () {
      if (typeof form.checkValidity === "function" && !form.checkValidity()) {
        return;
      }
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        submitBtn.setAttribute("aria-busy", "true");
        window.setTimeout(function () {
          submitBtn.disabled = true;
        }, 0);
      }
    });
  });

  // Dynamic Kategori -> Subkategori select (PRD Bab 4)
  const kategoriEl = document.getElementById("f-kategori");
  const subkategoriEl = document.getElementById("f-subkategori");

  if (kategoriEl && subkategoriEl) {
    let map = {};
    try {
      map = JSON.parse(subkategoriEl.getAttribute("data-subkategori") || "{}");
    } catch (_) {}

    function populateSubkategori(kat, selectedVal) {
      subkategoriEl.innerHTML = "";
      if (!kat || !Array.isArray(map[kat])) {
        subkategoriEl.disabled = true;
        const opt = document.createElement("option");
        opt.value = "";
        opt.textContent = "Pilih kategori terlebih dahulu";
        subkategoriEl.appendChild(opt);
        return;
      }

      subkategoriEl.disabled = false;
      const placeholder = document.createElement("option");
      placeholder.value = "";
      placeholder.textContent = "Pilih subkategori";
      subkategoriEl.appendChild(placeholder);

      map[kat].forEach(function (sub) {
        const opt = document.createElement("option");
        opt.value = sub;
        opt.textContent = sub;
        if (selectedVal && selectedVal === sub) {
          opt.selected = true;
        }
        subkategoriEl.appendChild(opt);
      });
    }

    const initialVal = subkategoriEl.getAttribute("data-terpilih") || "";
    populateSubkategori(kategoriEl.value, initialVal);

    kategoriEl.addEventListener("change", function () {
      populateSubkategori(kategoriEl.value, "");
    });
  }

  // Accessible tabs on Tim Media inspection page
  const tabBtns = document.querySelectorAll('[role="tab"][data-tab-target]');
  if (tabBtns.length > 0) {
    tabBtns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        const targetId = btn.getAttribute("data-tab-target");
        tabBtns.forEach(function (b) {
          const active = b === btn;
          b.setAttribute("aria-selected", String(active));
          const panel = document.getElementById(b.getAttribute("data-tab-target") || "");
          if (panel) {
            panel.hidden = !active;
          }
        });
        const activePanel = document.getElementById(targetId || "");
        if (activePanel) {
          activePanel.hidden = false;
        }
      });
    });
  }

  // Inline 2-step delete confirmation without window.confirm
  document.querySelectorAll("[data-hapus-trigger]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const form = btn.closest("form");
      if (!form) return;
      const box = form.querySelector("[data-hapus-confirm]");
      if (!box) return;
      btn.hidden = true;
      box.hidden = false;
    });
  });

  document.querySelectorAll("[data-hapus-batal]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const form = btn.closest("form");
      if (!form) return;
      const trigger = form.querySelector("[data-hapus-trigger]");
      const box = form.querySelector("[data-hapus-confirm]");
      if (trigger && box) {
        box.hidden = true;
        trigger.hidden = false;
      }
    });
  });

  // Public Etalase live chip & keyword filter
  const etalaseBtns = document.querySelectorAll("[data-etalase-filter]");
  const etalaseSearch = document.getElementById("etalase-cari");
  const etalaseCards = document.querySelectorAll("[data-etalase-item]");
  const etalaseCount = document.querySelector("[data-etalase-count]");
  const etalaseEmpty = document.getElementById("etalase-kosong");
  const etalaseReset = document.querySelector("[data-etalase-reset]");

  if (etalaseCards.length > 0 && etalaseBtns.length > 0) {
    let activeFilter = "semua";

    function applyEtalaseFilter(animateIn) {
      const q = etalaseSearch ? etalaseSearch.value.trim().toLowerCase() : "";
      let visible = 0;

      etalaseCards.forEach(function (card) {
        const kat = card.getAttribute("data-kat") || "";
        const tingkat = card.getAttribute("data-tingkat") || "";
        const hay = (card.getAttribute("data-cari") || "").toLowerCase();

        const matchFilter =
          activeFilter === "semua" ||
          (activeFilter === "akademik" && kat === "akademik") ||
          (activeFilter === "nonakademik" && kat === "nonakademik") ||
          (activeFilter === "internasional" && tingkat === "internasional") ||
          (activeFilter === "nasional" && tingkat === "nasional");

        const matchSearch = q === "" || hay.indexOf(q) !== -1;
        const show = matchFilter && matchSearch;
        card.hidden = !show;
        card.classList.remove("is-filtering-in");
        if (show) {
          visible++;
          if (animateIn && !prefersReducedMotion) {
            void card.offsetWidth;
            card.classList.add("is-filtering-in");
          }
        }
      });

      if (etalaseCount) {
        etalaseCount.textContent = visible + " prestasi ditampilkan";
      }
      if (etalaseEmpty) {
        etalaseEmpty.hidden = visible > 0;
      }
    }

    etalaseBtns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        activeFilter = btn.getAttribute("data-etalase-filter") || "semua";
        etalaseBtns.forEach(function (b) {
          b.setAttribute("aria-pressed", String(b === btn));
        });
        applyEtalaseFilter(true);
      });
    });

    if (etalaseSearch) {
      etalaseSearch.addEventListener("input", function () {
        applyEtalaseFilter(true);
      });
    }

    if (etalaseReset) {
      etalaseReset.addEventListener("click", function () {
        activeFilter = "semua";
        if (etalaseSearch) etalaseSearch.value = "";
        etalaseBtns.forEach(function (b) {
          b.setAttribute("aria-pressed", String(b.getAttribute("data-etalase-filter") === "semua"));
        });
        applyEtalaseFilter(true);
      });
    }
  }

  // Scroll Reveal & Live DB Counter Roll-up (MOTION 2)
  const revealNodes = Array.from(document.querySelectorAll("[data-reveal]"));
  const countNodes = Array.from(document.querySelectorAll("[data-count]"));

  function animateCounter(el) {
    if (el.getAttribute("data-counted") === "1") return;
    el.setAttribute("data-counted", "1");
    const target = parseInt(el.getAttribute("data-count") || "0", 10);
    if (isNaN(target) || target <= 0 || prefersReducedMotion) {
      el.textContent = String(isNaN(target) ? el.textContent : target);
      return;
    }
    const start = performance.now();
    const duration = 680;
    function tick(now) {
      const progress = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = String(Math.round(target * eased));
      if (progress < 1) {
        window.requestAnimationFrame(tick);
      } else {
        el.textContent = String(target);
      }
    }
    window.requestAnimationFrame(tick);
  }

  if (revealNodes.length > 0 && "IntersectionObserver" in window && !prefersReducedMotion) {
    root.classList.add("js-motion");

    function revealNode(node) {
      if (node.classList.contains("is-visible")) return;
      node.classList.add("is-visible");
      node.querySelectorAll("[data-count]").forEach(animateCounter);
      if (node.hasAttribute("data-count")) {
        animateCounter(node);
      }
      revealObs.unobserve(node);
    }

    function revealInViewport() {
      revealNodes.forEach(function (node) {
        if (node.classList.contains("is-visible")) return;
        const rect = node.getBoundingClientRect();
        if (rect.top < window.innerHeight + 100 && rect.bottom > -100) {
          revealNode(node);
        }
      });
    }

    const revealObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          revealNode(entry.target);
        }
      });
    }, { threshold: 0.01, rootMargin: "120px 0px 120px 0px" });

    revealNodes.forEach(function (node) {
      const rect = node.getBoundingClientRect();
      if (rect.top < window.innerHeight * 1.05) {
        revealNode(node);
      } else {
        revealObs.observe(node);
      }
    });

    window.addEventListener("scroll", revealInViewport, { passive: true });
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
      anchor.addEventListener("click", function () {
        const targetId = (anchor.getAttribute("href") || "").slice(1);
        const section = targetId ? document.getElementById(targetId) : null;
        if (section) {
          section.querySelectorAll("[data-reveal]").forEach(revealNode);
        }
      });
    });
  } else {
    revealNodes.forEach(function (node) {
      node.classList.add("is-visible");
    });
    countNodes.forEach(animateCounter);
  }

  // Print report button
  document.querySelectorAll("[data-cetak]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      window.print();
    });
  });
})();
