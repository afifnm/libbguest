# PRD — Web Perpustakaan Digital SMKN 2 Karanganyar

| | |
|---|---|
| **Nama Produk** | Pustaka SMKN 2 Karanganyar (kode: `pustaka-smkn2ka`) |
| **Versi Dokumen** | 1.0 — Juni 2026 |
| **Platform** | Web (Mobile-First / PWA-ready) |
| **Stack** | Laravel 12, PHP 8.4, MySQL 8, TailwindCSS 4, Alpine.js |
| **Hosting Target** | Shared Hosting (Hostinger) |

> Catatan: Laravel 13 belum dirilis; versi stabil terbaru adalah **Laravel 12**. Struktur PRD ini kompatibel jika nanti di-upgrade.

---

## 1. Latar Belakang & Tujuan

Perpustakaan SMKN 2 Karanganyar membutuhkan katalog digital yang bisa diakses siswa dari HP untuk **melihat koleksi buku** (bukan sistem sirkulasi/peminjaman), sekaligus menggantikan **buku tamu manual** dengan absensi digital via **scan QR Code**.

### Tujuan
1. Siswa dapat menjelajah koleksi buku perpustakaan dari smartphone.
2. Kunjungan fisik ke perpustakaan tercatat otomatis lewat scan QR (1x per siswa per hari).
3. Admin mendapat dashboard statistik pengunjung untuk laporan ke sekolah.
4. Input 1000+ data siswa cepat melalui import Excel.

### Bukan Tujuan (Out of Scope)
- ❌ Tidak ada fitur simpan/pinjam buku (sirkulasi).
- ❌ Tidak ada stok/inventaris eksemplar.
- ❌ Tidak ada notifikasi push.
- ❌ Tidak ada pendaftaran mandiri siswa (semua akun dibuat admin via import).

---

## 2. Pengguna & Role

| Role | Login | Akses |
|---|---|---|
| **Siswa** | NIS saja (tanpa password) | Katalog buku, detail buku, isi buku tamu via scan QR, riwayat kunjungan pribadi |
| **Admin** (petugas perpustakaan) | Email + password (auth Laravel standar) | CRUD buku, CRUD + import siswa, halaman QR & print, dashboard statistik, rekap buku tamu |

> **Keputusan desain:** Login siswa hanya dengan NIS adalah trade-off kemudahan vs keamanan yang dapat diterima karena aplikasi bersifat read-only bagi siswa dan tidak menyimpan data sensitif. Mitigasi keamanan ada di Bab 9.

---

## 3. Fitur — Sisi Siswa

### 3.1 Login Siswa (Gate Utama)
- Seluruh halaman web **terkunci** sebelum login (middleware `auth:student`).
- Form login hanya 1 field: **NIS** (numeric keyboard di mobile: `inputmode="numeric"`).
- Validasi: NIS terdaftar & status siswa aktif → buat session.
- Session berumur panjang (30 hari, remember-style) agar siswa tidak login ulang tiap hari.
- Rate limit: 10 percobaan/menit per IP (anti brute-force enumerasi NIS).

**Acceptance Criteria**
- [ ] NIS valid → redirect ke homepage katalog.
- [ ] NIS tidak terdaftar → pesan "NIS tidak ditemukan, hubungi petugas perpustakaan".
- [ ] Akses URL apapun tanpa session → redirect ke `/login`.

### 3.2 Homepage — Katalog Buku
- Hero kecil: sapaan `Halo, {nama_depan} 👋` + kelas terkini (mis. `XI RC`).
- **Search bar** sticky di atas (cari judul/pengarang, debounce 300ms, live search).
- Grid buku **2 kolom** (mobile) / 4–5 kolom (tablet/desktop).
- Setiap card: cover utama (rasio 2:3), judul (max 2 baris, ellipsis), pengarang, tahun.
- **Infinite scroll** (cursor pagination 20 buku per batch).
- Section opsional di atas grid: "📚 Buku Terbaru" (horizontal scroll snap).
- Skeleton loading saat fetch.

### 3.3 Detail Buku
- **Carousel cover** (swipe, karena cover bisa > 1 gambar) dengan indikator titik.
- Judul, pengarang, penerbit, tahun terbit.
- Sinopsis dengan "Baca selengkapnya" jika > 4 baris.
- Tombol kembali floating / sticky header.

