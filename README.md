<div align="center">
  <img src="public/favicon.svg" alt="Logo Minima Interactive Audio" width="88" height="88" />
  <h1>Minima Interactive Audio</h1>
  <p><strong>Platform Jelajah Musik Multimedia Berbasis Web</strong></p>
</div>

Minima Interactive Audio adalah aplikasi web multimedia interaktif yang dirancang untuk memberikan pengalaman eksplorasi musik digital secara menyeluruh. Aplikasi ini mengintegrasikan **lima elemen multimedia** — **Teks, Gambar, Audio, Video, serta Animasi & Objek 3D interaktif** — ke dalam satu platform berbasis **Laravel 13**, **Blender (`.glb`)**, **Three.js (WebGL)**, dan **Web Audio API (Real-Time FFT)** dengan tampilan adaptif **Desktop & Native Mobile App UX**.

---

## Pratinjau Antarmuka (Desktop & Mobile)

### Versi Desktop

<p align="center">
  <img src="docs/screenshots/desktop-home.png" alt="Minima Desktop - Beranda Utama" width="92%" />
  <br />
  <sub><b>Beranda Utama Desktop</b> — Carousel Direkomendasikan dengan animasi halus, Trending Minggu Ini (Top 10 Chart), dan navigasi bilah atas simetris.</sub>
</p>

<div align="center">
  <table>
    <tr>
      <td align="center" width="50%">
        <img src="docs/screenshots/desktop-discover.png" alt="Minima Desktop - Katalog 200 Lagu" width="100%" />
        <br />
        <sub><b>Telusuri Katalog (200 Lagu)</b> — Filter 8 genre, era 1960s–2020s, dan <i>Bottom Player</i> persisten.</sub>
      </td>
      <td align="center" width="50%">
        <img src="docs/screenshots/desktop-3d-vinyl.png" alt="Minima Desktop - Piringan Hitam 3D" width="100%" />
        <br />
        <sub><b>Piringan Hitam 3D (Blender + Three.js)</b> — Stiker kover dinamis, rotasi 360°, dan lengan <i>tonearm</i>.</sub>
      </td>
    </tr>
    <tr>
      <td align="center" width="50%">
        <img src="docs/screenshots/desktop-3d-visualizer.png" alt="Minima Desktop - 3D Audio Visualizer FFT" width="100%" />
        <br />
        <sub><b>3D Audio Visualizer (Real-Time FFT)</b> — Preset AudioFabric Wave, Spectrum + Caps, Morph Sphere &amp; meter BASS/MID/HIGH.</sub>
      </td>
      <td align="center" width="50%">
        <img src="docs/screenshots/desktop-about.png" alt="Minima Desktop - Tentang Kami Interaktif" width="100%" />
        <br />
        <sub><b>Tentang Kami Interaktif</b> — Ringkasan metrik platform, kartu demo fitur multimedia, dan profil tim.</sub>
      </td>
    </tr>
  </table>
</div>

### Versi Mobile (`< 768px` Native App Experience)

<div align="center">
  <table>
    <tr>
      <td align="center" width="33.3%">
        <img src="docs/screenshots/mobile-home.png" alt="Minima Mobile - Beranda" width="210" />
        <br />
        <sub><b>Beranda Mobile</b><br />Chip genre cepat, carousel sentuh, chart rapat, &amp; Bottom Tab Nav.</sub>
      </td>
      <td align="center" width="33.3%">
        <img src="docs/screenshots/mobile-discover.png" alt="Minima Mobile - Telusuri" width="210" />
        <br />
        <sub><b>Telusuri Mobile</b><br />Daftar lagu vertikal ringkas, filter <i>swipe</i>, &amp; <i>Floating Mini-Player</i>.</sub>
      </td>
      <td align="center" width="33.3%">
        <img src="docs/screenshots/mobile-detail-sheet.png" alt="Minima Mobile - Detail Bottom Sheet" width="210" />
        <br />
        <sub><b>Detail Sheet Lagu</b><br /><i>Bottom-sheet</i> interaktif dengan <i>quick dock</i> 3D, FFT, Lirik, MV &amp; Bagikan.</sub>
      </td>
    </tr>
    <tr>
      <td align="center" width="33.3%">
        <img src="docs/screenshots/mobile-about.png" alt="Minima Mobile - Tentang Kami" width="210" />
        <br />
        <sub><b>Tentang Kami</b><br />Statistik 4 kolom sejajar &amp; kartu demo fitur dapat digeser (<i>swipe</i>).</sub>
      </td>
      <td align="center" width="33.3%">
        <img src="docs/screenshots/mobile-lyrics.png" alt="Minima Mobile - Live Lyrics" width="210" />
        <br />
        <sub><b>Live-Synced Lyrics</b><br />Layar penuh sinkronisasi lirik real-time dengan kontrol pemutar langsung.</sub>
      </td>
      <td align="center" width="33.3%">
        <img src="docs/screenshots/mobile-3d-player.png" alt="Minima Mobile - 3D Visualizer & Vinyl" width="210" />
        <br />
        <sub><b>3D Now Playing</b><br />Kanvas WebGL sentuh 360° layar penuh untuk Piringan 3D &amp; Visualizer FFT.</sub>
      </td>
    </tr>
  </table>
