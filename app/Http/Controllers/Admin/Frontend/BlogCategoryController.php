<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return view('admin.blog.category.index', [
            'categories' => BlogCategory::orderBy('id')->Paginate(getPaginate()),
            'pageTitle' => 'Blog Categories',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return redirect()->route('admin.blog-categories.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|unique:blog_categories,name',
        ], [
            'name.unique' => 'Category name is not unique',
        ]);

        BlogCategory::create(['name' => $request->name]);

        $notify[] = ['success', 'Blog category has beed added'];

        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(BlogCategory $blogCategory)
    {
        return redirect()->route('admin.blog-categories.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(BlogCategory $blogCategory)
    {
        return redirect()->route('admin.blog-categories.index');
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, BlogCategory $blogCategory)
    {
        $this->validate($request, [
            'name' => 'required|string|unique:blog_categories,name,'.$blogCategory->id,
        ], [
            'name.unique' => 'Category name is not unique',
        ]);

        $blogCategory->name = $request->name;
        $blogCategory->save();

        $notify[] = ['success', 'Blog category has beed updated'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(BlogCategory $blogCategory)
    {
        if (empty($blogCategory->id) || $blogCategory->id == 1) {
            $notify[] = ['error', 'Blog category can not be deleted'];
        } else {
            Blog::where('blog_category_id', $blogCategory->id)->update([
                'blog_category_id' => 1,
            ]);
            $blogCategory->delete();
            $notify[] = ['success', 'Blog category has been deleted'];
        }

        return back()->withNotify($notify);
    }
}
