# Product Requirements Document: Bengkel Web

## 1. Ringkasan Produk

Bengkel Web adalah aplikasi manajemen operasional bengkel untuk membantu pemilik, admin, mekanik, dan kasir mengelola pelanggan, kendaraan, servis, stok spare part, transaksi, dan laporan harian secara terpusat.

Tujuan utama produk adalah mengurangi pencatatan manual, mempercepat proses penerimaan kendaraan sampai pembayaran, serta memberi pemilik bengkel visibilitas terhadap performa layanan, pendapatan, dan penggunaan spare part.

## 2. Latar Belakang

Operasional bengkel kecil sampai menengah sering bergantung pada buku catatan, spreadsheet, atau komunikasi manual. Cara ini rawan kehilangan data, sulit melacak riwayat servis kendaraan, dan menyulitkan pemilik saat mengecek stok atau pendapatan.

Bengkel Web dirancang sebagai sistem internal yang sederhana, cepat digunakan, dan berfokus pada workflow bengkel sehari-hari.

## 3. Sasaran Produk

- Mencatat data pelanggan dan kendaraan secara rapi.
- Mengelola work order atau transaksi servis dari kendaraan masuk sampai selesai.
- Mengelola jasa servis, spare part, stok, dan harga.
- Membuat invoice atau nota pembayaran.
- Menyediakan laporan operasional dasar untuk pemilik bengkel.
- Membatasi akses fitur berdasarkan peran pengguna.

## 4. Target Pengguna

- Pemilik bengkel: memantau pendapatan, transaksi, stok, dan performa layanan.
- Admin/service advisor: mencatat pelanggan, kendaraan, keluhan, estimasi, dan status pekerjaan.
- Mekanik: melihat daftar pekerjaan dan memperbarui status servis.
- Kasir: memproses pembayaran dan mencetak nota.

## 5. Ruang Lingkup MVP

### 5.1 Autentikasi dan Hak Akses

Fitur:
- Login dan logout.
- Manajemen pengguna oleh admin.
- Role pengguna: owner, admin, mekanik, kasir.
- Pembatasan menu dan aksi berdasarkan role.

Kriteria penerimaan:
- Pengguna tidak bisa mengakses dashboard tanpa login.
- Pengguna hanya dapat melihat menu sesuai role.
- Owner/admin dapat menambah, mengubah, dan menonaktifkan akun pengguna.

### 5.2 Dashboard

Fitur:
- Ringkasan transaksi hari ini.
- Jumlah kendaraan yang sedang dikerjakan.
- Total pendapatan hari ini.
- Stok spare part yang menipis.
- Daftar pekerjaan terbaru.

Kriteria penerimaan:
- Dashboard menampilkan data real time dari transaksi dan work order.
- Stok menipis muncul ketika jumlah stok berada di bawah batas minimum.

### 5.3 Manajemen Pelanggan

Fitur:
- Tambah, lihat, ubah, dan hapus data pelanggan.
- Data minimal: nama, nomor telepon, alamat, catatan.
- Pencarian pelanggan berdasarkan nama atau nomor telepon.

Kriteria penerimaan:
- Nomor telepon pelanggan dapat digunakan untuk pencarian cepat.
- Pelanggan yang memiliki riwayat transaksi tidak boleh dihapus permanen; sistem menonaktifkan data.

### 5.4 Manajemen Kendaraan

Fitur:
- Tambah kendaraan milik pelanggan.
- Data minimal: nomor polisi, merek, tipe, tahun, warna, nomor rangka opsional, nomor mesin opsional.
- Riwayat servis per kendaraan.

Kriteria penerimaan:
- Satu pelanggan dapat memiliki lebih dari satu kendaraan.
- Nomor polisi harus unik untuk kendaraan aktif.
- Riwayat servis kendaraan dapat dilihat dari halaman detail kendaraan.

### 5.5 Manajemen Work Order Servis

Fitur:
- Membuat work order saat kendaraan masuk.
- Mencatat keluhan pelanggan.
- Menambahkan jasa servis dan spare part.
- Menetapkan mekanik.
- Status pekerjaan: draft, menunggu, dikerjakan, selesai, dibayar, batal.
- Estimasi biaya dan total final.

Kriteria penerimaan:
- Work order tidak dapat diproses pembayaran sebelum status selesai.
- Spare part yang dipakai mengurangi stok saat work order diselesaikan atau dibayar, sesuai keputusan implementasi.
- Work order batal tidak mengurangi stok.

### 5.6 Manajemen Jasa Servis

Fitur:
- Tambah, lihat, ubah, dan nonaktifkan jasa servis.
- Data minimal: nama jasa, kategori, harga standar, durasi estimasi opsional.

Kriteria penerimaan:
- Jasa nonaktif tidak muncul saat membuat work order baru.
- Perubahan harga jasa tidak mengubah nilai transaksi lama.

### 5.7 Manajemen Spare Part dan Stok

Fitur:
- Tambah, lihat, ubah, dan nonaktifkan spare part.
- Data minimal: kode barang, nama, kategori, stok, satuan, harga beli, harga jual, stok minimum.
- Penyesuaian stok manual dengan alasan.
- Riwayat mutasi stok.

Kriteria penerimaan:
- Kode barang harus unik.
- Setiap perubahan stok tercatat sebagai mutasi.
- Sistem menolak penggunaan spare part jika stok tidak mencukupi.

### 5.8 Pembayaran dan Invoice