</div>

---

## Maksud dan Tujuan

### 1. Maksud Pengembangan
1. Menghadirkan media apresiasi musik digital yang tidak hanya berfungsi sebagai pemutar audio biasa, melainkan platform multimedia komprehensif.
2. Memberikan pengalaman menikmati alunan musik tanpa henti, mengeksplorasi objek 3D *Vinyl Turntable* hasil pemodelan **Blender** maupun **3D Audio Visualizer (Real-Time FFT)**, menyanyi mengikuti lirik tersinkronisasi, menyaksikan video klip resmi, serta membaca analisis komposisi karya musik.

### 2. Tujuan Pengembangan
1. Mengintegrasikan lima elemen multimedia (Teks, Gambar, Audio, Video, serta Animasi & Objek 3D) secara harmonis dalam arsitektur Model-View-Controller (MVC) **Laravel 13**.
2. Menyajikan simulasi pemutar piringan hitam (*vinyl turntable*) 3D dari model Blender (`.glb`) serta **3D Audio Visualizer (Real-Time FFT)** tiga mode visual berbasis WebGL / Three.js dan Web Audio API `AnalyserNode`.
3. Menyediakan katalog 200 lagu lintas genre dan dekade dengan navigasi multi-halaman, filter genre & era, pencarian otomatis (*live autocomplete*), serta *in-memory caching* `0ms`.
4. Memfasilitasi akun pengguna (*Sign In / Sign Up*), kurasi *playlist* pribadi (unggah & potong sampul 1:1), serta ulasan dan rating bintang yang tersimpan permanen di SQLite.
5. Memenuhi proyek akhir mata kuliah Sistem Multimedia Program Studi Teknologi Informasi Universitas Bina Sarana Informatika (UBSI).

---

## Penerapan Elemen Sistem Multimedia

Aplikasi Minima menerapkan lima elemen sistem multimedia secara terintegrasi:

| No | Elemen Multimedia | Implementasi dalam Aplikasi |
| :--- | :--- | :--- |
| 1 | Teks | Metadata lagu (judul, artis, album, tahun rilis, genre, durasi, rating), profil biografi musisi, lirik tersinkronisasi (*Live-Synced Lyrics* via LRCLIB API & parser durasi MP3 PHP murni), analisis makna/komposisi lagu, ulasan pendengar, dan label navigasi antarmuka. |
| 2 | Gambar | Kover album 200 lagu, foto profil 40 musisi, thumbnail Video MV, ikon vektor SVG, serta unggah & pemotongan (*crop*) foto sampul *playlist* rasio 1:1 menggunakan **Cropper.js** lokal. |
| 3 | Audio | Pemutar audio persisten di bilah bawah (*bottom audio bar*) lintas modal, *fast-path streaming* lokal HTTP 206 Partial Content (`public/index.php` & `MusicController`), serta *audio fallback* berbasis iTunes Preview dan Web Audio API (`OscillatorNode`). |
| 4 | Video | Pemutar video klip musik (*Music Video / MV*) resolusi tinggi melalui modal terintegrasi YouTube IFrame Player API, dilengkapi *loading curtain shield*, pengalihan otomatis `127.0.0.1 -> localhost`, dan mode Audiovisualizer HD apabila dibatasi hak cipta (`Error 101/150/153/100/2`). |
| 5 | Animasi & Objek 3D | Simulasi piringan hitam (*vinyl record*) dan *turntable* 3D hasil ekspor **Blender** (`/models/minima_vinyl_turntable.glb` via `THREE.GLTFLoader` + *fallback* prosedural Three.js) dengan jarum *tonearm* mekanis (*lerp*) serta mode **3D Audio Visualizer (Real-Time FFT)** dengan 3 preset interaktif (`AudioFabric Wave`, `Spectrum + Caps`, `Morph Sphere`) dan kendali rotasi orbit kustom (*yaw* 360° & *pitch* `0,05–0,85` rad). |

