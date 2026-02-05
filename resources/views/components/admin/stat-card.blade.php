@props([
    'label',
    'value' => 0,
    'hint' => null,
])

<article {{ $attributes->class(['card', 'admin-stat-card']) }}>
    <p class="admin-stat-label">{{ $label }}</p>
    <h3 class="admin-stat-value">{{ $value }}</h3>
    @if($hint)
        <p class="admin-stat-hint">{{ $hint }}</p>
    @endif
</article>
