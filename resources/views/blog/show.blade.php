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
    <main class="py-3">
        <article>
            <header class="mb-4">
                <div class="flex justify-between mb-6">
                    <div class="text-grey-dark">{{ $post->published_at?->toFormattedDayDateString() }}</div>
                    <div class="font-bold tracking-wide text-grey-dark uppercase text-sm">
                        {{ $post->readingTime() }} min read
                    </div>
                </div>

                <h1 class="text-grey-dark font-condensed font-bold text-4xl mb-4">{{ $post->title }}</h1>

                @if($post->getFeaturedImageUrl())
                    <div class="article-image flex justify-center">
                        <img src="{{ $post->getFeaturedImageUrl() }}" alt="{{ $post->title }}">
                    </div>
                @endif

                @if($post->tags->isNotEmpty())
                    <div class="mb-4 pt-6 pb-6 border-b-2 border-slate">
                        @foreach($post->tags as $tag)
                            <a href="{{ route('filament-blog.tag', $tag->slug) }}">
                                <span class="text-sm text-white bg-grey-dark py-1 px-2 mr-2">{{ $tag->name }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </header>

            <div class="py-4 text-xl leading-normal font-serif">
                {!! $post->renderBlocks() !!}
            </div>
        </article>
    </main>
@endsection
