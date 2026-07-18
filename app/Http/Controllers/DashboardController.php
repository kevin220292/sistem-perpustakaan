<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Member;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $today = now()->toDateString();

        return view('dashboard', [
            'totalBooks' => Book::count(),
            'totalCategories' => Category::count(),
            'totalMembers' => Member::count(),
            'totalBorrowed' => Borrowing::where('status', 'Dipinjam')->count(),
            'totalAvailable' => Book::sum('stok'),
            'totalToday' => Borrowing::where('tanggal_pinjam', $today)->count(),
            'recentBorrowings' => Borrowing::with(['member', 'book'])
                ->latest()
                ->limit(10)
                ->get(),
            'popularBooks' => Book::withCount('borrowings')
                ->with('borrowings')
                ->orderByDesc('borrowings_count')
                ->limit(5)
                ->get(),
            'activeBorrowers' => Borrowing::with(['member', 'book'])
                ->where('status', 'Dipinjam')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
