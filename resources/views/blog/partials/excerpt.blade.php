<article class="mb-6">
    <header class="mb-4">
        <div class="flex justify-between mb-6">
            <div class="text-grey-dark">{{ $post->published_at?->toFormattedDayDateString() }}</div>
            <div class="font-bold tracking-wide text-grey-dark uppercase text-sm">
                {{ $post->readingTime() }} min read
            </div>
        </div>

        <h2 class="font-condensed font-bold text-4xl mb-4">
            <a class="text-grey-dark" href="{{ route('filament-blog.show', $post->slug) }}">
                {{ $post->title }}
            </a>
        </h2>

        @if($post->tags->isNotEmpty())
            <div class="mb-4 pb-6 border-b-2 border-slate">
                @foreach($post->tags as $tag)
                    <a href="{{ route('filament-blog.tag', $tag->slug) }}">
                        <span class="text-sm text-white bg-grey-dark py-1 px-2 mr-2">{{ $tag->name }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        @if($post->excerpt)
            <div class="py-4 text-xl leading-normal font-serif">
                {{ $post->excerpt }}
            </div>
        @endif

        @if($post->getFeaturedImageUrl())
            <div class="article-image flex justify-center">
                <img src="{{ $post->getFeaturedImageUrl() }}" alt="{{ $post->title }}">
            </div>
        @endif
    </header>
</article>