---

## Fitur Utama Aplikasi

### 1. Simulasi Piringan Hitam 3D & 3D Audio Visualizer FFT (Blender + Three.js)
1. **Model 3D Blender & Fallback Prosedural**: Aset *turntable* 3D dimodelkan di **Blender** (`blender/minima_vinyl_turntable.blend`), diekspor menjadi `/models/minima_vinyl_turntable.glb`, dan dimuat otomatis oleh `THREE.GLTFLoader` di `initThreeJSVinyl()` (dengan *fallback* geometri Three.js bawaan bila `.glb` tidak tersedia). Tersedia pula aset Blender `blender/minima_audio_visualizer.blend` & `public/models/minima_audio_visualizer.glb`.
2. **Piringan Vinyl & Tonearm Mekanis**: Piringan hitam dengan stiker kover album dinamis berputar saat musik aktif dan jarum *tonearm* bergerak otomatis menuju piringan melalui interpolasi linier (*lerp*). Klik tunggal tanpa seret (`<= 3` piksel) memicu *Play/Pause*, sementara klik-seret memutar kamera *yaw* 360° dan *pitch* vertikal (`0,05–0,85` rad).
3. **3D Audio Visualizer (Real-Time FFT)**: Pengalih mode langsung di modal 3D maupun tombol aksi **Putar di 3D Audio Visualizer (FFT)** pada modal detail lagu, ditenagai Web Audio API `AnalyserNode` (`fftSize = 256`, telemetry langsung **BASS / MID / HIGH**) dengan 3 preset visual:

   a. **AudioFabric Wave**: Jaring gelombang terrain 3D (44×26) dengan propagasi riwayat spektrum dan gradasi *vertex color*.

   b. **Spectrum + Caps**: 32 pilar spektrum 3D + pantulan cermin lantai + balok *peak-hold cap* yang jatuh mengikuti simulasi gravitasi.

   c. **Morph Sphere**: Bola energi `IcosahedronGeometry` (*vertex displacement* reaktif frekuensi) dikelilingi dua cincin torus orbital.

4. **Lazy 3D Lifecycle & Aset Vendor Lokal**: Scene WebGL dan loop render `requestAnimationFrame` baru diaktifkan saat modal 3D dibuka serta dijeda otomatis ketika modal ditutup untuk menjaga efisiensi GPU/CPU.

### 2. Pemutar Audio Terintegrasi & Streaming Fast-Path (HTTP 206)
1. Terletak di bagian bawah layar secara persisten sehingga musik tetap berjalan tanpa terputus saat pengguna berpindah menu maupun menutup modal **Piringan 3D**, **Lirik**, atau **Video MV**.
2. Kontrol pemutaran lengkap: *Play*, *Pause*, *Previous*, *Next*, *Seekbar* presisi, timer durasi, dan pengatur volume suara (*Mute/Unmute*).
3. **Fast-Path HTTP 206 Partial Content**: Permintaan `/api/musics/{id}/stream` dilayani langsung oleh *fast-path* di `public/index.php` (`<1ms` tanpa boot kernel Laravel atau session lock, lengkap dengan dukungan `Accept-Ranges: bytes`, `ETag`/`304`, dan chunk 64 KB), dengan *multi-tier fallback* ke `MusicController::streamAudio()`, Apple iTunes Preview, YouTube Audio IFrame, dan Web Audio API `OscillatorNode`.
4. **Live-Synced Lyrics Terintegrasi**: Modal lirik menyinkronkan bait lagu secara real-time dengan *anticipation offset* `+0,32` detik, menggunakan cache JSON v5 (`public/lyrics/{id}.json`), *in-flight promise deduplication* (`fetchStaticLyricsOnce`), serta parser durasi MP3 PHP murni `getLocalMp3Duration()` tanpa ketergantungan `ffprobe`.

