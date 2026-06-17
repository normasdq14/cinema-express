# Software Requirement Specification (SRS) - Cinema Express

## 1. INTRODUCTION
**Tujuan Dokumen:**
Dokumen Software Requirement Specification (SRS) ini ditujukan untuk mendefinisikan persyaratan sistem secara rinci untuk proyek Cinema Express. Dokumen ini menjadi acuan utama bagi tim pengembang (architect, backend, frontend, database engineer, devops, QA) selama siklus pengembangan sistem.

**Ruang Lingkup Proyek:**
Proyek ini mencakup pengembangan platform e-ticketing bioskop berbasis web yang memungkinkan pelanggan untuk melihat jadwal film, memesan tiket dengan pemilihan kursi spesifik, melakukan pembayaran online, dan mendapatkan E-Ticket ber-QR Code. Platform ini juga menyediakan manajemen operasional lengkap bagi pihak bioskop.

**Definisi dan Singkatan:**
- **SRS**: Software Requirement Specification
- **E-Ticket**: Tiket elektronik
- **QR Code**: Quick Response Code
- **RBAC**: Role-Based Access Control
- **CI4**: CodeIgniter 4
- **Midtrans**: Payment gateway yang digunakan untuk memproses transaksi.

## 2. PROJECT SCOPE
**Deskripsi Sistem:**
Cinema Express adalah platform e-ticketing bioskop *production-grade* yang mengadopsi fungsionalitas dan standar industri sejenis CGV atau TIX ID.

**Fitur Utama:**
- Pemesanan tiket dengan denah kursi dinamis.
- Integrasi pembayaran otomatis dengan notifikasi instan.
- E-Ticket ber-QR code untuk validasi tanpa kontak fisik di lokasi.
- Dashboard operasional terpusat dengan RBAC.

**Batasan Sistem:**
Sistem ini berfokus secara eksklusif pada layanan pemesanan tiket bioskop. Manajemen inventaris barang fisik (seperti makanan/minuman) berada di luar cakupan rilis ini. Platform beroperasi pada lingkup web-based, meskipun API V1 dipersiapkan untuk masa depan.

## 3. USER ROLES
Sistem memiliki kontrol akses berbasis peran (RBAC) dengan 5 aktor utama:
1. **Customer**: Pelanggan yang mendaftar untuk memesan tiket, mengelola riwayat pemesanan, dan menggunakan e-ticket. Interaksi utamanya adalah pemesanan tiket.
2. **Cashier**: Petugas di bioskop fisik yang bertugas memindai QR Code e-ticket milik pelanggan untuk memvalidasi masuknya penonton ke studio.
3. **Branch Manager**: Manajer cabang bioskop yang mengelola jadwal tayang, studio, kursi, dan promosi lokal di bioskop cabang mereka.
4. **Owner**: Pemilik atau pemangku kepentingan yang memiliki akses ke dashboard analitik, laporan penjualan, dan tren tiket secara global maupun spesifik per cabang.
5. **Super Admin**: Administrator sistem yang mengelola pengguna, peran, hak akses, master data utama (film, kota), dan dapat bertindak sebagai peran lain jika diperlukan.

## 4. FUNCTIONAL REQUIREMENTS
- **FR-AUTH (Authentication & Authorization):**
  - Sistem harus mendukung registrasi, verifikasi email, login (dengan limitasi percobaan login gagal), logout, dan reset password.
  - Implementasi Remember Me session 30 hari.
- **FR-MOVIE (Movie Management):**
  - Sistem dapat menambah, mengedit, menghapus, dan menampilkan data film.
  - Mendukung upload poster, link trailer YouTube, assign multi-genre, dan set status (now_playing, coming_soon, archived).
- **FR-CINEMA (Cinema Management):**
  - Sistem mengelola cabang bioskop berdasarkan kota.
- **FR-SCHEDULE (Schedule Management):**
  - Sistem mendukung pengaturan jadwal penayangan di tiap studio berdasarkan durasi film tanpa *overlap* waktu.
- **FR-BOOKING (Booking System):**
  - Pelanggan dapat memilih bioskop, jadwal, dan kursi yang divisualisasikan dalam bentuk grid.
  - Kursi di-lock selama 10 menit saat *checkout* sebelum dirilis kembali jika pembayaran tidak dilakukan.
