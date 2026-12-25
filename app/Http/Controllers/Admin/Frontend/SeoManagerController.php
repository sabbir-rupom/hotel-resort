<?php

namespace App\Http\Controllers\Admin\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class SeoManagerController extends Controller
{
    /**
     * Manage wep application SEO data
     *
     * @param  int  $id
     * @return Response
     */
    public function __invoke(Request $request)
    {
        if ($request->method() === 'POST') {
            return $this->update($request);
        }

        return view('admin.frontend.seo', ['pageTitle' => 'SEO Configuration']);
    }

    private function update(Request $request)
    {

        $this->validate($request, [
            'seo_keywords' => 'required|array',
            'seo_keywords.*' => 'string',
            'seo_image' => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);

        $inputs = $request->only(['seo_description', 'seo_social_title', 'seo_social_description']);
        Setting::updateArray($inputs);

        if ($request->seo_keywords) {
            Setting::saveOption('seo_keywords', json_encode($request->seo_keywords), 'json');
        }

        if ($request->hasFile('seo_image')) {
            Setting::saveOption(
                'seo_image',
                fileUploader($request->seo_image, getFilePath('seo'), getFileSize('seo'), getSetting('seo_image'))
            );
        }

        $notify[] = ['success', 'SEO data updated successfully'];

        return back()->withNotify($notify);
    }
}
