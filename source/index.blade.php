---
title: false
---
@extends('_layouts.main')

@section('body')

<h1 class="text-[1.4375rem] sm:text-3xl lg:text-[2.125rem] leading-normal sm:leading-normal lg:leading-normal font-medium tracking-[-0.012em]">
    I'm Zach Leigh, a software developer based in Chiba, Japan.
    I <a href="https://github.com/zachleigh" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">build things for the web</a>,
    think about code quality, explore how LLMs and AI are changing the way we do software,
    and occasionally <a href="/blog" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">write about what I'm learning</a>.
</h1>

@if ($posts->count() > 0)
<ul class="mt-12 sm:mt-22 space-y-4">
    @foreach ($posts->sortByDesc('date')->take(5) as $post)
    <li class="flex flex-wrap justify-between gap-x-6">
        <a href="{{ $post->getUrl() }}" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">{{ $post->title }}</a>
        @if ($post->date)
        <span class="text-muted">{{ date('F j, Y', $post->date) }}</span>
        @endif
    </li>
    @endforeach
</ul>
@endif

@endsection
