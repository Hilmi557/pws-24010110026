# REST API Wilayah Laravel

## Identitas Mahasiswa

| Keterangan         | Informasi             |
| ------------------ | --------------------- |
| Nama               | Hilmi Syakbana        |
| NIM                | 24010110026           |
| Mata Kuliah        | Praktikum Web Service |
| Framework          | Laravel 13            |
| Bahasa Pemrograman | PHP                   |

## Deskripsi Proyek

Proyek ini merupakan implementasi REST API pengelolaan data wilayah administratif menggunakan framework Laravel.

API menyediakan tiga sumber data utama, yaitu:

1. **Province**: Mengelola data provinsi.
2. **City**: Mengelola data kabupaten/kota beserta relasinya dengan provinsi.
3. **District**: Mengelola data kecamatan beserta relasinya dengan kabupaten/kota.

API mendukung operasi CRUD (Create, Read, Update, Delete), validasi data, relasi antartabel, pagination, soft delete, autentikasi JWT, dan pembatasan hak akses berdasarkan role pengguna.

## Penentuan Provinsi Berdasarkan NIM

Penentuan provinsi dilakukan menggunakan dua digit terakhir NIM dengan rumus:

`(26 mod 38) + 1 = 27`

Berdasarkan hasil perhitungan tersebut, provinsi yang diperoleh adalah **Sulawesi Selatan** dengan kode provinsi **73**.

## Teknologi yang Digunakan

- PHP 8.5
- Laravel 13
- MySQL
- Composer
- JWT Authentication
- Postman
- Git dan GitHub

## Instalasi dan Menjalankan Proyek

1. Clone repository:

   ```bash
   git clone https://github.com/Hilmi557/pws-24010110026.git
   ```
2. Masuk ke direktori proyek:

   ```bash
   cd pws-24010110026
   ```
3. Install dependency:

   ```bash
   composer install
   ```
4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Pada Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```
5. Buat application key:

   ```bash
   php artisan key:generate
   ```
6. Buat JWT secret:

   ```bash
   php artisan jwt:secret
   ```
7. Sesuaikan konfigurasi database pada file `.env`.
8. Jalankan migrasi dan seeder:

   ```bash
   php artisan migrate --seed
   ```
9. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

API dapat diakses melalui:

`http://127.0.0.1:8000/api`

## Daftar Endpoint API

Semua endpoint menggunakan prefix `/api`.

### 1. Province

| Method    | Endpoint                         | Fungsi                                |
| --------- | -------------------------------- | ------------------------------------- |
| GET       | `/provinces`                   | Menampilkan seluruh provinsi          |
| POST      | `/provinces`                   | Menambahkan provinsi                  |
| GET       | `/provinces/{province}`        | Menampilkan detail provinsi           |
| PUT/PATCH | `/provinces/{province}`        | Memperbarui provinsi                  |
| DELETE    | `/provinces/{province}`        | Menghapus provinsi                    |
| GET       | `/provinces/{province}/cities` | Menampilkan kota berdasarkan provinsi |

### 2. City

| Method    | Endpoint                     | Fungsi                                 |
| --------- | ---------------------------- | -------------------------------------- |
| GET       | `/cities`                  | Menampilkan seluruh kota               |
| POST      | `/cities`                  | Menambahkan kota                       |
| GET       | `/cities/{city}`           | Menampilkan detail kota                |
| PUT/PATCH | `/cities/{city}`           | Memperbarui kota                       |
| DELETE    | `/cities/{city}`           | Menghapus kota                         |
| GET       | `/cities/{city}/districts` | Menampilkan kecamatan berdasarkan kota |
| POST      | `/cities/{id}/restore`     | Memulihkan data kota yang dihapus      |

### 3. District

| Method    | Endpoint                    | Fungsi                                 |
| --------- | --------------------------- | -------------------------------------- |
| GET       | `/districts`              | Menampilkan seluruh kecamatan          |
| POST      | `/districts`              | Menambahkan kecamatan                  |
| GET       | `/districts/{district}`   | Menampilkan detail kecamatan           |
| PUT/PATCH | `/districts/{district}`   | Memperbarui kecamatan                  |
| DELETE    | `/districts/{district}`   | Menghapus kecamatan                    |
| POST      | `/districts/{id}/restore` | Memulihkan data kecamatan yang dihapus |

## Ketentuan API

- Data ditampilkan menggunakan pagination sebanyak 10 data per halaman.
- Data kota memiliki relasi dengan provinsi.
- Data kecamatan memiliki relasi dengan kota.
- Validasi dilakukan menggunakan Form Request.
- API Resource digunakan untuk mengatur format respons JSON.
- Penghapusan data menggunakan mekanisme Soft Delete.
- Kota yang masih memiliki kecamatan tidak dapat dihapus.
- Provinsi yang masih memiliki kota tidak dapat dihapus.
- Penghapusan data induk yang masih memiliki data anak menghasilkan HTTP `409 Conflict`.
- Data yang tidak ditemukan menghasilkan HTTP `404 Not Found`.
- Data yang tidak memenuhi validasi menghasilkan HTTP `422 Unprocessable Content`.

