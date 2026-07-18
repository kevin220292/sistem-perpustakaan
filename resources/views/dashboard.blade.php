<x-app-layout>
    <x-slot name="title">Dashboard - Perpustakaan</x-slot>

    <x-page-header title="Dashboard">
        <a href="{{ route('books.create') }}" class="btn-primary">
            <x-icon-book class="h-4 w-4" />
            Tambah Buku
        </a>
        <a href="{{ route('borrowings.create') }}" class="btn-primary">
            <x-icon-borrowing class="h-4 w-4" />
            Pinjam Buku
        </a>
    </x-page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        <x-stat-card title="Total Buku" value="{{ $totalBooks ?? 0 }}" color="primary" />
        <x-stat-card title="Total Kategori" value="{{ $totalCategories ?? 0 }}" color="info" />
        <x-stat-card title="Total Anggota" value="{{ $totalMembers ?? 0 }}" color="success" />
        <x-stat-card title="Dipinjam" value="{{ $totalBorrowed ?? 0 }}" color="warning" />
        <x-stat-card title="Tersedia" value="{{ $totalAvailable ?? 0 }}" color="success" />
        <x-stat-card title="Hari Ini" value="{{ $totalToday ?? 0 }}" color="info" />
    </div>

    <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-card title="Transaksi Terbaru">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBorrowings ?? [] as $borrowing)
                            <tr>
                                <td>{{ $borrowing->member->nama }}</td>
                                <td>{{ $borrowing->book->judul }}</td>
                                <td>{{ $borrowing->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>
                                    @if($borrowing->status === 'Dikembalikan')
                                        <span class="badge badge-success">{{ $borrowing->status }}</span>
                                    @elseif($borrowing->status === 'Terlambat')
                                        <span class="badge badge-danger">{{ $borrowing->status }}</span>
                                    @else
                                        <span class="badge badge-warning">{{ $borrowing->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-ink-subdued">
                                    Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </x-card>
        </div>

        <div class="space-y-5">
            <x-card title="Buku Populer">
                <div class="divide-y divide-border-subtle">
                    @forelse($popularBooks ?? [] as $book)
                        <div class="flex items-center justify-between px-5 py-3">
                            <div>
                                <p class="text-[13px] font-bold text-ink">{{ $book->judul }}</p>
                                <p class="text-[12px] text-ink-subdued">{{ $book->penulis }}</p>
                            </div>
                            <span class="badge badge-info">{{ $book->borrowings_count ?? 0 }}x</span>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-ink-subdued">
                            Belum ada data
                        </div>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Sedang Meminjam">
                <div class="divide-y divide-border-subtle">
                    @forelse($activeBorrowers ?? [] as $borrowing)
                        <div class="flex items-center justify-between px-5 py-3">
                            <div>
                                <p class="text-[13px] font-bold text-ink">{{ $borrowing->member->nama }}</p>
                                <p class="text-[12px] text-ink-subdued">{{ $borrowing->book->judul }}</p>
                            </div>
                            <span class="text-[12px] text-ink-subdued">{{ $borrowing->batas_pengembalian->format('d/m/Y') }}</span>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-ink-subdued">
                            Tidak ada peminjaman aktif
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