### 3.4 Buku Tamu via Scan QR
**Alur:**
1. Admin menempel/menampilkan QR di meja perpustakaan. QR berisi URL: `https://pustaka.smkn2ka.sch.id/kunjungan?t={token}`.
2. Siswa scan dengan kamera HP → browser terbuka.
3. **Jika sudah login** → sistem langsung mencatat kunjungan otomatis (auto-submit) → layar sukses: ✅ "Kunjunganmu hari ini tercatat, {nama}!" + animasi ringan.
4. **Jika belum login** → diarahkan ke login (URL kunjungan disimpan sebagai `intended`) → setelah login, kunjungan langsung tercatat tanpa langkah tambahan.
5. **Jika sudah absen hari ini** → layar info ramah: "Kamu sudah mengisi buku tamu hari ini 😊" (idempotent, bukan error).

**Aturan bisnis:**
- 1 siswa = maksimal **1 kunjungan per hari kalender** (timezone `Asia/Jakarta`), di-enforce di level **database** (unique constraint), bukan hanya di aplikasi.
- Token QR bersifat **rotating harian** (lihat 4.3) agar QR tidak bisa "diabsenkan" dari rumah memakai screenshot lama.
- Tidak ada tombol absen manual untuk siswa — pengisian buku tamu hanya lewat URL hasil scan QR yang valid.

### 3.5 Riwayat Kunjungan Pribadi (P1, nice-to-have)
- Daftar tanggal kunjungan siswa + total kunjungan bulan ini.

---

## 4. Fitur — Sisi Admin

Panel admin di prefix `/admin`, mobile-friendly namun dioptimalkan juga untuk desktop.

### 4.1 Manajemen Buku (CRUD)
- Field: **judul, sinopsis, tahun terbit, penerbit, pengarang, cover (multi-upload, min 1, max 5)**.
- Upload gambar: drag & drop / kamera HP, format jpg/png/webp, max 2MB per file.
- Server otomatis: resize + convert ke **WebP** (thumbnail 300px & display 800px) — hemat kuota siswa.
- Cover bisa diatur urutan (cover ke-1 = cover utama di katalog) & dihapus satuan.
- List buku admin: tabel responsif + search + pagination, aksi edit/hapus (soft delete).

### 4.2 Manajemen Siswa
**a. Import Excel (fitur utama)**
- Template `.xlsx` yang bisa diunduh: kolom `nama | nis | tahun_masuk | jurusan_kode` (kelas TIDAK diimport — dihitung sistem, lihat Bab 5).
- Proses: upload → **preview** (10 baris pertama + total baris + deteksi error per baris: NIS duplikat, NIS non-numerik, tahun masuk invalid) → konfirmasi → import via **queued chunked job** (1000+ baris aman di shared hosting, chunk 200 baris).
- Hasil: ringkasan "980 berhasil, 20 gagal" + file log error yang bisa diunduh.
- Mode duplikat NIS: **skip** (default) atau **update** (dipilih saat import).

**b. CRUD Manual**
- Tambah/edit/hapus siswa satuan (form: nama, NIS, tahun masuk, jurusan/rombel).
- Toggle status aktif/nonaktif (siswa lulus → nonaktif, tidak bisa login).
- Aksi massal: nonaktifkan satu angkatan sekaligus (untuk kelulusan).

### 4.3 Halaman QR Code & Print
- Halaman `/admin/qr` langsung menampilkan **QR besar** di tengah layar (cocok dipajang via TV/tablet di meja perpus).
- Tombol **🖨️ Print** → layout print (CSS `@media print`): QR besar di A4 + logo & nama sekolah + instruksi "Scan untuk mengisi buku tamu".
- QR berisi URL dengan **token harian** — diregenerasi otomatis tiap pergantian hari via scheduler, plus tombol "Regenerate" manual.
- QR digenerate **server-side** (`simplesoftwareio/simple-qrcode`).

### 4.4 Dashboard Statistik Pengunjung
Halaman `/admin/dashboard`:

