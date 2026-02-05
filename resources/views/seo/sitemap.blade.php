<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc><lastmod>{{ now()->toAtomString() }}</lastmod></url>
    <url><loc>{{ route('breaking.index') }}</loc><lastmod>{{ now()->toAtomString() }}</lastmod></url>
    <url><loc>{{ route('trending.index') }}</loc><lastmod>{{ now()->toAtomString() }}</lastmod></url>

    @foreach($posts as $post)
    <url>
        <loc>{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}</loc>
        <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
    </url>
    @endforeach

    @foreach($channels as $channel)
    <url>
        <loc>{{ route('channels.show', $channel->slug) }}</loc>
        <lastmod>{{ $channel->updated_at->toAtomString() }}</lastmod>
    </url>
    @endforeach

    @foreach($tags as $tag)
    <url>
        <loc>{{ route('topics.show', $tag->slug) }}</loc>
        <lastmod>{{ $tag->updated_at->toAtomString() }}</lastmod>
    </url>
    @endforeach
</urlset>
