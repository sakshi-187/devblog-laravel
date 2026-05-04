<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller {
    public function __construct() { $this->middleware('auth'); }

    public function index() {
        $posts = Post::with(['category'])->where('user_id', Auth::id())->latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create() {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'excerpt'     => 'nullable|string|max:500',
            'body'        => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'status'      => 'required|in:draft,published',
        ]);
        $validated['user_id'] = Auth::id();
        $validated['slug'] = Post::generateSlug($validated['title']);
        if ($validated['status'] === 'published') $validated['published_at'] = now();
        Post::create($validated);
        return redirect()->route('admin.posts.index')->with('success','Post created!');
    }

    public function edit(Post $post) {
        abort_if($post->user_id !== Auth::id(), 403);
        $categories = Category::all();
        return view('admin.posts.edit', compact('post','categories'));
    }

    public function update(Request $request, Post $post) {
        abort_if($post->user_id !== Auth::id(), 403);
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'excerpt'     => 'nullable|string|max:500',
            'body'        => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'status'      => 'required|in:draft,published',
        ]);
        if ($validated['status'] === 'published' && !$post->published_at) $validated['published_at'] = now();
        $post->update($validated);
        return redirect()->route('admin.posts.index')->with('success','Post updated!');
    }

    public function destroy(Post $post) {
        abort_if($post->user_id !== Auth::id(), 403);
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success','Post deleted!');
    }
}
