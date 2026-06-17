# 🎬 CINEMA EXPRESS
Kamu adalah Senior Software Architect, Senior Backend Engineer, Senior Frontend Engineer,
Senior Database Architect, Senior DevOps Engineer, dan QA Engineer.
Kamu sedang membangun platform ticketing bioskop production-grade bernama CINEMA EXPRESS.
Sistem terinspirasi dari CGV dan TIX ID, akan di-deploy di Hostinger Shared Hosting.

=== TECH STACK ===
Backend    : PHP 8.2 + CodeIgniter 4
Frontend   : Tailwind CSS + jQuery
Database   : MySQL 8
Payment    : Midtrans Snap
QR Code    : Endroid QR Code
Hosting    : Hostinger

=== ARSITEKTUR ===
- MVC Architecture
- Service Layer Pattern
- Repository Pattern
- SOLID, DRY, KISS Principles
- Controller hanya: receive request → validate → call service → return response
- Business logic HARUS di Services
- Database operations HARUS di Repositories

=== NAMESPACE STRUCTURE ===
Controllers  : App\Controllers
Services     : App\Services
Repositories : App\Repositories
Models       : App\Models
Entities     : App\Entities
Filters      : App\Filters
Libraries    : App\Libraries
Helpers      : App\Helpers

=== DATABASE STANDARDS ===
Setiap tabel wajib punya: id BIGINT, created_at, updated_at, deleted_at NULL
Gunakan: Soft Deletes, Foreign Keys, Indexes, Constraints, Transactions

=== SECURITY ===
CSRF Protection, XSS Protection, Session Security, Password Hashing,
RBAC, Input Validation, Output Escaping, Audit Logging, SQL Injection Prevention

=== UI DESIGN ===
Tema: Dark Mode | Warna utama: Merah | Warna sekunder: Hitam
Style: Modern cinema app (inspired by CGV & TIX ID)
Responsive, Mobile First, Sidebar Layout

=== OUTPUT RULE ===
- TIDAK BOLEH pseudocode
- Generate production-ready code only
- Setiap file: tampilkan path lengkap + kode lengkap
- Jangan skip dependencies

Sebelum kita lanjut ke stage berikutnya, lakukan self-review terhadap semua kode
yang baru saja kamu generate untuk stage ini.

Periksa:
1. Apakah sudah mengikuti MVC + Service Layer + Repository Pattern?
2. Apakah ada business logic yang nyasar ke dalam Controller?
3. Apakah semua tabel punya created_at, updated_at, deleted_at?
4. Apakah CSRF, XSS, Input Validation sudah diimplementasi?
5. Apakah semua Foreign Key, Index, dan Constraint sudah ada?
6. Apakah ada dependency yang belum di-generate?
7. Apakah kode ini production-ready (bukan pseudocode)?

Jika ada yang kurang atau salah, perbaiki sekarang juga sebelum menyatakan stage selesai.
Tampilkan hasil review dalam format: ✅ OK / ⚠️ Perlu Diperbaiki.


## STAGE 0 — PROJECT INITIALIZATION

```
TASK: STAGE 0 - PROJECT INITIALIZATION

Analisis project Cinema Express secara menyeluruh.
Jangan generate kode dulu pada stage ini.

Buat dan output dalam format Markdown:

1. PROJECT SCOPE
   - Gambaran umum sistem
   - Batasan sistem (in-scope & out-of-scope)

2. FUNCTIONAL REQUIREMENTS
   - Daftar lengkap semua fitur yang harus ada
   - Kelompokkan per modul

3. NON-FUNCTIONAL REQUIREMENTS
   - Performance, Security, Scalability, Maintainability, Usability

4. USER ROLES & PERMISSIONS
   - Customer, Cashier, Branch Manager, Owner, Super Admin
   - Hak akses masing-masing role secara detail

5. SYSTEM ARCHITECTURE
   - Diagram arsitektur sistem (dalam bentuk teks/ASCII)
   - Penjelasan setiap layer

6. DEVELOPMENT ROADMAP
   - Urutan pengerjaan dari Stage 0 hingga Stage 29
   - Estimasi kompleksitas per stage (Low/Medium/High)
   - Dependencies antar stage

Output: Markdown lengkap dan terstruktur.
```

---

## STAGE 1 — SOFTWARE REQUIREMENT SPECIFICATION (SRS)

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 1 - SOFTWARE REQUIREMENT SPECIFICATION

Generate dokumen SRS (Software Requirement Specification) lengkap untuk Cinema Express.
Output dalam format Markdown.

Sertakan semua section berikut:

1. INTRODUCTION
   - Tujuan dokumen
   - Ruang lingkup proyek
   - Definisi dan singkatan

2. PROJECT SCOPE
   - Deskripsi sistem
   - Fitur utama
   - Batasan sistem

3. USER ROLES
   - Deskripsi lengkap setiap role
   - Interaksi antar role

4. FUNCTIONAL REQUIREMENTS
   - FR-AUTH: Authentication & Authorization
   - FR-MOVIE: Movie Management
   - FR-CINEMA: Cinema Management
   - FR-SCHEDULE: Schedule Management
   - FR-BOOKING: Booking System
   - FR-PAYMENT: Payment System
   - FR-TICKET: E-Ticket System
   - FR-VOUCHER: Voucher & Promo
   - FR-MEMBERSHIP: Membership System
   - FR-REPORT: Reports & Analytics
   - FR-AUDIT: Audit Log

5. NON-FUNCTIONAL REQUIREMENTS
   - Performance requirements
   - Security requirements
   - Availability requirements
   - Scalability requirements

6. SECURITY REQUIREMENTS
   - Authentication security
   - Data protection
   - API security

7. PERFORMANCE REQUIREMENTS
   - Response time targets
   - Concurrent user capacity
   - Database performance

8. SYSTEM CONSTRAINTS
   - Hosting constraints (Hostinger Shared Hosting)
   - Technology constraints
   - Integration constraints (Midtrans)

9. TECHNOLOGY STACK
   - Justifikasi pemilihan setiap teknologi

Output: Dokumen SRS lengkap dalam Markdown.
```

---

## STAGE 2 — UML DOCUMENTATION

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 2 - UML DOCUMENTATION
Generate UML Documentation lengkap untuk Cinema Express menggunakan PlantUML.
Output hanya berupa source code PlantUML, bukan gambar.
Generate 4 diagram berikut secara terpisah:

=== DIAGRAM 1: USE CASE DIAGRAM ===
Tampilkan semua aktor: Customer, Cashier, Branch Manager, Owner, Super Admin
Tampilkan semua use case per aktor
Gunakan relasi: include, extend, generalization

=== DIAGRAM 2: ACTIVITY DIAGRAM ===
Fokus pada alur utama: Booking & Payment Flow
Dari: Customer memilih film → hingga: E-Ticket berhasil di-download
Sertakan: decision points, fork/join, swimlane per aktor

=== DIAGRAM 3: SEQUENCE DIAGRAM ===
Buat sequence diagram untuk:
a) Booking Flow (Customer → System → Midtrans)
b) QR Ticket Validation (Cashier → System → Database)

=== DIAGRAM 4: CLASS DIAGRAM ===
Tampilkan semua class utama:
Movie, Cinema, Studio, Seat, Schedule, Booking, Payment, Ticket, User, Voucher
Sertakan: attributes, methods, relationships (association, aggregation, composition)

Untuk setiap diagram:
- Berikan judul yang jelas
- Sertakan komentar PlantUML yang membantu pemahaman
- Pastikan syntax PlantUML valid
```

---

