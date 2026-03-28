# Platinum Drive — Laravel Dashboard Template

A full-featured file management dashboard built with **Laravel 12**, **Tailwind CSS v4**, and **Alpine.js**.

## Stack

- **Backend:** PHP 8.2+ / Laravel 12
- **Frontend:** Tailwind CSS v4 (Vite) + Alpine.js (bundled via npm)
- **Icons:** Lucide (bundled via npm — no CDN)
- **Database:** MySQL (XAMPP compatible)
- **UI Direction:** RTL Arabic-first

## Features

- 🌙 Dark / Light / System theme (OKLCH color system)
- 🔐 Session-based authentication (login, register, 2FA view)
- 📁 File & folder management pages (grid/list view toggle)
- 🔍 Search with type and sort filters
- ⭐ Favorites, 🗑️ Trash, 📤 Upload, 🔗 Shared files
- 👤 Profile, ⚙️ Settings, 🔔 Notifications
- 🛡️ Admin panel (role-based gate)
- 📱 Fully responsive (mobile sidebar overlay)

## Pages

| Route | Page |
|-------|------|
| `/login` | Login |
| `/` | Dashboard |
| `/files` | File Manager |
| `/search` | Search |
| `/upload` | Upload |
| `/favorites` | Favorites |
| `/shared` | Shared Files |
| `/trash` | Trash |
| `/profile` | Profile |
| `/settings` | Settings |
| `/notifications` | Notifications |
| `/admin` | Admin Panel |

## Setup

```bash
# 1. Install PHP dependencies
composer install

# 2. Install JS dependencies and build assets
npm install && npm run build

# 3. Copy environment file and generate key
cp .env.example .env
php artisan key:generate

# 4. Configure your database in .env
DB_DATABASE=platinum_drive
DB_USERNAME=root
DB_PASSWORD=

# 5. Run migrations and seed default users
php artisan migrate --seed

# 6. Start the dev server
php artisan serve
```

## Default Users

| Email | Password | Role |
|-------|----------|------|
| admin@platinum.com | password | Admin |
| user@platinum.com | password | User |

## Reusable Blade Components

| Component | Description |
|-----------|-------------|
| `<x-sidebar />` | RTL fixed sidebar with nav links |
| `<x-header />` | Sticky header with search, theme, user menu |
| `<x-modal />` | Generic dialog with backdrop and transitions |
| `<x-upload-zone />` | Drag-and-drop upload with per-file progress |
| `<x-toast-container />` | Alpine-powered toast notifications |
| `<x-storage-stats />` | SVG donut storage chart |
| `<x-file-card />` | File card (grid/list) |
| `<x-folder-card />` | Folder card (grid/list) |
| `<x-theme-switcher />` | Light/Dark/System dropdown |
| `<x-notification-menu />` | Notification bell dropdown |

## License

MIT
