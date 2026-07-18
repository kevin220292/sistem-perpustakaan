@props(['title' => null, 'description' => null])

<div {{ $attributes->merge(['class' => 'rounded-sm border border-border bg-surface-1 shadow-card']) }}>
    @if($title)
        <div class="border-b border-border-subtle px-5 py-3">
            <h3 class="text-[15px] font-bold text-ink">{{ $title }}</h3>
            @if($description)
                <p class="text-[12px] text-ink-subdued">{{ $description }}</p>
            @endif
        </div>
    @endif
    <div class="overflow-x-auto">
        {{ $slot }}
    </div>
</div>
