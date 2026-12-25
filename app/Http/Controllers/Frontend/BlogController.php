<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Cache::remember('blog_categories', Blog::CACHE_TIME, function () {
            return BlogCategory::get()->pluck('name', 'id');
        });

        $blogs = Blog::select('id', 'title', 'slug', 'image', 'author', 'published_at')
            ->published();

        if ($request->filled('category')) {
            $blogs = $blogs->where('blog_category_id', (int) $request->category);
        }

        if ($request->filled('term')) {
            $term = trim((string) $request->term);
            $blogs = $blogs->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%");
            });
        }

        return view('frontend.pages.blog.index', [
            'categories' => $categories,
            'filter' => $request->all(),
            'blogs' => $blogs->latest()->paginate(3),
        ]);
    }

    public function detail(string $name)
    {
        $blog = Blog::published()
            ->where(function ($q) use ($name) {
                $q->where('slug', $name)->orWhere('title', $name);
            })
            ->with('blogCategory')
            ->first();

        if (empty($blog)) {
            abort(404);
        }

        $categories = Cache::remember('blog_categories', Blog::CACHE_TIME, function () {
            return BlogCategory::get()->pluck('name', 'id');
        });

        return view('frontend.pages.blog.detail', compact('blog', 'categories'));
    }
}
