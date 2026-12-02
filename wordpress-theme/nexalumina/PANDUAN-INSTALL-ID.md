# PANDUAN INSTALL & DEPLOY TEMA NEXALUMINA (Bahasa Indonesia)

Panduan lengkap dari nol sampai website online — dibuat untuk kebutuhan test
rekrutmen WordPress Developer (deploy ke hosting publik + konten dikelola
via Pages, bukan hardcode).

---

## BAGIAN 1 — PERSIAPAN HOSTING (pilih salah satu)

### Opsi A — Hosting berbayar (PALING DISARANKAN, ± Rp 20-50rb/bln)
1. Daftar di salah satu: **Niagahoster**, **Hostinger**, **Domainesia**, atau **Rumahweb**.
2. Beli paket hosting termurah + domain (bisa subdomain gratis mis. `namakamu.niagahoster.site`).
3. Semua penyedia ini punya **installer WordPress 1-klik** di control panel (cPanel > Softaculous).
4. Install WordPress melalui installer tersebut → catat username & password admin yang kamu buat.

### Opsi B — Hosting gratis (jika benar-benar tanpa budget)
1. Daftar di **InfinityFree** (infinityfree.com) atau **Profreehost**.
2. Buat akun, pilih subdomain gratis (mis. `nexalumina.epizy.com`).
3. Di control panel, buka **Softaculous > WordPress > Install**.
4. Catat URL wp-admin, username, password.

> Catatan: hosting gratis kadang lambat & ada iklan. Untuk test HRD,
> hosting berbayar memberi kesan jauh lebih profesional.

---

## BAGIAN 2 — INSTALL TEMA NEXALUMINA

### Langkah 1 — Upload tema
1. Zip folder tema: pilih semua file di dalam folder `nexalumina/` lalu jadikan
   satu file `nexalumina.zip` (PENTING: zip-kan ISI folder, bukan foldernya —
   style.css harus berada di root zip).
2. Login ke wp-admin situs kamu: `https://domainkamu.com/wp-admin`
3. Buka **Appearance > Themes > Add New > Upload Theme**.
4. Pilih `nexalumina.zip` > **Install Now** > **Activate**.

### Langkah 2 — Halaman Home otomatis
Saat tema diaktifkan:
- Halaman **"Home"** dibuat OTOMATIS dan sudah berisi SEMUA section landing
  page (Hero + form, Services, Process, Why Us, Pricing, Case Studies,
  Security, Results/KPI).
- Halaman tersebut langsung dijadikan **static front page**.
- Jadi website kamu langsung tampil seperti desain referensi. 🎉

Jika karena suatu hal front page belum diatur manual:
**Settings > Reading > "Your homepage displays" > A static page > Homepage: Home**.

### Langkah 3 — Atur pengaturan global (Customizer)
Buka **Appearance > Customize**:
| Pengaturan | Menu | Keterangan |
|---|---|---|
| Logo | Site Identity > Logo | Opsional; default sudah pakai logo teks NEXALUMINA |
| Warna aksen | Theme Options > Primary Accent Color | Default `#52de4f` (hijau neon) |
| Nomor WhatsApp | Theme Options > WhatsApp Number | Format `62812xxxxxxx` (tanpa +, tanpa spasi) — dipakai form quote & tombol chat |
| Email / Telepon / Alamat / Jam kerja | Theme Options > Contact Details | Tampil di footer |

Klik **Publish**.

### Langkah 4 — Menu navigasi
**Appearance > Menus** > buat menu baru > tambahkan Custom Link:
- `/#home` (HOME), `/#services` (SERVICES), `/#portfolio` (PORTFOLIO),
  `/#pricing` (PRICING), `/#about` (ABOUT US), link Blog (BLOG), `/#contact` (CONTACT)
> Assign ke lokasi **Primary Menu** > Save.
(Jika tidak dibuat, tema menampilkan menu demo otomatis.)

---

## BAGIAN 3 — MENGEDIT KONTEN (SEMUA VIA PAGES, TIDAK ADA HARDCODE)

1. **Pages > Home** — semua teks halaman depan ada di sini:
   - Klik teks mana pun (judul, paragraf, list) → langsung ketik untuk mengubah.
   - Setiap section dikelompokkan sebagai blok (bisa dipindah/dihapus/diduplikat).
2. **Mengganti gambar** (screenshot portfolio / ilustrasi pricing):
   - Klik gambarnya > ikon ganti gambar > Upload media baru.
3. **Menambah section baru**: klik `+` > cari kategori **"NexaLumina Sections"** >
   pilih pattern (Hero, Services, Pricing, dll) > konten pattern masuk ke editor
   dan tersimpan di database (bisa diedit bebas).
4. **Form quote**: default-nya mengirim ke WhatsApp (tanpa plugin). Jika ingin
   pakai Contact Form 7: install plugin > buat form > hapus blok "Custom HTML"
   berisi form di section Hero > ganti dengan shortcode CF7.

---

## BAGIAN 4 — CEK RESPONSIVE

Sebelum dikirim ke HRD, cek di ukuran layar berbeda:
1. Buka website → tekan `F12` → aktifkan Device Toolbar (`Ctrl+Shift+M`).
2. Coba: **iPhone SE (375px)**, **iPad (768px)**, **Desktop (1280px)**.
3. Pastikan: nav berubah jadi tombol hamburger di mobile, grid kartu
   menumpuk 2 kolom, form hero pindah ke bawah teks, footer jadi 2 kolom.

---

## BAGIAN 5 — DELIVERY / PENGIRIMAN KE HRD

Siapkan akun demo untuk HRD:
1. **Users > Add New** — Username: `hrd_reviewer`, password yang mudah
   (mis. `ReviewNexa123!`), role: **Administrator**.
2. Kirim email balasan ke HRD berisi (template):

   > Berikut hasil pengerjaan test WordPress Developer:
   >
   > - **Website**: https://domainkamu.com
   > - **wp-admin**: https://domainkamu.com/wp-admin
   > - **Username**: hrd_reviewer
   > - **Password**: ReviewNexa123!
   >
   > Catatan implementasi:
   > - Semua konten halaman dikelola via **Pages > Home** (block editor) —
   >   tidak ada konten hardcode di file tema.
   > - **Appearance > Customize** hanya untuk pengaturan global: logo, warna
   >   aksen, nomor WhatsApp, dan detail kontak.
   > - Navigasi dikelola via **Appearance > Menus** (location: Primary).
   > - Desain responsive (mobile, tablet, desktop).
   > - Form quote terhubung ke WhatsApp; bisa diganti Contact Form 7 jika
   >   diperlukan.

3. **Screenshot bukti** (opsional tapi bagus): tampilan desktop + mobile +
   tampilan editor Pages > Home yang menunjukkan konten bisa diedit.

---

## TROUBLESHOOTING

| Masalah | Solusi |
|---|---|
| Halaman depan kosong | Settings > Reading > pilih static page "Home" |
| Menu tidak muncul | Appearance > Menus > pastikan di-assign ke "Primary Menu" |
| Form tidak membuka WhatsApp | Cek nomor WA di Customizer (format 62xxx) |
| Gambar hilang setelah pindah domain | Buka Pages > Home, klik gambar, upload ulang |
| Ingin reset halaman Home | Trashed pages bisa direstore dari Pages > Trash |

Selamat mengerjakan — desain, struktur, dan sistemnya sudah siap tempur. 🚀
