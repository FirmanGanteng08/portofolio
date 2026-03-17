# Firman Dwi Nugraha — Portfolio Website

Portfolio profesional dengan Laravel 11, Three.js, animasi 3D, parallax scrolling, dan admin dashboard.

---

## Cara Menjalankan Project

### 1. Clone & Install Dependencies

```bash
# Masuk ke folder project
cd portfolio

# Install PHP dependencies
composer install
```

### 2. Setup Environment

```bash
# Copy file .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

**Edit `.env` sesuai konfigurasi database:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Buat Database

Buat database MySQL bernama `portfolio_db`:

```sql
CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Migrate & Seed

```bash
php artisan migrate --seed
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Jalankan Server

```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## Akun Admin

| Field    | Value                  |
|----------|------------------------|
| Email    | admin@portfolio.dev    |
| Password | admin123               |
| URL      | /admin/login           |

---

## Struktur Project

```
portfolio/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── ContactController.php
│   │   │   └── Admin/
│   │   │       ├── AuthController.php
│   │   │       ├── DashboardController.php
│   │   │       ├── ProjectController.php
│   │   │       └── MessageController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Project.php
│   │   ├── Message.php
│   │   └── Skill.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/style.css          ← Semua CSS (pure CSS, tanpa framework)
│   └── js/
│       ├── script.js           ← Animasi, interaksi, parallax
│       └── three-scene.js      ← Animasi 3D neural network
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php       ← Layout utama portfolio
│   │   └── admin.blade.php     ← Layout admin dashboard
│   ├── home.blade.php          ← Halaman portfolio utama
│   └── admin/
│       ├── login.blade.php
│       ├── dashboard.blade.php
│       ├── projects/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       └── messages/
│           ├── index.blade.php
│           └── show.blade.php
└── routes/
    └── web.php
```

---

## Fitur

### Portfolio (Public)
- **Hero Section** — Three.js neural network particles + floating geometries
- **Typing Animation** — Role switching dengan cursor effect
- **Parallax Scrolling** — Background parallax saat scroll
- **About Section** — Profil dengan animated code card
- **Skills** — Animated progress bars + tech orbit + category tabs
- **Projects** — 3D card tilt + hover glow + filter by category
- **Project Modal** — Popup detail project
- **Contact Form** — AJAX submission + real-time validation
- **Smooth Scroll** — Navigation scroll halus
- **Scroll Reveal** — Elemen muncul saat di-scroll
- **Mobile Responsive** — Semua section responsive

### Admin Dashboard
- Login admin dengan proteksi middleware
- Dashboard dengan statistik (projects, messages)
- CRUD projects dengan upload gambar
- Inbox pesan masuk dengan tanda read/unread

---

## Tech Stack

| Layer     | Technology              |
|-----------|-------------------------|
| Backend   | Laravel 11 (PHP 8.2+)   |
| Database  | MySQL                   |
| Frontend  | Blade Templates         |
| Styling   | Pure CSS (no framework) |
| Animation | Three.js, JavaScript    |
| Font      | Space Grotesk           |

---

## Tips Tambahan

Untuk menambah foto profil, ganti placeholder di `resources/views/home.blade.php`, bagian `profile-img-placeholder`. Simpan foto ke `public/images/profile.jpg` dan update HTML-nya.

Untuk mengubah warna tema, edit CSS variables di `public/css/style.css`:
```css
:root {
    --accent-cyan:   #00d4ff;   /* Warna utama cyan  */
    --accent-purple: #7b2fff;   /* Warna utama purple */
    --accent-pink:   #ff2d78;   /* Warna aksen pink  */
}
```
