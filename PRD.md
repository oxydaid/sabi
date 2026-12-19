# Product Requirement Document (PRD)

## SABI — Media Pembelajaran Interaktif (Bisnisku & Budaya Oklik)

---

## 1. Metadata Dokumen

| Properti            | Detail                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| :------------------ | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Nama Produk**     | **SABI** (_Media Pembelajaran Bisnisku & Budaya Oklik_)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
| **Status Dokumen**  | Living Document / Production Baseline                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
| **Target Pengguna** | Siswa Sekolah Dasar / Menengah (Pelajar) & Guru / Fasilitator (Admin)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
| **Tech Stack**      | ![Laravel](https://img.shields.io/badge/Laravel_13.x-FF2D20?style=flat&logo=laravel&logoColor=white) ![PHP](https://img.shields.io/badge/PHP_8.3+-777BB4?style=flat&logo=php&logoColor=white) ![Livewire](https://img.shields.io/badge/Livewire_4.2-FB70A9?style=flat&logo=livewire&logoColor=white) ![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_v4-38B2AC?style=flat&logo=tailwindcss&logoColor=white) ![Vite](https://img.shields.io/badge/Vite_8-646CFF?style=flat&logo=vite&logoColor=white)<br>![HTML5 Canvas](https://img.shields.io/badge/HTML5_Canvas-E34F26?style=flat&logo=html5&logoColor=white) ![Web Audio API](https://img.shields.io/badge/Web_Audio_API-0288D1?style=flat) ![PhpSpreadsheet](https://img.shields.io/badge/PhpSpreadsheet_5.10-217346?style=flat&logo=microsoftexcel&logoColor=white) |
| **Basis Data**      | ![MariaDB](https://img.shields.io/badge/MariaDB-003545?style=flat&logo=mariadb&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white) ![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat&logo=sqlite&logoColor=white)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |

---

## 2. Latar Belakang & Tujuan Produk

### 2.1 Problem Statement

Pembelajaran materi kewirausahaan dan kebudayaan daerah sering kali disampaikan secara teoritis melalui buku teks konvensional, sehingga kurang memicu antusiasme siswa dan menyulitkan evaluasi pemahaman praktis (seperti perencanaan modal belanja atau pengenalan alat musik tradisional).

### 2.2 Solusi Produk

SABI adalah web-app pembelajaran berbasis gamifikasi yang memadukan:

1. **Simulasi Finansial Praktis**: Pembelajaran wirausaha kerajinan kulit kerang melalui simulasi belanja modal, kalkulasi laba/sisa kas, dan studi kasus pengembangan usaha.
2. **Eksplorasi Budaya Interaktif**: Pembelajaran kesenian tradisional Oklik Bojonegoro dengan teknologi 3D model viewer interaktif (`.glb`) dan demonstrasi suara alat musik asli (`.m4a`).
3. **Gamifikasi Edukatif**: Mini game platformer 2D berbasis HTML5 Canvas yang menguji rintangan ketangkasan dan kuis pos NPC, dilengkapi visual map editor berbasis web untuk guru.
4. **Monitoring Terpusat**: Panel admin untuk guru/evaluator guna memantau progres belajar siswa secara _real-time_ dan mengunduh rekapitulasi data lengkap dalam format Excel multi-sheet.

---

## 3. Persona Pengguna

1. **Siswa (Student / Learner)**:
    - Mengakses via perangkat ponsel, tablet, atau komputer desktop.
    - Melakukan registrasi sederhana (Nama, No. Absen, Avatar), mempelajari materi, mengisi form submission interaktif, memainkan mini game, dan mengerjakan kuis evaluasi.
2. **Guru / Administrator**:
    - Masuk melalui portal `/admin/login`.
    - Memantau daftar siswa, memeriksa jawaban submission, mereset progres siswa jika diperlukan, mengelola master barang belanja simulasi, mendesain peta level mini game, dan mengekspor rekapitulasi nilai/jawaban ke file `.xlsx`.

---

## 4. Arsitektur Teknis & Dependensi

```
┌─────────────────────────────────────────────────────────────┐
│                 Client Layer (Browser)                      │
│   Tailwind CSS v4 • Canvas 2D • Web Audio API • 3D Viewer   │
└──────────────────────────────┬──────────────────────────────┘
                               │ HTTP / AJAX
┌──────────────────────────────▼──────────────────────────────┐
│             Application Layer (Laravel 13 Monolith)         │
│  Controllers: Auth, Bisnisku, MiniGame, Quiz, Admin         │
│  Middleware: Auth, Guest, AdminMiddleware                   │
│  Export Service: StudentSubmissionExportService             │
└──────────────────────────────┬──────────────────────────────┘
                               │ Eloquent ORM
┌──────────────────────────────▼──────────────────────────────┐
│                      Data & Storage                         │
│   Tables: users, student_submissions, spending_items,       │
│           game_levels, quiz_questions, page_contents        │
│   Filesystem: public/assets (images, 3d models, audio)      │
└─────────────────────────────────────────────────────────────┘
```

### File Konfigurasi Inti

- [composer.json](./composer.json): Manajemen dependensi PHP (`laravel/framework`, `livewire/livewire`, `phpoffice/phpspreadsheet`).
- [package.json](./package.json): Dependensi frontend (`tailwindcss v4`, `@tailwindcss/vite`, `vite v8`).
- [vite.config.js](./vite.config.js): Integrasi build script CSS & JS.
- [.env.example](./.env.example): Template konfigurasi runtime database, session, queue, dan cache.

---

## 5. Skema Data & Model Relasional

### 5.1 Model User (Tabel: `users`)

- **Lokasi File**: [app/Models/User.php](./app/Models/User.php)
- **Deskripsi**: Menyimpan data identitas siswa dan akun admin.
- **Struktur Kolom**:
    - `id`: BIGINT (PK, Auto Increment)
    - `name`: VARCHAR(255)
    - `no_absen`: VARCHAR(50) (Opsional/Siswa)
    - `school_class_id`: BIGINT (FK -> `school_classes.id`, kosong untuk admin)
    - `email`: VARCHAR(255) (Nullable/Unique)
    - `password`: VARCHAR(255) (Bcrypt hashed)
    - `avatar`: VARCHAR(255) (Path gambar atau identifier avatar)
    - `quiz_points`: INT (Nilai kuis evaluasi 0–100)
    - `is_admin`: BOOLEAN (Flag akses portal admin)
    - `timestamps`: `created_at`, `updated_at`

### 5.2 Model StudentSubmission (Tabel: `student_submissions`)

- **Lokasi File**: [app/Models/StudentSubmission.php](./app/Models/StudentSubmission.php)
- **Deskripsi**: Menyimpan riwayat submit siswa pada setiap tahapan modul Bisnisku.
- **Struktur Kolom**:
    - `id`: BIGINT (PK)
    - `user_id`: BIGINT (FK -> `users.id`, nullOnDelete)
    - `step_key`: VARCHAR(100) (Identitas tahapan tugas)
    - `payload`: JSON (Struktur dinamis data input siswa)
    - `answer_text`: TEXT (Ringkasan jawaban dalam format teks terbaca)
    - `timestamps`: `created_at`, `updated_at`

### 5.3 Model SpendingItem (Tabel: `spending_items`)

- **Lokasi File**: [app/Models/SpendingItem.php](./app/Models/SpendingItem.php)
- **Deskripsi**: Master daftar barang pengeluaran untuk simulasi Game Belanja.
- **Struktur Kolom**:
    - `id`: BIGINT (PK)
    - `name`: VARCHAR(255) (Nama item pengeluaran)
    - `price`: INT (Biaya nominal dalam Rupiah)
    - `category`: VARCHAR(50) (`utama` / `pendukung`)
    - `is_correct`: BOOLEAN (`true` jika item belanja wajib/benar)
    - `order_num`: INT (Nomor urut tampilan)
    - `is_active`: BOOLEAN (Status visibilitas item)
    - `timestamps`: `created_at`, `updated_at`

### 5.4 Model GameLevel (Tabel: `game_levels`)

- **Lokasi File**: [app/Models/GameLevel.php](./app/Models/GameLevel.php)
- **Deskripsi**: Konfigurasi desain peta level Mini Game 2D.
- **Struktur Kolom**:
    - `id`: BIGINT (PK)
    - `title`: VARCHAR(255) (Nama level)
    - `description`: TEXT (Keterangan level)
    - `map_data`: JSON (Dimensi canvas, grid platform, koordinat koin, NPC, spawn point, finish flag)
    - `is_active`: BOOLEAN (Status aktif/tersedia untuk dimainkan)
    - `timestamps`: `created_at`, `updated_at`

### 5.5 Model QuizQuestion (Tabel: `quiz_questions`)

- **Lokasi File**: [app/Models/QuizQuestion.php](./app/Models/QuizQuestion.php)
- **Deskripsi**: Bank soal kuis evaluasi pilihan ganda.
- **Struktur Kolom**:
    - `id`: BIGINT (PK)
    - `position`: INT (Urutan soal)
    - `question`: TEXT (Teks pertanyaan)
    - `option_a`, `option_b`, `option_c`, `option_d`: TEXT (Opsi jawaban)
    - `correct_option`: CHAR(1) (`a`, `b`, `c`, atau `d`)
    - `timestamps`: `created_at`, `updated_at`

### 5.6 Model SchoolClass (Tabel: `school_classes`)

- **Lokasi File**: [app/Models/SchoolClass.php](./app/Models/SchoolClass.php)
- **Deskripsi**: Kelas beserta kode masuk siswa, untuk satu atau beberapa sekolah.
- **Struktur Kolom**:
    - `id`: BIGINT (PK)
    - `school_name`: VARCHAR(100)
    - `name`: VARCHAR(50)
    - `code`: VARCHAR(10) (Unique)
    - `is_active`: BOOLEAN (Jika `false`, siswa tidak bisa masuk dan siswa yang sedang masuk dikeluarkan)
    - `timestamps`: `created_at`, `updated_at`

### 5.7 Tabel Pendukung: `page_contents` & `instrument_items`

- `page_contents`: Menampung konten halaman dinamis/slide (`asal-usul`, `profil-seniman`, `tentang-media`, `alat-musik-oklik`).
- `instrument_items`: Metadata instrumen Oklik (`name`, `description`, `model_path` `.glb`, `audio_path` `.m4a`).

---

## 6. Spesifikasi Kebutuhan Fungsional (Functional Requirements)

### FR-01: Otentikasi & Profil Pengguna

- **FR-01.1**: Sistem menyediakan registrasi dan login siswa dengan field Kode Kelas, Nama, dan Nomor Absen (tanpa password). Nama dan nomor absen hanya dicek di dalam kelas yang sama.
- **FR-01.2**: Sistem menyediakan portal login khusus administrator di `/admin/login` dengan validasi `is_admin = true` via [AdminMiddleware](./app/Http/Middleware/AdminMiddleware.php).
- **FR-01.3**: Siswa dapat mengedit profil dan memilih avatar karakter visual di `/profile`.

### FR-02: Modul Pembelajaran Bisnisku

- **FR-02.1 (Ide Bisnisku)**: Siswa mengisi esai mengenai gagasan usaha kerajinan kerang dan alasan pemilihannya. Data disimpan dengan `step_key = 'ide_bisnis'`.
- **FR-02.2 (Game Belanja)**:
    - Siswa dihadapkan pada pilihan barang pengeluaran produksi.
    - Validasi ketat: Siswa wajib memilih **tepat 3 item** berstatus `is_correct = true`.
    - Total belanja valid adalah **Rp 700.000**.
    - Data tersimpan dengan `step_key = 'game_belanja'`.
- **FR-02.3 (Hitung Modal Usaha)**:
    - Siswa memasukkan hasil perhitungan sisa modal (Modal Awal Rp 1.000.000 - Pengeluaran Rp 700.000).
    - Validasi jawaban numerik wajib tepat bernilai **300000** (`Rp 300.000`).
    - Data tersimpan dengan `step_key = 'hitung_modal'`.
- **FR-02.4 (Hitung Total Usaha)**:
    - Siswa memasukkan hasil kalkulasi penambahan Pendapatan Usaha (Rp 1.500.000) + Sisa Modal (Rp 300.000).
    - Validasi jawaban numerik wajib tepat bernilai **1800000** (`Rp 1.800.000`).
    - Data tersimpan dengan `step_key = 'hitung_total_usaha'`.
- **FR-02.5 (Studi Kasus Tabungan & Investasi)**:
    - Siswa mengisi esai analisis pengelolaan tabungan usaha (`step_key = 'studi_kasus_tabungan'`).
    - Siswa mengisi esai rencana investasi pengembangan usaha (`step_key = 'studi_kasus_investasi'`).

- **FR-02.6 (Hasil Kerja)**: Siswa melihat status dan isi jawabannya sendiri untuk keenam tugas di `/bisnisku/hasil`, dari menu Bisnisku. Halaman ini selalu terbuka. Tab Teman Sekelas menampilkan jawaban siswa lain di kelas yang sama yang keenam tugasnya sudah selesai.

### FR-03: Mini Game Platformer 2D & Level Editor

- **FR-03.1 (Gameplay Platformer)**:
    - Render visual berbasis HTML5 Canvas 2D dengan kontrol keyboard/touch (berlari, melompat, navigasi platform).
    - Interaksi dengan NPC pos penjaga memicu popup kuis kebudayaan Oklik.
    - Siswa mengumpulkan koin dan mencapai bendera finish untuk menyelesaikan level.
- **FR-03.2 (Map Editor untuk Admin)**:
    - Admin dapat membuat level baru, menduplikasi level yang sudah ada, atau mengedit tilemap secara visual.
    - Mendukung penempatan tile tanah, koin, posisi NPC, koordinat awal (_spawn point_), serta upload tilemap kustom.
    - Data peta disimpan dan dimuat dalam format JSON pada model `GameLevel`.

### FR-04: Media Budaya Oklik & 3D Interactive Viewer

- **FR-04.1**: Menyajikan slide visual sejarah dan asal-usul kesenian Oklik Bojonegoro.
- **FR-04.2**: Menyajikan 3D Interactive Viewer untuk 4 instrumen utama:
    1. _Klur_ (`assets/klur.glb`)
    2. _Thintil Kerep_ (`assets/thintilkerep.glb`)
    3. _Thintil Arang_ (`assets/thintilarang.glb`)
    4. _Gedhug_ (`assets/gedhug.glb`)
- **FR-04.3**: Pemutaran sampel audio asli instrumen (`.m4a`) secara interaktif saat instrumen dieksplorasi.

### FR-05: Modul Kuis Evaluasi

- **FR-05.1**: Siswa mengerjakan rangkaian soal pilihan ganda dari tabel `quiz_questions`.
- **FR-05.2**: State jawaban dikelola via sesi (`quiz.answers`, `quiz.index`).
- **FR-05.3**: Di akhir kuis, sistem menghitung persentase nilai (skala 0–100) dan menyimpannya secara permanen ke field `users.quiz_points`.

### FR-06: Portal Administrasi & Monitoring Guru

- **FR-06.1**: Dashboard rekap metrik statistik (total siswa, jumlah submission, status pengerjaan modul).
- **FR-06.2**: Manajemen item pengeluaran simulasi belanja (CRUD `SpendingItem`).
- **FR-06.3**: Pemantauan tabel siswa dan tombol fungsi reset progres belajar (menghapus riwayat submission per siswa jika diperlukan perbaikan).
- **FR-06.4**: Export data siswa ke Microsoft Excel (`.xlsx`) multi-sheet terstruktur menggunakan [StudentSubmissionExportService](./app/Services/StudentSubmissionExportService.php):
    - Sheet 1: _Rekapitulasi Siswa_ (Matrix kelulusan per langkah)
    - Sheet 2: _Semua Jawaban_ (Log kronologis lengkap)
    - Sheet 3: _Modul 1 (Ide Bisnis)_
    - Sheet 4: _Modul 2 (Rencana Keuangan)_
    - Sheet 5: _Modul 3 (Pengembangan Bisnis)_
- **FR-06.5**: Manajemen kelas (tambah, edit, buka/tutup, hapus kelas kosong) dan filter siswa, jawaban, serta ekspor Excel per sekolah atau kelas.

---

## 7. Spesifikasi Kebutuhan Non-Fungsional (Non-Functional Requirements)

1. **Responsivitas & Layout Adaptif**:
    - Aplikasi menerapkan mode _landscape enforcement_ pada perangkat _mobile_ (`class="landscape-force"`) untuk kenyamanan gameplay canvas dan simulasi visual. Di layar tegak hanya tampil ajakan memutar HP. Android masuk layar penuh otomatis saat layar disentuh; di iPhone layar penuh hanya tersedia lewat **Tambah ke Layar Utama**.
2. **Performa & Media Caching**:
    - Asset 3D dan audio menggunakan query versioning otomatis `?v=<filemtime>-<filesize>` untuk memastikan browser tidak menahan _stale cache_ saat ada pembaharuan aset.
3. **Audio Experience**:
    - BGM ambient dan efek suara sintetis ditangani secara non-blocking melalui Web Audio API ([app.js](./resources/js/app.js)) dengan tombol toggle mute/volume di seluruh antarmuka ([sound-settings.blade.php](./resources/views/components/sound-settings.blade.php)).
4. **Keamanan**:
    - Seluruh endpoint POST/DELETE dilindungi CSRF token.
    - Endpoint administrasi diproteksi dengan `AdminMiddleware` (redirect non-admin).

---

## 8. Ringkasan Peta Routing & Handler ([routes/web.php](./routes/web.php))

| HTTP Method | Route Name                                  | URI                                          | Handler                                        |
| :---------- | :------------------------------------------ | :------------------------------------------- | :--------------------------------------------- |
| `GET`       | `welcome`                                   | `/`                                          | Closure -> `welcome.blade.php`                 |
| `POST`      | `login.submit`                              | `/login`                                     | `AuthController@login`                         |
| `POST`      | `logout`                                    | `/logout`                                    | `AuthController@logout`                        |
| `GET`       | `menu`                                      | `/menu`                                      | Closure -> `menu.blade.php`                    |
| `GET`       | `bisnisku`                                  | `/bisnisku`                                  | `BisniskuController@index`                     |
| `GET`       | `bisnisku.hasil`                            | `/bisnisku/hasil`                            | `BisniskuController@hasil`                     |
| `GET`       | `bisnisku.ide-bisnis`                       | `/bisnisku/ide-bisnis`                       | `BisniskuController@ideBisnis`                 |
| `POST`      | `bisnisku.ide-bisnis.submit`                | `/bisnisku/ide-bisnis`                       | `BisniskuController@submitIdeBisnis`           |
| `GET`       | `bisnisku.rencana-keuangan`                 | `/bisnisku/rencana-keuangan`                 | `BisniskuController@rencanaKeuangan`           |
| `POST`      | `bisnisku.rencana-keuangan.game`            | `/bisnisku/rencana-keuangan/game`            | `BisniskuController@checkGameBelanja`          |
| `POST`      | `bisnisku.rencana-keuangan.hitung-modal`    | `/bisnisku/rencana-keuangan/hitung-modal`    | `BisniskuController@submitHitungModal`         |
| `GET`       | `bisnisku.pengembangan-bisnis`              | `/bisnisku/pengembangan-bisnis`              | `BisniskuController@pengembanganBisnis`        |
| `POST`      | `bisnisku.pengembangan-bisnis.hitung-total` | `/bisnisku/pengembangan-bisnis/hitung-total` | `BisniskuController@submitHitungTotalUsaha`    |
| `POST`      | `bisnisku.pengembangan-bisnis.tabungan`     | `/bisnisku/pengembangan-bisnis/tabungan`     | `BisniskuController@submitStudiKasusTabungan`  |
| `POST`      | `bisnisku.pengembangan-bisnis.investasi`    | `/bisnisku/pengembangan-bisnis/investasi`    | `BisniskuController@submitStudiKasusInvestasi` |
| `GET`       | `minigame`                                  | `/minigame`                                  | `MiniGameController@index`                     |
| `GET`       | `minigame.editor`                           | `/minigame/editor`                           | `MiniGameController@levelsIndex`               |
| `GET`       | `minigame.editor.canvas`                    | `/minigame/editor/{id}`                      | `MiniGameController@editorCanvas`              |
| `POST`      | `minigame.levels.store`                     | `/minigame/levels`                           | `MiniGameController@storeLevel`                |
| `POST`      | `minigame.levels.save`                      | `/minigame/levels/save`                      | `MiniGameController@saveLevel`                 |
| `GET`       | `profile`                                   | `/profile`                                   | `ProfileController@show`                       |
| `POST`      | `profile.update`                            | `/profile`                                   | `ProfileController@update`                     |
| `GET`       | `quiz.start`                                | `/quiz/start`                                | `QuizController@start`                         |
| `GET`       | `quiz.show`                                 | `/quiz`                                      | `QuizController@show`                          |
| `POST`      | `quiz.answer`                               | `/quiz`                                      | `QuizController@answer`                        |
| `GET`       | `quiz.result`                               | `/quiz/result`                               | `QuizController@result`                        |
| `GET`       | `page`                                      | `/page/{slug}`                               | Closure -> `page.blade.php`                    |
| `GET`       | `admin.dashboard`                           | `/admin`                                     | `AdminDashboardController@index`               |
| `GET`       | `admin.submissions.index`                   | `/admin/submissions`                         | `AdminSubmissionController@index`              |
| `GET`       | `admin.submissions.export-excel`            | `/admin/submissions/export-excel`            | `AdminSubmissionController@exportExcel`        |
| `GET`       | `admin.spending-items.index`                | `/admin/spending-items`                      | `AdminSpendingItemController@index`            |
| `GET`       | `admin.users.index`                         | `/admin/users`                               | `AdminUserController@index`                    |

---

## 9. Aturan Bisnis & Logika Kritis (Untuk Developer & AI Agent)

```
[Aturan Keuangan Modul Bisnisku]
Modal Awal           = Rp 1.000.000
Total Belanja Benar  = Rp   700.000 (Terdiri dari tepat 3 item SpendingItem dengan is_correct=true)
Sisa Modal           = Rp   300.000 (Wajib divalidasi pada step_key 'hitung_modal')
Pendapatan Baru      = Rp 1.500.000
Total Uang Usaha     = Rp 1.800.000 (Wajib divalidasi pada step_key 'hitung_total_usaha')
```

- **Struktur JSON Payload**: Field `student_submissions.payload` dan `game_levels.map_data` wajib diperlakukan sebagai PHP Array / JSON Object. Jangan melakukan serialization manual yang merusak format native Eloquent casting.
- **Integritas Export Spreadsheet**: Modifikasi kolom pada database `student_submissions` atau `users` wajib diselaraskan dengan [StudentSubmissionExportService.php](./app/Services/StudentSubmissionExportService.php) agar sheet rekap nilai tidak mengalami _offset_ kolom.

---

## 10. Panduan Setup Lingkungan Pengembangan

```bash
# 1. Pastikan prasyarat PHP 8.3+, Composer, dan Node.js terinstal
php -v
composer -V
node -v

# 2. Salin environment & instal dependensi
cp .env.example .env
composer run setup

# 3. Jalankan migrasi dan seeder awal
php artisan migrate --seed

# 4. Jalankan server lokal (menjalankan web server, queue, logs pail, dan vite concurrently)
composer run dev
```
