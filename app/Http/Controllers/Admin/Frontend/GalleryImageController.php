<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GalleryImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $galleryImages = GalleryImage::orderBy('gallery_id', 'ASC')->orderBy('serial', 'ASC')->paginate(6);
        $pageTitle = 'Gallery Images';
        $galleries = Gallery::orderBy('title')->get()->pluck('title', 'id');

        return view('admin.gallery.image.index', compact('galleryImages', 'pageTitle', 'galleries'));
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
            'gallery_id' => 'required|exists:galleries,id',
            'caption' => $request->caption ? 'string' : '',
            'image' => 'required|image',
        ]);

        GalleryImage::create([
            'gallery_id' => $request->gallery_id,
            'caption' => $request->caption,
            'image' => fileUploader(
                $request->image,
                getFilePath('galleryImage'),
                null,
                null,
                getFileThumb('galleryImage')
            ),
            'serial' => $request->serial ?? 1,
        ]);

        $notify[] = ['success', 'Gallery image added successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(GalleryImage $galleryImage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(GalleryImage $galleryImage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, GalleryImage $galleryImage)
    {
        $this->validate($request, [
            'gallery_id' => 'required|exists:galleries,id',
            'caption' => $request->caption ? 'string' : '',
            'image' => $request->hasFile('image') ? 'image' : '',
        ]);

        $galleryImage->gallery_id = $request->gallery_id;
        $galleryImage->caption = $request->caption;
        if ($request->hasFile('image')) {
            $galleryImage->image = fileUploader(
                $request->image,
                getFilePath('galleryImage'),
                null,
                $galleryImage->image,
                getFileThumb('galleryImage')
            );
        }
        $galleryImage->serial = $request->serial;
        $galleryImage->save();

        $notify[] = ['success', 'Gallery image updated successfully'];

        return back()->withNotify($notify);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(GalleryImage $galleryImage)
    {
        if ($galleryImage->id) {
            GalleryImage::removeFile($galleryImage);

            $notify[] = ['success', 'Gallery image has beed removed'];
        } else {
            $notify[] = ['error', 'Image data not found'];
        }

        return back()->withNotify($notify);
    }
}
