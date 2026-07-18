<x-app-layout>
    <x-slot name="title">Laporan - Perpustakaan</x-slot>

    <x-page-header title="Laporan Peminjaman" />

    <x-card>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Kategori</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-ink-subdued">
                        Filter dan data laporan akan ditampilkan di sini
                    </td>
                </tr>
            </tbody>
        </table>
    </x-card>
</x-app-layout>
