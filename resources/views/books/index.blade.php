<x-app-layout>
    <x-slot name="title">Buku - Perpustakaan</x-slot>

    <x-page-header title="Buku">
        <a href="{{ route('books.create') }}" class="btn-primary">
            Tambah Buku
        </a>
    </x-page-header>

    <x-form-card action="{{ route('books.index') }}" method="GET">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="search" class="form-label">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Judul, penulis, ISBN, penerbit..." class="form-input" />
            </div>
            <div class="w-full sm:w-48">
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
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="{{ route('books.index') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </x-form-card>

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
                            <span class="mx-1 text-border">|</span>
                            <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline" onsubmit="return confirm('Hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-status-stopped hover:underline">Hapus</button>
                            </form>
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
