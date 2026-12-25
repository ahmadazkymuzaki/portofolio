/* ==========================================================================
   PORTFOLIO CONFIGURATION DATA: AHMAD AZKY MUZAKI
   Seluruh data profil, perjalanan, keahlian, proyek, stack, galeri, dan kontak
   dipisahkan di file ini agar mudah diperbarui tanpa mengubah struktur HTML.
   ========================================================================== */

window.PORTFOLIO_DEFAULT_DATA = {
  meta: {
    siteTitle: "Ahmad Azky Muzaki | Founder MediaTech Digital & Software Developer",
    accentPreset: "electric-blue" // Pilihan: "electric-blue" atau "burnt-orange"
  },

  profile: {
    fullName: "Ahmad Azky Muzaki",
    monogram: "AZ",
    statusRole: "Founder & CEO of MediaTech Digital",
    location: "Indonesia",
    headlineLine1: "Building Technology.",
    headlineLine2: "Creating",
    headlineAccent: "Possibilities.",
    subheadline:
      "I'm Ahmad Azky Muzaki, a technology enthusiast, entrepreneur, and builder exploring the intersection of software, digital infrastructure, and innovation.",
    // Kosongkan string photoUrl untuk menggunakan placeholder profesional, atau isi path gambar (misal: "assets/profile.jpg")
    photoUrl: "",
    photoPlaceholderLabel: "PROFILE PHOTO PLACEHOLDER",
    positioning: [
      "Technology Entrepreneur",
      "Founder & CEO of MediaTech Digital",
      "Software & System Developer",
      "Network Infrastructure Enthusiast",
      "IT Student"
    ],
    education: [
      {
        school: "Institut Teknologi Tangerang Selatan (ITTS)",
        program: "Teknologi Informasi",
        period: "Ongoing"
      },
      {
        school: "SMKN Jateng Purbalingga",
        program: "Teknik Mesin",
        period: "Lulus 2023"
      }
    ]
  },

  about: {
    sectionLabel: "01 / ABOUT ME",
    title: "More Than Just a Developer.",
    paragraphs: [
      "Saya memulai pendidikan di SMKN Jateng Purbalingga dengan jurusan Teknik Mesin. Dari sana saya belajar memahami cara kerja sistem secara menyeluruh, disiplin proses kerja, ketelitian teknis, serta kebiasaan memecahkan masalah dari akarnya.",
      "Setelah lulus pada tahun 2023, perjalanan saya tidak langsung berjalan di atas jalur yang lurus atau umum. Saya melewati fase eksplorasi dan pengembangan diri yang membentuk daya adaptasi sebelum akhirnya melanjutkan studi pada program studi Teknologi Informasi di Institut Teknologi Tangerang Selatan (ITTS).",
      "Ketertarikan terhadap teknologi tersebut tumbuh menjadi fokus yang lebih terarah: merancang sistem, mengembangkan perangkat lunak, mendalami infrastruktur jaringan, dan membangun solusi digital yang benar-benar terpakai di lapangan.",
      "Saat ini saya mengembangkan MediaTech Digital sebagai wadah untuk membangun produk teknologi, integrasi jaringan, serta layanan digital yang berkelanjutan."
    ],
    highlights: [
      {
        label: "Pola Pikir Sistem",
        detail: "Fondasi Teknik Mesin membentuk cara pandang terstruktur saat merancang arsitektur software maupun topologi jaringan."
      },
      {
        label: "Adaptasi Lintas Disiplin",
        detail: "Berangkat dari jalur non-linier menuju studi Teknologi Informasi di ITTS melalui eksperimen dan implementasi proyek nyata."
      },
      {
        label: "Eksekusi Produk Nyata",
        detail: "Membangun ekosistem MediaTech Digital yang menghubungkan aplikasi perangkat lunak dengan infrastruktur lapangan."
      }
    ]
  },

  journey: {
    sectionLabel: "02 / MY JOURNEY",
    title: "A Non-Linear Path Into Technology.",
    note: "Kerangka waktu perjalanan yang dapat disesuaikan dan diperbarui seiring perkembangan proyek serta studi.",
    items: [
      {
        id: "j-2023",
        period: "2023",
        title: "Technical Foundation",
        points: [
          "Menyelesaikan pendidikan di SMKN Jateng Purbalingga jurusan Teknik Mesin.",
          "Membentuk fondasi cara berpikir teknis, ketelitian proses, dan pemecahan masalah.",
          "Mulai mengeksplorasi berbagai bidang teknologi digital dan sistem komputer."
        ]
      },
      {
        id: "j-2023-2024",
        period: "2023 - 2024",
        title: "Exploration & Learning",
        points: [
          "Mengembangkan ketertarikan mendalam terhadap pengembangan software, jaringan komputer, dan layanan digital.",
          "Belajar secara mandiri melalui eksperimen sistem, konfigurasi perangkat, dan pembuatan proyek fungsional."
        ]
      },
      {
        id: "j-2024-2025",
        period: "2024 - 2025",
        title: "Building & Experimenting",
        points: [
          "Merintis dan mengembangkan MediaTech Digital sebagai inisiatif solusi teknologi.",
          "Mulai merancang solusi manajemen jaringan serta fondasi sistem billing.",
          "Mengeksplorasi infrastruktur jaringan fiber optik dan pengelolaan operasional jaringan."
        ]
      },
      {
        id: "j-2025-present",
        period: "2025 - Present",
        title: "Expanding Horizons",
        points: [
          "Mengembangkan platform MediaTech Billing untuk kebutuhan operasional ISP dan RT/RW Net.",
          "Mengeksplorasi arsitektur aplikasi SaaS multi-layanan.",
          "Mengembangkan sistem monitoring OLT, manajemen pelanggan, serta pemetaan infrastruktur jaringan.",
          "Melanjutkan pendidikan tinggi program studi Teknologi Informasi di Institut Teknologi Tangerang Selatan (ITTS)."
        ]
      }
    ]
  },

  whatIDo: {
    sectionLabel: "03 / WHAT I DO",
    title: "Core Domains & Capabilities.",
    domains: [
      {
        index: "01",
        title: "Software Development",
        summary: "Pengembangan aplikasi web dan arsitektur sistem backend yang terstruktur untuk operasional bisnis.",
        items: [
          "Web application development",
          "Backend systems",
          "Database architecture",
          "SaaS platform development"
        ]
      },
      {
        index: "02",
        title: "Network Infrastructure",
        summary: "Perancangan, konfigurasi, dan pemeliharaan jaringan akses fiber optik hingga manajemen perangkat distribusi.",
        items: [
          "Fiber Optic Network",
          "MikroTik RouterOS",
          "OLT & ONU Management",
          "Network Monitoring",
          "ISP & RT/RW Net Infrastructure"
        ]
      },
      {
        index: "03",
        title: "Digital Business",
        summary: "Pengembangan inisiatif kewirausahaan teknologi dan perancangan produk digital yang relevan dengan kebutuhan pasar.",
        items: [
          "Technology entrepreneurship",
          "Digital service development",
          "Product development",
          "Business technology solutions"
        ]
      },
      {
        index: "04",
        title: "System Integration",
        summary: "Menghubungkan sistem aplikasi, pembayaran otomatis, notifikasi pesan, dan otomasi perangkat jaringan.",
        items: [
          "API Integration",
          "Payment Gateway",
          "WhatsApp Gateway",
          "Network automation",
          "Infrastructure management"
        ]
      }
    ]
  },

  projects: [
    {
      id: "proj-01",
      number: "01",
      title: "MediaTech Billing",
      category: "ISP Billing & Network Platform",
      overview:
        "Platform billing dan network management yang dirancang untuk mendukung operasional layanan ISP serta jaringan RT/RW Net dalam satu pusat kendali.",
      role: "Founder & Lead System Developer",
      status: "Active Development",
      stack: ["TypeScript", "Next.js", "Node.js", "PostgreSQL", "MikroTik API", "GenieACS"],
      features: [
        "Customer Management",
        "PPPoE & Hotspot Management",
        "MikroTik Integration",
        "OLT Monitoring",
        "GenieACS Integration",
        "WhatsApp Gateway",
        "Payment Gateway",
        "Fiber Network Mapping"
      ],
      externalUrl: "",
      imageUrl: "",
      diagramType: "billing"
    },
    {
      id: "proj-02",
      number: "02",
      title: "MediaTech Digital",
      category: "Technology Business Ecosystem",
      overview:
        "Ekosistem bisnis teknologi yang berfokus pada penyediaan layanan internet, solusi digital terintegrasi, konsultasi IT, serta pengembangan perangkat lunak.",
      role: "Founder & CEO",
      status: "Active Ecosystem",
      stack: ["Web Platform", "Network Infrastructure", "Cloud Server", "Business Operations"],
      features: [
        "Layanan konektivitas & infrastruktur internet",
        "Pengembangan software & sistem kustom",
        "IT consulting untuk kebutuhan operasional",
        "Integrasi layanan digital bisnis"
      ],
      externalUrl: "",
      imageUrl: "",
      diagramType: "ecosystem"
    },
    {
      id: "proj-03",
      number: "03",
      title: "EverAfter",
      category: "Multi-Tenant Digital Invitation SaaS",
      overview:
        "Platform SaaS undangan pernikahan digital dengan pendekatan desain modern serta arsitektur multi-tenant untuk pengelolaan acara dan tamu.",
      role: "Product Creator & Full-Stack Developer",
      status: "In Development / Exploration",
      stack: ["Next.js", "TypeScript", "Prisma", "PostgreSQL"],
      features: [
        "Arsitektur multi-tenant terisolasi",
        "Kustomisasi tema undangan modern",
        "Manajemen daftar tamu & buku ucapan",
        "Distribusi tautan undangan personal"
      ],
      externalUrl: "",
      imageUrl: "",
      diagramType: "saas"
    },
    {
      id: "proj-04",
      number: "04",
      title: "Fiber Network Management",
      category: "GIS & Optical Infrastructure Mapping",
      overview:
        "Pengembangan sistem pemetaan aset infrastruktur jaringan fiber optik untuk mendokumentasikan jalur distribusi, titik perangkat, dan koneksi pelanggan.",
      role: "System Designer & Developer",
      status: "Infrastructure Development",
      stack: ["JavaScript", "Web Mapping", "PostgreSQL", "Network Topology"],
      features: [
        "Pemetaan titik ODC dan ODP",
        "Dokumentasi jalur kabel & tiang jaringan",
        "Pelacakan keterhubungan rumah pelanggan",
        "Visualisasi topologi distribusi optik"
      ],
      externalUrl: "",
      imageUrl: "",
      diagramType: "fiber"
    },
    {
      id: "proj-05",
      number: "05",
      title: "Network Monitoring System",
      category: "Device Telemetry & OLT/ONU Diagnostics",
      overview:
        "Eksplorasi dan pengembangan sistem pemantauan perangkat jaringan secara terpusat, mencakup pembacaan kondisi OLT serta pemantauan status perangkat ONU.",
      role: "Network & Software Developer",
      status: "Technical Exploration",
      stack: ["Python", "Node.js", "ZTE OLT", "MikroTik", "GenieACS", "Docker"],
      features: [
        "Pemantauan status operasional OLT",
        "Pembacaan status koneksi & redaman ONU",
        "Pencatatan log kejadian perangkat jaringan",
        "Notifikasi gangguan terintegrasi"
      ],
      externalUrl: "",
      imageUrl: "",
      diagramType: "monitoring"
    }
  ],

  techStack: {
    sectionLabel: "05 / TECHNOLOGY STACK",
    title: "Tools, Languages & Infrastructure.",
    subtitle: "Teknologi yang digunakan dan dieksplorasi dalam pengembangan aplikasi, basis data, serta operasional server dan jaringan.",
    groups: [
      {
        category: "Programming",
        items: ["PHP", "JavaScript", "TypeScript", "Python"]
      },
      {
        category: "Framework & Tools",
        items: ["Laravel", "Node.js", "Next.js", "Prisma"]
      },
      {
        category: "Database",
        items: ["SQLite", "MySQL", "PostgreSQL", "MongoDB"]
      },
      {
        category: "Infrastructure",
        items: ["Ubuntu Server", "Proxmox", "MikroTik", "ZTE OLT", "GenieACS", "Docker"]
      }
    ]
  },

  beyondTech: {
    sectionLabel: "06 / BEYOND TECHNOLOGY",
    title: "Curiosity Outside the Terminal.",
    intro:
      "Di luar perancangan kode dan topologi jaringan, perspektif visual serta kebiasaan bereksperimen membantu menjaga kepekaan dalam membangun produk.",
    interests: [
      {
        title: "Photography & Videography",
        detail: "Mendokumentasikan lanskap perjalanan, komposisi ruang, dan bercerita melalui media visual."
      },
      {
        title: "Drone Technology",
        detail: "Mengeksplorasi perspektif udara, pemetaan area, serta teknologi penerbangan perangkat tanpa awak."
      },
      {
        title: "Exploring New Technology",
        detail: "Menguji perangkat baru, arsitektur virtualisasi server, dan otomasi sistem."
      },
      {
        title: "Digital Creativity",
        detail: "Menggabungkan estetika desain antarmuka dengan ketepatan fungsi rekayasa."
      },
      {
        title: "Learning & Experimentation",
        detail: "Belajar berkelanjutan lewat proyek kecil, pengujian laboratorium jaringan, dan riset mandiri."
      }
    ],
    gallery: [
      {
        id: "gal-01",
        title: "Visual Perspective 01 [Placeholder]",
        tag: "Photography & Landscape",
        caption: "Slot galeri personal yang dapat langsung diganti dengan foto asli melalui panel Content Manager.",
        imageUrl: ""
      },
      {
        id: "gal-02",
        title: "Aerial Viewpoint 02 [Placeholder]",
        tag: "Drone Technology",
        caption: "Slot dokumentasi perspektif udara dan eksplorasi visual lapangan.",
        imageUrl: ""
      },
      {
        id: "gal-03",
        title: "Field & Hardware Lab 03 [Placeholder]",
        tag: "Experimentation",
        caption: "Slot dokumentasi aktivitas eksperimen perangkat, server, atau perjalanan.",
        imageUrl: ""
      }
    ]
  },

  philosophy: {
    sectionLabel: "07 / PERSONAL PHILOSOPHY",
    headline: "Stay Curious. Keep Building.",
    paragraphs: [
      "I believe technology is not just about writing code or building systems. It's about understanding problems, creating solutions, and continuously learning how things work.",
      "Every experience, every failure, and every small experiment is part of the process."
    ]
  },

  contact: {
    sectionLabel: "08 / CONTACT",
    headline: "Have an Idea? Let's Build Something.",
    subtitle:
      "Terbuka untuk diskusi pengembangan sistem, kolaborasi infrastruktur digital, maupun inisiatif teknologi bersama MediaTech Digital. Seluruh tautan di bawah disiapkan sebagai placeholder jujur yang mudah diperbarui di file konfigurasi atau panel CMS.",
    channels: [
      { id: "ch-email", label: "Email", value: "[ISI EMAIL RESMI]", url: "" },
      { id: "ch-linkedin", label: "LinkedIn", value: "[ISI URL LINKEDIN]", url: "" },
      { id: "ch-github", label: "GitHub", value: "[ISI USERNAME GITHUB]", url: "" },
      { id: "ch-instagram", label: "Instagram", value: "[ISI AKUN INSTAGRAM]", url: "" },
      { id: "ch-whatsapp", label: "WhatsApp", value: "[ISI NOMOR WHATSAPP]", url: "" },
      { id: "ch-mediatech", label: "MediaTech Digital", value: "[ISI DOMAIN MEDIATECH DIGITAL]", url: "" }
    ]
  }
};
