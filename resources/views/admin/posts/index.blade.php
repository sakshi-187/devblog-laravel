@extends('layouts.app')
@section('title', 'Admin - My Posts')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">My Posts</h3>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>New Post
    </a>
</div>
<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr><th>Title</th><th>Category</th><th>Status</th><th>Published</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr>
                <td><strong>{{ $post->title }}</strong></td>
                <td>{{ $post->category?->name ?? '-' }}</td>
                <td><span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span></td>
                <td>{{ $post->published_at?->format('M d, Y') ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-4 text-muted">No posts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="card-footer">{{ $posts->links() }}</div>
</div>
@endsection
