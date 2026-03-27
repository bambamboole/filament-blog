<article>
    <div>
        <span>{{ $post->published_at?->toFormattedDayDateString() }}</span>
        <span>{{ $post->readingTime() }} min read</span>
    </div>

    <h2>
        <a href="{{ route('filament-blog.show', $post->slug) }}">
            {{ $post->title }}
        </a>
    </h2>

    @if($post->tags->isNotEmpty())
        <div>
            @foreach($post->tags as $tag)
                <a href="{{ route('filament-blog.tag', $tag->slug) }}">
                    <span>{{ $tag->name }}</span>
                </a>
            @endforeach
        </div>
    @endif

    @if($post->excerpt)
        <p>{{ $post->excerpt }}</p>
    @endif

    @if($post->getFeaturedImageUrl())
        <img src="{{ $post->getFeaturedImageUrl() }}" alt="{{ $post->title }}">
    @endif
</article>
