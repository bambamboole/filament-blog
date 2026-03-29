@extends(config('filament-blog.layout') ?? 'filament-blog::layouts.default')

@section('title', 'Blog')

@push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Blog',
        'url' => route('filament-blog.index'),
        'isPartOf' => [
            '@type' => 'WebSite',
            '@id' => config('app.url') . '/#website',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <main class="py-3">
        @foreach($posts as $post)
            @include('filament-blog::blog.partials.excerpt')
        @endforeach

        {{ $posts->links() }}
    </main>
@endsection
