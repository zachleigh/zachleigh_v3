@extends('_layouts.main')

@section('body')

<article>
    <h1 class="text-3xl sm:text-[2.625rem] leading-tight sm:leading-tight font-semibold tracking-tight text-balance">{{ $page->title }}</h1>
    @if ($page->date)
    <p class="mt-3.5 text-muted">{{ date('F j, Y', $page->date) }}</p>
    @endif

    <div class="prose-content mt-11 max-w-[36em]">
        @yield('content')
    </div>

    {{-- Posts are sorted newest first, so getPrevious() is the newer post. --}}
    <p class="mt-14 max-w-[36em]">
        Written by <a href="/" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">{{ $page->siteName }}</a>.
        @if ($page->getPrevious())
        The next post is <a href="{{ $page->getPrevious()->getUrl() }}" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">{{ $page->getPrevious()->title }}</a>.
        @endif
        @if ($page->getNext())
        The one before it was <a href="{{ $page->getNext()->getUrl() }}" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">{{ $page->getNext()->title }}</a>.
        @endif
        See <a href="/blog" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">all writing</a>.
    </p>
</article>

@endsection
