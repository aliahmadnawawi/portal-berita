@props([
    'sticky' => false,
])

<div {{ $attributes->class([
    'admin-btn-row',
    'admin-mobile-sticky-actions' => $sticky,
]) }}>
    {{ $slot }}
</div>
