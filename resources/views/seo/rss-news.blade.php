<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<rss version="2.0">
    <channel>
        <title><![CDATA[{{ $rss['title'] }}]]></title>
        <link>{{ url('/') }}</link>
        <description><![CDATA[{{ $rss['description'] }}]]></description>
        <language>{{ $rss['language'] }}</language>
        <lastBuildDate>{{ now()->toRssString() }}</lastBuildDate>
        @if(!empty($rss['copyright']))
            <copyright><![CDATA[{{ $rss['copyright'] }}]]></copyright>
        @endif
        @if(!empty($rss['managing_editor']))
            <managingEditor>{{ $rss['managing_editor'] }}</managingEditor>
        @endif
        @if(!empty($rss['web_master']))
            <webMaster>{{ $rss['web_master'] }}</webMaster>
        @endif

        @foreach($posts as $post)
            <item>
                <title><![CDATA[{{ $post->title }}]]></title>
                <link>{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}</link>
                <guid isPermaLink="true">{{ route('posts.show', ['username' => $post->author->username, 'slug' => $post->slug]) }}</guid>
                <pubDate>{{ optional($post->published_at)->toRssString() }}</pubDate>
                <description><![CDATA[{{ $post->excerpt }}]]></description>
                @if($post->cover_image)
                    <enclosure
                        url="{{ route('media.file', ['path' => $post->cover_image]) }}"
                        type="image/webp" />
                @endif
                <author><![CDATA[{{ $post->author->name ?? $post->author->username }}]]></author>
                <category><![CDATA[{{ $post->category->name ?? 'News' }}]]></category>
            </item>
        @endforeach
    </channel>
</rss>
