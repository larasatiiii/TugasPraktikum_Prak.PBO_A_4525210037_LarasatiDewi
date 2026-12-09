# Coffee Shop API

> **Coffee Shop API** adalah REST API yang dibangun dengan framework Laravel 12 dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola menu, pelanggan, dan pesanan di sebuah coffee shop, termasuk menghitung total harga dan menjaga stok. Endpoint API memberikan respons berupa JSON.

---
## Tim Pengembang

| Nama | NPM | Kontribusi |
|------|-----|------------|
| [Harisa Malfa Liya] | [4525210027] | [ERD, ClassDiagram, dan PPT] |
| [Larasati Dewi] | [4525210037] | [Program Laravel dan README] |
---

## Penjelasan Project

**Aplikasi apa:** Sistem backend coffee shop yang mengelola data menu (kopi, non-kopi, makanan), pelanggan, dan pesanan.

**Untuk siapa:** Admin atau kasir coffee shop, melalui aplikasi frontend atau mobile yang memakai API ini.

**Fitur utama:**

- Tambah, lihat, ubah, dan hapus data menu serta pelanggan
- Pencatatan pesanan dengan total harga otomatis
- Pengelolaan status pesanan (`diproses`, `selesai`, `dibatalkan`) dan stok

**Aturan bisnis yang dijaga:**

1. Pesanan ditolak jika jumlah melebihi stok menu.
2. Stok berkurang saat pesanan dibuat; total harga = harga menu x jumlah.
3. Stok dikembalikan saat pesanan dibatalkan, atau saat pesanan yang belum dibatalkan dihapus.
4. `kode_menu` dan `kode_pelanggan` harus unik.
5. Menghapus menu atau pelanggan ikut menghapus pesanan terkait (cascade).

### Pemenuhan Syarat Teknis

| No | Syarat | Wujud di project |
|----|--------|------------------|
| 1 | Minimal 8 class, satu tanggung jawab | Controller (`MenuController`, `PelangganController`, `PesananController`), Model (`Menu`, `Pelanggan`, `Pesanan`), `PesananService` (logika bisnis), repository (`EloquentMenuRepository`, `EloquentPesananRepository`, `InMemoryMenuRepository`, `InMemoryPesananRepository`), `DatabaseTransactionManager`, `NullTransactionManager`, Factory, dan Seeder |
| 2 | Inheritance dan composition | Inheritance: controller turunan `Controller`, model turunan `Model`, semua custom exception turunan `CoffeeShopException`. Composition: `PesananService` tersusun dari `MenuRepositoryInterface`, `PesananRepositoryInterface`, dan `TransactionManagerInterface` |
| 3 | Interface dengan minimal 2 implementasi | `MenuRepositoryInterface` (`EloquentMenuRepository`, `InMemoryMenuRepository`), `PesananRepositoryInterface` (`EloquentPesananRepository`, `InMemoryPesananRepository`), `TransactionManagerInterface` (`DatabaseTransactionManager`, `NullTransactionManager`) |
| 4 | Enum dengan behavior | `StatusPesanan` (method `label()`, `statusTujuan()`, `dapatBerpindahKe()`, `mengembalikanStokSaatDihapus()`) |
| 5 | Minimal 3 custom exception yang membawa data | `StokTidakCukupException` (nama menu, stok tersedia, jumlah diminta), `DataTidakDitemukanException` (entitas, id), `StatusPesananTidakValidException` (status asal, status tujuan) |
| 6 | Repository pattern dan DI lewat constructor | Repository di `app/Repositories`; `PesananController` menerima `PesananService` lewat constructor, dan `PesananService` menerima repository lewat constructor. Binding interface ke implementasi ada di `AppServiceProvider` |
| 7 | Minimal 8 unit test lulus | 18 test lulus (13 di `tests/Unit`, sisanya di `tests/Feature`) |
| 8 | Class diagram (PlantUML) dan ERD | Di bawah; sumber PlantUML di `docs/diagram/` |

---

## Instalasi

### Prasyarat

- **PHP** >= 8.4.1
- **Composer**
- **MySQL** (melalui Laragon atau XAMPP, nyalakan dulu MySQL-nya)
- **Git**
- **Thunder Client** atau **Postman**