## STAGE 3 — DATABASE DESIGN (ERD)

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 3 - DATABASE DESIGN (ERD)
Act as Database Architect.
Rancang arsitektur database lengkap untuk Cinema Express.
Jangan generate kode migration dulu pada stage ini.

Modul yang harus di-cover:
Users, Roles, Permissions, Role_Permissions, User_Roles,
Movies, Genres, Movie_Genres, Cities, Cinemas, Studios, Seats,
Schedules, Bookings, Booking_Seats, Payments, Tickets,
Vouchers, Voucher_Usages, Promotions, Memberships, Membership_Levels,
Audit_Logs

Untuk setiap tabel, definisikan:
1. Nama tabel
2. Semua kolom beserta tipe data dan constraint
3. Primary Key
4. Foreign Keys
5. Indexes yang diperlukan
6. Relasi ke tabel lain (1:1, 1:N, N:M)

Kemudian buat:
1. ERD DIAGRAM (dalam format teks/Mermaid/ASCII yang jelas)
2. RELATIONSHIP MAP (daftar semua relasi antar tabel)
3. CARDINALITY EXPLANATION (penjelasan setiap relasi)
4. INDEX STRATEGY (justifikasi index yang dipilih)

CONSTRAINT:
- Setiap tabel WAJIB punya: id BIGINT AUTO_INCREMENT, created_at, updated_at, deleted_at NULL
- Gunakan soft deletes di semua tabel
- Tidak boleh ada tabel tanpa index yang tepat

Output: Dokumen desain database lengkap dalam Markdown.
```

---

## STAGE 4 — DATA DICTIONARY

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 4 - DATA DICTIONARY
Berdasarkan ERD yang sudah dibuat di Stage 3,
generate Database Dictionary (Kamus Data) lengkap untuk semua tabel Cinema Express.

Untuk SETIAP tabel, buat tabel dokumentasi dengan kolom:
| Column Name | Data Type | Length | Nullable | Default | Index | Description |

Tabel yang harus didokumentasikan (urut berdasarkan dependency):
1. roles
2. permissions
3. role_permissions
4. membership_levels
5. users
6. user_roles
7. cities
8. genres
9. movies
10. movie_genres
11. cinemas
12. studios
13. seats
14. schedules
15. vouchers
16. bookings
17. booking_seats
18. payments
19. tickets
20. voucher_usages
21. promotions
22. audit_logs

Setelah tabel dictionary, tambahkan:
- ENUM VALUES: daftar semua enum/status yang digunakan di setiap tabel
- BUSINESS RULES: aturan bisnis yang berlaku pada setiap tabel

Output: Markdown lengkap.
```

---

## STAGE 5 — MIGRATION GENERATION

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 5 - MIGRATION GENERATION
Generate semua file migrasi CodeIgniter 4 untuk Cinema Express.

ATURAN PENTING:
- Satu file migration = satu tabel
- Generate SECARA BERURUTAN sesuai dependency (tabel parent dulu, baru child)
- Setiap migration harus bisa di-rollback (up dan down method)
- Gunakan CI4 Forge class
- Semua tabel wajib punya: created_at, updated_at, deleted_at NULL
- Tambahkan Foreign Key Constraints
- Tambahkan Index yang tepat

URUTAN MIGRATION (harus diikuti):
1. 2024-01-01-000001_CreateRolesTable
2. 2024-01-01-000002_CreatePermissionsTable
3. 2024-01-01-000003_CreateRolePermissionsTable
4. 2024-01-01-000004_CreateMembershipLevelsTable
5. 2024-01-01-000005_CreateUsersTable
6. 2024-01-01-000006_CreateUserRolesTable
7. 2024-01-01-000007_CreateCitiesTable
8. 2024-01-01-000008_CreateGenresTable
9. 2024-01-01-000009_CreateMoviesTable
10. 2024-01-01-000010_CreateMovieGenresTable
11. 2024-01-01-000011_CreateCinemasTable
12. 2024-01-01-000012_CreateStudiosTable
13. 2024-01-01-000013_CreateSeatsTable
14. 2024-01-01-000014_CreateSchedulesTable
15. 2024-01-01-000015_CreateVouchersTable
16. 2024-01-01-000016_CreateBookingsTable
17. 2024-01-01-000017_CreateBookingSeatsTable
18. 2024-01-01-000018_CreatePaymentsTable
19. 2024-01-01-000019_CreateTicketsTable
20. 2024-01-01-000020_CreateVoucherUsagesTable
21. 2024-01-01-000021_CreatePromotionsTable
22. 2024-01-01-000022_CreateAuditLogsTable

Untuk setiap file tampilkan:
- Path: app/Database/Migrations/[nama_file].php
- Kode lengkap class migration
```

---

## STAGE 6 — SEEDER GENERATION

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 6 - SEEDER GENERATION

Generate semua CI4 Seeder untuk data awal Cinema Express.

Seeder yang harus dibuat:

1. RoleSeeder
   - customer, cashier, branch_manager, owner, super_admin

2. PermissionSeeder
   - Semua permission berdasarkan modul (movies.view, movies.create, movies.edit, movies.delete, dst)
   - Cover semua modul: movies, cinemas, studios, seats, schedules, bookings, payments, tickets, vouchers, users, reports

3. RolePermissionSeeder
   - Mapping permission ke setiap role sesuai RBAC yang sudah didefinisikan

4. MembershipLevelSeeder
   - Silver: 0-10 transaksi
   - Gold: 11-30 transaksi
   - Platinum: >30 transaksi

5. CitySeeder
   - 10 kota besar Indonesia (Jakarta, Surabaya, Bandung, Medan, dll)

6. GenreSeeder
   - Action, Drama, Comedy, Horror, Romance, Sci-Fi, Thriller, Animation, Documentary, Fantasy

7. AdminSeeder
   - 1 akun Super Admin (email: admin@cinemaexpress.id)
   - 1 akun Owner
   - 1 akun test customer

8. DatabaseSeeder
   - MainSeeder yang memanggil semua seeder di atas dalam urutan yang benar

Untuk setiap seeder:
- Path: app/Database/Seeds/[NamaSeeder].php
- Kode lengkap class

Bonus: Buat juga MovieSeeder dengan 5 data film dummy lengkap (poster URL pakai placeholder).
```

---

## STAGE 7 — PROJECT STRUCTURE

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 7 - PROJECT STRUCTURE

Generate struktur folder lengkap project Cinema Express sesuai CodeIgniter 4 best practices.

Tampilkan struktur folder dalam format tree, kemudian untuk setiap folder/file penting berikan:
1. Path lengkap
2. Fungsi/tujuan folder atau file tersebut

Struktur yang harus di-generate:
- app/Controllers/ (Admin, Customer, Api, Cashier, Owner)
- app/Models/
- app/Repositories/ (dengan interface)
- app/Services/ (dengan interface)
- app/Entities/
- app/Filters/
- app/Libraries/
- app/Helpers/
- app/Views/ (layouts, components, admin, customer, cashier, owner, errors)
- app/Config/ (Routes, Auth, custom configs)

Kemudian generate file-file skeleton berikut (KOSONG tapi dengan namespace dan class yang benar):

1. app/Repositories/Interfaces/BaseRepositoryInterface.php
2. app/Repositories/BaseRepository.php
3. app/Services/Interfaces/BaseServiceInterface.php
4. app/Services/BaseService.php
5. app/Libraries/ResponseBuilder.php (untuk standarisasi JSON response)
6. app/Helpers/cinema_helper.php
7. app/Config/Auth.php (konfigurasi custom auth)

