# 🛒 KasirWEB — Laravel POS System

KasirWEB adalah aplikasi **Point of Sale (POS)** berbasis Laravel untuk manajemen penjualan toko/minimarket sederhana.

---

## 🚀 Fitur Utama

| Fitur | Deskripsi |
|---|---|
| 🔐 Login & Role Management | Dua role: Admin dan Kasir |
| 📦 Manajemen Produk | CRUD produk lengkap |
| 🧾 Sistem Kasir | Cart, scan barcode, tambah manual |
| 💰 Checkout Otomatis | Hitung total & kembalian |
| 🖨️ Cetak Struk | Print struk transaksi |
| 👥 Manajemen User | Khusus Admin |
| 📊 Dashboard Statistik | Ringkasan penjualan harian |
| 📱 Responsive UI | Mendukung Desktop & Mobile |

---

## 🧑‍💻 Tech Stack

- **Backend:** Laravel 10+, PHP 8+
- **Database:** MySQL
- **Frontend:** Bootstrap 5, Blade Template
- **Lainnya:** JavaScript (Fetch API)

---

## 📁 Struktur Project

```
app/
├── Http/
│   └── Controllers/
│       ├── CashierController.php
│       ├── ProductController.php
│       ├── UserController.php
│       └── DashboardController.php
├── Models/
│   ├── User.php
│   ├── Product.php
│   ├── Transaction.php
│   └── TransactionItem.php

resources/
└── views/
    ├── layouts/
    │   ├── app.blade.php
    │   └── menu.blade.php
    ├── cashier/
    │   ├── index.blade.php
    │   └── receipt.blade.php
    ├── products/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── users/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    └── dashboard.blade.php

routes/
├── web.php
└── auth.php

database/
└── migrations/
    ├── users_table.php
    ├── products_table.php
    ├── transactions_table.php
    └── transaction_items_table.php
```

---

## ⚙️ Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/rhalexanderk/KasirWEB.git
cd KasirWEB
```

### 2. Install Dependency

```bash
composer install
npm install
npm run build
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_DATABASE=kasirweb
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan migrasi dan seeder:

```bash
php artisan migrate
php artisan db:seed
```

### 5. Jalankan Project

```bash
php artisan serve
```

Buka di browser: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 👤 Default Login

> Tersedia setelah menjalankan `php artisan db:seed`

| Field | Value |
|---|---|
| Email | `admin@mail.com` |
| Password | `password` |

---

## 🔐 Role & Akses

| Role | Akses |
|---|---|
| **Admin** | Dashboard, Produk, User, Laporan (full access) |
| **Cashier** | Halaman Kasir saja |

---

## 🧾 Fitur Kasir

- Scan barcode produk
- Tambah produk secara manual
- Keranjang belanja (cart)
- Checkout otomatis
- Hitung total & kembalian
- Cetak struk di tab baru

---

## 📊 Dashboard

Menampilkan ringkasan:

- Total penjualan hari ini
- Jumlah transaksi
- Total produk terdaftar
- Total pengguna
- Aktivitas transaksi terakhir

---

## 👨‍💻 Developer

**Reinhard Alexander**

---

## ⭐ Lisensi

Project ini bebas digunakan untuk keperluan **pembelajaran dan pengembangan pribadi**.