### 3. Pemutar Video Klip Musik (YouTube MV Modal & Audiovisualizer Fallback)
1. Pemutaran video klip resmi beresolusi tinggi (16:9) langsung di dalam aplikasi melalui jendela modal terintegrasi YouTube IFrame Player API (dimuat *on-demand*).
2. Dilengkapi *loading curtain shield* untuk menyaring tampilan galat YouTube serta pengalihan otomatis ke mode **Audiovisualizer Studio HD** apabila dibatasi hak cipta label (`Error 101/150/153/100/2`), sambil tetap menjaga sinkronisasi detik audio saat berpindah kembali ke pemutar bawah.

### 4. Katalog Musik Multi-Halaman (Pagination System)
1. Menampilkan seluruh koleksi 200 lagu dari berbagai era dan genre musik dunia.
2. Dilengkapi sistem navigasi multi-halaman bernomor (`1, 2, 3, 4, ...`) yang dinamis dan bergeser otomatis saat menuju halaman berikutnya.
3. Transisi pemuatan antar-halaman dilengkapi animasi kartu yang halus dan responsif.

### 5. Filter dan Pengurutan Cerdas
1. **Filter Genre**: Menyaring katalog berdasarkan 8 kategori basis data (**Country, Electronic, Hip Hop, Indie, Jazz, Pop, R&B, dan Rock**).
2. **Filter Dekade**: Menyaring lagu berdasarkan era rilis (`1960s`, `1970s`, `1980s`, `1990s`, `2000s`, `2010s`, dan `2020s & Baru` untuk rentang tahun `1956–2025`).
3. **Pengurutan**: Pilihan urutan berdasarkan rating tertinggi, abjad nama lagu (A-Z atau Z-A), dan tahun rilis terbaru.

### 6. Pencarian Cerdas dengan Rekomendasi Langsung (Live Autocomplete)
1. Kotak pencarian mendeteksi setiap ketukan huruf secara langsung dengan teknik debounce 180ms.
2. Menampilkan daftar rekomendasi musisi (hingga 4 musisi) dan lagu (hingga 5 lagu) secara instan sebelum pengguna menekan tombol cari.
3. Mendukung navigasi keyboard (panah atas, panah bawah, dan enter) untuk memilih rekomendasi.

### 7. Detail Komposisi dan Analisis Lagu Instan (0ms Delay)
1. Menampilkan rincian lengkap lagu meliputi kover album, tahun rilis, genre, durasi, rating rata-rata komunitas, serta narasi latar belakang dan analisis makna lagu.
2. Menggunakan sistem cache memori lokal (`window.songDataCache`) sehingga jendela modal langsung terbuka seketika tanpa jeda pemuatan atau kedipan tampilan.
3. Penutupan modal dilengkapi animasi keluar (*closing animation*) yang halus saat menekan tombol silang, area luar backdrop, maupun tombol Escape.

### 8. Akun Pengguna, Sistem Ulasan, & Penilaian Bintang (CRUD Reviews)
1. Mendukung registrasi dan masuk akun pengguna (*Sign In / Sign Up*) melalui `AuthController` untuk menyimpan identitas ulasan dan playlist pribadi, sekaligus tetap dapat digunakan sebagai pengunjung tamu (*Pendengar Minima*).
2. Pengguna dapat memberikan ulasan teks mendalam dan rating 1 sampai 5 bintang pada setiap lagu melalui modal **Detail & Analisis Lagu**.
3. Rating bintang interaktif dengan efek penyorotan visual (*hover preview*) yang menyala sesuai urutan bintang yang disorot kursor, dan hasilnya langsung memperbarui skor rata-rata lagu di basis data.
4. Seluruh data ulasan tersimpan secara permanen pada SQLite (bukan data tiruan atau *dummy*), lengkap dengan opsi ubah dan hapus ulasan dari modal detail lagu.

### 9. Manajemen Playlist Musik Pribadi (CRUD Playlists)
1. Membuat daftar putar (*playlist*) baru dengan nama, deskripsi, serta unggah & pemotongan (*crop*) foto sampul rasio persegi 1:1 menggunakan **Cropper.js**.
2. Menambahkan lagu ke dalam playlist baik melalui modal detail lagu maupun pencarian langsung (*inline search*) di halaman detail playlist (**`+ Tambah Lagu`** -> panel **Cari & Tambahkan Lagu**).
3. Membuka halaman detail playlist untuk mendengarkan lagu-lagu koleksi secara berurutan, menghapus lagu dari playlist, mengubah info playlist, atau menghapus playlist.