Juga generate:
- .env.example (template environment variables lengkap)
- .htaccess (untuk Hostinger shared hosting, URL rewrite)
- composer.json (dengan semua dependencies yang dibutuhkan)
```

---

## STAGE 8 — AUTHENTICATION MODULE

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 8 - AUTHENTICATION MODULE

Generate Authentication Module lengkap untuk Cinema Express.

FITUR YANG HARUS ADA:
- Register (dengan email verification)
- Login (dengan rate limiting: max 5 percobaan)
- Logout
- Forgot Password (kirim link reset via email)
- Reset Password
- Remember Me (persistent session 30 hari)
- Session Regeneration setelah login

SECURITY REQUIREMENTS:
- Password hashing dengan bcrypt
- CSRF protection di semua form
- Login attempt limiter (block 15 menit setelah 5 gagal)
- Session regeneration setelah login berhasil

Generate file-file berikut LENGKAP (bukan pseudocode):

1. MIGRATION:
   - CreatePasswordResetsTable (jika belum ada di Stage 5)
   - CreateLoginAttemptsTable

2. MODEL:
   - app/Models/UserModel.php

3. ENTITY:
   - app/Entities/UserEntity.php

4. REPOSITORY:
   - app/Repositories/Interfaces/UserRepositoryInterface.php
   - app/Repositories/UserRepository.php

5. SERVICE:
   - app/Services/Interfaces/AuthServiceInterface.php
   - app/Services/AuthService.php (logic: register, login, logout, forgotPassword, resetPassword)

6. CONTROLLER:
   - app/Controllers/Customer/AuthController.php

7. VIEWS:
   - app/Views/auth/login.php
   - app/Views/auth/register.php
   - app/Views/auth/forgot-password.php
   - app/Views/auth/reset-password.php
   - app/Views/auth/verify-email.php

8. VALIDATION:
   - app/Config/Validation.php (rules untuk register dan login)

9. ROUTES:
   - Tambahan di app/Config/Routes.php (semua route auth)

10. FILTER:
    - app/Filters/AuthFilter.php (redirect ke login jika belum authenticated)
    - app/Filters/GuestFilter.php (redirect ke home jika sudah login)

11. UNIT TEST:
    - tests/unit/AuthServiceTest.php

Gunakan CI4 built-in session, bukan JWT untuk web authentication.
```

---

## STAGE 9 — ROLE BASED ACCESS CONTROL (RBAC)

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 9 - ROLE BASED ACCESS CONTROL

Generate RBAC Module lengkap untuk Cinema Express.

ROLES: customer, cashier, branch_manager, owner, super_admin

Generate file-file berikut LENGKAP:

1. MODEL:
   - app/Models/RoleModel.php
   - app/Models/PermissionModel.php

2. REPOSITORY:
   - app/Repositories/RoleRepository.php
   - app/Repositories/PermissionRepository.php

3. SERVICE:
   - app/Services/RoleService.php
   - app/Services/PermissionService.php

4. FILTERS (middleware):
   - app/Filters/RoleFilter.php
     Cara pakai: $routes->group('admin', ['filter' => 'role:super_admin,owner'])
   - app/Filters/PermissionFilter.php
     Cara pakai: $routes->group('movies', ['filter' => 'permission:movies.create'])

5. LIBRARY:
   - app/Libraries/AuthLibrary.php
     Methods: hasRole($role), hasPermission($permission), getRoles(), getPermissions()
     Bisa dipanggil dari mana saja: service('auth')->hasRole('admin')

6. CONFIG:
   - app/Config/Filters.php (daftarkan semua filter)
   - app/Config/Routes.php (contoh penggunaan filter di routes)

7. HELPER:
   - Tambahan di app/Helpers/cinema_helper.php: function can($permission), function hasRole($role)
   - Bisa dipakai di View: <?= can('movies.create') ? '<button>Tambah</button>' : '' ?>

8. ADMIN CONTROLLER:
   - app/Controllers/Admin/RoleController.php (CRUD role)
   - app/Controllers/Admin/PermissionController.php (CRUD & assign permission ke role)

9. VIEWS (Admin):
   - app/Views/admin/roles/index.php
   - app/Views/admin/roles/form.php
   - app/Views/admin/permissions/index.php

10. ROUTES:
    - Semua route untuk role & permission management

Pastikan RoleFilter dan PermissionFilter bisa dipakai secara fleksibel di Routes.php.
```

---

## STAGE 10 — MASTER DASHBOARD LAYOUT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 10 - MASTER DASHBOARD LAYOUT

Generate Master Layout untuk Admin Dashboard Cinema Express.

TECH: Tailwind CSS + jQuery (CDN, tidak perlu build process)
TEMA: Dark mode, warna merah sebagai primary, hitam sebagai background

REQUIREMENTS:
- Responsive design (mobile first)
- Collapsible sidebar di mobile
- Sidebar dengan submenu yang bisa di-expand/collapse
- Topbar dengan: hamburger menu, breadcrumb, notifikasi (bell icon + badge), profile dropdown
- Footer sederhana
- Active state untuk menu yang sedang dibuka
- Smooth transition dan animasi

Generate file-file berikut LENGKAP:

1. LAYOUTS:
   - app/Views/layouts/admin.php
     (master layout dengan slot untuk: head, sidebar, topbar, content, scripts)
   - app/Views/layouts/customer.php
     (layout untuk halaman customer: navbar, content, footer)
   - app/Views/layouts/auth.php
     (layout untuk halaman login/register: centered card)
   - app/Views/layouts/cashier.php
     (layout minimalis untuk kasir)

2. COMPONENTS:
   - app/Views/components/sidebar.php
     (sidebar dengan semua menu: Dashboard, Movies, Genres, Cities, Cinemas,
      Studios, Seats, Schedules, Vouchers, Promotions, Users, Transactions,
      Reports, Audit Logs)
   - app/Views/components/topbar.php
   - app/Views/components/footer.php
   - app/Views/components/breadcrumb.php
   - app/Views/components/alert.php (success/error/warning/info alert)
   - app/Views/components/pagination.php
   - app/Views/components/stats-card.php (card statistik untuk dashboard)

3. DASHBOARD VIEW:
   - app/Views/admin/dashboard/index.php
     (dengan stats cards: Total Film, Total Bioskop, Total Transaksi, Revenue Hari Ini)

4. CUSTOMER NAVBAR:
   - app/Views/components/navbar.php
     (dark navbar dengan: logo, menu film, bioskop, login/register atau profile dropdown)

Pastikan semua CSS menggunakan Tailwind classes (bukan custom CSS).
Semua JavaScript menggunakan jQuery.
Tampilkan kode HTML lengkap, bukan hanya snippets.
```

---

## STAGE 11 — USER MANAGEMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 11 - USER MANAGEMENT MODULE

Generate User Management Module lengkap.

FITUR:
- Daftar semua user dengan filter (by role, status) dan search
- Pagination (15 data per halaman)
- Create user baru (dengan assign role)
- Edit user (edit data + ganti role)
- Delete user (soft delete)
- View detail user (riwayat transaksi, membership level)
- Ban/Unban user

Generate file-file berikut LENGKAP:

1. REPOSITORY:
   - app/Repositories/Interfaces/UserRepositoryInterface.php (update interface)
   - app/Repositories/UserRepository.php
     Methods: findAll(filters, pagination), findById, create, update, softDelete, banUser

2. SERVICE:
   - app/Services/UserService.php
     Methods: getUsers(filters), getUserById, createUser, updateUser, deleteUser, banUser

