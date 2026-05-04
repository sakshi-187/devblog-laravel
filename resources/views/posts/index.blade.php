@extends('layouts.app')
@section('title', 'DevBlog - Home')

@section('content')
<div class="hero rounded-3 mb-5 text-center p-5" style="background:linear-gradient(135deg,#667eea,#764ba2);">
    <h1 class="display-5 fw-bold text-white">Welcome to DevBlog</h1>
    <p class="lead text-white-50">Latest articles on PHP, Laravel & Web Development</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="row g-4">
            @forelse($posts as $post)
            <div class="col-md-6">
                <div class="card post-card h-100">
                    <div class="card-body p-4">
                        @if($post->category)
                            <span class="badge bg-primary mb-2">{{ $post->category->name }}</span>
                        @endif
                        <h5 class="card-title">
                            <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">
                                {{ $post->title }}
                            </a>
                        </h5>
                        <p class="card-text text-muted small">{{ Str::limit($post->excerpt ?? strip_tags($post->body), 100) }}</p>
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>{{ $post->user->name }}
                        </small>
                        <small class="text-muted">{{ $post->published_at?->diffForHumans() }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="fas fa-newspaper fa-3x mb-3 d-block"></i>
                No posts published yet.
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $posts->links() }}</div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-tags me-2"></i>Categories</h6>
            @foreach($categories as $cat)
            <div class="d-flex justify-content-between py-1 border-bottom">
                <span>{{ $cat->name }}</span>
                <span class="badge bg-secondary">{{ $cat->posts_count }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
