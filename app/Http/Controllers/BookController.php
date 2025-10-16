<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Menampilkan daftar semua buku.
     */
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    /**
     * Menampilkan form untuk membuat buku baru.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Menyimpan buku baru ke dalam database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')
                         ->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit buku.
     * Logika ini yang perlu ditambahkan.
     */
    public function edit(Book $book)
    {
        // Kirim data buku yang akan diedit ke view 'books.edit'
        return view('books.edit', compact('book'));
    }

    /**
     * Memperbarui data buku di database.
     * Logika ini yang perlu ditambahkan.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
        ]);

        // Update data buku dengan data dari form
        $book->update($request->all());

        return redirect()->route('books.index')
                         ->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Menghapus buku dari database.
     * Logika ini yang perlu ditambahkan.
     */
    public function destroy(Book $book)
    {
        // Hapus data buku
        $book->delete();

        return redirect()->route('books.index')
                         ->with('success', 'Buku berhasil dihapus.');
    }
}