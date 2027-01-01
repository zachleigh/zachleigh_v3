<ul class="space-y-8">
    @foreach ($items as $post)
    <li>
        <h3 class="text-[1.375rem] leading-snug font-semibold">
            <a href="{{ $post->getUrl() }}" class="underline decoration-3 underline-offset-6 decoration-transparent hover:decoration-accent hover:text-accent">{{ $post->title }}</a>
        </h3>
        @if ($post->date)
        <p class="text-base text-muted">{{ date('F j, Y', $post->date) }}</p>
        @endif
        @if ($post->description)
        <p class="mt-1">{{ $post->description }}</p>
        @endif
    </li>
    @endforeach
</ul>
