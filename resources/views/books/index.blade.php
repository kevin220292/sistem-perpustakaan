<x-app-layout>
    <x-slot name="title">Buku - Perpustakaan</x-slot>

    <x-page-header title="Buku">
        <a href="{{ route('books.create') }}" class="btn-primary">
            Tambah Buku
        </a>
    </x-page-header>

    <x-card>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>ISBN</th>
                    <th>Stok</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $index => $book)
                    <tr>
                        <td>{{ ($books->currentPage() - 1) * $books->perPage() + $index + 1 }}</td>
                        <td class="font-bold">{{ $book->judul }}</td>
                        <td>{{ $book->penulis }}</td>
                        <td>{{ $book->category->nama }}</td>
                        <td class="font-mono text-[12px]">{{ $book->isbn }}</td>
                        <td>
                            @if($book->stok > 0)
                                <span class="badge badge-success">{{ $book->stok }}</span>
                            @else
                                <span class="badge badge-danger">0</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('books.edit', $book) }}" class="text-link hover:text-link-hover">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-ink-subdued">
                            Belum ada buku
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    @if($books->hasPages())
        <div class="mt-4">
            {{ $books->links() }}
        </div>
    @endif
</x-app-layout>
