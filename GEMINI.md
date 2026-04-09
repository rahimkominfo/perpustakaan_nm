# Frontend UI/UX Plan — Perpustakaan Digital Masjid Jami Nailul Maram

Rancangan detail antarmuka pengguna, navigasi, dan pengalaman pengguna (UX) untuk aplikasi perpustakaan digital dan arsip terpadu.

---

## 1. Design System & Visual Identity

### 1.1 Palet Warna

| Token | Hex | Penggunaan |
|---|---|---|
| `primary-900` | `#064E3B` | Teks heading utama, navbar aktif |
| `primary-700` | `#047857` | Tombol utama, link hover |
| `primary-500` | `#10B981` | Aksen, badge, ikon aktif |
| `primary-100` | `#D1FAE5` | Background highlight, card hover |
| `primary-50`  | `#ECFDF5` | Background section alternating |
| `gold-500`    | `#D4A843` | Aksen Islami, ornamen, border badge |
| `gold-100`    | `#FDF6E3` | Background hero section |
| `neutral-900` | `#111827` | Body text |
| `neutral-600` | `#4B5563` | Secondary text |
| `neutral-200` | `#E5E7EB` | Border, divider |
| `neutral-50`  | `#F9FAFB` | Background utama |
| `white`       | `#FFFFFF` | Card background |
| `red-500`     | `#EF4444` | Status "Dipinjam" / error |
| `amber-500`   | `#F59E0B` | Status "Pending" |

> [!TIP]
> Warna hijau zamrud (`primary`) merefleksikan identitas Islami, dipasangkan dengan aksen emas (`gold`) untuk kesan premium dan tenang.

### 1.2 Tipografi (Google Fonts)

| Elemen | Font | Weight | Size |
|---|---|---|---|
| Heading (H1) | **Plus Jakarta Sans** | 800 | 2.25rem (36px) |
| Heading (H2) | Plus Jakarta Sans | 700 | 1.875rem (30px) |
| Heading (H3) | Plus Jakarta Sans | 600 | 1.5rem (24px) |
| Body text | **Inter** | 400 | 1rem (16px) |
| Small / Caption | Inter | 400 | 0.875rem (14px) |
| Button | Inter | 600 | 0.875rem |
| Navbar link | Plus Jakarta Sans | 500 | 0.9375rem |

### 1.3 Komponen UI Reusable

Komponen Tailwind yang akan dibuat sebagai partial view CI4 (`app/Views/components/`):

| Komponen | File | Deskripsi |
|---|---|---|
| Navbar | `_navbar.php` | Navigasi utama responsif + dropdown |
| Footer | `_footer.php` | Informasi masjid, link cepat, socmed |
| Card Artikel | `_card_article.php` | Thumbnail, judul, excerpt, tanggal |
| Card Buku | `_card_book.php` | Cover, judul, penulis, badge status |
| Card Media | `_card_media.php` | Thumbnail + ikon play/audio |
| Badge Status | `_badge.php` | Tersedia / Dipinjam / Pending |
| Modal | `_modal.php` | Dialog konfirmasi & preview |
| Pagination | `_pagination.php` | Navigasi halaman |
| Breadcrumb | `_breadcrumb.php` | Navigasi hierarki halaman |
| Alert/Toast | `_alert.php` | Notifikasi sukses/error |
| Sidebar Admin | `_sidebar_admin.php` | Navigasi dashboard admin |
| Audio Player | `_audio_player.php` | Custom player Tailwind |

---

## 2. Struktur Navigasi

### 2.1 Navbar Publik (Guest & Member)

```
┌──────────────────────────────────────────────────────────────────┐
│  🕌 Logo + "Perpustakaan Masjid Nailul Maram"                   │
│                                                                  │
│  Beranda | Tulisan | Katalog Buku | Arsip ▾ | [Login/Register]  │
│                                      ├─ 🖼️ Galeri Gambar        │
│                                      ├─ 🎬 Galeri Video         │
│                                      └─ 🎧 Galeri Audio         │
└──────────────────────────────────────────────────────────────────┘
```

- **Mobile**: Hamburger menu → slide-in sidebar dari kiri
- **Sticky navbar** dengan efek `backdrop-blur` saat scroll
- Jika user login: tombol Login/Register diganti avatar + dropdown menu (Dashboard, Profil, Logout)

### 2.2 Sidebar Admin Dashboard

