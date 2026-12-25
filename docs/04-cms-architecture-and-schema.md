# Arsitektur Integrasi & Skema Database: Ahmad Azky Muzaki Laravel CMS

## 1. Hasil Audit Repositori Awal
- **Frontend Eksisting**: `index.html`, `assets/styles.css`, `assets/app.js`, `assets/favicon.svg`, dan `data/portfolio-data.js` dengan desain *Swiss Dark Architectural Grid* (Deep Charcoal `#090B0E`, Off-White `#F2F5F8`, Muted Gray `#94A3B5`, Electric Blue `#38BDF8` / Burnt Orange `#F97316`).
- **Strategi Integrasi**:
  - Mempertahankan 100% stylesheet, struktur 9 bagian halaman, interaksi timeline, filter *Typographic Technology Wall*, dan animasi *scroll-reveal* / parallax dari frontend eksisting ke dalam `public/portfolio/` dan Blade view `resources/views/portfolio/index.blade.php` serta `resources/views/portfolio/project-show.blade.php`.
  - Membangun aplikasi **Laravel 9.x + Blade + Tailwind CSS + Alpine.js + MySQL** langsung di root workspace dengan pemisahan logis antara controller publik (`App\Http\Controllers\PortfolioController`) dan controller admin (`App\Http\Controllers\Admin\*` di bawah middleware `auth` + security headers).

## 2. Pemetaan Routing Utama
- `GET /` : Public Portfolio dinamis (hanya menampilkan proyek/journey/skill/section/social yang berstatus *published* / *visible*).
- `GET /projects/{slug}` : Halaman detail proyek publik (atau mode preview draft menggunakan signed URL / preview token berbatas waktu).
- `GET /preview` : Mode pratinjau halaman utama beserta perubahan draft menggunakan token pratinjau berbatas waktu (`preview_tokens` / Laravel temporary signed URL).
- `GET /sitemap.xml` & `GET /robots.txt` : Dihasilkan secara dinamis dari tabel `projects` (published) dan `seo_settings`.
- `GET|POST /admin/login` & `POST /admin/logout` : Autentikasi admin dengan *rate limiting* (maksimal 5 percobaan per menit per IP+email), regenerasi session, dan pencatatan `activity_logs`.
- `GET /admin/*` : 12 modul Admin CMS yang seluruhnya terproteksi middleware `auth`.

## 3. Skema Database Terstruktur (13 Tabel MySQL)
1. `users` : Akun administrator (`id`, `name`, `email` unique, `password` bcrypt, `avatar_media_id` FK nullable, `last_login_at`, `last_login_ip`, `remember_token`, timestamps).
2. `media` : Pustaka berkas terpusat (`id`, `uuid` unique, `title`, `original_name`, `file_name` unique, `disk`, `directory`, `path`, `mime_type`, `extension`, `size_bytes`, `width`, `height`, `alt_text`, `uploaded_by` FK `users`, timestamps).
3. `profiles` : Data identitas utama (`id`, `full_name`, `display_name`, `monogram`, `professional_title`, `personal_headline`, `headline_accent`, `short_bio`, `full_bio`, `profile_media_id` FK `media` nullable, `location`, `email`, `phone`, `current_position`, `company_name`, `positioning_list` JSON array terstruktur untuk tag baris, `education_history` JSON terstruktur untuk riwayat institusi, timestamps).
4. `journeys` : Timeline perjalanan (`id`, `year_range`, `title`, `description`, `category` indexed, `display_order` indexed, `is_published` indexed, `is_featured`, timestamps, `deleted_at` softDeletes).
5. `projects` : Proyek portofolio (`id`, `title`, `slug` unique, `category`, `short_description`, `full_description`, `featured_media_id` FK `media` nullable, `diagram_type`, `role`, `technologies` array/tag, `features` array/poin fitur, `project_url`, `github_url`, `project_status` indexed, `is_published` indexed, `is_featured` indexed, `display_order` indexed, `seo_title`, `seo_description`, timestamps, `deleted_at` softDeletes).
6. `project_images` : Relasi galeri multi-gambar proyek (`id`, `project_id` FK cascade, `media_id` FK restrict/null, `caption`, `display_order`, timestamps).
7. `skill_categories` : Kelompok teknologi (`id`, `name`, `slug` unique, `display_order`, `is_visible`, timestamps).
8. `skills` : Daftar teknologi (`id`, `skill_category_id` FK cascade, `name`, `icon_label`, `media_id` FK nullable, `description`, `proficiency_label`, `display_order`, `is_visible`, timestamps).
9. `content_sections` : Pengelolaan bagian halaman (`id`, `section_key` unique [`about`, `what_i_do`, `beyond_tech`, `philosophy`, `contact`, `footer`], `section_label`, `heading`, `subtitle`, `body_html` sanitized, `extra_items`, `is_visible`, `display_order`, timestamps).
10. `social_links` : Saluran kontak & media sosial (`id`, `platform`, `label`, `display_value`, `url`, `icon_key`, `display_order`, `is_active`, timestamps).
11. `site_settings` : Pengaturan visual & sistem (`id`, `logo_media_id` FK nullable, `favicon_media_id` FK nullable, `primary_accent`, `accent_preset`, `background_color`, `typography`, `default_theme`, `website_status`, `nav_visibility`, `footer_copyright`, `footer_tagline`, `preview_secret_note`, timestamps).
12. `seo_settings` : Pengaturan SEO global & per halaman (`id`, `page_key` unique [`global`, `home`, `projects`], `site_title`, `meta_description`, `keywords`, `canonical_url`, `og_title`, `og_description`, `og_media_id` FK nullable, `twitter_card`, `robots_meta`, `custom_robots_txt`, `enable_person_schema`, timestamps).
13. `activity_logs` : Jejak audit aktivitas admin (`id`, `user_id` FK nullable, `action`, `module`, `subject_type`, `subject_id`, `description`, `ip_address`, `user_agent`, timestamps).
