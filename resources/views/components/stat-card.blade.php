@props(['title', 'value', 'icon' => null, 'color' => 'primary'])

<div class="stat-card">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-[12px] font-bold uppercase tracking-wide text-ink-muted">{{ $title }}</p>
            <p class="mt-1 text-[24px] font-bold text-ink">{{ $value }}</p>
        </div>
        @if($icon)
            <div class="rounded-sm bg-{{ $color }}/10 p-2 text-{{ $color }}">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>
