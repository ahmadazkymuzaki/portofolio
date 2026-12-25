/* ==========================================================================
   AHMAD AZKY MUZAKI - DYNAMIC PORTFOLIO FRONTEND INTERACTIONS
   Preserves Swiss Dark Grid animations, timeline tabs, stack filter & lightbox
   ========================================================================== */
(function () {
  "use strict";

  let lastTriggerEl = null;
  let lenis = null;

  document.addEventListener("DOMContentLoaded", function () {
    // 1. Theme Toggle (Icon-only control with localStorage persistence)
    const rootEl = document.documentElement;
    try {
      const savedTheme = localStorage.getItem("azky_theme_pref");
      if (savedTheme === "dark" || savedTheme === "light") {
        rootEl.setAttribute("data-theme", savedTheme);
      }
    } catch (e) {}

    const themeBtn = document.getElementById("btnThemeSwitch");
    if (themeBtn) {
      const syncAria = function () {
        const current = rootEl.getAttribute("data-theme") === "light" ? "light" : "dark";
        const label = current === "dark" ? "Switch to light theme" : "Switch to dark theme";
        themeBtn.setAttribute("aria-label", label);
        themeBtn.setAttribute("title", label);
      };
      syncAria();

      themeBtn.addEventListener("click", function () {
        const next = rootEl.getAttribute("data-theme") === "dark" ? "light" : "dark";
        rootEl.setAttribute("data-theme", next);
        try {
          localStorage.setItem("azky_theme_pref", next);
        } catch (e) {}
        syncAria();
      });
    }

    // 3. Mobile Navigation (Toggles clean overlay drawer & hamburger/close icon)
    const mobBtn = document.getElementById("btnMobileMenu");
    const navContainer = document.getElementById("primaryNavContainer");
    const navList = document.getElementById("primaryNavList");
    if (mobBtn && navContainer && navList) {
      const closeNav = function () {
        navContainer.classList.remove("is-open");
        navList.classList.remove("is-open");
        mobBtn.setAttribute("aria-expanded", "false");
      };

      mobBtn.addEventListener("click", function () {
        const open = navContainer.classList.toggle("is-open");
        navList.classList.toggle("is-open", open);
        this.setAttribute("aria-expanded", String(open));
      });

      navList.querySelectorAll("a").forEach((a) => {
        a.addEventListener("click", closeNav);
      });

      document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && navContainer.classList.contains("is-open")) {
          closeNav();
          mobBtn.focus();
        }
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
          if (lenis) lenis.stop();
        });
      });

      const closeFn = function () {
        if (typeof dlg.close === "function") dlg.close();
        else dlg.removeAttribute("open");
        if (lastTriggerEl && typeof lastTriggerEl.focus === "function") {
          lastTriggerEl.focus();
        }
      };
      dlg.addEventListener("close", function () {
        if (lenis) lenis.start();
      });
      closeBtn.addEventListener("click", closeFn);
      dlg.addEventListener("click", function (e) {
        if (e.target === dlg) closeFn();
      });
    }

    // 7. Motion. The "motion" class is set in <head> and is absent for reduced-motion visitors.
    if (rootEl.classList.contains("motion")) {
      setupSmoothScroll();
      setupReveals();
      setupCursor();
    }
    setupScrollScene();
    window.portfolioReady = true;
  });

  // Share of the frame height an image may travel. Must stay below its overscan in styles.css.
  const PARALLAX_RANGE = { photo: 0.065, drawing: 0.04, screenshot: 0.03, backdrop: 0.13 };
  const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
  const hasMouse = () => window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  const motionOn = () => document.documentElement.classList.contains("motion");

  // Touch devices keep their native scrolling, which is already smooth.
  function setupSmoothScroll() {
    if (typeof window.Lenis !== "function" || !hasMouse()) return;
    lenis = new window.Lenis({ autoRaf: true, lerp: 0.095, anchors: true });
  }

  function splitWords(root) {
    const words = [];
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    const textNodes = [];
    while (walker.nextNode()) textNodes.push(walker.currentNode);

    textNodes.forEach((node) => {
      const parts = node.textContent.split(/(\s+)/);
      const fragment = document.createDocumentFragment();
      parts.forEach((part) => {
        if (!part.trim()) {
          if (part) fragment.append(" ");
          return;
        }
        const word = document.createElement("span");
        word.className = "word";
        word.style.setProperty("--i", words.length);
        word.textContent = part;
        words.push(word);
        fragment.append(word);
      });
      node.replaceWith(fragment);
    });
    return words;
  }

  function setupReveals() {
    document.querySelectorAll("[data-reveal-children]").forEach((parent) => {
      Array.from(parent.children).forEach((child) => child.setAttribute("data-reveal", ""));
      parent.classList.add("is-split");
    });
    document.querySelectorAll('[data-split="title"]').forEach(splitWords);

    const targets = document.querySelectorAll('[data-reveal], [data-split="title"]');
    if (!("IntersectionObserver" in window)) {
      targets.forEach((el) => el.classList.add("is-in"));
      return;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        // Items that enter together are staggered; anything already scrolled past shows at once.
        let order = 0;
        entries.forEach((entry) => {
          const isPast = entry.boundingClientRect.bottom < 0;
          if (!entry.isIntersecting && !isPast) return;
          const delay = isPast ? 0 : Math.min(order++ * 70, 560);
          entry.target.style.setProperty("--delay", delay + "ms");
          entry.target.classList.add("is-in");
          observer.unobserve(entry.target);
        });
      },
      { rootMargin: "0px 0px -10% 0px" }
    );
    targets.forEach((el) => observer.observe(el));
  }

  // Runs one update per frame while the page scrolls, using positions measured in advance.
  function setupScrollScene() {
    const animated = motionOn();
    const header = document.querySelector(".site-header");
    const navLinks = Array.from(document.querySelectorAll(".primary-nav-list a"));
    const sections = Array.from(document.querySelectorAll("main section[id]"));
    const hero = document.getElementById("hero");
    const backdrop = animated ? document.querySelector("[data-backdrop]") : null;
    const drifters = animated ? Array.from(document.querySelectorAll("[data-drift]")) : [];
    const frames = animated ? Array.from(document.querySelectorAll("[data-parallax-frame]")) : [];
    const timeline = document.querySelector("[data-timeline]");
    const nodes = timeline ? Array.from(timeline.querySelectorAll("[data-journey-node]")) : [];
    const quote = animated ? document.querySelector('[data-split="scroll"]') : null;
    const quoteWords = quote ? splitWords(quote) : [];

    let viewH = 0;
    let maxScroll = 0;
    let sectionTops = [];
    let heroHeight = 0;
    let frameBoxes = [];
    let track = null;
    let quoteBox = null;
    let ticking = false;

    const boxOf = (el) => {
      const rect = el.getBoundingClientRect();
      return { top: rect.top + window.scrollY, height: rect.height };
    };

    function measure() {
      viewH = window.innerHeight;
      maxScroll = document.documentElement.scrollHeight - viewH;
      sectionTops = sections.map((el) => ({ id: el.id, top: boxOf(el).top }));
      heroHeight = hero ? hero.offsetHeight : 0;
      frameBoxes = frames.map((el) => Object.assign(boxOf(el), {
        img: el.querySelector("img"),
        range: PARALLAX_RANGE[el.dataset.parallaxFrame] || PARALLAX_RANGE.photo,
      }));
      if (timeline) {
        track = boxOf(timeline);
        track.nodeOffsets = nodes.map((node) => node.offsetTop);
      }
      if (quote) quoteBox = boxOf(quote);
      requestUpdate();
    }

    function update() {
      ticking = false;
      const y = window.scrollY;

      if (sectionTops.length && navLinks.length) {
        const line = y + (header ? header.offsetHeight : 0) + 82;
        let currentId = sectionTops[0].id;
        sectionTops.forEach((s) => {
          if (s.top <= line) currentId = s.id;
        });
        navLinks.forEach((link) => {
          link.classList.toggle("active-nav", link.getAttribute("href") === "#" + currentId);
        });
      }

      if (track) {
        const progress = animated ? clamp((y + viewH * 0.7 - track.top) / track.height, 0, 1) : 0;
        timeline.style.setProperty("--draw", progress.toFixed(4));
        nodes.forEach((node, i) => {
          node.classList.toggle("is-lit", animated && progress * track.height >= track.nodeOffsets[i] + 10);
        });
      }

      if (!animated) return;

      if (backdrop) backdrop.style.transform = `translate3d(0, ${-((y * 0.35) % 220)}px, 0)`;

      if (y <= heroHeight + 100) {
        const strength = window.innerWidth > 760 ? 1 : 0;
        drifters.forEach((el) => {
          el.style.transform = `translate3d(0, ${y * parseFloat(el.dataset.drift) * strength}px, 0)`;
        });
      }

      frameBoxes.forEach((box) => {
        if (!box.img || y + viewH < box.top - 100 || y > box.top + box.height + 100) return;
        const travel = (y + viewH / 2 - (box.top + box.height / 2)) / ((viewH + box.height) / 2);
        box.img.style.translate = `0 ${(clamp(travel, -1, 1) * box.height * box.range).toFixed(1)}px`;
      });

      if (quoteBox) {
        const start = quoteBox.top - viewH * 0.85;
        const end = Math.min(quoteBox.top + quoteBox.height - viewH * 0.55, maxScroll - 40);
        const lit = Math.ceil(clamp((y - start) / Math.max(1, end - start), 0, 1) * quoteWords.length);
        quoteWords.forEach((word, i) => word.classList.toggle("is-lit", i < lit));
      }
    }

    function requestUpdate() {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(update);
    }

    window.addEventListener("scroll", requestUpdate, { passive: true });
    window.addEventListener("resize", measure);
    window.addEventListener("load", measure);
    if ("ResizeObserver" in window) new ResizeObserver(measure).observe(document.body);
    measure();
  }

  function setupCursor() {
    if (!hasMouse()) return;

    const glow = document.createElement("div");
    const ring = document.createElement("div");
    glow.className = "cursor-glow";
    ring.className = "cursor-ring";
    [glow, ring].forEach((el) => {
      el.setAttribute("aria-hidden", "true");
      document.body.append(el);
    });

    const followers = [
      { el: glow, x: 0, y: 0, ease: 0.085 },
      { el: ring, x: 0, y: 0, ease: 0.2 },
    ];
    const targetSelector = 'a[href], button, [role="tab"], .gallery-img-box, .project-preview-box';
    let mouseX = 0;
    let mouseY = 0;
    let visible = false;
    let running = false;
    let lastTime = 0;

    function setVisible(next) {
      visible = next;
      followers.forEach((f) => f.el.classList.toggle("is-visible", next));
    }

    function frame(time) {
      // Scaled by elapsed time so 60 Hz and 144 Hz screens feel the same.
      const steps = Math.min((time - lastTime) / 16.67, 4);
      lastTime = time;
      let moving = false;
      followers.forEach((f) => {
        const pull = 1 - Math.pow(1 - f.ease, steps);
        f.x += (mouseX - f.x) * pull;
        f.y += (mouseY - f.y) * pull;
        if (Math.abs(mouseX - f.x) + Math.abs(mouseY - f.y) > 0.2) moving = true;
        f.el.style.transform = `translate3d(${f.x}px, ${f.y}px, 0)`;
      });
      running = moving;
      if (moving) requestAnimationFrame(frame);
    }

    window.addEventListener(
      "pointermove",
      (e) => {
        if (e.pointerType !== "mouse") return;
        mouseX = e.clientX;
        mouseY = e.clientY;
        if (!visible) {
          followers.forEach((f) => {
            f.x = mouseX;
            f.y = mouseY;
          });
          setVisible(true);
        }
        ring.classList.toggle("is-over-target", Boolean(e.target.closest && e.target.closest(targetSelector)));
        if (!running) {
          running = true;
          lastTime = performance.now();
          requestAnimationFrame(frame);
        }
      },
      { passive: true }
    );
    document.documentElement.addEventListener("pointerleave", () => setVisible(false));
  }
})();
