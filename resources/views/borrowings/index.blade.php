<x-app-layout>
    <x-slot name="title">Peminjaman - Perpustakaan</x-slot>

    <x-page-header title="Peminjaman">
        <a href="{{ route('borrowings.create') }}" class="btn-primary">
            Pinjam Buku
        </a>
    </x-page-header>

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
                                <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-status-running hover:underline">Kembalikan</button>
                                </form>
                            @endif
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
