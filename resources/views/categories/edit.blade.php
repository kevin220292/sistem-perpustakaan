<x-app-layout>
    <x-slot name="title">Edit Kategori - Perpustakaan</x-slot>

    <x-slot name="breadcrumbs">
        <a href="{{ route('categories.index') }}" class="breadcrumb-link">Kategori Buku</a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Edit</span>
    </x-slot>

    <x-page-header title="Edit Kategori Buku" />

    <x-form-card action="{{ route('categories.update', $category) }}" method="PUT">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div>
                <label for="nama" class="form-label">Nama <span class="text-status-stopped">*</span></label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $category->nama) }}" class="form-input" required autofocus />
                @error('nama')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="form-input">{{ old('deskripsi', $category->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('categories.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </x-form-card>
</x-app-layout>
