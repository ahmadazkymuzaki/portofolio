/* ==========================================================================
   AHMAD AZKY MUZAKI - DYNAMIC PORTFOLIO FRONTEND INTERACTIONS
   Preserves Swiss Dark Grid animations, timeline tabs, stack filter & lightbox
   ========================================================================== */
(function () {
  "use strict";

  let motionPaused = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  let lastTriggerEl = null;

  document.addEventListener("DOMContentLoaded", function () {
    // 1. Theme Toggle
    const themeBtn = document.getElementById("btnThemeSwitch");
    if (themeBtn) {
      themeBtn.addEventListener("click", function () {
        const root = document.documentElement;
        const next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
        root.setAttribute("data-theme", next);
        this.textContent = next === "dark" ? "Theme: Dark" : "Theme: Light";
      });
    }

    // 2. Motion Toggle
    const motionBtn = document.getElementById("btnMotionSwitch");
    const cursorEl = document.getElementById("cursorFollower");
    if (motionBtn) {
      if (motionPaused) {
        motionBtn.setAttribute("aria-pressed", "true");
        motionBtn.textContent = "Motion: Off";
        if (cursorEl) cursorEl.classList.add("hidden-motion");
      }
      motionBtn.addEventListener("click", function () {
        motionPaused = !motionPaused;
        this.setAttribute("aria-pressed", String(motionPaused));
        this.textContent = motionPaused ? "Motion: Off" : "Motion: On";
        const reticle = document.getElementById("heroReticleBox");
        if (motionPaused && reticle) reticle.style.transform = "translate3d(0,0,0)";
        if (cursorEl) cursorEl.classList.toggle("hidden-motion", motionPaused);
      });
    }

    // 3. Mobile Navigation
    const mobBtn = document.getElementById("btnMobileMenu");
    const navList = document.getElementById("primaryNavList");
    if (mobBtn && navList) {
      mobBtn.addEventListener("click", function () {
        const open = navList.classList.toggle("is-open");
        this.setAttribute("aria-expanded", String(open));
      });
      navList.querySelectorAll("a").forEach((a) => {
        a.addEventListener("click", function () {
          if (navList.classList.contains("is-open")) {
            navList.classList.remove("is-open");
            mobBtn.setAttribute("aria-expanded", "false");
          }
        });
      });
    }

    // 4. Interactive Journey Timeline Tabs
    const journeyTabs = document.querySelectorAll("[data-journey-tab]");
    const journeyPanels = document.querySelectorAll("[data-journey-panel]");
    const journeyNodes = document.querySelectorAll("[data-journey-node]");
    journeyTabs.forEach((btn) => {
      btn.addEventListener("click", function () {
        const targetIdx = this.getAttribute("data-journey-tab");
        journeyTabs.forEach((t) =>
          t.setAttribute("aria-selected", String(t.getAttribute("data-journey-tab") === targetIdx))
        );
        journeyPanels.forEach((p) =>
          p.classList.toggle("hidden", p.getAttribute("data-journey-panel") !== targetIdx)
        );
        journeyNodes.forEach((n) =>
          n.classList.toggle("is-current", n.getAttribute("data-journey-node") === targetIdx)
        );
      });
    });

    // 5. Interactive Technology Stack Filter
    const stackBtns = document.querySelectorAll("[data-stack-filter]");
    const stackBands = document.querySelectorAll("[data-stack-band]");
    stackBtns.forEach((btn) => {
      btn.addEventListener("click", function () {
        const cat = this.getAttribute("data-stack-filter");
        stackBtns.forEach((b) =>
          b.setAttribute("aria-pressed", String(b.getAttribute("data-stack-filter") === cat))
        );
        stackBands.forEach((band) => {
          const match = cat === "All" || band.getAttribute("data-stack-band") === cat;
          band.classList.toggle("is-dimmed", !match);
        });
      });
    });

    // 6. Accessible Media Lightbox (<dialog>)
    const dlg = document.getElementById("mediaLightboxModal");
    const closeBtn = document.getElementById("btnCloseLightbox");
    if (dlg && closeBtn) {
      document.querySelectorAll("[data-lightbox-src]").forEach((trigger) => {
        trigger.addEventListener("click", function () {
          lastTriggerEl = this;
          document.getElementById("lightboxModalTitle").textContent =
            this.getAttribute("data-lightbox-title") || "Visual Preview";
          const img = document.getElementById("lightboxModalImg");
          img.src = this.getAttribute("data-lightbox-src");
          img.alt = this.getAttribute("data-lightbox-alt") || "";
          document.getElementById("lightboxModalCaption").textContent =
            this.getAttribute("data-lightbox-caption") || "";
          if (typeof dlg.showModal === "function") dlg.showModal();
          else dlg.setAttribute("open", "");
          closeBtn.focus();
        });
      });

      const closeFn = function () {
        if (typeof dlg.close === "function") dlg.close();
        else dlg.removeAttribute("open");
        if (lastTriggerEl && typeof lastTriggerEl.focus === "function") {
          lastTriggerEl.focus();
        }
      };
      closeBtn.addEventListener("click", closeFn);
      dlg.addEventListener("click", function (e) {
        if (e.target === dlg) closeFn();
      });
    }

    // 7. Scroll Reveal, Active Navbar Highlight & Subtle Parallax
    if (!motionPaused) {
      document.documentElement.classList.add("js-motion-ready");
      const revealEls = document.querySelectorAll(".reveal-block");
      if ("IntersectionObserver" in window) {
        revealEls.forEach((el) => el.classList.add("is-pending"));
        const io = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                entry.target.classList.remove("is-pending");
                io.unobserve(entry.target);
              }
            });
          },
          { threshold: 0.08 }
        );
        revealEls.forEach((el) => io.observe(el));
      }
    }

    const sections = document.querySelectorAll("main section[id]");
    const navLinks = document.querySelectorAll(".primary-nav-list a");
    if (sections.length && navLinks.length) {
      window.addEventListener(
        "scroll",
        function () {
          let currentId = sections[0].id;
          const scrollPos = window.scrollY + 150;
          sections.forEach((sec) => {
            if (sec.offsetTop <= scrollPos) currentId = sec.id;
          });
          navLinks.forEach((link) => {
            link.classList.toggle("active-nav", link.getAttribute("href") === "#" + currentId);
          });
        },
        { passive: true }
      );
    }

    let smoothScrollY = window.scrollY;
    const reticle = document.getElementById("heroReticleBox");
    let mouseX = -100,
      mouseY = -100,
      curX = -100,
      curY = -100;

    if (window.matchMedia("(pointer: fine)").matches && cursorEl) {
      window.addEventListener(
        "mousemove",
        function (e) {
          mouseX = e.clientX;
          mouseY = e.clientY;
          if (!motionPaused) cursorEl.classList.add("active");
        },
        { passive: true }
      );
    }

    function animate() {
      if (!motionPaused) {
        smoothScrollY += (window.scrollY - smoothScrollY) * 0.1;
        if (reticle && window.innerWidth > 900 && smoothScrollY < 900) {
          reticle.style.transform = `translate3d(0, ${smoothScrollY * -0.045}px, 0)`;
        }
        if (cursorEl && cursorEl.classList.contains("active")) {
          curX += (mouseX - curX) * 0.22;
          curY += (mouseY - curY) * 0.22;
          cursorEl.style.transform = `translate3d(${curX - 13}px, ${curY - 13}px, 0)`;
        }
      }
      requestAnimationFrame(animate);
    }
    requestAnimationFrame(animate);
  });
})();
