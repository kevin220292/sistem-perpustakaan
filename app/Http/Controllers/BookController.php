<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->latest()->paginate(15);

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama')->get();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'isbn' => 'required|unique:books,isbn',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'jumlah' => 'required|integer|min:1',
            'lokasi_rak' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['stok'] = $validated['jumlah'];

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('nama')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'isbn' => 'required|unique:books,isbn,'.$book->id,
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'jumlah' => 'required|integer|min:1',
            'lokasi_rak' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        $stokDiff = $validated['jumlah'] - $book->jumlah;
        $validated['stok'] = $book->stok + $stokDiff;

        if ($validated['stok'] < 0) {
            $validated['stok'] = 0;
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }
}
