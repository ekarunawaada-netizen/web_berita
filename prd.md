
# Product Requirement Document (PRD)
## Project Name: Portal Berita Real-Time AI (AI-Powered & Hybrid News Platform)
**Version:** 1.0.0  
**Date:** 2026-06-02  
**Status:** Draft  
**Tech Stack:** Laravel 13, PostgreSQL, Supabase  

---

## 1. Ringkasan Eksekutif & Visi Produk

### 1.1 Visi Produk
Membangun platform portal berita modern, estetik, dan real-time yang menggabungkan efisiensi otomatisasi AI dengan kualitas jurnalisme manusia. Platform ini mengumpulkan berita dari berbagai sumber secara instan menggunakan web scraper dan News API, memprosesnya menggunakan AI, sembari memberikan ruang bagi jurnalis internal untuk menerbitkan berita investigatif atau opini secara manual.

### 1.2 Masalah yang Dipecahkan
* **Keterlambatan Informasi:** Portal berita konvensional seringkali lambat dalam memperbarui informasi global terkini.
* **Keterbatasan Sumber Daya Manusia:** Menulis ratusan berita tren setiap hari membutuhkan tim jurnalis yang sangat besar.
* **Kualitas Hasil Otomatisasi:** Berita hasil scraping murni seringkali berantakan, duplikatif, atau melanggar hak cipta jika tidak diproses ulang dengan baik.
* **Kebutuhan Moderasi yang Cepat:** Konten otomatisasi AI memerlukan kontrol ketat dari admin untuk mengantisipasi disinformasi atau kesalahan translasi/generasi.

### 1.3 Tujuan (Objectives)
* Menyediakan feed berita yang *update* secara real-time (sinkronisasi instan).
* Mengotomatiskan 80% produksi berita harian melalui integrasi API berita dan Scraper yang dipoles oleh AI.
* Menyediakan Admin Panel yang intuitif dengan fitur mitigasi cepat (seperti penghapusan otomatis/manual untuk berita hasil AI).
* Menyajikan antarmuka pengguna (UI/UX) yang bersih, berfokus pada tipografi, dan responsif tinggi di berbagai gadget.

---

## 2. Pengguna & Persona (User Personas)

1.  **Pembaca Umum (End-User):** Mengharapkan berita terbaru, akurat, real-time, navigasi yang mudah, tampilan malam (dark mode), dan performa web yang cepat.
2.  **Jurnalis (Content Creator):** Membutuhkan teks editor (WYSIWYG) yang andal untuk menulis artikel, mengunggah media, dan mengelola draf artikel mereka sendiri.
3.  **Admin / Moderator Panel:** Bertanggung jawab penuh atas kualitas konten. Fokus utamanya adalah memantau artikel yang diunggah secara otomatis oleh AI dan memiliki wewenang penuh untuk menghapus atau menyunting berita bermasalah secara instan.

---

## 3. Arsitektur Sistem & Arus Data (Data Flow)

Platform ini menggunakan pendekatan hybrid:
* **Backend & Dashboard:** Laravel 13 (memanfaatkan fitur optimasi routing, caching, dan job queue terbaru).
* **Database & Real-time Layer:** PostgreSQL yang di-host di Supabase, memanfaatkan fitur *PostgreSQL Realtime* untuk push notifikasi/update berita ke pengguna tanpa reload halaman.
* **Data Ingestion:** * **Automated:** Laravel Scheduler (Cron Job) memicu Web Scraper & News API client -> Data dikirim ke LLM API (AI) untuk rewrite, ringkasan, dan kategorisasi otomatis -> Disimpan ke database dengan flag `is_ai = true`.
    * **Manual:** Jurnalis menulis melalui dashboard Laravel -> Disimpan ke database dengan flag `is_ai = false`.

---

## 4. Kebutuhan Fungsional (Functional Requirements)