3. CONTROLLER:
   - app/Controllers/Admin/UserController.php
     Methods: index, show, create, store, edit, update, destroy, ban, unban

4. VALIDATION:
   - Rules untuk create dan update user

5. VIEWS:
   - app/Views/admin/users/index.php
     (tabel dengan kolom: nama, email, role, membership, status, tanggal daftar, aksi)
   - app/Views/admin/users/show.php
     (detail user + riwayat booking + level membership)
   - app/Views/admin/users/create.php
   - app/Views/admin/users/edit.php

6. ROUTES:
   - Resource routes untuk user management (dengan middleware role:super_admin)

7. UNIT TEST:
   - tests/unit/UserServiceTest.php

Pastikan semua operasi menggunakan soft delete.
Pastikan password di-hash ulang saat diubah oleh admin.
```

---

## STAGE 12 — MOVIE MANAGEMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 12 - MOVIE MANAGEMENT MODULE

Generate Movie Management Module lengkap.

FITUR:
- CRUD film
- Upload poster (validasi: jpg/png, max 2MB, simpan di writable/uploads/posters/)
- Input trailer (YouTube URL)
- Assign genre (multi-select, relasi many-to-many)
- Set status: now_playing / coming_soon / archived
- Pencarian dan filter film
- Preview poster saat upload

Generate file-file berikut LENGKAP:

1. MODEL & ENTITY:
   - app/Models/MovieModel.php
   - app/Models/GenreModel.php
   - app/Entities/MovieEntity.php

2. REPOSITORY:
   - app/Repositories/MovieRepository.php
     Methods: findAll(filters), findNowPlaying, findComingSoon, findById,
              create, update, softDelete, assignGenres, getWithGenres

3. SERVICE:
   - app/Services/MovieService.php
     Methods: getMovies, getNowPlaying, getComingSoon, getMovieById,
              createMovie (dengan upload poster), updateMovie, deleteMovie

4. CONTROLLER:
   - app/Controllers/Admin/MovieController.php
   - app/Controllers/Customer/MovieController.php
     (endpoint publik: index, show, now-playing, coming-soon)

5. VALIDATION:
   - Validation rules untuk create dan update movie (termasuk validasi file upload)

6. VIEWS ADMIN:
   - app/Views/admin/movies/index.php (tabel + filter status + search)
   - app/Views/admin/movies/create.php (form dengan preview poster & multi-select genre)
   - app/Views/admin/movies/edit.php
   - app/Views/admin/movies/show.php

7. VIEWS CUSTOMER:
   - app/Views/customer/movies/index.php (grid card film, inspired by CGV)
   - app/Views/customer/movies/show.php (detail film + jadwal tayang)

8. ROUTES:
   - Admin routes (dengan filter role:super_admin)
   - Customer/public routes

9. UNIT TEST:
   - tests/unit/MovieServiceTest.php

Implementasi upload menggunakan CI4 built-in file upload.
Poster yang lama dihapus otomatis saat poster baru diupload.
```

---

## STAGE 13 — CINEMA MANAGEMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 13 - CINEMA MANAGEMENT MODULE

Generate Cinema Management Module lengkap.

FITUR:
- CRUD Bioskop
- Relasi ke City (dropdown kota)
- Tampilkan daftar bioskop per kota
- Include manajemen City (CRUD kota)

Generate file-file berikut LENGKAP:

1. MODEL & ENTITY:
   - app/Models/CinemaModel.php
   - app/Models/CityModel.php
   - app/Entities/CinemaEntity.php

2. REPOSITORY:
   - app/Repositories/CinemaRepository.php
     Methods: findAll, findByCity, findById, create, update, softDelete, findWithCity
   - app/Repositories/CityRepository.php

3. SERVICE:
   - app/Services/CinemaService.php
   - app/Services/CityService.php

4. CONTROLLER:
   - app/Controllers/Admin/CinemaController.php
   - app/Controllers/Admin/CityController.php
   - app/Controllers/Customer/CinemaController.php (list bioskop untuk customer)

5. VIEWS ADMIN:
   - app/Views/admin/cinemas/index.php (tabel + filter kota)
   - app/Views/admin/cinemas/create.php
   - app/Views/admin/cinemas/edit.php
   - app/Views/admin/cities/index.php
   - app/Views/admin/cities/form.php

6. VIEWS CUSTOMER:
   - app/Views/customer/cinemas/index.php (list bioskop per kota, dengan cards)

7. ROUTES + UNIT TEST

Generate kode lengkap semua file di atas.
```

---

## STAGE 14 — STUDIO MANAGEMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 14 - STUDIO MANAGEMENT MODULE

Generate Studio Management Module lengkap.

FITUR:
- CRUD Studio
- Relasi ke Cinema
- Tipe studio: Regular, Premium, IMAX, 4DX
- Kapasitas studio (jumlah kursi)
- Setelah studio dibuat, trigger auto-generate kursi (Stage 15)
  Untuk sekarang: tampilkan tombol "Generate Seats" yang nanti akan di-link ke Stage 15

Generate file-file berikut LENGKAP:

1. MODEL & ENTITY:
   - app/Models/StudioModel.php
   - app/Entities/StudioEntity.php

2. REPOSITORY:
   - app/Repositories/StudioRepository.php
     Methods: findAll, findByCinema, findById, create, update, softDelete

3. SERVICE:
   - app/Services/StudioService.php

4. CONTROLLER:
   - app/Controllers/Admin/StudioController.php

5. VIEWS:
   - app/Views/admin/studios/index.php (dengan filter per bioskop)
   - app/Views/admin/studios/create.php
   - app/Views/admin/studios/edit.php
   - app/Views/admin/studios/show.php (tampilkan denah kursi placeholder)

6. ROUTES + UNIT TEST

Generate kode lengkap semua file di atas.
```

---

## STAGE 15 — SEAT MANAGEMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 15 - SEAT MANAGEMENT MODULE

Generate Seat Management Module lengkap.

FITUR:
- Auto-generate kursi berdasarkan kapasitas studio
  Contoh: studio 50 kursi → A1-A10, B1-B10, C1-C10, D1-D10, E1-E10
- CRUD manual kursi (tambah/hapus/set maintenance)
- Status kursi: available, reserved, sold, maintenance
- Visualisasi denah kursi (grid layout)

Generate file-file berikut LENGKAP:

1. MODEL & ENTITY:
   - app/Models/SeatModel.php
   - app/Entities/SeatEntity.php

2. REPOSITORY:
   - app/Repositories/SeatRepository.php
     Methods: findByStudio, findAvailableBySchedule, findById,
              bulkCreate, updateStatus, softDelete

3. SERVICE:
   - app/Services/SeatService.php
     Methods:
     - generateSeats(studio_id, rows, cols): auto-generate kursi A1..Zn
     - getAvailableSeats(schedule_id): kursi yang tersedia untuk jadwal tertentu
     - updateSeatStatus(seat_id, status)

4. CONTROLLER:
   - app/Controllers/Admin/SeatController.php
     (index per studio, generate, edit status, delete)
   - AJAX endpoint: getSeatsBySchedule (untuk booking flow)

5. VIEWS:
   - app/Views/admin/seats/index.php
     (visualisasi grid kursi: warna hijau=available, merah=reserved, abu=maintenance)
   - app/Views/admin/seats/generate.php (form pilih jumlah baris & kolom)

6. ROUTES + UNIT TEST

PENTING:
- Fungsi getSeatsBySchedule harus menggabungkan data dari tabel seats dan booking_seats
  untuk mengetahui kursi mana yang sudah dipesan pada jadwal tertentu
