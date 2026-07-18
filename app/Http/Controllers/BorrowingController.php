<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['member', 'book']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
                ->orWhereHas('book', fn ($q) => $q->where('judul', 'like', "%{$search}%"));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->paginate(15)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::orderBy('nama')->get();
        $books = Book::where('stok', '>', 0)->orderBy('judul')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'batas_pengembalian' => 'required|date|after:tanggal_pinjam',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->stok <= 0) {
            return back()->withErrors(['book_id' => 'Stok buku tidak tersedia'])->withInput();
        }

        $validated['status'] = 'Dipinjam';

        Borrowing::create($validated);

        $book->decrement('stok');

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat');
    }

    public function edit(Borrowing $borrowing)
    {
        $members = Member::orderBy('nama')->get();
        $books = Book::orderBy('judul')->get();

        return view('borrowings.edit', compact('borrowing', 'members', 'books'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'batas_pengembalian' => 'required|date|after:tanggal_pinjam',
            'tanggal_kembali' => 'nullable|date',
            'status' => 'required|in:Dipinjam,Dikembalikan,Terlambat',
        ]);

        $borrowing->update($validated);

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil diperbarui');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'Dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan');
        }

        $borrowing->update([
            'tanggal_kembali' => now()->toDateString(),
            'status' => 'Dikembalikan',
        ]);

        $borrowing->book->increment('stok');

        return redirect()->route('borrowings.index')->with('success', 'Buku berhasil dikembalikan');
    }

    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status === 'Dipinjam') {
            $borrowing->book->increment('stok');
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dihapus');
    }
}
