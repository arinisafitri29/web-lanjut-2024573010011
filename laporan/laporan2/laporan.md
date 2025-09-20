# Laporan Modul 2: Laravel Fundamentals
*Mata Kuliah:* Workshop Web Lanjut   
*Nama:* [Arini safitri]  
*NIM:* [2024573010011]  
*Kelas:* [TI-1B]  

---

## Abstrak 
Laporan ini membahas dasar Laravel meliputi routing, controller, dan Blade view, serta pembuatan aplikasi kalkulator sederhana. Tujuannya agar bisa memahami pola MVC, mendefinisikan route, menghubungkan controller, menampilkan data melalui view, dan melakukan validasi input.

---

## 1. Dasar Teori
a. MVC (Model, View, Controller): Pola arsitektur aplikasi yang memisahkan data (Model), tampilan (View), dan logika pengendali (Controller). Dengan MVC, aplikasi lebih terstruktur, mudah dikembangkan, dan dipelihara.

b. Konsep Routing di Laravel: Routing menentukan jalur URL dan menghubungkannya dengan fungsi atau controller tertentu. Semua route web didefinisikan dalam file routes/web.php.

c. Fungsi Middleware: Middleware bertugas memproses request sebelum atau sesudah masuk ke controller, misalnya untuk autentikasi, verifikasi, atau logging.

d. Request dan Response di Laravel: Laravel menerima request dari browser, melewatkannya melalui kernel dan middleware, lalu meneruskannya ke route yang sesuai. Controller memproses logika dan mengembalikan response berupa HTML, JSON, atau redirect.

e. Peran Controller dan View: Controller mengatur logika aplikasi serta data yang akan ditampilkan, sementara View (Blade) menampilkan data tersebut dalam bentuk antarmuka web.

f. Fungsi Blade Templating Engine: Blade adalah template engine Laravel
yang memudahkan pembuatan tampilan dengan sintaks sederhana (`{{ }}`),
mendukung pewarisan layout (`@extends`, `@section`), dan directive logika (`@if`, `@foreach`).

---

## 2. Langkah-Langkah Praktikum
Tuliskan langkah-langkah yang sudah dilakukan, sertakan potongan kode dan screenshot hasil.

2.1 Praktikum 1 – Route, Controller, dan Blade View

- Tambahkan route pada routes/web.php.
        <?php

        use Illuminate\Support\Facades\Route;
        use App\Http\Controllers\WelcomeController;

        Route::get('/', function () {
            return view('welcome');
        });

        Route::get('/welcome', [WelcomeController::class, 'show']);
![Screenshot Hasil](gambar/ss1.png)


- Buat controller WelcomeController.
        <?php

        namespace App\Http\Controllers;

        use Illuminate\Http\Request;

        class WelcomeController extends Controller
        {
            public function show()
            {
                $message = "Welcome to Laravel!";
                return view('mywelcome', ['message' => $message]);
            }
        }
![Screenshot Hasil](gambar/ss2.png)

- Buat view mywelcome.blade.php.
        <!DOCTYPE html>
        <html>
        <head>
            <title>Welcome to Laravel</title>
        </head>
        <body>
            <h1>Welcome to Laravel 12</h1>
            <p>Hello, {{$message}}</p>
        </body>
        </html>
![Screenshot Hasil](gambar/ss3.png)

- Jalankan aplikasi dan tunjukkan hasil di browser.
![Screenshot Hasil](gambar/ss4.png)

2.2 Praktikum 2 – Membuat Aplikasi Sederhana "Calculator"

- Tambahkan route untuk kalkulator.
        <?php

        use Illuminate\Support\Facades\Route;
        use App\Http\Controllers\CalculatorController;

        Route::get('/', function () {
            return view('welcome');
        });
        Route::get('/calculator', [CalculatorController::class, 'index']);
        Route::post('/calculator', [CalculatorController::class, 'calculate'])->name('calculator.calculate');
![Screenshot Hasil](gambar/ss5.png)

- Buat controller CalculatorController.
        <?php

        namespace App\Http\Controllers;

        use Illuminate\Http\Request;

        class CalculatorController extends Controller
        {
            public function index()
            {
                return view('calculator');
            }

            public function calculate(Request $request)
            {
                $validated = $request->validate([
                    'number1' => 'required|numeric',
                    'number2' => 'required|numeric',
                    'operator' => 'required|in:add,sub,mul,div'
                ]);

                $result = match ($validated['operator']) {
                    'add' => $validated['number1'] + $validated['number2'],
                    'sub' => $validated['number1'] - $validated['number2'],
                    'mul' => $validated['number1'] * $validated['number2'],
                    'div' => $validated['number2'] != 0 
                                ? ($validated['number1'] / $validated['number2']) 
                                : 'Error: Division by 0',
                };

                return view('calculator', [
                    'result' => $result,
                    'number1' => $validated['number1'],
                    'number2' => $validated['number2'],
                    'operator' => $validated['operator']
                ]);
            }
        }
