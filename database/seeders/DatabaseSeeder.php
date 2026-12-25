<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\ContentSection;
use App\Models\Journey;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SeoSetting;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Default Admin User (Password hashed via bcrypt, configurable via env or CLI)
        $adminEmail = env('CMS_ADMIN_EMAIL', 'admin@azkymuzaki.local');
        $adminPass = env('CMS_ADMIN_PASSWORD', 'AzkyAdmin#2026');

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Ahmad Azky Muzaki',
                'password' => Hash::make($adminPass),
                'role' => 'admin',
            ]
        );

        // 2. Profile
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Ahmad Azky Muzaki',
                'display_name' => 'Ahmad Azky Muzaki',
                'monogram' => 'AZ',
                'professional_title' => 'Founder & CEO of MediaTech Digital',
                'personal_headline' => 'Building Technology.',
                'headline_second_line' => 'Creating',
                'headline_accent' => 'Possibilities.',
                'short_bio' => "I'm Ahmad Azky Muzaki, a technology enthusiast, entrepreneur, and builder exploring the intersection of software, digital infrastructure, and innovation.",
                'full_bio' => "Saya memulai pendidikan di SMKN Jateng Purbalingga dengan jurusan Teknik Mesin. Dari sana saya belajar memahami sistem, proses kerja, ketelitian, dan pemecahan masalah.\n\nSetelah menyelesaikan pendidikan SMK pada 2023, perjalanan saya tidak langsung berjalan sesuai jalur yang umum. Saya melewati fase eksplorasi dan pengembangan diri sebelum akhirnya melanjutkan pendidikan di bidang Teknologi Informasi di Institut Teknologi Tangerang Selatan (ITTS).\n\nKetertarikan terhadap teknologi kemudian berkembang menjadi sesuatu yang lebih besar: membangun sistem, mengembangkan software, memahami infrastruktur jaringan, dan menciptakan solusi digital yang dapat digunakan dalam dunia nyata.\n\nSaat ini saya mengembangkan MediaTech Digital sebagai wadah untuk membangun solusi teknologi dan layanan digital.",
                'location' => 'Indonesia',
                'email' => null,
                'phone' => null,
                'current_position' => 'Founder & CEO',
                'company_name' => 'MediaTech Digital',
                'positioning_items' => implode("\n", [
                    'Technology Entrepreneur',
                    'Founder & CEO MediaTech Digital',
                    'Software Developer',
                    'Network Infrastructure Enthusiast',
                    'Information Technology Student',
                ]),
                'education_items' => [
                    [
                        'school' => 'Institut Teknologi Tangerang Selatan (ITTS)',
                        'program' => 'Teknologi Informasi',
                        'period' => 'Ongoing',
                    ],
                    [
                        'school' => 'SMKN Jateng Purbalingga',
                        'program' => 'Teknik Mesin',
                        'period' => 'Lulus 2023',
                    ],
                ],
            ]
        );

        // 3. Journeys
        $journeys = [
            [
                'year_range' => '2023',
                'title' => 'Technical Foundation',
                'category' => 'Education',
                'display_order' => 1,
                'status' => 'published',
                'is_featured' => true,
                'description' => "Menyelesaikan pendidikan di SMKN Jateng Purbalingga jurusan Teknik Mesin.\nMembentuk fondasi cara berpikir teknis, ketelitian proses, dan pemecahan masalah.\nMulai mengeksplorasi berbagai bidang teknologi.",
            ],
            [
                'year_range' => '2023 - 2024',
                'title' => 'Exploration & Learning',
                'category' => 'Personal Development',
                'display_order' => 2,
                'status' => 'published',
                'is_featured' => false,
                'description' => "Mengembangkan ketertarikan terhadap software, jaringan komputer, dan teknologi digital.\nBelajar secara mandiri melalui eksperimen dan proyek nyata.",
            ],
            [
                'year_range' => '2024 - 2025',
                'title' => 'Building & Experimenting',
                'category' => 'Business',
                'display_order' => 3,
                'status' => 'published',
                'is_featured' => true,
                'description' => "Mengembangkan MediaTech Digital.\nMulai membangun solusi jaringan dan sistem billing.\nMengeksplorasi infrastruktur fiber optik dan network management.",
            ],
            [
                'year_range' => '2025 - Present',
                'title' => 'Expanding Horizons',
                'category' => 'Experience',
                'display_order' => 4,
                'status' => 'published',
                'is_featured' => true,
                'description' => "Mengembangkan MediaTech Billing.\nMengeksplorasi arsitektur SaaS.\nMengembangkan sistem monitoring OLT, manajemen pelanggan, dan network infrastructure.\nMelanjutkan studi Teknologi Informasi di Institut Teknologi Tangerang Selatan (ITTS).",
            ],
        ];

        foreach ($journeys as $j) {
            Journey::updateOrCreate(
                ['year_range' => $j['year_range'], 'title' => $j['title']],
                $j
            );
        }

        // 4. Default Projects (5 projects from specification, zero fake URLs or fake numbers)
        $projects = [
            [
                'title' => 'MediaTech Billing',
                'slug' => 'mediatech-billing',
                'category' => 'ISP Billing & Network Platform',
                'short_description' => 'Platform billing dan network management untuk operasional ISP dan jaringan RT/RW Net.',
                'full_description' => 'MediaTech Billing dirancang sebagai pusat manajemen operasional layanan internet, menyatukan otomasi tagihan pelanggan, integrasi router MikroTik, pemantauan perangkat optik OLT/GenieACS, notifikasi WhatsApp, serta pemetaan jalur jaringan fiber.',
                'diagram_type' => 'billing',
                'role' => 'Founder & Lead System Developer',
                'technologies' => 'PHP, Laravel, TypeScript, Next.js, PostgreSQL, MikroTik RouterOS, GenieACS',
                'key_features' => implode("\n", [
                    'Customer Management',
                    'PPPoE & Hotspot Management',
                    'MikroTik Integration',
                    'OLT Monitoring',
                    'GenieACS Integration',
                    'WhatsApp Gateway',
                    'Payment Gateway',
                    'Fiber Network Mapping',
                ]),
                'project_url' => null,
                'github_url' => null,
                'project_status' => 'Ongoing',
                'is_published' => true,
                'is_featured' => true,
                'display_order' => 1,
                'seo_title' => 'MediaTech Billing | ISP & RT/RW Net Platform by Ahmad Azky Muzaki',
                'seo_description' => 'Platform billing dan network management untuk ISP dan RT/RW Net terintegrasi MikroTik dan OLT.',
            ],
            [
                'title' => 'MediaTech Digital',
                'slug' => 'mediatech-digital',
                'category' => 'Technology Business Ecosystem',
                'short_description' => 'Ekosistem bisnis teknologi yang berfokus pada layanan internet, digital solutions, IT consulting, dan pengembangan software.',
                'full_description' => 'MediaTech Digital merupakan inisiatif bisnis teknologi yang membangun jembatan antara konektivitas infrastruktur jaringan, konsultasi sistem IT, dan pengembangan perangkat lunak terapan untuk kebutuhan operasional bisnis.',
                'diagram_type' => 'ecosystem',
                'role' => 'Founder & CEO',
                'technologies' => 'Web Systems, Fiber Optic Infrastructure, Ubuntu Server, Proxmox, Docker',
                'key_features' => implode("\n", [
                    'Layanan konektivitas & infrastruktur internet',
                    'Digital solutions & sistem operasional bisnis',
                    'IT consulting & perancangan arsitektur',
                    'Pengembangan perangkat lunak kustom',
                ]),
                'project_url' => null,
                'github_url' => null,
                'project_status' => 'Ongoing',
                'is_published' => true,
                'is_featured' => true,
                'display_order' => 2,
                'seo_title' => 'MediaTech Digital | Technology Ecosystem',
                'seo_description' => 'Ekosistem layanan internet, solusi digital, konsultasi IT, dan pengembangan software.',
            ],
            [
                'title' => 'EverAfter',
                'slug' => 'everafter',
                'category' => 'Multi-Tenant SaaS Platform',
                'short_description' => 'Platform SaaS undangan pernikahan digital dengan konsep modern dan arsitektur multi-tenant.',
                'full_description' => 'EverAfter mengeksplorasi arsitektur aplikasi SaaS multi-tenant untuk pengelolaan undangan pernikahan digital modern, memungkinkan manajemen tamu, personalisasi halaman acara, dan distribusi undangan terstruktur.',
                'diagram_type' => 'saas',
                'role' => 'Creator & Full-Stack Developer',
                'technologies' => 'Next.js, TypeScript, Node.js, Prisma, PostgreSQL',
                'key_features' => implode("\n", [
                    'Arsitektur SaaS multi-tenant',
                    'Sistem templat undangan modern',
                    'Manajemen daftar tamu & RSVP',
                    'Pengelolaan ucapan & tautan khusus tamu',
                ]),
                'project_url' => null,
                'github_url' => null,
                'project_status' => 'In Development',
                'is_published' => true,
                'is_featured' => true,
                'display_order' => 3,
                'seo_title' => 'EverAfter | Multi-Tenant Digital Invitation SaaS',
                'seo_description' => 'Platform SaaS undangan pernikahan digital modern berbasis multi-tenant.',
            ],
            [
                'title' => 'Fiber Network Management',
                'slug' => 'fiber-network-management',
                'category' => 'Optical GIS & Asset Mapping',
                'short_description' => 'Pengembangan sistem pemetaan infrastruktur fiber optik, pelanggan, ODP, ODC, dan tiang jaringan.',
                'full_description' => 'Sistem dokumentasi dan pemetaan spasi jaringan akses fiber optik untuk mempermudah pelacakan jalur kabel distribusi, kapasitas port ODC/ODP, posisi tiang jaringan, hingga titik terminasi pelanggan.',
                'diagram_type' => 'fiber',
                'role' => 'System Designer & Developer',
                'technologies' => 'JavaScript, TypeScript, MySQL, PostgreSQL, GIS Mapping',
                'key_features' => implode("\n", [
                    'Pemetaan koordinat ODC dan ODP',
                    'Inventarisasi tiang & jalur distribusi kabel optik',
                    'Manajemen keterhubungan port pelanggan',
                    'Visualisasi topologi jaringan lapangan',
                ]),
                'project_url' => null,
                'github_url' => null,
                'project_status' => 'In Development',
                'is_published' => true,
                'is_featured' => true,
                'display_order' => 4,
                'seo_title' => 'Fiber Network Management | Optical Infrastructure Mapping',
                'seo_description' => 'Sistem pemetaan infrastruktur jaringan fiber optik, ODC, ODP, dan tiang jaringan.',
            ],
            [
                'title' => 'Network Monitoring System',
                'slug' => 'network-monitoring-system',
                'category' => 'OLT & ONU Telemetry System',
                'short_description' => 'Eksplorasi dan pengembangan sistem monitoring perangkat jaringan, termasuk OLT dan status ONU.',
                'full_description' => 'Pengembangan perkakas pemantauan perangkat jaringan secara terpusat untuk membaca kesehatan operasional ZTE OLT, status koneksi serta redaman sinyal optik ONU, dan integrasi peringatan gangguan.',
                'diagram_type' => 'monitoring',
                'role' => 'Network & Software Developer',
                'technologies' => 'Python, Node.js, ZTE OLT, MikroTik, GenieACS, Docker',
                'key_features' => implode("\n", [
                    'Pemantauan perangkat OLT secara terpusat',
                    'Pemeriksaan status & sinyal optik ONU',
                    'Integrasi parameter perangkat via GenieACS',
                    'Pencatatan riwayat status perangkat jaringan',
                ]),
                'project_url' => null,
                'github_url' => null,
                'project_status' => 'In Development',
                'is_published' => true,
                'is_featured' => true,
                'display_order' => 5,
                'seo_title' => 'Network Monitoring System | OLT & ONU Diagnostics',
                'seo_description' => 'Sistem pemantauan perangkat jaringan OLT dan status ONU.',
            ],
        ];

        foreach ($projects as $p) {
            Project::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 5. Skill Categories & Skills (No unverified percentage bars!)
        $skillGroups = [
            'Programming' => [
                'order' => 1,
                'items' => [
                    ['name' => 'PHP', 'code' => 'PHP', 'label' => 'Core Stack'],
                    ['name' => 'JavaScript', 'code' => 'JS', 'label' => 'Core Stack'],
                    ['name' => 'TypeScript', 'code' => 'TS', 'label' => 'Active Development'],
                    ['name' => 'Python', 'code' => 'PY', 'label' => 'Automation & Tooling'],
                ],
            ],
            'Framework' => [
                'order' => 2,
                'items' => [
                    ['name' => 'Laravel', 'code' => 'LRV', 'label' => 'Primary Backend'],
                    ['name' => 'Node.js', 'code' => 'NODE', 'label' => 'Backend Runtime'],
                    ['name' => 'Next.js', 'code' => 'NEXT', 'label' => 'Web Framework'],
                    ['name' => 'Prisma', 'code' => 'PRSM', 'label' => 'ORM'],
                ],
            ],
            'Database' => [
                'order' => 3,
                'items' => [
                    ['name' => 'MySQL', 'code' => 'SQL', 'label' => 'Relational DB'],
                    ['name' => 'PostgreSQL', 'code' => 'PG', 'label' => 'Relational DB'],
                    ['name' => 'SQLite', 'code' => 'LITE', 'label' => 'Embedded DB'],
                    ['name' => 'MongoDB', 'code' => 'MNGO', 'label' => 'Document DB'],
                ],
            ],
            'Infrastructure' => [
                'order' => 4,
                'items' => [
                    ['name' => 'Ubuntu Server', 'code' => 'UBT', 'label' => 'Linux Server'],
                    ['name' => 'Proxmox', 'code' => 'PVE', 'label' => 'Virtualization'],
                    ['name' => 'Docker', 'code' => 'DCK', 'label' => 'Containers'],
                ],
            ],
            'Networking' => [
                'order' => 5,
                'items' => [
                    ['name' => 'MikroTik', 'code' => 'MTK', 'label' => 'RouterOS'],
                    ['name' => 'ZTE OLT', 'code' => 'OLT', 'label' => 'Optical Line Terminal'],
                    ['name' => 'GenieACS', 'code' => 'TR069', 'label' => 'CPE Management'],
                ],
            ],
            'Tools' => [
                'order' => 6,
                'items' => [
                    ['name' => 'Git', 'code' => 'GIT', 'label' => 'Version Control'],
                    ['name' => 'Nginx', 'code' => 'NGX', 'label' => 'Web Server'],
                ],
            ],
        ];

        foreach ($skillGroups as $catName => $data) {
            $cat = SkillCategory::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($catName)],
                [
                    'name' => $catName,
                    'display_order' => $data['order'],
                    'is_visible' => true,
                ]
            );

            foreach ($data['items'] as $idx => $sItem) {
                Skill::updateOrCreate(
                    ['skill_category_id' => $cat->id, 'name' => $sItem['name']],
                    [
                        'icon_code' => $sItem['code'],
                        'proficiency_label' => $sItem['label'],
                        'display_order' => $idx + 1,
                        'is_visible' => true,
                    ]
                );
            }
        }

        // 6. Content Sections (About Me, What I Do, Beyond Technology, Personal Philosophy, Contact, Footer)
        $sections = [
            [
                'section_key' => 'about',
                'section_label' => '01 / ABOUT ME',
                'heading' => 'More Than Just a Developer.',
                'subtitle' => 'Perjalanan non-linier dari Teknik Mesin menuju rekayasa perangkat lunak dan infrastruktur digital.',
                'description' => '<p>Saya memulai pendidikan di SMKN Jateng Purbalingga dengan jurusan Teknik Mesin. Dari sana saya belajar memahami sistem, proses kerja, ketelitian, dan pemecahan masalah.</p><p>Setelah menyelesaikan pendidikan SMK pada 2023, perjalanan saya tidak langsung berjalan sesuai jalur yang umum. Saya melewati fase eksplorasi dan pengembangan diri sebelum akhirnya melanjutkan pendidikan di bidang Teknologi Informasi di Institut Teknologi Tangerang Selatan (ITTS).</p><p>Ketertarikan terhadap teknologi kemudian berkembang menjadi sesuatu yang lebih besar: membangun sistem, mengembangkan software, memahami infrastruktur jaringan, dan menciptakan solusi digital yang dapat digunakan dalam dunia nyata.</p><p>Saat ini saya mengembangkan MediaTech Digital sebagai wadah untuk membangun solusi teknologi dan layanan digital.</p>',
                'structured_items' => [
                    ['title' => 'Pola Pikir Sistem', 'detail' => 'Fondasi Teknik Mesin membentuk disiplin analisis sistem dan pemecahan masalah teknis secara terstruktur.'],
                    ['title' => 'Adaptasi Lintas Bidang', 'detail' => 'Berkembang dari eksplorasi mandiri hingga menempuh studi Teknologi Informasi di ITTS.'],
                    ['title' => ' Fokus Solusi Nyata', 'detail' => 'Membangun MediaTech Digital untuk menghadirkan perangkat lunak dan infrastruktur yang terpakai di lapangan.'],
                ],
                'is_visible' => true,
                'display_order' => 1,
            ],
            [
                'section_key' => 'what_i_do',
                'section_label' => '03 / WHAT I DO',
                'heading' => 'Core Domains & Capabilities.',
                'subtitle' => 'Empat ranah utama yang saya tekuni dalam membangun produk perangkat lunak dan infrastruktur jaringan.',
                'description' => null,
                'structured_items' => [
                    [
                        'index' => '01',
                        'title' => 'Software Development',
                        'summary' => 'Pengembangan aplikasi web, layanan backend, dan arsitektur basis data untuk platform digital.',
                        'items' => ['Web application development', 'Backend systems', 'Database architecture', 'SaaS platform development'],
                    ],
                    [
                        'index' => '02',
                        'title' => 'Network Infrastructure',
                        'summary' => 'Perancangan dan pengelolaan infrastruktur jaringan fiber optik serta perangkat operasional ISP.',
                        'items' => ['Fiber Optic Network', 'MikroTik RouterOS', 'OLT & ONU Management', 'Network Monitoring', 'ISP & RT/RW Net Infrastructure'],
                    ],
                    [
                        'index' => '03',
                        'title' => 'Digital Business',
                        'summary' => 'Pengembangan kewirausahaan teknologi dan solusi layanan digital untuk kebutuhan operasional bisnis.',
                        'items' => ['Technology entrepreneurship', 'Digital service development', 'Product development', 'Business technology solutions'],
                    ],
                    [
                        'index' => '04',
                        'title' => 'System Integration',
                        'summary' => 'Integrasi antar-layanan melalui API, gerbang pembayaran, notifikasi pesan, dan otomasi jaringan.',
                        'items' => ['API Integration', 'Payment Gateway', 'WhatsApp Gateway', 'Network automation', 'Infrastructure management'],
                    ],
                ],
                'is_visible' => true,
                'display_order' => 2,
            ],
            [
                'section_key' => 'beyond_tech',
                'section_label' => '06 / BEYOND TECHNOLOGY',
                'heading' => 'Curiosity Outside the Terminal.',
                'subtitle' => 'Sisi personal di luar pengembangan kode dan pengelolaan server.',
                'description' => '<p>Eksplorasi visual melalui fotografi, videografi, dan teknologi drone memberi sudut pandang baru dalam mengamati ruang, detail, serta kreativitas digital.</p>',
                'structured_items' => [
                    ['title' => 'Photography & Videography', 'detail' => 'Mendokumentasikan momen perjalanan, lanskap, dan cerita visual lapangan.'],
                    ['title' => 'Drone Technology', 'detail' => 'Mengeksplorasi perspektif udara dan teknologi penerbangan perangkat tanpa awak.'],
                    ['title' => 'Exploring New Technology', 'detail' => 'Menguji perangkat keras jaringan, virtualisasi server, dan perkakas baru.'],
                    ['title' => 'Digital Creativity', 'detail' => 'Memadukan fungsi rekayasa teknis dengan penyajian visual yang rapi.'],
                    ['title' => 'Learning & Experimentation', 'detail' => 'Belajar berkelanjutan melalui eksperimen laboratorium mandiri dan proyek kecil.'],
                ],
                'is_visible' => true,
                'display_order' => 3,
            ],
            [
                'section_key' => 'philosophy',
                'section_label' => '07 / PERSONAL PHILOSOPHY',
                'heading' => 'Stay Curious. Keep Building.',
                'subtitle' => null,
                'description' => "<p>I believe technology is not just about writing code or building systems. It's about understanding problems, creating solutions, and continuously learning how things work.</p><p>Every experience, every failure, and every small experiment is part of the process.</p>",
                'structured_items' => null,
                'is_visible' => true,
                'display_order' => 4,
            ],
            [
                'section_key' => 'contact',
                'section_label' => '08 / CONTACT',
                'heading' => "Have an Idea? Let's Build Something.",
                'subtitle' => 'Terbuka untuk diskusi pengembangan software, kolaborasi infrastruktur jaringan, maupun inisiatif bersama MediaTech Digital.',
                'description' => null,
                'structured_items' => null,
                'is_visible' => true,
                'display_order' => 5,
            ],
            [
                'section_key' => 'footer',
                'section_label' => 'FOOTER',
                'heading' => 'Ahmad Azky Muzaki',
                'subtitle' => 'Founder & CEO, MediaTech Digital',
                'description' => '<p>Building software, network infrastructure, and digital business possibilities from Indonesia.</p>',
                'structured_items' => null,
                'is_visible' => true,
                'display_order' => 6,
            ],
        ];

        foreach ($sections as $sec) {
            ContentSection::updateOrCreate(['section_key' => $sec['section_key']], $sec);
        }

        // 7. Social Media & Contact (Honest empty URLs by default; frontend only displays filled links!)
        $socials = [
            ['platform' => 'Email', 'label' => 'Official Email', 'display_value' => null, 'url' => null, 'icon_key' => 'mail', 'display_order' => 1, 'is_active' => true],
            ['platform' => 'LinkedIn', 'label' => 'LinkedIn Profile', 'display_value' => null, 'url' => null, 'icon_key' => 'linkedin', 'display_order' => 2, 'is_active' => true],
            ['platform' => 'GitHub', 'label' => 'GitHub Repositories', 'display_value' => null, 'url' => null, 'icon_key' => 'github', 'display_order' => 3, 'is_active' => true],
            ['platform' => 'Instagram', 'label' => 'Instagram', 'display_value' => null, 'url' => null, 'icon_key' => 'instagram', 'display_order' => 4, 'is_active' => true],
            ['platform' => 'WhatsApp', 'label' => 'WhatsApp Direct', 'display_value' => null, 'url' => null, 'icon_key' => 'whatsapp', 'display_order' => 5, 'is_active' => true],
            ['platform' => 'MediaTech Digital', 'label' => 'MediaTech Digital Website', 'display_value' => null, 'url' => null, 'icon_key' => 'globe', 'display_order' => 6, 'is_active' => true],
        ];

        foreach ($socials as $soc) {
            SocialLink::updateOrCreate(['platform' => $soc['platform']], $soc);
        }

        // 8. Site Settings & SEO Settings
        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'primary_accent' => '#38BDF8',
                'accent_preset' => 'electric-blue',
                'background_color' => '#090B0E',
                'typography' => 'Manrope',
                'default_theme' => 'dark',
                'website_status' => 'online',
                'footer_title' => 'Ahmad Azky Muzaki',
                'footer_tagline' => 'Founder & CEO, MediaTech Digital // Indonesia',
            ]
        );

        SeoSetting::updateOrCreate(
            ['page_key' => 'global'],
            [
                'site_title' => 'Ahmad Azky Muzaki | Founder MediaTech Digital & Software Developer',
                'meta_description' => 'Personal branding platform of Ahmad Azky Muzaki: Technology Entrepreneur, Founder & CEO of MediaTech Digital, Software Developer, and Network Infrastructure Enthusiast.',
                'keywords' => 'Ahmad Azky Muzaki, MediaTech Digital, MediaTech Billing, Software Developer Indonesia, Network Infrastructure, ISP Billing',
                'og_title' => 'Ahmad Azky Muzaki | Building Technology. Creating Possibilities.',
                'og_description' => 'Exploring the intersection of software development, SaaS platforms, and fiber optic network infrastructure.',
                'twitter_card' => 'summary_large_image',
                'robots_meta' => 'index, follow',
                'enable_person_schema' => true,
            ]
        );

        SeoSetting::updateOrCreate(
            ['page_key' => 'projects'],
            [
                'site_title' => 'Projects & Systems | Ahmad Azky Muzaki',
                'meta_description' => 'Software platforms, multi-tenant SaaS, and fiber optic network management systems built by Ahmad Azky Muzaki.',
                'robots_meta' => 'index, follow',
                'enable_person_schema' => false,
            ]
        );

        ActivityLog::updateOrCreate(
            ['action' => 'system_seeded', 'module' => 'System Settings'],
            [
                'user_id' => $admin->id,
                'description' => 'Initial portfolio CMS database seeded with Ahmad Azky Muzaki profile, 4 journey phases, and 5 projects.',
                'ip_address' => '127.0.0.1',
            ]
        );
    }
}
