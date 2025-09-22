# Technical Test

Dokumentasi ini menjelaskan informasi dasar mengenai aplikasi, mulai dari username-password default dan panduan singkat penggunaan.

Template menggunakan https://github.com/themeselection/materio-vuetify-vuejs-laravel-admin-template-free

![Login Page](docs/login-page.png)
![Dashboard](docs/dashboard.png)

## Daftar Username & Password Default

| Role          | Username (Email)        | Password     |
|---------------|-------------------------|--------------|
| administrator | administrator@test.com  | password     |
| dokter        | dokter@test.com         | password     |
| apoteker      | apoteker@test.com       | password     |


## Panduan Penggunaan Aplikasi

### Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/dwardiansah/mini-project-rsdelta
   cd mini-project-rsdelta

2. Install dependency:

   ```bash
   composer install
   pnpm install && pnpm run dev

3. Buat file .env:

   ```bash
   cp .env.example .env

4. Atur konfigurasi database di .env:

   ```bash
   DB_DATABASE=db_miniproject_rsdelta
   DB_USERNAME=root
   DB_PASSWORD=

5. Key Generate dan Migrate Database:

   ```bash
   php artisan key:generate
   php artisan migrate --seed


## Developer
- Nama: Dwi Wardiansah
- Email: dwi.wardiansah@gmail.com
- GitHub: https://github.com/dwardiansah
