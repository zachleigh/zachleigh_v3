---
title: Writing
description: Articles and notes on software development, tools, and craft.
---
@extends('_layouts.main')

@section('body')

<h1 class="text-3xl sm:text-[2.625rem] leading-tight sm:leading-tight font-semibold tracking-tight">Writing</h1>
<p class="mt-3.5 text-muted">Thoughts on software, tools, and things I'm figuring out.</p>

@if ($posts->count() > 0)
<ul class="mt-12 space-y-9">
    @foreach ($posts->sortByDesc('date') as $post)
    <li>
        <div class="flex flex-wrap justify-between gap-x-6">
            <h2><a href="{{ $post->getUrl() }}" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">{{ $post->title }}</a></h2>
            @if ($post->date)
            <p class="text-muted">{{ date('F j, Y', $post->date) }}</p>
            @endif
        </div>
        @if ($post->description)
        <p class="mt-1">{{ $post->description }}</p>
        @endif
    </li>
    @endforeach
</ul>
@else
<p class="mt-12">Nothing here yet — check back soon.</p>
@endif

<p class="mt-14">Written by <a href="/" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">{{ $page->siteName }}</a>.</p>

@endsection
