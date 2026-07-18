<x-app-layout>
    <x-slot name="title">Pinjam Buku - Perpustakaan</x-slot>

    <x-slot name="breadcrumbs">
        <a href="{{ route('borrowings.index') }}" class="breadcrumb-link">Peminjaman</a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Pinjam Buku</span>
    </x-slot>

    <x-page-header title="Pinjam Buku" />

    <x-form-card action="{{ route('borrowings.store') }}" method="POST">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div>
                <label for="member_id" class="form-label">Anggota <span class="text-status-stopped">*</span></label>
                <select id="member_id" name="member_id" class="form-input" required>
                    <option value="">Pilih Anggota</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->nomor_anggota }} - {{ $member->nama }}
                        </option>
                    @endforeach
                </select>
                @error('member_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="book_id" class="form-label">Buku <span class="text-status-stopped">*</span></label>
                <select id="book_id" name="book_id" class="form-input" required>
                    <option value="">Pilih Buku</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->judul }} (Stok: {{ $book->stok }})
                        </option>
                    @endforeach
                </select>
                @error('book_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-status-stopped">*</span></label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" class="form-input" required />
                @error('tanggal_pinjam')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="batas_pengembalian" class="form-label">Batas Pengembalian <span class="text-status-stopped">*</span></label>
                <input type="date" id="batas_pengembalian" name="batas_pengembalian" value="{{ old('batas_pengembalian') }}" class="form-input" required />
                @error('batas_pengembalian')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('borrowings.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </x-form-card>
</x-app-layout>