```
┌─────────────────────────┐
│  🕌 Admin Panel          │
│─────────────────────────│
│  📊 Dashboard Overview   │
│  📝 Moderasi Tulisan     │
│  📚 Katalog Buku         │
│  🖼️ Galeri Gambar        │
│  🎬 Galeri Video         │
│  🎧 Galeri Audio         │
│  👥 Manajemen Pengguna   │
│─────────────────────────│
│  ⚙️ Pengaturan           │
│  🚪 Logout               │
└─────────────────────────┘
```

### 2.3 Sidebar Member Dashboard

```
┌─────────────────────────┐
│  👤 Halo, [Nama User]   │
│─────────────────────────│
│  📊 Dashboard            │
│  ✏️ Tulisan Saya         │
│  ➕ Buat Tulisan Baru    │
│  👤 Profil Saya          │
│─────────────────────────│
│  🏠 Ke Halaman Utama     │
│  🚪 Logout               │
└─────────────────────────┘
```

---

## 3. Layout Halaman — Publik

### 3.1 Homepage (`/`)

```
┌─────────────────────────────────────────────────┐
│ [NAVBAR]                                        │
├─────────────────────────────────────────────────┤
│                                                 │
│  ██ HERO SECTION ██                             │
│  Background: gradient gold-100 → primary-50     │
│  Ornamen geometris Islami (SVG) di sudut        │
│                                                 │
│  "Perpustakaan Digital &                        │
│   Ruang Arsip Terpadu"                          │
│  Masjid Jami Nailul Maram                       │
│                                                 │
│  [🔍 Cari tulisan, buku, atau media...]         │
│                                                 │
│  [Jelajahi Koleksi]  [Mulai Berkontribusi]      │
│                                                 │
├─────────────────────────────────────────────────┤
│                                                 │
│  📊 STATISTIK RINGKAS (4 kolom)                 │
│  ┌─────┐ ┌─────┐ ┌─────┐ ┌─────┐              │
│  │ 120 │ │  85 │ │  45 │ │  30 │              │
│  │Buku │ │Tulis│ │Video│ │Audio│              │
│  └─────┘ └─────┘ └─────┘ └─────┘              │
│  (animate counter on scroll)                    │
│                                                 │
├─────────────────────────────────────────────────┤
│                                                 │
│  📝 TULISAN TERBARU (grid 3 kolom)              │
│  ┌────────┐ ┌────────┐ ┌────────┐              │
│  │ Card   │ │ Card   │ │ Card   │              │
│  │Artikel │ │Artikel │ │Artikel │              │
│  └────────┘ └────────┘ └────────┘              │
│                                                 │
│  [Lihat Semua Tulisan →]                        │
│                                                 │
├─────────────────────────────────────────────────┤
│                                                 │
│  📚 BUKU TERBARU (horizontal scroll / grid)     │
│  ┌──────┐ ┌──────┐ ┌──────┐ ┌──────┐           │
│  │Cover │ │Cover │ │Cover │ │Cover │           │
│  │Badge │ │Badge │ │Badge │ │Badge │           │
│  └──────┘ └──────┘ └──────┘ └──────┘           │
│                                                 │
│  [Lihat Katalog Lengkap →]                      │
│                                                 │
├─────────────────────────────────────────────────┤
│                                                 │
│  🎬 ARSIP TERBARU (3 tab: Video/Audio/Gambar)   │
│  [Video] [Audio] [Gambar]                       │
│  ┌────────┐ ┌────────┐ ┌────────┐              │
│  │Thumb+▶ │ │Thumb+▶ │ │Thumb+▶ │              │
│  └────────┘ └────────┘ └────────┘              │
│                                                 │
├─────────────────────────────────────────────────┤
│ [FOOTER]                                        │
└─────────────────────────────────────────────────┘
```

**Interaksi & Micro-Animasi:**
- Counter statistik: animasi *count-up* saat section masuk viewport
- Card hover: `scale-[1.02]` + `shadow-lg` transisi 300ms
- Scroll CTA hero: animasi `fade-in-up` dengan stagger
- Tab arsip: transisi `slide-fade` saat berpindah tab

### 3.2 Halaman Daftar Tulisan (`/tulisan`)

