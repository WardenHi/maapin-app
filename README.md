## Tentang Project
Sistem MAAPIN (Mempermudah Alur Akreditasi dan Proses Identifikasi secara Nirkabel) merupakan sistem yang dibuat dengan tujuan mempermudah alur pengisian persyaratan dan identifikasi dalam proses prosedural akreditasi.

## Latar Belakang
Untuk sekarang, sistem akreditasi prodi, yaitu proses mengumpulkan data dan mengidentifikasi aspek-aspek yang relevan belum sampai dilakukan dalam software dan masih dilakukan secara manual.

Sistem akan membantu dengan memudahkan akumulasi dan penyetoran data, identifikasi secara surface level terhadap data, dan permonitoran agar data tidak tercecer dan berada dalam satu tempat.

## Identitas Pembuat
Nama: Rayhan Ilham Rabbani
NIM: 2505584
Jurusan: Pendidikan Ilmu Komputer
Kelas: 3C

## How to run
Dalam terminal:
~~~
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
~~~

## Screenshots
### Landing Page
![alt text](image-ss/image.png)
### Login Page
![alt text](image-ss/image-1.png)
### Sidebar
Sebagai guest
![alt text](image-ss/image-2.png)
Sebagai dosen
![alt text](image-ss/image-3.png)
Sebagai admin
![alt text](image-ss/image-4.png)
### Beranda Page
![alt text](image-ss/image-5.png)
### Page Dokumen Bukti Terverifikasi
![alt text](image-ss/image-7.png)
### Page Profil Dosen
![alt text](image-ss/image-8.png)
### Page Prodi
![alt text](image-ss/image-9.png)
Tambah data
![alt text](image-ss/image-10.png)
### Page Butir Akreditasi
![alt text](image-ss/image-11.png)
Tambah data
![alt text](image-ss/image-12.png)
### Page Dosen
![alt text](image-ss/image-13.png)
Tambah data
![alt text](image-ss/image-14.png)
### Page Tenaga Kependidikan
![alt text](image-ss/image-15.png)
Tambah data
![alt text](image-ss/image-16.png)
### Page Mahasiswa
![alt text](image-ss/image-17.png)
Tambah data
![alt text](image-ss/image-18.png)
### Page Dokumen Bukti
![alt text](image-ss/image-19.png)
Tambah data
![alt text](image-ss/image-20.png)
Page preview (dokumen hanya untuk contoh)
![alt text](image-ss/image-21.png)
### Page Akun Pengguna
![alt text](image-ss/image-22.png)
Tambah data
![alt text](image-ss/image-23.png)
### Page Laporan
![alt text](image-ss/image-24.png)
Fungsi simpan sebagai pdf
![alt text](image-ss/image-25.png)

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
