# Timbang Merah - Panduan Konfigurasi Environment

Aplikasi ini menggunakan CodeIgniter 3 dengan dukungan kompatibilitas PHP 8.4 dan pemisahan environment antara **Localhost (Development)** dan **Production (Live Server)**.

---

## Cara Kerja Pendeteksian Environment

Aplikasi secara default menggunakan sistem **Pendeteksian Otomatis (Automatic Detection)** yang didefinisikan di dalam file `index.php`. Anda tidak perlu mengubah kode apa pun saat memindahkan file dari komputer local (WampServer) ke server production, karena sistem akan mendeteksi sendiri host yang sedang diakses.

| Environment | Kondisi Pemicu | Base URL | Database Password | Error Reporting |
| :--- | :--- | :--- | :--- | :--- |
| **`development` (Local)** | Diakses via `localhost`, `127.0.0.1`, atau via CLI | `http://localhost/` | *Empty* (`""`) | Aktif (`display_errors = 1`) |
| **`production` (Live)** | Diakses via domain lain/IP publik | `https://simanap.rsudkotajambi.id/timbangmerah/` | `Rsudham01` | Nonaktif (`display_errors = 0`) |

---

## Cara Mengubah / Memaksa Environment ke Production

Jika Anda ingin memaksa environment secara manual, ada 3 cara yang bisa digunakan:

### Cara 1: Menggunakan Variabel Lingkungan Server (Sangat Direkomendasikan)
Metode ini adalah praktik terbaik karena Anda tidak perlu mengubah file PHP dalam project.

1. Buka file `.htaccess` di root directory project Anda.
2. Tambahkan baris berikut di baris paling bawah untuk memaksa menjadi **production**:
   ```apache
   SetEnv CI_ENV production
   ```
   *(Atau ubah menjadi `SetEnv CI_ENV development` jika ingin memaksa mode local/development).*

---

### Cara 2: Mengubah Secara Manual di `index.php` (Hardcode)
Jika Anda ingin menonaktifkan deteksi otomatis dan menguncinya langsung di dalam kode:

1. Buka file [index.php](file:///c:/wamp64/www/timbangmerah/index.php).
2. Temukan blok kode berikut (mulai sekitar baris 56):
   ```php
   if (isset($_SERVER['CI_ENV']))
   {
       define('ENVIRONMENT', $_SERVER['CI_ENV']);
   }
   else
   {
       // Automatically detect environment based on hostname or CLI
       if (isset($_SERVER['HTTP_HOST']) && ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1' || $_SERVER['HTTP_HOST'] === '[::1]'))
       {
           define('ENVIRONMENT', 'development');
       }
       ...
   }
   ```
3. Ganti seluruh blok di atas menjadi satu baris berikut untuk mengunci environment ke **production**:
   ```php
   define('ENVIRONMENT', 'production');
   ```

---

### Cara 3: Konfigurasi Virtual Host (Apache / WampServer)
Jika Anda menggunakan Virtual Host pada Apache web server Anda, Anda dapat menambahkan arahan lingkungan langsung ke konfigurasi virtual host:
```apache
<VirtualHost *:80>
    DocumentRoot "c:/wamp64/www/timbangmerah"
    ServerName timbangmerah.local
    
    # Memaksa environment tertentu
    SetEnv CI_ENV production
</VirtualHost>
```

---

## Lokasi File Konfigurasi Environment

Masing-masing konfigurasi disimpan secara terpisah sesuai dengan nama environment-nya di folder `application/config/`:

* **Development (Localhost)**
  * Base URL: [config.php](file:///c:/wamp64/www/timbangmerah/application/config/development/config.php)
  * Database: [database.php](file:///c:/wamp64/www/timbangmerah/application/config/development/database.php)
* **Production**
  * Base URL: [config.php](file:///c:/wamp64/www/timbangmerah/application/config/production/config.php)
  * Database: [database.php](file:///c:/wamp64/www/timbangmerah/application/config/production/database.php)

---

## Tech Stack Frontend

### 🅱️ Bootstrap

Aplikasi ini menggunakan **Bootstrap 4** (via AdminLTE 3).

```html
<!-- Bootstrap 4 -->
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
```

Plugin DataTables yang dipakai juga varian Bootstrap 4:
- `dataTables.bootstrap4.min.js`
- `responsive.bootstrap4.min.js`
- `buttons.bootstrap4.min.js`

### 🎨 CSS

Terdapat **3 lapisan CSS** yang digunakan:

| Layer | Keterangan |
| :--- | :--- |
| **AdminLTE 3** | Template admin berbasis Bootstrap 4. Menggunakan class seperti `login-page`, `card-outline`, `main-sidebar`, `content-wrapper`, dll. |
| **[src/css/style.css](file:///c:/wamp64/www/timbangmerah/src/css/style.css)** | Custom CSS buatan sendiri — override premium di atas AdminLTE |
| **Font: Plus Jakarta Sans** | Google Font modern via `font-family: 'Plus Jakarta Sans'` |

### Highlights `src/css/style.css`

- **CSS Custom Properties / Variables**
  ```css
  :root {
      --primary-color: #6366f1;  /* Indigo/Violet */
      --sidebar-bg: #0f172a;     /* Dark sidebar */
  }
  ```
- **Glassmorphism navbar** — `backdrop-filter: blur(12px)`
- **Dark Mode support** — class `.dark-mode` dari AdminLTE 3
- **Select2, DataTables, Toastr** styling override
- Plugin tambahan: **Select2**, **DataTables**, **Toastr**, **iCheck**