```
┌─────────────────────────────────────────────────┐
│ [NAVBAR]                                        │
├─────────────────────────────────────────────────┤
│ Breadcrumb: Beranda > Tulisan                   │
│                                                 │
│ Tulisan & Artikel                         🔍    │
│                                                 │
│ Filter: [Semua] [Artikel] [PDF/Modul]           │
│ Kategori: [Fiqih] [Tafsir] [Sirah] [...]       │
│                                                 │
│ ┌────────────────────────────────────────┐      │
│ │ 🖼️ Thumbnail │ Judul Artikel          │      │
│ │              │ Oleh: Nama Kontributor  │      │
│ │              │ 📅 12 Mar 2026 │ 📁 Fiqih│     │
│ │              │ Excerpt singkat...      │      │
│ │              │ [Baca Selengkapnya →]   │      │
│ └────────────────────────────────────────┘      │
│ ┌────────────────────────────────────────┐      │
│ │ ... (list view, vertical stack)        │      │
│ └────────────────────────────────────────┘      │
│                                                 │
│ [Pagination: ‹ 1 2 3 ... 10 ›]                 │
├─────────────────────────────────────────────────┤
│ [FOOTER]                                        │
└─────────────────────────────────────────────────┘
```

### 3.3 Halaman Detail Tulisan (`/tulisan/:slug`)

```
┌─────────────────────────────────────────────────┐
│ [NAVBAR]                                        │
├─────────────────────────────────────────────────┤
│ Breadcrumb: Beranda > Tulisan > [Judul]         │
│                                                 │
│ ┌──────────────────────────────────┐ ┌────────┐ │
│ │                                  │ │SIDEBAR │ │
│ │  Judul Artikel Lengkap           │ │        │ │
│ │  👤 Penulis │ 📅 Tanggal │ 📁    │ │Tulisan │ │
│ │                                  │ │Terkait │ │
│ │  [Hero Image]                    │ │        │ │
│ │                                  │ │ ┌────┐ │ │
│ │  Isi konten dari CKEditor...     │ │ │Card│ │ │
│ │  (prose styling, readable)       │ │ └────┘ │ │
│ │                                  │ │ ┌────┐ │ │
│ │  --- atau ---                    │ │ │Card│ │ │
│ │                                  │ │ └────┘ │ │
│ │  [📄 Preview PDF embed]          │ │        │ │
│ │  [⬇️ Download PDF]              │ │Kategori│ │
│ │                                  │ │ [tag]  │ │
│ └──────────────────────────────────┘ │ [tag]  │ │
│                                      └────────┘ │
├─────────────────────────────────────────────────┤
│ [FOOTER]                                        │
└─────────────────────────────────────────────────┘
```

- Layout: `lg:grid-cols-[1fr_300px]`
- Konten artikel di-render dari CKEditor output → di-style dengan `prose` (Tailwind Typography plugin)
- Jika tipe PDF: ditampilkan embed viewer + tombol download

### 3.4 Halaman Katalog Buku (`/katalog-buku`)

```
┌─────────────────────────────────────────────────┐
│ [NAVBAR]                                        │
├─────────────────────────────────────────────────┤
│ Breadcrumb: Beranda > Katalog Buku              │
│                                                 │
│ Katalog Perpustakaan Fisik            🔍 Cari   │
│                                                 │
│ Filter: [Semua] [Tersedia] [Dipinjam]           │
│                                                 │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐    │
│ │ 📕     │ │ 📗     │ │ 📘     │ │ 📙     │    │
│ │ Cover  │ │ Cover  │ │ Cover  │ │ Cover  │    │
│ │        │ │        │ │        │ │        │    │
│ │[Judul ]│ │[Judul ]│ │[Judul ]│ │[Judul ]│    │
│ │Penulis │ │Penulis │ │Penulis │ │Penulis │    │
│ │🟢Sedia │ │🔴Pinjam│ │🟢Sedia │ │🟡Rusak │    │
│ └────────┘ └────────┘ └────────┘ └────────┘    │
│                                                 │
│ Grid: sm:2 cols, md:3 cols, lg:4 cols           │
│ [Pagination]                                    │
├─────────────────────────────────────────────────┤
│ [FOOTER]                                        │
└─────────────────────────────────────────────────┘
```

**Detail Buku** (modal popup saat card di-klik):
- Judul, Penulis, Penerbit, Tahun, ISBN
- Kategori & Lokasi Rak
- Badge status besar berwarna
- Deskripsi singkat

### 3.5 Halaman Galeri Gambar (`/arsip/gambar`)

