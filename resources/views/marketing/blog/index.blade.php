@extends('marketing.layout')

@section('title', 'Blog')
@section('description', 'Notes on multi-tenant architecture, isolation, and billing.')

@section('content')

    <section style="padding-top: 64px;">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Blog</p>
                <h2>Notes on building this the hard way</h2>
            </div>

            <div class="blog-grid">
                @forelse ($posts as $post)
                    <a href="{{ route('marketing.blog.show', $post->slug) }}" class="card post-card">
                        <div class="post-cover {{ $post->cover_color }}"></div>
                        <div class="post-date">{{ $post->published_at->format('M j, Y') }}</div>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ $post->excerpt }}</p>
                        <span class="read-more">Read post →</span>
                    </a>
                @empty
                    <p style="color: var(--muted);">No posts yet — run <code>php artisan db:seed --class=PostsSeeder</code>.</p>
                @endforelse
            </div>

            <div style="margin-top: 32px;">{{ $posts->links() }}</div>
        </div>
    </section>

@endsection