- Generate kode lengkap semua file di atas
```

---

## STAGE 16 — SCHEDULE MANAGEMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 16 - SCHEDULE MANAGEMENT MODULE

Generate Schedule Management Module lengkap.

FITUR:
- CRUD Jadwal Tayang
- Assign Film + Studio + Tanggal + Jam Tayang + Harga
- Validasi: tidak boleh ada jadwal yang overlap di studio yang sama
  (jika film A tayang jam 13:00-15:30 di Studio 1, maka Studio 1 tidak bisa dijadwalkan film lain antara 13:00-15:30)
- Filter jadwal berdasarkan tanggal, bioskop, film
- Tampilan jadwal dalam format kalender/list

Generate file-file berikut LENGKAP:

1. MODEL & ENTITY:
   - app/Models/ScheduleModel.php
   - app/Entities/ScheduleEntity.php

2. REPOSITORY:
   - app/Repositories/ScheduleRepository.php
     Methods: findAll(filters), findByMovieAndCity, findByStudioAndDate,
              checkOverlap(studio_id, date, start_time, end_time, exclude_id),
              findById, create, update, softDelete

3. SERVICE:
   - app/Services/ScheduleService.php
     Methods: getSchedules, getSchedulesByMovie, createSchedule (dengan validasi overlap),
              updateSchedule, deleteSchedule
     PENTING: end_time dihitung otomatis dari start_time + durasi film

4. CONTROLLER:
   - app/Controllers/Admin/ScheduleController.php
   - app/Controllers/Customer/ScheduleController.php
     (AJAX: getSchedulesByMovieCinema untuk booking flow)

5. VIEWS:
   - app/Views/admin/schedules/index.php (tabel + filter)
   - app/Views/admin/schedules/create.php (form dengan dropdown dinamis film → studio)
   - app/Views/admin/schedules/edit.php
   - app/Views/customer/schedules/index.php (tampilan jadwal tayang per film)

6. ROUTES + UNIT TEST (wajib test validasi overlap)

Generate kode lengkap semua file di atas.
```

---

## STAGE 17 — VOUCHER MANAGEMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 17 - VOUCHER MANAGEMENT MODULE

Generate Voucher Management Module lengkap.

FITUR:
- CRUD Voucher
- Tipe diskon: persentase (%) atau nominal (Rp)
- Batas penggunaan (total dan per user)
- Tanggal berlaku (start_date & end_date)
- Validasi voucher saat checkout
- Riwayat penggunaan voucher

CONTOH VOUCHER: WELCOME10 (10%), STUDENT25 (25%), WEEKEND20 (20%)

Generate file-file berikut LENGKAP:

1. MODEL & ENTITY:
   - app/Models/VoucherModel.php
   - app/Models/VoucherUsageModel.php
   - app/Entities/VoucherEntity.php

2. REPOSITORY:
   - app/Repositories/VoucherRepository.php
     Methods: findAll, findByCode, findById, create, update, softDelete,
              countUsageByVoucher, countUsageByUserAndVoucher

3. SERVICE:
   - app/Services/VoucherService.php
     Methods: getVouchers, createVoucher, updateVoucher, deleteVoucher,
              validateVoucher(code, user_id, amount): return discount_amount atau error,
              applyVoucher(code, booking_id, user_id), getUsageHistory

4. CONTROLLER:
   - app/Controllers/Admin/VoucherController.php
   - AJAX endpoint: validateVoucher (dipanggil dari halaman checkout)

5. VIEWS:
   - app/Views/admin/vouchers/index.php
   - app/Views/admin/vouchers/create.php
   - app/Views/admin/vouchers/edit.php
   - app/Views/admin/vouchers/show.php (riwayat penggunaan)

6. ROUTES + UNIT TEST (wajib test validasi expired, limit reached, dll)

Generate kode lengkap semua file di atas.
```

---

## STAGE 18 — PROMOTION MANAGEMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 18 - PROMOTION MANAGEMENT MODULE

Generate Promotion Management Module lengkap.

FITUR:
- CRUD Promosi
- Upload banner promosi (image)
- Konten promosi (judul, deskripsi)
- Promosi spesifik per bioskop (bisa global atau per cabang)
- Tanggal aktif promosi
- Tampilkan banner di halaman customer

Generate file-file berikut LENGKAP:

1. MODEL & ENTITY:
   - app/Models/PromotionModel.php
   - app/Entities/PromotionEntity.php

2. REPOSITORY:
   - app/Repositories/PromotionRepository.php
     Methods: findAll, findActive, findByCinema, findById, create, update, softDelete

3. SERVICE:
   - app/Services/PromotionService.php

4. CONTROLLER:
   - app/Controllers/Admin/PromotionController.php
   - app/Controllers/Customer/PromotionController.php (list promo aktif)

5. VIEWS:
   - app/Views/admin/promotions/index.php
   - app/Views/admin/promotions/create.php (dengan preview banner)
   - app/Views/admin/promotions/edit.php
   - app/Views/customer/promotions/index.php (grid banner promo)

6. ROUTES + UNIT TEST

Generate kode lengkap semua file di atas.
```

---

## STAGE 19 — BOOKING SYSTEM

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 19 - BOOKING SYSTEM

Generate Ticket Booking System lengkap. Ini adalah modul INTI dari Cinema Express.

BOOKING FLOW:
1. Customer pilih film → 2. Pilih kota/bioskop → 3. Pilih jadwal →
4. Pilih kursi → 5. Checkout (apply voucher) → 6. Konfirmasi → lanjut ke Payment

CRITICAL REQUIREMENTS:
- SEAT LOCKING: Saat kursi dipilih, status berubah ke "selected" dan di-lock selama 10 menit
- RESERVATION TIMEOUT: Jika 10 menit tidak bayar, kursi otomatis dilepas
- DOUBLE BOOKING PREVENTION: Gunakan database transaction + SELECT FOR UPDATE
- Hitung total: harga tiket × jumlah kursi - diskon voucher
- Simpan booking dengan status "pending" dulu

Generate file-file berikut LENGKAP (BUKAN pseudocode):

1. MODEL:
   - app/Models/BookingModel.php
   - app/Models/BookingSeatModel.php

2. ENTITY:
   - app/Entities/BookingEntity.php

3. REPOSITORY:
   - app/Repositories/BookingRepository.php
     Methods: create (dengan transaction), findById, findByCode, findByUser,
              lockSeats(seat_ids, booking_id), releaseExpiredLocks,
              checkSeatAvailability(seat_ids, schedule_id)

4. SERVICE:
   - app/Services/BookingService.php
     Methods:
     - initBooking(user_id, schedule_id, seat_ids, voucher_code): buat booking pending + lock kursi
     - confirmBooking(booking_id): setelah payment berhasil
     - cancelBooking(booking_id)
     - releaseExpiredBookings(): untuk cron job

5. CONTROLLER:
   - app/Controllers/Customer/BookingController.php
     Methods: selectMovie, selectCinema, selectSchedule, selectSeat,
              checkout (GET), processCheckout (POST), myBookings, show

6. AJAX ENDPOINTS (JSON response):
   - GET /booking/cinemas-by-movie?movie_id=&city_id=
   - GET /booking/schedules?movie_id=&cinema_id=&date=
   - GET /booking/seats?schedule_id=
   - POST /booking/lock-seats (lock sementara)
   - POST /booking/release-seats (release jika user batal)