### 4.1 Modul Pengguna Depan (Front-End Portal)
* **FR-FE-001:** Halaman Utama (Homepage) dengan tata letak yang menarik (grid/masonry modern), memisahkan berita utama (breaking news), berita populer, dan feed berita terbaru.
* **FR-FE-002:** Sistem pembaruan berita real-time menggunakan Supabase Realtime client di sisi frontend, memunculkan toast "Berita Baru Tersedia" saat ada data masuk.
* **FR-FE-003:** Fitur pencarian artikel berbasis teks dengan pencarian dinamis (full-text search PostgreSQL).
* **FR-FE-004:** Filter berdasarkan kategori berita (Teknologi, Gadget, Bisnis, Hiburan, Olahraga, dll.) dan tag.
* **FR-FE-005:** Halaman detail berita yang bersih, mendukung optimasi SEO (Meta tags, OpenGraph otomatis untuk media sosial), dan waktu baca (read time estimation).

### 4.2 Modul Data Ingestion & Pipeline AI (Automated System)
* **FR-AI-001:** Sistem harus mengonsumsi data dari News API secara berkala menggunakan Laravel Jobs & Queues (Redis/Database driver).
* **FR-AI-002:** Scraper internal untuk mengambil konten berita dari target URL yang telah ditentukan (menggunakan library seperti Guzzle/Goutte atau Panther di Laravel).
* **FR-AI-003:** Integrasi API AI (misal: Gemini API / OpenAI API) untuk memproses teks mentah hasil scraping:
    * Membuat judul yang menarik namun tidak *clickbait*.
    * Menyusun ulang artikel (rewriting) untuk menghindari plagiarisme.
    * Menentukan kategori dan tag yang relevan secara otomatis.
* **FR-AI-004:** Setiap berita yang diproduksi oleh pipeline ini wajib disimpan dengan status `status = 'published'` dan kolom `is_ai = true`.

### 4.3 Modul Dashboard Jurnalis (Manual Writing)
* **FR-JOUR-001:** Login jurnalis menggunakan sistem autentikasi Laravel yang terintegrasi dengan tabel pengguna.
* **FR-JOUR-002:** Editor artikel WYSIWYG (Rich Text Editor seperti TipTap atau CKEditor) yang mendukung penyisipan gambar, video embed, dan pemformatan teks.
* **FR-JOUR-003:** Manajemen media (Media Library) untuk mengunggah gambar sampul berita. Penyimpanan file media memanfaatkan Supabase Storage.

### 4.4 Modul Admin Panel & Moderation (Fitur Utama Kritikal)
* **FR-ADM-001:** Dasbor khusus Admin yang menyajikan metrik statistik: jumlah total berita, jumlah berita buatan AI, dan berita buatan jurnalis.
* **FR-ADM-002:** **Tab Manajemen Berita AI:** Halaman khusus yang menampilkan daftar semua berita yang diunggah otomatis oleh AI (`is_ai = true`).
* **FR-ADM-003:** **Fitur Hapus Instan (Quick Delete):** Tombol aksi cepat untuk menghapus berita AI langsung dari tabel daftar berita tanpa harus masuk ke halaman detail. Tombol ini menggunakan AJAX/Livewire agar proses penghapusan terasa instan tanpa reload halaman penuh.
* **FR-ADM-004:** **Sistem Logs Otomatisasi:** Admin dapat melihat log performa scraper dan melacak jika ada kesalahan sistem AI dalam mengunggah berita.


## 5. Struktur Database (Schema Estimation)

Berikut rancangan relasi tabel menggunakan PostgreSQL di Supabase:

### 5.1 Tabel: `users`
* `id` (UUID, Primary Key)
* `name` (Varchar)
* `email` (Varchar, Unique)
* `password` (Varchar)
* `role` (Enum: 'admin', 'journalist', 'reader')
* `timestamps`

### 5.2 Tabel: `categories`
* `id` (BigInt, Primary Key, Auto Increment)
* `name` (Varchar)
* `slug` (Varchar, Unique)
* `timestamps`