| Widget | Detail |
|---|---|
| **Kartu ringkasan** | Pengunjung hari ini, kemarin, minggu ini, total bulan ini |
| **Traffic 7 hari terakhir** | Bar/line chart harian (Chart.js) |
| **Traffic 6 bulan terakhir** | Line chart agregat per bulan |
| **Top 10 siswa teraktif (3 bulan terakhir)** | Nama, kelas, jumlah kunjungan |
| **Distribusi per tingkat/jurusan** | Donut chart kunjungan bulan ini (X/XI/XII & jurusan) |
| **Jam ramai** | Bar chart jam kunjungan 07–16 — bantu jadwal petugas |
| **Kunjungan hari ini** | Tabel/list (auto refresh 60 detik): jam, nama, kelas |
| **Export** | Rekap buku tamu ke Excel per rentang tanggal (laporan kepala sekolah) |

**Performa:** semua agregat di-cache (`Cache::remember`, TTL 10 menit) + index database yang tepat (Bab 6).

---

## 5. Logika Kelas Otomatis (Computed, Bukan Disimpan)

Kelas **tidak disimpan** di database — dihitung dari `tahun_masuk` + tanggal hari ini, sehingga **naik kelas otomatis tiap tahun ajaran tanpa migrasi data**.

### Aturan (tahun ajaran berganti setiap Juli)
```
selisih = tahun_sekarang - tahun_masuk
jika bulan_sekarang >= Juli (7): tingkat = selisih + 1
jika bulan_sekarang <  Juli    : tingkat = selisih

tingkat 1 → X, tingkat 2 → XI, tingkat 3 → XII, tingkat >= 4 → Alumni
Kelas tampil = tingkat_romawi + " " + jurusan_kode → contoh: "XI RC"
```

**Contoh validasi (sesuai requirement):** tahun masuk **2025**
- Agustus 2025 (≥ Juli 2025, < Juli 2026) → `X RC` ✅
- Mei 2026 (masih < Juli 2026) → `X RC` ✅
- Agustus 2026 (≥ Juli 2026) → `XI RC` ✅

### Implementasi (Accessor di Model `Student`)
```php
// app/Models/Student.php
use Illuminate\Database\Eloquent\Casts\Attribute;

protected function grade(): Attribute
{
    return Attribute::get(function (): string {
        $now  = now('Asia/Jakarta');
        $diff = $now->year - $this->entry_year;
        $tingkat = $now->month >= 7 ? $diff + 1 : $diff;

        return match (true) {
            $tingkat <= 0  => 'Belum Aktif',
            $tingkat === 1 => 'X',
            $tingkat === 2 => 'XI',
            $tingkat === 3 => 'XII',
            default        => 'Alumni',
        };
    });
}

protected function className(): Attribute // "XI RC"
{
    return Attribute::get(fn (): string =>
        trim($this->grade . ' ' . $this->major_code)
    );
}
```
> Untuk agregat statistik per tingkat di SQL: hitung `entry_year` target di PHP lalu `WHERE entry_year = ?` — tetap memakai index, lebih cepat daripada `CASE WHEN` per baris.

---

## 6. Desain Database (MySQL 8)

```sql
-- ADMIN (tabel users bawaan Laravel)
users : id, name, email (unique), password, timestamps

-- SISWA
students
  id            BIGINT UNSIGNED PK
  nis           VARCHAR(20)  UNIQUE NOT NULL      -- login key
  name          VARCHAR(100) NOT NULL
  entry_year    SMALLINT UNSIGNED NOT NULL        -- ex: 2025
  major_code    VARCHAR(20)  NOT NULL DEFAULT ''  -- ex: 'RC', 'TKJ 1'
  is_active     BOOLEAN NOT NULL DEFAULT 1
  created_at / updated_at
  INDEX idx_students_entry_year (entry_year)
  INDEX idx_students_name (name)

-- BUKU
books
  id            BIGINT UNSIGNED PK
  title         VARCHAR(200) NOT NULL
  slug          VARCHAR(220) UNIQUE NOT NULL
  synopsis      TEXT NULL
  author        VARCHAR(150) NOT NULL
  publisher     VARCHAR(150) NOT NULL
  publish_year  SMALLINT UNSIGNED NOT NULL
  created_at / updated_at / deleted_at (soft delete)
  FULLTEXT INDEX ft_books_search (title, author)   -- live search cepat

-- COVER BUKU (1 buku banyak gambar)
book_images
  id            BIGINT UNSIGNED PK
  book_id       BIGINT UNSIGNED NOT NULL → FK books(id) ON DELETE CASCADE
  path          VARCHAR(255) NOT NULL              -- storage path (webp)
  sort_order    TINYINT UNSIGNED NOT NULL DEFAULT 0  -- 0 = cover utama
  INDEX idx_book_images (book_id, sort_order)

-- BUKU TAMU / KUNJUNGAN
visits
  id            BIGINT UNSIGNED PK
  student_id    BIGINT UNSIGNED NOT NULL → FK students(id) ON DELETE CASCADE
  visit_date    DATE NOT NULL                      -- tanggal Asia/Jakarta
  visited_at    DATETIME NOT NULL                  -- timestamp lengkap (analisis jam ramai)
  UNIQUE KEY uq_visit_per_day (student_id, visit_date)  -- ⛔ enforce 1x/hari di DB
  INDEX idx_visits_date (visit_date)

-- TOKEN QR HARIAN
qr_tokens
  id            BIGINT UNSIGNED PK
  token         CHAR(40) UNIQUE NOT NULL           -- Str::random(40)
  valid_date    DATE UNIQUE NOT NULL
  created_at
```