### 10. Antarmuka Modern Desktop, Native Mobile UX & Pemutaran Persisten
1. **Tata Letak Adaptif Desktop & Mobile (`< 768px`)**: Pada desktop menampilkan 4 tab navigasi (**Beranda**, **Telusuri**, **Playlist**, **Tentang Kami**) beserta bilah pencarian, fitur bagikan (*Open Graph* per lagu), dan akun pengguna. Pada mobile bertransformasi menjadi antarmuka bergaya aplikasi native dengan *Bottom Tab Navigation Bar*, *Floating Docked Mini-Player*, *Bottom-Sheet Modal*, layar penuh **Live Lyrics** & **3D Now Playing**, strip filter horizontal bebas-geser (`.h-swipe-track`), serta navigasi *swipe* layar kanan/kiri dan metadata PWA (`public/manifest.webmanifest`).
2. Mengadopsi tema gelap datar berkarakter kontras bersih (`#141415` untuk kanvas & bilah navigasi/pemutar, `#2e3035` untuk kartu & modal, garis tepi tipis `#2d2f33`) dengan warna aksen hijau aksi (`#00b24b`) dan biru elektrik (`#0075ff`).
3. Kontinuitas pemutaran persisten: menutup jendela modal **Piringan 3D**, **Lirik**, atau **Video MV** tidak menghentikan musik, melainkan langsung melanjutkan audio di bilah pemutar bawah simetris pada detik terakhir.

---

## Fungsi Sistem

1. **Fungsi Eksplorasi Musik**: Memudahkan pencarian, penemuan, dan penyaringan ribuan referensi karya musik dari era klasik hingga kontemporer.
2. **Fungsi Apresiasi Karya**: Menyediakan ruang telaah makna lagu dan komposisi audio bagi pecinta musik dan akademisi.
3. **Fungsi Interaksi Pengguna**: Wadah pemberian ulasan, kritik musik, dan diskusi penilaian lagu yang transparan.
4. **Fungsi Personalisasi**: Mengelompokkan lagu favorit ke dalam playlist khusus yang dapat dikelola kapan saja.

---

## Arsitektur dan Struktur Proyek

Aplikasi ini dibangun menggunakan arsitektur Model-View-Controller (MVC) bawaan framework Laravel:

