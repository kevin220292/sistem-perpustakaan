@props(['action' => '#', 'method' => 'GET'])

<form method="POST" action="{{ $action }}" {!! $attributes->merge(['class' => 'rounded-sm border border-border bg-surface-1 shadow-card']) !!}>
    @csrf
    @if($method !== 'GET' && $method !== 'HEAD')
        @method($method)
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</form>
