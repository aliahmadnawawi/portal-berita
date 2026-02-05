@props([
    'title',
    'subtitle' => null,
    'badge' => null,
    'tag' => 'section',
])

<{{ $tag }} {{ $attributes->class(['card']) }}>
    @if($badge)
        <span class="badge">{{ $badge }}</span>
    @endif
    <h1>{{ $title }}</h1>
    @if($subtitle)
        <p class="muted">{{ $subtitle }}</p>
    @endif
    {{ $slot }}
</{{ $tag }}>
