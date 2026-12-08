# PRD.md

# Website Portofolio & Publikasi Berita

### PHP Native + TailwindCSS + JavaScript (Vanilla/Alpine)

---

# Project Information

## Nama Project

**PortofolioHub - Website Portofolio Personal & Sistem Publikasi Berita**

---

## Deskripsi Singkat

Website portofolio personal yang menampilkan biodata, publikasi/jurnal ilmiah, dan berita/blog, dilengkapi dengan sistem CMS (Content Management System) sederhana yang memungkinkan admin mengelola seluruh konten website secara mandiri tanpa perlu mengedit kode.

---

## Tech Stack

Backend

- PHP Native (tanpa framework)
- PDO MySQL (Prepared Statement, anti SQL Injection)
- Struktur MVC sederhana (custom, tanpa framework)
- Session untuk autentikasi Admin
- Password Hashing (`password_hash` / `password_verify`)

Frontend

- HTML5
- TailwindCSS
- JavaScript Vanilla / AlpineJS (untuk interaktivitas ringan)
- Heroicons (Flux UI)
- Iconify (ikon tambahan)
- Plus Jakarta Sans
- Vite atau CDN Tailwind (sesuai kebutuhan build)

Database

- MySQL / MariaDB

---

# Design System

## Style

Modern

Minimalis

Clean

Elegant

Portfolio & Blog Style

Responsive

Mobile First

---

## Primary Color

```
#fa3939
```

---

## Secondary Color

```
#ffffff
```

---

## Background

```
#fafafa
```

Dark

```
#0f172a
```

---

## Success

```
#22c55e
```

Warning

```
#f59e0b
```

Danger

```
#ef4444
```

Info

```
#3b82f6
```

---

# Typography

Font

```
Plus Jakarta Sans
```

Heading

700

Body

500

Small

400

---

# Icons

Gunakan

Heroicons (Flux UI)

dan

Iconify

Contoh

- solar:home-2-bold
- solar:user-circle-bold
- solar:document-text-bold
- solar:notebook-bold
- solar:letter-bold
- solar:phone-bold
- solar:magnifer-bold
- solar:folder-bold

---

# Authentication

Autentikasi hanya untuk **Admin**.

Pengunjung website (publik) **tidak perlu login** untuk membaca berita, publikasi, atau melihat halaman portofolio.

Role

```
Admin
```

Login menggunakan session PHP native, dilindungi middleware/guard sederhana (`auth_check.php`) yang diinclude di setiap halaman admin.

---

# Hak Akses

## Admin

Dapat

- Login Dashboard
- CRUD Berita/Blog
- CRUD Publikasi/Jurnal
- Edit Profil & Home (judul, tagline, ringkasan)
- Edit Biodata (pendidikan, pengalaman kerja, keahlian)
- Kelola Kontak (info kontak website)
- Melihat & mengelola Pesan Masuk dari pengunjung
- Kelola Kategori Berita
- Kelola User Admin (tambah, edit, hapus, ubah password)
- Logout

---

## Pengunjung (Publik, tanpa login)

Dapat

- Melihat Home
- Melihat Biodata
- Melihat & mencari Publikasi/Jurnal
- Membaca Berita/Blog (dengan pencarian & filter kategori)
- Melihat halaman Tentang
- Mengirim pesan melalui halaman Kontak

Tidak dapat

- Mengakses halaman admin
- CRUD Data apapun

---

# Folder Structure

```
project-root
 ├── config
 │      └── database.php
 │
 ├── includes
 │      ├── auth_check.php
 │      ├── header.php
 │      ├── footer.php
 │      ├── functions.php
 │      └── sanitize.php
 │
 ├── admin
 │      ├── login.php
 │      ├── logout.php
 │      ├── dashboard.php
 │      ├── berita
 │      │      ├── index.php
 │      │      ├── create.php
 │      │      ├── edit.php
 │      │      └── delete.php
 │      ├── publikasi
 │      │      ├── index.php
 │      │      ├── create.php
 │      │      ├── edit.php
 │      │      └── delete.php
 │      ├── biodata
 │      │      └── edit.php
 │      ├── home-settings
 │      │      └── edit.php
 │      ├── kontak
 │      │      ├── edit.php
 │      │      └── pesan.php
 │      ├── users
 │      │      ├── index.php
 │      │      ├── create.php
 │      │      ├── edit.php
 │      │      └── delete.php
 │      └── kategori
 │             ├── index.php
 │             ├── create.php
 │             ├── edit.php
 │             └── delete.php
 │
 ├── public
 │      ├── index.php          (Home)
 │      ├── biodata.php
 │      ├── publikasi.php
 │      ├── publikasi-detail.php
 │      ├── berita.php
 │      ├── berita-detail.php
 │      ├── tentang.php
 │      └── kontak.php
 │
 ├── assets
 │      ├── css
 │      ├── js
 │      └── uploads
 │             ├── berita
 │             ├── publikasi
 │             └── profile
 │
 ├── components
 │      ├── button.php
 │      ├── card.php
 │      ├── modal.php
 │      ├── badge.php
 │      ├── alert.php
 │      ├── pagination.php
 │      ├── navbar.php
 │      └── sidebar-admin.php
 │
 └── database
        └── schema.sql
```