**Catatan kunci:**
- `UNIQUE (student_id, visit_date)` = jaminan "1x absen per hari" yang tahan race condition. Di aplikasi gunakan `firstOrCreate` + tangkap exception duplikat → tampilkan layar "sudah absen" (bukan error 500).
- Timezone aplikasi `Asia/Jakarta` (`config/app.php`).
- `FULLTEXT` untuk search; fallback `LIKE 'kata%'` tetap memanfaatkan index prefix.

---

## 7. Arsitektur Sistem & Routing

```
Browser (Mobile-first: Blade + Alpine.js + TailwindCSS)
        │ HTTPS
Laravel 12 (Monolith MVC — ideal untuk shared hosting)
 ├── Middleware: auth:web (admin) | auth:student (guard session custom)
 ├── Controllers ── Form Requests (validasi)
 ├── Jobs/Queue (driver database): ImportStudentsJob, ProcessBookImagesJob
 ├── Scheduler (cron Hostinger tiap menit): rotate QR token harian
 ├── Storage public: covers WebP (thumb + display)
 └── MySQL 8 + Cache (database/file driver)
```

### Auth Guard Siswa (custom, tanpa password)
```php
// config/auth.php
'guards' => [
    'web'     => ['driver' => 'session', 'provider' => 'users'],
    'student' => ['driver' => 'session', 'provider' => 'students'],
],
'providers' => [
    'students' => ['driver' => 'eloquent', 'model' => App\Models\Student::class],
],
```
Login siswa: cari NIS aktif → `Auth::guard('student')->login($student, remember: true)`.

### Peta Route
```
GET  /login                  Form login NIS (guest)
POST /login                  Proses login (throttle:10,1)
POST /logout
GET  /                       Katalog buku (auth:student)
GET  /buku/{slug}            Detail buku
GET  /kunjungan?t={token}    Scan QR → auto-record visit (auth:student + intended)
GET  /riwayat                Riwayat kunjungan pribadi

# Admin (auth:web)
GET    /admin/dashboard
GET    /admin/qr                       (+ mode print)
POST   /admin/qr/regenerate
RESOURCE /admin/books                  (+ kelola gambar: upload, sort, hapus)
RESOURCE /admin/students
GET    /admin/students/template        Unduh template xlsx
POST   /admin/students/import          Upload → preview
POST   /admin/students/import/confirm
GET    /admin/visits/export?from=&to=  Export Excel rekap
```

### Package
| Kebutuhan | Package |
|---|---|
| Import/Export Excel | `maatwebsite/excel` (chunk reading + queued import) |
| QR Code server-side | `simplesoftwareio/simple-qrcode` |
| Resize gambar → WebP | `intervention/image` v3 |
| Chart dashboard | Chart.js |

---

## 8. UI/UX — Mobile First, Tema "Soft Book"

### Prinsip
- **Mobile-first portrait** (target 360–430px). Navigasi ibu jari: **bottom navigation bar** untuk siswa (🏠 Katalog · 🔍 Cari · 📖 Riwayat · 👤 Profil/Logout).
- Touch target minimal **44×44px**, font dasar 16px (mencegah auto-zoom iOS).
- Tidak ada tabel lebar di mobile → semua list memakai **card**.
- Transisi halus 150–200ms, skeleton loader, sticky search.

