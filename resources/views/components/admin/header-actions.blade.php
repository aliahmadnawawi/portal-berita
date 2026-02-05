@props([
    'title' => null,
    'subtitle' => null,
    'tag' => 'h2',
])

<div {{ $attributes->class(['admin-header-actions']) }}>
    <div class="admin-header-copy">
        @if($title)
            <{{ $tag }}>{{ $title }}</{{ $tag }}>
        @endif
        @if($subtitle)
            <p class="admin-header-subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    @if(trim((string) $slot) !== '')
        <div class="admin-header-right">
            {{ $slot }}
        </div>
    @endif
</div>