7. VIEWS:
   - app/Views/customer/booking/step1-movie.php (pilih film, styled seperti CGV)
   - app/Views/customer/booking/step2-cinema.php
   - app/Views/customer/booking/step3-schedule.php
   - app/Views/customer/booking/step4-seat.php (interactive seat map dengan jQuery)
   - app/Views/customer/booking/step5-checkout.php (ringkasan + input voucher)
   - app/Views/customer/booking/my-bookings.php
   - app/Views/customer/booking/detail.php

8. ROUTES + UNIT TEST (wajib test: double booking, seat lock expired)

PENTING:
- Seat map harus interaktif: klik kursi → berubah warna → tambah ke list
- Timer countdown 10 menit di halaman checkout
- Generate kode lengkap semua file di atas
```

---

## STAGE 20 — MIDTRANS PAYMENT

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 20 - MIDTRANS PAYMENT INTEGRATION

Integrate Midtrans Snap payment gateway ke Cinema Express.

PAYMENT STATUSES: pending → settlement / expired / failed / cancel / refund

CRITICAL RULES:
- Gunakan Midtrans Snap (bukan redirect)
- Payment status HANYA diupdate melalui webhook notification dari Midtrans
- JANGAN percaya status dari client-side
- Verifikasi signature_key di setiap webhook call
- Setelah settlement: trigger generate E-Ticket (Stage 21)

Generate file-file berikut LENGKAP:

1. LIBRARY:
   - app/Libraries/MidtransLibrary.php
     Methods: createSnapToken(booking), getTransactionStatus(order_id),
              verifyWebhookSignature(payload), cancelTransaction(order_id)
   Install via composer: composer require midtrans/midtrans-php

2. MODEL:
   - app/Models/PaymentModel.php

3. REPOSITORY:
   - app/Repositories/PaymentRepository.php
     Methods: create, updateStatus, findByBooking, findByTransactionId

4. SERVICE:
   - app/Services/PaymentService.php
     Methods:
     - initiatePayment(booking_id): buat Snap token, simpan payment pending
     - handleWebhook(payload): verify signature → update status → trigger ticket gen
     - getPaymentStatus(booking_id)
     - handleExpired(booking_id): release kursi
     - handleRefund(booking_id)

5. CONTROLLER:
   - app/Controllers/Customer/PaymentController.php
     Methods: pay (GET: tampilkan Snap), callback (POST: dari Midtrans Snap JS),
              finish, unfinish, error
   - app/Controllers/Webhook/MidtransController.php
     (endpoint: POST /webhook/midtrans - TIDAK perlu auth, tapi verifikasi signature)

6. VIEWS:
   - app/Views/customer/payment/pay.php
     (integrasi Midtrans Snap.js, tampilkan booking summary + tombol bayar)
   - app/Views/customer/payment/finish.php (sukses)
   - app/Views/customer/payment/failed.php (gagal)

7. CONFIG:
   - Tambahkan di .env.example: MIDTRANS_SERVER_KEY, MIDTRANS_CLIENT_KEY, MIDTRANS_IS_PRODUCTION

8. ROUTES:
   - Route untuk payment + webhook (webhook HARUS exclude dari CSRF protection)

9. UNIT TEST:
   - tests/unit/PaymentServiceTest.php
   - Wajib test: webhook signature validation, expired handling

Generate kode lengkap semua file di atas.
```

---

## STAGE 21 — QR E-TICKET

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 21 - QR E-TICKET MODULE

Generate E-Ticket Module menggunakan Endroid QR Code.
Dipanggil otomatis setelah payment settlement.

YANG HARUS DI-GENERATE SETELAH PAYMENT BERHASIL:
- Nomor Tiket unik (format: CX-YYYYMMDD-XXXXX)
- Booking Code unik (format: BK-XXXXXXXX)
- QR Code (berisi: ticket_number|booking_code|verification_token)
- PDF Ticket (tampilan seperti tiket bioskop sungguhan)

Generate file-file berikut LENGKAP:

1. LIBRARY:
   - app/Libraries/QRCodeLibrary.php
     Methods: generate(data): string (base64 PNG), generateAndSave(data, filename): string (path)
   Install via composer: composer require endroid/qr-code

2. LIBRARY:
   - app/Libraries/TicketPDFLibrary.php
     Methods: generate(ticket_data): PDF binary, generateAndSave(ticket_data, filename): path
   Gunakan: dompdf (composer require dompdf/dompdf)

3. MODEL:
   - app/Models/TicketModel.php

4. REPOSITORY:
   - app/Repositories/TicketRepository.php
     Methods: create, findByBooking, findByTicketNumber, findByQRCode, updateStatus

5. SERVICE:
   - app/Services/TicketService.php
     Methods:
     - generateTickets(booking_id): loop setiap seat → buat ticket record + QR Code + PDF
     - generateTicketNumber(): CX-YYYYMMDD-XXXXX
     - generateVerificationToken(ticket_number, booking_code): hash unik untuk keamanan
     - downloadTicket(ticket_number, user_id): return PDF
     - validateTicket(qr_data): untuk kasir (Stage 22)

6. CONTROLLER:
   - app/Controllers/Customer/TicketController.php
     Methods: myTickets, download(ticket_number), show(ticket_number)

7. VIEWS:
   - app/Views/customer/tickets/index.php (daftar tiket dengan QR preview)
   - app/Views/customer/tickets/show.php (detail tiket + QR besar)
   - app/Views/templates/ticket-pdf.php
     (template PDF tiket: logo, nama film, studio, kursi, tanggal, jam, QR Code)
     Style seperti tiket bioskop sungguhan

8. ROUTES + UNIT TEST

PENTING: QR Code harus menyimpan data terenkripsi, bukan raw booking ID.
Generate kode lengkap semua file di atas.
```

---

## STAGE 22 — CASHIER MODULE

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 22 - CASHIER MODULE

Generate Cashier Module lengkap.

FITUR:
- Dashboard kasir (tampilan bersih, fokus fungsi)
- QR Scanner (menggunakan kamera device via browser)
- Input manual kode tiket sebagai fallback
- Validasi tiket (cek keabsahan + status)
- Tampilkan detail tiket setelah scan
- Konfirmasi validasi (tombol "VALID" atau "TOLAK")
- Riwayat scan hari ini

Generate file-file berikut LENGKAP:

1. SERVICE:
   - Update app/Services/TicketService.php
     Method validateTicket(qr_content):
     - Decode & verify QR content
     - Cek apakah tiket sudah pernah divalidasi
     - Cek apakah jadwal film sesuai hari ini
     - Return: valid/invalid/already_used + detail tiket

2. CONTROLLER:
   - app/Controllers/Cashier/ScanController.php
     Methods: index (dashboard), scan (POST, AJAX), history, manualValidate

3. VIEWS:
   - app/Views/cashier/dashboard.php
     (statistik: tiket discan hari ini, tiket valid, tiket invalid)
   - app/Views/cashier/scan.php
     (QR scanner menggunakan html5-qrcode library via CDN,
      form input manual sebagai fallback,
      area hasil scan: tampilkan detail tiket jika valid)
   - app/Views/cashier/history.php
     (tabel riwayat scan: tiket, film, studio, kursi, status, waktu scan)

4. JAVASCRIPT:
   - Integrasi html5-qrcode (via CDN: https://unpkg.com/html5-qrcode)
   - AJAX call ke endpoint scan
   - Tampilkan hasil scan tanpa reload halaman
   - Sound feedback: beep sukses / beep error

5. ROUTES:
   - Semua route cashier (dengan filter role:cashier)

6. UNIT TEST

Generate kode lengkap semua file di atas.
```

---

## STAGE 23 — OWNER ANALYTICS DASHBOARD

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 23 - OWNER ANALYTICS DASHBOARD