```
┌─────────────────────────────────────────────────┐
│ Breadcrumb: Beranda > Arsip > Galeri Gambar     │
│                                                 │
│ Galeri Gambar                           🔍      │
│ Filter: [Semua] [Kegiatan] [Infografis] [Poster]│
│                                                 │
│ ┌──────┐ ┌──────┐ ┌──────┐ ┌──────┐            │
│ │      │ │      │ │      ├──┤      │            │
│ │ img  │ │ img  │ │ img  │  │ img  │            │
│ │      │ ├──────┤ │      │  │      │            │
│ ├──────┤ │      │ ├──────┤  ├──────┤            │
│ │      │ │ img  │ │      │  │      │            │
│ │ img  │ │      │ │ img  │  │ img  │            │
│ └──────┘ └──────┘ └──────┘  └──────┘            │
│ (Masonry grid layout)                           │
│                                                 │
│ → Klik gambar: Lightbox overlay (zoom + nav)    │
├─────────────────────────────────────────────────┤
│ [FOOTER]                                        │
└─────────────────────────────────────────────────┘
```

### 3.6 Halaman Galeri Video (`/arsip/video`)

```
Grid 3 kolom (sm:1, md:2, lg:3)
┌──────────────────┐
│ ┌──────────────┐ │
│ │  Thumbnail   │ │
│ │     ▶️       │ │
│ └──────────────┘ │
│ Judul Video      │
│ 📅 Tanggal       │
│ ⏱️ Durasi         │
└──────────────────┘

→ Klik: embed YouTube/video player di modal
  atau navigasi ke halaman detail video
```

### 3.7 Halaman Galeri Audio (`/arsip/audio`)

```
┌─────────────────────────────────────────────────┐
│ Galeri Audio                                    │
│ Filter: [Murottal] [Kajian] [Podcast] [Lainnya] │
│                                                 │
│ ┌───────────────────────────────────────────┐   │
│ │ 🎵 Judul Audio                            │   │
│ │ 👤 Oleh: Ustadz... │ 📅 12 Mar 2026       │   │
│ │ ┌─────────────────────────────────────┐   │   │
│ │ │ ◀ ▶ ▮▮ ────●──────────── 03:24/45:00│  │   │
│ │ └─────────────────────────────────────┘   │   │
│ │ [⬇️ Download]                             │   │
│ └───────────────────────────────────────────┘   │
│ ┌───────────────────────────────────────────┐   │
│ │ 🎵 Judul Audio Berikutnya...              │   │
│ │ ...                                       │   │
│ └───────────────────────────────────────────┘   │
│                                                 │
│ (list layout, satu item per baris)              │
├─────────────────────────────────────────────────┤
│ [FOOTER]                                        │
└─────────────────────────────────────────────────┘
```

**Audio Player Custom:**
- Menggunakan HTML5 `<audio>` API, di-*style* sepenuhnya dengan Tailwind
- Kontrol: Play/Pause, Progress bar (seekable), Volume, Download
- Warna progress bar mengikuti palet `primary-500`

---

## 4. Layout Halaman — Member Dashboard

### 4.1 Dashboard Member (`/member/dashboard`)

```
┌──────────┬──────────────────────────────────────┐
│ SIDEBAR  │  Selamat Datang, [Nama User]         │
│          │                                      │
│ Dashboard│  ┌────────┐ ┌────────┐ ┌────────┐   │
│ Tulisan  │  │  📝 5  │ │ ⏳ 2   │ │ ✅ 3   │   │
│  Saya    │  │ Total  │ │Pending │ │Publish │   │
│ Buat     │  └────────┘ └────────┘ └────────┘   │
│  Baru    │                                      │
│ Profil   │  Tulisan Terakhir:                   │
│          │  ┌─────────────────────────────────┐ │
│ ─────    │  │Judul  │Status │Tanggal │Aksi   │ │
│ Beranda  │  │Art 1  │🟢Publik│12 Mar │👁️ ✏️  │ │
│ Logout   │  │Art 2  │🟡Pending│10 Mar│👁️ ✏️  │ │
│          │  └─────────────────────────────────┘ │
└──────────┴──────────────────────────────────────┘
```

### 4.2 Form Buat Tulisan (`/member/tulisan/create`)

