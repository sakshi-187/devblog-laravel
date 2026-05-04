<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DevBlog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); }
        .card { border:none; border-radius:12px; box-shadow:0 2px 15px rgba(0,0,0,.08); }
        .post-card:hover { transform:translateY(-3px); transition:.3s; }
        .badge-published { background:#28a745; }
        .badge-draft { background:#6c757d; }
        .hero { background: linear-gradient(135deg, #667eea, #764ba2); color:white; padding:60px 0; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('blog.index') }}">
            <i class="fas fa-blog me-2"></i>DevBlog
        </a>
        <div class="navbar-nav ms-auto">
            @auth
                <a class="nav-link text-white" href="{{ route('admin.posts.index') }}">
                    <i class="fas fa-cog me-1"></i>Admin
                </a>
                <a class="nav-link" href="{{ route('logout') }}"
                   onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            @else
                <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</nav>
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
