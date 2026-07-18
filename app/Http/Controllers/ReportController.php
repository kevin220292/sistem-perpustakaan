<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['member', 'book.category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
                ->orWhereHas('book', fn ($q) => $q->where('judul', 'like', "%{$search}%"));
        }

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('book', fn ($q) => $q->where('category_id', $request->category_id));
        }

        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->where('tanggal_pinjam', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('tanggal_pinjam', '<=', $request->date_to);
        }

        $borrowings = $query->latest()->paginate(15)->withQueryString();

        $categories = Category::orderBy('nama')->get();
        $books = Book::orderBy('judul')->get();
        $members = Member::orderBy('nama')->get();

        return view('reports.index', compact('borrowings', 'categories', 'books', 'members'));
    }

    public function export(Request $request)
    {
        $query = Borrowing::with(['member', 'book.category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
                ->orWhereHas('book', fn ($q) => $q->where('judul', 'like', "%{$search}%"));
        }

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('book', fn ($q) => $q->where('category_id', $request->category_id));
        }

        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->where('tanggal_pinjam', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('tanggal_pinjam', '<=', $request->date_to);
        }

        $borrowings = $query->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-peminjaman-'.now()->format('Y-m-d').'.csv"',
        ];

        $callback = function () use ($borrowings) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['No', 'Anggota', 'Buku', 'Kategori', 'Tanggal Pinjam', 'Batas Kembali', 'Tanggal Kembali', 'Status']);

            $no = 1;
            foreach ($borrowings as $borrowing) {
                fputcsv($file, [
                    $no++,
                    $borrowing->member->nama,
                    $borrowing->book->judul,
                    $borrowing->book->category->nama,
                    $borrowing->tanggal_pinjam->format('d/m/Y'),
                    $borrowing->batas_pengembalian->format('d/m/Y'),
                    $borrowing->tanggal_kembali?->format('d/m/Y') ?? '-',
                    $borrowing->status,
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