```text
minima-interactive-audio/
|-- app/
|   |-- Http/
|   |   `-- Controllers/
|   |       |-- AuthController.php        # Logika registrasi, login (Sign In/Sign Up), & logout pengguna
|   |       |-- MusicController.php       # Logika beranda (auto-seed), katalog, filter, pencarian, stream HTTP 206, & lirik v5
|   |       |-- PlaylistController.php    # Logika CRUD playlist pengguna, tambah/hapus lagu, & crop sampul 1:1
|   |       `-- ReviewController.php      # Logika CRUD ulasan dan penilaian bintang
|   `-- Models/
|       |-- Artist.php                    # Model entitas musisi dan biografi
|       |-- Music.php                     # Model entitas lagu, relasi ke review dan playlist
|       |-- Playlist.php                  # Model entitas playlist pengguna
|       |-- Review.php                    # Model entitas ulasan dan rating pengguna
|       `-- User.php                      # Model entitas akun pengguna terdaftar
|-- blender/
|   |-- minima_audio_visualizer.blend     # Berkas proyek Blender 3D Audio Visualizer
|   |-- minima_vinyl_turntable.blend      # Berkas proyek Blender 3D Vinyl Turntable
|   `-- render_preview_vinyl.png          # Hasil render pratinjau model 3D turntable dari Blender
|-- database/
|   |-- database.sqlite                   # Basis data relasional SQLite lokal
|   |-- migrations/                       # Skema tabel (users, artists, musics, playlists, playlist_music, reviews)
|   `-- seeders/
|       |-- DatabaseSeeder.php            # Skrip pengisian data otomatis
|       `-- data.json                     # Dataset 200 lagu lengkap beserta artis dan metadata
|-- docs/
|   `-- screenshots/                      # Screenshot pratinjau antarmuka versi Desktop & Mobile (README showcase)
|-- public/
|   |-- audio/                            # Berkas audio MP3 lokal (200 lagu)
|   |-- image/                            # Berkas gambar kover album, foto artis, dan kover playlist (/playlists)
|   |-- js/
|   |   `-- minima-app.js                 # Logika JavaScript, Three.js 3D Vinyl & FFT Visualizer, Touch Swipe, Audio Player, & AJAX
|   |-- lyrics/                           # Cache lirik tersinkronisasi LRCLIB API (200 JSON v5)
|   |-- models/                           # Model 3D ekspor Blender format glTF Binary (.glb)
|   |   |-- minima_audio_visualizer.glb   # Aset 3D Audio Visualizer (.glb)
|   |   `-- minima_vinyl_turntable.glb    # Aset 3D Vinyl Turntable (.glb) dimuat oleh GLTFLoader.js
|   |-- vendor/                           # Pustaka frontend lokal (tahan gangguan/offline, fallback CDN otomatis)
|   |   |-- GLTFLoader.js                 # Loader model 3D glTF/GLB untuk Three.js r128
|   |   |-- cropper.min.css               # Stylesheet Cropper.js lokal
|   |   |-- cropper.min.js                # Pustaka pemotongan gambar Cropper.js lokal
|   |   `-- three.min.js                  # Pustaka grafika WebGL Three.js r128 lokal
|   |-- index.php                         # Entry-point Laravel + fast-path HTTP 206 Partial Content (<1ms)
|   |-- manifest.webmanifest              # Metadata Progressive Web App (PWA) untuk pengalaman mobile
|   `-- style.css                         # Berkas gaya kustom CSS, responsif mobile native, dan animasi modal/slider
|-- resources/
|   `-- views/
|       |-- layouts/
|       |   `-- app.blade.php             # Tata letak utama, navbar 4 tab + auth, bottom player, & modal multimedia (Vinyl + FFT)
|       `-- music/
|           `-- index.blade.php           # Halaman Beranda, Telusuri (200 lagu), Playlist, Tentang Kami, & Modal Detail
`-- routes/
    `-- web.php                           # Definisi rute web utama & RESTful JSON API internal
```

---

## Teknologi yang Digunakan

1. **Bahasa Pemrograman**: PHP (`^8.3`) dan JavaScript (ES6+).
2. **Framework Web**: Laravel `13` (`^13.17`, terpasang `v13.38.0`).
3. **Basis Data**: SQLite 3 (*serverless*, bawaan) atau MySQL.
4. **Pemodelan & Grafika 3D**: Blender (`.blend` / ekspor `.glb`), Three.js `r128`, dan `THREE.GLTFLoader` (disajikan lokal di `public/vendor/`).
5. **Tata Letak & Gaya**: Tailwind CSS dan Vanilla CSS kustom (tema gelap datar `#141415` & `#2e3035`).
6. **Integrasi Multimedia & Utilitas**: HTML5 Audio API, Web Audio API (`AnalyserNode` FFT *real-time* & `OscillatorNode` *fallback*), YouTube IFrame Player API, LRCLIB API (*Live-Synced Lyrics*), dan Cropper.js (1:1 *cover crop* lokal di `public/vendor/`).
7. **Paket Dependensi**: Composer.

---

## Prasyarat Sistem

Sebelum melakukan pemasangan, pastikan perangkat Anda telah terpasang perangkat lunak berikut:

