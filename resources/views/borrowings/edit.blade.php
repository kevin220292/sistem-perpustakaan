<x-app-layout>
    <x-slot name="title">Edit Peminjaman - Perpustakaan</x-slot>

    <x-slot name="breadcrumbs">
        <a href="{{ route('borrowings.index') }}" class="breadcrumb-link">Peminjaman</a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Edit</span>
    </x-slot>

    <x-page-header title="Edit Peminjaman" />

    <x-form-card action="{{ route('borrowings.update', $borrowing) }}" method="PUT">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div>
                <label for="member_id" class="form-label">Anggota <span class="text-status-stopped">*</span></label>
                <select id="member_id" name="member_id" class="form-input" required>
                    <option value="">Pilih Anggota</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id', $borrowing->member_id) == $member->id ? 'selected' : '' }}>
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
                        <option value="{{ $book->id }}" {{ old('book_id', $borrowing->book_id) == $book->id ? 'selected' : '' }}>
                            {{ $book->judul }}
                        </option>
                    @endforeach
                </select>
                @error('book_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-status-stopped">*</span></label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $borrowing->tanggal_pinjam->format('Y-m-d')) }}" class="form-input" required />
                @error('tanggal_pinjam')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="batas_pengembalian" class="form-label">Batas Pengembalian <span class="text-status-stopped">*</span></label>
                <input type="date" id="batas_pengembalian" name="batas_pengembalian" value="{{ old('batas_pengembalian', $borrowing->batas_pengembalian->format('Y-m-d')) }}" class="form-input" required />
                @error('batas_pengembalian')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', $borrowing->tanggal_kembali?->format('Y-m-d')) }}" class="form-input" />
                @error('tanggal_kembali')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="form-label">Status <span class="text-status-stopped">*</span></label>
                <select id="status" name="status" class="form-input" required>
                    <option value="Dipinjam" {{ old('status', $borrowing->status) === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ old('status', $borrowing->status) === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Terlambat" {{ old('status', $borrowing->status) === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
                @error('status')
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
