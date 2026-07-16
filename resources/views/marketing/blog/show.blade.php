@extends('marketing.layout')

@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')

    <section style="padding-top: 64px;">
        <div class="container post-article">
            <a href="{{ route('marketing.blog.index') }}" class="mono" style="color: var(--signal); font-size: 0.85rem;">← All posts</a>

            <div class="post-cover {{ $post->cover_color }}" style="margin-top: 24px;"></div>

            <div class="post-date" style="margin-top: 24px;">{{ $post->published_at->format('F j, Y') }}</div>
            <h1 style="font-size: clamp(1.8rem, 4vw, 2.6rem);">{{ $post->title }}</h1>

            <div class="post-article-body">
                @foreach (explode("\n\n", $post->body) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-band">
                <h2>Ready to try it yourself?</h2>
                <a href="{{ route('marketing.pricing') }}" class="btn btn-primary">Start free trial</a>
            </div>
        </div>
    </section>

@endsection
