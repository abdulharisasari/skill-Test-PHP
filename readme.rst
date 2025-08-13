# README - Analisis dan Implementasi CodeIgniter Project Brand

## 1. Analisis Arsitektur

### Flow Kerja Kode

#### Controller (Brand)

* Controller `Brand` mewarisi dari `MY_Controller` (custom base controller).
* Pada `__construct`, controller melakukan:

  * Meload model `Brand_model` dengan alias, misal `$this->brand`.
  * Meload helper dan library yang dibutuhkan.
  * Menyiapkan judul dan variabel lain untuk view.
* Method utama:

  * `index()`: Menyiapkan CSS/JS, set primary key, dan render view utama.
  * `read_json()`: Mengambil semua data brand dari model dan mengirim sebagai JSON (untuk DataTables).
  * `get($id)`: Mengambil satu data brand berdasarkan ID.
  * `create()`, `update($id)`, `delete($id)`: Proses CRUD via AJAX, validasi input, dan response JSON.

#### Model (Brand\_model)

* Model hanya berisi konfigurasi dasar: nama tabel, primary key, dan method CRUD sederhana (`get_all`, `get`, `insert`, `update`, `delete`).
* Method CRUD digunakan controller untuk akses data.

#### View

* View utama (`index.php`) menampilkan tabel DataTables dan modal form untuk tambah/edit.
* AJAX digunakan untuk load data, tambah, edit, dan hapus brand tanpa reload halaman.
* View lain (`create.php`, `list.php`) digunakan untuk form dan filter data.

#### MY\_Controller

* Menyediakan fungsi umum: render view, set data, add style/script.
* Mengatur path view dan data yang dikirim ke view.

### Alur Singkat

1. User membuka halaman brand → Controller `index()` → Render view tabel.
2. Tabel DataTables load data via AJAX ke `read_json()`.
3. Tambah/edit/hapus brand dilakukan via modal form dan AJAX ke endpoint controller (`create`, `update`, `delete`).
4. Semua response dalam format JSON untuk kemudahan integrasi frontend.

---

## 2. Jawaban Pertanyaan

**a. Kenapa extends `MY_Controller` dan bukan `CI_Controller`?**

* Agar controller dapat menggunakan fungsi-fungsi tambahan di `MY_Controller` (misal `render`, `add_style`, dsb).
* Memudahkan standarisasi dan pengelolaan kode di banyak controller.

**b. Kenapa model hanya konfigurasi minimal?**

* Karena method CRUD sudah tersedia di parent model (`MY_Model`) atau langsung di model.
* Controller cukup memanggil method yang ada tanpa menulis ulang logic CRUD, membuat model lebih ringkas dan mudah di-maintain.

**c. Keuntungan custom base controller**

* Kode lebih DRY (tidak berulang).
* Mudah menambah fitur global (logging, otorisasi, dll).
* Konsistensi antar controller.
* Bersedia mengembangkan project dengan arsitektur ini karena lebih maintainable dan scalable.

---

## 3. Improvisasi Kode

* Penambahan AJAX CRUD di controller dan view → proses tambah/edit/hapus lebih modern dan user-friendly.
* Penggunaan DataTables → tabel lebih interaktif, support search, paging, dan export.
* Validasi server-side → menggunakan `form_validation` untuk keamanan input.
* Modularisasi kode → semua logic umum dipindah ke `MY_Controller` agar controller lebih bersih.

---

## 4. Cara Menjalankan Project

1. Pastikan XAMPP aktif (Apache & MySQL).
2. Database: Buat database dan tabel `brands` sesuai kebutuhan.
3. Copy project ke folder htdocs, misal `ci3test4`.
4. Akses di browser: `http://localhost/ci3test4/product/brand`
5. Pastikan file konfigurasi database (`database.php`) sudah benar.
6. Install dependency (jika menggunakan composer untuk PhpSpreadsheet).
7. Pastikan semua asset (CSS/JS) tersedia di folder yang sesuai.

---

## Kesimpulan

Arsitektur ini memudahkan pengembangan aplikasi CodeIgniter yang **scalable, maintainable, dan modern**.
Improvisasi yang dilakukan membuat aplikasi lebih interaktif dan user-friendly.
