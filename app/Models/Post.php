<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model {
    protected $fillable = ['user_id','category_id','title','slug','excerpt','body','image','status','published_at'];
    protected $casts = ['published_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }

    public function scopePublished($query) {
        return $query->where('status','published');
    }

    public static function generateSlug($title) {
        return Str::slug($title) . '-' . uniqid();
    }
}