---

# Routing

Karena PHP native tidak memiliki router bawaan, gunakan pendekatan file-based routing yang rapi:

```
public/index.php          -> Home ("/")
public/biodata.php        -> Biodata ("/biodata")
public/publikasi.php      -> Publikasi/Jurnal ("/publikasi")
public/berita.php         -> Berita/Blog ("/berita")
public/tentang.php        -> Tentang ("/tentang")
public/kontak.php         -> Kontak ("/kontak")

admin/dashboard.php       -> Dashboard Admin ("/admin/dashboard")
```

Opsional: gunakan `.htaccess` untuk clean URL (mis. `/berita/judul-slug`).

---

# Database

---

## admin

```
id
nama
email
password
photo
created_at
updated_at
```

---

## home_settings

```
id
judul_utama
tagline
ringkasan
foto_profile
updated_at
```

---

## biodata

```
id
riwayat_pendidikan   (text/JSON)
pengalaman_kerja     (text/JSON)
keahlian             (text/JSON)
updated_at
```

---

## kategori

```
id
nama
slug
created_at
updated_at
```

---

## berita

```
id
kategori_id
judul
slug
thumbnail
ringkasan
konten
status

draft
publish

views
created_at
updated_at
```

---

## publikasi

```
id
judul
penulis
tahun
jenis

jurnal
konferensi
buku

deskripsi
file_dokumen
link_eksternal
created_at
updated_at
```

---

## kontak_info

```
id
email
telepon
alamat
link_sosial      (JSON: instagram, linkedin, github, dll)
updated_at
```

---

## pesan_masuk

```
id
nama
email
subjek
pesan
status

belum_dibaca
sudah_dibaca

created_at
```

---

# Halaman Publik

## Home

- Hero Section (judul utama, tagline, ringkasan, foto profil)
- Preview Publikasi Terbaru
- Preview Berita Terbaru
- CTA ke halaman Kontak

## Biodata

- Riwayat Pendidikan (timeline)
- Pengalaman Kerja (timeline)
- Daftar Keahlian (badge/progress bar)

## Publikasi/Jurnal

- Daftar publikasi (card/list)
- Pencarian judul
- Filter jenis (Jurnal, Konferensi, Buku)
- Halaman detail publikasi (deskripsi, link/dokumen)

## Berita/Blog

- Daftar berita (card, thumbnail, ringkasan)
- Pencarian real-time (judul/isi)
- Filter kategori
- Pagination
- Halaman detail berita (konten lengkap, kategori, tanggal, views)

## Tentang

- Deskripsi tentang pemilik website/portofolio

## Kontak

- Info kontak (email, telepon, alamat, sosial media)
- Form pesan (nama, email, subjek, pesan) tersimpan ke `pesan_masuk`
- Validasi input & notifikasi sukses/gagal terkirim

---

# Dashboard Admin (CMS)

Card Ringkasan

- Jumlah Berita
- Jumlah Publikasi
- Pesan Belum Dibaca
- Total Views Berita

Menu Utama

- Kelola Berita (CRUD lengkap: tambah, edit, hapus, ubah status draft/publish)
- Kelola Publikasi & Jurnal (CRUD lengkap)
- Edit Profil & Home (judul, tagline, ringkasan, foto)
- Edit Biodata (pendidikan, pengalaman kerja, keahlian)
- Kelola Kontak (info kontak website)
- Pesan Masuk (lihat, tandai dibaca, hapus)
- Kelola Kategori Berita
- Manajemen User (tambah, edit, hapus user admin)

---

# Fitur Editor Konten