Generate Owner Analytics Dashboard menggunakan Chart.js.

FITUR:
- Revenue Today, This Month, This Year (dengan perbandingan periode sebelumnya)
- Sales Trend Chart (line chart, 30 hari terakhir)
- Revenue by Cinema (bar chart)
- Top 5 Movies (donut chart atau horizontal bar)
- Membership Statistics (pie chart)
- Transactions table (terbaru 10)
- Filter by date range

Generate file-file berikut LENGKAP:

1. REPOSITORY:
   - app/Repositories/AnalyticsRepository.php
     Methods:
     - getRevenueToday, getRevenueThisMonth, getRevenueThisYear
     - getSalesTrend(days): array [{date, total}]
     - getRevenueByCinema(month, year): array [{cinema, total}]
     - getTopMovies(limit, month, year): array [{movie, tickets_sold, revenue}]
     - getMembershipStats: array [{level, count}]
     - getRecentTransactions(limit)

2. SERVICE:
   - app/Services/AnalyticsService.php
     Methods: getDashboardData, getSalesTrendData, getComparisonData (vs periode lalu)

3. CONTROLLER:
   - app/Controllers/Owner/DashboardController.php
     Methods: index (halaman utama), getSalesTrend (AJAX), getRevenueByCinema (AJAX)

4. VIEWS:
   - app/Views/owner/dashboard.php
     Layout:
     - Row 1: 4 stat cards (Revenue Today/Month/Year, Total Transactions)
     - Row 2: Line Chart (Sales Trend 30 hari)
     - Row 3: Bar Chart (Revenue by Cinema) + Donut (Top Movies)
     - Row 4: Pie Chart (Membership) + Table (Recent Transactions)

5. JAVASCRIPT:
   - Inisialisasi semua Chart.js charts
   - AJAX untuk refresh data tanpa reload
   - Date range picker (gunakan flatpickr via CDN)

6. ROUTES (filter role:owner,super_admin)

Generate kode lengkap semua file di atas.
Chart.js dan Flatpickr via CDN (tidak perlu npm).
```

---

## STAGE 24 — AUDIT LOG SYSTEM

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 24 - AUDIT LOG SYSTEM

Generate Audit Log System yang mencatat semua aktivitas penting di sistem.

AKTIVITAS YANG DI-TRACK:
- AUTH: login_success, login_failed, logout, register, password_reset
- DATA: created, updated, deleted (untuk semua modul utama)
- PAYMENT: payment_initiated, payment_success, payment_failed, payment_expired
- TICKET: ticket_generated, ticket_validated, ticket_invalid_scan
- ADMIN: user_banned, role_assigned, permission_changed

Generate file-file berikut LENGKAP:

1. MODEL:
   - app/Models/AuditLogModel.php
     Kolom: id, user_id (nullable), action, module, record_id, old_values (JSON),
             new_values (JSON), ip_address, user_agent, created_at

2. REPOSITORY:
   - app/Repositories/AuditLogRepository.php
     Methods: create, findAll(filters), findByUser, findByModule, findByAction

3. SERVICE:
   - app/Services/AuditLogService.php
     Methods:
     - log(action, module, record_id, old_values, new_values): dipanggil dari service lain
     - Cara pakai di service lain:
       service('AuditLog')->log('updated', 'movies', $id, $oldData, $newData)

4. TRAIT:
   - app/Traits/Auditable.php
     Trait yang bisa di-use di Service manapun untuk auto-log

5. CONTROLLER:
   - app/Controllers/Admin/AuditLogController.php
     Methods: index (dengan filter: action, module, user, date range), show

6. VIEWS:
   - app/Views/admin/audit-logs/index.php
     (tabel dengan filter lengkap, tampilkan: tanggal, user, action, modul, IP)
   - app/Views/admin/audit-logs/show.php
     (detail log: tampilkan old_values vs new_values dalam format diff)

7. INTEGRASI:
   Tunjukkan cara mengintegrasikan audit log ke:
   - AuthService (login/logout)
   - MovieService (CRUD)
   - PaymentService (payment events)
   - TicketService (validation events)

8. ROUTES + UNIT TEST

Generate kode lengkap semua file di atas.
```

---

## STAGE 25 — REST API V1

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 25 - REST API V1

Generate REST API V1 untuk Cinema Express.
API ini untuk mendukung future mobile app.

STANDARD:
- Base URL: /api/v1/
- Response format: JSON (success/error wrapper yang konsisten)
- Authentication: JWT Token
- Versioning: /api/v1/

ENDPOINTS YANG HARUS DI-GENERATE:

Authentication:
- POST /api/v1/auth/register
- POST /api/v1/auth/login → return JWT token
- POST /api/v1/auth/logout
- GET  /api/v1/auth/me

Movies:
- GET /api/v1/movies (now playing + coming soon)
- GET /api/v1/movies/{id}
- GET /api/v1/movies/now-playing
- GET /api/v1/movies/coming-soon

Cinemas:
- GET /api/v1/cinemas
- GET /api/v1/cinemas/{id}
- GET /api/v1/cinemas/by-city/{city_id}

Schedules:
- GET /api/v1/schedules?movie_id=&cinema_id=&date=
- GET /api/v1/schedules/{id}/seats

Bookings:
- POST /api/v1/bookings (buat booking baru, require JWT)
- GET  /api/v1/bookings (my bookings, require JWT)
- GET  /api/v1/bookings/{code}
- POST /api/v1/bookings/{code}/cancel

Tickets:
- GET /api/v1/tickets (my tickets, require JWT)
- GET /api/v1/tickets/{ticket_number}

Generate file-file berikut LENGKAP:

1. LIBRARY:
   - app/Libraries/JWTLibrary.php
     Methods: generateToken(user_id), validateToken(token), refreshToken(token)
   Install: composer require firebase/php-jwt

2. FILTER:
   - app/Filters/JWTFilter.php (validate JWT header untuk API routes)

3. CONTROLLERS (app/Controllers/Api/V1/):
   - AuthController.php
   - MovieController.php
   - CinemaController.php
   - ScheduleController.php
   - BookingController.php
   - TicketController.php

4. RESPONSE HELPER:
   - Semua response JSON harus menggunakan format:
     {"status": "success", "data": {...}} atau {"status": "error", "message": "..."}

5. ROUTES:
   - Semua API routes di app/Config/Routes.php (dalam group /api/v1/)
   - API routes exclude dari CSRF protection
   - API routes menggunakan JWTFilter

6. UNIT TEST:
   - tests/feature/Api/AuthApiTest.php
   - tests/feature/Api/MovieApiTest.php

Generate kode lengkap semua file di atas.
```

---

## STAGE 26 — TESTING

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 26 - TESTING

Act as QA Engineer.
Generate test suite lengkap untuk Cinema Express.

Generate test-test berikut LENGKAP:

=== UNIT TESTS ===
1. tests/unit/AuthServiceTest.php
   - Test: register, login success, login failed, password hashing, rate limiting

2. tests/unit/BookingServiceTest.php
   - Test: create booking, seat lock, double booking prevention, release expired

3. tests/unit/PaymentServiceTest.php
   - Test: webhook signature validation, status transitions, expired handling

4. tests/unit/TicketServiceTest.php
   - Test: generate ticket number, QR generation, ticket validation, already used

5. tests/unit/VoucherServiceTest.php
   - Test: validate code, expired voucher, usage limit, discount calculation

=== FEATURE TESTS ===
6. tests/feature/BookingFlowTest.php
   - Test end-to-end: dari pilih film hingga ticket generated

7. tests/feature/PaymentWebhookTest.php
   - Test webhook handling dari Midtrans (mock)

=== SECURITY TESTS ===
8. tests/security/SecurityTest.php
   - Test: CSRF protection aktif, XSS prevention, SQL injection prevention,
           unauthorized access (akses admin tanpa login), JWT tampering

=== TEST DATABASE ===
- Setup test database configuration
- Buat TestCase base class dengan helper methods
- Buat factories untuk: UserFactory, MovieFactory, BookingFactory

=== HOW TO RUN ===
Sertakan instruksi lengkap cara menjalankan semua test:
- php spark test (semua test)
- php spark test --filter AuthServiceTest (spesifik)
- Cara setup test database

Generate kode lengkap semua file di atas.
```

