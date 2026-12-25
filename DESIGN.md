# DESIGN.md: Ahmad Azky Muzaki (Founder & Technology Builder Edition)

## 1. Brand Identity & Positioning
- **Name**: Ahmad Azky Muzaki
- **Positioning**: Technology Entrepreneur, Founder & CEO of MediaTech Digital, Software & System Developer, Network Infrastructure Enthusiast, IT Student (ITTS), Alumni Teknik Mesin SMKN Jateng Purbalingga (2023).
- **Design Read**: Personal branding platform and founder portfolio for Ahmad Azky Muzaki in a Swiss dark editorial founder style, dial `ENERGY 2 / RHYTHM 3 / MOTION 3`.
- **Dial**: `ENERGY 2 / RHYTHM 3 / MOTION 3`

## 2. Page Structure (9 Distinct Editorial Sections, RHYTHM 3)
Setiap bagian menggunakan komposisi yang berbeda agar tidak jatuh ke pola kartu berulang:
1. **A. Hero (`#hero`)**: Tata letak arsitektural 3 kolom ala founder teknologi (Headline besar + CTA | Bingkai foto profil dengan sudut retikel `[ ]` | Kolom metadata identitas, peran, lokasi, dan latar pendidikan).
2. **B. About Me (`#about`)**: Tata letak editorial 2 kolom asimetris (*"More Than Just a Developer."*) dengan judul lengket (*sticky*) di kiri dan narasi jujur perjalanan dari SMK Teknik Mesin ke Teknologi Informasi & MediaTech Digital di kanan.
3. **C. My Journey (`#journey`)**: Timeline interaktif (`2023` hingga `2025 - Present`) dengan pemilih periode aktif dan lintasan kronologi vertikal yang mudah diperbarui lewat file konfigurasi.
4. **D. What I Do (`#expertise`)**: Matriks garis tipis `1px` Swiss 2x2 (*shared-border architectural grid*, bukan kartu mengambang) untuk *Software Development*, *Network Infrastructure*, *Digital Business*, dan *System Integration*.
5. **E. Featured Projects (`#projects`)**: Baris studi kasus bernomor (`01` s/d `05`: *MediaTech Billing*, *MediaTech Digital*, *EverAfter*, *Fiber Network Management*, *Network Monitoring System*) dengan diagram pratinjau sistem, peran, stack, fitur kunci, status proyek, serta modal inspeksi detail.
6. **F. Technology Stack (`#stack`)**: *Typographic Technology Wall* yang dikelompokkan dalam 4 jalur struktural (*Programming*, *Framework & Tools*, *Database*, *Infrastructure*) dengan filter sorotan interaktif, tanpa tumpukan kartu kecil.
7. **G. Beyond Technology (`#beyond`)**: Daftar eksplorasi personal (*Photography & Videography*, *Drone Technology*, *Exploring New Technology*, *Digital Creativity*, *Learning & Experimentation*) berdampingan dengan galeri foto yang dapat diperbarui mandiri.
8. **H. Personal Philosophy (`#philosophy`)**: Pernyataan editorial tipografi berukuran besar (*"Stay Curious. Keep Building."*).
9. **I. Contact (`#contact`)**: Direktori saluran kontak (*Email*, *LinkedIn*, *GitHub*, *Instagram*, *WhatsApp*, *MediaTech Digital*) dengan penanda tautan placeholder yang dapat diedit langsung dari konfigurasi/CMS serta formulir diskusi ide.

## 3. Color System (Dark Theme Primary + Accessible Light Mode)
Mengacu pada arahan *Deep Black / Charcoal*, *Off White*, *Muted Gray*, dan satu aksen *Electric Blue* (dengan opsi preset *Burnt Orange* di panel konfigurasi):

