@props(['headers', 'emptyMessage' => 'Tidak ada data'])

<div class="overflow-x-auto rounded-sm border border-border bg-surface-1 shadow-card">
    <table class="data-table">
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($slot as $row)
                {{ $row }}
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="px-4 py-8 text-center text-ink-subdued">
                        {{ $emptyMessage }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
