@extends(config('filament-blog.layout') ?? 'filament-blog::layouts.default')

@section('title', $post->title)

@section('seo')
    {!! seo($post) !!}
@endsection

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => strip_tags($post->excerpt ?? ''),
        'url' => url($post->path()),
        'datePublished' => $post->published_at?->toIso8601String(),
        'dateModified' => $post->updated_at?->toIso8601String(),
        'image' => $post->getFeaturedImageUrl(),
        'author' => [
            '@type' => 'Person',
            '@id' => config('app.url') . '/#person',
            'name' => $post->author?->name ?? 'Unknown',
        ],
        'publisher' => [
            '@type' => 'Person',
            '@id' => config('app.url') . '/#person',
            'name' => $post->author?->name ?? 'Unknown',
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => url($post->path()),
        ],
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <main>
        <article>
            <header>
                <div>
                    <span>{{ $post->published_at->toFormattedDayDateString() }}</span>
                    <span>{{ $post->readingTime() }} min read</span>
                </div>

                <h1>{{ $post->title }}</h1>

                @if($post->getFeaturedImageUrl())
                    <img src="{{ $post->getFeaturedImageUrl() }}" alt="{{ $post->title }}">
                @endif

                @if($post->tags->isNotEmpty())
                    <div>
                        @foreach($post->tags as $tag)
                            <a href="{{ route('filament-blog.tag', $tag->slug) }}">
                                <span>{{ $tag->name }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </header>

            <div>
                {!! $post->renderBlocks() !!}
            </div>
        </article>
    </main>
@endsection