| Token | Dark Theme (Utama) | Light Theme (Sekunder) | Kontras WCAG AA | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `--bg-canvas` | `#090B0E` | `#F5F6F8` | Dasar halaman | Kanvas utama Deep Charcoal / Swiss Paper |
| `--bg-panel` | `#0F1318` | `#FFFFFF` | Permukaan struktur | Panel arsitektural & modal |
| `--border-grid` | `#1E2631` | `#D5DCE4` | Garis `1px` | Garis kisi Swiss pemisah modul |
| `--text-primary` | `#F2F5F8` | `#0D1218` | `17.1:1` / `16.4:1` | Judul & teks bacaan utama |
| `--text-muted` | `#94A2B3` | `#475569` | `7.1:1` / `7.0:1` | Teks sekunder & keterangan metadata |
| `--accent` | `#38BDF8` (Electric Blue) | `#0369A1` (Deep Electric Blue) | `9.8:1` (ink `#041019`) / `6.1:1` (`#FFF`) | Sorotan kata kunci, indikator aktif, & CTA utama |

## 4. Typography System
- **Heading & UI Sans**: `'Manrope', 'Inter', system-ui, -apple-system, sans-serif` (tegas, geometris modern, proporsi bersih untuk ukuran display besar `clamp(2.4rem, 5vw, 4.4rem)`).
- **Technical Labels**: `'JetBrains Mono', ui-monospace, Consolas, monospace` (khusus penomoran indeks `01..05`, label metadata, dan kategori stack).

## 5. Written Design Rationale (R-31 One-Line Reasons)
- **Why Deep Charcoal (`#090B0E`) with Electric Blue (`#38BDF8`)?** Mencerminkan karakter founder infrastruktur jaringan, server, dan software modern sesuai arahan gelap utama sambil menjaga kontras baca AAA.
- **Why a 3-zone architectural Hero instead of a centered SaaS hero?** Memperkenalkan sosok personal Ahmad Azky Muzaki (wajah/placeholder, status CEO MediaTech Digital, dan latar belakang nyata) sejak layar pertama, bukan menjual produk tunggal.
- **Why Manrope/Inter paired with restrained monospace indices?** Menghadirkan ketegasan Swiss editorial pada judul besar sekaligus kerapian penomoran teknis tanpa terlihat seperti jendela terminal palsu.
- **Why `1px` shared-border grids instead of floating shadowed cards?** Menghindari penumpukan kartu di setiap bagian sehingga halaman terasa kokoh dan dirancang secara arsitektural.
- **Why a Typographic Wall for the Technology Stack?** Menampilkan 18 teknologi lintas bahasa, database, hingga perangkat keras OLT/MikroTik secara ringkas dan mudah dipindai tanpa kotak ikon berulang.
- **Why custom technical system schematics as project previews?** Mewakili arsitektur nyata *MediaTech Billing*, *Fiber Mapping*, dan *OLT Monitoring* secara relevan sebelum tangkapan layar asli diunggah pemilik.
- **Why a square sun/crescent geometric icon for the header theme toggle?** Menggantikan tombol teks utilitas agar header publik bersih dari tautan internal admin namun tetap memberi sinyal fungsi ganti tema yang universal.

## 6. Motion System (MOTION 3)
- **Scroll halus**: Lenis hanya untuk pengguna mouse. Layar sentuh memakai scroll bawaan perangkat.
- **Kemunculan bertahap**: `data-reveal` (naik), `data-reveal="wipe"` (terbuka dari samping), `data-split="title"` (judul per kata), `data-split="scroll"` (kalimat menyala mengikuti scroll).
- **Parallax**: `data-drift` untuk lapisan hero, `data-parallax-frame` untuk gambar di dalam bingkai, `data-backdrop` untuk tanda registrasi di latar.
- **Foto latar**: Hero, Philosophy, dan Contact, diatur dari CMS > Appearance. Lapisan pudar menjaga teks tetap terbaca di atas foto apa pun.
- **Kursor**: cahaya aksen dan cincin yang mengikuti kursor, hanya untuk pengguna mouse.
- **Batas aman**: semua gerak bergantung pada class `motion` di `<html>`. Class itu tidak dipasang untuk pengunjung yang memilih *reduced motion*, dan dilepas otomatis bila `portfolio.js` gagal dimuat.