### Tema Visual "Soft Book"
| Token | Light | Dark |
|---|---|---|
| Background | `#FAF6EF` (krem kertas) | `#1C1917` (stone hangat) |
| Surface/Card | `#FFFFFF` | `#292524` |
| Primary | `#8B5E3C` (coklat kulit buku) | `#C8A27A` |
| Accent | `#5B7553` (hijau sage) | `#8FAE85` |
| Teks | `#3F3A34` | `#E7E0D6` |

- Font: judul serif lembut (**Lora**/Playfair Display), body **Plus Jakarta Sans**/Inter.
- Sudut membulat besar (`rounded-2xl`), shadow lembut, border tipis krem.
- Cover buku rasio 2:3, `object-cover`, `loading="lazy"`, `srcset` (thumb/display).
- **Dark/Light mode**: toggle 🌙/☀️ di header, Tailwind `darkMode: 'class'`, preferensi tersimpan di `localStorage`, default mengikuti `prefers-color-scheme`.
- Layar sukses absen: ikon buku + animasi check warna accent — momen "delight" kecil.

### Halaman Print QR
- `@media print`: sembunyikan navigasi, QR 14×14 cm di tengah A4, logo + nama sekolah di atas, instruksi 1 kalimat di bawah.

---

## 9. Keamanan

1. **Rate limiting** login NIS (10/menit/IP) → menahan enumerasi NIS.
2. **Token QR rotating harian** (40 char random) → screenshot QR kemarin tidak berlaku; validasi `valid_date = hari_ini`.
3. **Unique constraint DB** anti double-absen (tahan race condition / refresh spam).
4. CSRF aktif di semua POST; session `http_only` + `same_site=lax`; regenerasi session setelah login.
5. Validasi upload: cek mimetype asli (bukan ekstensi), max 2MB, **re-encode** gambar via Intervention (menetralkan payload tersembunyi), nama file di-hash.
6. Import Excel: validasi per-baris (Form Request rules), max 5MB, hanya `.xlsx`.
7. Authorization tegas: `/admin/*` hanya guard `web`; guard `student` tidak pernah bisa masuk admin.
8. Eloquent / parameter binding di semua query — tanpa raw SQL.
9. HTTPS dipaksa, `APP_DEBUG=false` di production.

## 10. Performa

- Eager loading katalog: `Book::with(['images' => fn($q) => $q->orderBy('sort_order')->limit(1)])` → bebas N+1.
- **Cursor pagination** untuk infinite scroll (lebih cepat dari offset pada data besar).
- Cover WebP 2 ukuran (thumb 300px ±15KB, display 800px) — ramah kuota siswa.
- Statistik dashboard di-cache 10 menit; query agregat memakai kolom `visit_date` ber-index (hindari fungsi `DATE()` pada kolom).
- Import siswa via chunked queued job → bebas timeout di shared hosting.
- Asset via Vite (minified), Tailwind tree-shaking default.

---

## 11. Milestone Pengembangan

| Sprint | Durasi | Deliverable |
|---|---|---|
| **1 — Fondasi** | 1 minggu | Setup Laravel 12 + Tailwind, auth admin & guard siswa (login NIS), migrasi DB, layout mobile + dark/light |
| **2 — Katalog** | 1 minggu | CRUD buku + multi-cover WebP, homepage katalog, live search, detail buku |
| **3 — Siswa & QR** | 1 minggu | CRUD siswa + import Excel (preview & queue), logika kelas otomatis, halaman QR + print, alur scan & buku tamu 1x/hari |
| **4 — Dashboard & Polish** | 1 minggu | Dashboard statistik + export Excel, caching, hardening keamanan, UAT bersama petugas perpustakaan |

## 12. Metrik Keberhasilan
- ≥ 80% kunjungan fisik perpustakaan tercatat via QR dalam 1 bulan pertama.
- Import 1000 siswa selesai < 2 menit tanpa timeout.
- Homepage katalog termuat < 2.5 detik di koneksi 4G (LCP).
- Zero kasus double-absen per hari (terjamin unique constraint).

## 13. Pertanyaan Terbuka (untuk dikonfirmasi pihak sekolah)
1. Jurusan/rombel cukup 1 kode teks bebas (`RC`, `TKJ 1`) atau perlu master jurusan terpisah?
2. Apakah perlu kategori/genre buku untuk filter katalog? (mudah ditambah di fase 2)
3. Siswa lulus dinonaktifkan manual per angkatan, atau otomatis blokir login saat `grade = Alumni`? (rekomendasi: otomatis)
