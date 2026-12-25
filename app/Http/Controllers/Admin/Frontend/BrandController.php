<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return view('admin.frontend.home-page.brand.index', [
            'pageTitle' => 'Brand Partners',
            'brands' => Brand::orderBy('serial')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->requestValidation($request);

        $brandImage = fileUploader(
            $request->image,
            getFilePath('brand'),
            getFileSize('brand'),
        );

        Brand::create([
            'name' => $request->name,
            'image' => $brandImage,
            'url' => $request->url,
            'serial' => $request->serial ?? 1,
        ]);

        $notify[] = ['success', 'FAQ added successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Brand $brand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(Brand $brand)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Brand $brand)
    {
        $this->requestValidation($request, true);

        $brandImage = $request->image ? fileUploader(
            $request->image,
            getFilePath('brand'),
            getFileSize('brand'),
            $brand->image
        ) : $brand->image;

        $brand->name = $request->name;
        $brand->url = $request->url;
        $brand->image = $brandImage;
        $brand->serial = $request->serial;
        $brand->save();

        $notify[] = ['success', 'FAQ updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Brand $brand)
    {
        if ($brand->id) {
            fileManager()->removeFile(getFilePath('brand').'/'.$brand->image);
            $brand->delete();

            $notify[] = ['success', 'Gallery image has beed removed'];
        } else {
            $notify[] = ['error', 'Image data not found'];
        }

        return back()->withNotify($notify);
    }

    /**
     * Validate form request data
     *
     * @return void
     */
    private function requestValidation(Request $request, bool $update = false)
    {
        $this->validate($request, [
            'name' => 'required|string',
            'image' => (! $update ? 'required|' : '').'image',
            'url' => ($request->url && $request->url != '#') ? 'url' : '',
        ]);
    }
}
