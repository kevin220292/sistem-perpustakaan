@props(['title' => null])

<div class="mb-5 flex items-center justify-between">
    <div>
        @if($title)
            <h1 class="text-[20px] font-bold text-ink">{{ $title }}</h1>
        @endif
        @if(isset($subtitle))
            <p class="mt-1 text-[13px] text-ink-muted">{{ $subtitle }}</p>
        @endif
    </div>
    <div class="flex items-center gap-2">
        {{ $slot }}
    </div>
</div>
