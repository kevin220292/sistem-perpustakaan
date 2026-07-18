<x-app-layout>
    <x-slot name="title">Laporan - Perpustakaan</x-slot>

    <x-page-header title="Laporan Peminjaman">
        <a href="{{ route('reports.export', request()->query()) }}" class="btn-secondary" target="_blank">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export CSV
        </a>
        <button onclick="window.print()" class="btn-secondary">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print
        </button>
    </x-page-header>

    <x-form-card action="{{ route('reports.index') }}" method="GET">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-4">
            <div>
                <label for="search" class="form-label">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Nama anggota / judul buku..." class="form-input" />
            </div>
            <div>
                <label for="category_id" class="form-label">Kategori</label>
                <select id="category_id" name="category_id" class="form-input">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="book_id" class="form-label">Buku</label>
                <select id="book_id" name="book_id" class="form-input">
                    <option value="">Semua Buku</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ request('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->judul }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="member_id" class="form-label">Anggota</label>
                <select id="member_id" name="member_id" class="form-input">
                    <option value="">Semua Anggota</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ request('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-input">
                    <option value="">Semua Status</option>
                    <option value="Dipinjam" {{ request('status') === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div>
                <label for="date_from" class="form-label">Dari Tanggal</label>
                <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}" class="form-input" />
            </div>
            <div>
                <label for="date_to" class="form-label">Sampai Tanggal</label>
                <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}" class="form-input" />
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="{{ route('reports.index') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </x-form-card>

    <div class="mt-5">
        <x-card>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Kategori</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $index => $borrowing)
                        <tr>
                            <td>{{ ($borrowings->currentPage() - 1) * $borrowings->perPage() + $index + 1 }}</td>
                            <td class="font-bold">{{ $borrowing->member->nama }}</td>
                            <td>{{ $borrowing->book->judul }}</td>
                            <td>{{ $borrowing->book->category->nama }}</td>
                            <td>{{ $borrowing->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td>{{ $borrowing->batas_pengembalian->format('d/m/Y') }}</td>
                            <td>{{ $borrowing->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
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
                            <td colspan="8" class="px-4 py-8 text-center text-ink-subdued">
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-card>

        @if($borrowings->hasPages())
            <div class="mt-4">
                {{ $borrowings->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

<style>
    @media print {
        .sidebar, .topbar, .btn-primary, .btn-secondary, form, nav { display: none !important; }
        .main-content { margin-left: 0 !important; padding-top: 0 !important; }
        body { background: white !important; }
    }
</style>