```
┌──────────┬──────────────────────────────────────┐
│ SIDEBAR  │  Buat Tulisan Baru                   │
│          │                                      │
│          │  Judul *                              │
│          │  ┌──────────────────────────────┐    │
│          │  │                              │    │
│          │  └──────────────────────────────┘    │
│          │                                      │
│          │  Kategori *                           │
│          │  [Dropdown pilih kategori      ▾]    │
│          │                                      │
│          │  Tipe Konten:                        │
│          │  (●) Tulis Artikel  (○) Upload PDF    │
│          │                                      │
│          │  ┌──────────────────────────────┐    │
│          │  │                              │    │
│          │  │     CKEditor Area            │    │
│          │  │  (toolbar: bold, italic,     │    │
│          │  │   heading, list, image,      │    │
│          │  │   link, table, quote)        │    │
│          │  │                              │    │
│          │  └──────────────────────────────┘    │
│          │                                      │
│          │  --- ATAU jika PDF ---                │
│          │  ┌──────────────────────────────┐    │
│          │  │  📁 Drag & drop PDF di sini  │    │
│          │  │  atau klik untuk upload       │    │
│          │  │  (maks: 10MB)                │    │
│          │  └──────────────────────────────┘    │
│          │                                      │
│          │  [Simpan Draft]  [Kirim untuk Review] │
└──────────┴──────────────────────────────────────┘
```

---

## 5. Layout Halaman — Admin Dashboard

### 5.1 Admin Overview (`/admin/dashboard`)

```
┌──────────┬──────────────────────────────────────┐
│ SIDEBAR  │  Dashboard Admin                     │
│ ADMIN    │                                      │
│          │  ┌──────┐ ┌──────┐ ┌──────┐ ┌──────┐│
│          │  │📝 85 │ │📚120 │ │🎬 45 │ │👥 30 ││
│          │  │Tulis │ │Buku  │ │Media │ │User  ││
│          │  └──────┘ └──────┘ └──────┘ └──────┘│
│          │                                      │
│          │  ⚠️ Menunggu Moderasi (3)             │
│          │  ┌─────────────────────────────────┐ │
│          │  │Judul   │Penulis│Tgl   │Aksi     │ │
│          │  │Art X   │User A │12Mar │✅❌👁️   │ │
│          │  │Art Y   │User B │11Mar │✅❌👁️   │ │
│          │  └─────────────────────────────────┘ │
│          │                                      │
│          │  Aktivitas Terbaru:                   │
│          │  • User A mengirim tulisan baru       │
│          │  • Admin menyetujui "Judul..."        │
│          │  • Buku "X" status → Dipinjam         │
└──────────┴──────────────────────────────────────┘
```

### 5.2 Moderasi Tulisan (`/admin/moderasi`)

Tabel data:

| Judul | Penulis | Tipe | Tanggal | Status | Aksi |
|---|---|---|---|---|---|
| ... | ... | Artikel/PDF | ... | 🟡 Pending | ✅ Approve / ❌ Tolak / 👁️ Preview |

- Klik *Preview*: modal besar menampilkan isi tulisan/PDF
- Klik *Tolak*: muncul modal input catatan penolakan
- Klik *Approve*: konfirmasi → status berubah, tulisan muncul di publik

### 5.3 Manajemen Katalog Buku (`/admin/buku`)

Tabel + tombol "Tambah Buku Baru":

| Cover | Judul | Penulis | Kategori | Status | Aksi |
|---|---|---|---|---|---|
| 📕 | ... | ... | ... | 🟢 | ✏️ 🗑️ |

Form Tambah/Edit Buku (modal atau halaman):
- Judul, Penulis, Penerbit, Tahun, ISBN
- Kategori (dropdown)
- Lokasi Rak
- Upload cover image
- Status: Tersedia / Dipinjam / Hilang-Rusak

### 5.4 Manajemen Galeri (Gambar/Video/Audio)

Setiap modul galeri memiliki halaman admin yang sama:

- Tabel/grid item yang sudah ada
- Tombol "Upload Baru"
- Form upload: Judul, Deskripsi, Kategori, File/URL
- Untuk video: bisa paste URL YouTube atau upload file
- Untuk audio: upload file MP3/WAV

---

## 6. Struktur File Views (CI4)

