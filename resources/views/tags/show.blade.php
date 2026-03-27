@extends(config('filament-blog.layout') ?? 'filament-blog::layouts.default')

@section('title', $tag->name)

@section('content')
    <main>
        <h1>{{ $tag->name }}</h1>

        @foreach($posts as $post)
            @include('filament-blog::blog.partials.excerpt')
        @endforeach

        {{ $posts->links() }}
    </main>
@endsection
