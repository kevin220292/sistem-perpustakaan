<x-app-layout>
    <x-slot name="title">Edit Buku - Perpustakaan</x-slot>

    <x-slot name="breadcrumbs">
        <a href="{{ route('books.index') }}" class="breadcrumb-link">Buku</a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Edit</span>
    </x-slot>

    <x-page-header title="Edit Buku" />

    <x-form-card action="{{ route('books.update', $book) }}" method="PUT">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div>
                <label for="category_id" class="form-label">Kategori <span class="text-status-stopped">*</span></label>
                <select id="category_id" name="category_id" class="form-input" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="isbn" class="form-label">ISBN <span class="text-status-stopped">*</span></label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="form-input" required />
                @error('isbn')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="judul" class="form-label">Judul <span class="text-status-stopped">*</span></label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $book->judul) }}" class="form-input" required />
                @error('judul')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="penulis" class="form-label">Penulis <span class="text-status-stopped">*</span></label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $book->penulis) }}" class="form-input" required />
                @error('penulis')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="penerbit" class="form-label">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}" class="form-input" />
                @error('penerbit')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" class="form-input" min="1900" max="2099" />
                @error('tahun_terbit')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jumlah" class="form-label">Jumlah Buku <span class="text-status-stopped">*</span></label>
                <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $book->jumlah) }}" class="form-input" min="1" required />
                @error('jumlah')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
                <input type="text" id="lokasi_rak" name="lokasi_rak" value="{{ old('lokasi_rak', $book->lokasi_rak) }}" class="form-input" />
                @error('lokasi_rak')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="lg:col-span-2">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="form-input">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('books.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </x-form-card>
</x-app-layout>