```
app/Views/
├── layouts/
│   ├── main.php              ← Layout publik (navbar+footer)
│   ├── admin.php             ← Layout admin (sidebar+topbar)
│   └── member.php            ← Layout member (sidebar+topbar)
│
├── components/
│   ├── _navbar.php
│   ├── _footer.php
│   ├── _sidebar_admin.php
│   ├── _sidebar_member.php
│   ├── _card_article.php
│   ├── _card_book.php
│   ├── _card_media.php
│   ├── _badge.php
│   ├── _modal.php
│   ├── _pagination.php
│   ├── _breadcrumb.php
│   ├── _alert.php
│   └── _audio_player.php
│
├── public/                   ← Halaman publik
│   ├── home.php
│   ├── tulisan_list.php
│   ├── tulisan_detail.php
│   ├── katalog_buku.php
│   ├── galeri_gambar.php
│   ├── galeri_video.php
│   └── galeri_audio.php
│
├── auth/
│   ├── login.php
│   └── register.php
│
├── member/
│   ├── dashboard.php
│   ├── tulisan_list.php
│   ├── tulisan_form.php
│   └── profil.php
│
└── admin/
    ├── dashboard.php
    ├── moderasi.php
    ├── buku_list.php
    ├── buku_form.php
    ├── galeri_gambar.php
    ├── galeri_video.php
    ├── galeri_audio.php
    └── user_list.php
```

---

## 7. Responsive Design Strategy

| Breakpoint | Tailwind | Perilaku |
|---|---|---|
| Mobile | `< sm (640px)` | 1 kolom, hamburger menu, stacked cards |
| Tablet | `sm — md` | 2 kolom grid, collapsible sidebar |
| Desktop | `lg+` | 3-4 kolom grid, sidebar tetap terbuka |

**Prinsip Mobile-First:**
- Semua CSS ditulis untuk mobile terlebih dahulu
- Breakpoint `sm:`, `md:`, `lg:` untuk penyesuaian progresif
- Sidebar admin/member: overlay di mobile, fixed di desktop
- Tabel data: horizontal scroll di mobile dengan `overflow-x-auto`

---

## 8. Tech Setup — Frontend

### 8.1 Tailwind CSS (via CDN pada tahap awal)

```html
<!-- Di layouts/main.php -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: {
            50: '#ECFDF5', 100: '#D1FAE5',
            500: '#10B981', 700: '#047857', 900: '#064E3B'
          },
          gold: { 100: '#FDF6E3', 500: '#D4A843' }
        },
        fontFamily: {
          heading: ['"Plus Jakarta Sans"', 'sans-serif'],
          body: ['Inter', 'sans-serif'],
        }
      }
    }
  }
</script>
```

> [!NOTE]
> Tahap awal menggunakan CDN Tailwind untuk kecepatan development. Bisa dimigrasikan ke build system (PostCSS/Vite) nanti untuk produksi.

### 8.2 Library Tambahan

| Library | Fungsi | Integrasi |
|---|---|---|
| CKEditor 5 (CDN) | Rich text editor | Form tulisan member |
| GLightbox | Lightbox galeri gambar | CDN JS + CSS |
| Alpine.js | Interaktivitas ringan (dropdown, tab, modal) | CDN, `x-data` di HTML |

---

## 9. Verification Plan

### Browser Visual Testing
Saya akan memverifikasi implementasi frontend menggunakan browser subagent:

1. **Homepage** — Buka `/`, periksa: navbar, hero section, statistik, grid tulisan, footer tampil benar
2. **Responsive** — Resize browser ke 375px (mobile), periksa hamburger menu dan layout satu kolom
3. **Navigasi** — Klik setiap menu navbar, pastikan routing dan breadcrumb berfungsi
4. **Dashboard Admin** — Login admin, buka sidebar, klik setiap menu
5. **Form Tulisan** — Buka form buat tulisan, pastikan CKEditor dan upload PDF berfungsi

### Manual Verification (oleh User)
1. Buka homepage di browser dan scroll semua section — apakah visual dan warna sesuai harapan?
2. Buka di HP (atau resize browser ke 375px) — apakah navigasi hamburger bekerja?
3. Klik menu "Arsip" → cek dropdown muncul dengan 3 sub-menu
4. Navigasi ke halaman galeri audio → apakah audio player tampil dengan benar?

> [!IMPORTANT]
> Plan ini fokus **hanya pada frontend/UI**. Backend logic (controllers, models, database) akan direncanakan di fase terpisah setelah UI disetujui.

---

## 10. DATA SERVER LOKAL

* **hostname:** localhost
* **database:** nailul_maram_perpus
* **username:** root
* **password:** sembarangji

