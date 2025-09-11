# Laporan Modul 1: Perkenalan Laravel
**Mata Kuliah:** Workshop Web Lanjut  
**Nama:** Arini Safitri  
**NIM:** 2024573010011  
**Kelas:** TI-2B  

---

## Abstrak 
Laporan ini membahas pengenalan Laravel, sebuah framework PHP berbasis MVC (Model-View-Controller) yang memisahkan logika, tampilan, dan data. Tujuannya adalah memberikan pemahaman dasar tentang Laravel, fitur-fiturnya, serta alasan mengapa Laravel cocok untuk membangun aplikasi web modern.

---

## 1. Pendahuluan
Laravel adalah framework PHP open-source untuk membangun aplikasi web yang rapi, aman, dan scalable.  

- **Apa itu Laravel?**  
Laravel adalah framework PHP yang diciptakan oleh Taylor Otwell dengan konsep MVC (Model-View-Controller) yang banyak digunakan oleh developer (Hanif, 2024).

- **Karakteristik utama:**  
  a. MVC: struktur kode terpisah dan rapi  
  b. Opinionated: memiliki konvensi untuk praktik terbaik  
  c. Eloquent ORM: mudah manipulasi database  
  d. Blade Templating: buat tampilan dinamis dengan mudah  
  e. Keamanan & Middleware: proteksi aplikasi dan URL  
  f. Ekosistem kuat: paket tambahan untuk berbagai kebutuhan  

- **Jenis aplikasi yang cocok dengan Laravel:**  
  1. Sistem informasi/manajemen  
  2. E-commerce & marketplace  
  3. Portal komunitas/blog  
  4. API & aplikasi SPA  
  5. Platform SaaS  

---

## 2. Komponen Utama Laravel (Ringkas)
1. **Blade (Templating):** Engine templating Laravel untuk membuat tampilan HTML dinamis dengan sintaks sederhana dan bersih.  
2. **Eloquent (ORM):** Object-Relational Mapping untuk memudahkan interaksi dengan database menggunakan sintaks PHP yang intuitif.  
3. **Routing:** Mengatur URL dan menentukan aksi yang dijalankan saat URL diakses.  
4. **Controllers:** Mengontrol alur aplikasi, mengambil data dari Model, dan menampilkan View yang sesuai.  
5. **Migrations & Seeders:** Migrations untuk membuat/ubah struktur database, Seeders untuk mengisi data awal secara otomatis.  
6. **Artisan CLI:** Command-line interface Laravel untuk menjalankan berbagai perintah, seperti membuat file, migrasi database, atau testing.  
7. **Testing (PHPUnit):** Fitur testing untuk memastikan kode aplikasi berjalan sesuai harapan.  

---

## 3. Struktur Folder & File dalam Project Laravel
1. **app/** → Tempat utama kode aplikasi. Berisi Model, Controller, Middleware, dll.  
2. **bootstrap/** → File bootstrap untuk menjalankan Laravel, termasuk `app.php`.  
3. **config/** → Semua file konfigurasi (app.php, database.php, cache.php, dll).  
4. **database/** → Migrasi, seeder, dan factory untuk testing.  
5. **public/** → Root web server. Berisi `index.php` dan asset publik (CSS, JS, gambar).  
6. **resources/** → View (Blade template), file CSS/JS mentah, dan localization.  
7. **routes/** → Definisi route aplikasi (`web.php`, `api.php`, dll).  
8. **storage/** → Log aplikasi, cache, file upload, dan hasil compile Blade.  
9. **tests/** → Unit testing dan feature testing.  
10. **vendor/** → Semua dependency PHP yang diinstal lewat Composer.  
11. **.env** → File konfigurasi lingkungan (database, APP_KEY, API key, dll).  
12. **artisan** → Command line tool Laravel (`php artisan serve`, dll).  
13. **composer.json** → Daftar dependency PHP.  
14. **package.json** → Daftar dependency JS/Node.js.  
15. **.gitignore** → File untuk mengabaikan folder/file tertentu.  

---

## 4. Diagram MVC dan Cara Kerjanya

Berikut adalah ilustrasi arsitektur MVC:  

![Diagram MVC](gambar/diagram-mvc.png)

### Penjelasan Singkat
- **Model:** Mengelola data dan logika aplikasi (misalnya, database).  
- **View:** Menampilkan data ke pengguna dalam bentuk antarmuka.  
- **Controller:** Menjadi penghubung antara Model dan View, menerima input dari user, lalu memprosesnya.  

---

## 5. Kelebihan & Kekurangan Laravel
**Kelebihan:**  
- Struktur kode rapi dan terorganisir.  
- Fitur lengkap (ORM, templating, keamanan, testing).  
- Dokumentasi resmi jelas dan ekosistemnya kuat.  

**Kekurangan:**  
- Membutuhkan resource server lebih besar.  
- Bagi pemula, strukturnya terasa kompleks.  

**Tantangan Pemula:**  
- Instalasi awal sering membingungkan.  
- Banyak istilah baru (ORM, middleware, migration) yang perlu dipelajari.  

---

## 6. Kesimpulan
Laravel adalah framework PHP modern dengan arsitektur MVC yang memisahkan data, logika, dan tampilan.  
Dengan fitur lengkap seperti Eloquent ORM, Blade, dan Artisan CLI, Laravel memudahkan pengembangan aplikasi web skala kecil hingga besar.  
Namun, Laravel juga memiliki tantangan bagi pemula karena kompleksitas strukturnya.  

---

## 7. Referensi
- Hanif, L. (2024). *Apa itu Laravel? Pengertian, Kelebihan, dan Cara Membuatnya.* Rumahweb Journal. Diakses 6 Sept 2024, dari [https://www.rumahweb.com/journal/laravel-adalah/](https://www.rumahweb.com/journal/laravel-adalah/)  
- Laravel. (2025). *Laravel Documentation.* Diakses 11 Sept 2025, dari [https://laravel.com/docs](https://laravel.com/docs)
