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