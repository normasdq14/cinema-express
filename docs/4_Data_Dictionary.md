# Data Dictionary - Cinema Express

Dokumen ini menguraikan skema setiap tabel dalam basis data Cinema Express. Semua tabel secara implisit memiliki tiga kolom stempel waktu untuk keperluan audit dan *soft delete*:
- `created_at` (TIMESTAMP, Length: -, Nullable: No, Default: CURRENT_TIMESTAMP, Index: -, Waktu record dibuat)
- `updated_at` (TIMESTAMP, Length: -, Nullable: No, Default: CURRENT_TIMESTAMP ON UPDATE, Index: -, Waktu record terakhir diubah)
- `deleted_at` (TIMESTAMP, Length: -, Nullable: Yes, Default: NULL, Index: -, Waktu record dihapus secara *soft delete*)

---

## 1. roles
Tabel untuk mendefinisikan peran pengguna.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `name` | VARCHAR | 50 | No | - | UNIQUE | Nama peran (customer, cashier, branch_manager, dll) |

## 2. permissions
Tabel untuk mendefinisikan hak akses spesifik.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `name` | VARCHAR | 100 | No | - | UNIQUE | Nama hak akses (contoh: movies.create) |

## 3. role_permissions
Tabel relasi (pivot) antara *roles* dan *permissions*.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `role_id` | BIGINT | - | No | - | FK | Merujuk ke `roles.id` |
| `permission_id` | BIGINT | - | No | - | FK | Merujuk ke `permissions.id` |

## 4. membership_levels
Tabel definisi level keanggotaan berdasarkan total transaksi.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `name` | VARCHAR | 50 | No | - | - | Nama level (Silver, Gold, Platinum) |
| `min_transactions` | INT | - | No | 0 | - | Syarat batas transaksi minimum |

## 5. users
Tabel untuk menyimpan data pengguna terdaftar (pelanggan & staf).
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `email` | VARCHAR | 100 | No | - | UNIQUE | Email untuk login |
| `password` | VARCHAR | 255 | No | - | - | Hash bcrypt password |
| `name` | VARCHAR | 100 | No | - | - | Nama lengkap pengguna |
| `phone` | VARCHAR | 20 | Yes | NULL | - | Nomor handphone |
| `membership_level_id`| BIGINT| - | Yes | NULL | FK | Merujuk ke `membership_levels.id` |
| `status` | ENUM | - | No | 'active' | - | Status akun (active, banned) |

## 6. user_roles
Tabel relasi (pivot) antara *users* dan *roles*.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `user_id` | BIGINT | - | No | - | FK | Merujuk ke `users.id` |
| `role_id` | BIGINT | - | No | - | FK | Merujuk ke `roles.id` |

## 7. cities
Tabel data kota tempat cabang bioskop berada.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `name` | VARCHAR | 100 | No | - | - | Nama kota |

## 8. genres
Tabel definisi genre film.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `name` | VARCHAR | 50 | No | - | UNIQUE | Nama genre (Action, Comedy, dll) |

## 9. movies
Tabel data katalog film.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `title` | VARCHAR | 200 | No | - | - | Judul film |
| `description` | TEXT | - | Yes | NULL | - | Sinopsis film |
| `duration` | INT | - | No | - | - | Durasi film dalam menit |
| `poster_url`| VARCHAR | 255 | Yes | NULL | - | Path URL poster gambar |
| `trailer_url`| VARCHAR | 255 | Yes | NULL | - | URL embed YouTube |
| `status` | ENUM | - | No | 'coming_soon' | INDEX | now_playing, coming_soon, archived |

## 10. movie_genres
Tabel relasi (pivot) antara *movies* dan *genres*.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `movie_id` | BIGINT | - | No | - | FK | Merujuk ke `movies.id` |
| `genre_id` | BIGINT | - | No | - | FK | Merujuk ke `genres.id` |

## 11. cinemas
Tabel data cabang bioskop.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `city_id` | BIGINT | - | No | - | FK | Merujuk ke `cities.id` |
| `name` | VARCHAR | 100 | No | - | - | Nama cabang (cth: CGV Grand Indonesia) |
| `address` | TEXT | - | Yes | NULL | - | Alamat lengkap |

## 12. studios
Tabel ruang studio per cabang bioskop.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `cinema_id` | BIGINT | - | No | - | FK | Merujuk ke `cinemas.id` |
| `name` | VARCHAR | 50 | No | - | - | Nama studio (Studio 1, Studio 2) |
| `type` | ENUM | - | No | 'Regular' | - | Tipe studio (Regular, Premium, IMAX, 4DX) |
| `capacity` | INT | - | No | - | - | Jumlah maksimal kursi |

