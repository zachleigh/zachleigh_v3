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
    <footer class="mt-12 max-w-[36em] space-y-5">
        @if ($page->getPrevious())
        <p><span class="block text-base text-muted">Next post</span><a href="{{ $page->getPrevious()->getUrl() }}" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">{{ $page->getPrevious()->title }}</a></p>
        @endif
        @if ($page->getNext())
        <p><span class="block text-base text-muted">Previous post</span><a href="{{ $page->getNext()->getUrl() }}" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">{{ $page->getNext()->title }}</a></p>
        @endif
    </footer>
</article>

@endsection