### 5.3 Tabel: `articles`
* `id` (UUID, Primary Key)
* `title` (Varchar)
* `slug` (Varchar, Unique)
* `content` (Text)
* `image_url` (Varchar, Nullable)
* `source_url` (Varchar, Nullable) -> *Menyimpan URL asli jika hasil scraping*
* `category_id` (ForeignKey to `categories.id`)
* `user_id` (ForeignKey to `users.id`, Nullable) -> *Null jika otomatisasi AI*
* `is_ai` (Boolean, Default: false)
* `status` (Enum: 'draft', 'published')
* `views_count` (Integer, Default: 0)
* `published_at` (Timestamp)
* `timestamps`

### 5.4 Tabel: `ai_moderation_logs`
* `id` (BigInt, Primary Key)
* `action` (Varchar) -> *'auto_fetch', 'deleted_by_admin'*
* `article_title` (Varchar)
* `admin_id` (ForeignKey to `users.id`, Nullable)
* `details` (Text, Nullable)
* `created_at` (Timestamp)

---

## 6. Kebutuhan Non-Fungsional (Non-Functional Requirements)

* **Performa (Performance):** Laman utama harus memuat konten dalam waktu < 1.5 detik. Memanfaatkan caching query Laravel untuk daftar kategori dan berita populer yang jarang berubah.
* **Real-time Latency:** Sinkronisasi artikel baru dari database Supabase ke pengguna aktif harus memiliki delay kurang dari 1 detik menggunakan WebSockets/PostgreSQL Listen-Notify.
* **Keamanan (Security):**
    * Menerapkan Rate Limiting pada API Scraper dan Admin Panel untuk mencegah serangan DDoS atau brute-force.
    * Sanitasi input yang ketat pada WYSIWYG editor jurnalis untuk mencegah Cross-Site Scripting (XSS).
* **Skalabilitas (Scalability):** Pemrosesan antrean (Queue) artikel AI harus dipisahkan dari proses request HTTP utama pengguna agar backend Laravel tidak mengalami *bottleneck*.

---

## 7. Desain Antarmuka & UX (UI/UX Guidelines)

* **Tema Visual:** Bersih, minimalis, mengutamakan keterbacaan (Readability). Dominasi warna monokrom dengan aksen warna tegas (seperti biru elektrik atau merah neon untuk indikator 'LIVE/REAL-TIME').
* **Tata Letak Kritis Admin Panel:**
    * Kolom daftar berita AI harus memiliki warna baris latar belakang yang sedikit berbeda (misalnya tint kuning tipis atau border abu-abu) untuk membedakannya dengan konten jurnalis manual.
    * Tombol **"Hapus Berita AI"** diberi warna merah terang (`bg-red-600`) dengan konfirmasi pop-up minimalis untuk menghindari salah klik.

---

## 8. Rencana Implementasi & Metrik Sukses

### 8.1 Fase Pengembangan
* **Fase 1 (Minggu 1-2):** Inisiasi Laravel 13, setup database Supabase PostgreSQL, pengerjaan modul Autentikasi dan Dasbor Jurnalis (Manual Writing).
* **Fase 2 (Minggu 3-4):** Pengembangan sistem Web Scraper, integrasi News API, dan penghubungan ke API AI untuk rewrite konten secara otomatis.
* **Fase 3 (Minggu 5):** Pembuatan Dashboard Admin, pemantapan fitur *Quick Delete* untuk artikel AI, dan integrasi log moderasi.
* **Fase 4 (Minggu 6):** Pembangunan Front-End real-time dengan Supabase Realtime, optimasi SEO, pengujian performa, dan deployment.

