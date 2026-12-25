<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveBlogRequest;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Response;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $pageTitle = 'Blog Section';

        $blogs = Blog::select('id', 'image', 'title', 'status', 'blog_category_id')->with('blogCategory')->get();

        return view('admin.blog.index', compact('blogs', 'pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('admin.blog.create', [
            'pageTitle' => 'New Blog',
            'categories' => BlogCategory::select('id', 'name')->get()->pluck('name', 'id'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(SaveBlogRequest $request)
    {
        $blog = new Blog;
        $blog->author = 'Admin';
        $blog->blog_category_id = $request->category ?? 1;
        $blog->published_at = isTrue($request->status) ? now() : null;
        $blog->title = $request->title;
        $blog->slug = slugify($request->title);
        $blog->summary = $request->summary;
        $blog->content = $request->content;
        $blog->keywords = $request->keywords ?? [];
        if ($request->hasFile('image')) {
            $blog->image = fileUploader($request->file('image'), null, '1000x700');
        }
        $blog->status = isTrue($request->status);
        $blog->save();

        $notify[] = ['success', 'Blog has beed added successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Blog $blog)
    {
        return $this->edit($blog);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(Blog $blog)
    {
        return view('admin.blog.edit', [
            'pageTitle' => 'Edit Blog',
            'blog' => $blog,
            'categories' => BlogCategory::select('id', 'name')->get()->pluck('name', 'id'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(SaveBlogRequest $request, Blog $blog)
    {
        $blog->blog_category_id = $request->category ?? 1;
        $blog->published_at = empty($blog->published_at) && isTrue($request->status) ? now() : $blog->published_at;
        $blog->title = $request->title;
        $blog->summary = $request->summary;
        $blog->content = $request->content;
        $blog->keywords = $request->keywords ?? [];
        if ($request->hasFile('image')) {
            $blog->image = fileUploader($request->file('image'), null, '1000x700', $blog->image);
        }
        $blog->status = isTrue($request->status);
        $blog->save();

        $notify[] = ['success', 'Blog has beed updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Blog $blog)
    {
        if ($blog->id) {
            if ($blog->image) {
                fileManager()->removeFile($blog->image);
            }
            $blog->delete();
            $notify[] = ['success', 'Blog has beed deleted'];
        } else {
            $notify[] = ['error', 'Blog data not found'];
        }

        return back()->withNotify($notify);
    }
}
