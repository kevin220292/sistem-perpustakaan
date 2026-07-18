<x-app-layout>
    <x-slot name="title">Edit Anggota - Perpustakaan</x-slot>

    <x-slot name="breadcrumbs">
        <a href="{{ route('members.index') }}" class="breadcrumb-link">Anggota</a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-current">Edit</span>
    </x-slot>

    <x-page-header title="Edit Anggota" />

    <x-form-card action="{{ route('members.update', $member) }}" method="PUT">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div>
                <label for="nomor_anggota" class="form-label">Nomor Anggota <span class="text-status-stopped">*</span></label>
                <input type="text" id="nomor_anggota" name="nomor_anggota" value="{{ old('nomor_anggota', $member->nomor_anggota) }}" class="form-input" required />
                @error('nomor_anggota')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama" class="form-label">Nama <span class="text-status-stopped">*</span></label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $member->nama) }}" class="form-input" required />
                @error('nama')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-status-stopped">*</span></label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-input" required>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $member->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $member->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $member->tanggal_lahir?->format('Y-m-d')) }}" class="form-input" />
                @error('tanggal_lahir')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="form-label">Email <span class="text-status-stopped">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" class="form-input" required />
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $member->telepon) }}" class="form-input" />
                @error('telepon')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="lg:col-span-2">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" class="form-input">{{ old('alamat', $member->alamat) }}</textarea>
                @error('alamat')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-5 flex justify-end gap-2">
            <a href="{{ route('members.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan</button>
        </div>
    </x-form-card>
</x-app-layout>