## Keamanan API dengan JWT dan Hak Akses (Tugas 3)

### 1. Autentikasi JWT

API menggunakan JSON Web Token (JWT) untuk mengamankan endpoint wilayah.

Endpoint autentikasi:

| Method | Endpoint          | Fungsi                      |
| ------ | ----------------- | --------------------------- |
| POST   | `/auth/login`   | Login dan mendapatkan token |
| POST   | `/auth/logout`  | Logout                      |
| GET    | `/auth/me`      | Melihat informasi pengguna  |
| POST   | `/auth/refresh` | Memperbarui token           |

Setiap request ke endpoint wilayah wajib menggunakan Bearer Token, kecuali endpoint login dan refresh.

### 2. Akun Pengguna

Berikut akun yang digunakan untuk pengujian:

| Role     | Email                | Password    |
| -------- | -------------------- | ----------- |
| Admin    | admin@example.com    | admin123    |
| Operator | operator@example.com | operator123 |
| User     | user@example.com     | user123     |

### 3. Pembagian Hak Akses

| Aktivitas                        | Admin | Operator | User  |
| -------------------------------- | ----- | -------- | ----- |
| Melihat Province, City, District | Ya    | Ya       | Ya    |
| Mengelola Province               | Ya    | Tidak    | Tidak |
| Mengelola City                   | Ya    | Ya       | Tidak |
| Mengelola District               | Ya    | Ya       | Tidak |
| Restore City dan District        | Ya    | Tidak    | Tidak |

### 4. Gate dan Middleware

API menggunakan tiga Gate untuk mengatur hak akses pengguna:

- `manage-provinces`: hanya Admin yang dapat mengelola data Province.
- `manage-regions`: Admin dan Operator dapat mengelola data City dan District.
- `restore-regions`: hanya Admin yang dapat melakukan restore City dan District.

Middleware `auth:api` digunakan untuk melindungi seluruh endpoint wilayah agar hanya dapat diakses oleh pengguna yang memiliki token JWT valid.

### 5. Endpoint Restore

Fitur restore digunakan untuk memulihkan data yang sebelumnya dihapus menggunakan Soft Delete.

| Method | Endpoint                    | Fungsi                   |
| ------ | --------------------------- | ------------------------ |
| POST   | `/cities/{id}/restore`    | Memulihkan data City     |
| POST   | `/districts/{id}/restore` | Memulihkan data District |

Kedua endpoint hanya dapat diakses oleh Admin.

Sebelum melakukan restore, sistem memeriksa status data induk. Jika data induk masih terhapus, sistem memberikan respons `409 Conflict`.

### 6. Contoh Respons API

**Berhasil (200 OK)**

Data berhasil dipulihkan oleh Admin.

**Tidak memiliki hak akses (403 Forbidden)**

```json
{
  "message": "This action is unauthorized."
}
```

**Belum login atau token tidak valid (401 Unauthorized)**

```json
{
  "message": "Unauthenticated."
}
```

**Data induk masih terhapus (409 Conflict)**

Contoh respons ketika City masih terhapus saat melakukan restore District:

```json
{
  "message": "City is deleted."
}
```

### 7. Pengujian API Tugas 3

Pengujian dilakukan menggunakan Postman, meliputi:

- Login menggunakan akun Admin, Operator, dan User.
- Pengujian autentikasi JWT.
- Pengujian akses baca untuk ketiga role.
- Pengujian hak akses pengelolaan Province.
- Pengujian hak akses pengelolaan City dan District.
- Pengujian restore City dan District oleh Admin.
- Pengujian penolakan restore oleh Operator.
- Pengujian penolakan restore oleh User.
- Pengujian akses tanpa token.
- Pemeriksaan middleware pada seluruh route API.

## Pengujian API Tugas 1 dan 2

Pengujian endpoint dilakukan menggunakan Postman, meliputi:

- GET seluruh data dan detail data.
- GET data berdasarkan relasi induk.
- POST data baru.
- Validasi data duplikat.
- Validasi foreign key.
- PUT untuk pembaruan seluruh data.
- PATCH untuk pembaruan sebagian data.
- DELETE menggunakan Soft Delete.
- Pengujian pembatasan penghapusan data induk.

## Repository GitHub

Repository proyek:

https://github.com/Hilmi557/pws-24010110026

## Penutup

Proyek ini dibuat sebagai bagian dari tugas Praktikum Web Service untuk menerapkan konsep REST API menggunakan framework Laravel.

Melalui proyek ini diterapkan berbagai konsep pengembangan web service, meliputi routing, controller, model, migration, seeder, Form Request, API Resource, relasi database, pagination, soft delete, autentikasi JWT, middleware, Gate, serta pembatasan hak akses berdasarkan role pengguna.

Pengujian dilakukan menggunakan Postman untuk memastikan setiap endpoint berjalan sesuai fungsi dan hak akses yang telah ditentukan.
