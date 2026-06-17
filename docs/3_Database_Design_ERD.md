# Database Design (ERD) - Cinema Express

## 1. TABLE DEFINITIONS

Semua tabel memiliki kolom standar berikut untuk keperluan *audit* dan *soft delete*:
- `id` BIGINT AUTO_INCREMENT PRIMARY KEY
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
- `deleted_at` TIMESTAMP NULL DEFAULT NULL

### Modul: Auth & User Management
1. **roles**: Peran pengguna dalam sistem.
   - Kolom: name (VARCHAR 50, UNIQUE)
2. **permissions**: Hak akses spesifik.
   - Kolom: name (VARCHAR 100, UNIQUE)
3. **role_permissions**: Relasi N:M antara roles dan permissions.
   - Kolom: role_id (BIGINT FK), permission_id (BIGINT FK)
   - Index: role_id, permission_id
4. **membership_levels**: Level member.
   - Kolom: name (VARCHAR 50), min_transactions (INT)
5. **users**: Pengguna sistem (Customer, Admin, dll).
   - Kolom: email (VARCHAR 100, UNIQUE), password (VARCHAR 255), name (VARCHAR 100), phone (VARCHAR 20), membership_level_id (BIGINT FK), status (ENUM: active, banned)
6. **user_roles**: Relasi N:M pengguna dan peran.
   - Kolom: user_id (BIGINT FK), role_id (BIGINT FK)

### Modul: Master Data (Location & Movie)
7. **cities**: Kota lokasi bioskop.
   - Kolom: name (VARCHAR 100)
8. **genres**: Genre film.
   - Kolom: name (VARCHAR 50, UNIQUE)
9. **movies**: Data film.
   - Kolom: title (VARCHAR 200), description (TEXT), duration (INT), poster_url (VARCHAR 255), trailer_url (VARCHAR 255), status (ENUM: now_playing, coming_soon, archived)
10. **movie_genres**: Relasi N:M film dan genre.
    - Kolom: movie_id (BIGINT FK), genre_id (BIGINT FK)

### Modul: Cinema & Studio
11. **cinemas**: Cabang bioskop.
    - Kolom: city_id (BIGINT FK), name (VARCHAR 100), address (TEXT)
12. **studios**: Studio di dalam bioskop.
    - Kolom: cinema_id (BIGINT FK), name (VARCHAR 50), type (ENUM: Regular, Premium, IMAX, 4DX), capacity (INT)
13. **seats**: Kursi dalam studio.
    - Kolom: studio_id (BIGINT FK), row_letter (VARCHAR 2), seat_number (INT), status (ENUM: available, maintenance)

### Modul: Scheduling & Transaction
14. **schedules**: Jadwal tayang.
    - Kolom: movie_id (BIGINT FK), studio_id (BIGINT FK), show_date (DATE), start_time (TIME), end_time (TIME), price (DECIMAL 10,2)
15. **vouchers**: Kupon diskon.
    - Kolom: code (VARCHAR 50, UNIQUE), type (ENUM: percentage, nominal), discount_value (DECIMAL 10,2), max_discount (DECIMAL 10,2), min_purchase (DECIMAL 10,2), usage_limit (INT), start_date (DATE), end_date (DATE)
16. **bookings**: Transaksi pemesanan.
    - Kolom: user_id (BIGINT FK), schedule_id (BIGINT FK), booking_code (VARCHAR 50, UNIQUE), total_amount (DECIMAL 10,2), status (ENUM: pending, paid, cancelled, expired)
17. **booking_seats**: Kursi yang dipesan per booking.
    - Kolom: booking_id (BIGINT FK), seat_id (BIGINT FK), price (DECIMAL 10,2)
18. **payments**: Transaksi pembayaran Midtrans.
    - Kolom: booking_id (BIGINT FK), transaction_id (VARCHAR 100), payment_type (VARCHAR 50), amount (DECIMAL 10,2), status (ENUM: pending, settlement, expired, failed, cancel)
19. **tickets**: E-Ticket individu per kursi.
    - Kolom: booking_id (BIGINT FK), seat_id (BIGINT FK), ticket_number (VARCHAR 50, UNIQUE), qr_code_path (VARCHAR 255), status (ENUM: unused, used, cancelled)
20. **voucher_usages**: Riwayat penggunaan voucher.
    - Kolom: booking_id (BIGINT FK), voucher_id (BIGINT FK), user_id (BIGINT FK), discount_applied (DECIMAL 10,2)
21. **promotions**: Promosi (Global/Lokal).
    - Kolom: cinema_id (BIGINT FK NULL), title (VARCHAR 200), description (TEXT), banner_url (VARCHAR 255), start_date (DATE), end_date (DATE)