1. **PHP**: Versi 8.3 atau yang lebih baru (beserta ekstensi `pdo`, `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `curl`).
2. **Composer**: Versi 2.x (Manajer dependensi PHP).
3. **Web Server**: Laragon, XAMPP, atau PHP Built-in Server bawaan terminal.
4. **Git**: Untuk mengunduh dan menyinkronkan repositori.
5. **Web Browser Modern**: Google Chrome, Microsoft Edge, Mozilla Firefox, atau browser lain yang mendukung WebGL.

---

## Panduan Pemasangan dan Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di lingkungan lokal (Local Development):

### 1. Kloning Repositori
Buka terminal (Git Bash, Command Prompt, atau PowerShell), kemudian unduh repositori ini:

```bash
git clone https://github.com/Benaya-Bagas-Christianto/minima-interactive-audio.git
```

### 2. Masuk ke Direktori Proyek
```bash
cd minima-interactive-audio
```

### 3. Pasang Dependensi PHP (Composer)
Jalankan perintah berikut untuk mengunduh seluruh dependensi framework Laravel:

```bash
composer install
```

### 4. Konfigurasi Berkas Environment
Salin berkas contoh `.env.example` menjadi `.env`:

a. Di Windows PowerShell / CMD:
```powershell
copy .env.example .env
```

b. Di Linux / macOS:
```bash
cp .env.example .env
```

### 5. Buat Application Key
Jalankan pembuatan kunci enkripsi aplikasi Laravel:

```bash
php artisan key:generate
```

### 6. Persiapkan Basis Data dan Jalankan Migrasi
Secara default, proyek ini menggunakan SQLite sehingga tidak memerlukan pembuatan akun database terpisah:

1. Buat berkas database SQLite di dalam folder `database/` jika belum ada:

   a. Di Windows PowerShell:
   ```powershell
   New-Item -ItemType File -Path database\database.sqlite -Force
   ```

   b. Di Linux / macOS / Git Bash:
   ```bash
   touch database/database.sqlite
   ```

2. Jalankan migrasi tabel beserta pengisian data awal (seeding 200 lagu):
   ```bash
   php artisan migrate:fresh --seed
   ```

*Catatan: Jika Anda ingin menggunakan MySQL (misalnya lewat Laragon atau XAMPP), sesuaikan konfigurasi `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=minima_db`, `DB_USERNAME=root`, dan `DB_PASSWORD=` pada berkas `.env`, lalu jalankan perintah migrasi di atas.*

### 7. Menjalankan Server Lokal

#### Opsi A. Menggunakan Artisan Server (Rekomendasi Cepat)
1. Jalankan perintah berikut pada terminal:
   ```bash
   php artisan serve
   ```
2. Setelah server aktif, buka peramban web dan akses alamat:
   ```text
   http://localhost:8000
   ```
3. *(Jika membuka `http://127.0.0.1:8000`, aplikasi akan otomatis mengarahkan ke `http://localhost:8000` agar pemutaran embed Video Musik YouTube tidak diblokir oleh kebijakan origin IP).*

#### Opsi B. Menggunakan Laragon Virtual Host
1. Pindahkan folder proyek ke `C:\laragon\www\minima-interactive-audio` atau `D:\laragon\www\minima-interactive-audio`.
2. Buka aplikasi Laragon, lalu klik tombol **Start All**.
3. Buka peramban dan akses alamat:
   ```text
   http://minima-interactive-audio.test
   ```

---

## Panduan Penggunaan Singkat

1. **Masuk / Daftar Akun (Opsional)**: Gunakan tombol **Masuk** atau **Daftar** di pojok kanan atas untuk menyimpan playlist pribadi dan ulasan atas nama akun Anda.
2. **Memutar Musik & Lirik**: Klik ikon play pada kover lagu untuk langsung memutar audio pada bilah bawah, lalu buka tombol **Lirik** atau **Video MV** kapan saja — musik tetap berjalan tanpa putus saat modal ditutup.
3. **Memutar Piringan 3D & 3D Audio Visualizer (FFT)**: Klik tombol **Piringan 3D** pada kover lagu atau bilah pemutar bawah untuk membuka turntable Blender 3D, atau pilih tab **3D Audio Visualizer [FFT]** (bisa juga lewat tombol **"Putar di 3D Audio Visualizer (FFT)"** di modal detail) untuk melihat spektrum *AudioFabric Wave*, *Spectrum + Caps*, atau *Morph Sphere* beserta meter *BASS / MID / HIGH*. Seret kursor pada kanvas untuk memutar sudut pandang (*yaw/pitch*) dan klik tunggal (`<= 3` piksel) untuk *play/pause*.
4. **Melihat Detail, Ulasan, & Rating**: Klik **"Detail & Analisis →"** pada lagu untuk membaca latar belakang komposisi serta memberi/mengubah ulasan dan rating 1–5 bintang.
5. **Membuat dan Mengisi Playlist**: Buka menu **Playlist**, buat playlist baru, unggah & *crop* sampul 1:1, lalu klik **`+ Tambah Lagu`** pada halaman detail playlist (atau melalui modal detail lagu) untuk menambahkan koleksi lagu favorit Anda.

---

## Lisensi

Proyek ini dirilis untuk keperluan edukasi dan pembelajaran di bawah lisensi terbuka [MIT License](LICENSE).