## 13. seats
Tabel denah kursi pada suatu studio.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `studio_id` | BIGINT | - | No | - | FK | Merujuk ke `studios.id` |
| `row_letter`| VARCHAR | 2 | No | - | - | Baris (A, B, C, dst) |
| `seat_number`| INT | - | No | - | - | Nomor urut (1, 2, 3, dst) |
| `status` | ENUM | - | No | 'available'| INDEX | available, maintenance |

## 14. schedules
Tabel jadwal penayangan film di suatu studio.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `movie_id` | BIGINT | - | No | - | FK | Merujuk ke `movies.id` |
| `studio_id` | BIGINT | - | No | - | FK | Merujuk ke `studios.id` |
| `show_date` | DATE | - | No | - | INDEX | Tanggal penayangan |
| `start_time`| TIME | - | No | - | - | Jam mulai |
| `end_time` | TIME | - | No | - | - | Jam selesai (dihitung otomatis) |
| `price` | DECIMAL| 10,2 | No | - | - | Harga tiket per kursi pada jadwal ini |

## 15. vouchers
Tabel untuk mengatur diskon/promosi sistem.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `code` | VARCHAR | 50 | No | - | UNIQUE | Kode unik (cth: WELCOME10) |
| `type` | ENUM | - | No | 'nominal' | - | Tipe diskon (percentage, nominal) |
| `discount_value`| DECIMAL| 10,2 | No | - | - | Nilai persentase (%) atau nominal (Rp) |
| `max_discount`| DECIMAL| 10,2 | Yes | NULL | - | Nilai maksimal potongan (untuk persentase) |
| `min_purchase`| DECIMAL| 10,2 | Yes | NULL | - | Syarat minimum transaksi (jika ada) |
| `usage_limit`| INT | - | Yes | NULL | - | Limit pemakaian total/global |
| `start_date`| DATE | - | No | - | - | Tanggal aktif dimulai |
| `end_date` | DATE | - | No | - | - | Tanggal kadaluarsa |

## 16. bookings
Tabel utama keranjang/pemesanan tiket.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `user_id` | BIGINT | - | No | - | FK | Merujuk ke `users.id` |
| `schedule_id` | BIGINT | - | No | - | FK | Merujuk ke `schedules.id` |
| `booking_code`| VARCHAR | 50 | No | - | UNIQUE | Kode pemesanan spesifik (BK-XXXX) |
| `total_amount`| DECIMAL| 10,2 | No | - | - | Total tagihan paska diskon |
| `status` | ENUM | - | No | 'pending' | INDEX | pending, paid, cancelled, expired |

## 17. booking_seats
Tabel relasi yang mengunci kursi untuk spesifik booking.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `booking_id`| BIGINT | - | No | - | FK | Merujuk ke `bookings.id` |
| `seat_id` | BIGINT | - | No | - | FK | Merujuk ke `seats.id` |
| `price` | DECIMAL| 10,2 | No | - | - | Harga spesifik kursi ini saat dipesan |

## 18. payments
Tabel konfirmasi status pembayaran dari Midtrans.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `booking_id`| BIGINT | - | No | - | FK, UNIQUE| Merujuk ke `bookings.id` |
| `transaction_id`| VARCHAR | 100| Yes | NULL | UNIQUE | ID transaksi dari Midtrans |
| `payment_type`| VARCHAR | 50 | Yes | NULL | - | Metode pembayaran (qris, gopay, dll) |
| `amount` | DECIMAL| 10,2 | No | - | - | Jumlah yang dibayarkan |
| `status` | ENUM | - | No | 'pending' | INDEX | pending, settlement, expired, failed, cancel |

## 19. tickets
Tabel tiket spesifik per kursi per jadwal, dengan QR Code tersendiri.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `booking_id`| BIGINT | - | No | - | FK | Merujuk ke `bookings.id` |
| `seat_id` | BIGINT | - | No | - | FK | Merujuk ke `seats.id` |
| `ticket_number`| VARCHAR | 50 | No | - | UNIQUE | ID Tiket fisik (CX-YYYYMMDD-XXXXX) |
| `qr_code_path`| VARCHAR | 255| Yes | NULL | - | Lokasi simpan file PNG QR |
| `status` | ENUM | - | No | 'unused' | INDEX | unused, used, cancelled |

