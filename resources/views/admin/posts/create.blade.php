@extends('layouts.app')
@section('title', 'Create Post')

@section('content')
<div class="row justify-content-center">
<div class="col-md-10">
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-pen me-2"></i>Write New Post</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.posts.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Title *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Excerpt</label>
                <textarea name="excerpt" class="form-control" rows="2" placeholder="Short description...">{{ old('excerpt') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Body *</label>
                <textarea name="body" class="form-control" rows="12" required>{{ old('body') }}</textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- No Category --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Post</button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
