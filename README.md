# Sistem Iuran Warga

REST API untuk pencatatan dan pengelolaan iuran warga berbasis Laravel 10.

## Fitur

- CRUD data iuran warga
- Rekap tunggakan iuran per tahun
- PHPUnit feature tests
- Playwright e2e tests

## Teknologi

- PHP 8.1+
- Laravel 10
- MySQL
- PHPUnit 10
- Playwright

---

## Instalasi

```bash
# Clone repository
git clone https://github.com/username/sistem-iuran-warga.git
cd sistem-iuran-warga

# Install dependencies PHP
composer install

# Install dependencies Node
npm install

# Salin file environment
cp .env.example .env

# Generate app key
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_iuran_warga
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Jalankan migrasi dan seeder
php artisan migrate --seed
```

---

## Menjalankan Aplikasi

```bash
php artisan serve
```

API tersedia di `http://127.0.0.1:8000`.

---

## API Endpoints

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/iuran` | Ambil semua data iuran |
| POST | `/api/iuran` | Tambah data iuran baru |
| GET | `/api/iuran/{id}` | Ambil detail iuran |
| PUT | `/api/iuran/{id}` | Update data iuran |
| DELETE | `/api/iuran/{id}` | Hapus data iuran |
| GET | `/api/iuran/tunggakan/{tahun}` | Rekap tunggakan per tahun |
| GET | `/api/warga` | Ambil semua data warga |

---

## Testing

### PHPUnit (Feature Test)

PHPUnit digunakan untuk menguji endpoint API secara langsung.

```bash
# Jalankan semua test
php artisan test

# Jalankan hanya Feature test
php artisan test --testsuite=Feature

# Jalankan hanya Unit test
php artisan test --testsuite=Unit

# Jalankan dengan output detail
php artisan test --verbose

# Jalankan file test tertentu
php artisan test tests/Feature/IuranApiTest.php
```

> **Catatan:** Test menggunakan `RefreshDatabase`, pastikan konfigurasi database di `.env` sudah benar. Data test akan di-rollback otomatis setelah setiap test berjalan.

Cakupan test yang ada:

| Test | Deskripsi |
|------|-----------|
| `test_create_iuran_successfully` | POST iuran baru, cek response 201 dan data tersimpan di DB |
| `test_update_iuran_status_to_selesai` | PUT update status iuran, cek response 200 dan DB terupdate |

---

### Playwright (E2E Test)

Playwright digunakan untuk menguji alur pengguna secara end-to-end melalui browser.

**Prasyarat:** Install browser Playwright terlebih dahulu (cukup sekali).

```bash
npx playwright install chromium
```

**Jalankan E2E test:**

```bash
# Jalankan semua e2e test (PHP dev server otomatis dijalankan)
npx playwright test

# Jalankan dengan tampilan browser (headed mode)
npx playwright test --headed

# Jalankan file test tertentu
npx playwright test tests/e2e/iuran.spec.js

# Lihat laporan hasil test
npx playwright show-report
```

> **Catatan:** Playwright akan otomatis menjalankan `php -S 127.0.0.1:8000 -t public` sebagai web server. Pastikan port 8000 tidak sedang dipakai proses lain, atau set `reuseExistingServer: true` di `playwright.config.js` jika sudah menjalankan server secara manual.

Cakupan test yang ada:

| Test | Deskripsi |
|------|-----------|
| `User dapat mencatat iuran baru dan melihat notifikasi sukses` | Isi form iuran, submit, verifikasi toast notifikasi dan data muncul di tabel |

---

## Lisensi

MIT
