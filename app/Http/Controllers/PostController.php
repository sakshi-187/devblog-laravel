<?php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller {
    // Public blog listing
    public function index() {
        $posts = Post::with(['user','category'])
            ->published()
            ->latest('published_at')
            ->paginate(9);
        $categories = Category::withCount('posts')->get();
        return view('posts.index', compact('posts','categories'));
    }

    // Show single post
    public function show($slug) {
        $post = Post::with(['user','category'])->where('slug',$slug)->firstOrFail();
        $related = Post::published()
            ->where('category_id',$post->category_id)
            ->where('id','!=',$post->id)
            ->limit(3)->get();
        return view('posts.show', compact('post','related'));
    }
}
