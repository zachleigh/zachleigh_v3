---
title: false
---
@extends('_layouts.main')

@section('body')

<h1 class="text-[1.3125rem]">
    I'm a software developer based in Chiba, Japan. I build things for the web,
    think about code quality, explore how LLMs and AI are changing the way we do software,
    and occasionally write about what I'm learning.
</h1>

@if ($posts->count() > 0)
<section class="mt-14">
    <h2 class="mb-5 text-lg font-semibold text-muted">Writing</h2>
    @include('_partials.post-list', ['items' => $posts->sortByDesc('date')->take(5)])
    @if ($posts->count() > 5)
    <p class="mt-8"><a href="/blog" class="underline decoration-accent decoration-3 underline-offset-6 hover:text-accent">All posts</a></p>
    @endif
</section>
@endif

@endsection
