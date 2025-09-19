@php use App\Models\Product; @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet"/>

    @reviewerStyles

    {{--    @vite([--}}
{{--                'resources/css/app.css',--}}
{{--                'resources/reviewer/css/app.css',--}}
{{--                'resources/js/app.js',--}}
{{--                'resources/reviewer/ts/app.ts.stub'--}}
{{--])--}}

{{--    {{--}}
{{--      Vite::useHotFile('vendor/truereviewer/reviewer/reviewer.hot')--}}
{{--          ->useBuildDirectory("vendor/truereviewer/reviewer")--}}
{{--          ->withEntryPoints(['resources/css/app.css', 'resources/ts/app.ts.stub'])--}}
{{--    }}--}}
</head>
<body class="font-sans antialiased dark:bg-black dark:text-white/50">

<div id="reviewer"  style="padding: 2rem">
    <div style="margin-bottom: 4rem">
        <review-widget id="{{$product->getKey()}}" model-type="{{$product->getMorphClass()}}"></review-widget>
    </div>

    <div>
        <reviewer id="{{$product->getKey()}}" model-type="{{$product->getMorphClass()}}"></reviewer>
    </div>
</div>

@reviewerScripts
</body>
</html>
