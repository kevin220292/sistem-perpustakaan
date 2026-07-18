@props(['action' => '#', 'method' => 'GET'])

<form method="{{ $method }}" action="{{ $action }}" {!! $attributes->merge(['class' => 'rounded-sm border border-border bg-surface-1 shadow-card']) !!}>
    @if($method !== 'GET' && $method !== 'HEAD')
        @csrf
        @method($method)
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</form>
