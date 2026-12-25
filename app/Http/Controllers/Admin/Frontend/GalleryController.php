<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return view('admin.gallery.index', [
            'pageTitle' => 'Galleries',
            'galleries' => Gallery::withCount(['galleryImages'])->latest()->paginate(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string',
            'summary' => 'string',
        ]);

        $slug = slugify($request->title);
        if (Gallery::where('slug', $slug)->exists()) {
            $slug .= Str::random(4);
        }

        Gallery::create([
            'title' => $request->title,
            'summary' => $request->summary,
            'slug' => $slug,
            'status' => 1,
        ]);

        $notify[] = ['success', 'Gallery category added successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Gallery $gallery)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(Gallery $gallery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Gallery $gallery)
    {
        $this->validate($request, [
            'title' => 'required|string',
            'summary' => 'string',
        ]);

        $gallery->title = $request->title;
        $gallery->summary = $request->summary;
        $gallery->status = isTrue($request->status);
        $gallery->save();

        $notify[] = ['success', 'Gallery category has been updated'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Gallery $gallery)
    {
        if ($gallery->id) {
            $galleryImages = $gallery->galleryImages()->get();

            if ($galleryImages->count() > 0) {
                foreach ($galleryImages as $galleryImage) {
                    GalleryImage::removeFile($galleryImage);
                }
            }

            $gallery->delete();

            $notify[] = ['success', 'Gallery has beed removed'];
        } else {
            $notify[] = ['error', 'Gallery data not found'];
        }

        return back()->withNotify($notify);
    }
}
