<x-app-layout>
    <x-slot name="title">Kategori Buku - Perpustakaan</x-slot>

    <x-page-header title="Kategori Buku">
        <a href="{{ route('categories.create') }}" class="btn-primary">
            Tambah Kategori
        </a>
    </x-page-header>

    <x-card>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Buku</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $category)
                    <tr>
                        <td>{{ ($categories->currentPage() - 1) * $categories->perPage() + $index + 1 }}</td>
                        <td class="font-bold">{{ $category->nama }}</td>
                        <td>{{ $category->deskripsi ?? '-' }}</td>
                        <td>{{ $category->books_count ?? $category->books->count() }}</td>
                        <td class="text-right">
                            <a href="{{ route('categories.edit', $category) }}" class="text-link hover:text-link-hover">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-ink-subdued">
                            Belum ada kategori
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    @if($categories->hasPages())
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    @endif
</x-app-layout>