### 8.2 Metrik Keberhasilan
* Sistem AI berhasil melakukan scraping dan menerbitkan berita tanpa intervensi manual secara konsisten setiap interval waktu (misal: tiap 30 menit).
* Admin dapat menghapus berita AI yang tidak sesuai dalam waktu kurang dari 3 detik via dashboard.
* Pembaca mendapatkan pembaruan berita di halaman depan secara instan tanpa perlu memuat ulang peramban secara manual.

# Product Requirement Document (PRD) - Versi 2.0
## Project Name: Portal Berita Real-Time (AI-Powered & Hybrid News Platform)
**Status:** Updated Draft  
**Tech Stack:** Laravel 13, PostgreSQL (Supabase), Livewire/TailwindCSS  

---

## 1. Ringkasan Eksekutif & Visi Produk
Platform ini adalah portal berita modern yang menyajikan informasi secara *real-time* kepada pengguna. Sistem dirancang secara hybrid: menggabungkan otomatisasi tingkat tinggi (melalui News API dan web scraper) dengan fleksibilitas manajemen konten manual oleh admin/jurnalis. Fokus utama pada iterasi ini adalah memberikan antarmuka visual (Landing Page) yang sangat menarik, sistem notifikasi *real-time*, penerapan praktik SEO yang ketat, keamanan tingkat tinggi, serta kesiapan penuh untuk di-*deploy* ke *hosting* atau VPS.

---

## 2. Frontend Plan (Tampilan & Interaksi Pengguna)
Tujuan utama frontend adalah memberikan UI/UX yang atraktif, cepat, dan membuat pengguna betah membaca berita di berbagai *gadget*.

* **Teknologi Visual:** Menggunakan Tailwind CSS dipadukan dengan Alpine.js atau Livewire 3 untuk reaktivitas tanpa harus *reload* halaman. Animasi transisi ringan (misal menggunakan Framer Motion atau CSS Transitions) pada kartu berita.
* **Landing Page Interaktif:**
  * **Hero Section:** Menampilkan "Breaking News" atau "Headline" dengan gambar besar, tipografi tebal (bold typography), dan *ticker* berita berjalan di bagian bawah.
  * **Kategori Dinamis:** Grid bergaya *masonry* atau *bento grid* untuk menampilkan berita berdasarkan kategori.
  * **Dark/Light Mode:** Toggle tema otomatis menyesuaikan preferensi sistem pengguna.
* **Sistem Notifikasi Real-time:**
  * Integrasi **Web Push Notifications** (menggunakan Firebase Cloud Messaging atau OneSignal) agar pengguna mendapat *pop-up* notifikasi di *gadget* (PC maupun *smartphone*) saat ada *breaking news* yang baru di-scrape atau dipublikasikan.
  * Indikator "Live" berwarna merah berkedip untuk berita yang sedang hangat dibicarakan.

---

## 3. Backend Plan (Logika Inti & Admin Panel)
* **Framework:** Laravel 13.
* **Admin Panel (Moderasi & Manual Input):**
  * Dibangun menggunakan Filament PHP atau custom Livewire untuk UI admin yang elegan dan cepat.
  * **Fitur Manajemen Manual:** Admin dapat menulis berita secara manual (menggunakan Rich Text Editor), mengunggah gambar, dan mengubah (edit) berita hasil otomatisasi.
  * **Moderasi AI:** Fitur untuk menghapus, meng-edit judul *clickbait*, atau menyembunyikan berita otomatis yang dirasa kurang akurat.
* **Automated Data Ingestion (Scraping & API):**
  * **News API Client:** Mengambil data dari API berita resmi secara berkala (misal tiap 15 menit) menggunakan Laravel Task Scheduling.
  * **Web Scraper Engine:** Menggunakan library seperti Goutte atau Laravel Dusk/Panther untuk mem-bypass anti-bot ringan dan mengambil konten dari situs berita target.
  * Berita yang diambil otomatis akan diberi flag khusus (`source = 'bot'`) agar mudah difilter di Admin Panel.

---

