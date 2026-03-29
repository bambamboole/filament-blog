@extends(config('filament-blog.layout') ?? 'filament-blog::layouts.default')

@section('title', "Tag: {$tag->name}")

@section('content')
    <main class="py-3">
        <h1 class="text-grey-dark font-condensed font-bold text-4xl mb-4">Tag: {{ $tag->name }}</h1>

        @foreach($posts as $post)
            @include('filament-blog::blog.partials.excerpt')
        @endforeach

        {{ $posts->links() }}
    </main>
@endsection
