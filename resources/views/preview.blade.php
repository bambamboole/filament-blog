@php $renderedBlocks = $post->renderBlocks(); @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title ?? 'Preview' }}</title>
    @filamentPagesStyles
    @filamentPagesBlockStyles
</head>
<body>
    <main>
        @if($post->title)
            <h1>{{ $post->title }}</h1>
        @endif

        @if($post->excerpt)
            <p><em>{{ $post->excerpt }}</em></p>
        @endif

        {!! $renderedBlocks !!}
    </main>
    @filamentPagesBlockScripts
</body>
</html>
