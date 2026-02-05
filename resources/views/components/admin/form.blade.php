@props([
    'action' => null,
    'method' => 'POST',
    'stickyActions' => false,
])

@php
    $httpMethod = strtoupper($method);
    $formMethod = in_array($httpMethod, ['GET', 'POST'], true) ? $httpMethod : 'POST';
@endphp

<form
    {{ $attributes->class(['admin-form']) }}
    @if($action) action="{{ $action }}" @endif
    method="{{ strtolower($formMethod) }}"
>
    @if($formMethod !== 'GET')
        @csrf
    @endif
    @if(!in_array($httpMethod, ['GET', 'POST'], true))
        @method($httpMethod)
    @endif

    {{ $slot }}
</form>
