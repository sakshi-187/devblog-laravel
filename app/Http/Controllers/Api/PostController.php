<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller {
    public function index(Request $request) {
        $query = Post::with(['user:id,name','category:id,name'])->published();
        if ($request->category) $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        if ($request->search) $query->where('title','like','%'.$request->search.'%');
        $posts = $query->latest('published_at')->paginate(10);
        return response()->json([
            'success' => true,
            'data'    => $posts->items(),
            'meta'    => ['current_page'=>$posts->currentPage(),'last_page'=>$posts->lastPage(),'total'=>$posts->total()]
        ]);
    }

    public function show($slug) {
        $post = Post::with(['user:id,name','category:id,name,slug'])->published()->where('slug',$slug)->firstOrFail();
        return response()->json(['success' => true, 'data' => $post]);
    }

    public function categories() {
        $categories = Category::withCount(['posts' => fn($q) => $q->published()])->get();
        return response()->json(['success' => true, 'data' => $categories]);
    }
}
