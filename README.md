🚀 Tentang Projek
Proyek Bengkel Web adalah aplikasi website profil berbasis Laravel yang digunakan untuk menampilkan layanan, galeri, informasi bengkel, serta kontak pelanggan. Website ini dikembangkan untuk memudahkan pelanggan dalam melihat layanan dan hasil pekerjaan suatu bengkel las modern namun tetap mengusung nilai tradisional.

Nama usaha yang digunakan:
Bengkel Las Astra Waja
Yang memiliki filosofi:
Astra (senjata/alat) melambangkan profesionalitas, dan Waja (besi) melambangkan kekuatan. Keduanya menggambarkan bahwa bengkel menghasilkan pekerjaan besi yang kuat, presisi, dan dapat diandalkan.


🛠️ Fitur Utama
Landing Page / Home
    Informasi bengkel
    Deskripsi layanan
    Call-To-Action
Manajemen Layanan
    Admin dapat menambah, mengedit, menghapus layanan
Galeri
    Menampilkan gambar pekerjaan bengkel
    Upload gambar via dashboard admin
Kontak / Informasi Bengkel
    Informasi lokasi
    Nomor telepon
Dashboard Admin (CMS)
    CRUD Layanan
    CRUD Galeri
    Manajemen konten halaman


🧱 Teknologi yang Digunakan
Laravel 10
PHP 8+
MySQL / MariaDB
Blade Template Engine
Bootstrap / Tailwind (jika digunakan)
Node.js & Vite (untuk compile asset)
XAMPP (local server environment)


📂 Struktur Folder Penting
/app
/resources/views
/public
/routes/web.php


⚙️ Cara Install & Menjalankan Proyek
1️⃣ Clone Repository
git clone https://github.com/username/bengkel-web.git
cd bengkel-web
2️⃣ Install Dependency Laravel
composer install
3️⃣ Install Dependency Frontend (Vite)
npm install
4️⃣ Buat File .env
cp .env.example .env

Atur koneksi database:
DB_DATABASE=bengkel-web
DB_USERNAME=root
DB_PASSWORD=
5️⃣ Generate Key
php artisan key:generate
6️⃣ Migrasi Database
php artisan migrate
7️⃣ Jalankan Server
php artisan serve

Jika menggunakan Vite:
npm run dev


🖼️ Upload Gambar Galeri
    Masuk ke halaman admin
    Pilih menu Galeri
    Upload gambar (.jpg/.png)
    Gambar otomatis masuk ke folder public storage
🔐 Security Note
Berikut file yang tidak boleh di-upload ke GitHub:

.env
/vendor
/node_modules
storage keys (jika ada)

Pastikan .gitignore sudah benar.

🎯 Tujuan Proyek
Sebagai tugas akhir / pengumpulan ke dosen
Sebagai profil digital untuk usaha bengkel
Sebagai portfolio pengembangan web Laravel

👨‍💻 Developer
Anwar
Mahasiswa Teknik Informatika / Rekayasa Perangkat Lunak
Status: Project dibuat menggunakan Laravel + Codex Assistant



🧭 Next Step Planning (Project Roadmap)
Proyek ini masih dapat dikembangkan lebih jauh untuk meningkatkan fungsi, performa, dan profesionalitas sebagai website bisnis bengkel. Berikut rencana pengembangan yang terstruktur:

🎯 1. Pengembangan Fitur
         Autentikasi Admin (Login, Logout, Role)
         Dashboard CMS yang lebih lengkap
         Manajemen Testimoni Pelanggan
         Halaman Blog / Artikel Tips Bengkel
         Integrasi WhatsApp Direct Chat
         Halaman Promo & Penawaran Khusus
🧱 2. Peningkatan Sistem Galeri
         Menambahkan fitur kategori galeri
         Menambahkan fitur delete preview
         Kompresi otomatis gambar saat upload
         Pagination untuk galeri besar
🗄️ 3. Database & API
         Membuat ERD formal
         Menyiapkan REST API untuk mobile app / Flutter
         Menyediakan API khusus untuk dashboard admin
         Backup database otomatis
⚙️ 4. Performance Optimization
         Setup caching (route cache, config cache, query cache)
         Optimasi gambar (WebP, lazy load)
         Mengaktifkan Laravel Optimization (production mode)
         Minify CSS & JS via Vite
📱 5. Peningkatan UI/UX
         Redesign tampilan home agar lebih modern
         Desain ulang layout layanan
         Responsiveness untuk semua ukuran layar
         Mode Gelap / Light Mode
🔒 6. Keamanan
         Validasi upload file yang lebih ketat
         Rate limiting untuk kontak form
         CSRF Protection (default Laravel)
         Setup SSL pada hosting
☁️ 7. Deployment & Infrastruktur
         Deploy ke hosting (VPS / shared hosting)
         Setup domain resmi
         Menggunakan Laravel Scheduler untuk task rutin
         Setup CDN untuk asset
📈 8. Monitoring & Maintenance
         Tambahkan Google Analytics / Matomo
         Log activity admin
         Error tracking menggunakan Sentry atau Bugsnag
         Dokumentasi teknis untuk mahasiswa / developer berikutnya