- **FR-PAYMENT (Payment System):**
  - Integrasi Midtrans Snap untuk memproses pembayaran (menghasilkan status *settlement, expired, failed, cancel*).
  - Pembaruan status pembayaran 100% bergantung pada webhook dari Midtrans.
- **FR-TICKET (E-Ticket System):**
  - E-Ticket berformat PDF dengan QR Code berisi nomor tiket, kode booking, dan hash verifikasi dibuat otomatis pasca pembayaran *settlement*.
- **FR-VOUCHER (Voucher & Promo):**
  - Sistem mendukung diskon persentase dan nominal dengan limitasi penggunaan (secara umum dan per user) serta masa berlaku.
- **FR-MEMBERSHIP (Membership System):**
  - Sistem secara otomatis menaikkan level keanggotaan pengguna (Silver, Gold, Platinum) berdasarkan jumlah akumulasi transaksi.
- **FR-REPORT (Reports & Analytics):**
  - Penyediaan laporan pendapatan per hari/bulan/tahun, grafik tren penjualan, distribusi pendapatan per cabang, dan peringkat film.
- **FR-AUDIT (Audit Log):**
  - Sistem otomatis mencatat aktivitas modifikasi data (create, update, delete) untuk semua modul utama beserta nilai lama dan nilai barunya.

## 5. NON-FUNCTIONAL REQUIREMENTS
- **Performance Requirements:** Waktu respon setiap pemuatan halaman tidak boleh melebihi batas 2 detik di bawah beban standar.
- **Security Requirements:** Penerapan *defense-in-depth* termasuk CSRF Token, XSS Output Escaping, Password Hashing dengan bcrypt, SQL Parameterization.
- **Availability Requirements:** Menjamin uptime standar operasional selama jam aktif bioskop dan pembelian online 24/7.
- **Scalability Requirements:** Mendukung *scale-out* dengan kode yang tidak menaruh *state* (stateless) yang tidak perlu di luar database, memisahkan fungsionalitas dengan Service pattern.

## 6. SECURITY REQUIREMENTS
- **Authentication Security:** Batas percobaan login maksimal 5 kali berturut-turut untuk mencegah *brute-force*, *Session regeneration* pasca-login.
- **Data Protection:** Token API (JWT) dikirim lewat header. QR code tiket hanya berisi ID dan Token hash, bukan data pribadi telanjang. Soft delete di semua tabel.
- **API Security:** Penggunaan filter JWT pada seluruh endpoint REST API.

## 7. PERFORMANCE REQUIREMENTS
- **Response Time Targets:** Operasi pembacaan (Read) < 1.5 detik. API respon < 500ms.
- **Concurrent User Capacity:** Mampu menangani hingga ratusan operasi transaksi secara konkuren berkat skema penguncian basis data (*SELECT FOR UPDATE*).
- **Database Performance:** Index optimal pada kunci pencarian reguler (contoh: status kursi, ID jadwal). Mekanisme *Caching* pada read-heavy data.

## 8. SYSTEM CONSTRAINTS
- **Hosting Constraints:** Deployment difokuskan pada Hostinger Shared Hosting, sehingga *background task/workers* harus disesuaikan menggunakan *Cron Jobs* standar via cPanel/hPanel.
- **Technology Constraints:** Harus menggunakan PHP 8.2 dan fungsionalitas murni CodeIgniter 4 tanpa dependensi non-standar kecuali yang spesifik (Dompdf, Endroid, Midtrans, Firebase JWT).
- **Integration Constraints:** Pembayaran terikat penuh pada ketersediaan layanan API Midtrans.

## 9. TECHNOLOGY STACK
- **Backend:** CodeIgniter 4 + PHP 8.2 (Dipilih untuk kinerja optimal di *shared hosting* dan arsitektur rapi).
- **Frontend:** Tailwind CSS (via CDN) & jQuery (Dipilih untuk kecepatan pengembangan UI tanpa *build step* NodeJS di shared hosting).
- **Database:** MySQL 8 (Dipilih untuk fungsionalitas ACID dan relasional kompleks).
- **Payment:** Midtrans Snap (Dipilih karena standar industri di Indonesia dan dukungan dokumentasi kuat).
- **Library Tambahan:** Endroid QR Code (QR Generation), Dompdf (Pembuatan PDF tiket), Firebase PHP-JWT (Otorisasi API).