### 1. Clone Repository

```
git clone https://github.com/[username]/[nama-repository].git
cd [nama-repository]
```

### 2. Install Dependensi

```
composer install
```

### 3. Konfigurasi Environment (.env)

Windows (CMD): `copy .env.example .env`

Mac, Linux, Git Bash, atau PowerShell: `cp .env.example .env`

Buat database `coffe_shop`, lalu sesuaikan `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffe_shop
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```
php artisan key:generate
```

### 5. Setup Database

```
php artisan migrate --seed
```

Mengosongkan dan mengisi ulang database:

```
php artisan migrate:fresh --seed
```

### 6. Jalankan Server

```
php artisan serve
```

API dapat diakses di `http://localhost:8000/api/...`.

### 7. Jalankan Test

```
php artisan test
```

> **Perhatian:** test memakai `RefreshDatabase`. Agar data MySQL tidak terhapus, aktifkan baris `DB_CONNECTION` (sqlite) dan `DB_DATABASE` (`:memory:`) di `phpunit.xml`.

---

## Alur Penggunaan

1. Lihat menu lewat `GET /api/menu/get` dan pelanggan lewat `GET /api/pelanggan/get`.
2. Tambah pelanggan baru lewat `POST /api/pelanggan/create`.
3. Buat pesanan lewat `POST /api/pesanan/create`.
4. Ubah status lewat `PATCH /api/pesanan/update/{id}`.
5. Lihat hasilnya lewat `GET /api/pesanan/get`.

---

## Endpoint

Semua request memakai header `Accept: application/json`. Pada respons daftar, hanya satu item yang ditampilkan.

