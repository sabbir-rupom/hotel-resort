<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TestimonialController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->requestValidation($request);

        Testimonial::create([
            'name' => $request->name,
            'designation' => $request->designation ?? null,
            'comment' => $request->comment,
            'serial' => $request->serial,
            'profile_image' => $request->profile_image ? fileUploader($request->profile_image, null, '300x300') : null,
            'section_image' => $request->section_image ? fileUploader($request->section_image) : null,
        ]);

        $notify[] = ['success', 'Testimonial has beed added'];

        return back()->withNotify($notify);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $this->requestValidation($request, true);

        $testimonial->name = $request->name;
        $testimonial->comment = $request->comment;
        $testimonial->designation = $request->designation;
        if ($request->hasFile('profile_image')) {
            $testimonial->profile_image = fileUploader($request->profile_image, null, '300x300', $testimonial->profile_image);
        }
        if ($request->hasFile('section_image')) {
            $testimonial->section_image = fileUploader($request->section_image, null, null, $testimonial->section_image);
        }
        $testimonial->serial = $request->serial;
        $testimonial->save();

        $notify[] = ['success', 'Testimonial information has beed updated'];

        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->id) {
            fileManager()->removeFile($testimonial->section_image);
            fileManager()->removeFile($testimonial->profile_image);
            $testimonial->delete();
        }

        if (Testimonial::count() <= 0) {
            Testimonial::truncate();
        }

        $notify[] = ['success', 'Testimonial information has beed deleted'];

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
            'comment' => 'required|string',
            'profile_image' => $request->profile_image ? 'image' : '',
            'section_image' => $request->section_image ? 'image' : '',
            'serial' => 'integer',
        ]);
    }
}
