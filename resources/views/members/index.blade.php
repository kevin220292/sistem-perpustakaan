<x-app-layout>
    <x-slot name="title">Anggota - Perpustakaan</x-slot>

    <x-page-header title="Anggota">
        <a href="{{ route('members.create') }}" class="btn-primary">
            Tambah Anggota
        </a>
    </x-page-header>

    <x-form-card action="{{ route('members.index') }}" method="GET">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="search" class="form-label">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Nama, nomor anggota, email, telepon..." class="form-input" />
            </div>
            <div class="w-full sm:w-48">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-input">
                    <option value="">Semua</option>
                    <option value="Laki-laki" {{ request('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ request('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="{{ route('members.index') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </x-form-card>

    <x-card>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Anggota</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $index => $member)
                    <tr>
                        <td>{{ ($members->currentPage() - 1) * $members->perPage() + $index + 1 }}</td>
                        <td class="font-mono text-[12px]">{{ $member->nomor_anggota }}</td>
                        <td class="font-bold">{{ $member->nama }}</td>
                        <td>{{ $member->jenis_kelamin }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->telepon ?? '-' }}</td>
                        <td class="text-right">
                            <a href="{{ route('members.edit', $member) }}" class="text-link hover:text-link-hover">Edit</a>
                            <span class="mx-1 text-border">|</span>
                            <form method="POST" action="{{ route('members.destroy', $member) }}" class="inline" onsubmit="return confirm('Hapus anggota ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-status-stopped hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-ink-subdued">
                            Belum ada anggota
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    @if($members->hasPages())
        <div class="mt-4">
            {{ $members->links() }}
        </div>
    @endif
</x-app-layout>
