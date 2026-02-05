@props([
    'label' => null,
    'for' => null,
    'help' => null,
])

<div {{ $attributes->class(['admin-form-field']) }}>
    @if($label)
        <label @if($for) for="{{ $for }}" @endif>{{ $label }}</label>
    @endif
    {{ $slot }}
    @if($help)
        <small class="admin-form-help">{{ $help }}</small>
    @endif
</div>
