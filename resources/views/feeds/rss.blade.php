{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:dc="http://purl.org/dc/elements/1.1/">
    <channel>
        <title>{{ $title }}</title>
        <link>{{ $link }}</link>
        <description>{{ $description }}</description>
        <language>{{ app()->getLocale() === 'id' ? 'id-ID' : 'en-US' }}</language>
        <atom:link href="{{ $self }}" rel="self" type="application/rss+xml" />
        @if ($posts->first())
            <lastBuildDate>{{ $posts->first()->published_at?->toRssString() }}</lastBuildDate>
        @endif
        @foreach ($posts as $post)
            @php($url = \App\Support\Localized::route('insights.show', ['slug' => $post->slugFor()]))
            <item>
                <title>{{ $post->title }}</title>
                <link>{{ $url }}</link>
                <guid isPermaLink="true">{{ $url }}</guid>
                <description><![CDATA[{{ $post->excerpt }}]]></description>
                @if ($post->author)<dc:creator>{{ $post->author->name }}</dc:creator>@endif
                @if ($post->category)<category>{{ $post->category->name }}</category>@endif
                <pubDate>{{ $post->published_at?->toRssString() }}</pubDate>
            </item>
        @endforeach
    </channel>
</rss>
