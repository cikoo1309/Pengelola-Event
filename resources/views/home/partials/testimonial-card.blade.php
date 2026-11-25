@php
    $nameParts = preg_split('/\s+/', trim($testimonial->name)) ?: [];
    $initials = collect($nameParts)
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<article class="testimonial-card" role="listitem">
    <div class="flex items-center gap-3">
        <span class="testimonial-avatar" aria-hidden="true">{{ $initials }}</span>
        <div class="min-w-0">
            <p class="testimonial-name">{{ $testimonial->name }}</p>
            <p class="testimonial-event">
                {{ $testimonial->event->title }}
                @if ($testimonial->is_demo)
                    <span class="testimonial-demo-label">CONTOH</span>
                @endif
            </p>
        </div>
    </div>
    <blockquote class="testimonial-quote">{{ $testimonial->quote }}</blockquote>
</article>
