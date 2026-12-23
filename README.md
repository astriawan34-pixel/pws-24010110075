# Tugas 1 & 2 Pemrograman Web Service


- **Nama:** (ASTRIAWAN)
- **NIM:** 24010110075

## Perhitungan Nomor Provinsi

```
Nomor provinsi = (dua digit terakhir NIM mod 38) + 1
NIM 24010110075 -> 75 mod 38 = 37 -> 37 + 1 = 38
```

Nomor 38 adalah **Papua Barat Daya** (kode Kemendagri 96). Kode singkatan di seeder: `PBD`.

## Cara Menjalankan

1. Nyalakan MySQL di XAMPP.
2. Jalankan perintah berikut:

```
composer install
cp .env.example .env
php artisan key:generate
```

3. Atur database di `.env`:

```
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webservice-laravel
DB_USERNAME=root
DB_PASSWORD=
```

4. Buat tabel dan isi data awal, lalu jalankan server:

```
php artisan migrate:fresh --seed
php artisan serve
```

API berjalan di `http://127.0.0.1:8000`. Semua request memakai header `Accept: application/json`.

## Data Seeder

| Tabel | Isi |
|---|---|
| provinces | NTB, NTT, dan Papua Barat Daya (PBD) |
| cities | 4 kota/kabupaten milik Papua Barat Daya: 96.71 Kota Sorong, 96.01 Kabupaten Sorong, 96.02 Kabupaten Sorong Selatan, 96.03 Kabupaten Raja Ampat |
| districts | 2 kecamatan untuk setiap kota (total 8) |

Seeder berjalan berurutan dari induk ke anak lewat `DatabaseSeeder`: `ProvinceSeeder`, `CitySeeder`, `DistrictSeeder`.

## Endpoint Province

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /api/provinces | Daftar provinsi, paginasi 10 per halaman | 200 |
| GET | /api/provinces/{province} | Detail provinsi | 200 / 404 |
| POST | /api/provinces | Tambah provinsi | 201 / 422 |
| PUT / PATCH | /api/provinces/{province} | Ubah provinsi | 200 / 422 |
| DELETE | /api/provinces/{province} | Hapus provinsi (soft delete). Ditolak jika masih punya kota | 204 / 409 |

## Endpoint City

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /api/cities | Daftar kota, paginasi 10 per halaman, urut berdasarkan `code` | 200 |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi, paginasi dan urutan sama | 200 / 404 |
| GET | /api/cities/{city} | Detail kota beserta data induknya (`province`) | 200 / 404 |
| POST | /api/cities | Tambah kota | 201 / 422 |
| PUT / PATCH | /api/cities/{city} | PUT wajib lengkap, PATCH boleh sebagian | 200 / 422 |
| DELETE | /api/cities/{city} | Hapus kota (soft delete). Ditolak jika masih punya kecamatan | 204 / 409 |

Validasi City (422 jika gagal):

| Field | Aturan |
|---|---|
| province_id | wajib, integer, harus ada di tabel `provinces` dan belum dihapus |
| code | wajib, string, maks 10, tidak boleh kembar (kode milik sendiri boleh dikirim ulang saat mengubah data) |
| name | wajib, string, maks 100 |

## Endpoint District

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /api/districts | Daftar kecamatan, paginasi 10 per halaman, urut berdasarkan `code` | 200 |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota, paginasi dan urutan sama | 200 / 404 |
| GET | /api/districts/{district} | Detail kecamatan beserta data induknya (`city`) | 200 / 404 |
| POST | /api/districts | Tambah kecamatan | 201 / 422 |
| PUT / PATCH | /api/districts/{district} | PUT wajib lengkap, PATCH boleh sebagian | 200 / 422 |
| DELETE | /api/districts/{district} | Hapus kecamatan (soft delete) | 204 |

Validasi District (422 jika gagal):

| Field | Aturan |
|---|---|
| city_id | wajib, integer, harus ada di tabel `cities` dan belum dihapus |
| code | wajib, string, maks 10, tidak boleh kembar (kode milik sendiri boleh dikirim ulang saat mengubah data) |
| name | wajib, string, maks 100 |

## Aturan Penghapusan (409)

| Request | Kondisi | Respons |
|---|---|---|
| DELETE /api/provinces/{province} | Provinsi masih punya kota | `{ "message": "Province still has cities." }` |
| DELETE /api/cities/{city} | Kota masih punya kecamatan | `{ "message": "City still has districts." }` |

## Format Respons Error

| Kondisi | Status | Respons |
|---|---|---|
| ID tidak ditemukan | 404 | `{ "message": "Data not found." }` |
| URL tidak ditemukan | 404 | `{ "message": "Endpoint not found." }` |
| Method tidak didukung | 405 | `{ "message": "The POST method is not supported..." }` |
| Validasi gagal | 422 | `{ "message": "...", "errors": { ... } }` |

## Struktur Tabel

| Tabel | Kolom |
|---|---|
| provinces | id, code (unik, maks 10), name (maks 50), timestamps, deleted_at |
| cities | id, province_id (FK), code (unik, maks 10), name (maks 100), timestamps, deleted_at |
| districts | id, city_id (FK), code (unik, maks 10), name (maks 100), timestamps, deleted_at |

## Tugas 3: JWT dan Hak Akses

### Akun uji
| Email | Password | Peran |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Tabel hak akses
| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | boleh |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | boleh | boleh |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | boleh |

Gate: `manage-provinces` (admin), `manage-regions` (admin dan operator), `restore-regions` (admin).

### Contoh respons restore berhasil (200)
```json
{ "data": { "id": 5, "province_id": 3, "code": "99.99", "name": "Kota Uji", ... } }
```

### Contoh respons restore ditolak (409)
```json
{ "message": "Province is deleted." }
```

### Menjalankan dari clone baru
```
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
```