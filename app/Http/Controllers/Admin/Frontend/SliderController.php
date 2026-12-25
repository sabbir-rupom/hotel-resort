<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $type = $request->type ?? 'home';
        $pageTitle = ucfirst($type).' Sliders';
        $sliders = Slider::where('type', $type)->get();

        return view('admin.frontend.home-page.slider.index', compact('pageTitle', 'sliders', 'type'));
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
        $this->requestValidation($request);

        Slider::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'type' => $request->type,
            'image' => fileUploader($request->image),
            'button_text' => $request->button_text,
            'button_url' => $request->button_url,
            'serial' => $request->serial,
        ]);

        $notify[] = ['success', 'Slider added successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(Slider $slider)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Slider $slider)
    {
        $this->requestValidation($request, true);

        $slider->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'type' => $request->type,
            'image' => $request->image ? fileUploader($request->image, null, null, $slider->image) : $slider->image,
            'button_text' => $request->button_text,
            'button_url' => $request->button_url,
            'serial' => $request->serial,
        ]);

        $notify[] = ['success', 'Slider updated successfully'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Slider $slider)
    {
        if ($slider->id) {
            fileManager()->removeFile($slider->image);
            $slider->delete();
            $notify[] = ['success', 'Slider has beed removed'];
        } else {
            $notify[] = ['error', 'Slider data not found'];
        }

        return back()->withNotify($notify);
    }

    /**
     * Validate form request
     *
     * @return void
     */
    private function requestValidation(Request $request, bool $update = false)
    {
        $validation = [
            'type' => 'required|string',
            'title' => 'required',
            'subtitle' => 'required',
            'button_text' => 'required',
            'button_url' => 'required|'.($request->button_url !== '#' ? 'url' : ''),
            'image' => 'required|image',
        ];

        if ($update && empty($request->image)) {
            unset($validation['image']);
        }
        $this->validate($request, $validation);
    }
}