| Method | URL | Deskripsi | Hasil |
|--------|-----|-----------|-------|
| GET | `http://localhost:8000/api/menu/get` | Menampilkan semua menu | **200** `{"status":true,"data":[{"id":1,"kode_menu":"MNU-0001","nama_menu":"Espresso","kategori":"kopi","harga":18000,"stok":30,"created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:31.000000Z"}]}` |
| POST | `http://localhost:8000/api/menu/create` | Menambahkan menu<br>Body: `{"kode_menu":"MNU-0100","nama_menu":"Affogato","kategori":"kopi","harga":28000,"stok":10}` | **201** `{"status":true,"message":"Menu berhasil ditambahkan","data":{"kode_menu":"MNU-0100","nama_menu":"Affogato","kategori":"kopi","harga":28000,"stok":10,"updated_at":"2026-12-08T08:28:34.000000Z","created_at":"2026-12-08T08:28:34.000000Z","id":16}}` |
| PATCH | `http://localhost:8000/api/menu/update/1` | Mengubah menu<br>Body: `{"harga":19000}` | **200** `{"status":true,"message":"Data menu berhasil diperbarui","data":{"id":1,"kode_menu":"MNU-0001","nama_menu":"Espresso","kategori":"kopi","harga":19000,"stok":30,"created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:34.000000Z"}}` |
| DELETE | `http://localhost:8000/api/menu/delete/16` | Menghapus menu | **200** `{"status":true,"message":"Menu berhasil dihapus"}` |
| GET | `http://localhost:8000/api/pelanggan/get` | Menampilkan semua pelanggan | **200** `{"status":true,"data":[{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi Santoso","created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:31.000000Z"}]}` |
| POST | `http://localhost:8000/api/pelanggan/create` | Menambahkan pelanggan<br>Body: `{"kode_pelanggan":"PLG-0100","nama_pelanggan":"Andi Wijaya"}` | **201** `{"status":true,"message":"Pelanggan berhasil ditambahkan","data":{"kode_pelanggan":"PLG-0100","nama_pelanggan":"Andi Wijaya","updated_at":"2026-12-08T08:28:34.000000Z","created_at":"2026-12-08T08:28:34.000000Z","id":17}}` |
| PATCH | `http://localhost:8000/api/pelanggan/update/1` | Mengubah pelanggan<br>Body: `{"nama_pelanggan":"Budi S."}` | **200** `{"status":true,"message":"Data pelanggan berhasil diperbarui","data":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi S.","created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:34.000000Z"}}` |
| DELETE | `http://localhost:8000/api/pelanggan/delete/17` | Menghapus pelanggan | **200** `{"status":true,"message":"Pelanggan berhasil dihapus"}` |
| GET | `http://localhost:8000/api/pesanan/get` | Menampilkan semua pesanan | **200** `{"status":true,"data":[{"id":1,"id_pelanggan":1,"id_menu":1,"jumlah":2,"total_harga":38000,"tanggal_pesan":"2026-12-08T00:00:00.000000Z","status":"diproses","created_at":"2026-12-08T08:28:34.000000Z","updated_at":"2026-12-08T08:28:34.000000Z","pelanggan":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi S.","created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:34.000000Z"},"menu":{"id":1,"kode_menu":"MNU-0001","nama_menu":"Espresso","kategori":"kopi","harga":19000,"stok":28,"created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:34.000000Z"}}]}` |
| POST | `http://localhost:8000/api/pesanan/create` | Membuat pesanan<br>Body: `{"id_pelanggan":1,"id_menu":1,"jumlah":2,"tanggal_pesan":"2026-12-08"}` | **201** `{"status":true,"message":"Pesanan berhasil dicatat","data":{"id_pelanggan":1,"id_menu":1,"jumlah":2,"tanggal_pesan":"2026-12-08T00:00:00.000000Z","total_harga":38000,"status":"diproses","updated_at":"2026-12-08T08:28:34.000000Z","created_at":"2026-12-08T08:28:34.000000Z","id":1,"pelanggan":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi S.","created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:34.000000Z"},"menu":{"id":1,"kode_menu":"MNU-0001","nama_menu":"Espresso","kategori":"kopi","harga":19000,"stok":28,"created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:34.000000Z"}}}` |
| PATCH | `http://localhost:8000/api/pesanan/update/1` | Mengubah status pesanan<br>Body: `{"status":"selesai"}` | **200** `{"status":true,"message":"Data pesanan berhasil diperbarui","data":{"id":1,"id_pelanggan":1,"id_menu":1,"jumlah":2,"total_harga":38000,"tanggal_pesan":"2026-12-08T00:00:00.000000Z","status":"selesai","created_at":"2026-12-08T08:28:34.000000Z","updated_at":"2026-12-08T08:28:34.000000Z","pelanggan":{"id":1,"kode_pelanggan":"PLG-0001","nama_pelanggan":"Budi S.","created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:34.000000Z"},"menu":{"id":1,"kode_menu":"MNU-0001","nama_menu":"Espresso","kategori":"kopi","harga":19000,"stok":28,"created_at":"2026-12-08T08:28:31.000000Z","updated_at":"2026-12-08T08:28:34.000000Z"}}}` |
| DELETE | `http://localhost:8000/api/pesanan/delete/1` | Menghapus pesanan | **200** `{"status":true,"message":"Data pesanan berhasil dihapus"}` |

### Contoh Respons Error

Contoh diambil dengan `APP_DEBUG=false`.

| Kondisi | Method dan URL | Hasil |
|---------|----------------|-------|
| Data tidak ditemukan | PATCH `http://localhost:8000/api/menu/update/999`<br>Body: `{"harga":1}` | **404** `{"message":"No query results for model [App\\Models\\Menu] 999"}` |
| Validasi gagal | POST `http://localhost:8000/api/menu/create`<br>Body: `{}` | **422** `{"message":"The kode menu field is required. (and 4 more errors)","errors":{"kode_menu":["The kode menu field is required."],"nama_menu":["The nama menu field is required."],"kategori":["The kategori field is required."],"harga":["The harga field is required."],"stok":["The stok field is required."]}}` |
| Stok tidak mencukupi | POST `http://localhost:8000/api/pesanan/create`<br>Body: `{"id_pelanggan":1,"id_menu":1,"jumlah":999,"tanggal_pesan":"2026-12-08"}` |**422** `{"status":false,"message":"Stok menu tidak mencukupi","data":{"menu":"Espresso","stok_tersedia":28,"jumlah_diminta":999}}`` |

---

## ERD

![ERD Coffee Shop](docs/erd.png)

---

## Class Diagram

![Class Diagram Coffee Shop](docs/class_diagram.png)

---