## 20. voucher_usages
Tabel rekaman (history) jika pelanggan berhasil memakai voucher.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `booking_id`| BIGINT | - | No | - | FK | Merujuk ke `bookings.id` |
| `voucher_id`| BIGINT | - | No | - | FK | Merujuk ke `vouchers.id` |
| `user_id` | BIGINT | - | No | - | FK | Merujuk ke `users.id` |
| `discount_applied`| DECIMAL| 10,2| No | - | - | Total nominal potongan yang terealisasi |

## 21. promotions
Tabel untuk mengatur *banner* promosi.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `cinema_id` | BIGINT | - | Yes | NULL | FK | Null = Promosi Global, Not Null = Lokal |
| `title` | VARCHAR | 200 | No | - | - | Judul banner |
| `description` | TEXT | - | Yes | NULL | - | Isi syarat dan ketentuan |
| `banner_url`| VARCHAR | 255 | No | - | - | Path URL gambar promosi |
| `start_date`| DATE | - | No | - | INDEX | Kapan promo dimulai |
| `end_date` | DATE | - | No | - | INDEX | Kapan promo berakhir |

## 22. audit_logs
Tabel pencatatan setiap perubahan spesifik di dalam sistem oleh *user*.
| Column Name | Data Type | Length | Nullable | Default | Index | Description |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT | - | No | AUTO_INCREMENT | PK | Primary Key |
| `user_id` | BIGINT | - | Yes | NULL | FK | Pengguna yang melakukan trigger. NULL = system |
| `action` | VARCHAR | 50 | No | - | INDEX | Tipe log (created, updated, deleted, dll) |
| `module` | VARCHAR | 50 | No | - | INDEX | Nama tabel (movies, users, bookings) |
| `record_id` | BIGINT | - | Yes | NULL | INDEX | ID record pada modul yang diubah |
| `old_values`| JSON | - | Yes | NULL | - | Nilai sebelum modifikasi (stringified) |
| `new_values`| JSON | - | Yes | NULL | - | Nilai setelah modifikasi (stringified) |
| `ip_address`| VARCHAR | 45 | Yes | NULL | - | Alamat IPv4/IPv6 pelaku |
| `user_agent`| TEXT | - | Yes | NULL | - | Detail peramban |

---

## ENUM VALUES

Berikut adalah daftar definisi seluruh ENUM pada basis data:
- `users.status`: 'active', 'banned'
- `movies.status`: 'now_playing', 'coming_soon', 'archived'
- `studios.type`: 'Regular', 'Premium', 'IMAX', '4DX'
- `seats.status`: 'available', 'maintenance'
- `vouchers.type`: 'percentage', 'nominal'
- `bookings.status`: 'pending' (checkout belum bayar), 'paid' (berhasil), 'cancelled' (batal manual), 'expired' (lewat 10 menit Midtrans)
- `payments.status`: 'pending' (menunggu Midtrans), 'settlement' (uang diterima), 'expired' (telat bayar), 'failed' (kartu ditolak), 'cancel' (batal manual/refund)
- `tickets.status`: 'unused' (aktif, bisa di scan), 'used' (telah di-scan masuk), 'cancelled' (refunded/dibatalkan)

## BUSINESS RULES

Aturan bisnis dasar pada skema ERD ini:
1. **Seat Locking (Pemesanan Kursi)**
   Ketika pesanan `bookings` baru dibuat dan berstatus `pending`, data `booking_seats` akan terisi. Sistem tidak membolehkan *insert* pada `booking_seats` apabila kombinasi (`schedule_id`, `seat_id`) sudah ada yang berstatus `pending` atau `paid`. Validasi ini harus dikunci pada *database level* (`SELECT ... FOR UPDATE`).
2. **Expired Bookings**
   Jika `bookings.created_at` telah berlalu 10 menit, dan statusnya masih `pending`, *Cron Job* akan mengubahnya ke `expired`. Kursi pada tabel `booking_seats` secara implisit dianggap bebas untuk dipesan lagi.
3. **Midtrans Source of Truth**
   Tabel `payments` dan transisinya 100% dikendalikan oleh *Webhook Notification* dari Midtrans. *Client side JS* tidak berwenang merubah baris basis data untuk alasan keamanan.
4. **Soft Deletes Strategy**
   Semua record tidak akan pernah dihapus permanen. Penghapusan mengisi kolom `deleted_at`. Operasi `SELECT` biasa harus mengecualikan baris yang memiliki nilai pada kolom tersebut. (CodeIgniter 4 menangani ini secara *built-in*).
5. **Membership Upgrades**
   Kenaikan member tidak di-trigger secara asinkron; saat pemesanan baru mencapai status `paid`, Service wajib mengecek total transaksi pada `bookings`, dan mengupdate `users.membership_level_id` jika memenuhi ambang `min_transactions`.