Fitur:
- Menampilkan ringkasan jasa, spare part, diskon, pajak opsional, dan total.
- Metode pembayaran: tunai, transfer, QRIS, lainnya.
- Status pembayaran: belum dibayar, dibayar, batal/refund opsional.
- Cetak atau unduh nota.

Kriteria penerimaan:
- Pembayaran sukses mengubah status work order menjadi dibayar.
- Invoice memiliki nomor unik.
- Total pembayaran harus sesuai total tagihan setelah diskon dan pajak.

### 5.9 Laporan

Fitur:
- Laporan transaksi berdasarkan rentang tanggal.
- Laporan pendapatan jasa dan spare part.
- Laporan stok menipis.
- Laporan pekerjaan berdasarkan status.
- Ekspor laporan ke CSV atau Excel.

Kriteria penerimaan:
- Owner dapat memfilter laporan berdasarkan tanggal.
- Data laporan sesuai dengan transaksi yang sudah dibayar.
- Ekspor menghasilkan file yang dapat dibuka di aplikasi spreadsheet.

## 6. Ruang Lingkup di Luar MVP

- Integrasi WhatsApp otomatis.
- Booking online pelanggan.
- Multi-cabang.
- Akuntansi lengkap.
- Integrasi payment gateway.
- Aplikasi mobile native.
- Loyalty program.

## 7. Alur Pengguna Utama

### 7.1 Kendaraan Masuk Sampai Pembayaran

1. Admin mencari atau membuat data pelanggan.
2. Admin mencari atau membuat data kendaraan.
3. Admin membuat work order dan mencatat keluhan.
4. Admin menambahkan estimasi jasa dan spare part.
5. Mekanik melihat pekerjaan yang ditugaskan.
6. Mekanik/admin memperbarui status menjadi dikerjakan.
7. Admin menambahkan item tambahan jika diperlukan.
8. Setelah pekerjaan selesai, status diubah menjadi selesai.
9. Kasir memproses pembayaran.
10. Sistem membuat invoice dan work order menjadi dibayar.

### 7.2 Penyesuaian Stok

1. Admin membuka halaman spare part.
2. Admin memilih barang yang perlu disesuaikan.
3. Admin memasukkan jumlah perubahan dan alasan.
4. Sistem menyimpan mutasi stok.
5. Stok terbaru tampil pada daftar spare part.

## 8. Kebutuhan Data Utama

- User: nama, email/username, password, role, status.
- Customer: nama, telepon, alamat, catatan, status.
- Vehicle: customer_id, nomor polisi, merek, tipe, tahun, warna, nomor rangka, nomor mesin, status.
- Service: nama, kategori, harga, durasi estimasi, status.
- Part: kode, nama, kategori, stok, satuan, harga beli, harga jual, stok minimum, status.
- StockMovement: part_id, tipe, jumlah, stok sebelum, stok sesudah, alasan, user_id.
- WorkOrder: nomor, customer_id, vehicle_id, mechanic_id, keluhan, status, subtotal, diskon, pajak, total.
- WorkOrderItem: work_order_id, tipe item, item_id, nama, qty, harga, total.
- Payment: invoice_number, work_order_id, metode, jumlah bayar, status, paid_at.

## 9. Kebutuhan Non-Fungsional

- Aplikasi dapat digunakan di desktop dan tablet.
- Halaman utama operasional harus cepat dibuka untuk data harian.
- Validasi input harus jelas dan mudah dipahami.
- Data transaksi lama tidak boleh berubah saat master data harga diubah.
- Aksi penting seperti pembayaran, pembatalan, dan perubahan stok harus tercatat.
- Password disimpan dengan hashing yang aman.
- Sistem menyediakan backup database rutin sebagai rekomendasi operasional.

## 10. Metrik Keberhasilan

- Admin dapat membuat work order baru dalam waktu kurang dari 2 menit.
- Kasir dapat menyelesaikan pembayaran dalam waktu kurang dari 1 menit.
- Pemilik dapat melihat total pendapatan harian dari dashboard tanpa menghitung manual.
- Seluruh transaksi servis memiliki riwayat pelanggan dan kendaraan yang dapat ditelusuri.
- Pengurangan stok karena penggunaan spare part tercatat otomatis.

## 11. Risiko dan Mitigasi

- Risiko: alur kerja bengkel berbeda-beda.
  Mitigasi: status work order dibuat sederhana dan dapat dikembangkan.

- Risiko: data stok awal tidak akurat.
  Mitigasi: sediakan fitur penyesuaian stok dengan riwayat mutasi.

- Risiko: pengguna belum terbiasa dengan sistem digital.
  Mitigasi: prioritaskan UI operasional yang ringkas, pencarian cepat, dan form yang tidak berlebihan.

- Risiko: perubahan harga master data memengaruhi transaksi lama.
  Mitigasi: simpan snapshot nama dan harga item pada work order.

## 12. Prioritas Implementasi

1. Autentikasi dan role.
2. Master pelanggan dan kendaraan.
3. Master jasa dan spare part.
4. Work order servis.
5. Pembayaran dan invoice.
6. Dashboard.
7. Laporan.
8. Ekspor data.

## 13. Pertanyaan Terbuka

- Apakah bengkel melayani motor, mobil, atau keduanya?
- Apakah stok spare part dikurangi saat work order selesai atau saat pembayaran?
- Apakah invoice perlu format cetak thermal printer?
- Apakah sistem perlu mendukung pajak dan diskon sejak MVP?
- Apakah perlu nomor antrean atau booking servis?
