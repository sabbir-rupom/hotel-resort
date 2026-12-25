<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomPageRequest;
use App\Models\Language;
use App\Models\Page;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class CustomPageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return view('admin.frontend.custom-page.index', [
            'pageTitle' => 'Custom Pages',
            'pages' => Page::where('is_default', 0)->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('admin.frontend.custom-page.create', [
            'pageTitle' => 'Create Page',
            'languages' => Language::select('code', 'name', 'is_default')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(CustomPageRequest $request)
    {
        $page = Page::addCustomPage($request->all());

        if ($page) {

            $notify[] = ['success', 'Page has beed created successfully'];
        } else {
            $notify[] = ['error', 'Page creation failed'];
        }

        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Page $page)
    {
        return $this->edit($page);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(Page $page)
    {
        if ($page->is_default) {
            $notify[] = ['error', 'Default page cannot be changed'];

            return redirect()->route('admin.custom-page.index')->withNotify($notify);
        }

        return view('admin.frontend.custom-page.edit', [
            'pageTitle' => 'Create Page',
            'languages' => Language::select('code', 'name', 'is_default')->get(),
            'page' => $page,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(CustomPageRequest $request, Page $page)
    {
        $page->name = $request->name;
        $page->slug = slugify($request->name);
        if ($request->image) {
            $page->image = fileUploader($request->image, null, '1000x700', $page->image);
        } elseif (isTrue($request->no_image)) {
            fileManager()->removeFile($page->image);
            $page->image = null;
        }
        $page->status = isTrue($request->status);
        $page->save();

        $page->saveContents($request->only('title', 'body', 'meta_keywords', 'meta_description'));

        Cache::forget('custom_pages');

        $notify[] = ['success', 'Page updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Page $page)
    {
        if ($page->is_default) {
            $notify[] = ['error', 'Default page cannot be deleted'];

            return back()->withNotify($notify);
        }

        if ($page->image) {
            fileManager()->removeFile(public_path($page->image));
        }

        $page->pageContent()->delete();
        $page->delete();
        Cache::forget('custom_pages');

        $notify[] = ['success', 'Page deleted successfully'];

        return back()->withNotify($notify);
    }
}
