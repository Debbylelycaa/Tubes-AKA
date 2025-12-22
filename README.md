# Dealytics

  Dealytics merupakan implementasi dari Tugas Besar mata kuliah Analisis Kompleksitas Algoritma untuk menganalisis perbandingan algoritma iteratif dan rekursif dalam mengolah data transaksi e-commerce selama periode promo.

---

## Instalasi dan Konfigurasi

### 1. Clone Repository
Buka terminal/command prompt dan jalankan: 
```bash
git clone https://github.com/Debbylelycaa/Tubes-AKA.git
cd Tubes-AKA-main
```

### 2. Install Dependencies
```bash
composer install
npm install && npm run build
```

### 3. Konfigurasi Environment
Salin dan sesuaikan file env.
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup database
Buat database di DBMS dan jalankan migrasi.
```bash
mysql -u root -p
CREATE DATABASE akatubes;
php artisan migrate
```

### 5. Jalankan aplikasi
Akses aplikasi dengan localhost.
```bash
php artisan serve
```

---

## Susunan Tim

NIM          | Nama            | Username Github
-------------|-----------------| ---------------
103012580050 | Andini Aulia Pasha | dinilia
103012580001 | Debby Lelyca Rohdearni Damanik | Debbylelycaa
103012580018 | Siti Zahrah Alysa Shafiyyah  | Zrlysaa