![Screenshot Hasil](gambar/ss6.png)
![Screenshot Hasil](gambar/ss7.png)

- Tambahkan view calculator.blade.php.
        <!DOCTYPE html>
        <html>
        <head>
            <title>Laravel Calculator</title>
        </head>
        <body>
            <h1>Kalkulator Sederhana</h1>

            @if ($errors->any())
                <div style="color: red;">
                    @foreach ($errors->all() as $error)
                        {{ $error }} <br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('calculator.calculate') }}">
                @csrf
                <select name="operator" required>
                    <option value="+" {{ old('operator') == '+' ? 'selected' : '' }}>+</option>
                    <option value="-" {{ old('operator') == '-' ? 'selected' : '' }}>-</option>
                    <option value="" {{ old('operator') == '' ? 'selected' : '' }}>*</option>
                    <option value="/" {{ old('operator') == '/' ? 'selected' : '' }}>/</option>
                </select>

                <input type="number" name="number1" value="{{ old('number1') }}" placeholder="Angka Pertama" required>
                <input type="number" name="number2" value="{{ old('number2') }}" placeholder="Angka Kedua" required>
                
                <button type="submit">Hitung</button>
            </form>

            @isset($result)
                <h2>Hasil: {{ $result }}</h2>
            @endisset
        </body>
        </html>
![Screenshot Hasil](gambar/ss8.png)
![Screenshot Hasil](gambar/ss9.png)

- Jalankan aplikasi dan coba dengan beberapa input berbeda.
![Screenshot Hasil](gambar/ss10.png)

---

## 3. Hasil dan Pembahasan
a. Hasil Praktikum
Aplikasi dapat dijalankan sesuai harapan, menampilkan output sesuai input yang diberikan melalui route, controller, dan view.

b. Jika Ada Input Salah (misalnya pembagian dengan 0)
Aplikasi akan menampilkan pesan error atau hasil yang tidak valid. Dengan validasi, kasus ini bisa dicegah sehingga pengguna diarahkan untuk memasukkan input yang benar.

c. Validasi Input di Laravel
Laravel menyediakan fitur validasi langsung di controller, sehingga input dicek lebih dulu (contoh: angka harus integer, tidak boleh kosong, dll). Jika gagal, Laravel otomatis mengembalikan pesan error.

d. Peran Komponen MVC  
Route → Menentukan URL dan menghubungkannya ke controller.  
Controller → Menangani logika proses (misalnya operasi hitung).  
View (Blade) → Menampilkan hasil ke pengguna.  

---

## 4. Kesimpulan

a. Konsep MVC (Model, View, Controller) di Laravel membantu memisahkan logika aplikasi, tampilan, dan pengaturan alur data sehingga aplikasi lebih terstruktur.

b. Route berfungsi menghubungkan URL dengan controller, sedangkan Controller menangani logika, dan View menampilkan hasil kepada pengguna.

c. Blade Templating Engine memudahkan pembuatan tampilan yang dinamis dan lebih rapi.

d. Laravel juga menyediakan middleware dan validasi input untuk memastikan data yang masuk sesuai aturan, sehingga kesalahan (misalnya pembagian dengan 0) dapat dicegah.

e. Secara keseluruhan, aplikasi yang dibuat dapat berjalan sesuai harapan dan memperlihatkan bagaimana request dan response ditangani dengan baik oleh Laravel.

---

## 5. Referensi
Cantumkan sumber yang Anda baca (buku, artikel, dokumentasi) — minimal 2 sumber. Gunakan format sederhana (judul — URL).
- Modul Praktikum Laravel Fundamental — HackMD, “Modul 2: Laravel Fundamentals” — diakses dari https://hackmd.io/@mohdrzu/B1zwKEK5xe

- Tutorial Laravel Untuk Pemula — Hostinger Indonesia, “Cara menggunakan Laravel bagi pemula untuk belajar dari awal” — diakses dari https://www.hostinger.com/id/tutorial/cara-menggunakan-laravel
 
---