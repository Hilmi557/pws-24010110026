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

API mendukung operasi CRUD (Create, Read, Update, Delete), validasi data, relasi antartabel, pagination, serta soft delete.

## Penentuan Provinsi Berdasarkan NIM

Penentuan provinsi dilakukan menggunakan dua digit terakhir NIM dengan rumus:

`(26 mod 38) + 1 = 27`

Berdasarkan hasil perhitungan tersebut, provinsi yang diperoleh adalah **Sulawesi Selatan** dengan kode provinsi **73**.

## Teknologi yang Digunakan

- PHP 8.5
- Laravel 13
- MySQL
- Composer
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

   Pada Windows PowerShell, dapat menggunakan:

   ```powershell
   Copy-Item .env.example .env
   ```
5. Buat application key:

   ```bash
   php artisan key:generate
   ```
6. Sesuaikan konfigurasi database pada file `.env`.
7. Jalankan migrasi dan seeder:

   ```bash
   php artisan migrate --seed
   ```
8. Jalankan server Laravel:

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

### 3. District

| Method    | Endpoint                  | Fungsi                        |
| --------- | ------------------------- | ----------------------------- |
| GET       | `/districts`            | Menampilkan seluruh kecamatan |
| POST      | `/districts`            | Menambahkan kecamatan         |
| GET       | `/districts/{district}` | Menampilkan detail kecamatan  |
| PUT/PATCH | `/districts/{district}` | Memperbarui kecamatan         |
| DELETE    | `/districts/{district}` | Menghapus kecamatan           |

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

## Pengujian API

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

Proyek ini dibuat sebagai bagian dari tugas praktikum Web Service untuk menerapkan konsep REST API menggunakan Laravel, termasuk routing, controller, model, migration, seeder, Form Request, API Resource, relasi database, serta pengujian endpoint menggunakan Postman.
