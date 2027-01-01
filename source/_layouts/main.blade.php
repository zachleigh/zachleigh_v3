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

        <div class="max-w-[1040px] mx-auto px-6 pt-10 pb-18 md:pt-22 grid grid-cols-1 md:grid-cols-[240px_minmax(0,1fr)] gap-10 md:gap-x-18 items-start">
            <header>
                <a href="/" class="text-[1.625rem] font-bold hover:text-accent">{{ $page->siteName }}</a>
                <p class="mt-2.5 text-base leading-relaxed text-muted">Software developer in Chiba, Japan</p>
                <nav class="mt-5 py-4 flex gap-6 border-y border-line md:mt-7 md:pt-6 md:pb-0 md:flex-col md:items-start md:gap-2 md:border-b-0">
                    <a href="/" class="underline decoration-3 underline-offset-6 hover:decoration-accent {{ $page->getPath() === '' ? 'decoration-accent' : 'decoration-transparent' }}" @if ($page->getPath() === '') aria-current="page" @endif>Home</a>
                    <a href="/blog" class="underline decoration-3 underline-offset-6 hover:decoration-accent {{ $page->isActive('/blog') ? 'decoration-accent' : 'decoration-transparent' }}" @if ($page->isActive('/blog')) aria-current="page" @endif>Writing</a>
                    <a href="https://github.com/zachleigh" class="underline decoration-3 underline-offset-6 decoration-transparent hover:decoration-accent">GitHub</a>
                </nav>
            </header>

            <main>
                @yield('body')
            </main>
        </div>

    </body>
</html>
