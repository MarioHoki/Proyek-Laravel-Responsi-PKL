<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Mengarahkan halaman utama ke daftar buku
Route::get('/', function () {
    return redirect()->route('books.index');
});


// MENGGUNAKAN ROUTE::RESOURCE (CARA TERBAIK DAN DIREKOMENDASIKAN)
//
// Cukup dengan satu baris di bawah ini, Laravel akan secara otomatis
// membuat semua 7 route CRUD (Create, Read, Update, Delete) yang Anda tulis manual.
// Ini lebih bersih, bebas error, dan sesuai standar Laravel.
Route::resource('books', BookController::class);


/*
// --- VERSI LAMA ANDA YANG SUDAH DIPERBAIKI ---
// Kode di bawah ini secara fungsional sama dengan Route::resource di atas,
// tapi lebih panjang dan rentan salah ketik.
// Kesalahan utamanya adalah penggunaan > yang seharusnya ->.

Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

Route::get('/books/create', [BookController::class, 'create'])
    ->name('books.create');

Route::post('/books', [BookController::class, 'store'])
    ->name('books.store');

Route::get('/books/{book}/edit', [BookController::class, 'edit'])
    ->name('books.edit');

Route::put('/books/{book}', [BookController::class, 'update'])
    ->name('books.update');

Route::delete('/books/{book}', [BookController::class, 'destroy'])
    ->name('books.destroy');
*/