<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FacilityController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->requestValidation($request);

        Facility::create([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => ! $request->hasFile('image') ? $request->icon : null,
            'image' => $request->hasFile('image') ? fileUploader($request->image) : null,
        ]);

        $notify[] = ['success', 'Facility information has beed added'];

        return back()->withNotify($notify);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Facility $facility)
    {
        $this->requestValidation($request, true);

        $facility->title = $request->title;
        $facility->description = $request->description;
        if ($request->hasFile('image')) {
            $facility->image = fileUploader($request->image, null, null, $facility->image);
            $facility->icon = null;
        } elseif ($request->icon) {
            $facility->icon = $request->icon;
            $facility->image = null;
        }
        $facility->save();

        $notify[] = ['success', 'Facility information has beed updated'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Facility $facility)
    {
        if ($facility->id) {
            fileManager()->removeFile($facility->image);
            $facility->delete();
        }

        if (Facility::count() <= 0) {
            Facility::truncate();
        }

        $notify[] = ['success', 'Facility information has beed deleted'];

        return back()->withNotify($notify);
    }

    /**
     * Form request validation
     *
     * @return void
     */
    private function requestValidation(Request $request, bool $update = false)
    {
        $rules = [
            'title' => 'required|string',
            'icon' => 'required',
            'image' => 'required|image',
            'description' => 'required',
        ];

        if ($update) {
            unset($rules['icon'], $rules['image']);
        } elseif ($request->image) {
            unset($rules['icon']);
        } else {
            unset($rules['image']);
        }

        $this->validate($request, $rules);
    }
}
