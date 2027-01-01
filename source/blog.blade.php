---
title: Writing
description: Articles and notes on software development, tools, and craft.
---
@extends('_layouts.main')

@section('body')

<h1 class="text-3xl sm:text-[2.625rem] leading-tight sm:leading-tight font-semibold tracking-tight">Writing</h1>
<p class="mt-3 mb-12 text-muted">Thoughts on software, tools, and things I'm figuring out.</p>

@if ($posts->count() > 0)
    @include('_partials.post-list', ['items' => $posts->sortByDesc('date')])
@else
    <p>Nothing here yet — check back soon.</p>
@endif

@endsection
