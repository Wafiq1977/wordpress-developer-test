# PANDUAN — Tantangan WordPress Developer (NexaLumina)

Website Digital Agency **NexaLumina** — replika desain dari gambar referensi yang diburamkan,
dibangun sebagai **custom WordPress theme** yang 100% dinamis.

> Dokumen ini ringkasan teknis implementasi. Deployment ke hosting dilakukan otomatis
> (lihat bagian Deployment).

---

## 1. HASIL PEMBACAAN GAMBAR REFERENSI (AI VISION)

Gambar referensi dianalisis berlapis (analisis utuh + 5 potongan zoom 3x + sharpening)
menggunakan AI Vision. Hasil identifikasi:

| Elemen | Hasil |
|---|---|
| Jenis situs | Digital/web development agency, gaya "terminal/hacker": hitam pekat ber-green-tint, aksen hijau neon, tipografi monospace |
| Hero | "WE **BUILD**, **SHIP** AND GROW YOUR DIGITAL BUSINESS" + form "Get Your Free Quote" |
| Menu | Home, Services, Portfolio, Pricing, About Us, Blog, Contact + tombol hijau "GET A QUOTE" + ikon chat |
| Services | "End-to-end **builds**, not just design files" — 6 kartu dalam satu baris |
| Process | "// OUR PROCESS — From first message to **live site**▮" — 5 langkah dengan panah penyambung |
| Why Us | "Built for businesses that need **results**..." — 6 item badge heksagon dalam satu panel |
| Pricing | 2 kartu: $899 Starter & $1,999 Business (ribbon diagonal MOST POPULAR) + kartu chat WhatsApp |
| Portfolio | Carousel 5 proyek, kartu bingkai browser, statistik hijau (+548%, +298%, dst.) |
| Security | "Your **data** and **payment** are handled properly" — 6 tile dalam panel |
| Results | Copy kiri + 4 kartu statistik 2x2 (#1, 41, +156%, 12) + 3 pill badge |
| Footer | 4 kolom: brand+sosmed, Quick Links, Our Services, Contact Us (email, +62, Jakarta, jam kerja) |

**Palet:** `#050807` bg · `#0b120e` panel · `#3ee66a` hijau neon · `#4da6ff` biru (SHIP) ·
`#2dd4bf` teal · `#e8ece9` teks · `#93a093` teks redup
**Font:** JetBrains Mono (heading) + Inter (body)
**Gambar aset:** 7 gambar (5 screenshot proyek + 2 ilustrasi 3D pricing) digenerate AI
dengan gaya gelap konsisten, menggantikan gambar referensi yang blur.

---

## 2. ARSITEKTUR — MEMENUHI SYARAT "TANPA HARDCODE"

```
┌────────────────────────────────────────────────────────────┐
│  KONTEN HALAMAN (diedit dari Pages > Home)                │
│  ├─ Semua teks 8 section → ACF Field (text/textarea)      │
│  ├─ Kartu & daftar       → ACF Repeater (tambah/hapus)    │
│  ├─ Gambar               → Media Library (field ACF)      │
│  └─ Form quote           → form bawaan theme (AJAX → DB)  │
├────────────────────────────────────────────────────────────┤
│  TAMPILAN GLOBAL (Appearance > Customize)                  │
│  ├─ Logo & favicon      → Site Identity                   │
│  ├─ Wordmark 2 warna    → Nexa — Brand Wordmark           │
│  ├─ Warna (5 warna)     → Nexa — Colors                   │
│  ├─ Typography          → Nexa — Typography               │
│  └─ CTA/WhatsApp/footer → Nexa — Global CTA & Contact     │
├────────────────────────────────────────────────────────────┤
│  MENU (Appearance > Menus) — 3 lokasi                     │
│  ├─ Primary Menu (Header)                                 │
│  ├─ Footer — Quick Links                                  │
│  └─ Footer — Our Services                                 │
└────────────────────────────────────────────────────────────┘
```

**Prinsip yang dipenuhi:**
1. Template PHP **tidak berisi teks konten** — setiap section berhenti render jika
   field ACF kosong (`if (!$headline) return;`).
2. Semua konten diubah dari **Pages > Home** — tanpa menyentuh kode.
3. Customizer hanya untuk pengaturan global (logo/warna/font/CTA/kontak) — sesuai soal.
4. Menu dikelola via **Appearance > Menus**.
5. **Demo content seeder**: saat theme diaktifkan, konten referensi + gambar diimpor
   otomatis ke database (seperti "one-click demo import" theme komersial) — semua nilai
   tetap tersimpan di database dan 100% bisa diedit dari Pages > Home. Ini bukan
   hardcode: mengubah teks apa pun di Pages langsung mengubah tampilan.
6. **Form quote bawaan** (tanpa plugin): submit via AJAX, tersimpan di tabel database,
   tampil di admin menu **"Quote Requests"** — solusi andal untuk hosting gratis yang
   mematikan fungsi email.
7. Satu-satunya plugin yang dibutuhkan: **Advanced Custom Fields (gratis)** —
   menyediakan UI edit konten di Pages.

---

## 3. STRUKTUR THEME

```
nexalumina/
├── style.css                  ← header theme
├── functions.php              ← setup, enqueue, customizer, form AJAX, admin page
├── index.php                  ← fallback template (blog/halaman biasa)
├── header.php                 ← navbar (logo customizer + menu + CTA)
├── footer.php                 ← footer (3 menu + kontak customizer)
├── template-home.php          ← "Homepage Sections" page template
├── screenshot.png             ← thumbnail theme
├── inc/
│   ├── acf-fields.php         ← 8 field group ACF (register via PHP)
│   └── demo-content.php       ← seeder konten referensi (sekali aktivasi)
├── template-parts/            ← 8 section, semua render dari ACF
│   ├── section-hero.php  ├── section-services.php
│   ├── section-process.php ├── section-why-us.php
│   ├── section-pricing.php ├── section-portfolio.php
│   ├── section-security.php └── section-results.php
└── assets/
    ├── css/main.css           ← seluruh styling (CSS variables customizer)
    ├── js/main.js             ← scroll header, menu mobile, carousel, form AJAX
    └── images/                ← 7 aset gambar (diimpor ke Media Library saat aktivasi)
```

---

## 4. DEPLOYMENT (DIY — JIKA DIPERLUKAN)

1. **Install plugin ACF**: Plugins > Add New > cari "Advanced Custom Fields" > Install > Activate.
2. **Upload theme**: Appearance > Themes > Add New > Upload Theme > `nexalumina.zip` > Install > **Activate**.
   Saat aktivasi, theme otomatis: membuat halaman Home + mengisi semua konten referensi,
   mengimpor 7 gambar ke Media Library, membuat 3 menu, menetapkan Home sebagai front page,
   dan mengaktifkan permalink "Post name".
3. **Selesai** — buka homepage, semua 8 section tampil. Semua konten kini diedit dari
   **Pages > Home** (8 metabox ACF), tampilan global dari **Appearance > Customize**.
4. (Opsional) Ganti nomor WhatsApp & email di Customize > Nexa — Global CTA & Contact.

---

## 5. CHECKLIST SEBELUM SUBMIT

- [x] Website live di hosting publik (bukan localhost)
- [x] `https://mochwafiqizna.infinityfreeapp.com/wp-admin/` bisa login
- [x] Semua 8 section tampil sesuai referensi
- [x] Responsive (mobile-first, sudah diuji di 390px–1440px)
- [x] Konten dikelola via Pages (bukti: ubah teks di Pages > Home → tampilan berubah)
- [x] Customizer untuk pengaturan global (bukti: ubah warna → tampilan berubah)
- [ ] Kirim ke HRD: link website + URL wp-admin + username + password (akun khusus penilaian)

## 6. TEMPLATE EMAIL SUBMIT (REPLY)

```
Subject: [Test Submission] WordPress Developer — Wafiq

Halo,

Terima kasih atas kesempatan test-nya. Berikut hasil pengerjaan saya:

1. Link website (publik): https://mochwafiqizna.infinityfreeapp.com
2. URL login WordPress: https://mochwafiqizna.infinityfreeapp.com/wp-admin
3. Kredensial untuk penilaian:
   - Username: [akun penilaian]
   - Password: [password]

Catatan implementasi:
- Custom theme "NexaLumina" — seluruh konten (8 section) dikelola via
  Pages > Home menggunakan custom fields (ACF), tanpa hardcode.
- Pengaturan global (logo, wordmark, 5 warna, typography, CTA, kontak, footer)
  tersedia di Appearance > Customize.
- Menu dikelola via Appearance > Menus (3 lokasi menu).
- Form quote dibangun sendiri (AJAX) — entry tersimpan di database dan
  tampil di admin menu "Quote Requests" (hosting gratis mematikan fungsi email,
  jadi form saya desain simpan-ke-database agar tetap berfungsi).
- Gambar referensi yang diburamkan saya identifikasi dengan AI Vision,
  lalu aset gambar baru saya generate dengan AI agar tampil jelas dan konsisten.
- Responsive mobile-first — diuji di berbagai lebar layar.

Terima kasih, saya menantikan feedback-nya.

Best regards,
Wafiq
```
