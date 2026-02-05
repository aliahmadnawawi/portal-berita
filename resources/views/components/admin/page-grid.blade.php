@props([
    'cols' => 3,
    'tag' => 'div',
])

<{{ $tag }}
    {{ $attributes->except('style')->class(['admin-page-grid']) }}
    style="--admin-grid-cols: {{ (int) $cols }}; {{ $attributes->get('style') }}"
>
    {{ $slot }}
</{{ $tag }}>
