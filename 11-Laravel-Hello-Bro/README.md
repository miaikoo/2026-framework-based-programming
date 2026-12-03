# Tugas 11 PBKK — Hello Bro dengan Laravel

Aplikasi Laravel sederhana yang menampilkan **Hello Bro!** di halaman utama. Dibuat dengan **Laravel 13** dan **PHP 8.5**.

![Hello Bro](screenshots/01-hello-bro.png)

## 1. Membuat proyek

Butuh PHP dan [Composer](https://getcomposer.org/).

```bash
composer create-project laravel/laravel hello-bro
cd hello-bro
```

## 2. Route — `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('hello');
});
```

Alamat `/` menampilkan view bernama `hello`.

## 3. View — `resources/views/hello.blade.php`

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hello Bro</title>
</head>
<body>
    <h1>Hello Bro!</h1>
    <p>Laravel {{ app()->version() }}</p>
</body>
</html>
```

`{{ ... }}` adalah sintaks Blade untuk mencetak nilai. Di sini dipakai untuk menampilkan versi Laravel.

## 4. Menjalankan

```bash
php artisan serve
```

Buka http://127.0.0.1:8000

Jika proyek di-clone dari GitHub, folder `vendor/` dan file `.env` tidak ikut, jadi siapkan dulu:

```bash
cd hello-bro
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan serve
```

## Alur

Browser membuka `/` → route di `web.php` → view `hello.blade.php` → HTML dikirim ke browser.