### Modul: Audit
22. **audit_logs**: Catatan aktivitas sistem.
    - Kolom: user_id (BIGINT FK NULL), action (VARCHAR 50), module (VARCHAR 50), record_id (BIGINT), old_values (JSON), new_values (JSON), ip_address (VARCHAR 45), user_agent (TEXT)

---

## 2. ERD DIAGRAM (Mermaid)

```mermaid
erDiagram
    users ||--o{ user_roles : has
    roles ||--o{ user_roles : assigned_to
    roles ||--o{ role_permissions : has
    permissions ||--o{ role_permissions : assigned_to
    membership_levels ||--o{ users : have

    cities ||--o{ cinemas : contains
    cinemas ||--o{ studios : has
    cinemas ||--o{ promotions : has
    studios ||--o{ seats : contains
    studios ||--o{ schedules : hosts

    movies ||--o{ movie_genres : has
    genres ||--o{ movie_genres : assigned_to
    movies ||--o{ schedules : scheduled_as

    users ||--o{ bookings : creates
    schedules ||--o{ bookings : for
    bookings ||--o{ booking_seats : reserves
    seats ||--o{ booking_seats : reserved_in
    
    bookings ||--o| payments : requires
    bookings ||--o{ tickets : issues
    seats ||--o{ tickets : for

    users ||--o{ voucher_usages : uses
    vouchers ||--o{ voucher_usages : applied_to
    bookings ||--o| voucher_usages : discounted_by

    users ||--o{ audit_logs : performs
```

---

## 3. RELATIONSHIP MAP & CARDINALITY EXPLANATION

- **1:1 Relationships:**
  - `bookings` (1) ke `payments` (1) : Satu pemesanan menghasilkan tepat satu record pembayaran saat diproses, karena kita membuat Snap Token yang spesifik.
  - `bookings` (1) ke `voucher_usages` (0..1) : Satu pemesanan dapat menggunakan maksimal satu voucher.

- **1:N Relationships (One-to-Many):**
  - `cities` (1) ke `cinemas` (N) : Sebuah kota dapat memiliki beberapa cabang bioskop.
  - `cinemas` (1) ke `studios` (N) : Satu cabang bioskop memiliki banyak studio (Studio 1, Studio 2).
  - `studios` (1) ke `seats` (N) : Satu studio memiliki banyak kursi.
  - `movies` (1) ke `schedules` (N) : Satu film memiliki banyak jadwal tayang.
  - `studios` (1) ke `schedules` (N) : Satu studio memutar banyak jadwal secara bergiliran.
  - `users` (1) ke `bookings` (N) : Pelanggan dapat membuat banyak pemesanan tiket dari waktu ke waktu.
  - `schedules` (1) ke `bookings` (N) : Satu jadwal tayang bisa dibooking oleh banyak pengguna.
  - `bookings` (1) ke `tickets` (N) : Satu pesanan tiket bisa memuat beberapa kursi, sehingga menghasilkan beberapa e-ticket.

- **N:M Relationships (Many-to-Many - Membutuhkan Pivot Table):**
  - `users` <-> `roles` via `user_roles`
  - `roles` <-> `permissions` via `role_permissions`
  - `movies` <-> `genres` via `movie_genres`
  - `bookings` <-> `seats` via `booking_seats`

---

## 4. INDEX STRATEGY

Justifikasi penggunaan Index pada tabel-tabel utama untuk mengoptimalkan query (terutama operasi baca):

1. **Email & Username**: Index UNIQUE pada `users.email`. Sangat sering diakses saat login.
2. **Status Transaksional**:
   - Index pada `bookings.status`. Membantu cron job mengambil pesanan `pending` dengan cepat untuk dicek kadaluarsanya.
   - Index pada `payments.status`. Digunakan untuk rekap laporan sukses/gagal.
   - Index pada `tickets.status`. Mempercepat validasi tiket oleh kasir.
3. **Pencarian Spesifik**:
   - Index UNIQUE pada `bookings.booking_code`, `tickets.ticket_number`, dan `vouchers.code`. Mempercepat operasi `WHERE code = ?`.
4. **Relasi Foreign Key (FK)**:
   - MySQL secara otomatis membuat index untuk kolom Foreign Key (seperti `city_id`, `cinema_id`, `movie_id`), ini sangat penting saat melakukan JOIN.
5. **Jadwal Tayang (Schedules)**:
   - Index komposit pada `(movie_id, show_date)` dan `(studio_id, show_date)`. Akan sangat mempercepat *filtering* pelanggan saat melihat jadwal hari tertentu.
6. **Kursi & Pemesanan (Concurrency)**:
   - Index komposit pada `booking_seats(schedule_id, seat_id)`. Mempercepat query `checkSeatAvailability` untuk memastikan kursi tidak *double-booked*.
7. **Audit Log**:
   - Index pada `(module, record_id)` dan `user_id`. Mempercepat pencarian riwayat spesifik tanpa melakukan full table scan pada tabel log yang masif.
