# WordPress Developer Test — "Nexora Terminal" Custom Theme

Tantangan rekrutmen WordPress Developer: mereplikasi desain web agency dari
gambar referensi yang diburamkan menggunakan WordPress, dengan konten
**100% dikelola via dashboard** (tanpa hardcode) dan deploy ke hosting publik.

## Hasil

| Item | Link |
|---|---|
| **Website (live)** | https://mochwafiqizna.infinityfreeapp.com/ |
| **WordPress Admin** | https://mochwafiqizna.infinityfreeapp.com/wp-admin/ |
| **Tema final (source)** | [`workdir/nexora/`](workdir/nexora/) — v1.0.9 |
| **Package siap upload** | [`workdir/nexora-final-v1.0.9.zip`](workdir/nexora-final-v1.0.9.zip) |

> Kredensial wp-admin diserahkan terpisah (tidak disimpan di repo demi keamanan).

## Pemenuhan Syarat Test

1. **Konten tanpa hardcode** — seluruh section halaman (Hero + form quote,
   Services, Process, Benefits/Why Us, Case Studies, Security, Stats/Results,
   Pricing, CTA, Quote Form) dikirim sebagai **10 block patterns**. Saat tema
   diaktifkan, installer otomatis membuat halaman-halaman + menu dan mengisi
   konten awal, sehingga semuanya jadi konten normal di database yang bisa
   diedit via **Pages**.
2. **Customizer hanya untuk identitas global** — logo, warna aksen, dan
   pengaturan kontak (WhatsApp, dsb.) dikelola dari **Appearance → Customize**,
   sesuai batasan soal.
3. **Responsive** — layout desktop + mobile (menu hamburger, carousel
   case-studies yang bisa di-swipe), diverifikasi via screenshot QA.
4. **Deploy di hosting publik** — InfinityFree (subdomain gratis), WordPress
   self-hosted.
5. **Kemiripan dengan referensi** — proses membaca gambar referensi yang
   diburamkan dilakukan berlapis (analisis utuh + zoom per-section + sharpening
   menggunakan AI Vision), lalu hasil implementasi dibandingkan ulang
   side-by-side dan diiterasi sampai mendekati 100% (artefak perbandingan ada
   di folder `workdir/` dan `wordpress-task/`).

## Struktur Repo

```
workdir/nexora/                  TEMA FINAL yang ter-deploy (Nexora Terminal v1.0.9)
├── patterns/                    10 block patterns (hero, services, process, dst.)
├── inc/
│   ├── installer.php             Auto-setup: buat pages, menu, sideload gambar
│   ├── customizer.php            Setting logo / warna / kontak
│   ├── content.php               Helper konten
│   └── template-tags.php
├── templates/ parts/            Template block theme + header/footer part
├── assets/                       CSS, JS, gambar tema
└── theme.json, style.css, functions.php

wordpress-theme/nexalumina/      Iterasi awal tema (block theme versi 1)
wordpress-kit/nexalumina/        Iterasi awal tema (classic theme + demo content)
public/theme-preview/            Preview statis (HTML/CSS)
workdir/                         Artefak QA: screenshot, perbandingan, AI analysis
wordpress-task/                   Analisis referensi & QA visual per-section
reference/                       Gambar referensi + hasil verifikasi akhir
src/                             Replika Next.js (dipakai untuk QA visual cepat)
```

## Cara Pakai Tema

1. Login wp-admin → **Appearance → Themes → Add New → Upload Theme**.
2. Upload `workdir/nexora-final-v1.0.9.zip` → **Activate** (installer akan
   otomatis membuat halaman + menu + mengisi konten awal).
3. Ubah konten: **Pages** (semua section adalah block biasa).
4. Ubah logo/warna/kontak: **Appearance → Customize**.

## Stack & Catatan Teknis

- WordPress block theme (WordPress 6.4+), PHP 7.4+.
- Form quote mengarah ke WhatsApp dengan data visitor terisi otomatis
  (tanpa plugin form).
- Font & asset dibundel lokal di dalam tema.
- Tidak ada plugin pihak ketiga yang dibutuhkan untuk tampilan.