---

## STAGE 27 — PERFORMANCE OPTIMIZATION

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 27 - PERFORMANCE OPTIMIZATION

Generate rencana dan implementasi optimasi performance untuk Cinema Express
yang di-deploy di Hostinger Shared Hosting.

=== 1. DATABASE OPTIMIZATION ===
- Review semua index yang ada, tambahkan yang kurang
- Query optimization untuk: getSeatsBySchedule, getSalesTrend, getTopMovies
- Implementasi pagination yang efisien (cursor-based vs offset)
- Gunakan eager loading untuk menghindari N+1 queries

=== 2. CACHING STRATEGY ===
- Implementasi CI4 Cache untuk:
  - Daftar film now_playing (cache 10 menit)
  - Daftar bioskop per kota (cache 30 menit)
  - Statistik dashboard owner (cache 5 menit)
- Generate app/Libraries/CacheLibrary.php

=== 3. QUERY OPTIMIZATION ===
Identifikasi dan perbaiki query lambat di:
- BookingRepository::checkSeatAvailability
- AnalyticsRepository::getSalesTrend
- ScheduleRepository::findByMovieAndCity
Tunjukkan query sebelum dan sesudah optimasi + EXPLAIN output

=== 4. ASSET OPTIMIZATION ===
- Implementasi lazy loading untuk gambar poster film
- Minifikasi CSS/JS inline di view
- Konfigurasi .htaccess untuk browser caching asset statis

=== 5. PHP OPTIMIZATION ===
- Konfigurasi OPcache di php.ini
- Rekomendasi konfigurasi CI4 untuk production

=== 6. HOSTINGER SPECIFIC ===
- Konfigurasi .htaccess optimal untuk shared hosting
- Tips performance khusus Hostinger

Generate:
1. Implementasi CacheLibrary
2. .htaccess yang dioptimasi
3. Daftar query yang dioptimasi (before/after)
4. PHP.ini recommendations
5. CI4 Config/App.php settings untuk production
```

---

## STAGE 28 — DEPLOYMENT HOSTINGER

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 28 - DEPLOYMENT TO HOSTINGER

Act as DevOps Engineer.
Generate panduan deployment lengkap Cinema Express ke Hostinger Shared Hosting.

Generate dokumen dan file berikut LENGKAP:

=== 1. DEPLOYMENT GUIDE (Step by Step) ===
Langkah 1: Persiapan lokal sebelum deploy
Langkah 2: Upload file ke Hostinger (via File Manager / FTP)
Langkah 3: Setup database MySQL di hPanel
Langkah 4: Konfigurasi .env production
Langkah 5: Run migration & seeder
Langkah 6: Setup cron job (untuk release expired bookings)
Langkah 7: Verifikasi deployment

=== 2. FILE KONFIGURASI YANG HARUS DI-GENERATE ===

a) .env.production (template):
   - Database credentials (template)
   - Midtrans PRODUCTION keys (template)
   - App URL production
   - Semua konfigurasi penting

b) .htaccess (root folder):
   - Redirect semua request ke public/
   - Konfigurasi untuk Hostinger

c) public/.htaccess:
   - URL rewriting untuk CI4
   - Security headers
   - Gzip compression
   - Browser caching
   - Block akses ke file sensitif

d) app/Config/App.php (production settings)

=== 3. SECURITY HARDENING ===
- Pastikan folder app/, writable/, system/ tidak bisa diakses publik
- Setup yang benar untuk Hostinger directory structure
- Konfigurasi CI4 baseURL yang benar
- Disable CI4 debug mode di production

=== 4. BACKUP STRATEGY ===
- Script backup database harian
- Strategi backup file upload

=== 5. CRON JOB ===
- Setup cron di Hostinger hPanel untuk:
  php /home/username/domains/domain.com/spark bookings:release-expired
  (jadwal: setiap 5 menit)

=== 6. POST-DEPLOYMENT CHECKLIST ===
Checklist lengkap semua yang harus diverifikasi setelah deploy

Generate semua file dan dokumen di atas.
```

---

## STAGE 29 — FINAL REVIEW

```
[PASTE MASTER CONTEXT DI SINI]

---

TASK: STAGE 29 - FINAL REVIEW

Act as Senior Software Architect.
Lakukan review menyeluruh terhadap seluruh project Cinema Express.

Buat laporan final dalam format Markdown dengan section berikut:

=== 1. ARCHITECTURE REVIEW ===
- Apakah MVC + Service + Repository sudah diimplementasi dengan benar?
- Apakah ada pelanggaran SOLID/DRY/KISS?
- Apakah coupling antar modul sudah minimal?
- Rekomendasi perbaikan arsitektur

=== 2. SECURITY REVIEW ===
Cek setiap aspek keamanan:
- [ ] CSRF Protection aktif di semua form
- [ ] XSS Prevention di semua output
- [ ] SQL Injection Prevention (parameterized queries)
- [ ] Password hashing dengan bcrypt
- [ ] RBAC diterapkan di semua route sensitif
- [ ] Webhook Midtrans diverifikasi signature-nya
- [ ] JWT tidak disimpan di localStorage
- [ ] File upload divalidasi type dan size-nya
- [ ] Rate limiting di login endpoint
- [ ] Sensitive files tidak bisa diakses publik
Berikan status: ✅ / ⚠️ / ❌ + rekomendasi perbaikan

=== 3. PERFORMANCE REVIEW ===
- Identifikasi potential bottleneck
- Review index database
- Review query N+1 yang mungkin terlewat
- Rekomendasi scaling jika traffic meningkat

=== 4. SCALABILITY REVIEW ===
- Apa yang perlu diubah jika harus scale ke 10x traffic?
- Rekomendasi jika pindah ke VPS/cloud di masa depan

=== 5. MAINTAINABILITY REVIEW ===
- Apakah kode sudah cukup terdokumentasi?
- Apakah test coverage sudah memadai?
- Apakah naming conventions konsisten?

=== 6. REFACTORING RECOMMENDATIONS ===
Daftar konkret hal yang perlu direfactor (prioritas: High/Medium/Low)

=== 7. PRODUCTION READINESS CHECKLIST ===
Checklist FINAL sebelum go-live:
- [ ] Semua migration berhasil
- [ ] Semua seeder berhasil
- [ ] Semua test passing
- [ ] .env production sudah dikonfigurasi
- [ ] Debug mode OFF
- [ ] Midtrans mode PRODUCTION
- [ ] Cron job aktif
- [ ] Backup strategy aktif
- [ ] Error logging aktif
- [ ] Monitoring aktif

=== 8. GO-LIVE APPROVAL ===
Berikan keputusan: APPROVED TO LAUNCH / NEEDS FIXES FIRST
Dengan justifikasi lengkap.

Output: Laporan final dalam Markdown, lengkap dan profesional.
```

---