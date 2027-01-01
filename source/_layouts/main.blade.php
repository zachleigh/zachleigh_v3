<!DOCTYPE html>
<html lang="{{ $page->language ?? 'en' }}" class="scheme-dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#2c2a38">
        <link rel="canonical" href="{{ $page->getUrl() }}">
        <meta name="description" content="{{ $page->description ?? $page->siteDescription }}">
        <title>{{ $page->title ? $page->title . ' — ' . $page->siteName : $page->siteName }}</title>
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        @viteRefresh()
        <link rel="stylesheet" href="{{ vite('source/_assets/css/main.css') }}">
        <script defer type="module" src="{{ vite('source/_assets/js/main.js') }}"></script>
    </head>
    <body class="bg-page text-ink font-sans text-lg leading-[1.7] antialiased">

        <main class="max-w-[808px] mx-auto px-6 pt-14 pb-20 sm:pt-24 lg:pt-34">
            @yield('body')
        </main>

    </body>
</html>
