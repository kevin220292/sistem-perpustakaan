<x-app-layout>
    <x-slot name="title">Anggota - Perpustakaan</x-slot>

    <x-page-header title="Anggota">
        <a href="{{ route('members.create') }}" class="btn-primary">
            Tambah Anggota
        </a>
    </x-page-header>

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
