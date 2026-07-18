<x-app-layout>
    <x-slot name="title">Peminjaman - Perpustakaan</x-slot>

    <x-page-header title="Peminjaman">
        <a href="{{ route('borrowings.create') }}" class="btn-primary">
            Pinjam Buku
        </a>
    </x-page-header>

    <x-form-card action="{{ route('borrowings.index') }}" method="GET">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="search" class="form-label">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Nama anggota / judul buku..." class="form-input" />
            </div>
            <div class="w-full sm:w-48">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-input">
                    <option value="">Semua Status</option>
                    <option value="Dipinjam" {{ request('status') === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="{{ route('borrowings.index') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </x-form-card>

    <x-card>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $index => $borrowing)
                    <tr>
                        <td>{{ ($borrowings->currentPage() - 1) * $borrowings->perPage() + $index + 1 }}</td>
                        <td class="font-bold">{{ $borrowing->member->nama }}</td>
                        <td>{{ $borrowing->book->judul }}</td>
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
                        <td class="text-right">
                            @if($borrowing->status === 'Dipinjam' || $borrowing->status === 'Terlambat')
                                <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" class="inline" onsubmit="return confirm('Kembalikan buku ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-status-running hover:underline">Kembalikan</button>
                                </form>
                                <span class="mx-1 text-border">|</span>
                            @endif
                            <form method="POST" action="{{ route('borrowings.destroy', $borrowing) }}" class="inline" onsubmit="return confirm('Hapus peminjaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-status-stopped hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-ink-subdued">
                            Belum ada peminjaman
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
</x-app-layout>
