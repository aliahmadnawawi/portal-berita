@php
    $showBadge = $showBadge ?? true;
    $minutesAgo = $post->published_at ? abs(now()->diffInMinutes($post->published_at)) : 0;
    if ($minutesAgo < 60) {
        $publishedAgo = max(1, $minutesAgo) . ' menit';
    } elseif ($minutesAgo < 1440) {
        $publishedAgo = floor($minutesAgo / 60) . ' jam';
    } else {
        $publishedAgo = floor($minutesAgo / 1440) . ' hari';
    }
@endphp

<article class="card news-card">
    <a href="{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}">
        @if($post->coverImageUrl())
            <img class="cover" src="{{ $post->coverImageUrl() }}" alt="{{ $post->title }}">
        @else
            <img class="cover" src="{{ asset('assets/images/news-dummy.svg') }}" alt="{{ $post->title }}">
        @endif
    </a>

    @if($showBadge)
        <span class="badge">
            <a href="{{ route('channels.show', $post->category->slug) }}">{{ $post->category->name }}</a>
        </span>
    @endif
    <h3 class="title-clamp-2">
        <a href="{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}">{{ $post->title }}</a>
    </h3>
    <p class="muted text-clamp-2">{{ $post->excerpt }}</p>

    <div class="meta">
        <span style="display:inline-flex;align-items:center;gap:6px;">
            @if($post->author->profilePhotoUrl())
                <img src="{{ $post->author->profilePhotoUrl() }}" alt="{{ $post->author->name }}" style="width:18px;height:18px;border-radius:50%;object-fit:cover;">
            @endif
            <a href="{{ route('authors.show', $post->author->username) }}">{{ $post->author->name }}</a>
            @if($post->author->is_verified)
                <img alt="verified-round" width="12" height="12" src="{{ asset('assets/icons/verified-round.svg') }}">
            @endif
        </span>
        <span class="dot">&middot;</span>
        <span>{{ $publishedAgo }}</span>
        <span class="dot">&middot;</span>
        <span>{{ number_format($post->views_count) }} views</span>
    </div>
</article>