- Berita & Publikasi menggunakan rich text editor (mis. TinyMCE / Quill via CDN) untuk konten `berita.konten`
- Upload thumbnail/gambar dengan validasi tipe & ukuran file
- Slug otomatis dari judul (untuk URL SEO-friendly)
- Auto-save draft (opsional, menggunakan AlpineJS + localStorage sisi client sebelum submit)

---

# Validasi

Gunakan fungsi validasi terpusat di `includes/functions.php`, bukan validasi langsung tercampur di setiap file.

Contoh pola

```
validateBeritaInput($data)
validatePublikasiInput($data)
validateKontakForm($data)
```

Semua input wajib melalui `sanitize.php` (htmlspecialchars, trim, strip_tags sesuai konteks) sebelum disimpan ke database.

---

# Layout

Gunakan layout PHP include-based

```
includes/header.php     -> Layout publik (navbar, meta, opening tag)
includes/footer.php     -> Layout publik (footer, closing tag)
components/sidebar-admin.php  -> Layout khusus admin
```

Setiap halaman publik & admin cukup `include` header/footer agar konsisten.

---

# Components

Gunakan PHP Component (via `include` dengan parameter/variabel)

```
Button
Card
Modal
Badge (Status Draft/Publish, Belum Dibaca/Sudah Dibaca)
Alert
Pagination
Navbar
Sidebar Admin
```

---

# Navigasi Utama (Publik)

- Home
- Biodata
- Publikasi/Jurnal
- Berita/Blog
- Tentang
- Kontak

---

# Sidebar Admin

- Dashboard
- Berita
- Publikasi/Jurnal
- Kategori
- Biodata
- Profil & Home
- Kontak
- Pesan Masuk
- Manajemen User
- Logout

---

# UX

- Mobile First
- Navbar Responsive (hamburger menu di mobile)
- Sticky Navbar
- Toast Notification (sukses/gagal aksi)
- SweetAlert Delete Confirmation
- Empty State (data kosong)
- Loading State
- Search Real Time (AJAX/fetch untuk berita & publikasi)
- Pagination
- Filter Kategori
- Breadcrumb
- Dark Mode (opsional, toggle via JS + localStorage)
- Skeleton Loading

---

# Coding Standard

- Struktur folder rapi & konsisten (pisahkan `public/`, `admin/`, `includes/`, `components/`)
- Gunakan PDO dengan Prepared Statement (wajib, anti SQL Injection)
- Sanitasi & validasi setiap input user
- Password disimpan dengan `password_hash()`
- Pisahkan logic (query database) dari tampilan (HTML) sebisa mungkin
- Reusable Component (button, card, modal, dll)
- Reusable Layout (header/footer/sidebar)
- Konsisten penamaan file & variabel (snake_case untuk PHP/DB, kebab-case untuk file/URL)
- Hindari duplikasi kode (DRY Principle)
- Escape semua output ke HTML dengan `htmlspecialchars()` untuk mencegah XSS
- Gunakan `.env` atau file config terpisah untuk kredensial database (jangan hardcode)

---

# AI Development Rules

AI **tidak perlu menginstal dependency besar** karena project menggunakan PHP native tanpa framework.

AI harus fokus pada:

- Membuat skema database (`database/schema.sql`)
- Membuat koneksi database PDO di `config/database.php`
- Membuat sistem autentikasi Admin (login, logout, session guard)
- Membuat seluruh halaman publik: Home, Biodata, Publikasi/Jurnal, Berita/Blog, Tentang, Kontak
- Membuat fitur pencarian & filter kategori pada Berita dan Publikasi
- Membuat Dashboard Admin (CMS) lengkap dengan CRUD:
  - Berita
  - Publikasi/Jurnal
  - Kategori
  - Biodata
  - Profil & Home
  - Kontak
  - Pesan Masuk

- Membuat komponen Blade-style (PHP include) yang reusable: Button, Card, Modal, Badge, Alert, Pagination
- Menggunakan TailwindCSS untuk seluruh styling
- Menggunakan Heroicons dari Flux UI dan Iconify untuk ikon tambahan
- Menggunakan font Plus Jakarta Sans
- Membuat UI modern, elegan, dan sepenuhnya responsif dengan pendekatan Mobile First
- Menjaga struktur folder tetap rapi dan terpisah antara area **publik** dan **admin**
- Menerapkan keamanan dasar: Prepared Statement, sanitasi input, escape output, password hashing
- Menghasilkan kode yang bersih, modular, mudah dipelihara, dan konsisten menggunakan PHP native best practice
