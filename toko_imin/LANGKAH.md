# Langkah Pengerjaan (Laragon, PHP 8.2+)

1. Buat proyek (Terminal Laragon, di folder C:\laragon\www):
   composer create-project laravel/laravel:^12.0 toko_namasiswa
   cd toko_namasiswa

2. Buat database `db_toko` (HeidiSQL / phpMyAdmin), lalu edit .env:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_toko
   DB_USERNAME=root
   DB_PASSWORD=

   (Opsional, agar tidak error tabel sessions/cache) ubah juga:
   SESSION_DRIVER=file
   CACHE_STORE=file
untuk membuat databasenya
   <!-- mysql -u root -e "CREATE DATABASE db_toko CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" -->
cara melihat databasenya
<!-- mysql -u root -e "SHOW DATABASES;" -->
3. Migration:
   php artisan make:migration create_products_table
   -> isi dengan file database/migrations/..._create_products_table.php
   php artisan migrate

4. Model     : php artisan make:model Product        (isi app/Models/Product.php)
5. Controller: php artisan make:controller ProductController --resource
   -> isi dengan app/Http/Controllers/ProductController.php
6. Route     : ganti isi routes/web.php
7-14. Salin folder resources/views/layouts dan resources/views/products
15. Flash message sudah ada di layouts/app.blade.php
16. Jalankan: php artisan serve  -> buka http://127.0.0.1:8000