## 4. Database Plan
* **Infrastruktur:** PostgreSQL yang di-host di Supabase. Memanfaatkan **Supabase Realtime** untuk *push* data berita baru langsung ke *client/frontend* secara instan.
* **Skema Tabel Utama:**
  * `users`: Data admin, jurnalis, dan preferensi notifikasi pembaca.
  * `categories` & `tags`: Untuk klasifikasi berita.
  * `articles`: Menyimpan judul, `slug`, konten HTML, URL gambar, penulis (bisa admin atau nama bot scrape), status tayang, dan jumlah *views*.
  * `subscriptions`: Menyimpan *endpoint web push* pengguna agar sistem tahu ke mana notifikasi dikirimkan.

---

## 5. SEO Plan (Search Engine Optimization)
Portal berita bergantung pada trafik organik (Google Discover & Google Search), sehingga SEO wajib menjadi prioritas.
* **Dynamic Meta Tags & Open Graph:** Setiap halaman detail berita akan *generate* meta title, description, URL, dan tag Open Graph (untuk preview Twitter/WhatsApp) secara otomatis berdasarkan isi berita.
* **Schema.org Markup:** Implementasi JSON-LD `NewsArticle` agar Google memahami struktur data artikel (penulis, tanggal terbit, publisher), meningkatkan peluang masuk ke Google Top Stories.
* **Sitemap Otomatis:** Laravel akan men-*generate* `sitemap.xml` berita terbaru secara dinamis untuk mempercepat proses *crawling* (indexing) Googlebot.
* **URL Ramah SEO:** Menggunakan *slug* yang deskriptif dan pendek (contoh: `/berita/teknologi/peluncuran-gadget-terbaru-2026`).

---

## 6. Security Plan (Keamanan)
Karena platform melakukan proses scraping dan memiliki panel admin, pertahanan sistem harus kuat.
* **Rate Limiting:** Mencegah serangan DDoS atau *spam requests* pada API internal maupun *endpoint* pencarian berita.
* **Proteksi XSS (Cross-Site Scripting):** Semua input dari scraper dan jurnalis (via WYSIWYG editor) akan di-sanitasi ketat sebelum dirender ke HTML (menggunakan library HTML Purifier) untuk mencegah injeksi script berbahaya.
* **CSRF & SQL Injection Protection:** Standar bawaan Laravel 13, ditambah dengan validasi form *strict* (Form Requests).
* **Autentikasi 2FA:** Diwajibkan untuk level Admin saat mengakses panel Dasbor guna mencegah pembajakan akun moderasi.

---

## 7. Deployment & Hosting Plan (Rencana Rilis)
Rencana infrastruktur hosting difokuskan pada stabilitas dan skalabilitas saat terjadi lonjakan pembaca (*traffic spike*).
* **Rekomendasi Hosting:** Penggunaan VPS (Virtual Private Server) berbasis Linux (disarankan **Ubuntu**, mengingat performa stabilnya untuk web server) lebih direkomendasikan dibanding *Shared Hosting*, karena server membutuhkan kapabilitas menjalankan Cron Jobs konstan untuk web scraper.
* **Web Server:** Nginx sebagai *reverse proxy* dan *load balancer* ringan.
* **Database Hosting:** Supabase (Cloud PostgreSQL). Koneksi ke Laravel melalui koneksi *pooling* yang aman.
* **CI/CD Pipeline (Otomatisasi Deploy):** Menggunakan **GitHub Actions**. Setiap kali ada perubahan *code* di *branch main*, sistem otomatis melakukan *testing* dan men-*deploy* ulang aplikasi ke VPS (melalui rsync/SSH) tanpa menyebabkan *downtime* (Zero Downtime Deployment via Laravel Envoy atau Deployer).
* **Caching Layer:** Redis dikonfigurasi pada VPS untuk menampung *cache* halaman depan dan hasil *query* berita terpopuler, sehingga akses web terasa instan walau database sedang memproses ribuan data baru dari scraper.
