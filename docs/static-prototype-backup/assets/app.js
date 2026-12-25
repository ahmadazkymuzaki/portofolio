/* ==========================================================================
   AHMAD AZKY MUZAKI - INTERACTIVE PORTFOLIO & CONTENT MANAGER ENGINE
   Reads from window.PORTFOLIO_DEFAULT_DATA (data/portfolio-data.js) + localStorage
   ========================================================================== */

(function () {
  "use strict";

  const STORAGE_KEY = "azky_founder_portfolio_v1";
  const INBOX_KEY = "azky_founder_inbox_v1";

  let appData = null;
  let inboxItems = [];
  let activeJourneyIdx = 3; // Default focus: 2025 - Present
  let activeStackFilter = "All";
  let pendingProfilePhoto = "";
  let pendingGalleryPhoto = "";
  let motionPaused = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  let lastTriggerEl = null;

  function esc(str) {
    return String(str || "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  /* Technical Architectural SVG Previews (Honest, clean system schematics) */
  function makePortraitPlaceholderSvg() {
    const svg = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 440 550' width='440' height='550'>
      <rect width='440' height='550' fill='#11161d'/>
      <line x1='0' y1='110' x2='440' y2='110' stroke='#1e2631' stroke-width='1'/>
      <line x1='0' y1='440' x2='440' y2='440' stroke='#1e2631' stroke-width='1'/>
      <line x1='80' y1='0' x2='80' y2='550' stroke='#1e2631' stroke-width='1'/>
      <line x1='360' y1='0' x2='360' y2='550' stroke='#1e2631' stroke-width='1'/>
      <circle cx='220' cy='215' r='64' fill='#1a232e' stroke='#38bdf8' stroke-width='1.5'/>
      <path d='M110 440 C110 355 330 355 330 440 Z' fill='#1a232e' stroke='#313e4f' stroke-width='1.5'/>
      <text x='220' y='225' text-anchor='middle' fill='#f2f5f8' font-family='monospace' font-size='28' font-weight='bold'>AZ</text>
      <text x='220' y='492' text-anchor='middle' fill='#94a3b5' font-family='monospace' font-size='12'>[PROFILE PHOTO PLACEHOLDER]</text>
    </svg>`;
    return "data:image/svg+xml;utf8," + encodeURIComponent(svg);
  }

  function makeProjectSchematicSvg(type, number, title) {
    const label = esc(String(title || "").toUpperCase());
    const num = esc(number);
    let graphic = "";

    if (type === "billing") {
      graphic = `<rect x='40' y='65' width='180' height='110' fill='#141c26' stroke='#38bdf8' stroke-width='1.5'/>
        <rect x='255' y='65' width='265' height='50' fill='#141c26' stroke='#313e4f'/>
        <rect x='255' y='125' width='265' height='50' fill='#141c26' stroke='#313e4f'/>
        <line x1='220' y1='120' x2='255' y2='90' stroke='#38bdf8' stroke-width='1.5'/>
        <line x1='220' y1='120' x2='255' y2='150' stroke='#38bdf8' stroke-width='1.5'/>
        <text x='56' y='100' fill='#f2f5f8' font-family='monospace' font-size='12'>PPPoE / MIKROTIK</text>
        <text x='56' y='125' fill='#94a3b5' font-family='monospace' font-size='11'>OLT + GENIEACS</text>
        <text x='272' y='95' fill='#f2f5f8' font-family='monospace' font-size='11'>PAYMENT GATEWAY</text>
        <text x='272' y='155' fill='#f2f5f8' font-family='monospace' font-size='11'>WHATSAPP NOTIFICATION</text>`;
    } else if (type === "fiber") {
      graphic = `<circle cx='95' cy='125' r='22' fill='#141c26' stroke='#38bdf8' stroke-width='2'/>
        <circle cx='255' cy='95' r='18' fill='#141c26' stroke='#f2f5f8' stroke-width='1.5'/>
        <circle cx='255' cy='160' r='18' fill='#141c26' stroke='#f2f5f8' stroke-width='1.5'/>
        <circle cx='430' cy='80' r='13' fill='#141c26' stroke='#38bdf8'/>
        <circle cx='430' cy='128' r='13' fill='#141c26' stroke='#38bdf8'/>
        <circle cx='430' cy='175' r='13' fill='#141c26' stroke='#38bdf8'/>
        <line x1='117' y1='120' x2='237' y2='97' stroke='#38bdf8' stroke-width='1.5'/>
        <line x1='117' y1='130' x2='237' y2='158' stroke='#38bdf8' stroke-width='1.5'/>
        <line x1='273' y1='95' x2='417' y2='80' stroke='#94a3b5'/>
        <line x1='273' y1='98' x2='417' y2='128' stroke='#94a3b5'/>
        <line x1='273' y1='160' x2='417' y2='175' stroke='#94a3b5'/>
        <text x='83' y='129' fill='#f2f5f8' font-family='monospace' font-size='11'>ODC</text>
        <text x='244' y='99' fill='#f2f5f8' font-family='monospace' font-size='10'>ODP</text>
        <text x='452' y='132' fill='#94a3b5' font-family='monospace' font-size='11'>ONT</text>`;
    } else if (type === "monitoring") {
      graphic = `<rect x='45' y='70' width='470' height='115' fill='#121821' stroke='#313e4f'/>
        <polyline points='65,155 135,130 195,142 265,98 335,118 405,88 485,104' fill='none' stroke='#38bdf8' stroke-width='2'/>
        <text x='65' y='94' fill='#94a3b5' font-family='monospace' font-size='11'>ZTE OLT / ONU OPTICAL SIGNAL TELEMETRY</text>`;
    } else if (type === "saas") {
      graphic = `<rect x='55' y='70' width='135' height='110' fill='#141c26' stroke='#38bdf8'/>
        <rect x='212' y='70' width='135' height='110' fill='#141c26' stroke='#313e4f'/>
        <rect x='370' y='70' width='135' height='110' fill='#141c26' stroke='#313e4f'/>
        <text x='75' y='128' fill='#f2f5f8' font-family='monospace' font-size='11'>TENANT 01</text>
        <text x='232' y='128' fill='#94a3b5' font-family='monospace' font-size='11'>TENANT 02</text>
        <text x='390' y='128' fill='#94a3b5' font-family='monospace' font-size='11'>TENANT 03</text>`;
    } else {
      graphic = `<rect x='60' y='75' width='440' height='100' fill='#141c26' stroke='#38bdf8'/>
        <line x1='205' y1='75' x2='205' y2='175' stroke='#313e4f'/>
        <line x1='355' y1='75' x2='355' y2='175' stroke='#313e4f'/>
        <text x='86' y='130' fill='#f2f5f8' font-family='monospace' font-size='11'>CONNECTIVITY</text>
        <text x='244' y='130' fill='#f2f5f8' font-family='monospace' font-size='11'>SOFTWARE</text>
        <text x='388' y='130' fill='#f2f5f8' font-family='monospace' font-size='11'>CONSULTING</text>`;
    }

    const svg = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 560 340' width='560' height='340'>
      <rect width='560' height='340' fill='#0c1015'/>
      <rect x='16' y='16' width='528' height='308' fill='none' stroke='#1e2631'/>
      <text x='36' y='44' fill='#38bdf8' font-family='monospace' font-size='12'>PROJECT ${num} // ARCHITECTURE PREVIEW</text>
      ${graphic}
      <line x1='36' y1='255' x2='524' y2='255' stroke='#1e2631'/>
      <text x='36' y='286' fill='#f2f5f8' font-family='sans-serif' font-size='15' font-weight='bold'>${label}</text>
      <text x='36' y='306' fill='#94a3b5' font-family='monospace' font-size='11'>[REPLACEABLE PREVIEW IMAGE IN CONFIG / CMS]</text>
    </svg>`;
    return "data:image/svg+xml;utf8," + encodeURIComponent(svg);
  }

  function makeGalleryPlaceholderSvg(idx, tag) {
    const svg = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 640 400' width='640' height='400'>
      <rect width='640' height='400' fill='#0e1319'/>
      <path d='M0 280 Q 160 190 320 250 T 640 195 L 640 400 L 0 400 Z' fill='#16202b'/>
      <path d='M0 330 Q 220 245 430 305 T 640 270 L 640 400 L 0 400 Z' fill='#1e2b3a'/>
      <circle cx='490' cy='115' r='34' fill='none' stroke='#38bdf8' stroke-width='1.5'/>
      <text x='32' y='46' fill='#38bdf8' font-family='monospace' font-size='12'>FRAME 0${idx + 1} // ${esc(String(tag || "").toUpperCase())}</text>
      <text x='32' y='366' fill='#94a3b5' font-family='monospace' font-size='12'>[GALLERY PLACEHOLDER - UPLOAD REAL PHOTO IN CMS]</text>
    </svg>`;
    return "data:image/svg+xml;utf8," + encodeURIComponent(svg);
  }

  /* State Initialization */
  function loadPortfolioState() {
    const base = JSON.parse(JSON.stringify(window.PORTFOLIO_DEFAULT_DATA));
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved) {
        const parsed = JSON.parse(saved);
        appData = Object.assign(base, parsed);
      } else {
        appData = base;
      }
    } catch (e) {
      appData = base;
    }

    try {
      const savedInbox = localStorage.getItem(INBOX_KEY);
      inboxItems = savedInbox ? JSON.parse(savedInbox) : [];
    } catch (e) {
      inboxItems = [];
    }

    applyAccentPreset(appData.meta.accentPreset || "electric-blue");
  }

  function savePortfolioState() {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(appData));
      return true;
    } catch (e) {
      showGalleryError("Storage limit reached.", "Use an image smaller than 2 MB or export your config file.");
      return false;
    }
  }

  function applyAccentPreset(preset) {
    document.documentElement.setAttribute("data-accent", preset);
    if (appData && appData.meta) {
      appData.meta.accentPreset = preset;
    }
  }

  /* Render Sections */
  function renderHero() {
    const p = appData.profile;
    document.getElementById("brandMonogram").textContent = p.monogram;
    document.getElementById("brandFullName").textContent = p.fullName.toUpperCase();
    document.getElementById("heroStatusRole").textContent = p.statusRole;
    document.getElementById("heroHeadline1").textContent = p.headlineLine1;
    document.getElementById("heroHeadline2").textContent = p.headlineLine2 + " ";
    document.getElementById("heroHeadlineAccent").textContent = p.headlineAccent;
    document.getElementById("heroSubheadline").textContent = p.subheadline;

    const imgEl = document.getElementById("heroProfileImg");
    imgEl.src = p.photoUrl || makePortraitPlaceholderSvg();
    imgEl.alt = p.photoUrl
      ? "Foto profil profesional " + p.fullName
      : "Placeholder foto profil profesional " + p.fullName;

    document.getElementById("portraitTagLabel").textContent = p.photoUrl
      ? p.fullName
      : p.photoPlaceholderLabel;

    const rail = document.getElementById("heroMetaRail");
    const eduHtml = p.education
      .map((e) => `<div class="meta-sub"><strong>${esc(e.school)}</strong> (${esc(e.program)}, ${esc(e.period)})</div>`)
      .join("");

    rail.innerHTML = `
      <div class="meta-item">
        <span class="meta-key mono">IDENTITY</span>
        <div class="meta-val">${esc(p.fullName)}</div>
      </div>
      <div class="meta-item">
        <span class="meta-key mono">CURRENT VENTURE</span>
        <div class="meta-val">${esc(p.statusRole)}</div>
      </div>
      <div class="meta-item">
        <span class="meta-key mono">EDUCATION PATH</span>
        ${eduHtml}
      </div>
      <div class="meta-item">
        <span class="meta-key mono">LOCATION</span>
        <div class="meta-val">${esc(p.location)}</div>
      </div>
    `;
  }

  function renderAbout() {
    const a = appData.about;
    document.getElementById("aboutTitle").textContent = a.title;

    document.getElementById("positioningList").innerHTML = appData.profile.positioning
      .map((pos, idx) => `<li><span>${esc(pos)}</span><span class="mono">0${idx + 1}</span></li>`)
      .join("");

    document.getElementById("aboutNarrative").innerHTML = a.paragraphs
      .map((para) => `<p>${esc(para)}</p>`)
      .join("");

    document.getElementById("aboutPillars").innerHTML = a.highlights
      .map(
        (h) => `
        <div>
          <h3 style="font-size:1rem;font-weight:800;margin-bottom:6px;">${esc(h.label)}</h3>
          <p style="font-size:0.88rem;color:var(--text-secondary);">${esc(h.detail)}</p>
        </div>
      `
      )
      .join("");
  }

  function renderJourney() {
    const j = appData.journey;
    document.getElementById("journeyTitle").textContent = j.title;
    document.getElementById("journeyNote").textContent = j.note;

    const tabs = document.getElementById("journeyTabs");
    tabs.innerHTML = j.items
      .map(
        (item, idx) => `
        <button
          type="button"
          role="tab"
          id="jtab-${idx}"
          aria-selected="${idx === activeJourneyIdx}"
          aria-controls="journeySpotlight"
          class="timeline-tab-btn"
          data-jidx="${idx}"
        >
          <div class="mono" style="font-size:0.76rem;color:var(--accent-text);margin-bottom:4px;">${esc(item.period)}</div>
          <div style="font-weight:800;font-size:0.95rem;">${esc(item.title)}</div>
        </button>
      `
      )
      .join("");

    tabs.querySelectorAll(".timeline-tab-btn").forEach((btn) => {
      btn.addEventListener("click", function () {
        activeJourneyIdx = Number(this.getAttribute("data-jidx"));
        renderJourney();
      });
    });

    const active = j.items[activeJourneyIdx] || j.items[0];
    const spot = document.getElementById("journeySpotlight");
    spot.setAttribute("aria-labelledby", `jtab-${activeJourneyIdx}`);
    spot.innerHTML = `
      <span class="mono" style="font-size:0.8rem;color:var(--accent-text);">${esc(active.period)}</span>
      <h3 style="font-size:1.55rem;font-weight:800;margin:8px 0 16px;">${esc(active.title)}</h3>
      <ul style="list-style:none;display:flex;flex-direction:column;gap:12px;">
        ${active.points
          .map(
            (pt) =>
              `<li style="padding-left:16px;border-left:2px solid var(--accent);color:var(--text-secondary);">${esc(pt)}</li>`
          )
          .join("")}
      </ul>
    `;

    document.getElementById("journeyTrack").innerHTML = j.items
      .map(
        (item, idx) => `
        <div class="track-node ${idx === activeJourneyIdx ? "is-current" : ""}">
          <div class="mono" style="font-size:0.76rem;color:var(--accent-text);">${esc(item.period)}</div>
          <div style="font-weight:700;margin-bottom:4px;">${esc(item.title)}</div>
          <p style="font-size:0.86rem;color:var(--text-secondary);">${esc(item.points[0] || "")}</p>
        </div>
      `
      )
      .join("");
  }

  function renderWhatIDo() {
    const w = appData.whatIDo;
    document.getElementById("whatIDoTitle").textContent = w.title;
    document.getElementById("domainsMatrix").innerHTML = w.domains
      .map(
        (d) => `
        <article class="domain-cell">
          <span class="mono" style="font-size:0.78rem;color:var(--accent-text);">${esc(d.index)}</span>
          <h3 style="font-size:1.35rem;font-weight:800;margin:8px 0 10px;">${esc(d.title)}</h3>
          <p style="font-size:0.92rem;color:var(--text-secondary);">${esc(d.summary)}</p>
          <ul class="domain-list">
            ${d.items.map((it) => `<li>${esc(it)}</li>`).join("")}
          </ul>
        </article>
      `
      )
      .join("");
  }

  function renderProjects() {
    const wrap = document.getElementById("projectsContainer");
    wrap.innerHTML = appData.projects
      .map((proj) => {
        const previewSrc =
          proj.imageUrl || makeProjectSchematicSvg(proj.diagramType, proj.number, proj.title);
        const linkBtn = proj.externalUrl
          ? `<a href="${esc(proj.externalUrl)}" target="_blank" rel="noopener noreferrer" class="btn btn-compact">Visit Project</a>`
          : "";

        return `
          <article class="project-row">
            <div class="project-num mono">${esc(proj.number)}</div>
            <div class="project-preview-box">
              <img
                src="${previewSrc}"
                alt="Pratinjau arsitektur proyek ${esc(proj.title)}"
                width="560"
                height="340"
                loading="lazy"
              />
            </div>
            <div class="project-content-col">
              <div class="project-top-meta">
                <span class="mono" style="font-size:0.76rem;color:var(--text-secondary);">${esc(proj.category)}</span>
                <span class="status-tag mono">${esc(proj.status)}</span>
              </div>
              <h3 style="font-size:1.5rem;font-weight:800;margin-bottom:8px;">${esc(proj.title)}</h3>
              <p style="color:var(--text-secondary);font-size:0.95rem;margin-bottom:10px;">${esc(proj.overview)}</p>
              <div style="font-size:0.85rem;"><strong>Role:</strong> <span style="color:var(--text-secondary);">${esc(proj.role)}</span></div>
              <ul class="stack-tags-inline mono" aria-label="Teknologi ${esc(proj.title)}">
                ${proj.stack.map((s) => `<li>${esc(s)}</li>`).join("")}
              </ul>
              <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:14px;">
                <button type="button" class="btn btn-compact btn-open-project" data-pid="${esc(proj.id)}">
                  Inspect Project Details
                </button>
                ${linkBtn}
              </div>
            </div>
          </article>
        `;
      })
      .join("");

    wrap.querySelectorAll(".btn-open-project").forEach((btn) => {
      btn.addEventListener("click", function () {
        openProjectModal(this.getAttribute("data-pid"), this);
      });
    });
  }

  function renderTechStack() {
    const ts = appData.techStack;
    document.getElementById("stackTitle").textContent = ts.title;
    document.getElementById("stackSubtitle").textContent = ts.subtitle;

    const categories = ["All"].concat(ts.groups.map((g) => g.category));
    const filterBar = document.getElementById("stackFilterBar");
    filterBar.innerHTML = categories
      .map(
        (cat) => `
        <button
          type="button"
          class="btn btn-compact stack-filter-btn"
          aria-pressed="${cat === activeStackFilter}"
          data-scat="${esc(cat)}"
        >
          ${esc(cat)}
        </button>
      `
      )
      .join("");

    filterBar.querySelectorAll(".stack-filter-btn").forEach((btn) => {
      btn.addEventListener("click", function () {
        activeStackFilter = this.getAttribute("data-scat");
        renderTechStack();
      });
    });

    document.getElementById("techWallContainer").innerHTML = ts.groups
      .map((grp) => {
        const dimmed = activeStackFilter !== "All" && activeStackFilter !== grp.category;
        return `
          <div class="tech-band ${dimmed ? "is-dimmed" : ""}">
            <div class="mono" style="font-size:0.8rem;color:var(--accent-text);font-weight:700;">
              ${esc(grp.category.toUpperCase())}
            </div>
            <ul class="tech-items-flow">
              ${grp.items
                .map(
                  (item) => `
                  <li class="tech-word">
                    <span>${esc(item)}</span>
                    <span class="tech-word-sep mono" aria-hidden="true">/</span>
                  </li>
                `
                )
                .join("")}
            </ul>
          </div>
        `;
      })
      .join("");
  }

  function renderBeyondTech() {
    const b = appData.beyondTech;
    document.getElementById("beyondTitle").textContent = b.title;
    document.getElementById("beyondIntro").textContent = b.intro;

    document.getElementById("beyondInterestsList").innerHTML = b.interests
      .map(
        (it, idx) => `
        <li>
          <div style="display:flex;justify-content:space-between;align-items:baseline;gap:8px;">
            <strong style="font-size:1.02rem;">${esc(it.title)}</strong>
            <span class="mono" style="font-size:0.75rem;color:var(--accent-text);">0${idx + 1}</span>
          </div>
          <p style="font-size:0.88rem;color:var(--text-secondary);margin-top:4px;">${esc(it.detail)}</p>
        </li>
      `
      )
      .join("");

    renderGalleryGrid();
  }

  function renderGalleryGrid() {
    const grid = document.getElementById("beyondGalleryGrid");
    const emptyEl = document.getElementById("galleryEmptyState");
    const items = appData.beyondTech.gallery || [];

    if (items.length === 0) {
      grid.innerHTML = "";
      emptyEl.classList.remove("hidden");
      return;
    }

    emptyEl.classList.add("hidden");
    grid.innerHTML = items
      .map((g, idx) => {
        const src = g.imageUrl || makeGalleryPlaceholderSvg(idx, g.tag);
        return `
          <figure class="gallery-item">
            <div class="gallery-img-box">
              <img src="${src}" alt="${esc(g.title)}" width="640" height="400" loading="lazy" />
            </div>
            <figcaption style="padding:14px 16px;">
              <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px;">
                <span class="mono" style="font-size:0.74rem;color:var(--accent-text);">${esc(g.tag)}</span>
                <button type="button" class="btn btn-compact btn-view-photo" data-gid="${esc(g.id)}">View Full</button>
              </div>
              <strong style="font-size:0.95rem;display:block;">${esc(g.title)}</strong>
              <p style="font-size:0.83rem;color:var(--text-secondary);margin-top:4px;">${esc(g.caption)}</p>
            </figcaption>
          </figure>
        `;
      })
      .join("");

    grid.querySelectorAll(".btn-view-photo").forEach((btn) => {
      btn.addEventListener("click", function () {
        openGalleryLightbox(this.getAttribute("data-gid"), this);
      });
    });
  }

  function renderPhilosophy() {
    const ph = appData.philosophy;
    document.getElementById("philosophyHeadline").textContent = ph.headline;
    document.getElementById("philosophyBody").innerHTML = ph.paragraphs
      .map((p) => `<p>${esc(p)}</p>`)
      .join("");
  }

  function renderContact() {
    const c = appData.contact;
    document.getElementById("contactHeadline").textContent = c.headline;
    document.getElementById("contactSubtitle").textContent = c.subtitle;

    const wrap = document.getElementById("contactChannelsList");
    wrap.innerHTML = c.channels
      .map((ch) => {
        const actionHtml = ch.url
          ? `<a href="${esc(ch.url)}" target="_blank" rel="noopener noreferrer" class="btn btn-compact">Open Link</a>`
          : `<button type="button" class="btn btn-compact btn-edit-channel" data-cid="${esc(ch.id)}">Set Link in CMS</button>`;

        return `
          <div class="channel-row">
            <div>
              <div class="mono" style="font-size:0.74rem;color:var(--text-secondary);">${esc(ch.label.toUpperCase())}</div>
              <div style="font-weight:700;font-size:0.94rem;">${esc(ch.value)}</div>
            </div>
            ${actionHtml}
          </div>
        `;
      })
      .join("");

    wrap.querySelectorAll(".btn-edit-channel").forEach((btn) => {
      btn.addEventListener("click", function () {
        openCmsDrawer("links", this);
      });
    });
  }

  /* Project Specification Modal & Lightbox */
  function openProjectModal(projectId, triggerEl) {
    const proj = appData.projects.find((p) => p.id === projectId);
    if (!proj) return;
    lastTriggerEl = triggerEl || document.activeElement;
    const dlg = document.getElementById("projectDetailModal");
    const previewSrc =
      proj.imageUrl || makeProjectSchematicSvg(proj.diagramType, proj.number, proj.title);

    document.getElementById("projModalTitle").textContent =
      proj.number + " / " + proj.title;
    document.getElementById("projModalBody").innerHTML = `
      <div style="border:1px solid var(--border-grid);margin-bottom:18px;overflow:hidden;">
        <img src="${previewSrc}" alt="${esc(proj.title)}" width="560" height="340" style="width:100%;height:auto;display:block;" />
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;margin-bottom:12px;">
        <span class="mono" style="font-size:0.8rem;color:var(--accent-text);">${esc(proj.category)}</span>
        <span class="status-tag mono">${esc(proj.status)}</span>
      </div>
      <p style="color:var(--text-secondary);margin-bottom:16px;">${esc(proj.overview)}</p>
      <div style="margin-bottom:16px;"><strong>My Role:</strong> ${esc(proj.role)}</div>
      <h4 class="mono" style="font-size:0.8rem;color:var(--accent-text);margin-bottom:8px;">KEY FEATURES &amp; MODULES</h4>
      <ul style="list-style:none;display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:8px;margin-bottom:18px;">
        ${proj.features
          .map(
            (f) =>
              `<li style="padding:8px 10px;border:1px solid var(--border-grid);font-size:0.86rem;">${esc(f)}</li>`
          )
          .join("")}
      </ul>
      <h4 class="mono" style="font-size:0.8rem;color:var(--accent-text);margin-bottom:8px;">TECHNOLOGY STACK</h4>
      <ul class="stack-tags-inline mono">
        ${proj.stack.map((s) => `<li>${esc(s)}</li>`).join("")}
      </ul>
    `;

    showDialog(dlg);
    document.getElementById("btnCloseProjModal").focus();
  }

  function openGalleryLightbox(galId, triggerEl) {
    const idx = appData.beyondTech.gallery.findIndex((g) => g.id === galId);
    if (idx === -1) return;
    const item = appData.beyondTech.gallery[idx];
    lastTriggerEl = triggerEl || document.activeElement;
    const dlg = document.getElementById("projectDetailModal");
    const src = item.imageUrl || makeGalleryPlaceholderSvg(idx, item.tag);

    document.getElementById("projModalTitle").textContent = item.title;
    document.getElementById("projModalBody").innerHTML = `
      <div style="border:1px solid var(--border-grid);margin-bottom:16px;overflow:hidden;">
        <img src="${src}" alt="${esc(item.title)}" width="640" height="400" style="width:100%;height:auto;display:block;" />
      </div>
      <div class="mono" style="font-size:0.78rem;color:var(--accent-text);margin-bottom:8px;">${esc(item.tag)}</div>
      <p style="color:var(--text-secondary);">${esc(item.caption)}</p>
    `;

    showDialog(dlg);
    document.getElementById("btnCloseProjModal").focus();
  }

  function showDialog(dlg) {
    if (typeof dlg.showModal === "function") dlg.showModal();
    else dlg.setAttribute("open", "");
  }

  function closeDialog(dlg) {
    if (typeof dlg.close === "function") dlg.close();
    else dlg.removeAttribute("open");
    if (lastTriggerEl && typeof lastTriggerEl.focus === "function") {
      lastTriggerEl.focus();
    }
  }

  /* Gallery UI States (Empty / Loading / Error - R-27) */
  function showGalleryError(title, detail) {
    const box = document.getElementById("galleryErrorState");
    document.getElementById("galleryErrorTitle").textContent = title;
    document.getElementById("galleryErrorDesc").textContent = detail;
    box.classList.remove("hidden");
  }

  /* Content Manager (CMS Drawer) */
  function openCmsDrawer(tabName, triggerEl) {
    lastTriggerEl = triggerEl || document.activeElement;
    const dlg = document.getElementById("cmsDrawer");
    populateCmsFields();
    switchCmsTab(tabName || "profile");
    showDialog(dlg);
    document.getElementById("btnCloseCms").focus();
  }

  function switchCmsTab(tabName) {
    ["profile", "gallery", "links", "inbox"].forEach((t) => {
      document.getElementById("cmsPane-" + t).classList.toggle("hidden", t !== tabName);
      const btn = document.getElementById("cmsTabBtn-" + t);
      btn.classList.toggle("btn-accent", t === tabName);
    });
  }

  function populateCmsFields() {
    document.getElementById("cmsAccentSelect").value = appData.meta.accentPreset || "electric-blue";
    document.getElementById("cmsRoleInput").value = appData.profile.statusRole;
    document.getElementById("cmsLocInput").value = appData.profile.location;

    // Gallery inventory inside CMS
    const galList = document.getElementById("cmsGalleryList");
    const items = appData.beyondTech.gallery || [];
    galList.innerHTML = items.length
      ? items
          .map(
            (g) => `
          <div class="channel-row">
            <div>
              <strong>${esc(g.title)}</strong>
              <div class="mono" style="font-size:0.75rem;color:var(--text-secondary);">${esc(g.tag)}</div>
            </div>
            <button type="button" class="btn btn-compact btn-del-gal" data-gid="${esc(g.id)}">Delete</button>
          </div>
        `
          )
          .join("")
      : `<p style="color:var(--text-secondary);font-size:0.88rem;">Gallery is currently empty.</p>`;

    galList.querySelectorAll(".btn-del-gal").forEach((b) => {
      b.addEventListener("click", function () {
        const id = this.getAttribute("data-gid");
        appData.beyondTech.gallery = appData.beyondTech.gallery.filter((x) => x.id !== id);
        savePortfolioState();
        renderGalleryGrid();
        populateCmsFields();
      });
    });

    // Social Links inputs
    const linksBox = document.getElementById("cmsLinksFields");
    linksBox.innerHTML = appData.contact.channels
      .map(
        (ch, idx) => `
        <div class="form-field">
          <label for="cmsLinkVal-${idx}">${esc(ch.label)} (Display Text &amp; Target URL)</label>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
            <input id="cmsLinkVal-${idx}" type="text" value="${esc(ch.value)}" data-cidx="${idx}" data-field="value" />
            <input id="cmsLinkUrl-${idx}" type="url" placeholder="https://... or mailto:..." value="${esc(ch.url)}" aria-label="${esc(ch.label)} URL" data-cidx="${idx}" data-field="url" />
          </div>
        </div>
      `
      )
      .join("");

    // Inbox
    const inboxBox = document.getElementById("cmsInboxContainer");
    inboxBox.innerHTML = inboxItems.length
      ? inboxItems
          .map(
            (m) => `
          <div style="padding:12px 0;border-bottom:1px solid var(--border-grid);">
            <strong>${esc(m.name)}</strong> <span class="mono" style="font-size:0.76rem;color:var(--accent-text);">(${esc(m.email)})</span>
            <p style="font-size:0.88rem;color:var(--text-secondary);margin-top:4px;">${esc(m.message)}</p>
          </div>
        `
          )
          .join("")
      : `<p style="color:var(--text-secondary);">No messages received yet.</p>`;
  }

  function validateAndReadImage(fileInput, onSuccess) {
    if (!fileInput.files || !fileInput.files[0]) return;
    const file = fileInput.files[0];
    if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
      fileInput.value = "";
      showCmsNotice("Unsupported format. Choose a JPG, PNG, or WEBP image.", true);
      showGalleryError("Unsupported File Format", "Only JPG, PNG, and WEBP images are accepted.");
      return;
    }
    if (file.size > 3.5 * 1024 * 1024) {
      fileInput.value = "";
      showCmsNotice("File exceeds 3.5 MB browser storage limit.", true);
      return;
    }

    const loadingBox = document.getElementById("galleryLoadingState");
    loadingBox.classList.remove("hidden");
    const reader = new FileReader();
    reader.onload = function (ev) {
      loadingBox.classList.add("hidden");
      onSuccess(ev.target.result, file.name);
    };
    reader.onerror = function () {
      loadingBox.classList.add("hidden");
      showCmsNotice("Failed to read image file.", true);
    };
    reader.readAsDataURL(file);
  }

  function showCmsNotice(text, isErr) {
    const el = document.getElementById("cmsFeedbackBanner");
    el.className = isErr ? "state-notice is-error" : "state-notice";
    el.textContent = text;
    el.classList.remove("hidden");
  }

  function exportConfigFile() {
    const content =
      "/* Updated Portfolio Configuration for Ahmad Azky Muzaki */\nwindow.PORTFOLIO_DEFAULT_DATA = " +
      JSON.stringify(appData, null, 2) +
      ";\n";
    const blob = new Blob([content], { type: "application/javascript" });
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url;
    a.download = "portfolio-data.js";
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    showCmsNotice("Downloaded portfolio-data.js. Place it inside the data/ folder to persist permanently.", false);
  }

  /* Scroll Reveal, Parallax & Active Navigation */
  function setupMotionAndScroll() {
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
          { threshold: 0.1 }
        );
        revealEls.forEach((el) => io.observe(el));
      }
    }

    // Active section highlight in navbar
    const sections = document.querySelectorAll("main section[id]");
    const navLinks = document.querySelectorAll(".primary-nav-list a");
    window.addEventListener(
      "scroll",
      function () {
        let currentId = "hero";
        const scrollPos = window.scrollY + 140;
        sections.forEach((sec) => {
          if (sec.offsetTop <= scrollPos) {
            currentId = sec.id;
          }
        });
        navLinks.forEach((link) => {
          link.classList.toggle("active-nav", link.getAttribute("href") === "#" + currentId);
        });
      },
      { passive: true }
    );

    // Subtle Parallax on Hero Portrait Reticle & Subtle Custom Cursor
    let smoothScrollY = window.scrollY;
    const reticle = document.getElementById("heroReticleBox");
    const cursorEl = document.getElementById("cursorFollower");
    let mouseX = -100;
    let mouseY = -100;
    let curX = -100;
    let curY = -100;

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

    function tick() {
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
      requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }

  function renderAll() {
    renderHero();
    renderAbout();
    renderJourney();
    renderWhatIDo();
    renderProjects();
    renderTechStack();
    renderBeyondTech();
    renderPhilosophy();
    renderContact();
  }

  /* Wire Up DOM Events */
  document.addEventListener("DOMContentLoaded", function () {
    loadPortfolioState();
    renderAll();
    setupMotionAndScroll();

    // Theme toggle (Dark primary + Light mode)
    document.getElementById("btnThemeSwitch").addEventListener("click", function () {
      const root = document.documentElement;
      const next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
      root.setAttribute("data-theme", next);
      this.textContent = next === "dark" ? "Theme: Dark" : "Theme: Light";
    });

    // Motion pause toggle
    const motionBtn = document.getElementById("btnMotionSwitch");
    if (motionPaused) {
      motionBtn.setAttribute("aria-pressed", "true");
      motionBtn.textContent = "Motion: Off";
      document.getElementById("cursorFollower").classList.add("hidden-motion");
    }
    motionBtn.addEventListener("click", function () {
      motionPaused = !motionPaused;
      this.setAttribute("aria-pressed", String(motionPaused));
      this.textContent = motionPaused ? "Motion: Off" : "Motion: On";
      const reticle = document.getElementById("heroReticleBox");
      if (motionPaused && reticle) reticle.style.transform = "translate3d(0,0,0)";
      document.getElementById("cursorFollower").classList.toggle("hidden-motion", motionPaused);
    });

    // Mobile Menu toggle
    const mobBtn = document.getElementById("btnMobileMenu");
    const navList = document.getElementById("primaryNavList");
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

    // Modal & CMS Open/Close
    const projModal = document.getElementById("projectDetailModal");
    document.getElementById("btnCloseProjModal").addEventListener("click", function () {
      closeDialog(projModal);
    });
    projModal.addEventListener("click", function (e) {
      if (e.target === projModal) closeDialog(projModal);
    });

    const cmsModal = document.getElementById("cmsDrawer");
    document.getElementById("btnOpenCmsHeader").addEventListener("click", function () {
      openCmsDrawer("profile", this);
    });
    document.getElementById("btnOpenCmsGallery").addEventListener("click", function () {
      openCmsDrawer("gallery", this);
    });
    document.getElementById("btnOpenCmsPortrait").addEventListener("click", function () {
      openCmsDrawer("profile", this);
    });
    document.getElementById("btnCloseCms").addEventListener("click", function () {
      closeDialog(cmsModal);
    });
    cmsModal.addEventListener("click", function (e) {
      if (e.target === cmsModal) closeDialog(cmsModal);
    });

    ["profile", "gallery", "links", "inbox"].forEach((tab) => {
      document.getElementById("cmsTabBtn-" + tab).addEventListener("click", function () {
        switchCmsTab(tab);
      });
    });

    // Gallery UI State Testing & Reset Controls
    document.getElementById("btnDismissGalError").addEventListener("click", function () {
      document.getElementById("galleryErrorState").classList.add("hidden");
    });
    document.getElementById("btnRestoreGallery").addEventListener("click", function () {
      appData.beyondTech.gallery = JSON.parse(
        JSON.stringify(window.PORTFOLIO_DEFAULT_DATA.beyondTech.gallery)
      );
      savePortfolioState();
      renderGalleryGrid();
    });

    // CMS Profile Save
    document.getElementById("cmsProfileFileInput").addEventListener("change", function () {
      validateAndReadImage(this, function (dataUrl, name) {
        pendingProfilePhoto = dataUrl;
        showCmsNotice("Profile photo ready: " + name, false);
      });
    });

    document.getElementById("cmsProfileForm").addEventListener("submit", function (e) {
      e.preventDefault();
      const preset = document.getElementById("cmsAccentSelect").value;
      appData.profile.statusRole =
        document.getElementById("cmsRoleInput").value.trim() || appData.profile.statusRole;
      appData.profile.location =
        document.getElementById("cmsLocInput").value.trim() || appData.profile.location;
      if (pendingProfilePhoto) {
        appData.profile.photoUrl = pendingProfilePhoto;
        pendingProfilePhoto = "";
      }
      applyAccentPreset(preset);
      savePortfolioState();
      renderAll();
      showCmsNotice("Profile & design settings updated.", false);
    });

    // CMS Gallery Upload
    document.getElementById("cmsGalleryFileInput").addEventListener("change", function () {
      validateAndReadImage(this, function (dataUrl, name) {
        pendingGalleryPhoto = dataUrl;
        showCmsNotice("Gallery image loaded: " + name, false);
      });
    });

    document.getElementById("cmsGalleryForm").addEventListener("submit", function (e) {
      e.preventDefault();
      const title = document.getElementById("cmsGalTitle").value.trim();
      const tag = document.getElementById("cmsGalTag").value;
      const caption = document.getElementById("cmsGalCaption").value.trim();

      if (!title || !caption) {
        showCmsNotice("Please provide both a photo title and caption.", true);
        return;
      }

      appData.beyondTech.gallery.unshift({
        id: "gal-" + Date.now(),
        title,
        tag,
        caption,
        imageUrl: pendingGalleryPhoto || ""
      });
      pendingGalleryPhoto = "";
      this.reset();
      savePortfolioState();
      renderGalleryGrid();
      populateCmsFields();
      showCmsNotice("Added to Beyond Technology gallery: " + title, false);
    });

    document.getElementById("btnClearGalleryCms").addEventListener("click", function () {
      appData.beyondTech.gallery = [];
      savePortfolioState();
      renderGalleryGrid();
      populateCmsFields();
      showCmsNotice("Gallery cleared. Empty state is now visible.", false);
    });

    // CMS Links Save
    document.getElementById("cmsLinksForm").addEventListener("submit", function (e) {
      e.preventDefault();
      document.querySelectorAll("#cmsLinksFields input").forEach((inp) => {
        const idx = Number(inp.getAttribute("data-cidx"));
        const field = inp.getAttribute("data-field");
        if (appData.contact.channels[idx]) {
          appData.contact.channels[idx][field] = inp.value.trim();
        }
      });
      savePortfolioState();
      renderContact();
      showCmsNotice("Contact channels updated.", false);
    });

    // Export & Reset Config
    document.getElementById("btnExportConfig").addEventListener("click", exportConfigFile);
    document.getElementById("btnResetAllConfig").addEventListener("click", function () {
      localStorage.removeItem(STORAGE_KEY);
      loadPortfolioState();
      renderAll();
      populateCmsFields();
      showCmsNotice("Restored default configuration from data/portfolio-data.js.", false);
    });

    // Direct Contact Form
    document.getElementById("directContactForm").addEventListener("submit", function (e) {
      e.preventDefault();
      const name = document.getElementById("contactName").value.trim();
      const email = document.getElementById("contactEmail").value.trim();
      const message = document.getElementById("contactMessage").value.trim();
      const notice = document.getElementById("contactFormNotice");

      if (!name || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || !message) {
        notice.className = "state-notice is-error";
        notice.textContent = "Please fill in your name, a valid email address, and your message.";
        notice.classList.remove("hidden");
        return;
      }

      inboxItems.unshift({ id: Date.now(), name, email, message });
      try {
        localStorage.setItem(INBOX_KEY, JSON.stringify(inboxItems));
      } catch (err) {}

      this.reset();
      notice.className = "state-notice";
      notice.textContent = "Thank you, " + name + ". Your message has been recorded in the Content Manager inbox.";
      notice.classList.remove("hidden");
    });
  });
})();
